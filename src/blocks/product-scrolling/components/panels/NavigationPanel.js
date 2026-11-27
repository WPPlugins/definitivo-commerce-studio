/**
 * "Navigation" inspector panel: how the row moves.
 */
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function NavigationPanel( { attributes, setAttributes } ) {
	const set = ( name ) => ( value ) => setAttributes( { [ name ]: value } );
	// The centered arrangement always loops (the server decides it too): with
	// ends, the row would start with an empty place before the first product.
	const isCentered = 'centered' === attributes.arrangement;
	let endHelp;

	if ( isCentered ) {
		endHelp = __(
			'The centered arrangement always goes on from the first product after the last, so the product in the middle has one on each side from the start.',
			'definitivo-commerce-studio'
		);
	} else if ( 'loop' === attributes.endAction ) {
		endHelp = __(
			'The row goes on from the first product after the last. It only acts when there are more products than fit.',
			'definitivo-commerce-studio'
		);
	} else if (
		'card' === attributes.endAction &&
		'none' === attributes.viewAllType
	) {
		endHelp = __(
			'The card shows once “View all” leads somewhere: set it under Heading and “View all”.',
			'definitivo-commerce-studio'
		);
	}

	return (
		<PanelBody
			title={ __( 'Navigation', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Arrows move', 'definitivo-commerce-studio' ) }
				value={ attributes.advance }
				options={ [
					{
						value: 'item',
						label: __(
							'One product at a time',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'page',
						label: __(
							'What is in view',
							'definitivo-commerce-studio'
						),
					},
				] }
				onChange={ set( 'advance' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'At the end of the row',
					'definitivo-commerce-studio'
				) }
				value={ isCentered ? 'loop' : attributes.endAction }
				disabled={ isCentered }
				options={ [
					{
						value: 'stop',
						label: __( 'Stop', 'definitivo-commerce-studio' ),
					},
					{
						value: 'restart',
						label: __(
							'Go back to the start',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'card',
						label: __(
							'Show a “View all” card',
							'definitivo-commerce-studio'
						),
					},
					// The two rows have no loop: an odd number of products would
					// shift the grid.
					...( 'two-rows' === attributes.arrangement
						? []
						: [
								{
									value: 'loop',
									label: __(
										'Loop: go on from the start',
										'definitivo-commerce-studio'
									),
								},
							] ),
				] }
				help={ endHelp }
				onChange={ set( 'endAction' ) }
			/>
			<ToggleControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Drag with the mouse',
					'definitivo-commerce-studio'
				) }
				checked={ attributes.allowDrag }
				onChange={ set( 'allowDrag' ) }
			/>
			<ToggleControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Free scrolling', 'definitivo-commerce-studio' ) }
				help={ __(
					'The row stops where it is left, instead of at the next card.',
					'definitivo-commerce-studio'
				) }
				checked={ attributes.freeScroll }
				onChange={ set( 'freeScroll' ) }
			/>
			<p className="wpdefcs-panel-help">
				{ __(
					'The keyboard always works: the arrow keys, Home and End move the row when a product has the focus.',
					'definitivo-commerce-studio'
				) }
			</p>
		</PanelBody>
	);
}
