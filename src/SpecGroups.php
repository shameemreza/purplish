<?php
/**
 * Specification groups: named sets of rows for the Product Specifications
 * block, set once for the store.
 *
 * @package Purplish
 */

namespace Purplish;

defined( 'ABSPATH' ) || exit;

/**
 * The saved groups, cleaned, and the icons a group can show. A group holds
 * global attributes (`pa_` taxonomies), and weight and dimensions. A row
 * belongs to the first group that holds it.
 *
 * @since 1.4.3
 */
final class SpecGroups {

	const OPTION = 'purplish_spec_groups';

	/**
	 * Most groups the store can have.
	 */
	const MAX_GROUPS = 20;

	/**
	 * Longest group name, in characters.
	 */
	const MAX_NAME = 60;

	/**
	 * The rows that aren't attributes.
	 */
	const BUILT_IN = array( 'weight', 'dimensions' );

	/**
	 * The icons a group can show, as the inside of a 24 by 24 outline SVG.
	 *
	 * @return array<string, string>
	 */
	public static function icons() {
		return array(
			'info'    => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
			'box'     => '<path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>',
			'ruler'   => '<rect x="2.5" y="8" width="19" height="8" rx="1.5"/><path d="M7 8v3M11 8v4M15 8v3M19 8v4"/>',
			'bolt'    => '<path d="M13 3 5 13.5h6L10 21l8-10.5h-6z"/>',
			'signal'  => '<path d="M5 12.5a10 10 0 0 1 14 0M8 15.5a6 6 0 0 1 8 0"/><path d="M12 19h.01"/>',
			'shield'  => '<path d="M12 3 4.5 6v5.5c0 4.5 3.2 8 7.5 9.5 4.3-1.5 7.5-5 7.5-9.5V6z"/>',
			'battery' => '<rect x="2.5" y="7.5" width="17" height="9" rx="2"/><path d="M21.5 11v2M6 10.5v3M9.5 10.5v3"/>',
			'gear'    => '<circle cx="12" cy="12" r="3"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1"/>',
		);
	}

	/**
	 * The icon names with a label for the settings screen.
	 *
	 * @return array<string, string>
	 */
	public static function icon_labels() {
		return array(
			''        => __( 'No icon', 'purplish' ),
			'info'    => __( 'Info', 'purplish' ),
			'box'     => __( 'Box', 'purplish' ),
			'ruler'   => __( 'Ruler', 'purplish' ),
			'bolt'    => __( 'Power', 'purplish' ),
			'signal'  => __( 'Signal', 'purplish' ),
			'shield'  => __( 'Shield', 'purplish' ),
			'battery' => __( 'Battery', 'purplish' ),
			'gear'    => __( 'Gear', 'purplish' ),
		);
	}

	/**
	 * An icon as a decorative SVG, or an empty string for none.
	 *
	 * @param string $name Icon name.
	 * @return string
	 */
	public static function icon_svg( $name ) {
		$icons = self::icons();
		if ( ! isset( $icons[ $name ] ) ) {
			return '';
		}
		return '<svg class="purplish-specs-icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
	}

	/**
	 * The default settings: no groups, and "Other" for the rest.
	 *
	 * @return array{groups: array<int, array{name: string, icon: string, items: string[]}>, other: string}
	 */
	public static function defaults() {
		return array(
			'groups' => array(),
			'other'  => __( 'Other', 'purplish' ),
		);
	}

	/**
	 * The saved settings, cleaned.
	 *
	 * @return array{groups: array<int, array{name: string, icon: string, items: string[]}>, other: string}
	 */
	public static function settings() {
		$saved = get_option( self::OPTION, array() );
		return self::clean( is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Settings from any source, cleaned. A group needs a name. Unknown icons
	 * become no icon, and a row any earlier group holds is dropped.
	 *
	 * @param mixed $raw Settings as posted or saved.
	 * @return array{groups: array<int, array{name: string, icon: string, items: string[]}>, other: string}
	 */
	public static function clean( $raw ) {
		$clean = self::defaults();
		if ( ! is_array( $raw ) ) {
			return $clean;
		}

		if ( isset( $raw['other'] ) && is_string( $raw['other'] ) ) {
			$other = self::name( $raw['other'] );
			if ( '' !== $other ) {
				$clean['other'] = $other;
			}
		}

		$taken = array();
		$icons = self::icons();
		$rows  = isset( $raw['groups'] ) && is_array( $raw['groups'] ) ? array_values( $raw['groups'] ) : array();
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) || count( $clean['groups'] ) >= self::MAX_GROUPS ) {
				continue;
			}
			$name = isset( $row['name'] ) && is_string( $row['name'] ) ? self::name( $row['name'] ) : '';
			if ( '' === $name ) {
				continue;
			}
			$icon  = isset( $row['icon'] ) && is_string( $row['icon'] ) ? sanitize_key( $row['icon'] ) : '';
			$items = array();
			foreach ( isset( $row['items'] ) && is_array( $row['items'] ) ? $row['items'] : array() as $item ) {
				$item = is_string( $item ) ? self::item( $item ) : '';
				if ( '' !== $item && ! isset( $taken[ $item ] ) ) {
					$taken[ $item ] = true;
					$items[]        = $item;
				}
			}
			$clean['groups'][] = array(
				'name'  => $name,
				'icon'  => isset( $icons[ $icon ] ) ? $icon : '',
				'items' => $items,
			);
		}

		return $clean;
	}

	/**
	 * A group name: plain text, trimmed to the longest name.
	 *
	 * @param string $name Raw name.
	 * @return string
	 */
	private static function name( $name ) {
		return trim( mb_substr( sanitize_text_field( $name ), 0, self::MAX_NAME ) );
	}

	/**
	 * A row a group can hold: weight, dimensions or a global attribute's
	 * taxonomy, or an empty string for anything else.
	 *
	 * @param string $item Raw row name.
	 * @return string
	 */
	public static function item( $item ) {
		if ( sanitize_key( $item ) !== $item ) {
			return '';
		}
		if ( in_array( $item, self::BUILT_IN, true ) ) {
			return $item;
		}
		return 1 === preg_match( '/^pa_[a-z0-9_\-]+$/', $item ) ? $item : '';
	}

	/**
	 * The rows a group can hold, for the settings screen: weight, dimensions
	 * and every global attribute, by taxonomy.
	 *
	 * @return array<string, string>
	 */
	public static function choices() {
		$choices = array(
			'weight'     => __( 'Weight', 'purplish' ),
			'dimensions' => __( 'Dimensions', 'purplish' ),
		);
		if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
			foreach ( wc_get_attribute_taxonomies() as $attribute ) {
				$choices[ 'pa_' . $attribute->attribute_name ] = $attribute->attribute_label ? $attribute->attribute_label : $attribute->attribute_name;
			}
		}
		return $choices;
	}

	/**
	 * The row name a Product Specifications row stands for, from the key in
	 * its `wp-block-product-specifications-item-<key>` class.
	 *
	 * @param string $key The class key, such as `weight` or `attribute_pa_brand`.
	 * @return string
	 */
	public static function item_for_key( $key ) {
		return 0 === strpos( $key, 'attribute_' ) ? substr( $key, 10 ) : $key;
	}
}
