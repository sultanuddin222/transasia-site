<?php
/**
 * Car page: gallery on the left, sticky navy info panel on the right, full details, similar cars.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$id      = get_the_ID();
	$m       = function ( $k ) use ( $id ) {
		return get_post_meta( $id, $k, true );
	};
	$gallery = TGI_Frontend::gallery( $id );
	$make    = TGI_Frontend::make_name( $id );
	$model   = TGI_Frontend::term_name( $id, 'vehicle_make', true );
	$fuel    = TGI_Frontend::term_name( $id, 'vehicle_fuel' );
	$gear    = TGI_Frontend::term_name( $id, 'vehicle_transmission' );
	$steer   = TGI_Frontend::term_name( $id, 'vehicle_steering' );
	$body    = TGI_Frontend::term_name( $id, 'vehicle_body' );
	$km      = $m( 'mileage_km' );
	$km_txt  = '' !== $km ? number_format( (int) $km ) . ' km' : '';
	$cc      = $m( 'engine_cc' ) ? number_format( (int) $m( 'engine_cc' ) ) . ' cc' : '';
	$reg     = ( $m( 'reg_month' ) ? str_pad( $m( 'reg_month' ), 2, '0', STR_PAD_LEFT ) . '.' : '' ) . $m( 'year' );
	$wa      = TGI_Frontend::whatsapp_link( $id );
	$email   = TGI_Settings::get( 'enquiry_email' );
	$archive = get_post_type_archive_link( TGI_Post_Type::PT );
	$features = array_filter( array_map( 'trim', explode( "\n", (string) $m( 'features' ) ) ) );

	$desc = array_filter(
		array(
			'Grade'        => $m( 'grade' ),
			'Reg. (M/Y)'   => $reg,
			'Year'         => $m( 'year' ),
			'Engine'       => $cc,
			'Fuel'         => $fuel,
			'Transmission' => $gear,
			'Drive'        => $m( 'drive' ),
			'Doors'        => $m( 'doors' ),
			'Steering'     => $steer,
			'Colour'       => $m( 'colour' ),
		)
	);
	$full = array_filter(
		array(
			'Make'           => $make,
			'Model'          => $model,
			'Year'           => $m( 'year' ),
			'Mileage'        => $km_txt,
			'Fuel'           => $fuel,
			'Transmission'   => $gear,
			'Engine'         => $cc,
			'Drive type'     => $m( 'drive' ),
			'Steering'       => $steer,
			'Colour'         => $m( 'colour' ),
			'Doors'          => $m( 'doors' ),
			'Body type'      => $body,
			'Chassis no.'    => $m( 'chassis' ),
			'Model code'     => $m( 'model_code' ),
			'Repair history' => $m( 'repair_history' ),
			'Condition'      => 'Used',
			'Origin'         => 'Japan',
			'Stock code'     => $m( 'source_stock_id' ),
		)
	);
	?>
	<main class="tgi tgi-single">
		<div class="tgi-wrap">
			<nav class="tgi-crumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
				<a href="<?php echo esc_url( $archive ); ?>">Inventory</a> /
				<?php if ( $make ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'make', sanitize_title( $make ), $archive ) ); ?>"><?php echo esc_html( $make ); ?></a> /
				<?php endif; ?>
				<span><?php the_title(); ?></span>
			</nav>

			<div class="tgi-single-top">
				<div class="tgi-gallery" data-count="<?php echo count( $gallery ); ?>">
					<div class="tgi-gallery-main">
						<?php foreach ( $gallery as $i => $att ) : ?>
							<img class="tgi-slide<?php echo 0 === $i ? ' is-active' : ''; ?>" src="<?php echo esc_url( wp_get_attachment_image_url( $att, 'large' ) ); ?>" alt="<?php echo esc_attr( get_the_title() . ' photo ' . ( $i + 1 ) ); ?>" <?php echo $i ? 'loading="lazy"' : ''; ?>>
						<?php endforeach; ?>
						<?php if ( ! $gallery ) : ?>
							<div class="tgi-noimg tgi-noimg-lg"></div>
						<?php endif; ?>
						<?php if ( count( $gallery ) > 1 ) : ?>
							<button type="button" class="tgi-nav tgi-prev" aria-label="Previous photo">&lsaquo;</button>
							<button type="button" class="tgi-nav tgi-next" aria-label="Next photo">&rsaquo;</button>
							<span class="tgi-counter"><b>1</b> / <?php echo count( $gallery ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( count( $gallery ) > 1 ) : ?>
						<div class="tgi-thumbs">
							<?php foreach ( $gallery as $i => $att ) : ?>
								<button type="button" class="tgi-thumb<?php echo 0 === $i ? ' is-active' : ''; ?>" data-index="<?php echo (int) $i; ?>">
									<img src="<?php echo esc_url( wp_get_attachment_image_url( $att, 'medium' ) ); ?>" alt="" loading="lazy">
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<aside class="tgi-panel">
					<span class="tgi-tag"><?php echo esc_html( $body ? $body : 'Cars' ); ?></span>
					<h1><?php the_title(); ?></h1>
					<div class="tgi-panel-meta">
						<span class="tgi-pill">&#10003; Used</span>
						<span>Japan</span>
						<?php if ( $m( 'source_stock_id' ) ) : ?>
							<span>Stock <?php echo esc_html( $m( 'source_stock_id' ) ); ?></span>
						<?php endif; ?>
					</div>
					<div class="tgi-panel-price"><?php echo esc_html( TGI_Frontend::price_html( $id ) ); ?></div>
					<div class="tgi-keyfacts">
						<div><small>Year</small><?php echo esc_html( $m( 'year' ) ? $m( 'year' ) : '—' ); ?></div>
						<div><small>Mileage</small><?php echo esc_html( $km_txt ? $km_txt : '—' ); ?></div>
						<div><small>Fuel</small><?php echo esc_html( $fuel ? $fuel : '—' ); ?></div>
						<div><small>Gearbox</small><?php echo esc_html( $gear ? $gear : '—' ); ?></div>
					</div>
					<?php if ( $wa ) : ?>
						<a class="tgi-btn tgi-btn-red tgi-btn-block" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">Enquire on WhatsApp</a>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<a class="tgi-btn tgi-btn-ghost tgi-btn-block" href="<?php echo esc_url( 'mailto:' . $email . '?subject=' . rawurlencode( 'Enquiry: ' . get_the_title() . ' (Stock ' . $m( 'source_stock_id' ) . ')' ) . '&body=' . rawurlencode( get_permalink() ) ); ?>">Send an enquiry</a>
					<?php endif; ?>

					<details class="tgi-acc" open>
						<summary>Product description</summary>
						<ul class="tgi-desc">
							<?php foreach ( $desc as $label => $val ) : ?>
								<li><?php echo esc_html( $label ); ?>: <?php echo esc_html( $val ); ?></li>
							<?php endforeach; ?>
						</ul>
						<?php if ( get_the_content() ) : ?>
							<div class="tgi-content"><?php the_content(); ?></div>
						<?php endif; ?>
					</details>
					<details class="tgi-acc">
						<summary>Payment</summary>
						<p>Price shown is FOB Japan in US dollars. Contact us for a CIF quote to your port. We accept bank transfer (T/T).</p>
					</details>
					<details class="tgi-acc">
						<summary>Documents you receive</summary>
						<p>Export certificate, bill of lading, commercial invoice, and inspection certificate where required by your country.</p>
					</details>
				</aside>
			</div>

			<section class="tgi-details">
				<span class="tgi-eyebrow">Specification</span>
				<h2>Full details</h2>
				<dl class="tgi-spec">
					<?php foreach ( $full as $label => $val ) : ?>
						<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $val ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<?php if ( $features ) : ?>
					<h3>Features</h3>
					<ul class="tgi-features">
						<?php foreach ( $features as $feat ) : ?>
							<li><?php echo esc_html( $feat ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>

			<?php
			$model_terms = wp_get_post_terms( $id, 'vehicle_make', array( 'fields' => 'ids' ) );
			$similar     = new WP_Query(
				array(
					'post_type'      => TGI_Post_Type::PT,
					'posts_per_page' => 3,
					'post__not_in'   => array( $id ),
					'no_found_rows'  => true,
					'tax_query'      => $model_terms ? array( array( 'taxonomy' => 'vehicle_make', 'terms' => $model_terms ) ) : array(),
				)
			);
			if ( $similar->have_posts() ) :
				?>
				<section class="tgi-similar">
					<div class="tgi-section-head">
						<div><span class="tgi-eyebrow">Similar stock</span><h2>You may also like</h2></div>
						<a class="tgi-btn tgi-btn-navy" href="<?php echo esc_url( $archive ); ?>">View all cars &rarr;</a>
					</div>
					<div class="tgi-grid">
						<?php
						while ( $similar->have_posts() ) {
							$similar->the_post();
							TGI_Frontend::card( get_the_ID() );
						}
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>
		</div>

		<?php if ( $wa ) : ?>
			<a class="tgi-wa-float" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
				<svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.7a10.7 10.7 0 0 1-5.5-1.5l-.4-.2-3.9 1 1-3.8-.3-.4A10.7 10.7 0 1 1 16 26.7zm5.9-8c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.8 8.8 0 0 1-4.4-3.8c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8 1 3.9.8a3.3 3.3 0 0 0 2.2-1.5 2.7 2.7 0 0 0 .2-1.5c-.1-.1-.3-.2-.6-.4z"/></svg>
			</a>
		<?php endif; ?>
	</main>
	<?php
	// Schema.org data so search engines can show price and mileage.
	$schema = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'Car',
		'name'          => get_the_title(),
		'brand'         => $make,
		'model'         => $model,
		'vehicleModelDate' => (string) $m( 'year' ),
		'mileageFromOdometer' => $km ? array( '@type' => 'QuantitativeValue', 'value' => (int) $km, 'unitCode' => 'KMT' ) : null,
		'fuelType'      => $fuel,
		'vehicleTransmission' => $gear,
		'color'         => $m( 'colour' ),
		'image'         => $gallery ? wp_get_attachment_image_url( $gallery[0], 'large' ) : null,
		'url'           => get_permalink(),
		'offers'        => $m( 'price_usd' ) ? array( '@type' => 'Offer', 'price' => (int) $m( 'price_usd' ), 'priceCurrency' => 'USD', 'availability' => 'https://schema.org/InStock' ) : null,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $schema ) ) . '</script>';
endwhile;

get_footer();
