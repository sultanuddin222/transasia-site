<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site-wide header and footer in the TransAsia style, for themes like Hello Elementor that ship none.
 * Menus are edited in Appearance > Menus (locations "TransAsia: ...").
 * Turn off in Vehicles > Goo-net Importer > Settings if you build your own with Elementor Pro.
 */
class TGI_Layout {

	public static function enabled() {
		return (bool) TGI_Settings::get( 'header_footer' );
	}

	public static function init() {
		add_action( 'after_setup_theme', array( __CLASS__, 'menus' ), 20 );
		add_action( 'admin_post_nopriv_tgi_subscribe', array( __CLASS__, 'subscribe' ) );
		add_action( 'admin_post_tgi_subscribe', array( __CLASS__, 'subscribe' ) );
		if ( is_admin() || ! self::enabled() ) {
			return;
		}
		// Hide Hello Elementor's own header/footer so there is only one.
		add_filter( 'hello_elementor_header_footer', '__return_false' );
		add_filter( 'hello_elementor_display_header_footer', '__return_false' );
		add_action( 'wp_body_open', array( __CLASS__, 'header' ), 5 );
		add_action( 'wp_footer', array( __CLASS__, 'footer' ), 1 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ), 20 );
	}

	public static function menus() {
		register_nav_menus(
			array(
				'tgi_primary'  => 'TransAsia: Header menu',
				'tgi_company'  => 'TransAsia: Footer "Company"',
				'tgi_quick'    => 'TransAsia: Footer "Quick links"',
				'tgi_legal'    => 'TransAsia: Footer bottom (Terms, Privacy)',
			)
		);
	}

	public static function assets() {
		wp_enqueue_style( 'tgi-vehicles' );
		wp_enqueue_script( 'tgi-vehicles' );
	}

	private static function stock_url( $args = array() ) {
		$base = get_post_type_archive_link( TGI_Post_Type::PT );
		return $args ? add_query_arg( $args, $base ) : $base;
	}

	/** First published page among $slugs, else /<first slug>/. Uses the site's real slugs first. */
	private static function page_link( $slugs ) {
		foreach ( $slugs as $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p && 'publish' === $p->post_status ) {
				return get_permalink( $p );
			}
		}
		return home_url( '/' . $slugs[0] . '/' );
	}

	private static function logo() {
		$url = TGI_Settings::get( 'logo_url' );
		if ( ! $url && has_custom_logo() ) {
			$id  = get_theme_mod( 'custom_logo' );
			$url = wp_get_attachment_image_url( $id, 'full' );
		}
		echo '<a class="tgi-logo" href="' . esc_url( home_url( '/' ) ) . '">';
		if ( $url ) {
			echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
		} else {
			echo '<span class="tgi-logo-text">Tran<span>Asia</span> Autos</span>';
		}
		echo '</a>';
	}

	/** Menu from a location, or links built from the stock (makes) when no menu is assigned yet. */
	private static function menu( $location, $fallback ) {
		if ( has_nav_menu( $location ) ) {
			wp_nav_menu(
				array(
					'theme_location' => $location,
					'container'      => false,
					'menu_class'     => 'tgi-menu',
					'depth'          => 2,
					'fallback_cb'    => false,
				)
			);
			return;
		}
		echo '<ul class="tgi-menu">';
		foreach ( $fallback as $label => $url ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}

	private static function top_makes( $n ) {
		$terms = TGI_Frontend::cached_terms(
			array(
				'taxonomy'   => 'vehicle_make',
				'parent'     => 0,
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => $n,
			)
		);
		return $terms;
	}

	private static function stats() {
		$cached = get_transient( 'tgi_header_stats' );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$total = (int) wp_count_posts( TGI_Post_Type::PT )->publish;
		$today = new WP_Query(
			array(
				'post_type'      => TGI_Post_Type::PT,
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'date_query'     => array( array( 'after' => '24 hours ago' ) ),
			)
		);
		$stats = array( 'total' => $total, 'today' => (int) $today->found_posts );
		set_transient( 'tgi_header_stats', $stats, 10 * MINUTE_IN_SECONDS );
		return $stats;
	}

	public static function header() {
		static $done = false;
		if ( $done ) {
			return;
		}
		$done  = true;
		$s     = self::stats();
		$phone = TGI_Settings::get( 'sales_phone' );
		$wa    = TGI_Settings::get( 'whatsapp' );
		$talk  = $wa ? 'https://wa.me/' . $wa : ( $phone ? 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) : '' );

		$fallback = array( 'All' => self::stock_url() );
		foreach ( self::top_makes( 8 ) as $t ) {
			$fallback[ $t->name ] = self::stock_url( array( 'make' => $t->slug ) );
		}
		$fallback['About us'] = self::page_link( array( 'about-us', 'about' ) );
		$fallback['Contact']  = self::page_link( array( 'contact', 'contact-us' ) );
		?>
		<header class="tgi tgi-site-header">
			<div class="tgi-topbar"><div class="tgi-wrap">
				<div class="tgi-topbar-left">
					<span><span class="tgi-dot"></span>In stock <b><?php echo esc_html( number_format( $s['total'] ) ); ?></b></span>
					<span>Added today <b><?php echo esc_html( number_format( $s['today'] ) ); ?></b></span>
				</div>
				<div class="tgi-topbar-right">
					<span>Japan <b><?php echo esc_html( wp_date( 'g:i A', null, new DateTimeZone( 'Asia/Tokyo' ) ) ); ?></b></span>
					<?php if ( $phone ) : ?>
						<span><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></span>
					<?php endif; ?>
				</div>
			</div></div>

			<div class="tgi-mainbar"><div class="tgi-wrap">
				<?php self::logo(); ?>
				<form class="tgi-searchbar" action="<?php echo esc_url( self::stock_url() ); ?>">
					<input type="search" name="q" placeholder="Search by make, model or type" aria-label="Search vehicles">
					<button class="tgi-btn tgi-btn-red" type="submit">Search</button>
				</form>
				<div class="tgi-header-actions">
					<?php if ( $talk ) : ?>
						<a class="tgi-talk" href="<?php echo esc_url( $talk ); ?>" target="_blank" rel="noopener">
							<span class="tgi-talk-icon" aria-hidden="true">&#9742;</span>
							<span><small>Need help?</small><strong>Talk to sales</strong></span>
						</a>
					<?php endif; ?>
					<a class="tgi-btn tgi-btn-red" href="<?php echo esc_url( self::stock_url() ); ?>">Browse inventory</a>
				</div>
				<button type="button" class="tgi-burger" aria-label="Menu">&#9776;</button>
			</div></div>

			<nav class="tgi-menubar" aria-label="Main"><div class="tgi-wrap">
				<?php self::menu( 'tgi_primary', $fallback ); ?>
			</div></nav>
		</header>
		<?php
		if ( isset( $_GET['tgi_subscribed'] ) ) { // phpcs:ignore
			echo '<div class="tgi tgi-notice-ok">Thanks! You are subscribed to new arrivals.</div>';
		}
	}

	public static function footer() {
		$about  = TGI_Settings::get( 'footer_about' );
		$social = array(
			'f'  => TGI_Settings::get( 'social_facebook' ),
			'in' => TGI_Settings::get( 'social_instagram' ),
			'yt' => TGI_Settings::get( 'social_youtube' ),
		);
		$stock  = self::stock_url();
		?>
		<footer class="tgi tgi-site-footer">
			<section class="tgi-newsletter"><div class="tgi-wrap">
				<div>
					<h3>Stay updated</h3>
					<p>Subscribe to receive new arrivals and special offers.</p>
				</div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="tgi_subscribe">
					<?php wp_nonce_field( 'tgi_subscribe', 'tgi_nonce' ); ?>
					<input type="email" name="email" required placeholder="Enter your email" aria-label="Email">
					<button class="tgi-btn tgi-btn-red" type="submit">Subscribe &rarr;</button>
				</form>
			</div></section>

			<div class="tgi-footer-main">
				<div class="tgi-wrap tgi-footer-cols">
					<div class="tgi-footer-about">
						<?php self::logo(); ?>
						<p><?php echo esc_html( $about ); ?></p>
						<div class="tgi-socials">
							<?php foreach ( $social as $label => $url ) : ?>
								<?php if ( $url ) : ?>
									<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					</div>
					<div>
						<h4>Company</h4>
						<?php
						self::menu(
							'tgi_company',
							array(
								'About us'      => self::page_link( array( 'about-us', 'about' ) ),
								'Our inventory' => $stock,
								'Blogs'         => self::page_link( array( 'blogs', 'blog' ) ),
								'Contact us'    => self::page_link( array( 'contact', 'contact-us' ) ),
							)
						);
						?>
					</div>
					<div>
						<h4>Quick links</h4>
						<?php
						self::menu(
							'tgi_quick',
							array(
								'Inventory'     => $stock,
								'Bank details'  => self::page_link( array( 'banking-details', 'bank-details' ) ),
								'FAQs'          => self::page_link( array( 'faqs', 'faq' ) ),
								'Terms'         => self::page_link( array( 'terms-and-conditions' ) ),
							)
						);
						?>
					</div>
					<div>
						<h4>Our makes</h4>
						<ul>
							<?php foreach ( self::top_makes( 8 ) as $t ) : ?>
								<li><a href="<?php echo esc_url( self::stock_url( array( 'make' => $t->slug ) ) ); ?>"><?php echo esc_html( $t->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<div>
						<h4>Vehicle types</h4>
						<ul>
							<?php
							$types = TGI_Frontend::cached_terms( array( 'taxonomy' => 'vehicle_body', 'hide_empty' => true, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
							if ( ! is_wp_error( $types ) && $types ) {
								foreach ( $types as $t ) {
									echo '<li><a href="' . esc_url( self::stock_url( array( 'body' => $t->slug ) ) ) . '">' . esc_html( $t->name ) . '</a></li>';
								}
							} else {
								foreach ( array( 'Sedan', 'Hatchback', 'SUV', 'Van', 'Truck' ) as $n ) {
									echo '<li><a href="' . esc_url( self::stock_url( array( 'q' => $n ) ) ) . '">' . esc_html( $n ) . '</a></li>';
								}
							}
							?>
						</ul>
					</div>
				</div>
				<div class="tgi-footer-bottom"><div class="tgi-wrap">
					<span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>. All rights reserved.</span>
					<span>
						<?php
						if ( has_nav_menu( 'tgi_legal' ) ) {
							wp_nav_menu( array( 'theme_location' => 'tgi_legal', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1, 'fallback_cb' => false ) );
						} else {
							echo '<a href="' . esc_url( self::page_link( array( 'terms-and-conditions' ) ) ) . '">Terms &amp; Conditions</a><a href="' . esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : self::page_link( array( 'privacy-policy' ) ) ) . '">Privacy Policy</a>';
						}
						?>
					</span>
				</div></div>
			</div>
		</footer>
		<?php
		$wa = TGI_Settings::get( 'whatsapp' );
		if ( $wa && ! is_singular( TGI_Post_Type::PT ) ) {
			echo '<a class="tgi-wa-float" href="' . esc_url( 'https://wa.me/' . $wa ) . '" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true"><circle cx="16" cy="16" r="12" fill="none" stroke="currentColor" stroke-width="2.4"/><path fill="currentColor" d="M11 10.5c.4-.6 1-.6 1.4 0l1.2 2.4c.2.4 0 .8-.3 1.1l-.7.7c.8 1.8 2.3 3.3 4.1 4.1l.7-.7c.3-.3.7-.5 1.1-.3l2.4 1.2c.6.4.6 1 0 1.4-1 1.1-2.6 1.4-4 .8-3-1.3-5.4-3.7-6.7-6.7-.6-1.4-.3-3 .8-4z"/></svg></a>';
		}
	}

	/** Newsletter: stores emails (Vehicles > Subscribers list in the settings page) and notifies the admin. */
	public static function subscribe() {
		$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		if ( ! isset( $_POST['tgi_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tgi_nonce'] ) ), 'tgi_subscribe' ) ) {
			wp_safe_redirect( $back );
			exit;
		}
		$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		if ( is_email( $email ) ) {
			$list = (array) get_option( 'tgi_subscribers', array() );
			if ( ! in_array( $email, $list, true ) ) {
				$list[] = $email;
				update_option( 'tgi_subscribers', $list, false );
				$to = TGI_Settings::get( 'enquiry_email' );
				if ( $to ) {
					wp_mail( $to, '[TransAsia] New subscriber', 'New newsletter subscriber: ' . $email );
				}
			}
		}
		wp_safe_redirect( add_query_arg( 'tgi_subscribed', 1, $back ) );
		exit;
	}
}
