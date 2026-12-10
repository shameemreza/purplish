<?php
/**
 * Purplish options on WooCommerce and core blocks.
 *
 * @package Purplish
 */

namespace Purplish\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Registers each block's `purplish` attribute on the server, and turns the
 * saved options into classes on the block's wrapper. The classes are the
 * only change to the block's markup; the effects stylesheet does the rest.
 */
final class BlockEffects {

	const HANDLE = 'purplish-effects';

	/**
	 * The effect stylesheets that load after style.css, each only with the
	 * blocks that use it, in the order they print. Each is
	 * `build/style-effects-<part>.css`, named for the class prefix its rules
	 * hang off.
	 */
	const PARTS = array( 'gallery', 'cards', 'accordion', 'pages', 'terms', 'count', 'details', 'reviews', 'specs', 'image', 'cover', 'button', 'cart', 'buybutton', 'thanks', 'drawer', 'cartpage', 'checkoutpage', 'classic', 'group', 'chips', 'badge', 'stock', 'thumbs', 'swatches', 'filters', 'minicart', 'eyes', 'heading', 'columns', 'social', 'summary', 'meter', 'sorting', 'extras', 'account', 'login' );

	/**
	 * The script that folds a filter sidebar away, loaded only with it.
	 */
	const FILTERS_HANDLE = 'purplish-filters';

	/**
	 * Script handle for the grid switch on Product Collection.
	 */
	const GRID_HANDLE = 'purplish-grid';

	/**
	 * The script for the sticky Add to Cart bar, loaded only with it.
	 */
	const BAR_HANDLE = 'purplish-bar';

	/**
	 * The script that keeps the order total on the Cart's pinned checkout
	 * bar, loaded only with it.
	 */
	const TOTAL_HANDLE = 'purplish-total';

	/**
	 * The script that keeps a kept Column below a pinned header and lets a
	 * tall one show its end, loaded only with it.
	 */
	const KEEP_HANDLE = 'purplish-keep';

	/**
	 * Where the grid switch keeps the shopper's choice for the visit.
	 */
	const GRID_KEY = 'purplish-cards-grid';

	/**
	 * The gallery's hover styles, on block and classic themes.
	 */
	const HOVER_STYLES = array( 'tilt', 'zoom', 'lift', 'parallax', 'glare', 'loupe', 'slowzoom' );

	/**
	 * How many googly eyes a button can have.
	 */
	const EYES = array( 'one', 'two' );

	/**
	 * How a group or columns block comes in as it scrolls into view.
	 */
	const ENTRANCES = array( 'fadeup', 'zoomin' );

	/**
	 * Card effects that already move the whole card on hover, so a card
	 * hover look would fight them. Roster turns the cards into a list.
	 */
	const CARD_MOVERS = array( 'magnetic', 'spotlight', 'fan', 'expand', 'folder', 'deck', 'depth', 'overlap', 'clothesline', 'roster' );

	/**
	 * Card effects that place the cards in a carousel themselves, centered
	 * on one card, so Peek, which lines the cards up from the start edge,
	 * stays off with them.
	 */
	const CAROUSEL_EFFECTS = array( 'deck', 'arc', 'stage', 'grow', 'tiltrow', 'depth', 'overlap', 'momentum', 'wheel', 'helix', 'reel' );

	/**
	 * The ring settings play only while the Ring card hover look does.
	 */
	const RING_NEEDS = array(
		array( 'hovercard', array( 'ring' ), true ),
		array( 'hoveron', array( 'card', 'all' ), true ),
		array( 'hover', self::CARD_MOVERS, false ),
	);

	/**
	 * The tablet count and the closing rule play only with Ruled cards.
	 */
	const RULED_NEEDS = array(
		array( 'ruled', array( true ), true ),
		array( 'hover', array( 'roster' ), false ),
	);

	/**
	 * Card effects that already change the photo on hover.
	 */
	const PHOTO_CHANGERS = array( 'reveal', 'bookmark', 'roster' );

	/**
	 * Where a card hover look plays: the whole card, the photo, the add to
	 * cart button, or all three.
	 */
	const HOVER_TARGETS = array( 'card', 'photo', 'button', 'all' );

	/**
	 * The button looks on Proceed to Checkout, Place Order and the drawer's
	 * Go to checkout.
	 */
	const BUY_BUTTON_LOOKS = array(
		'glow'     => true,
		'sweep'    => true,
		'glass'    => true,
		'spectrum' => true,
	);

