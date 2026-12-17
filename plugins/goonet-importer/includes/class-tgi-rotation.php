<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Spreads imports across makes (v0.9.0).
 *
 * Every make/list/detail job in the queue carries its make. New cars are imported for one make at a
 * time, until that make reaches this round's target; then the importer moves to the make with the
 * fewest cars. A round's target is "Cars per make per round" (default 100) above the lowest count
 * among the makes that still have work queued, so every make gets its 100 before any make gets
 * more, then every make gets 200, and so on. Makes with no more stock on Goo-net simply drop out.
 * Optional hard ceiling: "Most cars per make" (0 = no limit).
 *
 * Photos, the start page and re-checks of cars already imported are never held back.
 * Held jobs stay in the queue (nothing is deleted) and run when the make's turn comes.
 */
class TGI_Rotation {

	const ACTIVE = 'tgi_active_make';

	/** @var array|null make slug => cars imported (published). */
	private static $counts = null;

	/** Make slug a job belongs to ('' = never held back). */
	public static function make_of( $type, $url, $data = array() ) {
		if ( ! in_array( $type, array( 'make', 'list', 'detail' ), true ) || ! empty( $data['refresh'] ) ) {
			return '';
		}
		if ( preg_match( '#/usedcars/([A-Za-z0-9_\-\.]+)/#', (string) $url, $m ) ) {
			return substr( strtoupper( $m[1] ), 0, 60 );
		}
		return '';
	}

	public static function cap() {
		return max( 1, (int) TGI_Settings::get( 'per_make_cap' ) );
	}

	public static function max() {
		return max( 0, (int) TGI_Settings::get( 'per_make_max' ) );
	}

	private static function key( $name ) {
		return sanitize_title( $name );
	}

	/** Cars imported per make, read from the Make terms (so cars imported before 0.9.0 count too). */
	public static function counts( $fresh = false ) {
		if ( null !== self::$counts && ! $fresh ) {
			return self::$counts;
		}
		$by_key = array();
		$terms  = get_terms(
			array(
				'taxonomy'   => 'vehicle_make',
				'parent'     => 0,
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$by_key[ self::key( $t->name ) ] = ( $by_key[ self::key( $t->name ) ] ?? 0 ) + (int) $t->count;
			}
		}
		self::$counts = $by_key;
		return self::$counts;
	}

	public static function count_for( $make ) {
		$c = self::counts();
		return (int) ( $c[ self::key( TGI_Importer::pretty( $make ) ) ] ?? 0 );
	}

	/** A new car was saved: count it straight away, without waiting for a fresh read. */
	public static function bump( $make ) {
		self::counts();
		$k                  = self::key( TGI_Importer::pretty( $make ) );
		self::$counts[ $k ] = ( self::$counts[ $k ] ?? 0 ) + 1;
	}

