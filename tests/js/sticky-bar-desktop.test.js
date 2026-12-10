/*
 * Sticky Add to Cart bar on desktop: with Show on desktop too the bar shows
 * on a wide screen once the block scrolls up out of view and hides when it
 * comes back, at the foot or the top. Without it the bar stays a phone
 * bar. A plain comment, since Jest reads the environment from it.
 *
 * @jest-environment jsdom
 */
import { afterEach, describe, expect, it, jest } from '@jest/globals';

import { effectPart } from './effect-styles';

let seen;

/**
 * Prints a block and its bar, fakes the screen and the observer, and runs
 * the bar script.
 *
 * @param {string}  looks Classes the server puts on the bar.
 * @param {boolean} phone Whether the screen is a phone's.
 * @return {Promise<HTMLElement>} The bar.
 */
async function load( looks, phone ) {
	document.body.className = '';
	document.body.innerHTML =
		'<form class="wp-block-woocommerce-add-to-cart-with-options"><button type="submit" class="single_add_to_cart_button"><span>Add to cart</span></button></form>' +
		`<div class="purplish-bar purplish-cart ${ looks }" data-pick="Select options" hidden><div class="purplish-bar-text"><p class="purplish-bar-name">Tee</p><div class="purplish-bar-price">$20</div></div></div>`;
	window.matchMedia = ( query ) => ( {
		matches: query.includes( '599px' ) ? phone : false,
		addEventListener: () => {},
	} );
	window.IntersectionObserver = class {
		constructor( callback ) {
			seen = callback;
		}
		observe() {}
	};
	await jest.isolateModulesAsync(
		() => import( '../../assets/src/bar/index.js' )
	);
	return document.querySelector( '.purplish-bar' );
}

/**
 * Tells the bar where the block is.
 *
 * @param {boolean} above Whether the block has gone up past the screen.
 */
const scroll = ( above ) =>
	seen( [
		{
			isIntersecting: ! above,
			boundingClientRect: { bottom: above ? -40 : 300 },
		},
	] );

describe( 'sticky bar on desktop', () => {
	afterEach( () => {
		delete window.IntersectionObserver;
	} );

	it( 'shows at the foot once the block goes up, and hides when it comes back', async () => {
		const bar = await load( 'purplish-cart-stickydesk', false );
		expect( bar.classList.contains( 'is-shown' ) ).toBe( false );

		scroll( true );
		expect( bar.classList.contains( 'is-shown' ) ).toBe( true );
		expect( bar.inert ).toBe( false );
		expect( document.body.classList.contains( 'purplish-bar-foot' ) ).toBe(
			true
		);

		scroll( false );
		expect( bar.classList.contains( 'is-shown' ) ).toBe( false );
		expect( bar.inert ).toBe( true );
	} );

	it( 'keeps no room at the end of the page for a bar at the top', async () => {
		const bar = await load(
			'purplish-cart-stickydesk purplish-cart-stickyedge-top',
			false
		);
		scroll( true );
		expect( bar.classList.contains( 'is-shown' ) ).toBe( true );
		expect( document.body.classList.contains( 'purplish-bar-foot' ) ).toBe(
			false
		);
		expect( bar.style.getPropertyValue( '--purplish-bar-top' ) ).toBe(
			'0px'
		);
	} );

	it( 'stays a phone bar without the switch', async () => {
		const bar = await load( '', false );
		scroll( true );
		expect( bar.classList.contains( 'is-shown' ) ).toBe( false );

		const phone = await load( '', true );
		scroll( true );
		expect( phone.classList.contains( 'is-shown' ) ).toBe( true );
		expect( document.body.classList.contains( 'purplish-bar-foot' ) ).toBe(
			true
		);
	} );

	it( 'hides a phone bar on wide screens, and shows the photo on the desktop bar only', () => {
		const css = effectPart( 'cart' ).replace( /\s+/g, ' ' );
		expect( css ).toContain(
			'.purplish-bar:not(.is-sample, .purplish-cart-stickydesk) { display: none; }'
		);
		expect( css ).toContain(
			'.purplish-bar.purplish-cart-stickydesk .purplish-bar-photo { display: block; }'
		);
		expect( css ).toMatch( /\.purplish-bar-photo \{ display: none;/ );
	} );

	it( 'slides only when visitors allow motion', () => {
		const css = effectPart( 'cart' ).replace( /\s+/g, ' ' );
		const moving = css.indexOf(
			'@media (prefers-reduced-motion: no-preference) { .purplish-bar:not(.is-sample) { transition'
		);
		expect( moving ).toBeGreaterThan( -1 );
		expect(
			css
				.slice( 0, moving )
				.match( /\.purplish-bar[^{]*\{[^}]*transition/ )
		).toBeNull();
	} );
} );
