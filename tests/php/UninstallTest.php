<?php
/**
 * Tests for uninstall.php.
 *
 * @package Purplish
 */

namespace Purplish\Tests;

use Purplish\Delivery;
use Purplish\Instalments;
use Purplish\Jobs\DetectColors;
use Purplish\Meta;
use Purplish\SizeCharts;
use Purplish\SpecGroups;
use Purplish\Tests\Support\Products;
use Purplish\TradeIn;
use WP_UnitTestCase;

/**
 * Uninstall removes every option, variation meta key, size chart pick and
 * queued job, and keeps the chart patterns.
 */
class UninstallTest extends WP_UnitTestCase {

	/**
	 * Fills every kind of Purplish data, runs uninstall.php, and checks it's gone.
	 */
	public function test_uninstall_removes_everything() {
		update_option( 'purplish_settings', array( 'button' => 'yes' ) );
		update_option( DetectColors::QUEUE_OPTION, 1 );
		update_option( DetectColors::CONTAINER_WALK_OPTION, 1 );
		update_option( Delivery::OPTION, array( 'processing' => 2 ) );
		update_option( Instalments::OPTION, array( 'minimum' => 100 ) );
		update_option( TradeIn::OPTION, array( 'scope' => 'chosen' ) );
		update_option( SpecGroups::OPTION, array( 'other' => 'More' ) );
		TradeIn::save_devices( array( array( 'Apple', 'iPhone 13', '128GB', 600, 680 ) ) );

		$variations = Products::sweater();
		foreach ( $variations as $variation ) {
			$variation->update_meta_data( Meta::MODE, Meta::MODE_CUSTOM );
			$variation->update_meta_data( Meta::CUSTOM_COLOR, '#7b2cbf' );
			$variation->update_meta_data( Meta::AUTO_COLOR, '#d94421' );
			$variation->update_meta_data( Meta::AUTO_SOURCE, '1:1' );
			$variation->save();
		}
		$chart   = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_status'  => 'publish',
				'post_content' => SizeCharts::starter(),
			)
		);
		$product = reset( $variations )->get_parent_id();
		update_post_meta( $product, SizeCharts::META, (string) $chart );
		update_post_meta( $product, SizeCharts::FIT_META, 'Runs small, size up.' );
		update_post_meta( $product, Delivery::META, 3 );
		update_post_meta( $product, Instalments::META, array( 'mode' => 'hide' ) );
		update_post_meta( $product, TradeIn::META, 'on' );
		$term = wp_insert_term( 'Coats', 'product_cat' );
		update_term_meta( $term['term_id'], SizeCharts::TERM_META, $chart );
		update_term_meta( $term['term_id'], Instalments::META, array( 'mode' => 'hide' ) );
		update_term_meta( $term['term_id'], TradeIn::META, 'off' );

		as_enqueue_async_action( DetectColors::HOOK_ONE, array( 'variation_id' => 1 ), DetectColors::GROUP );
		as_enqueue_async_action( DetectColors::HOOK_BATCH, array( 'offset' => 50 ), DetectColors::GROUP );

		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'purplish/purplish.php' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- WordPress's own constant.
		}
		require dirname( __DIR__, 2 ) . '/uninstall.php';

		$this->assertFalse( get_option( 'purplish_settings' ) );
		$this->assertFalse( get_option( DetectColors::QUEUE_OPTION ) );
		$this->assertFalse( get_option( DetectColors::CONTAINER_WALK_OPTION ) );
		foreach ( $variations as $variation ) {
			foreach ( array( Meta::MODE, Meta::CUSTOM_COLOR, Meta::AUTO_COLOR, Meta::AUTO_SOURCE ) as $key ) {
				$this->assertSame( '', get_post_meta( $variation->get_id(), $key, true ), $key );
			}
		}
		$this->assertSame( '', get_post_meta( $product, SizeCharts::META, true ) );
		$this->assertSame( '', get_post_meta( $product, SizeCharts::FIT_META, true ) );
		$this->assertFalse( get_option( Delivery::OPTION ) );
		$this->assertSame( '', get_post_meta( $product, Delivery::META, true ) );
		$this->assertSame( '', get_term_meta( $term['term_id'], SizeCharts::TERM_META, true ) );
		$this->assertFalse( get_option( Instalments::OPTION ) );
		$this->assertSame( '', get_post_meta( $product, Instalments::META, true ) );
		$this->assertSame( '', get_term_meta( $term['term_id'], Instalments::META, true ) );
		$this->assertFalse( get_option( TradeIn::OPTION ) );
		$this->assertFalse( get_option( TradeIn::DEVICES ) );
		$this->assertFalse( get_option( SpecGroups::OPTION ) );
		$this->assertSame( '', get_post_meta( $product, TradeIn::META, true ) );
		$this->assertSame( '', get_term_meta( $term['term_id'], TradeIn::META, true ) );
		$this->assertSame( 'publish', get_post_status( $chart ), 'charts are the store owner\'s patterns and stay' );
		$this->assertFalse( as_has_scheduled_action( DetectColors::HOOK_ONE ) );
		$this->assertFalse( as_has_scheduled_action( DetectColors::HOOK_BATCH ) );
	}
}
