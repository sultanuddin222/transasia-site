<?php
/**
 * TransAsia Autos: SEO snippet (works together with Yoast SEO and the Goo-net Importer).
 *
 * What it does on the public site:
 *  - Search title and description for every main page, blog country page, stock list, make, model and car.
 *  - The same texts for WhatsApp / Facebook / X previews, plus a preview image where Yoast has none.
 *  - One correct main address (canonical) for the stock list (/cars/) and for ?make= and ?model= filter links.
 *  - Own heading and a short text with internal links on every make, model and car page.
 *  - Company details (address, phone, email, markets) in the structured data Google reads.
 *  - Hides the WordPress sample page from Google.
 *
 * A title or description typed into the Yoast box of a page, category or car always wins.
 * Nothing is written into pages or cars. Switch the snippet off and everything is as before.
 */

if ( ! function_exists( 'ta_seo_config' ) ) :

function ta_seo_config() {
	return array(
		'live'     => false,  // false = only visible with ?ta_seo_preview=1 at the end of an address.
		'version'  => '1.0.1',
		'brand'    => 'Trans Asia Autos',
		'stock'    => 'cars', // address of the stock list
		'phone'    => '+6592357667',
		'email'    => 'support@transasiaautos.com',
		'markets'  => array( 'Bahamas', 'Barbados', 'Guyana' ),
		'noindex'  => array( 'sample-page' ),

		// Page slug => title, description. 'home' is the front page.
		'pages'    => array(
			'home'                 => array(
				'Japanese Cars to Caribbean & Guyana | Trans Asia Autos',
				'Buy quality Japanese used cars for export to the Bahamas, Barbados and Guyana. Get competitive pricing, export documents and reliable shipping support.',
			),
			'about-us'             => array(
				'Japanese Car Exporter for Caribbean & Guyana | Trans Asia Autos',
				'Trans Asia Autos exports quality Japanese used vehicles to the Bahamas, Barbados and Guyana, with dependable sourcing, documentation and shipping support.',
			),
			'contact-us'           => array(
				'Contact Trans Asia Autos | Cars for Caribbean & Guyana',
				'Contact Trans Asia Autos for Japanese used-car sourcing and export support to the Bahamas, Barbados and Guyana. Request vehicle and shipping details today.',
			),
			'blogs'                => array(
				'Japanese Car Export Guides for Caribbean & Guyana | Trans Asia Autos',
				'Explore useful guides and insights on importing Japanese used cars to the Bahamas, Barbados and Guyana, including shipping and buying advice.',
			),
			'faqs'                 => array(
				'Buying Japanese Used Cars: FAQs | Trans Asia Autos',
				'Answers about buying Japanese used cars from Trans Asia Autos: how to order, bank transfer payment, shipping, export documents and import rules.',
			),
			'bank-details'         => array(
				'Bank Details for Vehicle Payments | Trans Asia Autos',
				'Official bank transfer details for paying Trans Asia Autos Pte Ltd for your Japanese used car, with the steps to follow and what to check before you pay.',
			),
			'terms-and-conditions' => array(
				'Terms & Conditions of Vehicle Sales | Trans Asia Autos',
				'Read the terms for buying and exporting Japanese used vehicles with Trans Asia Autos, including orders, payment, shipping and buyer responsibilities.',
			),
			'privacy-policy'       => array(
				'Privacy Policy | Trans Asia Autos',
				'How Trans Asia Autos collects, uses and protects your personal information when you browse our cars, send an enquiry or buy a vehicle.',
			),
		),

		// Blog category slug => title, description, heading, intro shown on the page.
		'cats'     => array(
			'bahamas'  => array(
				'Used Cars in the Bahamas: Japanese Import Guides | Trans Asia Autos',
				'Guides for buying Japanese used cars in the Bahamas: choosing a car, finding a dealer or exporter, prices, and importing a vehicle from Japan.',
				'Japanese used cars in the Bahamas',
				'Guides for buyers in the Bahamas on choosing, pricing and importing Japanese used cars.',
			),
			'barbados' => array(
				'Used Cars in Barbados: Japanese Import Guides | Trans Asia Autos',
				'Guides for buying Japanese used cars in Barbados: choosing a car, finding a dealer or exporter, prices, and importing a vehicle from Japan.',
				'Japanese used cars in Barbados',
				'Guides for buyers in Barbados on choosing, pricing and importing Japanese used cars.',
			),
			'guyana'   => array(
				'Used Cars for Sale in Guyana: Import Guides | Trans Asia Autos',
				'Guides for buying Japanese used cars in Guyana: choosing a car, finding a dealer or exporter, prices, and importing a vehicle from Japan.',
				'Japanese used cars in Guyana',
				'Guides for buyers in Guyana on choosing, pricing and importing Japanese used cars.',
			),
		),
	);
}

