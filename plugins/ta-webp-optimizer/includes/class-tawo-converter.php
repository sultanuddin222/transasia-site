<?php
/**
 * Image work: engine detection, WebP sidecar creation, optional re-compression of originals.
 *
 * A WebP copy is written next to each file with ".webp" appended, for example
 * 2026/12/car-1-300x200.jpg -> 2026/12/car-1-300x200.jpg.webp
 * The original file, its URL and the attachment metadata are never changed, so no link can break.
 */

defined( 'ABSPATH' ) || exit;

class TAWO_Converter {

	const META        = '_tawo';        // Per-attachment result.
	const META_BACKUP = '_tawo_backup'; // Set when an original was re-compressed and a backup exists.
	const BACKUP_DIR  = 'tawo-backup';  // Inside the uploads folder.

	/** Which engines exist and which of them can write WebP. */
	public static function engines() {
		static $cache = null;
		if ( null !== $cache ) {
			return $cache;
		}
		$imagick      = extension_loaded( 'imagick' ) && class_exists( 'Imagick' );
		$imagick_webp = false;
		if ( $imagick ) {
			try {
				$imagick_webp = (bool) Imagick::queryFormats( 'WEBP' );
			} catch ( Exception $e ) {
				$imagick_webp = false;
			}
		}
		$gd      = extension_loaded( 'gd' ) && function_exists( 'gd_info' );
		$gd_webp = $gd && function_exists( 'imagewebp' );
		if ( $gd_webp ) {
			$info    = gd_info();
			$gd_webp = ! empty( $info['WebP Support'] );
		}
		$cache = array(
			'imagick'      => $imagick,
			'imagick_webp' => $imagick_webp,
			'gd'           => $gd,
			'gd_webp'      => $gd_webp,
		);
		return $cache;
	}

	/** Engine used for WebP: imagick, gd, or '' when neither can write WebP. */
	public static function webp_engine() {
		$e = self::engines();
		if ( $e['imagick_webp'] ) {
			return 'imagick';
		}
		return $e['gd_webp'] ? 'gd' : '';
	}

	/** Engine used for JPEG/PNG re-compression. */
	public static function raster_engine() {
		$e = self::engines();
		if ( $e['imagick'] ) {
			return 'imagick';
		}
		return $e['gd'] ? 'gd' : '';
	}

	public static function can_webp() {
		return '' !== self::webp_engine();
	}

	public static function uploads_base() {
		$u = wp_get_upload_dir();
		return trailingslashit( $u['basedir'] );
	}

	public static function sidecar( $file ) {
		return $file . '.webp';
	}

	public static function backup_path( $file ) {
		$base = self::uploads_base();
		$rel  = ltrim( substr( $file, strlen( $base ) ), '/' );
		return $base . self::BACKUP_DIR . '/' . $rel;
	}

	/**
	 * Absolute paths of every JPEG/PNG file that belongs to an attachment (full size + generated sizes).
	 * The untouched "original_image" kept by WordPress for very large uploads is not served, so it is skipped.
	 */
	public static function attachment_files( $id, $include_full = true ) {
		$meta = wp_get_attachment_metadata( $id );
		$main = get_attached_file( $id, true );
		if ( ! $main ) {
			return array();
		}
		$files = array();
		if ( $include_full ) {
			$files[] = $main;
		}
		if ( is_array( $meta ) && ! empty( $meta['sizes'] ) && is_array( $meta['sizes'] ) ) {
			$dir = trailingslashit( dirname( $main ) );
			foreach ( $meta['sizes'] as $size ) {
				if ( ! empty( $size['file'] ) ) {
					$files[] = $dir . wp_basename( $size['file'] );
				}
			}
		}
		$files = array_values( array_unique( $files ) );
		return array_values( array_filter( $files, array( __CLASS__, 'is_supported_file' ) ) );
	}

	public static function is_supported_file( $file ) {
		return (bool) preg_match( '/\.(jpe?g|png)$/i', $file );
	}

