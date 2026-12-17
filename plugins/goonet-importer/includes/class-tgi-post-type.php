<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "vehicle" post type, taxonomies, and the ACF field group (or plain meta when ACF is absent).
 */
class TGI_Post_Type {

	const PT = 'vehicle';

	/** Meta key => [label, ACF type]. Every value is also saved as plain post meta. */
	public static function fields() {
		return array(
			'source_stock_id'   => array( 'Stock number (Goo-net)', 'text' ),
			'source_listing_id' => array( 'Goo-net listing ID', 'text' ),
			'source_url'        => array( 'Source URL', 'url' ),
			'grade'             => array( 'Grade', 'text' ),
			'year'              => array( 'Year', 'number' ),
			'reg_month'         => array( 'Registration month', 'number' ),
			'mileage_km'        => array( 'Mileage (km)', 'number' ),
			'engine_cc'         => array( 'Engine (cc)', 'number' ),
			'drive'             => array( 'Drive', 'text' ),
			'doors'             => array( 'Doors', 'number' ),
			'colour'            => array( 'Colour', 'text' ),
			'chassis'           => array( 'Chassis no. (partial)', 'text' ),
			'model_code'        => array( 'Model code', 'text' ),
			'repair_history'    => array( 'Repair history', 'text' ),
			'location'          => array( 'Location', 'text' ),
			'price_fob_jpy'     => array( 'FOB price (JPY, from Goo-net)', 'number' ),
			'price_usd'         => array( 'Price (USD, shown on site)', 'number' ),
			'features'          => array( 'Features (one per line)', 'textarea' ),
			'gallery'           => array( 'Gallery', 'gallery' ),
			'source_updated'    => array( 'Updated on Goo-net', 'text' ),
			'last_seen'         => array( 'Last seen by importer', 'text' ),
			'last_fetched'      => array( 'Detail page last read', 'text' ),
			'lock_fields'       => array( 'Lock: importer must not overwrite this car', 'true_false' ),
		);
	}

	public static function taxonomies() {
		return array(
			'vehicle_make'         => array( 'Make / Model', 'Makes', true ),
			'vehicle_body'         => array( 'Body type', 'Body types', false ),
			'vehicle_fuel'         => array( 'Fuel', 'Fuels', false ),
			'vehicle_transmission' => array( 'Transmission', 'Transmissions', false ),
			'vehicle_steering'     => array( 'Steering', 'Steering', false ),
		);
	}

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'acf/init', array( __CLASS__, 'register_acf' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_import_acf_group' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'maybe_meta_box' ) );
		add_filter( 'manage_' . self::PT . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::PT . '_posts_custom_column', array( __CLASS__, 'column_value' ), 10, 2 );
		add_action( 'deleted_post', array( __CLASS__, 'forget_listing' ) );
	}

	/** Address of the stock list (default /cars/). Settings > Stock list address. */
	public static function archive_slug() {
		$s = sanitize_title( (string) TGI_Settings::get( 'stock_slug' ) );
		return $s ? $s : 'cars';
	}

	public static function register() {
		register_post_type(
			self::PT,
			array(
				'labels'       => array(
					'name'          => 'Vehicles',
					'singular_name' => 'Vehicle',
					'add_new_item'  => 'Add vehicle',
					'edit_item'     => 'Edit vehicle',
					'all_items'     => 'All vehicles',
				),
				'public'       => true,
				'has_archive'  => self::archive_slug(),
				'rewrite'      => array( 'slug' => 'vehicle', 'with_front' => false ),
				'menu_icon'    => 'dashicons-car',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
				'show_in_rest' => true,
			)
		);

		foreach ( self::taxonomies() as $tax => $l ) {
			register_taxonomy(
				$tax,
				self::PT,
				array(
					'labels'            => array( 'name' => $l[1], 'singular_name' => $l[0] ),
					'hierarchical'      => $l[2],
					'public'            => true,
					'show_admin_column' => true,
					'show_in_rest'      => true,
					'rewrite'           => array( 'slug' => str_replace( 'vehicle_', 'stock-', $tax ) ),
				)
			);
		}

		foreach ( self::fields() as $key => $f ) {
			if ( 'gallery' === $f[1] ) {
				continue;
			}
			register_post_meta( self::PT, $key, array( 'single' => true, 'show_in_rest' => true ) );
		}
	}