	/**
	 * Purplish's options for each block, with the values each one accepts.
	 * `true` means an on or off switch.
	 *
	 * `legacy` maps an old switch to the option and value it became.
	 *
	 * `rows` marks a block that prints one wrapper per row, so every row
	 * gets the classes.
	 *
	 * `eyes` names the class of the button that the googly eyes go inside.
	 *
	 * `redrawn` marks a block that WooCommerce draws again in the browser,
	 * keeping the wrapper's class but not its style, so the effect color
	 * goes on a class with a matching rule instead.
	 *
	 * `preview` marks a block whose look also shows in the editor, or lists
	 * the options that do.
	 *
	 * `target` names the class of the inner element that gets the classes,
	 * for a block whose own wrapper loses them when it is drawn again.
	 *
	 * `needs` lists, per option, the other saved values it depends on: each
	 * entry is an option, its values and whether the saved value must be one
	 * of them (`true`) or must not be (`false`). An option whose needs aren't
	 * met keeps its saved value but prints no class.
	 *
	 * @return array<string, array{prefix: string, options: array<string, mixed>, legacy?: array<string, string[]>, needs?: array<string, array<int, array{0: string, 1: string[], 2: bool}>>, rows?: bool, eyes?: string, redrawn?: bool, preview?: bool|string[], target?: string}>
	 */
	public static function blocks() {
		return array(
			'woocommerce/product-gallery'                 => array(
				'prefix'  => 'gallery',
				'options' => array(
					'nothumbs'   => true,
					'rounded'    => true,
					'arrows'     => true,
					'hover'      => self::HOVER_STYLES,
					'fullscreen' => array( 'snap', 'fade', 'zoom', 'filmstrip', 'cinema' ),
					'slider'     => array( 'cube', 'circle', 'reel', 'tunnel' ),
					// A tint behind the photos, with the photos multiplied into it.
					'wash'       => true,
					// Every photo at once from 600px: two across, or two large over small.
					'layout'     => array( 'grid', 'mosaic' ),
				),
				// Switches saved before task 23, read as the style they became.
				'legacy'  => array(
					'tilt'     => array( 'hover', 'tilt' ),
					'lightbox' => array( 'fullscreen', 'snap' ),
				),
				'preview' => true,
			),
			'woocommerce/product-collection'              => array(
				'prefix'  => 'cards',
				'options' => array(
					'overlay'     => true,
					// The button on the photo as a full-width bar instead of the pill.
					'buttonlook'  => array( 'bar' ),
					// The button under the card with a thin edge, filled on hover.
					'buttonstyle' => array( 'outline' ),
					'details'     => true,
					'motion'      => true,
					'hover'       => array(
						'magnetic',
						'spotlight',
						'reveal',
						'deck',
						'clothesline',
						'fan',
						'arc',
						'stage',
						'expand',
						'grow',
						'tiltrow',
						'parallax',
						'zoomin',
						'folder',
						'bookmark',
						'depth',
						'overlap',
						'roster',
						'unfold',
						'momentum',
						'wheel',
						'helix',
						'reel',
					),
					'hoveron'     => self::HOVER_TARGETS,
					'hovercard'   => array( 'lift', 'tilt', 'ring', 'torch' ),
					'hoverphoto'  => array( 'push', 'drift', 'glare', 'bloom', 'second' ),
					'hoverbutton' => array( 'bag', 'glow', 'sweep', 'spectrum', 'glass' ),
					// The second column count shoppers can switch to.
					'grid'        => array( '2', '3', '4', '5', '6' ),
					// How the cards move when the results change in place.
					'results'     => array( 'fade', 'rise', 'move' ),
					// Hairlines between the cards instead of the gap.
					'ruled'       => true,
					// Ruled cards: the column count from 600px to 1023px, and
					// a rule kept under the last row.
					'tablet'      => array( '2', '3', '4', '5' ),
					'ruledclose'  => true,
					'wash'        => true,
					// Ring settings: inside the card, square, full color.
					'ringinset'   => true,
					'ringsquare'  => true,
					'ringstrong'  => true,
					// Hovering anywhere on a card fills its button.
					'cardfill'    => true,
					// The carousel ends on part of the next card: a fifth,
					// a third or half of it.
					'peek'        => array( 'small', 'medium', 'large' ),
				),
				// Each hover look plays only where the target says, and not
				// on a card effect that already moves that part.
				'needs'   => array(
					// Details on the photo already puts the button there.
					'overlay'     => array(
						array( 'details', array( true ), false ),
					),
					'buttonlook'  => array(
						array( 'overlay', array( true ), true ),
						array( 'details', array( true ), false ),
					),
					// Only for the button under the card.
					'buttonstyle' => array(
						array( 'overlay', array( true ), false ),
						array( 'details', array( true ), false ),
					),
					// Roster lays the names out as its own list.
					'details'     => array(
						array( 'hover', array( 'roster' ), false ),
					),
					'hovercard'   => array(
						array( 'hoveron', array( 'card', 'all' ), true ),
						array( 'hover', self::CARD_MOVERS, false ),
					),
					'hoverphoto'  => array(
						array( 'hoveron', array( 'photo', 'all' ), true ),
						array( 'hover', self::PHOTO_CHANGERS, false ),
					),
					'hoverbutton' => array(
						array( 'hoveron', array( 'button', 'all' ), true ),
						array( 'hover', array( 'roster' ), false ),
					),
					'grid'        => array(
						array( 'hover', array( 'roster' ), false ),
					),
					'ruled'       => array(
						array( 'hover', array( 'roster' ), false ),
					),
					'tablet'      => self::RULED_NEEDS,
					'ruledclose'  => self::RULED_NEEDS,
					'ringinset'   => self::RING_NEEDS,
					'ringsquare'  => self::RING_NEEDS,
					'ringstrong'  => self::RING_NEEDS,
					'cardfill'    => array(
						array( 'hover', array( 'roster' ), false ),
					),
					'peek'        => array(
						array( 'hover', self::CAROUSEL_EFFECTS, false ),
					),
				),
				'preview' => true,
			),
			// The soft card draws its own edges, so the line and the
			// chevron wait for it to be off.
			'core/accordion'                              => array(
				'prefix'  => 'accordion',
				'options' => array(
					'soft' => true,
					'line' => array( 'draw' ),
					'icon' => array( 'chevron' ),
				),
				'needs'   => array(
					'line' => array(
						array( 'soft', array( true ), false ),
					),
					'icon' => array(
						array( 'soft', array( true ), false ),
					),
				),
				'preview' => true,
			),
			'core/query-pagination'                       => array(
				'prefix'  => 'pages',
				'options' => array(
					'look' => array( 'boxed', 'underline' ),
					'more' => array( 'button', 'fade' ),
				),
				'preview' => true,
			),
			// Hero counts: the number on its own, in brackets or with "products".
			'woocommerce/product-results-count'           => array(
				'prefix'  => 'count',
				'options' => array(
					'show'   => array( 'number', 'brackets', 'products' ),
					'look'   => array( 'pill', 'outline' ),
					'motion' => array( 'roll', 'pop' ),
				),
				'needs'   => array(
					'motion' => array( array( 'show', array( 'number', 'brackets', 'products' ), true ) ),
				),
				'preview' => true,
			),
			// Which orderings show, and a select big enough to tap.
			'woocommerce/catalog-sorting'                 => array(
				'prefix'  => 'sorting',
				'options' => array(
					'hidepopularity' => true,
					'hiderating'     => true,
					'hidedate'       => true,
					'hideprice'      => true,
					'hidepricedesc'  => true,
					'rated'          => true,
					'size'           => array( 'large' ),
				),
				'preview' => true,
			),
			'core/terms-query'                            => array(
				'prefix'  => 'terms',
				'options' => array(
					'current'  => true,
					'look'     => array( 'tabs', 'photos' ),
					'shape'    => array( 'circle', 'rounded', 'square', 'arch' ),
					'hover'    => array( 'ring', 'morph', 'turn', 'still' ),
					'tab'      => array( 'pill', 'dot', 'chip' ),
					// Pill and Chip tabs can wrap onto more rows instead of scrolling.
					'wrap'     => true,
					'entrance' => self::ENTRANCES,
				),
				'needs'   => array(
					'shape' => array(
						array( 'look', array( 'photos' ), true ),
					),
					'hover' => array(
						array( 'look', array( 'photos' ), true ),
					),
					'tab'   => array(
						array( 'look', array( 'tabs' ), true ),
					),
					'wrap'  => array(
						array( 'look', array( 'tabs' ), true ),
						array( 'tab', array( 'pill', 'chip' ), true ),
					),
				),
				'preview' => true,
			),
			// The entrance waits for a class the front script adds.
			'core/group'                                  => array(
				'prefix'  => 'group',
				'options' => array(
					'tint'     => true,
					'entrance' => self::ENTRANCES,
					'condense' => true,
					'turn'     => true,
				),
				'preview' => true,
			),
			// WooCommerce grays out and hides invalid chips itself.
			'woocommerce/add-to-cart-with-options-variation-selector-attribute' => array(
				'prefix'  => 'chips',
				'options' => array(
					'soldout'     => array( 'cross', 'blur' ),
					// Photo swatches (see PhotoSwatches): the look, then its
					// shape and size.
					'swatch'      => array( 'photos' ),
					'swatchshape' => array( 'round' ),
					'swatchsize'  => array( 'large' ),
				),
				'needs'   => array(
					'swatchshape' => array(
						array( 'swatch', array( 'photos' ), true ),
					),
					'swatchsize'  => array(
						array( 'swatch', array( 'photos' ), true ),
					),
				),
				'rows'    => true,
				'preview' => true,
			),
			'woocommerce/product-sale-badge'              => array(
				'prefix'  => 'badge',
				'options' => array(
					'shape'  => array( 'pill', 'circle', 'tag', 'ribbon' ),
					'corner' => array( 'top-left', 'top-right', 'bottom-left', 'bottom-right' ),
				),
				'preview' => true,
			),
			// Sold out only: the indicator hides on every other stock state,
			// unless the dot keeps them.
			'woocommerce/product-stock-indicator'         => array(
				'prefix'  => 'stock',
				'options' => array(
					'soldout' => array( 'pill', 'chip', 'glass' ),
					'corner'  => array( 'top-left', 'top-right', 'bottom-left', 'bottom-right' ),
					'grey'    => true,
					'dot'     => true,
				),
				// The corner only places the sold-out look.
				'needs'   => array(
					'corner' => array(
						array( 'soldout', array( 'pill', 'chip', 'glass' ), true ),
					),
				),
				'preview' => true,
			),
			'woocommerce/product-gallery-thumbnails'      => array(
				'prefix'  => 'thumbs',
				'options' => array(
					'shape' => array( 'rounded', 'circle' ),
				),
				'preview' => true,
			),
			// Same class as the core accordion, so both share one soft style.
			'woocommerce/accordion-group'                 => array(
				'prefix'  => 'accordion',
				'options' => array(
					'soft' => true,
				),
				'preview' => true,
			),
			'core/details'                                => array(
				'prefix'  => 'details',
				'options' => array(
					'soft' => true,
				),
				'preview' => true,
			),
			'woocommerce/product-reviews'                 => array(
				'prefix'  => 'reviews',
				'options' => array(
					'style' => array( 'cards', 'bubbles' ),
				),
				'preview' => true,
			),
			'woocommerce/product-specifications'          => array(
				'prefix'  => 'specs',
				'options' => array(
					'style'  => array( 'striped', 'cards' ),
					// A heading row above each group set in Purplish settings.
					'groups' => true,
				),
				// The editor draws the table itself, without the groups.
				'preview' => array( 'style' ),
			),
			// Only shows on an attribute with swatches, where WooCommerce hides the names.
			'woocommerce/product-filter-chips'            => array(
				'prefix'  => 'swatches',
				'options' => array(
					'names' => true,
				),
				'preview' => true,
			),
			// On the parent, the only block that holds both kinds of chips.
			'woocommerce/product-filters'                 => array(
				'prefix'  => 'filters',
				'options' => array(
					'chips'  => true,
					'hide'   => true,
					'layout' => array( 'bar' ),
					'hover'  => true,
					'open'   => array( 'grow', 'fold', 'cascade' ),
					// Chips and the phone filters button at least 44px tall.
					'tap'    => true,
				),
				'needs'   => array(
					// A bar has no sidebar to fold.
					'hide'  => array(
						array( 'layout', array( 'bar' ), false ),
					),
					// Only a bar's lists drop down.
					'hover' => array(
						array( 'layout', array( 'bar' ), true ),
					),
					'open'  => array(
						array( 'layout', array( 'bar' ), true ),
					),
				),
				'preview' => true,
			),
			'woocommerce/mini-cart'                       => array(
				'prefix'  => 'minicart',
				'options' => array(
					'pop' => true,
					'fly' => true,
				),
			),
			// The drawer's own block, in the Mini-Cart template part.
			'woocommerce/mini-cart-contents'              => array(
				'prefix'  => 'drawer',
				'options' => array(
					'spring'   => true,
					'rows'     => true,
					'photos'   => true,
					'meter'    => true,
					// No short description under each item's name.
					'hidedesc' => true,
				),
				'preview' => true,
			),
			// The class lands on the button itself, which is the block.
			'woocommerce/mini-cart-checkout-button-block' => array(
				'prefix'  => 'buybutton',
				'options' => self::BUY_BUTTON_LOOKS,
				'preview' => true,
			),
			// The photo is its own frame: core's lightbox measures its parent.
			'core/image'                                  => array(
				'prefix'  => 'image',
				'options' => array(
					'hover' => self::HOVER_STYLES,
				),
				'preview' => true,
			),
			'core/button'                                 => array(
				'prefix'  => 'button',
				'options' => array(
					'glow'     => true,
					'sweep'    => true,
					'glass'    => true,
					'spectrum' => true,
					'eyes'     => self::EYES,
				),
				'eyes'    => 'wp-block-button__link',
				'preview' => true,
			),
			// Shares the attribute with 1.0's page options, which give no class.
			'woocommerce/add-to-cart-with-options'        => array(
				'prefix'  => 'cart',
				'options' => array(
					'glass'      => true,
					'spectrum'   => true,
					'eyes'       => self::EYES,
					// The quantity box and the button at one taller height.
					'large'      => true,
					// A bar with the button at the foot of a phone screen.
					'sticky'     => true,
					// The same bar on wider screens, with the product photo.
					'stickydesk' => true,
					// Where the desktop bar sits; the foot without one.
					'stickyedge' => array( 'top' ),
					// Other products to tick under the button (Extras).
					'extras'     => true,
					// A second button that adds and goes to checkout (BuyNow).
					'buynow'     => true,
				),
				'needs'   => array(
					'stickydesk' => array(
						array( 'sticky', array( true ), true ),
					),
					'stickyedge' => array(
						array( 'sticky', array( true ), true ),
						array( 'stickydesk', array( true ), true ),
					),
				),
				'eyes'    => 'single_add_to_cart_button',
				'preview' => true,
			),
			'core/heading'                                => array(
				'prefix'  => 'heading',
				'options' => array(
					'reveal' => array( 'rise', 'focus', 'floor' ),
				),
			),
			'core/social-links'                           => array(
				'prefix'  => 'social',
				'options' => array(
					'look' => array( 'ring' ),
				),
				'preview' => true,
			),
			// Each column comes in on its own, so stacked columns on phones do too.
			'core/columns'                                => array(
				'prefix'  => 'columns',
				'options' => array(
					'entrance' => self::ENTRANCES,
				),
			),
			// Keep in view while the photos scroll; the class shares the
			// Columns stylesheet.
			'core/column'                                 => array(
				'prefix'  => 'columns',
				'options' => array(
					'keep' => true,
				),
				'preview' => true,
			),
			// Only the hover look shows in the editor; the scroll effects stay front end.
			'core/cover'                                  => array(
				'prefix'  => 'cover',
				'options' => array(
					'scroll'    => array( 'slowzoom', 'parallax', 'pill' ),
					'hover'     => array( 'push', 'tilt', 'lift', 'glare' ),
					'termphoto' => true,
				),
				'preview' => array( 'hover' ),
			),
			// Since WooCommerce 11.3 both style like a cover, so they take its looks.
			'woocommerce/featured-category'               => array(
				'prefix'  => 'cover',
				'options' => array(
					'scroll' => array( 'slowzoom', 'parallax', 'pill' ),
					'hover'  => array( 'push', 'tilt', 'lift', 'glare' ),
				),
				'preview' => array( 'hover' ),
			),
			'woocommerce/featured-product'                => array(
				'prefix'  => 'cover',
				'options' => array(
					'scroll' => array( 'slowzoom', 'parallax', 'pill' ),
					'hover'  => array( 'push', 'tilt', 'lift', 'glare' ),
				),
				'preview' => array( 'hover' ),
			),
			'woocommerce/order-confirmation-status'       => array(
				'prefix'  => 'thanks',
				'options' => array(
					'moment' => true,
				),
				'preview' => true,
			),
			'woocommerce/order-confirmation-summary'      => array(
				'prefix'  => 'summary',
				'options' => array(
					'receipt' => true,
				),
				'preview' => true,
			),
			// The total shows only while WooCommerce pins the button on phones.
			'woocommerce/proceed-to-checkout-block'       => array(
				'prefix'  => 'buybutton',
				'options' => self::BUY_BUTTON_LOOKS + array( 'total' => true ),
				'redrawn' => true,
				'preview' => true,
			),
			// Place Order alone gets the lock: it's the step where the card goes in.
			'woocommerce/checkout-actions-block'          => array(
				'prefix'  => 'buybutton',
				'options' => self::BUY_BUTTON_LOOKS + array( 'lock' => true ),
				'redrawn' => true,
				'preview' => true,
			),
			// `cart` is taken by Add to Cart + Options.
			'woocommerce/cart'                            => array(
				'prefix'  => 'cartpage',
				'options' => array(
					'rows'       => true,
					'photos'     => true,
					'sticky'     => true,
					'meter'      => true,
					// The meter at the top of the totals column instead of above the cart.
					'meterplace' => array( 'totals' ),
					// No short description under each item's name.
					'hidedesc'   => true,
				),
				'needs'   => array(
					'meterplace' => array(
						array( 'meter', array( true ), true ),
					),
				),
				'redrawn' => true,
				'preview' => true,
				'target'  => 'wp-block-woocommerce-filled-cart-block',
			),
			// React keeps the Checkout's own wrapper, so no `target`.
			'woocommerce/checkout'                        => array(
				'prefix'  => 'checkoutpage',
				'options' => array(
					'fields'  => array( 'soft', 'filled', 'underline' ),
					'focus'   => true,
					'summary' => true,
					'photos'  => true,
					'choices' => array( 'cards', 'list' ),
					'side'    => true,
					'cards'   => true,
					'steps'   => array( 'badges', 'timeline' ),
				),
				'redrawn' => true,
				'preview' => true,
			),
		);
	}

