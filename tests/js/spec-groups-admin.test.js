/*
 * The group rows on the Specification groups settings: Add group copies
 * the template with the next free index, Move up swaps a row with the one
 * above, and Remove takes a row out. A plain comment, since Jest reads the
 * environment from it.
 *
 * @jest-environment jsdom
 */
import { beforeEach, describe, expect, it } from '@jest/globals';
import { startGroups } from '../../assets/src/spec-groups-admin';

/**
 * One group row.
 *
 * @param {string} index The row's index in the field names.
 * @param {string} name  The group name.
 * @return {string} The row's markup.
 */
const row = ( index, name ) =>
	`<tr class="purplish-spec-group"><td><input type="text" name="g[${ index }][name]" value="${ name }"></td>` +
	`<td><select multiple class="purplish-spec-items" name="g[${ index }][items][]"></select></td>` +
	'<td><button type="button" class="purplish-spec-group-up">Move up</button> ' +
	'<button type="button" class="purplish-spec-group-remove">Remove</button></td></tr>';

/**
 * The names in the table, top to bottom.
 *
 * @param {Element} wrap The repeater.
 * @return {string[]} Each row's name field value.
 */
const names = ( wrap ) =>
	[ ...wrap.querySelectorAll( 'tbody input' ) ].map(
		( input ) => input.value
	);

describe( 'specification group rows', () => {
	let wrap;

	beforeEach( () => {
		document.body.innerHTML =
			'<div data-purplish-spec-groups><table><tbody>' +
			row( '0', 'Overview' ) +
			row( '1', 'Power' ) +
			'</tbody></table>' +
			`<template>${ row( '__i__', '' ) }</template>` +
			'<p><button type="button" class="purplish-spec-group-add">Add group</button></p></div>';
		wrap = document.querySelector( '[data-purplish-spec-groups]' );
		startGroups( wrap );
	} );

	it( 'adds a row with the next free index and focuses its name', () => {
		wrap.querySelector( '.purplish-spec-group-add' ).click();

		const added = wrap.querySelector( 'tbody' ).lastElementChild;
		expect( added.querySelector( 'input' ).name ).toBe( 'g[2][name]' );
		expect( added.querySelector( 'select' ).name ).toBe( 'g[2][items][]' );
		expect( document.activeElement ).toBe( added.querySelector( 'input' ) );
	} );

	it( 'moves a row up, keeping its field names', () => {
		wrap.querySelectorAll( '.purplish-spec-group-up' )[ 1 ].click();

		expect( names( wrap ) ).toEqual( [ 'Power', 'Overview' ] );
		expect( wrap.querySelector( 'tbody input' ).name ).toBe( 'g[1][name]' );
		// The first row hides its Move up, so focus goes to its Remove.
		expect( document.activeElement.className ).toBe(
			'purplish-spec-group-remove'
		);

		wrap.querySelectorAll( '.purplish-spec-group-up' )[ 0 ].click();
		expect( names( wrap ) ).toEqual( [ 'Power', 'Overview' ] );
	} );

	it( 'removes a row and keeps new indexes free', () => {
		wrap.querySelectorAll( '.purplish-spec-group-remove' )[ 0 ].click();
		expect( names( wrap ) ).toEqual( [ 'Power' ] );
		expect( document.activeElement.className ).toBe(
			'purplish-spec-group-add'
		);

		wrap.querySelector( '.purplish-spec-group-add' ).click();
		expect(
			wrap
				.querySelector( 'tbody' )
				.lastElementChild.querySelector( 'input' ).name
		).toBe( 'g[2][name]' );
	} );
} );
