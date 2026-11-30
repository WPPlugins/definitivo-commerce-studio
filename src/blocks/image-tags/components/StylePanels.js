import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { useDesignControls } from '../../../editor/design-controls';
import FontField from '../../../editor/FontField';

const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );

/**
 * The Styles tab of the Tagged Image block: a panel for each element (the
 * photo, the tags and the seal), with its colors, its size and the rounding
 * of its corners.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function StylePanels( { attributes, setAttributes } ) {
	const { colorList, fontSize, help, length, panel, presets } =
		useDesignControls( attributes, setAttributes );

	return (
		<>
			{ panel(
				__( 'Photo', 'definitivo-commerce-studio' ),
				<>
					{ length(
						'photoWidth',
						__( 'Width', 'definitivo-commerce-studio' ),
						presets.width
					) }
					{ help(
						__(
							'Empty is as wide as its place. A width such as 480px makes it that wide at most, in the middle.',
							'definitivo-commerce-studio'
						)
					) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Shape', 'definitivo-commerce-studio' ) }
						help={ __(
							'With a shape, the photo has the same height whatever the photo is: the one of a product may be wide, square or tall.',
							'definitivo-commerce-studio'
						) }
						value={ attributes.photoRatio }
						options={ [
							{
								value: '',
								label: __(
									'The one of the photo',
									'definitivo-commerce-studio'
								),
							},
							{
								value: '16/9',
								label: __(
									'Wide (16:9)',
									'definitivo-commerce-studio'
								),
							},
							{
								value: '4/3',
								label: __(
									'Landscape (4:3)',
									'definitivo-commerce-studio'
								),
							},
							{
								value: '1/1',
								label: __(
									'Square (1:1)',
									'definitivo-commerce-studio'
								),
							},
							{
								value: '3/4',
								label: __(
									'Portrait (3:4)',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ ( photoRatio ) =>
							setAttributes( { photoRatio } )
						}
					/>
					{ '' !== attributes.photoRatio && (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'How the photo takes the shape',
								'definitivo-commerce-studio'
							) }
							value={ attributes.photoFit }
							options={ [
								{
									value: 'cover',
									label: __(
										'Cut to fill it',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'blur',
									label: __(
										'Whole photo over a blurred copy',
										'definitivo-commerce-studio'
									),
								},
							] }
							onChange={ ( photoFit ) =>
								setAttributes( { photoFit } )
							}
						/>
					) }
					{ length( 'photoRadius', CORNER_RADIUS, presets.radius ) }
				</>
			) }
			{ panel(
				__( 'Tags', 'definitivo-commerce-studio' ),
				<>
					{ colorList( [
						[
							'lightColor',
							__( 'Light', 'definitivo-commerce-studio' ),
						],
						[
							'darkColor',
							__( 'Dark', 'definitivo-commerce-studio' ),
						],
						[
							'accentColor',
							__( 'Accent', 'definitivo-commerce-studio' ),
						],
					] ) }
					{ help(
						__(
							'A light tag has the light color as its background and the dark one as its text; a dark tag is the reverse. The accent is also the color of the seal. Colors left empty follow the theme.',
							'definitivo-commerce-studio'
						)
					) }
					<FontField
						attributes={ attributes }
						setAttributes={ setAttributes }
						name="tagFont"
					/>
					{ fontSize( 'tagSize' ) }
					{ length( 'tagRadius', CORNER_RADIUS, presets.fullRadius ) }
				</>
			) }
			{ panel(
				__( 'Seal', 'definitivo-commerce-studio' ),
				<>
					{ colorList( [
						[
							'sealColor',
							__( 'Text', 'definitivo-commerce-studio' ),
						],
					] ) }
					<FontField
						attributes={ attributes }
						setAttributes={ setAttributes }
						name="sealFont"
					/>
					{ length(
						'sealSize',
						__( 'Size', 'definitivo-commerce-studio' ),
						presets.width
					) }
				</>
			) }
		</>
	);
}