/* ---------------------------------------------------------------- Helpers */

function ta_seo_on() {
	static $on = null;
	if ( null === $on ) {
		$c  = ta_seo_config();
		$on = $c['live'] || isset( $_GET['ta_seo_preview'] ); // phpcs:ignore
	}
	return $on && ! is_admin() && ! is_feed();
}

function ta_seo_stock_url() {
	$c = ta_seo_config();
	return home_url( '/' . $c['stock'] . '/' );
}

function ta_seo_get( $key ) {
	return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? sanitize_title( wp_unslash( $_GET[ $key ] ) ) : ''; // phpcs:ignore
}

/** Any stock filter other than make / model in the address? */
function ta_seo_other_filters() {
	foreach ( array( 'q', 'body', 'fuel', 'transmission', 'steering', 'year_min', 'year_max', 'price_min', 'price_max', 'km_max', 'sort' ) as $k ) {
		if ( ! empty( $_GET[ $k ] ) ) { // phpcs:ignore
			return true;
		}
	}
	return false;
}

/** Tidy term names saved by the importer: "Right" -> "Right-Hand Drive", "Electric(ev)" -> "Electric". */
function ta_seo_term_label( $t ) {
	$name = trim( $t->name );
	$low  = strtolower( $name );
	if ( 'vehicle_steering' === $t->taxonomy ) {
		return false !== strpos( $low, 'left' ) ? 'Left-Hand Drive' : 'Right-Hand Drive';
	}
	if ( 'vehicle_fuel' === $t->taxonomy ) {
		if ( 0 === strpos( $low, 'electric' ) ) {
			return 'Electric';
		}
		if ( 'lpg' === $low ) {
			return 'LPG';
		}
	}
	if ( 'vehicle_make' === $t->taxonomy && $t->parent ) {
		$p = get_term( $t->parent, 'vehicle_make' );
		if ( $p && ! is_wp_error( $p ) && 0 !== stripos( $name, $p->name ) ) {
			return $p->name . ' ' . $name;
		}
	}
	return $name;
}

function ta_seo_cut( $s, $max ) {
	$s = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $s ) ) );
	if ( mb_strlen( $s ) <= $max ) {
		return $s;
	}
	$s = mb_substr( $s, 0, $max - 1 );
	$p = mb_strrpos( $s, ' ' );
	return rtrim( $p ? mb_substr( $s, 0, $p ) : $s, ' ,.;:' ) . '…';
}

/** Facts of one car. */
function ta_seo_car( $id ) {
	static $cache = array();
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$m    = function ( $k ) use ( $id ) {
		return trim( (string) get_post_meta( $id, $k, true ) );
	};
	$name = function ( $tax ) use ( $id ) {
		$t = get_the_terms( $id, $tax );
		return $t && ! is_wp_error( $t ) ? ta_seo_term_label( $t[0] ) : '';
	};
	$make  = null;
	$model = null;
	$terms = get_the_terms( $id, 'vehicle_make' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			if ( $t->parent ) {
				$model = $t;
			} else {
				$make = $t;
			}
		}
	}
	// "2016 HONDA HR-V" -> "2016 Honda HR-V": use the make's own spelling.
	$title = get_the_title( $id );
	$title = html_entity_decode( $title, ENT_QUOTES, 'UTF-8' );
	if ( $make ) {
		$title = preg_replace( '/\b' . preg_quote( $make->name, '/' ) . '\b/i', str_replace( array( '\\', '$' ), '', $make->name ), $title, 1 );
	}
	$cache[ $id ] = array(
		'title' => trim( $title ),
		'make'  => $make,
		'model' => $model,
		'km'    => is_numeric( $m( 'mileage_km' ) ) ? number_format( (int) $m( 'mileage_km' ) ) . ' km' : '',
		'cc'    => (int) $m( 'engine_cc' ) ? number_format( (int) $m( 'engine_cc' ) ) . ' cc' : '',
		'price' => (int) $m( 'price_usd' ) ? '$' . number_format( (int) $m( 'price_usd' ) ) : '',
		'fuel'  => $name( 'vehicle_fuel' ),
		'gear'  => $name( 'vehicle_transmission' ),
		'steer' => $name( 'vehicle_steering' ),
		'drive' => $m( 'drive' ),
	);
	return $cache[ $id ];
}

