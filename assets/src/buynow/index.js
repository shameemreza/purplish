/**
 * Buy Now on Add to Cart + Options. The server prints the button inside the
 * block's form as a second submit button. When WooCommerce posts that form,
 * the server does the rest. When the block adds through its own store, this
 * empties the cart first if the block asks for it, lets the block's own
 * submit run its checks and the add, then goes to checkout once WooCommerce
 * says the product went in, after any ticked matching extras.
 */

const BUTTON = '.purplish-buynow';
// How long after the click the add still counts.
const WAIT = 20000;
// The longest checkout waits for matching extras to go in.
const EXTRAS_WAIT = 10000;

/**
 * Empties the cart through the Store API.
 *
 * @param {string} api The Store API root, ending in a slash.
 * @return {Promise<void>} Resolves once the cart is empty, or the try failed.
 */
async function emptyCart( api ) {
	const cart = await fetch( api + 'cart', { credentials: 'same-origin' } );
	await fetch( api + 'cart/items', {
		method: 'DELETE',
		credentials: 'same-origin',
		headers: { Nonce: cart.headers.get( 'Nonce' ) || '' },
	} );
}

/**
 * Resolves once the matching extras script says it added the ticked ones,
 * or after a while if it never does.
 *
 * @return {Promise<void>} Resolves when checkout can open.
 */
function extrasAdded() {
	return new Promise( ( resolve ) => {
		window.addEventListener( 'purplish-extras-added', () => resolve(), {
			once: true,
		} );
		setTimeout( resolve, EXTRAS_WAIT );
	} );
}

/**
 * Sets up one button.
 *
 * @param {HTMLButtonElement} button The Buy Now button.
 */
export function setUp( button ) {
	const form = button.form;
	// A form WooCommerce posts goes to checkout from the server.
	if ( ! form || ! form.hasAttribute( 'data-wp-on--submit' ) ) {
		return;
	}
	const real = form.querySelector(
		'.single_add_to_cart_button:not(.purplish-buynow)'
	);
	const invalid = () => form.classList.contains( 'is-invalid' );

	// Shows and greys out with the block's own button.
	const follow = () => {
		button.hidden = ! real || real.hidden;
		button.classList.toggle( 'disabled', invalid() );
	};
	follow();
	const watch = new window.MutationObserver( follow );
	watch.observe( form, { attributes: true, attributeFilter: [ 'class' ] } );
	if ( real ) {
		watch.observe( real, {
			attributes: true,
			attributeFilter: [ 'hidden' ],
		} );
	}

	let buying = false;
	let extras = false;
	let at = 0;
	let emptied = false;

	button.addEventListener( 'click', ( event ) => {
		if ( 'clear' !== button.value || emptied || invalid() ) {
			return;
		}
		event.preventDefault();
		button.setAttribute( 'aria-busy', 'true' );
		emptyCart( button.dataset.api )
			.catch( () => {} )
			.then( () => {
				emptied = true;
				button.removeAttribute( 'aria-busy' );
				form.requestSubmit( button );
				emptied = false;
			} );
	} );

	form.addEventListener( 'submit', ( event ) => {
		at = Date.now();
		buying = event.submitter === button && ! invalid();
		extras =
			buying && !! form.querySelector( '.purplish-extras input:checked' );
	} );

	document.body.addEventListener( 'wc-blocks_added_to_cart', () => {
		const go = buying && Date.now() - at < WAIT;
		buying = false;
		if ( ! go ) {
			return;
		}
		( extras ? extrasAdded() : Promise.resolve() ).then( () =>
			window.location.assign( button.dataset.checkout )
		);
	} );
}

document.querySelectorAll( BUTTON ).forEach( setUp );
