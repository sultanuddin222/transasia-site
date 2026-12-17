<?php
/**
 * TransAsia Autos: BLOG snippet  ->  [ta_blog_archive] and [ta_blog_single] shortcodes
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Shortcodes (each in an Elementor "Shortcode" widget, Full Width section, 0 padding):
 *   [ta_blog_archive]   Elementor Theme Builder > Archive template (blog page, categories, tags, search, authors).
 *                       Uses the page's own (main) query, so WordPress handles paging and filtering.
 *                       Also works on a normal page: then it runs its own query (?bcat=, ?bq=, ?pg=).
 *                       Options: [ta_blog_archive per_page="9" category="slug" hero="0" featured="0"]
 *   [ta_blog_single]    Elementor Theme Builder > Single Post template. Shows the current post:
 *                       hero, meta, featured image, styled content, table of contents, share, related posts.
 *   [ta_blog_latest]    Optional: latest articles row, e.g. on the homepage. [ta_blog_latest count="3"]
 *
 * Everything comes from normal WordPress Posts (title, content, excerpt, categories, tags,
 * featured image). Nothing is hard-coded. All texts are in ta_blog_config() below.
 * Works on its own: it does not need any of the other TransAsia snippets.
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * ===================================================================== */
function ta_blog_config() {
	return array(
		// Archive hero
		'hero_eyebrow'    => 'Guides & insights',
		'hero_title'      => 'The Trans Asia <span>Blog</span>',
		'hero_text'       => 'Practical guides on buying, shipping and importing Japanese used cars to the Caribbean, Guyana and Africa.',
		'crumb'           => 'Blog',
		'search_ph'       => 'Search articles...',

		// Archive list
		'per_page'        => 9,      // only used on a normal page; in an Archive template WordPress uses Settings > Reading
		'featured'        => true,   // show the newest post as a large card on page 1 of the main blog list
		'all_label'       => 'All articles',
		'read_more'       => 'Read article',
		'empty_title'     => 'No articles yet',
		'empty_text'      => 'New guides are on the way. In the meantime, browse our stock or ask us anything.',
		'no_results'      => 'No articles match your search.',
		'no_results_text' => 'Try a different word, or browse all articles.',
		'excerpt_words'   => 22,
		'words_per_min'   => 200,

		// Single post
		'show_author'     => false,  // true = show the author name in the post meta
		'toc'             => true,   // "In this article" list built from the post's H2/H3 headings
		'toc_title'       => 'In this article',
		'share'           => true,   // share row: WhatsApp, email, copy link. false = hide
		'related_title'   => 'Related <span>articles</span>',
		'related_count'   => 3,

		// Call to action (sidebar card + bottom band on single posts)
		'cta_title'       => 'Looking for your next <span>car</span>?',
		'cta_text'        => 'Browse quality Japanese used vehicles ready for export, or tell us what you need and where it should go.',
		'cta_btn'         => 'Browse stock',
		'cta_btn2'        => 'Contact us',
		'bottom_cta'      => false,  // true = also show a CTA band under related posts (off: the footer already has one)
		'whatsapp'        => '6592357667', // digits only, '' = no WhatsApp button

		// Links ('' = automatic)
		'blog_url'        => '', // '' = Settings > Reading "Posts page", else /blogs/
		'stock_url'       => '', // '' = vehicle archive /stock/
		'contact_url'     => '', // '' = /contact-us/

		// Image used when a post has no featured image ('' = built-in navy placeholder)
		'fallback_image'  => '',

		// Without Elementor Pro (no Theme Builder)? Set these to true and the snippet shows
		// single posts / blog lists itself, between your normal header and footer.
		'takeover_single'  => false,
		'takeover_archive' => false,
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_blog_archive', 'ta_blog_archive_sc' );
add_shortcode( 'ta_blog_single', 'ta_blog_single_sc' );
add_shortcode( 'ta_blog_latest', 'ta_blog_latest_sc' );

/** Allows only <span>, <b>, <br> (for the red accent words). */
function ta_blog_t( $s ) {
	return wp_kses( $s, array( 'span' => array(), 'b' => array(), 'br' => array() ) );
}

function ta_blog_icon( $name ) {
	$p = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'cal'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'refresh'  => '<path d="M21 12a9 9 0 1 1-2.6-6.4L21 8"/><path d="M21 3v5h-5"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'left'     => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'car'      => '<path d="M5 17h14M3 13l2-5.5A2 2 0 0 1 6.9 6h10.2a2 2 0 0 1 1.9 1.5L21 13v4a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1v-1H6v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><circle cx="7.5" cy="13.5" r="1"/><circle cx="16.5" cy="13.5" r="1"/>',
		'chat'     => '<path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.7A8.4 8.4 0 1 1 21 11.5z"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'link'     => '<path d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1"/><path d="M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/>',
		'check'    => '<path d="m5 12 5 5L20 7"/>',
		'list'     => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
		'tag'      => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
		'doc'      => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/>',
	);
	return '<svg class="tabl-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/** Wraps output, adds the CSS/JS once, strips whitespace between tags so auto-<p> cannot break it. */
function ta_blog_out( $html, $extra_class = '' ) {
	$html = preg_replace( '/>\s+</', '><', $html );
	return trim( '<div class="tabl ' . esc_attr( $extra_class ) . '">' . ta_blog_assets() . $html . '</div>' );
}

/* ---------------------------------------------------------------- Links */

function ta_blog_url() {
	$c = ta_blog_config();
	if ( $c['blog_url'] ) {
		return $c['blog_url'];
	}
	$id = (int) get_option( 'page_for_posts' );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_permalink( $id );
	}
	$p = get_page_by_path( 'blogs' );
	if ( ! $p ) {
		$p = get_page_by_path( 'blog' );
	}
	return $p ? get_permalink( $p ) : home_url( '/blogs/' );
}

function ta_blog_stock_url() {
	$c = ta_blog_config();
	if ( $c['stock_url'] ) {
		return $c['stock_url'];
	}
	if ( post_type_exists( 'vehicle' ) ) {
		$u = get_post_type_archive_link( 'vehicle' );
		if ( $u ) {
			return $u;
		}
	}
	return home_url( '/cars/' );
}

function ta_blog_contact_url() {
	$c = ta_blog_config();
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

/* ---------------------------------------------------------------- Post helpers */

/** Main category of a post: Yoast primary category if set, else the first non-default one. */
function ta_blog_primary_cat( $post_id ) {
	$primary = (int) get_post_meta( $post_id, '_yoast_wpseo_primary_category', true );
	if ( $primary ) {
		$t = get_term( $primary, 'category' );
		if ( $t && ! is_wp_error( $t ) ) {
			return $t;
		}
	}
	$cats = get_the_category( $post_id );
	$def  = (int) get_option( 'default_category' );
	foreach ( (array) $cats as $t ) {
		if ( (int) $t->term_id !== $def ) {
			return $t;
		}
	}
	return null;
}

function ta_blog_read_min( $post ) {
	$c     = ta_blog_config();
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
	return max( 1, (int) ceil( $words / max( 100, (int) $c['words_per_min'] ) ) );
}

function ta_blog_excerpt( $post, $words = 0 ) {
	$c     = ta_blog_config();
	$words = $words ? $words : (int) $c['excerpt_words'];
	$text  = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( $post->post_content );
	$text  = wp_strip_all_tags( preg_replace( '/<!--.*?-->/s', '', $text ) );
	return wp_trim_words( $text, $words, '...' );
}

/** Featured image <img>, or the configured / built-in placeholder. */
function ta_blog_image( $post, $size = 'medium_large', $eager = false ) {
	$attr = array(
		'class'    => 'tabl-img',
		'loading'  => $eager ? 'eager' : 'lazy',
		'decoding' => 'async',
	);
	if ( $eager ) {
		$attr['fetchpriority'] = 'high';
	}
	if ( has_post_thumbnail( $post ) ) {
		$id = get_post_thumbnail_id( $post );
		if ( ! get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			$attr['alt'] = get_the_title( $post );
		}
		$img = get_the_post_thumbnail( $post, $size, $attr );
		if ( $img ) {
			return $img;
		}
	}
	$c = ta_blog_config();
	if ( $c['fallback_image'] ) {
		return '<img class="tabl-img" src="' . esc_url( $c['fallback_image'] ) . '" alt="' . esc_attr( get_the_title( $post ) ) . '" loading="lazy" decoding="async">';
	}
	return '<span class="tabl-ph" role="img" aria-label="' . esc_attr( get_the_title( $post ) ) . '">' . ta_blog_icon( 'car' ) . '<b>Trans Asia Autos</b></span>';
}

function ta_blog_date_html( $post ) {
	return '<time datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time>';
}

/** One post card (grid / related / latest). */
function ta_blog_card( $post ) {
	$c    = ta_blog_config();
	$url  = get_permalink( $post );
	$cat  = ta_blog_primary_cat( $post->ID );
	$html = '<article class="tabl-card">';
	$html .= '<a class="tabl-card-img" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . ta_blog_image( $post ) . '</a>';
	if ( $cat ) {
		$html .= '<a class="tabl-pill" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	$html .= '<div class="tabl-card-body">';
	$html .= '<div class="tabl-meta">' . ta_blog_icon( 'cal' ) . ta_blog_date_html( $post ) . '<i></i>' . ta_blog_icon( 'clock' ) . '<span>' . esc_html( ta_blog_read_min( $post ) ) . ' min read</span></div>';
	$html .= '<h3 class="tabl-card-title"><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h3>';
	$html .= '<p class="tabl-card-text">' . esc_html( ta_blog_excerpt( $post ) ) . '</p>';
	$html .= '<a class="tabl-more" href="' . esc_url( $url ) . '">' . esc_html( $c['read_more'] ) . ta_blog_icon( 'arrow' ) . '<span class="screen-reader-text"> : ' . esc_html( get_the_title( $post ) ) . '</span></a>';
	$html .= '</div></article>';
	return $html;
}

/** Large card for the newest post. */
function ta_blog_featured( $post ) {
	$c    = ta_blog_config();
	$url  = get_permalink( $post );
	$cat  = ta_blog_primary_cat( $post->ID );
	$html = '<article class="tabl-feat">';
	$html .= '<a class="tabl-feat-img" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . ta_blog_image( $post, 'large', true ) . '</a>';
	$html .= '<div class="tabl-feat-body">';
	$html .= '<div class="tabl-feat-top"><span class="tabl-badge">Latest article</span>';
	if ( $cat ) {
		$html .= '<a class="tabl-cat" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	$html .= '</div>';
	$html .= '<h2><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h2>';
	$html .= '<p>' . esc_html( ta_blog_excerpt( $post, 40 ) ) . '</p>';
	$html .= '<div class="tabl-meta">' . ta_blog_icon( 'cal' ) . ta_blog_date_html( $post ) . '<i></i>' . ta_blog_icon( 'clock' ) . '<span>' . esc_html( ta_blog_read_min( $post ) ) . ' min read</span></div>';
	$html .= '<a class="tabl-btn tabl-btn-red" href="' . esc_url( $url ) . '">' . esc_html( $c['read_more'] ) . ta_blog_icon( 'arrow' ) . '</a>';
	$html .= '</div></article>';
	return $html;
}

/* ---------------------------------------------------------------- Archive */

/**
 * Works out which list to show.
 * Archive template (blog index, category, tag, author, date, search): the main query.
 * Anywhere else (a normal page, Elementor editor preview): its own WP_Query.
 */
function ta_blog_archive_sc( $atts = array() ) {
	$c    = ta_blog_config();
	$atts = shortcode_atts( array(
		'per_page' => $c['per_page'],
		'category' => '',
		'hero'     => '1',
		'featured' => $c['featured'] ? '1' : '0',
	), $atts, 'ta_blog_archive' );

	global $wp_query;
	$own_max = 1;
	$is_main = ! is_singular() && ( is_home() || is_category() || is_tag() || is_author() || is_date() || is_search() );

	$base_url = '';
	$term     = null;
	$search   = '';
	if ( $is_main ) {
		$q      = $wp_query;
		$paged  = max( 1, (int) get_query_var( 'paged' ) );
		$search = is_search() ? get_search_query( false ) : '';
		if ( is_category() || is_tag() ) {
			$term = get_queried_object();
		}
		$featured_on = $atts['featured'] && is_home() && 1 === $paged && ! $search;
	} else {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$paged  = isset( $_GET['pg'] ) ? max( 1, (int) $_GET['pg'] ) : 1;
		$search = isset( $_GET['bq'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_GET['bq'] ) ), 0, 100 ) : '';
		$slug   = isset( $_GET['bcat'] ) ? sanitize_title( wp_unslash( $_GET['bcat'] ) ) : sanitize_title( $atts['category'] );
		// phpcs:enable
		if ( $slug ) {
			$t = get_term_by( 'slug', $slug, 'category' );
			if ( $t ) {
				$term = $t;
			}
		}
		$base_url    = remove_query_arg( array( 'pg', 'bq', 'bcat' ), get_permalink( get_queried_object_id() ) ?: ta_blog_url() );
		$per         = max( 1, min( 48, (int) $atts['per_page'] ) );
		$featured_on = $atts['featured'] && ! $term && ! $search;
		$args        = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => false,
		);
		if ( $term ) {
			$args['cat'] = (int) $term->term_id;
		}
		if ( $search ) {
			$args['s'] = $search;
		}
		// Page 1 shows the featured post + a full grid, later pages continue after it.
		$lead = $featured_on ? 1 : 0;
		if ( 1 === $paged ) {
			$args['posts_per_page'] = $per + $lead;
		} else {
			$args['posts_per_page'] = $per;
			$args['offset']         = $per + $lead + ( $paged - 2 ) * $per;
		}
		$q = new WP_Query( $args );
		$own_max = 1 + (int) ceil( max( 0, $q->found_posts - $per - $lead ) / $per );
	}

	$posts    = $q->posts;
	$featured = ( $featured_on && $posts ) ? array_shift( $posts ) : null;
	$blog_url = ta_blog_url();

	$html = '';

	/* Hero */
	if ( '0' !== (string) $atts['hero'] ) {
		$eyebrow = $c['hero_eyebrow'];
		$title   = ta_blog_t( $c['hero_title'] );
		$text    = esc_html( $c['hero_text'] );
		$crumbs  = '<a href="' . esc_url( home_url( '/' ) ) . '">Home</a><span>/</span>';
		if ( $term ) {
			$eyebrow = is_tag() ? 'Tag' : 'Category';
			$title   = esc_html( $term->name );
			$text    = $term->description ? esc_html( wp_strip_all_tags( $term->description ) ) : $text;
			$crumbs .= '<a href="' . esc_url( $blog_url ) . '">' . esc_html( $c['crumb'] ) . '</a><span>/</span><span aria-current="page">' . esc_html( $term->name ) . '</span>';
		} elseif ( $is_main && is_author() ) {
			$eyebrow = 'Author';
			$title   = esc_html( get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) ) );
			$crumbs .= '<a href="' . esc_url( $blog_url ) . '">' . esc_html( $c['crumb'] ) . '</a><span>/</span><span aria-current="page">' . $title . '</span>';
		} elseif ( $is_main && is_date() ) {
			$eyebrow = 'Archive';
			$title   = esc_html( wp_strip_all_tags( get_the_archive_title() ) );
			$crumbs .= '<a href="' . esc_url( $blog_url ) . '">' . esc_html( $c['crumb'] ) . '</a><span>/</span><span aria-current="page">' . $title . '</span>';
		} elseif ( $search ) {
			$eyebrow = 'Search';
			$title   = 'Results for <span>&ldquo;' . esc_html( $search ) . '&rdquo;</span>';
			$crumbs .= '<a href="' . esc_url( $blog_url ) . '">' . esc_html( $c['crumb'] ) . '</a><span>/</span><span aria-current="page">Search</span>';
		} else {
			$crumbs .= '<span aria-current="page">' . esc_html( $c['crumb'] ) . '</span>';
		}

		// Search form: on a normal page it filters in place, elsewhere it uses WordPress search (posts only).
		if ( $is_main ) {
			$form = '<form class="tabl-search" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '">'
				. '<input type="hidden" name="post_type" value="post">'
				. '<label class="screen-reader-text" for="tabl-s">Search articles</label>'
				. ta_blog_icon( 'search' ) . '<input id="tabl-s" type="search" name="s" value="' . esc_attr( $search ) . '" placeholder="' . esc_attr( $c['search_ph'] ) . '">'
				. '<button type="submit" class="tabl-btn tabl-btn-red">Search</button></form>';
		} else {
			$form = '<form class="tabl-search" role="search" method="get" action="' . esc_url( $base_url ) . '">'
				. ( $term ? '<input type="hidden" name="bcat" value="' . esc_attr( $term->slug ) . '">' : '' )
				. '<label class="screen-reader-text" for="tabl-s">Search articles</label>'
				. ta_blog_icon( 'search' ) . '<input id="tabl-s" type="search" name="bq" value="' . esc_attr( $search ) . '" placeholder="' . esc_attr( $c['search_ph'] ) . '">'
				. '<button type="submit" class="tabl-btn tabl-btn-red">Search</button></form>';
		}

		$html .= '<section class="tabl-section tabl-top"><div class="tabl-wrap"><div class="tabl-hero">'
			. '<nav class="tabl-crumbs" aria-label="Breadcrumb">' . $crumbs . '</nav>'
			. '<div class="tabl-eyebrow">' . esc_html( $eyebrow ) . '</div>'
			. '<h1>' . $title . '</h1>'
			. ( $text ? '<p>' . $text . '</p>' : '' )
			. $form
			. '</div></div></section>';
	}

	/* Category chips */
	$cats = get_categories( array(
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_category' ) ),
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 12,
	) );
	$chips = '';
	if ( $cats ) {
		$all_url = $is_main ? $blog_url : $base_url;
		$chips  .= '<a class="tabl-chip' . ( $term ? '' : ' is-active' ) . '" href="' . esc_url( $all_url ) . '"' . ( $term ? '' : ' aria-current="page"' ) . '>' . esc_html( $c['all_label'] ) . '</a>';
		foreach ( $cats as $cat ) {
			$on     = $term && (int) $term->term_id === (int) $cat->term_id;
			$u      = $is_main ? get_category_link( $cat ) : add_query_arg( 'bcat', $cat->slug, $base_url );
			$chips .= '<a class="tabl-chip' . ( $on ? ' is-active' : '' ) . '" href="' . esc_url( $u ) . '"' . ( $on ? ' aria-current="page"' : '' ) . '>' . esc_html( $cat->name ) . '<small>' . (int) $cat->count . '</small></a>';
		}
	}

	$total = (int) $q->found_posts;
	$html .= '<section class="tabl-section tabl-list"><div class="tabl-wrap">';
	if ( $chips || $total ) {
		$html .= '<div class="tabl-bar">' . ( $chips ? '<nav class="tabl-chips" aria-label="Blog categories">' . $chips . '</nav>' : '<span></span>' )
			. ( $total ? '<span class="tabl-count">' . esc_html( sprintf( _n( '%s article', '%s articles', $total ), number_format_i18n( $total ) ) ) . '</span>' : '' )
			. '</div>';
	}

	if ( ! $featured && ! $posts ) {
		$html .= '<div class="tabl-empty">' . ta_blog_icon( 'doc' )
			. '<h2>' . esc_html( $search ? $c['no_results'] : $c['empty_title'] ) . '</h2>'
			. '<p>' . esc_html( $search ? $c['no_results_text'] : $c['empty_text'] ) . '</p>'
			. '<div class="tabl-btns">'
			. ( ( $search || $term ) ? '<a class="tabl-btn tabl-btn-line" href="' . esc_url( $is_main ? $blog_url : $base_url ) . '">' . ta_blog_icon( 'left' ) . 'All articles</a>' : '' )
			. '<a class="tabl-btn tabl-btn-red" href="' . esc_url( ta_blog_stock_url() ) . '">' . esc_html( $c['cta_btn'] ) . ta_blog_icon( 'arrow' ) . '</a>'
			. '</div></div>';
	} else {
		if ( $featured ) {
			$html .= ta_blog_featured( $featured );
		}
		if ( $posts ) {
			$html .= '<div class="tabl-grid">';
			foreach ( $posts as $p ) {
				$html .= ta_blog_card( $p );
			}
			$html .= '</div>';
		}
	}

	/* Pagination */
	$max = $is_main ? (int) $q->max_num_pages : (int) $own_max;
	if ( $max > 1 ) {
		$pg_args = array(
			'total'     => $max,
			'current'   => $paged,
			'mid_size'  => 1,
			'type'      => 'array',
			'prev_text' => ta_blog_icon( 'left' ) . '<span class="screen-reader-text">Previous page</span>',
			'next_text' => ta_blog_icon( 'arrow' ) . '<span class="screen-reader-text">Next page</span>',
		);
		if ( ! $is_main ) {
			$keep = array_filter( array( 'bcat' => $term ? $term->slug : '', 'bq' => $search ) );
			$pg_args['base']   = esc_url_raw( add_query_arg( array_merge( $keep, array( 'pg' => '%#%' ) ), $base_url ) );
			$pg_args['format'] = '';
		}
		$links = paginate_links( $pg_args );
		if ( $links ) {
			$html .= '<nav class="tabl-pages" aria-label="Blog pages">' . implode( '', $links ) . '</nav>';
		}
	}
	$html .= '</div></section>';

	return ta_blog_out( $html, 'tabl-archive' );
}

