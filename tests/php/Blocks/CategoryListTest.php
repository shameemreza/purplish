<?php
/**
 * Tests for the Category List block.
 *
 * @package Purplish
 */

namespace Purplish\Tests\Blocks;

use Purplish\Blocks\CategoryList;
use WP_Block_Type_Registry;
use WP_UnitTestCase;

/**
 * The block registers from the build as a child of Navigation and Submenu,
 * cleans its options, prints each category as a core Navigation Link (and
 * one with children shown as a core Submenu), lists the top level or one
 * category's children down to the set depth, hides empty categories unless
 * told not to, and marks the category page the shopper is on.
 */
class CategoryListTest extends WP_UnitTestCase {

	const NAME = 'purplish/category-list';

	/**
	 * Category ids by name.
	 *
	 * @var array<string, int>
	 */
	private $cats = array();

	/**
	 * A small tree: Coats (Rain coats (Ponchos), Wool coats) and Hats, with
	 * an empty Scarves and an empty Bags & Belts whose only child has a
	 * product.
	 */
	public function set_up() {
		parent::set_up();
		$coats = $this->cat( 'Coats', 0, 3 );
		$rain  = $this->cat( 'Rain coats', $coats, 2 );
		$this->cat( 'Ponchos', $rain, 1 );
		$this->cat( 'Wool coats', $coats, 1 );
		$this->cat( 'Hats', 0, 2 );
		$this->cat( 'Scarves', 0, 0 );
		$bags = $this->cat( 'Bags & Belts', 0, 0 );
		$this->cat( 'Totes', $bags, 1 );
	}

