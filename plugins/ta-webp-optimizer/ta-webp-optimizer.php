<?php
/**
 * Plugin Name: Trans Asia WebP Optimizer
 * Description: Converts Media Library images (and new Goo-net importer photos) to WebP in small background batches, and serves the WebP copies without changing any image links.
 * Version:     1.0.0
 * Author:      Trans Asia Autos
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * License:     GPL-2.0-or-later
 * Text Domain: ta-webp-optimizer
 */

defined( 'ABSPATH' ) || exit;

define( 'TAWO_VERSION', '1.0.0' );
define( 'TAWO_FILE', __FILE__ );
define( 'TAWO_DIR', plugin_dir_path( __FILE__ ) );
define( 'TAWO_URL', plugin_dir_url( __FILE__ ) );

require_once TAWO_DIR . 'includes/class-tawo-settings.php';
require_once TAWO_DIR . 'includes/class-tawo-converter.php';
require_once TAWO_DIR . 'includes/class-tawo-queue.php';
require_once TAWO_DIR . 'includes/class-tawo-delivery.php';
require_once TAWO_DIR . 'includes/class-tawo-admin.php';

TAWO_Queue::init();
TAWO_Delivery::init();
if ( is_admin() ) {
	TAWO_Admin::init();
}
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once TAWO_DIR . 'includes/class-tawo-cli.php';
	WP_CLI::add_command( 'ta-webp', 'TAWO_CLI' );
}

register_activation_hook( __FILE__, array( 'TAWO_Queue', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'TAWO_Queue', 'deactivate' ) );
