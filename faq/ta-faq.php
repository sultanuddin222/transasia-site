<?php
/**
 * TransAsia Autos: FAQ snippet  ->  [ta_faq] shortcode for the FAQs page
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Shortcode (drop into an Elementor "Shortcode" widget in a Full Width section with 0 padding):
 *   [ta_faq]                    the whole page body: hero with search, category chips, accordion,
 *                               "Still have questions?" card, FAQPage schema (JSON-LD)
 *   [ta_faq category="payment"] only one category (for example on the Bank Details page),
 *                               without the hero. Add hero="1" to show the hero anyway.
 *
 * All questions and answers are in ta_faq_config() below. Works on its own: it does not need
 * any of the other TransAsia snippets.
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * ===================================================================== */
function ta_faq_config() {
	return array(
		// Hero
		'hero_eyebrow' => 'Help',
		'hero_title'   => 'Frequently asked <span>questions</span>',
		'hero_text'    => 'Answers about buying, paying for, shipping and importing Japanese used vehicles with Trans Asia Autos.',
		'crumb'        => 'FAQs',

		// Search box in the hero. 'search' => false hides it.
		'search'       => true,
		'search_label' => 'Search the FAQs',
		'search_ph'    => 'Search, e.g. shipping or deposit',
		'all_label'    => 'All questions',
		'no_results'   => 'No questions match your search. Try another word, or ask us directly.',

		// Show the FAQPage schema (JSON-LD) for Google. Turn off if an SEO plugin already adds FAQ schema to this page.
		'schema'       => true,

		// Pages the answers link to. Use them in answers as {stock}, {bank}, {contact}, {terms}, {privacy}, {refund}.
		// '' = found by page slug (see ta_faq_urls()).
		'urls'         => array(
			'stock'   => '', // '' = /cars/
			'bank'    => '', // '' = page banking-details (or bank-details)
			'contact' => '', // '' = page contact (or contact-us)
			'terms'   => '', // '' = page terms-and-conditions
			'privacy' => '', // '' = page privacy-policy
			'refund'  => '', // '' = page refund-policy
		),

		// "Still have questions?" card. Also usable in answers as {phone}, {email}, {whatsapp}.
		'help_title'   => 'Still have questions?',
		'help_text'    => 'Tell us the vehicle you are interested in and your destination country, and our team will help.',
		'phone'        => '+6592357667',
		'phone_label'  => '+65 9235 7667',
		'whatsapp'     => '6592357667', // digits only. '' = hide the WhatsApp button
		'email'        => 'support@transasiaautos.com',

		// Quick links under the help card. Each: label, url key (see 'urls') or full URL. array() = hide.
		'links_title'  => 'Useful pages',
		'links'        => array(
			array( 'Browse our stock', 'stock' ),
			array( 'Bank details for payment', 'bank' ),
			array( 'Terms & Conditions', 'terms' ),
			array( 'Refund Policy', 'refund' ),
		),

		/*
		 * The questions, in categories. Each category: key (used in [ta_faq category="..."]), title, icon
		 * (car, card, ship, file, info), items. Each item: 'q' question, 'a' answer.
		 *
		 * Writing answers:
		 *   - A blank line starts a new paragraph.
		 *   - Lines starting with "- " become a bullet list.
		 *   - You may use <b>, <a href="...">, <br>.
		 *   - {stock} {bank} {contact} {terms} {privacy} {refund} become your page links,
		 *     {phone} {email} {whatsapp} your contact links.
		 *   - Add 'id' => 'my-question' to give a question a fixed link (#my-question). Otherwise it is made from the question.
		 */
		'categories'   => array(
			array(
				'key'   => 'buying',
				'title' => 'Buying a vehicle',
				'icon'  => 'car',
				'items' => array(
					array(
						'q' => 'How do I buy a car from Trans Asia Autos?',
						'a' => "Buying from us takes a few simple steps:

- Browse <a href=\"{stock}\">our stock</a> and note the vehicle you like.
- Send us an enquiry with the vehicle and your destination country.
- We confirm the vehicle is still available and send you a quotation.
- Once you confirm, you pay by bank transfer using our <a href=\"{bank}\">bank details</a>.
- We prepare the export documents and arrange shipping with our logistics partners.

Your vehicle is only secured once we have confirmed the purchase to you in writing.",
					),
					array(
						'q' => 'Where do your vehicles come from?',
						'a' => 'We export quality Japanese used vehicles. Our stock is sourced in Japan from suppliers and vehicle auctions, and the vehicles listed on our <a href="{stock}">Stocks page</a> are updated regularly.',
					),
					array(
						'q' => 'Is the vehicle I see on your website still available?',
						'a' => "Our listings are updated regularly, but vehicles can sell quickly and availability, specifications and prices can change without notice. A vehicle shown on the website is not always still available.

Please <a href=\"{contact}\">contact us</a> to confirm the current availability and price of a vehicle before you make any payment.",
					),
					array(
						'q' => 'Can you find a vehicle that is not in your stock?',
						'a' => 'Yes. Vehicle sourcing is one of our services. Tell us the make, model, year range, budget and destination country you have in mind, and we will look for suitable vehicles for you. Where we buy a vehicle at a Japanese auction on your behalf, we follow the instructions you agree with us, and a successful auction purchase may not be possible to cancel.',
					),
					array(
						'q' => 'Are the vehicles new or used? What condition are they in?',
						'a' => "Our vehicles are used vehicles unless we clearly say otherwise. Used vehicles can show normal signs of use, such as cosmetic wear, scratches or dents, interior wear, or earlier repairs.

Where available, we can share photographs, auction sheets and inspection reports so you can check a vehicle carefully. Please ask us about anything that matters to you before you confirm a purchase.",
					),
					array(
						'q' => 'Is the price on the website the final price?',
						'a' => "Not always. Website prices can change, and they may not include every cost of buying and importing a vehicle, such as shipping, port charges, documentation fees, customs duties, import taxes, registration or insurance.

Our quotation sets out the costs and conditions that apply to your purchase. A quotation is not a binding sale until we confirm it in writing.",
					),
					array(
						'q' => 'Do you work with car dealers and business buyers?',
						'a' => 'Yes. Alongside individual buyers, we work with dealers and businesses through B2B vehicle trading. <a href="{contact}">Contact us</a> with the vehicles and quantities you are looking for and your destination, and we will discuss how we can supply you.',
					),
					array(
						'q' => 'Do your vehicles come with a warranty?',
						'a' => 'Unless we state otherwise in writing, our vehicles are used vehicles and are not sold with a manufacturer warranty from Trans Asia Autos. If a particular vehicle is sold with a warranty or other written guarantee, the warranty terms given for that sale apply. See our <a href="{terms}">Terms &amp; Conditions</a> for details.',
					),
				),
			),
			array(
				'key'   => 'payment',
				'title' => 'Payment',
				'icon'  => 'card',
				'items' => array(
					array(
						'q' => 'How do I pay for my vehicle?',
						'a' => 'Payment is made by international bank transfer to our company account. The beneficiary is <b>TRANSASIA AUTOS PTE. LTD.</b>, and the full account details are on our <a href="{bank}">Bank Details page</a>. Always use the payment method and details we officially provide.',
					),
					array(
						'q' => 'Do I need to pay a deposit?',
						'a' => 'Depending on the vehicle and the transaction, we may ask for a deposit, an advance payment or the full purchase amount. Your quotation or invoice will show exactly what is due and when.',
					),
					array(
						'q' => 'What should I include with my bank transfer?',
						'a' => "- Make sure the beneficiary name matches the details on our <a href=\"{bank}\">Bank Details page</a>.
- Include your vehicle invoice or reference number in the payment description.
- Share your payment confirmation with our accounts team, by email to {email} or on WhatsApp.",
					),
					array(
						'q' => 'How can I be sure the bank details are genuine?',
						'a' => 'Only pay to the account shown on our <a href="{bank}">Bank Details page</a> and on your official invoice. If you receive bank details by email or message that are different, do not pay. Contact us first on {phone} or {email} to confirm.',
					),
					array(
						'q' => 'Can I cancel my order and get a refund?',
						'a' => 'Cancellations and refunds are covered by our <a href="{refund}">Refund Policy</a>. Vehicle exports involve auction, transport, documentation, port and shipping costs that are often paid to third parties, so once these costs are committed a cancellation may lead to deductions or may not be refundable. A successful auction purchase may not be possible to cancel.',
					),
				),
			),
			array(
				'key'   => 'shipping',
				'title' => 'Shipping & delivery',
				'icon'  => 'ship',
				'items' => array(
					array(
						'q' => 'Which countries do you export to?',
						'a' => 'We export Japanese used vehicles worldwide, with a strong focus on the Caribbean, Africa and Asia. We regularly serve buyers in the Bahamas, Barbados and Guyana, and we welcome enquiries from Nigeria, Kenya, Tanzania and Ghana. If your country is not listed, <a href="{contact}">ask us</a>.',
					),
					array(
						'q' => 'How is my vehicle shipped?',
						'a' => 'We coordinate international shipping through our logistics partners, including shipping companies and freight forwarders. We arrange the vehicle\'s export from Japan and keep you informed as the shipment moves forward.',
					),
					array(
						'q' => 'How long does shipping take?',
						'a' => 'Shipping time depends on your destination port and vessel schedules. Delays can also come from port congestion, weather, customs or documentation issues. We give you an estimated shipping date with your order, as a guide rather than a guarantee. <a href="{contact}">Contact us</a> for an estimate for your country.',
					),
					array(
						'q' => 'Who pays the charges in my country?',
						'a' => "Unless your written quotation includes them, charges in the destination country are paid by the buyer. These can include:

- Import duties and taxes
- Customs clearance fees
- Port handling and storage charges
- Local transport and registration
- Inspection fees and other government charges

Please check these costs with your local authorities or clearing agent before you buy.",
					),
					array(
						'q' => 'What should I do when my vehicle arrives?',
						'a' => 'Inspect the vehicle as soon as you can after you receive it. If there is any issue with the vehicle or the shipment, let us know promptly and send photographs and any relevant documents. Where the issue involves a shipping line, insurer, port or customs, we will help with communication where we reasonably can.',
					),
				),
			),
			array(
				'key'   => 'documents',
				'title' => 'Documents & import',
				'icon'  => 'file',
				'items' => array(
					array(
						'q' => 'Which documents will I receive?',
						'a' => "We prepare the export paperwork for your vehicle. Depending on your destination and the transaction, this can include:

- Commercial invoice
- Export certificate
- Bill of lading and other shipping documents
- Vehicle documents
- Other documents your destination country requires

Please give us accurate buyer and consignee details so the documents can be completed correctly.",
					),
					array(
						'q' => 'Who is responsible for my country\'s import rules?',
						'a' => 'The buyer is responsible for checking and meeting the import rules of the destination country, including any vehicle age limits, technical requirements, duties, taxes and registration rules. These differ a lot between countries, so please check with your local authorities or a licensed clearing agent before you buy. We are happy to share the vehicle details they need.',
					),
					array(
						'q' => 'Can you clear the vehicle through customs in my country?',
						'a' => 'Customs clearance at the destination is normally handled by the buyer or the buyer\'s clearing agent, unless it is included in your written quotation. We provide the export and shipping documents your agent needs to clear the vehicle.',
					),
				),
			),
			array(
				'key'   => 'about',
				'title' => 'About us',
				'icon'  => 'info',
				'items' => array(
					array(
						'q' => 'Who is Trans Asia Autos?',
						'a' => 'TransAsia Autos Pte. Ltd. is a Singapore-based exporter of quality Japanese used vehicles. We help buyers and dealers worldwide with vehicle sourcing, export documentation, shipping coordination with our logistics partners, and B2B vehicle trading.',
					),
					array(
						'q' => 'Where are you located and how can I reach you?',
						'a' => "Our office is at 111 North Bridge Road, #08-16, Peninsula Plaza, Singapore 179098.

You can call or WhatsApp us on {phone}, email {email}, or send a message through our <a href=\"{contact}\">contact page</a>.",
					),
					array(
						'q' => 'Which law applies to my purchase?',
						'a' => 'Our <a href="{terms}">Terms &amp; Conditions</a> are governed by the laws of Singapore. Please read them before you confirm a purchase.',
					),
					array(
						'q' => 'How do you use my personal information?',
						'a' => 'We use your details to answer your enquiries and to process your vehicle purchase, documents and shipping. Our <a href="{privacy}">Privacy Policy</a> explains what we collect and how we protect it.',
					),
				),
			),
		),
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_faq', 'ta_faq_sc' );

/** Page links, by key. Empty config values are found by page slug. */
function ta_faq_urls() {
	static $urls = null;
	if ( null !== $urls ) {
		return $urls;
	}
	$c     = ta_faq_config();
	$slugs = array(
		'bank'    => array( 'banking-details', 'bank-details' ),
		'contact' => array( 'contact', 'contact-us' ),
		'terms'   => array( 'terms-and-conditions' ),
		'privacy' => array( 'privacy-policy' ),
		'refund'  => array( 'refund-policy' ),
	);
	$urls = array();
	foreach ( $c['urls'] as $key => $url ) {
		if ( $url ) {
			$urls[ $key ] = $url;
			continue;
		}
		if ( 'stock' === $key ) {
			$a            = post_type_exists( 'vehicle' ) ? get_post_type_archive_link( 'vehicle' ) : '';
			$urls[ $key ] = $a ? $a : home_url( '/cars/' );
			continue;
		}
		$found = '';
		foreach ( isset( $slugs[ $key ] ) ? $slugs[ $key ] : array() as $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p ) {
				$found = get_permalink( $p );
				break;
			}
		}
		$urls[ $key ] = $found ? $found : home_url( '/' . $slugs[ $key ][0] . '/' );
	}
	return $urls;
}

/** Allows only <span>, <b>, <br> (for the red accent and bold words). */
function ta_faq_t( $s ) {
	return wp_kses( $s, array( 'span' => array(), 'b' => array(), 'br' => array() ) );
}

/** Turns an answer from the settings into safe HTML (paragraphs, "- " lists, tokens). */
function ta_faq_answer( $text ) {
	$c    = ta_faq_config();
	$urls = ta_faq_urls();
	$tel  = preg_replace( '/[^0-9+]/', '', $c['phone'] );
	$rep  = array(
		'{phone}'    => '<a href="tel:' . esc_attr( $tel ) . '">' . esc_html( $c['phone_label'] ) . '</a>',
		'{email}'    => '<a href="mailto:' . esc_attr( $c['email'] ) . '">' . esc_html( $c['email'] ) . '</a>',
		'{whatsapp}' => $c['whatsapp'] ? '<a href="https://wa.me/' . esc_attr( preg_replace( '/\D/', '', $c['whatsapp'] ) ) . '" target="_blank" rel="noopener">WhatsApp</a>' : 'WhatsApp',
	);
	foreach ( $urls as $k => $u ) {
		$rep[ '{' . $k . '}' ] = esc_url( $u );
	}
	$text = strtr( str_replace( "\r", '', trim( $text ) ), $rep );

	$out = '';
	foreach ( preg_split( '/\n\s*\n/', $text ) as $block ) {
		$lines = array_filter( array_map( 'trim', explode( "\n", trim( $block ) ) ), 'strlen' );
		if ( ! $lines ) {
			continue;
		}
		$is_list = true;
		foreach ( $lines as $l ) {
			if ( 0 !== strpos( $l, '- ' ) ) {
				$is_list = false;
				break;
			}
		}
		if ( $is_list ) {
			$out .= '<ul>';
			foreach ( $lines as $l ) {
				$out .= '<li>' . substr( $l, 2 ) . '</li>';
			}
			$out .= '</ul>';
		} else {
			$out .= '<p>' . implode( '<br>', $lines ) . '</p>';
		}
	}
	return wp_kses(
		$out,
		array(
			'p'      => array(),
			'ul'     => array(),
			'li'     => array(),
			'br'     => array(),
			'b'      => array(),
			'strong' => array(),
			'em'     => array(),
			'a'      => array( 'href' => array(), 'target' => array(), 'rel' => array() ),
		)
	);
}

function ta_faq_id( $item ) {
	return ! empty( $item['id'] ) ? sanitize_title( $item['id'] ) : sanitize_title( wp_strip_all_tags( $item['q'] ) );
}

function ta_faq_icon( $name ) {
	$p = array(
		'car'    => '<path d="M5 17h14M3 17v-4l2-5a2 2 0 0 1 1.9-1.4h10.2A2 2 0 0 1 19 8l2 5v4a1 1 0 0 1-1 1h-1M3 17a1 1 0 0 0 1 1h1"/><circle cx="7.5" cy="17" r="1.8"/><circle cx="16.5" cy="17" r="1.8"/><path d="M4 12h16"/>',
		'card'   => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h4"/>',
		'ship'   => '<path d="M3 15l1.5 4.5h15L21 15H3z"/><path d="M5 15V9h14v6M9 9V5h6v4"/><path d="M2 21c1.5 0 1.5-1 3-1s1.5 1 3 1 1.5-1 3-1 1.5 1 3 1 1.5-1 3-1 1.5 1 3 1"/>',
		'file'   => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
		'info'   => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
		'grid'   => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'close'  => '<path d="M6 6l12 12M18 6 6 18"/>',
		'plus'   => '<path d="M12 5v14M5 12h14"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'chat'   => '<path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.7A8.4 8.4 0 1 1 21 11.5z"/>',
		'help'   => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 4.9.8c0 1.7-2.4 2.2-2.4 3.7M12 17h.01"/>',
	);
	return '<svg class="tafq-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/** Wraps output, adds the CSS/JS once, strips whitespace between tags so auto-<p> cannot break it. */
function ta_faq_out( $html ) {
	return trim( preg_replace( '/>\s+</', '><', '<div class="tafq">' . ta_faq_assets() . $html . '</div>' ) );
}

/** FAQPage JSON-LD built from the same list (printed once per page). */
function ta_faq_schema( $cats ) {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	$main = array();
	foreach ( $cats as $cat ) {
		foreach ( $cat['items'] as $item ) {
			$main[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $item['q'] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => ta_faq_answer( $item['a'] ),
				),
			);
		}
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $main,
	);
	return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>';
}

/* ---------------------------------------------------------------- Page */

function ta_faq_sc( $atts = array() ) {
	$atts = shortcode_atts( array( 'category' => '', 'hero' => '' ), $atts, 'ta_faq' );
	$c    = ta_faq_config();
	$urls = ta_faq_urls();
	$tel  = preg_replace( '/[^0-9+]/', '', $c['phone'] );

	$cats = $c['categories'];
	if ( $atts['category'] ) {
		$want = array_map( 'trim', explode( ',', strtolower( $atts['category'] ) ) );
		$cats = array_values( array_filter( $cats, function ( $cat ) use ( $want ) {
			return in_array( $cat['key'], $want, true );
		} ) );
	}
	if ( ! $cats ) {
		return '';
	}
	$single    = (bool) $atts['category'];
	$show_hero = $single ? (bool) $atts['hero'] : ( '0' !== $atts['hero'] );
	$total     = 0;
	foreach ( $cats as $cat ) {
		$total += count( $cat['items'] );
	}
	static $n = 0;
	$n++;
	$uid = 'tafq' . $n;

	ob_start();
	?>
	<?php if ( $show_hero ) : ?>
	<section class="tafq-section tafq-top"><div class="tafq-wrap">
		<div class="tafq-hero">
			<nav class="tafq-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span>/</span><span aria-current="page"><?php echo esc_html( $c['crumb'] ); ?></span></nav>
			<span class="tafq-eyebrow"><?php echo esc_html( $c['hero_eyebrow'] ); ?></span>
			<h1><?php echo ta_faq_t( $c['hero_title'] ); ?></h1>
			<?php if ( $c['hero_text'] ) : ?><p><?php echo esc_html( $c['hero_text'] ); ?></p><?php endif; ?>
			<?php if ( $c['search'] ) : ?>
				<div class="tafq-search" role="search">
					<label class="tafq-sr" for="<?php echo esc_attr( $uid ); ?>-q"><?php echo esc_html( $c['search_label'] ); ?></label>
					<?php echo ta_faq_icon( 'search' ); ?>
					<input type="search" id="<?php echo esc_attr( $uid ); ?>-q" class="tafq-q" placeholder="<?php echo esc_attr( $c['search_ph'] ); ?>" autocomplete="off">
					<button type="button" class="tafq-clear" aria-label="Clear search" hidden><?php echo ta_faq_icon( 'close' ); ?></button>
				</div>
			<?php endif; ?>
		</div>
	</div></section>
	<?php endif; ?>

	<section class="tafq-section<?php echo $show_hero ? '' : ' tafq-solo'; ?>"><div class="tafq-wrap tafq-grid">
		<div class="tafq-main">
			<?php if ( count( $cats ) > 1 ) : ?>
				<div class="tafq-chips" role="group" aria-label="Filter by topic">
					<button type="button" class="tafq-chip is-on" data-cat="" aria-pressed="true"><?php echo ta_faq_icon( 'grid' ); ?><?php echo esc_html( $c['all_label'] ); ?><b><?php echo (int) $total; ?></b></button>
					<?php foreach ( $cats as $cat ) : ?>
						<button type="button" class="tafq-chip" data-cat="<?php echo esc_attr( $cat['key'] ); ?>" aria-pressed="false"><?php echo ta_faq_icon( $cat['icon'] ); ?><?php echo esc_html( $cat['title'] ); ?><b><?php echo count( $cat['items'] ); ?></b></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<p class="tafq-status" role="status" aria-live="polite"></p>

			<?php foreach ( $cats as $cat ) : ?>
				<div class="tafq-group" data-cat="<?php echo esc_attr( $cat['key'] ); ?>">
					<h2 class="tafq-group-title"><span class="tafq-group-ico"><?php echo ta_faq_icon( $cat['icon'] ); ?></span><?php echo esc_html( $cat['title'] ); ?></h2>
					<div class="tafq-list">
						<?php foreach ( $cat['items'] as $item ) :
							$id = ta_faq_id( $item );
							?>
							<div class="tafq-item" id="<?php echo esc_attr( $id ); ?>">
								<h3 class="tafq-qh">
									<button type="button" class="tafq-q-btn" id="<?php echo esc_attr( $id ); ?>-btn" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>-a">
										<span class="tafq-q-text"><?php echo esc_html( wp_strip_all_tags( $item['q'] ) ); ?></span>
										<span class="tafq-pm"><?php echo ta_faq_icon( 'plus' ); ?></span>
									</button>
								</h3>
								<div class="tafq-a" id="<?php echo esc_attr( $id ); ?>-a" role="region" aria-labelledby="<?php echo esc_attr( $id ); ?>-btn">
									<div class="tafq-a-in"><div class="tafq-a-body"><?php echo ta_faq_answer( $item['a'] ); ?></div></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>

			<div class="tafq-empty" hidden>
				<?php echo ta_faq_icon( 'help' ); ?>
				<p><?php echo esc_html( $c['no_results'] ); ?></p>
				<a class="tafq-btn tafq-btn-red" href="<?php echo esc_url( $urls['contact'] ); ?>">Contact us<?php echo ta_faq_icon( 'arrow' ); ?></a>
			</div>
		</div>

		<aside class="tafq-side">
			<div class="tafq-help">
				<span class="tafq-help-ico"><?php echo ta_faq_icon( 'help' ); ?></span>
				<h2><?php echo esc_html( $c['help_title'] ); ?></h2>
				<?php if ( $c['help_text'] ) : ?><p><?php echo esc_html( $c['help_text'] ); ?></p><?php endif; ?>
				<ul class="tafq-contact">
					<?php if ( $c['phone'] ) : ?><li><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo ta_faq_icon( 'phone' ); ?><?php echo esc_html( $c['phone_label'] ); ?></a></li><?php endif; ?>
					<?php if ( $c['email'] ) : ?><li><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo ta_faq_icon( 'mail' ); ?><?php echo esc_html( $c['email'] ); ?></a></li><?php endif; ?>
				</ul>
				<div class="tafq-btns">
					<a class="tafq-btn tafq-btn-red" href="<?php echo esc_url( $urls['contact'] ); ?>">Contact us<?php echo ta_faq_icon( 'arrow' ); ?></a>
					<?php if ( $c['whatsapp'] ) : ?>
						<a class="tafq-btn tafq-btn-ghost" href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $c['whatsapp'] ) ); ?>" target="_blank" rel="noopener"><?php echo ta_faq_icon( 'chat' ); ?>WhatsApp</a>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( $c['links'] && ! $single ) : ?>
				<nav class="tafq-links" aria-label="<?php echo esc_attr( $c['links_title'] ); ?>">
					<h2><?php echo esc_html( $c['links_title'] ); ?></h2>
					<ul>
						<?php foreach ( $c['links'] as $l ) :
							$href = isset( $urls[ $l[1] ] ) ? $urls[ $l[1] ] : $l[1];
							?>
							<li><a href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $l[0] ); ?><?php echo ta_faq_icon( 'arrow' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</aside>
	</div></section>
	<?php
	$html = ob_get_clean();
	if ( $c['schema'] ) {
		$html .= ta_faq_schema( $c['categories'] );
	}
	return ta_faq_out( $html );
}

