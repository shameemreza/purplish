<?php
/**
 * Specification groups settings, on WooCommerce's Products tab.
 *
 * @package Purplish
 */

namespace Purplish\Admin;

use Purplish\SpecGroups;

defined( 'ABSPATH' ) || exit;

/**
 * Adds a Specification groups section to WooCommerce > Settings > Products,
 * saved by WooCommerce's settings API (it checks the nonce and capability)
 * into one option: a row per group with its name, icon and the rows it
 * holds, and the heading for the rest.
 *
 * @since 1.4.3
 */
final class SpecGroupSettings {

	const SECTION = 'purplish_spec_groups';

	/**
	 * The admin script and style handle.
	 */
	const HANDLE = 'purplish-spec-groups-admin';

	/**
	 * Adds the hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'woocommerce_get_sections_products', array( $this, 'add_section' ) );
		add_filter( 'woocommerce_get_settings_products', array( $this, 'settings' ), 10, 2 );
		add_action( 'woocommerce_admin_field_purplish_spec_groups', array( $this, 'groups_field' ) );
		add_filter( 'woocommerce_admin_settings_sanitize_option', array( $this, 'no_groups' ), 10, 3 );
		add_filter( 'pre_update_option_' . SpecGroups::OPTION, array( $this, 'sanitize' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * Adds the section to the Products tab.
	 *
	 * @param array<string, string> $sections Sections.
	 * @return array<string, string>
	 */
	public function add_section( $sections ) {
		$sections[ self::SECTION ] = __( 'Specification groups', 'purplish' );
		return $sections;
	}

	/**
	 * The section's fields.
	 *
	 * @param array  $settings        Settings of the current section.
	 * @param string $current_section Section ID.
	 * @return array
	 */
	public function settings( $settings, $current_section ) {
		return self::SECTION === $current_section ? self::fields() : $settings;
	}

