import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import BackdropPanel from '../../../editor/BackdropPanel';
import FontField from '../../../editor/FontField';
import GlowField from '../../../editor/GlowField';
import SchemePanel from '../../../editor/SchemePanel';
import SpacingPanel from '../../../editor/SpacingPanel';
import TitleFontFields from '../../../editor/TitleFontFields';
import { useDesignControls } from '../../../editor/design-controls';
import {
	BlockWidthField,
	ContentWidthField,
} from '../../../editor/WidthFields';

// Where an element sits in its place.
const ALIGN_OPTIONS = [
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
const STARS = __( 'Stars', 'definitivo-commerce-studio' );
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );
const FIELDS = 'wpdefcs-testimonials-fields';

// How the block is laid out.
const LAYOUT_OPTIONS = [
	{
		value: 'carousel',
		label: __( 'Carousel', 'definitivo-commerce-studio' ),
	},
	{
		value: 'spotlight',
		label: __( 'Spotlight', 'definitivo-commerce-studio' ),
	},
];

// How many cards are in view on each device.
const VISIBLE = [
	[
		'visibleDesktop',
		__( 'Cards in view on a computer', 'definitivo-commerce-studio' ),
		4,
		3,
	],
	[
		'visibleTablet',
		__( 'Cards in view on a tablet', 'definitivo-commerce-studio' ),
		3,
		2,
	],
	[
		'visibleMobile',
		__( 'Cards in view on a phone', 'definitivo-commerce-studio' ),
		2,
		1,
	],
];

