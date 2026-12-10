/**
 * The Tab Bar block: tabs fixed to the bottom of the screen on phones. PHP
 * prints it, so nothing is saved.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';
import './style.css';

const icon = (
	<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden>
		<rect
			x="6.75"
			y="2.75"
			width="10.5"
			height="18.5"
			rx="2"
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
		/>
		<path
			d="M6.75 16.75h10.5M9.5 19h1M13.5 19h1"
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
			strokeLinecap="round"
		/>
	</svg>
);

registerBlockType( metadata.name, { icon, edit: Edit, save: () => null } );
