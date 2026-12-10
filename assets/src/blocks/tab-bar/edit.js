/**
 * The Tab Bar in the editor: the server's own bar, shown in place rather
 * than fixed to the screen, and the panel that picks and orders the tabs.
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Button,
	Flex,
	FlexBlock,
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import metadata from './block.json';
import { ICONS, MOST, add, available, move, remove, update } from './tabs';

const NAMES = {
	shop: __( 'Shop', 'purplish' ),
	filters: __( 'Filters', 'purplish' ),
	search: __( 'Search', 'purplish' ),
	account: __( 'Account', 'purplish' ),
	cart: __( 'Cart', 'purplish' ),
	menu: __( 'Menu', 'purplish' ),
	link: __( 'Custom link', 'purplish' ),
};

const NOTES = {
	shop: __( 'Opens the shop page.', 'purplish' ),
	filters: __(
		'Shows on product archives only, and opens the Product Filters block’s overlay.',
		'purplish'
	),
	search: __(
		'Opens a search field with Purplish Instant Search.',
		'purplish'
	),
	account: __( 'Opens My account.', 'purplish' ),
	cart: __(
		'Shows the Mini-Cart’s count and opens its drawer. Goes to the Cart page when the page has no Mini-Cart.',
		'purplish'
	),
	menu: __(
		'Opens the phone menu of the page’s Navigation block. Hidden when the page has none.',
		'purplish'
	),
	link: '',
};

const ICON_NAMES = {
	heart: __( 'Heart', 'purplish' ),
	star: __( 'Star', 'purplish' ),
	pin: __( 'Pin', 'purplish' ),
	chat: __( 'Chat', 'purplish' ),
	gift: __( 'Gift', 'purplish' ),
	bag: __( 'Bag', 'purplish' ),
};

/**
 * The editor view and the block panel.
 *
 * @param {Object}                    props               Block props.
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Saves attributes.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { tabs, labels } = attributes;
	const blockProps = useBlockProps();
	const save = ( next ) => setAttributes( { tabs: next } );
	const left = available( tabs );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Tabs', 'purplish' ) }>
					<p className="components-base-control__help">
						{ __(
							'Shows on phones only, fixed to the bottom of the screen. Put it in the Footer template part so every page has it.',
							'purplish'
						) }
					</p>
					{ tabs.map( ( tab, index ) => (
						<div
							key={ index }
							className="purplish-tab-bar-panel__tab"
							style={ {
								paddingBlock: '12px',
								borderTop: '1px solid #e0e0e0',
							} }
						>
							<Flex align="center">
								<FlexBlock>
									<strong>{ NAMES[ tab.type ] }</strong>
								</FlexBlock>
								<Button
									size="small"
									icon="arrow-up-alt2"
									label={ __( 'Move up', 'purplish' ) }
									disabled={ 0 === index }
									accessibleWhenDisabled
									onClick={ () =>
										save( move( tabs, index, -1 ) )
									}
								/>
								<Button
									size="small"
									icon="arrow-down-alt2"
									label={ __( 'Move down', 'purplish' ) }
									disabled={ index === tabs.length - 1 }
									accessibleWhenDisabled
									onClick={ () =>
										save( move( tabs, index, 1 ) )
									}
								/>
								<Button
									size="small"
									icon="no-alt"
									label={ sprintf(
										/* translators: %s: the tab's name. */
										__( 'Remove %s', 'purplish' ),
										NAMES[ tab.type ]
									) }
									onClick={ () =>
										save( remove( tabs, index ) )
									}
								/>
							</Flex>
							{ NOTES[ tab.type ] && (
								<p className="components-base-control__help">
									{ NOTES[ tab.type ] }
								</p>
							) }
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __( 'Label', 'purplish' ) }
								value={ tab.label || '' }
								placeholder={
									'link' === tab.type ? '' : NAMES[ tab.type ]
								}
								onChange={ ( value ) =>
									save(
										update( tabs, index, { label: value } )
									)
								}
							/>
							{ 'link' === tab.type && (
								<>
									<TextControl
										__next40pxDefaultSize
										__nextHasNoMarginBottom
										type="url"
										label={ __( 'URL', 'purplish' ) }
										help={
											tab.url
												? undefined
												: __(
														'The tab shows once it has a URL.',
														'purplish'
													)
										}
										value={ tab.url || '' }
										onChange={ ( value ) =>
											save(
												update( tabs, index, {
													url: value,
												} )
											)
										}
									/>
									<SelectControl
										__next40pxDefaultSize
										__nextHasNoMarginBottom
										label={ __( 'Icon', 'purplish' ) }
										value={ tab.icon || ICONS[ 0 ] }
										options={ ICONS.map( ( name ) => ( {
											value: name,
											label: ICON_NAMES[ name ],
										} ) ) }
										onChange={ ( value ) =>
											save(
												update( tabs, index, {
													icon: value,
												} )
											)
										}
									/>
								</>
							) }
						</div>
					) ) }
					{ left.length > 0 ? (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Add a tab', 'purplish' ) }
							value=""
							options={ [
								{
									value: '',
									label: __( 'Choose a tab', 'purplish' ),
								},
								...left.map( ( type ) => ( {
									value: type,
									label: NAMES[ type ],
								} ) ),
							] }
							onChange={ ( type ) =>
								type && save( add( tabs, type ) )
							}
						/>
					) : (
						<p className="components-base-control__help">
							{ sprintf(
								/* translators: %d: the most tabs the bar holds. */
								__( 'The bar holds %d tabs.', 'purplish' ),
								MOST
							) }
						</p>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Look', 'purplish' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Labels under the icons', 'purplish' ) }
						help={
							labels
								? undefined
								: __(
										'Screen readers still read each label.',
										'purplish'
									)
						}
						checked={ !! labels }
						onChange={ ( value ) =>
							setAttributes( { labels: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender
					block={ metadata.name }
					attributes={ attributes }
					skipBlockSupportAttributes
				/>
			</div>
		</>
	);
}
