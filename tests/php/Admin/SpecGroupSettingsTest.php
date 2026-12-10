<?php
/**
 * Tests for the Specification groups settings section.
 *
 * @package Purplish
 */

namespace Purplish\Tests\Admin;

use Purplish\Admin\SpecGroupSettings;
use Purplish\SpecGroups;
use WP_UnitTestCase;

/**
 * Saving through WooCommerce keeps the groups in the posted order, cleaned,
 * and a save with every group removed stores none.
 */
class SpecGroupSettingsTest extends WP_UnitTestCase {

	/**
	 * Puts the option back after each test.
	 */
	public function tear_down() {
		delete_option( SpecGroups::OPTION );
		parent::tear_down();
	}

	/**
	 * Saves the section the way WooCommerce does on submit.
	 *
	 * @param array<string, mixed> $posted The posted purplish_spec_groups fields.
	 * @return void
	 */
	private function save( $posted ) {
		\WC_Admin_Settings::save_fields( SpecGroupSettings::fields(), array( SpecGroups::OPTION => $posted ) );
	}

	/**
	 * Posted groups save cleaned, in the order the screen posts them, which
	 * Move up changes without renumbering.
	 */
	public function test_saves_groups_in_posted_order() {
		( new SpecGroupSettings() )->register();
		$this->save(
			array(
				'groups' => array(
					3 => array(
						'name'  => 'Power <i>stuff</i>',
						'icon'  => 'bolt',
						'items' => array( 'pa_battery', 'weight' ),
					),
					0 => array(
						'name'  => 'Overview',
						'icon'  => 'info',
						'items' => array( 'pa_brand' ),
					),
				),
				'other'  => 'The rest',
			)
		);

		$saved = SpecGroups::settings();
		$this->assertSame( array( 'Power stuff', 'Overview' ), wp_list_pluck( $saved['groups'], 'name' ) );
		$this->assertSame( array( 'pa_battery', 'weight' ), $saved['groups'][0]['items'] );
		$this->assertSame( 'bolt', $saved['groups'][0]['icon'] );
		$this->assertSame( 'The rest', $saved['other'] );
	}

	/**
	 * Removing every group row saves no groups.
	 */
	public function test_no_group_rows_save_no_groups() {
		( new SpecGroupSettings() )->register();
		update_option(
			SpecGroups::OPTION,
			array(
				'groups' => array(
					array(
						'name'  => 'Overview',
						'items' => array( 'pa_brand' ),
					),
				),
			)
		);

		$this->save( array( 'other' => 'Other' ) );

		$this->assertSame( array(), SpecGroups::settings()['groups'] );
	}

	/**
	 * The screen lists each saved group with its picks, a template for new
	 * rows, and labels for each field.
	 */
	public function test_table() {
		ob_start();
		SpecGroupSettings::groups_table(
			SpecGroups::OPTION . '[groups]',
			array(
				array(
					'name'  => 'Shipping',
					'icon'  => 'box',
					'items' => array( 'weight' ),
				),
			)
		);
		$html = ob_get_clean();

		$this->assertStringContainsString( 'name="purplish_spec_groups[groups][0][name]" value="Shipping"', $html );
		$this->assertStringContainsString( '<option value="box" selected=\'selected\'>', $html );
		$this->assertStringContainsString( '<option value="weight" selected=\'selected\'>', $html );
		$this->assertStringContainsString( 'name="purplish_spec_groups[groups][__i__][items][]"', $html );
		$this->assertStringContainsString( 'aria-label="Rows in this group"', $html );
	}

	/**
	 * The section's own rows don't save over the option.
	 */
	public function test_section_rows_have_their_own_id() {
		$ids = wp_list_pluck( SpecGroupSettings::fields(), 'id' );
		$this->assertNotContains( SpecGroups::OPTION, $ids );
	}
}
