<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Automatic SEO title and meta description for every car, from templates in Settings.
 *
 * Works through Yoast SEO's filters, so it covers every car (old and new) without
 * writing anything to the database. If you type your own SEO title or description
 * for a car in the Yoast box, Yoast's value is used and the template is skipped.
 * Without Yoast, the plugin sets the page title and meta description itself.
 */
class TGI_SEO {

	public static function default_title() {
		return '{year} {make} {model} for sale | {mileage} km, {fuel}, {transmission} | FOB {price} | {site}';
	}

	public static function default_desc() {
		return 'Used {year} {make} {model} {grade} from Japan. {mileage} km, {engine} cc, {fuel}, {transmission}, {colour}. FOB price {price}. Stock no. {stock}. Contact us for a CIF quote to your port.';
	}

	public static function init() {
		add_filter( 'wpseo_title', array( __CLASS__, 'yoast_title' ), 20 );
		add_filter( 'wpseo_opengraph_title', array( __CLASS__, 'yoast_title' ), 20 );
		add_filter( 'wpseo_twitter_title', array( __CLASS__, 'yoast_title' ), 20 );
		add_filter( 'wpseo_metadesc', array( __CLASS__, 'yoast_desc' ), 20 );
		add_filter( 'wpseo_opengraph_desc', array( __CLASS__, 'yoast_desc' ), 20 );
		add_filter( 'wpseo_twitter_description', array( __CLASS__, 'yoast_desc' ), 20 );

		// No Yoast: set the title and description ourselves.
		add_filter( 'pre_get_document_title', array( __CLASS__, 'plain_title' ), 20 );
		add_action( 'wp_head', array( __CLASS__, 'plain_desc' ), 1 );
	}

	private static function yoast_active() {
		return defined( 'WPSEO_VERSION' );
	}

	private static function car_id() {
		return is_singular( TGI_Post_Type::PT ) ? get_queried_object_id() : 0;
	}

	public static function vars( $post_id ) {
		$m     = function ( $k ) use ( $post_id ) {
			return (string) get_post_meta( $post_id, $k, true );
		};
		$price = (int) $m( 'price_usd' );
		$km    = $m( 'mileage_km' );
		$cc    = $m( 'engine_cc' );
		return array(
			'title'        => get_the_title( $post_id ),
			'year'         => $m( 'year' ),
			'make'         => TGI_Frontend::make_name( $post_id ),
			'model'        => TGI_Frontend::term_name( $post_id, 'vehicle_make', true ),
			'grade'        => $m( 'grade' ),
			'price'        => $price ? '$' . number_format( $price ) : '',
			'mileage'      => '' !== $km ? number_format( (int) $km ) : '',
			'engine'       => $cc ? number_format( (int) $cc ) : '',
			'fuel'         => TGI_Frontend::term_name( $post_id, 'vehicle_fuel' ),
			'transmission' => TGI_Frontend::term_name( $post_id, 'vehicle_transmission' ),
			'steering'     => TGI_Frontend::term_name( $post_id, 'vehicle_steering' ),
			'body'         => TGI_Frontend::term_name( $post_id, 'vehicle_body' ),
			'colour'       => $m( 'colour' ),
			'stock'        => $m( 'source_stock_id' ),
			'site'         => get_bloginfo( 'name' ),
		);
	}

	/**
	 * Fill a template. A piece of text between separators (" | ", ", ", ". ") whose
	 * placeholders are all empty is dropped, so missing data never leaves "FOB  |" or ", ,".
	 */
	public static function render( $tpl, array $vars ) {
		$parts = preg_split( '/(\s\|\s|,\s|\.\s)/', (string) $tpl, -1, PREG_SPLIT_DELIM_CAPTURE );
		$out   = '';
		$sep   = '';
		foreach ( $parts as $i => $piece ) {
			if ( 1 === $i % 2 ) {
				$sep = $piece;
				continue;
			}
			preg_match_all( '/\{(\w+)\}/', $piece, $m );
			$keys = $m[1];
			if ( $keys ) {
				$filled = array_filter( $keys, function ( $k ) use ( $vars ) {
					return isset( $vars[ $k ] ) && '' !== trim( (string) $vars[ $k ] );
				} );
				if ( ! $filled ) {
					continue; // Drop this piece and its separator.
				}
			}
			$text = preg_replace_callback( '/\{(\w+)\}/', function ( $mm ) use ( $vars ) {
				return isset( $vars[ $mm[1] ] ) ? (string) $vars[ $mm[1] ] : '';
			}, $piece );
			$text = trim( preg_replace( '/\s+/', ' ', $text ) );
			if ( '' === $text ) {
				continue;
			}
			$out .= ( '' === $out ? '' : $sep ) . $text;
		}
		return trim( $out, " |,\t\n" );
	}

	public static function title_for( $post_id ) {
		$tpl = TGI_Settings::get( 'seo_title' );
		return self::render( $tpl ? $tpl : self::default_title(), self::vars( $post_id ) );
	}

	public static function desc_for( $post_id ) {
		$tpl  = TGI_Settings::get( 'seo_desc' );
		$desc = self::render( $tpl ? $tpl : self::default_desc(), self::vars( $post_id ) );
		return mb_strlen( $desc ) > 300 ? mb_substr( $desc, 0, 297 ) . '...' : $desc;
	}

	/** Yoast: use our template unless someone typed an SEO title in the Yoast box for this car. */
	public static function yoast_title( $title ) {
		$id = self::car_id();
		if ( ! $id || '' !== (string) get_post_meta( $id, '_yoast_wpseo_title', true ) ) {
			return $title;
		}
		$t = self::title_for( $id );
		return $t ? $t : $title;
	}

	public static function yoast_desc( $desc ) {
		$id = self::car_id();
		if ( ! $id || '' !== (string) get_post_meta( $id, '_yoast_wpseo_metadesc', true ) ) {
			return $desc;
		}
		$d = self::desc_for( $id );
		return $d ? $d : $desc;
	}

	public static function plain_title( $title ) {
		$id = self::car_id();
		if ( ! $id || self::yoast_active() ) {
			return $title;
		}
		$t = self::title_for( $id );
		return $t ? $t : $title;
	}

	public static function plain_desc() {
		$id = self::car_id();
		if ( ! $id || self::yoast_active() || defined( 'RANK_MATH_VERSION' ) ) {
			return;
		}
		$d = self::desc_for( $id );
		if ( $d ) {
			echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		}
	}
}
