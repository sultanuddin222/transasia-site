<?php
/**
 * Plugin Name: TransAsia Goo-net Importer
 * Description: Imports used-car listings from Goo-net Exchange into a "Vehicles" post type on a schedule, with stock list and car page templates.
 * Version:     0.13.0
 * Author:      TransAsia Autos
 * Requires PHP: 7.4
 * Text Domain: tgi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TGI_VERSION', '0.13.0' );
define( 'TGI_FILE', __FILE__ );
define( 'TGI_DIR', plugin_dir_path( __FILE__ ) );
define( 'TGI_URL', plugin_dir_url( __FILE__ ) );
define( 'TGI_SOURCE_BASE', 'https://www.goo-net-exchange.com' );

require_once TGI_DIR . 'includes/class-tgi-settings.php';
require_once TGI_DIR . 'includes/class-tgi-post-type.php';
require_once TGI_DIR . 'includes/class-tgi-queue.php';
require_once TGI_DIR . 'includes/class-tgi-rotation.php';
require_once TGI_DIR . 'includes/class-tgi-fetcher.php';
require_once TGI_DIR . 'includes/class-tgi-parser.php';
require_once TGI_DIR . 'includes/class-tgi-importer.php';
require_once TGI_DIR . 'includes/class-tgi-cron.php';
require_once TGI_DIR . 'includes/class-tgi-admin.php';
require_once TGI_DIR . 'includes/class-tgi-frontend.php';
require_once TGI_DIR . 'includes/class-tgi-layout.php';
require_once TGI_DIR . 'includes/class-tgi-seo.php';
require_once TGI_DIR . 'includes/class-tgi-health.php';

register_activation_hook( __FILE__, 'tgi_activate' );
register_deactivation_hook( __FILE__, array( 'TGI_Cron', 'unschedule_all' ) );

function tgi_activate() {
	TGI_Queue::install();
	TGI_Post_Type::register();
	flush_rewrite_rules();
	TGI_Health::unlock();
	TGI_Cron::reschedule();
}

add_action( 'plugins_loaded', function () {
	TGI_Queue::maybe_upgrade();
	// v0.4: move installs still on the old speed defaults (4 s pause, 12 jobs) to the new ones.
	if ( version_compare( (string) get_option( 'tgi_settings_version', '0' ), '0.4.0', '<' ) ) {
		$saved = get_option( TGI_Settings::OPTION );
		if ( is_array( $saved ) && 4 === (int) ( $saved['request_delay'] ?? 0 ) && 12 === (int) ( $saved['jobs_per_tick'] ?? 0 ) ) {
			$saved['request_delay'] = 3;
			$saved['jobs_per_tick'] = 25;
			update_option( TGI_Settings::OPTION, $saved );
		}
		update_option( 'tgi_settings_version', '0.4.0', false );
	}
	// v0.12: photos per car 6 for future imports (cars that already have more keep them).
	if ( ! get_option( 'tgi_photos6_012' ) ) {
		update_option( 'tgi_photos6_012', 1, false );
		$saved = get_option( TGI_Settings::OPTION );
		if ( is_array( $saved ) ) {
			$saved['images_per_car'] = 6;
			update_option( TGI_Settings::OPTION, $saved );
		}
	}
	// v0.6: one-time backfill of photos for cars imported before photos were prioritised.
	if ( ! get_option( 'tgi_gallery_backfill_06' ) ) {
		update_option( 'tgi_gallery_backfill_06', 1, false );
		add_action( 'init', array( 'TGI_Importer', 'fill_missing_galleries' ), 99 );
	}
	TGI_Post_Type::init();
	TGI_Cron::init();
	TGI_Admin::init();
	TGI_Frontend::init();
	TGI_Layout::init();
	TGI_SEO::init();
	TGI_Health::init();
} );
