<?php
/**
 * Tests for the specification groups settings.
 *
 * @package Purplish
 */

namespace Purplish\Tests;

use Purplish\SpecGroups;
use WP_UnitTestCase;

/**
 * A group needs a name and keeps only rows it can hold: weight, dimensions
 * and global attributes. A row stays with the first group that holds it.
 */
class SpecGroupsTest extends WP_UnitTestCase {

	/**
	 * Puts the option back after each test.
	 */
	public function tear_down() {
		delete_option( SpecGroups::OPTION );
		parent::tear_down();
	}

	/**
	 * Nothing saved means no groups and "Other" for the rest.
	 */
	public function test_defaults() {
		$this->assertSame(
			array(
				'groups' => array(),
				'other'  => 'Other',
			),
			SpecGroups::settings()
		);
		$this->assertSame( SpecGroups::defaults(), SpecGroups::clean( 'nope' ) );
	}

	/**
	 * Names are plain text, unknown icons and rows drop, and a row taken by
	 * an earlier group drops from later ones.
	 */
	public function test_clean() {
		$clean = SpecGroups::clean(
			array(
				'groups' => array(
					5 => array(
						'name'  => ' <b>Overview</b> ',
						'icon'  => 'info',
						'items' => array( 'pa_brand', 'weight', 'brand', 'pa_Bad Name!', 'pa_brand' ),
					),
					2 => array(
						'name'  => '',
						'items' => array( 'pa_hub' ),
					),
					9 => array(
						'name'  => 'Connectivity',
						'icon'  => 'rocket',
						'items' => array( 'pa_hub', 'weight', 'dimensions' ),
					),
				),
				'other'  => 'More',
			)
		);

		$this->assertSame(
			array(
				'groups' => array(
					array(
						'name'  => 'Overview',
						'icon'  => 'info',
						'items' => array( 'pa_brand', 'weight' ),
					),
					array(
						'name'  => 'Connectivity',
						'icon'  => '',
						'items' => array( 'pa_hub', 'dimensions' ),
					),
				),
				'other'  => 'More',
			),
			$clean
		);
	}

	/**
	 * An empty heading for the rest keeps "Other", long names are cut, and
	 * the store can't have more than the most groups.
	 */
	public function test_limits() {
		$groups = array();
		for ( $i = 0; $i < SpecGroups::MAX_GROUPS + 5; $i++ ) {
			$groups[] = array( 'name' => str_repeat( 'a', 100 ) );
		}
		$clean = SpecGroups::clean(
			array(
				'groups' => $groups,
				'other'  => '   ',
			)
		);

		$this->assertCount( SpecGroups::MAX_GROUPS, $clean['groups'] );
		$this->assertSame( SpecGroups::MAX_NAME, strlen( $clean['groups'][0]['name'] ) );
		$this->assertSame( 'Other', $clean['other'] );
	}

	/**
	 * A row's class key names the row a group holds.
	 */
	public function test_item_for_key() {
		$this->assertSame( 'pa_brand', SpecGroups::item_for_key( 'attribute_pa_brand' ) );
		$this->assertSame( 'weight', SpecGroups::item_for_key( 'weight' ) );
		$this->assertSame( 'my-local', SpecGroups::item_for_key( 'attribute_my-local' ) );
		$this->assertSame( '', SpecGroups::item( 'my-local' ), 'a product\'s own attribute can\'t join a group' );
	}

	/**
	 * Icons are decorative, and an unknown one prints nothing.
	 */
	public function test_icon_svg() {
		$this->assertStringContainsString( 'aria-hidden="true"', SpecGroups::icon_svg( 'box' ) );
		$this->assertSame( '', SpecGroups::icon_svg( 'rocket' ) );
		$this->assertSame( array_merge( array( '' ), array_keys( SpecGroups::icons() ) ), array_keys( SpecGroups::icon_labels() ) );
	}

	/**
	 * The settings offer weight, dimensions and each global attribute.
	 */
	public function test_choices() {
		$id = wc_create_attribute( array( 'name' => 'Hub' ) );
		delete_transient( 'wc_attribute_taxonomies' );

		$choices = SpecGroups::choices();
		$this->assertSame( 'Weight', $choices['weight'] );
		$this->assertSame( 'Dimensions', $choices['dimensions'] );
		$this->assertSame( 'Hub', $choices['pa_hub'] );

		wc_delete_attribute( $id );
	}
}