	/** The ACF field group definition. */
	public static function acf_group() {
		$fields = array();
		foreach ( self::fields() as $key => $f ) {
			$type = $f[1];
			// The ACF gallery field is Pro-only. Without Pro, photos are still imported and shown on the site.
			if ( 'gallery' === $type && ! class_exists( 'acf_pro' ) && ! defined( 'ACF_PRO' ) ) {
				continue;
			}
			$field = array(
				'key'   => 'field_tgi_' . $key,
				'label' => $f[0],
				'name'  => $key,
				'type'  => $type,
			);
			if ( 'gallery' === $type ) {
				$field['return_format'] = 'id';
			}
			if ( in_array( $key, array( 'source_listing_id', 'last_seen', 'last_fetched' ), true ) ) {
				$field['readonly'] = 1;
			}
			$fields[] = $field;
		}
		return array(
			'key'      => 'group_tgi_vehicle',
			'title'    => 'Vehicle details',
			'fields'   => $fields,
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => self::PT ) ) ),
			'position' => 'acf_after_title',
			'active'   => true,
		);
	}

	/** Is the field group saved in the database (so it shows in ACF > Field Groups)? */
	private static function acf_group_in_db() {
		$ids = get_posts(
			array(
				'post_type'      => 'acf-field-group',
				'name'           => 'group_tgi_vehicle',
				'post_status'    => array( 'publish', 'acf-disabled' ),
				'fields'         => 'ids',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		return ! empty( $ids );
	}

	/**
	 * Until the group is in the database, register it in code so the fields always work.
	 * Once imported, ACF owns it and it is editable in ACF > Field Groups.
	 */
	public static function register_acf() {
		if ( ! function_exists( 'acf_add_local_field_group' ) || self::acf_group_in_db() ) {
			return;
		}
		acf_add_local_field_group( self::acf_group() );
	}

	/** Runs in wp-admin: copy the field group into ACF's database once, so it appears in ACF > Field Groups. */
	public static function maybe_import_acf_group() {
		if ( ! function_exists( 'acf_import_field_group' ) || ! current_user_can( 'manage_options' ) || self::acf_group_in_db() ) {
			return;
		}
		if ( function_exists( 'acf_remove_local_field_group' ) ) {
			acf_remove_local_field_group( 'group_tgi_vehicle' );
		}
		try {
			acf_import_field_group( self::acf_group() );
		} catch ( Throwable $e ) {
			// Leave the code-registered group in place; the fields still work.
			return;
		}
	}

	/** Read-only summary box when ACF is not installed. */
	public static function maybe_meta_box() {
		if ( function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}
		add_meta_box(
			'tgi_details',
			'Vehicle details (install the free Advanced Custom Fields plugin to edit these)',
			function ( $post ) {
				echo '<table class="widefat striped">';
				foreach ( self::fields() as $key => $f ) {
					$v = get_post_meta( $post->ID, $key, true );
					if ( is_array( $v ) ) {
						$v = count( $v ) . ' images';
					}
					echo '<tr><th style="width:240px">' . esc_html( $f[0] ) . '</th><td>' . nl2br( esc_html( (string) $v ) ) . '</td></tr>';
				}
				echo '</table>';
			},
			self::PT,
			'normal',
			'high'
		);
	}

	public static function columns( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['tgi_price'] = 'Price (USD)';
				$new['tgi_stock'] = 'Stock no.';
				$new['tgi_seen']  = 'Last seen';
			}
		}
		return $new;
	}

	public static function column_value( $col, $post_id ) {
		if ( 'tgi_price' === $col ) {
			$p = get_post_meta( $post_id, 'price_usd', true );
			echo $p ? '$' . esc_html( number_format_i18n( (float) $p ) ) : '&mdash;';
		} elseif ( 'tgi_stock' === $col ) {
			echo esc_html( get_post_meta( $post_id, 'source_stock_id', true ) );
		} elseif ( 'tgi_seen' === $col ) {
			echo esc_html( get_post_meta( $post_id, 'last_seen', true ) );
		}
	}

	/**
	 * Find an imported vehicle by Goo-net listing id. Uses the indexed tgi_listings table (0.10.0), which stays
	 * fast with millions of cars; searching post meta gets slower with every car added.
	 */
	public static function find_by_listing( $listing_id ) {
		global $wpdb;
		$listing_id = (string) $listing_id;
		if ( get_option( 'tgi_listings_ready' ) ) {
			$id = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT post_id FROM ' . TGI_Queue::listings_table() . ' WHERE listing_id = %s', $listing_id ) );
			if ( $id && get_post_type( $id ) === self::PT ) {
				return $id;
			}
			if ( $id ) {
				self::forget_listing( $id );
			}
			return 0;
		}
		$q = get_posts(
			array(
				'post_type'      => self::PT,
				'post_status'    => 'any',
				'meta_key'       => 'source_listing_id',
				'meta_value'     => $listing_id,
				'fields'         => 'ids',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		return $q ? (int) $q[0] : 0;
	}

	public static function remember_listing( $listing_id, $post_id ) {
		global $wpdb;
		if ( '' === (string) $listing_id || ! $post_id ) {
			return;
		}
		$wpdb->query( $wpdb->prepare( 'REPLACE INTO ' . TGI_Queue::listings_table() . ' (listing_id, post_id) VALUES (%s, %d)', (string) $listing_id, (int) $post_id ) );
	}

	public static function forget_listing( $post_id ) {
		global $wpdb;
		$wpdb->delete( TGI_Queue::listings_table(), array( 'post_id' => (int) $post_id ), array( '%d' ) );
	}

	/** Copy every imported car's listing id into the lookup table (once, after updating). */
	public static function backfill_listings() {
		global $wpdb;
		$n = $wpdb->query(
			$wpdb->prepare(
				'INSERT IGNORE INTO ' . TGI_Queue::listings_table() . " (listing_id, post_id)
				 SELECT pm.meta_value, pm.post_id FROM {$wpdb->postmeta} pm
				 JOIN {$wpdb->posts} p ON p.ID = pm.post_id
				 WHERE pm.meta_key = 'source_listing_id' AND pm.meta_value <> '' AND p.post_type = %s",
				self::PT
			)
		);
		if ( false !== $n && ! $wpdb->last_error ) {
			update_option( 'tgi_listings_ready', 1, false );
			TGI_Queue::log( 'Speed-up: listing lookup table filled for ' . (int) $n . ' cars.' );
		}
	}
}
