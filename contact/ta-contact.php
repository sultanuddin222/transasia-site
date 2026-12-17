<?php
/**
 * TransAsia Autos: CONTACT US snippet  ->  [ta_contact] shortcode for the Contact Us page
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Shortcode (drop into an Elementor "Shortcode" widget in a Full Width section with 0 padding):
 *   [ta_contact]   the whole page body: hero, contact form, photo + contact details card, Google Map
 *
 * The form sends a real email with wp_mail() (nonce, honeypot, time check, rate limit, sanitising).
 * Email delivery depends on the site's mail setup: install an SMTP plugin (e.g. WP Mail SMTP)
 * so messages do not land in spam or get lost.
 *
 * Link to the page with ?car=<vehicle ID or slug> or ?subject=<text> to fill in the Subject field.
 *
 * All texts are in ta_contact_config() below. Works on its own: it does not need
 * any of the other TransAsia snippets.
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * ===================================================================== */
function ta_contact_config() {
	return array(
		// Hero
		'hero_eyebrow'  => 'Write to us',
		'hero_title'    => 'Get in <span>touch</span>',
		'hero_text'     => 'Questions about a vehicle, pricing, shipping or export documents? Send us a message and our team will get back to you.',
		'crumb'         => 'Contact Us',

		// Form card
		'form_title'    => 'Send us a message',
		'form_text'     => 'Tell us which vehicle you are interested in and where it needs to go, and we will help with pricing and shipping details.',
		'ph_first'      => 'John',
		'ph_last'       => 'Smith',
		'ph_email'      => 'you@example.com',
		'ph_phone'      => '+1 242 ...',
		'ph_subject'    => 'e.g. Toyota Hilux to Guyana',
		'ph_message'    => 'Vehicle, budget, destination country and port: the more detail, the better.',
		'consent_text'  => 'I agree that Trans Asia Autos may store my details to respond to this enquiry. See our <a href="{privacy}">Privacy Policy</a>.',
		'privacy_url'   => '', // '' = /privacy-policy/
		'button'        => 'Send message',
		'success_title' => 'Thank you, your message has been sent.',
		'success_text'  => 'We have received your enquiry and our team will reply by email.',

		// Email
		'mail_to'       => 'support@transasiaautos.com', // where messages go (comma-separate for several)
		'mail_prefix'   => '[Trans Asia Autos] ',          // start of the email subject line
		'rate_limit'    => 5,                              // max messages per visitor (IP) per hour
		'min_seconds'   => 3,                              // forms sent faster than this are treated as bots

		// Right column: photo ('' = newest stock car photo)
		'photo'         => '',
		'photo_caption' => 'Quality Japanese used vehicles',

		// Contact details card
		'email'         => 'support@transasiaautos.com',
		'phone'         => '+6592357667',
		'phone_label'   => '+65 9235 7667',
		'whatsapp'      => '6592357667', // digits only. '' = hide the WhatsApp button
		'address'       => '111 North Bridge Road, #08-16, Peninsula Plaza, Singapore 179098',
		'address_html'  => '111 North Bridge Road, #08-16<br>Peninsula Plaza<br>Singapore 179098',

		// Map section. 'map_title' => '' hides the whole map section.
		'map_eyebrow'   => 'Our office',
		'map_title'     => 'Find <span>us</span>',
		'map_text'      => 'Our office is at Peninsula Plaza on North Bridge Road, in central Singapore.',
		'map_embed'     => '', // '' = map from the address. Or paste the src="..." URL from Google Maps > Share > Embed a map
		'map_zoom'      => 16,
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_contact', 'ta_contact_sc' );
add_action( 'admin_post_ta_contact', 'ta_contact_handle' );
add_action( 'admin_post_nopriv_ta_contact', 'ta_contact_handle' );
add_action( 'wp_ajax_ta_contact_nonce', 'ta_contact_nonce_ajax' );
add_action( 'wp_ajax_nopriv_ta_contact_nonce', 'ta_contact_nonce_ajax' );

/** Allows only <span>, <b>, <br>, <a href> (for the red accent, bold words, privacy link). */
function ta_contact_t( $s ) {
	return wp_kses( $s, array( 'span' => array(), 'b' => array(), 'br' => array(), 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) ) );
}

function ta_contact_icon( $name ) {
	$p = array(
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'pin'    => '<path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.6"/>',
		'chat'   => '<path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.7A8.4 8.4 0 1 1 21 11.5z"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'send'   => '<path d="M22 2 11 13M22 2l-7 20-4-9-9-4z"/>',
		'nav'    => '<path d="m3 11 19-9-9 19-2-8z"/>',
		'check'  => '<path d="m5 12 5 5L20 7"/>',
		'alert'  => '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/>',
	);
	return '<svg class="tact-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/** Wraps output, adds the CSS/JS once, strips whitespace between tags so auto-<p> cannot break it. */
function ta_contact_out( $html ) {
	$html = preg_replace( '/>\s+</', '><', $html );
	return trim( '<div class="tact">' . ta_contact_assets() . $html . '</div>' );
}

function ta_contact_privacy_url() {
	$c = ta_contact_config();
	if ( $c['privacy_url'] ) {
		return $c['privacy_url'];
	}
	$id = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_permalink( $id );
	}
	return home_url( '/privacy-policy/' );
}

/** Newest stock car photo (cached 1 hour). */
function ta_contact_photo() {
	$c = ta_contact_config();
	if ( $c['photo'] ) {
		return array( $c['photo'], 'Trans Asia Autos' );
	}
	$cached = get_transient( 'ta_contact_photo' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$d = array( '', '' );
	if ( post_type_exists( 'vehicle' ) ) {
		$newest = get_posts( array(
			'post_type'   => 'vehicle',
			'numberposts' => 1,
			'meta_key'    => '_thumbnail_id', // phpcs:ignore
			'fields'      => 'ids',
		) );
		if ( $newest ) {
			$d = array( (string) get_the_post_thumbnail_url( $newest[0], 'large' ), get_the_title( $newest[0] ) );
		}
	}
	set_transient( 'ta_contact_photo', $d, HOUR_IN_SECONDS );
	return $d;
}

/** Subject prefill from ?subject= or ?car=<ID or slug>. */
function ta_contact_prefill_subject() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( ! empty( $_GET['car'] ) ) {
		$car = sanitize_text_field( wp_unslash( $_GET['car'] ) );
		$post = ctype_digit( $car ) ? get_post( (int) $car ) : get_page_by_path( sanitize_title( $car ), OBJECT, 'vehicle' );
		if ( $post && 'publish' === $post->post_status && in_array( $post->post_type, array( 'vehicle', 'post', 'page' ), true ) ) {
			return 'Enquiry about ' . get_the_title( $post ) . ( 'vehicle' === $post->post_type ? ' (ID ' . $post->ID . ')' : '' );
		}
	}
	if ( ! empty( $_GET['subject'] ) ) {
		return mb_substr( sanitize_text_field( wp_unslash( $_GET['subject'] ) ), 0, 150 );
	}
	// phpcs:enable
	return '';
}

function ta_contact_map_src() {
	$c = ta_contact_config();
	if ( $c['map_embed'] ) {
		return $c['map_embed'];
	}
	return 'https://maps.google.com/maps?q=' . rawurlencode( $c['address'] ) . '&z=' . (int) $c['map_zoom'] . '&output=embed';
}

/* ---------------------------------------------------------------- Page */

function ta_contact_sc() {
	$c       = ta_contact_config();
	$tel     = preg_replace( '/[^0-9+]/', '', $c['phone'] );
	$email   = antispambot( $c['email'] );
	list( $photo, $photo_alt ) = ta_contact_photo();
	$subject = ta_contact_prefill_subject();
	$consent = str_replace( '{privacy}', esc_url( ta_contact_privacy_url() ), $c['consent_text'] );
	$dirs    = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $c['address'] );

	// Result of a form sent without JavaScript (redirected back with ?ta_contact=...).
	$status = isset( $_GET['ta_contact'] ) ? sanitize_key( wp_unslash( $_GET['ta_contact'] ) ) : ''; // phpcs:ignore
	$notice = '';
	if ( 'sent' === $status ) {
		$notice = '<div class="tact-alert is-ok" role="status">' . ta_contact_icon( 'check' ) . '<div><b>' . esc_html( $c['success_title'] ) . '</b><span>' . esc_html( $c['success_text'] ) . '</span></div></div>';
	} elseif ( $status ) {
		$notice = '<div class="tact-alert is-err" role="alert">' . ta_contact_icon( 'alert' ) . '<div><b>' . esc_html( ta_contact_error_text( $status ) ) . '</b></div></div>';
	}

	ob_start();
	?>
	<section class="tact-section tact-top"><div class="tact-wrap">
		<div class="tact-hero">
			<nav class="tact-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span>/</span><span aria-current="page"><?php echo esc_html( $c['crumb'] ); ?></span></nav>
			<span class="tact-eyebrow"><?php echo esc_html( $c['hero_eyebrow'] ); ?></span>
			<h1><?php echo ta_contact_t( $c['hero_title'] ); ?></h1>
			<?php if ( $c['hero_text'] ) : ?><p><?php echo esc_html( $c['hero_text'] ); ?></p><?php endif; ?>
		</div>
	</div></section>

	<section class="tact-section"><div class="tact-wrap tact-grid">
		<div class="tact-card tact-form-card" id="ta-contact-form">
			<h2><?php echo esc_html( $c['form_title'] ); ?></h2>
			<?php if ( $c['form_text'] ) : ?><p class="tact-lead"><?php echo esc_html( $c['form_text'] ); ?></p><?php endif; ?>

			<div class="tact-msg" aria-live="polite"><?php echo $notice; // phpcs:ignore -- built above from escaped parts ?></div>

			<form class="tact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate
				data-nonce-url="<?php echo esc_url( admin_url( 'admin-ajax.php?action=ta_contact_nonce' ) ); ?>"
				data-ok-title="<?php echo esc_attr( $c['success_title'] ); ?>" data-ok-text="<?php echo esc_attr( $c['success_text'] ); ?>">
				<input type="hidden" name="action" value="ta_contact">
				<input type="hidden" name="ta_nonce" value="<?php echo esc_attr( wp_create_nonce( 'ta_contact' ) ); ?>">
				<input type="hidden" name="ta_ts" value="<?php echo esc_attr( time() ); ?>">
				<input type="hidden" name="ta_page" value="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( add_query_arg( array() ) ) ); ?>">
				<div class="tact-hp" aria-hidden="true"><label>Leave this field empty <input type="text" name="ta_website" tabindex="-1" autocomplete="off"></label></div>

				<div class="tact-fields">
					<div class="tact-field">
						<label for="tact-first">First name <i>*</i></label>
						<input id="tact-first" type="text" name="first_name" required maxlength="60" autocomplete="given-name" placeholder="<?php echo esc_attr( $c['ph_first'] ); ?>">
					</div>
					<div class="tact-field">
						<label for="tact-last">Last name</label>
						<input id="tact-last" type="text" name="last_name" maxlength="60" autocomplete="family-name" placeholder="<?php echo esc_attr( $c['ph_last'] ); ?>">
					</div>
					<div class="tact-field">
						<label for="tact-email">Email <i>*</i></label>
						<input id="tact-email" type="email" name="email" required maxlength="120" autocomplete="email" placeholder="<?php echo esc_attr( $c['ph_email'] ); ?>">
					</div>
					<div class="tact-field">
						<label for="tact-phone">Phone / WhatsApp</label>
						<input id="tact-phone" type="tel" name="phone" maxlength="40" autocomplete="tel" placeholder="<?php echo esc_attr( $c['ph_phone'] ); ?>">
					</div>
					<div class="tact-field is-full">
						<label for="tact-subject">Subject</label>
						<input id="tact-subject" type="text" name="subject" maxlength="150" value="<?php echo esc_attr( $subject ); ?>" placeholder="<?php echo esc_attr( $c['ph_subject'] ); ?>">
					</div>
					<div class="tact-field is-full">
						<label for="tact-message">Message <i>*</i></label>
						<textarea id="tact-message" name="message" required rows="6" maxlength="5000" placeholder="<?php echo esc_attr( $c['ph_message'] ); ?>"></textarea>
					</div>
				</div>

				<label class="tact-consent">
					<input type="checkbox" name="consent" value="1" required>
					<span><?php echo ta_contact_t( $consent ); ?> <i>*</i></span>
				</label>

				<button type="submit" class="tact-btn tact-btn-red tact-submit"><span><?php echo esc_html( $c['button'] ); ?></span><?php echo ta_contact_icon( 'send' ); ?></button>
			</form>
		</div>

		<aside class="tact-side">
			<?php if ( $photo ) : ?>
				<figure class="tact-photo">
					<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $photo_alt ); ?>" loading="lazy">
					<?php if ( $c['photo_caption'] ) : ?><figcaption><?php echo esc_html( $c['photo_caption'] ); ?></figcaption><?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="tact-card tact-info">
				<ul class="tact-info-list">
					<?php if ( $c['email'] ) : ?>
						<li><span class="tact-ibox"><?php echo ta_contact_icon( 'mail' ); ?></span><div><h3>Email us</h3><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></div></li>
					<?php endif; ?>
					<?php if ( $tel ) : ?>
						<li><span class="tact-ibox"><?php echo ta_contact_icon( 'phone' ); ?></span><div><h3>Call us</h3><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $c['phone_label'] ); ?></a></div></li>
					<?php endif; ?>
					<?php if ( $c['address'] ) : ?>
						<li><span class="tact-ibox"><?php echo ta_contact_icon( 'pin' ); ?></span><div><h3>Our office</h3><p><?php echo ta_contact_t( $c['address_html'] ? $c['address_html'] : $c['address'] ); ?></p></div></li>
					<?php endif; ?>
				</ul>
				<div class="tact-btns">
					<?php if ( $c['whatsapp'] ) : ?>
						<a class="tact-btn tact-btn-wa" href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $c['whatsapp'] ) ); ?>" target="_blank" rel="noopener"><?php echo ta_contact_icon( 'chat' ); ?>Chat on WhatsApp</a>
					<?php endif; ?>
					<?php if ( $tel ) : ?>
						<a class="tact-btn tact-btn-line" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo ta_contact_icon( 'phone' ); ?>Call now</a>
					<?php endif; ?>
				</div>
			</div>
		</aside>
	</div></section>

	<?php if ( $c['map_title'] ) : ?>
	<section class="tact-section tact-map-section"><div class="tact-wrap">
		<div class="tact-map">
			<iframe src="<?php echo esc_url( ta_contact_map_src() ); ?>" title="<?php echo esc_attr( 'Map: ' . $c['address'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
			<div class="tact-map-card">
				<span class="tact-eyebrow is-dark"><?php echo esc_html( $c['map_eyebrow'] ); ?></span>
				<h2><?php echo ta_contact_t( $c['map_title'] ); ?></h2>
				<?php if ( $c['map_text'] ) : ?><p><?php echo esc_html( $c['map_text'] ); ?></p><?php endif; ?>
				<p class="tact-map-addr"><?php echo ta_contact_icon( 'pin' ); ?><span><?php echo ta_contact_t( $c['address_html'] ? $c['address_html'] : $c['address'] ); ?></span></p>
				<a class="tact-btn tact-btn-red" href="<?php echo esc_url( $dirs ); ?>" target="_blank" rel="noopener"><?php echo ta_contact_icon( 'nav' ); ?>Get directions</a>
			</div>
		</div>
	</div></section>
	<?php endif; ?>
	<?php
	return ta_contact_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- Form handling */

