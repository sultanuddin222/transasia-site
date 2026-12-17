<?php
/**
 * TransAsia Autos: FOOTER snippet  ->  shortcode [ta_footer]
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Use: put a Shortcode widget with [ta_footer] in your Elementor footer template.
 * Options: [ta_footer menu="Footer Quick Links" legal_menu="Footer Legal" cta="yes"]
 * In PHP:  echo do_shortcode( '[ta_footer]' );
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * Menus are the NAME of the menu in Appearance > Menus (slug or ID also work).
 * If a menu does not exist yet, the fallback page lists below are used.
 * ===================================================================== */
function ta_footer_config() {
	return array(
		'menu'       => 'Footer Quick Links', // "Quick Links" column
		'legal_menu' => 'Footer Legal',       // bottom bar: Terms & Conditions, Privacy Policy
		'logo'       => wp_get_upload_dir()['baseurl'] . '/2026/12/logo.jpg', // logo with background (Media Library, follows the site address)

		'company'    => 'TransAsia Autos', // copyright line
		'about'      => 'TransAsia Autos sources quality used vehicles directly from Japan and ships them to buyers around the world, with clear pricing and full support from enquiry to delivery.',

		// Contact info placeholders. Leave '' to hide a line.
		'address'    => '111 NORTH BRIDGE ROAD, #08-16, PENINSULA PLAZA, SINGAPORE 179098',
		'phone'      => '+6592357667',
		'whatsapp'   => '6592357667',  // digits only, with country code; '' hides the WhatsApp links
		'email'      => 'support@transasiaautos.com',

		// "Looking for a specific car?" strip at the top of the footer.
		'cta_strip'  => true,
		'cta_text'   => 'Browse Stock', // button in the last column; '' hides it
		'cta_url'    => '',             // '' = Stocks page

		// "Why TransAsia" column. Empty array hides the column.
		'why'        => array(
			'Direct from Japanese auctions & dealers',
			'Inspected vehicles with full history',
			'Worldwide shipping & export documents',
			'Secure bank transfer payment',
		),

		// Used only when a menu above is not found: page slug => label.
		'fallback'       => array(
			'home'         => 'Home',
			'about-us'     => 'About Us',
			'cars'            => 'Stocks',
			'banking-details' => 'Bank Details',
			'faqs'            => 'FAQs',
			'blogs'           => 'Blogs',
			'contact'         => 'Contact Us',
		),
		'legal_fallback' => array(
			'terms-and-conditions' => 'Terms & Conditions',
			'privacy-policy'       => 'Privacy Policy',
		),
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_footer', 'ta_footer_shortcode' );

function taf_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

/** The site's real page slugs first, then older names we used before. */
function taf_slug_alts( $slug ) {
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

function taf_resolve( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$alts = taf_slug_alts( $slug );
	$u    = '';
	if ( in_array( $slug, array( 'cars', 'stocks' ), true ) && post_type_exists( 'vehicle' ) ) {
		$u = get_post_type_archive_link( 'vehicle' ); // the importer's stock list (/cars/)
	}
	foreach ( $alts as $s ) {
		if ( ! $u ) {
			$u = taf_page_url( $s );
		}
	}
	if ( ! $u && 'stocks' === $slug && post_type_exists( 'vehicle' ) ) {
		$u = get_post_type_archive_link( 'vehicle' );
	}
	if ( ! $u && 'blogs' === $slug && get_option( 'page_for_posts' ) ) {
		$u = get_permalink( (int) get_option( 'page_for_posts' ) );
	}
	if ( ! $u && 'privacy-policy' === $slug && function_exists( 'get_privacy_policy_url' ) ) {
		$u = get_privacy_policy_url();
	}
	return $u ? $u : home_url( '/' . $alts[0] . '/' );
}

/** Menu by name (one level); falls back to a page list. */
function taf_menu( $name, $fallback, $class ) {
	$menu = $name ? wp_get_nav_menu_object( $name ) : false;
	if ( $menu && ! is_wp_error( $menu ) && $menu->count > 0 ) {
		$html = wp_nav_menu(
			array(
				'menu'        => $menu,
				'container'   => false,
				'menu_class'  => $class,
				'menu_id'     => '',
				'depth'       => 1,
				'echo'        => false,
				'fallback_cb' => false,
				'items_wrap'  => '<ul class="%2$s">%3$s</ul>',
			)
		);
		if ( $html ) {
			return $html;
		}
	}
	$out = '<ul class="' . esc_attr( $class ) . '">';
	foreach ( (array) $fallback as $slug => $label ) {
		$out .= '<li class="menu-item"><a href="' . esc_url( taf_resolve( $slug ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return $out . '</ul>';
}

function taf_icon( $name ) {
	$p = array(
		'phone'  => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/>',
		'mail'   => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/>',
		'pin'    => '<path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>',
		'wa'     => '<path d="M17.5 14.4c-.3-.15-1.75-.86-2-.96-.28-.1-.48-.15-.68.15-.2.3-.78.96-.95 1.16-.18.2-.35.22-.65.07a8.2 8.2 0 0 1-2.4-1.48 9 9 0 0 1-1.66-2.07c-.17-.3 0-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.63-.93-2.23-.24-.58-.5-.5-.68-.51h-.58a1.1 1.1 0 0 0-.8.37 3.36 3.36 0 0 0-1.04 2.5c0 1.47 1.07 2.9 1.22 3.1.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.75-.72 2-1.4.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12 21.8a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.97 1-3.62-.24-.38A9.8 9.8 0 1 1 12 21.8zM12 0a12 12 0 0 0-10.3 18.1L0 24l6.07-1.6A12 12 0 1 0 12 0z"/>',
		'car'    => '<path d="M18.9 6c-.2-.6-.8-1-1.4-1h-11c-.7 0-1.2.4-1.4 1L3 12v8a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1h12v1a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-8zM6.5 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm11 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM5 11l1.5-4.5h11L19 11z"/>',
	);
	return '<svg class="tahf-ico" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

function ta_footer_shortcode( $atts ) {
	$c = ta_footer_config();
	$a = shortcode_atts(
		array(
			'menu'       => $c['menu'],
			'legal_menu' => $c['legal_menu'],
			'logo'       => $c['logo'],
			'cta'        => $c['cta_strip'] ? 'yes' : 'no',
		),
		$atts,
		'ta_footer'
	);
	$name = get_bloginfo( 'name' );
	$wa   = $c['whatsapp'] ? 'https://wa.me/' . preg_replace( '/\D/', '', $c['whatsapp'] ) : '';
	$cta  = $c['cta_url'] ? $c['cta_url'] : taf_resolve( 'cars' );
	$show = ! in_array( strtolower( (string) $a['cta'] ), array( '', '0', 'no', 'false', 'off' ), true );

	static $assets_done = false;
	ob_start();
	if ( ! $assets_done ) {
		$assets_done = true;
		?>
<style id="ta-footer-css">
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
	--tahf-header-h: 76px;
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
.tahf .tahf-btn-wa { background: #22c55e; color: #fff; }
.tahf .tahf-btn-wa:hover { background: #16a34a; color: #fff; }
.tahf .tahf-btn-outline { border: 1px solid rgba(255,255,255,.25); color: #fff; margin-top: 18px; }
.tahf .tahf-btn-outline:hover { border-color: var(--tahf-red); background: var(--tahf-red); }
.tahf-logo-text { font-size: 22px; font-weight: 800; color: var(--tahf-navy-deep); letter-spacing: -.01em; }
.tahf-logo-text b { color: var(--tahf-red); }
.tahf-footer .tahf-logo-text { color: #fff; }
/* ---------------- Footer ---------------- */
.tahf-footer { background: var(--tahf-navy-deep); color: rgba(255,255,255,.72); margin-top: 0; padding-top: 1px; position: relative; }
.tahf-footer::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, var(--tahf-red) 0 30%, var(--tahf-navy) 30% 100%); }
.tahf-cta-strip { display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; margin: 48px 0 0; padding: 28px 32px; border-radius: 18px; background: radial-gradient(120% 160% at 90% 0%, #2a3c8f 0%, var(--tahf-navy) 45%, var(--tahf-navy-dark) 100%); color: #fff; border: 1px solid rgba(255,255,255,.08); }
.tahf-cta-strip h3 { margin: 0 0 4px; font-size: 22px; font-weight: 800; color: #fff; line-height: 1.25; }
.tahf-cta-strip p { opacity: .75; }
.tahf-cta-btns { display: flex; gap: 10px; flex-wrap: wrap; }

.tahf-footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1.25fr 1.2fr; gap: 40px; padding-top: 56px; padding-bottom: 48px; }
.tahf-footer h4 { color: #fff; font-size: 16px; font-weight: 700; margin: 0 0 18px; padding-bottom: 10px; position: relative; line-height: 1.3; }
.tahf-footer h4::after { content: ""; position: absolute; left: 0; bottom: 0; width: 28px; height: 2px; background: var(--tahf-red); }
.tahf-footer-logo { display: inline-block; margin-bottom: 18px; }
.tahf-footer-logo img { max-height: 72px; width: auto; border-radius: 10px; }
.tahf-col-brand p { font-size: 14px; margin-bottom: 20px; max-width: 340px; }

.tahf-links li { margin-bottom: 10px; }
.tahf-links a { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; transition: color .15s, transform .15s; }
.tahf-links a::before { content: ""; width: 6px; height: 6px; border-top: 2px solid var(--tahf-red); border-right: 2px solid var(--tahf-red); transform: rotate(45deg); }
.tahf-links a:hover, .tahf-links .current-menu-item > a { color: #fff; transform: translateX(3px); }

.tahf-contact li { display: flex; gap: 12px; align-items: flex-start; margin-bottom: 14px; font-size: 14px; }
.tahf-contact .tahf-ico { color: var(--tahf-red); margin-top: 3px; }
.tahf-contact a:hover { color: #fff; }

.tahf-checks li { position: relative; padding-left: 24px; margin-bottom: 10px; font-size: 14px; }
.tahf-checks li::before { content: ""; position: absolute; left: 2px; top: 5px; width: 6px; height: 11px; border-right: 2px solid #22c55e; border-bottom: 2px solid #22c55e; transform: rotate(45deg); }

.tahf-bottom { border-top: 1px solid rgba(255,255,255,.08); font-size: 13px; }
.tahf-bottom .tahf-wrap { display: flex; justify-content: space-between; align-items: center; gap: 12px 24px; flex-wrap: wrap; padding-top: 18px; padding-bottom: 18px; }
.tahf-legal { display: flex; gap: 6px 22px; flex-wrap: wrap; }
.tahf-legal a:hover, .tahf-legal .current-menu-item > a { color: #fff; }

@media (max-width: 1024px) {
	.tahf-footer-grid { grid-template-columns: 1fr 1fr; gap: 36px 32px; }
}
@media (max-width: 640px) {
	.tahf-cta-strip { padding: 22px 20px; margin-top: 32px; }
	.tahf-cta-strip h3 { font-size: 19px; }
	.tahf-cta-btns, .tahf-cta-btns .tahf-btn { width: 100%; }
	.tahf-footer-grid { grid-template-columns: 1fr; gap: 30px; padding-top: 40px; padding-bottom: 32px; }
	.tahf-bottom .tahf-wrap { flex-direction: column; text-align: center; justify-content: center; }
	.tahf-legal { justify-content: center; }
}
@media (prefers-reduced-motion: reduce) {
	.tahf *, .tahf *::before, .tahf *::after { transition: none !important; animation: none !important; }
}
</style>
		<?php
	}
	?>
	<footer class="tahf tahf-footer">
		<?php if ( $show ) : ?>
		<div class="tahf-wrap">
			<div class="tahf-cta-strip">
				<div>
					<h3>Looking for a specific car?</h3>
					<p>Tell us the make, model and budget. We will find it in Japan and ship it to you.</p>
				</div>
				<div class="tahf-cta-btns">
					<a class="tahf-btn tahf-btn-red" href="<?php echo esc_url( taf_resolve( 'contact' ) ); ?>">Send an enquiry</a>
					<?php if ( $wa ) : ?>
						<a class="tahf-btn tahf-btn-wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo taf_icon( 'wa' ); ?>WhatsApp</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php endif; ?>

		<div class="tahf-wrap tahf-footer-grid">
			<div class="tahf-col tahf-col-brand">
				<a class="tahf-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php if ( $a['logo'] ) : ?>
						<img src="<?php echo esc_url( $a['logo'] ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
					<?php else : ?>
						<span class="tahf-logo-text">TransAsia <b>Autos</b></span>
					<?php endif; ?>
				</a>
				<?php if ( $c['about'] ) : ?>
					<p><?php echo esc_html( $c['about'] ); ?></p>
				<?php endif; ?>
			</div>

			<div class="tahf-col">
				<h4>Quick Links</h4>
				<?php echo taf_menu( $a['menu'], $c['fallback'], 'tahf-links' ); ?>
			</div>

			<div class="tahf-col">
				<h4>Contact Us</h4>
				<ul class="tahf-contact">
					<?php if ( $c['address'] ) : ?>
						<li><?php echo taf_icon( 'pin' ); ?><span><?php echo esc_html( $c['address'] ); ?></span></li>
					<?php endif; ?>
					<?php if ( $c['phone'] ) : ?>
						<li><?php echo taf_icon( 'phone' ); ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $c['phone'] ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( $wa ) : ?>
						<li><?php echo taf_icon( 'wa' ); ?><a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></li>
					<?php endif; ?>
					<?php if ( $c['email'] ) : ?>
						<li><?php echo taf_icon( 'mail' ); ?><a href="<?php echo esc_url( 'mailto:' . $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<?php if ( $c['why'] || $c['cta_text'] ) : ?>
			<div class="tahf-col">
				<?php if ( $c['why'] ) : ?>
					<h4>Why TransAsia</h4>
					<ul class="tahf-checks">
						<?php foreach ( (array) $c['why'] as $line ) : ?>
							<li><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $c['cta_text'] ) : ?>
					<a class="tahf-btn tahf-btn-outline" href="<?php echo esc_url( $cta ); ?>"><?php echo taf_icon( 'car' ); ?><?php echo esc_html( $c['cta_text'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>

		<div class="tahf-bottom"><div class="tahf-wrap">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $c['company'] ? $c['company'] : $name ); ?>. All rights reserved.</p>
			<?php echo taf_menu( $a['legal_menu'], $c['legal_fallback'], 'tahf-legal' ); ?>
		</div></div>
	</footer>
	<?php
	// Strip whitespace between tags so editors that auto-add <p>/<br> cannot break the markup.
	return trim( preg_replace( '/>\s+</', '><', ob_get_clean() ) );
}