/* ---------------------------------------------------------------- Single post */

/** The post to show: the current one, or the newest post while editing a template in Elementor. */
function ta_blog_current_post() {
	$id = is_singular() ? get_queried_object_id() : 0;
	$p  = $id ? get_post( $id ) : get_post();
	if ( $p && 'post' === $p->post_type ) {
		return $p;
	}
	// Elementor editor / template preview: show the newest post so the design can be seen.
	$is_preview = ( $p && 'elementor_library' === $p->post_type ) || isset( $_GET['elementor-preview'] ) || ( defined( 'DOING_AJAX' ) && DOING_AJAX ); // phpcs:ignore
	if ( $is_preview || current_user_can( 'edit_posts' ) ) {
		$latest = get_posts( array( 'numberposts' => 1, 'post_type' => 'post' ) );
		return $latest ? $latest[0] : null;
	}
	return null;
}

/** Adds ids to H2/H3 headings and returns [content, toc items]. */
function ta_blog_toc( $content ) {
	$items = array();
	$used  = array();
	$content = preg_replace_callback(
		'#<h([23])([^>]*)>(.*?)</h\1>#is',
		function ( $m ) use ( &$items, &$used ) {
			$text = trim( wp_strip_all_tags( $m[3] ) );
			if ( '' === $text ) {
				return $m[0];
			}
			if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $m[2], $idm ) ) {
				$id    = $idm[1];
				$attrs = $m[2];
			} else {
				$id = sanitize_title( $text );
				$id = $id ? $id : 'section';
				$base = $id;
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n++;
				}
				$attrs = $m[2] . ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ] = true;
			$items[]     = array( (int) $m[1], $id, $text );
			return '<h' . $m[1] . $attrs . '>' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
	return array( $content, $items );
}