function ta_contact_error_text( $code ) {
	$m = array(
		'expired'  => 'Your session expired. Please reload the page and try again.',
		'invalid'  => 'Please check the highlighted fields and try again.',
		'consent'  => 'Please tick the box to agree to the Privacy Policy.',
		'limit'    => 'You have sent several messages already. Please wait a while, or email us directly.',
		'mail'     => 'Sorry, your message could not be sent. Please email us directly or call us.',
		'spam'     => 'Sorry, your message could not be sent. Please email us directly or call us.',
	);
	return isset( $m[ $code ] ) ? $m[ $code ] : $m['mail'];
}

/** Fresh nonce for pages served from a cache (the form asks for one before sending). */
function ta_contact_nonce_ajax() {
	nocache_headers();
	wp_send_json_success( array( 'nonce' => wp_create_nonce( 'ta_contact' ) ) );
}

function ta_contact_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
}

/** Replies with JSON (sent by the page's script) or redirects back to the page (no JavaScript). */
function ta_contact_reply( $ok, $code = '', $errors = array() ) {
	$c    = ta_contact_config();
	$ajax = ! empty( $_POST['ta_ajax'] ); // phpcs:ignore
	if ( $ajax ) {
		nocache_headers();
		$data = $ok
			? array( 'title' => $c['success_title'], 'message' => $c['success_text'] )
			: array( 'message' => ta_contact_error_text( $code ), 'errors' => $errors );
		$ok ? wp_send_json_success( $data ) : wp_send_json_error( $data, 'limit' === $code ? 429 : 400 );
	}
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	$back = remove_query_arg( 'ta_contact', $back );
	wp_safe_redirect( add_query_arg( 'ta_contact', $ok ? 'sent' : $code, $back ) . '#ta-contact-form' );
	exit;
}

