<?php
/**
 * The file that defines the core plugin class
 *
 * @link       http://zypento.com
 * @since      1.0.0
 *
 * @package    zypento-wishlist-for-woocommerce
 * @subpackage zypento-wishlist-for-woocommerce/includes
 */

namespace Zypento_Wishlist_Woo\Core;

use \Zypento_Wishlist_Woo\Misc\Utilities;

/**
 * The core plugin class.
 *
 * @since      1.0.0
 * @package    zypento-wishlist-for-woocommerce
 * @subpackage zypento-wishlist-for-woocommerce/includes
 * @author     Zypento <dev@zypento.com>
 */
class Wishlist {

	/**
	 * Database table name for wishlists.
	 *
	 * @var string
	 */
	private static $wishlists_table;

	/**
	 * Database table name for wishlist items.
	 *
	 * @var string
	 */
	private static $wishlist_items_table;

	/**
	 * Constructor for the Rest class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {

		global $wpdb;
		self::$wishlists_table      = $wpdb->prefix . 'zypento_wishlists';
		self::$wishlist_items_table = $wpdb->prefix . 'zypento_wishlist_items';

		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
		add_action( 'woocommerce_after_add_to_cart_button', array( $this, 'add_wishlist_icon' ) );
		add_action( 'init', array( $this, 'add_account_endpoints' ) );
		add_filter( 'woocommerce_account_menu_items', array( $this, 'add_account_menus' ) );
		add_action( 'woocommerce_account_wishlist_endpoint', array( $this, 'add_account_page_content' ) );

	}

	/**
	 * Create database tables for storing wishlists.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public static function create_db_tables() {

		global $wpdb;
		$wishlists_table_name      = self::$wishlists_table;
		$wishlist_items_table_name = self::$wishlist_items_table;
		$charset_collate           = $wpdb->get_charset_collate();

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		// Check if the buzzolt_reviews table already exists.
		$wishlists_table_exists = wp_cache_get( 'zypento_wishlists_table_exists' );

		if ( false === $wishlists_table_exists ) {
			$wishlists_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wishlists_table_name ) ) === $wishlists_table_name );
			wp_cache_set( 'zypento_wishlists_table_exists', $wishlists_table_exists );
		}

		if ( ! $wishlists_table_exists ) {

			$sql = "CREATE TABLE $wishlists_table_name (
                id INT AUTO_INCREMENT PRIMARY KEY,
                wishlist_key VARCHAR(8) NOT NULL,
                name VARCHAR(64) NOT NULL,
                user_id VARCHAR(19) NOT NULL,
                INDEX idx_user_id (user_id),
                INDEX idx_wishlist_key (wishlist_key),
                INDEX idx_user_wishlist (user_id, wishlist_key)
            ) $charset_collate;";

			dbDelta( $sql );
		}

		// Check if the buzzolt_reviews table already exists.
		$wishlist_items_table_exists = wp_cache_get( 'zypento_wishlist_items_table_exists' );

		if ( false === $wishlist_items_table_exists ) {
			$wishlist_items_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wishlist_items_table_name ) ) === $wishlist_items_table_name );
			wp_cache_set( 'zypento_wishlist_items_table_exists', $wishlist_items_table_exists );
		}

		if ( ! $wishlist_items_table_exists ) {

			$sql = "CREATE TABLE $wishlist_items_table_name (
                id INT AUTO_INCREMENT PRIMARY KEY,
                wishlist_item_key VARCHAR(16) NOT NULL,
                wishlist_key VARCHAR(8) NOT NULL,
                product_id BIGINT NOT NULL,
                INDEX idx_wishlist_key (wishlist_key),
                INDEX idx_wishlist_item_key (wishlist_item_key)
            ) $charset_collate;";

			dbDelta( $sql );
		}

	}

	/**
	 * Add custom endpoint for wishlist in My Account page.
	 *
	 * @since 1.0.0
	 */
	public function add_account_endpoints() {

		add_rewrite_endpoint( 'wishlist', EP_PAGES );

	}

	/**
	 * Add Wishlist menu item to WooCommerce account menu.
	 *
	 * @since 1.0.0
	 * @param array $items Existing account menu items.
	 * @return array Modified account menu items.
	 */
	public function add_account_menus( $items ) {

			$items['wishlist'] = __( 'Wishlist', 'zypento-wishlist-for-woocommerce' );
			return $items;

	}

