<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Polite HTTP fetching: one request at a time, a pause between requests, an honest User-Agent,
 * a short cache, and a circuit breaker that pauses the importer after repeated blocks.
 */
class TGI_Fetcher {

	private static $last_request = array();

	public static function user_agent() {
		$ua = TGI_Settings::get( 'user_agent' );
		return $ua ? $ua : 'Mozilla/5.0 (compatible; TransAsiaImporter/' . TGI_VERSION . '; +' . home_url( '/' ) . ')';
	}

	/** Is $url on a host we are allowed to fetch, and not under a path robots.txt disallows? */
	public static function allowed( $url ) {
		$p = wp_parse_url( $url );
		if ( empty( $p['host'] ) || ! in_array( $p['host'], array( 'www.goo-net-exchange.com', 'picture1.goo-net.com' ), true ) ) {
			return false;
		}
		if ( 'www.goo-net-exchange.com' === $p['host'] ) {
			$path = isset( $p['path'] ) ? $p['path'] : '/';
			// Paths disallowed by goo-net-exchange.com/robots.txt (checked 2026-12-01).
			if ( preg_match( '#^/(rd|php|ipn|goonet|car)/|/php/|^/summary\.html#', $path ) ) {
				return false;
			}
		}
		return true;
	}

	/** Pause between requests to the same host. Photos come from a separate image server, so they use a shorter pause. */
	private static function throttle( $host = 'page' ) {
		$delay = (float) TGI_Settings::get( 'request_delay' );
		if ( 'image' === $host ) {
			$delay = max( 1.0, $delay / 2 );
		}
		$last = isset( self::$last_request[ $host ] ) ? self::$last_request[ $host ] : 0.0;
		$wait = $last + $delay + ( mt_rand( 0, 500 ) / 1000 ) - microtime( true );
		if ( $wait > 0 ) {
			usleep( (int) ( $wait * 1000000 ) );
		}
		self::$last_request[ $host ] = microtime( true );
	}

	/**
	 * Fetch a page's HTML. Returns string, or WP_Error.
	 */
	public static function get_html( $url, $use_cache = true ) {
		if ( ! self::allowed( $url ) ) {
			return new WP_Error( 'tgi_not_allowed', 'URL not allowed: ' . $url );
		}
		$key = 'tgi_html_' . md5( $url );
		if ( $use_cache ) {
			$cached = get_transient( $key );
			if ( false !== $cached ) {
				return $cached;
			}
		}

		self::throttle();
		$res = wp_remote_get(
			$url,
			array(
				'timeout'     => 25,
				'redirection' => 3,
				'user-agent'  => self::user_agent(),
				'headers'     => array(
					'Accept'          => 'text/html,application/xhtml+xml',
					'Accept-Language' => 'en-US,en;q=0.9',
				),
			)
		);

		if ( is_wp_error( $res ) ) {
			self::strike( $res->get_error_message() );
			return $res;
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		$body = (string) wp_remote_retrieve_body( $res );

		if ( 404 === $code || 410 === $code ) {
			return new WP_Error( 'tgi_gone', 'Page not found (' . $code . '): ' . $url );
		}
		if ( 200 !== $code || self::looks_blocked( $body ) ) {
			self::strike( 'HTTP ' . $code . ' on ' . $url );
			return new WP_Error( 'tgi_blocked', 'Blocked or bad response (HTTP ' . $code . '): ' . $url );
		}

		delete_option( 'tgi_strikes' );
		set_transient( $key, $body, HOUR_IN_SECONDS );
		return $body;
	}

	private static function looks_blocked( $body ) {
		if ( strlen( $body ) < 500 ) {
			return true;
		}
		return (bool) preg_match( '/captcha|Just a moment|Access Denied|cf-challenge|are you a robot/i', substr( $body, 0, 20000 ) );
	}

	/** Three failed or blocked requests in a row pause the importer for 6 hours and email the admin. */
	private static function strike( $why ) {
		$n = (int) get_option( 'tgi_strikes', 0 ) + 1;
		update_option( 'tgi_strikes', $n, false );
		if ( $n >= 3 && ! get_transient( 'tgi_paused' ) ) {
			set_transient( 'tgi_paused', $why, 6 * HOUR_IN_SECONDS );
			TGI_Queue::log( 'Importer paused for 6 hours after 3 failed requests in a row. Last: ' . $why, 'error' );
			$to = TGI_Settings::get( 'enquiry_email' );
			if ( $to ) {
				wp_mail( $to, '[TransAsia] Goo-net importer paused', "The importer got 3 failed or blocked responses in a row and paused for 6 hours.\n\nLast error: $why\n\nCheck Vehicles > Goo-net Importer > Logs." );
			}
			delete_option( 'tgi_strikes' );
		}
	}

	public static function is_paused() {
		return (bool) get_transient( 'tgi_paused' );
	}

	/** Thumbnails made for imported car photos: list thumbnail, card, gallery. */
	public static function car_image_sizes( $sizes ) {
		return array_intersect_key( (array) $sizes, array_flip( array( 'thumbnail', 'medium', 'medium_large', 'large' ) ) );
	}

	/** Download an image into the Media Library, attached to $post_id. Returns attachment id or WP_Error. */
	public static function sideload_image( $url, $post_id, $title ) {
		if ( ! self::allowed( $url ) ) {
			return new WP_Error( 'tgi_not_allowed', 'Image URL not allowed: ' . $url );
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		self::throttle( 'image' );
		$tmp = download_url( $url, 30 );
		if ( is_wp_error( $tmp ) ) {
			return $tmp;
		}
		$name = basename( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		if ( ! preg_match( '/\.(jpe?g|png|webp)$/i', $name ) ) {
			$name .= '.jpg';
		}
		$file = array( 'name' => sanitize_file_name( $name ), 'tmp_name' => $tmp );
		// 0.10.0: make only the sizes the car pages use, not every size the theme and plugins register.
		add_filter( 'intermediate_image_sizes_advanced', array( __CLASS__, 'car_image_sizes' ), 99 );
		$id = media_handle_sideload( $file, $post_id, $title );
		remove_filter( 'intermediate_image_sizes_advanced', array( __CLASS__, 'car_image_sizes' ), 99 );
		if ( is_wp_error( $id ) ) {
			@unlink( $tmp ); // phpcs:ignore
			return $id;
		}
		update_post_meta( $id, '_tgi_source_url', esc_url_raw( $url ) );
		return $id;
	}
}
