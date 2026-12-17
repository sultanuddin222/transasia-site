<?php
/**
 * TransAsia Autos: LEGAL PAGES snippet  ->  [ta_terms] and [ta_privacy] shortcodes
 *
 * One snippet for both legal pages: a shared layout (hero, sticky "On this page" contents with the
 * current section highlighted, numbered sections, "Questions?" contact card) with two content blocks.
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Shortcodes (drop into an Elementor "Shortcode" widget in a Full Width section with 0 padding):
 *   [ta_terms]     Terms and Conditions page body
 *   [ta_privacy]   Privacy Policy page body
 *   [ta_legal page="terms"]  same as above, by key (handy if you add a third page to 'pages')
 *
 * All texts are in ta_legal_config() below. Works on its own: it does not need the other TransAsia snippets.
 *
 * Writing the page text ('body' of each page), one item per line:
 *   1. Heading          a line starting with a number and a dot starts a new numbered section
 *   * Item              a line starting with "* " is a bullet (consecutive lines form one list)
 *   [contact]           shows the company name, address and email block (from 'company' settings)
 *   anything else       a paragraph. Text before section 1 is the introduction.
 * Section ids and the contents list are made from the headings automatically,
 * e.g. "8. Deposits and Payments" -> #deposits-and-payments.
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * ===================================================================== */
function ta_legal_config() {
	return array(
		// Shared by both pages
		'toc_title'    => 'On this page',
		'phone'        => '+6592357667',
		'phone_label'  => '+65 9235 7667',
		'email'        => 'support@transasiaautos.com',
		'contact_url'  => '', // '' = the page with slug contact-us (or contact)
		'contact_btn'  => 'Contact us',

		// Pages these texts link to. '' = found by slug (privacy-policy, refund-policy, terms-and-conditions).
		'privacy_url'  => '',
		'refund_url'   => '',
		'terms_url'    => '',

		// Company block shown where a page's text has the line [contact]
		'company'      => array(
			'name'          => 'Trans Asia Autos PTE LTD',
			'address_label' => 'Address:',
			'address'       => array( '111 North Bridge Road, #08-16,', 'Peninsula Plaza,', 'Singapore 179098' ),
			'email_label'   => 'Email:',
		),

		// Space kept above the sticky contents list for your sticky site header (px).
		'sticky_top'        => 120,
		'sticky_top_mobile' => 84,

		'pages' => array(

			/* ------------------------------------------------ Terms and Conditions */
			'terms' => array(
				'eyebrow'    => 'Legal',
				'title'      => 'Terms &amp; <span>Conditions</span>',
				'crumb'      => 'Terms and Conditions',
				'hero_text'  => '', // optional line under the title
				'updated'    => 'Last Updated: August 12, 2026',
				'help_title' => 'Questions about these terms?',
				'help_text'  => 'Get in touch with our team about a vehicle listing, a purchase or an export transaction.',
				// Words in the text that become links: phrase => url key ('privacy', 'refund', 'terms') or a full URL.
				'links'      => array( 'Refund Policy' => 'refund', 'Privacy Policy' => 'privacy' ),
				'body'       => <<<'TXT'
Welcome to transasiaautos.com, the website of Trans Asia Autos PTE LTD (“Trans Asia Autos”, “we”, “us”, or “our”).
These Terms and Conditions govern your access to and use of our website and apply to enquiries, vehicle listings, vehicle purchases, export arrangements, and related transactions with Trans Asia Autos PTE LTD.
By accessing our website or engaging with us regarding a vehicle purchase or export transaction, you agree to these Terms and Conditions. If you do not agree with these terms, please do not use our website or proceed with a transaction.
1. About Our Business
Trans Asia Autos PTE LTD is a Singapore-based company engaged in the trading and export of Japanese used vehicles to customers and business partners internationally.
We assist customers with vehicle sourcing, vehicle purchasing, export documentation, and international shipping arrangements.
2. Website Use
You may use this website for lawful purposes and to:
* Browse available vehicle listings
* Review vehicle information
* Submit enquiries
* Request quotations
* Contact our team regarding vehicle purchases
* Obtain information about our export and trading activities
You must not use the website to:
* Submit false, misleading, or fraudulent information
* Attempt to gain unauthorised access to our website or systems
* Interfere with the operation or security of the website
* Copy, reproduce, scrape, or commercially exploit website content without permission
* Use automated systems to collect vehicle listings or website information without our written consent
* Engage in any activity that violates applicable laws or regulations
3. Vehicle Listings
Vehicle listings displayed on our website are provided for general information and may include details such as:
* Make and model
* Year of manufacture
* Mileage
* Engine specifications
* Transmission
* Fuel type
* Vehicle photographs
* Auction or inspection information, where available
* Price or estimated price
* Vehicle location or availability
Vehicle availability, specifications, mileage, condition, and pricing may change without prior notice.
A vehicle appearing on the website does not necessarily mean that the vehicle remains available for purchase.
Customers should contact Trans Asia Autos PTE LTD to confirm the current availability, price, specifications, and status of any vehicle before making a payment or purchase decision.
4. Used Vehicle Condition
All vehicles offered through Trans Asia Autos are used vehicles unless expressly stated otherwise.
Used vehicles may have normal signs of previous use, including:
* Cosmetic wear
* Scratches or dents
* Interior wear
* Mechanical wear
* Replacement or repaired components
* Signs of previous repairs
* Age-related deterioration
Vehicle photographs and descriptions are provided to assist customers in evaluating a vehicle. Customers should carefully review all available information and ask questions regarding any aspect of a vehicle before confirming a purchase.
Where available, auction sheets, inspection reports, photographs, and other documentation may be provided for customer review.
5. Vehicle Information
We make reasonable efforts to provide accurate information about vehicles listed on our website. However, vehicle information may originate from auction houses, suppliers, manufacturers, inspection companies, or other third parties.
Where information is provided by a third party, Trans Asia Autos PTE LTD cannot guarantee that every third-party detail will always be complete, current, or error-free.
Customers are encouraged to conduct appropriate due diligence and request clarification regarding any information that is important to their purchase decision.
6. Prices and Quotations
Prices displayed on the website may change at any time.
Unless expressly stated otherwise, website prices may not include all costs associated with purchasing and importing a vehicle.
Depending on the transaction, additional costs may include:
* Shipping charges
* Port charges
* Documentation fees
* Customs duties
* Import taxes
* Registration fees
* Local transportation
* Storage charges
* Insurance
* Customs clearance
* Other destination-country charges
A quotation issued by Trans Asia Autos PTE LTD will specify the applicable costs and conditions where appropriate.
A quotation does not constitute a binding sale unless expressly confirmed by Trans Asia Autos PTE LTD.
7. Vehicle Purchase
A vehicle purchase becomes confirmed only after the applicable purchasing requirements have been completed and Trans Asia Autos PTE LTD has confirmed the transaction.
Depending on the vehicle and transaction, confirmation may require:
* Customer approval
* Payment or deposit
* Confirmation of vehicle availability
* Completion of required documentation
* Acceptance of applicable purchase and export terms
Customers should not assume that a vehicle has been secured until written confirmation has been provided by Trans Asia Autos PTE LTD.
8. Deposits and Payments
Customers may be required to pay a deposit, advance payment, or full purchase amount depending on the transaction.
Payments must be made using the payment method and account details officially provided by Trans Asia Autos PTE LTD.
Customers should verify payment instructions with our authorised representatives before transferring funds.
Once a payment has been committed toward vehicle purchase, auction fees, transportation, documentation, shipping, or other third-party costs, cancellation and refund eligibility may be affected.
Please refer to our Refund Policy for additional information regarding cancellations and refunds.
9. Japanese Auction Purchases
Where Trans Asia Autos PTE LTD assists a customer in purchasing a vehicle through a Japanese auction, the customer authorises us to proceed with the purchase according to the agreed instructions.
Once a successful auction purchase has been completed, cancellation may not be possible.
Auction-related expenses and other costs incurred after a successful purchase may be non-refundable.
Customers are responsible for reviewing available vehicle information before authorising us to proceed with an auction purchase.
10. Export Documentation
We may assist with the preparation and processing of documents required for vehicle export.
Depending on the destination and transaction, documentation may include:
* Commercial invoices
* Export certificates
* Bills of lading
* Vehicle-related documents
* Shipping documents
* Customs-related documents
* Other documents required by the destination country
Customers are responsible for providing accurate information and documents required to complete the transaction.
11. Import Requirements
Customers are responsible for understanding and complying with the laws, regulations, technical requirements, taxes, duties, registration requirements, and import restrictions applicable in their destination country.
Requirements may vary significantly between countries.
Trans Asia Autos PTE LTD does not guarantee that a vehicle will satisfy every requirement imposed by the customer’s destination country unless such compliance has been expressly confirmed in writing.
Customers should consult the relevant authorities or qualified local professionals before purchasing a vehicle for import.
12. International Shipping
We may arrange international shipping through third-party shipping companies, freight forwarders, agents, or logistics providers.
Shipping schedules and delivery times may be affected by factors outside our control, including:
* Port congestion
* Vessel schedules
* Weather conditions
* Customs delays
* Government restrictions
* Shipping disruptions
* Documentation issues
* Force majeure events
Estimated shipping dates are provided for guidance and are not guaranteed unless expressly agreed otherwise in writing.
13. Shipping and Destination Charges
Unless specifically included in a written quotation, the customer may be responsible for charges imposed at the destination country.
These may include:
* Import duties
* Taxes
* Customs clearance fees
* Port handling charges
* Storage fees
* Local transportation
* Registration charges
* Inspection fees
* Other government or third-party charges
Customers should obtain information about applicable destination-country costs before completing a purchase.
14. Delivery and Inspection
Customers should inspect the vehicle as soon as reasonably possible after receiving it.
If there is an apparent issue with the vehicle or shipment, customers should notify Trans Asia Autos PTE LTD promptly and provide relevant photographs, documents, and supporting information.
Where the issue involves a shipping company, insurer, port, customs authority, or other third party, we may assist with communication where reasonably possible. Any claim may remain subject to the terms of the relevant third-party provider.
15. Refunds and Cancellations
Refunds and cancellations are governed by our separate Refund Policy.
Because vehicle export transactions may involve non-refundable auction, transportation, documentation, port, and shipping costs, a cancellation may result in deductions or may not be eligible for a refund.
Nothing in these Terms and Conditions is intended to exclude any rights that cannot lawfully be excluded under applicable law.
16. Warranty
Unless expressly stated in writing, vehicles sold through Trans Asia Autos PTE LTD are used vehicles and are not sold with a manufacturer warranty from Trans Asia Autos.
Where a particular vehicle is sold with a warranty or other written guarantee, the specific warranty terms provided for that transaction will apply.
Nothing in these Terms and Conditions excludes or limits any mandatory warranty, consumer, or statutory rights that apply under applicable law.
17. Third-Party Services
Our business may rely on third-party providers, including:
* Japanese vehicle auctions
* Vehicle suppliers
* Inspection companies
* Shipping companies
* Freight forwarders
* Customs agents
* Payment providers
* Banks and financial institutions
* Technology and hosting providers
Third-party services may be subject to their own terms and conditions.
Trans Asia Autos PTE LTD is not responsible for matters exclusively caused by a third party, although we may assist customers in resolving issues where reasonably possible.
18. Website Availability
We aim to keep our website available and operational; however, we do not guarantee that the website will always be available, uninterrupted, secure, or free from errors.
The website may occasionally be unavailable due to maintenance, technical issues, updates, hosting problems, or circumstances beyond our reasonable control.
19. Intellectual Property
Unless otherwise stated, the content published on this website, including text, graphics, photographs, logos, branding, layout, and other materials, belongs to or is used by Trans Asia Autos PTE LTD under appropriate rights.
You may not reproduce, modify, distribute, republish, sell, or commercially exploit website content without our prior written permission.
Vehicle photographs or information supplied by third parties may remain the property of their respective owners.
20. External Links
Our website may contain links to third-party websites.
These links may be provided for convenience or informational purposes. Trans Asia Autos PTE LTD does not control and is not responsible for the content, availability, security, or privacy practices of external websites.
Accessing third-party websites is at your own discretion and risk.
21. Limitation of Liability
To the fullest extent permitted by applicable law, Trans Asia Autos PTE LTD will not be responsible for losses arising solely from circumstances beyond our reasonable control, including delays or failures caused by shipping companies, ports, customs authorities, government actions, natural events, or other third parties.
Nothing in these Terms and Conditions excludes or limits liability where such exclusion or limitation is prohibited by applicable law.
Nothing in these Terms and Conditions is intended to exclude or restrict mandatory consumer rights or statutory remedies that apply to a transaction.
22. Force Majeure
We will not be responsible for delays or failures in performing our obligations where such delay or failure results from circumstances beyond our reasonable control.
Such circumstances may include:
* Natural disasters
* War or civil unrest
* Government restrictions
* Port closures
* Strikes
* Pandemics or public health emergencies
* Shipping disruptions
* Customs restrictions
* Severe weather
* Cybersecurity incidents
* Infrastructure or telecommunications failures
We will make reasonable efforts to minimise the impact of such events where practicable.
23. Privacy
Your use of our website and submission of personal information is also subject to our Privacy Policy.
The Privacy Policy explains how Trans Asia Autos PTE LTD collects, uses, discloses, stores, and protects personal information.
24. Customer Responsibilities
Customers are responsible for:
* Providing accurate contact and delivery information
* Reviewing vehicle information before purchase
* Confirming that the vehicle is suitable for their intended use
* Understanding destination-country import requirements
* Providing required documents promptly
* Making payments according to agreed terms
* Paying applicable destination-country charges
* Inspecting the vehicle after delivery
* Communicating promptly regarding any issues or concerns
25. Changes to These Terms
Trans Asia Autos PTE LTD may update these Terms and Conditions from time to time to reflect changes in our business, website, services, or applicable legal requirements.
The updated version will be published on this page with a revised “Last Updated” date.
Your continued use of the website after changes are published constitutes acceptance of the updated website terms, to the extent permitted by applicable law.
26. Severability
If any provision of these Terms and Conditions is determined to be invalid, unlawful, or unenforceable, that provision will be interpreted or modified to the extent necessary to make it enforceable, where permitted by law.
The remaining provisions will continue to apply.
27. Governing Law
These Terms and Conditions are governed by the laws of Singapore, unless applicable mandatory law provides otherwise.
Any dispute arising in connection with these Terms and Conditions or a transaction with Trans Asia Autos PTE LTD will be subject to the applicable jurisdiction and dispute-resolution requirements under Singapore law, subject to any mandatory rights or remedies available to the customer.
28. Contact Us
If you have questions regarding these Terms and Conditions, a vehicle listing, a purchase, or an export transaction, please contact us.
[contact]
TXT
			),

			/* ------------------------------------------------ Privacy Policy */
			'privacy' => array(
				'eyebrow'    => 'Legal',
				'title'      => 'Privacy <span>Policy</span>',
				'crumb'      => 'Privacy Policy',
				'hero_text'  => '',
				'updated'    => 'Last Updated: August 12, 2026',
				'help_title' => 'Questions about your privacy?',
				'help_text'  => 'Get in touch with our team about this policy or an access or correction request.',
				'links'      => array(),
				'body'       => <<<'TXT'
Trans Asia Autos PTE LTD (“Trans Asia Autos”, “we”, “us”, or “our”) respects your privacy and is committed to protecting the personal information you provide when using our website, contacting us, browsing our vehicle listings, or engaging with our Japanese used car export and trading services.
This Privacy Policy explains how we collect, use, disclose, store, and protect your personal information.
By using transasiaautos.com, you acknowledge the practices described in this Privacy Policy.
1. Information We Collect
We may collect personal information that you voluntarily provide when you interact with us, including when you:
* Submit an enquiry through our website
* Request information about a vehicle
* Request a quotation
* Contact us by email
* Express interest in purchasing or importing a vehicle
* Communicate with our team regarding an order or shipment
* Subscribe to communications or updates, where applicable
Depending on how you interact with us, the information collected may include:
* Full name
* Email address
* Telephone or WhatsApp number
* Country and destination details
* Billing or business information
* Vehicle preferences
* Shipping or delivery information
* Information contained in your enquiries or correspondence
* Any other information you voluntarily provide
We may also collect certain technical information automatically when you visit our website, such as your IP address, browser type, device information, pages visited, referring website, and general website usage information.
2. How We Use Your Information
We may use the information we collect for purposes including:
* Responding to enquiries and requests
* Providing vehicle information and quotations
* Assisting with vehicle selection and sourcing
* Processing vehicle purchases and export arrangements
* Arranging shipping and delivery
* Preparing or processing relevant documentation
* Communicating with customers regarding enquiries, purchases, and shipments
* Providing customer support
* Improving our website, vehicle listings, and customer experience
* Understanding website usage and improving website performance
* Preventing fraud, misuse, or unauthorised activity
* Complying with applicable legal and regulatory requirements
We will generally use personal information only for purposes that are reasonably appropriate to our relationship with you and as permitted by applicable law.
3. Disclosure of Personal Information
We may disclose personal information where reasonably necessary to provide our services or complete transactions.
Depending on the circumstances, information may be shared with:
* Vehicle suppliers, auction houses, or business partners
* Shipping and logistics providers
* Freight forwarders and shipping agents
* Customs and clearance providers
* Payment service providers
* Professional advisers and service providers
* IT, hosting, website, and technology providers
* Government authorities, regulators, or law enforcement agencies where required or permitted by law
We do not intend to sell your personal information to third parties.
Where third-party service providers process personal information on our behalf, we take reasonable steps to ensure that the information is handled appropriately and protected in accordance with applicable requirements.
4. International Data Transfers
Trans Asia Autos PTE LTD operates in the international vehicle export and trading industry. As a result, personal information may need to be transferred to or accessed by service providers, business partners, shipping companies, agents, or other parties located outside Singapore.
Where personal information is transferred outside Singapore, we will take appropriate steps required under applicable law to ensure that the transferred information receives a standard of protection comparable to that required under Singapore’s PDPA.
5. Cookies and Website Technologies
Our website may use cookies and similar technologies to improve website functionality, understand how visitors use the website, and improve our online services.
Cookies may help us understand information such as:
* Pages visited
* Website usage patterns
* General visitor activity
* Browser and device information
You may adjust your browser settings to accept or decline cookies. Disabling certain cookies may affect some website functionality.
6. Third-Party Websites
Our website may contain links to third-party websites, platforms, or services.
These third-party websites operate independently and may have their own privacy policies and practices. Trans Asia Autos PTE LTD is not responsible for the privacy practices, content, or security of third-party websites.
We encourage you to review the privacy policy of any external website before providing personal information.
7. Protection of Personal Information
We take reasonable steps to protect personal information against unauthorised access, collection, use, disclosure, copying, modification, disposal, or similar risks.
However, no method of transmission over the internet or electronic storage system can be guaranteed to be completely secure. Therefore, while we take reasonable measures to protect your information, we cannot guarantee absolute security.
8. Retention of Personal Information
We retain personal information only for as long as reasonably necessary to fulfil the purposes for which it was collected, provide our services, maintain appropriate business records, resolve disputes, and comply with applicable legal or regulatory requirements.
When personal information is no longer required, we will take reasonable steps to delete, anonymise, or dispose of it appropriately, subject to applicable legal and business requirements.
9. Access and Correction
You may contact us to request access to personal information that we hold about you or to request correction of inaccurate or incomplete information, subject to applicable legal requirements and exceptions.
We may need to verify your identity before processing an access or correction request.
10. Withdrawal of Consent
Where we rely on your consent to collect, use, or disclose personal information, you may contact us to withdraw your consent, subject to applicable legal or contractual restrictions.
Please note that withdrawing consent may affect our ability to provide certain services, respond to particular requests, or complete transactions.
11. Accuracy of Personal Information
We rely on the information provided by customers and website users to communicate with them and provide our services.
Please provide accurate and up-to-date information and notify us if any information you have provided changes.
12. Children’s Privacy
Our website and services are primarily intended for adults and business customers. We do not knowingly seek to collect personal information from children without appropriate consent where such consent is required by applicable law.
If you believe that a child has provided personal information to us, please contact us so that we can review and take appropriate action.
13. Changes to This Privacy Policy
We may update or modify this Privacy Policy from time to time to reflect changes in our business practices, technology, services, or applicable laws and regulations.
Any updated version will be published on this page with a revised “Last Updated” date.
We encourage you to review this Privacy Policy periodically.
14. Contact Us
If you have questions about this Privacy Policy, wish to make an access or correction request, or have concerns about how your personal information is handled, please contact us.
[contact]
We will review privacy-related enquiries and requests and respond within a reasonable period, subject to applicable requirements.
15. Applicable Law
This Privacy Policy is intended to operate in accordance with applicable laws and regulations, including Singapore’s Personal Data Protection Act 2012 (PDPA), where applicable.
Nothing in this Privacy Policy limits any rights or obligations that cannot lawfully be excluded or restricted under applicable law.
TXT
			),
		),
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_terms', function () { return ta_legal_render( 'terms' ); } );
add_shortcode( 'ta_privacy', function () { return ta_legal_render( 'privacy' ); } );
add_shortcode( 'ta_legal', function ( $atts ) {
	$a = shortcode_atts( array( 'page' => 'terms' ), $atts, 'ta_legal' );
	return ta_legal_render( sanitize_key( $a['page'] ) );
} );

/** URL of a site page: the configured one, else the first slug that exists, else /<first slug>/. */
function ta_legal_page_url( $set, $slugs ) {
	if ( $set ) {
		return $set;
	}
	foreach ( $slugs as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			return get_permalink( $p );
		}
	}
	return home_url( '/' . $slugs[0] . '/' );
}

function ta_legal_url( $key ) {
	$c = ta_legal_config();
	switch ( $key ) {
		case 'privacy':
			return ta_legal_page_url( $c['privacy_url'], array( 'privacy-policy' ) );
		case 'refund':
			return ta_legal_page_url( $c['refund_url'], array( 'refund-policy' ) );
		case 'terms':
			return ta_legal_page_url( $c['terms_url'], array( 'terms-and-conditions' ) );
		case 'contact':
			return ta_legal_page_url( $c['contact_url'], array( 'contact', 'contact-us' ) );
	}
	return $key; // already a URL
}

/** Allows only <span>, <b>, <br> in titles (for the red accent). */
function ta_legal_t( $s ) {
	return wp_kses( $s, array( 'span' => array(), 'b' => array(), 'br' => array() ) );
}

/** Escapes one line of text, then turns the configured phrases and email addresses into links. */
function ta_legal_inline( $text, $links ) {
	$out = esc_html( $text );
	$map = array();
	foreach ( $links as $phrase => $target ) {
		$map[ esc_html( $phrase ) ] = '<a class="talg-link" href="' . esc_url( ta_legal_url( $target ) ) . '">' . esc_html( $phrase ) . '</a>';
	}
	if ( $map ) {
		$out = strtr( $out, $map ); // one pass, so a link is never linked twice
	}
	return preg_replace( '/\b([A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})\b/', '<a class="talg-link" href="mailto:$1">$1</a>', $out );
}

/** Splits a page's 'body' into intro blocks and numbered sections. */
function ta_legal_parse( $body ) {
	$intro    = array();
	$sections = array();
	$used     = array();
	$cur      = null;
	foreach ( preg_split( '/\r\n|\r|\n/', $body ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( preg_match( '/^(\d+)\.\s+(.+)$/u', $line, $m ) ) {
			$id = sanitize_title( $m[2] );
			$id = $id ? $id : 'section-' . $m[1];
			$base = $id;
			$n    = 2;
			while ( isset( $used[ $id ] ) ) {
				$id = $base . '-' . $n++;
			}
			$used[ $id ] = true;
			$sections[]  = array( 'num' => (int) $m[1], 'title' => $m[2], 'id' => $id, 'blocks' => array() );
			$cur         = count( $sections ) - 1;
			continue;
		}
		if ( null === $cur ) {
			$blocks = &$intro;
		} else {
			$blocks = &$sections[ $cur ]['blocks'];
		}
		if ( 0 === strpos( $line, '* ' ) ) {
			$last = count( $blocks ) - 1;
			if ( $last >= 0 && 'ul' === $blocks[ $last ]['type'] ) {
				$blocks[ $last ]['items'][] = substr( $line, 2 );
			} else {
				$blocks[] = array( 'type' => 'ul', 'items' => array( substr( $line, 2 ) ) );
			}
		} elseif ( '[contact]' === strtolower( $line ) ) {
			$blocks[] = array( 'type' => 'contact' );
		} else {
			$blocks[] = array( 'type' => 'p', 'text' => $line );
		}
		unset( $blocks );
	}
	return array( $intro, $sections );
}

function ta_legal_blocks( $blocks, $links ) {
	$c   = ta_legal_config();
	$out = '';
	foreach ( $blocks as $b ) {
		if ( 'p' === $b['type'] ) {
			$out .= '<p>' . ta_legal_inline( $b['text'], $links ) . '</p>';
		} elseif ( 'ul' === $b['type'] ) {
			// Lists of short items show in two columns on wide screens.
			$short = count( $b['items'] ) >= 6;
			foreach ( $b['items'] as $it ) {
				if ( function_exists( 'mb_strlen' ) ? mb_strlen( $it ) > 42 : strlen( $it ) > 42 ) {
					$short = false;
				}
			}
			$out .= '<ul class="talg-list' . ( $short ? ' is-cols' : '' ) . '">';
			foreach ( $b['items'] as $it ) {
				$out .= '<li>' . ta_legal_inline( $it, $links ) . '</li>';
			}
			$out .= '</ul>';
		} elseif ( 'contact' === $b['type'] ) {
			$co   = $c['company'];
			$out .= '<div class="talg-co"><p class="talg-co-name">' . esc_html( $co['name'] ) . '</p><dl>';
			$out .= '<div><dt>' . ta_legal_icon( 'pin' ) . esc_html( $co['address_label'] ) . '</dt><dd>' . implode( '<br>', array_map( 'esc_html', $co['address'] ) ) . '</dd></div>';
			$out .= '<div><dt>' . ta_legal_icon( 'mail' ) . esc_html( $co['email_label'] ) . '</dt><dd><a class="talg-link" href="mailto:' . esc_attr( $c['email'] ) . '">' . esc_html( $c['email'] ) . '</a></dd></div>';
			$out .= '</dl></div>';
		}
	}
	return $out;
}

function ta_legal_icon( $name ) {
	$p = array(
		'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'  => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'   => '<path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'list'  => '<path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/>',
		'chev'  => '<path d="m6 9 6 6 6-6"/>',
		'cal'   => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
		'up'    => '<path d="M12 19V5M6 11l6-6 6 6"/>',
	);
	return '<svg class="talg-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/* ---------------------------------------------------------------- Page */

function ta_legal_render( $key ) {
	$c = ta_legal_config();
	if ( empty( $c['pages'][ $key ] ) ) {
		return '';
	}
	$pg    = $c['pages'][ $key ];
	$links = isset( $pg['links'] ) ? $pg['links'] : array();
	list( $intro, $sections ) = ta_legal_parse( $pg['body'] );
	if ( ! $sections ) {
		return '';
	}
	$tel  = preg_replace( '/[^0-9+]/', '', $c['phone'] );
	$help = function ( $where ) use ( $c, $pg, $tel ) {
		ob_start();
		?>
		<div class="talg-help <?php echo esc_attr( $where ); ?>">
			<h2><?php echo esc_html( $pg['help_title'] ); ?></h2>
			<?php if ( $pg['help_text'] ) : ?><p><?php echo esc_html( $pg['help_text'] ); ?></p><?php endif; ?>
			<ul class="talg-help-list">
				<?php if ( $c['phone'] ) : ?><li><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo ta_legal_icon( 'phone' ); ?><span><?php echo esc_html( $c['phone_label'] ); ?></span></a></li><?php endif; ?>
				<?php if ( $c['email'] ) : ?><li><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo ta_legal_icon( 'mail' ); ?><span><?php echo esc_html( $c['email'] ); ?></span></a></li><?php endif; ?>
			</ul>
			<a class="talg-btn" href="<?php echo esc_url( ta_legal_url( 'contact' ) ); ?>"><span><?php echo esc_html( $c['contact_btn'] ); ?></span><i><?php echo ta_legal_icon( 'arrow' ); ?></i></a>
		</div>
		<?php
		return ob_get_clean();
	};

	ob_start();
	?>
	<section class="talg-section talg-top"><div class="talg-wrap">
		<div class="talg-hero">
			<nav class="talg-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span>/</span><span aria-current="page"><?php echo esc_html( $pg['crumb'] ); ?></span></nav>
			<span class="talg-eyebrow"><?php echo esc_html( $pg['eyebrow'] ); ?></span>
			<h1><?php echo ta_legal_t( $pg['title'] ); ?></h1>
			<?php if ( $pg['hero_text'] ) : ?><p class="talg-hero-text"><?php echo esc_html( $pg['hero_text'] ); ?></p><?php endif; ?>
			<?php if ( $pg['updated'] ) : ?><p class="talg-updated"><?php echo ta_legal_icon( 'cal' ); ?><span><?php echo esc_html( $pg['updated'] ); ?></span></p><?php endif; ?>
		</div>
	</div></section>

	<section class="talg-section"><div class="talg-wrap talg-grid">
		<aside class="talg-aside">
			<nav class="talg-toc" aria-label="<?php echo esc_attr( $c['toc_title'] ); ?>">
				<button type="button" class="talg-toc-btn" aria-expanded="false">
					<?php echo ta_legal_icon( 'list' ); ?>
					<span class="talg-toc-cur"><small><?php echo esc_html( $c['toc_title'] ); ?></small><b><?php echo esc_html( sprintf( '%02d', $sections[0]['num'] ) . '  ' . $sections[0]['title'] ); ?></b></span>
					<?php echo ta_legal_icon( 'chev' ); ?>
				</button>
				<p class="talg-toc-title"><?php echo esc_html( $c['toc_title'] ); ?></p>
				<ol class="talg-toc-list">
					<?php foreach ( $sections as $i => $s ) : ?>
					<li><a href="#<?php echo esc_attr( $s['id'] ); ?>"<?php echo 0 === $i ? ' class="is-active" aria-current="true"' : ''; ?>><span><?php echo esc_html( sprintf( '%02d', $s['num'] ) ); ?></span><b><?php echo esc_html( $s['title'] ); ?></b></a></li>
					<?php endforeach; ?>
				</ol>
			</nav>
			<?php echo $help( 'is-desk' ); ?>
		</aside>

		<div class="talg-main">
			<?php if ( $intro ) : ?><div class="talg-intro"><?php echo ta_legal_blocks( $intro, $links ); ?></div><?php endif; ?>
			<?php foreach ( $sections as $s ) : ?>
			<section class="talg-sec" id="<?php echo esc_attr( $s['id'] ); ?>">
				<h2><span><?php echo esc_html( sprintf( '%02d', $s['num'] ) ); ?></span><?php echo esc_html( $s['title'] ); ?></h2>
				<?php echo ta_legal_blocks( $s['blocks'], $links ); ?>
			</section>
			<?php endforeach; ?>
			<?php echo $help( 'is-mob' ); ?>
		</div>
	</div></section>
	<a class="talg-totop" href="#<?php echo esc_attr( $sections[0]['id'] ); ?>" aria-label="Back to top"><?php echo ta_legal_icon( 'up' ); ?></a>
	<?php
	$html  = ob_get_clean();
	$style = '--talg-top:' . (int) $c['sticky_top'] . 'px;--talg-top-m:' . (int) $c['sticky_top_mobile'] . 'px';
	return trim( preg_replace( '/>\s+</', '><', '<div class="talg talg-page-' . esc_attr( $key ) . '" style="' . esc_attr( $style ) . '">' . ta_legal_assets() . $html . '</div>' ) );
}

/* ---------------------------------------------------------------- CSS + JS (printed once) */

function ta_legal_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	ob_start();
	?>
<style id="ta-legal-css">
.talg {
	--talg-navy: #1b2a6b;
	--talg-navy-deep: #0d1638;
	--talg-red: #e3122b;
	--talg-red-dark: #b80e22;
	--talg-text: #1f2430;
	--talg-body: #4b5263;
	--talg-muted: #6b7280;
	--talg-line: #e5e7eb;
	--talg-bg: #f5f6f8;
	--talg-admin: var(--wp-admin--admin-bar--height, 0px);
	color: var(--talg-text);
	font-size: 15px;
	line-height: 1.6;
	text-align: left;
}
.talg *, .talg *::before, .talg *::after { box-sizing: border-box; }
.talg a { text-decoration: none; color: inherit; box-shadow: none; }
.talg h1, .talg h2, .talg h3 { margin: 0; line-height: 1.2; color: var(--talg-navy-deep); font-weight: 800; letter-spacing: -.01em; text-transform: none; }
.talg p { margin: 0; }
.talg ul, .talg ol, .talg dl, .talg dd { list-style: none; margin: 0; padding: 0; }
.talg button { font: inherit; text-transform: none; letter-spacing: normal; }
.talg-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.talg-section { padding: 56px 0 80px; }
.talg-section.talg-top { padding: 32px 0 0; }
.talg-ico { width: 18px; height: 18px; flex: 0 0 auto; }

/* Hero */
.talg-eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: #fff; font-weight: 700; margin-bottom: 12px; }
.talg-eyebrow::before, .talg-eyebrow::after { content: ""; width: 22px; height: 2px; background: var(--talg-red); border-radius: 2px; }
.talg-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 56px 40px 60px; text-align: center; color: #fff; background: radial-gradient(110% 140% at 85% 0%, #2a3c8f 0%, var(--talg-navy) 40%, var(--talg-navy-deep) 100%); }
.talg-hero::before, .talg-hero::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
.talg-hero::before { right: -60px; bottom: -120px; width: 300px; height: 300px; border: 2px solid rgba(255,255,255,.07); box-shadow: 0 0 0 40px rgba(255,255,255,.03), 0 0 0 80px rgba(255,255,255,.02); }
.talg-hero::after { left: -90px; top: -90px; width: 220px; height: 220px; border: 36px solid rgba(227,18,43,.10); }
.talg-hero > * { position: relative; z-index: 1; }
.talg-hero h1 { color: #fff; font-size: clamp(32px, 4.4vw, 52px); line-height: 1.08; margin: 0 auto; }
.talg-hero h1 span { color: #ff4d61; }
.talg-hero-text { color: rgba(255,255,255,.8); font-size: 18px; max-width: 640px; margin: 14px auto 0 !important; }
.talg-updated { display: inline-flex; align-items: center; gap: 8px; margin-top: 18px !important; padding: 7px 14px; border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); color: rgba(255,255,255,.85); font-size: 13.5px; font-weight: 600; }
.talg-updated .talg-ico { width: 15px; height: 15px; color: #ff6b7c; }
.talg-crumbs { display: flex; justify-content: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,.55); margin-bottom: 18px; }
.talg-crumbs a { color: rgba(255,255,255,.8); }
.talg-crumbs a:hover { color: #fff; }
.talg-crumbs [aria-current] { color: #fff; font-weight: 600; }

/* Layout */
.talg-grid { display: grid; grid-template-columns: 330px minmax(0, 1fr); gap: 56px; align-items: start; }
.talg-aside { position: sticky; top: calc(var(--talg-top) + var(--talg-admin)); display: flex; flex-direction: column; gap: 22px; }

/* Contents list */
.talg-toc-btn { display: none; }
.talg-toc-title { display: flex; align-items: center; gap: 10px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: var(--talg-muted); font-weight: 700; margin-bottom: 12px !important; }
.talg-toc-title::before { content: ""; width: 22px; height: 2px; background: var(--talg-red); border-radius: 2px; }
.talg-toc-list { max-height: calc(100vh - var(--talg-top) - var(--talg-admin) - 360px); min-height: 180px; overflow-y: auto; overscroll-behavior: contain; padding-right: 6px !important; scrollbar-width: thin; scrollbar-color: #cfd3dc transparent; }
.talg-toc-list a { display: flex; align-items: baseline; gap: 12px; padding: 8px 12px; border-radius: 10px; color: var(--talg-navy-deep); font-size: 14px; line-height: 1.35; transition: background .15s, color .15s; }
.talg-toc-list a span { flex: 0 0 auto; width: 20px; font-size: 11.5px; font-weight: 700; color: #9aa1ae; font-variant-numeric: tabular-nums; }
.talg-toc-list a b { font-weight: 600; }
.talg-toc-list a:hover { background: var(--talg-bg); }
.talg-toc-list a.is-active { background: var(--talg-navy-deep); color: #fff; box-shadow: 0 8px 20px rgba(13,22,56,.18); }
.talg-toc-list a.is-active span { color: #ff6b7c; }

/* Help card */
.talg-help { position: relative; overflow: hidden; border-radius: 18px; padding: 24px 24px 26px; color: #fff; background: radial-gradient(80% 90% at 100% 100%, rgba(227,18,43,.24) 0%, rgba(227,18,43,0) 60%), linear-gradient(150deg, var(--talg-navy) 0%, var(--talg-navy-deep) 80%); }
.talg-help::after { content: ""; position: absolute; right: -50px; top: -50px; width: 150px; height: 150px; border-radius: 50%; border: 2px solid rgba(255,255,255,.06); box-shadow: 0 0 0 26px rgba(255,255,255,.025); pointer-events: none; }
.talg-help > * { position: relative; z-index: 1; }
.talg .talg-help h2 { color: #fff; font-size: 19px; margin-bottom: 6px; }
.talg-help > p { color: rgba(255,255,255,.72); font-size: 14px; line-height: 1.5; }
.talg-help-list { display: grid; gap: 6px; margin-top: 14px !important; }
.talg-help-list a { display: inline-flex; align-items: center; gap: 10px; color: #fff; font-weight: 600; font-size: 14.5px; overflow-wrap: anywhere; }
.talg-help-list a:hover { color: #ff8a97; }
.talg-help-list .talg-ico { color: #ff6b7c; width: 16px; height: 16px; }
.talg .talg-btn { display: inline-flex; align-items: center; gap: 10px; margin-top: 18px; padding: 9px 10px 9px 20px; border-radius: 999px; background: var(--talg-red); color: #fff; font-weight: 700; font-size: 14px; line-height: 1.2; box-shadow: 0 10px 24px rgba(227,18,43,.32); transition: background .15s, transform .15s; }
.talg .talg-btn:hover { background: var(--talg-red-dark); color: #fff; transform: translateY(-1px); }
.talg-btn i { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 50%; background: rgba(255,255,255,.18); }
.talg-btn .talg-ico { width: 14px; height: 14px; }
.talg-help.is-mob { display: none; }

/* Content */
.talg-intro { padding: 24px 26px; border-radius: 16px; background: var(--talg-bg); border-left: 4px solid var(--talg-red); margin-bottom: 12px; }
.talg-intro p { color: var(--talg-body); font-size: 15.5px; line-height: 1.7; }
.talg-intro p + p { margin-top: 10px; }
.talg-intro p:first-child { color: var(--talg-navy-deep); font-weight: 600; }
.talg-sec { padding: 30px 0 32px; border-bottom: 1px solid var(--talg-line); scroll-margin-top: calc(var(--talg-top) + var(--talg-admin) + 8px); }
.talg-sec:last-of-type { border-bottom: 0; }
.talg .talg-sec h2 { display: flex; align-items: baseline; gap: 12px; font-size: clamp(19px, 1.8vw, 22px); margin-bottom: 14px; }
.talg-sec h2 span { flex: 0 0 auto; color: var(--talg-red); font-size: .7em; font-weight: 800; font-variant-numeric: tabular-nums; letter-spacing: .02em; }
.talg-sec p { color: var(--talg-body); font-size: 15.5px; line-height: 1.75; }
.talg-sec p + p, .talg-sec .talg-list + p, .talg-sec .talg-co + p { margin-top: 12px; }
.talg-sec p + .talg-list { margin-top: 10px !important; }
.talg-list { display: grid; gap: 8px; margin: 0 0 16px !important; padding: 16px 18px !important; border-radius: 14px; border: 1px solid var(--talg-line); background: #fff; }
.talg-list.is-cols { grid-template-columns: 1fr 1fr; column-gap: 28px; }
.talg-list li { position: relative; padding-left: 20px; color: var(--talg-text); font-size: 15px; line-height: 1.5; }
.talg-list li::before { content: ""; position: absolute; left: 2px; top: .55em; width: 7px; height: 7px; border-radius: 50%; background: var(--talg-red); box-shadow: 0 0 0 3px rgba(227,18,43,.12); }
.talg .talg-link { color: var(--talg-red); font-weight: 600; border-bottom: 1px solid rgba(227,18,43,.3); transition: border-color .15s, color .15s; }
.talg .talg-link:hover { color: var(--talg-red-dark); border-bottom-color: currentColor; }

/* Company block */
.talg-co { margin: 16px 0 4px; padding: 20px 22px; border-radius: 14px; background: var(--talg-bg); border: 1px solid var(--talg-line); }
.talg-sec .talg-co-name { color: var(--talg-navy-deep); font-weight: 800; font-size: 16px; margin-bottom: 12px !important; }
.talg-co dl { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin: 0; }
.talg-co dt { display: flex; align-items: center; gap: 6px; font-size: 11.5px; letter-spacing: .1em; text-transform: uppercase; color: var(--talg-muted); font-weight: 700; margin-bottom: 4px; }
.talg-co dt .talg-ico { width: 14px; height: 14px; color: var(--talg-red); }
.talg-co dd { color: var(--talg-text); font-size: 15px; line-height: 1.55; font-weight: 600; overflow-wrap: anywhere; }

/* Back to top */
.talg-totop { position: fixed; right: 22px; bottom: 90px; z-index: 90; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 50%; background: var(--talg-navy-deep); color: #fff !important; box-shadow: 0 10px 24px rgba(13,22,56,.25); opacity: 0; visibility: hidden; transform: translateY(10px); transition: opacity .2s, transform .2s, visibility .2s; }
.talg-totop.is-on { opacity: 1; visibility: visible; transform: none; }
.talg-totop:hover { background: var(--talg-red); }

@media (max-width: 1080px) {
	.talg-grid { grid-template-columns: 290px minmax(0, 1fr); gap: 40px; }
}
@media (max-width: 900px) {
	.talg-grid { grid-template-columns: 1fr; gap: 16px; }
	.talg-aside { top: calc(var(--talg-top-m) + var(--talg-admin)); z-index: 50; gap: 0; }
	.talg-help.is-desk, .talg-toc-title { display: none; }
	.talg-help.is-mob { display: block; margin-top: 28px; }
	.talg-toc { position: relative; }
	.talg .talg-toc-btn { display: flex; align-items: center; gap: 12px; width: 100%; padding: 11px 14px; border-radius: 14px; border: 1px solid var(--talg-line); background: rgba(255,255,255,.97); color: var(--talg-navy-deep); text-align: left; cursor: pointer; box-shadow: 0 8px 24px rgba(13,22,56,.10); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
	.talg .talg-toc-btn:hover, .talg .talg-toc-btn:focus { background: #fff; color: var(--talg-navy-deep); }
	.talg-toc-btn > .talg-ico:first-child { color: var(--talg-red); }
	.talg-toc-btn > .talg-ico:last-child { margin-left: auto; transition: transform .2s; }
	.talg-toc.is-open .talg-toc-btn > .talg-ico:last-child { transform: rotate(180deg); }
	.talg-toc-cur { display: flex; flex-direction: column; min-width: 0; }
	.talg-toc-cur small { font-size: 10.5px; letter-spacing: .12em; text-transform: uppercase; color: var(--talg-muted); font-weight: 700; line-height: 1.3; }
	.talg-toc-cur b { font-size: 14.5px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.35; }
	.talg-toc-list { position: absolute; left: 0; right: 0; top: calc(100% + 8px); max-height: min(62vh, 480px); min-height: 0; padding: 8px !important; border-radius: 14px; border: 1px solid var(--talg-line); background: #fff; box-shadow: 0 20px 50px rgba(13,22,56,.22); opacity: 0; visibility: hidden; transform: translateY(-6px); transition: opacity .18s, transform .18s, visibility .18s; }
	.talg-toc.is-open .talg-toc-list { opacity: 1; visibility: visible; transform: none; }
	.talg-sec { scroll-margin-top: calc(var(--talg-top-m) + var(--talg-admin) + 80px); }
}
@media (max-width: 600px) {
	.talg-wrap { padding: 0 16px; }
	.talg-section { padding: 24px 0 56px; }
	.talg-section.talg-top { padding-top: 16px; }
	.talg-hero { padding: 38px 20px 42px; border-radius: 18px; }
	.talg-hero-text { font-size: 16px; }
	.talg-intro { padding: 18px 18px; }
	.talg-sec { padding: 24px 0 26px; }
	.talg-sec p, .talg-intro p { font-size: 15px; line-height: 1.7; }
	.talg-list, .talg-list.is-cols { grid-template-columns: 1fr; padding: 14px 14px !important; }
	.talg-co dl { grid-template-columns: 1fr; gap: 12px; }
	.talg-totop { right: 16px; bottom: 84px; }
}
@media (prefers-reduced-motion: reduce) {
	.talg * { transition: none !important; }
}
@media print {
	.talg-aside, .talg-totop, .talg-help { display: none !important; }
	.talg-grid { display: block; }
	.talg-hero { background: none; color: #000; padding: 0 0 20px; }
	.talg-hero h1, .talg-hero h1 span, .talg-crumbs, .talg-updated, .talg-eyebrow { color: #000 !important; }
}
</style>
<script id="ta-legal-js">
/* TransAsia legal pages: contents list highlight, mobile dropdown, back to top. */
(function () {
	function init(root) {
		if (root.getAttribute('data-ready')) { return; }
		root.setAttribute('data-ready', '1');
		var toc = root.querySelector('.talg-toc');
		var list = root.querySelector('.talg-toc-list');
		var btn = root.querySelector('.talg-toc-btn');
		var cur = root.querySelector('.talg-toc-cur b');
		var links = Array.prototype.slice.call(root.querySelectorAll('.talg-toc-list a'));
		var secs = links.map(function (a) { return document.getElementById(a.getAttribute('href').slice(1)); });
		var totop = root.querySelector('.talg-totop');
		var active = -1;
		var mobile = window.matchMedia('(max-width: 900px)');

		function offset() {
			var aside = root.querySelector('.talg-aside');
			var top = aside ? parseFloat(getComputedStyle(aside).top) || 0 : 0;
			return top + (mobile.matches && btn ? btn.offsetHeight + 24 : 24);
		}
		function setActive(i) {
			if (i === active || !links[i]) { return; }
			if (links[active]) { links[active].classList.remove('is-active'); links[active].removeAttribute('aria-current'); }
			active = i;
			var a = links[i];
			a.classList.add('is-active'); a.setAttribute('aria-current', 'true');
			if (cur) { cur.textContent = a.querySelector('span').textContent + '  ' + a.querySelector('b').textContent; }
			// keep the highlighted item visible inside the list without moving the page
			if (list && list.scrollHeight > list.clientHeight) {
				var t = a.offsetTop - list.offsetTop, h = a.offsetHeight;
				if (t < list.scrollTop + 8 || t + h > list.scrollTop + list.clientHeight - 8) {
					list.scrollTop = t - list.clientHeight / 2 + h / 2;
				}
			}
		}
		var ticking = false;
		function update() {
			ticking = false;
			var y = offset(), i = 0;
			for (var k = 0; k < secs.length; k++) {
				if (secs[k] && secs[k].getBoundingClientRect().top - y <= 0) { i = k; }
			}
			// at the very bottom of the page, highlight the last section
			if (window.innerHeight + window.pageYOffset >= document.documentElement.scrollHeight - 4) {
				var last = secs[secs.length - 1];
				if (last && last.getBoundingClientRect().top < window.innerHeight) { i = secs.length - 1; }
			}
			setActive(i);
			if (totop) {
				var first = secs[0];
				totop.classList.toggle('is-on', !!first && first.getBoundingClientRect().top < -400);
			}
		}
		function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll);

		function close() { if (toc) { toc.classList.remove('is-open'); } if (btn) { btn.setAttribute('aria-expanded', 'false'); } }
		if (btn) {
			btn.addEventListener('click', function () {
				var open = !toc.classList.contains('is-open');
				toc.classList.toggle('is-open', open);
				btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}
		document.addEventListener('click', function (e) { if (toc && !toc.contains(e.target)) { close(); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { close(); } });

		function go(e, target, i) {
			if (!target) { return; }
			e.preventDefault();
			close();
			var smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			target.scrollIntoView({ behavior: smooth ? 'smooth' : 'auto', block: 'start' });
			if (history.replaceState) { history.replaceState(null, '', '#' + target.id); }
			if (i !== undefined) { setActive(i); }
		}
		links.forEach(function (a, i) { a.addEventListener('click', function (e) { go(e, secs[i], i); }); });
		if (totop) {
			totop.addEventListener('click', function (e) {
				e.preventDefault();
				window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
				if (history.replaceState) { history.replaceState(null, '', location.pathname + location.search); }
			});
		}
		update();
	}
	function boot() { Array.prototype.forEach.call(document.querySelectorAll('.talg'), init); }
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', boot); } else { boot(); }
})();
</script>
	<?php
	return ob_get_clean();
}
