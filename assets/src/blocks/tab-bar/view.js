/**
 * Tab Bar front script. Every tab works without it as a link (Menu and
 * Filters are the only buttons). This hands each tab to the part of the
 * page that already does the job, and gives the bar the page's colors:
 *
 * - Cart opens the Mini-Cart drawer and keeps the Mini-Cart's count.
 * - Search opens the sheet with the Instant Search field.
 * - Menu opens the phone menu of the page's Navigation block.
 * - Filters opens the Product Filters overlay.
 *
 * A tab whose part isn't on the page stays a link, or hides when it's a
 * button with nothing to open.
 */
import { badgeCount, pickOpener } from './page';

( () => {
	const doc = document;
	const bar = doc.querySelector(
		'.wp-block-purplish-tab-bar:not(.is-preview)'
	);
	if ( ! bar ) {
		return;
	}
	const tab = ( type ) => bar.querySelector( `[data-tab="${ type }"]` );
	const all = ( selector ) =>
		[ ...doc.querySelectorAll( selector ) ].filter(
			( node ) => ! bar.contains( node )
		);

	// The page's own colors, so a bar inside a dark footer still matches
	// the page. A color picked in the block's panel wins.
	const page = window.getComputedStyle( doc.body );
	if ( ! bar.classList.contains( 'has-background' ) ) {
		const ground = page.backgroundColor;
		bar.style.setProperty(
			'--purplish-tab-bar-ground',
			/^(transparent|rgba\(0, 0, 0, 0\))$/.test( ground )
				? '#fff'
				: ground
		);
	}
	if ( ! bar.classList.contains( 'has-text-color' ) ) {
		bar.style.setProperty( '--purplish-tab-bar-ink', page.color );
	}

	const cart = tab( 'cart' );
	if ( cart ) {
		const count = cart.querySelector( '.purplish-tab-bar__count' );
		const mini = all( '.wp-block-woocommerce-mini-cart' )[ 0 ];
		const sync = () => {
			const number = badgeCount( mini );
			if ( null === number ) {
				return;
			}
			count.textContent = number > 0 ? String( number ) : '';
			count.hidden = number < 1;
		};
		if ( mini ) {
			sync();
			new window.MutationObserver( sync ).observe( mini, {
				subtree: true,
				childList: true,
				characterData: true,
			} );
		}
		cart.addEventListener( 'click', ( event ) => {
			const button = mini?.querySelector( '.wc-block-mini-cart__button' );
			if ( button && cart.dataset.drawer ) {
				event.preventDefault();
				button.click();
			}
		} );
	}

	const search = tab( 'search' );
	const sheet = bar.querySelector( '.purplish-tab-bar__sheet' );
	if ( search && sheet ) {
		search.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			sheet.showModal();
			sheet.querySelector( 'input[type="search"]' )?.focus();
		} );
		// Fallbacks for browsers without `command` or `closedby`.
		sheet
			.querySelector( '.purplish-tab-bar__close' )
			.addEventListener( 'click', () => sheet.close() );
		sheet.addEventListener( 'click', ( event ) => {
			if ( event.target === sheet ) {
				const box = sheet.getBoundingClientRect();
				const { clientX: x, clientY: y } = event;
				if (
					x < box.left ||
					x > box.right ||
					y < box.top ||
					y > box.bottom
				) {
					sheet.close();
				}
			}
		} );
	}

	const opens = {
		menu: '.wp-block-navigation__responsive-container-open',
		filters: '.wc-block-product-filters__open-overlay',
	};
	Object.keys( opens ).forEach( ( type ) => {
		const button = tab( type );
		if ( ! button ) {
			return;
		}
		const find = () =>
			pickOpener( all( opens[ type ] ), ( node ) =>
				window.getComputedStyle( node )
			);
		if ( ! find() ) {
			button.closest( 'li' ).hidden = true;
			bar.classList.add( 'is-short' );
			return;
		}
		button.addEventListener( 'click', () => find()?.click() );
	} );
} )();