	/**
	 * Whether an effect stylesheet is needed on this page.
	 *
	 * @var bool
	 */
	private static $used = false;

	/**
	 * The color classes whose rule is already on the page.
	 *
	 * @var array<string, bool>
	 */
	private static $color_rules = array();

	/**
	 * Adds the hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'register_block_type_args', array( $this, 'add_attribute' ), 10, 2 );
		add_filter( 'render_block', array( $this, 'add_classes' ), 10, 2 );
		// After WooCommerce marks the collection's first tag as its own.
		add_filter( 'render_block_woocommerce/product-collection', array( $this, 'add_grid_switch' ), 20, 2 );
		add_filter( 'render_block_woocommerce/product-filters', array( $this, 'sticky_filters' ), 10, 2 );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_editor_styles' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_classic' ), 20 );
		add_filter( 'print_styles_array', array( $this, 'order_styles' ) );
		add_filter( 'body_class', array( $this, 'classic_body_classes' ) );
		add_filter( 'woocommerce_single_product_zoom_enabled', array( $this, 'classic_zoom' ) );
	}

	/**
	 * Turns off WooCommerce's hover zoom on classic galleries when a hover
	 * style is on: the two would move the same photo at once.
	 *
	 * @param bool $enabled Whether the zoom is on.
	 * @return bool
	 */
	public function classic_zoom( $enabled ) {
		foreach ( self::classic_classes() as $class ) {
			if ( 0 === strpos( $class, 'purplish-classic-gallery-hover-' ) ) {
				return false;
			}
		}
		return $enabled;
	}

