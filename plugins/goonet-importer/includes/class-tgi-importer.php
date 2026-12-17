<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Discovery (fills the queue) and the worker (runs queued jobs in small batches).
 */
class TGI_Importer {

	/* ---------------------------------------------------------------- Discovery */

	/** Called by the scrape schedule (hourly / 2-hourly / daily) or "Run now". */
	public static function start_run( $targets = null ) {
		$targets = null === $targets ? TGI_Settings::targets() : (array) $targets;
		if ( ! $targets || in_array( 'ALL', $targets, true ) ) {
			TGI_Queue::push( 'root', TGI_SOURCE_BASE . '/', array() );
			update_option( 'tgi_last_run_started', current_time( 'mysql' ), false );
			update_option( 'tgi_last_run_at', time(), false );
			TGI_Queue::log( 'Scrape run started for all makes on Goo-net.' );
			self::kick();
			return 1;
		}
		foreach ( $targets as $t ) {
			$parts = explode( '/', $t );
			if ( 1 === count( $parts ) ) {
				TGI_Queue::push( 'make', TGI_SOURCE_BASE . '/usedcars/' . $parts[0] . '/', array( 'make' => $parts[0] ) );
			} else {
				TGI_Queue::push( 'list', TGI_SOURCE_BASE . '/usedcars/' . $parts[0] . '/' . $parts[1] . '/', array( 'page' => 1 ) );
			}
		}
		update_option( 'tgi_last_run_started', current_time( 'mysql' ), false );
		update_option( 'tgi_last_run_at', time(), false );
		TGI_Queue::log( 'Scrape run started for ' . count( $targets ) . ' target(s): ' . implode( ', ', $targets ) );
		self::kick();
		return count( $targets );
	}

	/** Makes used when the Goo-net home page gives no make links. */
	public static function fallback_makes() {
		// Full Goo-net Exchange make list (catalog "Other Used Cars" block, checked 2026-12-05) plus truck makes.
		return array(
			'LEXUS', 'TOYOTA', 'NISSAN', 'HONDA', 'MAZDA', 'EUNOS', 'FORD_JAPAN', 'MITSUBISHI', 'SUBARU', 'DAIHATSU', 'SUZUKI', 'ISUZU', 'MITSUOKA',
			'AUDI', 'BMW', 'BMW_ALPINA', 'MERCEDES_BENZ', 'AMG', 'MERCEDES_AMG', 'VOLKSWAGEN', 'OPEL', 'PORSCHE', 'MCC_SMART', 'MAYBACH', 'MERCEDES_MAYBACH', 'EUROPE_FORD', 'YES',
			'JAGUAR', 'DAIMLER', 'ROVER', 'MG', 'ROLLSROYCE', 'MINI', 'BENTLEY', 'ASTON_MARTIN', 'MORGAN', 'TVR', 'LOTUS', 'LAND_ROVER',
			'FERRARI', 'MASERATI', 'ALFA_ROMEO', 'FIAT', 'LAMBORGHINI', 'LANCIA', 'AUTOBIANCHI', 'ABARTH',
			'CITROEN', 'DS_AUTOMOBILES', 'RENAULT', 'ALPINE', 'PEUGEOT', 'VENTURI', 'VOLVO', 'SAAB', 'DONKERVOORT',
			'CADILLAC', 'PONTIAC', 'CHEVROLET', 'STARCRAFT', 'LINCOLN', 'MERCURY', 'CHRYSLER_JEEP', 'FORD', 'SATURN', 'CHRYSLER', 'TIARA', 'DODGE', 'BUICK', 'HUMMER', 'TESLA',
			'KIA', 'DAEWOO', 'HYUNDAI', 'GM_MATIZ', 'CT_T', 'BIRKIN', 'BYD',
			'HINO', 'MITSUBISHI_FUSO', 'UD_TRUCKS',
		);
	}

	/** Makes typed by the admin under "Extra makes" (always added to a full run). */
	public static function extra_makes() {
		$t = trim( (string) TGI_Settings::get( 'extra_makes' ) );
		return '' === $t ? array() : array_filter( explode( "\n", $t ) );
	}