	/**
	 * Convert one attachment. Returns the stored result array.
	 *
	 * @param int  $id    Attachment id.
	 * @param bool $force Re-create WebP copies even when they look up to date.
	 */
	public static function process_attachment( $id, $force = false ) {
		$s        = TAWO_Settings::all();
		$quality  = (int) $s['quality'];
		$prev     = get_post_meta( $id, self::META, true );
		$prev     = is_array( $prev ) ? $prev : array();
		$larger   = ( ! $force && ! empty( $prev['larger'] ) && (int) ( $prev['q'] ?? 0 ) === $quality ) ? (array) $prev['larger'] : array();
		$webp_ok  = self::can_webp();
		$result   = array(
			'status' => 'done',
			'q'      => $quality,
			'files'  => 0,
			'before' => 0,
			'after'  => 0,
			'larger' => array(),
			'errors' => array(),
			't'      => time(),
		);
		$files = self::attachment_files( $id, empty( $s['skip_full'] ) );

		if ( ! $files ) {
			$result['status'] = 'skipped';
			$result['errors'][] = 'No JPEG/PNG files found for this attachment.';
			update_post_meta( $id, self::META, $result );
			return $result;
		}

		foreach ( $files as $file ) {
			if ( ! is_readable( $file ) ) {
				$result['errors'][] = 'Missing file: ' . wp_basename( $file );
				continue;
			}
			$name = wp_basename( $file );

			if ( $webp_ok ) {
				$webp = self::sidecar( $file );
				if ( in_array( $name, $larger, true ) ) {
					$result['larger'][] = $name; // WebP was bigger last time with this quality; keep serving the original.
				} elseif ( ! $force && file_exists( $webp ) && filemtime( $webp ) >= filemtime( $file ) ) {
					++$result['files'];
					$result['before'] += filesize( $file );
					$result['after']  += filesize( $webp );
				} else {
					$r = self::to_webp( $file, $webp, $quality );
					if ( true === $r['ok'] ) {
						++$result['files'];
						$result['before'] += $r['before'];
						$result['after']  += $r['after'];
					} elseif ( 'larger' === $r['ok'] ) {
						$result['larger'][] = $name;
					} else {
						$result['errors'][] = $name . ': ' . $r['msg'];
					}
				}
			}

			if ( ! empty( $s['optimize_originals'] ) ) {
				$r = self::recompress( $file, $quality, ! empty( $s['keep_backups'] ) );
				if ( true === $r['ok'] ) {
					update_post_meta( $id, self::META_BACKUP, 1 );
					if ( ! $webp_ok ) {
						++$result['files'];
						$result['before'] += $r['before'];
						$result['after']  += $r['after'];
					}
					// Keep the WebP copy marked as newer than the re-compressed original.
					if ( file_exists( self::sidecar( $file ) ) ) {
						touch( self::sidecar( $file ) );
					}
				} elseif ( false === $r['ok'] ) {
					$result['errors'][] = $name . ' (re-compress): ' . $r['msg'];
				}
			}
		}

		if ( $result['errors'] && ! $result['files'] ) {
			$result['status'] = 'error';
		} elseif ( ! $result['files'] ) {
			$result['status'] = 'skipped';
		}
		$result['larger'] = array_values( array_unique( $result['larger'] ) );
		$result['errors'] = array_slice( $result['errors'], 0, 5 );
		update_post_meta( $id, self::META, $result );
		return $result;
	}

	/** Bytes of memory GD needs to hold an image, with headroom. */
	protected static function gd_memory_ok( $w, $h ) {
		$need  = (int) ( $w * $h * 5 * 1.7 ) + 8 * MB_IN_BYTES;
		$limit = wp_convert_hr_to_bytes( (string) ini_get( 'memory_limit' ) );
		if ( $limit <= 0 ) {
			return true; // -1 = unlimited.
		}
		return ( memory_get_usage( true ) + $need ) < $limit;
	}

	protected static function check_size( $file ) {
		$info = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		if ( ! $info ) {
			return 'Not a readable image.';
		}
		$mp = ( $info[0] * $info[1] ) / 1000000;
		if ( $mp > (float) TAWO_Settings::get( 'max_megapixels' ) ) {
			return sprintf( 'Image is %.0f megapixels, above the limit set on the settings screen.', $mp );
		}
		return $info;
	}

