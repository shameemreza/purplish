<?php
/**
 * Tests for the Tab Bar block.
 *
 * @package Purplish
 */

namespace Purplish\Tests\Blocks;

use Purplish\Blocks\TabBar;
use Purplish\Frontend\InstantSearch;
use WP_Block_Type_Registry;
use WP_UnitTestCase;

/**
 * The block registers from the build, cleans the saved tabs, prints Filters
 * on product archives only, marks the page the shopper is on, keeps Cart a
 * link where the Mini-Cart drawer can't open, carries the Instant Search
 * sheet, and prints once per page.
 */
class TabBarTest extends WP_UnitTestCase {

	const NAME = 'purplish/tab-bar';

	/**
	 * Lets each test print a bar.
	 */
	public function set_up() {
		parent::set_up();
		TabBar::forget();
	}

	/**
	 * Puts the pages and the search assets back after each test.
	 */
	public function tear_down() {
		TabBar::forget();
		wp_dequeue_script( InstantSearch::HANDLE );
		wp_dequeue_style( InstantSearch::HANDLE );
		delete_option( 'woocommerce_myaccount_page_id' );
		remove_all_filters( 'woocommerce_is_cart' );
		parent::tear_down();
	}

	/**
	 * The block's markup.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private function render( $attributes = array() ) {
		return render_block(
			array(
				'blockName'    => self::NAME,
				'attrs'        => $attributes,
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
	}

	/**
	 * Each tab's type, in order.
	 *
	 * @param string $html Block markup.
	 * @return string[]
	 */
	private function types( $html ) {
		preg_match_all( '/data-tab="([a-z]+)"/', $html, $matches );
		return $matches[1];
	}

	/**
	 * Registered from the build with its front script, once per page.
	 */
	public function test_registers_from_the_build() {
		$block = WP_Block_Type_Registry::get_instance()->get_registered( self::NAME );
		$this->assertNotNull( $block );
		$this->assertNotEmpty( $block->view_script_handles );
		$this->assertFalse( $block->supports['multiple'] );
	}

	/**
	 * By default, away from the shop: five tabs, no Filters.
	 */
	public function test_default_tabs_leave_filters_off_other_pages() {
		$html = $this->render();
		$this->assertSame( array( 'shop', 'search', 'account', 'cart', 'menu' ), $this->types( $html ) );
		$this->assertStringContainsString( '<nav ', $html );
		$this->assertStringContainsString( 'aria-label="Store"', $html );
		$this->assertStringContainsString( 'purplish-tab-bar-count-5', $html );
		$this->assertStringNotContainsString( 'aria-current', $html );
	}

	/**
	 * A product archive gets Filters, and Shop is the current tab.
	 */
	public function test_filters_and_current_shop_on_a_product_archive() {
		$term = self::factory()->term->create_and_get( array( 'taxonomy' => 'product_cat' ) );
		$this->go_to( get_term_link( $term ) );

		$html = $this->render();
		$this->assertSame( array( 'shop', 'filters', 'search', 'account', 'cart', 'menu' ), $this->types( $html ) );
		$this->assertMatchesRegularExpression( '/aria-current="page" data-tab="shop"|data-tab="shop" aria-current="page"/', $html );
		$this->assertStringContainsString( '<button type="button" class="purplish-tab-bar__tab" data-tab="filters" aria-haspopup="dialog">', $html );
	}

	/**
	 * The saved list is cleaned: unknown types, a second Cart and a link
	 * without a URL (or with a script URL) go; six tabs at most.
	 */
	public function test_tabs_are_cleaned() {
		$tabs = TabBar::tabs(
			array(
				'tabs' => array(
					array( 'type' => 'shop' ),
					array( 'type' => 'nope' ),
					array( 'type' => 'cart' ),
					array( 'type' => 'cart' ),
					array( 'type' => 'link' ),
					array(
						'type' => 'link',
						'url'  => 'javascript:alert(1)',
					),
					array(
						'type'  => 'link',
						'url'   => 'https://example.com/wishlist/',
						'label' => ' <b>Wishlist</b> ',
						'icon'  => 'star',
					),
					array(
						'type' => 'link',
						'url'  => 'https://example.com/stores/',
						'icon' => 'nope',
					),
					array( 'type' => 'search' ),
					array( 'type' => 'account' ),
					array( 'type' => 'menu' ),
				),
			)
		);

		$this->assertSame( array( 'shop', 'cart', 'link', 'link', 'search', 'account' ), wp_list_pluck( $tabs, 'type' ) );
		$this->assertSame( 'Wishlist', $tabs[2]['label'] );
		$this->assertSame( 'star', $tabs[2]['icon'] );
		$this->assertSame( 'Link', $tabs[3]['label'] );
		$this->assertSame( 'heart', $tabs[3]['icon'] );
		$this->assertSame( 'Shop', $tabs[0]['label'] );
	}

