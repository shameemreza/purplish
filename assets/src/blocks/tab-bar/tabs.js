/**
 * The tab list the block panel edits, as plain functions so they can be
 * tested. Each built-in tab shows once; custom links can repeat. The bar
 * holds at most six tabs.
 */
export const TYPES = [
	'shop',
	'filters',
	'search',
	'account',
	'cart',
	'menu',
	'link',
];
export const ICONS = [ 'heart', 'star', 'pin', 'chat', 'gift', 'bag' ];
export const MOST = 6;

/**
 * The types the Add menu still offers.
 *
 * @param {Array<{type: string}>} tabs The tabs.
 * @return {string[]} Types.
 */
export const available = ( tabs ) =>
	tabs.length >= MOST
		? []
		: TYPES.filter(
				( type ) =>
					'link' === type ||
					! tabs.some( ( tab ) => tab.type === type )
			);

/**
 * The tabs with one more at the end, when there's room for it.
 *
 * @param {Array<Object>} tabs The tabs.
 * @param {string}        type The new tab's type.
 * @return {Array<Object>} New tabs.
 */
export const add = ( tabs, type ) =>
	available( tabs ).includes( type )
		? [
				...tabs,
				'link' === type
					? { type, label: '', url: '', icon: ICONS[ 0 ] }
					: { type },
			]
		: tabs;

/**
 * The tabs with one moved by a step, kept inside the list.
 *
 * @param {Array<Object>} tabs  The tabs.
 * @param {number}        index The tab's place.
 * @param {number}        by    -1 for earlier, 1 for later.
 * @return {Array<Object>} New tabs.
 */
export const move = ( tabs, index, by ) => {
	const to = index + by;
	if ( to < 0 || to >= tabs.length ) {
		return tabs;
	}
	const next = [ ...tabs ];
	[ next[ index ], next[ to ] ] = [ next[ to ], next[ index ] ];
	return next;
};

/**
 * The tabs without one.
 *
 * @param {Array<Object>} tabs  The tabs.
 * @param {number}        index The tab's place.
 * @return {Array<Object>} New tabs.
 */
export const remove = ( tabs, index ) => tabs.filter( ( _, i ) => i !== index );

/**
 * The tabs with changes to one.
 *
 * @param {Array<Object>} tabs    The tabs.
 * @param {number}        index   The tab's place.
 * @param {Object}        changes The new values.
 * @return {Array<Object>} New tabs.
 */
export const update = ( tabs, index, changes ) =>
	tabs.map( ( tab, i ) => ( i === index ? { ...tab, ...changes } : tab ) );
