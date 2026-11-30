import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import { useDesignControls } from '../../../editor/design-controls';
import FontField from '../../../editor/FontField';

// Where an element sits in its place; the first is where the layout puts it.
const ALIGN_OPTIONS = [
	{
		value: '',
		label: __( 'Layout', 'definitivo-commerce-studio' ),
	},
	{
		value: 'start',
		label: __( 'Start', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignLeft } />,
	},
	{
		value: 'center',
		label: __( 'Center', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignCenter } />,
	},
	{
		value: 'end',
		label: __( 'End', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignRight } />,
	},
];

const ALIGNMENT = __( 'Alignment', 'definitivo-commerce-studio' );
const COLOR = __( 'Color', 'definitivo-commerce-studio' );
const TEXT = __( 'Text', 'definitivo-commerce-studio' );
const BACKGROUND = __( 'Background', 'definitivo-commerce-studio' );
const ICON = __( 'Icon', 'definitivo-commerce-studio' );
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );

/**
 * The panels of the Styles tab that belong to one element each: its colors,
 * the size of its text, the rounding of its corners when it is a box, and where
 * it sits. Everything starts empty, which is what the layout, the accent and
 * the theme give the element.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @return {Object} The panels.
 */
export default function ElementStyles( { attributes, setAttributes } ) {
	const { colorList, fontSize, help, length, option, panel, presets } =
		useDesignControls( attributes, setAttributes );
	const radiusField = ( name, label = CORNER_RADIUS ) =>
		length( name, label, presets.fullRadius );

	// The panel of an element; the corners come only for a box.
	const element = ( title, { colors, size, radius, align, more, font } ) =>
		panel(
			title,
			<>
				{ colors && colorList( colors ) }
				{ font && (
					<FontField
						attributes={ attributes }
						setAttributes={ setAttributes }
						name={ font }
					/>
				) }
				{ size && fontSize( size ) }
				{ radius && radiusField( radius ) }
				{ more }
				{ align && option( align, ALIGNMENT, ALIGN_OPTIONS ) }
			</>
		);

	return (
		<>
			{ element( __( 'Label', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'labelColor', TEXT ],
					[ 'labelBackgroundColor', BACKGROUND ],
				],
				size: 'labelSize',
				radius: 'labelRadius',
				align: 'labelAlign',
			} ) }
			{ element( __( 'Title', 'definitivo-commerce-studio' ), {
				colors: [ [ 'titleColor', COLOR ] ],
				font: 'titleFont',
				size: 'titleSize',
				align: 'titleAlign',
			} ) }
			{ element( __( 'Subtitle', 'definitivo-commerce-studio' ), {
				colors: [ [ 'subtitleColor', COLOR ] ],
				size: 'subtitleSize',
				align: 'subtitleAlign',
			} ) }
			{ element( __( 'Summary', 'definitivo-commerce-studio' ), {
				colors: [ [ 'summaryColor', COLOR ] ],
				size: 'summarySize',
				align: 'summaryAlign',
			} ) }
			{ element( __( 'Rating', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'ratingColor',
						__( 'Stars', 'definitivo-commerce-studio' ),
					],
				],
				size: 'ratingSize',
				align: 'ratingAlign',
			} ) }
			{ element( __( 'Price', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'priceColor', COLOR ],
					[
						'oldPriceColor',
						__( 'Old price', 'definitivo-commerce-studio' ),
					],
					[
						'saleBadgeColor',
						__(
							'Discount badge text',
							'definitivo-commerce-studio'
						),
					],
					[
						'saleBadgeBackground',
						__(
							'Discount badge background',
							'definitivo-commerce-studio'
						),
					],
				],
				size: 'priceSize',
				more: radiusField(
					'saleBadgeRadius',
					__(
						'Discount badge corner radius',
						'definitivo-commerce-studio'
					)
				),
				align: 'priceAlign',
			} ) }
			{ element( __( 'Countdown', 'definitivo-commerce-studio' ), {
				colors: [ [ 'countdownColor', COLOR ] ],
				size: 'countdownSize',
				align: 'countdownAlign',
			} ) }
			{ element( __( 'Buttons', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'buttonTextColor',
						__( 'Main button text', 'definitivo-commerce-studio' ),
					],
					[
						'buttonBackgroundColor',
						__(
							'Main button background',
							'definitivo-commerce-studio'
						),
					],
					[
						'secondButtonTextColor',
						__(
							'Second button text',
							'definitivo-commerce-studio'
						),
					],
					[
						'secondButtonBorderColor',
						__(
							'Second button border',
							'definitivo-commerce-studio'
						),
					],
				],
				size: 'buttonSize',
				radius: 'buttonRadius',
				align: 'buttonsAlign',
			} ) }
			{ element( __( 'Trust line', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'trustColor', TEXT ],
					[ 'trustIconColor', ICON ],
				],
				size: 'trustSize',
				align: 'trustAlign',
			} ) }
			{ element( __( 'Social proof', 'definitivo-commerce-studio' ), {
				colors: [ [ 'proofColor', COLOR ] ],
				size: 'proofSize',
				align: 'proofAlign',
			} ) }
			{ element( __( 'Image', 'definitivo-commerce-studio' ), {
				radius: 'imageRadius',
				more: help(
					__(
						'The photo that fills its half of the block keeps its square corners.',
						'definitivo-commerce-studio'
					)
				),
			} ) }
			{ element( __( 'List cards', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'cardsColor', BACKGROUND ],
					[
						'cardTitleColor',
						__( 'Title', 'definitivo-commerce-studio' ),
					],
					[ 'cardTextColor', TEXT ],
					[ 'cardIconColor', ICON ],
				],
				size: 'cardSize',
				radius: 'cardRadius',
				more: help(
					__(
						'The cards of the benefits and of the guarantees.',
						'definitivo-commerce-studio'
					)
				),
			} ) }
		</>
	);
}
