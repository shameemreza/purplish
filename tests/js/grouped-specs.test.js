/*
 * Grouped specifications: the heading row sits on the page, outside the
 * stripes and cards, and stripes start again on each group's first row,
 * which is the body's second child after its heading.
 */
import { describe, expect, it } from '@jest/globals';
import { effectPart } from './effect-styles';

const css = effectPart( 'specs' ).replace( /\/\*[\s\S]*?\*\//g, '' );

const rules = [ ...css.matchAll( /([^{}]+)\{([^{}]*)\}/g ) ].map(
	( [ , selector, body ] ) => ( {
		// Top-level commas only, not the one inside `:is(th, td)`.
		selectors: selector
			.split( /,(?![^(]*\))/ )
			.map( ( one ) => one.trim() ),
		body,
	} )
);

/**
 * The body of the rule with this exact selector.
 *
 * @param {string} selector The selector.
 * @return {string} The declarations, or an empty string.
 */
const ruleFor = ( selector ) =>
	rules.find( ( rule ) => rule.selectors.includes( selector ) )?.body || '';

describe( 'grouped specifications', () => {
	it( 'keeps the heading out of the stripes and cards', () => {
		const heading = ruleFor(
			'.purplish-specs.purplish-specs-groups tbody tr.purplish-specs-heading > th'
		);
		expect( heading ).toContain( 'background: none !important' );
		expect( heading ).toContain( 'border: 0 !important' );
	} );

	it( 'starts the stripes again on each group’s first row', () => {
		const striped =
			'.purplish-specs.purplish-specs-groups.purplish-specs-style-striped tbody tr';
		expect(
			ruleFor( `${ striped }:nth-child(odd) :is(th, td)` )
		).toContain( 'background-color: transparent !important' );
		expect(
			ruleFor( `${ striped }:nth-child(even) :is(th, td)` )
		).toContain( 'var(--purplish-color-soft)' );
	} );

	it( 'adds no motion to the groups', () => {
		const groups = rules.filter( ( rule ) =>
			rule.selectors.some( ( selector ) =>
				selector.includes( 'purplish-specs-heading' )
			)
		);
		expect( groups.length ).toBeGreaterThan( 0 );
		groups.forEach( ( rule ) => {
			expect( rule.body ).not.toMatch( /transition|animation|transform/ );
		} );
	} );
} );
