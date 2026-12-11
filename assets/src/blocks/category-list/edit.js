/**
 * The Category List in the editor: the server's own menu items, and the
 * panel that picks which categories they are.
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import metadata from './block.json';
import { choices } from './choices';

const DEEPEST = 3;

/**
 * Shown in place of the items when there are none to print.
 */
const Empty = () => (
	<p className="purplish-category-list-empty">
		{ __(
			'No categories to show here yet. Pick another parent, or turn off Hide empty categories.',
			'purplish'
		) }
	</p>
);

/**
 * The editor view and the block panel.
 *
 * @param {Object}                    props               Block props.
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Saves attributes.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { parent, depth, hideEmpty } = attributes;
	const blockProps = useBlockProps( {
		className: 'purplish-category-list-preview',
	} );

	const terms = useSelect(
		( select ) =>
			select( 'core' ).getEntityRecords( 'taxonomy', 'product_cat', {
				per_page: -1,
				_fields: 'id,name,parent',
				context: 'view',
			} ),
		[]
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Categories', 'purplish' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Show', 'purplish' ) }
						help={ __(
							'The top-level categories, or the children of one category.',
							'purplish'
						) }
						value={ String( parent ) }
						options={
							terms
								? choices(
										terms,
										__( 'Top-level categories', 'purplish' )
									)
								: [
										{
											value: String( parent ),
											label: __( 'Loading…', 'purplish' ),
										},
									]
						}
						onChange={ ( value ) =>
							setAttributes( {
								parent: parseInt( value, 10 ) || 0,
							} )
						}
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Levels', 'purplish' ) }
						help={ __(
							'Levels under the first open as submenus. The phone menu shows them open.',
							'purplish'
						) }
						value={ depth }
						min={ 1 }
						max={ DEEPEST }
						onChange={ ( value ) =>
							setAttributes( {
								depth: Math.max(
									1,
									Math.min( DEEPEST, value || 1 )
								),
							} )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Hide empty categories', 'purplish' ) }
						help={ __(
							'A category with products only in its children still shows.',
							'purplish'
						) }
						checked={ !! hideEmpty }
						onChange={ ( value ) =>
							setAttributes( { hideEmpty: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender
					block={ metadata.name }
					attributes={ attributes }
					skipBlockSupportAttributes
					EmptyResponsePlaceholder={ Empty }
				/>
			</div>
		</>
	);
}