/** Title + description for the page being shown, or null when this page is not ours. */
function ta_seo_page() {
	static $done = false, $out = null;
	if ( $done ) {
		return $out;
	}
	if ( ! did_action( 'wp' ) ) {
		return null;
	}
	$done  = true;
	$c     = ta_seo_config();
	$brand = ' | ' . $c['brand'];
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$where = 'the Bahamas, Barbados and Guyana';

	if ( is_front_page() ) {
		$out = $c['pages']['home'];
	} elseif ( is_home() || is_page() ) {
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
		$out  = isset( $c['pages'][ $slug ] ) ? $c['pages'][ $slug ] : null;
	} elseif ( is_category() ) {
		$t   = get_queried_object();
		$out = isset( $c['cats'][ $t->slug ] ) ? array_slice( $c['cats'][ $t->slug ], 0, 2 ) : null;
	} elseif ( is_singular( 'post' ) ) {
		$post = get_queried_object(); // Title stays as it is; only a missing description is filled in.
		$text = trim( (string) $post->post_excerpt );
		$text = '' !== $text ? $text : strip_shortcodes( preg_replace( '#<(script|style|h[1-6])\b.*?</\1>#is', ' ', $post->post_content ) );
		$text = ta_seo_cut( html_entity_decode( preg_replace( '/<[^>]+>/', ' ', $text ), ENT_QUOTES, 'UTF-8' ), 155 );
		return $out = $text ? array( '', $text ) : null;
	} elseif ( is_singular( 'vehicle' ) ) {
		$v     = ta_seo_car( get_queried_object_id() );
		$bits  = array_filter( array( $v['title'], $v['km'], $v['price'] ) );
		$title = implode( ', ', $bits );
		$facts = strtolower( implode( ', ', array_filter( array( $v['fuel'], $v['gear'] ) ) ) );
		$facts = implode( ', ', array_filter( array( $v['km'], $v['cc'], $facts ) ) );
		$out   = array(
			$title . $brand,
			'Used ' . $v['title'] . ' for sale from Japan' . ( $facts ? ': ' . $facts : '' ) . '.'
				. ( $v['price'] ? ' FOB ' . $v['price'] . '.' : '' ) . ' Ask for a CIF price to your port.',
		);
	} elseif ( is_post_type_archive( 'vehicle' ) || is_tax( array( 'vehicle_make', 'vehicle_body', 'vehicle_fuel', 'vehicle_transmission', 'vehicle_steering' ) ) ) {
		$t = ta_seo_list_term();
		if ( $t ) {
			$label = ta_seo_term_label( $t );
			$cars  = 'vehicle_make' === $t->taxonomy && $t->parent ? '' : ' Cars';
			$n     = (int) $t->count;
			$out   = array(
				'Used ' . $label . $cars . ' for Sale from Japan' . $brand,
				'Browse ' . ( $n > 1 ? number_format( $n ) . ' used ' : 'used ' ) . $label . ( $cars ? ' cars' : '' ) . ' for sale from Japan. See photos, mileage and FOB prices in US dollars, with export to ' . $where . '.',
			);
		} else {
			$out = array(
				'Japanese Used Cars for Sale' . $brand,
				'Browse Japanese used cars for sale by make, model, year and price. FOB prices in US dollars, export to ' . $where . '.',
			);
		}
	}
	if ( $out && $paged > 1 ) {
		$out[0] = str_replace( $brand, ', Page ' . $paged . $brand, $out[0] );
		$out[1] = 'Page ' . $paged . '. ' . $out[1];
	}
	return $out;
}

