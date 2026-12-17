<?php
/**
 * TransAsia Autos: HOMEPAGE snippet  ->  shortcodes for the home page sections
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Every section reads the cars stored by the Goo-net Importer (post type "vehicle"),
 * so makes, models, body types, counts and the newest cars update by themselves as the importer runs.
 * Nothing is hardcoded: a make only appears once at least one car of that make is in stock.
 *
 * Shortcodes (drop each into an Elementor "Shortcode" widget, one per section):
 *   [ta_hero]            dark hero banner with the car search card
 *   [ta_popular_makes]   make logos ranked by cars in stock + full list of makes   (count="12")
 *   [ta_body_types]      body type tiles with live counts                          (count="8")
 *                        (until the importer saves body types, this shows the most popular models instead)
 *   [ta_popular_models]  most popular models across all makes                      (count="12")
 *   [ta_recent_cars]     recently added cars, with tabs for the top makes          (count="8" tabs="4")
 *   [ta_testimonials]    "What our clients say" slider + review list (entries in the settings below)
 *   [ta_cta]             "Can't find what you're looking for?" strip (the footer snippet already has one, so it is optional)
 *   [ta_home]            hero, makes, body types, recent cars, testimonials   (cta="yes" adds the strip, testimonials="no" leaves them out)
 *   [ta_car_search]      the search card on its own (e.g. for the Stocks page or a sidebar)
 *
 * Optional: add ta-make-logos.php as a second snippet to show brand logos for the makes.
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * ===================================================================== */
function ta_home_config() {
	return array(
		// Where searches and make/body links go. '' = the vehicle stock list (/stock/), which understands the filters.
		'stock_url'     => '',

		// Hero banner
		'hero_eyebrow'  => 'Japanese used-car exporter',
		'hero_title'    => 'Quality Japanese cars, <span>shipped to you</span>',
		'hero_text'     => 'Hand-picked used cars from Japan for buyers in the Bahamas, Barbados and Guyana. Clear USD prices, export documents and shipping support from one team.',
		'hero_image'    => '', // optional background photo URL (a navy overlay is added). '' = navy gradient.
		'hero_points'   => array( 'Export documents handled', 'Inspected before shipping', 'Fresh stock every day' ),

		// Search card
		'search_title'  => 'Find your next car',
		'price_steps'   => array( 3000, 5000, 8000, 10000, 15000, 20000, 30000, 50000 ), // USD "max price" choices
		'currency'      => '$',

		// Sections
		'makes_count'   => 12, // logo tiles in "Popular makes" (the full list of makes is shown below them)
		'body_count'    => 8,  // body type tiles
		'models_count'  => 12, // "Popular models" tiles, shown by [ta_body_types] while the importer has no body types saved ('0' = show nothing)
		'recent_count'  => 8,  // cars in "Recently added"
		'recent_tabs'   => 4,  // extra tabs for the top N makes (0 = no tabs)

		// Contact (used by the CTA strip and the hero button)
		'phone'         => '+6592357667',
		'whatsapp'      => '6592357667', // digits only, for wa.me links. '' = hide WhatsApp buttons
		'email'         => 'support@transasiaautos.com',
		'contact_url'   => '', // '' = the page with slug contact (or contact-us)

		// Your own logo image for a make, by make slug (Vehicles > Makes). Wins over ta-make-logos.php.
		// Example: 'hino' => 'https://transasiaautos.com/wp-content/uploads/2026/12/hino.png',
		'logo_overrides' => array(),

		// How long counts are cached. The cache is also cleared whenever the importer saves or deletes a car.
		'cache_minutes' => 30,

		// Testimonials ([ta_testimonials]). Replace these SAMPLE entries with real customer reviews.
		// While 'testimonials_sample' is true, only logged-in admins/editors see the section (marked "Sample"),
		// so made-up reviews never reach visitors. Set it to false once the entries below are real.
		'testimonials_sample' => true,
		'testimonials_title'  => 'What our clients say',
		'testimonials_text'   => 'Buyers across the Caribbean and Guyana on importing their cars with us.',
		'testimonials'        => array(
			// name, place, car (what they bought), rating (1-5), text, photo (image URL or '' for initials)
			array(
				'name'   => 'Sample Customer A',
				'place'  => 'Nassau, Bahamas',
				'car'    => '2018 Toyota Hiace Van',
				'rating' => 5,
				'text'   => 'Sample review: the team sent a full photo set and auction sheet before I paid, kept me updated on shipping every week, and the van arrived exactly as described.',
				'photo'  => '',
			),
			array(
				'name'   => 'Sample Customer B',
				'place'  => 'Bridgetown, Barbados',
				'car'    => '2017 Honda Vezel Hybrid',
				'rating' => 5,
				'text'   => 'Sample review: clear USD price with no surprises, and all export documents were ready for customs clearance when the car landed.',
				'photo'  => '',
			),
			array(
				'name'   => 'Sample Customer C',
				'place'  => 'Georgetown, Guyana',
				'car'    => '2016 Toyota Land Cruiser Prado',
				'rating' => 5,
				'text'   => 'Sample review: they found the exact model and colour I asked for within two weeks and answered every question on WhatsApp quickly.',
				'photo'  => '',
			),
			array(
				'name'   => 'Sample Customer D',
				'place'  => 'Freeport, Bahamas',
				'car'    => '2019 Nissan Note e-Power',
				'rating' => 4,
				'text'   => 'Sample review: smooth process from booking to delivery. Shipping took a little longer than planned, but they kept me informed the whole way.',
				'photo'  => '',
			),
		),
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_hero', 'ta_home_sc_hero' );
add_shortcode( 'ta_car_search', 'ta_home_sc_search' );
add_shortcode( 'ta_popular_makes', 'ta_home_sc_makes' );
add_shortcode( 'ta_body_types', 'ta_home_sc_bodies' );
add_shortcode( 'ta_popular_models', 'ta_home_sc_models' );
add_shortcode( 'ta_recent_cars', 'ta_home_sc_recent' );
add_shortcode( 'ta_cta', 'ta_home_sc_cta' );
add_shortcode( 'ta_testimonials', 'ta_home_sc_testimonials' );
add_shortcode( 'ta_home', 'ta_home_sc_all' );

// Clear the cached counts whenever a car is saved, deleted or re-tagged.
add_action( 'save_post_vehicle', 'ta_home_flush' );
add_action( 'deleted_post', 'ta_home_flush' );
add_action( 'trashed_post', 'ta_home_flush' );
add_action( 'set_object_terms', 'ta_home_flush_terms', 10, 4 );
function ta_home_flush() {
	delete_transient( 'ta_home_data' );
}
function ta_home_flush_terms( $object_id, $terms, $tt_ids, $taxonomy ) {
	if ( in_array( $taxonomy, array( 'vehicle_make', 'vehicle_body' ), true ) ) {
		delete_transient( 'ta_home_data' );
	}
}

// Show tidy make/body names everywhere on the front end ("Suv" -> "SUV", "Van/minivan" -> "Van / Minivan").
add_filter( 'get_term', 'ta_home_tidy_term', 10, 2 );
function ta_home_tidy_term( $term, $taxonomy ) {
	if ( ! is_admin() && $term instanceof WP_Term && in_array( $taxonomy, array( 'vehicle_body', 'vehicle_make' ), true ) ) {
		$term->name = ta_home_label( $term->name );
	}
	return $term;
}

/* ---------------------------------------------------------------- Data */

/** Stock list URL with optional filter args. */
function ta_home_stock_url( $args = array() ) {
	$c    = ta_home_config();
	$base = $c['stock_url'];
	if ( ! $base ) {
		$base = post_type_exists( 'vehicle' ) ? get_post_type_archive_link( 'vehicle' ) : '';
	}
	if ( ! $base ) {
		$base = home_url( '/cars/' );
	}
	return $args ? add_query_arg( $args, $base ) : $base;
}

function ta_home_contact_url() {
	$c = ta_home_config();
	if ( $c['contact_url'] ) {
		return $c['contact_url'];
	}
	foreach ( array( 'contact', 'contact-us' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			return get_permalink( $p );
		}
	}
	return home_url( '/contact/' );
}

/** Tidy a term name for display ("Suv" -> "SUV"). */
function ta_home_label( $name ) {
	$name = ucwords( str_replace( '/', ' / ', preg_replace( '/\s*\/\s*/', '/', $name ) ), " -/\t" );
	return preg_replace_callback(
		'/\b(Suv|Mpv|Bmw|Mg|Gmc|Ds|Vw|Rv|4wd|Awd|Ud)\b/i',
		function ( $m ) {
			return strtoupper( $m[0] );
		},
		$name
	);
}

/**
 * Everything the homepage needs, in one cached array:
 * total cars, makes (by stock count, with their models), body types, year range.
 */
function ta_home_data() {
	$cached = get_transient( 'ta_home_data' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$data = array( 'total' => 0, 'makes' => array(), 'bodies' => array(), 'year_min' => 0, 'year_max' => 0 );
	if ( ! post_type_exists( 'vehicle' ) ) {
		return $data; // Importer not active: show empty sections, do not cache.
	}
	$counts        = wp_count_posts( 'vehicle' );
	$data['total'] = isset( $counts->publish ) ? (int) $counts->publish : 0;

	if ( taxonomy_exists( 'vehicle_make' ) ) {
		$terms = get_terms( array( 'taxonomy' => 'vehicle_make', 'hide_empty' => true ) );
		if ( ! is_wp_error( $terms ) ) {
			$makes  = array();
			$models = array();
			foreach ( $terms as $t ) {
				$row = array( 'id' => (int) $t->term_id, 'slug' => $t->slug, 'name' => ta_home_label( $t->name ), 'count' => (int) $t->count );
				if ( $t->parent ) {
					$models[ (int) $t->parent ][] = $row;
				} else {
					$makes[] = $row;
				}
			}
			foreach ( $makes as &$m ) {
				$list = isset( $models[ $m['id'] ] ) ? $models[ $m['id'] ] : array();
				usort( $list, function ( $a, $b ) {
					return strcasecmp( $a['name'], $b['name'] );
				} );
				$m['models'] = $list;
			}
			unset( $m );
			usort( $makes, function ( $a, $b ) {
				return $b['count'] - $a['count'] ? $b['count'] - $a['count'] : strcasecmp( $a['name'], $b['name'] );
			} );
			$data['makes'] = $makes;
		}
	}

	if ( taxonomy_exists( 'vehicle_body' ) ) {
		$terms = get_terms( array( 'taxonomy' => 'vehicle_body', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$data['bodies'][] = array( 'slug' => $t->slug, 'name' => ta_home_label( $t->name ), 'count' => (int) $t->count );
			}
		}
	}

	global $wpdb;
	$years = $wpdb->get_row(
		"SELECT MIN(CAST(pm.meta_value AS UNSIGNED)) AS ymin, MAX(CAST(pm.meta_value AS UNSIGNED)) AS ymax
		 FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = 'year' AND pm.meta_value > 1900 AND p.post_type = 'vehicle' AND p.post_status = 'publish'"
	);
	if ( $years ) {
		$data['year_min'] = (int) $years->ymin;
		$data['year_max'] = (int) $years->ymax;
	}

	$c = ta_home_config();
	set_transient( 'ta_home_data', $data, max( 1, (int) $c['cache_minutes'] ) * MINUTE_IN_SECONDS );
	return $data;
}

/* ---------------------------------------------------------------- Make logos */

/** Logo <img> for a make, or a styled name badge when no logo is available. */
function ta_home_make_logo( $slug, $name ) {
	$c   = ta_home_config();
	$alt = esc_attr( $name . ' logo' );
	if ( ! empty( $c['logo_overrides'][ $slug ] ) ) {
		return '<img src="' . esc_url( $c['logo_overrides'][ $slug ] ) . '" alt="' . $alt . '" loading="lazy">';
	}
	if ( function_exists( 'ta_make_logos' ) ) {
		static $logos = null, $norm = null;
		if ( null === $logos ) {
			$logos = ta_make_logos();
			$norm  = array();
			foreach ( $logos as $k => $v ) {
				$norm[ preg_replace( '/[^a-z0-9]/', '', $k ) ] = $k;
			}
		}
		$key = $slug;
		if ( ! isset( $logos[ $key ] ) ) {
			$n   = preg_replace( '/[^a-z0-9]/', '', preg_replace( '/-\d+$/', '', strtolower( $slug ) ) );
			$key = isset( $norm[ $n ] ) ? $norm[ $n ] : '';
		}
		if ( $key ) {
			list( $type, $body ) = $logos[ $key ];
			$src = 'png' === $type ? 'data:image/png;base64,' . $body : 'data:image/svg+xml;base64,' . base64_encode( $body );
			return '<img src="' . esc_attr( $src ) . '" alt="' . $alt . '" loading="lazy">';
		}
	}
	$words    = preg_split( '/[\s\-]+/', trim( $name ) );
	$initials = count( $words ) > 1 ? substr( $words[0], 0, 1 ) . substr( $words[1], 0, 1 ) : substr( $words[0], 0, 2 );
	return '<span class="tahm-badge" aria-hidden="true">' . esc_html( strtoupper( $initials ) ) . '</span>';
}

/* ---------------------------------------------------------------- Body type icons */

function ta_home_body_icon( $name ) {
	$n = strtolower( $name );
	$s = 'fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"';
	// Simple side views in a 64x32 box: body outline, then two wheels.
	$shapes = array(
		'truck'       => 'M4 24V10h26v14M30 14h12l8 6h6v4H4M30 14v10',
		'pickup'      => 'M4 24v-7h20l4-7h12l6 7h12v7z',
		'bus'         => 'M4 24V8h52l4 6v10zM10 12h8M22 12h8M34 12h8',
		'van'         => 'M4 24V9h36l12 8h8v7zM40 9v8h12',
		'suv'         => 'M4 24v-8l10-8h28l10 8h8v8zM16 10l-4 6h44',
		'wagon'       => 'M4 24v-7l14-8h30l8 8h4v7zM18 9v8',
		'hatch'       => 'M6 24v-7l14-8h20l10 8h8v7z',
		'coupe'       => 'M4 24v-5l18-8h16l14 8h8v5z',
		'convertible' => 'M4 24v-6h16l6-5h4l4 5h26v6zM26 13l-2 5',
		'mini'        => 'M8 24V10l6-3h22l10 10h6v7z',
		'sedan'       => 'M4 24v-6l12-1 8-7h16l10 7h10v7z',
	);
	$match = 'sedan';
	foreach ( array(
		'truck'       => array( 'truck', 'lorry', 'dump', 'crane', 'tractor' ),
		'pickup'      => array( 'pick' ),
		'bus'         => array( 'bus', 'coaster' ),
		'van'         => array( 'van', 'minivan', 'mpv', 'wagon van' ),
		'suv'         => array( 'suv', '4wd', 'cross', 'jeep', 'off' ),
		'wagon'       => array( 'wagon', 'estate' ),
		'hatch'       => array( 'hatch', 'compact' ),
		'coupe'       => array( 'coupe', 'sport' ),
		'convertible' => array( 'convert', 'cabrio', 'open', 'roadster' ),
		'mini'        => array( 'mini', 'kei', 'k car', 'light' ),
	) as $key => $words ) {
		foreach ( $words as $w ) {
			if ( false !== strpos( $n, $w ) ) {
				$match = $key;
				break 2;
			}
		}
	}
	return '<svg viewBox="0 0 64 32" aria-hidden="true"><path d="' . $shapes[ $match ] . '" ' . $s . '/><circle cx="16" cy="25" r="4" fill="#fff" stroke="currentColor" stroke-width="2.2"/><circle cx="48" cy="25" r="4" fill="#fff" stroke="currentColor" stroke-width="2.2"/></svg>';
}

/* ---------------------------------------------------------------- Shared pieces */

function ta_home_icon( $name ) {
	$p = array(
		'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'  => '<path d="m5 12 5 5L20 7"/>',
		'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'chat'   => '<path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.7A8.4 8.4 0 1 1 21 11.5z"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
	);
	return '<svg class="tahm-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

function ta_home_head( $eyebrow, $title, $text = '', $link = '', $link_text = '' ) {
	$h  = '<div class="tahm-head"><div>';
	$h .= '<span class="tahm-eyebrow">' . esc_html( $eyebrow ) . '</span>';
	$h .= '<h2>' . esc_html( $title ) . '</h2>';
	$h .= $text ? '<p>' . esc_html( $text ) . '</p>' : '';
	$h .= '</div>';
	$h .= $link ? '<a class="tahm-btn tahm-btn-navy" href="' . esc_url( $link ) . '">' . esc_html( $link_text ) . ta_home_icon( 'arrow' ) . '</a>' : '';
	return $h . '</div>';
}

/** Wraps a section, adds the CSS/JS once, and strips whitespace between tags so editors that auto-add <p>/<br> cannot break it. */
function ta_home_out( $html ) {
	return trim( preg_replace( '/>\s+</', '><', '<div class="tahm">' . ta_home_assets() . $html . '</div>' ) );
}

/** Prints the shared CSS and JS once per page. */
function ta_home_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	ob_start();
	?>
<style id="ta-home-css">
.tahm {
	--tahm-navy: #1b2a6b;
	--tahm-navy-dark: #111c4e;
	--tahm-navy-deep: #0d1638;
	--tahm-red: #e3122b;
	--tahm-red-dark: #b80e22;
	--tahm-text: #1f2430;
	--tahm-muted: #6b7280;
	--tahm-line: #e5e7eb;
	--tahm-bg: #f5f6f8;
	color: var(--tahm-text);
	font-size: 15px;
	line-height: 1.55;
	text-align: left;
}
.tahm *, .tahm *::before, .tahm *::after { box-sizing: border-box; }
.tahm a { text-decoration: none; color: inherit; box-shadow: none; }
.tahm h1, .tahm h2, .tahm h3 { margin: 0; line-height: 1.15; color: var(--tahm-navy-deep); font-weight: 800; letter-spacing: -.01em; }
.tahm p { margin: 0; }
.tahm ul { list-style: none; margin: 0; padding: 0; }
.tahm img { max-width: 100%; height: auto; border: 0; }
.tahm-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.tahm-section { padding: 64px 0; }
.tahm-section.is-grey { background: var(--tahm-bg); }
.tahm-ico { width: 18px; height: 18px; flex: 0 0 auto; }

.tahm .tahm-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; line-height: 1.2; white-space: nowrap; border: 0; cursor: pointer; transition: background .15s, transform .15s, color .15s; text-transform: none; letter-spacing: normal; }
.tahm .tahm-btn:hover { transform: translateY(-1px); }
.tahm .tahm-btn-red { background: var(--tahm-red); color: #fff; }
.tahm .tahm-btn-red:hover { background: var(--tahm-red-dark); color: #fff; }
.tahm .tahm-btn-navy { background: var(--tahm-navy); color: #fff; }
.tahm .tahm-btn-navy:hover { background: var(--tahm-navy-dark); color: #fff; }
.tahm .tahm-btn-ghost { background: rgba(255,255,255,.1); color: #fff; border: 1px solid rgba(255,255,255,.22); }
.tahm .tahm-btn-ghost:hover { background: rgba(255,255,255,.18); color: #fff; }
.tahm .tahm-btn-wa { background: #25d366; color: #fff; }
.tahm .tahm-btn-wa:hover { background: #1ebe5b; color: #fff; }

.tahm-eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: var(--tahm-red); font-weight: 700; margin-bottom: 10px; }
.tahm-eyebrow::before { content: ""; width: 22px; height: 2px; background: currentColor; }
.tahm-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; margin-bottom: 28px; }
.tahm-head h2 { font-size: clamp(26px, 3vw, 34px); }
.tahm-head p { color: var(--tahm-muted); margin-top: 8px; max-width: 560px; }

/* ---------- Hero ---------- */
.tahm-hero { position: relative; color: #fff; background: radial-gradient(110% 130% at 85% 0%, #2a3c8f 0%, var(--tahm-navy) 38%, var(--tahm-navy-deep) 100%); overflow: hidden; }
.tahm-hero.has-image { background-size: cover; background-position: center; }
.tahm-hero.has-image::before { content: ""; position: absolute; inset: 0; background: linear-gradient(90deg, rgba(13,22,56,.95) 0%, rgba(13,22,56,.82) 45%, rgba(13,22,56,.45) 100%); }
.tahm-hero::after { content: ""; position: absolute; right: -120px; bottom: -160px; width: 520px; height: 520px; border-radius: 50%; border: 70px solid rgba(227,18,43,.08); pointer-events: none; }
.tahm-hero-inner { position: relative; z-index: 1; display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 440px); gap: 48px; align-items: center; padding-top: 72px; padding-bottom: 80px; }
.tahm-hero .tahm-eyebrow { color: #fff; opacity: .85; }
.tahm-hero .tahm-eyebrow::before { background: var(--tahm-red); }
.tahm-hero h1 { color: #fff; font-size: clamp(34px, 4.6vw, 56px); line-height: 1.06; }
.tahm-hero h1 span { color: var(--tahm-red); }
.tahm .tahm-hero-text { color: rgba(255,255,255,.78); font-size: 17px; margin: 18px 0 26px; max-width: 540px; }
.tahm-hero-btns { display: flex; flex-wrap: wrap; gap: 12px; }
.tahm-points { display: flex; flex-wrap: wrap; gap: 10px 22px; margin-top: 28px !important; color: rgba(255,255,255,.85); font-size: 14px; }
.tahm-points li { display: inline-flex; align-items: center; gap: 8px; }
.tahm-points .tahm-ico { width: 16px; height: 16px; color: #fff; background: var(--tahm-red); border-radius: 50%; padding: 3px; }
.tahm-stats { display: flex; gap: 34px; margin-top: 34px; padding-top: 26px; border-top: 1px solid rgba(255,255,255,.12); }
.tahm-stats strong { display: block; font-size: 30px; font-weight: 800; line-height: 1; color: #fff; }
.tahm-stats span { font-size: 13px; color: rgba(255,255,255,.65); }

/* ---------- Search card ---------- */
.tahm-search { background: #fff; color: var(--tahm-text); border-radius: 18px; padding: 26px; box-shadow: 0 30px 60px rgba(5,10,30,.35); }
.tahm-search-top { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 18px; }
.tahm-search-top h3 { font-size: 20px; }
.tahm-search-top h3 b { color: var(--tahm-red); }
.tahm-live { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #15803d; background: #dcfce7; border-radius: 999px; padding: 4px 10px; white-space: nowrap; }
.tahm-live::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #22c55e; }
.tahm-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.tahm-field { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
.tahm-field.is-wide { grid-column: 1 / -1; }
.tahm-field label { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--tahm-muted); margin: 0; }
.tahm .tahm-field input, .tahm .tahm-field select { width: 100%; height: 46px; border: 1px solid var(--tahm-line); border-radius: 10px; padding: 0 12px; font: inherit; font-size: 14px; color: var(--tahm-text); background-color: #fff; box-shadow: none; outline: none; margin: 0; }
.tahm .tahm-field select { appearance: none; -webkit-appearance: none; padding-right: 34px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='3'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; }
.tahm .tahm-field input:focus, .tahm .tahm-field select:focus { border-color: var(--tahm-navy); box-shadow: 0 0 0 3px rgba(27,42,107,.12); }
.tahm .tahm-field select:disabled { background-color: var(--tahm-bg); color: #9ca3af; }
.tahm-search .tahm-btn { width: 100%; margin-top: 16px; padding: 15px 20px; font-size: 15px; }
.tahm-popular { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 16px; font-size: 12px; color: var(--tahm-muted); }
.tahm-popular a { background: var(--tahm-bg); border-radius: 999px; padding: 5px 11px; font-weight: 600; color: var(--tahm-navy-deep); transition: background .15s, color .15s; }
.tahm-popular a:hover { background: var(--tahm-navy); color: #fff; }

/* ---------- Makes ---------- */
.tahm-makes { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 14px; }
.tahm-make { position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px; background: #fff; border: 1px solid var(--tahm-line); border-radius: 14px; padding: 22px 12px 18px; transition: border-color .15s, box-shadow .15s, transform .15s; }
.tahm-make:hover { border-color: var(--tahm-navy); box-shadow: 0 12px 28px rgba(17,28,78,.12); transform: translateY(-2px); }
.tahm-make-logo { height: 56px; width: 100%; display: flex; align-items: center; justify-content: center; }
.tahm .tahm-make-logo img { max-height: 56px; max-width: 100px; width: auto; height: auto; object-fit: contain; display: block; }
.tahm-badge { width: 56px; height: 56px; border-radius: 50%; background: var(--tahm-navy); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; letter-spacing: .02em; }
.tahm-make strong { font-size: 15px; color: var(--tahm-navy-deep); line-height: 1.2; }
.tahm-make small { font-size: 13px; color: var(--tahm-muted); }
.tahm-rank { position: absolute; top: 10px; left: 10px; font-size: 11px; font-weight: 700; color: var(--tahm-muted); }
.tahm-make:first-child .tahm-rank, .tahm-make:nth-child(2) .tahm-rank, .tahm-make:nth-child(3) .tahm-rank { color: #fff; background: var(--tahm-red); border-radius: 999px; padding: 1px 7px; }
.tahm-allmakes { margin-top: 26px; background: #fff; border: 1px solid var(--tahm-line); border-radius: 14px; padding: 22px 24px; }
.tahm-allmakes h3 { font-size: 16px; margin-bottom: 14px; }
.tahm-allmakes ul { columns: 4 180px; column-gap: 28px; }
.tahm-allmakes li { break-inside: avoid; }
.tahm-allmakes li a { display: flex; justify-content: space-between; gap: 10px; padding: 7px 0; border-bottom: 1px dashed var(--tahm-line); font-size: 14px; font-weight: 600; color: var(--tahm-navy-deep); }
.tahm-allmakes li a span { color: var(--tahm-muted); font-weight: 500; }
.tahm-allmakes li a:hover { color: var(--tahm-red); }
.tahm-allmakes.is-collapsed li.is-extra { display: none; }
.tahm .tahm-more { margin-top: 14px; background: none; border: 0; padding: 0; color: var(--tahm-red); font: inherit; font-weight: 700; font-size: 14px; cursor: pointer; }
.tahm .tahm-more:hover { background: none; color: var(--tahm-red-dark); }

/* ---------- Body types ---------- */
.tahm-bodies { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 14px; }
.tahm-body { display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 20px 10px 16px; background: #fff; border: 1px solid var(--tahm-line); border-radius: 14px; text-align: center; transition: background .15s, border-color .15s, color .15s, transform .15s; }
.tahm-body svg { width: 72px; height: 36px; color: var(--tahm-navy); transition: color .15s; }
.tahm-body strong { font-size: 15px; color: var(--tahm-navy-deep); }
.tahm-body small { font-size: 13px; color: var(--tahm-muted); }
.tahm-body:hover { background: var(--tahm-navy); border-color: var(--tahm-navy); transform: translateY(-2px); }
.tahm-body:hover svg, .tahm-body:hover strong { color: #fff; }
.tahm-body:hover svg circle { fill: var(--tahm-navy); }
.tahm-body:hover small { color: rgba(255,255,255,.7); }

/* ---------- Popular models ---------- */
.tahm-models { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.tahm-model { display: flex; align-items: center; gap: 14px; padding: 14px 16px; background: #fff; border: 1px solid var(--tahm-line); border-radius: 14px; transition: border-color .15s, box-shadow .15s, transform .15s; min-width: 0; }
.tahm-model:hover { border-color: var(--tahm-navy); box-shadow: 0 10px 24px rgba(17,28,78,.1); transform: translateY(-2px); }
.tahm-model-logo { flex: 0 0 48px; height: 40px; display: flex; align-items: center; justify-content: center; }
.tahm .tahm-model-logo img { max-width: 48px; max-height: 40px; width: auto; height: auto; display: block; }
.tahm-model-logo .tahm-badge { width: 40px; height: 40px; font-size: 14px; }
.tahm-model-text { display: flex; flex-direction: column; min-width: 0; }
.tahm-model strong { font-size: 15px; color: var(--tahm-navy-deep); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tahm-model small { font-size: 13px; color: var(--tahm-muted); }
.tahm-model:hover strong { color: var(--tahm-red); }

/* ---------- Recent cars ---------- */
.tahm-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; }
.tahm .tahm-tab { border: 1px solid var(--tahm-line); background: #fff; color: var(--tahm-navy-deep); border-radius: 999px; padding: 8px 16px; font: inherit; font-size: 14px; font-weight: 600; cursor: pointer; line-height: 1.2; transition: background .15s, color .15s, border-color .15s; }
.tahm .tahm-tab:hover { border-color: var(--tahm-navy); background: #fff; color: var(--tahm-navy-deep); }
.tahm .tahm-tab.is-active { background: var(--tahm-navy); border-color: var(--tahm-navy); color: #fff; }
.tahm .tahm-tab em { font-style: normal; opacity: .6; margin-left: 4px; font-weight: 500; }
.tahm-panel[hidden] { display: none; }
.tahm .tgi-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
.tahm-panel-foot { display: flex; justify-content: center; margin-top: 28px; }
.tahm-empty { padding: 40px; text-align: center; background: var(--tahm-bg); border-radius: 14px; color: var(--tahm-muted); }
/* Fallback card (only used if the importer's card template is missing) */
.tahm-card { display: block; background: #fff; border: 1px solid var(--tahm-line); border-radius: 14px; overflow: hidden; }
.tahm-card img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; }
.tahm-card div { padding: 14px; }
.tahm-card b { display: block; color: var(--tahm-red); margin-top: 6px; }

/* ---------- Testimonials ---------- */
.tahm-testi-score { display: flex; align-items: center; gap: 12px; background: #fff; border: 1px solid var(--tahm-line); border-radius: 14px; padding: 12px 18px; }
.tahm-testi-score strong { font-size: 30px; line-height: 1; color: var(--tahm-navy-deep); font-weight: 800; }
.tahm-testi-score small { display: block; font-size: 12px; color: var(--tahm-muted); }
.tahm-stars { display: inline-flex; gap: 2px; color: #f5b301; }
.tahm-stars svg { width: 16px; height: 16px; }
.tahm-stars .is-off { color: #d1d5db; }
.tahm-testi { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr); gap: 22px; align-items: stretch; }
.tahm-testi-feature { position: relative; overflow: hidden; border-radius: 20px; padding: 40px 44px 30px; color: #fff; display: flex; flex-direction: column; background: radial-gradient(120% 140% at 100% 0%, #2a3c8f 0%, var(--tahm-navy) 45%, var(--tahm-navy-deep) 100%); min-height: 380px; }
.tahm-testi-feature::after { content: ""; position: absolute; right: -70px; bottom: -90px; width: 260px; height: 260px; border-radius: 50%; border: 44px solid rgba(227,18,43,.12); pointer-events: none; }
.tahm-quote-mark { width: 52px; height: 52px; border-radius: 14px; background: var(--tahm-red); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 22px; }
.tahm-quote-mark svg { width: 26px; height: 26px; color: #fff; }
.tahm-slides { position: relative; flex: 1 1 auto; z-index: 1; }
.tahm-slide { display: flex; flex-direction: column; height: 100%; animation: tahm-fade .45s ease; }
.tahm-slide[hidden] { display: none; }
@keyframes tahm-fade { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
.tahm .tahm-slide blockquote { margin: 14px 0 26px; padding: 0; border: 0; font-size: clamp(18px, 1.9vw, 23px); line-height: 1.5; font-weight: 600; color: #fff; font-style: normal; quotes: none; background: none; }
.tahm-person { display: flex; align-items: center; gap: 14px; margin-top: auto; flex-wrap: wrap; }
.tahm-avatar { width: 48px; height: 48px; border-radius: 50%; flex: 0 0 48px; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; background: #fff; color: var(--tahm-navy); }
.tahm .tahm-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
.tahm-person strong { display: block; color: #fff; font-size: 16px; }
.tahm-person small { color: rgba(255,255,255,.65); font-size: 13px; }
.tahm-bought { margin-left: auto; text-align: right; font-size: 13px; color: rgba(255,255,255,.7); }
.tahm-bought b { display: block; color: #fff; font-size: 14px; }
.tahm-bought em { font-style: normal; font-size: 11px; letter-spacing: .08em; text-transform: uppercase; color: var(--tahm-red); font-weight: 700; }
.tahm-testi-nav { position: relative; z-index: 1; display: flex; align-items: center; gap: 12px; margin-top: 26px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,.12); }
.tahm .tahm-arrow { width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(255,255,255,.25); background: transparent; color: #fff; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; transition: background .15s; }
.tahm .tahm-arrow:hover { background: var(--tahm-red); border-color: var(--tahm-red); color: #fff; }
.tahm .tahm-arrow.is-prev svg { transform: rotate(180deg); }
.tahm-dots { display: flex; gap: 6px; }
.tahm .tahm-dot { width: 8px; height: 8px; border-radius: 999px; padding: 0; border: 0; background: rgba(255,255,255,.3); cursor: pointer; transition: width .2s, background .2s; }
.tahm .tahm-dot.is-active { width: 26px; background: var(--tahm-red); }
.tahm-testi-side { position: relative; min-height: 300px; }
.tahm-testi-list { position: absolute; inset: 0; display: flex; flex-direction: column; gap: 12px; overflow-y: auto; padding: 2px; scrollbar-width: thin; }
.tahm .tahm-review { display: block; width: 100%; text-align: left; background: #fff; border: 1px solid var(--tahm-line); border-radius: 14px; padding: 16px 18px; font: inherit; color: var(--tahm-text); cursor: pointer; transition: border-color .15s, box-shadow .15s; }
.tahm .tahm-review:hover { border-color: var(--tahm-navy); background: #fff; color: var(--tahm-text); }
.tahm .tahm-review.is-active { border-color: var(--tahm-red); box-shadow: 0 10px 24px rgba(17,28,78,.1); }
.tahm-review-top { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
.tahm-review .tahm-avatar { width: 38px; height: 38px; flex-basis: 38px; font-size: 13px; background: var(--tahm-navy); color: #fff; }
.tahm-review strong { display: block; font-size: 14px; color: var(--tahm-navy-deep); line-height: 1.3; }
.tahm-review small { font-size: 12px; color: var(--tahm-muted); }
.tahm-review .tahm-stars { margin-left: auto; }
.tahm-review .tahm-stars svg { width: 13px; height: 13px; }
.tahm-review-text { font-size: 13px; color: var(--tahm-muted); line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.tahm-sample-note { display: inline-block; margin-bottom: 14px; background: #fef3c7; color: #92400e; border-radius: 8px; padding: 6px 12px; font-size: 13px; font-weight: 600; }

/* ---------- CTA ---------- */
.tahm-cta { position: relative; overflow: hidden; border-radius: 20px; padding: 44px 48px; display: flex; justify-content: space-between; align-items: center; gap: 28px; color: #fff; background: radial-gradient(120% 160% at 100% 0%, #2a3c8f 0%, var(--tahm-navy) 45%, var(--tahm-navy-deep) 100%); }
.tahm-cta::after { content: ""; position: absolute; right: -60px; top: -80px; width: 260px; height: 260px; border-radius: 50%; border: 44px solid rgba(227,18,43,.12); }
.tahm-cta h2 { color: #fff; font-size: clamp(24px, 2.6vw, 32px); }
.tahm-cta p { color: rgba(255,255,255,.75); margin-top: 8px; max-width: 560px; }
.tahm-cta-btns { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 12px; }

/* ---------- Responsive ---------- */
@media (max-width: 1100px) {
	.tahm-makes { grid-template-columns: repeat(4, minmax(0, 1fr)); }
	.tahm .tgi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
	.tahm-models { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 960px) {
	/* Search card right under the buttons; ticks and numbers after it. */
	.tahm-hero-inner { display: flex; flex-direction: column; align-items: stretch; gap: 0; padding-top: 40px; padding-bottom: 48px; }
	.tahm-hero-copy { display: contents; }
	.tahm-hero-inner > .tahm { order: 5; margin-top: 28px; }
	.tahm-points { order: 6; }
	.tahm-stats { order: 7; }
	.tahm-search { max-width: 560px; }
	.tahm-cta { flex-direction: column; align-items: flex-start; padding: 36px 28px; }
	.tahm-testi { grid-template-columns: 1fr; }
	.tahm-testi-side { display: none; }
}
@media (max-width: 760px) {
	.tahm-section { padding: 48px 0; }
	.tahm-head { flex-direction: column; align-items: flex-start; }
	.tahm-makes { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
	.tahm .tgi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
	.tahm-models { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
	.tahm-stats { gap: 22px; }
	.tahm-stats strong { font-size: 24px; }
}
@media (max-width: 520px) {
	.tahm-wrap { padding-left: 16px; padding-right: 16px; }
	.tahm-fields { grid-template-columns: 1fr; }
	.tahm-search { padding: 20px; }
	.tahm-makes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
	.tahm-bodies { grid-template-columns: repeat(2, minmax(0, 1fr)); }
	.tahm-models { grid-template-columns: 1fr; }
	.tahm .tgi-grid { grid-template-columns: 1fr; }
	.tahm-tabs { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 4px; }
	.tahm-tab { flex: 0 0 auto; }
	.tahm-hero-btns .tahm-btn { flex: 1 1 auto; }
	.tahm-allmakes { padding: 18px; }
	.tahm-testi-feature { padding: 28px 22px 22px; min-height: 0; }
	.tahm-bought { margin-left: 0; text-align: left; flex-basis: 100%; }
}
@media (prefers-reduced-motion: reduce) {
	.tahm *, .tahm *::before, .tahm *::after { transition: none !important; }
}
</style>
<script>
/* TransAsia homepage: model list follows the chosen make, empty fields are left out of the URL, tabs, "show all makes". */
(function () {
	function initSearch(form) {
		var make = form.querySelector('[name="make"]');
		var model = form.querySelector('[name="model"]');
		var data = {};
		try { data = JSON.parse(form.getAttribute('data-models') || '{}'); } catch (e) {}
		function fill() {
			if (!make || !model) { return; }
			var list = data[make.value] || [];
			var keep = model.getAttribute('data-selected') || '';
			model.innerHTML = '';
			var first = document.createElement('option');
			first.value = '';
			first.textContent = make.value ? 'All models' : 'Choose a make first';
			model.appendChild(first);
			list.forEach(function (m) {
				var o = document.createElement('option');
				o.value = m[0];
				o.textContent = m[1] + ' (' + m[2] + ')';
				if (m[0] === keep) { o.selected = true; }
				model.appendChild(o);
			});
			model.disabled = !make.value || !list.length;
			model.setAttribute('data-selected', '');
		}
		if (make) { make.addEventListener('change', fill); fill(); }
		form.addEventListener('submit', function () {
			form.querySelectorAll('input, select').forEach(function (el) {
				if (el.name && !el.value) { el.disabled = true; }
			});
			setTimeout(function () { form.querySelectorAll('[disabled]').forEach(function (el) { if (el !== model || make.value) { el.disabled = false; } }); }, 400);
		});
	}
	function initTabs(box) {
		var tabs = box.querySelectorAll('.tahm-tab');
		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				tabs.forEach(function (t) { t.classList.remove('is-active'); t.setAttribute('aria-selected', 'false'); });
				tab.classList.add('is-active');
				tab.setAttribute('aria-selected', 'true');
				box.querySelectorAll('.tahm-panel').forEach(function (p) { p.hidden = p.id !== tab.getAttribute('aria-controls'); });
			});
		});
	}
	function initMore(btn) {
		btn.addEventListener('click', function () {
			var box = btn.closest('.tahm-allmakes');
			var open = box.classList.toggle('is-collapsed');
			btn.textContent = open ? btn.getAttribute('data-more') : btn.getAttribute('data-less');
		});
	}
	function initTesti(box) {
		var slides = box.querySelectorAll('.tahm-slide');
		var dots = box.querySelectorAll('.tahm-dot');
		var cards = box.querySelectorAll('.tahm-review');
		if (slides.length < 2) { return; }
		var cur = 0, timer = null;
		var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		function show(i) {
			cur = (i + slides.length) % slides.length;
			slides.forEach(function (s, k) { s.hidden = k !== cur; });
			dots.forEach(function (d, k) { d.classList.toggle('is-active', k === cur); d.setAttribute('aria-current', k === cur ? 'true' : 'false'); });
			cards.forEach(function (c, k) { c.classList.toggle('is-active', k === cur); });
		}
		function play() { if (!still) { stop(); timer = setInterval(function () { show(cur + 1); }, 7000); } }
		function stop() { if (timer) { clearInterval(timer); timer = null; } }
		var prev = box.querySelector('.tahm-arrow.is-prev'), next = box.querySelector('.tahm-arrow.is-next');
		if (prev) { prev.addEventListener('click', function () { show(cur - 1); play(); }); }
		if (next) { next.addEventListener('click', function () { show(cur + 1); play(); }); }
		dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); play(); }); });
		cards.forEach(function (c, k) { c.addEventListener('click', function () { show(k); play(); }); });
		box.addEventListener('mouseenter', stop);
		box.addEventListener('mouseleave', play);
		show(0); play();
	}
	function boot(root) {
		(root || document).querySelectorAll('.tahm-testi:not([data-ready])').forEach(function (b) { b.setAttribute('data-ready', '1'); initTesti(b); });
		(root || document).querySelectorAll('.tahm-search:not([data-ready])').forEach(function (f) { f.setAttribute('data-ready', '1'); initSearch(f); });
		(root || document).querySelectorAll('.tahm-recent:not([data-ready])').forEach(function (b) { b.setAttribute('data-ready', '1'); initTabs(b); });
		(root || document).querySelectorAll('.tahm-more:not([data-ready])').forEach(function (b) { b.setAttribute('data-ready', '1'); initMore(b); });
	}
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', function () { boot(); }); } else { boot(); }
	window.addEventListener('elementor/frontend/init', function () {
		if (window.elementorFrontend && elementorFrontend.hooks) {
			elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($el) { boot($el[0]); });
		}
	});
})();
</script>
	<?php
	return ob_get_clean();
}

/* ---------------------------------------------------------------- [ta_car_search] */

function ta_home_sc_search( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts( array( 'title' => $c['search_title'] ), $atts, 'ta_car_search' );
	$d = ta_home_data();

	// Keep the visitor's choices when this form is shown on the stock page.
	$cur = function ( $k ) {
		return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore
	};

	$models = array();
	foreach ( $d['makes'] as $m ) {
		$models[ $m['slug'] ] = array();
		foreach ( $m['models'] as $mo ) {
			$models[ $m['slug'] ][] = array( $mo['slug'], $mo['name'], $mo['count'] );
		}
	}
	$makes_az = $d['makes'];
	usort( $makes_az, function ( $x, $y ) {
		return strcasecmp( $x['name'], $y['name'] );
	} );

	ob_start();
	?>
	<form class="tahm-search" method="get" action="<?php echo esc_url( ta_home_stock_url() ); ?>" data-models="<?php echo esc_attr( wp_json_encode( $models ) ); ?>">
		<div class="tahm-search-top">
			<h3><?php echo esc_html( $a['title'] ); ?></h3>
			<?php if ( $d['total'] ) : ?><span class="tahm-live"><?php echo esc_html( number_format_i18n( $d['total'] ) ); ?> in stock</span><?php endif; ?>
		</div>
		<div class="tahm-fields">
			<div class="tahm-field is-wide">
				<label for="tahm-q">Keyword</label>
				<input id="tahm-q" type="search" name="q" value="<?php echo esc_attr( $cur( 'q' ) ); ?>" placeholder="e.g. Prius, Hiace, Land Cruiser">
			</div>
			<div class="tahm-field">
				<label for="tahm-make">Make</label>
				<select id="tahm-make" name="make">
					<option value="">All makes</option>
					<?php foreach ( $makes_az as $m ) : ?>
						<option value="<?php echo esc_attr( $m['slug'] ); ?>" <?php selected( $cur( 'make' ), $m['slug'] ); ?>><?php echo esc_html( $m['name'] . ' (' . $m['count'] . ')' ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="tahm-field">
				<label for="tahm-model">Model</label>
				<select id="tahm-model" name="model" data-selected="<?php echo esc_attr( $cur( 'model' ) ); ?>" disabled>
					<option value="">Choose a make first</option>
				</select>
			</div>
			<?php if ( $d['bodies'] ) : ?>
			<div class="tahm-field">
				<label for="tahm-body">Body type</label>
				<select id="tahm-body" name="body">
					<option value="">All types</option>
					<?php foreach ( $d['bodies'] as $b ) : ?>
						<option value="<?php echo esc_attr( $b['slug'] ); ?>" <?php selected( $cur( 'body' ), $b['slug'] ); ?>><?php echo esc_html( $b['name'] . ' (' . $b['count'] . ')' ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php endif; ?>
			<div class="tahm-field">
				<label for="tahm-price">Max price</label>
				<select id="tahm-price" name="price_max">
					<option value="">Any price</option>
					<?php foreach ( $c['price_steps'] as $p ) : ?>
						<option value="<?php echo (int) $p; ?>" <?php selected( $cur( 'price_max' ), (string) $p ); ?>><?php echo esc_html( 'Up to ' . $c['currency'] . number_format_i18n( $p ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php if ( $d['year_min'] && $d['year_max'] ) : ?>
			<div class="tahm-field<?php echo $d['bodies'] ? ' is-wide' : ''; ?>">
				<label for="tahm-year">Year from</label>
				<select id="tahm-year" name="year_min">
					<option value="">Any year</option>
					<?php for ( $y = $d['year_max']; $y >= $d['year_min']; $y-- ) : ?>
						<option value="<?php echo (int) $y; ?>" <?php selected( $cur( 'year_min' ), (string) $y ); ?>><?php echo (int) $y; ?> or newer</option>
					<?php endfor; ?>
				</select>
			</div>
			<?php endif; ?>
		</div>
		<button type="submit" class="tahm-btn tahm-btn-red"><?php echo ta_home_icon( 'search' ); ?>Search cars</button>
		<?php if ( $d['makes'] ) : ?>
			<div class="tahm-popular"><span>Popular:</span>
				<?php foreach ( array_slice( $d['makes'], 0, 4 ) as $m ) : ?>
					<a href="<?php echo esc_url( ta_home_stock_url( array( 'make' => $m['slug'] ) ) ); ?>"><?php echo esc_html( $m['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</form>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_hero] */

function ta_home_sc_hero( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts( array( 'title' => $c['hero_title'], 'image' => $c['hero_image'] ), $atts, 'ta_hero' );
	$d = ta_home_data();
	$style = $a['image'] ? ' style="background-image:url(' . esc_url( $a['image'] ) . ')"' : '';
	ob_start();
	?>
	<section class="tahm-hero<?php echo $a['image'] ? ' has-image' : ''; ?>"<?php echo $style; ?>>
		<div class="tahm-wrap tahm-hero-inner">
			<div class="tahm-hero-copy">
				<span class="tahm-eyebrow"><?php echo esc_html( $c['hero_eyebrow'] ); ?></span>
				<h1><?php echo wp_kses( $a['title'], array( 'span' => array(), 'br' => array() ) ); ?></h1>
				<p class="tahm-hero-text"><?php echo esc_html( $c['hero_text'] ); ?></p>
				<div class="tahm-hero-btns">
					<a class="tahm-btn tahm-btn-red" href="<?php echo esc_url( ta_home_stock_url() ); ?>">Browse stock<?php echo ta_home_icon( 'arrow' ); ?></a>
					<?php if ( $c['whatsapp'] ) : ?>
						<a class="tahm-btn tahm-btn-ghost" href="<?php echo esc_url( 'https://wa.me/' . $c['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php echo ta_home_icon( 'chat' ); ?>Chat on WhatsApp</a>
					<?php endif; ?>
				</div>
				<?php if ( $c['hero_points'] ) : ?>
					<ul class="tahm-points">
						<?php foreach ( $c['hero_points'] as $pt ) : ?>
							<li><?php echo ta_home_icon( 'check' ); ?><?php echo esc_html( $pt ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $d['total'] ) : ?>
					<div class="tahm-stats">
						<div><strong><?php echo esc_html( number_format_i18n( $d['total'] ) ); ?></strong><span>Cars in stock</span></div>
						<div><strong><?php echo count( $d['makes'] ); ?></strong><span>Makes available</span></div>
						<?php if ( $d['bodies'] ) : ?><div><strong><?php echo count( $d['bodies'] ); ?></strong><span>Body types</span></div><?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php echo ta_home_sc_search(); ?>
		</div>
	</section>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_popular_makes] */

function ta_home_sc_makes( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts(
		array(
			'count' => $c['makes_count'],
			'title' => 'Explore the most popular makes',
			'list'  => 'yes',
		),
		$atts,
		'ta_popular_makes'
	);
	$d = ta_home_data();
	if ( ! $d['makes'] ) {
		return '';
	}
	$top = array_slice( $d['makes'], 0, max( 1, (int) $a['count'] ) );
	ob_start();
	?>
	<section class="tahm-section is-grey"><div class="tahm-wrap">
		<?php echo ta_home_head( 'Shop by make', $a['title'], 'Ranked live by the number of cars we have in stock right now.', ta_home_stock_url(), 'View all stock' ); ?>
		<div class="tahm-makes">
			<?php foreach ( $top as $i => $m ) : ?>
				<a class="tahm-make" href="<?php echo esc_url( ta_home_stock_url( array( 'make' => $m['slug'] ) ) ); ?>">
					<span class="tahm-rank">#<?php echo (int) $i + 1; ?></span>
					<span class="tahm-make-logo"><?php echo ta_home_make_logo( $m['slug'], $m['name'] ); ?></span>
					<strong><?php echo esc_html( $m['name'] ); ?></strong>
					<small><?php echo esc_html( sprintf( _n( '%s car', '%s cars', $m['count'] ), number_format_i18n( $m['count'] ) ) ); ?></small>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
		if ( 'no' !== $a['list'] ) :
			$az = $d['makes'];
			usort( $az, function ( $x, $y ) {
				return strcasecmp( $x['name'], $y['name'] );
			} );
			$limit = 24;
			?>
			<div class="tahm-allmakes<?php echo count( $az ) > $limit ? ' is-collapsed' : ''; ?>">
				<h3>All makes in stock (<?php echo count( $az ); ?>)</h3>
				<ul>
					<?php foreach ( $az as $i => $m ) : ?>
						<li<?php echo $i >= $limit ? ' class="is-extra"' : ''; ?>><a href="<?php echo esc_url( ta_home_stock_url( array( 'make' => $m['slug'] ) ) ); ?>"><?php echo esc_html( $m['name'] ); ?><span><?php echo esc_html( number_format_i18n( $m['count'] ) ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
				<?php if ( count( $az ) > $limit ) : ?>
					<button type="button" class="tahm-more" data-more="Show all <?php echo count( $az ); ?> makes" data-less="Show fewer">Show all <?php echo count( $az ); ?> makes</button>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div></section>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_body_types] */

function ta_home_sc_bodies( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts( array( 'count' => $c['body_count'], 'title' => 'Shop by body type' ), $atts, 'ta_body_types' );
	$d = ta_home_data();
	if ( ! $d['bodies'] ) {
		// No body types in the stored data yet: show the most popular models so the section is never empty.
		return (int) $c['models_count'] > 0 ? ta_home_sc_models() : '';
	}
	ob_start();
	?>
	<section class="tahm-section"><div class="tahm-wrap">
		<?php echo ta_home_head( 'Explore categories', $a['title'], 'From city hatchbacks to vans and SUVs, pick a shape and see what is in stock.' ); ?>
		<div class="tahm-bodies">
			<?php foreach ( array_slice( $d['bodies'], 0, max( 1, (int) $a['count'] ) ) as $b ) : ?>
				<a class="tahm-body" href="<?php echo esc_url( ta_home_stock_url( array( 'body' => $b['slug'] ) ) ); ?>">
					<?php echo ta_home_body_icon( $b['name'] ); ?>
					<strong><?php echo esc_html( $b['name'] ); ?></strong>
					<small><?php echo esc_html( sprintf( _n( '%s car', '%s cars', $b['count'] ), number_format_i18n( $b['count'] ) ) ); ?></small>
				</a>
			<?php endforeach; ?>
		</div>
	</div></section>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_popular_models] */

function ta_home_sc_models( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts( array( 'count' => $c['models_count'], 'title' => 'Most popular models' ), $atts, 'ta_popular_models' );
	$d = ta_home_data();
	$all = array();
	foreach ( $d['makes'] as $m ) {
		foreach ( $m['models'] as $mo ) {
			$mo['make']      = $m['name'];
			$mo['make_slug'] = $m['slug'];
			$all[]           = $mo;
		}
	}
	if ( ! $all ) {
		return '';
	}
	usort( $all, function ( $x, $y ) {
		return $y['count'] - $x['count'] ? $y['count'] - $x['count'] : strcasecmp( $x['name'], $y['name'] );
	} );
	ob_start();
	?>
	<section class="tahm-section"><div class="tahm-wrap">
		<?php echo ta_home_head( 'Explore categories', $a['title'], 'The models we have the most of right now, updated as new stock arrives.' ); ?>
		<div class="tahm-models">
			<?php foreach ( array_slice( $all, 0, max( 1, (int) $a['count'] ) ) as $mo ) : ?>
				<a class="tahm-model" href="<?php echo esc_url( ta_home_stock_url( array( 'make' => $mo['make_slug'], 'model' => $mo['slug'] ) ) ); ?>">
					<span class="tahm-model-logo"><?php echo ta_home_make_logo( $mo['make_slug'], $mo['make'] ); ?></span>
					<span class="tahm-model-text"><strong><?php echo esc_html( $mo['name'] ); ?></strong><small><?php echo esc_html( $mo['make'] . ' · ' . sprintf( _n( '%s car', '%s cars', $mo['count'] ), number_format_i18n( $mo['count'] ) ) ); ?></small></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div></section>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_recent_cars] */

/** Card grid for a set of cars, using the importer's own card so it matches the stock page. */
function ta_home_cards( $args ) {
	$q = new WP_Query(
		array_merge(
			array(
				'post_type'           => 'vehicle',
				'post_status'         => 'publish',
				'orderby'             => 'date',
				'order'               => 'DESC',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			),
			$args
		)
	);
	if ( ! $q->have_posts() ) {
		return '<div class="tahm-empty">New cars are on their way. Please check back soon.</div>';
	}
	$use_tgi = class_exists( 'TGI_Frontend' ) && method_exists( 'TGI_Frontend', 'card' );
	if ( $use_tgi ) {
		wp_enqueue_style( 'tgi-vehicles' );
	}
	ob_start();
	echo '<div class="tgi"><div class="tgi-grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id = get_the_ID();
		if ( $use_tgi ) {
			TGI_Frontend::card( $id );
		} else {
			$p = (int) get_post_meta( $id, 'price_usd', true );
			echo '<a class="tahm-card" href="' . esc_url( get_permalink( $id ) ) . '">' . get_the_post_thumbnail( $id, 'medium_large' ) . '<div>' . esc_html( get_the_title( $id ) ) . '<b>' . ( $p ? '$' . esc_html( number_format_i18n( $p ) ) : 'Ask for price' ) . '</b></div></a>';
		}
	}
	wp_reset_postdata();
	echo '</div></div>';
	return ob_get_clean();
}

function ta_home_sc_recent( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts(
		array(
			'count' => $c['recent_count'],
			'tabs'  => $c['recent_tabs'],
			'title' => 'Recently added cars',
		),
		$atts,
		'ta_recent_cars'
	);
	$d     = ta_home_data();
	$n     = max( 1, (int) $a['count'] );
	$uid   = 'tahm-r' . wp_unique_id();
	$tabs  = array( array( 'all', 'All makes', $d['total'], array(), ta_home_stock_url() ) );
	foreach ( array_slice( $d['makes'], 0, max( 0, (int) $a['tabs'] ) ) as $m ) {
		$tabs[] = array(
			$m['slug'],
			$m['name'],
			$m['count'],
			array( 'tax_query' => array( array( 'taxonomy' => 'vehicle_make', 'field' => 'term_id', 'terms' => $m['id'] ) ) ),
			ta_home_stock_url( array( 'make' => $m['slug'] ) ),
		);
	}
	ob_start();
	?>
	<section class="tahm-section tahm-recent"><div class="tahm-wrap">
		<?php echo ta_home_head( 'Fresh arrivals', $a['title'], 'The newest cars added to our stock, updated automatically as new cars arrive.' ); ?>
		<?php if ( count( $tabs ) > 1 ) : ?>
			<div class="tahm-tabs" role="tablist">
				<?php foreach ( $tabs as $i => $t ) : ?>
					<button type="button" role="tab" class="tahm-tab<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $uid . '-' . $i ); ?>"><?php echo esc_html( $t[1] ); ?><em><?php echo esc_html( number_format_i18n( $t[2] ) ); ?></em></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php foreach ( $tabs as $i => $t ) : ?>
			<div class="tahm-panel" id="<?php echo esc_attr( $uid . '-' . $i ); ?>" role="tabpanel"<?php echo $i ? ' hidden' : ''; ?>>
				<?php echo ta_home_cards( array_merge( array( 'posts_per_page' => $n ), $t[3] ) ); ?>
				<div class="tahm-panel-foot">
					<a class="tahm-btn tahm-btn-navy" href="<?php echo esc_url( $t[4] ); ?>"><?php echo esc_html( 'all' === $t[0] ? 'View all ' . number_format_i18n( $d['total'] ) . ' cars' : 'View all ' . $t[1] . ' cars' ); ?><?php echo ta_home_icon( 'arrow' ); ?></a>
				</div>
			</div>
		<?php endforeach; ?>
	</div></section>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_cta] */

function ta_home_sc_cta( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts(
		array(
			'title' => "Can't find the car you're looking for?",
			'text'  => 'Tell us the make, model and budget. We source cars directly in Japan, including stock not listed on the site, and handle the export paperwork and shipping.',
		),
		$atts,
		'ta_cta'
	);
	$tel = 'tel:' . preg_replace( '/[^\d+]/', '', $c['phone'] );
	ob_start();
	?>
	<section class="tahm-section"><div class="tahm-wrap">
		<div class="tahm-cta">
			<div>
				<h2><?php echo esc_html( $a['title'] ); ?></h2>
				<p><?php echo esc_html( $a['text'] ); ?></p>
			</div>
			<div class="tahm-cta-btns">
				<?php if ( $c['whatsapp'] ) : ?>
					<a class="tahm-btn tahm-btn-wa" href="<?php echo esc_url( 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode( "Hi, I'm looking for a car from Japan." ) ); ?>" target="_blank" rel="noopener"><?php echo ta_home_icon( 'chat' ); ?>WhatsApp us</a>
				<?php endif; ?>
				<a class="tahm-btn tahm-btn-red" href="<?php echo esc_url( ta_home_contact_url() ); ?>">Contact us<?php echo ta_home_icon( 'arrow' ); ?></a>
				<?php if ( $c['phone'] ) : ?>
					<a class="tahm-btn tahm-btn-ghost" href="<?php echo esc_url( $tel ); ?>"><?php echo ta_home_icon( 'phone' ); ?><?php echo esc_html( $c['phone'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div></section>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_testimonials] */

function ta_home_stars( $n ) {
	$star = '<path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z"/>';
	$out  = '<span class="tahm-stars" aria-label="' . esc_attr( $n . ' out of 5 stars' ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"' . ( $i > $n ? ' class="is-off"' : '' ) . '>' . $star . '</svg>';
	}
	return $out . '</span>';
}

function ta_home_avatar( $t ) {
	if ( ! empty( $t['photo'] ) ) {
		return '<span class="tahm-avatar"><img src="' . esc_url( $t['photo'] ) . '" alt="" loading="lazy"></span>';
	}
	$w = preg_split( '/\s+/', trim( $t['name'] ) );
	$i = strtoupper( substr( $w[0], 0, 1 ) . ( count( $w ) > 1 ? substr( end( $w ), 0, 1 ) : '' ) );
	return '<span class="tahm-avatar" aria-hidden="true">' . esc_html( $i ) . '</span>';
}

function ta_home_sc_testimonials( $atts = array() ) {
	$c = ta_home_config();
	$a = shortcode_atts( array( 'title' => $c['testimonials_title'], 'text' => $c['testimonials_text'] ), $atts, 'ta_testimonials' );
	$items = array();
	foreach ( (array) $c['testimonials'] as $t ) {
		if ( ! empty( $t['name'] ) && ! empty( $t['text'] ) ) {
			$t['rating'] = max( 1, min( 5, (int) ( $t['rating'] ?? 5 ) ) );
			$items[]     = $t + array( 'place' => '', 'car' => '', 'photo' => '' );
		}
	}
	$sample = ! empty( $c['testimonials_sample'] );
	if ( ! $items || ( $sample && ! current_user_can( 'edit_pages' ) ) ) {
		return '';
	}
	$avg = array_sum( wp_list_pluck( $items, 'rating' ) ) / count( $items );
	$uid = 'tahm-t' . wp_unique_id();
	$quote = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.6 6C6.5 7.4 4.5 10 4.5 13.6V18h6v-6H7.6c.2-2 1.4-3.5 3.3-4.4zm9 0c-3.1 1.4-5.1 4-5.1 7.6V18h6v-6h-2.9c.2-2 1.4-3.5 3.3-4.4z"/></svg>';
	ob_start();
	?>
	<section class="tahm-section is-grey"><div class="tahm-wrap">
		<?php if ( $sample ) : ?>
			<span class="tahm-sample-note">Sample reviews: only logged-in admins can see this section. Add real reviews in ta_home_config() and set 'testimonials_sample' to false.</span>
		<?php endif; ?>
		<div class="tahm-head">
			<div>
				<span class="tahm-eyebrow">Testimonials</span>
				<h2><?php echo esc_html( $a['title'] ); ?></h2>
				<?php if ( $a['text'] ) : ?><p><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
			</div>
			<div class="tahm-testi-score">
				<strong><?php echo esc_html( number_format_i18n( $avg, 1 ) ); ?></strong>
				<div><?php echo ta_home_stars( (int) round( $avg ) ); ?><small><?php echo esc_html( sprintf( _n( 'from %s review', 'from %s reviews', count( $items ) ), number_format_i18n( count( $items ) ) ) ); ?></small></div>
			</div>
		</div>
		<div class="tahm-testi" id="<?php echo esc_attr( $uid ); ?>">
			<div class="tahm-testi-feature">
				<span class="tahm-quote-mark"><?php echo $quote; ?></span>
				<div class="tahm-slides" aria-live="polite">
					<?php foreach ( $items as $i => $t ) : ?>
						<figure class="tahm-slide" style="margin:0"<?php echo $i ? ' hidden' : ''; ?>>
							<?php echo ta_home_stars( $t['rating'] ); ?>
							<blockquote><?php echo esc_html( $t['text'] ); ?></blockquote>
							<figcaption class="tahm-person">
								<?php echo ta_home_avatar( $t ); ?>
								<span><strong><?php echo esc_html( $t['name'] ); ?></strong><?php if ( $t['place'] ) : ?><small><?php echo esc_html( $t['place'] ); ?></small><?php endif; ?></span>
								<?php if ( $t['car'] ) : ?><span class="tahm-bought"><em>Purchased</em><b><?php echo esc_html( $t['car'] ); ?></b></span><?php endif; ?>
							</figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
				<?php if ( count( $items ) > 1 ) : ?>
					<div class="tahm-testi-nav">
						<button type="button" class="tahm-arrow is-prev" aria-label="Previous review"><?php echo ta_home_icon( 'arrow' ); ?></button>
						<div class="tahm-dots">
							<?php foreach ( $items as $i => $t ) : ?>
								<button type="button" class="tahm-dot<?php echo $i ? '' : ' is-active'; ?>" aria-label="<?php echo esc_attr( 'Show review ' . ( $i + 1 ) ); ?>"></button>
							<?php endforeach; ?>
						</div>
						<button type="button" class="tahm-arrow is-next" aria-label="Next review"><?php echo ta_home_icon( 'arrow' ); ?></button>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( count( $items ) > 1 ) : ?>
				<div class="tahm-testi-side"><div class="tahm-testi-list">
					<?php foreach ( $items as $i => $t ) : ?>
						<button type="button" class="tahm-review<?php echo $i ? '' : ' is-active'; ?>">
							<span class="tahm-review-top">
								<?php echo ta_home_avatar( $t ); ?>
								<span><strong><?php echo esc_html( $t['name'] ); ?></strong><small><?php echo esc_html( $t['place'] ); ?></small></span>
								<?php echo ta_home_stars( $t['rating'] ); ?>
							</span>
							<span class="tahm-review-text"><?php echo esc_html( $t['text'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div></div>
			<?php endif; ?>
		</div>
	</div></section>
	<?php
	return ta_home_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- [ta_home] */

function ta_home_sc_all( $atts = array() ) {
	$a = shortcode_atts( array( 'cta' => 'no', 'testimonials' => 'yes' ), $atts, 'ta_home' );
	return ta_home_sc_hero() . ta_home_sc_makes() . ta_home_sc_bodies() . ta_home_sc_recent()
		. ( 'no' !== $a['testimonials'] ? ta_home_sc_testimonials() : '' )
		. ( 'yes' === $a['cta'] ? ta_home_sc_cta() : '' );
}
