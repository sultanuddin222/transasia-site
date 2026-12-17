<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keeps the importer running on its own:
 *  - a worker lock that is released automatically when a batch died half-way,
 *  - a heartbeat, so Status & logs can say when the worker last ran and why it did nothing,
 *  - one-time clean-up after a plugin update or a site move (locks, cron events, rewrite rules, old /dev URLs),
 *  - "Reset queue and locks" for the admin,
 *  - redirects from old addresses (/stock/..., /dev/...) to the new ones.
 */
class TGI_Health {

	const LOCK      = 'tgi_worker_lock_at';
	const LOCK_TTL  = 360; // seconds; a batch never runs longer than ~4.5 minutes.
	const HEARTBEAT = 'tgi_worker_last';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_upgrade' ), 20 );
		add_action( 'init', array( __CLASS__, 'maybe_flush' ), 99 );
		add_action( 'template_redirect', array( __CLASS__, 'old_url_redirect' ), 1 );
	}

	/* ---------------------------------------------------------------- Worker lock */

	/** Take the worker lock. Returns true, or a reason string when another batch holds it. */
	public static function lock() {
		$at  = (int) get_option( self::LOCK, 0 );
		$age = time() - $at;
		if ( $at && $age < self::LOCK_TTL ) {
			return 'another batch has been running for ' . $age . ' seconds';
		}
		if ( $at ) {
			TGI_Queue::log( 'Released a stale worker lock (' . round( $age / 60 ) . ' minutes old). The previous batch probably stopped half-way (PHP time limit or server restart).', 'warning' );
		}
		update_option( self::LOCK, time(), false );
		return true;
	}

	public static function unlock() {
		delete_option( self::LOCK );
	}

	/* ---------------------------------------------------------------- Heartbeat */

	/** Remember when the worker last ran and what happened. Skips are also logged, at most every 30 minutes. */
	public static function beat( $result, $skipped = false ) {
		update_option( self::HEARTBEAT, array( 'time' => time(), 'result' => $result, 'skipped' => $skipped ), false );
		$key = 'tgi_skip_logged_' . md5( preg_replace( '/\d+/', '', $result ) );
		if ( $skipped && ! get_transient( $key ) ) {
			set_transient( $key, 1, 30 * MINUTE_IN_SECONDS );
			TGI_Queue::log( 'Worker skipped a batch: ' . $result, 'warning' );
		}
	}

	public static function last_beat() {
		$b = get_option( self::HEARTBEAT );
		return is_array( $b ) ? $b : null;
	}

	/** One plain-language line about the worker, plus whether it needs attention. */
	public static function summary() {
		$b    = self::last_beat();
		$next = wp_next_scheduled( 'tgi_worker_tick' );
		$out  = array( 'ok' => true, 'text' => '' );
		if ( ! $b ) {
			$out['text'] = 'The 5-minute worker has not run yet since this version was installed.';
		} else {
			$ago         = human_time_diff( $b['time'], time() );
			$out['text'] = 'Worker last ran ' . $ago . ' ago: ' . $b['result'];
			if ( ! empty( $b['skipped'] ) ) {
				$out['ok'] = false;
			}
		}
		$stale = ( ! $b || time() - $b['time'] > 15 * MINUTE_IN_SECONDS );
		if ( $stale && ( ! $next || $next < time() - 10 * MINUTE_IN_SECONDS ) ) {
			$out['ok']    = false;
			$out['text'] .= ' WordPress cron does not seem to be running: the server cron must call ' . site_url( 'wp-cron.php?doing_wp_cron' ) . ' every 5 minutes.';
		} elseif ( $stale && $b ) {
			$out['ok'] = false;
		}
		if ( TGI_Fetcher::is_paused() ) {
			$out['ok']    = false;
			$out['text'] .= ' The importer is paused after failed requests: ' . get_transient( 'tgi_paused' ) . ' (it resumes by itself, or use Reset queue and locks).';
		}
		return $out;
	}

	/* ---------------------------------------------------------------- Reset */

	/** Clear every lock and back-off, rebuild the cron events, and start a batch. Imported cars are not touched. */
	public static function reset() {
		global $wpdb;
		self::unlock();
		foreach ( array( 'tgi_worker_lock', 'tgi_kick_sent', 'tgi_paused', 'tgi_first_run_lock', 'doing_cron' ) as $t ) {
			delete_transient( $t );
		}
		delete_option( 'tgi_strikes' );
		$now = current_time( 'mysql', true );
		// Waiting jobs: run now. Failed jobs: try again.
		$n_wait = (int) $wpdb->query( $wpdb->prepare( 'UPDATE ' . TGI_Queue::table() . " SET run_after = %s, attempts = 0 WHERE status = 'pending'", $now ) );
		$n_fail = (int) $wpdb->query( $wpdb->prepare( 'UPDATE ' . TGI_Queue::table() . " SET status = 'pending', run_after = %s, attempts = 0 WHERE status = 'failed'", $now ) );
		self::rebuild_cron();
		TGI_Queue::log( 'Queue and locks reset by an admin: ' . $n_wait . ' waiting jobs set to run now, ' . $n_fail . ' failed jobs retried, cron events rebuilt.' );
		return array( $n_wait, $n_fail );
	}

	public static function rebuild_cron() {
		wp_clear_scheduled_hook( 'tgi_worker_tick' );
		wp_clear_scheduled_hook( 'tgi_daily_tasks' );
		TGI_Cron::ensure_fixed();
		TGI_Cron::reschedule();
	}

	/* ---------------------------------------------------------------- After an update or a site move */

	public static function maybe_upgrade() {
		$v    = (string) get_option( 'tgi_plugin_version', '' );
		$home = untrailingslashit( home_url() );
		if ( TGI_VERSION === $v && get_option( 'tgi_home_url' ) === $home ) {
			return;
		}
		if ( get_transient( 'tgi_upgrading' ) ) {
			return;
		}
		set_transient( 'tgi_upgrading', 1, MINUTE_IN_SECONDS );

		self::unlock();
		delete_transient( 'tgi_worker_lock' );
		delete_transient( 'tgi_kick_sent' );
		self::rebuild_cron();
		$fixed = self::fix_old_urls();
		update_option( 'tgi_flush_rewrite', 1, false );
		update_option( 'tgi_plugin_version', TGI_VERSION, false );
		update_option( 'tgi_home_url', $home, false );
		TGI_Queue::log( 'Updated to ' . TGI_VERSION . ' for ' . $home . ': locks cleared, cron events rebuilt, stock list address refreshed' . ( $fixed ? ', ' . $fixed . ' old /dev link(s) fixed in the importer settings' : '' ) . '.' );
		delete_transient( 'tgi_upgrading' );
	}

	public static function maybe_flush() {
		if ( get_option( 'tgi_flush_rewrite' ) ) {
			delete_option( 'tgi_flush_rewrite' );
			flush_rewrite_rules();
		}
	}

	/**
	 * Replace links to the old /dev site in the importer's own settings (e.g. the logo URL).
	 * Imported cars store attachment IDs, not URLs, so they need no change.
	 */
	public static function fix_old_urls() {
		$p = wp_parse_url( home_url() );
		if ( empty( $p['host'] ) ) {
			return 0;
		}
		$home_path = isset( $p['path'] ) ? trim( $p['path'], '/' ) : '';
		if ( 'dev' === $home_path || 0 === strpos( $home_path, 'dev/' ) ) {
			return 0; // The site still lives under /dev: nothing to fix.
		}
		$new = untrailingslashit( home_url() );
		$old = array( 'https://' . $p['host'] . '/dev', 'http://' . $p['host'] . '/dev' );
		$s   = get_option( TGI_Settings::OPTION );
		if ( ! is_array( $s ) ) {
			return 0;
		}
		$n = 0;
		foreach ( $s as $k => $v ) {
			if ( ! is_string( $v ) ) {
				continue;
			}
			$nv = preg_replace( '#(' . preg_quote( $old[0], '#' ) . '|' . preg_quote( $old[1], '#' ) . ')(?=/|$|["\'\s])#', $new, $v, -1, $c );
			if ( $c ) {
				$s[ $k ] = $nv;
				$n      += $c;
			}
		}
		if ( $n ) {
			update_option( TGI_Settings::OPTION, $s );
		}
		return $n;
	}

	/* ---------------------------------------------------------------- Redirects from old addresses */

	/** 301 old links: /stock/... -> the stock list, /dev/... -> the same page without /dev. Only on a 404. */
	public static function old_url_redirect() {
		if ( ! is_404() ) {
			return;
		}
		$req  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
		$path = (string) wp_parse_url( $req, PHP_URL_PATH );
		$qs   = (string) wp_parse_url( $req, PHP_URL_QUERY );
		$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		$rel  = ltrim( $path, '/' );
		if ( $base && 0 === strpos( $rel, $base . '/' ) ) {
			$rel = substr( $rel, strlen( $base ) + 1 );
		}
		$target = '';
		if ( '' === $base && preg_match( '#^dev(/.*)?$#', $rel, $m ) ) {
			$rel    = ltrim( isset( $m[1] ) ? $m[1] : '', '/' );
			$target = home_url( '/' . $rel );
		}
		$slug = TGI_Post_Type::archive_slug();
		if ( 'stock' !== $slug && preg_match( '#^stock(/page/(\d+))?/?$#', $rel, $m ) ) {
			$target = get_post_type_archive_link( TGI_Post_Type::PT );
			if ( ! empty( $m[2] ) ) {
				$target = trailingslashit( $target ) . 'page/' . (int) $m[2] . '/';
			}
		}
		if ( $target && untrailingslashit( $target ) !== untrailingslashit( home_url( $path ) ) ) {
			wp_safe_redirect( $qs ? $target . ( false === strpos( $target, '?' ) ? '?' : '&' ) . $qs : $target, 301 );
			exit;
		}
	}
}