	/**
	 * Built-in tabs keep their own labels unless one is given, and a
	 * custom link goes where it says.
	 */
	public function test_labels_and_link() {
		$html = $this->render(
			array(
				'tabs' => array(
					array(
						'type'  => 'shop',
						'label' => 'Browse',
					),
					array(
						'type'  => 'link',
						'url'   => 'https://example.com/wishlist/?a=1&b=2',
						'label' => 'Wishlist',
					),
				),
			)
		);
		$this->assertStringContainsString( '>Browse</span>', $html );
		$this->assertStringContainsString( 'href="https://example.com/wishlist/?a=1&#038;b=2"', $html );
		$this->assertStringContainsString( '>Wishlist</span>', $html );
	}

	/**
	 * With labels off, screen readers still hear each one.
	 */
	public function test_labels_off_stay_for_screen_readers() {
		$html = $this->render( array( 'labels' => false ) );
		$this->assertStringContainsString( 'purplish-tab-bar-no-labels', $html );
		$this->assertStringContainsString( '<span class="purplish-tab-bar__label screen-reader-text">Cart</span>', $html );
	}

	/**
	 * My account is the current tab on its page.
	 */
	public function test_account_is_current_on_my_account() {
		$page = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'My account',
			)
		);
		update_option( 'woocommerce_myaccount_page_id', $page );
		$this->go_to( get_permalink( $page ) );

		$html = $this->render();
		$this->assertMatchesRegularExpression( '/data-tab="account" aria-current="page"/', $html );
		$this->assertStringContainsString( 'href="' . esc_url( get_permalink( $page ) ) . '"', $html );
	}

	/**
	 * Cart opens the drawer, except on the Cart page, where the Mini-Cart
	 * hides its drawer and the tab stays a link to the page.
	 */
	public function test_cart_opens_the_drawer_except_on_the_cart_page() {
		$this->assertStringContainsString( 'data-tab="cart" data-drawer="1"', $this->render() );

		add_filter( 'woocommerce_is_cart', '__return_true' );
		TabBar::forget();

		$html = $this->render();
		$this->assertStringNotContainsString( 'data-drawer', $html );
		$this->assertMatchesRegularExpression( '/data-tab="cart" aria-current="page"/', $html );
	}

	/**
	 * Search goes to the product results without the script, and carries
	 * the sheet with an Instant Search field for the script to open.
	 */
	public function test_search_carries_the_instant_search_sheet() {
		$html = $this->render();
		$this->assertStringContainsString( 'post_type=product', $html );
		$this->assertStringContainsString( '<dialog id="purplish-tab-bar-search" class="purplish-tab-bar__sheet" closedby="any"', $html );
		$this->assertStringContainsString( 'data-purplish-search=', $html );
		$this->assertStringContainsString( 'name="post_type" value="product"', $html );

		TabBar::forget();
		$this->assertStringNotContainsString( '<dialog', $this->render( array( 'tabs' => array( array( 'type' => 'shop' ) ) ) ) );
	}

	/**
	 * One bar per page: a second copy prints nothing.
	 */
	public function test_prints_once_per_page() {
		$this->assertNotSame( '', $this->render() );
		$this->assertSame( '', $this->render() );
	}

	/**
	 * A bar with nothing to show prints nothing, and still lets a later
	 * one print.
	 */
	public function test_nothing_to_show_prints_nothing() {
		$this->assertSame( '', $this->render( array( 'tabs' => array( array( 'type' => 'filters' ) ) ) ) );
		$this->assertNotSame( '', $this->render() );
	}

	/**
	 * Every icon is a line drawing on a 24 grid, hidden from screen readers.
	 */
	public function test_icons() {
		foreach ( array_merge( array( 'shop', 'filters', 'search', 'account', 'cart', 'menu' ), TabBar::ICONS ) as $name ) {
			$this->assertStringStartsWith( '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">', TabBar::icon( $name ) );
		}
		$this->assertNotSame( TabBar::icon( 'cart' ), TabBar::icon( 'bag' ) );
	}
}
