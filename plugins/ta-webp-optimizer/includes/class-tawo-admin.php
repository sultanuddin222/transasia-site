<?php
/**
 * Admin screen: Media > WebP Optimizer. Progress, start/pause, settings, tools, self-test.
 */

defined( 'ABSPATH' ) || exit;

class TAWO_Admin {

	const SLUG = 'ta-webp-optimizer';
	const CAP  = 'manage_options';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_notices', array( __CLASS__, 'engine_notice' ) );
		add_action( 'admin_post_tawo_save', array( __CLASS__, 'save' ) );
		foreach ( array( 'status', 'run', 'control', 'tool', 'sample' ) as $a ) {
			add_action( 'wp_ajax_tawo_' . $a, array( __CLASS__, 'ajax_' . $a ) );
		}
		add_filter( 'manage_media_columns', array( __CLASS__, 'media_column' ) );
		add_action( 'manage_media_custom_column', array( __CLASS__, 'media_column_value' ), 10, 2 );
		add_filter( 'plugin_action_links_' . plugin_basename( TAWO_FILE ), array( __CLASS__, 'action_links' ) );
	}

	public static function page_url() {
		return admin_url( 'upload.php?page=' . self::SLUG );
	}

	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( self::page_url() ) . '">Settings</a>' );
		return $links;
	}

	public static function menu() {
		add_media_page( 'WebP Optimizer', 'WebP Optimizer', self::CAP, self::SLUG, array( __CLASS__, 'render' ) );
	}

	public static function assets( $hook ) {
		if ( 'media_page_' . self::SLUG !== $hook ) {
			return;
		}
		wp_enqueue_style( 'tawo-admin', TAWO_URL . 'assets/admin.css', array(), TAWO_VERSION );
		wp_enqueue_script( 'tawo-admin', TAWO_URL . 'assets/admin.js', array(), TAWO_VERSION, true );
		wp_localize_script(
			'tawo-admin',
			'TAWO',
			array(
				'ajax'     => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'tawo' ),
				'mode'     => TAWO_Delivery::mode(),
				'home'     => home_url( '/' ),
				'canWebp'  => TAWO_Converter::can_webp(),
				'runSecs'  => min( 15, (int) TAWO_Settings::get( 'batch_seconds' ) ),
			)
		);
	}

	/** Shown on the Dashboard, Plugins, Media and our own screen when no engine can write WebP. */
	public static function engine_notice() {
		if ( ! current_user_can( self::CAP ) || TAWO_Converter::can_webp() ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && ! in_array( $screen->id, array( 'dashboard', 'plugins', 'upload', 'media_page_' . self::SLUG ), true ) ) {
			return;
		}
		$e   = TAWO_Converter::engines();
		$has = array();
		if ( $e['imagick'] ) {
			$has[] = 'Imagick (without WebP)';
		}
		if ( $e['gd'] ) {
			$has[] = 'GD (without WebP)';
		}
		echo '<div class="notice notice-error"><p><strong>WebP Optimizer:</strong> this server cannot create WebP images. ';
		echo $has ? 'Found: ' . esc_html( implode( ', ', $has ) ) . '. ' : 'Neither GD nor Imagick is installed. ';
		echo 'Ask your host to enable WebP support in PHP GD or Imagick (cPanel: Select PHP Version &gt; Extensions). ';
		if ( $e['gd'] || $e['imagick'] ) {
			echo 'Until then you can still turn on <em>Compress the original JPEG/PNG files</em> on the <a href="' . esc_url( self::page_url() ) . '">WebP Optimizer</a> screen.';
		}
		echo '</p></div>';
	}

	/* ---------- media library column ---------- */

	public static function media_column( $cols ) {
		$cols['tawo'] = 'WebP';
		return $cols;
	}

	public static function media_column_value( $col, $id ) {
		if ( 'tawo' !== $col ) {
			return;
		}
		$r = get_post_meta( $id, TAWO_Converter::META, true );
		if ( ! is_array( $r ) || empty( $r['status'] ) ) {
			echo get_post_meta( $id, TAWO_Queue::META_PENDING, true ) ? 'Queued' : '&mdash;';
			return;
		}
		if ( 'done' === $r['status'] && $r['before'] ) {
			printf(
				'%d files, %s saved (%d%%)',
				(int) $r['files'],
				esc_html( size_format( max( 0, $r['before'] - $r['after'] ) ) ),
				(int) round( 100 * ( 1 - $r['after'] / $r['before'] ) )
			);
			return;
		}
		echo esc_html( ucfirst( $r['status'] ) );
		if ( ! empty( $r['errors'] ) ) {
			echo '<br><small>' . esc_html( $r['errors'][0] ) . '</small>';
		}
	}

	/* ---------- settings save ---------- */

	public static function save() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'tawo_save' );
		$old = TAWO_Settings::all();
		$new = TAWO_Settings::save( isset( $_POST['tawo'] ) ? wp_unslash( $_POST['tawo'] ) : array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		TAWO_Delivery::sync_htaccess();
		$msg = 'saved';
		if ( (int) $old['quality'] !== (int) $new['quality'] ) {
			$msg = 'saved-quality';
		}
		wp_safe_redirect( add_query_arg( 'tawo_msg', $msg, self::page_url() ) );
		exit;
	}

	/* ---------- ajax ---------- */

	protected static function guard() {
		if ( ! current_user_can( self::CAP ) || ! check_ajax_referer( 'tawo', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => 'Not allowed or session expired. Reload the page.' ), 403 );
		}
	}

	public static function ajax_status() {
		self::guard();
		wp_send_json_success( TAWO_Queue::status() );
	}

	/** One batch while the screen is open (cron keeps going when it is closed). */
	public static function ajax_run() {
		self::guard();
		$r = TAWO_Queue::batch( min( 15, (int) TAWO_Settings::get( 'batch_seconds' ) ), 'browser' );
		wp_send_json_success(
			array(
				'batch' => $r,
				'status' => TAWO_Queue::status(),
			)
		);
	}

	public static function ajax_control() {
		self::guard();
		$a = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in guard().
		if ( ! in_array( $a, array( 'start', 'pause', 'resume', 'restart', 'reconvert' ), true ) ) {
			wp_send_json_error( array( 'message' => 'Unknown action.' ) );
		}
		TAWO_Queue::control( $a );
		wp_send_json_success( TAWO_Queue::status() );
	}

	/** Batched clean-up tools. Each call handles a slice and reports how many are left. */
	public static function ajax_tool() {
		self::guard();
		global $wpdb;
		$op  = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in guard().
		$map = array(
			'remove_webp'    => TAWO_Converter::META,
			'restore'        => TAWO_Converter::META_BACKUP,
			'delete_backups' => TAWO_Converter::META_BACKUP,
		);
		if ( ! isset( $map[ $op ] ) ) {
			wp_send_json_error( array( 'message' => 'Unknown tool.' ) );
		}
		if ( 'restore' === $op || 'remove_webp' === $op ) {
			TAWO_Queue::set_state( 'paused' ); // Stop the converter from redoing the work being undone.
		}
		if ( 'restore' === $op ) {
			$s                       = TAWO_Settings::all();
			$s['optimize_originals'] = 0;
			update_option( TAWO_Settings::OPTION, $s, false );
		}
		if ( ! TAWO_Queue::lock( 20 ) ) {
			wp_send_json_success(
				array(
					'left' => -1,
					'note' => 'busy',
				)
			);
		}
		$done = 0;
		try {
			$ids      = array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s LIMIT 25", $map[ $op ] ) ) );
			$deadline = microtime( true ) + 15;
			foreach ( $ids as $id ) {
				if ( microtime( true ) > $deadline ) {
					break;
				}
				if ( 'remove_webp' === $op ) {
					$prev = get_post_meta( $id, TAWO_Converter::META, true );
					TAWO_Converter::remove_webp( $id );
					TAWO_Queue::stats_apply( $prev, array() );
				} elseif ( 'restore' === $op ) {
					TAWO_Converter::restore_attachment( $id );
				} else {
					TAWO_Converter::delete_backups( $id );
				}
				++$done;
			}
		} finally {
			TAWO_Queue::unlock();
		}
		$left = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = %s", $map[ $op ] ) );
		if ( 'remove_webp' === $op && 0 === $left ) {
			update_option( 'tawo_cursor', 0, false );
			delete_option( 'tawo_stats' );
			TAWO_Queue::set_state( 'idle' );
		}
		wp_send_json_success(
			array(
				'left' => $left,
				'done' => $done,
			)
		);
	}

	/** A recently converted image, to check that the server really sends WebP. */
	public static function ajax_sample() {
		self::guard();
		global $wpdb;
		$ids  = $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s ORDER BY meta_id DESC LIMIT 30", TAWO_Converter::META ) );
		$base = TAWO_Converter::uploads_base();
		$url  = trailingslashit( wp_get_upload_dir()['baseurl'] );
		foreach ( $ids as $id ) {
			foreach ( TAWO_Converter::attachment_files( (int) $id ) as $file ) {
				if ( file_exists( TAWO_Converter::sidecar( $file ) ) && 0 === strpos( $file, $base ) ) {
					$rel = str_replace( '%2F', '/', rawurlencode( substr( $file, strlen( $base ) ) ) );
					wp_send_json_success(
						array(
							'url'       => $url . $rel,
							'orig_size' => filesize( $file ),
							'webp_size' => filesize( TAWO_Converter::sidecar( $file ) ),
						)
					);
				}
			}
		}
		wp_send_json_error( array( 'message' => 'No converted image yet. Start the optimizer first.' ) );
	}

	/* ---------- screen ---------- */

	public static function render() {
		if ( ! current_user_can( self::CAP ) ) {
			return;
		}
		$s       = TAWO_Settings::all();
		$e       = TAWO_Converter::engines();
		$engine  = TAWO_Converter::webp_engine();
		$mode    = TAWO_Delivery::mode();
		$server  = TAWO_Delivery::server();
		$msg     = isset( $_GET['tawo_msg'] ) ? sanitize_key( wp_unslash( $_GET['tawo_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$modes   = array(
			'auto'     => 'Automatic (recommended)',
			'htaccess' => 'Server rule (.htaccess) – Apache / LiteSpeed',
			'html'     => 'Rewrite image links in the page HTML',
			'off'      => 'Off (only create the files)',
		);
		$labels  = array(
			'htaccess' => 'server rule in wp-content/uploads/.htaccess',
			'html'     => 'rewriting image links in the page HTML',
			'off'      => 'off',
		);
		?>
		<div class="wrap tawo">
			<h1>WebP Optimizer</h1>

			<?php if ( 'saved' === $msg ) : ?>
				<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>
			<?php elseif ( 'saved-quality' === $msg ) : ?>
				<div class="notice notice-warning is-dismissible"><p>Quality changed. New images use it right away. To redo images that are already converted, press <strong>Re-convert all</strong>.</p></div>
			<?php endif; ?>

			<div class="tawo-grid">
				<div class="tawo-card tawo-progress-card">
					<h2>Progress</h2>
					<div class="tawo-state" id="tawo-state">Loading…</div>
					<div class="tawo-bar"><span id="tawo-bar" style="width:0"></span></div>
					<p class="tawo-counts" id="tawo-counts"></p>
					<div class="tawo-stats">
						<div><strong id="tawo-saved">–</strong><span>space saved</span></div>
						<div><strong id="tawo-savedpct">–</strong><span>smaller on average</span></div>
						<div><strong id="tawo-files">–</strong><span>WebP files</span></div>
						<div><strong id="tawo-pending">–</strong><span>new images waiting</span></div>
					</div>
					<p class="tawo-buttons">
						<button type="button" class="button button-primary" data-op="start" id="tawo-start">Start optimizing</button>
						<button type="button" class="button" data-op="pause" id="tawo-pause">Pause</button>
						<button type="button" class="button" data-op="resume" id="tawo-resume">Resume</button>
						<button type="button" class="button" data-op="restart" id="tawo-restart" title="Walk through every image again. Already converted files are skipped quickly.">Scan again</button>
						<button type="button" class="button" data-op="reconvert" id="tawo-reconvert" title="Re-create every WebP file, for example after changing the quality.">Re-convert all</button>
					</p>
					<p class="description">
						<label><input type="checkbox" id="tawo-browser" checked> Work faster while this page is open</label><br>
						When you close this page the work continues in the background, one short batch a minute (<?php echo (int) $s['batch_seconds']; ?> seconds each), so the site never slows down.
					</p>
					<p class="description" id="tawo-cron"></p>
				</div>

				<div class="tawo-card">
					<h2>Server check</h2>
					<table class="tawo-check">
						<tr><th>WebP engine</th><td>
							<?php if ( $engine ) : ?>
								<span class="tawo-ok">✔ <?php echo 'imagick' === $engine ? 'Imagick' : 'GD'; ?> can create WebP</span>
							<?php else : ?>
								<span class="tawo-bad">✘ Neither GD nor Imagick can create WebP on this server</span>
							<?php endif; ?>
						</td></tr>
						<tr><th>Imagick</th><td><?php echo $e['imagick'] ? ( $e['imagick_webp'] ? 'installed, WebP yes' : 'installed, no WebP' ) : 'not installed'; ?></td></tr>
						<tr><th>GD</th><td><?php echo $e['gd'] ? ( $e['gd_webp'] ? 'installed, WebP yes' : 'installed, no WebP' ) : 'not installed'; ?></td></tr>
						<tr><th>PHP memory</th><td><?php echo esc_html( ini_get( 'memory_limit' ) ); ?></td></tr>
						<tr><th>Web server</th><td><?php echo esc_html( $server ); ?></td></tr>
						<tr><th>Serving WebP by</th><td><?php echo esc_html( $labels[ $mode ] ); ?></td></tr>
					</table>
					<p><button type="button" class="button" id="tawo-test">Test that visitors get WebP</button></p>
					<p id="tawo-test-out" class="description"></p>
					<?php if ( 'htaccess' === TAWO_Settings::get( 'delivery' ) && ! TAWO_Delivery::htaccess_writable() ) : ?>
						<p class="tawo-bad">wp-content/uploads/.htaccess is not writable. Use “Rewrite image links in the page HTML” or make the file writable.</p>
					<?php endif; ?>
					<?php if ( 'nginx' === $server ) : ?>
						<details><summary>Optional: Nginx rule (lets old browsers get JPEG automatically)</summary>
							<pre class="tawo-pre"><?php echo esc_html( TAWO_Delivery::nginx_rules() ); ?></pre>
							<p class="description">Ask your host to add this, then switch “Serve WebP by” to “Server rule”.</p>
						</details>
					<?php endif; ?>
				</div>
			</div>

			<div class="tawo-card">
				<h2>Settings</h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="tawo_save">
					<?php wp_nonce_field( 'tawo_save' ); ?>
					<table class="form-table" role="presentation">
						<tr><th><label for="tawo-q">Quality</label></th><td>
							<input type="number" id="tawo-q" name="tawo[quality]" min="30" max="100" value="<?php echo (int) $s['quality']; ?>" class="small-text">
							<p class="description">80 is a good balance for car photos. Lower = smaller files. If a WebP would be bigger than the original, the original is kept.</p>
						</td></tr>
						<tr><th>New images</th><td>
							<label><input type="checkbox" name="tawo[auto_new]" value="1" <?php checked( $s['auto_new'] ); ?>> Convert new uploads and Goo-net importer photos automatically</label>
							<p class="description">They are queued and converted by the next background batch, so the importer is not slowed down.</p>
						</td></tr>
						<tr><th><label for="tawo-d">Serve WebP by</label></th><td>
							<select id="tawo-d" name="tawo[delivery]">
								<?php foreach ( $modes as $k => $label ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $s['delivery'], $k ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description">Automatic uses the server rule on Apache/LiteSpeed and the HTML rewrite elsewhere. Neither one edits your posts, ACF fields or stored links. If the site is behind Cloudflare, choose “Rewrite image links in the page HTML”.</p>
						</td></tr>
						<tr><th>Original files</th><td>
							<label><input type="checkbox" name="tawo[optimize_originals]" value="1" <?php checked( $s['optimize_originals'] ); ?>> Also compress the original JPEG/PNG files</label><br>
							<label><input type="checkbox" name="tawo[keep_backups]" value="1" <?php checked( $s['keep_backups'] ); ?>> Keep a backup copy of each original (in uploads/tawo-backup)</label>
							<p class="description">Off by default. Useful when WebP is not available, or to save disk space. A file is only replaced when it gets at least 5% smaller.</p>
						</td></tr>
						<tr><th>Full-size images</th><td>
							<label><input type="checkbox" name="tawo[skip_full]" value="1" <?php checked( $s['skip_full'] ); ?>> Only convert the resized copies, not the full-size file</label>
						</td></tr>
						<tr><th><label for="tawo-b">Batch length</label></th><td>
							<input type="number" id="tawo-b" name="tawo[batch_seconds]" min="5" max="60" value="<?php echo (int) $s['batch_seconds']; ?>" class="small-text"> seconds per minute
							<p class="description">Lower this if your host complains about CPU use.</p>
						</td></tr>
						<tr><th><label for="tawo-mp">Largest image</label></th><td>
							<input type="number" id="tawo-mp" name="tawo[max_megapixels]" min="5" max="200" value="<?php echo (int) $s['max_megapixels']; ?>" class="small-text"> megapixels
							<p class="description">Bigger images are skipped to protect server memory.</p>
						</td></tr>
					</table>
					<?php submit_button( 'Save settings' ); ?>
				</form>
			</div>

			<div class="tawo-grid">
				<div class="tawo-card">
					<h2>Tools</h2>
					<p><button type="button" class="button" data-tool="delete_backups">Delete backups</button> Frees disk space. The compressed originals stay.</p>
					<p><button type="button" class="button" data-tool="restore">Restore originals</button> Puts back the backed-up JPEG/PNG files and turns original compression off.</p>
					<p><button type="button" class="button button-link-delete" data-tool="remove_webp">Remove all WebP files</button> Undo everything. Visitors get the original images again.</p>
					<p id="tawo-tool-out" class="description"></p>
					<p class="description">Original JPEG/PNG files are never deleted: the site, old browsers and every stored link keep working from them. A WebP copy is also deleted when its image is deleted from the Media Library.</p>
				</div>
				<div class="tawo-card">
					<h2>Recent problems</h2>
					<div id="tawo-log"><p class="description">None.</p></div>
				</div>
			</div>
		</div>
		<?php
	}
}
