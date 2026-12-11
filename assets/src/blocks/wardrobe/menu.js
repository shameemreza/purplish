/**
 * One Wardrobe menu item on the page. The label button opens and closes the
 * panel; with the Navigation set to open submenus on hover, a mouse resting
 * on the item opens it too. Escape, a click outside and focus leaving the
 * item close it, and only one panel is open at a time: one menu item, and
 * one row in each department list. Where the button is hidden (phones and
 * the Navigation overlay show the plain link), nothing opens. A department
 * list on a phone shows its rows as accordions, so hover leaves them be.
 */
import { place } from './place';

export const OPEN_DELAY = 120;
export const CLOSE_DELAY = 220;

const openIn = new WeakMap();

/**
 * Whether the item sits in a department list shown as a phone menu, where
 * rows open in place. The stylesheet says so with a custom property, since
 * the list also stacks inside the Navigation overlay at any width.
 *
 * @param {HTMLElement} item A Wardrobe menu item.
 * @return {boolean} True on a phone list.
 */
export const stacked = ( item ) =>
	'1' ===
	item.ownerDocument.defaultView
		.getComputedStyle( item )
		.getPropertyValue( '--purplish-wardrobe-stacked' )
		.trim();

/**
 * Turns one item on.
 *
 * @param {HTMLElement} item The Wardrobe menu item.
 * @return {?Object} open( bool ) and the panel, or null without a panel.
 */
export function wardrobe( item ) {
	const toggle = item.querySelector( ':scope > .purplish-wardrobe-toggle' );
	const panel = item.querySelector( ':scope > .purplish-wardrobe-panel' );
	if ( ! toggle || ! panel ) {
		return null;
	}

	const doc = item.ownerDocument;
	const view = doc.defaultView;
	const group =
		item.parentElement?.closest( '.purplish-wardrobe-rows' ) || doc;
	let timer;
	let byHover = false;

	const usable = () => 'none' !== view.getComputedStyle( toggle ).display;

	const open = ( state ) => {
		clearTimeout( timer );
		if ( state === ! panel.hidden || ( state && ! usable() ) ) {
			return;
		}
		if ( state ) {
			openIn.get( group )?.( false );
			panel.hidden = false;
			place( item, panel );
			openIn.set( group, open );
		} else {
			panel.hidden = true;
			byHover = false;
			if ( openIn.get( group ) === open ) {
				openIn.delete( group );
			}
			// A department list closing closes its open row too.
			const rows = panel.querySelector( '.purplish-wardrobe-rows' );
			if ( rows ) {
				openIn.get( rows )?.( false );
			}
		}
		toggle.setAttribute( 'aria-expanded', String( state ) );
		item.classList.toggle( 'is-open', state );
	};

	const later = ( state, wait ) => {
		clearTimeout( timer );
		timer = setTimeout( () => {
			open( state );
			byHover = state;
		}, wait );
	};

	// A click right after the hover opened the panel keeps it open.
	toggle.addEventListener( 'click', () => {
		const state = byHover || panel.hidden;
		byHover = false;
		open( state );
	} );

	if ( 'hover' === item.dataset.open ) {
		item.addEventListener( 'pointerenter', ( event ) => {
			if ( 'mouse' !== event.pointerType || stacked( item ) ) {
				return;
			}
			if ( panel.hidden ) {
				later( true, OPEN_DELAY );
			} else {
				clearTimeout( timer );
			}
		} );
		item.addEventListener( 'pointerleave', ( event ) => {
			if ( 'mouse' === event.pointerType && ! stacked( item ) ) {
				later( false, CLOSE_DELAY );
			}
		} );
	}

	doc.addEventListener( 'keydown', ( event ) => {
		if ( 'Escape' === event.key && ! panel.hidden ) {
			const inside = item.contains( doc.activeElement );
			open( false );
			if ( inside ) {
				toggle.focus();
			}
		}
	} );
	doc.addEventListener( 'click', ( event ) => {
		if ( ! item.contains( event.target ) ) {
			open( false );
		}
	} );
	item.addEventListener( 'focusout', ( event ) => {
		if ( event.relatedTarget && ! item.contains( event.relatedTarget ) ) {
			open( false );
		}
	} );
	view.addEventListener( 'resize', () => {
		if ( ! panel.hidden ) {
			return usable() ? place( item, panel ) : open( false );
		}
	} );

	// The server marks panel photos lazy so a closed panel downloads
	// nothing. A pointer or focus on the item starts them early, during
	// the open delay, so they're there when the panel opens.
	const warm = () => {
		if ( usable() ) {
			panel
				.querySelectorAll( 'img[loading="lazy"]' )
				.forEach( ( img ) => img.setAttribute( 'loading', 'eager' ) );
		}
	};
	item.addEventListener( 'pointerenter', warm, { once: true } );
	item.addEventListener( 'focusin', warm, { once: true } );

	looks( panel );
	item.classList.add( 'is-ready' );
	return { open, panel };
}

