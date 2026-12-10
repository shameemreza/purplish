/*
 * The Tab Bar's panel keeps one of each built-in tab and six at most, and
 * its script reads the Mini-Cart's count and picks the opener that shows.
 * A plain comment, since Jest reads the environment from it.
 *
 * @jest-environment jsdom
 */
import { describe, expect, it } from '@jest/globals';
import {
	add,
	available,
	move,
	remove,
	update,
} from '../../assets/src/blocks/tab-bar/tabs';
import { badgeCount, pickOpener } from '../../assets/src/blocks/tab-bar/page';

const five = [
	{ type: 'shop' },
	{ type: 'search' },
	{ type: 'account' },
	{ type: 'cart' },
	{ type: 'menu' },
];

describe( 'tab list', () => {
	it( 'offers only tabs not in the bar, and links always', () => {
		expect( available( five ) ).toEqual( [ 'filters', 'link' ] );
	} );

	it( 'offers nothing once the bar holds six', () => {
		const six = add( five, 'filters' );
		expect( six ).toHaveLength( 6 );
		expect( available( six ) ).toEqual( [] );
		expect( add( six, 'link' ) ).toBe( six );
	} );

	it( 'adds a custom link with empty fields and the first icon', () => {
		expect( add( five, 'link' )[ 5 ] ).toEqual( {
			type: 'link',
			label: '',
			url: '',
			icon: 'heart',
		} );
	} );

	it( 'never adds a second built-in tab', () => {
		expect( add( five, 'cart' ) ).toBe( five );
	} );

	it( 'moves a tab one step and stays inside the list', () => {
		expect( move( five, 1, -1 ).map( ( tab ) => tab.type ) ).toEqual( [
			'search',
			'shop',
			'account',
			'cart',
			'menu',
		] );
		expect( move( five, 0, -1 ) ).toBe( five );
		expect( move( five, 4, 1 ) ).toBe( five );
	} );

	it( 'removes and updates one tab', () => {
		expect( remove( five, 0 ) ).toHaveLength( 4 );
		expect( update( five, 3, { label: 'Bag' } )[ 3 ] ).toEqual( {
			type: 'cart',
			label: 'Bag',
		} );
		expect( five[ 3 ] ).toEqual( { type: 'cart' } );
	} );
} );

describe( 'badgeCount', () => {
	const mini = ( html ) => {
		const node = document.createElement( 'div' );
		node.innerHTML = html;
		return node;
	};

	it( 'reads the badge', () => {
		expect(
			badgeCount(
				mini( '<span class="wc-block-mini-cart__badge">3</span>' )
			)
		).toBe( 3 );
	} );

	it( 'counts an empty or missing badge as an empty cart', () => {
		expect(
			badgeCount(
				mini( '<span class="wc-block-mini-cart__badge"></span>' )
			)
		).toBe( 0 );
		expect( badgeCount( mini( '' ) ) ).toBe( 0 );
	} );

	it( 'gives null without a Mini-Cart, so the server count stays', () => {
		expect( badgeCount( undefined ) ).toBeNull();
	} );
} );

describe( 'pickOpener', () => {
	document.body.innerHTML =
		'<div id="desk" style="display:none"><button id="a"></button></div><div><button id="b"></button></div>';
	const nodes = [ ...document.querySelectorAll( 'button' ) ];
	const style = ( node ) => window.getComputedStyle( node );

	it( 'takes the first opener that shows', () => {
		expect( pickOpener( nodes, style ).id ).toBe( 'b' );
	} );

	it( 'falls back to the first when none shows', () => {
		expect( pickOpener( nodes.slice( 0, 1 ), style ).id ).toBe( 'a' );
	} );

	it( 'gives nothing when the page has no opener', () => {
		expect( pickOpener( [], style ) ).toBeUndefined();
	} );
} );
