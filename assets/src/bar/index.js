/**
 * Sticky bar for Add to Cart + Options, on phones and, with Show on desktop
 * too, on wider screens. The server prints the bar hidden after the block,
 * with the product's name and price, and its photo for the desktop bar.
 * This adds a copy of the block's button, moves the bar to the end of the
 * page and shows it while the block (on desktop, its buy row) sits above
 * the screen. On desktop it can sit at the top, below a pinned theme header
 * and the admin bar. Its price follows the page's, which changes with the
 * picked variation. The copy presses the
 * real button, so WooCommerce's own add flow and the drawer run as usual.
 * With Buy Now on, a copy of that button sits beside it and presses it the
 * same way. Until a variable product has a full pick, both scroll up to the
 * picker instead.
 */

import { pinnedBottom } from '../shared/header';

const BLOCK = '.wp-block-woocommerce-add-to-cart-with-options';
const PHONE = window.matchMedia( '(max-width: 599px)' );
const STILL = window.matchMedia( '(prefers-reduced-motion: reduce)' );
const DESKTOP = 'purplish-cart-stickydesk';
const TOP = 'purplish-cart-stickyedge-top';

/**
 * The page's background, for the bar to sit on. A transparent body falls
 * back to the root's background, then to white.
 *
 * @return {string} A CSS color.
 */
function ground() {
	const clear = ( color ) =>
		! color || 'transparent' === color || /,\s*0\)$/.test( color );
	return (
		[ document.body, document.documentElement ]
			.map(
				( element ) =>
					window.getComputedStyle( element ).backgroundColor
			)
			.find( ( color ) => ! clear( color ) ) || '#fff'
	);
}

/**
 * A copy of the real button with WooCommerce's wiring taken off, so only
 * the bar's own click handler runs.
 *
 * @param {HTMLElement} real The block's button.
 * @return {HTMLButtonElement} The copy.
 */
function copyButton( real ) {
	const button = real.cloneNode( true );
	[ button, ...button.querySelectorAll( '*' ) ].forEach( ( element ) => {
		[ ...element.attributes ].forEach( ( { name } ) => {
			if (
				name.startsWith( 'data-' ) ||
				[ 'id', 'name', 'value', 'hidden', 'disabled' ].includes( name )
			) {
				element.removeAttribute( name );
			}
		} );
	} );
	button.classList.remove(
		'ajax_add_to_cart',
		'add_to_cart_button',
		'wc-interactive',
		'disabled'
	);
	if ( ! button.getAttribute( 'aria-label' ) ) {
		button.removeAttribute( 'aria-label' );
	}
	button.type = 'button';
	return button;
}

/**
 * The product's own price on the page, which WooCommerce changes to the
 * picked variation's: the one nearest the block that isn't on a card.
 *
 * @param {HTMLElement} form The block.
 * @return {HTMLElement|null} The price's inner element.
 */
function pagePrice( form ) {
	for (
		let around = form.parentElement;
		around;
		around = around.parentElement
	) {
		const price = [
			...around.querySelectorAll( '.wp-block-woocommerce-product-price' ),
		].find( ( element ) => ! element.closest( '.wc-block-product' ) );
		if ( price ) {
			return (
				price.querySelector( '.wc-block-components-product-price' ) ||
				price
			);
		}
	}
	return null;
}

/**
 * Where a bar at the top of a wide screen starts: below a pinned theme
 * header, and below the admin bar while that one is fixed.
 *
 * @param {HTMLElement} bar The bar, left out of the header search.
 * @return {number} Pixels from the top of the window.
 */
function barTop( bar ) {
	const admin = document.getElementById( 'wpadminbar' );
	const adminBottom =
		admin && 'fixed' === window.getComputedStyle( admin ).position
			? admin.getBoundingClientRect().bottom
			: 0;
	return Math.max( pinnedBottom( document, window, [ bar ] ), adminBottom );
}

/**
 * Sets up one bar.
 *
 * @param {HTMLElement} bar The bar the server printed.
 */
