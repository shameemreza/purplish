<?php
/**
 * Tests for the Buy Now button on Add to Cart + Options.
 *
 * @package Purplish
 */

namespace Purplish\Tests\Frontend;

use Purplish\Frontend\BlockEffects;
use Purplish\Frontend\BuyNow;
use WP_UnitTestCase;

/**
 * The switch is a class on the block. With it, the block's form gets a
 * second submit button after the add to cart button, and a posted form
 * empties the cart first when asked and goes to checkout after the add.
 */
class BuyNowTest extends WP_UnitTestCase {

	const STORE_BLOCK = '<form class="wp-block-woocommerce-add-to-cart-with-options" data-wp-on--submit="actions.addToCart"><div class="wp-block-group"><div class="quantity"></div><div class="wp-block-button wp-block-woocommerce-product-button"><button hidden type="submit" class="wp-block-button__link single_add_to_cart_button"><span>Add to cart</span></button></div></div></form>';

	const POSTED_BLOCK = '<form class="cart wp-block-woocommerce-add-to-cart-with-options"><div class="quantity"></div><button type="submit" name="add-to-cart" value="1" class="single_add_to_cart_button button">Add to cart</button></form>';

	/**
	 * Drops the script, the post, the request and the emptied flag between tests.
	 */
	public function tear_down() {
		wp_dequeue_script( BuyNow::HANDLE );
		wp_dequeue_style( BlockEffects::HANDLE );
		unset( $GLOBALS['post'], $_REQUEST[ BuyNow::FIELD ] );
		$emptied = new \ReflectionProperty( BuyNow::class, 'emptied' );
		// Private properties need this before PHP 8.1, and PHP 8.5 deprecates it.
		if ( PHP_VERSION_ID < 80100 ) {
			$emptied->setAccessible( true );
		}
		$emptied->setValue( null, false );
		parent::tear_down();
	}

	/**
	 * A saved simple product.
	 *
	 * @param string $name Name.
	 * @return \WC_Product_Simple
	 */
	private function product( $name ) {
		$product = new \WC_Product_Simple();
		$product->set_name( $name );
		$product->set_regular_price( '20' );
		$product->save();
		return $product;
	}

