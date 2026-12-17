<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin settings, stored in one option.
 */
class TGI_Settings {

	const OPTION = 'tgi_settings';

	public static function defaults() {
		return array(
			'enabled'          => 1,
			// Empty or ALL = every make listed on Goo-net. Or one per line: MAKE, or MAKE/MODEL.
			'targets'          => '',
			'schedule'         => 'daily',   // tgi_hourly | tgi_2hours | daily
			'start_time'       => '02:00',   // site time, used for daily runs
			'request_delay'    => 3,         // seconds between requests
			'jobs_per_tick'    => 25,        // queue jobs per 5-minute worker tick
			'images_per_car'   => 6,         // 0 = all images (0.12.0: default 6, was 15)
			'refresh_days'     => 3,         // re-read a known car's detail page after N days
			'per_make_cap'     => 100,       // new cars per make per round, then move to the next make
			'per_make_max'     => 0,         // most cars per make in total, 0 = no limit
			'extra_makes'      => '',        // one MAKE per line, added to every full run
			'continuous'       => 1,         // start the next run as soon as the queue is empty
			'rate_mode'        => 'auto',    // auto | manual
			'manual_rate'      => 150,       // JPY per 1 USD when manual
			'markup_type'      => 'fixed',   // fixed | percent
			'markup_value'     => 0,
			'round_to'         => 10,        // round USD price to nearest N
			'whatsapp'         => '',        // e.g. 923001234567
			'sales_phone'      => '',
			'enquiry_email'    => get_option( 'admin_email' ),
			'user_agent'       => '',
			'header_footer'    => 1,
			'logo_url'         => '',
			'stock_slug'       => 'cars',  // stock list address: /cars/
			'footer_about'     => 'Quality used vehicles exported directly from Japan, with clear prices and reliable shipping.',
			'social_facebook'  => '',
			'social_instagram' => '',
			'social_youtube'   => '',
			'seo_title'        => '',  // empty = TGI_SEO::default_title()
			'seo_desc'         => '',  // empty = TGI_SEO::default_desc()
		);
	}

	public static function all() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	public static function sanitize( $in ) {
		$d   = self::defaults();
		$out = array();

		$out['enabled']        = empty( $in['enabled'] ) ? 0 : 1;
		$out['targets']        = self::clean_targets( isset( $in['targets'] ) ? $in['targets'] : '' );
		$out['schedule']       = in_array( $in['schedule'] ?? '', array( 'tgi_hourly', 'tgi_2hours', 'daily' ), true ) ? $in['schedule'] : $d['schedule'];
		$out['start_time']     = preg_match( '/^\d{2}:\d{2}$/', $in['start_time'] ?? '' ) ? $in['start_time'] : $d['start_time'];
		$out['request_delay']  = max( 2, min( 30, (int) ( $in['request_delay'] ?? $d['request_delay'] ) ) );
		$out['jobs_per_tick']  = max( 1, min( 60, (int) ( $in['jobs_per_tick'] ?? $d['jobs_per_tick'] ) ) );
		$out['images_per_car'] = max( 0, min( 30, (int) ( $in['images_per_car'] ?? $d['images_per_car'] ) ) ); // 0 = no limit
		$out['refresh_days']   = max( 1, min( 60, (int) ( $in['refresh_days'] ?? $d['refresh_days'] ) ) );
		$out['extra_makes']    = self::clean_targets( preg_replace( '#/.*$#m', '', (string) ( $in['extra_makes'] ?? '' ) ) );
		$out['continuous']     = empty( $in['continuous'] ) ? 0 : 1;
		$out['per_make_cap']   = max( 1, min( 10000, (int) ( $in['per_make_cap'] ?? $d['per_make_cap'] ) ) );
		$out['per_make_max']   = max( 0, min( 100000, (int) ( $in['per_make_max'] ?? $d['per_make_max'] ) ) );
		$out['rate_mode']      = ( ( $in['rate_mode'] ?? '' ) === 'manual' ) ? 'manual' : 'auto';
		$out['manual_rate']    = max( 1, (float) ( $in['manual_rate'] ?? $d['manual_rate'] ) );
		$out['markup_type']    = ( ( $in['markup_type'] ?? '' ) === 'percent' ) ? 'percent' : 'fixed';
		$out['markup_value']   = (float) ( $in['markup_value'] ?? 0 );
		$out['round_to']       = max( 1, (int) ( $in['round_to'] ?? $d['round_to'] ) );
		$out['whatsapp']       = preg_replace( '/\D/', '', $in['whatsapp'] ?? '' );
		$out['sales_phone']    = sanitize_text_field( $in['sales_phone'] ?? '' );
		$out['enquiry_email']  = sanitize_email( $in['enquiry_email'] ?? '' );
		$out['user_agent']     = sanitize_text_field( $in['user_agent'] ?? '' );
		$out['header_footer']  = empty( $in['header_footer'] ) ? 0 : 1;
		$out['logo_url']       = esc_url_raw( $in['logo_url'] ?? '' );
		$out['stock_slug']     = sanitize_title( $in['stock_slug'] ?? '' );
		$out['stock_slug']     = $out['stock_slug'] ? $out['stock_slug'] : 'cars';
		if ( $out['stock_slug'] !== self::get( 'stock_slug' ) ) {
			update_option( 'tgi_flush_rewrite', 1, false );
		}
		$out['footer_about']   = sanitize_textarea_field( $in['footer_about'] ?? '' );
		$out['seo_title'] = sanitize_text_field( $in['seo_title'] ?? '' );
		$out['seo_desc']  = sanitize_textarea_field( $in['seo_desc'] ?? '' );
		foreach ( array( 'social_facebook', 'social_instagram', 'social_youtube' ) as $k ) {
			$out[ $k ] = esc_url_raw( $in[ $k ] ?? '' );
		}

		return $out;
	}

	/** Uppercase, strip junk, one MAKE or MAKE/MODEL per line. */
	public static function clean_targets( $raw ) {
		$lines = preg_split( '/[\r\n,]+/', (string) $raw );
		$out   = array();
		foreach ( $lines as $line ) {
			$line = strtoupper( trim( $line, " \t/" ) );
			$line = preg_replace( '/\s+/', '_', $line );
			if ( preg_match( '#^[A-Z0-9_\-\.]+(/[A-Z0-9_\-\.]+)?$#', $line ) ) {
				$out[] = $line;
			}
		}
		return implode( "\n", array_unique( $out ) );
	}

	/** Returns array of MAKE or MAKE/MODEL, or array( 'ALL' ) for every make on Goo-net. */
	public static function targets() {
		$t = trim( (string) self::get( 'targets' ) );
		if ( '' === $t ) {
			return array( 'ALL' );
		}
		$list = explode( "\n", $t );
		return in_array( 'ALL', $list, true ) ? array( 'ALL' ) : $list;
	}
}
