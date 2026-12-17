<?php
/**
 * Background work in small, time-limited batches.
 *
 * Two sources of work:
 *  1. "New" images: every JPEG/PNG whose metadata is saved (normal uploads, Goo-net importer photos,
 *     regenerated thumbnails) gets a `_tawo_pending` flag. No change to the importer is needed.
 *  2. The bulk pass over existing images: walks attachment ids upwards from a saved cursor, so it can
 *     pause, resume and survive timeouts without a queue table.
 *
 * WP-Cron runs one batch a minute (default 20 seconds of work). The admin screen can run extra
 * batches while it is open. A lock stops two batches from running at once.
 */

defined( 'ABSPATH' ) || exit;

class TAWO_Queue {

	const CRON         = 'tawo_cron';
	const META_PENDING = '_tawo_pending';
	const LOCK         = 'tawo_lock';

	public static function init() {
		add_filter( 'cron_schedules', array( __CLASS__, 'schedules' ) );
		add_action( self::CRON, array( __CLASS__, 'cron' ) );
		add_action( 'init', array( __CLASS__, 'ensure_cron' ) );
		add_filter( 'wp_update_attachment_metadata', array( __CLASS__, 'flag_new' ), 99, 2 );
		add_action( 'delete_attachment', array( __CLASS__, 'on_delete' ), 5 );
	}

	public static function schedules( $s ) {
		$s['tawo_minute'] = array(
			'interval' => 60,
			'display'  => 'Every minute (WebP optimizer)',
		);
		return $s;
	}

	public static function ensure_cron() {
		if ( ! wp_next_scheduled( self::CRON ) ) {
			wp_schedule_event( time() + 30, 'tawo_minute', self::CRON );
		}
	}

	public static function activate() {
		add_option( 'tawo_state', 'idle', '', false );
		add_option( 'tawo_cursor', 0, '', false );
		add_option( TAWO_Settings::OPTION, TAWO_Settings::defaults(), '', false );
		self::ensure_cron();
		TAWO_Delivery::sync_htaccess();
	}

	public static function deactivate() {
		wp_clear_scheduled_hook( self::CRON );
		delete_option( self::LOCK );
		TAWO_Delivery::remove_htaccess();
	}

	/* ---------- state ---------- */

	public static function state() {
		return (string) get_option( 'tawo_state', 'idle' );
	}

	public static function set_state( $state ) {
		update_option( 'tawo_state', $state, false );
	}

	public static function cursor() {
		return (int) get_option( 'tawo_cursor', 0 );
	}

	/** start | pause | resume | restart | reconvert */
	public static function control( $action ) {
		switch ( $action ) {
			case 'start':
			case 'resume':
				self::set_state( 'running' );
				break;
			case 'pause':
				self::set_state( 'paused' );
				break;
			case 'restart': // Scan everything again; files already converted are skipped quickly.
				update_option( 'tawo_cursor', 0, false );
				update_option( 'tawo_force', 0, false );
				self::set_state( 'running' );
				break;
			case 'reconvert': // Re-create every WebP copy (after changing quality).
				update_option( 'tawo_cursor', 0, false );
				update_option( 'tawo_force', 1, false );
				self::set_state( 'running' );
				break;
		}
		delete_transient( 'tawo_total' );
	}

	/* ---------- hooks ---------- */

	/** Flag a new or changed image for conversion. Cheap: one postmeta row. */
	public static function flag_new( $data, $id ) {
		if ( ! TAWO_Settings::get( 'auto_new' ) ) {
			return $data;
		}
		$mime = get_post_mime_type( $id );
		if ( in_array( $mime, array( 'image/jpeg', 'image/png' ), true ) ) {
			add_post_meta( $id, self::META_PENDING, 1, true );
		}
		return $data;
	}

	public static function on_delete( $id ) {
		$prev = get_post_meta( $id, TAWO_Converter::META, true );
		TAWO_Converter::remove_webp( $id );
		TAWO_Converter::delete_backups( $id );
		self::stats_apply( $prev, array() );
	}

	/* ---------- lock ---------- */