	/**
	 * Start the worker now in the background (a non-blocking request to wp-cron.php),
	 * so scraping keeps going even when nobody is visiting the site.
	 */
	public static function kick() {
		if ( get_transient( 'tgi_kick_sent' ) ) {
			return;
		}
		set_transient( 'tgi_kick_sent', 1, 20 );
		wp_remote_post(
			admin_url( 'admin-ajax.php' ),
			array(
				'timeout'   => 0.01,
				'blocking'  => false,
				'sslverify' => false,
				'body'      => array( 'action' => 'tgi_work', 'key' => self::kick_key() ),
			)
		);
	}

	public static function kick_key() {
		$k = get_option( 'tgi_kick_key' );
		if ( ! $k ) {
			$k = wp_generate_password( 32, false );
			update_option( 'tgi_kick_key', $k, false );
		}
		return $k;
	}

	/** admin-ajax handler for kick(): runs one worker batch in the background. */
	public static function ajax_work() {
		$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : ''; // phpcs:ignore
		if ( ! hash_equals( self::kick_key(), $key ) ) {
			wp_die( '', '', array( 'response' => 403 ) );
		}
		ignore_user_abort( true );
		delete_transient( 'tgi_kick_sent' );
		self::work();
		wp_die( 'ok' );
	}

	/* ---------------------------------------------------------------- Worker */

	/** Runs every 5 minutes. Processes up to jobs_per_tick jobs within a time budget. */
	public static function work() {
		if ( TGI_Fetcher::is_paused() ) {
			TGI_Health::beat( 'paused after failed requests (' . get_transient( 'tgi_paused' ) . ').', true );
			return;
		}
		$lock = TGI_Health::lock();
		if ( true !== $lock ) {
			TGI_Health::beat( 'skipped, ' . $lock . '.', true );
			return;
		}
		$jobs = TGI_Queue::next( (int) TGI_Settings::get( 'jobs_per_tick' ) );
		if ( ! $jobs ) {
			TGI_Health::unlock();
			$wait = TGI_Rotation::runnable_pending();
			$held = TGI_Rotation::held_pending();
			$due  = TGI_Queue::next_due();
			if ( $wait ) {
				$msg = 'nothing due yet; ' . $wait . ' job(s) waiting, next one at ' . ( $due ? wp_date( 'H:i', $due ) : '?' ) . ' (retry after an error).';
			} elseif ( $held ) {
				$msg = 'every make has reached "Most cars per make" (' . TGI_Rotation::max() . '); ' . $held . ' job(s) kept in the queue.';
			} elseif ( self::maybe_continue() ) {
				$msg = 'queue was empty, so the next round started by itself (every make is listed again).';
			} else {
				$msg = 'queue empty; waiting for the next scrape run.';
			}
			TGI_Health::beat( $msg );
			return;
		}

		$max_exec = (int) ini_get( 'max_execution_time' );
		// 0.10.0: shorter batches (was 240 s), so the importer never holds a PHP worker that visitors need for long.
		$budget   = $max_exec > 0 ? min( 100, max( 20, $max_exec - 10 ) ) : 100;
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( $budget + 30 ); // phpcs:ignore
		}
		$start = time();
		$stats = array( 'jobs' => 0, 'new' => 0, 'updated' => 0, 'images' => 0, 'errors' => 0 );

		foreach ( $jobs as $job ) {
			if ( time() - $start > $budget || TGI_Fetcher::is_paused() ) {
				break;
			}
			$stats['jobs']++;
			try {
				$ok = self::run_job( $job, $stats );
			} catch ( Throwable $e ) {
				$ok = new WP_Error( 'tgi_exception', $e->getMessage() );
			}
			if ( is_wp_error( $ok ) ) {
				$stats['errors']++;
				if ( 'tgi_gone' === $ok->get_error_code() || 'tgi_not_allowed' === $ok->get_error_code() ) {
					TGI_Queue::done( $job->id );
				} else {
					TGI_Queue::fail( $job );
				}
				TGI_Queue::log( strtoupper( $job->type ) . ' failed: ' . $ok->get_error_message(), 'warning' );
			} else {
				TGI_Queue::done( $job->id );
			}
		}