	/**
	 * Display wishlist items on the WooCommerce account page.
	 *
	 * @since 1.0.0
	 */
	public function add_account_page_content() {

		global $wpdb;

		$wishlists_table_name      = self::$wishlists_table;
		$wishlist_items_table_name = self::$wishlist_items_table;

		$user_id = get_current_user_id();

		if ( 0 === $user_id ) {
			esc_html_e( 'Something went wrong.', 'zypento-wishlist-for-woocommerce' );
			return;

		}

		// Get all wishlist keys for the user.
		$wishlist_keys = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT wishlist_key FROM $wishlists_table_name WHERE user_id = %s",
				$user_id
			)
		);

		$wishlist_items = array();
		if ( ! empty( $wishlist_keys ) ) {
			// Prepare placeholders for the IN clause.
			$placeholders   = implode( ',', array_fill( 0, count( $wishlist_keys ), '%s' ) );
			$query          = "SELECT product_id, wishlist_item_key FROM $wishlist_items_table_name WHERE wishlist_key IN ($placeholders)";
			$wishlist_items = $wpdb->get_results( $wpdb->prepare( $query, ...$wishlist_keys ), ARRAY_A );
		}

		if ( ! is_array( $wishlist_items ) ) {
			esc_html_e( 'Something went wrong.', 'zypento-wishlist-for-woocommerce' );
			return;
		}

		?>

		<div class="zypento-wishlist-items-container">

		<?php

		foreach ( $wishlist_items as $wishlist_item ) {

			$wishlist_item_key = $wishlist_item['wishlist_item_key'];
			$product_id        = $wishlist_item['product_id'];
			$product_details   = $this->get_product_details( $product_id );

			if ( ! $product_details ) {
				continue;
			}

			?>
			<div data-key="<?php echo esc_attr( $wishlist_item_key ); ?>" class="zypento-wishlist-item">
				<div class="zypento-wishlist-item-image">
					<img src="<?php echo esc_url( $product_details['image'] ); ?>" />
				</div>
				<div class="zypento-wishlist-item-details">
					<h4><?php echo esc_html( $product_details['name'] ); ?></h4>
					<p class="zypento-wishlist-item-message"></p>
					<div class="zypento-wishlist-item-actions">
						<span class="zypento-wishlist-item-delete"></span>
						<span class="zypento-wishlist-item-spinner"></span>
					</div>
				</div>
			</div>
			<?php

		}

		?>

		</div>

		<?php

	}

	/**
	 * Output the wishlist icon on the product page.
	 *
	 * @since 1.0.0
	 */
	public function add_wishlist_icon() {
		?>
		<p class="zypento-wishlist-icon-container">
			<span class="zypento-wishlist-icon"></span>
			<span class="zypento-wishlist-spinner"></span>
			<span class="zypento-wishlist-message">
				<?php esc_html_e( 'Login to add item to wishlist', 'zypento-wishlist-for-woocommerce' ); ?>
			</span>
		<?php
	}

	/**
	 * Register REST Routes.
	 */
	public function register_routes() {

		global $zypento_wishlist_woo_objects;

		register_rest_route(
			ZYPENTO_WISHLIST_WOO_NAMESPACE,
			'/add-item',
			array(

				// Here we register the readable endpoint for collections.
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'process_add_item' ),
					'args'                => array(
						'product' => array(
							'description'       => esc_html__( 'Name.', 'zypento-wishlist-for-woocommerce' ),
							'type'              => 'string',
							'validate_callback' => array( $zypento_wishlist_woo_objects['rest'], 'validate_string' ),
							'sanitize_callback' => array( $zypento_wishlist_woo_objects['rest'], 'sanitize_string' ),
							'required'          => false,
							'default'           => '',
						),
						'nonce'   => array(
							'description'       => esc_html__( 'Nonce.', 'zypento-wishlist-for-woocommerce' ),
							'type'              => 'bool',
							'sanitize_callback' => function( $value ) {
								return (bool) $value;
							},
							'validate_callback' => function( $value ) {
								return wp_verify_nonce( $value, 'zypento-wishlist-for-woocommerce' );
							},
							'required'          => true,
							'default'           => false,
						),
					),
					'permission_callback' => '__return_true',
				),
				// Register our schema callback.
				'schema' => array( $zypento_wishlist_woo_objects['rest'], 'get_schema' ),

			)
		);

		register_rest_route(
			ZYPENTO_WISHLIST_WOO_NAMESPACE,
			'/remove-item',
			array(

				// Here we register the readable endpoint for collections.
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'process_remove_item' ),
					'args'                => array(
						'key'   => array(
							'description'       => esc_html__( 'Name.', 'zypento-wishlist-for-woocommerce' ),
							'type'              => 'string',
							'validate_callback' => array( $zypento_wishlist_woo_objects['rest'], 'validate_string' ),
							'sanitize_callback' => array( $zypento_wishlist_woo_objects['rest'], 'sanitize_string' ),
							'required'          => false,
							'default'           => '',
						),
						'nonce' => array(
							'description'       => esc_html__( 'Nonce.', 'zypento-wishlist-for-woocommerce' ),
							'type'              => 'bool',
							'sanitize_callback' => function( $value ) {
								return (bool) $value;
							},
							'validate_callback' => function( $value ) {
								return wp_verify_nonce( $value, 'zypento-wishlist-for-woocommerce' );
							},
							'required'          => true,
							'default'           => false,
						),
					),
					'permission_callback' => '__return_true',
				),
				// Register our schema callback.
				'schema' => array( $zypento_wishlist_woo_objects['rest'], 'get_schema' ),

			)
		);

	}

	/**
	 * Get product details.
	 *
	 * @param WP_REST_Request $request Current request.
	 */
	public function process_remove_item( $request ) {

		global $zypento_wishlist_woo_objects;

		$data = $zypento_wishlist_woo_objects['rest']->setup_response_data();

		$data = $this->remove_item( $data, $request );

		$response = $zypento_wishlist_woo_objects['rest']->prepare( $data, $request );

		// Return all of our post response data.
		return $response;

	}

	/**
	 * Process data.
	 *
	 * @param Array           $data Value.
	 * @param WP_REST_Request $request Current request.
	 */
	public function remove_item( $data, $request ) {

		global $wpdb, $zypento_wishlist_woo_objects;

		$nonce = '';
		if ( isset( $request['nonce'] ) ) {
			$nonce = $request['nonce'];
		}

		if ( ! $nonce ) {
			return $data;
		}

		$key = '';
		if ( isset( $request['key'] ) ) {
			$key = sanitize_text_field( $request['key'] );
		}

		if ( '' !== $key ) {
			return $data;
		}

		$user_id = get_current_user_id();

		if ( 0 === $user_id ) {
			return $data;
		}

		$wishlist_item_check = $this->check_wishlist_item_ownership( $key );

		if ( ! $wishlist_item_check ) {
			return $data;
		}

		$remove_item = $this->remove_wishlist_item( $key );

		if ( ! $remove_item ) {
			return $data;
		}

		$data['result']         = true;
		$data['data']['reason'] = '';

		return $data;

	}

	/**
	 * Remove a wishlist item by its key.
	 *
	 * @param string $key The wishlist item key.
	 * @return int|false Number of rows affected, or false on error.
	 */
	private function remove_wishlist_item( $key ) {

		global $wpdb;
		$wishlists_table_name      = self::$wishlists_table;
		$wishlist_items_table_name = self::$wishlist_items_table;

		$result = $wpdb->delete(
			$wishlist_items_table_name,
			array( 'wishlist_item_key' => $key ),
			array( '%s' )
		);
		return $result;
	}

	/**
	 * Get product details.
	 *
	 * @param WP_REST_Request $request Current request.
	 */
	public function process_add_item( $request ) {

		global $zypento_wishlist_woo_objects;

		$data = $zypento_wishlist_woo_objects['rest']->setup_response_data();

		$data = $this->add_item( $data, $request );

		$response = $zypento_wishlist_woo_objects['rest']->prepare( $data, $request );

		// Return all of our post response data.
		return $response;

	}

	/**
	 * Process data.
	 *
	 * @param Array           $data Value.
	 * @param WP_REST_Request $request Current request.
	 */
	public function add_item( $data, $request ) {

		global $wpdb, $zypento_wishlist_woo_objects;

		$nonce = '';
		if ( isset( $request['nonce'] ) ) {
			$nonce = $request['nonce'];
		}

		if ( ! $nonce ) {
			$data['data']['reason'] = 'UnAuthorized';
			return $data;
		}

		$product_id = '';
		if ( isset( $request['product'] ) ) {
			$product_id = sanitize_text_field( $request['product'] );
		}

		if ( '' === $product_id ) {
			$data['data']['reason'] = 'empty product id';
			return $data;
		}

		$user_id = get_current_user_id();

		if ( 0 === $user_id ) {
			$data['data']['reason'] = 'empty user id';
			return $data;

		}

		$wishlist_key = $this->get_wishlist_key( $user_id );

		if ( ! is_string( $wishlist_key ) || empty( $wishlist_key ) ) {
			$data['data']['reason'] = $wpdb->last_error;
			return $data;
		}

		$add_item = $this->add_wishlist_item( $product_id, $wishlist_key, $user_id );

		if ( ! $add_item ) {
			$data['data']['reason'] = $wpdb->last_error;
			return $data;
		}

		$data['result']         = true;
		$data['data']['reason'] = '';

		return $data;

	}

	/**
	 * Retrieve or create a wishlist key for the given user.
	 *
	 * @param int $user_id The user ID.
	 * @return string|false The wishlist key or false on failure.
	 */
	private function get_wishlist_key( $user_id ) {
		global $wpdb;
		$wishlists_table_name = self::$wishlists_table;

		$wishlist_key = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT wishlist_key FROM $wishlists_table_name WHERE user_id = %s LIMIT 1",
				$user_id
			)
		);

		if ( empty( $wishlist_key ) ) {
			// Generate a random 8-character alphanumeric string.
			$wishlist_key    = wp_generate_password( 8, false, false );
			$wishlist_insert = $wpdb->insert(
				$wishlists_table_name,
				array(
					'wishlist_key' => $wishlist_key,
					'name'         => 'Default',
					'user_id'      => $user_id,
				),
				array( '%s', '%s', '%s' )
			);
			if ( ! $wishlist_insert ) {
				return false;
			}
		}

		return $wishlist_key;
	}

	/**
	 * Add a product to the wishlist.
	 *
	 * @param int    $product_id   The product ID to add.
	 * @param string $wishlist_key The wishlist key.
	 * @return int|false Number of rows affected, or false on error.
	 */
	private function add_wishlist_item( $product_id, $wishlist_key ) {

		global $wpdb;
		$wishlist_items_table_name = self::$wishlist_items_table;

		$wishlist_item_key = wp_generate_password( 16, false, false );

		$result = $wpdb->insert(
			$wishlist_items_table_name,
			array(
				'wishlist_item_key' => $wishlist_item_key,
				'wishlist_key'      => $wishlist_key,
				'product_id'        => $product_id,
			),
			array( '%s', '%s', '%s' )
		);

		return $result;
	}

	/**
	 * Retrieve product details by product ID.
	 *
	 * @param int $product_id The product ID.
	 * @return array|false Array of product details (name, image) or false if not found.
	 */
	private function get_product_details( $product_id ) {
		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			return false;
		}
		$name      = $product->get_name();
		$image_id  = $product->get_image_id();
		$image_url = $image_id ? wp_get_attachment_url( $image_id ) : '';
		return array(
			'name'  => $name,
			'image' => $image_url,
		);
	}

	/**
	 * Check if the current user owns the wishlist item with the given key.
	 *
	 * @param string $key The wishlist item key.
	 * @return bool True if the user owns the item, false otherwise.
	 */
	private function check_wishlist_item_ownership( $key ) {

		global $wpdb;
		$wishlists_table_name      = self::$wishlists_table;
		$wishlist_items_table_name = self::$wishlist_items_table;
		$user_id                   = get_current_user_id();

		// Get wishlist_key from wishlist_items table using wishlist_item_key.
		$query        = $wpdb->prepare(
			"SELECT wishlist_key FROM $wishlist_items_table_name WHERE wishlist_item_key = %s LIMIT 1",
			$key
		);
		$wishlist_key = $wpdb->get_var( $query );

		if ( empty( $wishlist_key ) ) {
			return false;
		}

		// Get user_id for that wishlist_key from wishlists table.
		$owner_id = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT user_id FROM $wishlists_table_name WHERE wishlist_key = %s LIMIT 1",
				$wishlist_key
			)
		);

		// Check if current user is the owner.
		return ( $owner_id === $user_id );
	}

}
