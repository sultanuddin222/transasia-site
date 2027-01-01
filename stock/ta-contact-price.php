<?php
/**
 * TransAsia Autos: Contact for Price
 *
 * Some sellers on Goo-net list a car at a stand-in price (22,000,000 yen, 22,125,000 with fees)
 * instead of a real one, so very different cars all showed about US$136,000. For those cars the
 * USD price is left empty, and every car without a price says "Contact for Price".
 * Saved on the site by stock/deploy.py (Code Snippets). Undo: switch the snippet off, then press
 * "Refresh rate and prices" in the importer, or wait for its daily refresh.
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'ta_cfp_is_stand_in' ) ) :

/** Yen prices that are stand-ins, not real prices. */
function ta_cfp_yen() {
	return array( 22125000 );
}

function ta_cfp_is_stand_in( $id ) {
	return in_array( (int) get_post_meta( $id, 'price_fob_jpy', true ), ta_cfp_yen(), true );
}

// Import and daily refresh: do not write the worked-out stand-in price. A price typed in by hand is kept.
add_filter( 'update_post_metadata', function ( $check, $id, $key, $value ) {
	if ( 'price_usd' !== $key || ! $value || null !== $check || ! class_exists( 'TGI_Importer' ) || ! ta_cfp_is_stand_in( $id ) ) {
		return $check;
	}
	$jpy = (int) get_post_meta( $id, 'price_fob_jpy', true );
	if ( (int) $value !== (int) TGI_Importer::usd_price( $jpy ) ) {
		return $check;
	}
	update_post_meta( $id, 'price_usd', '' );
	return true;
}, 10, 4 );

// The importer's words for a car without a price.
add_filter( 'esc_html', function ( $text ) {
	return 'Ask for price' === $text ? 'Contact for Price' : $text;
} );

// Once: clear the price on cars that already have it, then clear the page cache.
add_action( 'init', function () {
	$ver = '1.0.0|' . implode( ',', ta_cfp_yen() );
	if ( get_option( 'ta_cfp_version' ) === $ver ) {
		return;
	}
	update_option( 'ta_cfp_version', $ver );
	$ids = get_posts( array(
		'post_type'      => 'vehicle',
		'post_status'    => 'any',
		'fields'         => 'ids',
		'posts_per_page' => 500,
		'meta_query'     => array( array( 'key' => 'price_fob_jpy', 'value' => array_map( 'strval', ta_cfp_yen() ), 'compare' => 'IN' ) ),
	) );
	foreach ( $ids as $id ) {
		if ( ! get_post_meta( $id, 'lock_fields', true ) ) {
			update_post_meta( $id, 'price_usd', '' );
		}
	}
	do_action( 'litespeed_purge_all' );
}, 99 );

endif;