function ta_contact_handle() {
	$c = ta_contact_config();
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified just below
	$p = wp_unslash( $_POST );

	// 1) Honeypot + time check: pretend success so bots learn nothing.
	if ( ! empty( $p['ta_website'] ) ) {
		ta_contact_reply( true );
	}
	$ts = isset( $p['ta_ts'] ) ? (int) $p['ta_ts'] : 0;
	if ( ! $ts || ( time() - $ts ) < (int) $c['min_seconds'] ) {
		ta_contact_reply( false, 'spam' );
	}

	// 2) Nonce.
	if ( empty( $p['ta_nonce'] ) || ! wp_verify_nonce( $p['ta_nonce'], 'ta_contact' ) ) {
		ta_contact_reply( false, 'expired' );
	}

	// 3) Rate limit per IP.
	$key   = 'ta_contact_rl_' . md5( ta_contact_ip() );
	$count = (int) get_transient( $key );
	if ( $count >= max( 1, (int) $c['rate_limit'] ) ) {
		ta_contact_reply( false, 'limit' );
	}

	// 4) Clean + validate.
	$f = array(
		'first_name' => isset( $p['first_name'] ) ? mb_substr( sanitize_text_field( $p['first_name'] ), 0, 60 ) : '',
		'last_name'  => isset( $p['last_name'] ) ? mb_substr( sanitize_text_field( $p['last_name'] ), 0, 60 ) : '',
		'email'      => isset( $p['email'] ) ? sanitize_email( $p['email'] ) : '',
		'phone'      => isset( $p['phone'] ) ? mb_substr( preg_replace( '/[^0-9+()\-.\s]/', '', sanitize_text_field( $p['phone'] ) ), 0, 40 ) : '',
		'subject'    => isset( $p['subject'] ) ? mb_substr( sanitize_text_field( $p['subject'] ), 0, 150 ) : '',
		'message'    => isset( $p['message'] ) ? mb_substr( sanitize_textarea_field( $p['message'] ), 0, 5000 ) : '',
		'page'       => isset( $p['ta_page'] ) ? esc_url_raw( $p['ta_page'] ) : '',
	);
	$errors = array();
	if ( '' === $f['first_name'] ) {
		$errors['first_name'] = 'Please enter your first name.';
	}
	if ( ! is_email( $f['email'] ) ) {
		$errors['email'] = 'Please enter a valid email address.';
	}
	if ( mb_strlen( trim( $f['message'] ) ) < 5 ) {
		$errors['message'] = 'Please write a short message.';
	}
	if ( empty( $p['consent'] ) ) {
		$errors['consent'] = 'Please tick this box.';
	}
	// phpcs:enable
	if ( $errors ) {
		ta_contact_reply( false, 1 === count( $errors ) && isset( $errors['consent'] ) ? 'consent' : 'invalid', $errors );
	}

	// 5) Send.
	$name    = trim( $f['first_name'] . ' ' . $f['last_name'] );
	$subject = $f['subject'] ? $f['subject'] : 'Website enquiry from ' . $name;
	$lines   = array(
		'New message from the Contact Us page:',
		'',
		'Name:     ' . $name,
		'Email:    ' . $f['email'],
		'Phone:    ' . ( $f['phone'] ? $f['phone'] : '-' ),
		'Subject:  ' . ( $f['subject'] ? $f['subject'] : '-' ),
		'',
		'Message:',
		$f['message'],
		'',
		'---',
		'Sent from: ' . ( $f['page'] ? $f['page'] : home_url( '/' ) ),
		'Date:      ' . wp_date( 'Y-m-d H:i T' ),
		'IP:        ' . ta_contact_ip(),
		'Consent to store details: yes',
	);
	$safe_name = str_replace( array( '"', "\r", "\n", '<', '>' ), '', $name );
	$headers   = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: "' . $safe_name . '" <' . $f['email'] . '>',
	);
	$to   = array_filter( array_map( 'trim', explode( ',', $c['mail_to'] ) ), 'is_email' );
	$sent = $to && wp_mail( $to, $c['mail_prefix'] . $subject, implode( "\n", $lines ), $headers );

	if ( ! $sent ) {
		ta_contact_reply( false, 'mail' );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	do_action( 'ta_contact_sent', $f ); // hook for saving messages elsewhere, if ever needed
	ta_contact_reply( true );
}