	/**
	 * A category with a set product count.
	 *
	 * @param string $name   Name.
	 * @param int    $under  Parent id.
	 * @param int    $count  Product count.
	 * @return int Term id.
	 */
	private function cat( $name, $under, $count ) {
		global $wpdb;
		$id = self::factory()->term->create(
			array(
				'taxonomy' => 'product_cat',
				'name'     => $name,
				'parent'   => $under,
			)
		);
		$wpdb->update( $wpdb->term_taxonomy, array( 'count' => $count ), array( 'term_id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_term_cache( $id, 'product_cat' );
		$this->cats[ $name ] = $id;
		return $id;
	}

	/**
	 * The block's markup, as Navigation would render it.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $context    Context from the Navigation block.
	 * @return string
	 */
	private function render( $attributes = array(), $context = array() ) {
		$block = new \WP_Block(
			array(
				'blockName'    => self::NAME,
				'attrs'        => $attributes,
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			),
			$context
		);
		return $block->render();
	}

	/**
	 * The labels of the items, in order, nested ones included.
	 *
	 * @param string $html Block markup.
	 * @return string[]
	 */
	private function labels( $html ) {
		preg_match_all( '/<span class="wp-block-navigation-item__label">([^<]+)<\/span>/', $html, $matches );
		return array_map( 'html_entity_decode', $matches[1] );
	}

	/**
	 * Registered from the build as a child of Navigation and Submenu, with
	 * no front script of its own.
	 */
	public function test_registers_inside_navigation() {
		$block = WP_Block_Type_Registry::get_instance()->get_registered( self::NAME );
		$this->assertNotNull( $block );
		$this->assertSame( array( 'core/navigation', 'core/navigation-submenu' ), $block->parent );
		$this->assertEmpty( $block->view_script_handles );
		$this->assertContains( 'submenuVisibility', $block->uses_context );
	}

	/**
	 * Options are cleaned: depth between one and three, a whole parent id,
	 * empty categories hidden unless turned off.
	 */
	public function test_options_are_cleaned() {
		$this->assertSame(
			array(
				'parent'    => 0,
				'depth'     => 1,
				'hideEmpty' => true,
			),
			CategoryList::options( array() )
		);
		$this->assertSame(
			array(
				'parent'    => 12,
				'depth'     => 3,
				'hideEmpty' => false,
			),
			CategoryList::options(
				array(
					'parent'    => '-12',
					'depth'     => 9,
					'hideEmpty' => false,
				)
			)
		);
		$this->assertSame( 1, CategoryList::options( array( 'depth' => 0 ) )['depth'] );
	}

	/**
	 * By default: the top level as plain menu links, empty ones hidden,
	 * and a parent whose products sit in its child still shows.
	 */
	public function test_top_level_as_menu_links() {
		$labels = $this->labels( $this->render() );
		$this->assertContains( 'Coats', $labels );
		$this->assertContains( 'Hats', $labels );
		$this->assertContains( 'Bags & Belts', $labels );
		$this->assertNotContains( 'Scarves', $labels );
		$this->assertNotContains( 'Rain coats', $labels );

		$html = $this->render();
		$this->assertStringStartsWith( '<li', $html );
		$this->assertStringContainsString( 'class="wp-block-navigation-item purplish-category-list-item wp-block-navigation-link"', $html );
		$this->assertStringContainsString( 'href="' . esc_url( get_term_link( $this->cats['Coats'] ) ) . '"', $html );
		$this->assertStringNotContainsString( 'wp-block-navigation__submenu-container', $html );
		$this->assertStringContainsString( 'Bags &amp; Belts', $html );
		$this->assertStringNotContainsString( '&amp;amp;', $html );
	}

	/**
	 * Hide empty off shows every category.
	 */
	public function test_empty_categories_when_asked() {
		$this->assertContains( 'Scarves', $this->labels( $this->render( array( 'hideEmpty' => false ) ) ) );
	}

	/**
	 * The children of one category, and a second level as a core Submenu.
	 */
	public function test_children_of_a_category_with_levels() {
		$this->assertSame( array( 'Rain coats', 'Wool coats' ), $this->labels( $this->render( array( 'parent' => $this->cats['Coats'] ) ) ) );

		$html = $this->render(
			array(
				'parent' => $this->cats['Coats'],
				'depth'  => 2,
			),
			array( 'showSubmenuIcon' => true )
		);
		$this->assertSame( array( 'Rain coats', 'Ponchos', 'Wool coats' ), $this->labels( $html ) );
		$this->assertStringContainsString( 'has-child', $html );
		$this->assertStringContainsString( 'wp-block-navigation__submenu-container', $html );
		$this->assertStringContainsString( 'aria-label="Rain coats submenu"', $html );
	}

	/**
	 * Three levels from the top reach the deepest category.
	 */
	public function test_three_levels() {
		$labels = $this->labels( $this->render( array( 'depth' => 3 ) ) );
		$this->assertContains( 'Ponchos', $labels );
		$this->assertContains( 'Totes', $labels );
	}

	/**
	 * A parent that is gone prints nothing rather than the top level.
	 */
	public function test_missing_parent_prints_nothing() {
		$this->assertSame( '', $this->render( array( 'parent' => 999999 ) ) );
		$this->assertSame( array(), CategoryList::tree( array( 'parent' => 999999 ) ) );
	}

	/**
	 * A category with nothing to list under it prints nothing.
	 */
	public function test_no_children_prints_nothing() {
		$this->assertSame( '', $this->render( array( 'parent' => $this->cats['Hats'] ) ) );
	}

	/**
	 * On a category page, that category's item is the current one.
	 */
	public function test_marks_the_current_category() {
		$this->go_to( get_term_link( $this->cats['Hats'] ) );
		$html = $this->render();
		$this->assertMatchesRegularExpression( '/current-menu-item[^>]*><a class="wp-block-navigation-item__content"\s+href="[^"]+"\s+aria-current="page"><span class="wp-block-navigation-item__label">Hats</', $html );
		$this->assertSame( 1, substr_count( $html, 'aria-current="page"' ) );
	}

	/**
	 * A class from the Advanced panel goes on every item.
	 */
	public function test_extra_class_on_every_item() {
		$html = $this->render(
			array(
				'parent'    => $this->cats['Coats'],
				'className' => 'is-style-small',
			)
		);
		$this->assertSame( 2, substr_count( $html, 'purplish-category-list-item is-style-small' ) );
	}

	/**
	 * Inside a Submenu, the items land in its list, so the markup is a
	 * valid list of menu items.
	 */
	public function test_renders_inside_a_submenu() {
		$html = do_blocks( '<!-- wp:navigation-submenu {"label":"Shop","url":"#","kind":"custom"} --><!-- wp:purplish/category-list {"parent":' . $this->cats['Coats'] . '} /--><!-- /wp:navigation-submenu -->' );
		$this->assertMatchesRegularExpression( '/<ul[^>]*wp-block-navigation__submenu-container[^>]*><li[^>]*purplish-category-list-item/', $html );
		$this->assertSame( array( 'Shop', 'Rain coats', 'Wool coats' ), $this->labels( $html ) );
	}
}
