/*
 * Wardrobe's panel placement and how the menu item opens and closes. A
 * plain comment, since Jest reads the environment from it and ESLint's
 * JSDoc rules don't know the tag.
 *
 * @jest-environment jsdom
 */
import {
	afterEach,
	beforeEach,
	describe,
	expect,
	it,
	jest,
} from '@jest/globals';
import { readFileSync } from 'fs';
import { join } from 'path';
import { ICONS } from '../../assets/src/blocks/wardrobe/icons';
import { beside, placement } from '../../assets/src/blocks/wardrobe/place';
import {
	CLOSE_DELAY,
	OPEN_DELAY,
	department,
	looks,
	wardrobe,
} from '../../assets/src/blocks/wardrobe/menu';

const box = ( left, top, width, height ) => ( {
	left,
	top,
	width,
	height,
	right: left + width,
	bottom: top + height,
} );

describe( 'placement', () => {
	const base = box( 100, 80, 60, 40 );
	const item = box( 100, 80, 60, 40 );

	it( 'centers the panel under the header, just below it', () => {
		const spot = placement( {
			base,
			bar: box( 0, 0, 1440, 120 ),
			item,
			width: 1200,
			viewport: 1440,
			gap: 8,
			height: 900,
		} );
		expect( spot.x ).toBe( 120 - 100 );
		expect( spot.y ).toBe( 128 - 80 );
		expect( spot.max ).toBe( 900 - 128 - 16 );
	} );

	it( 'keeps the panel 16px inside the page edges', () => {
		const left = placement( {
			base,
			bar: box( -400, 0, 800, 120 ),
			item,
			width: 1000,
			viewport: 1440,
			gap: 8,
			height: 900,
		} );
		expect( left.x + base.left ).toBe( 16 );

		const right = placement( {
			base,
			bar: box( 1200, 0, 800, 120 ),
			item,
			width: 1000,
			viewport: 1440,
			gap: 8,
			height: 900,
		} );
		expect( right.x + base.left ).toBe( 1440 - 1000 - 16 );
	} );

	it( 'lets a panel as wide as the page touch both edges', () => {
		const spot = placement( {
			base,
			bar: box( 0, 0, 1440, 120 ),
			item,
			width: 1440,
			viewport: 1440,
			gap: 0,
			height: 900,
		} );
		expect( spot.x + base.left ).toBe( 0 );
	} );

	it( 'sizes the hover bridge from the menu item to the panel', () => {
		const spot = placement( {
			base,
			bar: box( 0, 0, 1440, 160 ),
			item,
			width: 1200,
			viewport: 1440,
			gap: 8,
			height: 900,
		} );
		expect( spot.bridgeX ).toBe( 100 - 120 );
		expect( spot.bridgeW ).toBe( 60 );
		expect( spot.reach ).toBe( 168 - 120 );
	} );

	it( 'keeps some panel height on a short window', () => {
		const spot = placement( {
			base,
			bar: box( 0, 0, 1440, 120 ),
			item,
			width: 1200,
			viewport: 1440,
			gap: 8,
			height: 200,
		} );
		expect( spot.max ).toBe( 160 );
	} );
} );

/**
 * One Wardrobe item in the page, as the block prints it.
 *
 * @param {string} open hover or click.
 * @return {HTMLElement} The item.
 */
const addItem = ( open = 'hover' ) => {
	const list = document.createElement( 'ul' );
	list.innerHTML = `<li class="wp-block-purplish-wardrobe" data-open="${ open }">
		<a class="purplish-wardrobe-link" href="/shop/">Shop</a>
		<button type="button" class="purplish-wardrobe-toggle" aria-expanded="false">Shop</button>
		<div class="purplish-wardrobe-panel" hidden><div class="purplish-wardrobe-inner"><a href="/coats/">Coats</a></div></div>
	</li>`;
	document.body.append( list );
	return list.firstElementChild;
};

const pointer = ( target, type ) => {
	const event = new Event( type );
	event.pointerType = 'mouse';
	target.dispatchEvent( event );
};

