<?php
/**
 * Settings: one option array with safe defaults.
 */

defined( 'ABSPATH' ) || exit;

class TAWO_Settings {

	const OPTION = 'tawo_settings';

	public static function defaults() {
		return array(
			'quality'            => 80,     // WebP / JPEG quality 1-100.
			'batch_seconds'      => 20,     // Max seconds of work per background batch.
			'auto_new'           => 1,      // Convert new uploads and importer photos automatically.
			'delivery'           => 'auto', // auto | htaccess | html | off.
			'optimize_originals' => 0,      // Also re-compress the JPEG/PNG originals (a backup is kept).
			'keep_backups'       => 1,      // Keep a copy of originals that were re-compressed.
			'skip_full'          => 0,      // Only convert generated sizes, not the full-size file.
			'max_megapixels'     => 40,     // Skip images bigger than this (protects shared-host memory).
		);
	}

	public static function all() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/** Clean user input from the settings form. */
	public static function sanitize( $in ) {
		$d   = self::defaults();
		$out = array();

		$out['quality']            = min( 100, max( 30, (int) ( $in['quality'] ?? $d['quality'] ) ) );
		$out['batch_seconds']      = min( 60, max( 5, (int) ( $in['batch_seconds'] ?? $d['batch_seconds'] ) ) );
		$out['auto_new']           = empty( $in['auto_new'] ) ? 0 : 1;
		$out['optimize_originals'] = empty( $in['optimize_originals'] ) ? 0 : 1;
		$out['keep_backups']       = empty( $in['keep_backups'] ) ? 0 : 1;
		$out['skip_full']          = empty( $in['skip_full'] ) ? 0 : 1;
		$out['max_megapixels']     = min( 200, max( 5, (int) ( $in['max_megapixels'] ?? $d['max_megapixels'] ) ) );
		$delivery                  = sanitize_key( $in['delivery'] ?? $d['delivery'] );
		$out['delivery']           = in_array( $delivery, array( 'auto', 'htaccess', 'html', 'off' ), true ) ? $delivery : 'auto';

		return $out;
	}

	public static function save( $in ) {
		$clean = self::sanitize( $in );
		update_option( self::OPTION, $clean, false );
		return $clean;
	}
}
