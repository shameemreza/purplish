/**
 * Turns every Wardrobe menu item on, and the tabs and arrow keys of each
 * department list. Without this script the item is a plain link to its
 * page, and a list that stays open is a column of links.
 */
import { department, wardrobe } from './menu';

document.querySelectorAll( '.wp-block-purplish-wardrobe' ).forEach( wardrobe );
document
	.querySelectorAll( '.purplish-wardrobe-department' )
	.forEach( department );
