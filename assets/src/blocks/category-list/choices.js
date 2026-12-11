/**
 * The categories the block panel offers as a parent, as plain functions so
 * they can be tested: each category under its own parent, indented by its
 * level, in the order the store gives them.
 */

/**
 * The categories flattened into a tree order, each with its level.
 *
 * @param {Array<{id: number, name: string, parent: number}>} terms Categories.
 * @return {Array<{id: number, name: string, level: number}>} Ordered.
 */
export const ordered = ( terms ) => {
	const ids = new Set( terms.map( ( term ) => term.id ) );
	const byParent = new Map();
	terms.forEach( ( term ) => {
		// A category whose parent isn't in the list goes at the top level.
		const parent = ids.has( term.parent ) ? term.parent : 0;
		byParent.set( parent, [ ...( byParent.get( parent ) || [] ), term ] );
	} );

	const list = [];
	const walk = ( parent, level, seen ) => {
		( byParent.get( parent ) || [] ).forEach( ( term ) => {
			if ( seen.has( term.id ) ) {
				return;
			}
			list.push( { id: term.id, name: term.name, level } );
			walk( term.id, level + 1, new Set( [ ...seen, term.id ] ) );
		} );
	};
	walk( 0, 0, new Set() );
	return list;
};

/**
 * Select options: the top level first, then every category.
 *
 * @param {Array<{id: number, name: string, parent: number}>} terms Categories.
 * @param {string}                                            top   The top level's label.
 * @return {Array<{value: string, label: string}>} Options.
 */
export const choices = ( terms, top ) => [
	{ value: '0', label: top },
	...ordered( terms ).map( ( term ) => ( {
		value: String( term.id ),
		label: `${ '— '.repeat( term.level ) }${ decode( term.name ) }`,
	} ) ),
];

/**
 * A category name from the REST API, which escapes &, < and >.
 *
 * @param {string} name The name.
 * @return {string} Plain text.
 */
export const decode = ( name ) =>
	String( name )
		.replace( /&lt;/g, '<' )
		.replace( /&gt;/g, '>' )
		.replace( /&#0?39;/g, "'" )
		.replace( /&quot;/g, '"' )
		.replace( /&amp;/g, '&' );
