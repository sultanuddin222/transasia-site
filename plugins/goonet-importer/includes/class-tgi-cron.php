<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Schedules:
 *  - tgi_scrape_run   : the scrape itself, on the interval chosen in settings (hourly, every 2 hours, daily).
 *  - tgi_worker_tick  : every 5 minutes, works through the queue in small batches.
 *  - tgi_daily_tasks  : daily exchange rate + price refresh, and queue/log clean-up.
 */
class TGI_Cron {

	public static function init() {
		add_filter( 'cron_schedules', array( __CLASS__, 'schedules' ) );
		add_action( 'tgi_scrape_run', array( __CLASS__, 'scrape_run' ) );
		add_action( 'tgi_worker_tick', array( 'TGI_Importer', 'work' ) );
		add_action( 'wp_ajax_nopriv_tgi_work', array( 'TGI_Importer', 'ajax_work' ) );
		add_action( 'wp_ajax_tgi_work', array( 'TGI_Importer', 'ajax_work' ) );
		add_action( 'tgi_daily_tasks', array( __CLASS__, 'daily' ) );
		add_action( 'update_option_' . TGI_Settings::OPTION, array( __CLASS__, 'reschedule' ) );
		add_action( 'init', array( __CLASS__, 'ensure' ) );
	}

	public static function schedules( $s ) {
		$s['tgi_5min']   = array( 'interval' => 5 * MINUTE_IN_SECONDS, 'display' => 'Every 5 minutes (TransAsia importer)' );
		$s['tgi_hourly'] = array( 'interval' => HOUR_IN_SECONDS, 'display' => 'Every hour (TransAsia importer)' );
		$s['tgi_2hours'] = array( 'interval' => 2 * HOUR_IN_SECONDS, 'display' => 'Every 2 hours (TransAsia importer)' );
		return $s;
	}

	public static function scrape_run() {
		if ( ! TGI_Settings::get( 'enabled' ) ) {
			return;
		}
		// Do not stack runs: if the last run's queue is still large, skip this one.
		// Jobs held back for makes that have had their turn do not count (0.9.0).
		$pending = TGI_Rotation::runnable_pending();
		if ( $pending > 5000 ) {
			TGI_Queue::log( 'Scheduled run skipped: ' . $pending . ' jobs from the last run are still waiting. Consider a longer interval.', 'warning' );
			return;
		}
		TGI_Importer::start_run();
	}

	public static function daily() {
		TGI_Importer::refresh_rate_and_prices();
		TGI_Importer::fill_missing_galleries();
		TGI_Queue::cleanup();
	}

	/** The 5-minute worker and the daily tasks. */
	public static function ensure_fixed() {
		add_filter( 'cron_schedules', array( __CLASS__, 'schedules' ) );
		$tick = wp_next_scheduled( 'tgi_worker_tick' );
		// An event far in the past means cron was not running (e.g. during a site move): start it afresh.
		if ( $tick && $tick < time() - HOUR_IN_SECONDS ) {
			wp_clear_scheduled_hook( 'tgi_worker_tick' );
			$tick = false;
		}
		if ( ! $tick ) {
			wp_schedule_event( time() + 30, 'tgi_5min', 'tgi_worker_tick' );
		}
		if ( ! wp_next_scheduled( 'tgi_daily_tasks' ) ) {
			wp_schedule_event( time() + 120, 'daily', 'tgi_daily_tasks' );
		}
	}

	/** Make sure the fixed jobs exist (e.g. after a migration). */
	public static function ensure() {
		self::ensure_fixed();
		if ( TGI_Settings::get( 'enabled' ) && ! wp_next_scheduled( 'tgi_scrape_run' ) ) {
			self::reschedule();
		}
		// First time switched on: start the first full scrape straight away.
		if ( TGI_Settings::get( 'enabled' ) && ! get_option( 'tgi_last_run_started' ) && ! get_transient( 'tgi_first_run_lock' ) ) {
			set_transient( 'tgi_first_run_lock', 1, 10 * MINUTE_IN_SECONDS );
			TGI_Importer::start_run();
		}
	}

	/** (Re)build the scrape schedule from settings. */
	public static function reschedule() {
		add_filter( 'cron_schedules', array( __CLASS__, 'schedules' ) );
		wp_clear_scheduled_hook( 'tgi_scrape_run' );
		if ( ! TGI_Settings::get( 'enabled' ) ) {
			return;
		}
		$recurrence = TGI_Settings::get( 'schedule' );
		$first      = time() + 60;
		if ( 'daily' === $recurrence ) {
			list( $h, $m ) = array_map( 'intval', explode( ':', TGI_Settings::get( 'start_time' ) ) );
			$tz    = wp_timezone();
			$next  = new DateTime( 'today', $tz );
			$next->setTime( $h, $m );
			if ( $next->getTimestamp() <= time() ) {
				$next->modify( '+1 day' );
			}
			$first = $next->getTimestamp();
		}
		wp_schedule_event( $first, $recurrence, 'tgi_scrape_run' );
	}

	public static function unschedule_all() {
		foreach ( array( 'tgi_scrape_run', 'tgi_worker_tick', 'tgi_daily_tasks' ) as $hook ) {
			wp_clear_scheduled_hook( $hook );
		}
	}
}