function setUp( bar ) {
	// WooCommerce may wrap the block's form in its notices area.
	const before = bar.previousElementSibling;
	const form = before?.matches( BLOCK )
		? before
		: before?.querySelector( BLOCK );
	const real = form?.querySelector(
		'.single_add_to_cart_button:not(.purplish-buynow)'
	);
	if ( ! real ) {
		return;
	}

	const button = copyButton( real );
	// The googly eyes are a span too; the words are the other one.
	const words = ':scope > span:not(.purplish-eyes)';
	const label = button.querySelector( words );
	const picking = () => form.classList.contains( 'is-invalid' );

	// The button says what it does: pick first, or the block's own words.
	const write = () => {
		const text = picking()
			? bar.dataset.pick
			: ( real.querySelector( words ) || real ).textContent.trim();
		( label || button ).textContent = text;
	};

	// A copy presses its own button, or takes the shopper to the picker.
	const press = ( own ) => () => {
		if ( ! picking() ) {
			own.click();
			return;
		}
		form.scrollIntoView( {
			block: 'center',
			behavior: STILL.matches ? 'auto' : 'smooth',
		} );
		form.querySelector(
			'[role="radio"][aria-checked="false"]:not([disabled]), select'
		)?.focus( { preventScroll: true } );
	};
	button.addEventListener( 'click', press( real ) );
	bar.append( button );

	const buyNow = form.querySelector( '.purplish-buynow' );
	if ( buyNow ) {
		const buyCopy = copyButton( buyNow );
		buyCopy.addEventListener( 'click', press( buyNow ) );
		bar.append( buyCopy );
	}
	bar.style.setProperty( '--purplish-bar-ground', ground() );
	bar.inert = true;
	bar.hidden = false;
	document.body.append( bar );
	document.body.classList.add( 'purplish-has-bar' );
	write();

	new window.MutationObserver( write ).observe( form, {
		attributes: true,
		attributeFilter: [ 'class' ],
		subtree: true,
		characterData: true,
		childList: true,
	} );

	const price = pagePrice( form );
	const shown = bar.querySelector( '.purplish-bar-price' );
	if ( price && shown ) {
		new window.MutationObserver( () =>
			shown.replaceChildren( ...price.cloneNode( true ).childNodes )
		).observe( price, {
			childList: true,
			subtree: true,
			characterData: true,
		} );
	}

	// On phones the bar shows once the whole block has gone up past the top
	// of the screen. On desktop it shows once the buy row has: extras,
	// trade-in and Buy now under it can keep a tall block in view long after
	// the button has gone.
	const desktop = bar.classList.contains( DESKTOP );
	const top = desktop && bar.classList.contains( TOP );
	const past = { block: false, row: false };
	const place = () => {
		if ( top && ! PHONE.matches ) {
			bar.style.setProperty(
				'--purplish-bar-top',
				Math.round( barTop( bar ) ) + 'px'
			);
		}
	};
	const show = () => {
		const on = PHONE.matches ? past.block : desktop && past.row;
		bar.classList.toggle( 'is-shown', on );
		bar.inert = ! on;
		// Only a bar at the foot needs room kept at the end of the page.
		document.body.classList.toggle(
			'purplish-bar-foot',
			PHONE.matches || ( desktop && ! top )
		);
		document.body.style.setProperty(
			'--purplish-bar-height',
			bar.offsetHeight + 'px'
		);
		place();
	};
	const watch = ( element, key ) =>
		new window.IntersectionObserver( ( [ entry ] ) => {
			past[ key ] =
				! entry.isIntersecting && entry.boundingClientRect.bottom < 0;
			show();
		} ).observe( element );
	watch( form, 'block' );
	if ( desktop ) {
		watch( real, 'row' );
	}
	PHONE.addEventListener( 'change', show );

	// A header can slide away or shrink once the page scrolls.
	if ( top ) {
		let queued = false;
		window.addEventListener(
			'scroll',
			() => {
				if ( queued || ! bar.classList.contains( 'is-shown' ) ) {
					return;
				}
				queued = true;
				window.requestAnimationFrame( () => {
					queued = false;
					place();
				} );
			},
			{ passive: true }
		);
	}
}

document.querySelectorAll( '.purplish-bar' ).forEach( setUp );