function ta_faq_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	ob_start();
	?>
<style id="ta-faq-css">
.tafq {
	--tafq-navy: #1b2a6b;
	--tafq-navy-dark: #111c4e;
	--tafq-navy-deep: #0d1638;
	--tafq-red: #e3122b;
	--tafq-red-dark: #b80e22;
	--tafq-text: #1f2430;
	--tafq-muted: #6b7280;
	--tafq-line: #e5e7eb;
	--tafq-bg: #f5f6f8;
	color: var(--tafq-text);
	font-size: 15px;
	line-height: 1.6;
	text-align: left;
}
.tafq *, .tafq *::before, .tafq *::after { box-sizing: border-box; }
.tafq a { text-decoration: none; color: inherit; box-shadow: none; }
.tafq h1, .tafq h2, .tafq h3 { margin: 0; line-height: 1.2; color: var(--tafq-navy-deep); font-weight: 800; letter-spacing: -.01em; text-transform: none; }
.tafq p { margin: 0; }
.tafq ul { list-style: none; margin: 0; padding: 0; }
.tafq button { font: inherit; text-transform: none; letter-spacing: normal; }
.tafq-sr { position: absolute !important; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
.tafq-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.tafq-section { padding: 48px 0 80px; }
.tafq-section.tafq-top { padding: 32px 0 0; }
.tafq-section.tafq-solo { padding: 0; }
.tafq-ico { width: 18px; height: 18px; flex: 0 0 auto; }
.tafq [hidden] { display: none !important; }

/* Hero */
.tafq-eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: #fff; font-weight: 700; margin-bottom: 12px; }
.tafq-eyebrow::before, .tafq-eyebrow::after { content: ""; width: 22px; height: 2px; background: var(--tafq-red); border-radius: 2px; }
.tafq-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 60px 40px 64px; text-align: center; color: #fff; background: radial-gradient(110% 140% at 85% 0%, #2a3c8f 0%, var(--tafq-navy) 40%, var(--tafq-navy-deep) 100%); }
.tafq-hero::before, .tafq-hero::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
.tafq-hero::before { right: -60px; bottom: -120px; width: 300px; height: 300px; border: 2px solid rgba(255,255,255,.07); box-shadow: 0 0 0 40px rgba(255,255,255,.03), 0 0 0 80px rgba(255,255,255,.02); }
.tafq-hero::after { left: -90px; top: -90px; width: 220px; height: 220px; border: 36px solid rgba(227,18,43,.10); }
.tafq-hero > * { position: relative; z-index: 1; }
.tafq-hero h1 { color: #fff; font-size: clamp(32px, 4.4vw, 52px); line-height: 1.08; margin: 0 auto; }
.tafq-hero h1 span { color: #ff4d61; }
.tafq-hero > p { color: rgba(255,255,255,.8); font-size: 18px; max-width: 640px; margin: 14px auto 0; }
.tafq-crumbs { display: flex; justify-content: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,.55); margin-bottom: 18px; }
.tafq-crumbs a { color: rgba(255,255,255,.8); }
.tafq-crumbs a:hover { color: #fff; }
.tafq-crumbs [aria-current] { color: #fff; font-weight: 600; }

.tafq-search { position: relative; max-width: 620px; margin: 30px auto 0; }
.tafq-search > .tafq-ico { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: var(--tafq-muted); width: 20px; height: 20px; pointer-events: none; }
.tafq .tafq-q { display: block; width: 100%; height: 58px; margin: 0; padding: 0 54px 0 52px; border: 2px solid transparent; border-radius: 999px; background: #fff; color: var(--tafq-text); font: inherit; font-size: 16px; box-shadow: 0 18px 40px rgba(0,0,0,.25); outline: none; -webkit-appearance: none; appearance: none; }
.tafq .tafq-q::placeholder { color: #9aa0ab; }
.tafq .tafq-q:focus { border-color: #ff4d61; }
.tafq .tafq-q::-webkit-search-cancel-button { display: none; }
.tafq .tafq-clear { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 50%; background: var(--tafq-bg); color: var(--tafq-text); cursor: pointer; }
.tafq .tafq-clear:hover { background: var(--tafq-line); }
.tafq-clear .tafq-ico { width: 16px; height: 16px; }

/* Layout */
.tafq-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 48px; align-items: start; }
.tafq-side { position: sticky; top: 110px; display: grid; gap: 22px; }

/* Chips */
.tafq-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 8px; }
.tafq .tafq-chip { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 999px; border: 1px solid var(--tafq-line); background: #fff; color: var(--tafq-navy-deep); font-size: 14px; font-weight: 700; line-height: 1.2; cursor: pointer; transition: background .15s, border-color .15s, color .15s; }
.tafq .tafq-chip:hover { border-color: var(--tafq-navy); background: #fff; color: var(--tafq-navy-deep); }
.tafq-chip .tafq-ico { width: 16px; height: 16px; color: var(--tafq-red); }
.tafq-chip b { display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px; background: var(--tafq-bg); color: var(--tafq-muted); font-size: 12px; }
.tafq .tafq-chip.is-on { background: var(--tafq-navy-deep); border-color: var(--tafq-navy-deep); color: #fff; }
.tafq-chip.is-on .tafq-ico { color: #ff6b7c; }
.tafq-chip.is-on b { background: rgba(255,255,255,.15); color: #fff; }
.tafq .tafq-chip:focus-visible, .tafq .tafq-q-btn:focus-visible, .tafq .tafq-btn:focus-visible, .tafq .tafq-clear:focus-visible { outline: 3px solid rgba(227,18,43,.45); outline-offset: 2px; }
.tafq-status { min-height: 22px; margin: 6px 0 6px !important; color: var(--tafq-muted); font-size: 14px; }

/* Groups + accordion */
.tafq-group { margin-top: 26px; }
.tafq-group:first-of-type { margin-top: 8px; }
.tafq-group-title { display: flex; align-items: center; gap: 12px; font-size: 22px; margin-bottom: 14px !important; scroll-margin-top: 120px; }
.tafq-group-ico { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 12px; background: #fdf0f1; color: var(--tafq-red); }
.tafq-group-ico .tafq-ico { width: 20px; height: 20px; }
.tafq-list { display: grid; gap: 12px; }
.tafq-item { border: 1px solid var(--tafq-line); border-radius: 16px; background: #fff; transition: border-color .15s, box-shadow .15s; scroll-margin-top: 120px; }
.tafq-item:hover { border-color: #cfd3dc; }
.tafq-item.is-open { border-color: rgba(27,42,107,.25); box-shadow: 0 14px 34px rgba(13,22,56,.08); }
.tafq-qh { margin: 0 !important; font-size: inherit !important; }
.tafq .tafq-q-btn { display: flex; align-items: center; justify-content: space-between; gap: 18px; width: 100%; margin: 0; padding: 18px 20px 18px 22px; border: 0; border-radius: 16px; background: transparent; color: var(--tafq-navy-deep); text-align: left; font-size: 16.5px; font-weight: 700; line-height: 1.4; cursor: pointer; }
.tafq .tafq-q-btn:hover, .tafq .tafq-q-btn:focus { background: transparent; color: var(--tafq-navy-deep); }
.tafq-pm { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: var(--tafq-bg); color: var(--tafq-navy); transition: transform .25s, background .15s, color .15s; }
.tafq-pm .tafq-ico { width: 16px; height: 16px; }
.tafq-item.is-open .tafq-pm { transform: rotate(45deg); background: var(--tafq-red); color: #fff; }
.tafq-a { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .28s ease; }
.tafq-a-in { overflow: hidden; visibility: hidden; transition: visibility .28s; }
.tafq-item.is-open .tafq-a { grid-template-rows: 1fr; }
.tafq-item.is-open .tafq-a-in { visibility: visible; }
.tafq-a-body { padding: 0 22px 20px; color: #4b5263; font-size: 15.5px; line-height: 1.7; }
.tafq-a-body p + p, .tafq-a-body p + ul, .tafq-a-body ul + p { margin-top: 10px !important; }
.tafq-a-body ul { display: grid; gap: 6px; margin-top: 10px !important; }
.tafq-a-body li { position: relative; padding-left: 22px; }
.tafq-a-body li::before { content: ""; position: absolute; left: 4px; top: .68em; width: 7px; height: 7px; border-radius: 50%; background: var(--tafq-red); }
.tafq-a-body a { color: var(--tafq-red); font-weight: 600; border-bottom: 1px solid rgba(227,18,43,.3); }
.tafq-a-body a:hover { color: var(--tafq-red-dark); border-bottom-color: currentColor; }
.tafq-a-body b, .tafq-a-body strong { color: var(--tafq-navy-deep); }
.tafq mark { background: #ffe1e5; color: inherit; padding: 0 2px; border-radius: 3px; }

/* No JS: show every answer. */
.tafq:not(.tafq-js) .tafq-a { grid-template-rows: 1fr; }
.tafq:not(.tafq-js) .tafq-a-in { visibility: visible; }
.tafq:not(.tafq-js) .tafq-pm, .tafq:not(.tafq-js) .tafq-chips, .tafq:not(.tafq-js) .tafq-search { display: none; }

.tafq-empty { margin-top: 18px; padding: 36px 24px; border-radius: 18px; border: 1px dashed #cfd3dc; background: var(--tafq-bg); text-align: center; }
.tafq-empty > .tafq-ico { width: 36px; height: 36px; color: var(--tafq-red); margin: 0 auto 10px; display: block; }
.tafq-empty p { color: var(--tafq-muted); margin-bottom: 16px !important; }

/* Side */
.tafq-help { position: relative; overflow: hidden; border-radius: 20px; padding: 28px 26px 28px; color: #fff; background: radial-gradient(80% 90% at 100% 100%, rgba(227,18,43,.22) 0%, rgba(227,18,43,0) 60%), linear-gradient(150deg, var(--tafq-navy) 0%, var(--tafq-navy-deep) 80%); box-shadow: 0 24px 60px rgba(13,22,56,.2); }
.tafq-help::after { content: ""; position: absolute; right: -70px; top: -70px; width: 180px; height: 180px; border-radius: 50%; border: 2px solid rgba(255,255,255,.06); box-shadow: 0 0 0 30px rgba(255,255,255,.02); pointer-events: none; }
.tafq-help > * { position: relative; z-index: 1; }
.tafq-help-ico { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 14px; background: rgba(227,18,43,.18); color: #ff6b7c; margin-bottom: 14px; }
.tafq-help-ico .tafq-ico { width: 24px; height: 24px; }
.tafq-help h2 { color: #fff; font-size: 22px; margin-bottom: 8px; }
.tafq-help > p { color: rgba(255,255,255,.75); font-size: 14.5px; }
.tafq-contact { display: grid; gap: 8px; margin-top: 16px !important; }
.tafq-contact a { display: inline-flex; align-items: center; gap: 10px; color: #fff; font-weight: 600; font-size: 15px; overflow-wrap: anywhere; }
.tafq-contact a:hover { color: #ff8a97; }
.tafq-contact .tafq-ico { color: #ff6b7c; width: 17px; height: 17px; }
.tafq-btns { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
.tafq .tafq-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 20px; border-radius: 999px; font-weight: 700; font-size: 14px; line-height: 1.2; white-space: nowrap; border: 1px solid transparent; transition: background .15s, transform .15s; }
.tafq .tafq-btn:hover { transform: translateY(-1px); }
.tafq .tafq-btn-red { background: var(--tafq-red); color: #fff; box-shadow: 0 10px 24px rgba(227,18,43,.3); }
.tafq .tafq-btn-red:hover { background: var(--tafq-red-dark); color: #fff; }
.tafq .tafq-btn-ghost { border-color: rgba(255,255,255,.25); color: #fff; }
.tafq .tafq-btn-ghost:hover { background: rgba(255,255,255,.1); color: #fff; }
.tafq-btn .tafq-ico { width: 16px; height: 16px; }

.tafq-links { padding: 22px 24px; border: 1px solid var(--tafq-line); border-radius: 18px; background: #fff; }
.tafq-links h2 { font-size: 13px; letter-spacing: .12em; text-transform: uppercase; color: var(--tafq-muted); margin-bottom: 8px; }
.tafq-links li + li { border-top: 1px solid var(--tafq-line); }
.tafq-links a { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 0; color: var(--tafq-navy-deep); font-weight: 700; font-size: 15px; }
.tafq-links a .tafq-ico { width: 16px; height: 16px; color: var(--tafq-red); transition: transform .15s; }
.tafq-links a:hover { color: var(--tafq-red); }
.tafq-links a:hover .tafq-ico { transform: translateX(3px); }

@media (max-width: 1000px) {
	.tafq-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
	.tafq-side { position: static; grid-template-columns: 1fr 1fr; }
}
@media (max-width: 700px) {
	.tafq-side { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
	.tafq-wrap { padding: 0 16px; }
	.tafq-section { padding: 28px 0 56px; }
	.tafq-section.tafq-top { padding-top: 16px; }
	.tafq-hero { padding: 40px 18px 40px; border-radius: 18px; }
	.tafq-hero > p { font-size: 16px; }
	.tafq .tafq-q { height: 52px; font-size: 15px; padding-left: 46px; }
	.tafq-search > .tafq-ico { left: 17px; }
	.tafq-chips { flex-wrap: nowrap; overflow-x: auto; margin: 0 -16px 8px; padding: 2px 16px 6px; scrollbar-width: none; }
	.tafq-chips::-webkit-scrollbar { display: none; }
	.tafq .tafq-chip { flex: 0 0 auto; }
	.tafq-group-title { font-size: 19px; }
	.tafq-group-ico { width: 36px; height: 36px; }
	.tafq .tafq-q-btn { padding: 16px 16px 16px 18px; font-size: 15.5px; gap: 12px; }
	.tafq-a-body { padding: 0 18px 18px; font-size: 15px; }
	.tafq-help { padding: 24px 20px; }
}
@media (prefers-reduced-motion: reduce) {
	.tafq *, .tafq *::before { transition: none !important; }
}
</style>
<script id="ta-faq-js">
/* TransAsia FAQ page: accordion, keyboard navigation, topic chips, live search, #question links. */
(function () {
	function init(root) {
		if (root.classList.contains('tafq-js')) { return; }
		root.classList.add('tafq-js');
		var items = [].slice.call(root.querySelectorAll('.tafq-item'));
		var groups = [].slice.call(root.querySelectorAll('.tafq-group'));
		var chips = [].slice.call(root.querySelectorAll('.tafq-chip'));
		var input = root.querySelector('.tafq-q');
		var clear = root.querySelector('.tafq-clear');
		var status = root.querySelector('.tafq-status');
		var empty = root.querySelector('.tafq-empty');
		var cat = '';

		items.forEach(function (it) {
			var t = it.querySelector('.tafq-q-text');
			it._q = t.textContent;
			it._text = (it._q + ' ' + it.querySelector('.tafq-a-body').textContent).toLowerCase();
		});

		function setOpen(it, open) {
			it.classList.toggle('is-open', open);
			it.querySelector('.tafq-q-btn').setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		function buttons() {
			return items.filter(function (it) { return it.offsetParent !== null; }).map(function (it) { return it.querySelector('.tafq-q-btn'); });
		}

		root.addEventListener('click', function (e) {
			var btn = e.target.closest('.tafq-q-btn');
			if (btn) {
				var it = btn.closest('.tafq-item');
				var open = !it.classList.contains('is-open');
				setOpen(it, open);
				if (open && history.replaceState) { history.replaceState(null, '', '#' + it.id); }
				return;
			}
			var chip = e.target.closest('.tafq-chip');
			if (chip) {
				cat = chip.getAttribute('data-cat');
				chips.forEach(function (c) { var on = c === chip; c.classList.toggle('is-on', on); c.setAttribute('aria-pressed', on ? 'true' : 'false'); });
				apply();
			}
		});

		// Arrow keys move between questions; Home/End jump to first/last. Enter/Space open (native button).
		root.addEventListener('keydown', function (e) {
			if (!e.target.classList.contains('tafq-q-btn')) { return; }
			var list = buttons(), i = list.indexOf(e.target), to = -1;
			if (e.key === 'ArrowDown') { to = (i + 1) % list.length; }
			else if (e.key === 'ArrowUp') { to = (i - 1 + list.length) % list.length; }
			else if (e.key === 'Home') { to = 0; }
			else if (e.key === 'End') { to = list.length - 1; }
			if (to > -1) { e.preventDefault(); list[to].focus(); }
		});

		function esc(s) { return s.replace(/[&<>"]/g, function (m) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[m]; }); }

		function apply() {
			var q = input ? input.value.trim().toLowerCase() : '';
			var words = q.split(/\s+/).filter(Boolean);
			var shown = 0;
			items.forEach(function (it) {
				var g = it.closest('.tafq-group').getAttribute('data-cat');
				var ok = (!cat || cat === g) && words.every(function (w) { return it._text.indexOf(w) > -1; });
				it.hidden = !ok;
				if (ok) { shown++; }
				// Highlight matching words in the question.
				var t = it.querySelector('.tafq-q-text'), html = esc(it._q);
				if (words.length && ok) {
					var re = new RegExp('(' + words.map(function (w) { return w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); }).join('|') + ')', 'gi');
					html = html.replace(re, '<mark>$1</mark>');
				}
				t.innerHTML = html;
				// While searching, open the first few matches so the answer is visible.
				if (words.length) { setOpen(it, ok && shown <= 3); }
			});
			groups.forEach(function (g) {
				g.hidden = !g.querySelector('.tafq-item:not([hidden])');
			});
			if (empty) { empty.hidden = shown > 0; }
			if (clear) { clear.hidden = !q; }
			if (status) {
				status.textContent = words.length ? (shown === 1 ? '1 question found' : shown + ' questions found') : '';
			}
		}

		if (input) {
			var timer;
			input.addEventListener('input', function () {
				clearTimeout(timer);
				timer = setTimeout(function () {
					// A search looks across every topic.
					if (input.value.trim() && cat) {
						cat = '';
						chips.forEach(function (c) { var on = !c.getAttribute('data-cat'); c.classList.toggle('is-on', on); c.setAttribute('aria-pressed', on ? 'true' : 'false'); });
					}
					apply();
				}, 120);
			});
			input.addEventListener('keydown', function (e) {
				if (e.key === 'Escape') { input.value = ''; items.forEach(function (it) { setOpen(it, false); }); apply(); }
			});
		}
		if (clear) {
			clear.addEventListener('click', function () { input.value = ''; items.forEach(function (it) { setOpen(it, false); }); apply(); input.focus(); });
		}

		// Open the question in the address (#question-id), e.g. links shared from WhatsApp.
		function fromHash() {
			var id = decodeURIComponent((location.hash || '').slice(1));
			if (!id) { return; }
			var it = document.getElementById(id);
			if (it && root.contains(it) && it.classList.contains('tafq-item')) {
				setOpen(it, true);
				setTimeout(function () { it.scrollIntoView({ block: 'start' }); }, 50);
			}
		}
		fromHash();
		window.addEventListener('hashchange', fromHash);
	}
	function boot() { [].forEach.call(document.querySelectorAll('.tafq'), init); }
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', boot); } else { boot(); }
})();
</script>
	<?php
	return ob_get_clean();
}