	/**
	 * The fields. Each saves into the `purplish_spec_groups` option.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function fields() {
		$saved = SpecGroups::settings();

		return array(
			array(
				'id'    => 'purplish_spec_groups_section',
				'type'  => 'title',
				'title' => __( 'Specification groups', 'purplish' ),
				'desc'  => sprintf(
					/* translators: %s: "Groups", the name of the option on the Product Specifications block. */
					__( 'Split the Product Specifications table into groups, each with its own heading, like Overview, Connectivity and Power. It shows where the block has %s turned on in its Purplish panel. A row shows in the first group that holds it.', 'purplish' ),
					'<strong>' . esc_html__( 'Groups', 'purplish' ) . '</strong>'
				),
			),
			array(
				'id'    => SpecGroups::OPTION . '[groups]',
				'type'  => 'purplish_spec_groups',
				'title' => __( 'Groups', 'purplish' ),
				'desc'  => __( 'Groups show in this order. Only global attributes, from Products > Attributes, can join a group.', 'purplish' ),
				'value' => $saved['groups'],
			),
			array(
				'id'       => SpecGroups::OPTION . '[other]',
				'type'     => 'text',
				'title'    => __( 'Heading for the rest', 'purplish' ),
				'desc'     => __( 'Rows no group holds go last, under this heading.', 'purplish' ),
				'desc_tip' => true,
				'default'  => $saved['other'],
				'css'      => 'width:12em',
			),
			array(
				'id'   => 'purplish_spec_groups_section',
				'type' => 'sectionend',
			),
		);
	}

	/**
	 * A save with every group row removed posts nothing for the groups,
	 * which WooCommerce skips, keeping the old ones. Store that as none.
	 *
	 * @param mixed                $value     The cleaned value.
	 * @param array<string, mixed> $option    The field.
	 * @param mixed                $raw_value The posted value.
	 * @return mixed
	 */
	public function no_groups( $value, $option, $raw_value ) {
		if ( isset( $option['type'] ) && 'purplish_spec_groups' === $option['type'] && null === $raw_value ) {
			return array();
		}
		return $value;
	}

	/**
	 * Cleans the whole option before it's saved.
	 *
	 * @param mixed $value The settings about to be saved.
	 * @return array<string, mixed>
	 */
	public function sanitize( $value ) {
		return SpecGroups::clean( is_array( $value ) ? $value : array() );
	}

	/**
	 * Prints the groups row on the settings screen.
	 *
	 * @param array<string, mixed> $field The field.
	 * @return void
	 */
	public function groups_field( $field ) {
		echo '<tr><th scope="row" class="titledesc">' . esc_html( (string) $field['title'] ) . '</th><td class="forminp">';
		self::groups_table( SpecGroups::OPTION . '[groups]', is_array( $field['value'] ) ? $field['value'] : array() );
		echo '<p class="description">' . esc_html( (string) $field['desc'] ) . '</p></td></tr>';
	}

	/**
	 * The repeater: a row per group, a template for new rows and an Add
	 * group button. The admin script adds, removes and moves rows.
	 *
	 * @param string                                                         $name   Field name the rows post under.
	 * @param array<int, array{name: string, icon: string, items: string[]}> $groups Saved groups.
	 * @return void
	 */
	public static function groups_table( $name, $groups ) {
		$choices = SpecGroups::choices();
		$icons   = SpecGroups::icon_labels();

		$row = static function ( $index, $group ) use ( $name, $choices, $icons ) {
			$field = static function ( $key ) use ( $name, $index ) {
				return esc_attr( $name . '[' . $index . '][' . $key . ']' );
			};
			$icon  = null === $group ? '' : $group['icon'];
			$items = null === $group ? array() : $group['items'];

			$icon_options = '';
			foreach ( $icons as $value => $label ) {
				$icon_options .= '<option value="' . esc_attr( $value ) . '"' . selected( $icon, $value, false ) . '>' . esc_html( $label ) . '</option>';
			}
			$item_options = '';
			foreach ( $choices as $value => $label ) {
				$item_options .= '<option value="' . esc_attr( $value ) . '"' . selected( in_array( $value, $items, true ), true, false ) . '>' . esc_html( $label ) . '</option>';
			}

			return '<tr class="purplish-spec-group">'
				. '<td><input type="text" name="' . $field( 'name' ) . '" value="' . esc_attr( null === $group ? '' : $group['name'] ) . '" maxlength="' . esc_attr( (string) SpecGroups::MAX_NAME ) . '" aria-label="' . esc_attr__( 'Group name', 'purplish' ) . '"></td>'
				. '<td><select name="' . $field( 'icon' ) . '" aria-label="' . esc_attr__( 'Icon', 'purplish' ) . '">' . $icon_options . '</select></td>'
				. '<td><select multiple class="purplish-spec-items" name="' . $field( 'items' ) . '[]" data-placeholder="' . esc_attr__( 'Pick rows…', 'purplish' ) . '" aria-label="' . esc_attr__( 'Rows in this group', 'purplish' ) . '">' . $item_options . '</select></td>'
				. '<td class="purplish-spec-group-actions">'
				. '<button type="button" class="button-link purplish-spec-group-up">' . esc_html__( 'Move up', 'purplish' ) . '</button> '
				. '<button type="button" class="button-link button-link-delete purplish-spec-group-remove">' . esc_html__( 'Remove', 'purplish' ) . '</button>'
				. '</td>'
				. '</tr>';
		};

		$rows = '';
		foreach ( array_values( $groups ) as $index => $group ) {
			$rows .= $row( $index, $group );
		}

		// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Each part is escaped where it's built.
		echo '<div class="purplish-spec-groups" data-purplish-spec-groups>'
			. '<table class="widefat striped purplish-spec-groups-table"><thead><tr>'
			. '<th scope="col">' . esc_html__( 'Group name', 'purplish' ) . '</th>'
			. '<th scope="col">' . esc_html__( 'Icon', 'purplish' ) . '</th>'
			. '<th scope="col">' . esc_html__( 'Rows in this group', 'purplish' ) . '</th>'
			. '<th scope="col"><span class="screen-reader-text">' . esc_html__( 'Actions', 'purplish' ) . '</span></th>'
			. '</tr></thead><tbody>' . $rows . '</tbody></table>'
			. '<template>' . $row( '__i__', null ) . '</template>'
			. '<p><button type="button" class="button purplish-spec-group-add">' . esc_html__( 'Add group', 'purplish' ) . '</button></p>'
			. '</div>';
		// phpcs:enable
	}

	/**
	 * Loads the repeater script and WooCommerce's select boxes on the
	 * section.
	 *
	 * @return void
	 */
	public function enqueue() {
		$screen = get_current_screen();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks which screen loads the script.
		$section = isset( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : '';
		if ( ! $screen || 'woocommerce_page_wc-settings' !== $screen->id || self::SECTION !== $section ) {
			return;
		}

		$asset = include PURPLISH_DIR . 'build/spec-groups-admin.asset.php';
		wp_enqueue_script( self::HANDLE, PURPLISH_URL . 'build/spec-groups-admin.js', array_merge( $asset['dependencies'], array( 'jquery', 'selectWoo' ) ), $asset['version'], true );
		wp_register_style( self::HANDLE, false, array(), $asset['version'] );
		wp_enqueue_style( self::HANDLE );
		wp_add_inline_style(
			self::HANDLE,
			'table.purplish-spec-groups-table{width:100%;max-width:56em;margin-bottom:4px}'
			// The settings page's .form-table th/td padding would reach these cells.
			. 'table.widefat.purplish-spec-groups-table th,table.widefat.purplish-spec-groups-table td,'
			. '.woocommerce table.widefat.purplish-spec-groups-table thead th,.woocommerce table.widefat.purplish-spec-groups-table tbody td{width:auto;padding:8px 10px;vertical-align:middle;line-height:1.4;font-weight:400}'
			. '.purplish-spec-groups-table input[type=text]{width:100%;min-width:8em;box-sizing:border-box}'
			. '.purplish-spec-groups-table select{max-width:100%}'
			. '.purplish-spec-groups-table .purplish-spec-items,.purplish-spec-groups-table .select2-container{width:100%!important;min-width:14em}'
			. 'table.widefat.purplish-spec-groups-table td.purplish-spec-group-actions{width:1%;white-space:nowrap}'
			. '.purplish-spec-groups-table tbody tr:first-child .purplish-spec-group-up{visibility:hidden}'
		);
	}
}
