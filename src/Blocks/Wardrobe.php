<?php
/**
 * The Wardrobe block, a menu item with a big panel.
 *
 * @package Purplish
 */

namespace Purplish\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Prints a Navigation menu item: a link and a button with the same label,
 * and the panel of inner blocks after them. The link is what phones, the
 * Navigation overlay and pages without scripts get; the view script swaps
 * in the button, which opens the panel.
 *
 * In department mode the panel is a list of rows instead, each row a
 * Wardrobe of its own whose panel opens beside the list. The list can stay
 * open as a column, slimmed to an icon rail on desktop, and on phones it
 * becomes Categories and Menu tabs with the rows as accordions.
 *
 * @since 1.3.0
 */
final class Wardrobe implements Block {

	const NAME = 'purplish/wardrobe';

	/**
	 * Each option's values, the default first.
	 *
	 * @var array<string, string[]>
	 */
	const OPTIONS = array(
		'width' => array( 'wide', 'content', 'full' ),
		'look'  => array( 'card', 'flat' ),
	);

	/**
	 * The icons a department row can take.
	 *
	 * @since 1.4.3
	 *
	 * @var string[]
	 */
	const ICONS = array( 'grid', 'star', 'tag', 'gift', 'shirt', 'bolt', 'plug', 'bulb', 'home', 'phone', 'laptop', 'tv', 'speaker', 'camera', 'watch', 'game', 'tool', 'leaf' );

	/**
	 * The block's folder name.
	 *
	 * @return string
	 */
	public function slug() {
		return 'wardrobe';
	}

	/**
	 * Adds the hooks that let the Navigation block hold Wardrobe. They have
	 * to be in place before init, when WordPress registers Navigation.
	 *
	 * @return void
	 */
	public static function hooks() {
		add_filter( 'block_type_metadata', array( self::class, 'allow_in_navigation' ) );
	}

	/**
	 * Adds Wardrobe to the Navigation block's child blocks, unless the
	 * `purplish_blocks` filter turned it off.
	 *
	 * @param array $metadata Block metadata from block.json.
	 * @return array
	 */
	public static function allow_in_navigation( $metadata ) {
		if (
			isset( $metadata['name'], $metadata['allowedBlocks'] )
			&& 'core/navigation' === $metadata['name']
			&& is_array( $metadata['allowedBlocks'] )
			&& ! in_array( self::NAME, $metadata['allowedBlocks'], true )
			&& in_array( self::class, Registry::listed(), true )
		) {
			$metadata['allowedBlocks'][] = self::NAME;
		}
		return $metadata;
	}