describe( 'wardrobe', () => {
	beforeEach( () => {
		jest.useFakeTimers();
	} );

	afterEach( () => {
		document
			.querySelectorAll( '.purplish-wardrobe-toggle' )
			.forEach( ( toggle ) => {
				if ( 'true' === toggle.getAttribute( 'aria-expanded' ) ) {
					toggle.click();
				}
			} );
		document.body.innerHTML = '';
		jest.useRealTimers();
	} );

	it( 'needs a button and a panel', () => {
		const item = document.createElement( 'li' );
		expect( wardrobe( item ) ).toBeNull();
	} );

	it( 'marks the item ready and opens and closes on click', () => {
		const item = addItem();
		const toggle = item.querySelector( 'button' );
		const { panel } = wardrobe( item );

		expect( item.classList.contains( 'is-ready' ) ).toBe( true );
		toggle.click();
		expect( panel.hidden ).toBe( false );
		expect( toggle.getAttribute( 'aria-expanded' ) ).toBe( 'true' );
		expect( item.classList.contains( 'is-open' ) ).toBe( true );
		expect(
			panel.style.getPropertyValue( '--purplish-wardrobe-y' )
		).toMatch( /px$/ );

		toggle.click();
		expect( panel.hidden ).toBe( true );
		expect( toggle.getAttribute( 'aria-expanded' ) ).toBe( 'false' );
	} );

	it( 'opens after a short rest on hover and closes after leaving', () => {
		const item = addItem();
		const { panel } = wardrobe( item );

		pointer( item, 'pointerenter' );
		jest.advanceTimersByTime( OPEN_DELAY - 1 );
		expect( panel.hidden ).toBe( true );
		jest.advanceTimersByTime( 1 );
		expect( panel.hidden ).toBe( false );

		pointer( item, 'pointerleave' );
		jest.advanceTimersByTime( CLOSE_DELAY - 1 );
		expect( panel.hidden ).toBe( false );
		pointer( item, 'pointerenter' );
		jest.advanceTimersByTime( CLOSE_DELAY );
		expect( panel.hidden ).toBe( false );

		pointer( item, 'pointerleave' );
		jest.advanceTimersByTime( CLOSE_DELAY );
		expect( panel.hidden ).toBe( true );
	} );

	it( 'passing over without resting opens nothing', () => {
		const item = addItem();
		const { panel } = wardrobe( item );

		pointer( item, 'pointerenter' );
		jest.advanceTimersByTime( OPEN_DELAY / 2 );
		pointer( item, 'pointerleave' );
		jest.advanceTimersByTime( OPEN_DELAY + CLOSE_DELAY );
		expect( panel.hidden ).toBe( true );
	} );

	it( 'keeps a hover-opened panel open when the label is clicked', () => {
		const item = addItem();
		const { panel } = wardrobe( item );

		pointer( item, 'pointerenter' );
		jest.advanceTimersByTime( OPEN_DELAY );
		item.querySelector( 'button' ).click();
		expect( panel.hidden ).toBe( false );
	} );

	it( 'ignores touch and hover when set to open on click', () => {
		const item = addItem( 'click' );
		const { panel } = wardrobe( item );

		pointer( item, 'pointerenter' );
		jest.advanceTimersByTime( OPEN_DELAY );
		expect( panel.hidden ).toBe( true );

		const hoverItem = addItem();
		const hover = wardrobe( hoverItem );
		const touch = new Event( 'pointerenter' );
		touch.pointerType = 'touch';
		hoverItem.dispatchEvent( touch );
		jest.advanceTimersByTime( OPEN_DELAY );
		expect( hover.panel.hidden ).toBe( true );
	} );

	it( 'closes on Escape and puts focus back on the label', () => {
		const item = addItem();
		const toggle = item.querySelector( 'button' );
		const { panel } = wardrobe( item );

		toggle.click();
		panel.querySelector( 'a' ).focus();
		document.dispatchEvent(
			new window.KeyboardEvent( 'keydown', { key: 'Escape' } )
		);
		expect( panel.hidden ).toBe( true );
		expect( document.activeElement ).toBe( toggle );
	} );

	it( 'closes on a click outside and when focus leaves the item', () => {
		const item = addItem();
		const toggle = item.querySelector( 'button' );
		const { panel } = wardrobe( item );
		const outside = document.createElement( 'button' );
		document.body.append( outside );

		toggle.click();
		outside.click();
		expect( panel.hidden ).toBe( true );

		toggle.click();
		item.dispatchEvent(
			new window.FocusEvent( 'focusout', { relatedTarget: outside } )
		);
		expect( panel.hidden ).toBe( true );

		toggle.click();
		item.dispatchEvent(
			new window.FocusEvent( 'focusout', {
				relatedTarget: panel.querySelector( 'a' ),
			} )
		);
		expect( panel.hidden ).toBe( false );
	} );

	it( 'keeps one panel open at a time', () => {
		const first = addItem();
		const second = addItem();
		const one = wardrobe( first );
		const two = wardrobe( second );

		first.querySelector( 'button' ).click();
		second.querySelector( 'button' ).click();
		expect( one.panel.hidden ).toBe( true );
		expect( two.panel.hidden ).toBe( false );
	} );

	it( 'starts the lazy panel photos on the first pointer or focus', () => {
		const hover = addItem();
		hover
			.querySelector( '.purplish-wardrobe-inner' )
			.insertAdjacentHTML(
				'beforeend',
				'<img src="a.jpg" loading="lazy">'
			);
		wardrobe( hover );
		const photo = hover.querySelector( 'img' );

		expect( photo.getAttribute( 'loading' ) ).toBe( 'lazy' );
		pointer( hover, 'pointerenter' );
		expect( photo.getAttribute( 'loading' ) ).toBe( 'eager' );

		const keyboard = addItem( 'click' );
		keyboard
			.querySelector( '.purplish-wardrobe-inner' )
			.insertAdjacentHTML(
				'beforeend',
				'<img src="b.jpg" loading="lazy">'
			);
		wardrobe( keyboard );
		keyboard.querySelector( 'button' ).focus();
		expect(
			keyboard.querySelector( 'img' ).getAttribute( 'loading' )
		).toBe( 'eager' );
	} );

	it( 'leaves the panel photos lazy where the label button is hidden', () => {
		const item = addItem();
		item.querySelector( '.purplish-wardrobe-inner' ).insertAdjacentHTML(
			'beforeend',
			'<img src="a.jpg" loading="lazy">'
		);
		item.querySelector( 'button' ).style.display = 'none';
		wardrobe( item );

		pointer( item, 'pointerenter' );
		item.querySelector( 'a' ).focus();
		expect( item.querySelector( 'img' ).getAttribute( 'loading' ) ).toBe(
			'lazy'
		);
	} );

	it( 'opens nothing where the label button is hidden', () => {
		const item = addItem();
		const toggle = item.querySelector( 'button' );
		toggle.style.display = 'none';
		const { open, panel } = wardrobe( item );

		open( true );
		expect( panel.hidden ).toBe( true );
	} );

	it( 'shows the look card for the link under the pointer or in focus', () => {
		const panel = document.createElement( 'div' );
		panel.innerHTML = `<ul class="purplish-wardrobe-links"><li><a href="#">New in</a></li><li><a href="#">Coats</a></li><li><a href="#">Shoes</a></li></ul>
			<div class="purplish-wardrobe-look">1</div><div class="purplish-wardrobe-look">2</div>`;
		looks( panel );
		const [ first, second ] = panel.querySelectorAll(
			'.purplish-wardrobe-look'
		);
		const links = panel.querySelectorAll( 'a' );

		expect( first.classList.contains( 'is-shown' ) ).toBe( true );
		pointer( links[ 1 ], 'pointerenter' );
		expect( second.classList.contains( 'is-shown' ) ).toBe( true );
		expect( first.classList.contains( 'is-shown' ) ).toBe( false );
		pointer( links[ 2 ], 'pointerenter' );
		expect( second.classList.contains( 'is-shown' ) ).toBe( true );
		links[ 0 ].dispatchEvent( new Event( 'focus' ) );
		expect( first.classList.contains( 'is-shown' ) ).toBe( true );
	} );

	it( 'shows a look card when Tab moves into it', () => {
		const panel = document.createElement( 'div' );
		panel.innerHTML = `<ul class="purplish-wardrobe-links"><li><a href="#">New in</a></li><li><a href="#">Coats</a></li></ul>
			<div class="purplish-wardrobe-look"><a href="#one">Shop</a></div><div class="purplish-wardrobe-look"><a href="#two">Shop</a></div>`;
		document.body.append( panel );
		looks( panel );
		const [ first, second ] = panel.querySelectorAll(
			'.purplish-wardrobe-look'
		);

		second.querySelector( 'a' ).focus();
		expect( second.classList.contains( 'is-shown' ) ).toBe( true );
		expect( first.classList.contains( 'is-shown' ) ).toBe( false );
		first.querySelector( 'a' ).focus();
		expect( first.classList.contains( 'is-shown' ) ).toBe( true );
		panel.remove();
	} );

	it( 'leaves a single look card alone', () => {
		const panel = document.createElement( 'div' );
		panel.innerHTML = `<ul class="purplish-wardrobe-links"><li><a href="#">New in</a></li></ul><div class="purplish-wardrobe-look">1</div>`;
		looks( panel );
		expect( panel.querySelector( '.is-shown' ) ).toBeNull();
	} );
} );

