<?php
/**
 * TransAsia Autos: BANK DETAILS snippet  ->  [ta_bank] shortcode for the Banking Details page
 *
 * How to add: Code Snippets plugin (Snippets > Add New, type "PHP", run everywhere)
 * or paste at the end of your child theme's functions.php.
 * In Code Snippets, leave out the first "<?php" line if the editor already shows one.
 *
 * Shortcode (drop into an Elementor "Shortcode" widget in a Full Width section with 0 padding):
 *   [ta_bank]      the whole page body: hero, wire transfer details card with copy buttons,
 *                  payment instructions, "check before you pay" note, payment help card
 *
 * All texts and bank fields are in ta_bank_config() below. Works on its own: it does not need
 * any of the other TransAsia snippets.
 */

/* =====================================================================
 * SETTINGS: edit these values.
 * ===================================================================== */
function ta_bank_config() {
	return array(
		// Hero
		'hero_eyebrow' => 'Payments',
		'hero_title'   => 'Banking <span>Details</span>',
		'hero_text'    => 'Secure International Payments',
		'crumb'        => 'Banking Details',

		// Details card
		'card_title'   => 'Wire transfer details',
		'card_text'    => 'TRANSASIA AUTOS PTE. LTD.',
		'copy_all'     => 'Copy all',

		// The fields, in groups. Each row: label, value, 'half' => true puts two short rows side by side.
		// 'copy' => false hides the copy button for that row.
		'groups'       => array(
			array(
				'title' => 'Beneficiary information',
				'rows'  => array(
					array( 'label' => 'Beneficiary name', 'value' => 'TRANSASIA AUTOS PTE. LTD.' ),
					array( 'label' => 'Registered address', 'value' => '111 North Bridge Road, #08-16, Peninsula Plaza, Singapore 179098' ),
				),
			),
			array(
				'title' => 'Bank information',
				'rows'  => array(
					array( 'label' => 'Bank name', 'value' => 'Standard Chartered Bank (Singapore) Limited' ),
					array( 'label' => 'Branch address', 'value' => '1 Wallich St, #20-01 Guoco Tower, Singapore 078881' ),
					array( 'label' => 'Account number', 'value' => '7897223741' ),
					array( 'label' => 'SWIFT code', 'value' => 'SCBLSG22' ),
					array( 'label' => 'Bank code', 'value' => '0496', 'half' => true ),
					array( 'label' => 'Branch code', 'value' => '001', 'half' => true ),
				),
			),
		),
		// Red note at the bottom of the card. '' = no note.
		'card_note'    => 'Please include your <b>vehicle invoice or reference number</b> in the payment description.',

		// Right column: payment instructions (title, text)
		'steps_title'  => 'International payment instructions',
		'steps'        => array(
			array( 'Check the beneficiary name', 'Ensure the beneficiary name matches the details above.' ),
			array( 'Add your reference', 'Include your vehicle invoice or reference number in the payment description.' ),
			array( 'Share the confirmation', 'Share your payment confirmation with our accounts department.' ),
		),

		// "Check before you pay" box. Set 'verify_title' => '' to hide it.
		'verify_title' => 'Check before you pay',
		'verify_text'  => 'Always compare these details with your invoice before sending a payment. If you receive bank details by message or email that differ from this page, please contact us to confirm before you pay.',

		// Help card
		'help_title'   => 'Need help with a payment?',
		'help_text'    => 'Questions about a transfer or your invoice? Get in touch with our team.',
		'phone'        => '+6592357667',
		'phone_label'  => '+65 9235 7667',
		'whatsapp'     => '6592357667', // digits only. '' = hide the WhatsApp button
		'email'        => 'support@transasiaautos.com',
		'contact_url'  => '', // '' = the page with slug contact-us (or contact)
	);
}
/* ============================ end of settings ============================ */

add_shortcode( 'ta_bank', 'ta_bank_sc' );

