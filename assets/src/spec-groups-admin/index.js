/**
 * The group rows on the Specification groups settings: Add group copies
 * the row template with the next free index, Move up swaps a row with the
 * one above, so the saved order follows the screen, and Remove takes a row
 * out. Each row's rows picker uses WooCommerce's select box when it loads.
 */

/**
 * Turns a row's rows picker into WooCommerce's select box, when it loaded.
 *
 * @param {Element} row A group row.
 */
function enhance( row ) {
	const select = row.querySelector( '.purplish-spec-items' );
	const $ = window.jQuery;
	if ( ! select || ! $?.fn?.selectWoo ) {
		return;
	}
	$( select ).selectWoo( {
		width: '100%',
		placeholder: select.dataset.placeholder,
	} );
}

/**
 * Starts one groups table.
 *
 * @param {Element} wrap The `[data-purplish-spec-groups]` element.
 */
export function startGroups( wrap ) {
	const body = wrap.querySelector( 'tbody' );
	const template = wrap.querySelector( 'template' );
	let next = body.rows.length;

	Array.from( body.rows ).forEach( enhance );

	wrap.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( '.purplish-spec-group-add' ) ) {
			const html = template.innerHTML.replace( /__i__/g, String( next ) );
			next += 1;
			body.insertAdjacentHTML( 'beforeend', html );
			enhance( body.lastElementChild );
			body.lastElementChild.querySelector( 'input' )?.focus();
			return;
		}
		const up = event.target.closest( '.purplish-spec-group-up' );
		if ( up ) {
			const row = up.closest( 'tr' );
			if ( row.previousElementSibling ) {
				row.parentNode.insertBefore( row, row.previousElementSibling );
				// The first row hides its Move up, so keep focus on a button.
				( row.previousElementSibling
					? up
					: row.querySelector( '.purplish-spec-group-remove' )
				).focus();
			}
			return;
		}
		const remove = event.target.closest( '.purplish-spec-group-remove' );
		if ( remove ) {
			remove.closest( 'tr' ).remove();
			wrap.querySelector( '.purplish-spec-group-add' )?.focus();
		}
	} );
}

document
	.querySelectorAll( '[data-purplish-spec-groups]' )
	.forEach( startGroups );
