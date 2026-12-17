<?php
/**
 * TransAsia Autos: HEADER snippet  ->  shortcode [ta_header]
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Use: put a Shortcode widget with [ta_header] in your Elementor header template.
 * Options: [ta_header menu="Main Menu" sticky="yes" topbar="yes" search="yes" cta="Browse Stock"]
 * In PHP:  echo do_shortcode( '[ta_header]' );
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * 'menu' is the NAME of the menu in Appearance > Menus (slug or ID also work).
 * If that menu does not exist yet, the default page list below is used.
 * ===================================================================== */
function ta_header_config() {
	return array(
		'menu'        => 'Main Menu',
		'logo'        => wp_get_upload_dir()['baseurl'] . '/2026/12/small-logo.png', // logo without background (Media Library, follows the site address)
		'logo_height'        => 80, // px, desktop logo height
		'logo_height_mobile' => 56, // px, tablet/mobile logo height

		// Top contact bar. Leave '' to hide a line.
		'phone'       => '+6592357667',
		'email'       => 'support@transasiaautos.com',
		'stock_count' => true, // show "X cars in stock" (live count from the Goo-net Importer vehicles)
		'stock_label' => 'cars in stock',

		// Button on the right. 'cta_url' '' = Stocks page.
		'cta_text'    => 'Browse Stock',
		'cta_url'     => '',

		'sticky'      => true,  // header sticks to the top on scroll
		'topbar'      => true,  // slim contact bar above the header

		// Car search in the header (search icon opens a search bar under the header).
		'search'             => true,
		'search_placeholder' => 'Search by make, model or keyword',
		'search_url'         => '', // '' = the vehicle stock list (/cars/), which understands the search
		'search_makes'       => 6,  // quick links to the top makes under the search box (0 = none)
		'disable_tgi' => true,  // switch off the Goo-net Importer's own built-in header/footer

		// Used only when the menu above is not found: page slug => label.
		// Special slugs: 'home' = front page, 'cars' = stock list (vehicle archive), 'blogs' = Blogs page or Posts page.
		// Each slug also tries common alternatives (see tah_slug_alts()), e.g. contact = contact or contact-us.
		'fallback'    => array(
			'home'         => 'Home',
			'about-us'     => 'About Us',
			'cars'            => 'Stocks',
			'banking-details' => 'Bank Details',
			'faqs'            => 'FAQs',
			'blogs'           => 'Blogs',
			'contact'         => 'Contact Us',
		),
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_header', 'ta_header_shortcode' );

// Keep only one header: turn off the Goo-net Importer's built-in header/footer.
add_filter( 'option_tgi_settings', 'tah_off_tgi_layout' );
add_filter( 'default_option_tgi_settings', 'tah_off_tgi_layout' );
function tah_off_tgi_layout( $value ) {
	$c = ta_header_config();
	if ( empty( $c['disable_tgi'] ) ) {
		return $value;
	}
	$value                  = is_array( $value ) ? $value : array();
	$value['header_footer'] = 0;
	return $value;
}

function tah_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

/** The site's real page slugs first, then older names we used before. */
function tah_slug_alts( $slug ) {
	$alts = array(
		'cars'            => array( 'cars', 'stocks', 'stock' ),
		'stocks'          => array( 'cars', 'stocks', 'stock' ),
		'banking-details' => array( 'banking-details', 'bank-details' ),
		'bank-details'    => array( 'banking-details', 'bank-details' ),
		'contact'         => array( 'contact', 'contact-us' ),
		'contact-us'      => array( 'contact', 'contact-us' ),
		'about-us'        => array( 'about-us', 'about' ),
		'faqs'            => array( 'faqs', 'faq' ),
		'blogs'           => array( 'blogs', 'blog' ),
	);
	return isset( $alts[ $slug ] ) ? $alts[ $slug ] : array( $slug );
}

function tah_resolve( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$alts = tah_slug_alts( $slug );
	$u    = '';
	if ( in_array( $slug, array( 'cars', 'stocks' ), true ) && post_type_exists( 'vehicle' ) ) {
		$u = get_post_type_archive_link( 'vehicle' ); // the importer's stock list (/cars/)
	}
	foreach ( $alts as $s ) {
		if ( ! $u ) {
			$u = tah_page_url( $s );
		}
	}
	if ( ! $u && 'stocks' === $slug && post_type_exists( 'vehicle' ) ) {
		$u = get_post_type_archive_link( 'vehicle' );
	}
	if ( ! $u && 'blogs' === $slug && get_option( 'page_for_posts' ) ) {
		$u = get_permalink( (int) get_option( 'page_for_posts' ) );
	}
	return $u ? $u : home_url( '/' . $alts[0] . '/' );
}

function tah_same_url( $a, $b ) {
	$n = function ( $u ) {
		$p = wp_parse_url( $u );
		return untrailingslashit( strtolower( ( $p['host'] ?? '' ) . ( $p['path'] ?? '' ) ) );
	};
	return $n( $a ) === $n( $b );
}

/** Menu by name; falls back to the page list in the settings. */
function tah_menu( $name, $fallback ) {
	$menu = $name ? wp_get_nav_menu_object( $name ) : false;
	if ( $menu && ! is_wp_error( $menu ) && $menu->count > 0 ) {
		$html = wp_nav_menu(
			array(
				'menu'        => $menu,
				'container'   => false,
				'menu_class'  => 'tahf-menu',
				'menu_id'     => '',
				'depth'       => 2,
				'echo'        => false,
				'fallback_cb' => false,
				'items_wrap'  => '<ul class="%2$s">%3$s</ul>',
			)
		);
		if ( $html ) {
			return $html;
		}
	}
	$current = set_url_scheme( home_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ) ); // phpcs:ignore
	$out     = '<ul class="tahf-menu">';
	foreach ( (array) $fallback as $slug => $label ) {
		$url  = tah_resolve( $slug );
		$on   = tah_same_url( $url, $current );
		$out .= '<li class="menu-item' . ( $on ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( $url ) . '"' . ( $on ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
	}
	return $out . '</ul>';
}

function tah_icon( $name ) {
	$p = array(
		'phone'  => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/>',
		'mail'   => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/>',
		'pin'    => '<path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>',
		'search' => '<path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>',
		'car'    => '<path d="M18.9 6c-.2-.6-.8-1-1.4-1h-11c-.7 0-1.2.4-1.4 1L3 12v8a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1h12v1a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-8zM6.5 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm11 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM5 11l1.5-4.5h11L19 11z"/>',
	);
	return '<svg class="tahf-ico" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

/** Number of published vehicles (Goo-net Importer), cached 10 minutes. Returns 0 if unavailable. */
function tah_stock_count() {
	if ( ! post_type_exists( 'vehicle' ) ) {
		return 0;
	}
	$n = get_transient( 'tah_stock_count' );
	if ( false === $n ) {
		$counts = wp_count_posts( 'vehicle' );
		$n      = isset( $counts->publish ) ? (int) $counts->publish : 0;
		set_transient( 'tah_stock_count', $n, 10 * MINUTE_IN_SECONDS );
	}
	return (int) $n;
}

/** Where the header search goes: the vehicle stock list unless set in the settings. */
function tah_search_url() {
	$c = ta_header_config();
	if ( ! empty( $c['search_url'] ) ) {
		return $c['search_url'];
	}
	$u = post_type_exists( 'vehicle' ) ? get_post_type_archive_link( 'vehicle' ) : '';
	return $u ? $u : home_url( '/cars/' );
}

/** Top makes by cars in stock (slug, name, count), for quick links under the search box. */
function tah_top_makes( $n ) {
	if ( $n < 1 ) {
		return array();
	}
	if ( function_exists( 'ta_home_data' ) ) { // homepage snippet active: reuse its cached data
		$d = ta_home_data();
		return array_slice( $d['makes'], 0, $n );
	}
	if ( ! taxonomy_exists( 'vehicle_make' ) ) {
		return array();
	}
	$terms = get_terms( array( 'taxonomy' => 'vehicle_make', 'parent' => 0, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => $n ) );
	$out   = array();
	foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) {
		$out[] = array( 'slug' => $t->slug, 'name' => $t->name, 'count' => (int) $t->count );
	}
	return $out;
}

function ta_header_shortcode( $atts ) {
	$c = ta_header_config();
	$a = shortcode_atts(
		array(
			'menu'   => $c['menu'],
			'logo'   => $c['logo'],
			'sticky' => $c['sticky'] ? 'yes' : 'no',
			'topbar' => $c['topbar'] ? 'yes' : 'no',
			'search' => ! empty( $c['search'] ) ? 'yes' : 'no',
			'cta'    => $c['cta_text'],
		),
		$atts,
		'ta_header'
	);
	$yes  = function ( $v ) {
		return ! in_array( strtolower( (string) $v ), array( '', '0', 'no', 'false', 'off' ), true );
	};
	$id   = 'tahf-nav-' . wp_unique_id();
	$name = get_bloginfo( 'name' );
	$cta  = $c['cta_url'] ? $c['cta_url'] : tah_resolve( 'stocks' );
	$tel  = $c['phone'] ? 'tel:' . preg_replace( '/[^\d+]/', '', $c['phone'] ) : '';
	$logo = '<a class="tahf-logo" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $name ) . '">'
		. ( $a['logo'] ? '<img src="' . esc_url( $a['logo'] ) . '" alt="' . esc_attr( $name ) . '">' : '<span class="tahf-logo-text">TransAsia <b>Autos</b></span>' )
		. '</a>';

	static $assets_done = false;
	ob_start();
	if ( ! $assets_done ) {
		$assets_done = true;
		?>
<style id="ta-header-css">
/* TransAsia Header & Footer. Colours match the Goo-net Importer (TransAsia navy + red). */
.tahf {
	--tahf-navy: #1b2a6b;
	--tahf-navy-dark: #111c4e;
	--tahf-navy-deep: #0d1638;
	--tahf-red: #e3122b;
	--tahf-red-dark: #b80e22;
	--tahf-text: #1f2430;
	--tahf-muted: #6b7280;
	--tahf-line: #e5e7eb;
	--tahf-bg: #f5f6f8;
	--tahf-header-h: 92px;
	font-size: 15px;
	line-height: 1.5;
	color: var(--tahf-text);
	text-align: left;
}
.tahf *, .tahf *::before, .tahf *::after { box-sizing: border-box; }
.tahf a { text-decoration: none; color: inherit; box-shadow: none; }
.tahf ul { list-style: none; margin: 0; padding: 0; }
.tahf li { margin: 0; padding: 0; }
.tahf p { margin: 0; }
.tahf img { max-width: 100%; height: auto; display: block; border: 0; }
.tahf button { font: inherit; background: none; border: 0; padding: 0; margin: 0; color: inherit; cursor: pointer; box-shadow: none; border-radius: 0; min-height: 0; text-transform: none; letter-spacing: normal; }
.tahf button:hover, .tahf button:focus { background: none; color: inherit; }
.tahf-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.tahf-ico { width: 16px; height: 16px; flex: 0 0 auto; }

/* Buttons */
.tahf .tahf-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; line-height: 1.2; white-space: nowrap; transition: background .15s, color .15s, border-color .15s, transform .15s; }
.tahf .tahf-btn:hover { transform: translateY(-1px); }
.tahf .tahf-btn-red { background: var(--tahf-red); color: #fff; }
.tahf .tahf-btn-red:hover { background: var(--tahf-red-dark); color: #fff; }

/* ---------------- Header ---------------- */
.tahf-header-wrap { position: relative; z-index: 999; }
.tahf-topbar { background: var(--tahf-navy-deep); color: rgba(255,255,255,.78); font-size: 13px; }
.tahf-topbar .tahf-wrap { display: flex; justify-content: space-between; align-items: center; gap: 16px; min-height: 40px; }
.tahf-topbar-info { display: flex; flex-wrap: wrap; gap: 6px 22px; }
.tahf-topbar-info > * { display: inline-flex; align-items: center; gap: 7px; }
.tahf-topbar-info .tahf-ico { color: var(--tahf-red); width: 14px; height: 14px; }
.tahf-topbar a:hover { color: #fff; }

.tahf-stock { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,.08); border-radius: 999px; padding: 4px 12px; color: #fff; white-space: nowrap; }
.tahf-stock b { color: #fff; font-weight: 700; }
.tahf-stock:hover { background: var(--tahf-red); }
.tahf-dot { width: 8px; height: 8px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 0 3px rgba(34,197,94,.25); }

.tahf-header { background: #fff; border-bottom: 1px solid var(--tahf-line); transition: box-shadow .2s; }
.tahf-header-inner { display: flex; align-items: center; gap: 28px; min-height: var(--tahf-header-h); padding-top: 6px; padding-bottom: 6px; }
.tahf-logo { display: inline-flex; align-items: center; flex: 0 0 auto; }
.tahf .tahf-logo img { width: auto; height: var(--tahf-logo-h, 80px); max-height: none; max-width: none; }
.tahf-logo-text { font-size: 22px; font-weight: 800; color: var(--tahf-navy-deep); letter-spacing: -.01em; }
.tahf-logo-text b { color: var(--tahf-red); }

.tahf-nav { flex: 1 1 auto; display: flex; justify-content: center; }
.tahf-drawer-head, .tahf-drawer-foot { display: none; }
.tahf-menu { display: flex; align-items: center; gap: 2px; }
.tahf-menu > li { position: relative; }
.tahf-menu a { display: flex; align-items: center; gap: 6px; padding: 10px 13px; font-weight: 600; font-size: 15px; color: var(--tahf-navy-deep); border-radius: 8px; transition: color .15s, background .15s; }
.tahf-menu > li > a { position: relative; }
.tahf-menu > li > a::after { content: ""; position: absolute; left: 13px; right: 13px; bottom: 4px; height: 2px; background: var(--tahf-red); border-radius: 2px; transform: scaleX(0); transition: transform .2s; }
.tahf-menu > li > a:hover, .tahf-menu > li:focus-within > a { color: var(--tahf-red); }
.tahf-menu > li > a:hover::after,
.tahf-menu > .current-menu-item > a::after,
.tahf-menu > .current-menu-ancestor > a::after,
.tahf-menu > .current_page_item > a::after { transform: scaleX(1); }
.tahf-menu > .current-menu-item > a,
.tahf-menu > .current-menu-ancestor > a,
.tahf-menu > .current_page_item > a { color: var(--tahf-red); }

/* Dropdowns (2nd level) */
.tahf-menu .menu-item-has-children > a::before { content: ""; order: 2; width: 6px; height: 6px; border-right: 2px solid currentColor; border-bottom: 2px solid currentColor; transform: rotate(45deg) translateY(-2px); opacity: .6; }
.tahf .tahf-menu .sub-menu { position: absolute; top: 100%; left: 0; min-width: 220px; background: #fff; border: 1px solid var(--tahf-line); border-radius: 12px; box-shadow: 0 14px 34px rgba(13,22,56,.14); padding: 8px; opacity: 0; visibility: hidden; transform: translateY(8px); transition: opacity .18s, transform .18s, visibility .18s; z-index: 5; }
.tahf-menu li:hover > .sub-menu, .tahf-menu li:focus-within > .sub-menu { opacity: 1; visibility: visible; transform: none; }
.tahf-menu .sub-menu a { font-weight: 500; font-size: 14px; padding: 9px 12px; }
.tahf-menu .sub-menu a:hover, .tahf-menu .sub-menu .current-menu-item > a { background: var(--tahf-bg); color: var(--tahf-red); }
.tahf-sub-toggle { display: none; }

.tahf-actions { display: flex; align-items: center; gap: 12px; flex: 0 0 auto; }
.tahf-burger { display: none; width: 44px; height: 44px; border-radius: 10px; background: var(--tahf-bg) !important; flex-direction: column; align-items: center; justify-content: center; gap: 5px; }
.tahf-burger span { display: block; width: 20px; height: 2px; border-radius: 2px; background: var(--tahf-navy-deep); transition: transform .2s, opacity .2s; }
.tahf-close { position: relative; width: 40px; height: 40px; border-radius: 10px; background: var(--tahf-bg) !important; }
.tahf-close span { position: absolute; left: 11px; top: 19px; width: 18px; height: 2px; background: var(--tahf-navy-deep); border-radius: 2px; transform: rotate(45deg); }
.tahf-close span + span { transform: rotate(-45deg); }

/* Sticky (class added by JS so it works inside Elementor containers too) */
.tahf-sticky.is-stuck .tahf-header { position: fixed; top: var(--wp-admin--admin-bar--height, 0px); left: 0; right: 0; z-index: 999; box-shadow: 0 6px 24px rgba(13,22,56,.10); animation: tahf-drop .25s ease; }
@keyframes tahf-drop { from { transform: translateY(-100%); } to { transform: none; } }

.tahf-overlay { position: fixed; inset: 0; background: rgba(13,22,56,.55); z-index: 998; opacity: 0; transition: opacity .25s; }
.tahf-overlay.is-visible { opacity: 1; }

/* Header search */
.tahf-header { position: relative; }
.tahf-search-toggle { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 10px; background: var(--tahf-bg) !important; color: var(--tahf-navy-deep) !important; transition: background .15s, color .15s; }
.tahf-search-toggle .tahf-ico { width: 20px; height: 20px; }
.tahf-search-toggle:hover, .tahf-search-toggle[aria-expanded="true"] { background: var(--tahf-navy) !important; color: #fff !important; }
.tahf-search-panel { position: absolute; left: 0; right: 0; top: 100%; background: #fff; border-top: 1px solid var(--tahf-line); box-shadow: 0 18px 34px rgba(13,22,56,.14); padding: 18px 0 20px; z-index: 6; }
.tahf-search-panel[hidden] { display: none; }
.tahf-search-form { display: flex; gap: 10px; max-width: 760px; margin: 0 auto; }
.tahf .tahf-search-form input { flex: 1 1 auto; min-width: 0; height: 50px; border: 2px solid var(--tahf-line); border-radius: 12px; padding: 0 16px; font: inherit; font-size: 16px; color: var(--tahf-text); background: #fff; box-shadow: none; outline: none; margin: 0; }
.tahf .tahf-search-form input:focus { border-color: var(--tahf-navy); }
.tahf .tahf-search-form .tahf-btn { height: 50px; padding: 0 22px; }
.tahf-search-makes { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 8px; max-width: 760px; margin: 12px auto 0; font-size: 13px; color: var(--tahf-muted); }
.tahf-search-makes a { background: var(--tahf-bg); border-radius: 999px; padding: 5px 12px; font-weight: 600; color: var(--tahf-navy-deep); transition: background .15s, color .15s; }
.tahf-search-makes a:hover { background: var(--tahf-navy); color: #fff; }
.tahf-search-makes a em { font-style: normal; opacity: .6; margin-left: 4px; font-weight: 500; }

/* Mobile / tablet: off-canvas drawer */
@media (max-width: 1100px) {
	.tahf { --tahf-header-h: 72px; }
	.tahf-burger { display: inline-flex; }
	.tahf .tahf-logo img { height: var(--tahf-logo-h-m, 56px); }
	.tahf-header-inner { gap: 12px; justify-content: space-between; }
	.tahf-nav { position: fixed; top: 0; right: 0; bottom: 0; width: min(340px, 88vw); background: #fff; z-index: 1001; flex-direction: column; justify-content: flex-start; overflow-y: auto; transform: translateX(100%); visibility: hidden; transition: transform .3s ease, visibility .3s; box-shadow: -12px 0 40px rgba(13,22,56,.2); }
	.tahf-nav.is-open { transform: none; visibility: visible; }
	.admin-bar .tahf-nav { top: var(--wp-admin--admin-bar--height, 0px); }
	.tahf-drawer-head { display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; border-bottom: 1px solid var(--tahf-line); }
	.tahf .tahf-drawer-head .tahf-logo img { height: 48px; }
	.tahf .tahf-menu { flex-direction: column; align-items: stretch; gap: 0; padding: 10px 12px; }
	.tahf-menu > li { border-bottom: 1px solid var(--tahf-line); }
	.tahf-menu > li:last-child { border-bottom: 0; }
	.tahf-menu a { padding: 14px 12px; font-size: 16px; }
	.tahf-menu > li > a::after { display: none; }
	.tahf-menu > .current-menu-item > a, .tahf-menu > .current_page_item > a { background: var(--tahf-bg); }
	.tahf-menu .menu-item-has-children > a { padding-right: 52px; }
	.tahf-menu .menu-item-has-children > a::before { display: none; }
	.tahf-sub-toggle { display: flex; position: absolute; right: 4px; top: 6px; width: 40px; height: 40px; align-items: center; justify-content: center; border-radius: 8px; }
	.tahf-sub-toggle::before { content: ""; width: 8px; height: 8px; border-right: 2px solid var(--tahf-navy-deep); border-bottom: 2px solid var(--tahf-navy-deep); transform: rotate(45deg) translateY(-2px); transition: transform .2s; }
	.tahf-sub-toggle[aria-expanded="true"]::before { transform: rotate(-135deg) translateY(-2px); }
	.tahf .tahf-menu .sub-menu { position: static; opacity: 1; visibility: visible; transform: none; box-shadow: none; border: 0; border-radius: 0; padding: 0 0 8px 12px; display: none; min-width: 0; }
	.tahf-menu .sub-menu.is-open { display: block; }
	.tahf-drawer-foot { display: flex; flex-direction: column; gap: 12px; padding: 18px 20px 28px; margin-top: auto; background: var(--tahf-bg); }
	.tahf-drawer-foot .tahf-btn { width: 100%; padding: 14px 20px; }
	.tahf-drawer-contact { display: flex; align-items: center; gap: 10px; color: var(--tahf-navy-deep); font-weight: 600; font-size: 14px; }
	.tahf-drawer-contact .tahf-ico { color: var(--tahf-red); }
}
@media (max-width: 640px) {
	.tahf-wrap { padding: 0 16px; }
	.tahf-hide-sm { display: none !important; }
	.tahf-topbar .tahf-wrap { flex-wrap: wrap; padding-top: 6px; padding-bottom: 6px; gap: 6px 16px; }
	.tahf-topbar-info { gap: 4px 16px; font-size: 12px; }
	.tahf-topbar .tahf-wrap { justify-content: center; min-height: 34px; }
	.tahf-cta { display: none !important; }
	.tahf-actions { gap: 8px; }
	.tahf .tahf-search-form .tahf-btn { padding: 0 16px; }
	.tahf .tahf-search-form .tahf-btn span { display: none; }
}
body.tahf-no-scroll { overflow: hidden; }
body.tahf-no-scroll { overflow: hidden; }
@media (prefers-reduced-motion: reduce) {
	.tahf *, .tahf *::before, .tahf *::after { transition: none !important; animation: none !important; }
}
</style>
		<?php
	}
	?>
	<div class="tahf tahf-header-wrap<?php echo $yes( $a['sticky'] ) ? ' tahf-sticky' : ''; ?>" style="--tahf-logo-h:<?php echo (int) $c['logo_height']; ?>px;--tahf-logo-h-m:<?php echo (int) $c['logo_height_mobile']; ?>px">
		<?php if ( $yes( $a['topbar'] ) ) : ?>
		<div class="tahf-topbar"><div class="tahf-wrap">
			<div class="tahf-topbar-info">
				<?php if ( $c['phone'] ) : ?>
					<a href="<?php echo esc_url( $tel ); ?>"><?php echo tah_icon( 'phone' ); ?><span><?php echo esc_html( $c['phone'] ); ?></span></a>
				<?php endif; ?>
				<?php if ( $c['email'] ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . $c['email'] ); ?>"><?php echo tah_icon( 'mail' ); ?><span><?php echo esc_html( $c['email'] ); ?></span></a>
				<?php endif; ?>
			</div>
			<?php $stock = $c['stock_count'] ? tah_stock_count() : 0; ?>
			<?php if ( $stock > 0 ) : ?>
				<a class="tahf-stock" href="<?php echo esc_url( $cta ); ?>"><span class="tahf-dot"></span><b><?php echo esc_html( number_format_i18n( $stock ) ); ?></b> <?php echo esc_html( $c['stock_label'] ); ?></a>
			<?php endif; ?>
		</div></div>
		<?php endif; ?>

		<header class="tahf-header"><div class="tahf-wrap tahf-header-inner">
			<?php echo $logo; ?>
			<nav class="tahf-nav" id="<?php echo esc_attr( $id ); ?>" aria-label="Main menu">
				<div class="tahf-drawer-head">
					<?php echo $logo; ?>
					<button type="button" class="tahf-close" aria-label="Close menu"><span></span><span></span></button>
				</div>
				<?php echo tah_menu( $a['menu'], $c['fallback'] ); ?>
				<div class="tahf-drawer-foot">
					<?php if ( $a['cta'] ) : ?>
						<a class="tahf-btn tahf-btn-red" href="<?php echo esc_url( $cta ); ?>"><?php echo tah_icon( 'car' ); ?><?php echo esc_html( $a['cta'] ); ?></a>
					<?php endif; ?>
					<?php if ( $c['phone'] ) : ?>
						<a class="tahf-drawer-contact" href="<?php echo esc_url( $tel ); ?>"><?php echo tah_icon( 'phone' ); ?><?php echo esc_html( $c['phone'] ); ?></a>
					<?php endif; ?>
					<?php if ( $c['email'] ) : ?>
						<a class="tahf-drawer-contact" href="<?php echo esc_url( 'mailto:' . $c['email'] ); ?>"><?php echo tah_icon( 'mail' ); ?><?php echo esc_html( $c['email'] ); ?></a>
					<?php endif; ?>
				</div>
			</nav>
			<div class="tahf-actions">
				<?php if ( $yes( $a['search'] ) ) : ?>
					<button type="button" class="tahf-search-toggle" aria-controls="<?php echo esc_attr( $id ); ?>-search" aria-expanded="false" aria-label="Search cars"><?php echo tah_icon( 'search' ); ?></button>
				<?php endif; ?>
				<?php if ( $a['cta'] ) : ?>
					<a class="tahf-btn tahf-btn-red tahf-cta" href="<?php echo esc_url( $cta ); ?>"><?php echo tah_icon( 'car' ); ?><?php echo esc_html( $a['cta'] ); ?></a>
				<?php endif; ?>
				<button type="button" class="tahf-burger" aria-controls="<?php echo esc_attr( $id ); ?>" aria-expanded="false" aria-label="Open menu"><span></span><span></span><span></span></button>
			</div>
		</div>
		<?php if ( $yes( $a['search'] ) ) : ?>
			<div class="tahf-search-panel" id="<?php echo esc_attr( $id ); ?>-search" hidden>
				<div class="tahf-wrap">
					<form class="tahf-search-form" role="search" method="get" action="<?php echo esc_url( tah_search_url() ); ?>">
						<input type="search" name="q" placeholder="<?php echo esc_attr( $c['search_placeholder'] ); ?>" aria-label="<?php echo esc_attr( $c['search_placeholder'] ); ?>" value="<?php echo isset( $_GET['q'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : ''; // phpcs:ignore ?>">
						<button type="submit" class="tahf-btn tahf-btn-red"><?php echo tah_icon( 'search' ); ?><span>Search</span></button>
					</form>
					<?php $tops = tah_top_makes( (int) ( $c['search_makes'] ?? 0 ) ); ?>
					<?php if ( $tops ) : ?>
						<div class="tahf-search-makes"><span>Popular makes:</span>
							<?php foreach ( $tops as $m ) : ?>
								<a href="<?php echo esc_url( add_query_arg( 'make', $m['slug'], tah_search_url() ) ); ?>"><?php echo esc_html( $m['name'] ); ?><em><?php echo (int) $m['count']; ?></em></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
		</header>
		<div class="tahf-overlay" hidden></div>
	</div>
<script>
/* TransAsia Header & Footer: mobile drawer, sub-menus, sticky header. */
(function () {
	'use strict';

	function init(wrap) {
		if (wrap.dataset.tahfReady) { return; }
		wrap.dataset.tahfReady = '1';

		var burger = wrap.querySelector('.tahf-burger');
		var nav = wrap.querySelector('.tahf-nav');
		var overlay = wrap.querySelector('.tahf-overlay');
		var close = wrap.querySelector('.tahf-close');
		var header = wrap.querySelector('.tahf-header');

		function setOpen(open) {
			if (!nav) { return; }
			nav.classList.toggle('is-open', open);
			if (burger) { burger.setAttribute('aria-expanded', open ? 'true' : 'false'); }
			document.body.classList.toggle('tahf-no-scroll', open);
			if (overlay) {
				if (open) {
					overlay.hidden = false;
					requestAnimationFrame(function () { overlay.classList.add('is-visible'); });
				} else {
					overlay.classList.remove('is-visible');
					setTimeout(function () { if (!nav.classList.contains('is-open')) { overlay.hidden = true; } }, 250);
				}
			}
			if (open && close) { close.focus(); }
			if (!open && burger && nav.contains(document.activeElement)) { burger.focus(); }
		}

		if (burger) { burger.addEventListener('click', function () { setOpen(!nav.classList.contains('is-open')); }); }
		if (close) { close.addEventListener('click', function () { setOpen(false); }); }
		if (overlay) { overlay.addEventListener('click', function () { setOpen(false); }); }
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav && nav.classList.contains('is-open')) { setOpen(false); }
		});
		window.addEventListener('resize', function () {
			if (window.innerWidth > 1100 && nav && nav.classList.contains('is-open')) { setOpen(false); }
		});

		// Header search panel.
		var sBtn = wrap.querySelector('.tahf-search-toggle');
		var sPanel = wrap.querySelector('.tahf-search-panel');
		if (sBtn && sPanel) {
			var setSearch = function (open) {
				sPanel.hidden = !open;
				sBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
				if (open) { var i = sPanel.querySelector('input'); if (i) { i.focus(); } }
			};
			sBtn.addEventListener('click', function () { setSearch(sPanel.hidden); });
			document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !sPanel.hidden) { setSearch(false); sBtn.focus(); } });
			document.addEventListener('click', function (e) { if (!sPanel.hidden && !sPanel.contains(e.target) && !sBtn.contains(e.target)) { setSearch(false); } });
		}

		// Sub-menu toggles for the mobile drawer.
		if (nav) {
			nav.querySelectorAll('.menu-item-has-children').forEach(function (li) {
				var sub = li.querySelector(':scope > .sub-menu');
				var link = li.querySelector(':scope > a');
				if (!sub || !link) { return; }
				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'tahf-sub-toggle';
				btn.setAttribute('aria-expanded', 'false');
				btn.setAttribute('aria-label', 'Show submenu for ' + link.textContent.trim());
				btn.addEventListener('click', function () {
					var open = !sub.classList.contains('is-open');
					sub.classList.toggle('is-open', open);
					btn.setAttribute('aria-expanded', open ? 'true' : 'false');
				});
				link.insertAdjacentElement('afterend', btn);
			});
			nav.querySelectorAll('a[href]').forEach(function (a) {
				a.addEventListener('click', function () { if (nav.classList.contains('is-open')) { setOpen(false); } });
			});
		}

		// Sticky header (JS so it also works inside Elementor sections).
		if (wrap.classList.contains('tahf-sticky') && header) {
			var topbar = wrap.querySelector('.tahf-topbar');
			var ticking = false;
			var update = function () {
				ticking = false;
				var stuck = wrap.classList.contains('is-stuck');
				var rect = wrap.getBoundingClientRect();
				var limit = topbar ? topbar.offsetHeight : 0;
				var shouldStick = rect.top + limit < -header.offsetHeight * 0.5 || (stuck && rect.top + limit < 0);
				if (shouldStick && !stuck) {
					wrap.style.minHeight = wrap.offsetHeight + 'px';
					wrap.classList.add('is-stuck');
				} else if (!shouldStick && stuck) {
					wrap.classList.remove('is-stuck');
					wrap.style.minHeight = '';
				}
			};
			window.addEventListener('scroll', function () {
				if (!ticking) { ticking = true; requestAnimationFrame(update); }
			}, { passive: true });
			update();
		}
	}

	function boot() { document.querySelectorAll('.tahf-header-wrap').forEach(init); }
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', boot); } else { boot(); }
	// Elementor editor preview renders widgets after load.
	window.addEventListener('elementor/frontend/init', function () {
		if (window.elementorFrontend && window.elementorFrontend.hooks) {
			window.elementorFrontend.hooks.addAction('frontend/element_ready/shortcode.default', boot);
		}
	});
})();
</script>
	<?php
	// Strip whitespace between tags so editors that auto-add <p>/<br> cannot break the markup.
	return trim( preg_replace( '/>\s+</', '><', ob_get_clean() ) );
}
