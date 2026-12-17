<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front end: templates, filters on the stock list, styles, and shortcodes.
 * A theme can override templates by copying them to {theme}/transasia/archive-vehicle.php or single-vehicle.php.
 */
class TGI_Frontend {

	const PER_PAGE = 30;

	public static function init() {
		add_filter( 'template_include', array( __CLASS__, 'template' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'filter_query' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_shortcode( 'tgi_latest', array( __CLASS__, 'sc_latest' ) );
		add_shortcode( 'tgi_makes', array( __CLASS__, 'sc_makes' ) );
		add_shortcode( 'tgi_search', array( __CLASS__, 'sc_search' ) );
	}

	public static function is_vehicle_page() {
		return is_post_type_archive( TGI_Post_Type::PT ) || is_singular( TGI_Post_Type::PT ) || is_tax( array_keys( TGI_Post_Type::taxonomies() ) );
	}

	public static function template( $template ) {
		if ( is_singular( TGI_Post_Type::PT ) ) {
			return self::locate( 'single-vehicle.php' );
		}
		if ( is_post_type_archive( TGI_Post_Type::PT ) || is_tax( array_keys( TGI_Post_Type::taxonomies() ) ) ) {
			return self::locate( 'archive-vehicle.php' );
		}
		return $template;
	}

	public static function locate( $file ) {
		$theme = locate_template( 'transasia/' . $file );
		return $theme ? $theme : TGI_DIR . 'templates/' . $file;
	}

	public static function assets() {
		wp_register_style( 'tgi-vehicles', TGI_URL . 'assets/vehicles.css', array(), TGI_VERSION );
		wp_register_script( 'tgi-vehicles', TGI_URL . 'assets/vehicles.js', array(), TGI_VERSION, true );
		if ( self::is_vehicle_page() ) {
			wp_enqueue_style( 'tgi-vehicles' );
			wp_enqueue_script( 'tgi-vehicles' );
		}
	}

	/* ---------------------------------------------------------------- Filters */

	public static function filters() {
		$g   = function ( $k ) {
			return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore
		};
		return array(
			'q'            => $g( 'q' ),
			'make'         => sanitize_title( $g( 'make' ) ),
			'model'        => sanitize_title( $g( 'model' ) ),
			'body'         => sanitize_title( $g( 'body' ) ),
			'fuel'         => sanitize_title( $g( 'fuel' ) ),
			'transmission' => sanitize_title( $g( 'transmission' ) ),
			'steering'     => sanitize_title( $g( 'steering' ) ),
			'year_min'     => absint( $g( 'year_min' ) ),
			'year_max'     => absint( $g( 'year_max' ) ),
			'price_min'    => absint( $g( 'price_min' ) ),
			'price_max'    => absint( $g( 'price_max' ) ),
			'km_max'       => absint( $g( 'km_max' ) ),
			'sort'         => in_array( $g( 'sort' ), array( 'newest', 'price_asc', 'price_desc', 'year_desc', 'km_asc' ), true ) ? $g( 'sort' ) : 'newest',
		);
	}

	public static function filter_query( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}
		if ( ! ( $q->is_post_type_archive( TGI_Post_Type::PT ) || $q->is_tax( array_keys( TGI_Post_Type::taxonomies() ) ) ) ) {
			return;
		}
		$f = self::filters();
		$q->set( 'post_type', TGI_Post_Type::PT );
		$q->set( 'posts_per_page', self::PER_PAGE );

		$tax = array();
		$mm  = $f['model'] ? $f['model'] : $f['make'];
		if ( $mm ) {
			$tax[] = array( 'taxonomy' => 'vehicle_make', 'field' => 'slug', 'terms' => $mm );
		}
		foreach ( array( 'body' => 'vehicle_body', 'fuel' => 'vehicle_fuel', 'transmission' => 'vehicle_transmission', 'steering' => 'vehicle_steering' ) as $k => $t ) {
			if ( $f[ $k ] ) {
				$tax[] = array( 'taxonomy' => $t, 'field' => 'slug', 'terms' => $f[ $k ] );
			}
		}
		if ( $tax ) {
			$existing = (array) $q->get( 'tax_query' );
			$q->set( 'tax_query', array_merge( array( 'relation' => 'AND' ), array_filter( $existing ), $tax ) );
		}

		$meta = array( 'relation' => 'AND' );
		if ( $f['year_min'] ) {
			$meta[] = array( 'key' => 'year', 'value' => $f['year_min'], 'compare' => '>=', 'type' => 'NUMERIC' );
		}
		if ( $f['year_max'] ) {
			$meta[] = array( 'key' => 'year', 'value' => $f['year_max'], 'compare' => '<=', 'type' => 'NUMERIC' );
		}
		if ( $f['price_min'] ) {
			$meta[] = array( 'key' => 'price_usd', 'value' => $f['price_min'], 'compare' => '>=', 'type' => 'NUMERIC' );
		}
		if ( $f['price_max'] ) {
			$meta[] = array( 'key' => 'price_usd', 'value' => $f['price_max'], 'compare' => '<=', 'type' => 'NUMERIC' );
		}
		if ( $f['km_max'] ) {
			$meta[] = array( 'key' => 'mileage_km', 'value' => $f['km_max'], 'compare' => '<=', 'type' => 'NUMERIC' );
		}

		switch ( $f['sort'] ) {
			case 'price_asc':
			case 'price_desc':
				$meta['price_clause'] = array( 'key' => 'price_usd', 'type' => 'NUMERIC' );
				$q->set( 'orderby', array( 'price_clause' => 'price_asc' === $f['sort'] ? 'ASC' : 'DESC' ) );
				break;
			case 'year_desc':
				$meta['year_clause'] = array( 'key' => 'year', 'type' => 'NUMERIC' );
				$q->set( 'orderby', array( 'year_clause' => 'DESC', 'date' => 'DESC' ) );
				break;
			case 'km_asc':
				$meta['km_clause'] = array( 'key' => 'mileage_km', 'type' => 'NUMERIC' );
				$q->set( 'orderby', array( 'km_clause' => 'ASC' ) );
				break;
			default:
				$q->set( 'orderby', 'date' );
				$q->set( 'order', 'DESC' );
		}
		if ( count( $meta ) > 1 ) {
			$q->set( 'meta_query', $meta );
		}
		if ( $f['q'] ) {
			$q->set( 's', $f['q'] );
		}
	}

	/* ---------------------------------------------------------------- Helpers for templates */

	/**
	 * get_terms() kept for 15 minutes (0.10.0). The filter lists and make menus count every car each time;
	 * with many thousands of cars that is one of the slowest parts of a page.
	 */
	public static function cached_terms( array $args ) {
		$key = 'tgi_terms_' . md5( wp_json_encode( $args ) . get_option( 'tgi_terms_gen', '' ) );
		$hit = get_transient( $key );
		if ( is_array( $hit ) ) {
			return $hit;
		}
		$terms = get_terms( $args );
		if ( is_wp_error( $terms ) ) {
			return array();
		}
		set_transient( $key, $terms, 15 * MINUTE_IN_SECONDS );
		return $terms;
	}

	public static function price_html( $post_id ) {
		$p = (int) get_post_meta( $post_id, 'price_usd', true );
		return $p ? '$' . number_format( $p ) : 'Ask for price';
	}

	public static function term_name( $post_id, $tax, $child = false ) {
		$terms = get_the_terms( $post_id, $tax );
		if ( ! $terms || is_wp_error( $terms ) ) {
			return '';
		}
		foreach ( $terms as $t ) {
			if ( ! $child || $t->parent ) {
				return $t->name;
			}
		}
		return $terms[0]->name;
	}

	public static function make_name( $post_id ) {
		$terms = get_the_terms( $post_id, 'vehicle_make' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				if ( ! $t->parent ) {
					return $t->name;
				}
			}
		}
		return '';
	}

