/**
 * The Shelf Tag's rule, checked in the editor the same way the server
 * checks it, so a tag shows faded on the cards it won't print on.
 */
const DAY = 86400;

export const DATE = /^\d{4}-\d{2}-\d{2}$/;

export const TAXONOMIES = { tag: 'product_tag', category: 'product_cat' };

/**
 * Whether today is outside the tag's dates. An empty or malformed date
 * leaves that side open.
 *
 * @param {Object} attributes Block attributes.
 * @param {string} today      Today in the store's timezone, as Y-m-d.
 * @return {boolean} Whether the dates keep the tag off.
 */
export function outOfDates( attributes, today ) {
	const { from, until } = attributes;
	return !! (
		( from && DATE.test( from ) && today < from ) ||
		( until && DATE.test( until ) && today > until )
	);
}

/**
 * Whether the rule matches a product, from the `purplish_shelf` field.
 *
 * @param {Object} attributes Block attributes.
 * @param {Object} shelf      The product's rank, flags, terms, shipping class and creation time.
 * @param {number} now        The time now, in seconds.
 * @param {string} today      Today in the store's timezone, as Y-m-d.
 * @return {boolean} Whether the tag prints on the product.
 */
export function matches( attributes, shelf, now, today ) {
	if ( outOfDates( attributes, today ) ) {
		return false;
	}
	if ( 'all' === attributes.rule ) {
		return true;
	}
	if ( 'shipping' === attributes.rule ) {
		return (
			shelf.shipping > 0 &&
			( attributes.classes || [] ).includes( shelf.shipping )
		);
	}
	if ( TAXONOMIES[ attributes.rule ] ) {
		const terms =
			( 'tag' === attributes.rule ? shelf.tags : shelf.cats ) || [];
		return attributes.term > 0 && terms.includes( attributes.term );
	}
	if ( 'sale' === attributes.rule ) {
		return !! shelf.sale;
	}
	if ( 'featured' === attributes.rule ) {
		return !! shelf.featured;
	}
	if ( 'new' === attributes.rule ) {
		const days = Math.max( 1, Math.min( 365, attributes.days || 30 ) );
		return shelf.created >= now - days * DAY;
	}
	const top = Math.max( 1, Math.min( 50, attributes.top || 8 ) );
	return shelf.rank > 0 && shelf.rank <= top;
}

/**
 * The tag's words when its text is left empty, for the shipping class
 * rule: the card's own class when it is one of the picked ones, else the
 * first picked class.
 *
 * @param {number[]}                          classes The picked class IDs.
 * @param {Array<{id: number, name: string}>} all     The store's classes.
 * @param {number}                            own     The card's class ID, or 0.
 * @return {string} The class name, or an empty string.
 */
export function shippingLabel( classes, all, own ) {
	const picked = classes || [];
	const id = picked.includes( own ) ? own : picked[ 0 ];
	const found = ( all || [] ).find( ( item ) => item.id === id );
	return found ? found.name : '';
}
