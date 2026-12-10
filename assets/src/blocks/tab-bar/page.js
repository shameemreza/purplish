/**
 * Reads the parts of the page the tabs hand off to. Plain functions, so
 * they can be tested without a store.
 */

/**
 * The Mini-Cart's count, from its badge. An empty or missing badge means
 * an empty cart; no Mini-Cart at all gives null, so the tab keeps the
 * server's count.
 *
 * @param {Element|undefined} mini The Mini-Cart block.
 * @return {number|null} Items in the cart.
 */
export const badgeCount = ( mini ) => {
	if ( ! mini ) {
		return null;
	}
	const badge = mini.querySelector( '.wc-block-mini-cart__badge' );
	const number = badge
		? parseInt( badge.textContent.replace( /\D/g, '' ), 10 )
		: 0;
	return Number.isNaN( number ) ? 0 : number;
};

/**
 * The button to press among the page's openers: the first one that shows,
 * else the first one, since a menu meant for phones may sit in a part the
 * theme hides at some widths and still opens when pressed.
 *
 * @param {Element[]}                            nodes Openers on the page.
 * @param {(node: Element) => {display: string}} style Reads a node's style.
 * @return {Element|undefined} The opener.
 */
export const pickOpener = ( nodes, style ) =>
	nodes.find( ( node ) => {
		for ( let up = node; up && up.nodeType === 1; up = up.parentElement ) {
			if ( 'none' === style( up ).display ) {
				return false;
			}
		}
		return true;
	} ) || nodes[ 0 ];