	/**
	 * Extra block settings, in the editor only: the starting layout, which
	 * is also the inserter preview. Links point at the shop page and the
	 * photos are Purplish's drawn figures.
	 *
	 * @return array
	 */
	public function settings() {
		if ( ! is_admin() ) {
			return array();
		}

		$shop  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
		$links = array();
		foreach ( array( __( 'New in', 'purplish' ), __( 'Coats', 'purplish' ), __( 'Jackets', 'purplish' ), __( 'Knitwear', 'purplish' ), __( 'Denim', 'purplish' ) ) as $name ) {
			$links[] = self::block( 'core/list-item', array( 'content' => sprintf( '<a href="%s">%s</a>', esc_url( $shop ), esc_html( $name ) ) ) );
		}

		$tiles = array();
		foreach (
			array(
				'long-coat'   => __( 'Coats', 'purplish' ),
				'field-parka' => __( 'Jackets', 'purplish' ),
				'denim-set'   => __( 'Denim', 'purplish' ),
			) as $figure => $name
		) {
			$tiles[] = self::block(
				'core/image',
				array(
					'url'             => Showfloor::figure( $figure ),
					'alt'             => '',
					'caption'         => esc_html( $name ),
					'href'            => $shop,
					'linkDestination' => 'custom',
					'aspectRatio'     => '3/4',
					'scale'           => 'contain',
					'className'       => 'purplish-wardrobe-tile',
				)
			);
		}

		$columns = array(
			self::block(
				'core/column',
				array( 'width' => '20%' ),
				array(
					self::block( 'core/list', array( 'className' => 'purplish-wardrobe-links' ), $links ),
					self::block(
						'core/paragraph',
						array(
							'className' => 'purplish-wardrobe-all',
							'content'   => sprintf( '<a href="%s">%s</a>', esc_url( $shop ), esc_html__( 'All clothing', 'purplish' ) ),
						)
					),
				)
			),
			self::block(
				'core/column',
				array(),
				array(
					self::block(
						'core/group',
						array(
							'layout' => array(
								'type'        => 'grid',
								'columnCount' => 3,
							),
							'style'  => array( 'spacing' => array( 'blockGap' => '12px' ) ),
						),
						$tiles
					),
				)
			),
			self::block(
				'core/column',
				array( 'width' => '26%' ),
				array(
					self::block(
						'core/group',
						array(
							'className' => 'purplish-wardrobe-look',
							'layout'    => array(
								'type'           => 'flex',
								'orientation'    => 'vertical',
								'justifyContent' => 'stretch',
							),
							'style'     => array( 'spacing' => array( 'blockGap' => '0' ) ),
						),
						array(
							self::block(
								'core/image',
								array(
									'url'         => Showfloor::figure( 'violet-coat' ),
									'alt'         => '',
									'aspectRatio' => '3/4',
									'scale'       => 'contain',
								)
							),
							self::block(
								'core/paragraph',
								array(
									'className' => 'purplish-wardrobe-look-name',
									'content'   => esc_html__( 'New season', 'purplish' ),
								)
							),
							self::block( 'core/paragraph', array( 'content' => esc_html__( 'Long coats and soft layers.', 'purplish' ) ) ),
							self::block(
								'core/paragraph',
								array(
									'className' => 'purplish-wardrobe-look-go',
									'content'   => sprintf( '<a href="%s">%s</a>', esc_url( $shop ), esc_html__( 'Shop new in', 'purplish' ) ),
								)
							),
						)
					),
				)
			),
		);

		return array(
			'example' => array(
				'viewportWidth' => 1100,
				'attributes'    => array( 'label' => __( 'Shop', 'purplish' ) ),
				'innerBlocks'   => array( self::block( 'core/columns', array(), $columns ) ),
			),
		);
	}

	/**
	 * One block for the example.
	 *
	 * @param string  $name        Block name.
	 * @param array   $attributes  Attributes.
	 * @param array[] $inner_blocks Inner blocks.
	 * @return array
	 */
	private static function block( $name, $attributes = array(), $inner_blocks = array() ) {
		return array(
			'name'        => $name,
			'attributes'  => $attributes,
			'innerBlocks' => $inner_blocks,
		);
	}

	/**
	 * The option classes, with the default for anything missing or unknown.
	 *
	 * @param array $attributes Block attributes.
	 * @return string[] Class names.
	 */
	public static function classes( $attributes ) {
		$classes = array();
		foreach ( self::OPTIONS as $option => $values ) {
			$value     = isset( $attributes[ $option ] ) ? $attributes[ $option ] : '';
			$classes[] = 'purplish-wardrobe-' . $option . '-' . ( in_array( $value, $values, true ) ? $value : $values[0] );
		}
		if ( self::is_department( $attributes ) ) {
			$classes[] = 'purplish-wardrobe-department';
			if ( ! empty( $attributes['stay'] ) ) {
				$classes[] = 'purplish-wardrobe-stay';
				if ( ! empty( $attributes['rail'] ) ) {
					$classes[] = 'purplish-wardrobe-rail';
				}
			}
		}
		return $classes;
	}

	/**
	 * Whether the attributes ask for a department list.
	 *
	 * @since 1.4.3
	 *
	 * @param array $attributes Block attributes.
	 * @return bool
	 */
	public static function is_department( $attributes ) {
		return isset( $attributes['mode'] ) && 'department' === $attributes['mode'];
	}

	/**
	 * Whether the block is a row in a department list, from the context
	 * the list passes down. A row can't be a department itself.
	 *
	 * @since 1.4.3
	 *
	 * @param array $context Block context.
	 * @return bool
	 */
	public static function is_row( $context ) {
		return isset( $context['purplish/wardrobeMode'] ) && 'department' === $context['purplish/wardrobeMode'];
	}

	/**
	 * How the panel opens, from the Navigation block's "Submenus open on"
	 * setting, including menus saved before WordPress 6.9 renamed it. A
	 * panel that's always open would cover the page, so "always" opens on
	 * click.
	 *
	 * @param array $context Block context from the Navigation block.
	 * @return string hover or click.
	 */
	public static function opens_on( $context ) {
		if ( isset( $context['openSubmenusOnClick'] ) && null !== $context['openSubmenusOnClick'] ) {
			return $context['openSubmenusOnClick'] ? 'click' : 'hover';
		}
		return isset( $context['submenuVisibility'] ) && in_array( $context['submenuVisibility'], array( 'click', 'always' ), true ) ? 'click' : 'hover';
	}

