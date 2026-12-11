<?php
/**
 * The Category List block.
 *
 * @package Purplish
 */

namespace Purplish\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Prints product categories inside a Navigation block or one of its
 * submenus. Each category is a core Navigation Link, and one with children
 * shown under it is a core Submenu, rendered through the blocks themselves.
 * The menu's own styles, current-page marks, submenu toggles and phone menu
 * then treat them like items added by hand. The list is read on every
 * render, so a new category shows up without editing the menu.
 *
 * @since 1.4.3
 */
final class CategoryList implements Block {

	const NAME = 'purplish/category-list';

	const TAXONOMY = 'product_cat';

	/**
	 * The most levels the list goes down.
	 */
	const DEEPEST = 3;

	/**
	 * The block's folder name.
	 *
	 * @return string
	 */
	public function slug() {
		return 'category-list';
	}

	/**
	 * The saved options, cleaned: the category to list the children of (0
	 * for the top level), how many levels to show, and whether empty
	 * categories hide.
	 *
	 * @param array $attributes Block attributes.
	 * @return array{parent: int, depth: int, hideEmpty: bool}
	 */
	public static function options( $attributes ) {
		$parent = isset( $attributes['parent'] ) ? absint( $attributes['parent'] ) : 0;
		$depth  = isset( $attributes['depth'] ) ? (int) $attributes['depth'] : 1;

		return array(
			'parent'    => $parent,
			'depth'     => max( 1, min( self::DEEPEST, $depth ) ),
			'hideEmpty' => ! isset( $attributes['hideEmpty'] ) || false !== $attributes['hideEmpty'],
		);
	}

	/**
	 * The categories as a tree: each one with the children it shows, down
	 * to the set depth, in the store's own category order. A parent that
	 * is gone gives an empty list rather than the top level.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{term: \WP_Term, children: array}>
	 */
	public static function tree( $attributes ) {
		$options = self::options( $attributes );
		if ( ! taxonomy_exists( self::TAXONOMY ) ) {
			return array();
		}
		if ( $options['parent'] && ! term_exists( $options['parent'], self::TAXONOMY ) ) {
			return array();
		}

		// One query for every level: all categories under the parent.
		$terms = get_terms(
			array(
				'taxonomy'   => self::TAXONOMY,
				'hide_empty' => $options['hideEmpty'],
				'child_of'   => $options['parent'],
				'pad_counts' => true,
			)
		);
		if ( ! is_array( $terms ) ) {
			return array();
		}

		$by_parent = array();
		foreach ( $terms as $term ) {
			if ( $term instanceof \WP_Term ) {
				$by_parent[ (int) $term->parent ][] = $term;
			}
		}

		return self::branch( $by_parent, $options['parent'], $options['depth'] );
	}

	/**
	 * One level of the tree and the levels under it.
	 *
	 * @param array<int, \WP_Term[]> $by_parent Categories grouped by parent.
	 * @param int                    $under     The level's parent.
	 * @param int                    $left      Levels left, this one included.
	 * @return array<int, array{term: \WP_Term, children: array}>
	 */
	private static function branch( $by_parent, $under, $left ) {
		$level = array();
		if ( $left < 1 || empty( $by_parent[ $under ] ) ) {
			return $level;
		}
		foreach ( $by_parent[ $under ] as $term ) {
			$level[] = array(
				'term'     => $term,
				'children' => self::branch( $by_parent, (int) $term->term_id, $left - 1 ),
			);
		}
		return $level;
	}

	/**
	 * The tree as core Navigation Link and Submenu blocks.
	 *
	 * @param array  $tree       The tree.
	 * @param string $class_name Extra class from the block's Advanced panel.
	 * @return array[] Parsed blocks.
	 */
	public static function items( $tree, $class_name = '' ) {
		$blocks = array();
		foreach ( $tree as $node ) {
			$term = $node['term'];
			$url  = get_term_link( $term );
			if ( is_wp_error( $url ) ) {
				continue;
			}
			$children = self::items( $node['children'], $class_name );
			$blocks[] = array(
				'blockName'    => $children ? 'core/navigation-submenu' : 'core/navigation-link',
				'attrs'        => array(
					'label'     => esc_html( $term->name ),
					'type'      => self::TAXONOMY,
					'id'        => (int) $term->term_id,
					'url'       => $url,
					'kind'      => 'taxonomy',
					'className' => trim( 'purplish-category-list-item ' . $class_name ),
				),
				'innerBlocks'  => $children,
				'innerHTML'    => '',
				'innerContent' => array_fill( 0, count( $children ), null ),
			);
		}
		return $blocks;
	}

	/**
	 * The menu items, or nothing when there are no categories to show.
	 *
	 * @param array     $attributes Block attributes.
	 * @param string    $content    Saved content (none).
	 * @param \WP_Block $block      Block instance.
	 * @return string
	 */
	public function render( $attributes, $content, $block ) {
		$class_name = isset( $attributes['className'] ) && is_string( $attributes['className'] ) ? $attributes['className'] : '';
		$context    = $block instanceof \WP_Block ? $block->context : array();

		$html = '';
		foreach ( self::items( self::tree( $attributes ), $class_name ) as $item ) {
			$html .= ( new \WP_Block( $item, $context ) )->render();
		}
		return $html;
	}
}