	public static function gallery( $post_id ) {
		$ids = array_filter( array_map( 'intval', (array) get_post_meta( $post_id, 'gallery', true ) ) );
		if ( ! $ids && has_post_thumbnail( $post_id ) ) {
			$ids = array( get_post_thumbnail_id( $post_id ) );
		}
		return $ids;
	}

	public static function card_image( $post_id ) {
		$ids = self::gallery( $post_id );
		return $ids ? wp_get_attachment_image_url( $ids[0], 'medium_large' ) : '';
	}

	public static function whatsapp_link( $post_id ) {
		$n = TGI_Settings::get( 'whatsapp' );
		if ( ! $n ) {
			return '';
		}
		$text = sprintf( "Hi, I'm interested in %s (Stock %s): %s", get_the_title( $post_id ), get_post_meta( $post_id, 'source_stock_id', true ), get_permalink( $post_id ) );
		return 'https://wa.me/' . $n . '?text=' . rawurlencode( $text );
	}

	public static function current_url_with( $args ) {
		$base = remove_query_arg( 'paged', add_query_arg( null, null ) );
		$base = preg_replace( '#/page/\d+/?#', '/', $base );
		return add_query_arg( $args, $base );
	}

	/** Render one vehicle card. */
	public static function card( $post_id ) {
		include self::locate( 'parts/card.php' );
	}