function ta_bank_contact_url() {
	$c = ta_bank_config();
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

/** Allows only <span>, <b>, <br> (for the red accent and bold words). */
function ta_bank_t( $s ) {
	return wp_kses( $s, array( 'span' => array(), 'b' => array(), 'br' => array() ) );
}

function ta_bank_icon( $name ) {
	$p = array(
		'copy'   => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"/>',
		'check'  => '<path d="m5 12 5 5L20 7"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'alert'  => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
		'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'chat'   => '<path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.7A8.4 8.4 0 1 1 21 11.5z"/>',
		'bank'   => '<path d="M3 10h18L12 4zM5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18"/>',
		'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
	);
	return '<svg class="tabk-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/** Wraps output, adds the CSS/JS once, strips whitespace between tags so auto-<p> cannot break it. */
function ta_bank_out( $html ) {
	return trim( preg_replace( '/>\s+</', '><', '<div class="tabk">' . ta_bank_assets() . $html . '</div>' ) );
}

/* ---------------------------------------------------------------- Page */

function ta_bank_sc() {
	$c   = ta_bank_config();
	$tel = preg_replace( '/[^0-9+]/', '', $c['phone'] );

	// Plain-text version for "Copy all".
	$all = array( $c['card_title'] );
	foreach ( $c['groups'] as $g ) {
		$all[] = '';
		$all[] = strtoupper( $g['title'] );
		foreach ( $g['rows'] as $r ) {
			$all[] = $r['label'] . ': ' . $r['value'];
		}
	}
	$all = implode( "\n", $all );

	ob_start();
	?>
	<section class="tabk-section tabk-top"><div class="tabk-wrap">
		<div class="tabk-hero">
			<nav class="tabk-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span>/</span><span aria-current="page"><?php echo esc_html( $c['crumb'] ); ?></span></nav>
			<span class="tabk-eyebrow"><?php echo esc_html( $c['hero_eyebrow'] ); ?></span>
			<h1><?php echo ta_bank_t( $c['hero_title'] ); ?></h1>
			<?php if ( $c['hero_text'] ) : ?><p><?php echo esc_html( $c['hero_text'] ); ?></p><?php endif; ?>
		</div>
	</div></section>

	<section class="tabk-section"><div class="tabk-wrap tabk-grid">
		<div class="tabk-card">
			<div class="tabk-card-head">
				<div>
					<h2><?php echo esc_html( $c['card_title'] ); ?></h2>
					<?php if ( $c['card_text'] ) : ?><p><?php echo esc_html( $c['card_text'] ); ?></p><?php endif; ?>
				</div>
				<button type="button" class="tabk-copyall" data-copy="<?php echo esc_attr( $all ); ?>" data-done="Copied">
					<?php echo ta_bank_icon( 'copy' ); ?><span><?php echo esc_html( $c['copy_all'] ); ?></span>
				</button>
			</div>

			<?php foreach ( $c['groups'] as $gi => $g ) : ?>
				<div class="tabk-group">
					<h3><?php echo ta_bank_icon( 0 === $gi ? 'user' : 'bank' ); ?><?php echo esc_html( $g['title'] ); ?></h3>
					<dl class="tabk-rows">
						<?php foreach ( $g['rows'] as $r ) : ?>
							<div class="tabk-row<?php echo empty( $r['half'] ) ? '' : ' is-half'; ?>">
								<div class="tabk-row-text">
									<dt><?php echo esc_html( $r['label'] ); ?></dt>
									<dd><?php echo esc_html( $r['value'] ); ?></dd>
								</div>
								<?php if ( ! isset( $r['copy'] ) || $r['copy'] ) : ?>
									<button type="button" class="tabk-copy" data-copy="<?php echo esc_attr( $r['value'] ); ?>" aria-label="<?php echo esc_attr( 'Copy ' . strtolower( $r['label'] ) ); ?>" title="Copy">
										<?php echo ta_bank_icon( 'copy' ); ?><?php echo ta_bank_icon( 'check' ); ?>
									</button>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</dl>
				</div>
			<?php endforeach; ?>

			<?php if ( $c['card_note'] ) : ?>
				<p class="tabk-note"><?php echo ta_bank_icon( 'alert' ); ?><span><?php echo ta_bank_t( $c['card_note'] ); ?></span></p>
			<?php endif; ?>
		</div>

		<aside class="tabk-side">
			<h2><?php echo esc_html( $c['steps_title'] ); ?></h2>
			<ol class="tabk-steps">
				<?php foreach ( $c['steps'] as $i => $s ) : ?>
					<li><b class="tabk-num"><?php echo (int) $i + 1; ?></b><div><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></div></li>
				<?php endforeach; ?>
			</ol>

			<?php if ( $c['verify_title'] ) : ?>
				<div class="tabk-verify">
					<h3><?php echo ta_bank_icon( 'shield' ); ?><?php echo esc_html( $c['verify_title'] ); ?></h3>
					<p><?php echo esc_html( $c['verify_text'] ); ?></p>
				</div>
			<?php endif; ?>

			<div class="tabk-help">
				<h3><?php echo esc_html( $c['help_title'] ); ?></h3>
				<p><?php echo esc_html( $c['help_text'] ); ?></p>
				<ul class="tabk-contact">
					<?php if ( $tel ) : ?><li><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo ta_bank_icon( 'phone' ); ?><?php echo esc_html( $c['phone_label'] ); ?></a></li><?php endif; ?>
					<?php if ( $c['email'] ) : ?><li><a href="mailto:<?php echo esc_attr( antispambot( $c['email'] ) ); ?>"><?php echo ta_bank_icon( 'mail' ); ?><?php echo esc_html( antispambot( $c['email'] ) ); ?></a></li><?php endif; ?>
				</ul>
				<div class="tabk-btns">
					<a class="tabk-btn tabk-btn-red" href="<?php echo esc_url( ta_bank_contact_url() ); ?>">Contact us <?php echo ta_bank_icon( 'arrow' ); ?></a>
					<?php if ( $c['whatsapp'] ) : ?>
						<a class="tabk-btn tabk-btn-ghost" href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $c['whatsapp'] ) ); ?>" target="_blank" rel="noopener"><?php echo ta_bank_icon( 'chat' ); ?>WhatsApp</a>
					<?php endif; ?>
				</div>
			</div>
		</aside>
	</div></section>
	<div class="tabk-toast" role="status" aria-live="polite"></div>
	<?php
	return ta_bank_out( ob_get_clean() );
}