	/**
	 * Lets each block save a `purplish` attribute, so the server keeps it.
	 *
	 * @param array  $args Block type arguments.
	 * @param string $name Block name.
	 * @return array
	 */
	public function add_attribute( $args, $name ) {
		if ( ! isset( self::blocks()[ $name ] ) ) {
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
	 * The options of blocks marked `preview`, for the editor script to work
	 * out the same classes as `classes_for()`.
	 *
	 * @return array<string, array{prefix: string, options: array<string, mixed>, legacy: array<string, string[]>, needs?: array<string, mixed>}>
	 */
	public static function preview_map() {
		$map = array();
		foreach ( self::blocks() as $name => $block ) {
			if ( empty( $block['preview'] ) ) {
				continue;
			}
			$options      = is_array( $block['preview'] ) ? array_intersect_key( $block['options'], array_flip( $block['preview'] ) ) : $block['options'];
			$map[ $name ] = array(
				'prefix'  => $block['prefix'],
				'options' => $options,
				'legacy'  => isset( $block['legacy'] ) ? $block['legacy'] : array(),
			);
			if ( isset( $block['needs'] ) ) {
				$map[ $name ]['needs'] = $block['needs'];
			}
		}
		return $map;
	}

	/**
	 * Loads the effect styles into the editor canvas, so blocks marked
	 * `preview` show their look there. The front scripts stay off.
	 *
	 * @return void
	 */
	public function enqueue_editor_styles() {
		if ( ! is_admin() ) {
			return;
		}

		$asset = include PURPLISH_DIR . 'build/effects.asset.php';
		self::style( self::HANDLE, 'style-effects', array(), $asset['version'] );
		foreach ( self::PARTS as $part ) {
			self::style( self::HANDLE . '-' . $part, 'style-effects-' . $part, array( self::HANDLE ), $asset['version'] );
		}

		// The Hide filters button's words, for its look in the editor.
		$label = str_replace( array( '\\', '"', '<', '>' ), '', wp_strip_all_tags( __( 'Hide filters', 'purplish' ), true ) );
		wp_add_inline_style( self::HANDLE, ':root{--purplish-filters-label:"' . $label . '";}' );
	}

	/**
	 * The wrapper classes for a block's saved options. Unknown options and
	 * values are ignored.
	 *
	 * @param string $name  Block name.
	 * @param mixed  $saved The block's `purplish` attribute.
	 * @return string[]
	 */
	public static function classes_for( $name, $saved ) {
		$blocks = self::blocks();
		return isset( $blocks[ $name ] ) ? self::classes_from( $blocks[ $name ], $saved ) : array();
	}

	/**
	 * The wrapper classes for saved options, from one entry shaped like
	 * those in `blocks()`. Unknown options and values are ignored.
	 *
	 * @since 1.4.2
	 *
	 * @param array $block An entry with `prefix`, `options` and optional `legacy` and `needs`.
	 * @param mixed $saved The saved options.
	 * @return string[]
	 */
	public static function classes_from( $block, $saved ) {
		if ( ! is_array( $saved ) ) {
			return array();
		}

		$legacy = isset( $block['legacy'] ) ? $block['legacy'] : array();
		foreach ( $legacy as $old => $now ) {
			if ( isset( $saved[ $old ] ) && true === $saved[ $old ] && ! isset( $saved[ $now[0] ] ) ) {
				$saved[ $now[0] ] = $now[1];
			}
		}

		$prefix  = 'purplish-' . $block['prefix'];
		$needs   = isset( $block['needs'] ) ? $block['needs'] : array();
		$classes = array();
		foreach ( $block['options'] as $option => $allowed ) {
			if ( ! isset( $saved[ $option ] ) || ( isset( $needs[ $option ] ) && ! self::needs_met( $needs[ $option ], $saved ) ) ) {
				continue;
			}
			if ( true === $allowed && true === $saved[ $option ] ) {
				$classes[] = $prefix . '-' . $option;
			} elseif ( is_array( $allowed ) && in_array( $saved[ $option ], $allowed, true ) ) {
				$classes[] = $prefix . '-' . $option . '-' . $saved[ $option ];
			}
		}

		if ( $classes ) {
			array_unshift( $classes, $prefix );
		}
		return $classes;
	}

	/**
	 * Whether the saved options meet an option's needs (see `blocks()`).
	 *
	 * @param array<int, array{0: string, 1: string[], 2: bool}> $needs The option's needs.
	 * @param array                                              $saved The block's saved options.
	 * @return bool
	 */
	public static function needs_met( $needs, $saved ) {
		foreach ( $needs as $need ) {
			$value = isset( $saved[ $need[0] ] ) ? $saved[ $need[0] ] : null;
			if ( in_array( $value, $need[1], true ) !== $need[2] ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Adds the option classes to the wrapper of a block that has Purplish
	 * options, and loads the effects.
	 *
	 * @param string $block_content Rendered block.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	public function add_classes( $block_content, $block ) {
		$name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
		if ( ! isset( self::blocks()[ $name ] ) || empty( $block['attrs']['purplish'] ) ) {
			return $block_content;
		}

		/**
		 * Filters the classes Purplish adds to a block's wrapper for its
		 * saved options.
		 *
		 * @since 1.1.0
		 *
		 * @param string[] $classes Class names.
		 * @param string   $name    Block name, such as `woocommerce/product-collection`.
		 * @param array    $saved   The block's saved Purplish options.
		 */
		$classes = apply_filters( 'purplish_block_classes', self::classes_for( $name, $block['attrs']['purplish'] ), $name, $block['attrs']['purplish'] );
		$classes = is_array( $classes ) ? array_filter( array_map( 'sanitize_html_class', array_filter( $classes, 'is_string' ) ) ) : array();
		if ( empty( $classes ) ) {
			return $block_content;
		}

		$rows  = ! empty( self::blocks()[ $name ]['rows'] );
		$query = $rows ? array( 'class_name' => 'wp-block-' . str_replace( '/', '-', $name ) ) : null;
		if ( ! empty( self::blocks()[ $name ]['target'] ) ) {
			$query = array( 'class_name' => self::blocks()[ $name ]['target'] );
		}
		$tags = new \WP_HTML_Tag_Processor( $block_content );
		if ( ! $tags->next_tag( $query ) ) {
			return $block_content;
		}

		// The collection's effect color, and readable text on it.
		$color = isset( $block['attrs']['purplish']['color'] ) ? sanitize_hex_color( (string) $block['attrs']['purplish']['color'] ) : '';
		self::enqueue( self::parts_for( $classes ) );
		if ( $color && ! empty( self::blocks()[ $name ]['redrawn'] ) ) {
			$classes[] = self::color_class( $color );
			$color     = '';
		}
		// The receipt slip takes the block's own background, and the block
		// lets go of it.
		$paper = in_array( 'purplish-summary-receipt', $classes, true ) ? self::paper( $block['attrs'] ) : '';
		if ( '' !== $paper ) {
			$classes[] = 'purplish-summary-paper';
		}
		do {
			foreach ( $classes as $class ) {
				$tags->add_class( $class );
			}
			if ( '' !== $paper ) {
				$style = trim( (string) $tags->get_attribute( 'style' ) );
				$tags->set_attribute( 'style', ( '' === $style ? '' : rtrim( $style, ';' ) . ';' ) . '--purplish-paper:' . $paper . ';' );
			}
			if ( $color ) {
				$style = trim( (string) $tags->get_attribute( 'style' ) );
				$style = ( '' === $style ? '' : rtrim( $style, ';' ) . ';' ) . '--purplish-effect:' . $color . ';--purplish-effect-on:' . \Purplish\Color\Contrast::on( $color ) . ';';
				$tags->set_attribute( 'style', $style );
			}
		} while ( $rows && $tags->next_tag( $query ) );

		$html = self::add_eyes( $tags->get_updated_html(), $name, $block['attrs']['purplish'] );
		if ( in_array( Extras::CLASS_NAME, $classes, true ) ) {
			$html = Extras::render( $html, $block['attrs']['purplish'] );
		}
		if ( in_array( BuyNow::CLASS_NAME, $classes, true ) ) {
			$html = BuyNow::render( $html, $block['attrs']['purplish'] );
		}
		if ( in_array( GroupedSpecs::CLASS_NAME, $classes, true ) ) {
			$html = GroupedSpecs::render( $html );
		}
		if ( in_array( 'purplish-cart-sticky', $classes, true ) ) {
			$html .= self::buy_bar( $classes );
		}
		if ( in_array( 'purplish-buybutton-total', $classes, true ) ) {
			$asset = include PURPLISH_DIR . 'build/total.asset.php';
			wp_enqueue_script( self::TOTAL_HANDLE, PURPLISH_URL . 'build/total.js', $asset['dependencies'], $asset['version'], array( 'strategy' => 'defer' ) );
		}
		if ( in_array( 'purplish-columns-keep', $classes, true ) ) {
			$asset = include PURPLISH_DIR . 'build/keep.asset.php';
			wp_enqueue_script( self::KEEP_HANDLE, PURPLISH_URL . 'build/keep.js', $asset['dependencies'], $asset['version'], array( 'strategy' => 'defer' ) );
		}
		if ( in_array( 'purplish-filters-layout-bar', $classes, true ) ) {
			self::enqueue_filters();
			$html = Markup::filter_toggles( $html );
		}
		return in_array( 'purplish-filters-hide', $classes, true ) ? self::add_filters_toggle( $html, $block['attrs'] ) : $html;
	}

	/**
	 * Prints the grid switch before Product Collection, hidden until the
	 * script moves it beside Sort by. It sits outside the block because
	 * WooCommerce redraws the block when a filter or a page changes. The
	 * small script after it puts back the shopper's choice before the grid
	 * draws, so the grid doesn't jump. Only a grid with its own column
	 * count, and a different one to switch to, gets it. It runs after
	 * WooCommerce's own filters, which put the collection's data on the
	 * first tag they find.
	 *
	 * @param string $html  Rendered block.
	 * @param array  $block Parsed block.
	 * @return string
	 */
	public function add_grid_switch( $html, $block ) {
		$attrs   = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
		$saved   = isset( $attrs['purplish'] ) ? $attrs['purplish'] : array();
		$columns = 0;
		foreach ( self::classes_for( 'woocommerce/product-collection', $saved ) as $class ) {
			if ( 0 === strpos( $class, 'purplish-cards-grid-' ) ) {
				$columns = (int) substr( $class, 20 );
			}
		}
		$layout = isset( $attrs['displayLayout'] ) && is_array( $attrs['displayLayout'] ) ? $attrs['displayLayout'] : array();
		$own    = isset( $layout['columns'] ) ? (int) $layout['columns'] : 0;
		if ( ! $columns || '' === trim( (string) $html ) || ! isset( $layout['type'] ) || 'flex' !== $layout['type'] || $own < 1 || $own === $columns ) {
			return $html;
		}

		$asset = include PURPLISH_DIR . 'build/grid.asset.php';
		wp_enqueue_script( self::GRID_HANDLE, PURPLISH_URL . 'build/grid.js', $asset['dependencies'], $asset['version'], array( 'strategy' => 'defer' ) );

		// Bigger cards first, with big squares; smaller cards after.
		$sizes = $own < $columns ? array(
			'own'   => $own,
			'other' => $columns,
		) : array(
			'other' => $columns,
			'own'   => $own,
		);
		$items = '';
		foreach ( $sizes as $size => $count ) {
			$big    = min( $own, $columns ) === $count;
			$label  = $big ? __( 'Larger cards', 'purplish' ) : __( 'Smaller cards', 'purplish' );
			$items .= '<button type="button" class="purplish-grid-switch__button" data-size="' . esc_attr( $size ) . '" aria-pressed="' . ( 'own' === $size ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $label ) . '" title="' . esc_attr( $label ) . '">' . self::grid_icon( $big ? 2 : 3 ) . '</button>';
		}

		$switch = '<div class="purplish-grid-switch" role="group" aria-label="' . esc_attr__( 'Card size', 'purplish' ) . '" hidden>' . $items . '</div>';
		$recall = wp_get_inline_script_tag( 'try{if("other"===sessionStorage.getItem(' . wp_json_encode( self::GRID_KEY ) . '))document.documentElement.dataset.purplishGrid="other"}catch(e){}' );

		return $switch . $recall . $html;
	}

	/**
	 * A square of squares, for a grid switch button.
	 *
	 * @param int $per_row Squares per row: 2 for big cards, 3 for small.
	 * @return string
	 */
	private static function grid_icon( $per_row ) {
		$size  = 2 === $per_row ? 6 : 3.6;
		$step  = 2 === $per_row ? 8 : 5.2;
		$cells = '';
		for ( $row = 0; $row < $per_row; $row++ ) {
			for ( $col = 0; $col < $per_row; $col++ ) {
				$cells .= sprintf( '<rect x="%s" y="%s" width="%s" height="%s" rx="0.6"/>', 1 + $col * $step, 1 + $row * $step, $size, $size );
			}
		}
		return '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">' . $cells . '</svg>';
	}

	/**
	 * Loads the filters script for a sticky Product Filters block, like the
	 * sidebar in the Atelier and Boutique shop patterns, so it can stay
	 * below a theme header that stays at the top of the window. It reads the
	 * block's saved setting, with or without Purplish options, so pages saved
	 * with older pattern markup are covered too.
	 *
	 * @param string $html  Rendered block.
	 * @param array  $block Parsed block.
	 * @return string
	 */
	public function sticky_filters( $html, $block ) {
		if ( isset( $block['attrs']['style']['position']['type'] ) && 'sticky' === $block['attrs']['style']['position']['type'] ) {
			self::enqueue_filters();
		}
		return $html;
	}

	/**
	 * Loads the script for the Product Filters options.
	 *
	 * @return void
	 */
	private static function enqueue_filters() {
		$asset = include PURPLISH_DIR . 'build/filters.asset.php';
		wp_enqueue_script( self::FILTERS_HANDLE, PURPLISH_URL . 'build/filters.js', $asset['dependencies'], $asset['version'], array( 'strategy' => 'defer' ) );
	}

	/**
	 * The sticky bar for Add to Cart + Options, printed hidden after the
	 * block: the product's name and price, and its photo when the bar shows
	 * on desktop too. The script adds a copy of the block's button, moves
	 * the bar to the end of the page and shows it once the block scrolls up
	 * out of view. The bar carries the block's other classes, so its button
	 * takes the same looks and the stylesheet knows where it sits.
	 *
	 * @param string[] $classes The block's Purplish classes.
	 * @return string
	 */
	public static function buy_bar( $classes ) {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;
		if ( ! $product ) {
			return '';
		}

		$asset = include PURPLISH_DIR . 'build/bar.asset.php';
		wp_enqueue_script( self::BAR_HANDLE, PURPLISH_URL . 'build/bar.js', $asset['dependencies'], $asset['version'], array( 'strategy' => 'defer' ) );

		$looks = array_diff( $classes, array( 'purplish-cart-sticky' ) );
		// The name beside it says what it is, so the photo has no alt text.
		$photo = in_array( 'purplish-cart-stickydesk', $classes, true ) ? $product->get_image(
			'woocommerce_gallery_thumbnail',
			array(
				'class'   => 'purplish-bar-photo',
				'alt'     => '',
				'loading' => 'lazy',
			)
		) : '';
		return sprintf(
			'<div class="%1$s" data-pick="%2$s" hidden>%3$s<div class="purplish-bar-text"><p class="purplish-bar-name">%4$s</p><div class="purplish-bar-price">%5$s</div></div></div>',
			esc_attr( implode( ' ', array_merge( array( 'purplish-bar' ), $looks ) ) ),
			esc_attr__( 'Select options', 'purplish' ),
			wp_kses_post( $photo ),
			esc_html( $product->get_name() ),
			wp_kses_post( $product->get_price_html() )
		);
	}

	/**
	 * Prints the Hide filters button before the Product Filters block,
	 * hidden until the script moves it above the products. It sits outside
	 * the block because WooCommerce redraws the block's insides when a
	 * filter changes. With the overlay on every screen there's no sidebar
	 * to fold, so the block stays as it is.
	 *
	 * @param string $html  Rendered block.
	 * @param array  $attrs The block's attributes.
	 * @return string
	 */
	private static function add_filters_toggle( $html, $attrs ) {
		if ( isset( $attrs['overlayMode'] ) && 'always' === $attrs['overlayMode'] ) {
			return $html;
		}

		self::enqueue_filters();

		$hide = __( 'Hide filters', 'purplish' );
		$knob = '<circle cx="%d" cy="%d" r="1.75" fill="currentColor"/>';
		$icon = '<svg class="purplish-filters-toggle__icon" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2 5h12M2 11h12" stroke="currentColor" stroke-width="1.2"/>' . sprintf( $knob, 10, 5 ) . sprintf( $knob, 6, 11 ) . '</svg>';

		return '<button type="button" class="purplish-filters-toggle" aria-expanded="true" data-hide="' . esc_attr( $hide ) . '" data-show="' . esc_attr__( 'Show filters', 'purplish' ) . '" hidden>' . $icon . '<span class="purplish-filters-toggle__text">' . esc_html( $hide ) . '</span></button>' . $html;
	}

	/**
	 * The class that carries an effect color on a block WooCommerce draws
	 * again in the browser, with its rule added to the effects stylesheet
	 * once per color.
	 *
	 * @param string $color A hex color from sanitize_hex_color().
	 * @return string
	 */
	private static function color_class( $color ) {
		$class = 'purplish-color-' . strtolower( substr( $color, 1 ) );
		if ( ! isset( self::$color_rules[ $class ] ) ) {
			self::$color_rules[ $class ] = true;
			wp_add_inline_style( self::HANDLE, '.' . $class . '{--purplish-effect:' . $color . ';--purplish-effect-on:' . \Purplish\Color\Contrast::on( $color ) . ';}' );
		}
		return $class;
	}

	/**
	 * Prints the googly eyes as the first thing inside the button, so the
	 * button has its full width before the script loads.
	 *
	 * @param string $html  Rendered block.
	 * @param string $name  Block name.
	 * @param mixed  $saved The block's `purplish` attribute.
	 * @return string
	 */
	private static function add_eyes( $html, $name, $saved ) {
		$blocks = self::blocks();
		if ( empty( $blocks[ $name ]['eyes'] ) || ! is_array( $saved ) || ! isset( $saved['eyes'] ) || ! in_array( $saved['eyes'], self::EYES, true ) ) {
			return $html;
		}

		self::enqueue( array( 'eyes' ) );
		$eye = '<span class="purplish-eye"></span>';
		return Markup::prepend_inside( $html, $blocks[ $name ]['eyes'], '<span class="purplish-eyes" aria-hidden="true">' . ( 'two' === $saved['eyes'] ? $eye . $eye : $eye ) . '</span>' );
	}

	/**
	 * A block's background from its color settings, as a CSS value: a
	 * palette color or gradient, or a custom one. '' when it has none, or
	 * when the custom value isn't safe CSS.
	 *
	 * @param array $attrs Block attributes.
	 * @return string
	 */
	public static function paper( $attrs ) {
		foreach ( array(
			'gradient'        => 'gradient',
			'backgroundColor' => 'color',
		) as $key => $preset ) {
			if ( ! empty( $attrs[ $key ] ) && is_string( $attrs[ $key ] ) ) {
				return 'var(--wp--preset--' . $preset . '--' . sanitize_key( $attrs[ $key ] ) . ')';
			}
		}
		foreach ( array( 'gradient', 'background' ) as $key ) {
			$value = isset( $attrs['style']['color'][ $key ] ) && is_string( $attrs['style']['color'][ $key ] ) ? trim( $attrs['style']['color'][ $key ] ) : '';
			if ( '' === $value ) {
				continue;
			}
			// A palette pick saved as `var:preset|color|slug`.
			if ( preg_match( '/^var:preset\|(color|gradient)\|([a-z0-9-]+)$/', $value, $match ) ) {
				return 'var(--wp--preset--' . $match[1] . '--' . $match[2] . ')';
			}
			$safe = safecss_filter_attr( 'background:' . $value );
			return ( '' !== $safe && false === strpbrk( $value, ';{}<>' ) ) ? $value : '';
		}
		return '';
	}

	/**
	 * The classic gallery classes from the saved settings, on classic themes.
	 *
	 * @return string[]
	 */
	public static function classic_classes() {
		if ( wp_is_block_theme() || ! is_product() ) {
			return array();
		}

		$saved   = get_option( \Purplish\Admin\Settings::OPTION, array() );
		$classes = array();
		foreach ( array( 'nothumbs', 'rounded' ) as $option ) {
			if ( is_array( $saved ) && isset( $saved[ 'gallery_' . $option ] ) && 'yes' === $saved[ 'gallery_' . $option ] ) {
				$classes[] = 'purplish-classic-gallery-' . $option;
			}
		}
		$hover = self::classic_hover( $saved );
		if ( '' !== $hover ) {
			$classes[] = 'purplish-classic-gallery-hover-' . $hover;
		}
		return $classes;
	}

	/**
	 * The classic hover style from the saved settings, or '' for none. A
	 * `gallery_tilt` saved before task 23 reads as the tilt until
	 * `gallery_hover` is saved.
	 *
	 * @param mixed $saved The saved settings.
	 * @return string
	 */
	public static function classic_hover( $saved ) {
		if ( ! is_array( $saved ) ) {
			return '';
		}
		if ( isset( $saved['gallery_hover'] ) ) {
			return in_array( $saved['gallery_hover'], self::HOVER_STYLES, true ) ? $saved['gallery_hover'] : '';
		}
		return isset( $saved['gallery_tilt'] ) && 'yes' === $saved['gallery_tilt'] ? 'tilt' : '';
	}

	/**
	 * Adds the classic gallery classes to the body.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function classic_body_classes( $classes ) {
		return array_merge( $classes, self::classic_classes() );
	}

	/**
	 * Loads the effects on classic product pages with a classic option on.
	 *
	 * @return void
	 */
	public function enqueue_classic() {
		if ( self::classic_classes() ) {
			self::enqueue( array( 'classic' ) );
		}
	}

	/**
	 * The effect stylesheets a block's wrapper classes need: a class such as
	 * `purplish-cards-hover-lift` needs the `cards` part.
	 *
	 * @param string[] $classes Class names.
	 * @return string[]
	 */
	public static function parts_for( $classes ) {
		$parts = array();
		foreach ( $classes as $class ) {
			if ( preg_match( '/^purplish-([a-z]+)/', $class, $match ) && in_array( $match[1], self::PARTS, true ) ) {
				$parts[ $match[1] ] = $match[1];
			}
		}
		return array_values( $parts );
	}

	/**
	 * Loads the shared effect styles and the script, once, and the parts
	 * asked for.
	 *
	 * @param string[] $parts Parts from PARTS, such as `cards`.
	 * @return void
	 */
	public static function enqueue( $parts = array() ) {
		$asset = include PURPLISH_DIR . 'build/effects.asset.php';
		if ( ! self::$used ) {
			self::$used = true;
			self::style( self::HANDLE, 'style-effects', array(), $asset['version'] );
			// Soft fills mix toward white unless the theme's page is dark.
			$ground = \Purplish\Color\Ground::dark();
			if ( '' !== $ground ) {
				wp_add_inline_style( self::HANDLE, ':root{--purplish-ground:' . $ground . ';}' );
			}
			wp_enqueue_script( self::HANDLE, PURPLISH_URL . 'build/effects.js', $asset['dependencies'], $asset['version'], array( 'strategy' => 'defer' ) );
			wp_set_script_translations( self::HANDLE, 'purplish' );
		}
		foreach ( array_intersect( self::PARTS, (array) $parts ) as $part ) {
			self::style( self::HANDLE . '-' . $part, 'style-effects-' . $part, array( self::HANDLE ), $asset['version'] );
		}
	}

	/**
	 * Enqueues one built stylesheet, with its right-to-left copy. The path
	 * lets WordPress print a small one inline, as it does block styles.
	 *
	 * @param string   $handle  Style handle.
	 * @param string   $file    File name in build/, without `.css`.
	 * @param string[] $deps    Handles it prints after.
	 * @param string   $version Build version.
	 * @return void
	 */
	private static function style( $handle, $file, $deps, $version ) {
		wp_enqueue_style( $handle, PURPLISH_URL . 'build/' . $file . '.css', $deps, $version );
		wp_style_add_data( $handle, 'rtl', 'replace' );
		wp_style_add_data( $handle, 'path', PURPLISH_DIR . 'build/' . $file . ( is_rtl() ? '-rtl' : '' ) . '.css' );
	}

	/**
	 * Prints the effect stylesheets together, at the first one's place, in
	 * PARTS order. They were one file, and a later rule can win over an
	 * earlier one of the same weight, so the order of blocks on the page
	 * mustn't change it.
	 *
	 * @param string[] $handles Style handles about to print.
	 * @return string[]
	 */
	public function order_styles( $handles ) {
		$rank = array( self::HANDLE => 0 );
		foreach ( self::PARTS as $i => $part ) {
			$rank[ self::HANDLE . '-' . $part ] = $i + 1;
		}
		$at   = 0;
		$ours = array();
		$rest = array();
		foreach ( (array) $handles as $handle ) {
			if ( ! isset( $rank[ $handle ] ) ) {
				$rest[] = $handle;
				continue;
			}
			$at     = $ours ? $at : count( $rest );
			$ours[] = $handle;
		}
		if ( count( $ours ) < 2 ) {
			return $handles;
		}
		usort( $ours, fn( $a, $b ) => $rank[ $a ] <=> $rank[ $b ] );
		array_splice( $rest, $at, 0, $ours );
		return $rest;
	}
}