/** The make / model / fuel ... a stock list page is about (from the address or a ?make= ?model= link). */
function ta_seo_list_term() {
	if ( is_tax() ) {
		$t = get_queried_object();
		return $t instanceof WP_Term ? $t : null;
	}
	if ( is_post_type_archive( 'vehicle' ) && ! ta_seo_other_filters() ) {
		$slug = ta_seo_get( 'model' );
		$slug = $slug ? $slug : ta_seo_get( 'make' );
		$t    = $slug ? get_term_by( 'slug', $slug, 'vehicle_make' ) : null;
		return $t ? $t : null;
	}
	return null;
}

/** Did someone type their own text in the Yoast box for this page? Then keep it. */
function ta_seo_own_text( $what ) {
	if ( is_singular() || is_front_page() || is_home() ) {
		$id = get_queried_object_id();
		return $id && '' !== trim( (string) get_post_meta( $id, '_yoast_wpseo_' . $what, true ) );
	}
	if ( ( is_tax() || is_category() ) && class_exists( 'WPSEO_Taxonomy_Meta' ) ) {
		$t = get_queried_object();
		$v = WPSEO_Taxonomy_Meta::get_term_meta( $t, $t->taxonomy, 'metadesc' === $what ? 'desc' : 'title' );
		return is_string( $v ) && '' !== trim( $v );
	}
	return false;
}

/* ---------------------------------------------------------------- Titles and descriptions */

function ta_seo_title( $title ) {
	$p = ta_seo_on() ? ta_seo_page() : null;
	return $p && '' !== $p[0] && ! ta_seo_own_text( 'title' ) ? $p[0] : $title;
}

function ta_seo_desc( $desc ) {
	$p = ta_seo_on() ? ta_seo_page() : null;
	return $p && ! ta_seo_own_text( 'metadesc' ) ? ta_seo_cut( $p[1], 160 ) : $desc;
}

foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title' ) as $ta_seo_hook ) {
	add_filter( $ta_seo_hook, 'ta_seo_title', 50 ); // after the importer's own (20)
}
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $ta_seo_hook ) {
	add_filter( $ta_seo_hook, 'ta_seo_desc', 50 );
}
unset( $ta_seo_hook );

/* ---------------------------------------------------------------- Main address (canonical) */

function ta_seo_canonical( $url ) {
	if ( ! ta_seo_on() || ! is_string( $url ) || ! is_post_type_archive( 'vehicle' ) ) {
		return $url;
	}
	$base = ta_seo_stock_url();
	$t    = ta_seo_list_term();
	if ( $t ) {
		$link = get_term_link( $t );
		$base = is_wp_error( $link ) ? $base : $link;
	}
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 && ! ta_seo_other_filters() ? trailingslashit( $base ) . 'page/' . $paged . '/' : $base;
}
add_filter( 'wpseo_canonical', 'ta_seo_canonical', 50 );
add_filter( 'wpseo_opengraph_url', 'ta_seo_canonical', 50 );

add_filter( 'wpseo_adjacent_rel_url', function ( $url ) {
	return ta_seo_on() && is_string( $url ) ? str_replace( home_url( '/stock/' ), ta_seo_stock_url(), $url ) : $url;
}, 50 );

add_filter( 'wpseo_robots', function ( $robots ) {
	$c = ta_seo_config();
	return ta_seo_on() && is_page( $c['noindex'] ) ? 'noindex, follow' : $robots;
}, 50 );

add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	$c = ta_seo_config();
	if ( $c['live'] ) {
		foreach ( $c['noindex'] as $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p ) {
				$ids[] = $p->ID;
			}
		}
	}
	return $ids;
} );

/* ---------------------------------------------------------------- Preview image */