	/**
	 * Makes a product the current post.
	 *
	 * @param \WC_Product $product The product.
	 * @return void
	 */
	private function on( $product ) {
		$GLOBALS['post'] = get_post( $product->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	}

	/**
	 * Renders a block with the given Purplish options.
	 *
	 * @param string $html  The block's markup.
	 * @param array  $saved Purplish options.
	 * @return string
	 */
	private function render( $html, $saved ) {
		return ( new BlockEffects() )->add_classes(
			$html,
			array(
				'blockName' => 'woocommerce/add-to-cart-with-options',
				'attrs'     => array( 'purplish' => $saved ),
			)
		);
	}

	/**
	 * The switch is a class on the block.
	 */
	public function test_option() {
		$this->assertSame( array( 'purplish-cart', BuyNow::CLASS_NAME ), BlockEffects::classes_for( 'woocommerce/add-to-cart-with-options', array( 'buynow' => true ) ) );
		$this->assertSame( array(), BlockEffects::classes_for( 'woocommerce/add-to-cart-with-options', array( 'buynow' => 'yes' ) ) );
	}

	/**
	 * Defaults fill what isn't saved, and bad values fall back.
	 */
	public function test_settings() {
		$this->assertSame(
			array(
				'label' => 'Buy now',
				'color' => '',
				'clear' => false,
			),
			BuyNow::settings( array() )
		);
		$this->assertSame(
			array(
				'label' => 'Buy it now',
				'color' => '#1f0342',
				'clear' => true,
			),
			BuyNow::settings(
				array(
					'buynowlabel' => '  Buy it now ',
					'buynowcolor' => '#1f0342',
					'buynowclear' => true,
				)
			)
		);
		$this->assertSame( '', BuyNow::settings( array( 'buynowcolor' => 'red;x:y' ) )['color'] );
		$this->assertFalse( BuyNow::settings( array( 'buynowclear' => 'yes' ) )['clear'] );
	}

	/**
	 * In a block that adds through its store, the button follows the
	 * product button's wrapper, hidden until the script shows it, with its
	 * label, color, cart choice and checkout address, and loads the script.
	 */
	public function test_store_block() {
		$this->on( $this->product( 'Trousers' ) );
		$html = $this->render(
			self::STORE_BLOCK,
			array(
				'buynow'      => true,
				'buynowlabel' => 'Buy <b>it</b>',
				'buynowcolor' => '#1f0342',
				'buynowclear' => true,
			)
		);

		$this->assertStringContainsString( '</button></div><button type="submit" class="wp-block-button__link wp-element-button single_add_to_cart_button purplish-buynow purplish-buynow-paint" name="purplish_buy_now" value="clear"', $html );
		$this->assertStringContainsString( 'data-checkout="' . esc_url( wc_get_checkout_url() ) . '"', $html );
		$this->assertStringContainsString( 'style="--purplish-buynow:#1f0342;--purplish-buynow-on:#ffffff;" hidden>Buy &lt;b&gt;it&lt;/b&gt;</button></div></form>', $html );
		$this->assertStringNotContainsString( 'name="add-to-cart"', $html );
		$this->assertTrue( wp_script_is( BuyNow::HANDLE, 'enqueued' ) );
	}

	/**
	 * In a form WooCommerce posts, the button follows the add to cart
	 * button and shows at once. A simple product names itself only on its
	 * own button, so a hidden field names it for Buy Now.
	 */
	public function test_posted_block() {
		$product = $this->product( 'Trousers' );
		$this->on( $product );
		$html = $this->render( self::POSTED_BLOCK, array( 'buynow' => true ) );

		$this->assertStringContainsString( 'Add to cart</button><button type="submit" class="wp-block-button__link wp-element-button single_add_to_cart_button purplish-buynow" name="purplish_buy_now" value="keep"', $html );
		$this->assertStringContainsString( '>Buy now</button><input type="hidden" name="add-to-cart" value="' . $product->get_id() . '" /></form>', $html );
		$this->assertStringNotContainsString( ' hidden>', $html );
		$this->assertStringNotContainsString( 'style=', $html );
	}

	/**
	 * No button off the switch, off a product, on an external product, or
	 * twice.
	 */
	public function test_no_button() {
		$this->assertStringNotContainsString( 'purplish-buynow', $this->render( self::STORE_BLOCK, array( 'buynow' => true ) ) );

		$this->on( $this->product( 'Trousers' ) );
		$this->assertStringNotContainsString( 'purplish-buynow', $this->render( self::STORE_BLOCK, array( 'large' => true ) ) );
		$once = $this->render( self::STORE_BLOCK, array( 'buynow' => true ) );
		$this->assertSame( 1, substr_count( BuyNow::render( $once, array() ), 'name="purplish_buy_now"' ) );

		$external = new \WC_Product_External();
		$external->set_name( 'Elsewhere' );
		$external->save();
		$this->on( $external );
		$this->assertStringNotContainsString( 'purplish-buynow', $this->render( self::POSTED_BLOCK, array( 'buynow' => true ) ) );
	}

	/**
	 * A posted Buy Now goes to checkout; other adds keep WooCommerce's own
	 * address.
	 */
	public function test_posted_goes_to_checkout() {
		$buy = new BuyNow();
		$this->assertFalse( $buy->to_checkout( false ) );

		$_REQUEST[ BuyNow::FIELD ] = 'keep';
		$this->assertSame( wc_get_checkout_url(), $buy->to_checkout( false ) );
		$this->assertSame( wc_get_checkout_url(), apply_filters( 'woocommerce_add_to_cart_redirect', 'https://example.com/cart/', null ) ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce's own filter.

		$_REQUEST[ BuyNow::FIELD ] = 'other';
		$this->assertSame( 'https://example.com/cart/', $buy->to_checkout( 'https://example.com/cart/' ) );
	}

	/**
	 * A posted Buy Now set to clear empties the cart once, before the add,
	 * and only when the add passed every other check. Keep leaves it.
	 */
	public function test_posted_empties_first() {
		$old = $this->product( 'Old' );
		$new = $this->product( 'New' );
		WC()->initialize_cart();
		WC()->cart->empty_cart();
		WC()->cart->add_to_cart( $old->get_id(), 1 );
		$buy = new BuyNow();

		$_REQUEST[ BuyNow::FIELD ] = 'keep';
		$this->assertTrue( $buy->empty_first( true ) );
		$this->assertCount( 1, WC()->cart->get_cart() );

		$_REQUEST[ BuyNow::FIELD ] = 'clear';
		$this->assertFalse( $buy->empty_first( false ) );
		$this->assertCount( 1, WC()->cart->get_cart(), 'A failed add keeps the cart.' );

		$this->assertTrue( apply_filters( 'woocommerce_add_to_cart_validation', true, $new->get_id(), 1 ) ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce's own filter.
		$this->assertCount( 0, WC()->cart->get_cart() );

		WC()->cart->add_to_cart( $new->get_id(), 1 );
		$buy->empty_first( true );
		$this->assertCount( 1, WC()->cart->get_cart(), 'It empties once per request.' );
		WC()->cart->empty_cart();
	}
}