	/**
	 * The menu item. With no label it prints nothing, like a Navigation
	 * link; with an empty panel it's the link alone.
	 *
	 * @param array     $attributes Block attributes.
	 * @param string    $content    Rendered inner blocks.
	 * @param \WP_Block $block      Block instance.
	 * @return string
	 */
	public function render( $attributes, $content, $block ) {
		$label = isset( $attributes['label'] ) && is_string( $attributes['label'] ) ? trim( wp_kses( $attributes['label'], array() ) ) : '';
		if ( '' === $label ) {
			return '';
		}

		$url = isset( $attributes['url'] ) && is_string( $attributes['url'] ) ? trim( $attributes['url'] ) : '';
		if ( '' === $url ) {
			$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
		}

		$context = $block instanceof \WP_Block ? $block->context : array();
		$row     = self::is_row( $context );
		if ( $row ) {
			unset( $attributes['mode'] );
		}
		if ( self::is_department( $attributes ) ) {
			return self::department( $attributes, $label, $url, $content, $block, $context );
		}

		$icon_name = isset( $attributes['icon'] ) && is_string( $attributes['icon'] ) ? $attributes['icon'] : '';
		$mark      = $row ? self::mark( $icon_name, $label ) : '';

		$link = sprintf(
			'<a class="wp-block-navigation-item__content purplish-wardrobe-link" href="%1$s">%2$s<span class="wp-block-navigation-item__label">%3$s</span></a>',
			esc_url( $url ),
			$mark,
			$label
		);

		$wrapper = get_block_wrapper_attributes( array( 'class' => 'wp-block-navigation-item ' . implode( ' ', self::classes( $attributes ) ) . ( $row ? ' purplish-wardrobe-row' : '' ) ) );

		if ( '' === trim( $content ) ) {
			return sprintf( '<li %1$s>%2$s</li>', $wrapper, $link );
		}

		$id = wp_unique_id( 'purplish-wardrobe-' );

		return sprintf(
			'<li %1$s data-open="%2$s">%3$s<button type="button" class="wp-block-navigation-item__content purplish-wardrobe-toggle" aria-expanded="false" aria-controls="%4$s">%5$s<span class="wp-block-navigation-item__label">%6$s</span>%7$s</button><div class="purplish-wardrobe-panel" id="%4$s" hidden><div class="purplish-wardrobe-inner">%8$s</div></div></li>',
			$wrapper,
			esc_attr( self::opens_on( $context ) ),
			$link,
			esc_attr( $id ),
			$mark,
			$label,
			$row ? self::chevron( true ) : self::chevron( false, $context ),
			self::lazy_photos( $content )
		);
	}

