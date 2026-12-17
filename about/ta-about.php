<?php
/**
 * TransAsia Autos: ABOUT US snippet  ->  [ta_about] shortcode for the About Us page
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Shortcodes (drop into an Elementor "Shortcode" widget in a Full Width section with 0 padding):
 *   [ta_about]                 the whole page: hero, about, live stock numbers, our business, global vision,
 *                              find your vehicle, why choose us + commitment + contact, testimonials
 *                              (testimonials="no" leaves the reviews out)
 *   [ta_about_testimonials]    the reviews slider on its own
 *
 * All texts are in ta_about_config() below. The stock numbers are live from the Goo-net Importer
 * (post type "vehicle") and are hidden when they are 0, so nothing on the page is made up.
 * Works on its own: it does not need the homepage snippet.
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * ===================================================================== */
function ta_about_config() {
	return array(
		// Hero
		'hero_eyebrow'   => 'About us',
		'hero_title'     => 'Trusted source for quality <span>Japanese used vehicles</span>',
		'hero_text'      => 'We help customers around the world find reliable Japanese used cars through a transparent, efficient, and hassle-free export process.',

		// About us
		'about_eyebrow'  => 'TransAsia Autos Pte. Ltd.',
		'about_title'    => 'Your trusted partner in <span>global automobile trading</span>',
		'about_text'     => array(
			'TransAsia Autos Pte. Ltd. is a Singapore-based automobile trading company focused on the international trade, sourcing, and export of quality vehicles. We aim to connect vehicle buyers and sellers across international markets by providing reliable sourcing solutions, transparent business practices, and professional export coordination.',
			'With a focus on the global automotive market, we strive to make international vehicle trading straightforward, efficient, and dependable for individual buyers, automotive dealers, and business partners.',
		),
		// Photo next to the text. '' = the photo of the newest car in stock (changes as the importer runs).
		'about_image'    => '',

		// Live numbers row (only numbers above 0 are shown). Set to false to hide the row.
		'show_stats'     => true,

		// Our business
		'business_title' => 'Our business',
		'business_text'  => 'We specialize in international automobile trading and export services, helping customers source vehicles that meet their requirements, preferences, and budgets. Our business operations are designed to support smooth coordination between suppliers, buyers, shipping partners, and other stakeholders involved in cross-border vehicle transactions.',
		'business'       => array(
			// icon (search, globe, handshake, file, ship, briefcase), title, text
			array( 'search', 'Vehicle Sourcing', 'Assisting customers in finding vehicles according to their specifications and requirements.' ),
			array( 'globe', 'International Vehicle Exports', 'Coordinating vehicle export transactions for overseas customers and business partners.' ),
			array( 'handshake', 'Global Trade Partnerships', 'Building long-term relationships with automobile dealers, suppliers, and distributors across international markets.' ),
			array( 'file', 'Export Documentation', 'Coordinating relevant commercial invoices, shipping documents, and export-related paperwork.' ),
			array( 'ship', 'Shipping Coordination', 'Working with shipping and logistics partners to facilitate the transportation of vehicles to destination ports.' ),
			array( 'briefcase', 'Business-to-Business Trading', 'Supporting automobile traders and dealers seeking reliable international sourcing and supply partners.' ),
		),

		// Our global vision
		'vision_title'   => 'Our global vision',
		'vision_text'    => array(
			'At TransAsia Autos Pte. Ltd., our vision is to establish a trusted presence in the international automotive trading industry by connecting markets, strengthening business relationships, and delivering dependable service throughout the vehicle sourcing and export process.',
			'We aim to expand our international network and develop sustainable partnerships across Asia, Africa, the Caribbean, and other emerging automotive markets.',
		),
		'vision_markets' => array( 'Asia', 'Africa', 'The Caribbean', 'Emerging markets' ),

		// Find the perfect vehicle
		'find_eyebrow'   => 'Quality Japanese vehicle exports',
		'find_title'     => 'Find the perfect Japanese vehicle for your needs',
		'find_text'      => 'Whether you’re looking for a family sedan, SUV, pickup truck, commercial vehicle, or luxury car, Trans Asia Autos Pte Ltd offers access to a wide selection of quality Japanese used vehicles sourced from trusted auctions and suppliers.',
		'find_cards'     => array(
			array( 'What we do', 'We specialize in sourcing and exporting high-quality Japanese used vehicles to customers around the world. From compact cars and SUVs to commercial vehicles, we provide reliable automotive solutions with competitive pricing and professional support.' ),
			array( 'Why choose us', 'Every vehicle is carefully selected from trusted Japanese auctions and suppliers. With transparent transactions, export documentation, and dependable worldwide shipping, we make importing your next vehicle simple, secure, and hassle-free.' ),
		),

		// Why choose TransAsia Autos (navy panel)
		'why_title'      => 'Why choose <span>TransAsia Autos?</span>',
		'why_text'       => 'Connecting automotive markets worldwide.',
		'why'            => array(
			array( 'International Market Focus', 'Connecting vehicle suppliers and customers across borders.' ),
			array( 'Customer-Oriented Service', 'Understanding individual requirements and providing tailored sourcing assistance.' ),
			array( 'Professional Coordination', 'Supporting communication and coordination throughout the transaction and shipping process.' ),
			array( 'Transparent Business Practices', 'Promoting clear communication and professional dealings with customers and partners.' ),
			array( 'Long-Term Partnerships', 'Building lasting relationships based on trust, reliability, and mutual growth.' ),
		),

		// Our commitment + get in touch (bottom of the navy panel)
		'commit_title'   => 'Our commitment',
		'commit_text'    => 'We believe successful international automobile trading is built on trust, communication, and dependable service. Our commitment is to work closely with customers and business partners, provide clear transaction updates, and coordinate each stage of the sourcing and export process as professionally as possible.',
		'touch_title'    => 'Get in touch',
		'touch_text'     => 'Whether you are looking to source a vehicle, explore international automobile trading opportunities, or establish a business partnership, TransAsia Autos Pte. Ltd. welcomes your inquiry.',

		// Contact
		'company'        => 'TransAsia Autos Pte. Ltd.',
		'address'        => '111 North Bridge Road, #08-16, Peninsula Plaza, Singapore 179098',
		'phone'          => '+6592357667',
		'phone_label'    => '+65 9235 7667',
		'whatsapp'       => '6592357667', // digits only. '' = hide the WhatsApp button
		'email'          => 'support@transasiaautos.com',
		'contact_url'    => '', // '' = the page with slug contact-us (or contact)
		'stock_url'      => '', // '' = the vehicle stock list

		// Testimonials (real reviews from the old About page). rating is optional (1-5, 0 = no stars).
		'testimonials_title' => 'What our clients say',
		'testimonials_text'  => 'Feedback from buyers who imported their vehicles with us.',
		'testimonials'       => array(
			array(
				'name'   => 'Michael Anderson',
				'place'  => 'Automotive Dealer, Kenya',
				'rating' => 0,
				'text'   => 'Purchasing a vehicle through Trans Asia Autos PTE LTD was a seamless experience. The team kept us informed throughout the process, the vehicle matched the description perfectly, and shipping was completed on schedule. We highly recommend them for anyone looking to import quality Japanese used cars.',
				'photo'  => '',
			),
			array(
				'name'   => 'Peter Bowman',
				'place'  => 'Edison, New Castle',
				'rating' => 0,
				'text'   => 'Bought a BMW 7 Series to UK. Unit received in perfect condition. Though there was some delay from the shipping line, overall experience is satisfactory.',
				'photo'  => '',
			),
		),

		'cache_minutes'  => 30,
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_about', 'ta_about_sc' );
add_shortcode( 'ta_about_testimonials', 'ta_about_sc_testimonials' );

// Clear the cached numbers whenever a car is saved or deleted.
add_action( 'save_post_vehicle', 'ta_about_flush' );
add_action( 'deleted_post', 'ta_about_flush' );
add_action( 'trashed_post', 'ta_about_flush' );
function ta_about_flush() {
	delete_transient( 'ta_about_data' );
}

/** Live numbers from the importer: cars in stock, makes, models, added this week, newest car photo. */
function ta_about_data() {
	$cached = get_transient( 'ta_about_data' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$d = array( 'total' => 0, 'makes' => 0, 'models' => 0, 'week' => 0, 'image' => '', 'image_alt' => '' );
	if ( ! post_type_exists( 'vehicle' ) ) {
		return $d;
	}
	$counts     = wp_count_posts( 'vehicle' );
	$d['total'] = isset( $counts->publish ) ? (int) $counts->publish : 0;

	if ( taxonomy_exists( 'vehicle_make' ) ) {
		$terms = get_terms( array( 'taxonomy' => 'vehicle_make', 'hide_empty' => true, 'fields' => 'id=>parent' ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $parent ) {
				$parent ? $d['models']++ : $d['makes']++;
			}
		}
	}

	$week = new WP_Query( array(
		'post_type'      => 'vehicle',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'date_query'     => array( array( 'after' => '7 days ago' ) ),
	) );
	$d['week'] = (int) $week->found_posts;

	$newest = get_posts( array(
		'post_type'   => 'vehicle',
		'numberposts' => 1,
		'meta_key'    => '_thumbnail_id', // phpcs:ignore
		'fields'      => 'ids',
	) );
	if ( $newest ) {
		$d['image']     = (string) get_the_post_thumbnail_url( $newest[0], 'large' );
		$d['image_alt'] = get_the_title( $newest[0] );
	}

	$c = ta_about_config();
	set_transient( 'ta_about_data', $d, max( 1, (int) $c['cache_minutes'] ) * MINUTE_IN_SECONDS );
	return $d;
}

function ta_about_stock_url() {
	$c = ta_about_config();
	if ( $c['stock_url'] ) {
		return $c['stock_url'];
	}
	$u = post_type_exists( 'vehicle' ) ? get_post_type_archive_link( 'vehicle' ) : '';
	return $u ? $u : home_url( '/cars/' );
}

function ta_about_contact_url() {
	$c = ta_about_config();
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

/** Allows only <span>, <b>, <br> in titles (for the red accent). */
function ta_about_t( $s ) {
	return wp_kses( $s, array( 'span' => array(), 'b' => array(), 'br' => array() ) );
}

function ta_about_icon( $name ) {
	$p = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'handshake' => '<path d="m11 17 2 2a1 1 0 0 0 1.4-1.4"/><path d="m14 14 2.5 2.5a1 1 0 0 0 1.4-1.4l-3.9-3.9a2 2 0 0 0-2.8 0l-.9.9a1.4 1.4 0 0 1-2-2l2.8-2.8a4.2 4.2 0 0 1 5.3-.5l.6.4a3 3 0 0 0 2.1.4L21 7"/><path d="m21 3 1 11h-2M3 3 2 14l6.5 6.5a1 1 0 0 0 1.4-1.4M3 4h8"/>',
		'file'      => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/>',
		'ship'      => '<path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1s1.2 1 2.5 1c2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.4 18 21 12.4a1 1 0 0 0-.7-1.3L12 9 3.7 11.1a1 1 0 0 0-.7 1.3L4.6 18M12 9V3M8 5h8v5"/>',
		'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/>',
		'pin'       => '<path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'phone'     => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'chat'      => '<path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.7A8.4 8.4 0 1 1 21 11.5z"/>',
		'car'       => '<path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5M3 12h18"/>',
		'check'     => '<path d="m5 12 5 5L20 7"/>',
	);
	return '<svg class="taab-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

function ta_about_eyebrow( $text ) {
	return '<span class="taab-eyebrow">' . esc_html( $text ) . '</span>';
}

/** Wraps output, adds the CSS/JS once, strips whitespace between tags so auto-<p> cannot break it. */
function ta_about_out( $html ) {
	return trim( preg_replace( '/>\s+</', '><', '<div class="taab">' . ta_about_assets() . $html . '</div>' ) );
}

/* ---------------------------------------------------------------- Page */

function ta_about_sc( $atts = array() ) {
	$a = shortcode_atts( array( 'testimonials' => 'yes' ), $atts, 'ta_about' );
	$c = ta_about_config();
	$d = ta_about_data();
	$n = 'number_format_i18n';

	$img     = $c['about_image'] ? $c['about_image'] : $d['image'];
	$img_alt = $c['about_image'] ? $c['company'] : $d['image_alt'];

	$stats = array();
	if ( $c['show_stats'] ) {
		foreach ( array(
			array( $d['total'], 'Vehicles in stock', true ),
			array( $d['week'], 'Added in the last 7 days', true ),
			array( $d['makes'], 'Makes to choose from', false ),
			array( $d['models'], 'Models available', false ),
		) as $s ) {
			if ( $s[0] > 0 ) {
				$stats[] = $s;
			}
		}
	}

	$tel  = preg_replace( '/[^0-9+]/', '', $c['phone'] );
	ob_start();
	?>
	<section class="taab-section taab-top"><div class="taab-wrap">
		<div class="taab-hero">
			<nav class="taab-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span>/</span><span aria-current="page">About Us</span></nav>
			<?php echo ta_about_eyebrow( $c['hero_eyebrow'] ); ?>
			<h1><?php echo ta_about_t( $c['hero_title'] ); ?></h1>
			<p><?php echo esc_html( $c['hero_text'] ); ?></p>
		</div>
	</div></section>

	<section class="taab-section"><div class="taab-wrap">
		<div class="taab-story">
			<div class="taab-story-copy">
				<?php echo ta_about_eyebrow( $c['about_eyebrow'] ); ?>
				<h2><?php echo ta_about_t( $c['about_title'] ); ?></h2>
				<?php foreach ( (array) $c['about_text'] as $para ) : ?>
					<p><?php echo esc_html( $para ); ?></p>
				<?php endforeach; ?>
				<div class="taab-btns">
					<a class="taab-btn taab-btn-red" href="<?php echo esc_url( ta_about_stock_url() ); ?>">Browse our stock<?php echo ta_about_icon( 'arrow' ); ?></a>
					<a class="taab-btn taab-btn-line" href="<?php echo esc_url( ta_about_contact_url() ); ?>">Contact us</a>
				</div>
			</div>
			<div class="taab-story-media<?php echo $img ? '' : ' is-empty'; ?>">
				<?php if ( $img ) : ?>
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy">
				<?php else : ?>
					<span class="taab-media-ph"><?php echo ta_about_icon( 'car' ); ?><b>Japanese used vehicles</b><small>Sourced, documented and shipped worldwide</small></span>
				<?php endif; ?>
				<?php if ( $d['total'] > 0 ) : ?>
					<a class="taab-live" href="<?php echo esc_url( ta_about_stock_url() ); ?>"><strong><i></i><?php echo esc_html( $n( $d['total'] ) ); ?></strong><small>Vehicles in stock right now</small></a>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $stats ) : ?>
			<div class="taab-stats" style="--cols:<?php echo (int) count( $stats ); ?>">
				<?php foreach ( $stats as $s ) : ?>
					<div><strong><?php echo $s[2] ? '<i></i>' : ''; ?><?php echo esc_html( $n( $s[0] ) ); ?></strong><span><?php echo esc_html( $s[1] ); ?></span></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div></section>

	<section class="taab-section is-grey"><div class="taab-wrap">
		<div class="taab-head">
			<?php echo ta_about_eyebrow( 'What we offer' ); ?>
			<h2><?php echo ta_about_t( $c['business_title'] ); ?></h2>
			<p><?php echo esc_html( $c['business_text'] ); ?></p>
		</div>
		<div class="taab-biz">
			<?php foreach ( (array) $c['business'] as $b ) : ?>
				<div class="taab-biz-card">
					<span class="taab-biz-ico"><?php echo ta_about_icon( $b[0] ); ?></span>
					<h3><?php echo esc_html( $b[1] ); ?></h3>
					<p><?php echo esc_html( $b[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div></section>

	<section class="taab-section"><div class="taab-wrap">
		<div class="taab-vision">
			<div>
				<?php echo ta_about_eyebrow( 'Where we are going' ); ?>
				<h2><?php echo ta_about_t( $c['vision_title'] ); ?></h2>
			</div>
			<div>
				<?php foreach ( (array) $c['vision_text'] as $para ) : ?>
					<p><?php echo esc_html( $para ); ?></p>
				<?php endforeach; ?>
				<?php if ( $c['vision_markets'] ) : ?>
					<ul class="taab-markets">
						<?php foreach ( (array) $c['vision_markets'] as $m ) : ?>
							<li><?php echo ta_about_icon( 'globe' ); ?><?php echo esc_html( $m ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div></section>

	<section class="taab-section is-grey"><div class="taab-wrap">
		<div class="taab-find">
			<div class="taab-find-copy">
				<?php echo ta_about_eyebrow( $c['find_eyebrow'] ); ?>
				<h2><?php echo ta_about_t( $c['find_title'] ); ?></h2>
				<p><?php echo esc_html( $c['find_text'] ); ?></p>
				<div class="taab-btns">
					<a class="taab-btn taab-btn-navy" href="<?php echo esc_url( ta_about_stock_url() ); ?>"><?php echo $d['total'] > 0 ? esc_html( 'View all ' . $n( $d['total'] ) . ' vehicles' ) : 'View our stock'; ?><?php echo ta_about_icon( 'arrow' ); ?></a>
				</div>
			</div>
			<div class="taab-find-cards">
				<?php foreach ( (array) $c['find_cards'] as $i => $f ) : ?>
					<div class="taab-find-card">
						<span class="taab-find-ico"><?php echo ta_about_icon( $i ? 'check' : 'car' ); ?></span>
						<h3><?php echo esc_html( $f[0] ); ?></h3>
						<p><?php echo esc_html( $f[1] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div></section>

	<section class="taab-section"><div class="taab-wrap">
		<div class="taab-panel">
			<div class="taab-panel-head">
				<div>
					<?php echo ta_about_eyebrow( 'Why work with us' ); ?>
					<h2><?php echo ta_about_t( $c['why_title'] ); ?></h2>
				</div>
				<?php if ( $c['why_text'] ) : ?><p><?php echo esc_html( $c['why_text'] ); ?></p><?php endif; ?>
			</div>
			<div class="taab-why">
				<?php foreach ( (array) $c['why'] as $i => $w ) : ?>
					<div class="taab-why-card">
						<span class="taab-num"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h3><?php echo esc_html( $w[0] ); ?></h3>
						<p><?php echo esc_html( $w[1] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="taab-commit">
				<div class="taab-commit-copy">
					<?php echo ta_about_eyebrow( $c['commit_title'] ); ?>
					<p class="taab-commit-text"><?php echo esc_html( $c['commit_text'] ); ?></p>
					<h3><?php echo esc_html( $c['touch_title'] ); ?></h3>
					<p><?php echo esc_html( $c['touch_text'] ); ?></p>
					<div class="taab-btns">
						<a class="taab-btn taab-btn-red" href="<?php echo esc_url( ta_about_contact_url() ); ?>">Send an inquiry<?php echo ta_about_icon( 'arrow' ); ?></a>
						<?php if ( $c['whatsapp'] ) : ?>
							<a class="taab-btn taab-btn-ghost" href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $c['whatsapp'] ) ); ?>" target="_blank" rel="noopener"><?php echo ta_about_icon( 'chat' ); ?>WhatsApp</a>
						<?php endif; ?>
					</div>
				</div>
				<div class="taab-contact">
					<div class="taab-contact-card is-wide">
						<span class="taab-contact-ico"><?php echo ta_about_icon( 'pin' ); ?></span>
						<span><small>Registered office</small><b><?php echo esc_html( $c['company'] ); ?></b><em><?php echo esc_html( $c['address'] ); ?></em></span>
					</div>
					<a class="taab-contact-card" href="<?php echo esc_url( 'tel:' . $tel ); ?>">
						<span class="taab-contact-ico"><?php echo ta_about_icon( 'phone' ); ?></span>
						<span><small>Phone</small><b><?php echo esc_html( $c['phone_label'] ? $c['phone_label'] : $c['phone'] ); ?></b></span>
					</a>
					<a class="taab-contact-card" href="<?php echo esc_url( 'mailto:' . $c['email'] ); ?>">
						<span class="taab-contact-ico"><?php echo ta_about_icon( 'mail' ); ?></span>
						<span><small>Email</small><b><?php echo esc_html( $c['email'] ); ?></b></span>
					</a>
				</div>
			</div>
		</div>
	</div></section>
	<?php
	$html = ob_get_clean();
	if ( 'no' !== strtolower( $a['testimonials'] ) ) {
		$html .= ta_about_testimonials_html();
	}
	return ta_about_out( $html );
}

/* ---------------------------------------------------------------- Testimonials */

function ta_about_sc_testimonials() {
	return ta_about_out( ta_about_testimonials_html() );
}

function ta_about_avatar( $t ) {
	if ( ! empty( $t['photo'] ) ) {
		return '<span class="taab-avatar"><img src="' . esc_url( $t['photo'] ) . '" alt="" loading="lazy"></span>';
	}
	$w = preg_split( '/\s+/', trim( $t['name'] ) );
	$i = strtoupper( substr( $w[0], 0, 1 ) . ( count( $w ) > 1 ? substr( end( $w ), 0, 1 ) : '' ) );
	return '<span class="taab-avatar" aria-hidden="true">' . esc_html( $i ) . '</span>';
}

function ta_about_stars( $n ) {
	if ( $n < 1 ) {
		return '';
	}
	$s = '';
	for ( $i = 1; $i <= 5; $i++ ) {
		$s .= '<svg viewBox="0 0 24 24" class="' . ( $i <= $n ? 'on' : '' ) . '" aria-hidden="true"><path d="m12 2 3 6.6 7.2.7-5.4 4.8 1.6 7.1L12 17.5 5.6 21.2l1.6-7.1L1.8 9.3 9 8.6z"/></svg>';
	}
	return '<span class="taab-stars" role="img" aria-label="' . esc_attr( $n . ' out of 5 stars' ) . '">' . $s . '</span>';
}

function ta_about_testimonials_html() {
	$c     = ta_about_config();
	$items = array();
	foreach ( (array) $c['testimonials'] as $t ) {
		if ( ! empty( $t['name'] ) && ! empty( $t['text'] ) ) {
			$t       = $t + array( 'place' => '', 'photo' => '', 'rating' => 0 );
			$t['rating'] = max( 0, min( 5, (int) $t['rating'] ) );
			$items[] = $t;
		}
	}
	if ( ! $items ) {
		return '';
	}
	$uid   = 'taab-t' . wp_unique_id();
	$quote = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.6 6C6.5 7.4 4.5 10 4.5 13.6V18h6v-6H7.6c.2-2 1.4-3.5 3.3-4.4zm9 0c-3.1 1.4-5.1 4-5.1 7.6V18h6v-6h-2.9c.2-2 1.4-3.5 3.3-4.4z"/></svg>';
	$many  = count( $items ) > 1;
	ob_start();
	?>
	<section class="taab-section is-grey taab-testi-sec"><div class="taab-wrap">
		<div class="taab-head">
			<?php echo ta_about_eyebrow( 'Testimonials' ); ?>
			<h2><?php echo ta_about_t( $c['testimonials_title'] ); ?></h2>
			<?php if ( $c['testimonials_text'] ) : ?><p><?php echo esc_html( $c['testimonials_text'] ); ?></p><?php endif; ?>
		</div>
		<div class="taab-testi<?php echo $many ? '' : ' is-single'; ?>" id="<?php echo esc_attr( $uid ); ?>">
			<div class="taab-testi-feature">
				<span class="taab-quote-mark"><?php echo $quote; ?></span>
				<div class="taab-slides" aria-live="polite">
					<?php foreach ( $items as $i => $t ) : ?>
						<figure class="taab-slide"<?php echo $i ? ' hidden' : ''; ?>>
							<?php echo ta_about_stars( $t['rating'] ); ?>
							<blockquote><?php echo esc_html( $t['text'] ); ?></blockquote>
							<figcaption class="taab-person">
								<?php echo ta_about_avatar( $t ); ?>
								<span><strong><?php echo esc_html( $t['name'] ); ?></strong><?php if ( $t['place'] ) : ?><small><?php echo esc_html( $t['place'] ); ?></small><?php endif; ?></span>
							</figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
				<?php if ( $many ) : ?>
					<div class="taab-testi-nav">
						<button type="button" class="taab-arrow is-prev" aria-label="Previous review"><?php echo ta_about_icon( 'arrow' ); ?></button>
						<div class="taab-dots">
							<?php foreach ( $items as $i => $t ) : ?>
								<button type="button" class="taab-dot<?php echo $i ? '' : ' is-active'; ?>" aria-label="<?php echo esc_attr( 'Show review ' . ( $i + 1 ) ); ?>"></button>
							<?php endforeach; ?>
						</div>
						<button type="button" class="taab-arrow is-next" aria-label="Next review"><?php echo ta_about_icon( 'arrow' ); ?></button>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $many ) : ?>
				<div class="taab-testi-side">
					<?php foreach ( $items as $i => $t ) : ?>
						<button type="button" class="taab-review<?php echo $i ? '' : ' is-active'; ?>">
							<span class="taab-review-top">
								<?php echo ta_about_avatar( $t ); ?>
								<span><strong><?php echo esc_html( $t['name'] ); ?></strong><small><?php echo esc_html( $t['place'] ); ?></small></span>
								<?php echo ta_about_stars( $t['rating'] ); ?>
							</span>
							<span class="taab-review-text"><?php echo esc_html( $t['text'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div></section>
	<?php
	return ob_get_clean();
}

/* ---------------------------------------------------------------- CSS + JS (printed once) */

function ta_about_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	ob_start();
	?>
<style id="ta-about-css">
.taab {
	--taab-navy: #1b2a6b;
	--taab-navy-dark: #111c4e;
	--taab-navy-deep: #0d1638;
	--taab-red: #e3122b;
	--taab-red-dark: #b80e22;
	--taab-text: #1f2430;
	--taab-muted: #6b7280;
	--taab-line: #e5e7eb;
	--taab-bg: #f5f6f8;
	--taab-green: #22c55e;
	color: var(--taab-text);
	font-size: 15px;
	line-height: 1.6;
	text-align: left;
}
.taab *, .taab *::before, .taab *::after { box-sizing: border-box; }
.taab a { text-decoration: none; color: inherit; box-shadow: none; }
.taab h1, .taab h2, .taab h3 { margin: 0; line-height: 1.15; color: var(--taab-navy-deep); font-weight: 800; letter-spacing: -.01em; text-transform: none; }
.taab h1 span, .taab h2 span { color: var(--taab-red); }
.taab p { margin: 0; }
.taab ul { list-style: none; margin: 0; padding: 0; }
.taab img { max-width: 100%; border: 0; }
.taab figure { margin: 0; }
.taab-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.taab-section { padding: 72px 0; }
.taab-section.taab-top { padding: 32px 0 0; }
.taab-section.is-grey { background: var(--taab-bg); }
.taab-ico { width: 18px; height: 18px; flex: 0 0 auto; }

.taab-eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: var(--taab-red); font-weight: 700; margin-bottom: 12px; }
.taab-eyebrow::before { content: ""; width: 22px; height: 2px; background: var(--taab-red); border-radius: 2px; }
.taab h2 { font-size: clamp(26px, 3vw, 36px); }
.taab-head { max-width: 760px; margin-bottom: 36px; }
.taab-head p { color: var(--taab-muted); margin-top: 12px; }

.taab .taab-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 22px; border-radius: 10px; font-weight: 700; font-size: 14px; line-height: 1.2; white-space: nowrap; border: 1px solid transparent; cursor: pointer; transition: background .15s, color .15s, border-color .15s, transform .15s; }
.taab .taab-btn:hover { transform: translateY(-1px); }
.taab .taab-btn-red { background: var(--taab-red); color: #fff; box-shadow: 0 10px 24px rgba(227,18,43,.28); }
.taab .taab-btn-red:hover { background: var(--taab-red-dark); color: #fff; }
.taab .taab-btn-navy { background: var(--taab-navy); color: #fff; }
.taab .taab-btn-navy:hover { background: var(--taab-navy-dark); color: #fff; }
.taab .taab-btn-line { border-color: var(--taab-line); color: var(--taab-navy-deep); background: #fff; }
.taab .taab-btn-line:hover { border-color: var(--taab-navy); color: var(--taab-navy-deep); }
.taab .taab-btn-ghost { border-color: rgba(255,255,255,.25); color: #fff; background: transparent; }
.taab .taab-btn-ghost:hover { background: rgba(255,255,255,.08); color: #fff; }
.taab-btns { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }

/* Hero */
.taab-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 64px 40px 70px; text-align: center; color: #fff; background: radial-gradient(110% 140% at 85% 0%, #2a3c8f 0%, var(--taab-navy) 40%, var(--taab-navy-deep) 100%); }
.taab-hero::before, .taab-hero::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
.taab-hero::before { right: -60px; bottom: -120px; width: 300px; height: 300px; border: 2px solid rgba(255,255,255,.07); box-shadow: 0 0 0 40px rgba(255,255,255,.03), 0 0 0 80px rgba(255,255,255,.02); }
.taab-hero::after { left: -90px; top: -90px; width: 220px; height: 220px; border: 36px solid rgba(227,18,43,.10); }
.taab-hero > * { position: relative; z-index: 1; }
.taab-hero .taab-eyebrow { color: #fff; }
.taab-hero .taab-eyebrow::after { content: ""; width: 22px; height: 2px; background: var(--taab-red); border-radius: 2px; }
.taab-hero h1 { color: #fff; font-size: clamp(30px, 4.4vw, 52px); line-height: 1.08; max-width: 860px; margin: 0 auto; }
.taab-hero h1 span { color: #ff4d61; }
.taab-hero p { color: rgba(255,255,255,.78); font-size: 17px; max-width: 640px; margin: 18px auto 0; }
.taab-crumbs { display: flex; justify-content: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,.55); margin-bottom: 18px; }
.taab-crumbs a { color: rgba(255,255,255,.8); }
.taab-crumbs a:hover { color: #fff; }
.taab-crumbs [aria-current] { color: #fff; font-weight: 600; }

/* Story */
.taab-story { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 56px; align-items: center; }
.taab-story-copy h2 { margin-bottom: 20px; }
.taab-story-copy p { color: #4b5263; }
.taab-story-copy p + p { margin-top: 14px; }
.taab-story-media { position: relative; border-radius: 20px; aspect-ratio: 4 / 3; box-shadow: 0 30px 60px rgba(13,22,56,.16); background: var(--taab-bg); }
.taab-story-media img { display: block; width: 100%; height: 100%; object-fit: cover; border-radius: 20px; }
.taab-story-media.is-empty { background: radial-gradient(120% 140% at 100% 0%, #2a3c8f 0%, var(--taab-navy) 45%, var(--taab-navy-deep) 100%); }
.taab-media-ph { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; color: #fff; text-align: center; padding: 20px; }
.taab-media-ph .taab-ico { width: 72px; height: 72px; color: rgba(255,255,255,.85); stroke-width: 1.2; margin-bottom: 8px; }
.taab-media-ph b { font-size: 20px; }
.taab-media-ph small { color: rgba(255,255,255,.65); font-size: 13px; }
.taab .taab-live { position: absolute; left: -22px; bottom: -22px; background: var(--taab-navy-deep); color: #fff; border-radius: 14px; padding: 14px 20px; box-shadow: 0 18px 36px rgba(13,22,56,.35); transition: transform .15s; }
.taab .taab-live:hover { transform: translateY(-2px); color: #fff; }
.taab .taab-live strong { display: flex; align-items: center; gap: 8px; font-size: 24px; line-height: 1.1; }
.taab-live small { display: block; font-size: 11px; letter-spacing: .08em; text-transform: uppercase; color: rgba(255,255,255,.7); margin-top: 4px; }
.taab i { display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: var(--taab-green); box-shadow: 0 0 0 4px rgba(34,197,94,.18); font-style: normal; flex: 0 0 auto; }
.taab-stats { display: grid; grid-template-columns: repeat(var(--cols, 4), minmax(0, 1fr)); margin-top: 64px; border-top: 1px solid var(--taab-line); }
.taab-stats > div { padding: 26px 24px 4px; border-left: 1px solid var(--taab-line); }
.taab-stats > div:first-child { border-left: 0; padding-left: 0; }
.taab-stats strong { display: flex; align-items: center; gap: 10px; font-size: 34px; line-height: 1.1; font-weight: 800; color: var(--taab-navy-deep); }
.taab-stats span { display: block; font-size: 13px; color: var(--taab-muted); margin-top: 6px; }

/* Business */
.taab-biz { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
.taab-biz-card { background: #fff; border: 1px solid var(--taab-line); border-radius: 16px; padding: 28px 26px; transition: border-color .15s, box-shadow .15s, transform .15s; }
.taab-biz-card:hover { border-color: var(--taab-navy); box-shadow: 0 14px 30px rgba(17,28,78,.1); transform: translateY(-2px); }
.taab-biz-ico { display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; border-radius: 12px; background: rgba(27,42,107,.08); color: var(--taab-navy); margin-bottom: 18px; transition: background .15s, color .15s; }
.taab-biz-ico .taab-ico { width: 24px; height: 24px; }
.taab-biz-card:hover .taab-biz-ico { background: var(--taab-red); color: #fff; }
.taab-biz-card h3 { font-size: 18px; margin-bottom: 8px; }
.taab-biz-card p { color: var(--taab-muted); font-size: 14px; }

/* Vision */
.taab-vision { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: 56px; align-items: start; }
.taab-vision p { color: #4b5263; font-size: 16px; }
.taab-vision p + p { margin-top: 14px; }
.taab-markets { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px !important; }
.taab-markets li { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 999px; background: var(--taab-bg); border: 1px solid var(--taab-line); font-weight: 600; font-size: 14px; color: var(--taab-navy-deep); }
.taab-markets .taab-ico { width: 16px; height: 16px; color: var(--taab-red); }

/* Find */
.taab-find { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: 48px; align-items: center; }
.taab-find-copy p { color: #4b5263; margin-top: 16px; font-size: 16px; }
.taab-find-cards { display: grid; gap: 16px; }
.taab-find-card { position: relative; background: #fff; border: 1px solid var(--taab-line); border-radius: 16px; padding: 24px 26px 24px 84px; }
.taab-find-ico { position: absolute; left: 24px; top: 24px; width: 44px; height: 44px; border-radius: 12px; background: var(--taab-navy); color: #fff; display: inline-flex; align-items: center; justify-content: center; }
.taab-find-ico .taab-ico { width: 22px; height: 22px; }
.taab-find-card:nth-child(2) .taab-find-ico { background: var(--taab-red); }
.taab-find-card h3 { font-size: 18px; margin-bottom: 6px; }
.taab-find-card p { color: var(--taab-muted); font-size: 14px; }

/* Navy panel */
.taab-panel { position: relative; overflow: hidden; border-radius: 24px; padding: 56px 48px; color: #fff; background: radial-gradient(90% 120% at 100% 0%, #2a3c8f 0%, var(--taab-navy) 38%, var(--taab-navy-deep) 100%); }
.taab-panel::before { content: ""; position: absolute; right: -80px; top: -80px; width: 280px; height: 280px; border-radius: 50%; border: 2px solid rgba(255,255,255,.06); box-shadow: 0 0 0 40px rgba(255,255,255,.025), 0 0 0 80px rgba(255,255,255,.015); pointer-events: none; }
.taab-panel > * { position: relative; z-index: 1; }
.taab-panel h2, .taab-panel h3 { color: #fff; }
.taab-panel .taab-eyebrow { color: #ff8a97; }
.taab-panel-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 30px; margin-bottom: 36px; }
.taab-panel-head p { color: rgba(255,255,255,.7); max-width: 300px; font-size: 14px; }
.taab-why { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 18px; }
.taab-why-card { grid-column: span 2; position: relative; overflow: hidden; padding: 28px 26px; border-radius: 16px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); transition: background .15s, border-color .15s; }
.taab-why-card:nth-child(4), .taab-why-card:nth-child(5) { grid-column: span 3; }
.taab-why-card:hover { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.2); }
.taab-why-card:last-child { background: linear-gradient(135deg, rgba(255,255,255,.05) 40%, rgba(227,18,43,.28) 100%); }
.taab-num { position: absolute; right: 18px; top: 6px; font-size: 64px; font-weight: 800; line-height: 1; color: transparent; -webkit-text-stroke: 1.5px rgba(255,255,255,.14); pointer-events: none; }
.taab-why-card h3 { font-size: 18px; margin-bottom: 10px; padding-right: 60px; }
.taab-why-card p { color: rgba(255,255,255,.7); font-size: 14px; }
.taab-commit { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 40px; margin-top: 48px; padding-top: 44px; border-top: 1px solid rgba(255,255,255,.12); align-items: start; }
.taab-commit-copy p { color: rgba(255,255,255,.72); font-size: 14px; }
.taab-commit-copy .taab-commit-text { color: rgba(255,255,255,.88); font-size: 16px; }
.taab-commit-copy h3 { font-size: 24px; margin: 28px 0 8px; }
.taab-contact { display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; }
.taab-contact-card { display: flex; gap: 14px; align-items: flex-start; padding: 18px; border-radius: 14px; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.12); min-width: 0; transition: border-color .15s, background .15s; }
.taab a.taab-contact-card:hover { border-color: rgba(255,255,255,.3); background: rgba(255,255,255,.08); color: #fff; }
.taab-contact-card.is-wide { grid-column: 1 / -1; }
.taab-contact-ico { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 50%; background: rgba(255,255,255,.08); display: inline-flex; align-items: center; justify-content: center; color: #fff; }
.taab-contact-card > span:last-child { min-width: 0; }
.taab-contact-card small { display: block; font-size: 11px; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.55); font-weight: 700; margin-bottom: 4px; }
.taab-contact-card b { display: block; color: #fff; font-size: 15px; overflow-wrap: anywhere; }
.taab-contact-card em { display: block; font-style: normal; color: rgba(255,255,255,.75); font-size: 14px; margin-top: 2px; }

/* Testimonials */
.taab-testi { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr); gap: 22px; align-items: stretch; }
.taab-testi.is-single { grid-template-columns: minmax(0, 1fr); max-width: 860px; }
.taab-testi-feature { position: relative; overflow: hidden; border-radius: 20px; padding: 40px 44px 30px; color: #fff; display: flex; flex-direction: column; background: radial-gradient(120% 140% at 100% 0%, #2a3c8f 0%, var(--taab-navy) 45%, var(--taab-navy-deep) 100%); min-height: 340px; }
.taab-testi-feature::after { content: ""; position: absolute; right: -70px; bottom: -90px; width: 260px; height: 260px; border-radius: 50%; border: 44px solid rgba(227,18,43,.12); pointer-events: none; }
.taab-quote-mark { position: relative; z-index: 1; width: 52px; height: 52px; border-radius: 14px; background: var(--taab-red); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 18px; }
.taab-quote-mark svg { width: 26px; height: 26px; color: #fff; }
.taab-slides { position: relative; flex: 1 1 auto; z-index: 1; }
.taab-slide { display: flex; flex-direction: column; height: 100%; animation: taab-fade .45s ease; }
.taab-slide[hidden] { display: none; }
@keyframes taab-fade { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
.taab .taab-slide blockquote { margin: 6px 0 26px; padding: 0; border: 0; font-size: clamp(17px, 1.7vw, 21px); line-height: 1.55; font-weight: 600; color: #fff; font-style: normal; quotes: none; background: none; }
.taab-person { display: flex; align-items: center; gap: 14px; margin-top: auto; }
.taab-avatar { width: 48px; height: 48px; border-radius: 50%; flex: 0 0 48px; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; background: #fff; color: var(--taab-navy); }
.taab-avatar img { width: 100%; height: 100%; object-fit: cover; }
.taab-person strong { display: block; color: #fff; font-size: 16px; }
.taab-person small { color: rgba(255,255,255,.65); font-size: 13px; }
.taab-stars { display: inline-flex; gap: 2px; }
.taab-stars svg { width: 16px; height: 16px; fill: rgba(255,255,255,.25); }
.taab-stars svg.on { fill: #fbbf24; }
.taab-testi-nav { position: relative; z-index: 1; display: flex; align-items: center; gap: 12px; margin-top: 26px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,.12); }
.taab .taab-arrow { width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(255,255,255,.25); background: transparent; color: #fff; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; transition: background .15s; }
.taab .taab-arrow:hover { background: var(--taab-red); border-color: var(--taab-red); color: #fff; }
.taab .taab-arrow.is-prev svg { transform: rotate(180deg); }
.taab-dots { display: flex; gap: 6px; }
.taab .taab-dot { width: 8px; height: 8px; border-radius: 999px; padding: 0; border: 0; background: rgba(255,255,255,.3); cursor: pointer; transition: width .2s, background .2s; }
.taab .taab-dot.is-active { width: 26px; background: var(--taab-red); }
.taab-testi-side { display: flex; flex-direction: column; gap: 14px; }
.taab .taab-review { display: block; width: 100%; text-align: left; background: #fff; border: 1px solid var(--taab-line); border-radius: 14px; padding: 18px 20px; font: inherit; color: var(--taab-text); cursor: pointer; transition: border-color .15s, box-shadow .15s; }
.taab .taab-review:hover { border-color: var(--taab-navy); background: #fff; color: var(--taab-text); }
.taab .taab-review.is-active { border-color: var(--taab-red); box-shadow: 0 10px 24px rgba(17,28,78,.1); }
.taab-review-top { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
.taab-review .taab-avatar { width: 40px; height: 40px; flex-basis: 40px; font-size: 13px; background: var(--taab-navy); color: #fff; }
.taab-review strong { display: block; font-size: 15px; color: var(--taab-navy-deep); line-height: 1.3; }
.taab-review small { font-size: 12px; color: var(--taab-muted); }
.taab-review .taab-stars { margin-left: auto; }
.taab-review .taab-stars svg { width: 13px; height: 13px; fill: #e5e7eb; }
.taab-review .taab-stars svg.on { fill: #fbbf24; }
.taab-review-text { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 13.5px; color: var(--taab-muted); line-height: 1.55; }

/* Responsive */
@media (max-width: 1024px) {
	.taab-biz { grid-template-columns: repeat(2, minmax(0, 1fr)); }
	.taab-why { grid-template-columns: repeat(2, minmax(0, 1fr)); }
	.taab-why-card, .taab-why-card:nth-child(4), .taab-why-card:nth-child(5) { grid-column: span 1; }
	.taab-why-card:last-child { grid-column: 1 / -1; }
	.taab-commit { grid-template-columns: 1fr; }
}
@media (max-width: 900px) {
	.taab-story, .taab-vision, .taab-find { grid-template-columns: 1fr; gap: 36px; }
	.taab-story-media { order: -1; margin-bottom: 24px; }
	.taab .taab-live { left: 16px; bottom: -20px; }
	.taab-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 48px; }
	.taab-stats > div:nth-child(odd) { border-left: 0; padding-left: 0; }
	.taab-stats > div:nth-child(n+3) { border-top: 1px solid var(--taab-line); }
	.taab-testi { grid-template-columns: 1fr; }
	.taab-testi-side { display: none; }
	.taab-panel-head { flex-direction: column; align-items: flex-start; gap: 10px; }
}
@media (max-width: 640px) {
	.taab-section { padding: 52px 0; }
	.taab-section.taab-top { padding-top: 16px; }
	.taab-wrap { padding-left: 16px; padding-right: 16px; }
	.taab-hero { padding: 44px 22px 48px; border-radius: 18px; }
	.taab-hero p { font-size: 15px; }
	.taab-biz, .taab-why { grid-template-columns: 1fr; }
	.taab-why-card:last-child { grid-column: auto; }
	.taab-panel { padding: 40px 20px; border-radius: 18px; }
	.taab-stats strong { font-size: 26px; }
	.taab-stats > div { padding: 20px 12px 4px 16px; }
	.taab-find-card { padding: 22px 20px 22px 76px; }
	.taab-find-ico { left: 18px; top: 22px; }
	.taab-testi-feature { padding: 28px 22px 22px; min-height: 0; }
	.taab-btns .taab-btn { flex: 1 1 auto; }
}
@media (prefers-reduced-motion: reduce) {
	.taab *, .taab *::before, .taab *::after { transition: none !important; animation: none !important; }
}
</style>
<script>
/* TransAsia About page: testimonials slider. */
(function () {
	function initTesti(box) {
		var slides = box.querySelectorAll('.taab-slide');
		var dots = box.querySelectorAll('.taab-dot');
		var cards = box.querySelectorAll('.taab-review');
		if (slides.length < 2) { return; }
		var cur = 0, timer = null;
		var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		function show(i) {
			cur = (i + slides.length) % slides.length;
			slides.forEach(function (s, k) { s.hidden = k !== cur; });
			dots.forEach(function (d, k) { d.classList.toggle('is-active', k === cur); d.setAttribute('aria-current', k === cur ? 'true' : 'false'); });
			cards.forEach(function (c, k) { c.classList.toggle('is-active', k === cur); });
		}
		function stop() { if (timer) { clearInterval(timer); timer = null; } }
		function play() { if (!still) { stop(); timer = setInterval(function () { show(cur + 1); }, 7000); } }
		var prev = box.querySelector('.taab-arrow.is-prev'), next = box.querySelector('.taab-arrow.is-next');
		if (prev) { prev.addEventListener('click', function () { show(cur - 1); play(); }); }
		if (next) { next.addEventListener('click', function () { show(cur + 1); play(); }); }
		dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); play(); }); });
		cards.forEach(function (c, k) { c.addEventListener('click', function () { show(k); play(); }); });
		box.addEventListener('mouseenter', stop);
		box.addEventListener('mouseleave', play);
		show(0); play();
	}
	function boot(root) {
		(root || document).querySelectorAll('.taab-testi:not([data-ready])').forEach(function (b) { b.setAttribute('data-ready', '1'); initTesti(b); });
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