describe( 'department placement', () => {
	const base = box( 100, 80, 60, 40 );

	it( 'starts a department list at its menu item', () => {
		const spot = placement( {
			base,
			bar: box( 0, 0, 1440, 120 ),
			item: box( 100, 80, 60, 40 ),
			width: 288,
			viewport: 1440,
			gap: 8,
			height: 900,
			align: 'start',
		} );
		expect( spot.x ).toBe( 0 );
		expect( spot.y ).toBe( 128 - 80 );
	} );

	it( 'keeps a department list inside the page', () => {
		const spot = placement( {
			base,
			bar: box( 0, 0, 1440, 120 ),
			item: box( 1300, 80, 60, 40 ),
			width: 288,
			viewport: 1440,
			gap: 8,
			height: 900,
			align: 'start',
		} );
		expect( spot.x + base.left ).toBe( 1440 - 288 - 16 );
	} );

	it( 'gives a row panel the room right of the list', () => {
		const room = beside( {
			list: box( 50, 120, 288, 300 ),
			viewport: 1440,
			gap: 8,
			height: 900,
		} );
		expect( room.room ).toBe( 1440 - 338 - 8 - 16 );
		expect( room.max ).toBe( 900 - 120 - 16 );
	} );

	it( 'keeps some room and height at the edges', () => {
		const room = beside( {
			list: box( 1200, -400, 288, 300 ),
			viewport: 1440,
			gap: 8,
			height: 300,
		} );
		expect( room.room ).toBe( 0 );
		expect( room.max ).toBe( 284 );
	} );
} );