function ta_blog_share( $post, $class = '' ) {
	$c = ta_blog_config();
	if ( ! $c['share'] ) {
		return '';
	}
	$url   = get_permalink( $post );
	$title = get_the_title( $post );
	$wa    = 'https://wa.me/?text=' . rawurlencode( $title . ' ' . $url );
	$mail  = 'mailto:?subject=' . rawurlencode( $title ) . '&body=' . rawurlencode( $title . "\n" . $url );
	return '<div class="tabl-share ' . esc_attr( $class ) . '"><span>Share</span>'
		. '<a class="tabl-sbtn is-wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener" aria-label="Share on WhatsApp">' . ta_blog_icon( 'chat' ) . '</a>'
		. '<a class="tabl-sbtn" href="' . esc_url( $mail, array( 'mailto' ) ) . '" aria-label="Share by email">' . ta_blog_icon( 'mail' ) . '</a>'
		. '<button type="button" class="tabl-sbtn tabl-copy" data-url="' . esc_attr( $url ) . '" aria-label="Copy link">' . ta_blog_icon( 'link' ) . '<em>Link copied</em></button>'
		. '</div>';
}

function ta_blog_cta_buttons() {
	$c = ta_blog_config();
	$b = '<a class="tabl-btn tabl-btn-red" href="' . esc_url( ta_blog_stock_url() ) . '">' . ta_blog_icon( 'car' ) . esc_html( $c['cta_btn'] ) . '</a>';
	if ( $c['whatsapp'] ) {
		$b .= '<a class="tabl-btn tabl-btn-wa" href="' . esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $c['whatsapp'] ) ) . '" target="_blank" rel="noopener">' . ta_blog_icon( 'chat' ) . 'WhatsApp</a>';
	} else {
		$b .= '<a class="tabl-btn tabl-btn-line" href="' . esc_url( ta_blog_contact_url() ) . '">' . esc_html( $c['cta_btn2'] ) . '</a>';
	}
	return $b;
}