	public static function lock( $seconds ) {
		if ( add_option( self::LOCK, time() + $seconds + 30, '', false ) ) {
			return true;
		}
		$until = (int) get_option( self::LOCK );
		if ( $until < time() ) { // Stale lock from a batch that died.
			delete_option( self::LOCK );
			return add_option( self::LOCK, time() + $seconds + 30, '', false );
		}
		return false;
	}

	public static function unlock() {
		delete_option( self::LOCK );
	}

	public static function is_locked() {
		return (int) get_option( self::LOCK ) >= time();
	}

	/* ---------- work ---------- */

	public static function cron() {
		self::batch( (int) TAWO_Settings::get( 'batch_seconds' ), 'cron' );
	}

	protected static function pending_ids( $limit ) {
		global $wpdb;
		return array_map(
			'intval',
			$wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s ORDER BY post_id ASC LIMIT %d", self::META_PENDING, $limit ) )
		);
	}

	protected static function backlog_ids( $after, $limit ) {
		global $wpdb;
		return array_map(
			'intval',
			$wpdb->get_col(
				$wpdb->prepare(
					"SELECT ID FROM {$wpdb->posts} WHERE ID > %d AND post_type = 'attachment' AND post_mime_type IN ('image/jpeg','image/png') ORDER BY ID ASC LIMIT %d",
					$after,
					$limit
				)
			)
		);
	}

	protected static function memory_high() {
		$limit = wp_convert_hr_to_bytes( (string) ini_get( 'memory_limit' ) );
		return $limit > 0 && memory_get_usage( true ) > $limit * 0.75;
	}