/* ---------------------------------------------------------------- CSS + JS */

function ta_bank_assets() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	ob_start();
	?>
<style id="ta-bank-css">
.tabk {
	--tabk-navy: #1b2a6b;
	--tabk-navy-dark: #111c4e;
	--tabk-navy-deep: #0d1638;
	--tabk-red: #e3122b;
	--tabk-red-dark: #b80e22;
	--tabk-text: #1f2430;
	--tabk-muted: #6b7280;
	--tabk-line: #e5e7eb;
	--tabk-bg: #f5f6f8;
	color: var(--tabk-text);
	font-size: 15px;
	line-height: 1.6;
	text-align: left;
}
.tabk *, .tabk *::before, .tabk *::after { box-sizing: border-box; }
.tabk a { text-decoration: none; color: inherit; box-shadow: none; }
.tabk h1, .tabk h2, .tabk h3 { margin: 0; line-height: 1.2; color: var(--tabk-navy-deep); font-weight: 800; letter-spacing: -.01em; text-transform: none; }
.tabk p { margin: 0; }
.tabk ul, .tabk ol, .tabk dl, .tabk dd { list-style: none; margin: 0; padding: 0; }
.tabk button { font: inherit; text-transform: none; letter-spacing: normal; }
.tabk-wrap { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.tabk-section { padding: 56px 0 80px; }
.tabk-section.tabk-top { padding: 32px 0 0; }
.tabk-ico { width: 18px; height: 18px; flex: 0 0 auto; }

/* Hero */
.tabk-eyebrow { display: inline-flex; align-items: center; gap: 10px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: #fff; font-weight: 700; margin-bottom: 12px; }
.tabk-eyebrow::before, .tabk-eyebrow::after { content: ""; width: 22px; height: 2px; background: var(--tabk-red); border-radius: 2px; }
.tabk-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 60px 40px 66px; text-align: center; color: #fff; background: radial-gradient(110% 140% at 85% 0%, #2a3c8f 0%, var(--tabk-navy) 40%, var(--tabk-navy-deep) 100%); }
.tabk-hero::before, .tabk-hero::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
.tabk-hero::before { right: -60px; bottom: -120px; width: 300px; height: 300px; border: 2px solid rgba(255,255,255,.07); box-shadow: 0 0 0 40px rgba(255,255,255,.03), 0 0 0 80px rgba(255,255,255,.02); }
.tabk-hero::after { left: -90px; top: -90px; width: 220px; height: 220px; border: 36px solid rgba(227,18,43,.10); }
.tabk-hero > * { position: relative; z-index: 1; }
.tabk-hero h1 { color: #fff; font-size: clamp(32px, 4.4vw, 52px); line-height: 1.08; margin: 0 auto; }
.tabk-hero h1 span { color: #ff4d61; }
.tabk-hero p { color: rgba(255,255,255,.8); font-size: 18px; max-width: 640px; margin: 14px auto 0; }
.tabk-crumbs { display: flex; justify-content: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,.55); margin-bottom: 18px; }
.tabk-crumbs a { color: rgba(255,255,255,.8); }
.tabk-crumbs a:hover { color: #fff; }
.tabk-crumbs [aria-current] { color: #fff; font-weight: 600; }

/* Layout */
.tabk-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 48px; align-items: start; }

/* Details card */
.tabk-card { position: relative; overflow: hidden; border-radius: 22px; padding: 34px 34px 30px; color: #fff; background: radial-gradient(90% 70% at 100% 0%, rgba(227,18,43,.16) 0%, rgba(227,18,43,0) 60%), linear-gradient(160deg, var(--tabk-navy) 0%, var(--tabk-navy-deep) 75%); box-shadow: 0 24px 60px rgba(13,22,56,.22); }
.tabk-card::after { content: ""; position: absolute; left: -80px; bottom: -80px; width: 220px; height: 220px; border-radius: 50%; border: 2px solid rgba(255,255,255,.05); box-shadow: 0 0 0 36px rgba(255,255,255,.02); pointer-events: none; }
.tabk-card > * { position: relative; z-index: 1; }
.tabk-card-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding-bottom: 22px; border-bottom: 1px solid rgba(255,255,255,.12); }
.tabk-card h2 { color: #fff; font-size: 26px; }
.tabk-card-head p { color: rgba(255,255,255,.7); font-size: 14px; margin-top: 6px; letter-spacing: .02em; }
.tabk .tabk-copyall { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 999px; border: 1px solid rgba(255,255,255,.25); background: rgba(255,255,255,.06); color: #fff; font-size: 14px; font-weight: 700; line-height: 1.2; cursor: pointer; white-space: nowrap; transition: background .15s, border-color .15s; }
.tabk .tabk-copyall:hover { background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.4); color: #fff; }
.tabk .tabk-copyall.is-done { background: #16a34a; border-color: #16a34a; }
.tabk-copyall .tabk-ico { width: 16px; height: 16px; }

.tabk-group { padding-top: 24px; }
.tabk-group h3 { display: flex; align-items: center; gap: 8px; color: #ff6b7c; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; font-weight: 700; margin-bottom: 4px; }
.tabk-group h3 .tabk-ico { width: 16px; height: 16px; }
.tabk-rows { display: grid; grid-template-columns: 1fr 1fr; column-gap: 28px; }
.tabk-row { grid-column: 1 / -1; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 0; border-bottom: 1px solid rgba(255,255,255,.09); }
.tabk-row.is-half { grid-column: auto; }
.tabk-group:last-of-type .tabk-row:nth-last-child(-n+2).is-half { border-bottom: 0; }
.tabk-row-text { min-width: 0; }
.tabk-row dt { font-size: 11.5px; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.6); font-weight: 600; margin: 0 0 4px; }
.tabk-row dd { color: #fff; font-size: 16.5px; font-weight: 700; line-height: 1.4; overflow-wrap: anywhere; font-variant-numeric: tabular-nums; }
.tabk .tabk-copy { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; padding: 0; border-radius: 50%; border: 1px solid rgba(255,255,255,.2); background: rgba(255,255,255,.05); color: rgba(255,255,255,.85); cursor: pointer; transition: background .15s, border-color .15s, color .15s; }
.tabk .tabk-copy:hover, .tabk .tabk-copy:focus-visible { background: rgba(255,255,255,.15); border-color: rgba(255,255,255,.45); color: #fff; }
.tabk-copy .tabk-ico { width: 16px; height: 16px; }
.tabk-copy .tabk-ico + .tabk-ico { display: none; }
.tabk .tabk-copy.is-done { background: #16a34a; border-color: #16a34a; color: #fff; }
.tabk-copy.is-done .tabk-ico { display: none; }
.tabk-copy.is-done .tabk-ico + .tabk-ico { display: block; }

.tabk-note { display: flex; gap: 10px; align-items: flex-start; margin-top: 22px !important; padding: 14px 16px; border-radius: 12px; border: 1px solid rgba(227,18,43,.35); background: rgba(227,18,43,.12); color: #ffc2c9; font-size: 14px; line-height: 1.5; }
.tabk-note .tabk-ico { color: #ff6b7c; margin-top: 1px; }
.tabk-note b { color: #fff; }

/* Right column */
.tabk-side > h2 { font-size: clamp(24px, 2.4vw, 30px); margin-bottom: 24px; }
.tabk-steps li { display: flex; gap: 16px; margin-bottom: 22px; }
.tabk-num { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; background: var(--tabk-navy-deep); color: #fff; font-size: 14px; font-weight: 800; box-shadow: 0 0 0 5px rgba(27,42,107,.08); }
.tabk-steps h3 { font-size: 17px; margin: 5px 0 4px; }
.tabk-steps p { color: var(--tabk-muted); font-size: 15px; }

.tabk-verify { margin: 30px 0 22px; padding: 18px 20px; border-radius: 14px; border-left: 4px solid var(--tabk-red); background: #fdf0f1; }
.tabk-verify h3 { display: flex; align-items: center; gap: 8px; font-size: 16px; margin-bottom: 6px; }
.tabk-verify h3 .tabk-ico { color: var(--tabk-red); }
.tabk-verify p { color: #4b5263; font-size: 14.5px; }

.tabk-help { position: relative; overflow: hidden; border-radius: 18px; padding: 26px 26px 28px; color: #fff; background: radial-gradient(80% 90% at 100% 100%, rgba(227,18,43,.22) 0%, rgba(227,18,43,0) 60%), linear-gradient(150deg, var(--tabk-navy) 0%, var(--tabk-navy-deep) 80%); }
.tabk-help h3 { color: #fff; font-size: 20px; margin-bottom: 6px; }
.tabk-help > p { color: rgba(255,255,255,.75); font-size: 14.5px; }
.tabk-contact { display: grid; gap: 8px; margin-top: 16px !important; }
.tabk-contact a { display: inline-flex; align-items: center; gap: 10px; color: #fff; font-weight: 600; font-size: 15px; overflow-wrap: anywhere; }
.tabk-contact a:hover { color: #ff8a97; }
.tabk-contact .tabk-ico { color: #ff6b7c; width: 17px; height: 17px; }
.tabk-btns { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
.tabk .tabk-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 20px; border-radius: 999px; font-weight: 700; font-size: 14px; line-height: 1.2; white-space: nowrap; border: 1px solid transparent; transition: background .15s, transform .15s; }
.tabk .tabk-btn:hover { transform: translateY(-1px); }
.tabk .tabk-btn-red { background: var(--tabk-red); color: #fff; box-shadow: 0 10px 24px rgba(227,18,43,.3); }
.tabk .tabk-btn-red:hover { background: var(--tabk-red-dark); color: #fff; }
.tabk .tabk-btn-ghost { border-color: rgba(255,255,255,.25); color: #fff; }
.tabk .tabk-btn-ghost:hover { background: rgba(255,255,255,.1); color: #fff; }
.tabk-btn .tabk-ico { width: 16px; height: 16px; }

.tabk-toast { position: fixed; left: 50%; bottom: 28px; z-index: 99999; transform: translate(-50%, 20px); opacity: 0; pointer-events: none; padding: 11px 18px; border-radius: 999px; background: var(--tabk-navy-deep); color: #fff; font-size: 14px; font-weight: 600; box-shadow: 0 12px 30px rgba(0,0,0,.25); transition: opacity .2s, transform .2s; }
.tabk-toast.is-on { opacity: 1; transform: translate(-50%, 0); }

@media (max-width: 1000px) {
	.tabk-grid { grid-template-columns: 1fr; gap: 40px; }
}
@media (max-width: 600px) {
	.tabk-wrap { padding: 0 16px; }
	.tabk-section { padding: 36px 0 56px; }
	.tabk-section.tabk-top { padding-top: 16px; }
	.tabk-hero { padding: 40px 20px 46px; border-radius: 18px; }
	.tabk-hero p { font-size: 16px; }
	.tabk-card { padding: 24px 20px 22px; border-radius: 18px; }
	.tabk-card h2 { font-size: 22px; }
	.tabk-card-head { flex-direction: column; }
	.tabk-row dd { font-size: 15.5px; }
	.tabk-rows { column-gap: 16px; }
	.tabk-help { padding: 22px 20px 24px; }
}
@media (prefers-reduced-motion: reduce) {
	.tabk *, .tabk-toast { transition: none !important; }
}
</style>
<script id="ta-bank-js">
/* TransAsia Bank Details page: copy buttons. */
(function () {
	function copyText(text) {
		if (navigator.clipboard && window.isSecureContext) {
			return navigator.clipboard.writeText(text);
		}
		return new Promise(function (ok, fail) {
			var t = document.createElement('textarea');
			t.value = text; t.setAttribute('readonly', ''); t.style.position = 'fixed'; t.style.opacity = '0';
			document.body.appendChild(t); t.select();
			try { document.execCommand('copy') ? ok() : fail(); } catch (e) { fail(e); }
			document.body.removeChild(t);
		});
	}
	var toastTimer;
	function toast(root, msg) {
		var el = root.querySelector('.tabk-toast');
		if (!el) { return; }
		el.textContent = msg; el.classList.add('is-on');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { el.classList.remove('is-on'); }, 1800);
	}
	function onClick(e) {
		var btn = e.target.closest('.tabk-copy, .tabk-copyall');
		if (!btn) { return; }
		var root = btn.closest('.tabk');
		var label = btn.classList.contains('tabk-copyall') ? 'All bank details copied' : 'Copied: ' + btn.getAttribute('data-copy');
		copyText(btn.getAttribute('data-copy')).then(function () {
			btn.classList.add('is-done');
			var span = btn.querySelector('span'), old = span ? span.textContent : '';
			if (span) { span.textContent = btn.getAttribute('data-done') || old; }
			toast(root, label);
			setTimeout(function () { btn.classList.remove('is-done'); if (span) { span.textContent = old; } }, 1600);
		}, function () {
			// Copy blocked by the browser: select the text so the visitor can press Ctrl+C / Cmd+C.
			var row = btn.closest('.tabk-row'), dd = row ? row.querySelector('dd') : null;
			if (dd && window.getSelection) {
				var r = document.createRange(); r.selectNodeContents(dd);
				var sel = window.getSelection(); sel.removeAllRanges(); sel.addRange(r);
			}
			toast(root, dd ? 'Text selected: press Ctrl+C to copy' : 'Could not copy. Please select the text instead.');
		});
	}
	if (!window.taBankReady) {
		window.taBankReady = true;
		document.addEventListener('click', onClick);
	}
})();
</script>
	<?php
	return ob_get_clean();
}