	/**
	 * A department list: the label as a button that opens the list under
	 * the header, or as a title over a list that stays open; the phone
	 * tabs; and the rows. Only Wardrobe rows print, so blocks left over
	 * from a panel don't break the list.
	 *
	 * @since 1.4.3
	 *
	 * @param array     $attributes Block attributes.
	 * @param string    $label      The label, plain text.
	 * @param string    $url        Where the plain link goes.
	 * @param string    $content    Rendered inner blocks.
	 * @param \WP_Block $block      Block instance.
	 * @param array     $context    Block context.
	 * @return string
	 */
	private static function department( $attributes, $label, $url, $content, $block, $context ) {
		$rows = $content;
		if ( $block instanceof \WP_Block ) {
			$names = array();
			foreach ( $block->inner_blocks as $inner ) {
				$names[] = $inner->name;
			}
			if ( array_diff( $names, array( self::NAME ) ) ) {
				$rows = '';
				foreach ( $block->inner_blocks as $inner ) {
					if ( self::NAME === $inner->name ) {
						$rows .= $inner->render();
					}
				}
			}
		}

		$wrapper = get_block_wrapper_attributes( array( 'class' => 'wp-block-navigation-item ' . implode( ' ', self::classes( $attributes ) ) ) );
		$link    = sprintf(
			'<a class="wp-block-navigation-item__content purplish-wardrobe-link" href="%1$s"><span class="wp-block-navigation-item__label">%2$s</span></a>',
			esc_url( $url ),
			$label
		);

		if ( '' === trim( $rows ) ) {
			return sprintf( '<li %1$s>%2$s</li>', $wrapper, $link );
		}

		$id   = wp_unique_id( 'purplish-wardrobe-' );
		$stay = ! empty( $attributes['stay'] );
		$tabs = sprintf(
			'<div class="purplish-wardrobe-tabs" role="group" aria-label="%1$s"><button type="button" class="purplish-wardrobe-tab" data-tab="categories" aria-pressed="true">%2$s</button><button type="button" class="purplish-wardrobe-tab" data-tab="menu" aria-pressed="false">%3$s</button></div>',
			esc_attr__( 'Show', 'purplish' ),
			esc_html__( 'Categories', 'purplish' ),
			esc_html__( 'Menu', 'purplish' )
		);
		$list = sprintf( '<ul class="purplish-wardrobe-rows" aria-label="%1$s">%2$s</ul>', esc_attr( $label ), $rows );

		if ( $stay ) {
			return sprintf(
				'<li %1$s data-open="%2$s">%3$s<div class="purplish-wardrobe-panel purplish-wardrobe-list" id="%4$s"><p class="purplish-wardrobe-title">%5$s</p>%6$s</div></li>',
				$wrapper,
				esc_attr( self::opens_on( $context ) ),
				$tabs,
				esc_attr( $id ),
				$label,
				$list
			);
		}

		return sprintf(
			'<li %1$s data-open="%2$s">%3$s%4$s<button type="button" class="wp-block-navigation-item__content purplish-wardrobe-toggle" aria-expanded="false" aria-controls="%5$s">%6$s<span class="wp-block-navigation-item__label">%7$s</span>%8$s</button><div class="purplish-wardrobe-panel purplish-wardrobe-list" id="%5$s" hidden>%9$s</div></li>',
			$wrapper,
			esc_attr( self::opens_on( $context ) ),
			$tabs,
			$link,
			esc_attr( $id ),
			'<svg class="purplish-wardrobe-lines" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4.5 7h15M4.5 12h15M4.5 17h15"/></svg>',
			$label,
			self::chevron( false, $context ),
			$list
		);
	}

	/**
	 * The arrow after a label: down for a menu item, unless the Navigation
	 * hides submenu arrows, or toward the side panel for a row.
	 *
	 * @since 1.4.3
	 *
	 * @param bool  $side    Whether it points to the side.
	 * @param array $context Block context.
	 * @return string
	 */
	private static function chevron( $side, $context = array() ) {
		if ( $side ) {
			return '<svg class="purplish-wardrobe-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9.5 6l6 6-6 6"/></svg>';
		}
		if ( isset( $context['showSubmenuIcon'] ) && false === $context['showSubmenuIcon'] ) {
			return '';
		}
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9.5l6 6 6-6"/></svg>';
	}

	/**
	 * A row's mark: its icon, or the label's first letter, which the icon
	 * rail shows for a row without one.
	 *
	 * @since 1.4.3
	 *
	 * @param string $name  Icon name.
	 * @param string $label The row's label, plain text.
	 * @return string
	 */
	public static function mark( $name, $label ) {
		if ( in_array( $name, self::ICONS, true ) ) {
			return '<span class="purplish-wardrobe-icon">' . self::icon( $name ) . '</span>';
		}
		$letter = function_exists( 'mb_substr' ) ? mb_substr( $label, 0, 1 ) : substr( $label, 0, 1 );
		return '<span class="purplish-wardrobe-icon is-letter" aria-hidden="true">' . esc_html( $letter ) . '</span>';
	}

