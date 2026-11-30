/**
 * The groups of the Styles tab for the layouts redone in the model of decision
 * 0017, the Strip and the Launch (docs/design/product-hero-painel-faixa.md, 3.7;
 * product-hero-painel-lancamento.md, 2.7): the layout and the strength of the
 * background, the widths and the accent color. What a layout does not read is
 * not here.
 */
import { Button, PanelBody, SelectControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import { useDesignControls } from '../../../editor/design-controls';
import useDevice from '../../../editor/use-device';
import ContrastNotice from './ContrastNotice';
import { HeightField } from './DeviceFields';
import { BlockWidthField, ContentWidthField } from './WidthFields';

const TONES = () => [
	{ value: 'soft', label: __( 'Soft', 'definitivo-commerce-studio' ) },
	{
		value: 'medium',
		label: __( 'Medium', 'definitivo-commerce-studio' ),
	},
	{
		value: 'strong',
		label: __( 'Strong', 'definitivo-commerce-studio' ),
	},
];

// The tone each layout draws while the block has none of its own (empty).
const LAYOUT_TONE = { split: 'medium' };

// The side is the start or the end of the line, so a right-to-left site
// turns it around by itself.
const SIDES = () => [
	{ value: 'end', label: __( 'End', 'definitivo-commerce-studio' ) },
	{ value: 'start', label: __( 'Start', 'definitivo-commerce-studio' ) },
];

const SPACINGS = () => [
	{
		value: 'compact',
		label: __( 'Compact', 'definitivo-commerce-studio' ),
	},
	{
		value: 'medium',
		label: __( 'Medium', 'definitivo-commerce-studio' ),
	},
	{ value: 'roomy', label: __( 'Roomy', 'definitivo-commerce-studio' ) },
];

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes     Attributes of the Hero.
 * @param {(changes: Object) => void} props.setAttributes  Updates them.
 * @param {Object}                    props.activeLayout   The layout in use.
 * @param {() => void=}               props.onChooseLayout Opens the gallery; none when the
 *                                                         block has one layout.
 * @param {Object|null}               props.contrast       What the contrast check says.
 * @return {Object} The groups.
 */
export default function LayoutStyles( {
	attributes,
	setAttributes,
	activeLayout,
	onChooseLayout,
	contrast,
} ) {
	const { colorList } = useDesignControls( attributes, setAttributes );
	const [ device, onDevice ] = useDevice();
	// The Spotlight has its product in the middle: it has no side.
	const hasSide = 'spotlight' !== attributes.layoutName;
	const select = ( name, label, options, value ) => (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			className="wpdefcs-panel-field"
			label={ label }
			value={ value ?? attributes[ name ] }
			options={ options }
			onChange={ ( chosen ) => setAttributes( { [ name ]: chosen } ) }
		/>
	);

	return (
		<>
			<PanelBody title={ __( 'Layout', 'definitivo-commerce-studio' ) }>
				{ onChooseLayout && (
					<>
						<p className="wpdefcs-active-layout">
							{ __( 'Layout:', 'definitivo-commerce-studio' ) }{ ' ' }
							<strong>{ activeLayout.title }</strong>
						</p>
						<Button variant="secondary" onClick={ onChooseLayout }>
							{ __(
								'Choose layout',
								'definitivo-commerce-studio'
							) }
						</Button>
					</>
				) }
				<HeightField
					attributes={ attributes }
					setAttributes={ setAttributes }
					device={ device }
					onDevice={ onDevice }
				/>
				{ select(
					'toneStrength',
					__( 'Background strength', 'definitivo-commerce-studio' ),
					TONES(),
					attributes.toneStrength ||
						LAYOUT_TONE[ attributes.layoutName ] ||
						'strong'
				) }
				{ hasSide &&
					select(
						'imageSide',
						__( 'Image side', 'definitivo-commerce-studio' ),
						SIDES()
					) }
				{ select(
					'spacingScale',
					__( 'Spacing', 'definitivo-commerce-studio' ),
					SPACINGS()
				) }
			</PanelBody>
			<PanelBody
				title={ __( 'Width', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<BlockWidthField
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<ContentWidthField
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</PanelBody>
			<PanelBody
				title={ __( 'Colors', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				{ colorList( [
					[
						'accentColor',
						__( 'Accent color', 'definitivo-commerce-studio' ),
					],
					[
						'secondaryColor',
						__( 'Secondary text', 'definitivo-commerce-studio' ),
					],
				] ) }
				<p className="components-base-control__help">
					{ sprintf(
						/* translators: %s: the layout name. */
						__(
							'Empty follows the theme. The accent color tints the field of the %s.',
							'definitivo-commerce-studio'
						),
						activeLayout.title
					) }
				</p>
				<ContrastNotice result={ contrast } />
			</PanelBody>
		</>
	);
}
