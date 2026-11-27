/**
 * "Movement" inspector panel: what the row does by itself (nothing, a rotation
 * step by step, or a marquee) and what stops it.
 */
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { canMarquee, getMotion, getMotionAttributes } from '../../motion';

export default function MovementPanel( { attributes, setAttributes } ) {
	const set = ( name ) => ( value ) => setAttributes( { [ name ]: value } );

	const motion = getMotion( attributes );
	const marqueeAvailable = canMarquee( attributes );
	const speedOptions = [
		{
			value: 'slow',
			label: __(
				'Slow (20 px per second)',
				'definitivo-commerce-studio'
			),
		},
		{
			value: 'normal',
			label: __(
				'Normal (35 px per second)',
				'definitivo-commerce-studio'
			),
		},
		{
			value: 'fast',
			label: __(
				'Fast (50 px per second)',
				'definitivo-commerce-studio'
			),
		},
	];

	return (
		<PanelBody
			title={ __( 'Movement', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Movement', 'definitivo-commerce-studio' ) }
				value={ motion }
				options={ [
					{
						value: 'none',
						label: __( 'None', 'definitivo-commerce-studio' ),
					},
					{
						value: 'rotation',
						label: __(
							'Rotation (step by step)',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'marquee',
						label: __(
							'Marquee (continuous)',
							'definitivo-commerce-studio'
						),
						disabled: ! marqueeAvailable,
					},
				] }
				help={
					marqueeAvailable
						? __(
								'Off by default. The row moves by itself only while it scrolls.',
								'definitivo-commerce-studio'
							)
						: __(
								'The marquee needs a row of several products in a line, so it is not available in the Spotlight, Centered and Two Rows layouts.',
								'definitivo-commerce-studio'
							)
				}
				onChange={ ( value ) =>
					setAttributes( getMotionAttributes( value ) )
				}
			/>
			{ 'marquee' === motion && (
				<>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __( 'Speed', 'definitivo-commerce-studio' ) }
						value={ attributes.marqueeSpeed }
						options={ speedOptions }
						onChange={ set( 'marqueeSpeed' ) }
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Direction',
							'definitivo-commerce-studio'
						) }
						value={
							attributes.marqueeReverse ? 'reverse' : 'forward'
						}
						options={ [
							{
								value: 'forward',
								label: __(
									'In the reading direction',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'reverse',
								label: __(
									'In the opposite direction',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( {
								marqueeReverse: 'reverse' === value,
							} )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Marquee on mobile',
							'definitivo-commerce-studio'
						) }
						checked={ attributes.marqueeMobile }
						onChange={ set( 'marqueeMobile' ) }
					/>
					<p className="wpdefcs-panel-help">
						{ __(
							'A pause button shows above the row. The marquee stops while the pointer or the keyboard focus is on the row, for good after the visitor drags, touches or scrolls it, when the row is out of view, and when the visitor asks the device for less motion. The arrows, the indicators and the “View all” card do not show. It never runs in the editor.',
							'definitivo-commerce-studio'
						) }
					</p>
				</>
			) }
			{ 'rotation' === motion && (
				<>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Seconds between moves',
							'definitivo-commerce-studio'
						) }
						value={ attributes.rotateInterval }
						min={ 3 }
						max={ 15 }
						onChange={ ( value ) =>
							setAttributes( { rotateInterval: value || 6 } )
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Speed of a move',
							'definitivo-commerce-studio'
						) }
						value={ attributes.rotateSpeed }
						options={ [
							{
								value: 'slow',
								label: __(
									'Slow',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'normal',
								label: __(
									'Normal',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'fast',
								label: __(
									'Fast',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ set( 'rotateSpeed' ) }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Rotate on mobile',
							'definitivo-commerce-studio'
						) }
						checked={ attributes.rotateMobile }
						onChange={ set( 'rotateMobile' ) }
					/>
					<p className="wpdefcs-panel-help">
						{ __(
							'A pause button shows above the row. The rotation stops while the pointer or the keyboard focus is on the row, for good after the visitor uses it, when the row is out of view, and when the visitor asks the device for less motion. It never runs in the editor.',
							'definitivo-commerce-studio'
						) }
					</p>
				</>
			) }
		</PanelBody>
	);
}