/**
 * A department list in a menu, as the block prints it.
 *
 * @param {Object}  options        What to print.
 * @param {boolean} options.stay   A list that stays open.
 * @param {boolean} options.others Other items in the menu.
 * @return {HTMLElement} The department item.
 */
const addDepartment = ( { stay = false, others = true } = {} ) => {
	const menu = document.createElement( 'ul' );
	const row = (
		name
	) => `<li class="wp-block-purplish-wardrobe purplish-wardrobe-row" data-open="hover">
		<a class="purplish-wardrobe-link" href="/${ name }/">${ name }</a>
		<button type="button" class="purplish-wardrobe-toggle" aria-expanded="false">${ name }</button>
		<div class="purplish-wardrobe-panel" hidden><div class="purplish-wardrobe-inner"><a href="/${ name }/new/">New</a></div></div>
	</li>`;
	const head = stay
		? ''
		: `<a class="purplish-wardrobe-link" href="/shop/">All</a>
		<button type="button" class="purplish-wardrobe-toggle" aria-expanded="false">All</button>`;
	menu.innerHTML = `<li class="wp-block-purplish-wardrobe purplish-wardrobe-department${
		stay ? ' purplish-wardrobe-stay' : ''
	}" data-open="click">
		<div class="purplish-wardrobe-tabs">
			<button type="button" class="purplish-wardrobe-tab" data-tab="categories" aria-pressed="true">Categories</button>
			<button type="button" class="purplish-wardrobe-tab" data-tab="menu" aria-pressed="false">Menu</button>
		</div>
		${ head }
		<div class="purplish-wardrobe-panel purplish-wardrobe-list"${
			stay ? '' : ' hidden'
		}><ul class="purplish-wardrobe-rows">${ row( 'coats' ) }${ row(
			'knits'
		) }<li class="wp-block-purplish-wardrobe purplish-wardrobe-row"><a class="purplish-wardrobe-link" href="/gifts/">Gifts</a></li></ul></div>
	</li>${ others ? '<li><a href="/stories/">Stories</a></li>' : '' }`;
	// The front-end rule that swaps the link for the button.
	const style = document.createElement( 'style' );
	style.textContent =
		'.is-ready > .purplish-wardrobe-link { display: none; }';
	document.body.append( style, menu );
	const item = menu.firstElementChild;
	item.querySelectorAll( '.wp-block-purplish-wardrobe' ).forEach( wardrobe );
	wardrobe( item );
	return item;
};