add_action( 'wpseo_add_opengraph_images', function ( $images ) {
	if ( ! ta_seo_on() || ! is_object( $images ) || ! method_exists( $images, 'add_image' ) ) {
		return;
	}
	$url = '';
	$car = 0;
	if ( is_singular( 'vehicle' ) ) {
		$car = get_queried_object_id();
	} elseif ( is_post_type_archive( 'vehicle' ) || is_tax() ) {
		global $wp_query;
		$car = ! empty( $wp_query->posts[0]->ID ) ? (int) $wp_query->posts[0]->ID : 0;
	}
	if ( $car && class_exists( 'TGI_Frontend' ) ) {
		$g   = TGI_Frontend::gallery( $car );
		$url = $g ? wp_get_attachment_image_url( reset( $g ), 'large' ) : '';
	}
	if ( ! $url && ( is_page() || is_home() || is_category() ) && ! has_post_thumbnail( get_queried_object_id() ) ) {
		$up  = wp_get_upload_dir();
		$url = $up['baseurl'] . '/2026/12/logo.jpg';
	}
	if ( $url ) {
		$images->add_image( array( 'url' => $url ) );
	}
} );

/* ---------------------------------------------------------------- Structured data */

add_filter( 'wpseo_schema_organization', function ( $d ) {
	if ( ! ta_seo_on() || ! is_array( $d ) ) {
		return $d;
	}
	$c                = ta_seo_config();
	$d['telephone']   = $c['phone'];
	$d['email']       = $c['email'];
	$d['description'] = 'Singapore-based exporter of Japanese used cars.';
	$d['address']     = array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => '111 North Bridge Road, #08-16, Peninsula Plaza',
		'addressLocality' => 'Singapore',
		'postalCode'      => '179098',
		'addressCountry'  => 'SG',
	);
	$d['areaServed']  = array_map( function ( $n ) {
		return array( '@type' => 'Country', 'name' => $n );
	}, $c['markets'] );
	$d['contactPoint'] = array(
		'@type'       => 'ContactPoint',
		'contactType' => 'sales',
		'telephone'   => $c['phone'],
		'email'       => $c['email'],
	);
	return $d;
}, 50 );

add_filter( 'wpseo_breadcrumb_links', function ( $links ) {
	if ( ! ta_seo_on() || ! is_array( $links ) ) {
		return $links;
	}
	foreach ( $links as $i => $l ) {
		if ( ( isset( $l['ptarchive'] ) && 'vehicle' === $l['ptarchive'] ) || ( isset( $l['url'] ) && home_url( '/stock/' ) === $l['url'] ) ) {
			$links[ $i ]['url']  = ta_seo_stock_url();
			$links[ $i ]['text'] = 'Cars for sale';
		}
	}
	return $links;
}, 50 );

add_filter( 'wpseo_schema_graph', function ( $graph ) {
	if ( ! ta_seo_on() || ! is_array( $graph ) ) {
		return $graph;
	}
	$old = home_url( '/stock/' );
	$new = ta_seo_stock_url();
	array_walk_recursive( $graph, function ( &$v ) use ( $old, $new ) {
		if ( is_string( $v ) && 0 === strpos( $v, $old ) ) {
			$v = $new . substr( $v, strlen( $old ) );
		}
	} );
	return $graph;
}, 50 );

/* ---------------------------------------------------------------- Headings and text on the page */

add_filter( 'get_the_archive_title', function ( $title ) {
	$c = ta_seo_config();
	if ( ta_seo_on() && is_category() ) {
		$slug = get_queried_object()->slug;
		if ( isset( $c['cats'][ $slug ] ) ) {
			return esc_html( $c['cats'][ $slug ][2] );
		}
	}
	return $title;
}, 50 );

/** Links to the three country guides that exist. */
function ta_seo_country_links() {
	$c   = ta_seo_config();
	$out = array();
	foreach ( array_keys( $c['cats'] ) as $slug ) {
		$t = get_category_by_slug( $slug );
		if ( $t && $t->count ) {
			$out[] = '<a href="' . esc_url( get_category_link( $t ) ) . '">' . esc_html( ( 'bahamas' === $slug ? 'the ' : '' ) . $t->name ) . '</a>';
		}
	}
	return $out;
}

function ta_seo_join( array $a ) {
	$last = array_pop( $a );
	return $a ? implode( ', ', $a ) . ' and ' . $last : (string) $last;
}

