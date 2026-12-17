<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vehicles > Goo-net Importer: settings, status, logs, and a "Test URL" tool.
 */
class TGI_Admin {

	const SLUG = 'tgi-importer';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_action( 'admin_post_tgi_action', array( __CLASS__, 'handle_action' ) );
	}

	public static function menu() {
		add_submenu_page( 'edit.php?post_type=' . TGI_Post_Type::PT, 'Goo-net Importer', 'Goo-net Importer', 'manage_options', self::SLUG, array( __CLASS__, 'page' ) );
	}

	public static function register_setting() {
		register_setting( 'tgi_settings_group', TGI_Settings::OPTION, array( 'sanitize_callback' => array( 'TGI_Settings', 'sanitize' ) ) );
	}

	private static function url( $tab, $args = array() ) {
		return add_query_arg( array_merge( array( 'post_type' => TGI_Post_Type::PT, 'page' => self::SLUG, 'tab' => $tab ), $args ), admin_url( 'edit.php' ) );
	}

	public static function handle_action() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'tgi_action' );
		$do  = sanitize_key( $_POST['do'] ?? '' );
		$msg = '';
		switch ( $do ) {
			case 'run_now':
				$target = TGI_Settings::clean_targets( wp_unslash( $_POST['target'] ?? '' ) );
				$n      = TGI_Importer::start_run( $target ? explode( "\n", $target ) : null );
				$msg    = $n ? "Run started for $n target(s). The queue is worked through every 5 minutes." : 'Nothing to run: add makes or models first.';
				break;
			case 'reset':
				list( $w, $f ) = TGI_Health::reset();
				TGI_Importer::work();
				$msg = "Queue and locks reset: $w waiting jobs set to run now, $f failed jobs retried, cron rebuilt, and one batch processed. Imported cars were not touched.";
				break;
			case 'fix_urls':
				$n   = TGI_Health::fix_old_urls();
				$msg = $n ? "Fixed $n old /dev link(s) in the importer settings." : 'No old /dev links found in the importer settings.';
				break;
			case 'work_now':
				TGI_Health::unlock();
				delete_transient( 'tgi_worker_lock' );
				TGI_Importer::work();
				$msg = 'Processed one batch. See the log below.';
				break;
			case 'clear_queue':
				TGI_Queue::clear_pending();
				$msg = 'Waiting jobs removed.';
				break;
			case 'unpause':
				delete_transient( 'tgi_paused' );
				delete_option( 'tgi_strikes' );
				$msg = 'Importer resumed.';
				break;
			case 'fill_galleries':
				$n   = TGI_Importer::fill_missing_galleries();
				$msg = $n ? "Queued $n missing photos. They download in the background over the next few minutes." : 'Every car already has all its photos.';
				break;
			case 'refresh_prices':
				TGI_Importer::refresh_rate_and_prices();
				$msg = 'Exchange rate refreshed and all USD prices recalculated.';
				break;
			case 'import_url':
				$url = esc_url_raw( wp_unslash( $_POST['url'] ?? '' ) );
				$html = TGI_Fetcher::get_html( $url, false );
				if ( is_wp_error( $html ) ) {
					$msg = 'Error: ' . $html->get_error_message();
				} else {
					$id  = TGI_Importer::save_car( TGI_Parser::parse_detail( $html, $url ) );
					$msg = is_wp_error( $id ) ? 'Error: ' . $id->get_error_message() : 'Imported as vehicle #' . $id . '. Photos download in the next worker batches.';
				}
				break;
		}
		set_transient( 'tgi_notice_' . get_current_user_id(), $msg, 60 );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : self::url( 'status' ) );
		exit;
	}

	private static function action_button( $do, $label, $extra = '', $class = 'button' ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin:0 6px 6px 0">';
		wp_nonce_field( 'tgi_action' );
		echo '<input type="hidden" name="action" value="tgi_action"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
		echo $extra; // phpcs:ignore -- built from escaped parts by callers.
		echo '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
	}

	public static function page() {
		$tab  = sanitize_key( $_GET['tab'] ?? 'settings' );
		$tabs = array( 'settings' => 'Settings', 'status' => 'Status & logs', 'test' => 'Test a URL' );
		echo '<div class="wrap"><h1>Goo-net Importer</h1>';

		$notice = get_transient( 'tgi_notice_' . get_current_user_id() );
		if ( $notice ) {
			delete_transient( 'tgi_notice_' . get_current_user_id() );
			echo '<div class="notice notice-info is-dismissible"><p>' . esc_html( $notice ) . '</p></div>';
		}
		if ( TGI_Fetcher::is_paused() ) {
			echo '<div class="notice notice-error"><p><strong>Importer paused</strong> after repeated failed requests: ' . esc_html( get_transient( 'tgi_paused' ) ) . '</p></div>';
		}
		if ( defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON ) {
			echo '<div class="notice notice-success"><p>WP-Cron is driven by a server cron. Good.</p></div>';
		} else {
			echo '<div class="notice notice-warning"><p>WP-Cron only runs when someone visits the site. For reliable scraping, add <code>define( \'DISABLE_WP_CRON\', true );</code> to wp-config.php and a server cron every 5 minutes: <code>*/5 * * * * wget -q -O - ' . esc_html( site_url( 'wp-cron.php?doing_wp_cron' ) ) . ' &gt;/dev/null 2&gt;&amp;1</code></p></div>';
		}

		echo '<h2 class="nav-tab-wrapper">';
		foreach ( $tabs as $k => $label ) {
			echo '<a class="nav-tab' . ( $k === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( self::url( $k ) ) . '">' . esc_html( $label ) . '</a>';
		}
		echo '</h2>';

		if ( 'status' === $tab ) {
			self::tab_status();
		} elseif ( 'test' === $tab ) {
			self::tab_test();
		} else {
			self::tab_settings();
		}
		echo '</div>';
	}

	private static function tab_settings() {
		$s = TGI_Settings::all();
		$n = TGI_Settings::OPTION;
		$f = function ( $key ) use ( $n ) {
			return esc_attr( $n . '[' . $key . ']' );
		};
		$c    = TGI_Queue::counts();
		$cars = (int) wp_count_posts( TGI_Post_Type::PT )->publish;
		echo '<div style="background:#fff;border:1px solid #c3c4c7;border-left:4px solid #1b2a6b;padding:14px 18px;margin:16px 0;max-width:900px">';
		echo '<p style="margin:0 0 8px;font-size:14px"><strong>Status:</strong> ' . ( $s['enabled'] ? 'Automatic scraping is <strong style="color:#008a20">ON</strong>' : 'Automatic scraping is <strong style="color:#b32d2e">OFF</strong>' );
		echo ' &middot; ' . $cars . ' vehicles imported &middot; ' . (int) TGI_Queue::pending_total() . ' pages/photos waiting';
		echo ' &middot; last run started: ' . esc_html( get_option( 'tgi_last_run_started', 'never' ) ) . '</p>';
		$h = TGI_Health::summary();
		echo '<p style="margin:0 0 10px;color:' . ( $h['ok'] ? '#1d2327' : '#b32d2e' ) . '"><strong>' . ( $h['ok'] ? 'Worker:' : 'Needs attention:' ) . '</strong> ' . esc_html( $h['text'] ) . '</p>';
		self::action_button( 'run_now', 'Start scraping now', '', 'button button-primary' );
		self::action_button( 'work_now', 'Process one batch now' );
		self::action_button( 'reset', 'Reset queue and locks' );
		echo '<span class="description">Cars appear a few at a time; the first ones usually show within a few minutes. Progress is under Status &amp; logs.</span></div>';
		?>
		<form method="post" action="options.php">
			<?php settings_fields( 'tgi_settings_group' ); ?>
			<h2>What to scrape</h2>
			<table class="form-table">
				<tr><th>Scraping</th><td><label><input type="checkbox" name="<?php echo $f( 'enabled' ); ?>" value="1" <?php checked( $s['enabled'] ); ?>> Turn on scheduled scraping</label></td></tr>
				<tr><th>Makes and models</th><td>
					<textarea name="<?php echo $f( 'targets' ); ?>" rows="10" cols="40" class="code"><?php echo esc_textarea( $s['targets'] ); ?></textarea>
					<p class="description"><strong>Leave empty to import every make on Goo-net.</strong> To narrow it down, list one per line as spelled in Goo-net URLs: <code>TOYOTA</code> imports every Toyota model; <code>TOYOTA/LAND_CRUISER_PRADO</code> imports one model.</p>
				</td></tr>
				<tr><th>Extra makes</th><td>
					<textarea name="<?php echo $f( 'extra_makes' ); ?>" rows="4" cols="40" class="code" placeholder="MITSUBISHI_FUSO"><?php echo esc_textarea( $s['extra_makes'] ); ?></textarea>
					<p class="description">Only needed if a make on Goo-net is missing from the "Cars per make" table. One per line, spelled as in the Goo-net address <code>/usedcars/MAKE/</code>. Added to every full run. About 80 makes are already built in.</p>
				</td></tr>
			</table>

			<h2>Schedule</h2>
			<table class="form-table">
				<tr><th>Scrape every</th><td>
					<select name="<?php echo $f( 'schedule' ); ?>">
						<option value="tgi_hourly" <?php selected( $s['schedule'], 'tgi_hourly' ); ?>>1 hour</option>
						<option value="tgi_2hours" <?php selected( $s['schedule'], 'tgi_2hours' ); ?>>2 hours</option>
						<option value="daily" <?php selected( $s['schedule'], 'daily' ); ?>>Day</option>
					</select>
					&nbsp; Daily start time <input type="time" name="<?php echo $f( 'start_time' ); ?>" value="<?php echo esc_attr( $s['start_time'] ); ?>">
					<p class="description">Each run lists all chosen models and queues new cars. The queue is then worked through every 5 minutes. If a run's queue is still large when the next one is due, the next run is skipped.</p>
				</td></tr>
				<tr><th>Keep going</th><td><label><input type="checkbox" name="<?php echo $f( 'continuous' ); ?>" value="1" <?php checked( $s['continuous'] ); ?>> Start the next round as soon as the queue is empty</label>
					<p class="description">Recommended. Without it, a finished run waits for the next scheduled time above (for example tomorrow at the daily start time). At most one automatic start every 30 minutes.</p></td></tr>
				<tr><th>Pause between requests</th><td><input type="number" min="2" max="30" name="<?php echo $f( 'request_delay' ); ?>" value="<?php echo esc_attr( $s['request_delay'] ); ?>"> seconds</td></tr>
				<tr><th>Jobs per 5-minute batch</th><td><input type="number" min="1" max="60" name="<?php echo $f( 'jobs_per_tick' ); ?>" value="<?php echo esc_attr( $s['jobs_per_tick'] ); ?>">
					<p class="description">Pages or photos fetched per batch. 12 with a 4 second pause is about 140 per hour.</p></td></tr>
				<tr><th>Photos per car</th><td><select name="<?php echo $f( 'images_per_car' ); ?>">
					<?php
					$cur = (int) $s['images_per_car'];
					for ( $i = 1; $i <= 30; $i++ ) {
						echo '<option value="' . $i . '"' . selected( $cur, $i, false ) . '>' . $i . '</option>';
					}
					echo '<option value="0"' . selected( $cur, 0, false ) . '>No limit</option>';
					?>
					</select> <span class="description">Default 6. Applies to cars imported from now on; cars that already have more photos keep them.</span></td></tr>
				<tr><th>Re-check known cars after</th><td><input type="number" min="1" max="60" name="<?php echo $f( 'refresh_days' ); ?>" value="<?php echo esc_attr( $s['refresh_days'] ); ?>"> days</td></tr>
				<tr><th>Cars per make per round</th><td><input type="number" min="1" max="10000" name="<?php echo $f( 'per_make_cap' ); ?>" value="<?php echo esc_attr( $s['per_make_cap'] ); ?>">
					<p class="description">Default 100. New cars are imported for one make until it has this many, then the next make gets its turn. When every make has had its turn, the importer goes round again and adds the next 100 for each make (200, 300, ...). Cars already imported count, and no car is imported twice. Photos and re-checks of cars you already have are never held back.</p></td></tr>
				<tr><th>Most cars per make</th><td><input type="number" min="0" max="100000" name="<?php echo $f( 'per_make_max' ); ?>" value="<?php echo esc_attr( $s['per_make_max'] ); ?>"> <span class="description">0 = no limit (keep going round). Existing cars above this number are kept, never deleted.</span></td></tr>
			</table>

			<h2>Price (shown in USD only)</h2>
			<table class="form-table">
				<tr><th>Exchange rate</th><td>
					<label><input type="radio" name="<?php echo $f( 'rate_mode' ); ?>" value="auto" <?php checked( $s['rate_mode'], 'auto' ); ?>> Automatic daily rate</label>
					(now <?php echo esc_html( number_format( TGI_Importer::jpy_per_usd(), 2 ) ); ?> JPY per USD<?php echo get_option( 'tgi_rate_updated' ) ? ', updated ' . esc_html( get_option( 'tgi_rate_updated' ) ) : ''; ?>)<br>
					<label><input type="radio" name="<?php echo $f( 'rate_mode' ); ?>" value="manual" <?php checked( $s['rate_mode'], 'manual' ); ?>> Fixed rate:</label>
					<input type="number" step="0.01" name="<?php echo $f( 'manual_rate' ); ?>" value="<?php echo esc_attr( $s['manual_rate'] ); ?>"> JPY per 1 USD (also the fallback)
				</td></tr>
				<tr><th>Markup</th><td>
					<input type="number" step="0.01" name="<?php echo $f( 'markup_value' ); ?>" value="<?php echo esc_attr( $s['markup_value'] ); ?>">
					<select name="<?php echo $f( 'markup_type' ); ?>">
						<option value="fixed" <?php selected( $s['markup_type'], 'fixed' ); ?>>USD added</option>
						<option value="percent" <?php selected( $s['markup_type'], 'percent' ); ?>>% added</option>
					</select>
				</td></tr>
				<tr><th>Round to nearest</th><td>$ <input type="number" min="1" name="<?php echo $f( 'round_to' ); ?>" value="<?php echo esc_attr( $s['round_to'] ); ?>"></td></tr>
			</table>

			<h2>Contact buttons on car pages</h2>
			<table class="form-table">
				<tr><th>WhatsApp number</th><td><input type="text" name="<?php echo $f( 'whatsapp' ); ?>" value="<?php echo esc_attr( $s['whatsapp'] ); ?>" placeholder="923001234567"> <span class="description">International format, digits only</span></td></tr>
				<tr><th>Sales phone</th><td><input type="text" name="<?php echo $f( 'sales_phone' ); ?>" value="<?php echo esc_attr( $s['sales_phone'] ); ?>"></td></tr>
				<tr><th>Enquiry email</th><td><input type="email" name="<?php echo $f( 'enquiry_email' ); ?>" value="<?php echo esc_attr( $s['enquiry_email'] ); ?>"> <span class="description">Also gets importer alerts</span></td></tr>
			</table>

			<h2>SEO title and description (every car)</h2>
			<table class="form-table">
				<tr><th>SEO title</th><td><input type="text" class="large-text" name="<?php echo $f( 'seo_title' ); ?>" value="<?php echo esc_attr( $s['seo_title'] ); ?>" placeholder="<?php echo esc_attr( TGI_SEO::default_title() ); ?>"></td></tr>
				<tr><th>Meta description</th><td><textarea class="large-text" rows="3" name="<?php echo $f( 'seo_desc' ); ?>" placeholder="<?php echo esc_attr( TGI_SEO::default_desc() ); ?>"><?php echo esc_textarea( $s['seo_desc'] ); ?></textarea>
					<p class="description">Leave empty to use the grey example. Placeholders: <code>{year} {make} {model} {grade} {title} {price} {mileage} {engine} {fuel} {transmission} {steering} {body} {colour} {stock} {site}</code>. Parts with missing data are left out automatically. Works with Yoast SEO; if you type an SEO title or description for one car in its Yoast box, yours is used for that car.</p>
					<?php
					$sample = get_posts( array( 'post_type' => TGI_Post_Type::PT, 'numberposts' => 1, 'fields' => 'ids' ) );
					if ( $sample ) {
						echo '<p><strong>Preview</strong> (' . esc_html( get_the_title( $sample[0] ) ) . '):<br><span style="color:#1a0dab;font-size:16px">' . esc_html( TGI_SEO::title_for( $sample[0] ) ) . '</span><br><span style="color:#4d5156">' . esc_html( TGI_SEO::desc_for( $sample[0] ) ) . '</span></p>';
					}
					?>
				</td></tr>
			</table>

			<h2>Stock list address</h2>
			<table class="form-table">
				<tr><th>Stock list URL</th><td><code><?php echo esc_html( home_url( '/' ) ); ?></code><input type="text" name="<?php echo $f( 'stock_slug' ); ?>" value="<?php echo esc_attr( $s['stock_slug'] ); ?>" style="width:140px"><code>/</code>
					<p class="description">Default <code>cars</code>. Old links to <code>/stock/</code> redirect here automatically. If you also have a normal Page with this slug, the stock list takes its place.</p></td></tr>
			</table>

			<h2>Site header and footer</h2>
			<table class="form-table">
				<tr><th>Header &amp; footer</th><td><label><input type="checkbox" name="<?php echo $f( 'header_footer' ); ?>" value="1" <?php checked( $s['header_footer'] ); ?>> Show the TransAsia header and footer on every page</label>
					<p class="description">Turn off only if you build your own header/footer with Elementor Pro Theme Builder. Edit the menus in <a href="<?php echo esc_url( admin_url( 'nav-menus.php?action=locations' ) ); ?>">Appearance &gt; Menus &gt; Manage locations</a> ("TransAsia: ..."). Until a menu is assigned, the header shows your top makes.</p></td></tr>
				<tr><th>Logo URL</th><td><input type="url" class="regular-text" name="<?php echo $f( 'logo_url' ); ?>" value="<?php echo esc_attr( $s['logo_url'] ); ?>" placeholder="https://.../logo.png">
					<p class="description">Upload your logo in Media, copy its URL here. A transparent PNG or SVG looks best on the navy bar. Empty = the theme's Site Logo, or the text "TranAsia Autos".</p></td></tr>
				<tr><th>Footer text</th><td><textarea name="<?php echo $f( 'footer_about' ); ?>" rows="3" cols="60"><?php echo esc_textarea( $s['footer_about'] ); ?></textarea></td></tr>
				<tr><th>Facebook URL</th><td><input type="url" class="regular-text" name="<?php echo $f( 'social_facebook' ); ?>" value="<?php echo esc_attr( $s['social_facebook'] ); ?>"></td></tr>
				<tr><th>Instagram URL</th><td><input type="url" class="regular-text" name="<?php echo $f( 'social_instagram' ); ?>" value="<?php echo esc_attr( $s['social_instagram'] ); ?>"></td></tr>
				<tr><th>YouTube URL</th><td><input type="url" class="regular-text" name="<?php echo $f( 'social_youtube' ); ?>" value="<?php echo esc_attr( $s['social_youtube'] ); ?>"></td></tr>
				<tr><th>Newsletter subscribers</th><td><?php $subs = (array) get_option( 'tgi_subscribers', array() ); echo $subs ? '<textarea readonly rows="4" cols="60">' . esc_textarea( implode( "\n", $subs ) ) . '</textarea>' : 'None yet.'; ?></td></tr>
			</table>

			<h2>Advanced</h2>
			<table class="form-table">
				<tr><th>User-Agent (advanced)</th><td><input type="text" class="regular-text" name="<?php echo $f( 'user_agent' ); ?>" value="<?php echo esc_attr( $s['user_agent'] ); ?>" placeholder="<?php echo esc_attr( TGI_Fetcher::user_agent() ); ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<?php
	}

	private static function tab_status() {
		$next = wp_next_scheduled( 'tgi_scrape_run' );
		echo '<h2>Status</h2><table class="widefat striped" style="max-width:800px"><tbody>';
		echo '<tr><th>Scheduled scraping</th><td>' . ( TGI_Settings::get( 'enabled' ) ? 'On' : 'Off' ) . '</td></tr>';
		echo '<tr><th>Next scrape run</th><td>' . ( $next ? esc_html( wp_date( 'Y-m-d H:i', $next ) ) : '&mdash;' ) . '</td></tr>';
		echo '<tr><th>Last run started</th><td>' . esc_html( get_option( 'tgi_last_run_started', '—' ) ) . '</td></tr>';
		echo '<tr><th>Vehicles</th><td>' . (int) wp_count_posts( TGI_Post_Type::PT )->publish . ' published</td></tr>';
		$h    = TGI_Health::summary();
		$tick = wp_next_scheduled( 'tgi_worker_tick' );
		echo '<tr><th>Worker (every 5 min)</th><td style="color:' . ( $h['ok'] ? 'inherit' : '#b32d2e' ) . '">' . esc_html( $h['text'] ) . '</td></tr>';
		echo '<tr><th>Next worker batch</th><td>' . ( $tick ? esc_html( wp_date( 'Y-m-d H:i', $tick ) ) . ( $tick < time() - 10 * MINUTE_IN_SECONDS ? ' <strong style="color:#b32d2e">(overdue: cron is not reaching WordPress)</strong>' : '' ) : '&mdash;' ) . '</td></tr>';
		echo '<tr><th>Server cron URL</th><td><code>' . esc_html( site_url( 'wp-cron.php?doing_wp_cron' ) ) . '</code></td></tr>';
		echo '<tr><th>Stock list</th><td><a href="' . esc_url( get_post_type_archive_link( TGI_Post_Type::PT ) ) . '" target="_blank">' . esc_html( get_post_type_archive_link( TGI_Post_Type::PT ) ) . '</a></td></tr>';
		echo '</tbody></table>';

		$rot = TGI_Rotation::state();
		$rule = (int) TGI_Rotation::cap() . ' new cars per make per round' . ( TGI_Rotation::max() ? ', at most ' . (int) TGI_Rotation::max() . ' in total' : '' );
		if ( $rot['target'] ) {
			echo '<h2>Cars per make</h2><p>This round: up to <strong>' . (int) $rot['target'] . '</strong> cars per make (' . esc_html( $rule ) . '). Importing now: <strong>' . esc_html( $rot['active'] ? $rot['active'] : 'no make (only photos and re-checks)' ) . '</strong>.</p>';
		} else {
			echo '<h2>Cars per make</h2><p>' . esc_html( $rule ) . '. No make has work queued right now' . ( TGI_Settings::get( 'continuous' ) && TGI_Settings::get( 'enabled' ) ? '; the next round starts by itself within a few minutes (at most once every 30 minutes).' : '; press "Run now" or wait for the next scheduled run.' ) . '</p>';
		}
		if ( $rot['makes'] ) {
			echo '<table class="widefat striped" style="max-width:800px"><thead><tr><th>Make</th><th>Cars imported</th><th>Jobs queued</th><th>State</th></tr></thead><tbody>';
			foreach ( $rot['makes'] as $mk => $m ) {
				echo '<tr' . ( 'importing' === $m['state'] ? ' style="font-weight:600"' : '' ) . '><td>' . esc_html( $mk ) . '</td><td>' . (int) $m['cars'] . '</td><td>' . (int) $m['pending'] . '</td><td>' . esc_html( TGI_Rotation::state_label( $m['state'] ) ) . '</td></tr>';
			}
			echo '</tbody></table>';
		}

		echo '<h2>Queue</h2><table class="widefat striped" style="max-width:800px"><thead><tr><th>Job</th><th>Waiting</th><th>Done (7 days)</th><th>Failed</th></tr></thead><tbody>';
		$c = TGI_Queue::counts();
		foreach ( array( 'root' => 'Start page (list of makes)', 'make' => 'Make pages', 'list' => 'List pages', 'detail' => 'Car pages', 'image' => 'Photos' ) as $k => $label ) {
			echo '<tr><td>' . esc_html( $label ) . '</td><td>' . (int) ( $c[ $k ]['pending'] ?? 0 ) . '</td><td>' . (int) ( $c[ $k ]['done'] ?? 0 ) . '</td><td>' . (int) ( $c[ $k ]['failed'] ?? 0 ) . '</td></tr>';
		}
		echo '</tbody></table><p>';

		self::action_button( 'run_now', 'Run now (all targets)', '', 'button button-primary' );
		self::action_button( 'run_now', 'Run one target', '<input type="text" name="target" placeholder="TOYOTA/HIACE_VAN" style="margin-right:4px">' );
		self::action_button( 'work_now', 'Process one batch now' );
		self::action_button( 'fill_galleries', 'Fill missing photos' );
		self::action_button( 'refresh_prices', 'Refresh rate and prices' );
		self::action_button( 'clear_queue', 'Clear waiting jobs' );
		self::action_button( 'reset', 'Reset queue and locks', '', 'button button-primary' );
		self::action_button( 'fix_urls', 'Fix old /dev links in settings' );
		if ( TGI_Fetcher::is_paused() ) {
			self::action_button( 'unpause', 'Resume importer', '', 'button button-primary' );
		}
		echo '</p>';

		echo '<h2>Log (last 100)</h2><table class="widefat striped"><thead><tr><th style="width:160px">Time (UTC)</th><th style="width:80px">Level</th><th>Message</th></tr></thead><tbody>';
		foreach ( (array) TGI_Queue::recent_logs( 100 ) as $l ) {
			$color = 'error' === $l->level ? '#b32d2e' : ( 'warning' === $l->level ? '#996800' : 'inherit' );
			echo '<tr><td>' . esc_html( $l->created ) . '</td><td style="color:' . esc_attr( $color ) . '">' . esc_html( $l->level ) . '</td><td>' . esc_html( $l->message ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}

	private static function tab_test() {
		$url = isset( $_GET['url'] ) ? esc_url_raw( wp_unslash( $_GET['url'] ) ) : '';
		?>
		<p>Paste a Goo-net Exchange car page or model list page to see what the importer reads from it. Nothing is saved unless you click Import.</p>
		<form method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">
			<input type="hidden" name="post_type" value="<?php echo esc_attr( TGI_Post_Type::PT ); ?>">
			<input type="hidden" name="page" value="<?php echo esc_attr( self::SLUG ); ?>">
			<input type="hidden" name="tab" value="test">
			<input type="url" name="url" class="large-text" value="<?php echo esc_attr( $url ); ?>" placeholder="https://www.goo-net-exchange.com/usedcars/NISSAN/SKYLINE/700020954530261129001/">
			<?php submit_button( 'Test', 'secondary', '', false ); ?>
		</form>
		<?php
		if ( ! $url ) {
			return;
		}
		$html = TGI_Fetcher::get_html( $url, false );
		if ( is_wp_error( $html ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $html->get_error_message() ) . '</p></div>';
			return;
		}
		echo '<p>Fetched ' . esc_html( size_format( strlen( $html ) ) ) . ' of HTML.</p>';

		if ( preg_match( TGI_Parser::DETAIL_RE, $url ) ) {
			$car = TGI_Parser::parse_detail( $html, $url );
			$car['price_usd (calculated)'] = TGI_Importer::usd_price( $car['price_fob_jpy'] );
			echo '<h2>Car page result</h2><table class="widefat striped" style="max-width:1000px"><tbody>';
			foreach ( $car as $k => $v ) {
				if ( is_array( $v ) ) {
					$v = count( $v ) . ' found' . ( $v ? ":\n" . implode( "\n", array_slice( $v, 0, 40 ) ) : '' );
				}
				$empty = ( '' === (string) $v || null === $v );
				echo '<tr><th style="width:220px">' . esc_html( $k ) . '</th><td' . ( $empty ? ' style="color:#b32d2e"' : '' ) . '>' . ( $empty ? 'not found' : nl2br( esc_html( (string) $v ) ) ) . '</td></tr>';
			}
			echo '</tbody></table><p>';
			self::action_button( 'import_url', 'Import this car', '<input type="hidden" name="url" value="' . esc_attr( $url ) . '">', 'button button-primary' );
			echo '</p>';
		} else {
			$parts = explode( '/', trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' ) );
			if ( 2 === count( $parts ) && 'usedcars' === $parts[0] ) {
				$models = TGI_Parser::parse_make_page( $html, strtoupper( $parts[1] ) );
				echo '<h2>Make page: ' . count( $models ) . ' models found</h2><p>' . esc_html( implode( ', ', array_keys( $models ) ) ) . '</p>';
			}
			$res = TGI_Parser::parse_list_page( $html, $url, 1 );
			echo '<h2>List page: ' . count( $res['cars'] ) . ' cars found</h2>';
			echo '<p>Next page link: ' . ( $res['next'] ? esc_html( $res['next'] ) : '<span style="color:#b32d2e">not found</span>' ) . '</p><ul>';
			foreach ( array_slice( $res['cars'], 0, 30, true ) as $car_url ) {
				echo '<li><a href="' . esc_url( self::url( 'test', array( 'url' => $car_url ) ) ) . '">' . esc_html( $car_url ) . '</a></li>';
			}
			echo '</ul>';
		}
	}
}
