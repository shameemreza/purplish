/**
 * Buy now panel on Add to Cart + Options: a second button that adds the
 * product and goes to checkout, with its own label, color and what happens
 * to the rest of the cart.
 */
import {
	BaseControl,
	ColorPalette,
	PanelBody,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSettings } from '@wordpress/block-editor';
import { useInstanceId } from '@wordpress/compose';
import { __ } from '@wordpress/i18n';

/**
 * The panel.
 *
 * @param {Object}                  props          Panel props.
 * @param {Object}                  props.saved    The block's saved `purplish` attribute.
 * @param {(saved: Object) => void} props.setSaved Saves a new `purplish` attribute.
 */
export default function BuyNowPanel( { saved, setSaved } ) {
	const [ palette ] = useSettings( 'color.palette' );
	const colorId = useInstanceId( BuyNowPanel, 'purplish-buynow-color' );
	const on = true === saved.buynow;
	const save = ( changes ) => setSaved( { ...saved, ...changes } );

	return (
		<PanelBody title={ __( 'Buy now', 'purplish' ) } initialOpen={ on }>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Buy now button', 'purplish' ) }
				help={ __(
					'A second button under Add to cart. It adds the product with the picked options, quantity and ticked matching extras, then opens checkout. With the sticky bar on, it shows in the bar too.',
					'purplish'
				) }
				checked={ on }
				onChange={ ( buynow ) =>
					save( { buynow: buynow || undefined } )
				}
			/>
			{ on && (
				<>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Label', 'purplish' ) }
						placeholder={ __( 'Buy now', 'purplish' ) }
						value={
							'string' === typeof saved.buynowlabel
								? saved.buynowlabel
								: ''
						}
						onChange={ ( buynowlabel ) =>
							save( { buynowlabel: buynowlabel || undefined } )
						}
					/>
					<BaseControl
						__nextHasNoMarginBottom
						id={ colorId }
						label={ __( 'Button color', 'purplish' ) }
						help={ __(
							'Text in black or white, whichever reads better. Leave it empty for the add to cart button’s color.',
							'purplish'
						) }
					>
						<ColorPalette
							colors={ palette || [] }
							value={ saved.buynowcolor }
							onChange={ ( buynowcolor ) =>
								save( { buynowcolor } )
							}
							clearable
						/>
					</BaseControl>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Empty the cart first', 'purplish' ) }
						help={ __(
							'Takes other products out of the cart, so checkout has only this one. Off keeps them.',
							'purplish'
						) }
						checked={ true === saved.buynowclear }
						onChange={ ( buynowclear ) =>
							save( { buynowclear: buynowclear || undefined } )
						}
					/>
				</>
			) }
		</PanelBody>
	);
}