function ta_seo_box( $h2, array $paras, array $links ) {
	$html = '<section class="ta-seo tgi-details" style="margin-top:32px"><h2>' . esc_html( $h2 ) . '</h2>';
	foreach ( array_filter( $paras ) as $p ) {
		$html .= '<p>' . $p . '</p>';
	}
	if ( $links ) {
		$html .= '<p style="display:flex;flex-wrap:wrap;gap:8px 18px">' . implode( '', $links ) . '</p>';
	}
	return str_replace( '<a href=', '<a style="color:#1b2a6b;text-decoration:underline" href=', $html ) . '</section>';
}

/** Text for a make / model / fuel ... list. */
function ta_seo_list_box( $t ) {
	$label = ta_seo_term_label( $t );
	$n     = (int) $t->count;
	$model = 'vehicle_make' === $t->taxonomy && $t->parent;
	$cars  = $model ? $label : $label . ' cars';
	$p1    = esc_html( 1 === $n ? 'We have 1 used ' . $label . ( $model ? '' : ' car' ) . ' in stock' : 'We have ' . number_format( $n ) . ' used ' . $label . ( $model ? ' vehicles' : ' cars' ) . ' in stock' )
		. ', sourced from Japan. Each listing shows photos, year, mileage, engine, gearbox and the FOB price in US dollars. Ask us for a CIF price to your port.';
	$ctry  = ta_seo_country_links();
	$p2    = $ctry ? 'Importing to the Caribbean or Guyana? Read our buying guides for ' . ta_seo_join( $ctry ) . '.' : '';
	$links = array();
	if ( 'vehicle_make' === $t->taxonomy ) {
		$kids = get_terms( array( 'taxonomy' => 'vehicle_make', 'parent' => $model ? $t->parent : $t->term_id, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 13 ) );
		foreach ( is_wp_error( $kids ) ? array() : $kids as $k ) {
			$u = get_term_link( $k );
			if ( $k->term_id !== $t->term_id && ! is_wp_error( $u ) && count( $links ) < 12 ) {
				$links[] = '<a href="' . esc_url( $u ) . '">' . esc_html( 'Used ' . ta_seo_term_label( $k ) ) . '</a>';
			}
		}
	}
	return ta_seo_box( 'Used ' . $cars . ' from Japan', array( $p1, $p2 ), $links );
}

/** Text for one car. */
function ta_seo_car_box( $id ) {
	$v     = ta_seo_car( $id );
	$facts = array_filter( array(
		$v['km'] ? $v['km'] : '',
		$v['cc'] ? 'a ' . $v['cc'] . ( $v['fuel'] ? ' ' . strtolower( $v['fuel'] ) : '' ) . ' engine' : '',
		$v['gear'] ? strtolower( $v['gear'] ) . ' transmission' : '',
	) );
	$p1    = 'This used ' . esc_html( $v['title'] ) . ' is offered for export from Japan'
		. ( $facts ? ' with ' . esc_html( ta_seo_join( array_values( $facts ) ) ) : '' ) . '.'
		. ( $v['steer'] ? ' It is ' . esc_html( strtolower( $v['steer'] ) ) . '.' : '' )
		. ( $v['price'] ? ' The FOB price is ' . esc_html( $v['price'] ) . '; shipping to your port is quoted separately.' : ' Contact us for the price.' );
	$ctry  = ta_seo_country_links();
	$p2    = $ctry ? 'See our import guides for ' . ta_seo_join( $ctry ) . '.' : '';
	$links = array();
	foreach ( array( $v['model'], $v['make'] ) as $t ) {
		$u = $t ? get_term_link( $t ) : '';
		if ( $u && ! is_wp_error( $u ) ) {
			$links[] = '<a href="' . esc_url( $u ) . '">' . esc_html( 'All used ' . ta_seo_term_label( $t ) . ( $t->parent ? '' : ' cars' ) ) . '</a>';
		}
	}
	$links[] = '<a href="' . esc_url( ta_seo_stock_url() ) . '">All Japanese used cars</a>';
	return ta_seo_box( 'About this ' . $v['title'], array( $p1, $p2 ), $links );
}

