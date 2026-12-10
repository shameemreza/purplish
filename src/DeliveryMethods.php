<?php
/**
 * The shipping methods a product can go out with, for the Delivery Line's
 * Methods look.
 *
 * @package Purplish
 */

namespace Purplish;

defined( 'ABSPATH' ) || exit;

/**
 * Lists the methods in the shipping zone for the shopper's country, or the
 * store's own until the shopper gives one, each with its price for one of
 * the product and the estimate set in the Delivery dates settings. Each
 * method works out its own rate for a one-item package, and the rates pass
 * through `woocommerce_package_rates`, so methods that can't take the
 * product's shipping class drop out the way they do at checkout.
 *
 * @since 1.4.3
 */
final class DeliveryMethods {

	/**
	 * Where the list is for: the shopper's shipping address once they have
	 * one, else the store's own address.
	 *
	 * @return array{country: string, state: string, postcode: string}
	 */
	public static function destination() {
		$customer = function_exists( 'WC' ) ? WC()->customer : null;
		if ( $customer instanceof \WC_Customer && '' !== (string) $customer->get_shipping_country() ) {
			return array(
				'country'  => (string) $customer->get_shipping_country(),
				'state'    => (string) $customer->get_shipping_state(),
				'postcode' => (string) $customer->get_shipping_postcode(),
			);
		}
		return array(
			'country'  => WC()->countries->get_base_country(),
			'state'    => WC()->countries->get_base_state(),
			'postcode' => WC()->countries->get_base_postcode(),
		);
	}

	/**
	 * A shipping package holding one of the product, or nothing for the
	 * store-wide line.
	 *
	 * @param \WC_Product|null $product     The product.
	 * @param array            $destination Where it ships.
	 * @return array
	 */
	public static function package( $product, $destination ) {
		$contents = array();
		$cost     = 0.0;
		if ( $product instanceof \WC_Product ) {
			$cost     = (float) wc_get_price_excluding_tax( $product );
			$contents = array(
				'purplish' => array(
					'key'               => 'purplish',
					'product_id'        => $product->get_parent_id() ? $product->get_parent_id() : $product->get_id(),
					'variation_id'      => $product->get_parent_id() ? $product->get_id() : 0,
					'variation'         => array(),
					'quantity'          => 1,
					'data'              => $product,
					'line_total'        => $cost,
					'line_tax'          => 0,
					'line_subtotal'     => $cost,
					'line_subtotal_tax' => 0,
				),
			);
		}
		return array(
			'contents'        => $contents,
			'contents_cost'   => $cost,
			'applied_coupons' => array(),
			'user'            => array( 'ID' => get_current_user_id() ),
			'destination'     => array_merge(
				array(
					'country'   => '',
					'state'     => '',
					'postcode'  => '',
					'city'      => '',
					'address'   => '',
					'address_1' => '',
					'address_2' => '',
				),
				$destination
			),
			'cart_subtotal'   => $cost,
		);
	}