	/**
	 * Write a WebP copy of $src to $dest.
	 * Returns ok => true | 'larger' | false, before, after, msg.
	 */
	public static function to_webp( $src, $dest, $quality ) {
		$out  = array(
			'ok' => false,
			'before' => (int) filesize( $src ),
			'after' => 0,
			'msg' => '',
		);
		$info = self::check_size( $src );
		if ( ! is_array( $info ) ) {
			$out['msg'] = $info;
			return $out;
		}
		if ( function_exists( 'wp_raise_memory_limit' ) ) {
			wp_raise_memory_limit( 'image' );
		}
		$tmp    = $dest . '.tmp' . wp_rand( 1000, 9999 );
		$engine = self::webp_engine();
		try {
			if ( 'imagick' === $engine ) {
				$ok = self::imagick_webp( $src, $tmp, $quality );
			} elseif ( 'gd' === $engine ) {
				if ( ! self::gd_memory_ok( $info[0], $info[1] ) ) {
					$out['msg'] = 'Not enough PHP memory for this image with GD.';
					return $out;
				}
				$ok = self::gd_webp( $src, $tmp, $quality, $info[2] );
			} else {
				$out['msg'] = 'No WebP-capable image engine.';
				return $out;
			}
		} catch ( Throwable $e ) {
			$ok         = false;
			$out['msg'] = $e->getMessage();
		}
		clearstatcache( true, $tmp );
		if ( ! $ok || ! file_exists( $tmp ) || filesize( $tmp ) < 26 ) {
			if ( file_exists( $tmp ) ) {
				unlink( $tmp );
			}
			$out['msg'] = $out['msg'] ? $out['msg'] : 'Conversion failed.';
			return $out;
		}
		$size = (int) filesize( $tmp );
		if ( $size >= $out['before'] ) {
			unlink( $tmp );
			if ( file_exists( $dest ) ) {
				unlink( $dest );
			}
			$out['ok'] = 'larger';
			return $out;
		}
		if ( ! rename( $tmp, $dest ) ) {
			unlink( $tmp );
			$out['msg'] = 'Could not write the WebP file (folder permissions?).';
			return $out;
		}
		self::match_permissions( $src, $dest );
		$out['ok']    = true;
		$out['after'] = $size;
		return $out;
	}