/** The importer's templates have no slot for text, so the finished page is adjusted before it is sent. */
function ta_seo_filter_html( $html, $box, $h1, $intro ) {
	if ( $h1 ) {
		$new  = '<h1>' . str_replace( 'for sale', '<span>for sale</span>', esc_html( $h1 ) ) . '</h1>' . "\n\t\t\t\t<p>" . esc_html( $intro ) . '</p>';
		$html = preg_replace_callback( '#<h1>\s*Browse our range of\s*<span>Cars</span>\s*</h1>\s*<p>[^<]*</p>#i', function () use ( $new ) {
			return $new;
		}, $html, 1 ) ?? $html;
	}
	if ( $box ) {
		$pos = strpos( $html, '<section class="tgi-similar">' ); // car page: before "You may also like"
		if ( false === $pos ) {
			$pos = strpos( $html, '<nav class="tgi-pagination">' ); // list page: after the page numbers
			$pos = false === $pos ? false : strpos( $html, '</nav>', $pos );
			$pos = false === $pos ? false : $pos + 6;
		}
		if ( false !== $pos ) {
			$html = substr( $html, 0, $pos ) . $box . substr( $html, $pos );
		}
	}
	return $html;
}

add_action( 'template_redirect', function () {
	if ( ! ta_seo_on() ) {
		return;
	}
	if ( isset( $_GET['ta_seo_preview'] ) ) { // phpcs:ignore
		do_action( 'litespeed_control_set_nocache', 'ta-seo preview' );
	}
	$c   = ta_seo_config();
	$box = '';
	$h1  = '';
	$p   = '';
	if ( is_singular( 'vehicle' ) ) {
		$box = ta_seo_car_box( get_queried_object_id() );
	} elseif ( is_post_type_archive( 'vehicle' ) || is_tax( array( 'vehicle_make', 'vehicle_body', 'vehicle_fuel', 'vehicle_transmission', 'vehicle_steering' ) ) ) {
		$t = ta_seo_list_term();
		if ( $t ) {
			$label = ta_seo_term_label( $t );
			$h1    = 'Used ' . $label . ( 'vehicle_make' === $t->taxonomy && $t->parent ? '' : ' cars' ) . ' for sale';
			$p     = 'Sourced from Japan, with FOB prices in US dollars.';
			$box   = (int) get_query_var( 'paged' ) > 1 ? '' : ta_seo_list_box( $t );
		} elseif ( ! ta_seo_other_filters() ) {
			$h1 = 'Japanese used cars for sale';
			$p  = 'Sourced from Japan, with FOB prices in US dollars.';
		}
	} elseif ( is_category() && isset( $c['cats'][ get_queried_object()->slug ] ) ) {
		$intro = $c['cats'][ get_queried_object()->slug ][3];
		ob_start( function ( $html ) use ( $intro ) {
			$link = ' <a href="' . esc_url( ta_seo_stock_url() ) . '">Browse Japanese used cars for sale</a>.';
			return preg_replace_callback( '#</h1>#i', function () use ( $intro, $link ) {
				return '</h1><p class="ta-seo">' . esc_html( $intro ) . $link . '</p>';
			}, $html, 1 ) ?? $html;
		} );
		return;
	}
	if ( $box || $h1 ) {
		ob_start( function ( $html ) use ( $box, $h1, $p ) {
			return ta_seo_filter_html( $html, $box, $h1, $p );
		} );
	}
}, 20 );

/** Marker the checks look for, and a cache clear when a new version goes live. */
add_action( 'wp_head', function () {
	if ( ta_seo_on() ) {
		$c = ta_seo_config();
		echo '<meta name="generator" content="ta-seo ' . esc_attr( $c['version'] ) . '">' . "\n";
	}
}, 99 );

add_action( 'init', function () {
	$c   = ta_seo_config();
	$ver = $c['version'] . ( $c['live'] ? '-live' : '-preview' );
	if ( get_option( 'ta_seo_version' ) !== $ver ) {
		update_option( 'ta_seo_version', $ver );
		if ( $c['live'] ) {
			do_action( 'litespeed_purge_all' );
		}
	}
}, 99 );

endif;
