<?php
/**
 * The Purplish panel on the Add to Cart + Options block.
 *
 * @package Purplish
 */

namespace Purplish\Frontend;

use Purplish\SizeCharts;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the block's `purplish` attribute on the server, loads the
 * editor panel, and hands the saved options to the page data. The block's
 * markup is never changed.
 */
final class BlockOptions {

	const BLOCK  = 'woocommerce/add-to-cart-with-options';
	const HANDLE = 'purplish-editor';

	/**
	 * The color the page options show in the editor, where a template has
	 * no product: Purplish's own purple.
	 */
	const PREVIEW_COLOR = '#8f43ee';

	/**
	 * The page switches with a resting or hover look, which the editor
	 * shows. The others play on a color change or need each option's own
	 * color.
	 */
	const PREVIEW_SWITCHES = array( 'glow', 'mesh' );

	/**
	 * Adds the hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'register_block_type_args', array( $this, 'add_attribute' ), 10, 2 );
		add_filter( 'render_block_' . self::BLOCK, array( $this, 'read_options' ), 10, 2 );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor' ) );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_canvas_styles' ) );
	}

	/**
	 * Lets the block save a `purplish` attribute, so the server accepts it.
	 *
	 * @param array  $args Block type arguments.
	 * @param string $name Block name.
	 * @return array
	 */
	public function add_attribute( $args, $name ) {
		if ( self::BLOCK !== $name ) {
			return $args;
		}

		$args['attributes']             = isset( $args['attributes'] ) && is_array( $args['attributes'] ) ? $args['attributes'] : array();
		$args['attributes']['purplish'] = array(
			'type'    => 'object',
			'default' => array(),
		);

		return $args;
	}

	/**
	 * Hands the block's saved options to the page data. Block themes render
	 * the template before the head, so this runs before the page data is
	 * printed.
	 *
	 * @param string $block_content Rendered block, returned unchanged.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	public function read_options( $block_content, $block ) {
		if ( ! empty( $block['attrs']['purplish'] ) && is_array( $block['attrs']['purplish'] ) ) {
			PageData::use_block_options( $block['attrs']['purplish'] );
		}
		return $block_content;
	}

	/**
	 * Loads the panel in the block and site editors.
	 *
	 * @return void
	 */
	public function enqueue_editor() {
		$asset = include PURPLISH_DIR . 'build/editor.asset.php';
		wp_enqueue_script( self::HANDLE, PURPLISH_URL . 'build/editor.js', $asset['dependencies'], $asset['version'], true );
		wp_set_script_translations( self::HANDLE, 'purplish' );
		wp_add_inline_script( self::HANDLE, 'window.purplishPreview = ' . wp_json_encode( BlockEffects::preview_map() ) . ';', 'before' );
		wp_add_inline_script( self::HANDLE, 'window.purplishPage = ' . wp_json_encode( self::page_preview() ) . ';', 'before' );
		// Catalog Sorting's preview leaves out average rating the way the shop does.
		wp_add_inline_script( self::HANDLE, 'window.purplishRated = ' . wp_json_encode( CatalogSorting::any_rated() ) . ';', 'before' );
		wp_add_inline_script( self::HANDLE, 'window.purplishSizeAttributes = ' . wp_json_encode( SizeCharts::attribute_choices() ) . ';', 'before' );
		wp_add_inline_script( self::HANDLE, 'window.purplishMeter = ' . wp_json_encode( FreeDelivery::sample() ) . ';', 'before' );
		wp_add_inline_script( self::HANDLE, 'window.purplishInstalments = ' . wp_json_encode( array( 'settings' => admin_url( 'admin.php?page=wc-settings&tab=products&section=' . \Purplish\Admin\InstalmentSettings::SECTION ) ) ) . ';', 'before' );
		wp_add_inline_script( self::HANDLE, 'window.purplishTradeIn = ' . wp_json_encode( array( 'settings' => admin_url( 'admin.php?page=wc-settings&tab=products&section=' . \Purplish\Admin\TradeInSettings::SECTION ) ) ) . ';', 'before' );
		wp_add_inline_script( self::HANDLE, 'window.purplishSpecGroups = ' . wp_json_encode( array( 'settings' => admin_url( 'admin.php?page=wc-settings&tab=products&section=' . \Purplish\Admin\SpecGroupSettings::SECTION ) ) ) . ';', 'before' );
	}

	/**
	 * What the editor needs to show the page options: each part with its
	 * default, the switches it shows, and the sample color set.
	 *
	 * @return array{parts: array<string, bool>, switches: string[], sample: array{color: string, on: string, ink: string, tint: string}|null}
	 */
	public static function page_preview() {
		return array(
			'parts'    => \Purplish\Options::part_defaults(),
			'switches' => self::PREVIEW_SWITCHES,
			'sample'   => PageData::color_set( self::PREVIEW_COLOR ),
		);
	}

	/**
	 * Loads the page option styles into the editor canvas. Every rule hangs
	 * off body classes, which only the editor preview adds there.
	 *
	 * @return void
	 */
	public function enqueue_canvas_styles() {
		if ( ! is_admin() ) {
			return;
		}

		$asset = include PURPLISH_DIR . 'build/frontend.asset.php';
		wp_enqueue_style( PageData::HANDLE, PURPLISH_URL . 'build/style-frontend.css', array(), $asset['version'] );
		wp_style_add_data( PageData::HANDLE, 'rtl', 'replace' );
	}
}