	/**
	 * A line icon, drawn on a 24 grid in the text color.
	 *
	 * @since 1.4.3
	 *
	 * @param string $name Icon name, one of ICONS.
	 * @return string
	 */
	public static function icon( $name ) {
		$paths = array(
			'grid'    => '<rect x="4.75" y="4.75" width="5.5" height="5.5" rx="1"/><rect x="13.75" y="4.75" width="5.5" height="5.5" rx="1"/><rect x="4.75" y="13.75" width="5.5" height="5.5" rx="1"/><rect x="13.75" y="13.75" width="5.5" height="5.5" rx="1"/>',
			'star'    => '<path d="m12 4.5 2.3 4.7 5.2.75-3.75 3.65.9 5.15L12 16.3l-4.65 2.45.9-5.15L4.5 9.95l5.2-.75z"/>',
			'tag'     => '<path d="M4.75 12.6V4.75h7.85l6.65 6.65-7.85 7.85z"/><circle cx="8.75" cy="8.75" r="1.25"/>',
			'gift'    => '<path d="M4.75 9.25h14.5v3H4.75zM6 12.25v7h12v-7M12 9.25v10"/><path d="M12 9.25c-1-2.9-4.5-3.6-4.5-1.6 0 1.3 2.3 1.6 4.5 1.6zM12 9.25c1-2.9 4.5-3.6 4.5-1.6 0 1.3-2.3 1.6-4.5 1.6z"/>',
			'shirt'   => '<path d="M9 4.75 4.75 7l1.5 4 2-.75v9h7.5v-9l2 .75 1.5-4L15 4.75c-.5 1.25-1.6 2-3 2s-2.5-.75-3-2z"/>',
			'bolt'    => '<path d="M13 4.25 6.25 13.5h5.25l-1 6.25 7.25-9.5h-5.25z"/>',
			'plug'    => '<path d="M9 4.75v4M15 4.75v4M6.75 8.75h10.5v2.5a5.25 5.25 0 0 1-10.5 0zM12 16.5v3"/>',
			'bulb'    => '<path d="M9.25 16.25c0-2-2.5-3.25-2.5-6.5a5.25 5.25 0 0 1 10.5 0c0 3.25-2.5 4.5-2.5 6.5zM9.75 19.25h4.5"/>',
			'home'    => '<path d="M4.75 11 12 4.75 19.25 11M6.5 9.75v9.5h11v-9.5M10 19.25v-5h4v5"/>',
			'phone'   => '<rect x="7.25" y="3.75" width="9.5" height="16.5" rx="2"/><path d="M11 17h2"/>',
			'laptop'  => '<rect x="5.75" y="5.75" width="12.5" height="8.5" rx="1"/><path d="M3.75 17.75h16.5"/>',
			'tv'      => '<rect x="3.75" y="5.75" width="16.5" height="10.5" rx="1.5"/><path d="M8.5 19.25h7"/>',
			'speaker' => '<rect x="6.75" y="3.75" width="10.5" height="16.5" rx="2"/><circle cx="12" cy="14.25" r="2.75"/><path d="M12 7.5h.01"/>',
			'camera'  => '<path d="M4.75 8.25h3l1.5-2.5h5.5l1.5 2.5h3v10.5H4.75z"/><circle cx="12" cy="13" r="3"/>',
			'watch'   => '<rect x="7" y="7.25" width="10" height="9.5" rx="2.5"/><path d="M9 7.25l.75-2.5h4.5l.75 2.5M9 16.75l.75 2.5h4.5l.75-2.5M12 10v2.25l1.25 1"/>',
			'game'    => '<path d="M7.75 8.25h8.5a3.75 3.75 0 0 1 3.6 4.8l-.95 3.3a1.9 1.9 0 0 1-3.3.65L14 15.25h-4l-1.6 1.75a1.9 1.9 0 0 1-3.3-.65l-.95-3.3a3.75 3.75 0 0 1 3.6-4.8z"/><path d="M8.5 11v2.5M7.25 12.25h2.5M15.5 11.5h.01M16.75 13h.01"/>',
			'tool'    => '<path d="M14.5 4.9a4 4 0 0 0-5 5.1L4.75 14.75a1.75 1.75 0 0 0 2.5 2.5L12 12.5a4 4 0 0 0 5.1-5l-2.35 2.35-2.1-.4-.4-2.1z"/>',
			'leaf'    => '<path d="M5.25 18.75c0-8 4.5-13 14-13.5-.5 9.5-5.5 14-13.5 14z"/><path d="M5.25 18.75 13 11"/>',
		);
		$path  = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['grid'];
		return '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">' . $path . '</svg>';
	}

	/**
	 * Marks every photo in the panel to load lazily. The panel starts
	 * hidden, so its photos would otherwise download on every page before
	 * the menu opens. A header image can get fetchpriority="high" from
	 * WordPress, which can't go with lazy loading, so that goes.
	 *
	 * @param string $content Panel markup.
	 * @return string
	 */
	public static function lazy_photos( $content ) {
		$tags = new \WP_HTML_Tag_Processor( $content );
		while ( $tags->next_tag( 'img' ) ) {
			$tags->set_attribute( 'loading', 'lazy' );
			if ( 'high' === $tags->get_attribute( 'fetchpriority' ) ) {
				$tags->remove_attribute( 'fetchpriority' );
			}
		}
		return $tags->get_updated_html();
	}
}