/**
 * The Styles tab of the Testimonials block: how wide the block and its content
 * are, how the row of cards slides, the general colors and, for each element,
 * a panel with its own colors, the size of its text, the rounding of its
 * corners when it is a box and where it sits.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function StylePanels( { attributes, setAttributes } ) {
	const { colorList, fontSize, help, length, option, panel, presets } =
		useDesignControls( attributes, setAttributes );
	const radiusField = ( name ) =>
		length( name, CORNER_RADIUS, presets.fullRadius );
	const isSpotlight = 'spotlight' === attributes.layoutName;
	// The font of an element, with the name of what it is the font of.
	const font = ( name, label ) => (
		<FontField
			attributes={ attributes }
			setAttributes={ setAttributes }
			name={ name }
			label={ label }
		/>
	);
	const toggle = ( name, label ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			checked={ false !== attributes[ name ] }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
		/>
	);

	// The panel of an element; the corners come only for a box.
	const element = ( title, { colors, size, radius, align, more } ) =>
		panel(
			title,
			<>
				{ colors && colorList( colors ) }
				{ size && fontSize( size ) }
				{ radius && radiusField( radius ) }
				{ more }
				{ align && option( align, ALIGNMENT, ALIGN_OPTIONS ) }
			</>
		);

	return (
		<>
			<SchemePanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<PanelBody
				title={ __( 'Width', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<BlockWidthField
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
					<ContentWidthField
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
				</div>
			</PanelBody>
			<PanelBody
				title={ __( 'Layout', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					{ option(
						'layoutName',
						__( 'Layout', 'definitivo-commerce-studio' ),
						LAYOUT_OPTIONS
					) }
					{ help(
						isSpotlight
							? __(
									'The average rating is very large beside the testimonials. The first testimonial is a large card and the others are smaller, under it, all in view.',
									'definitivo-commerce-studio'
								)
							: __(
									'The testimonials are cards in a row that slides.',
									'definitivo-commerce-studio'
								)
					) }
				</div>
			</PanelBody>
			{ ! isSpotlight && (
				<PanelBody
					title={ __( 'Carousel', 'definitivo-commerce-studio' ) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						{ VISIBLE.map( ( [ name, label, max, fallback ] ) => (
							<RangeControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								key={ name }
								label={ label }
								value={ attributes[ name ] ?? fallback }
								min={ 1 }
								max={ max }
								onChange={ ( value ) =>
									setAttributes( {
										[ name ]: value ?? fallback,
									} )
								}
							/>
						) ) }
						{ toggle(
							'showArrows',
							__(
								'Show the arrows',
								'definitivo-commerce-studio'
							)
						) }
						{ toggle(
							'showDots',
							__( 'Show the dots', 'definitivo-commerce-studio' )
						) }
						<p className="components-base-control__help">
							{ __(
								'The arrows and the dots appear on the site when there are more testimonials than fit in the row. The row also slides with a finger and with the keyboard.',
								'definitivo-commerce-studio'
							) }
						</p>
					</div>
				</PanelBody>
			) }
			<PanelBody
				title={ __( 'General colors', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<GlowField
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				{ colorList( [
					[
						'accentColor',
						__( 'Accent', 'definitivo-commerce-studio' ),
					],
					[ 'surfaceColor', BACKGROUND ],
					[ 'inkColor', TEXT ],
				] ) }
				{ help(
					__(
						'A color left empty follows the theme. The accent colors the label, the highlighted words, the icons and the arrows, until an element has a color of its own.',
						'definitivo-commerce-studio'
					)
				) }
			</PanelBody>
			<SpacingPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<BackdropPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			{ element( __( 'Label', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'labelColor', TEXT ],
					[ 'labelBackgroundColor', BACKGROUND ],
				],
				size: 'labelSize',
				radius: 'labelRadius',
				more: font( 'labelFont' ),
				align: 'labelAlign',
			} ) }
			{ element( __( 'Title', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'titleColor', COLOR ],
					[
						'highlightColor',
						__( 'Highlighted words', 'definitivo-commerce-studio' ),
					],
				],
				size: 'titleSize',
				more: (
					<TitleFontFields
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
				),
				align: 'titleAlign',
			} ) }
			{ element( TEXT, {
				colors: [ [ 'descriptionColor', COLOR ] ],
				size: 'descriptionSize',
				align: 'descriptionAlign',
			} ) }
			{ element( __( 'Average rating', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'scoreColor',
						__( 'Score', 'definitivo-commerce-studio' ),
					],
					[ 'starsColor', STARS ],
					[ 'summaryColor', TEXT ],
				],
				size: 'summarySize',
				more: (
					<>
						{ length(
							'scoreSize',
							__( 'Score size', 'definitivo-commerce-studio' ),
							[]
						) }
						{ font(
							'scoreFont',
							__(
								'Font of the score',
								'definitivo-commerce-studio'
							)
						) }
						{ font(
							'summaryFont',
							__(
								'Font of the text',
								'definitivo-commerce-studio'
							)
						) }
					</>
				),
				align: 'summaryAlign',
			} ) }
			{ element(
				__( 'Testimonial cards', 'definitivo-commerce-studio' ),
				{
					colors: [
						[ 'cardBackgroundColor', BACKGROUND ],
						[
							'nameColor',
							__( 'Name', 'definitivo-commerce-studio' ),
						],
						[
							'verifiedColor',
							__(
								'Verified purchase',
								'definitivo-commerce-studio'
							),
						],
						[
							'verifiedIconColor',
							__( 'Check mark', 'definitivo-commerce-studio' ),
						],
						[
							'quoteColor',
							__( 'Quote', 'definitivo-commerce-studio' ),
						],
						[
							'quoteMarkColor',
							__(
								'Quotation mark',
								'definitivo-commerce-studio'
							),
						],
					],
					size: 'quoteSize',
					radius: 'cardRadius',
					more: (
						<>
							{ length(
								'nameSize',
								__( 'Name size', 'definitivo-commerce-studio' ),
								[]
							) }
							{ length(
								'cardGap',
								__(
									'Space between cards',
									'definitivo-commerce-studio'
								),
								presets.spacing
							) }
							{ font(
								'quoteFont',
								__(
									'Font of the quote',
									'definitivo-commerce-studio'
								)
							) }
							{ font(
								'nameFont',
								__(
									'Font of the name',
									'definitivo-commerce-studio'
								)
							) }
						</>
					),
					align: 'cardAlign',
				}
			) }
			{ isSpotlight &&
				element(
					__(
						'Large and accent cards',
						'definitivo-commerce-studio'
					),
					{
						colors: [
							[
								'featuredBackgroundColor',
								__(
									'Background of the large card',
									'definitivo-commerce-studio'
								),
							],
							[
								'featuredTextColor',
								__(
									'Text of the large card',
									'definitivo-commerce-studio'
								),
							],
							[
								'accentCardBackgroundColor',
								__(
									'Background of the accent card',
									'definitivo-commerce-studio'
								),
							],
							[
								'accentCardTextColor',
								__(
									'Text of the accent card',
									'definitivo-commerce-studio'
								),
							],
						],
					}
				) }
			{ element( __( 'Facts', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'stripBackgroundColor', BACKGROUND ],
					[ 'stripIconColor', ICON ],
					[
						'stripTitleColor',
						__( 'Title', 'definitivo-commerce-studio' ),
					],
					[ 'stripTextColor', TEXT ],
				],
				size: 'stripSize',
				radius: 'stripRadius',
			} ) }
			{ ! isSpotlight &&
				element(
					__( 'Arrows and dots', 'definitivo-commerce-studio' ),
					{
						colors: [
							[ 'arrowColor', ICON ],
							[ 'arrowBackgroundColor', BACKGROUND ],
							[
								'dotColor',
								__( 'Dots', 'definitivo-commerce-studio' ),
							],
						],
						radius: 'arrowRadius',
					}
				) }
		</>
	);
}
