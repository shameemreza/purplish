<?php
/**
 * The Tab Bar block.
 *
 * @package Purplish
 */

namespace Purplish\Blocks;

use Purplish\Frontend\InstantSearch;

defined( 'ABSPATH' ) || exit;

/**
 * A row of tabs fixed to the bottom of the screen on phones: Shop, Search,
 * Account, Cart, Menu and Filters, plus custom links. Every tab works as a
 * plain link or button first; the block's script then hands each one to the
 * part of the page that already does the job: Cart opens the Mini-Cart
 * drawer and mirrors its count, Search opens a sheet with a Purplish
 * Instant Search field, Menu opens the theme's phone menu, and Filters
 * opens the Product Filters overlay. Filters only prints on product
 * archives. One bar prints per page, so a copy in a template and one in the
 * footer part never stack.
 *
 * @since 1.4.3
 */
final class TabBar implements Block {

	/**
	 * The tab types, in the order the inserter offers them.
	 */
	const TYPES = array( 'shop', 'filters', 'search', 'account', 'cart', 'menu', 'link' );

	/**
	 * The icons a custom link can take.
	 */
	const ICONS = array( 'heart', 'star', 'pin', 'chat', 'gift', 'bag' );

	/**
	 * The most tabs the bar shows.
	 */
	const MOST = 6;

	/**
	 * Whether a bar has printed on this request.
	 *
	 * @var bool
	 */
	private static $printed = false;

	/**
	 * The block's folder name.
	 *
	 * @return string
	 */
	public function slug() {
		return 'tab-bar';
	}

	/**
	 * Lets a new page print a bar again (tests render many "pages").
	 *
	 * @return void
	 */
	public static function forget() {
		self::$printed = false;
	}

	/**
	 * Each tab's default label.
	 *
	 * @param string $type Tab type.
	 * @return string
	 */
	public static function label( $type ) {
		$labels = array(
			'shop'    => __( 'Shop', 'purplish' ),
			'filters' => __( 'Filters', 'purplish' ),
			'search'  => __( 'Search', 'purplish' ),
			'account' => __( 'Account', 'purplish' ),
			'cart'    => __( 'Cart', 'purplish' ),
			'menu'    => __( 'Menu', 'purplish' ),
			'link'    => __( 'Link', 'purplish' ),
		);
		return isset( $labels[ $type ] ) ? $labels[ $type ] : '';
	}

	/**
	 * The saved tabs, cleaned: known types only, one of each built-in type,
	 * custom links with a URL, at most six.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{type: string, label: string, url: string, icon: string}>
	 */
	public static function tabs( $attributes ) {
		$saved = isset( $attributes['tabs'] ) && is_array( $attributes['tabs'] ) ? $attributes['tabs'] : array();
		$tabs  = array();
		$seen  = array();
		foreach ( $saved as $tab ) {
			$type = is_array( $tab ) && isset( $tab['type'] ) ? (string) $tab['type'] : '';
			if ( ! in_array( $type, self::TYPES, true ) || ( 'link' !== $type && isset( $seen[ $type ] ) ) ) {
				continue;
			}
			$url  = 'link' === $type && isset( $tab['url'] ) ? esc_url_raw( (string) $tab['url'] ) : '';
			$icon = isset( $tab['icon'] ) && in_array( $tab['icon'], self::ICONS, true ) ? $tab['icon'] : self::ICONS[0];
			if ( 'link' === $type && '' === $url ) {
				continue;
			}
			$label         = isset( $tab['label'] ) ? trim( wp_strip_all_tags( (string) $tab['label'] ) ) : '';
			$seen[ $type ] = true;
			$tabs[]        = array(
				'type'  => $type,
				'label' => '' === $label ? self::label( $type ) : $label,
				'url'   => $url,
				'icon'  => 'link' === $type ? $icon : $type,
			);
		}
		return array_slice( $tabs, 0, self::MOST );
	}