	protected static function match_permissions( $src, $dest ) {
		$perms = @fileperms( $src ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		if ( $perms ) {
			@chmod( $dest, $perms & 0666 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
	}

	protected static function imagick_webp( $src, $dest, $quality ) {
		$im = new Imagick( $src );
		self::imagick_orient( $im );
		$icc = null;
		try {
			$profiles = $im->getImageProfiles( 'icc', true );
			$icc      = isset( $profiles['icc'] ) ? $profiles['icc'] : null;
		} catch ( Exception $e ) {
			$icc = null;
		}
		$im->stripImage(); // Drop EXIF/camera data; keep the colour profile below.
		if ( $icc ) {
			$im->profileImage( 'icc', $icc );
		}
		$im->setImageFormat( 'webp' );
		$im->setImageCompressionQuality( (int) $quality );
		$im->setOption( 'webp:method', '4' );
		$im->setOption( 'webp:alpha-quality', '90' );
		$ok = $im->writeImage( 'webp:' . $dest );
		$im->clear();
		$im->destroy();
		return $ok;
	}

	protected static function imagick_orient( Imagick $im ) {
		if ( method_exists( $im, 'autoOrient' ) ) {
			$im->autoOrient();
			return;
		}
		switch ( $im->getImageOrientation() ) {
			case Imagick::ORIENTATION_BOTTOMRIGHT:
				$im->rotateImage( '#000', 180 );
				break;
			case Imagick::ORIENTATION_RIGHTTOP:
				$im->rotateImage( '#000', 90 );
				break;
			case Imagick::ORIENTATION_LEFTBOTTOM:
				$im->rotateImage( '#000', -90 );
				break;
		}
		$im->setImageOrientation( Imagick::ORIENTATION_TOPLEFT );
	}

	/** Load a JPEG/PNG with GD, applying EXIF rotation so the WebP looks like the original does in a browser. */
	protected static function gd_load( $src, $type ) {
		if ( IMAGETYPE_JPEG === $type ) {
			$img = @imagecreatefromjpeg( $src ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			if ( $img && function_exists( 'exif_read_data' ) ) {
				$exif = @exif_read_data( $src ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
				$o    = is_array( $exif ) && ! empty( $exif['Orientation'] ) ? (int) $exif['Orientation'] : 1;
				$deg  = array(
					3 => 180,
					6 => -90,
					8 => 90,
				);
				if ( isset( $deg[ $o ] ) ) {
					$rot = imagerotate( $img, $deg[ $o ], 0 );
					if ( $rot ) {
						imagedestroy( $img );
						$img = $rot;
					}
				}
			}
			return $img;
		}
		if ( IMAGETYPE_PNG === $type ) {
			$img = @imagecreatefrompng( $src ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			if ( $img ) {
				if ( ! imageistruecolor( $img ) ) {
					imagepalettetotruecolor( $img );
				}
				imagealphablending( $img, false );
				imagesavealpha( $img, true );
			}
			return $img;
		}
		return false;
	}

	protected static function gd_webp( $src, $dest, $quality, $type ) {
		$img = self::gd_load( $src, $type );
		if ( ! $img ) {
			return false;
		}
		$ok = imagewebp( $img, $dest, (int) $quality );
		imagedestroy( $img );
		return $ok;
	}

	/**
	 * Re-compress a JPEG (lossy, at $quality) or PNG (lossless) in place.
	 * Only keeps the result when it saves at least 5%. Returns ok => true | 'skip' | false.
	 */
	public static function recompress( $file, $quality, $keep_backup ) {
		$out    = array(
			'ok' => 'skip',
			'before' => (int) filesize( $file ),
			'after' => 0,
			'msg' => '',
		);
		$backup = self::backup_path( $file );
		if ( file_exists( $backup ) ) {
			return $out; // Already done once; never re-compress twice.
		}
		$info = self::check_size( $file );
		if ( ! is_array( $info ) ) {
			$out['ok']  = false;
			$out['msg'] = $info;
			return $out;
		}
		$type   = $info[2];
		$tmp    = $file . '.tawo' . wp_rand( 1000, 9999 );
		$engine = self::raster_engine();
		try {
			if ( 'imagick' === $engine ) {
				$im = new Imagick( $file );
				if ( IMAGETYPE_JPEG === $type ) {
					$im->setImageCompressionQuality( (int) $quality );
					$im->setInterlaceScheme( Imagick::INTERLACE_PLANE );
				} else {
					$im->setOption( 'png:compression-level', '9' );
				}
				$im->stripImage();
				$ok = $im->writeImage( $tmp );
				$im->clear();
			} elseif ( 'gd' === $engine ) {
				if ( ! self::gd_memory_ok( $info[0], $info[1] ) ) {
					$out['ok']  = false;
					$out['msg'] = 'Not enough PHP memory for this image with GD.';
					return $out;
				}
				$img = self::gd_load( $file, $type );
				if ( ! $img ) {
					$out['ok']  = false;
					$out['msg'] = 'Could not read image.';
					return $out;
				}
				if ( IMAGETYPE_JPEG === $type ) {
					imageinterlace( $img, true );
					$ok = imagejpeg( $img, $tmp, (int) $quality );
				} else {
					$ok = imagepng( $img, $tmp, 9 );
				}
				imagedestroy( $img );
			} else {
				$out['ok']  = false;
				$out['msg'] = 'No image engine (GD or Imagick) available.';
				return $out;
			}
		} catch ( Throwable $e ) {
			$ok         = false;
			$out['msg'] = $e->getMessage();
		}
		clearstatcache( true, $tmp );
		if ( empty( $ok ) || ! file_exists( $tmp ) ) {
			if ( file_exists( $tmp ) ) {
				unlink( $tmp );
			}
			$out['ok']  = false;
			$out['msg'] = $out['msg'] ? $out['msg'] : 'Re-compression failed.';
			return $out;
		}
		$size = (int) filesize( $tmp );
		if ( $size > $out['before'] * 0.95 ) {
			unlink( $tmp );
			return $out; // Not worth it.
		}
		if ( $keep_backup ) {
			wp_mkdir_p( dirname( $backup ) );
			if ( ! copy( $file, $backup ) ) {
				unlink( $tmp );
				$out['ok']  = false;
				$out['msg'] = 'Could not write backup copy, original left untouched.';
				return $out;
			}
		}
		self::match_permissions( $file, $tmp );
		if ( ! rename( $tmp, $file ) ) {
			unlink( $tmp );
			$out['ok']  = false;
			$out['msg'] = 'Could not replace the original file.';
			return $out;
		}
		$out['ok']    = true;
		$out['after'] = $size;
		return $out;
	}

	/** Put back the original JPEG/PNG files of an attachment from the backup folder. */
	public static function restore_attachment( $id ) {
		$restored = 0;
		foreach ( self::attachment_files( $id, true ) as $file ) {
			$backup = self::backup_path( $file );
			if ( file_exists( $backup ) && copy( $backup, $file ) ) {
				unlink( $backup );
				++$restored;
			}
		}
		delete_post_meta( $id, self::META_BACKUP );
		return $restored;
	}

	/** Delete the backups of an attachment (keeps the re-compressed files). */
	public static function delete_backups( $id ) {
		$n = 0;
		foreach ( self::attachment_files( $id, true ) as $file ) {
			$backup = self::backup_path( $file );
			if ( file_exists( $backup ) && unlink( $backup ) ) {
				++$n;
			}
		}
		delete_post_meta( $id, self::META_BACKUP );
		return $n;
	}

	/** Delete the WebP copies of an attachment. */
	public static function remove_webp( $id ) {
		$n = 0;
		foreach ( self::attachment_files( $id, true ) as $file ) {
			$webp = self::sidecar( $file );
			if ( file_exists( $webp ) && unlink( $webp ) ) {
				++$n;
			}
		}
		delete_post_meta( $id, self::META );
		return $n;
	}
}
