<?php
/**
 * Buy Now button on Add to Cart + Options.
 *
 * @package Purplish
 */

namespace Purplish\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * A second button in the block's form that adds the product with the same
 * picks, quantity and matching extras, then goes to checkout. It is a
 * submit button of the same form, so the block's own checks run first.
 * When WooCommerce posts the form, the server empties the cart first if the
 * block asks for it and sends the shopper to checkout after the add. When
 * the block adds through its own store, the script does both.
 */
final class BuyNow {

	/**
	 * The class BlockEffects adds to the block when the switch is on.
	 */
	const CLASS_NAME = 'purplish-cart-buynow';

	/**
	 * The script that sends the shopper to checkout after the add.
	 */
	const HANDLE = 'purplish-buynow';

	/**
	 * The button's name, which a posted form sends with `keep` or `clear`.
	 */
	const FIELD = 'purplish_buy_now';

	/**
	 * Whether this request has emptied the cart, so a grouped product's
	 * second item doesn't take the first back out.
	 *
	 * @var bool
	 */
	private static $emptied = false;

	/**
	 * Adds the hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'woocommerce_add_to_cart_validation', array( $this, 'empty_first' ), PHP_INT_MAX );
		add_filter( 'woocommerce_add_to_cart_redirect', array( $this, 'to_checkout' ) );
	}

	/**
	 * The block's Buy Now settings, with defaults for what isn't saved.
	 *
	 * @param mixed $saved The block's `purplish` attribute.
	 * @return array{label: string, color: string, clear: bool}
	 */
	public static function settings( $saved ) {
		$saved = is_array( $saved ) ? $saved : array();
		$label = isset( $saved['buynowlabel'] ) && is_string( $saved['buynowlabel'] ) ? trim( $saved['buynowlabel'] ) : '';
		$color = isset( $saved['buynowcolor'] ) && is_string( $saved['buynowcolor'] ) ? sanitize_hex_color( $saved['buynowcolor'] ) : '';

		return array(
			'label' => '' === $label ? __( 'Buy now', 'purplish' ) : $label,
			'color' => (string) $color,
			'clear' => isset( $saved['buynowclear'] ) && true === $saved['buynowclear'],
		);
	}

	/**
	 * Puts the button in the block's form, after the add to cart button, and
	 * loads its script. An external product's button links to another store
	 * and never posts the form, so it gets none.
	 *
	 * @param string $html  The rendered block.
	 * @param mixed  $saved The block's `purplish` attribute.
	 * @return string
	 */
	public static function render( $html, $saved ) {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;
		if ( ! $product || $product->is_type( 'external' ) || false === stripos( $html, '</form>' ) || false !== strpos( $html, 'purplish-buynow' ) ) {
			return $html;
		}

		$settings = self::settings( $saved );
		$store    = false !== strpos( $html, 'data-wp-on--submit' );
		$classes  = array( 'wp-block-button__link', 'wp-element-button', 'single_add_to_cart_button', 'purplish-buynow' );
		$style    = '';
		if ( '' !== $settings['color'] ) {
			$classes[] = 'purplish-buynow-paint';
			$style     = '--purplish-buynow:' . $settings['color'] . ';--purplish-buynow-on:' . \Purplish\Color\Contrast::on( $settings['color'] ) . ';';
		}

		$button = sprintf(
			'<button type="submit" class="%1$s" name="%2$s" value="%3$s" data-checkout="%4$s" data-api="%5$s"%6$s%7$s>%8$s</button>',
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( self::FIELD ),
			esc_attr( $settings['clear'] ? 'clear' : 'keep' ),
			esc_url( wc_get_checkout_url() ),
			esc_url( rest_url( 'wc/store/v1/' ) ),
			'' === $style ? '' : ' style="' . esc_attr( $style ) . '"',
			// The block shows its own button once its script runs; this one follows.
			$store ? ' hidden' : '',
			esc_html( $settings['label'] )
		);

		// A posted simple product names itself on its add to cart button,
		// which doesn't post when this one is pressed.
		if ( ! $store && ! preg_match( '/<input[^>]+name=["\']add-to-cart["\']/i', $html ) ) {
			$button .= sprintf( '<input type="hidden" name="add-to-cart" value="%d" />', $product->get_id() );
		}

		$after = $store && false !== strpos( $html, 'wp-block-woocommerce-product-button' ) ? 'wp-block-woocommerce-product-button' : 'single_add_to_cart_button';
		$out   = Markup::append_after( $html, $after, $button );
		if ( $out === $html ) {
			return $html;
		}

		$asset = include PURPLISH_DIR . 'build/buynow.asset.php';
		wp_enqueue_script( self::HANDLE, PURPLISH_URL . 'build/buynow.js', $asset['dependencies'], $asset['version'], array( 'strategy' => 'defer' ) );
		return $out;
	}

	/**
	 * Which way a posted form's Buy Now asks for: `keep`, `clear`, or ''
	 * when the add came from somewhere else.
	 *
	 * @return string
	 */
	private static function posted() {
		// WooCommerce's own form add carries no nonce either; this changes the
		// shopper's own cart only.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$value = isset( $_REQUEST[ self::FIELD ] ) ? sanitize_key( wp_unslash( $_REQUEST[ self::FIELD ] ) ) : '';
		return in_array( $value, array( 'keep', 'clear' ), true ) ? $value : '';
	}

	/**
	 * Empties the cart before a posted Buy Now adds, when the block asks for
	 * it. It runs last, so only an add every other check passed empties it.
	 *
	 * @param bool $passed Whether the add may go ahead.
	 * @return bool Unchanged.
	 */
	public function empty_first( $passed ) {
		if ( $passed && ! self::$emptied && 'clear' === self::posted() && isset( WC()->cart ) ) {
			self::$emptied = true;
			WC()->cart->empty_cart();
		}
		return $passed;
	}

	/**
	 * Sends a posted Buy Now to checkout. WooCommerce asks only after the
	 * product went in with no errors.
	 *
	 * @param string|false $url Where WooCommerce goes after the add.
	 * @return string|false
	 */
	public function to_checkout( $url ) {
		return '' === self::posted() ? $url : wc_get_checkout_url();
	}
}