	/* ---------------------------------------------------------------- Shortcodes */

	/** [tgi_latest count="6" title="Latest arrivals"] */
	public static function sc_latest( $atts ) {
		$a = shortcode_atts( array( 'count' => 6, 'title' => 'Latest arrivals', 'make' => '' ), $atts );
		wp_enqueue_style( 'tgi-vehicles' );
		$args = array( 'post_type' => TGI_Post_Type::PT, 'posts_per_page' => (int) $a['count'], 'no_found_rows' => true );
		if ( $a['make'] ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'vehicle_make', 'field' => 'slug', 'terms' => sanitize_title( $a['make'] ) ) );
		}
		$q = new WP_Query( $args );
		ob_start();
		echo '<section class="tgi tgi-latest"><div class="tgi-section-head"><div><span class="tgi-eyebrow">New stock</span><h2>' . esc_html( $a['title'] ) . '</h2></div><a class="tgi-btn tgi-btn-navy" href="' . esc_url( get_post_type_archive_link( TGI_Post_Type::PT ) ) . '">View all cars &rarr;</a></div><div class="tgi-grid">';
		while ( $q->have_posts() ) {
			$q->the_post();
			self::card( get_the_ID() );
		}
		wp_reset_postdata();
		echo '</div></section>';
		return ob_get_clean();
	}

	/** [tgi_makes] grid of makes with counts. */
	public static function sc_makes() {
		wp_enqueue_style( 'tgi-vehicles' );
		$terms = self::cached_terms( array( 'taxonomy' => 'vehicle_make', 'parent' => 0, 'hide_empty' => true ) );
		$out = '<section class="tgi tgi-makes"><div class="tgi-section-head"><div><span class="tgi-eyebrow">Browse</span><h2>Shop by make</h2></div></div><div class="tgi-make-grid">';
		foreach ( $terms as $t ) {
			$out .= '<a class="tgi-make" href="' . esc_url( add_query_arg( 'make', $t->slug, get_post_type_archive_link( TGI_Post_Type::PT ) ) ) . '"><strong>' . esc_html( $t->name ) . '</strong><span>' . (int) $t->count . ' cars</span></a>';
		}
		return $out . '</div></section>';
	}

	/** [tgi_search] the header search bar. */
	public static function sc_search() {
		wp_enqueue_style( 'tgi-vehicles' );
		return '<form class="tgi tgi-searchbar" action="' . esc_url( get_post_type_archive_link( TGI_Post_Type::PT ) ) . '"><input type="search" name="q" placeholder="Search by make, model or type"><button class="tgi-btn tgi-btn-red">Search</button></form>';
	}
}
