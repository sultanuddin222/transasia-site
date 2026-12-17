<?php
/**
 * One vehicle card. Expects $post_id.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$img   = TGI_Frontend::card_image( $post_id );
$link  = get_permalink( $post_id );
$fuel  = TGI_Frontend::term_name( $post_id, 'vehicle_fuel' );
$gear  = TGI_Frontend::term_name( $post_id, 'vehicle_transmission' );
$km    = get_post_meta( $post_id, 'mileage_km', true );
$body  = TGI_Frontend::term_name( $post_id, 'vehicle_body' );
?>
<article class="tgi-card">
	<a class="tgi-card-img" href="<?php echo esc_url( $link ); ?>">
		<?php if ( $img ) : ?>
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" loading="lazy">
		<?php else : ?>
			<span class="tgi-noimg" aria-hidden="true"></span>
		<?php endif; ?>
	</a>
	<div class="tgi-card-body">
		<span class="tgi-tag"><?php echo esc_html( $body ? $body : 'Cars' ); ?></span>
		<h3 class="tgi-card-title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
		<div class="tgi-card-loc">Japan</div>
		<ul class="tgi-card-specs">
			<li><small>Fuel</small><?php echo esc_html( $fuel ? $fuel : '—' ); ?></li>
			<li><small>Gear</small><?php echo esc_html( $gear ? $gear : '—' ); ?></li>
			<li><small>Kilometers</small><?php echo $km !== '' ? esc_html( number_format( (int) $km ) . ' km' ) : '—'; ?></li>
		</ul>
		<div class="tgi-card-foot">
			<span class="tgi-price"><?php echo esc_html( TGI_Frontend::price_html( $post_id ) ); ?></span>
			<a class="tgi-more" href="<?php echo esc_url( $link ); ?>">View details &rarr;</a>
		</div>
	</div>
</article>
