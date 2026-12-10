<?php
/**
 * Wires Purplish into WordPress and WooCommerce.
 *
 * @package Purplish
 */

namespace Purplish;

use Automattic\WooCommerce\Utilities\FeaturesUtil;

defined( 'ABSPATH' ) || exit;

/**
 * Registers every hook the plugin uses.
 */
final class Plugin {

	/**
	 * The one instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Whether register() already ran.
	 *
	 * @var bool
	 */
	private $registered = false;

	/**
	 * The one instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Adds the hooks. Safe to call more than once.
	 *
	 * @return void
	 */
	public function register() {
		if ( $this->registered ) {
			return;
		}
		$this->registered = true;

		add_action( 'before_woocommerce_init', array( $this, 'declare_compatibility' ) );
		add_action( 'woocommerce_loaded', array( $this, 'boot' ) );
	}

	/**
	 * Declares support for WooCommerce order storage (HPOS) and the cart and
	 * checkout blocks. The one order data Purplish writes is the trade-in
	 * device and estimate, saved as order item meta through the order item
	 * object, which works with either order storage. The cart and checkout
	 * blocks show those lines from the cart item data, so both are safe.
	 *
	 * @return void
	 */
	public function declare_compatibility() {
		if ( ! class_exists( FeaturesUtil::class ) ) {
			return;
		}
		FeaturesUtil::declare_compatibility( 'custom_order_tables', PURPLISH_FILE, true );
		FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', PURPLISH_FILE, true );
	}

	/**
	 * Starts the parts that need WooCommerce. Runs only when WooCommerce
	 * loaded, so nothing here has to check for it again.
	 *
	 * @return void
	 */
	public function boot() {
		( new Jobs\DetectColors() )->register();
		( new Color\ThemeColors() )->register();
		( new Color\PurpleLook() )->register();
		( new Color\BlockStyles() )->register();
		( new Frontend\PageData() )->register();
		( new Frontend\BlockOptions() )->register();
		( new Frontend\BlockEffects() )->register();
		( new Frontend\Extras() )->register();
		( new Frontend\BuyNow() )->register();
		( new Frontend\SecondPhoto() )->register();
		( new Frontend\LoadMore() )->register();
		( new Frontend\ResultsMotion() )->register();
		( new Frontend\CurrentTerm() )->register();
		( new Frontend\ResultsCount() )->register();
		( new Frontend\CatalogSorting() )->register();
		( new Frontend\TermPhoto() )->register();
		( new Frontend\FreeDelivery() )->register();
		( new Frontend\SizeGuide() )->register();
		( new Frontend\PhotoSwatches() )->register();
		( new Frontend\StockDot() )->register();
		( new Frontend\InstalmentLine() )->register();
		( new Frontend\TradeInField() )->register();
		( new Frontend\TradeInCart() )->register();
		( new Frontend\PhotoGrid() )->register();
		( new Frontend\FullScreenPhotos() )->register();
		( new Frontend\NeutralPanels() )->register();
		( new Frontend\PurpleParts() )->register();
		( new Frontend\AccountStyle() )->register();
		( new Frontend\AccountForms() )->register();
		( new Frontend\InstantSearch() )->register();
		( new ProductSearch() )->register();
		( new Admin\Settings() )->register();
		( new Blocks\Registry() )->register();
		( new Patterns() )->register();
		SizeCharts::hooks();
		( new Abilities() )->register();

		if ( is_admin() ) {
			( new Admin\VariationField() )->register();
			( new Admin\SizeChartFields() )->register();
			( new Admin\DeliverySettings() )->register();
			( new Admin\InstalmentSettings() )->register();
			( new Admin\TradeInSettings() )->register();
			( new Admin\TradeInOverride() )->register();
			( new Admin\SpecGroupSettings() )->register();
		}

		/**
		 * Fires once Purplish has added its hooks, so add-on code can hook
		 * in after it. Only runs when WooCommerce is active.
		 *
		 * @since 1.1.0
		 */
		do_action( 'purplish_loaded' );
	}
}
