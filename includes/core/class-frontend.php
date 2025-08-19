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
class Frontend {

	/**
	 * Constructor for the Frontend class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Register the JavaScript/CSS for the frontend.
	 *
	 * @since    1.0.0
	 * @param    string $hook current page.
	 */
	public function enqueue_assets( $hook ) {

		$public_variables['userLoggedIn'] = false;
		$public_variables['nonce']        = '';
		$public_variables['wpRestNonce']  = '';
		$public_variables['api']          = array();

		$public_variables['api']['add']    = get_rest_url( null, ZYPENTO_WISHLIST_WOO_NAMESPACE . '/add-item' );
		$public_variables['api']['remove'] = get_rest_url( null, ZYPENTO_WISHLIST_WOO_NAMESPACE . '/remove-item' );

		$public_variables['labels']          = array();
		$public_variables['labels']['prev']  = esc_html__( 'Prev', 'zypento-wishlist-for-woocommerce' );
		$public_variables['labels']['next']  = esc_html__( 'Next', 'zypento-wishlist-for-woocommerce' );
		$public_variables['labels']['wait']  = esc_html__( 'Please wait...', 'zypento-wishlist-for-woocommerce' );
		$public_variables['labels']['error'] = esc_html__( 'Something went wrong, Please try again...', 'zypento-wishlist-for-woocommerce' );
		$public_variables['labels']['added'] = esc_html__( 'Thank you, Added to cart', 'zypento-wishlist-for-woocommerce' );
		$public_variables['labels']['login'] = esc_html__( 'Login or Signup.', 'zypento-wishlist-for-woocommerce' );
		$public_variables['labels']['added'] = esc_html__( 'Added to your wishlist.', 'zypento-wishlist-for-woocommerce' );

		if ( is_user_logged_in() && current_user_can( 'administrator' ) ) {

			$public_variables['userLoggedIn'] = true;

		}

		$public_variables['product'] = '';

		if ( function_exists( 'is_product' ) && is_product() ) {
			global $post;
			if ( isset( $post->ID ) ) {
				$public_variables['product'] = $post->ID;
			}
		}

		$public_variables['nonce']       = esc_html( wp_create_nonce( 'zypento-wishlist-for-woocommerce' ) );
		$public_variables['wpRestNonce'] = esc_html( wp_create_nonce( 'wp_rest' ) );

		$public_variables['features']            = array();
		$public_variables['labels']['blockLink'] = esc_html__( 'Wishlist', 'zypento-wishlist-for-woocommerce' );

		$variables = apply_filters( 'zypento_woo_wishlist_variables', $public_variables );

		wp_enqueue_style( ZYPENTO_WISHLIST_WOO_NAME, ZYPENTO_WISHLIST_WOO_PLUGIN_URL . '/assets/css/public.css', array(), ZYPENTO_WISHLIST_WOO_VERSION, 'all' );
		wp_register_script( ZYPENTO_WISHLIST_WOO_NAME, ZYPENTO_WISHLIST_WOO_PLUGIN_URL . '/assets/js/public.js', array( 'jquery' ), ZYPENTO_WISHLIST_WOO_VERSION, true );
		wp_localize_script( ZYPENTO_WISHLIST_WOO_NAME, 'zypentoWooWishlist', $variables );
		wp_enqueue_script( ZYPENTO_WISHLIST_WOO_NAME );

	}


}
