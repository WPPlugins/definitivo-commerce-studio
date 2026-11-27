import { Button, RangeControl, ToggleControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import ResponsiveControl from '../../../../editor/ResponsiveControl';
import { DEFAULT } from '../../../../editor/labels';

// Cards in view per device: maximum for each.
const VISIBLE_MAX = { Desktop: 6, Tablet: 4, Mobile: 2 };

const DEFAULT_GAP = 'var:preset|spacing|50';

/**
 * Width, layout, cards in view and spacing of the row.
 *
 * @param {Object}                       props
 * @param {Object}                       props.attributes      Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes   Block attribute setter.
 * @param {Object}                       props.controls        From useDesignControls().
 * @param {Object}                       props.activeLayout    Layout the block follows.
 * @param {boolean}                      props.isModified      Whether it was changed since.
 * @param {string}                       props.device          Device being previewed.
 * @param {(device: string) => void}     props.onDevice        Changes the preview device.
 * @param {() => void}                   props.onChooseLayout  Opens the layout gallery.
 * @param {() => void}                   props.onRestoreLayout Applies the layout again.
 */
export default function LayoutPanel( {
	attributes,
	setAttributes,
	controls,
	activeLayout,
	isModified,
	device,
	onDevice,
	onChooseLayout,
	onRestoreLayout,
} ) {
	const { panel, length, subheading, help, presets } = controls;
	const isFullWidth = 'full' === attributes.align;
	const valuesOf = ( prefix ) => ( {
		Desktop: attributes[ `${ prefix }Desktop` ],
		Tablet: attributes[ `${ prefix }Tablet` ],
		Mobile: attributes[ `${ prefix }Mobile` ],
	} );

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
					'Choosing or restoring a layout resets cards in view, cards, images, arrows, indicators and sizes. Products, text, colors and behavior stay as they are.',
					'definitivo-commerce-studio'
				)
			) }
			{ subheading(
				__( 'Cards in view', 'definitivo-commerce-studio' )
			) }
			<div className="wpdefcs-panel-field">
				<ResponsiveControl
					label={ __(
						'Cards in view',
						'definitivo-commerce-studio'
					) }
					values={ valuesOf( 'visible' ) }
					device={ device }
					onDevice={ onDevice }
				>
					{ ( current ) => (
						<RangeControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Cards in view',
								'definitivo-commerce-studio'
							) }
							hideLabelFromVision
							value={ attributes[ `visible${ current }` ] }
							min={ 1 }
							max={ VISIBLE_MAX[ current ] }
							onChange={ ( value ) =>
								setAttributes( {
									[ `visible${ current }` ]: value || 1,
								} )
							}
						/>
					) }
				</ResponsiveControl>
			</div>
			{ 'centered' !== attributes.arrangement && (
				<>
					<div className="wpdefcs-panel-field">
						<ResponsiveControl
							label={ __(
								'Part of the next card',
								'definitivo-commerce-studio'
							) }
							values={ valuesOf( 'peek' ) }
							device={ device }
							onDevice={ onDevice }
						>
							{ ( current ) => (
								<ToggleControl
									__nextHasNoMarginBottom
									label={ __(
										'Show part of the next card',
										'definitivo-commerce-studio'
									) }
									help={ __(
										'Only when there are more products than cards in view.',
										'definitivo-commerce-studio'
									) }
									checked={ attributes[ `peek${ current }` ] }
									onChange={ ( value ) =>
										setAttributes( {
											[ `peek${ current }` ]: value,
										} )
									}
								/>
							) }
						</ResponsiveControl>
					</div>
				</>
			) }
			{ help(
				__(
					'Narrow areas show fewer cards so they stay readable.',
					'definitivo-commerce-studio'
				)
			) }
			{ length(
				'gap',
				__( 'Space between cards', 'definitivo-commerce-studio' ),
				presets.spacing,
				{ emptyLabel: DEFAULT, defaultValue: DEFAULT_GAP }
			) }
			{ length(
				'trackMargin',
				__( 'Space around the row', 'definitivo-commerce-studio' ),
				presets.spacing,
				{
					emptyLabel: __( 'None', 'definitivo-commerce-studio' ),
					defaultValue: '0.5rem',
				}
			) }
			{ help(
				__(
					'Space above and below the row, between it and the heading or the controls.',
					'definitivo-commerce-studio'
				)
			) }
			<ToggleControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Extend the row to the screen edge',
					'definitivo-commerce-studio'
				) }
				checked={ !! attributes.extendTrack && isFullWidth }
				disabled={ ! isFullWidth }
				help={
					isFullWidth
						? __(
								'The heading and the first card keep the content margin; the cut-off cards show in the margins. The row reaches the window edges where the page template lets full-width blocks reach them.',
								'definitivo-commerce-studio'
							)
						: __(
								'Available only when the block has the “Full width” alignment.',
								'definitivo-commerce-studio'
							)
				}
				onChange={ ( value ) =>
					setAttributes( { extendTrack: value } )
				}
			/>
			<ToggleControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Fade the edges of the row',
					'definitivo-commerce-studio'
				) }
				checked={ !! attributes.fadeEdges }
				help={ __(
					'Fades only the side where there are more products. Without JavaScript both edges stay faded.',
					'definitivo-commerce-studio'
				) }
				onChange={ ( value ) => setAttributes( { fadeEdges: value } ) }
			/>
			{ attributes.fadeEdges && (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __(
						'Fade width (px)',
						'definitivo-commerce-studio'
					) }
					value={ attributes.fadeWidth }
					min={ 16 }
					max={ 96 }
					allowReset
					resetFallbackValue={ 48 }
					onChange={ ( value ) =>
						setAttributes( { fadeWidth: value ?? 48 } )
					}
				/>
			) }
		</>
	);
}