function ta_blog_single_sc() {
	static $running = false;
	if ( $running ) {
		return ''; // the shortcode was placed inside a post's own content
	}
	$post = ta_blog_current_post();
	if ( ! $post ) {
		return '';
	}
	$running = true;
	$c       = ta_blog_config();

	// Render the post content with all normal filters, with the post set as current.
	$old_post        = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
	$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	setup_postdata( $post );
	$content = apply_filters( 'the_content', get_the_content( null, false, $post ) );
	$content = str_replace( ']]>', ']]&gt;', $content );
	$toc     = array();
	if ( $c['toc'] ) {
		list( $content, $toc ) = ta_blog_toc( $content );
	}

	$cat      = ta_blog_primary_cat( $post->ID );
	$blog_url = ta_blog_url();
	$mins     = ta_blog_read_min( $post );
	$updated  = ( get_post_modified_time( 'U', false, $post ) - get_post_time( 'U', false, $post ) ) > DAY_IN_SECONDS;

	/* Hero */
	$crumbs = '<a href="' . esc_url( home_url( '/' ) ) . '">Home</a><span>/</span><a href="' . esc_url( $blog_url ) . '">' . esc_html( $c['crumb'] ) . '</a>';
	if ( $cat ) {
		$crumbs .= '<span>/</span><a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	$meta = '<span>' . ta_blog_icon( 'cal' ) . ta_blog_date_html( $post ) . '</span>';
	if ( $updated ) {
		$meta .= '<span>' . ta_blog_icon( 'refresh' ) . 'Updated <time datetime="' . esc_attr( get_the_modified_date( 'c', $post ) ) . '">' . esc_html( get_the_modified_date( '', $post ) ) . '</time></span>';
	}
	$meta .= '<span>' . ta_blog_icon( 'clock' ) . esc_html( $mins ) . ' min read</span>';
	if ( $c['show_author'] ) {
		$meta .= '<span>' . ta_blog_icon( 'user' ) . esc_html( get_the_author_meta( 'display_name', $post->post_author ) ) . '</span>';
	}

	$html  = '<div class="tabl-progress" aria-hidden="true"><span></span></div>';
	$html .= '<section class="tabl-section tabl-top"><div class="tabl-wrap"><header class="tabl-hero tabl-post-hero">'
		. '<nav class="tabl-crumbs" aria-label="Breadcrumb">' . $crumbs . '</nav>'
		. ( $cat ? '<a class="tabl-pill is-static" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>' : '' )
		. '<h1>' . esc_html( get_the_title( $post ) ) . '</h1>'
		. '<div class="tabl-post-meta">' . $meta . '</div>'
		. '</header>'
		. '<figure class="tabl-cover">' . ta_blog_image( $post, 'full', true ) . '</figure>'
		. '</div></section>';

	/* Body: article + sidebar */
	$side     = '';
	$toc_top  = '';
	if ( count( $toc ) >= 2 ) {
		$list = '<ol>';
		foreach ( $toc as $t ) {
			$list .= '<li class="is-h' . (int) $t[0] . '"><a href="#' . esc_attr( $t[1] ) . '">' . esc_html( $t[2] ) . '</a></li>';
		}
		$list .= '</ol>';
		$side   .= '<div class="tabl-side-card tabl-toc"><h2>' . ta_blog_icon( 'list' ) . esc_html( $c['toc_title'] ) . '</h2>' . $list . '</div>';
		// Phones / tablets: a collapsible copy above the article text.
		$toc_top = '<details class="tabl-toc tabl-toc-top"><summary>' . ta_blog_icon( 'list' ) . esc_html( $c['toc_title'] ) . '</summary>' . $list . '</details>';
	}
	$side .= '<div class="tabl-side-card tabl-side-cta"><span class="tabl-side-ico">' . ta_blog_icon( 'car' ) . '</span>'
		. '<h2>' . ta_blog_t( $c['cta_title'] ) . '</h2><p>' . esc_html( $c['cta_text'] ) . '</p>'
		. '<div class="tabl-btns">' . ta_blog_cta_buttons() . '</div></div>';
	$side .= ta_blog_share( $post, 'is-side' );

	$tags = get_the_tags( $post->ID );
	$foot = '';
	if ( $tags && ! is_wp_error( $tags ) ) {
		$foot .= '<div class="tabl-tags">' . ta_blog_icon( 'tag' );
		foreach ( $tags as $tg ) {
			$foot .= '<a href="' . esc_url( get_tag_link( $tg ) ) . '">' . esc_html( $tg->name ) . '</a>';
		}
		$foot .= '</div>';
	}
	$foot .= ta_blog_share( $post, 'is-foot' );

	/* Previous / next */
	$prev = get_previous_post();
	$next = get_next_post();
	$nav  = '';
	if ( $prev || $next ) {
		$nav .= '<nav class="tabl-adjacent" aria-label="More articles">';
		$nav .= $prev ? '<a class="is-prev" href="' . esc_url( get_permalink( $prev ) ) . '"><small>' . ta_blog_icon( 'left' ) . 'Previous article</small><b>' . esc_html( get_the_title( $prev ) ) . '</b></a>' : '<span></span>';
		$nav .= $next ? '<a class="is-next" href="' . esc_url( get_permalink( $next ) ) . '"><small>Next article' . ta_blog_icon( 'arrow' ) . '</small><b>' . esc_html( get_the_title( $next ) ) . '</b></a>' : '<span></span>';
		$nav .= '</nav>';
	}

	$html .= '<section class="tabl-section"><div class="tabl-wrap"><div class="tabl-layout">'
		. '<article class="tabl-article">' . $toc_top . '<div class="tabl-content">' . $content . '</div>'
		. ( $foot ? '<div class="tabl-article-foot">' . $foot . '</div>' : '' )
		. $nav
		. '</article>'
		. '<aside class="tabl-side">' . $side . '</aside>'
		. '</div></div></section>';

	/* Related */
	$n       = max( 0, (int) $c['related_count'] );
	$related = array();
	if ( $n ) {
		$cat_ids = wp_get_post_categories( $post->ID );
		if ( $cat_ids ) {
			$related = get_posts( array(
				'post_type'           => 'post',
				'numberposts'         => $n,
				'category__in'        => $cat_ids,
				'post__not_in'        => array( $post->ID ),
				'ignore_sticky_posts' => true,
			) );
		}
		if ( count( $related ) < $n ) {
			$have    = wp_list_pluck( $related, 'ID' );
			$related = array_merge( $related, get_posts( array(
				'post_type'    => 'post',
				'numberposts'  => $n - count( $related ),
				'post__not_in' => array_merge( array( $post->ID ), $have ),
			) ) );
		}
	}
	if ( $related ) {
		$html .= '<section class="tabl-section' . ( $c['bottom_cta'] ? '' : ' tabl-last' ) . '"><div class="tabl-wrap"><div class="tabl-head"><div><div class="tabl-eyebrow is-dark">Keep reading</div><h2>' . ta_blog_t( $c['related_title'] ) . '</h2></div>'
			. '<a class="tabl-btn tabl-btn-line" href="' . esc_url( $blog_url ) . '">All articles' . ta_blog_icon( 'arrow' ) . '</a></div>'
			. '<div class="tabl-grid">';
		foreach ( $related as $r ) {
			$html .= ta_blog_card( $r );
		}
		$html .= '</div></div></section>';
	}

	/* Bottom CTA band (optional) */
	if ( $c['bottom_cta'] ) {
		$html .= '<section class="tabl-section tabl-last"><div class="tabl-wrap"><div class="tabl-band">'
		. '<div><div class="tabl-eyebrow">Ready when you are</div><h2>' . ta_blog_t( $c['cta_title'] ) . '</h2><p>' . esc_html( $c['cta_text'] ) . '</p></div>'
		. '<div class="tabl-btns">' . ta_blog_cta_buttons() . '<a class="tabl-btn tabl-btn-ghost" href="' . esc_url( ta_blog_contact_url() ) . '">' . esc_html( $c['cta_btn2'] ) . '</a></div>'
			. '</div></div></section>';
	}

	// Restore the global post.
	$GLOBALS['post'] = $old_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	if ( $GLOBALS['post'] ) {
		setup_postdata( $GLOBALS['post'] );
	}
	$running = false;

	return ta_blog_out( $html, 'tabl-single' );
}

/* ---------------------------------------------------------------- Latest row */

function ta_blog_latest_sc( $atts = array() ) {
	$atts  = shortcode_atts( array( 'count' => 3, 'title' => 'Latest from our <span>blog</span>', 'category' => '' ), $atts, 'ta_blog_latest' );
	$args  = array( 'post_type' => 'post', 'numberposts' => max( 1, min( 12, (int) $atts['count'] ) ), 'ignore_sticky_posts' => true );
	if ( $atts['category'] ) {
		$args['category_name'] = sanitize_title( $atts['category'] );
	}
	$posts = get_posts( $args );
	if ( ! $posts ) {
		return '';
	}
	$html = '<section class="tabl-section tabl-last"><div class="tabl-wrap"><div class="tabl-head"><div><div class="tabl-eyebrow is-dark">Guides &amp; insights</div><h2>' . ta_blog_t( $atts['title'] ) . '</h2></div>'
		. '<a class="tabl-btn tabl-btn-line" href="' . esc_url( ta_blog_url() ) . '">All articles' . ta_blog_icon( 'arrow' ) . '</a></div><div class="tabl-grid">';
	foreach ( $posts as $p ) {
		$html .= ta_blog_card( $p );
	}
	$html .= '</div></div></section>';
	return ta_blog_out( $html, 'tabl-latest' );
}

/* ---------------------------------------------------------------- Optional takeover (no Elementor Pro) */

add_action( 'template_redirect', 'ta_blog_takeover', 99 );
function ta_blog_takeover() {
	$c = ta_blog_config();
	if ( is_admin() || is_feed() || is_embed() ) {
		return;
	}
	$single  = $c['takeover_single'] && is_singular( 'post' );
	$archive = $c['takeover_archive'] && ! is_singular() && ( is_home() || is_category() || is_tag() || is_author() || is_date() || ( is_search() && 'post' === get_query_var( 'post_type' ) ) );
	if ( ! $single && ! $archive ) {
		return;
	}
	get_header();
	echo do_shortcode( $single ? '[ta_blog_single]' : '[ta_blog_archive]' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside the shortcode
	get_footer();
	exit;
}

/* ---------------------------------------------------------------- CSS / JS */

function ta_blog_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	ob_start();
	?>
<style id="ta-blog-css">
.tabl {
	--tabl-navy: #1b2a6b;
	--tabl-navy-dark: #111c4e;
	--tabl-navy-deep: #0d1638;
	--tabl-red: #e3122b;
	--tabl-red-dark: #b80e22;
	--tabl-text: #1f2430;
	--tabl-muted: #6b7280;
	--tabl-line: #e5e7eb;
	--tabl-soft: #f5f6f8;
	color: var(--tabl-text);
	font-size: 15px;
	line-height: 1.6;
	text-align: left;
}
.tabl *, .tabl *::before, .tabl *::after { box-sizing: border-box; }
.tabl a { text-decoration: none; color: inherit; box-shadow: none; }
.tabl h1, .tabl h2, .tabl h3 { margin: 0; line-height: 1.2; color: var(--tabl-navy-deep); font-weight: 800; letter-spacing: -.01em; text-transform: none; }
.tabl p { margin: 0; }
.tabl figure { margin: 0; }
.tabl button, .tabl input { font: inherit; text-transform: none; letter-spacing: normal; }
.tabl .screen-reader-text { position: absolute !important; width: 1px; height: 1px; overflow: hidden; clip: rect(1px,1px,1px,1px); white-space: nowrap; }
.tabl-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.tabl-section { padding: 56px 0 0; }
.tabl-section.tabl-top { padding: 32px 0 0; }
.tabl-section.tabl-list, .tabl-section.tabl-last { padding-bottom: 80px; }
.tabl-ico { width: 18px; height: 18px; flex: 0 0 auto; }

/* Hero */
.tabl-eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: #fff; font-weight: 700; margin-bottom: 12px; }
.tabl-eyebrow::before, .tabl-eyebrow::after { content: ""; width: 22px; height: 2px; background: var(--tabl-red); border-radius: 2px; }
.tabl-eyebrow.is-dark { color: var(--tabl-red); }
.tabl-eyebrow.is-dark::after { display: none; }
.tabl-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 56px 40px 60px; text-align: center; color: #fff; background: radial-gradient(110% 140% at 85% 0%, #2a3c8f 0%, var(--tabl-navy) 40%, var(--tabl-navy-deep) 100%); }
.tabl-hero::before, .tabl-hero::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
.tabl-hero::before { right: -60px; bottom: -120px; width: 300px; height: 300px; border: 2px solid rgba(255,255,255,.07); box-shadow: 0 0 0 40px rgba(255,255,255,.03), 0 0 0 80px rgba(255,255,255,.02); }
.tabl-hero::after { left: -90px; top: -90px; width: 220px; height: 220px; border: 36px solid rgba(227,18,43,.10); }
.tabl-hero > * { position: relative; z-index: 1; }
.tabl-hero h1 { color: #fff; font-size: clamp(32px, 4.4vw, 52px); line-height: 1.08; margin: 0 auto; max-width: 900px; }
.tabl-hero h1 span, .tabl-band h2 span { color: #ff4d61; }
.tabl h2 span { color: var(--tabl-red); }
.tabl-hero > p { color: rgba(255,255,255,.8); font-size: 18px; max-width: 640px; margin: 14px auto 0; }
.tabl-crumbs { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,.55); margin-bottom: 18px; }
.tabl-crumbs a { color: rgba(255,255,255,.8); }
.tabl-crumbs a:hover { color: #fff; }
.tabl-crumbs [aria-current] { color: #fff; font-weight: 600; }

.tabl-search { position: relative; display: flex; align-items: center; gap: 8px; max-width: 560px; margin: 28px auto 0; padding: 6px 6px 6px 18px; background: #fff; border-radius: 999px; box-shadow: 0 18px 40px rgba(0,0,0,.25); }
.tabl-search > .tabl-ico { color: var(--tabl-muted); }
.tabl .tabl-search input[type=search] { flex: 1 1 auto; min-width: 0; margin: 0; padding: 10px 4px; border: 0; background: transparent; color: var(--tabl-text); font-size: 15px; outline: none; box-shadow: none; -webkit-appearance: none; appearance: none; }
.tabl .tabl-search input::placeholder { color: #9aa1ad; opacity: 1; }
.tabl-search:focus-within { box-shadow: 0 18px 40px rgba(0,0,0,.25), 0 0 0 4px rgba(255,77,97,.35); }
.tabl .tabl-search .tabl-btn { padding: 11px 22px; }

/* Buttons */
.tabl .tabl-btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 13px 22px; border-radius: 999px; font-weight: 700; font-size: 15px; line-height: 1.2; white-space: nowrap; border: 1px solid transparent; cursor: pointer; transition: background .15s, transform .15s, border-color .15s, color .15s; }
.tabl .tabl-btn:hover { transform: translateY(-1px); }
.tabl .tabl-btn-red { background: var(--tabl-red); color: #fff; box-shadow: 0 10px 24px rgba(227,18,43,.3); }
.tabl .tabl-btn-red:hover { background: var(--tabl-red-dark); color: #fff; }
.tabl .tabl-btn-wa { background: #16a34a; color: #fff; }
.tabl .tabl-btn-wa:hover { background: #128a3e; color: #fff; }
.tabl .tabl-btn-line { border-color: var(--tabl-line); color: var(--tabl-navy-deep); background: #fff; }
.tabl .tabl-btn-line:hover { border-color: var(--tabl-navy); color: var(--tabl-navy-deep); }
.tabl .tabl-btn-ghost { border-color: rgba(255,255,255,.35); color: #fff; background: transparent; }
.tabl .tabl-btn-ghost:hover { border-color: #fff; color: #fff; }
.tabl-btn .tabl-ico { width: 17px; height: 17px; }
.tabl-btns { display: flex; flex-wrap: wrap; gap: 10px; }

/* Toolbar + chips */
.tabl-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 28px; }
.tabl-chips { display: flex; flex-wrap: wrap; gap: 8px; }
.tabl .tabl-chip { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 999px; border: 1px solid var(--tabl-line); background: #fff; color: var(--tabl-navy-deep); font-size: 14px; font-weight: 600; white-space: nowrap; transition: border-color .15s, background .15s, color .15s; }
.tabl .tabl-chip small { font-size: 11.5px; font-weight: 700; color: var(--tabl-muted); background: var(--tabl-soft); border-radius: 999px; padding: 1px 7px; }
.tabl .tabl-chip:hover { border-color: var(--tabl-navy); }
.tabl .tabl-chip.is-active { background: var(--tabl-navy-deep); border-color: var(--tabl-navy-deep); color: #fff; }
.tabl .tabl-chip.is-active small { background: rgba(255,255,255,.14); color: #fff; }
.tabl-count { flex: 0 0 auto; color: var(--tabl-muted); font-size: 14px; font-weight: 600; }

/* Meta + pills */
.tabl-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; color: var(--tabl-muted); font-size: 13px; }
.tabl-meta .tabl-ico { width: 15px; height: 15px; color: var(--tabl-red); }
.tabl-meta i { width: 4px; height: 4px; border-radius: 50%; background: #c7cbd3; margin: 0 4px; }
.tabl .tabl-pill { position: absolute; left: 14px; top: 14px; z-index: 2; display: inline-block; padding: 5px 12px; border-radius: 999px; background: var(--tabl-red); color: #fff; font-size: 12px; font-weight: 700; letter-spacing: .02em; box-shadow: 0 6px 16px rgba(227,18,43,.3); }
.tabl .tabl-pill:hover { background: var(--tabl-red-dark); color: #fff; }
.tabl .tabl-pill.is-static { position: static; margin-bottom: 16px; box-shadow: none; }

/* Image + placeholder */
.tabl-img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
.tabl-ph { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 100%; min-height: 180px; color: rgba(255,255,255,.85); background: radial-gradient(120% 120% at 80% 0%, #2a3c8f 0%, var(--tabl-navy) 45%, var(--tabl-navy-deep) 100%); }
.tabl-ph .tabl-ico { width: 46px; height: 46px; color: #ff4d61; }
.tabl-ph b { font-size: 12px; letter-spacing: .14em; text-transform: uppercase; }

/* Featured */
.tabl-feat { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); border-radius: 22px; overflow: hidden; background: #fff; border: 1px solid var(--tabl-line); box-shadow: 0 18px 50px rgba(13,22,56,.07); margin-bottom: 32px; }
.tabl-feat-img { position: relative; display: block; overflow: hidden; min-height: 340px; background: var(--tabl-navy-deep); }
.tabl-feat-img .tabl-img, .tabl-feat-img .tabl-ph { position: absolute; inset: 0; }
.tabl-feat:hover .tabl-img { transform: scale(1.04); }
.tabl-feat-body { display: flex; flex-direction: column; align-items: flex-start; gap: 14px; padding: 40px 40px; justify-content: center; }
.tabl-feat-top { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
.tabl-badge { display: inline-block; padding: 5px 12px; border-radius: 999px; background: #fdf0f1; color: var(--tabl-red); font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
.tabl .tabl-cat { color: var(--tabl-navy); font-size: 13px; font-weight: 700; }
.tabl .tabl-cat:hover { color: var(--tabl-red); }
.tabl-feat h2 { font-size: clamp(24px, 2.6vw, 34px); }
.tabl-feat h2 a:hover { color: var(--tabl-red); }
.tabl-feat-body > p { color: #4b5263; font-size: 16px; }
.tabl-feat .tabl-btn { margin-top: 6px; }

/* Cards */
.tabl-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px; }
.tabl-card { position: relative; display: flex; flex-direction: column; border-radius: 20px; overflow: hidden; background: #fff; border: 1px solid var(--tabl-line); box-shadow: 0 12px 34px rgba(13,22,56,.06); transition: transform .2s, box-shadow .2s; }
.tabl-card:hover { transform: translateY(-4px); box-shadow: 0 22px 50px rgba(13,22,56,.12); }
.tabl-card:hover .tabl-img { transform: scale(1.05); }
.tabl-card-img { display: block; aspect-ratio: 16 / 10; overflow: hidden; background: var(--tabl-navy-deep); }
.tabl-card-body { display: flex; flex-direction: column; gap: 10px; flex: 1 1 auto; padding: 20px 22px 22px; }
.tabl-card-title { font-size: 19px !important; line-height: 1.3 !important; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.tabl-card-title a:hover { color: var(--tabl-red); }
.tabl-card-text { color: #4b5263; font-size: 14.5px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.tabl .tabl-more { display: inline-flex; align-items: center; gap: 8px; margin-top: auto; padding-top: 8px; color: var(--tabl-red); font-weight: 700; font-size: 14.5px; }
.tabl-more .tabl-ico { width: 16px; height: 16px; transition: transform .15s; }
.tabl .tabl-more:hover { color: var(--tabl-red-dark); }
.tabl-more:hover .tabl-ico { transform: translateX(3px); }

/* Pagination */
.tabl-pages { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 44px; }
.tabl-pages .page-numbers { display: inline-flex; align-items: center; justify-content: center; min-width: 44px; height: 44px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--tabl-line); background: #fff; color: var(--tabl-navy-deep); font-weight: 700; }
.tabl-pages a.page-numbers:hover { border-color: var(--tabl-navy); }
.tabl-pages .page-numbers.current { background: var(--tabl-red); border-color: var(--tabl-red); color: #fff; }
.tabl-pages .page-numbers.dots { border-color: transparent; background: none; }

/* Empty */
.tabl-empty { text-align: center; padding: 56px 24px; border-radius: 22px; border: 1px dashed #d4d8e0; background: var(--tabl-soft); }
.tabl-empty > .tabl-ico { width: 44px; height: 44px; color: var(--tabl-red); margin-bottom: 12px; }
.tabl-empty h2 { font-size: 24px; }
.tabl-empty p { color: var(--tabl-muted); margin: 8px auto 22px; max-width: 460px; }
.tabl-empty .tabl-btns { justify-content: center; }

/* ---- Single post ---- */
.tabl-progress { position: fixed; left: 0; top: 0; right: 0; height: 3px; z-index: 9999; pointer-events: none; }
.tabl-progress span { display: block; height: 100%; width: 0; background: var(--tabl-red); }
.tabl-post-hero { padding: 52px 40px 140px; }
.tabl-post-hero h1 { font-size: clamp(30px, 4vw, 48px); }
.tabl-post-meta { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px 22px; margin-top: 20px; color: rgba(255,255,255,.8); font-size: 14px; }
.tabl-post-meta > span { display: inline-flex; align-items: center; gap: 7px; }
.tabl-post-meta .tabl-ico { width: 16px; height: 16px; color: #ff4d61; }
.tabl .tabl-cover { position: relative; z-index: 2; max-width: 1040px; margin: -100px auto 0; aspect-ratio: 16 / 8; border-radius: 22px; overflow: hidden; background: var(--tabl-navy-deep); box-shadow: 0 28px 60px rgba(13,22,56,.22); border: 6px solid #fff; }
.tabl-layout { display: grid; grid-template-columns: minmax(0, 1fr) 330px; gap: 48px; align-items: start; }
.tabl-side { position: sticky; top: 110px; display: grid; gap: 20px; }
.tabl-side-card { border-radius: 20px; background: #fff; border: 1px solid var(--tabl-line); box-shadow: 0 18px 50px rgba(13,22,56,.07); padding: 24px; }
.tabl-side-card h2 { display: flex; align-items: center; gap: 9px; font-size: 17px; }
.tabl-toc h2 .tabl-ico { color: var(--tabl-red); }
.tabl-toc ol { list-style: none; margin: 14px 0 0; padding: 0; display: grid; gap: 2px; max-height: 46vh; overflow: auto; }
.tabl-toc li.is-h3 { padding-left: 14px; }
.tabl .tabl-toc a { display: block; padding: 7px 12px; border-left: 2px solid var(--tabl-line); color: #4b5263; font-size: 14px; line-height: 1.4; transition: color .15s, border-color .15s, background .15s; }
.tabl .tabl-toc a:hover { color: var(--tabl-navy-deep); border-color: var(--tabl-navy); }
.tabl .tabl-toc a.is-active { color: var(--tabl-red); border-color: var(--tabl-red); background: #fdf0f1; font-weight: 600; }
.tabl-toc-top { display: none; margin-bottom: 28px; border-radius: 16px; border: 1px solid var(--tabl-line); background: var(--tabl-soft); padding: 4px 18px; }
.tabl-toc-top summary { display: flex; align-items: center; gap: 9px; padding: 12px 0; font-weight: 800; color: var(--tabl-navy-deep); cursor: pointer; list-style: none; }
.tabl-toc-top summary::-webkit-details-marker { display: none; }
.tabl-toc-top summary::after { content: "+"; margin-left: auto; font-size: 20px; line-height: 1; color: var(--tabl-red); }
.tabl-toc-top[open] summary::after { content: "\2212"; }
.tabl-toc-top summary .tabl-ico { color: var(--tabl-red); }
.tabl-toc-top ol { margin: 0 0 14px; max-height: none; }
.tabl-side-cta { color: #fff; border: 0; background: radial-gradient(120% 120% at 90% 0%, #2a3c8f 0%, var(--tabl-navy) 45%, var(--tabl-navy-deep) 100%); }
.tabl-side-cta h2 { color: #fff; font-size: 21px; display: block; margin-top: 14px; }
.tabl-side-cta h2 span { color: #ff4d61; }
.tabl-side-cta p { color: rgba(255,255,255,.78); font-size: 14px; margin: 8px 0 18px; }
.tabl-side-ico { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: rgba(255,255,255,.1); color: #ff4d61; }
.tabl-side-cta .tabl-btn { flex: 1 1 auto; font-size: 14px; padding: 12px 16px; }

.tabl-share { display: flex; align-items: center; gap: 8px; }
.tabl-share > span { font-size: 12px; letter-spacing: .12em; text-transform: uppercase; font-weight: 700; color: var(--tabl-navy-deep); margin-right: 4px; }
.tabl-share.is-side { padding: 4px 6px; }
.tabl .tabl-sbtn { position: relative; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; padding: 0; border-radius: 50%; border: 1px solid var(--tabl-line); background: #fff; color: var(--tabl-navy-deep); cursor: pointer; transition: background .15s, color .15s, border-color .15s; }
.tabl .tabl-sbtn:hover { background: var(--tabl-navy-deep); border-color: var(--tabl-navy-deep); color: #fff; }
.tabl .tabl-sbtn.is-wa:hover { background: #16a34a; border-color: #16a34a; }
.tabl-sbtn .tabl-ico { width: 17px; height: 17px; }
.tabl-sbtn em { position: absolute; bottom: calc(100% + 8px); left: 50%; transform: translateX(-50%); padding: 4px 10px; border-radius: 8px; background: var(--tabl-navy-deep); color: #fff; font-size: 12px; font-style: normal; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity .15s; }
.tabl-sbtn.is-copied em { opacity: 1; }

.tabl-article-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-top: 40px; padding-top: 24px; border-top: 1px solid var(--tabl-line); }
.tabl-tags { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
.tabl-tags > .tabl-ico { color: var(--tabl-red); }
.tabl .tabl-tags a { padding: 5px 12px; border-radius: 999px; background: var(--tabl-soft); color: #4b5263; font-size: 13px; font-weight: 600; }
.tabl .tabl-tags a:hover { background: var(--tabl-navy-deep); color: #fff; }
.tabl-share.is-foot { margin-left: auto; }

.tabl-adjacent { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 32px; }
.tabl-adjacent a { display: flex; flex-direction: column; gap: 6px; padding: 18px 20px; border-radius: 16px; border: 1px solid var(--tabl-line); background: #fff; transition: border-color .15s, box-shadow .15s; }
.tabl-adjacent a:hover { border-color: var(--tabl-navy); box-shadow: 0 12px 30px rgba(13,22,56,.08); }
.tabl-adjacent a.is-next { text-align: right; align-items: flex-end; }
.tabl-adjacent small { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; letter-spacing: .1em; text-transform: uppercase; color: var(--tabl-red); font-weight: 700; }
.tabl-adjacent small .tabl-ico { width: 15px; height: 15px; }
.tabl-adjacent b { color: var(--tabl-navy-deep); font-size: 15.5px; line-height: 1.35; }

.tabl-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 28px; }
.tabl-head h2 { font-size: clamp(26px, 3vw, 36px); }

.tabl-band { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 28px; padding: 44px 48px; border-radius: 22px; color: #fff; background: radial-gradient(110% 140% at 85% 0%, #2a3c8f 0%, var(--tabl-navy) 40%, var(--tabl-navy-deep) 100%); }
.tabl-band::after { content: ""; position: absolute; right: -70px; bottom: -110px; width: 260px; height: 260px; border-radius: 50%; border: 36px solid rgba(227,18,43,.10); pointer-events: none; }
.tabl-band > * { position: relative; z-index: 1; }
.tabl-band h2 { color: #fff; font-size: clamp(24px, 2.8vw, 34px); }
.tabl-band p { color: rgba(255,255,255,.78); margin-top: 8px; max-width: 560px; }
.tabl-band .tabl-btns { flex: 0 0 auto; }

/* ---- Post content typography ---- */
.tabl-content { font-size: 17px; line-height: 1.8; color: #2b3140; overflow-wrap: break-word; }
.tabl-content > *:first-child { margin-top: 0; }
.tabl-content p { margin: 0 0 1.25em; }
.tabl-content > p:first-of-type { font-size: 19px; color: var(--tabl-text); }
.tabl-content h2, .tabl-content h3, .tabl-content h4, .tabl-content h5 { color: var(--tabl-navy-deep); font-weight: 800; line-height: 1.25; letter-spacing: -.01em; scroll-margin-top: 120px; text-transform: none; }
.tabl-content h2 { font-size: clamp(24px, 2.4vw, 30px); margin: 1.8em 0 .6em; padding-left: 16px; border-left: 4px solid var(--tabl-red); }
.tabl-content h3 { font-size: 21px; margin: 1.6em 0 .5em; }
.tabl-content h4 { font-size: 18px; margin: 1.4em 0 .5em; }
.tabl-content a { color: var(--tabl-red); font-weight: 600; text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 3px; }
.tabl-content a:hover { color: var(--tabl-red-dark); }
.tabl-content strong, .tabl-content b { color: var(--tabl-navy-deep); }
.tabl-content ul, .tabl-content ol { margin: 0 0 1.4em; padding: 0; list-style: none; }
.tabl-content li { position: relative; padding-left: 30px; margin: .45em 0; }
.tabl-content ul > li::before { content: ""; position: absolute; left: 8px; top: .72em; width: 8px; height: 8px; border-radius: 50%; background: var(--tabl-red); }
.tabl-content ol { counter-reset: tabl; }
.tabl-content ol > li { counter-increment: tabl; padding-left: 38px; }
.tabl-content ol > li::before { content: counter(tabl); position: absolute; left: 0; top: .15em; width: 26px; height: 26px; border-radius: 50%; background: var(--tabl-navy-deep); color: #fff; font-size: 13px; font-weight: 700; line-height: 26px; text-align: center; }
.tabl-content li > ul, .tabl-content li > ol { margin: .4em 0 0; }
.tabl-content blockquote { margin: 1.8em 0; padding: 24px 28px; border: 0; border-left: 4px solid var(--tabl-red); border-radius: 0 16px 16px 0; background: var(--tabl-soft); color: var(--tabl-navy-deep); font-size: 19px; font-weight: 600; font-style: normal; line-height: 1.6; quotes: none; }
.tabl-content blockquote::before { content: none; }
.tabl-content blockquote p:last-child { margin-bottom: 0; }
.tabl-content blockquote cite { display: block; margin-top: 10px; font-size: 14px; font-weight: 500; font-style: normal; color: var(--tabl-muted); }
.tabl-content img { max-width: 100%; height: auto; border-radius: 16px; }
.tabl-content figure, .tabl-content .wp-block-image { margin: 1.8em 0; }
.tabl-content figcaption, .tabl-content .wp-caption-text { margin-top: 10px; font-size: 14px; color: var(--tabl-muted); text-align: center; }
.tabl-content .wp-caption { max-width: 100%; }
.tabl-content .alignleft { float: left; margin: .3em 1.6em 1em 0; max-width: 50%; }
.tabl-content .alignright { float: right; margin: .3em 0 1em 1.6em; max-width: 50%; }
.tabl-content .aligncenter { margin-left: auto; margin-right: auto; text-align: center; }
.tabl-content::after { content: ""; display: table; clear: both; }
.tabl-content table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; font-size: 15px; line-height: 1.5; }
.tabl-content .wp-block-table, .tabl-content .tabl-table { margin: 1.8em 0; overflow-x: auto; border: 1px solid var(--tabl-line); border-radius: 14px; }
.tabl-content th, .tabl-content td { padding: 12px 16px; text-align: left; border: 0; border-bottom: 1px solid var(--tabl-line); vertical-align: top; }
.tabl-content thead th, .tabl-content table tr:first-child th { background: var(--tabl-navy-deep); color: #fff; font-weight: 700; }
.tabl-content tbody tr:nth-child(even) td { background: #fafbfc; }
.tabl-content tr:last-child td { border-bottom: 0; }
.tabl-content hr { border: 0; height: 1px; background: var(--tabl-line); margin: 2.4em 0; }
.tabl-content code { padding: 2px 6px; border-radius: 6px; background: var(--tabl-soft); font-size: .9em; }
.tabl-content pre { padding: 18px 20px; border-radius: 14px; background: var(--tabl-navy-deep); color: #e6e9f2; overflow-x: auto; font-size: 14px; }
.tabl-content pre code { background: none; padding: 0; color: inherit; }
.tabl-content iframe, .tabl-content video { max-width: 100%; border-radius: 16px; }
.tabl-content .wp-block-embed__wrapper { position: relative; }
.tabl-content .wp-block-embed.is-type-video .wp-block-embed__wrapper { aspect-ratio: 16 / 9; }
.tabl-content .wp-block-embed.is-type-video iframe { position: absolute; inset: 0; width: 100%; height: 100%; }
.tabl-content .wp-block-button__link { display: inline-block; padding: 13px 24px; border-radius: 999px; background: var(--tabl-red); color: #fff; text-decoration: none; }

@media (max-width: 1100px) {
	.tabl-layout { grid-template-columns: minmax(0, 1fr) 290px; gap: 36px; }
}
@media (max-width: 1000px) {
	.tabl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; }
	.tabl-feat { grid-template-columns: 1fr; }
	.tabl-feat-img { min-height: 0; aspect-ratio: 16 / 9; }
	.tabl-feat-body { padding: 28px 28px 30px; }
	.tabl-layout { grid-template-columns: 1fr; }
	.tabl-side { position: static; grid-template-columns: 1fr 1fr; align-items: start; }
	.tabl-side .tabl-toc { display: none; }
	.tabl-toc-top { display: block; }
	.tabl-share.is-side { display: none; }
	.tabl-toc ol { max-height: none; }
	.tabl-band { flex-direction: column; align-items: flex-start; }
}
@media (max-width: 760px) {
	.tabl-bar { flex-direction: column; align-items: stretch; }
	.tabl-chips { flex-wrap: nowrap; overflow-x: auto; margin: 0 -16px; padding: 0 16px 4px; scrollbar-width: none; }
	.tabl-chips::-webkit-scrollbar { display: none; }
	.tabl-side { grid-template-columns: 1fr; }
	.tabl-adjacent { grid-template-columns: 1fr; }
	.tabl-head { flex-direction: column; align-items: flex-start; }
}
@media (max-width: 600px) {
	.tabl-wrap { padding: 0 16px; }
	.tabl-section { padding-top: 32px; }
	.tabl-section.tabl-top { padding-top: 16px; }
	.tabl-section.tabl-list, .tabl-section.tabl-last { padding-bottom: 56px; }
	.tabl-hero { padding: 38px 20px 30px; border-radius: 18px; }
	.tabl-hero > p { font-size: 16px; }
	.tabl-post-hero { padding: 36px 20px 96px; }
	.tabl-post-meta { gap: 8px 16px; font-size: 13px; }
	.tabl .tabl-cover { margin-top: -70px; border-width: 4px; border-radius: 18px; aspect-ratio: 16 / 10; }
	.tabl-search { padding-left: 14px; }
	.tabl .tabl-search .tabl-btn { padding: 11px 16px; }
	.tabl-grid { grid-template-columns: 1fr; }
	.tabl-feat { border-radius: 18px; }
	.tabl-feat-body { padding: 22px 20px 24px; }
	.tabl-content { font-size: 16.5px; }
	.tabl-content > p:first-of-type { font-size: 17.5px; }
	.tabl-content .alignleft, .tabl-content .alignright { float: none; margin: 1.4em 0; max-width: 100%; }
	.tabl-band { padding: 32px 22px; border-radius: 18px; }
	.tabl-band .tabl-btns, .tabl-band .tabl-btn { width: 100%; }
	.tabl-share.is-foot { margin-left: 0; }
}
@media (prefers-reduced-motion: reduce) {
	.tabl * { transition: none !important; animation: none !important; }
}
</style>
<script id="ta-blog-js">
/* TransAsia blog: reading progress, table-of-contents highlight, copy link, scrollable tables. */
(function () {
	if (window.taBlogReady) { return; }
	window.taBlogReady = true;
	function ready(fn) { if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); } }
	ready(function () {
		var article = document.querySelector('.tabl-article');
		var bar = document.querySelector('.tabl-progress span');
		if (article && bar) {
			var tick = function () {
				var r = article.getBoundingClientRect();
				var total = r.height - window.innerHeight * 0.6;
				var p = total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 0;
				bar.style.width = (p * 100) + '%';
			};
			window.addEventListener('scroll', tick, { passive: true });
			window.addEventListener('resize', tick);
			tick();
		}

		/* Wrap bare tables so wide ones scroll on phones. */
		document.querySelectorAll('.tabl-content table').forEach(function (t) {
			if (t.parentNode.classList.contains('wp-block-table') || t.parentNode.classList.contains('tabl-table')) { return; }
			var w = document.createElement('div'); w.className = 'tabl-table';
			t.parentNode.insertBefore(w, t); w.appendChild(t);
		});

		/* Highlight the heading being read. */
		var links = document.querySelectorAll('.tabl-toc a');
		if (links.length && 'IntersectionObserver' in window) {
			var map = {};
			links.forEach(function (a) { var id = decodeURIComponent(a.getAttribute('href').slice(1)); (map[id] = map[id] || []).push(a); });
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting && map[e.target.id]) {
						links.forEach(function (a) { a.classList.remove('is-active'); });
						map[e.target.id].forEach(function (a) { a.classList.add('is-active'); });
					}
				});
			}, { rootMargin: '-110px 0px -65% 0px' });
			Object.keys(map).forEach(function (id) { var h = document.getElementById(id); if (h) { io.observe(h); } });
		}

		/* Copy link. */
		document.querySelectorAll('.tabl-copy').forEach(function (b) {
			b.addEventListener('click', function () {
				var url = b.getAttribute('data-url');
				var done = function () { b.classList.add('is-copied'); setTimeout(function () { b.classList.remove('is-copied'); }, 1600); };
				if (navigator.clipboard && window.isSecureContext) {
					navigator.clipboard.writeText(url).then(done, function () { window.prompt('Copy this link:', url); });
				} else {
					var t = document.createElement('textarea'); t.value = url; t.style.position = 'fixed'; t.style.opacity = '0';
					document.body.appendChild(t); t.select();
					try { document.execCommand('copy'); done(); } catch (e) {}
					document.body.removeChild(t);
				}
			});
		});
	});
})();
</script>
	<?php
	return ob_get_clean();
}
