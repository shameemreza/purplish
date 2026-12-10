/**
 * The icons a department row can take, in the order the block panel lists
 * them. PHP draws them; Wardrobe::ICONS holds the same names.
 */
import { __ } from '@wordpress/i18n';

export const ICONS = [
	'grid',
	'star',
	'tag',
	'gift',
	'shirt',
	'bolt',
	'plug',
	'bulb',
	'home',
	'phone',
	'laptop',
	'tv',
	'speaker',
	'camera',
	'watch',
	'game',
	'tool',
	'leaf',
];

/**
 * Each icon's name for the block panel.
 *
 * @return {Object<string, string>} Names by icon.
 */
export const iconNames = () => ( {
	grid: __( 'Grid', 'purplish' ),
	star: __( 'Star', 'purplish' ),
	tag: __( 'Tag', 'purplish' ),
	gift: __( 'Gift', 'purplish' ),
	shirt: __( 'Shirt', 'purplish' ),
	bolt: __( 'Bolt', 'purplish' ),
	plug: __( 'Plug', 'purplish' ),
	bulb: __( 'Light bulb', 'purplish' ),
	home: __( 'Home', 'purplish' ),
	phone: __( 'Phone', 'purplish' ),
	laptop: __( 'Laptop', 'purplish' ),
	tv: __( 'TV', 'purplish' ),
	speaker: __( 'Speaker', 'purplish' ),
	camera: __( 'Camera', 'purplish' ),
	watch: __( 'Watch', 'purplish' ),
	game: __( 'Game controller', 'purplish' ),
	tool: __( 'Tool', 'purplish' ),
	leaf: __( 'Leaf', 'purplish' ),
} );
