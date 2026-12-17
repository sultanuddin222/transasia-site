<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parses Goo-net Exchange pages with DOMDocument + DOMXPath.
 *
 * Specs are found by their LABEL text ("Mileage", "Fuel", ...) rather than by position or CSS class,
 * so small layout changes on Goo-net do not break the import. Use the admin "Test URL" tool to check
 * what is found on a live page, and add label spellings to label_map() if something is missing.
 */
class TGI_Parser {

	/** Detail URL: /usedcars/{MAKE}/{MODEL}/{listing id}/ */
	const DETAIL_RE = '#/usedcars/([A-Za-z0-9_\-\.]+)/([A-Za-z0-9_\-\.]+)/(\d{10,})/?#';

	public static function dom( $html ) {
		$doc = new DOMDocument();
		libxml_use_internal_errors( true );
		$doc->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_NOWARNING | LIBXML_NOERROR );
		libxml_clear_errors();
		return array( $doc, new DOMXPath( $doc ) );
	}

	public static function abs_url( $href ) {
		$href = trim( (string) $href );
		if ( '' === $href || 0 === strpos( $href, '#' ) || 0 === stripos( $href, 'javascript:' ) ) {
			return '';
		}
		if ( 0 === strpos( $href, '//' ) ) {
			return 'https:' . $href;
		}
		if ( 0 === strpos( $href, '/' ) ) {
			return TGI_SOURCE_BASE . $href;
		}
		if ( preg_match( '#^https?://#i', $href ) ) {
			return $href;
		}
		return '';
	}

	public static function text( $node ) {
		return trim( preg_replace( '/\s+/u', ' ', $node ? $node->textContent : '' ) );
	}

	/* ---------------------------------------------------------------- Make index */

	/** Body-type and category pages that use the same URL shape as makes but are not makes. */
	public static function non_makes() {
		return array( 'SEDAN', 'COUPE', 'WAGON', 'HATCH', 'HATCHBACK', 'SUV', 'CONVERTIBLE', 'VAN_AND_MINIVAN', 'VAN', 'MINIVAN', 'TRUCK', 'BUS', 'MINI_VEHICLE', 'PICKUP', 'OTHERS', 'OTHER', 'SPREAD' );
	}

	/** Make page URLs (/usedcars/{MAKE}/) linked from a Goo-net page, e.g. the home page. */
	public static function parse_make_links( $html ) {
		list( , $xp ) = self::dom( $html );
		$out = array();
		// 0.13.0: also /catalog/{MAKE}/ links. The home page only links the ~12 popular makes under /usedcars/;
		// the full list (~78 makes) is in the "Other Used Cars" block of the catalog pages.
		$re  = '#^' . preg_quote( TGI_SOURCE_BASE, '#' ) . '/(?:usedcars|catalog)/([A-Z][A-Z0-9_\-\.]*)/?$#';
		foreach ( $xp->query( '//a[@href]' ) as $a ) {
			$u = strtok( self::abs_url( $a->getAttribute( 'href' ) ), '?#' );
			if ( $u && preg_match( $re, $u, $m ) && ! in_array( $m[1], self::non_makes(), true ) && false === strpos( $m[1], '__' ) ) {
				$out[ $m[1] ] = TGI_SOURCE_BASE . '/usedcars/' . $m[1] . '/';
			}
		}
		return $out;
	}

	/* ---------------------------------------------------------------- Make page */

	/** Model page URLs found on /usedcars/{MAKE}/ */
	public static function parse_make_page( $html, $make ) {
		list( , $xp ) = self::dom( $html );
		$out = array();
		$re  = '#^' . preg_quote( TGI_SOURCE_BASE, '#' ) . '/usedcars/' . preg_quote( $make, '#' ) . '/([A-Za-z0-9_\-\.]+)/?$#';
		foreach ( $xp->query( '//a[@href]' ) as $a ) {
			$u = strtok( self::abs_url( $a->getAttribute( 'href' ) ), '?#' );
			if ( $u && preg_match( $re, $u, $m ) ) {
				$out[ strtoupper( $m[1] ) ] = TGI_SOURCE_BASE . '/usedcars/' . $make . '/' . $m[1] . '/';
			}
		}
		return $out;
	}

	/* ---------------------------------------------------------------- List page */

	/**
	 * Returns array( 'cars' => [ listing_id => url ], 'next' => url|null ).
	 */
	public static function parse_list_page( $html, $page_url, $page_no = 1 ) {
		list( , $xp ) = self::dom( $html );
		$cars = array();
		foreach ( $xp->query( '//a[@href]' ) as $a ) {
			$u = self::abs_url( $a->getAttribute( 'href' ) );
			if ( $u && preg_match( self::DETAIL_RE, $u, $m ) ) {
				$cars[ $m[3] ] = TGI_SOURCE_BASE . '/usedcars/' . $m[1] . '/' . $m[2] . '/' . $m[3] . '/';
			}
		}
		return array(
			'cars' => $cars,
			'next' => self::find_next_link( $xp, $page_url, $page_no ),
		);
	}

	private static function find_next_link( $xp, $page_url, $page_no ) {
		$base = strtok( $page_url, '?#' );
		$cand = array();

		// 1. <link rel="next"> or <a rel="next">.
		foreach ( $xp->query( '//link[@rel="next"]|//a[@rel="next"]' ) as $n ) {
			$cand[] = self::abs_url( $n->getAttribute( 'href' ) );
		}
		// 2. Anchors whose text is "Next", "›", "»" or ">" or whose class mentions next.
		foreach ( $xp->query( '//a[@href]' ) as $a ) {
			$t   = strtolower( self::text( $a ) );
			$cls = strtolower( $a->getAttribute( 'class' ) . ' ' . ( $a->parentNode instanceof DOMElement ? $a->parentNode->getAttribute( 'class' ) : '' ) );
			if ( in_array( $t, array( 'next', 'next >', 'next page', '›', '»', '>', '>>' ), true ) || preg_match( '/\bnext\b/', $cls ) ) {
				$cand[] = self::abs_url( $a->getAttribute( 'href' ) );
			}
		}
		// 3. The anchor whose text is the next page number.
		$want = (string) ( (int) $page_no + 1 );
		foreach ( $xp->query( '//a[@href]' ) as $a ) {
			if ( self::text( $a ) === $want ) {
				$cand[] = self::abs_url( $a->getAttribute( 'href' ) );
			}
		}

		foreach ( $cand as $u ) {
			// Must stay on the same model listing path, and not be the page we are on.
			if ( $u && 0 === strpos( strtok( $u, '?#' ), $base ) && ! preg_match( self::DETAIL_RE, $u ) && $u !== $page_url && TGI_Fetcher::allowed( $u ) ) {
				return $u;
			}
		}
		return null;
	}

	/* ---------------------------------------------------------------- Detail page */

	/** Normalised label text => our field. */
	public static function label_map() {
		return array(
			'month/year'         => 'month_year',
			'year/month'         => 'month_year',
			'first registration' => 'month_year',
			'registration'       => 'month_year',
			'reg. year'          => 'month_year',
			'year'               => 'month_year',
			'mileage'            => 'mileage',
			'color'              => 'colour',
			'colour'             => 'colour',
			'repaired'           => 'repair_history',
			'repair history'     => 'repair_history',
			'steering'           => 'steering',
			'handle'             => 'steering',
			'transmission'       => 'transmission',
			'mission'            => 'transmission',
			'fuel'               => 'fuel',
			'fuel type'          => 'fuel',
			'drive'              => 'drive',
			'drive type'         => 'drive',
			'drive system'       => 'drive',
			'doors'              => 'doors',
			'door'               => 'doors',
			'displacement'       => 'engine',
			'engine size'        => 'engine',
			'engine capacity'    => 'engine',
			'chassis'            => 'chassis',
			'chassis no.'        => 'chassis',
			'chassis number'     => 'chassis',
			'model code'         => 'model_code',
			'stock number'       => 'stock',
			'stock no.'          => 'stock',
			'stock id'           => 'stock',
			'location'           => 'location',
			'body type'          => 'body',
			'body style'         => 'body',
			'grade'              => 'grade',
		);
	}

	private static function norm_label( $s ) {
		$s = strtolower( trim( preg_replace( '/\s+/u', ' ', $s ) ) );
		return rtrim( $s, ' :：' );
	}

	/** Collect label => value pairs from tables, definition lists and label/value siblings. */
	private static function spec_pairs( $xp ) {
		$map   = self::label_map();
		$pairs = array();

		$add = function ( $label, $value ) use ( &$pairs, $map ) {
			$l = self::norm_label( $label );
			$v = trim( preg_replace( '/\s+/u', ' ', $value ) );
			if ( isset( $map[ $l ] ) && '' !== $v && ! isset( $pairs[ $map[ $l ] ] ) && mb_strlen( $v ) < 120 ) {
				$pairs[ $map[ $l ] ] = $v;
			}
		};

		// <tr><th>Label</th><td>Value</td>...</tr>
		foreach ( $xp->query( '//th' ) as $th ) {
			$n = $th->nextSibling;
			while ( $n && ! ( $n instanceof DOMElement ) ) {
				$n = $n->nextSibling;
			}
			if ( $n && 'td' === strtolower( $n->nodeName ) ) {
				$add( self::text( $th ), self::text( $n ) );
			}
		}
		// <dt>Label</dt><dd>Value</dd>
		foreach ( $xp->query( '//dt' ) as $dt ) {
			$n = $dt->nextSibling;
			while ( $n && ! ( $n instanceof DOMElement ) ) {
				$n = $n->nextSibling;
			}
			if ( $n && 'dd' === strtolower( $n->nodeName ) ) {
				$add( self::text( $dt ), self::text( $n ) );
			}
		}
		// Any small element whose whole text is a known label, value in the next element sibling.
		foreach ( $xp->query( '//span|//div|//p|//li|//td|//strong|//label' ) as $el ) {
			if ( $el->childNodes->length > 3 ) {
				continue;
			}
			$l = self::norm_label( self::text( $el ) );
			if ( ! isset( $map[ $l ] ) || isset( $pairs[ $map[ $l ] ] ) ) {
				continue;
			}
			$n = $el->nextSibling;
			while ( $n && ! ( $n instanceof DOMElement ) ) {
				$n = $n->nextSibling;
			}
			if ( $n ) {
				$add( $l, self::text( $n ) );
			}
		}
		return $pairs;
	}

	public static function to_int( $s ) {
		$d = preg_replace( '/[^\d]/', '', (string) $s );
		return '' === $d ? null : (int) $d;
	}

	/**
	 * Parse a car detail page into a flat array of fields.
	 */
	public static function parse_detail( $html, $url ) {
		list( , $xp ) = self::dom( $html );
		$d = array( 'source_url' => $url );

		if ( preg_match( self::DETAIL_RE, $url, $m ) ) {
			$d['make']              = strtoupper( $m[1] );
			$d['model']             = strtoupper( $m[2] );
			$d['source_listing_id'] = $m[3];
		}

		$h1         = $xp->query( '//h1' )->item( 0 );
		$d['title'] = $h1 ? self::text( $h1 ) : '';
		if ( '' === $d['title'] ) {
			$t          = $xp->query( '//title' )->item( 0 );
			$d['title'] = $t ? trim( preg_replace( '/\s*[\|\-–].*$/u', '', self::text( $t ) ) ) : '';
		}

		$p = self::spec_pairs( $xp );

		// Year and month, e.g. "11.2000", "2000.11", "2000/11", "Nov 2000", "2000".
		if ( ! empty( $p['month_year'] ) ) {
			$my = $p['month_year'];
			if ( preg_match( '/\b(\d{1,2})[\.\/\-](\d{4})\b/', $my, $mm ) ) {
				$d['reg_month'] = (int) $mm[1];
				$d['year']      = (int) $mm[2];
			} elseif ( preg_match( '/\b(\d{4})[\.\/\-](\d{1,2})\b/', $my, $mm ) ) {
				$d['year']      = (int) $mm[1];
				$d['reg_month'] = (int) $mm[2];
			} elseif ( preg_match( '/\b(19|20)\d{2}\b/', $my, $mm ) ) {
				$d['year'] = (int) $mm[0];
			}
		}
		if ( empty( $d['year'] ) && preg_match( '/\b(19[89]\d|20[0-3]\d)\b/', $d['title'], $mm ) ) {
			$d['year'] = (int) $mm[1];
		}

		$d['mileage_km']     = isset( $p['mileage'] ) ? self::to_int( $p['mileage'] ) : null;
		$d['engine_cc']      = isset( $p['engine'] ) ? self::to_int( $p['engine'] ) : null;
		$d['doors']          = isset( $p['doors'] ) ? self::to_int( $p['doors'] ) : null;
		$d['colour']         = $p['colour'] ?? '';
		$d['repair_history'] = $p['repair_history'] ?? '';
		$d['steering']       = $p['steering'] ?? '';
		$d['transmission']   = $p['transmission'] ?? '';
		$d['fuel']           = $p['fuel'] ?? '';
		$d['drive']          = $p['drive'] ?? '';
		$d['chassis']        = $p['chassis'] ?? '';
		$d['model_code']     = $p['model_code'] ?? '';
		$d['location']       = $p['location'] ?? '';
		$d['body']           = $p['body'] ?? '';
		$d['grade']          = $p['grade'] ?? '';
		$d['source_stock_id'] = isset( $p['stock'] ) ? preg_replace( '/[^A-Za-z0-9\-]/', '', $p['stock'] ) : '';

		// Join text nodes with spaces so separate elements do not run together.
		$chunks = array();
		foreach ( $xp->query( '//body//text()[not(ancestor::script) and not(ancestor::style)]' ) as $tn ) {
			$t = trim( $tn->nodeValue );
			if ( '' !== $t ) {
				$chunks[] = $t;
			}
		}
		$body_text = preg_replace( '/\s+/u', ' ', implode( ' ', $chunks ) );

		if ( '' === $d['source_stock_id'] && preg_match( '/Stock (?:Number|No\.?|ID)\s*:?\s*([A-Za-z0-9\-]{6,})/i', $body_text, $mm ) ) {
			$d['source_stock_id'] = $mm[1];
		}
		if ( '' === $d['location'] && preg_match( '/\b([A-Z][a-z]+) Japan\b/', $body_text, $mm ) ) {
			$d['location'] = $mm[0];
		}

		// FOB price in yen, e.g. "¥3,645,000 (FOB)" or "Car Price (FOB) ¥5,274,100".
		$d['price_fob_jpy'] = null;
		if ( preg_match( '/[¥￥]\s?([\d,]{4,})\s*\(?\s*FOB/u', $body_text, $mm ) || preg_match( '/FOB\)?[^¥￥\d]{0,30}[¥￥]\s?([\d,]{4,})/u', $body_text, $mm ) ) {
			$d['price_fob_jpy'] = self::to_int( $mm[1] );
		} elseif ( preg_match( '/[¥￥]\s?([\d,]{5,})/u', $body_text, $mm ) ) {
			$d['price_fob_jpy'] = self::to_int( $mm[1] );
		}
		// "ASK" or no price: leave null; the site then shows "Ask for price".

		if ( preg_match( '/Updat\w*\s*:?\s*(\d{4}\/\d{1,2}\/\d{1,2})/i', $body_text, $mm ) ) {
			$d['source_updated'] = $mm[1];
		}

		$d['features'] = self::features( $xp );
		$d['images']   = self::images( $html );

		return $d;
	}

	/** List items under headings or containers that look like feature / equipment sections. */
	private static function features( $xp ) {
		$out   = array();
		$nodes = $xp->query(
			'//*[contains(translate(@class,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"feature") or contains(translate(@class,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"equipment") or contains(translate(@class,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"option")]//li'
		);
		foreach ( $nodes as $li ) {
			$t = self::text( $li );
			if ( '' !== $t && mb_strlen( $t ) <= 60 ) {
				$out[ $t ] = true;
			}
		}
		if ( ! $out ) {
			foreach ( $xp->query( '//h2|//h3|//h4' ) as $h ) {
				if ( ! preg_match( '/feature|equipment|safety|interior|exterior/i', self::text( $h ) ) ) {
					continue;
				}
				$n = $h->nextSibling;
				for ( $i = 0; $n && $i < 6; $i++, $n = $n->nextSibling ) {
					if ( $n instanceof DOMElement ) {
						foreach ( ( new DOMXPath( $n->ownerDocument ) )->query( './/li', $n ) as $li ) {
							$t = self::text( $li );
							if ( '' !== $t && mb_strlen( $t ) <= 60 ) {
								$out[ $t ] = true;
							}
						}
					}
				}
			}
		}
		return array_slice( array_keys( $out ), 0, 120 );
	}

	/** Full-size listing photos on picture1.goo-net.com (the /J/ folder), in page order. */
	public static function images( $html ) {
		preg_match_all( '#(?:https?:)?//picture1\.goo-net\.com/[^"\'\s\)<>]+?\.(?:jpe?g|png|webp)#i', $html, $m );
		$all = array();
		foreach ( $m[0] as $u ) {
			$u         = 0 === strpos( $u, '//' ) ? 'https:' . $u : $u;
			$u         = preg_replace( '#^http://#i', 'https://', $u );
			$all[ $u ] = true;
		}
		$all  = array_keys( $all );
		$full = array_values( array_filter( $all, function ( $u ) {
			return false !== strpos( $u, '/J/' );
		} ) );
		if ( $full ) {
			return $full;
		}
		// Fallback: anything that is not a /P/ thumbnail.
		return array_values( array_filter( $all, function ( $u ) {
			return false === strpos( $u, '/P/' );
		} ) );
	}
}
