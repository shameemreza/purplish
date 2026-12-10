<?php
/**
 * Groups on the Product Specifications block.
 *
 * @package Purplish
 */

namespace Purplish\Frontend;

use Purplish\SpecGroups;

defined( 'ABSPATH' ) || exit;

/**
 * Splits the block's one table body into a body per group, each opened by
 * a heading row whose `th` has `scope="rowgroup"`, so screen readers read
 * the grouping. Groups come from Purplish settings, in their order. Rows no
 * group holds go last, under "Other". The rows themselves stay as
 * WooCommerce drew them.
 *
 * @since 1.4.3
 */
final class GroupedSpecs {

	/**
	 * The class BlockEffects adds to the block when Groups is on.
	 */
	const CLASS_NAME = 'purplish-specs-groups';

	/**
	 * Groups the block's rows. Leaves the block as it is when no group holds
	 * any of its rows, or when its table isn't the one WooCommerce draws.
	 *
	 * @param string                                                                                            $html     The rendered block.
	 * @param array{groups: array<int, array{name: string, icon: string, items: string[]}>, other: string}|null $settings Group settings, or null for the saved ones.
	 * @return string
	 */
	public static function render( $html, $settings = null ) {
		$settings = null === $settings ? SpecGroups::settings() : $settings;
		if ( empty( $settings['groups'] ) || false !== strpos( $html, 'purplish-specs-heading' ) ) {
			return $html;
		}

		if ( ! preg_match( '#<tbody\b[^>]*>(.*?)</tbody>#s', $html, $body, PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		if ( ! preg_match_all( '#<tr\b[^>]*\bwp-block-product-specifications-item-([a-z0-9_\-]+)[^>]*>.*?</tr>#s', $body[1][0], $rows, PREG_SET_ORDER ) ) {
			return $html;
		}

		$owner = array();
		foreach ( $settings['groups'] as $index => $group ) {
			foreach ( $group['items'] as $item ) {
				if ( ! isset( $owner[ $item ] ) ) {
					$owner[ $item ] = $index;
				}
			}
		}

		$buckets = array();
		$rest    = '';
		foreach ( $rows as $row ) {
			$item = SpecGroups::item_for_key( $row[1] );
			if ( isset( $owner[ $item ] ) ) {
				$buckets[ $owner[ $item ] ] = ( isset( $buckets[ $owner[ $item ] ] ) ? $buckets[ $owner[ $item ] ] : '' ) . $row[0];
			} else {
				$rest .= $row[0];
			}
		}
		if ( ! $buckets ) {
			return $html;
		}

		$out = '';
		foreach ( $settings['groups'] as $index => $group ) {
			if ( isset( $buckets[ $index ] ) ) {
				$out .= self::body( $group['name'], $group['icon'], $buckets[ $index ] );
			}
		}
		if ( '' !== $rest ) {
			$out .= self::body( $settings['other'], '', $rest );
		}

		return substr_replace( $html, $out, $body[0][1], strlen( $body[0][0] ) );
	}

	/**
	 * One group: a table body opened by its heading row.
	 *
	 * @param string $name Group name.
	 * @param string $icon Icon name, or empty for none.
	 * @param string $rows The group's rows, as WooCommerce drew them.
	 * @return string
	 */
	private static function body( $name, $icon, $rows ) {
		return '<tbody class="purplish-specs-group">'
			. '<tr class="purplish-specs-heading"><th scope="rowgroup" colspan="2">'
			. SpecGroups::icon_svg( $icon )
			. '<span>' . esc_html( $name ) . '</span>'
			. '</th></tr>'
			. $rows
			. '</tbody>';
	}
}