	/** Makes with queued work: slug => array( 'pending' => n, 'due' => n ). */
	private static function queued_makes() {
		global $wpdb;
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT make, COUNT(*) pending, SUM(run_after <= %s) due FROM ' . TGI_Queue::table() . "
				 WHERE status = 'pending' AND make <> '' GROUP BY make",
				current_time( 'mysql', true )
			)
		);
		$out = array();
		foreach ( (array) $rows as $r ) {
			$out[ $r->make ] = array( 'pending' => (int) $r->pending, 'due' => (int) $r->due );
		}
		return $out;
	}

	/**
	 * Where every make stands right now.
	 * Returns array( 'target' => int, 'active' => slug|'' , 'makes' => slug => array( cars, pending, due, state ) ).
	 */
	public static function state() {
		$queued = self::queued_makes();
		$cap    = self::cap();
		$max    = self::max();
		$makes  = array();
		$low    = null;
		foreach ( $queued as $mk => $q ) {
			$n            = self::count_for( $mk );
			$makes[ $mk ] = array( 'cars' => $n, 'pending' => $q['pending'], 'due' => $q['due'], 'state' => '' );
			if ( $max && $n >= $max ) {
				$makes[ $mk ]['state'] = 'max';
				continue;
			}
			$low = null === $low ? $n : min( $low, $n );
		}
		$target = null === $low ? 0 : $cap * ( intdiv( $low, $cap ) + 1 );
		if ( $max && $target ) {
			$target = min( $target, $max );
		}
		$allowed = array();
		foreach ( $makes as $mk => &$m ) {
			if ( 'max' === $m['state'] ) {
				continue;
			}
			if ( $m['cars'] >= $target ) {
				$m['state'] = 'round_done';
			} elseif ( ! $m['due'] ) {
				$m['state'] = 'retry_later';
			} else {
				$m['state'] = 'waiting';
				$allowed[]  = $mk;
			}
		}
		unset( $m );

		// Stay on the current make until it reaches the target; otherwise the make with the fewest cars.
		$active = (string) get_option( self::ACTIVE, '' );
		if ( ! in_array( $active, $allowed, true ) ) {
			$active = '';
			usort(
				$allowed,
				function ( $a, $b ) use ( $makes ) {
					return array( $makes[ $a ]['cars'], $a ) <=> array( $makes[ $b ]['cars'], $b );
				}
			);
			if ( $allowed ) {
				$active = $allowed[0];
			}
		}
		if ( $active ) {
			$makes[ $active ]['state'] = 'importing';
		}
		ksort( $makes );
		return array( 'target' => $target, 'active' => $active, 'makes' => $makes );
	}

	/**
	 * The next jobs for the worker: photos, start page and re-checks first, then new-car work for the
	 * active make only, never more car pages than the make still has room for this round.
	 */
	public static function next( $limit ) {
		global $wpdb;
		$t     = TGI_Queue::table();
		$now   = current_time( 'mysql', true );
		$limit = max( 1, (int) $limit );

		$jobs = (array) $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $t WHERE status = 'pending' AND run_after <= %s AND make = ''
				 ORDER BY FIELD(type,'image','detail','list','make','root'), id ASC LIMIT %d",
				$now,
				$limit
			)
		);
		$left = $limit - count( $jobs );
		if ( $left <= 0 ) {
			return $jobs;
		}

		$st = self::state();
		$mk = $st['active'];
		if ( '' === $mk ) {
			return $jobs;
		}
		if ( get_option( self::ACTIVE ) !== $mk ) {
			update_option( self::ACTIVE, $mk, false );
			TGI_Queue::log( sprintf( 'Now importing %s: %d of %d cars this round (%d jobs queued for this make).', $mk, $st['makes'][ $mk ]['cars'], $st['target'], $st['makes'][ $mk ]['pending'] ) );
		}
		$room = $st['target'] - $st['makes'][ $mk ]['cars'];

		$details = (array) $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $t WHERE status = 'pending' AND run_after <= %s AND make = %s AND type = 'detail'
				 ORDER BY id ASC LIMIT %d",
				$now,
				$mk,
				max( 0, min( $room, $left ) )
			)
		);
		$left -= count( $details );
		$more  = array();
		if ( $left > 0 ) {
			$more = (array) $wpdb->get_results(
				$wpdb->prepare(
					"SELECT * FROM $t WHERE status = 'pending' AND run_after <= %s AND make = %s AND type IN ('list','make')
					 ORDER BY FIELD(type,'list','make'), id ASC LIMIT %d",
					$now,
					$mk,
					$left
				)
			);
		}
		return array_merge( $jobs, $details, $more );
	}

	/** Waiting jobs that can run (not held back for a make that has had its turn). */
	public static function runnable_pending() {
		global $wpdb;
		$t   = TGI_Queue::table();
		$n   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $t WHERE status = 'pending' AND make = ''" );
		$st  = self::state();
		foreach ( $st['makes'] as $m ) {
			if ( in_array( $m['state'], array( 'importing', 'waiting', 'retry_later' ), true ) ) {
				$n += $m['pending'];
			}
		}
		return $n;
	}

	/** Jobs held back because their make has reached this round's target or the maximum. */
	public static function held_pending() {
		$n = 0;
		foreach ( self::state()['makes'] as $m ) {
			if ( in_array( $m['state'], array( 'round_done', 'max' ), true ) ) {
				$n += $m['pending'];
			}
		}
		return $n;
	}

	/** Fill the make column for jobs queued before 0.9.0. */
	public static function backfill() {
		global $wpdb;
		$t    = TGI_Queue::table();
		$rows = (array) $wpdb->get_results( "SELECT id, type, url, data FROM $t WHERE status IN ('pending','failed') AND make = '' AND type IN ('make','list','detail')" );
		$by   = array();
		foreach ( $rows as $r ) {
			$data = json_decode( (string) $r->data, true );
			$mk   = self::make_of( $r->type, $r->url, is_array( $data ) ? $data : array() );
			if ( '' !== $mk ) {
				$by[ $mk ][] = (int) $r->id;
			}
		}
		foreach ( $by as $mk => $ids ) {
			foreach ( array_chunk( $ids, 500 ) as $chunk ) {
				$wpdb->query( $wpdb->prepare( "UPDATE $t SET make = %s WHERE id IN (" . implode( ',', $chunk ) . ')', $mk ) ); // ids are ints.
			}
		}
		if ( $rows ) {
			TGI_Queue::log( 'Per-make rotation: tagged ' . count( $rows ) . ' waiting jobs with their make. Nothing was deleted.' );
		}
	}

	public static function state_label( $s ) {
		$labels = array(
			'importing'   => 'Importing now',
			'waiting'     => 'Waiting its turn',
			'round_done'  => 'Done for this round',
			'retry_later' => 'Retrying later (error back-off)',
			'max'         => 'Reached the maximum',
		);
		return $labels[ $s ] ?? $s;
	}
}
