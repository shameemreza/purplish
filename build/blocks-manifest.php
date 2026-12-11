<?php
// This file is generated. Do not modify it manually.
return array(
	'category-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/category-list',
		'version' => '1.4.3',
		'title' => 'Category List',
		'category' => 'purplish',
		'parent' => array(
			'core/navigation',
			'core/navigation-submenu'
		),
		'description' => 'Your product categories as menu items. Goes inside a Navigation block or a Submenu, and new categories show up on their own.',
		'keywords' => array(
			'categories',
			'product categories',
			'menu',
			'submenu',
			'navigation',
			'shop'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'parent' => array(
				'type' => 'integer',
				'default' => 0
			),
			'depth' => array(
				'type' => 'integer',
				'default' => 1
			),
			'hideEmpty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'usesContext' => array(
			'textColor',
			'customTextColor',
			'backgroundColor',
			'customBackgroundColor',
			'overlayTextColor',
			'customOverlayTextColor',
			'overlayBackgroundColor',
			'customOverlayBackgroundColor',
			'fontSize',
			'customFontSize',
			'showSubmenuIcon',
			'maxNestingLevel',
			'openSubmenusOnClick',
			'submenuVisibility',
			'style'
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css'
	),
	'changing-room' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/changing-room',
		'version' => '1.3.0',
		'title' => 'Changing Room',
		'category' => 'purplish',
		'description' => 'A model stands between two rings of pieces. Visitors turn the rings, drag a piece onto the model or open it, and add the outfit to the cart.',
		'keywords' => array(
			'try on',
			'outfit',
			'mix and match',
			'styling',
			'products'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'heading' => array(
				'type' => 'string',
				'enum' => array(
					'off',
					'on'
				),
				'default' => 'off'
			),
			'headingText' => array(
				'type' => 'string',
				'default' => ''
			),
			'hint' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'tags' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'outfit' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'far' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'drawer' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'specs' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'about' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'wear' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'drag' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'wheel' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'swipe' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'notice' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'fly' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'look' => array(
				'type' => 'string',
				'enum' => array(
					'theme',
					'glow',
					'sweep',
					'glass',
					'spectrum'
				),
				'default' => 'theme'
			),
			'color' => array(
				'type' => 'string',
				'enum' => array(
					'last',
					'top',
					'bottom',
					'off'
				),
				'default' => 'last'
			),
			'area' => array(
				'type' => 'string',
				'enum' => array(
					'accents',
					'stage',
					'page'
				),
				'default' => 'accents'
			),
			'swap' => array(
				'type' => 'string',
				'enum' => array(
					'fade',
					'reveal',
					'none'
				),
				'default' => 'fade'
			),
			'topLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'bottomLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'photos' => array(
				'type' => 'object',
				'default' => array(
					
				)
			)
		),
		'allowedBlocks' => array(
			'purplish/changing-room-piece'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'changing-room-piece' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/changing-room-piece',
		'version' => '1.3.0',
		'title' => 'Piece',
		'category' => 'purplish',
		'parent' => array(
			'purplish/changing-room'
		),
		'description' => 'One piece in the Changing Room: a top or a bottom, its product and a flat cut-out image.',
		'textdomain' => 'purplish',
		'attributes' => array(
			'slot' => array(
				'type' => 'string',
				'enum' => array(
					'top',
					'bottom'
				),
				'default' => 'top'
			),
			'product' => array(
				'type' => 'number',
				'default' => 0
			),
			'id' => array(
				'type' => 'number',
				'default' => 0
			),
			'url' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'lock' => false
		)
	),
	'color-dots' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/color-dots',
		'version' => '1.3.0',
		'title' => 'Color Dots',
		'category' => 'purplish',
		'description' => 'Shows the colors a product comes in, as small dots or swatches on product cards. Colors come from the color attribute or the Purplish page color of each variation. A dot can swap the card photo to that color.',
		'keywords' => array(
			'swatches',
			'colors',
			'variations',
			'colorways'
		),
		'textdomain' => 'purplish',
		'ancestor' => array(
			'woocommerce/product-template',
			'core/post-template',
			'woocommerce/single-product'
		),
		'usesContext' => array(
			'postId',
			'postType'
		),
		'attributes' => array(
			'look' => array(
				'type' => 'string',
				'enum' => array(
					'dots',
					'swatches'
				),
				'default' => 'dots'
			),
			'limit' => array(
				'type' => 'number',
				'default' => 4
			),
			'single' => array(
				'type' => 'boolean',
				'default' => false
			),
			'swap' => array(
				'type' => 'string',
				'enum' => array(
					'off',
					'hover',
					'tap'
				),
				'default' => 'off'
			),
			'motion' => array(
				'type' => 'string',
				'enum' => array(
					'fade',
					'wipe',
					'slide'
				),
				'default' => 'fade'
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'color' => array(
				'background' => false,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'interactivity' => array(
				'clientNavigation' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'look' => 'dots'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'delivery-line' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/delivery-line',
		'version' => '1.4.0',
		'title' => 'Delivery Line',
		'category' => 'purplish',
		'description' => 'When an order arrives, as a date or as a list of shipping methods with their price and delivery time, with the returns policy and a pickup line when Local pickup is on. The dates come from WooCommerce > Settings > Shipping > Delivery dates.',
		'keywords' => array(
			'delivery',
			'shipping',
			'arrives',
			'returns',
			'pickup',
			'cut-off',
			'methods',
			'rates'
		),
		'textdomain' => 'purplish',
		'usesContext' => array(
			'postId',
			'postType'
		),
		'attributes' => array(
			'look' => array(
				'type' => 'string',
				'enum' => array(
					'lines',
					'methods'
				),
				'default' => 'lines'
			),
			'date' => array(
				'type' => 'boolean',
				'default' => true
			),
			'range' => array(
				'type' => 'string',
				'enum' => array(
					'latest',
					'range'
				),
				'default' => 'latest'
			),
			'countdown' => array(
				'type' => 'boolean',
				'default' => true
			),
			'returns' => array(
				'type' => 'boolean',
				'default' => true
			),
			'link' => array(
				'type' => 'boolean',
				'default' => true
			),
			'pickup' => array(
				'type' => 'boolean',
				'default' => true
			),
			'icons' => array(
				'type' => 'boolean',
				'default' => true
			),
			'format' => array(
				'type' => 'string',
				'enum' => array(
					'short',
					'site'
				),
				'default' => 'short'
			),
			'purplishHooked' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Lines',
				'isDefault' => true
			),
			array(
				'name' => 'boxed',
				'label' => 'Boxed'
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			),
			'interactivity' => array(
				'clientNavigation' => true
			)
		),
		'example' => array(
			'attributes' => array(
				
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'escalator' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/escalator',
		'version' => '1.3.2',
		'title' => 'Escalator',
		'category' => 'purplish',
		'description' => 'Photos or products ride two or three columns that move in opposite directions, like the up and down escalators in a department store.',
		'keywords' => array(
			'hero',
			'products',
			'photos',
			'gallery',
			'marquee'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'products',
					'photos'
				),
				'default' => 'products'
			),
			'query' => array(
				'type' => 'string',
				'enum' => array(
					'newest',
					'best',
					'sale',
					'featured',
					'category'
				),
				'default' => 'newest'
			),
			'category' => array(
				'type' => 'integer',
				'default' => 0
			),
			'images' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				)
			),
			'count' => array(
				'type' => 'integer',
				'default' => 9
			),
			'columns' => array(
				'type' => 'integer',
				'enum' => array(
					2,
					3
				),
				'default' => 3
			),
			'speed' => array(
				'type' => 'string',
				'enum' => array(
					'medium',
					'slow',
					'fast'
				),
				'default' => 'medium'
			),
			'height' => array(
				'type' => 'integer',
				'default' => 560
			),
			'details' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'hover' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'ring',
					'lift',
					'sweep',
					'push'
				),
				'default' => 'none'
			),
			'cart' => array(
				'type' => 'string',
				'enum' => array(
					'off',
					'filled',
					'glass',
					'sweep',
					'spectrum'
				),
				'default' => 'off'
			),
			'color' => array(
				'type' => 'string'
			),
			'radius' => array(
				'type' => 'integer'
			)
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'hanging-rail' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/hanging-rail',
		'version' => '1.1.0',
		'title' => 'Hanging Rail',
		'category' => 'purplish',
		'description' => 'Products hang from clips on a rope and slide along it as the page scrolls.',
		'keywords' => array(
			'products',
			'carousel',
			'clothesline',
			'scroll'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'clip' => array(
				'type' => 'string',
				'enum' => array(
					'peg',
					'binder',
					'tape'
				),
				'default' => 'peg'
			),
			'sag' => array(
				'type' => 'string',
				'enum' => array(
					'little',
					'more'
				),
				'default' => 'little'
			),
			'length' => array(
				'type' => 'string',
				'enum' => array(
					'short',
					'medium',
					'long'
				),
				'default' => 'medium'
			)
		),
		'allowedBlocks' => array(
			'woocommerce/product-collection',
			'core/heading',
			'core/paragraph'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				),
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'matching-extras' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/matching-extras',
		'version' => '1.4.0',
		'title' => 'Matching Extras',
		'category' => 'purplish',
		'description' => 'Other products with a checkbox, added to the cart with the product on the same click. Goes in an Add to Cart part, under the buy button. Only simple products in stock show.',
		'keywords' => array(
			'extras',
			'add-ons',
			'cross-sells',
			'bundle',
			'upsell'
		),
		'textdomain' => 'purplish',
		'usesContext' => array(
			'postId',
			'postType'
		),
		'attributes' => array(
			'options' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'purplishHooked' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				
			)
		),
		'editorScript' => 'file:./index.js'
	),
	'runway' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/runway',
		'version' => '1.1.0',
		'title' => 'Runway',
		'category' => 'purplish',
		'description' => 'Product photos stand in a line that fades into the distance, and visitors walk it look by look beside the product cards.',
		'keywords' => array(
			'products',
			'lookbook',
			'gallery',
			'collection'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'looks' => array(
				'type' => 'string',
				'enum' => array(
					'all',
					'featured'
				),
				'default' => 'all'
			),
			'shape' => array(
				'type' => 'string',
				'enum' => array(
					'framed',
					'cutout'
				),
				'default' => 'framed'
			),
			'number' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'fly' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			)
		),
		'allowedBlocks' => array(
			'woocommerce/product-collection',
			'core/heading',
			'core/paragraph'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'scroll-lookbook' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/scroll-lookbook',
		'version' => '1.1.0',
		'title' => 'Scroll Lookbook',
		'category' => 'purplish',
		'description' => 'Videos or photos play as visitors scroll, and at each stop that product\'s card slides in with add to cart.',
		'keywords' => array(
			'products',
			'lookbook',
			'video',
			'cover',
			'film'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'chapters' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'timecode' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'off'
			),
			'length' => array(
				'type' => 'string',
				'enum' => array(
					'short',
					'medium',
					'long'
				),
				'default' => 'medium'
			)
		),
		'allowedBlocks' => array(
			'core/cover',
			'woocommerce/product-collection',
			'core/group'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'shelf-tag' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/shelf-tag',
		'version' => '1.4.3',
		'title' => 'Shelf Tag',
		'category' => 'purplish',
		'description' => 'A small tag on product cards, such as New arrival, Best seller or a campaign. It shows only on the products its rule matches, and sits on the photo inside the Product Image block.',
		'keywords' => array(
			'badge',
			'label',
			'ribbon',
			'campaign',
			'new',
			'best seller',
			'featured',
			'sale',
			'shipping'
		),
		'textdomain' => 'purplish',
		'ancestor' => array(
			'woocommerce/product-template',
			'core/post-template',
			'woocommerce/single-product'
		),
		'usesContext' => array(
			'postId',
			'postType'
		),
		'attributes' => array(
			'rule' => array(
				'type' => 'string',
				'enum' => array(
					'bestseller',
					'new',
					'featured',
					'tag',
					'category',
					'sale',
					'shipping',
					'all'
				),
				'default' => 'bestseller'
			),
			'top' => array(
				'type' => 'number',
				'default' => 8
			),
			'days' => array(
				'type' => 'number',
				'default' => 30
			),
			'term' => array(
				'type' => 'number',
				'default' => 0
			),
			'classes' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'number'
				),
				'default' => array(
					
				)
			),
			'from' => array(
				'type' => 'string',
				'default' => ''
			),
			'until' => array(
				'type' => 'string',
				'default' => ''
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'look' => array(
				'type' => 'string',
				'enum' => array(
					'chip',
					'pill',
					'glass',
					'ribbon',
					'image'
				),
				'default' => 'chip'
			),
			'corner' => array(
				'type' => 'string',
				'enum' => array(
					'top-right',
					'top-left',
					'bottom-left',
					'bottom-right'
				),
				'default' => 'top-right'
			),
			'shine' => array(
				'type' => 'boolean',
				'default' => false
			),
			'imageId' => array(
				'type' => 'number',
				'default' => 0
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => ''
			),
			'size' => array(
				'type' => 'string',
				'enum' => array(
					'm',
					's',
					'l'
				),
				'default' => 'm'
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalFontWeight' => true,
				'__experimentalLetterSpacing' => true,
				'__experimentalTextTransform' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			),
			'shadow' => true,
			'interactivity' => array(
				'clientNavigation' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'rule' => 'bestseller'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'showfloor' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/showfloor',
		'version' => '1.3.0',
		'title' => 'Showfloor',
		'category' => 'purplish',
		'description' => 'Cut-out looks stand on a turning floor. Visitors turn it, open a look and add its pieces to the cart.',
		'keywords' => array(
			'shop the look',
			'lookbook',
			'hero',
			'outfit',
			'products'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'shape' => array(
				'type' => 'string',
				'enum' => array(
					'oval',
					'flat'
				),
				'default' => 'oval'
			),
			'depth' => array(
				'type' => 'string',
				'enum' => array(
					'subtle',
					'strong',
					'off'
				),
				'default' => 'subtle'
			),
			'start' => array(
				'type' => 'string',
				'enum' => array(
					'floor',
					'grid'
				),
				'default' => 'floor'
			),
			'autoplay' => array(
				'type' => 'string',
				'enum' => array(
					'off',
					'on'
				),
				'default' => 'off'
			),
			'speed' => array(
				'type' => 'number',
				'default' => 4
			),
			'pause' => array(
				'type' => 'string',
				'enum' => array(
					'ring',
					'plain',
					'off'
				),
				'default' => 'ring'
			),
			'phone' => array(
				'type' => 'string',
				'enum' => array(
					'row',
					'ring'
				),
				'default' => 'row'
			),
			'toggle' => array(
				'type' => 'string',
				'enum' => array(
					'both',
					'icons',
					'text',
					'off'
				),
				'default' => 'both'
			),
			'arrows' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'cursor' => array(
				'type' => 'string',
				'enum' => array(
					'label',
					'ring',
					'off'
				),
				'default' => 'label'
			),
			'list' => array(
				'type' => 'string',
				'enum' => array(
					'both',
					'faces',
					'names',
					'numbers',
					'off'
				),
				'default' => 'both'
			),
			'shop' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'shopText' => array(
				'type' => 'string',
				'default' => ''
			),
			'add' => array(
				'type' => 'string',
				'enum' => array(
					'text',
					'icon'
				),
				'default' => 'text'
			),
			'total' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'whole' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			),
			'hover' => array(
				'type' => 'string',
				'enum' => array(
					'lift',
					'spotlight',
					'peek',
					'none'
				),
				'default' => 'lift'
			),
			'close' => array(
				'type' => 'string',
				'enum' => array(
					'both',
					'icon',
					'text'
				),
				'default' => 'both'
			),
			'marks' => array(
				'type' => 'string',
				'enum' => array(
					'highlight',
					'add'
				),
				'default' => 'highlight'
			),
			'fly' => array(
				'type' => 'string',
				'enum' => array(
					'on',
					'off'
				),
				'default' => 'on'
			)
		),
		'allowedBlocks' => array(
			'purplish/showfloor-look'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'showfloor-look' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/showfloor-look',
		'version' => '1.3.0',
		'title' => 'Look',
		'category' => 'purplish',
		'parent' => array(
			'purplish/showfloor'
		),
		'description' => 'One look on the Showfloor: a cut-out image, a name, a short line and the products in it.',
		'textdomain' => 'purplish',
		'attributes' => array(
			'id' => array(
				'type' => 'number',
				'default' => 0
			),
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'name' => array(
				'type' => 'string',
				'default' => ''
			),
			'line' => array(
				'type' => 'string',
				'default' => ''
			),
			'products' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'number'
				),
				'default' => array(
					
				)
			),
			'marks' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'face' => array(
				'type' => 'object',
				'default' => array(
					'x' => 0.5,
					'y' => 0.07
				)
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'lock' => false
		)
	),
	'size-chart' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/size-chart',
		'version' => '1.4.0',
		'title' => 'Size Chart',
		'category' => 'purplish',
		'description' => 'A size chart with a cm/in switch and How to measure notes. In a chart pattern it holds its own sizes; on the product page it shows each product\'s chart and fit note.',
		'keywords' => array(
			'size',
			'fit',
			'measurements',
			'size guide',
			'table'
		),
		'textdomain' => 'purplish',
		'usesContext' => array(
			'postId',
			'postType'
		),
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'own',
					'product'
				),
				'default' => 'own'
			),
			'columns' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'rows' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'unit' => array(
				'type' => 'string',
				'enum' => array(
					'cm',
					'in'
				),
				'default' => 'cm'
			),
			'switch' => array(
				'type' => 'boolean',
				'default' => true
			),
			'fitnote' => array(
				'type' => 'boolean',
				'default' => true
			),
			'pick' => array(
				'type' => 'boolean',
				'default' => true
			),
			'figure' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'none',
					'top',
					'bottom'
				),
				'default' => 'auto'
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Lines',
				'isDefault' => true
			),
			array(
				'name' => 'striped',
				'label' => 'Striped'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'source' => 'product'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'story-deck' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/story-deck',
		'version' => '1.1.0',
		'title' => 'Story Deck',
		'category' => 'purplish',
		'description' => 'Customer stories on a deck of cards that visitors flick through.',
		'keywords' => array(
			'testimonials',
			'reviews',
			'quotes',
			'cards'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'side' => array(
				'type' => 'string',
				'enum' => array(
					'left',
					'right'
				),
				'default' => 'left'
			),
			'shape' => array(
				'type' => 'string',
				'enum' => array(
					'rounded',
					'square'
				),
				'default' => 'rounded'
			),
			'fan' => array(
				'type' => 'string',
				'enum' => array(
					'fanned',
					'flat'
				),
				'default' => 'fanned'
			)
		),
		'allowedBlocks' => array(
			'core/group'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				),
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'tab-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/tab-bar',
		'version' => '1.4.3',
		'title' => 'Tab Bar',
		'category' => 'purplish',
		'description' => 'A row of tabs fixed to the bottom of the screen on phones: Shop, Search, Account, Cart, Menu and Filters, plus your own links. Put it in the Footer template part so every page has it.',
		'keywords' => array(
			'tab bar',
			'bottom bar',
			'phone',
			'mobile',
			'navigation',
			'cart',
			'menu',
			'app'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'tabs' => array(
				'type' => 'array',
				'default' => array(
					array(
						'type' => 'shop'
					),
					array(
						'type' => 'filters'
					),
					array(
						'type' => 'search'
					),
					array(
						'type' => 'account'
					),
					array(
						'type' => 'cart'
					),
					array(
						'type' => 'menu'
					)
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'labels' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'reusable' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true
			),
			'interactivity' => array(
				'clientNavigation' => true
			)
		),
		'example' => array(
			'attributes' => array(
				
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css'
	),
	'wardrobe' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'purplish/wardrobe',
		'version' => '1.3.0',
		'title' => 'Wardrobe',
		'category' => 'purplish',
		'parent' => array(
			'core/navigation',
			'purplish/wardrobe'
		),
		'description' => 'A menu item that opens a big panel of blocks, or a department list whose rows each open a panel to the side. Goes inside the Navigation block.',
		'keywords' => array(
			'mega menu',
			'dropdown',
			'menu panel',
			'submenu',
			'navigation',
			'department menu',
			'all categories'
		),
		'textdomain' => 'purplish',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'role' => 'content',
				'default' => ''
			),
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'width' => array(
				'type' => 'string',
				'enum' => array(
					'wide',
					'content',
					'full'
				),
				'default' => 'wide'
			),
			'look' => array(
				'type' => 'string',
				'enum' => array(
					'card',
					'flat'
				),
				'default' => 'card'
			),
			'mode' => array(
				'type' => 'string',
				'enum' => array(
					'panel',
					'department'
				),
				'default' => 'panel'
			),
			'stay' => array(
				'type' => 'boolean',
				'default' => false
			),
			'rail' => array(
				'type' => 'boolean',
				'default' => false
			),
			'icon' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'providesContext' => array(
			'purplish/wardrobeMode' => 'mode'
		),
		'usesContext' => array(
			'submenuVisibility',
			'openSubmenusOnClick',
			'showSubmenuIcon',
			'purplish/wardrobeMode'
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css',
		'variations' => array(
			array(
				'name' => 'department',
				'title' => 'Department menu',
				'description' => 'An "All categories" button with a list of departments. Each row opens its own panel to the side.',
				'keywords' => array(
					'all categories',
					'departments',
					'vertical menu'
				),
				'attributes' => array(
					'mode' => 'department'
				),
				'isActive' => array(
					'mode'
				),
				'example' => array(
					'viewportWidth' => 400,
					'attributes' => array(
						'mode' => 'department',
						'label' => 'All categories',
						'stay' => true
					),
					'innerBlocks' => array(
						array(
							'name' => 'purplish/wardrobe',
							'attributes' => array(
								'label' => 'New in',
								'icon' => 'star'
							)
						),
						array(
							'name' => 'purplish/wardrobe',
							'attributes' => array(
								'label' => 'Coats',
								'icon' => 'shirt'
							)
						),
						array(
							'name' => 'purplish/wardrobe',
							'attributes' => array(
								'label' => 'Knitwear',
								'icon' => 'leaf'
							)
						),
						array(
							'name' => 'purplish/wardrobe',
							'attributes' => array(
								'label' => 'Gifts',
								'icon' => 'gift'
							)
						)
					)
				),
				'scope' => array(
					'inserter',
					'block'
				)
			)
		)
	)
);
