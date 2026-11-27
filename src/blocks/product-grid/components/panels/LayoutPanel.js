import { Button, RangeControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import { DEFAULT } from '../../../../editor/labels';
import { DEFAULT_GAP } from './defaults';

const COLUMN_FIELDS = [
	{
		name: 'columnsDesktop',
		label: __( 'Desktop', 'definitivo-commerce-studio' ),
		max: 6,
	},
	{
		name: 'columnsTablet',
		label: __( 'Tablet', 'definitivo-commerce-studio' ),
		max: 4,
	},
	{
		name: 'columnsMobile',
		label: __( 'Mobile', 'definitivo-commerce-studio' ),
		max: 2,
	},
];

/**
 * Width, layout, columns and spacing of the grid.
 *
 * @param {Object}                       props
 * @param {Object}                       props.attributes      Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes   Block attribute setter.
 * @param {Object}                       props.controls        From useDesignControls().
 * @param {Object}                       props.activeLayout    Layout the block follows.
 * @param {boolean}                      props.isModified      Whether it was changed since.
 * @param {() => void}                   props.onChooseLayout  Opens the layout gallery.
 * @param {() => void}                   props.onRestoreLayout Applies the layout again.
 */
export default function LayoutPanel( {
	attributes,
	setAttributes,
	controls,
	activeLayout,
	isModified,
	onChooseLayout,
	onRestoreLayout,
} ) {
	const { panel, length, subheading, help, presets } = controls;

	return panel(
		__( 'Layout', 'definitivo-commerce-studio' ),
		<>
			<p className="wpdefcs-active-layout">
				{ __( 'Layout:', 'definitivo-commerce-studio' ) }{ ' ' }
				<strong>{ activeLayout.title }</strong>
				{ isModified && (
					<span className="wpdefcs-active-layout__status">
						{ __( 'Modified', 'definitivo-commerce-studio' ) }
					</span>
				) }
			</p>
			<div className="wpdefcs-active-layout__actions">
				<Button variant="secondary" onClick={ onChooseLayout }>
					{ __( 'Choose layout', 'definitivo-commerce-studio' ) }
				</Button>
				{ isModified && (
					<Button variant="tertiary" onClick={ onRestoreLayout }>
						{ sprintf(
							/* translators: %s: layout name. */
							__( 'Restore “%s”', 'definitivo-commerce-studio' ),
							activeLayout.title
						) }
					</Button>
				) }
			</div>
			{ help(
				__(
					'Choosing or restoring a layout resets columns, cards, images, sizes and visible elements. Products, text, colors and width stay as they are.',
					'definitivo-commerce-studio'
				)
			) }
			{ subheading( __( 'Columns', 'definitivo-commerce-studio' ) ) }
			{ COLUMN_FIELDS.map( ( { name, label, max } ) => (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					key={ name }
					label={ label }
					value={ attributes[ name ] }
					min={ 1 }
					max={ max }
					onChange={ ( value ) =>
						setAttributes( { [ name ]: value || 1 } )
					}
				/>
			) ) }
			{ help(
				__(
					'Narrow containers show fewer columns so cards stay readable.',
					'definitivo-commerce-studio'
				)
			) }
			{ length(
				'gap',
				__( 'Space between columns', 'definitivo-commerce-studio' ),
				presets.spacing,
				{ emptyLabel: DEFAULT, defaultValue: DEFAULT_GAP }
			) }
			{ length(
				'rowGap',
				__( 'Space between rows', 'definitivo-commerce-studio' ),
				presets.spacing,
				{
					emptyLabel: __(
						'Same as between columns',
						'definitivo-commerce-studio'
					),
					defaultValue: attributes.gap || DEFAULT_GAP,
				}
			) }
		</>
	);
}
