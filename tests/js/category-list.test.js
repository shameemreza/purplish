/*
 * The Category List's panel offers every category as a parent, each under
 * its own parent and indented by its level, after the top level.
 */
import { describe, expect, it } from '@jest/globals';
import {
	choices,
	decode,
	ordered,
} from '../../assets/src/blocks/category-list/choices';

const terms = [
	{ id: 3, name: 'Wool coats', parent: 1 },
	{ id: 1, name: 'Coats', parent: 0 },
	{ id: 4, name: 'Hats', parent: 0 },
	{ id: 2, name: 'Rain coats', parent: 1 },
	{ id: 5, name: 'Ponchos', parent: 2 },
];

describe( 'category choices', () => {
	it( 'puts each category under its parent, keeping the store order', () => {
		expect( ordered( terms ).map( ( term ) => term.name ) ).toEqual( [
			'Coats',
			'Wool coats',
			'Rain coats',
			'Ponchos',
			'Hats',
		] );
		expect( ordered( terms ).map( ( term ) => term.level ) ).toEqual( [
			0, 1, 1, 2, 0,
		] );
	} );

	it( 'starts with the top level and indents by level', () => {
		expect(
			choices( terms, 'Top-level categories' ).slice( 0, 4 )
		).toEqual( [
			{ value: '0', label: 'Top-level categories' },
			{ value: '1', label: 'Coats' },
			{ value: '3', label: '— Wool coats' },
			{ value: '2', label: '— Rain coats' },
		] );
		expect( choices( terms, 'Top' )[ 4 ] ).toEqual( {
			value: '5',
			label: '— — Ponchos',
		} );
	} );

	it( 'keeps a category whose parent is missing at the top level', () => {
		expect( ordered( [ { id: 7, name: 'Orphan', parent: 99 } ] ) ).toEqual(
			[ { id: 7, name: 'Orphan', level: 0 } ]
		);
	} );

	it( 'never loops on a broken tree', () => {
		const loop = [
			{ id: 1, name: 'A', parent: 2 },
			{ id: 2, name: 'B', parent: 1 },
		];
		expect( ordered( loop ) ).toEqual( [] );
	} );

	it( 'shows names as plain text', () => {
		expect( decode( 'Bags &amp; Belts' ) ).toBe( 'Bags & Belts' );
		expect( decode( 'Kids&#039; &lt;new&gt;' ) ).toBe( "Kids' <new>" );
		expect( decode( '&amp;lt;' ) ).toBe( '&lt;' );
	} );
} );
