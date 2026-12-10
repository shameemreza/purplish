/**
 * Wardrobe in the editor: the label sits in the menu like any item, and the
 * panel opens under the header while the item or anything inside it is
 * selected, with the same width and look as the front end. A new Wardrobe
 * starts with the layout from the block's example: links, three photo
 * tiles and a look card.
 *
 * A department list holds rows instead, each a Wardrobe whose panel opens
 * beside the list while the row is selected. A list that stays open shows
 * all the time, at full width even with the icon rail on.
 */
import {
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { getBlockType, getBlockTypes } from '@wordpress/blocks';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import {
	useEffect,
	useLayoutEffect,
	useMemo,
	useRef,
} from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import metadata from './block.json';
import { ICONS, iconNames } from './icons';
import { place } from './place';

const DEPARTMENT_ROWS = () => [
	[ metadata.name, { label: __( 'New in', 'purplish' ), icon: 'star' } ],
	[ metadata.name, { label: __( 'Coats', 'purplish' ), icon: 'shirt' } ],
	[ metadata.name, { label: __( 'Knitwear', 'purplish' ), icon: 'leaf' } ],
	[ metadata.name, { label: __( 'Gifts', 'purplish' ), icon: 'gift' } ],
];

/**
 * Block example blocks as an InnerBlocks template.
 *
 * @param {Object[]} blocks Blocks as name, attributes and innerBlocks.
 * @return {Array[]} Template.
 */
const toTemplate = ( blocks = [] ) =>
	blocks.map( ( block ) => [
		block.name,
		block.attributes || {},
		toTemplate( block.innerBlocks ),
	] );

export const chevron = (
	<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden>
		<path d="M6 9.5l6 6 6-6" />
	</svg>
);

const side = (
	<svg
		className="purplish-wardrobe-chevron"
		xmlns="http://www.w3.org/2000/svg"
		viewBox="0 0 24 24"
		aria-hidden
	>
		<path d="M9.5 6l6 6-6 6" />
	</svg>
);

const lines = (
	<svg
		className="purplish-wardrobe-lines"
		xmlns="http://www.w3.org/2000/svg"
		viewBox="0 0 24 24"
		aria-hidden
	>
		<path d="M4.5 7h15M4.5 12h15M4.5 17h15" />
	</svg>
);

/**
 * The editor view and the block panel.
 *
 * @param {Object}                    props               Block props.
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Saves attributes.
 * @param {string}                    props.clientId      Block client ID.
 * @param {boolean}                   props.isSelected    Whether it's selected.
 * @param {Object}                    props.context       Navigation context.
 */
export default function Edit( {
	attributes,
	setAttributes,
	clientId,
	isSelected,
	context,
} ) {
	const { label, url, width, look, mode, stay, rail, icon } = attributes;
	const row = 'department' === context[ 'purplish/wardrobeMode' ];
	const department = ! row && 'department' === mode;
	const { open, preview, empty } = useSelect(
		( select ) => {
			const store = select( blockEditorStore );
			return {
				open: store.hasSelectedInnerBlock( clientId, true ),
				preview: !! store.getSettings().isPreviewMode,
				empty: ! store.getBlockCount( clientId ),
			};
		},
		[ clientId ]
	);
	const shown = preview || isSelected || open || ( department && stay );
	const itemRef = useRef();
	const panelRef = useRef();

	// A new item gets a label to start from.
	useEffect( () => {
		if ( ! label && empty && ! preview ) {
			let start = __( 'Shop', 'purplish' );
			if ( department ) {
				start = __( 'All categories', 'purplish' );
			} else if ( row ) {
				start = __( 'Category', 'purplish' );
			}
			setAttributes( { label: start } );
		}
		// Only when it's added.
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [] );

	useLayoutEffect( () => {
		const item = itemRef.current;
		const panel = panelRef.current;
		if ( ! shown || preview || ! item || ! panel ) {
			return;
		}
		const view = item.ownerDocument.defaultView;
		const update = () => place( item, panel );
		update();
		view.addEventListener( 'resize', update );
		return () => view.removeEventListener( 'resize', update );
	}, [ shown, preview, width, look, stay ] );

	const blockProps = useBlockProps( {
		ref: itemRef,
		className: [
			'wp-block-navigation-item',
			'purplish-wardrobe-width-' + width,
			'purplish-wardrobe-look-' + look,
			department ? 'purplish-wardrobe-department' : '',
			department && stay ? 'purplish-wardrobe-stay' : '',
			row ? 'purplish-wardrobe-row' : '',
			shown ? 'is-open' : '',
			preview ? 'is-preview' : '',
		].join( ' ' ),
	} );
	// A panel takes any block but another Wardrobe; a list takes rows.
	const panelBlocks = useMemo(
		() =>
			getBlockTypes()
				.map( ( type ) => type.name )
				.filter( ( name ) => name !== metadata.name ),
		[]
	);
	const innerBlocksProps = useInnerBlocksProps(
		{
			className: department
				? 'purplish-wardrobe-rows'
				: 'purplish-wardrobe-inner',
		},
		department
			? {
					allowedBlocks: [ metadata.name ],
					template: DEPARTMENT_ROWS(),
					templateLock: false,
					orientation: 'vertical',
				}
			: {
					allowedBlocks: panelBlocks,
					template: toTemplate(
						getBlockType( metadata.name )?.example?.innerBlocks
					),
					templateLock: false,
				}
	);
	const names = iconNames();
	const showIcon = false !== context.showSubmenuIcon;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'purplish' ) }>
					<TextControl
						__next40pxDefaultSize
						label={ __( 'Link', 'purplish' ) }
						help={ __(
							'Phones and the Navigation overlay show the label as a link to this page. Leave it empty for the shop page.',
							'purplish'
						) }
						type="url"
						value={ url }
						onChange={ ( value ) =>
							setAttributes( { url: value } )
						}
					/>
					{ department && (
						<ToggleControl
							label={ __( 'Keep the list open', 'purplish' ) }
							help={ __(
								'Shows the rows as a column with no button, for a sidebar or the home page.',
								'purplish'
							) }
							checked={ stay }
							onChange={ ( value ) =>
								setAttributes( { stay: value } )
							}
						/>
					) }
					{ department && stay && (
						<ToggleControl
							label={ __( 'Icon rail on desktop', 'purplish' ) }
							help={ __(
								'Slims the column to its icons until a pointer or keyboard focus reaches it.',
								'purplish'
							) }
							checked={ rail }
							onChange={ ( value ) =>
								setAttributes( { rail: value } )
							}
						/>
					) }
					{ row && (
						<SelectControl
							__next40pxDefaultSize
							label={ __( 'Icon', 'purplish' ) }
							help={ __(
								'Shows before the label. The icon rail shows the first letter of a row without one.',
								'purplish'
							) }
							value={ icon }
							options={ [
								{ label: __( 'None', 'purplish' ), value: '' },
								...ICONS.map( ( name ) => ( {
									label: names[ name ],
									value: name,
								} ) ),
							] }
							onChange={ ( value ) =>
								setAttributes( { icon: value } )
							}
						/>
					) }
					{ ! department && (
						<SelectControl
							__next40pxDefaultSize
							label={ __( 'Panel width', 'purplish' ) }
							value={ width }
							options={ [
								{
									label: __( 'Wide', 'purplish' ),
									value: 'wide',
								},
								{
									label: __( 'Content', 'purplish' ),
									value: 'content',
								},
								{
									label: __( 'Full', 'purplish' ),
									value: 'full',
								},
							] }
							onChange={ ( value ) =>
								setAttributes( { width: value } )
							}
						/>
					) }
					<SelectControl
						__next40pxDefaultSize
						label={
							department
								? __( 'List look', 'purplish' )
								: __( 'Panel look', 'purplish' )
						}
						help={
							'flat' === look
								? __(
										'A flat sheet straight under the header.',
										'purplish'
									)
								: __(
										'A card with rounded corners and a soft shadow.',
										'purplish'
									)
						}
						value={ look }
						options={ [
							{ label: __( 'Card', 'purplish' ), value: 'card' },
							{ label: __( 'Flat', 'purplish' ), value: 'flat' },
						] }
						onChange={ ( value ) =>
							setAttributes( { look: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<li { ...blockProps }>
				<span className="wp-block-navigation-item__content purplish-wardrobe-toggle">
					{ department && ! stay && lines }
					<RichText
						tagName="span"
						className="wp-block-navigation-item__label"
						identifier="label"
						aria-label={ __( 'Menu label', 'purplish' ) }
						placeholder={ __( 'Add label…', 'purplish' ) }
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
						allowedFormats={ [] }
						withoutInteractiveFormatting
					/>
					{ row && side }
					{ ! row && showIcon && ! ( department && stay ) && chevron }
				</span>
				<div
					className={
						department
							? 'purplish-wardrobe-panel purplish-wardrobe-list'
							: 'purplish-wardrobe-panel'
					}
					ref={ panelRef }
				>
					{ department ? (
						<ul { ...innerBlocksProps } />
					) : (
						<div { ...innerBlocksProps } />
					) }
				</div>
			</li>
		</>
	);
}