	/**
	 * Whether this render is the editor's preview, which shows every tab
	 * in place instead of fixed to the screen.
	 *
	 * @return bool
	 */
	public static function previewing() {
		return wp_is_serving_rest_request() && false !== strpos( (string) ( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '' ), 'block-renderer' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Only searched for a fixed word.
	}

	/**
	 * Whether the page lists products, where Filters can work.
	 *
	 * @return bool
	 */
	public static function on_archive() {
		return is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) );
	}

	/**
	 * The bar, or nothing when a bar already printed on this page.
	 *
	 * @param array     $attributes Block attributes.
	 * @param string    $content    Saved content (none).
	 * @param \WP_Block $block      Block instance.
	 * @return string
	 */
	public function render( $attributes, $content, $block ) {
		$preview = self::previewing();
		if ( self::$printed && ! $preview ) {
			return '';
		}

		$tabs = array_filter(
			self::tabs( $attributes ),
			static function ( $tab ) use ( $preview ) {
				return 'filters' !== $tab['type'] || $preview || self::on_archive();
			}
		);
		if ( ! $tabs ) {
			return '';
		}
		self::$printed = ! $preview;

		$labels = ! isset( $attributes['labels'] ) || false !== $attributes['labels'];
		$items  = '';
		$search = '';
		foreach ( $tabs as $tab ) {
			$items .= '<li class="purplish-tab-bar__item">' . self::tab( $tab, $labels, $preview ) . '</li>';
			if ( 'search' === $tab['type'] && ! $preview ) {
				$search = self::search_sheet();
			}
		}

		$wrapper = array(
			'class'      => 'purplish-tab-bar-count-' . count( $tabs ) . ( $labels ? '' : ' purplish-tab-bar-no-labels' ) . ( $preview ? ' is-preview' : '' ),
			'aria-label' => __( 'Store', 'purplish' ),
		);

		return sprintf(
			'<nav %1$s><ul class="purplish-tab-bar__list">%2$s</ul>%3$s</nav>',
			get_block_wrapper_attributes( $wrapper ),
			$items,
			$search
		);
	}

	/**
	 * One tab: a link where a page can do the job, a button where only
	 * the script can.
	 *
	 * @param array $tab     The tab.
	 * @param bool  $labels  Whether labels show.
	 * @param bool  $preview Whether this is the editor's preview.
	 * @return string
	 */
	private static function tab( $tab, $labels, $preview ) {
		$type  = $tab['type'];
		$inner = '<span class="purplish-tab-bar__icon">' . self::icon( $tab['icon'] ) . ( 'cart' === $type ? self::count( $preview ) : '' ) . '</span>'
			. '<span class="purplish-tab-bar__label' . ( $labels ? '' : ' screen-reader-text' ) . '">' . esc_html( $tab['label'] ) . '</span>';

		if ( in_array( $type, array( 'menu', 'filters' ), true ) ) {
			return sprintf(
				'<button type="button" class="purplish-tab-bar__tab" data-tab="%1$s" aria-haspopup="dialog">%2$s</button>',
				esc_attr( $type ),
				$inner
			);
		}

		$attributes = array(
			'class'    => 'purplish-tab-bar__tab',
			'href'     => self::url( $tab ),
			'data-tab' => $type,
		);
		if ( self::current( $tab ) ) {
			$attributes['aria-current'] = 'page';
		}
		if ( 'search' === $type ) {
			$attributes['aria-haspopup'] = 'dialog';
		}
		// The Cart and Checkout pages hide the Mini-Cart drawer, so Cart stays a link there.
		if ( 'cart' === $type && ! is_cart() && ! is_checkout() ) {
			$attributes['data-drawer'] = '1';
		}

		$html = '';
		foreach ( $attributes as $name => $value ) {
			$html .= ' ' . $name . '="' . ( 'href' === $name ? esc_url( $value ) : esc_attr( $value ) ) . '"';
		}
		return '<a' . $html . '>' . $inner . '</a>';
	}

	/**
	 * Where a link tab goes without the script.
	 *
	 * @param array $tab The tab.
	 * @return string
	 */
	public static function url( $tab ) {
		switch ( $tab['type'] ) {
			case 'shop':
				return wc_get_page_permalink( 'shop' );
			case 'search':
				return add_query_arg(
					array(
						's'         => '',
						'post_type' => 'product',
					),
					home_url( '/' )
				);
			case 'account':
				return wc_get_page_permalink( 'myaccount' );
			case 'cart':
				return wc_get_cart_url();
			default:
				return $tab['url'];
		}
	}

	/**
	 * Whether the tab is the page the shopper is on.
	 *
	 * @param array $tab The tab.
	 * @return bool
	 */
	public static function current( $tab ) {
		switch ( $tab['type'] ) {
			case 'shop':
				return is_shop() || is_product_taxonomy();
			case 'search':
				return is_search();
			case 'account':
				return is_account_page();
			case 'cart':
				return is_cart();
			case 'link':
				$here = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
				$host = wp_parse_url( $tab['url'], PHP_URL_HOST );
				$path = (string) wp_parse_url( $tab['url'], PHP_URL_PATH );
				return '' !== $here && '' !== $path && ( ! $host || wp_parse_url( home_url(), PHP_URL_HOST ) === $host ) && untrailingslashit( $here ) === untrailingslashit( $path );
			default:
				return false;
		}
	}

	/**
	 * The Cart tab's count. It starts from the session's cart and the
	 * script keeps it in step with the Mini-Cart's own badge.
	 *
	 * @param bool $preview Whether this is the editor's preview.
	 * @return string
	 */
	private static function count( $preview ) {
		$count = 0;
		if ( $preview ) {
			$count = 2;
		} elseif ( function_exists( 'WC' ) && WC()->cart ) {
			$count = (int) WC()->cart->get_cart_contents_count();
		}
		return sprintf(
			'<span class="purplish-tab-bar__count"%1$s>%2$s</span>',
			$count > 0 ? '' : ' hidden',
			$count > 0 ? esc_html( (string) $count ) : ''
		);
	}

	/**
	 * The search sheet: a dialog with a product Search block that has
	 * Instant results on, so Purplish Instant Search does the rest.
	 *
	 * @return string
	 */
	private static function search_sheet() {
		$id   = 'purplish-tab-bar-search';
		$form = render_block(
			array(
				'blockName'    => InstantSearch::BLOCK,
				'attrs'        => array(
					'label'          => __( 'Search products', 'purplish' ),
					'showLabel'      => false,
					'placeholder'    => __( 'Search products', 'purplish' ),
					'buttonText'     => __( 'Search', 'purplish' ),
					'buttonPosition' => 'button-inside',
					'buttonUseIcon'  => true,
					'query'          => array( 'post_type' => 'product' ),
					'purplish'       => array( 'instant' => true ),
				),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);

		return sprintf(
			'<dialog id="%1$s" class="purplish-tab-bar__sheet" closedby="any" aria-label="%2$s"><div class="purplish-tab-bar__sheet-head"><p class="purplish-tab-bar__sheet-title">%2$s</p><button type="button" class="purplish-tab-bar__close" command="close" commandfor="%1$s"><span class="screen-reader-text">%3$s</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>%4$s</dialog>',
			esc_attr( $id ),
			esc_attr__( 'Search products', 'purplish' ),
			esc_html__( 'Close', 'purplish' ),
			$form
		);
	}

	/**
	 * A line icon, drawn on a 24 grid in the text color.
	 *
	 * @param string $name Icon name.
	 * @return string
	 */
	public static function icon( $name ) {
		$paths = array(
			'shop'    => '<path d="M4 9.5 5.5 4.75h13L20 9.5"/><path d="M4 9.5c0 1.4 1.1 2.5 2.67 2.5S9.33 10.9 9.33 9.5c0 1.4 1.1 2.5 2.67 2.5s2.67-1.1 2.67-2.5c0 1.4 1.1 2.5 2.66 2.5S20 10.9 20 9.5"/><path d="M5.25 12v7.25h13.5V12M10 19.25v-4.5h4v4.5"/>',
			'filters' => '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
			'search'  => '<circle cx="10.75" cy="10.75" r="6"/><path d="m15.25 15.25 4.5 4.5"/>',
			'account' => '<circle cx="12" cy="8.5" r="3.75"/><path d="M4.75 19.5c.9-3.4 3.8-5.25 7.25-5.25s6.35 1.85 7.25 5.25"/>',
			'cart'    => '<path d="M5.75 8.25h12.5l-1 11.5H6.75z"/><path d="M9 10.5V7.75a3 3 0 0 1 6 0v2.75"/>',
			'menu'    => '<path d="M4.5 7.5h15M4.5 12h15M4.5 16.5h15"/>',
			'heart'   => '<path d="M12 19.25s-7.25-4.3-7.25-9.4A3.85 3.85 0 0 1 12 7.6a3.85 3.85 0 0 1 7.25 2.25c0 5.1-7.25 9.4-7.25 9.4z"/>',
			'star'    => '<path d="m12 4.5 2.3 4.7 5.2.75-3.75 3.65.9 5.15L12 16.3l-4.65 2.45.9-5.15L4.5 9.95l5.2-.75z"/>',
			'pin'     => '<path d="M12 20s-6-5.6-6-10.25a6 6 0 0 1 12 0C18 14.4 12 20 12 20z"/><circle cx="12" cy="9.75" r="2.25"/>',
			'chat'    => '<path d="M4.75 6.75a2 2 0 0 1 2-2h10.5a2 2 0 0 1 2 2v7.5a2 2 0 0 1-2 2H10.5l-4.25 3.25v-3.25a2 2 0 0 1-1.5-2z"/>',
			'gift'    => '<path d="M4.75 9.25h14.5v3H4.75zM6 12.25v7h12v-7M12 9.25v10"/><path d="M12 9.25c-1-2.9-4.5-3.6-4.5-1.6 0 1.3 2.3 1.6 4.5 1.6zM12 9.25c1-2.9 4.5-3.6 4.5-1.6 0 1.3-2.3 1.6-4.5 1.6z"/>',
			'bag'     => '<path d="M4.75 8.25h14.5v11H4.75z"/><path d="M8.5 8.25a3.5 3.5 0 0 1 7 0"/>',
		);
		$path  = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['heart'];
		return '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">' . $path . '</svg>';
	}
}
