<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A small job queue in its own table, so a big crawl is spread over many short cron ticks.
 * Job types: make (model index), list (one list page), detail (one car), image (one photo).
 */
class TGI_Queue {

	const DB_VERSION = '3';

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'tgi_queue';
	}

	/** Goo-net listing id -> vehicle post id (0.10.0): an indexed lookup instead of searching post meta. */
	public static function listings_table() {
		global $wpdb;
		return $wpdb->prefix . 'tgi_listings';
	}

	public static function log_table() {
		global $wpdb;
		return $wpdb->prefix . 'tgi_log';
	}

	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$c = $wpdb->get_charset_collate();
		dbDelta(
			'CREATE TABLE ' . self::table() . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			type varchar(10) NOT NULL,
			url varchar(500) NOT NULL,
			url_hash char(32) NOT NULL,
			make varchar(60) NOT NULL DEFAULT '',
			data longtext NULL,
			status varchar(10) NOT NULL DEFAULT 'pending',
			attempts tinyint(3) unsigned NOT NULL DEFAULT 0,
			run_after datetime NOT NULL,
			created datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY type_url (type,url_hash),
			KEY status_run (status,run_after),
			KEY make_status (make,status)
		) $c;"
		);
		dbDelta(
			'CREATE TABLE ' . self::log_table() . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			created datetime NOT NULL,
			level varchar(10) NOT NULL,
			message text NOT NULL,
			PRIMARY KEY  (id),
			KEY created (created)
		) $c;"
		);
		dbDelta(
			'CREATE TABLE ' . self::listings_table() . " (
			listing_id varchar(32) NOT NULL,
			post_id bigint(20) unsigned NOT NULL,
			PRIMARY KEY  (listing_id),
			KEY post_id (post_id)
		) $c;"
		);
		update_option( 'tgi_db_version', self::DB_VERSION );
	}

	public static function maybe_upgrade() {
		$old = get_option( 'tgi_db_version' );
		if ( $old !== self::DB_VERSION ) {
			self::install();
			if ( $old && version_compare( (string) $old, '2', '<' ) ) {
				TGI_Rotation::backfill(); // 0.9.0: tag waiting jobs with their make.
			}
			TGI_Post_Type::backfill_listings(); // 0.10.0: fill the listing lookup table.
		}
	}

	/** Add a job unless the same type+url is already waiting. Finished jobs are re-opened. */
	public static function push( $type, $url, $data = array(), $delay = 0 ) {
		global $wpdb;
		$now = current_time( 'mysql', true );
		$run = gmdate( 'Y-m-d H:i:s', time() + (int) $delay );
		$wpdb->query(
			$wpdb->prepare(
				'INSERT INTO ' . self::table() . ' (type,url,url_hash,make,data,status,attempts,run_after,created)
				 VALUES (%s,%s,%s,%s,%s,%s,0,%s,%s)
				 ON DUPLICATE KEY UPDATE
				   make = IF(status = %s, make, VALUES(make)),
				   data = IF(status = %s, data, VALUES(data)),
				   attempts = IF(status = %s, attempts, 0),
				   run_after = IF(status = %s, run_after, VALUES(run_after)),
				   status = %s',
				$type,
				$url,
				md5( $url ),
				TGI_Rotation::make_of( $type, $url, (array) $data ),
				wp_json_encode( $data ),
				'pending',
				$run,
				$now,
				'pending',
				'pending',
				'pending',
				'pending',
				'pending'
			)
		);
	}

	/**
	 * Next due jobs. Photos, the start page and re-checks first; new-car work only for the make whose turn it is
	 * (see TGI_Rotation), depth-first so cars appear complete.
	 */
	public static function next( $limit ) {
		return TGI_Rotation::next( $limit );
	}

	public static function done( $id ) {
		global $wpdb;
		$wpdb->update( self::table(), array( 'status' => 'done' ), array( 'id' => $id ) );
	}

	/** Retry later with back-off; give up after 4 tries. */
	public static function fail( $job ) {
		global $wpdb;
		$attempts = (int) $job->attempts + 1;
		$status   = $attempts >= 4 ? 'failed' : 'pending';
		$wpdb->update(
			self::table(),
			array(
				'status'    => $status,
				'attempts'  => $attempts,
				'run_after' => gmdate( 'Y-m-d H:i:s', time() + 600 * $attempts ),
			),
			array( 'id' => $job->id )
		);
	}

	public static function counts() {
		global $wpdb;
		$rows = $wpdb->get_results( 'SELECT type, status, COUNT(*) n FROM ' . self::table() . ' GROUP BY type, status' );
		$out  = array();
		foreach ( (array) $rows as $r ) {
			$out[ $r->type ][ $r->status ] = (int) $r->n;
		}
		return $out;
	}

	public static function due_total() {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . self::table() . " WHERE status = 'pending' AND run_after <= %s", current_time( 'mysql', true ) ) );
	}

	/** Timestamp (UTC) when the next waiting job becomes due, or 0. */
	public static function next_due() {
		global $wpdb;
		$d = $wpdb->get_var( 'SELECT MIN(run_after) FROM ' . self::table() . " WHERE status = 'pending'" );
		return $d ? (int) strtotime( $d . ' UTC' ) : 0;
	}

	public static function pending_total() {
		global $wpdb;
		return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . self::table() . " WHERE status = 'pending'" );
	}

	/** Remove finished jobs older than 7 days, keeping the table small. */
	public static function cleanup() {
		global $wpdb;
		$cut = gmdate( 'Y-m-d H:i:s', time() - 7 * DAY_IN_SECONDS );
		$wpdb->query( $wpdb->prepare( 'DELETE FROM ' . self::table() . " WHERE status IN ('done','failed') AND created < %s", $cut ) );
		$wpdb->query( $wpdb->prepare( 'DELETE FROM ' . self::log_table() . ' WHERE created < %s', gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS ) ) );
	}

	public static function clear_pending() {
		global $wpdb;
		$wpdb->query( 'DELETE FROM ' . self::table() . " WHERE status = 'pending'" );
	}

	public static function log( $message, $level = 'info' ) {
		global $wpdb;
		$wpdb->insert(
			self::log_table(),
			array(
				'created' => current_time( 'mysql', true ),
				'level'   => $level,
				'message' => mb_substr( (string) $message, 0, 2000 ),
			)
		);
	}

	public static function recent_logs( $n = 100 ) {
		global $wpdb;
		return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . self::log_table() . ' ORDER BY id DESC LIMIT %d', $n ) );
	}
}
