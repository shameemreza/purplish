<?php
/**
 * Tests for the Delivery Line's shipping methods list.
 *
 * @package Purplish
 */

namespace Purplish\Tests;

use Purplish\Delivery;
use Purplish\DeliveryMethods;
use WC_Product_Simple;
use WP_UnitTestCase;

/**
 * Each method in the zone gets its price for one of the product and its
 * estimate; Free shipping says its minimum or drops out when it needs a
 * coupon; methods a filter takes away for a shipping class are left out.
 */
class DeliveryMethodsTest extends WP_UnitTestCase {

	const WHERE = array(
		'country'  => 'US',
		'state'    => 'CA',
		'postcode' => '',
	);

	/**
	 * Takes the zone's methods, the estimates and the filters away.
	 */
	public function tear_down() {
		$zone = new \WC_Shipping_Zone( 0 );
		foreach ( $zone->get_shipping_methods() as $method ) {
			$zone->delete_shipping_method( $method->instance_id );
		}
		\WC_Cache_Helper::get_transient_version( 'shipping', true );
		delete_option( Delivery::OPTION );
		delete_option( 'woocommerce_ship_to_countries' );
		remove_all_filters( 'woocommerce_package_rates' );
		remove_all_filters( 'purplish_delivery_methods' );
		parent::tear_down();
	}

	/**
	 * Adds a method to the zone every address falls into.
	 *
	 * @param string $type     Method ID.
	 * @param array  $settings Its settings.
	 * @return int Instance ID.
	 */
	private function method( $type, $settings ) {
		$id = ( new \WC_Shipping_Zone( 0 ) )->add_shipping_method( $type );
		update_option( 'woocommerce_' . $type . '_' . $id . '_settings', $settings );
		\WC_Cache_Helper::get_transient_version( 'shipping', true );
		return $id;
	}

	/**
	 * A saved product priced 40, in a shipping class when one is given.
	 *
	 * @param int $shipping_class Shipping class term ID.
	 * @return WC_Product_Simple
	 */
	private function product( $shipping_class = 0 ) {
		$product = new WC_Product_Simple();
		$product->set_regular_price( '40' );
		$product->set_shipping_class_id( $shipping_class );
		$product->save();
		return $product;
	}

	/**
	 * Flat rates show their price for the product, Free shipping its minimum,
	 * each with its estimate, in the zone's order.
	 */
	public function test_rows_with_prices_minimums_and_estimates() {
		$standard = $this->method(
			'flat_rate',
			array(
				'title' => 'Standard',
				'cost'  => '0',
			)
		);
		$express  = $this->method(
			'flat_rate',
			array(
				'title' => 'Express',
				'cost'  => '25',
			)
		);
		$this->method(
			'free_shipping',
			array(
				'title'      => 'Free shipping',
				'requires'   => 'min_amount',
				'min_amount' => '100',
			)
		);
		update_option(
			Delivery::OPTION,
			array(
				'estimate_' . $standard => '2 to 6 days',
				'estimate_' . $express  => 'Next day',
			)
		);

		$rows = DeliveryMethods::rows( $this->product(), self::WHERE );
		$this->assertSame( array( 'Standard', 'Express', 'Free shipping' ), wp_list_pluck( $rows, 'name' ) );
		$this->assertSame( array( 'Free', DeliveryMethods::money( 25 ), 'Free over ' . DeliveryMethods::money( 100 ) ), wp_list_pluck( $rows, 'price' ) );
		$this->assertSame( array( '2 to 6 days', 'Next day', '' ), wp_list_pluck( $rows, 'estimate' ) );
		$this->assertSame( array( true, false, true ), wp_list_pluck( $rows, 'free' ) );
	}

	/**
	 * Free shipping with no requirement is free; one that needs a coupon
	 * can't be promised on a product page, so it's left out.
	 */
	public function test_free_shipping_without_a_minimum_or_with_a_coupon() {
		$this->method(
			'free_shipping',
			array(
				'title'    => 'Free shipping',
				'requires' => '',
			)
		);
		$this->method(
			'free_shipping',
			array(
				'title'    => 'Coupon shipping',
				'requires' => 'coupon',
			)
		);

		$rows = DeliveryMethods::rows( $this->product(), self::WHERE );
		$this->assertSame( array( 'Free shipping' ), wp_list_pluck( $rows, 'name' ) );
		$this->assertSame( 'Free', $rows[0]['price'] );
	}

	/**
	 * A flat rate's shipping class cost counts for the product's class.
	 */
	public function test_flat_rate_counts_the_class_cost() {
		$shipping_class = wp_insert_term( 'Bulky', 'product_shipping_class' )['term_id'];
		$this->method(
			'flat_rate',
			array(
				'title'                         => 'Standard',
				'cost'                          => '5',
				'type'                          => 'class',
				'class_cost_' . $shipping_class => '15',
			)
		);

		$this->assertSame( DeliveryMethods::money( 5 ), DeliveryMethods::rows( $this->product(), self::WHERE )[0]['price'] );
		$this->assertSame( DeliveryMethods::money( 20 ), DeliveryMethods::rows( $this->product( $shipping_class ), self::WHERE )[0]['price'] );
	}

	/**
	 * A method a `woocommerce_package_rates` filter takes away for the
	 * product's shipping class is left out, as at checkout.
	 */
	public function test_methods_taken_away_for_a_shipping_class_are_hidden() {
		$shipping_class = wp_insert_term( 'Oversize', 'product_shipping_class' )['term_id'];
		$this->method(
			'flat_rate',
			array(
				'title' => 'Standard',
				'cost'  => '5',
			)
		);
		$this->method(
			'free_shipping',
			array(
				'title'    => 'Free shipping',
				'requires' => '',
			)
		);
		add_filter(
			'woocommerce_package_rates',
			static function ( $rates, $package ) use ( $shipping_class ) {
				foreach ( $package['contents'] as $item ) {
					if ( $shipping_class === $item['data']->get_shipping_class_id() ) {
						foreach ( $rates as $id => $rate ) {
							if ( 'free_shipping' === $rate->get_method_id() ) {
								unset( $rates[ $id ] );
							}
						}
					}
				}
				return $rates;
			},
			10,
			2
		);

		$this->assertSame( array( 'Standard', 'Free shipping' ), wp_list_pluck( DeliveryMethods::rows( $this->product(), self::WHERE ), 'name' ) );
		$this->assertSame( array( 'Standard' ), wp_list_pluck( DeliveryMethods::rows( $this->product( $shipping_class ), self::WHERE ), 'name' ) );
	}

	/**
	 * With shipping off, there's nothing to list; the filter can change the rows.
	 */
	public function test_shipping_off_and_the_filter() {
		$this->method(
			'flat_rate',
			array(
				'title' => 'Standard',
				'cost'  => '5',
			)
		);
		add_filter(
			'purplish_delivery_methods',
			static function ( $rows ) {
				$rows[0]['estimate'] = 'Soon';
				return $rows;
			}
		);
		$this->assertSame( 'Soon', DeliveryMethods::rows( null, self::WHERE )[0]['estimate'] );

		update_option( 'woocommerce_ship_to_countries', 'disabled' );
		$this->assertSame( array(), DeliveryMethods::rows( $this->product(), self::WHERE ) );
	}

	/**
	 * The settings list every zone's methods, the other locations zone too.
	 */
	public function test_all_names_each_method_with_its_zone() {
		$id = $this->method(
			'flat_rate',
			array(
				'title' => 'Express',
				'cost'  => '25',
			)
		);
		$this->assertSame( 'Other locations: Express', DeliveryMethods::all()[ $id ] );
	}
}
