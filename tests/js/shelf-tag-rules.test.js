/**
 * The Shelf Tag's editor checks the shipping class and all products rules
 * the same way the server does.
 */
import { describe, expect, it } from '@jest/globals';
import {
	matches,
	shippingLabel,
} from '../../assets/src/blocks/shelf-tag/match';

const NOW = 1_800_000_000;
const TODAY = '2027-01-15';
const CLASSES = [
	{ id: 7, name: 'Free shipping' },
	{ id: 9, name: 'Bulky' },
];

describe( 'shipping class rule', () => {
	const attributes = { rule: 'shipping', classes: [ 7, 9 ] };

	it( 'matches a product in a picked class', () => {
		expect( matches( attributes, { shipping: 9 }, NOW, TODAY ) ).toBe(
			true
		);
	} );

	it( 'skips a product in another class or none', () => {
		expect( matches( attributes, { shipping: 3 }, NOW, TODAY ) ).toBe(
			false
		);
		expect( matches( attributes, { shipping: 0 }, NOW, TODAY ) ).toBe(
			false
		);
	} );

	it( 'matches nothing before a class is picked', () => {
		expect(
			matches( { rule: 'shipping' }, { shipping: 7 }, NOW, TODAY )
		).toBe( false );
	} );

	it( 'names the card’s own class, else the first picked one', () => {
		expect( shippingLabel( [ 7, 9 ], CLASSES, 9 ) ).toBe( 'Bulky' );
		expect( shippingLabel( [ 7, 9 ], CLASSES, 3 ) ).toBe( 'Free shipping' );
		expect( shippingLabel( [], CLASSES, 9 ) ).toBe( '' );
	} );
} );

describe( 'all products rule', () => {
	it( 'matches every product', () => {
		expect( matches( { rule: 'all' }, {}, NOW, TODAY ) ).toBe( true );
	} );

	it( 'keeps to its dates', () => {
		expect(
			matches( { rule: 'all', from: '2027-02-01' }, {}, NOW, TODAY )
		).toBe( false );
		expect(
			matches( { rule: 'all', until: '2027-01-15' }, {}, NOW, TODAY )
		).toBe( true );
	} );
} );
