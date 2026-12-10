/**
 * Where a Wardrobe panel hangs: centered under the header it sits in, kept
 * 16px inside the page edges, and just below the header. A department list
 * starts at its menu item's left edge instead. The panel is placed against
 * its offset parent, the menu item, so a sticky or blurred header doesn't
 * move it.
 *
 * @param {Object} box          Boxes as left, top, right, bottom, width.
 * @param {Object} box.base     The panel's offset parent.
 * @param {Object} box.bar      The header the panel hangs under.
 * @param {Object} box.item     The menu item.
 * @param {number} box.width    The panel's width.
 * @param {number} box.viewport The page's width, without the scrollbar.
 * @param {number} box.gap      Space between the header and the panel.
 * @param {number} box.height   The window's height.
 * @param {string} box.align    center, or start for a department list.
 * @return {Object} x and y against the offset parent, the tallest the
 *                  panel can be without leaving the window, and the bridge
 *                  that keeps the hover alive between the item and the
 *                  panel: its left edge against the panel, width and height.
 */
export function placement( {
	base,
	bar,
	item,
	width,
	viewport,
	gap,
	height,
	align = 'center',
} ) {
	const margin = Math.max( 0, Math.min( 16, ( viewport - width ) / 2 ) );
	const start =
		'start' === align ? item.left : bar.left + ( bar.width - width ) / 2;
	const left = Math.min(
		Math.max( start, margin ),
		viewport - width - margin
	);
	const top = bar.bottom + gap;

	return {
		x: left - base.left,
		y: top - base.top,
		max: Math.max( 160, height - top - 16 ),
		bridgeX: item.left - left,
		bridgeW: item.width,
		reach: Math.max( 0, top - item.bottom ),
	};
}

/**
 * How much room a department row's panel has. The panel opens beside the
 * list, level with its top, through CSS; this gives the width it can take
 * before the page's right edge, less 16px, and the tallest it can be
 * without leaving the window.
 *
 * @param {Object} box          Boxes as left, top, right, bottom, width.
 * @param {Object} box.list     The department list.
 * @param {number} box.viewport The page's width, without the scrollbar.
 * @param {number} box.gap      Space between the list and the panel.
 * @param {number} box.height   The window's height.
 * @return {Object} room and max.
 */
export function beside( { list, viewport, gap, height } ) {
	return {
		room: Math.max( 0, viewport - list.right - gap - 16 ),
		max: Math.max( 160, height - Math.max( list.top, 0 ) - 16 ),
	};
}

/**
 * Places an open panel: sets the page width first, so a full panel takes
 * its size, then measures and sets the position and the hover bridge.
 *
 * @param {HTMLElement} item  The menu item.
 * @param {HTMLElement} panel The panel, shown.
 */
export function place( item, panel ) {
	const doc = item.ownerDocument;
	const view = doc.defaultView;
	const viewport = doc.documentElement.clientWidth;
	const set = ( key, value ) =>
		panel.style.setProperty(
			'--purplish-wardrobe-' + key.toLowerCase(),
			value + 'px'
		);
	const gap = () =>
		parseFloat(
			view
				.getComputedStyle( panel )
				.getPropertyValue( '--purplish-wardrobe-gap' )
		) || 0;
	set( 'vw', viewport );

	const list = item.parentElement?.closest( '.purplish-wardrobe-list' );
	if ( list ) {
		// A rail is still widening when a row opens, so measure the list
		// at its open width.
		const box = list.getBoundingClientRect();
		const open = parseFloat(
			view
				.getComputedStyle( list )
				.getPropertyValue( '--purplish-wardrobe-rail-open' )
		);
		const room = beside( {
			list: open ? { top: box.top, right: box.left + open } : box,
			viewport,
			gap: gap(),
			height: view.innerHeight,
		} );
		Object.keys( room ).forEach( ( key ) => set( key, room[ key ] ) );
		return;
	}
	if ( item.classList.contains( 'purplish-wardrobe-stay' ) ) {
		return;
	}

	const bar =
		item.closest( 'header, .wp-block-template-part' ) ||
		item.closest( '.wp-block-navigation' ) ||
		item;
	const vars = placement( {
		base: ( panel.offsetParent || item ).getBoundingClientRect(),
		bar: bar.getBoundingClientRect(),
		item: item.getBoundingClientRect(),
		width: panel.offsetWidth,
		viewport,
		height: view.innerHeight,
		gap: gap(),
		align: item.classList.contains( 'purplish-wardrobe-department' )
			? 'start'
			: 'center',
	} );
	Object.keys( vars ).forEach( ( key ) => set( key, vars[ key ] ) );
}
