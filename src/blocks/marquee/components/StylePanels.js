import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import SchemePanel from '../../../editor/SchemePanel';
import { useDesignControls } from '../../../editor/design-controls';
import {
	BlockWidthField,
	ContentWidthField,
} from '../../../editor/WidthFields';
import FontField from '../../../editor/FontField';

const FIELDS = 'wpdefcs-marquee-fields';

/**
 * The Styles tab of the Text Marquee block: the color scheme, the widths,
 * whether the band runs (and to which side, and how fast) or stands still,
 * and a panel for each element: the band, the text and the mark.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function StylePanels( { attributes, setAttributes } ) {
	const { colorList, fontSize, help, length, panel, presets } =
		useDesignControls( attributes, setAttributes );
	const isMoving = false !== attributes.moving;

	return (
		<>
			<SchemePanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<PanelBody
				title={ __( 'Motion', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Run the text across the band',
							'definitivo-commerce-studio'
						) }
						help={
							isMoving
								? __(
										'The phrases run without stopping. They stop under the pointer, and the band has a button that pauses them. For a visitor who asked for less motion they stand still.',
										'definitivo-commerce-studio'
									)
								: __(
										'The phrases stand still, in the middle of the band, in as many lines as they need.',
										'definitivo-commerce-studio'
									)
						}
						checked={ isMoving }
						onChange={ ( moving ) => setAttributes( { moving } ) }
					/>
					{ isMoving && (
						<>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Direction',
									'definitivo-commerce-studio'
								) }
								value={ attributes.direction }
								options={ [
									{
										value: 'left',
										label: __(
											'To the left',
											'definitivo-commerce-studio'
										),
									},
									{
										value: 'right',
										label: __(
											'To the right',
											'definitivo-commerce-studio'
										),
									},
								] }
								onChange={ ( direction ) =>
									setAttributes( { direction } )
								}
							/>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Speed',
									'definitivo-commerce-studio'
								) }
								value={ attributes.speed }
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
								onChange={ ( speed ) =>
									setAttributes( { speed } )
								}
							/>
						</>
					) }
				</div>
			</PanelBody>
			<PanelBody
				title={ __( 'Width', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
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
			{ panel(
				__( 'Band', 'definitivo-commerce-studio' ),
				<>
					{ colorList( [
						[
							'surfaceColor',
							__( 'Background', 'definitivo-commerce-studio' ),
						],
					] ) }
					{ length(
						'padding',
						__(
							'Space above and under the text',
							'definitivo-commerce-studio'
						),
						presets.spacing
					) }
					{ help(
						__(
							'With no color chosen, the band is the reverse of the page: the color of the text is its background.',
							'definitivo-commerce-studio'
						)
					) }
				</>
			) }
			{ panel(
				__( 'Text', 'definitivo-commerce-studio' ),
				<>
					{ colorList( [
						[
							'inkColor',
							__( 'Color', 'definitivo-commerce-studio' ),
						],
					] ) }
					<FontField
						attributes={ attributes }
						setAttributes={ setAttributes }
						name="textFont"
					/>
					{ fontSize( 'textSize' ) }
					<ToggleControl
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Capital letters',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.uppercase }
						onChange={ ( uppercase ) =>
							setAttributes( { uppercase } )
						}
					/>
				</>
			) }
			{ panel(
				__( 'Mark', 'definitivo-commerce-studio' ),
				<>
					{ colorList( [
						[
							'separatorColor',
							__( 'Color', 'definitivo-commerce-studio' ),
						],
					] ) }
					{ fontSize( 'iconSize' ) }
					{ length(
						'itemGap',
						__(
							'Space between phrases',
							'definitivo-commerce-studio'
						),
						presets.spacing
					) }
				</>
			) }
		</>
	);
}