/**
 * With more than one look card in the panel, the card that matches the
 * link under the pointer or in focus shows: the first link's card, the
 * second link's card, and so on. Links past the last card keep the card
 * that shows. Tab moving into a card shows that card, so every card's own
 * links can be reached from the keyboard.
 *
 * @param {HTMLElement} panel The panel.
 */
export function looks( panel ) {
	const cards = panel.querySelectorAll( '.purplish-wardrobe-look' );
	if ( cards.length < 2 ) {
		return;
	}
	const show = ( index ) =>
		cards.forEach( ( card, at ) =>
			card.classList.toggle( 'is-shown', at === index )
		);
	panel
		.querySelectorAll( '.purplish-wardrobe-links a' )
		.forEach( ( link, index ) => {
			if ( index < cards.length ) {
				link.addEventListener( 'pointerenter', () => show( index ) );
				link.addEventListener( 'focus', () => show( index ) );
			}
		} );
	cards.forEach( ( card, index ) =>
		card.addEventListener( 'focusin', () => show( index ) )
	);
	show( 0 );
}

/**
 * The parts of a department list beyond its rows: the Categories and Menu
 * tabs a phone shows when the Navigation holds other items, and arrow keys
 * between rows. Up and Down move between rows, Home and End go to the
 * first and last, Right opens the row's panel and moves into it, and Left
 * in a panel goes back to its row.
 *
 * @param {HTMLElement} item The department menu item.
 * @return {?Object} show( tab ), or null without rows.
 */
export function department( item ) {
	const rows = item.querySelector( '.purplish-wardrobe-rows' );
	if ( ! rows ) {
		return null;
	}
	const view = item.ownerDocument.defaultView;
	const tabs = item.querySelectorAll(
		':scope > .purplish-wardrobe-tabs > .purplish-wardrobe-tab'
	);

	// The tabs only show with other items in the Navigation to switch to.
	if ( tabs.length && item.parentElement?.children.length > 1 ) {
		item.classList.add( 'is-tabbed' );
	}
	const show = ( name ) => {
		tabs.forEach( ( tab ) =>
			tab.setAttribute(
				'aria-pressed',
				String( name === tab.dataset.tab )
			)
		);
		item.classList.toggle( 'is-tab-menu', 'menu' === name );
	};
	tabs.forEach( ( tab ) =>
		tab.addEventListener( 'click', () => show( tab.dataset.tab ) )
	);

	const shown = ( element ) =>
		element && 'none' !== view.getComputedStyle( element ).display;
	const heads = () =>
		[ ...rows.children ]
			.map( ( row ) =>
				[
					...row.querySelectorAll(
						':scope > .purplish-wardrobe-toggle, :scope > .purplish-wardrobe-link'
					),
				].find( shown )
			)
			.filter( Boolean );

	rows.addEventListener( 'keydown', ( event ) => {
		const list = heads();
		const at = list.indexOf( event.target );
		if ( at < 0 ) {
			if ( 'ArrowLeft' === event.key && ! stacked( item ) ) {
				const row = event.target.closest( '.purplish-wardrobe-row' );
				const toggle = row?.querySelector(
					':scope > .purplish-wardrobe-toggle'
				);
				if (
					toggle &&
					'true' === toggle.getAttribute( 'aria-expanded' )
				) {
					event.preventDefault();
					toggle.click();
					toggle.focus();
				}
			}
			return;
		}
		const go = {
			ArrowDown: Math.min( at + 1, list.length - 1 ),
			ArrowUp: Math.max( at - 1, 0 ),
			Home: 0,
			End: list.length - 1,
		}[ event.key ];
		if ( undefined !== go ) {
			event.preventDefault();
			list[ go ].focus();
			return;
		}
		if (
			'ArrowRight' === event.key &&
			event.target.matches( '.purplish-wardrobe-toggle' ) &&
			! stacked( item )
		) {
			event.preventDefault();
			if ( 'true' !== event.target.getAttribute( 'aria-expanded' ) ) {
				event.target.click();
			}
			event.target.parentElement
				.querySelector(
					':scope > .purplish-wardrobe-panel :is(a[href], button, input, select, textarea)'
				)
				?.focus();
		}
	} );

	return { show };
}
