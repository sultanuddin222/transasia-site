<?php
/**
 * Serving the WebP copies without changing any stored link.
 *
 * htaccess (Apache / LiteSpeed): a rule in wp-content/uploads/.htaccess answers a request for
 *   car.jpg with car.jpg.webp when the browser says it accepts WebP and the copy exists.
 *   Old browsers still get the JPEG. Works for every image URL: posts, ACF fields, Elementor CSS.
 * html (any server, also behind Cloudflare): rewrites upload URLs in the page HTML to the .webp
 *   copy when the copy exists. Stored content is never edited; turning it off restores the old URLs.
 */

defined( 'ABSPATH' ) || exit;

class TAWO_Delivery {

	const MARKER = 'TA WebP Optimizer';

	public static function init() {
		if ( 'html' === self::mode() ) {
			add_action( 'template_redirect', array( __CLASS__, 'start_buffer' ), 1 );
		}
	}

	public static function server() {
		$sw = isset( $_SERVER['SERVER_SOFTWARE'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) ) ) : '';
		if ( false !== strpos( $sw, 'litespeed' ) ) {
			return 'litespeed';
		}
		if ( false !== strpos( $sw, 'apache' ) ) {
			return 'apache';
		}
		if ( false !== strpos( $sw, 'nginx' ) ) {
			return 'nginx';
		}
		return $sw ? $sw : 'unknown';
	}

	public static function htaccess_file() {
		return TAWO_Converter::uploads_base() . '.htaccess';
	}

	public static function htaccess_writable() {
		$f = self::htaccess_file();
		return file_exists( $f ) ? is_writable( $f ) : is_writable( dirname( $f ) );
	}

	/** The delivery method actually in use: htaccess | html | off. */
	public static function mode() {
		$m = TAWO_Settings::get( 'delivery' );
		if ( 'auto' !== $m ) {
			return $m;
		}
		$apache_like = in_array( self::server(), array( 'apache', 'litespeed' ), true );
		return ( $apache_like && self::htaccess_writable() ) ? 'htaccess' : 'html';
	}

	public static function htaccess_rules() {
		return array(
			'<IfModule mod_mime.c>',
			'AddType image/webp .webp',
			'</IfModule>',
			'<IfModule mod_rewrite.c>',
			'RewriteEngine On',
			'RewriteCond %{HTTP_ACCEPT} image/webp',
			'RewriteCond %{QUERY_STRING} !(^|&)original(=|&|$)',
			'RewriteCond %{REQUEST_FILENAME} \.(jpe?g|png)$ [NC]',
			'RewriteCond %{REQUEST_FILENAME}.webp -f',
			'RewriteRule ^(.+)$ $1.webp [T=image/webp,E=tawo_webp:1,L]',
			'</IfModule>',
			'<IfModule mod_headers.c>',
			'<FilesMatch "\.(?i:jpe?g|png)$">',
			'Header append Vary Accept',
			'</FilesMatch>',
			'Header append Vary Accept env=REDIRECT_tawo_webp',
			'</IfModule>',
		);
	}

	public static function nginx_rules() {
		$path = wp_parse_url( wp_get_upload_dir()['baseurl'], PHP_URL_PATH );
		return "# In the http { } block:\n"
			. "map \$http_accept \$tawo_webp { default \"\"; \"~*image/webp\" \".webp\"; }\n\n"
			. "# In the server { } block, before other image rules:\n"
			. 'location ~* ^' . $path . "/.+\\.(jpe?g|png)\$ {\n"
			. "    add_header Vary Accept;\n"
			. "    try_files \$uri\$tawo_webp \$uri =404;\n"
			. "}\n";
	}

	protected static function load_misc() {
		if ( ! function_exists( 'insert_with_markers' ) ) {
			require_once ABSPATH . 'wp-admin/includes/misc.php';
		}
	}

	/** Write or remove the uploads/.htaccess block to match the current mode. */
	public static function sync_htaccess() {
		if ( 'htaccess' === self::mode() ) {
			if ( ! self::htaccess_writable() ) {
				return false;
			}
			self::load_misc();
			return insert_with_markers( self::htaccess_file(), self::MARKER, self::htaccess_rules() );
		}
		self::remove_htaccess();
		return true;
	}

	public static function remove_htaccess() {
		$f = self::htaccess_file();
		if ( file_exists( $f ) && is_writable( $f ) ) {
			self::load_misc();
			insert_with_markers( $f, self::MARKER, array() );
		}
	}

	/* ---------- HTML mode ---------- */

	public static function start_buffer() {
		if ( is_admin() || is_feed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_customize_preview() ) {
			return;
		}
		if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		ob_start( array( __CLASS__, 'rewrite_html' ) );
	}

	/** Build a regex for upload URLs, with "/" or JSON-escaped "\/" as the separator. */
	protected static function pattern( $escaped ) {
		$up   = wp_get_upload_dir();
		$host = (string) wp_parse_url( $up['baseurl'], PHP_URL_HOST );
		$path = trim( (string) wp_parse_url( $up['baseurl'], PHP_URL_PATH ), '/' );
		$sep  = $escaped ? '\\\\/' : '/';
		$segs = array_map(
			function ( $s ) {
				return preg_quote( $s, '#' );
			},
			explode( '/', $path )
		);
		$p    = $sep . implode( $sep, $segs ) . $sep;
		$rel  = $escaped ? '[^\s"\'()<>?\#,]+?' : '[^\s"\'()<>?\#,\\\\]+?';
		return '#(?:(?:https?:)?' . $sep . $sep . preg_quote( $host, '#' ) . '|(?<![\w.\-/\\\\]))'
			. $p . '(' . $rel . '\.(?:jpe?g|png))(?=[\s"\'()<>?\#,&;\\\\]|$)#i';
	}

	public static function rewrite_html( $html ) {
		if ( ! is_string( $html ) || '' === $html || strlen( $html ) > 8 * MB_IN_BYTES ) {
			return $html;
		}
		foreach ( headers_list() as $h ) {
			if ( 0 === stripos( $h, 'content-type:' ) && false === stripos( $h, 'html' ) ) {
				return $html;
			}
		}
		$base = TAWO_Converter::uploads_base();
		$seen = array();
		$cb   = function ( $m ) use ( $base, &$seen ) {
			$rel = str_replace( '\\/', '/', $m[1] );
			if ( ! isset( $seen[ $rel ] ) ) {
				$file         = $base . rawurldecode( $rel );
				$seen[ $rel ] = ( false === strpos( $rel, '..' ) ) && file_exists( $file . '.webp' );
			}
			return $seen[ $rel ] ? $m[0] . '.webp' : $m[0];
		};
		$out = preg_replace_callback( self::pattern( false ), $cb, $html );
		$out = is_string( $out ) ? $out : $html;
		if ( false !== strpos( $out, '\\/' ) ) {
			$esc = preg_replace_callback( self::pattern( true ), $cb, $out );
			$out = is_string( $esc ) ? $esc : $out;
		}
		return $out;
	}
}