/* ---------------------------------------------------------------- CSS + JS */

function ta_contact_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	ob_start();
	?>
<style id="ta-contact-css">
.tact {
	--tact-navy: #1b2a6b;
	--tact-navy-dark: #111c4e;
	--tact-navy-deep: #0d1638;
	--tact-red: #e3122b;
	--tact-red-dark: #b80e22;
	--tact-text: #1f2430;
	--tact-muted: #6b7280;
	--tact-line: #e5e7eb;
	--tact-field: #f5f6f8;
	color: var(--tact-text);
	font-size: 15px;
	line-height: 1.6;
	text-align: left;
}
.tact *, .tact *::before, .tact *::after { box-sizing: border-box; }
.tact a { text-decoration: none; color: inherit; box-shadow: none; }
.tact h1, .tact h2, .tact h3 { margin: 0; line-height: 1.2; color: var(--tact-navy-deep); font-weight: 800; letter-spacing: -.01em; text-transform: none; }
.tact p { margin: 0; }
.tact ul { list-style: none; margin: 0; padding: 0; }
.tact figure { margin: 0; }
.tact button, .tact input, .tact textarea { font: inherit; text-transform: none; letter-spacing: normal; }
.tact-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.tact-section { padding: 56px 0 0; }
.tact-section.tact-top { padding: 32px 0 0; }
.tact-map-section { padding-bottom: 80px; }
.tact-ico { width: 18px; height: 18px; flex: 0 0 auto; }