describe( 'department', () => {
	afterEach( () => {
		document.body.innerHTML = '';
	} );

	it( 'needs rows', () => {
		expect( department( document.createElement( 'li' ) ) ).toBeNull();
	} );

	it( 'keeps the list open while a row opens, one row at a time', () => {
		const item = addDepartment();
		department( item );
		const list = item.querySelector( '.purplish-wardrobe-list' );
		const [ coats, knits ] = item.querySelectorAll(
			'.purplish-wardrobe-row > .purplish-wardrobe-toggle'
		);

		item.querySelector( ':scope > .purplish-wardrobe-toggle' ).click();
		coats.click();
		expect( list.hidden ).toBe( false );
		expect( coats.getAttribute( 'aria-expanded' ) ).toBe( 'true' );

		knits.click();
		expect( list.hidden ).toBe( false );
		expect( coats.getAttribute( 'aria-expanded' ) ).toBe( 'false' );
		expect( knits.getAttribute( 'aria-expanded' ) ).toBe( 'true' );
	} );

	it( 'closes the open row with the list', () => {
		const item = addDepartment();
		const toggle = item.querySelector(
			':scope > .purplish-wardrobe-toggle'
		);
		const coats = item.querySelector(
			'.purplish-wardrobe-row > .purplish-wardrobe-toggle'
		);

		toggle.click();
		coats.click();
		toggle.click();
		expect( coats.getAttribute( 'aria-expanded' ) ).toBe( 'false' );
		expect( coats.nextElementSibling.hidden ).toBe( true );
	} );

	it( 'sets the room for a row panel beside the list', () => {
		const item = addDepartment( { stay: true } );
		const coats = item.querySelector(
			'.purplish-wardrobe-row > .purplish-wardrobe-toggle'
		);
		coats.click();
		expect(
			coats.nextElementSibling.style.getPropertyValue(
				'--purplish-wardrobe-room'
			)
		).toMatch( /px$/ );
	} );

	it( 'switches between the Categories and Menu tabs', () => {
		const item = addDepartment();
		const { show } = department( item );
		const [ categories, menu ] = item.querySelectorAll(
			'.purplish-wardrobe-tab'
		);

		expect( item.classList.contains( 'is-tabbed' ) ).toBe( true );
		menu.click();
		expect( item.classList.contains( 'is-tab-menu' ) ).toBe( true );
		expect( menu.getAttribute( 'aria-pressed' ) ).toBe( 'true' );
		expect( categories.getAttribute( 'aria-pressed' ) ).toBe( 'false' );

		show( 'categories' );
		expect( item.classList.contains( 'is-tab-menu' ) ).toBe( false );
		expect( categories.getAttribute( 'aria-pressed' ) ).toBe( 'true' );
	} );

	it( 'leaves the tabs off with nothing else in the menu', () => {
		const item = addDepartment( { others: false } );
		department( item );
		expect( item.classList.contains( 'is-tabbed' ) ).toBe( false );
	} );

	it( 'moves between rows with the arrow keys', () => {
		const item = addDepartment( { stay: true } );
		department( item );
		const rows = item.querySelector( '.purplish-wardrobe-rows' );
		const [ coats, knits ] = rows.querySelectorAll(
			'.purplish-wardrobe-row > .purplish-wardrobe-toggle'
		);
		const gifts = rows.querySelector(
			'.purplish-wardrobe-row:last-child > .purplish-wardrobe-link'
		);
		const press = ( key ) =>
			document.activeElement.dispatchEvent(
				new window.KeyboardEvent( 'keydown', { key, bubbles: true } )
			);

		coats.focus();
		press( 'ArrowDown' );
		expect( document.activeElement ).toBe( knits );
		press( 'End' );
		expect( document.activeElement ).toBe( gifts );
		press( 'ArrowDown' );
		expect( document.activeElement ).toBe( gifts );
		press( 'Home' );
		expect( document.activeElement ).toBe( coats );

		press( 'ArrowRight' );
		expect( coats.getAttribute( 'aria-expanded' ) ).toBe( 'true' );
		expect( document.activeElement.getAttribute( 'href' ) ).toBe(
			'/coats/new/'
		);
		press( 'ArrowLeft' );
		expect( coats.getAttribute( 'aria-expanded' ) ).toBe( 'false' );
		expect( document.activeElement ).toBe( coats );
	} );

	it( 'leaves hover alone on a phone list', () => {
		jest.useFakeTimers();
		const item = addDepartment( { stay: true } );
		const row = item.querySelector( '.purplish-wardrobe-row' );
		row.style.setProperty( '--purplish-wardrobe-stacked', '1' );

		pointer( row, 'pointerenter' );
		jest.advanceTimersByTime( OPEN_DELAY );
		expect( row.querySelector( '.purplish-wardrobe-panel' ).hidden ).toBe(
			true
		);
		jest.useRealTimers();
	} );

	it( 'offers the icons PHP draws', () => {
		const php = readFileSync(
			join( __dirname, '../../src/Blocks/Wardrobe.php' ),
			'utf8'
		);
		const start = php.indexOf( 'const ICONS = array(' );
		const list = php
			.slice( start, php.indexOf( ');', start ) )
			.split( '(' )[ 1 ]
			.split( ',' )
			.map( ( name ) => name.trim().replace( /'/g, '' ) );
		expect( list ).toEqual( ICONS );
	} );
} );
