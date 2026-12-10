<?php
/**
 * Tests for groups on the Product Specifications block.
 *
 * @package Purplish
 */

namespace Purplish\Tests\Frontend;

use Purplish\Frontend\BlockEffects;
use Purplish\Frontend\GroupedSpecs;
use Purplish\SpecGroups;
use WP_UnitTestCase;

/**
 * Groups is a switch on the block. With it, the table gets a body per group
 * from the saved settings, each opened by a `rowgroup` heading, and the
 * rows no group holds go last under "Other".
 */
class GroupedSpecsTest extends WP_UnitTestCase {

	/**
	 * Drops the option and the effect styles between tests.
	 */
	public function tear_down() {
		delete_option( SpecGroups::OPTION );
		wp_dequeue_style( BlockEffects::HANDLE );
		parent::tear_down();
	}

	/**
	 * The block's markup as WooCommerce draws it, with one row per key.
	 *
	 * @param string[] $keys Row keys, such as `weight` or `attribute_pa_brand`.
	 * @return string
	 */
	private function block( $keys ) {
		$rows = '';
		foreach ( $keys as $key ) {
			$rows .= '<tr class="wp-block-product-specifications-item wp-block-product-specifications-item-' . $key . '"><th scope="row" class="wp-block-product-specifications-item__label">' . $key . '</th><td class="wp-block-product-specifications-item__value"><p>' . $key . ' value</p></td></tr>';
		}
		return '<figure class="wp-block-table wp-block-woocommerce-product-specifications"><table><thead class="screen-reader-text"><tr><th>Attributes</th><th>Value</th></tr></thead><tbody>' . $rows . '</tbody></table></figure>';
	}

	/**
	 * Two saved groups.
	 *
	 * @return void
	 */
	private function save_groups() {
		update_option(
			SpecGroups::OPTION,
			array(
				'groups' => array(
					array(
						'name'  => 'Overview & more',
						'icon'  => 'info',
						'items' => array( 'pa_brand' ),
					),
					array(
						'name'  => 'Connectivity',
						'icon'  => '',
						'items' => array( 'pa_hub', 'pa_protocol', 'weight' ),
					),
				),
			)
		);
	}

	/**
	 * Renders the block with the given Purplish options.
	 *
	 * @param string $html  The block's markup.
	 * @param array  $saved Purplish options.
	 * @return string
	 */
	private function render( $html, $saved ) {
		return ( new BlockEffects() )->add_classes(
			$html,
			array(
				'blockName' => 'woocommerce/product-specifications',
				'attrs'     => array( 'purplish' => $saved ),
			)
		);
	}

	/**
	 * The row keys in each body, with its heading first.
	 *
	 * @param string $html Rendered block.
	 * @return array<int, string[]>
	 */
	private function bodies( $html ) {
		$out = array();
		preg_match_all( '#<tbody\b[^>]*>(.*?)</tbody>#s', $html, $bodies );
		foreach ( $bodies[1] as $body ) {
			preg_match( '#<th scope="rowgroup" colspan="2">.*?<span>(.*?)</span>#s', $body, $heading );
			preg_match_all( '#wp-block-product-specifications-item-([a-z0-9_\-]+)#', $body, $keys );
			$out[] = array_merge( array( $heading ? $heading[1] : '' ), $keys[1] );
		}
		return $out;
	}

	/**
	 * Groups is a class on the block, beside the table style.
	 */
	public function test_class() {
		$this->assertSame(
			array( 'purplish-specs', 'purplish-specs-style-cards', 'purplish-specs-groups' ),
			BlockEffects::classes_for(
				'woocommerce/product-specifications',
				array(
					'style'  => 'cards',
					'groups' => true,
				)
			)
		);
		$this->assertSame( array(), BlockEffects::classes_for( 'woocommerce/product-specifications', array( 'groups' => 'yes' ) ) );
	}

	/**
	 * Rows go into their groups in the groups' order, keeping the block's
	 * row order inside each, and the rest go last under "Other". Headings
	 * are `rowgroup` cells, escaped, with a decorative icon when set.
	 */
	public function test_groups_rows() {
		$this->save_groups();
		$out = $this->render(
			$this->block( array( 'weight', 'dimensions', 'attribute_pa_protocol', 'attribute_pa_brand', 'attribute_pa_hub', 'attribute_finish' ) ),
			array(
				'style'  => 'striped',
				'groups' => true,
			)
		);

		$this->assertSame(
			array(
				array( 'Overview &amp; more', 'attribute_pa_brand' ),
				array( 'Connectivity', 'weight', 'attribute_pa_protocol', 'attribute_pa_hub' ),
				array( 'Other', 'dimensions', 'attribute_finish' ),
			),
			$this->bodies( $out )
		);
		$this->assertSame( 3, substr_count( $out, 'scope="rowgroup"' ) );
		$this->assertSame( 1, substr_count( $out, '<svg class="purplish-specs-icon"' ) );
		$this->assertStringContainsString( 'purplish-specs-style-striped purplish-specs-groups"', $out );
		$this->assertStringContainsString( '<thead class="screen-reader-text">', $out, 'the header row stays' );
		$this->assertSame( 6, substr_count( $out, '<td class="wp-block-product-specifications-item__value">' ), 'every row stays' );
	}

	/**
	 * With every row in a group, there's no "Other". The heading for the
	 * rest uses the saved words.
	 */
	public function test_other_only_when_needed() {
		$this->save_groups();
		$out = GroupedSpecs::render( $this->block( array( 'attribute_pa_brand', 'weight' ) ) );
		$this->assertStringNotContainsString( '<span>Other</span>', $out );

		update_option(
			SpecGroups::OPTION,
			array(
				'groups' => array(
					array(
						'name'  => 'Overview',
						'items' => array( 'pa_brand' ),
					),
				),
				'other'  => 'Everything else',
			)
		);
		$this->assertSame(
			array( array( 'Overview', 'attribute_pa_brand' ), array( 'Everything else', 'weight' ) ),
			$this->bodies( GroupedSpecs::render( $this->block( array( 'attribute_pa_brand', 'weight' ) ) ) )
		);
	}

	/**
	 * No groups saved, or none holding the block's rows, leaves the table
	 * as WooCommerce drew it: not one lone "Other" heading.
	 */
	public function test_leaves_table_without_matching_groups() {
		$html = $this->block( array( 'weight', 'attribute_pa_color' ) );
		$this->assertSame( $html, GroupedSpecs::render( $html ) );

		$this->save_groups();
		$none = $this->block( array( 'dimensions', 'attribute_pa_color' ) );
		$this->assertSame( $none, GroupedSpecs::render( $none ) );
		$this->assertSame( '<figure><p>No table</p></figure>', GroupedSpecs::render( '<figure><p>No table</p></figure>' ) );
	}

	/**
	 * Without the switch the rows stay in one body, and the table is only
	 * grouped once.
	 */
	public function test_needs_the_switch_and_runs_once() {
		$this->save_groups();
		$html = $this->block( array( 'attribute_pa_brand', 'weight' ) );

		$this->assertSame( 1, substr_count( $this->render( $html, array( 'style' => 'cards' ) ), '<tbody' ) );

		$once = GroupedSpecs::render( $html );
		$this->assertSame( $once, GroupedSpecs::render( $once ) );
	}
}
