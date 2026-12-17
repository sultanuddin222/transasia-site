<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 * Removes settings, queue flags and the .htaccess block. The WebP files and backups are left on disk
 * on purpose (use Tools > Remove all WebP files before deleting the plugin to remove them too).
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

foreach ( array( 'tawo_settings', 'tawo_state', 'tawo_cursor', 'tawo_force', 'tawo_stats', 'tawo_log', 'tawo_lock' ) as $opt ) {
	delete_option( $opt );
}
delete_transient( 'tawo_total' );
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key IN (%s, %s)", '_tawo_pending', '_tawo' ) );
wp_clear_scheduled_hook( 'tawo_cron' );

$tawo_up = wp_get_upload_dir();
$tawo_ht = trailingslashit( $tawo_up['basedir'] ) . '.htaccess';
if ( file_exists( $tawo_ht ) && is_writable( $tawo_ht ) ) {
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	insert_with_markers( $tawo_ht, 'TA WebP Optimizer', array() );
}