	/**
	 * A money amount as plain text, like $25.00.
	 *
	 * @param float $amount The amount.
	 * @return string
	 */
	public static function money( $amount ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES, 'UTF-8' );
	}

	/**
	 * The minimum a Free shipping method needs, or null when it needs a
	 * coupon, so it can't be promised on a product page. 0 is free outright.
	 *
	 * @param \WC_Shipping_Method $method A Free shipping method.
	 * @return float|null
	 */
	public static function free_minimum( $method ) {
		$requires = (string) $method->get_option( 'requires' );
		$min      = (float) wc_format_decimal( $method->get_option( 'min_amount' ) );
		if ( '' === $requires ) {
			return 0.0;
		}
		if ( in_array( $requires, array( 'min_amount', 'either' ), true ) ) {
			return max( 0.0, $min );
		}
		return null;
	}

	/**
	 * The rows: one per method that can take the product, in the zone's
	 * order, each with its name, its price and its estimate.
	 *
	 * @param \WC_Product|null $product     The product, or null for the store-wide line.
	 * @param array|null       $destination Where it ships; null for destination().
	 * @return array<int, array{id: int, name: string, price: string, free: bool, estimate: string}>
	 */
	public static function rows( $product, $destination = null ) {
		if ( ! function_exists( 'WC' ) || ! wc_shipping_enabled() ) {
			return array();
		}

		$destination = null === $destination ? self::destination() : $destination;
		$package     = self::package( $product, $destination );
		$zone        = \WC_Shipping_Zones::get_zone_matching_package( $package );
		$minimums    = array();
		$rates       = array();

		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' === $method->id ) {
				$min = self::free_minimum( $method );
				if ( null === $min ) {
					continue;
				}
				$rate                        = new \WC_Shipping_Rate( $method->get_rate_id(), $method->get_title(), 0, array(), $method->id, $method->get_instance_id() );
				$rates[ $rate->get_id() ]    = $rate;
				$minimums[ $rate->get_id() ] = $min;
				continue;
			}
			foreach ( (array) $method->get_rates_for_package( $package ) as $id => $rate ) {
				$rates[ $id ] = $rate;
			}
		}

		/** This filter is documented in woocommerce/includes/class-wc-shipping.php. Plugins that keep a method from some shipping classes do it here. */
		$rates = apply_filters( 'woocommerce_package_rates', $rates, $package ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce's own rates filter, as at checkout.

		$taxed    = 'incl' === get_option( 'woocommerce_tax_display_cart' );
		$settings = Delivery::settings();
		$cheapest = array();
		foreach ( (array) $rates as $id => $rate ) {
			if ( ! $rate instanceof \WC_Shipping_Rate ) {
				continue;
			}
			$cost     = (float) $rate->get_cost() + ( $taxed ? array_sum( (array) $rate->get_taxes() ) : 0 );
			$instance = (int) $rate->get_instance_id();
			$key      = $instance ? 'i' . $instance : 'r' . $id;
			if ( isset( $cheapest[ $key ] ) && $cheapest[ $key ]['cost'] <= $cost ) {
				continue;
			}
			$cheapest[ $key ] = array(
				'rate' => $rate,
				'cost' => $cost,
				'min'  => isset( $minimums[ $id ] ) ? $minimums[ $id ] : 0.0,
			);
		}

		$rows = array();
		foreach ( $cheapest as $item ) {
			$rate     = $item['rate'];
			$instance = (int) $rate->get_instance_id();
			$free     = $item['cost'] <= 0;
			if ( $item['min'] > 0 ) {
				/* translators: %s: the order amount free shipping starts at, like $100.00. */
				$price = sprintf( __( 'Free over %s', 'purplish' ), self::money( $item['min'] ) );
			} else {
				$price = $free ? __( 'Free', 'purplish' ) : self::money( $item['cost'] );
			}
			$rows[] = array(
				'id'       => $instance,
				'name'     => wp_strip_all_tags( (string) $rate->get_label() ),
				'price'    => $price,
				'free'     => $free,
				'estimate' => $instance && isset( $settings['estimates'][ $instance ] ) ? $settings['estimates'][ $instance ] : '',
			);
		}

		/**
		 * Filters the Delivery Line's shipping methods for a product.
		 * Remove a row to hide a method, or change its words.
		 *
		 * @since 1.4.3
		 *
		 * @param array            $rows        Rows with id, name, price, free and estimate.
		 * @param \WC_Product|null $product     The product, or null.
		 * @param array            $destination Where the list is for.
		 */
		$rows = apply_filters( 'purplish_delivery_methods', $rows, $product, $destination );
		return is_array( $rows ) ? array_values( $rows ) : array();
	}

	/**
	 * Every shipping method in every zone, for the estimates settings.
	 *
	 * @return array<int, string> Method instance IDs and their names, as "Zone: Method".
	 */
	public static function all() {
		if ( ! class_exists( '\WC_Shipping_Zones' ) ) {
			return array();
		}
		$zones   = \WC_Shipping_Zones::get_zones();
		$zones[] = array(
			'zone_name'        => __( 'Other locations', 'purplish' ),
			'shipping_methods' => ( new \WC_Shipping_Zone( 0 ) )->get_shipping_methods(),
		);
		$methods = array();
		foreach ( $zones as $zone ) {
			foreach ( (array) $zone['shipping_methods'] as $method ) {
				/* translators: 1: shipping zone name, like USA. 2: shipping method name, like Flat rate. */
				$methods[ (int) $method->get_instance_id() ] = sprintf( _x( '%1$s: %2$s', 'zone and shipping method', 'purplish' ), $zone['zone_name'], wp_strip_all_tags( (string) $method->get_title() ) );
			}
		}
		return $methods;
	}
}