/* Hero */
.tact-eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: #fff; font-weight: 700; margin-bottom: 12px; }
.tact-eyebrow::before, .tact-eyebrow::after { content: ""; width: 22px; height: 2px; background: var(--tact-red); border-radius: 2px; }
.tact-eyebrow.is-dark { color: var(--tact-red); }
.tact-eyebrow.is-dark::after { display: none; }
.tact-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 60px 40px 66px; text-align: center; color: #fff; background: radial-gradient(110% 140% at 85% 0%, #2a3c8f 0%, var(--tact-navy) 40%, var(--tact-navy-deep) 100%); }
.tact-hero::before, .tact-hero::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
.tact-hero::before { right: -60px; bottom: -120px; width: 300px; height: 300px; border: 2px solid rgba(255,255,255,.07); box-shadow: 0 0 0 40px rgba(255,255,255,.03), 0 0 0 80px rgba(255,255,255,.02); }
.tact-hero::after { left: -90px; top: -90px; width: 220px; height: 220px; border: 36px solid rgba(227,18,43,.10); }
.tact-hero > * { position: relative; z-index: 1; }
.tact-hero h1 { color: #fff; font-size: clamp(32px, 4.4vw, 52px); line-height: 1.08; margin: 0 auto; }
.tact-hero h1 span, .tact h2 span { color: #ff4d61; }
.tact-map-card h2 span { color: var(--tact-red); }
.tact-hero p { color: rgba(255,255,255,.8); font-size: 18px; max-width: 640px; margin: 14px auto 0; }
.tact-crumbs { display: flex; justify-content: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,.55); margin-bottom: 18px; }
.tact-crumbs a { color: rgba(255,255,255,.8); }
.tact-crumbs a:hover { color: #fff; }
.tact-crumbs [aria-current] { color: #fff; font-weight: 600; }

/* Layout */
.tact-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: 28px; align-items: start; }
.tact-card { border-radius: 20px; background: #fff; border: 1px solid var(--tact-line); box-shadow: 0 18px 50px rgba(13,22,56,.07); }

/* Form */
.tact-form-card { padding: 36px 36px 34px; }
.tact-form-card h2 { font-size: clamp(24px, 2.4vw, 30px); }
.tact-lead { color: var(--tact-muted); margin-top: 8px !important; }
.tact-form { margin-top: 24px; }
.tact-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 18px; }
.tact-field.is-full { grid-column: 1 / -1; }
.tact-field label { display: block; font-size: 11.5px; letter-spacing: .1em; text-transform: uppercase; font-weight: 700; color: var(--tact-navy-deep); margin-bottom: 7px; }
.tact i { font-style: normal; color: var(--tact-red); }
.tact .tact-field input, .tact .tact-field textarea { display: block; width: 100%; margin: 0; padding: 13px 15px; border-radius: 12px; border: 1px solid var(--tact-line); background: var(--tact-field); color: var(--tact-text); font-size: 15px; line-height: 1.4; box-shadow: none; outline: none; transition: border-color .15s, background .15s, box-shadow .15s; }
.tact .tact-field textarea { min-height: 150px; resize: vertical; }
.tact .tact-field input::placeholder, .tact .tact-field textarea::placeholder { color: #9aa1ad; opacity: 1; }
.tact .tact-field input:focus, .tact .tact-field textarea:focus { border-color: var(--tact-navy); background: #fff; box-shadow: 0 0 0 4px rgba(27,42,107,.1); }
.tact .tact-field.has-error input, .tact .tact-field.has-error textarea { border-color: var(--tact-red); background: #fff7f8; }
.tact-err { display: block; color: var(--tact-red-dark); font-size: 13px; margin-top: 5px; }
.tact-hp { position: absolute !important; left: -9999px !important; width: 1px; height: 1px; overflow: hidden; }
.tact-consent { display: flex; gap: 10px; align-items: flex-start; margin: 20px 0 24px; font-size: 14px; color: #4b5263; cursor: pointer; }
.tact-consent input { flex: 0 0 auto; width: 18px; height: 18px; margin: 2px 0 0; accent-color: var(--tact-red); cursor: pointer; }
.tact-consent a { color: var(--tact-navy); font-weight: 700; text-decoration: underline; text-underline-offset: 2px; }
.tact-consent.has-error span { color: var(--tact-red-dark); }

.tact .tact-btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 13px 22px; border-radius: 999px; font-weight: 700; font-size: 15px; line-height: 1.2; white-space: nowrap; border: 1px solid transparent; cursor: pointer; transition: background .15s, transform .15s, border-color .15s; }
.tact .tact-btn:hover { transform: translateY(-1px); }
.tact .tact-btn-red { background: var(--tact-red); color: #fff; box-shadow: 0 10px 24px rgba(227,18,43,.3); }
.tact .tact-btn-red:hover { background: var(--tact-red-dark); color: #fff; }
.tact .tact-btn-wa { background: #16a34a; color: #fff; }
.tact .tact-btn-wa:hover { background: #128a3e; color: #fff; }
.tact .tact-btn-line { border-color: var(--tact-line); color: var(--tact-navy-deep); background: #fff; }
.tact .tact-btn-line:hover { border-color: var(--tact-navy); color: var(--tact-navy-deep); }
.tact-btn .tact-ico { width: 17px; height: 17px; }
.tact .tact-submit { padding: 14px 28px; }
.tact .tact-submit[disabled] { opacity: .7; cursor: wait; transform: none; }
.tact-submit.is-busy .tact-ico { animation: tact-fly .9s ease-in-out infinite; }
@keyframes tact-fly { 50% { transform: translate(3px, -3px); } }

.tact-alert { display: flex; gap: 12px; align-items: flex-start; margin-top: 20px; padding: 14px 16px; border-radius: 12px; font-size: 14.5px; line-height: 1.5; }
.tact-alert b { display: block; }
.tact-alert .tact-ico { margin-top: 2px; }
.tact-alert.is-ok { background: #ecfdf3; border: 1px solid #a7e3bf; color: #14532d; }
.tact-alert.is-ok .tact-ico { color: #16a34a; }
.tact-alert.is-err { background: #fdf0f1; border: 1px solid #f5b5bd; color: #7f1020; }
.tact-alert.is-err .tact-ico { color: var(--tact-red); }
.tact-form.is-sent { display: none; }

/* Right column */
.tact-side { display: grid; gap: 20px; }
.tact-photo { position: relative; overflow: hidden; border-radius: 20px; aspect-ratio: 16 / 10; background: var(--tact-navy-deep); }
.tact-photo img { display: block; width: 100%; height: 100%; object-fit: cover; }
.tact-photo figcaption { position: absolute; left: 0; right: 0; bottom: 0; padding: 40px 20px 16px; color: #fff; font-weight: 700; font-size: 15px; background: linear-gradient(180deg, rgba(13,22,56,0) 0%, rgba(13,22,56,.85) 100%); }
.tact-info { padding: 28px 28px 26px; }
.tact-info-list { display: grid; gap: 20px; }
.tact-info-list li { display: flex; gap: 14px; align-items: flex-start; }
.tact-ibox { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: #fdf0f1; color: var(--tact-red); }
.tact-info h3 { font-size: 15px; margin: 2px 0 3px; }
.tact-info-list a, .tact-info-list p { color: #4b5263; font-size: 15px; overflow-wrap: anywhere; }
.tact-info-list a:hover { color: var(--tact-red); }
.tact-info .tact-btns { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; padding-top: 22px; border-top: 1px solid var(--tact-line); }
.tact-info .tact-btn { flex: 1 1 auto; font-size: 14px; padding: 12px 18px; }

/* Map */
.tact-map { position: relative; overflow: hidden; border-radius: 22px; min-height: 440px; background: #e8ebf1; border: 1px solid var(--tact-line); }
.tact-map iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block; }
.tact-map-card { position: absolute; left: 28px; top: 50%; transform: translateY(-50%); width: min(380px, calc(100% - 56px)); padding: 28px; border-radius: 18px; background: #fff; box-shadow: 0 24px 60px rgba(13,22,56,.22); }
.tact-map-card h2 { font-size: 28px; }
.tact-map-card > p { color: var(--tact-muted); margin-top: 8px; font-size: 14.5px; }
.tact .tact-map-addr { display: flex; gap: 10px; align-items: flex-start; margin: 16px 0 20px; color: var(--tact-text); font-weight: 600; }
.tact-map-addr .tact-ico { color: var(--tact-red); margin-top: 3px; }

@media (max-width: 1000px) {
	.tact-grid { grid-template-columns: 1fr; }
	.tact-side { grid-template-columns: 1fr 1fr; align-items: start; }
	.tact-photo { aspect-ratio: auto; height: 100%; min-height: 240px; }
}
@media (max-width: 760px) {
	.tact-side { grid-template-columns: 1fr; }
	.tact-photo { aspect-ratio: 16 / 10; height: auto; min-height: 0; }
	.tact-map { min-height: 0; background: #fff; border: 0; border-radius: 0; overflow: visible; display: flex; flex-direction: column-reverse; gap: 16px; }
	.tact-map iframe { position: static; height: 320px; border-radius: 18px; border: 1px solid var(--tact-line); }
	.tact-map-card { position: static; transform: none; width: auto; box-shadow: none; border: 1px solid var(--tact-line); }
}
@media (max-width: 600px) {
	.tact-wrap { padding: 0 16px; }
	.tact-section { padding-top: 32px; }
	.tact-section.tact-top { padding-top: 16px; }
	.tact-map-section { padding-bottom: 56px; }
	.tact-hero { padding: 40px 20px 46px; border-radius: 18px; }
	.tact-hero p { font-size: 16px; }
	.tact-form-card { padding: 26px 20px 24px; border-radius: 18px; }
	.tact-fields { grid-template-columns: 1fr; }
	.tact .tact-submit { width: 100%; }
	.tact-info { padding: 22px 20px; }
	.tact-map-card { padding: 22px 20px; }
}
@media (prefers-reduced-motion: reduce) {
	.tact * { transition: none !important; animation: none !important; }
}
</style>
<script id="ta-contact-js">
/* TransAsia Contact Us page: sends the form without reloading, shows the result. */
(function () {
	if (window.taContactReady) { return; }
	window.taContactReady = true;

	function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
	var icoOk = '<svg class="tact-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>';
	var icoErr = '<svg class="tact-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>';

	function show(form, ok, title, text) {
		var box = form.parentNode.querySelector('.tact-msg');
		box.innerHTML = '<div class="tact-alert ' + (ok ? 'is-ok' : 'is-err') + '" role="' + (ok ? 'status' : 'alert') + '">' + (ok ? icoOk : icoErr) + '<div><b>' + esc(title) + '</b>' + (text ? '<span>' + esc(text) + '</span>' : '') + '</div></div>';
		var r = box.getBoundingClientRect();
		if (r.top < 80 || r.top > window.innerHeight - 80) { box.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
	}
	function clearErrors(form) {
		form.querySelectorAll('.has-error').forEach(function (el) { el.classList.remove('has-error'); });
		form.querySelectorAll('.tact-err').forEach(function (el) { el.remove(); });
	}
	function markErrors(form, errors) {
		var first = null;
		Object.keys(errors || {}).forEach(function (name) {
			var input = form.querySelector('[name="' + name + '"]');
			if (!input) { return; }
			var wrap = input.closest('.tact-field, .tact-consent');
			wrap.classList.add('has-error');
			input.setAttribute('aria-invalid', 'true');
			if (wrap.classList.contains('tact-field')) {
				var m = document.createElement('span'); m.className = 'tact-err'; m.textContent = errors[name]; wrap.appendChild(m);
			}
			if (!first) { first = input; }
		});
		if (first) { first.focus(); }
	}
	function check(form) {
		var e = {}, v = function (n) { var el = form.querySelector('[name="' + n + '"]'); return el ? el.value.trim() : ''; };
		if (!v('first_name')) { e.first_name = 'Please enter your first name.'; }
		if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v('email'))) { e.email = 'Please enter a valid email address.'; }
		if (v('message').length < 5) { e.message = 'Please write a short message.'; }
		if (!form.querySelector('[name="consent"]').checked) { e.consent = 'Please tick this box.'; }
		return e;
	}

	document.addEventListener('submit', function (ev) {
		var form = ev.target;
		if (!form.classList || !form.classList.contains('tact-form') || !window.fetch || !window.FormData) { return; }
		ev.preventDefault();
		clearErrors(form);
		var errs = check(form);
		if (Object.keys(errs).length) {
			markErrors(form, errs);
			show(form, false, errs.consent && Object.keys(errs).length === 1 ? 'Please tick the box to agree to the Privacy Policy.' : 'Please check the highlighted fields and try again.');
			return;
		}
		var btn = form.querySelector('.tact-submit');
		btn.disabled = true; btn.classList.add('is-busy');
		var done = function () { btn.disabled = false; btn.classList.remove('is-busy'); };

		// Get a fresh security token first, so cached pages still work.
		fetch(form.getAttribute('data-nonce-url'), { credentials: 'same-origin', cache: 'no-store' })
			.then(function (r) { return r.json(); })
			.then(function (j) { if (j && j.success) { form.querySelector('[name="ta_nonce"]').value = j.data.nonce; } })
			.catch(function () {})
			.then(function () {
				var fd = new FormData(form); fd.append('ta_ajax', '1');
				// getAttribute: form.action would return the hidden input named "action".
				return fetch(form.getAttribute('action'), { method: 'POST', body: fd, credentials: 'same-origin' });
			})
			.then(function (r) { return r.json(); })
			.then(function (j) {
				done();
				if (j && j.success) {
					form.reset(); form.classList.add('is-sent');
					show(form, true, j.data.title || form.getAttribute('data-ok-title'), j.data.message || form.getAttribute('data-ok-text'));
				} else {
					var d = (j && j.data) || {};
					markErrors(form, d.errors);
					show(form, false, d.message || 'Sorry, your message could not be sent. Please email us directly or call us.');
				}
			})
			.catch(function () {
				done();
				show(form, false, 'Sorry, your message could not be sent. Please email us directly or call us.');
			});
	});
})();
</script>
	<?php
	return ob_get_clean();
}
