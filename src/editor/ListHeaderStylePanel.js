/**
 * "Heading" panel of the Styles tab of the lists of products: how the label,
 * the title and the text above the products look. The words are written
 * under Settings, or in the block itself.
 */
import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import FontField from './FontField';
import { BACKGROUND, COLOR, CORNER_RADIUS, TEXT } from './labels';

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {Object}                    props.controls      From useDesignControls().
 */
export default function ListHeaderStylePanel( {
	attributes,
	setAttributes,
	controls,
} ) {
	const { panel, fontSize, colorList, length, subheading, set, presets } =
		controls;

	return panel(
		__( 'Heading', 'definitivo-commerce-studio' ),
		<>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Alignment', 'definitivo-commerce-studio' ) }
				value={ attributes.headerAlign }
				options={ [
					{
						value: 'start',
						label: __(
							'At the start',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'center',
						label: __( 'Centered', 'definitivo-commerce-studio' ),
					},
				] }
				onChange={ set( 'headerAlign' ) }
			/>
			{ subheading( __( 'Label', 'definitivo-commerce-studio' ) ) }
			{ fontSize( 'headerLabelSize' ) }
			{ length( 'headerLabelRadius', CORNER_RADIUS, presets.fullRadius ) }
			{ colorList( [
				[ 'headerLabelColor', TEXT ],
				[ 'headerLabelBackgroundColor', BACKGROUND ],
			] ) }
			{ subheading( __( 'Title', 'definitivo-commerce-studio' ) ) }
			{ fontSize( 'headerTitleSize' ) }
			<FontField
				attributes={ attributes }
				setAttributes={ setAttributes }
				name="headerTitleFont"
			/>
			{ colorList( [
				[ 'headerTitleColor', COLOR ],
				[
					'headerHighlightColor',
					__( 'Highlighted words', 'definitivo-commerce-studio' ),
				],
			] ) }
			{ subheading( __( 'Subtitle', 'definitivo-commerce-studio' ) ) }
			{ fontSize( 'headerSubtitleSize' ) }
			{ colorList( [ [ 'headerSubtitleColor', COLOR ] ] ) }
		</>
	);
}