	/**
	 * Run one batch for up to $seconds. Returns a summary for the admin screen / CLI.
	 */
	public static function batch( $seconds, $source = 'cron' ) {
		$seconds = max( 3, (int) $seconds );
		$state   = self::state();
		$sum     = array(
			'ran' => false,
			'processed' => 0,
			'state' => $state,
			'reason' => '',
		);

		if ( 'paused' === $state ) {
			$sum['reason'] = 'paused';
			return $sum;
		}
		if ( ! TAWO_Converter::can_webp() && ! TAWO_Settings::get( 'optimize_originals' ) ) {
			$sum['reason'] = 'no-engine';
			return $sum;
		}
		if ( ! self::lock( $seconds ) ) {
			$sum['reason'] = 'locked';
			return $sum;
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( $seconds + 60 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		ignore_user_abort( true );

		$sum['ran'] = true;
		$deadline   = microtime( true ) + $seconds;
		$force      = (bool) get_option( 'tawo_force', 0 );

		try {
			while ( microtime( true ) < $deadline && ! self::memory_high() ) {
				// New uploads first, so fresh importer photos are fast; then the bulk pass.
				$ids  = self::pending_ids( 10 );
				$from = 'pending';
				if ( ! $ids && 'running' === $state ) {
					$ids  = self::backlog_ids( self::cursor(), 10 );
					$from = 'backlog';
					if ( ! $ids ) {
						self::set_state( 'done' );
						update_option( 'tawo_force', 0, false );
						$stats             = self::stats();
						$stats['finished'] = time();
						update_option( 'tawo_stats', $stats, false );
						$state = 'done';
						break;
					}
				}
				if ( ! $ids ) {
					break;
				}
				foreach ( $ids as $id ) {
					if ( microtime( true ) >= $deadline || self::memory_high() ) {
						break 2;
					}
					// Pause pressed while this batch runs: stop at the next image.
					wp_cache_delete( 'tawo_state', 'options' );
					if ( 'paused' === self::state() ) {
						$sum['state'] = 'paused';
						break 2;
					}
					self::process_one( $id, 'backlog' === $from && $force );
					if ( 'pending' === $from ) {
						delete_post_meta( $id, self::META_PENDING );
					} else {
						update_option( 'tawo_cursor', $id, false );
					}
					++$sum['processed'];
				}
			}
		} finally {
			$stats             = self::stats();
			$stats['last_run'] = time();
			$stats['last_src'] = $source;
			update_option( 'tawo_stats', $stats, false );
			self::unlock();
		}
		$sum['state'] = self::state();
		return $sum;
	}

	/** Convert one attachment and keep the running totals right. */
	public static function process_one( $id, $force = false ) {
		$prev = get_post_meta( $id, TAWO_Converter::META, true );
		$res  = TAWO_Converter::process_attachment( $id, $force );
		self::stats_apply( $prev, $res );
		if ( 'error' === $res['status'] || ! empty( $res['errors'] ) ) {
			self::log( $id, implode( ' | ', $res['errors'] ) );
		}
		return $res;
	}

	/* ---------- stats ---------- */

	public static function stats() {
		$s = get_option( 'tawo_stats', array() );
		return wp_parse_args(
			is_array( $s ) ? $s : array(),
			array(
				'done'     => 0,
				'skipped'  => 0,
				'error'    => 0,
				'files'    => 0,
				'before'   => 0,
				'after'    => 0,
				'last_run' => 0,
				'last_src' => '',
				'finished' => 0,
			)
		);
	}

	/** Swap an attachment's old result for its new one in the totals. */
	public static function stats_apply( $prev, $next ) {
		$s = self::stats();
		foreach ( array( array( $prev, -1 ), array( $next, 1 ) ) as $pair ) {
			list( $r, $sign ) = $pair;
			if ( ! is_array( $r ) || empty( $r['status'] ) ) {
				continue;
			}
			if ( isset( $s[ $r['status'] ] ) ) {
				$s[ $r['status'] ] = max( 0, $s[ $r['status'] ] + $sign );
			}
			$s['files']  = max( 0, $s['files'] + $sign * (int) $r['files'] );
			$s['before'] = max( 0, $s['before'] + $sign * (int) $r['before'] );
			$s['after']  = max( 0, $s['after'] + $sign * (int) $r['after'] );
		}
		update_option( 'tawo_stats', $s, false );
	}

	public static function log( $id, $msg ) {
		$log = get_option( 'tawo_log', array() );
		$log = is_array( $log ) ? $log : array();
		array_unshift(
			$log,
			array(
				'id' => (int) $id,
				'msg' => substr( (string) $msg, 0, 300 ),
				't' => time(),
			)
		);
		update_option( 'tawo_log', array_slice( $log, 0, 30 ), false );
	}

	/** Total JPEG/PNG attachments (cached 10 minutes). */
	public static function total() {
		$t = get_transient( 'tawo_total' );
		if ( false === $t ) {
			global $wpdb;
			$t = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_mime_type IN ('image/jpeg','image/png')" );
			set_transient( 'tawo_total', $t, 10 * MINUTE_IN_SECONDS );
		}
		return (int) $t;
	}

	/** Images still ahead of the bulk-pass cursor. */
	public static function remaining() {
		global $wpdb;
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->posts} WHERE ID > %d AND post_type = 'attachment' AND post_mime_type IN ('image/jpeg','image/png')",
				self::cursor()
			)
		);
	}

	public static function pending_count() {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = %s", self::META_PENDING ) );
	}

	/** Everything the progress screen shows. */
	public static function status() {
		$s         = self::stats();
		$total     = self::total();
		$remaining = self::remaining();
		$state     = self::state();
		if ( 'idle' === $state ) {
			$remaining = $total;
		}
		if ( 'done' === $state ) {
			$remaining = 0;
		}
		$next = wp_next_scheduled( self::CRON );
		return array(
			'state'      => $state,
			'total'      => $total,
			'remaining'  => min( $total, $remaining ),
			'pending'    => self::pending_count(),
			'percent'    => $total ? round( 100 * ( $total - min( $total, $remaining ) ) / $total, 1 ) : 100,
			'done'       => (int) $s['done'],
			'skipped'    => (int) $s['skipped'],
			'errors'     => (int) $s['error'],
			'files'      => (int) $s['files'],
			'before'     => (int) $s['before'],
			'after'      => (int) $s['after'],
			'saved'      => max( 0, (int) $s['before'] - (int) $s['after'] ),
			'saved_pct'  => $s['before'] ? round( 100 * ( 1 - $s['after'] / $s['before'] ), 1 ) : 0,
			'last_run'   => (int) $s['last_run'],
			'last_src'   => (string) $s['last_src'],
			'locked'     => self::is_locked(),
			'next_cron'  => $next ? (int) $next : 0,
			'cron_off'   => defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON,
			'force'      => (bool) get_option( 'tawo_force', 0 ),
			'log'        => array_slice( (array) get_option( 'tawo_log', array() ), 0, 10 ),
		);
	}
}
