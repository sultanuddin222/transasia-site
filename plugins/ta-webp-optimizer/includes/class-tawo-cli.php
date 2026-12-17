<?php
/**
 * WP-CLI: fastest way to convert a very large library over SSH.
 *
 *   wp ta-webp status
 *   wp ta-webp run --minutes=30
 */

defined( 'ABSPATH' ) || exit;

class TAWO_CLI {

	/**
	 * Show progress.
	 */
	public function status() {
		$s = TAWO_Queue::status();
		WP_CLI::line( sprintf( 'State: %s', $s['state'] ) );
		WP_CLI::line( sprintf( 'Images: %d total, %d left in bulk pass, %d new waiting', $s['total'], $s['remaining'], $s['pending'] ) );
		WP_CLI::line( sprintf( 'Converted: %d, skipped: %d, problems: %d', $s['done'], $s['skipped'], $s['errors'] ) );
		WP_CLI::line( sprintf( 'Saved: %s (%s%%)', size_format( $s['saved'] ), $s['saved_pct'] ) );
	}

	/**
	 * Convert images for a while, in batches.
	 *
	 * [--minutes=<minutes>]
	 * : How long to run. Default 10.
	 *
	 * @param array $args  Positional args.
	 * @param array $assoc Named args.
	 */
	public function run( $args, $assoc ) {
		$until = time() + 60 * max( 1, (int) ( $assoc['minutes'] ?? 10 ) );
		if ( 'idle' === TAWO_Queue::state() || 'paused' === TAWO_Queue::state() ) {
			TAWO_Queue::control( 'start' );
		}
		while ( time() < $until ) {
			$r = TAWO_Queue::batch( 30, 'cli' );
			$s = TAWO_Queue::status();
			WP_CLI::line( sprintf( '%s%% – %d processed this batch, %d left, %d new waiting', $s['percent'], $r['processed'], $s['remaining'], $s['pending'] ) );
			if ( 'locked' === $r['reason'] ) {
				sleep( 5 );
				continue;
			}
			if ( ! $r['ran'] || ( 'done' === $s['state'] && ! $s['pending'] ) ) {
				break;
			}
		}
		$this->status();
	}
}