		TGI_Health::unlock();
		TGI_Health::beat( sprintf( 'processed %d jobs: %d new cars, %d updated, %d photos, %d errors.', $stats['jobs'], $stats['new'], $stats['updated'], $stats['images'], $stats['errors'] ) );
		// More work waiting: chain the next batch right away instead of waiting for the next 5-minute tick.
		if ( ! TGI_Fetcher::is_paused() && TGI_Queue::next( 1 ) ) {
			self::kick();
		}
		if ( $stats['new'] || $stats['updated'] || $stats['images'] || $stats['errors'] ) {
			TGI_Queue::log( sprintf( 'Worker: %d jobs, %d new cars, %d updated, %d images, %d errors. %d jobs waiting.', $stats['jobs'], $stats['new'], $stats['updated'], $stats['images'], $stats['errors'], TGI_Rotation::runnable_pending() ) );
		}
	}

	/**
	 * 0.11.0: scraping keeps going round. When the queue is completely empty (nothing waiting, nothing held back)
	 * and scraping is on, start the next run straight away instead of waiting for the schedule (e.g. tomorrow 02:00).
	 * At most one automatic start per 30 minutes, so a run that finds nothing new does not loop.
	 */
	public static function maybe_continue() {
		if ( ! TGI_Settings::get( 'enabled' ) || ! TGI_Settings::get( 'continuous' ) ) {
			return false;
		}
		if ( TGI_Queue::pending_total() > 0 ) {
			return false;
		}
		$last = (int) get_option( 'tgi_last_run_at', 0 );
		if ( ! $last ) {
			$last = (int) strtotime( (string) get_option( 'tgi_last_run_started', '' ) . ' ' . wp_timezone_string() );
		}
		if ( $last && time() - $last < 30 * MINUTE_IN_SECONDS ) {
			return false;
		}
		TGI_Queue::log( 'Queue empty: starting the next round now instead of waiting for the schedule.' );
		return (bool) self::start_run();
	}

	private static function run_job( $job, &$stats ) {
		$data = json_decode( (string) $job->data, true );
		$data = is_array( $data ) ? $data : array();
		switch ( $job->type ) {
			case 'root':
				return self::job_root( $job->url );
			case 'make':
				return self::job_make( $job->url, $data );
			case 'list':
				return self::job_list( $job->url, $data );
			case 'detail':
				return self::job_detail( $job->url, $stats );
			case 'image':
				return self::job_image( $job->url, $data, $stats );
		}
		return true;
	}

	/**
	 * Find every make on Goo-net and queue its model index. 0.13.0: reads the home page AND a catalog page
	 * (the home page only links the popular makes), adds the built-in full list and the admin's extra makes.
	 * Makes with no cars in stock are skipped quickly (their make page has no models).
	 */
	private static function job_root( $url ) {
		$makes = array();
		foreach ( array( $url, TGI_SOURCE_BASE . '/catalog/TOYOTA/' ) as $src ) {
			$html = TGI_Fetcher::get_html( $src );
			if ( ! is_wp_error( $html ) ) {
				$makes += TGI_Parser::parse_make_links( $html );
			}
		}
		$found = count( $makes );
		foreach ( array_merge( self::fallback_makes(), self::extra_makes() ) as $mk ) {
			if ( ! isset( $makes[ $mk ] ) ) {
				$makes[ $mk ] = TGI_SOURCE_BASE . '/usedcars/' . $mk . '/';
			}
		}
		foreach ( $makes as $mk => $make_url ) {
			TGI_Queue::push( 'make', $make_url, array( 'make' => $mk ) );
		}
		TGI_Queue::log( count( $makes ) . ' makes queued (' . $found . ' found on Goo-net, the rest from the built-in list and Extra makes): ' . implode( ', ', array_keys( $makes ) ) );
		return true;
	}

	private static function job_make( $url, $data ) {
		if ( in_array( $data['make'] ?? '', TGI_Parser::non_makes(), true ) ) {
			return true; // A body-type page queued by an older version; skip it.
		}
		$html = TGI_Fetcher::get_html( $url );
		if ( is_wp_error( $html ) ) {
			return $html;
		}
		$models = TGI_Parser::parse_make_page( $html, $data['make'] );
		if ( ! $models ) {
			// 0.13.0: many rare makes simply have no stock; not an error worth retrying.
			TGI_Queue::log( 'Make ' . $data['make'] . ': no models in stock on Goo-net right now, skipped.' );
			return true;
		}
		foreach ( $models as $model_url ) {
			TGI_Queue::push( 'list', $model_url, array( 'page' => 1 ) );
		}
		TGI_Queue::log( 'Make ' . $data['make'] . ': ' . count( $models ) . ' models queued.' );
		return true;
	}

	private static function job_list( $url, $data ) {
		$page = isset( $data['page'] ) ? (int) $data['page'] : 1;
		$html = TGI_Fetcher::get_html( $url );
		if ( is_wp_error( $html ) ) {
			return $html;
		}
		$res = TGI_Parser::parse_list_page( $html, $url, $page );
		if ( ! $res['cars'] && 1 === $page ) {
			TGI_Queue::log( 'No cars in stock for ' . $url );
		}

		$refresh = (int) TGI_Settings::get( 'refresh_days' ) * DAY_IN_SECONDS;
		$now     = current_time( 'mysql' );
		foreach ( $res['cars'] as $listing_id => $car_url ) {
			$post_id = TGI_Post_Type::find_by_listing( $listing_id );
			if ( ! $post_id ) {
				TGI_Queue::push( 'detail', $car_url );
				continue;
			}
			update_post_meta( $post_id, 'last_seen', $now );
			$fetched = strtotime( (string) get_post_meta( $post_id, 'last_fetched', true ) );
			if ( ! $fetched || ( current_time( 'timestamp' ) - $fetched ) > $refresh ) {
				// A re-check of a car we already have: never held back by the per-make rotation.
				TGI_Queue::push( 'detail', $car_url, array( 'refresh' => 1 ) );
			}
		}
		if ( $res['next'] && $res['cars'] ) {
			TGI_Queue::push( 'list', $res['next'], array( 'page' => $page + 1 ) );
		}
		return true;
	}

	private static function job_detail( $url, &$stats ) {
		$html = TGI_Fetcher::get_html( $url, false );
		if ( is_wp_error( $html ) ) {
			return $html;
		}
		$car = TGI_Parser::parse_detail( $html, $url );
		if ( empty( $car['source_listing_id'] ) || '' === $car['title'] ) {
			return new WP_Error( 'tgi_parse', 'Could not read car details from ' . $url );
		}
		$existing = TGI_Post_Type::find_by_listing( $car['source_listing_id'] );
		$post_id  = self::save_car( $car );
		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}
		$stats[ $existing ? 'updated' : 'new' ]++;
		if ( ! $existing ) {
			TGI_Rotation::bump( $car['make'] );
		}
		return true;
	}

	/* ---------------------------------------------------------------- Saving */

	public static function pretty( $slug ) {
		$s = str_replace( array( '_', '-' ), ' ', strtolower( $slug ) );
		$s = ucwords( $s );
		// Keep common all-caps brand names.
		return preg_replace_callback( '/\b(Bmw|Mg|Gmc|Ds|Vw)\b/', function ( $m ) {
			return strtoupper( $m[0] );
		}, $s );
	}

	public static function save_car( array $car ) {
		$post_id = TGI_Post_Type::find_by_listing( $car['source_listing_id'] );
		$now     = current_time( 'mysql' );

		if ( $post_id && get_post_meta( $post_id, 'lock_fields', true ) ) {
			update_post_meta( $post_id, 'last_seen', $now );
			update_post_meta( $post_id, 'last_fetched', $now );
			return $post_id;
		}

		$make  = self::pretty( $car['make'] ?? '' );
		$model = self::pretty( $car['model'] ?? '' );
		$grade = $car['grade'];
		if ( '' === $grade ) {
			// Title is like "NISSAN SKYLINE 25GT TURBO": the grade is what follows make and model.
			$grade = trim( preg_replace( '/^' . preg_quote( str_replace( '_', ' ', $car['make'] ), '/' ) . '\s+' . preg_quote( str_replace( '_', ' ', $car['model'] ), '/' ) . '/i', '', $car['title'] ) );
			$grade = $grade === $car['title'] ? '' : $grade;
		}
		$title = trim( ( $car['year'] ?? '' ) . ' ' . $make . ' ' . $model . ( $grade ? ' ' . ucwords( strtolower( $grade ) ) : '' ) );

		$postarr = array(
			'post_type'   => TGI_Post_Type::PT,
			'post_status' => 'publish',
			'post_title'  => $title,
		);
		if ( $post_id ) {
			$postarr['ID'] = $post_id;
			$post_id       = wp_update_post( $postarr, true );
		} else {
			$postarr['post_name'] = sanitize_title( $title . '-' . $car['source_listing_id'] );
			$post_id              = wp_insert_post( $postarr, true );
		}
		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		$meta = array(
			'source_stock_id'   => $car['source_stock_id'],
			'source_listing_id' => $car['source_listing_id'],
			'source_url'        => $car['source_url'],
			'grade'             => $grade ? ucwords( strtolower( $grade ) ) : '',
			'year'              => $car['year'] ?? '',
			'reg_month'         => $car['reg_month'] ?? '',
			'mileage_km'        => $car['mileage_km'],
			'engine_cc'         => $car['engine_cc'],
			'drive'             => $car['drive'],
			'doors'             => $car['doors'],
			'colour'            => ucwords( strtolower( $car['colour'] ) ),
			'chassis'           => $car['chassis'],
			'model_code'        => $car['model_code'],
			'repair_history'    => $car['repair_history'],
			'location'          => $car['location'],
			'price_fob_jpy'     => $car['price_fob_jpy'],
			'price_usd'         => self::usd_price( $car['price_fob_jpy'] ),
			'features'          => implode( "\n", $car['features'] ),
			'source_updated'    => $car['source_updated'] ?? '',
			'last_seen'         => $now,
			'last_fetched'      => $now,
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $post_id, $k, null === $v ? '' : $v );
		}
		TGI_Post_Type::remember_listing( $car['source_listing_id'], $post_id );

		// Make > Model as parent/child terms.
		if ( $make ) {
			$make_id = self::term_id( $make, 'vehicle_make', 0 );
			$ids     = array( $make_id );
			if ( $model ) {
				$ids[] = self::term_id( $model, 'vehicle_make', $make_id );
			}
			wp_set_object_terms( $post_id, array_filter( $ids ), 'vehicle_make' );
		}
		self::set_simple_term( $post_id, $car['fuel'], 'vehicle_fuel' );
		self::set_simple_term( $post_id, $car['transmission'], 'vehicle_transmission' );
		self::set_simple_term( $post_id, $car['steering'], 'vehicle_steering' );
		self::set_simple_term( $post_id, $car['body'], 'vehicle_body' );

		self::queue_images( $post_id, $car['images'] );

		// Download the first photo straight away so the car has its featured image immediately.
		if ( ! has_post_thumbnail( $post_id ) && ! empty( $car['images'][0] ) ) {
			$tmp = array( 'images' => 0 );
			$res = self::job_image( $car['images'][0], array( 'post_id' => $post_id ), $tmp );
			if ( is_wp_error( $res ) ) {
				TGI_Queue::log( 'First photo failed for post ' . $post_id . ': ' . $res->get_error_message(), 'warning' );
			}
		}
		return $post_id;
	}

	private static function term_id( $name, $tax, $parent ) {
		$t = term_exists( $name, $tax, $parent );
		if ( ! $t ) {
			$t = wp_insert_term( $name, $tax, array( 'parent' => $parent ) );
		}
		return is_wp_error( $t ) ? 0 : (int) ( is_array( $t ) ? $t['term_id'] : $t );
	}

	private static function set_simple_term( $post_id, $value, $tax ) {
		$value = trim( (string) $value );
		if ( '' === $value || '-' === $value ) {
			return;
		}
		$map   = array( 'AT' => 'Automatic', 'MT' => 'Manual', 'CVT' => 'CVT (Automatic)' );
		$value = $map[ strtoupper( $value ) ] ?? ucwords( strtolower( $value ) );
		wp_set_object_terms( $post_id, $value, $tax );
	}

	/** Queue the first N photos when the photo list changed (or the car is new). */
	private static function queue_images( $post_id, array $images ) {
		$limit = (int) TGI_Settings::get( 'images_per_car' );
		$all   = $images; // Every photo Goo-net still shows for this car.
		if ( $limit > 0 ) {
			$images = array_slice( $images, 0, $limit );
		}
		$old = get_post_meta( $post_id, '_tgi_image_sources', true );
		if ( $old === $images ) {
			return;
		}
		update_post_meta( $post_id, '_tgi_image_sources', $images );

		// Keep every gallery image that is still on Goo-net, even beyond the photo limit (0.12.0: lowering the limit
		// never trims cars that already have more photos); delete only photos Goo-net no longer shows.
		$gallery = array_filter( (array) get_post_meta( $post_id, 'gallery', true ) );
		$keep    = array();
		foreach ( $gallery as $att_id ) {
			$src = get_post_meta( $att_id, '_tgi_source_url', true );
			if ( in_array( $src, $all, true ) ) {
				$keep[] = (int) $att_id;
			} elseif ( $src ) {
				wp_delete_attachment( $att_id, true );
			}
		}
		update_post_meta( $post_id, 'gallery', $keep );

		foreach ( $images as $pos => $url ) {
			TGI_Queue::push( 'image', $url, array( 'post_id' => $post_id, 'pos' => $pos ), 0 );
		}
	}

	private static function job_image( $url, $data, &$stats ) {
		$post_id = (int) ( $data['post_id'] ?? 0 );
		if ( ! $post_id || ! get_post( $post_id ) ) {
			return true;
		}
		$wanted = (array) get_post_meta( $post_id, '_tgi_image_sources', true );
		if ( ! in_array( $url, $wanted, true ) ) {
			return true; // Photo no longer listed.
		}
		$gallery = array_filter( (array) get_post_meta( $post_id, 'gallery', true ) );
		foreach ( $gallery as $att_id ) {
			if ( get_post_meta( $att_id, '_tgi_source_url', true ) === $url ) {
				return true; // Already downloaded.
			}
		}
		$att_id = TGI_Fetcher::sideload_image( $url, $post_id, get_the_title( $post_id ) );
		if ( is_wp_error( $att_id ) ) {
			return $att_id;
		}
		$stats['images']++;

		// Re-read, add, and sort by the order photos appear on Goo-net.
		$gallery   = array_filter( (array) get_post_meta( $post_id, 'gallery', true ) );
		$gallery[] = (int) $att_id;
		$order     = array_flip( $wanted );
		usort( $gallery, function ( $a, $b ) use ( $order ) {
			$pa = $order[ get_post_meta( $a, '_tgi_source_url', true ) ] ?? 999;
			$pb = $order[ get_post_meta( $b, '_tgi_source_url', true ) ] ?? 999;
			return $pa <=> $pb;
		} );
		update_post_meta( $post_id, 'gallery', array_values( $gallery ) );
		set_post_thumbnail( $post_id, $gallery[0] );
		return true;
	}

	/**
	 * Queue every photo that a car lists but has not downloaded yet (cars imported before photos were prioritised).
	 * Returns the number of photos queued.
	 */
	public static function fill_missing_galleries() {
		$queued = 0;
		$cars   = 0;
		$paged  = 1;
		$limit  = (int) TGI_Settings::get( 'images_per_car' );
		do {
			$ids = get_posts(
				array(
					'post_type'      => TGI_Post_Type::PT,
					'post_status'    => 'any',
					'fields'         => 'ids',
					'posts_per_page' => 200,
					'paged'          => $paged++,
					'no_found_rows'  => true,
				)
			);
			foreach ( $ids as $post_id ) {
				$wanted = array_values( array_filter( (array) get_post_meta( $post_id, '_tgi_image_sources', true ) ) );
				if ( $limit > 0 ) {
					$wanted = array_slice( $wanted, 0, $limit );
				}
				if ( ! $wanted ) {
					continue;
				}
				$have = array();
				foreach ( array_filter( (array) get_post_meta( $post_id, 'gallery', true ) ) as $att_id ) {
					$have[] = get_post_meta( $att_id, '_tgi_source_url', true );
				}
				$missing = array_diff( $wanted, $have );
				foreach ( $missing as $url ) {
					TGI_Queue::push( 'image', $url, array( 'post_id' => $post_id ) );
					$queued++;
				}
				if ( $missing ) {
					$cars++;
				}
			}
		} while ( $ids );
		if ( $queued ) {
			TGI_Queue::log( 'Gallery fill: queued ' . $queued . ' missing photos for ' . $cars . ' cars.' );
			self::kick();
		}
		return $queued;
	}

	/* ---------------------------------------------------------------- Pricing */

	/** JPY per 1 USD. Auto mode reads a free daily rate and falls back to the manual rate. */
	public static function jpy_per_usd() {
		if ( 'manual' === TGI_Settings::get( 'rate_mode' ) ) {
			return (float) TGI_Settings::get( 'manual_rate' );
		}
		$rate = (float) get_option( 'tgi_rate_jpy_usd', 0 );
		return $rate > 0 ? $rate : (float) TGI_Settings::get( 'manual_rate' );
	}

	public static function usd_price( $jpy ) {
		if ( ! $jpy ) {
			return '';
		}
		$usd = $jpy / self::jpy_per_usd();
		$mv  = (float) TGI_Settings::get( 'markup_value' );
		$usd = 'percent' === TGI_Settings::get( 'markup_type' ) ? $usd * ( 1 + $mv / 100 ) : $usd + $mv;
		$r   = max( 1, (int) TGI_Settings::get( 'round_to' ) );
		return (int) ( round( $usd / $r ) * $r );
	}

	/** Daily: refresh the exchange rate, then recalculate every car's USD price. */
	public static function refresh_rate_and_prices() {
		if ( 'auto' === TGI_Settings::get( 'rate_mode' ) ) {
			$res = wp_remote_get( 'https://open.er-api.com/v6/latest/USD', array( 'timeout' => 15 ) );
			if ( ! is_wp_error( $res ) ) {
				$json = json_decode( wp_remote_retrieve_body( $res ), true );
				if ( ! empty( $json['rates']['JPY'] ) ) {
					update_option( 'tgi_rate_jpy_usd', (float) $json['rates']['JPY'], false );
					update_option( 'tgi_rate_updated', current_time( 'mysql' ), false );
				}
			}
		}
		self::recalc_all_prices();
	}

	public static function recalc_all_prices() {
		$paged = 1;
		do {
			$ids = get_posts(
				array(
					'post_type'      => TGI_Post_Type::PT,
					'post_status'    => 'any',
					'fields'         => 'ids',
					'posts_per_page' => 500,
					'paged'          => $paged++,
					'no_found_rows'  => true,
				)
			);
			foreach ( $ids as $id ) {
				if ( get_post_meta( $id, 'lock_fields', true ) ) {
					continue;
				}
				update_post_meta( $id, 'price_usd', self::usd_price( (int) get_post_meta( $id, 'price_fob_jpy', true ) ) );
			}
		} while ( $ids );
	}
}
