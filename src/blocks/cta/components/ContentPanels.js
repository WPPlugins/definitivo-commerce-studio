import {
	Button,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { plus, trash } from '@wordpress/icons';

import IconPicker from '../../../editor/IconPicker';
import PhotoField from '../../../editor/PhotoField';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { getNotes, MAX_NOTES } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-cta-fields';

/**
 * The part of the photo of the product that stays in view, as one of the
 * three choices of the sidebar.
 *
 * @param {number} focalY Point kept in view, down, from 0 to 1.
 * @return {string} '0', '0.5' or '1'.
 */
function getPart( focalY ) {
	const point = 'number' === typeof focalY ? focalY : 0.5;

	if ( point < 0.25 ) {
		return '0';
	}

	return point > 0.75 ? '1' : '0.5';
}

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 */
function Text( { label, value, onChange, help } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			value={ value ?? '' }
			onChange={ onChange }
		/>
	);
}

/**
 * The Settings tab of the Call to Action block: the heading, the label, the
 * product the block may take its button and its photo from, the button with
 * its notes, and the photo.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description, button } = attributes;
	const notes = getNotes( attributes );
	const fromProduct = hasProductSource( attributes );
	const setLabel = ( changes ) =>
		setAttributes( { label: { ...label, ...changes } } );
	const setHeading = ( changes ) =>
		setAttributes( { heading: { ...heading, ...changes } } );
	const setButton = ( changes ) =>
		setAttributes( { button: { ...button, ...changes } } );
	const setNotes = ( next ) => setAttributes( { notes: next } );

	return (
		<>
			<PanelBody
				title={ __( 'Title and text', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the title',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showTitle }
						onChange={ ( showTitle ) =>
							setAttributes( { showTitle } )
						}
					/>
					{ false !== attributes.showTitle && (
						<>
							<Text
								label={ __(
									'Title',
									'definitivo-commerce-studio'
								) }
								value={ heading?.text }
								onChange={ ( text ) => setHeading( { text } ) }
							/>
							<Text
								label={ __(
									'Words to highlight',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Words of the title, written as they are in it, that take another color.',
									'definitivo-commerce-studio'
								) }
								value={ heading?.highlight }
								onChange={ ( highlight ) =>
									setHeading( { highlight } )
								}
							/>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Title level',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Use H1 only when this is the main title of the page.',
									'definitivo-commerce-studio'
								) }
								value={ String( heading?.level ?? 2 ) }
								options={ HEADING_LEVELS.map( ( level ) => ( {
									value: String( level ),
									label: `H${ level }`,
								} ) ) }
								onChange={ ( level ) =>
									setHeading( { level: Number( level ) } )
								}
							/>
						</>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the text',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showDescription }
						onChange={ ( showDescription ) =>
							setAttributes( { showDescription } )
						}
					/>
					{ false !== attributes.showDescription && (
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __( 'Text', 'definitivo-commerce-studio' ) }
							rows={ 3 }
							value={ description ?? '' }
							onChange={ ( text ) =>
								setAttributes( { description: text } )
							}
						/>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Label', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the label above the title',
							'definitivo-commerce-studio'
						) }
						checked={ false !== label?.show }
						onChange={ ( show ) => setLabel( { show } ) }
					/>
					{ false !== label?.show && (
						<>
							<Text
								label={ __(
									'Label text',
									'definitivo-commerce-studio'
								) }
								value={ label?.text }
								onChange={ ( text ) => setLabel( { text } ) }
							/>
							<IconPicker
								label={ __(
									'Icon',
									'definitivo-commerce-studio'
								) }
								value={ label?.icon }
								onChange={ ( icon ) => setLabel( { icon } ) }
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Product', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'What the block sells',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'No product: the button leads where I say',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'A product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct && (
						<>
							<p className="wpdefcs-panel-help">
								{ __(
									'A button with no link leads to the product. The photo and the caption are the ones of the product until you choose others.',
									'definitivo-commerce-studio'
								) }
							</p>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Say the price in the button',
									'definitivo-commerce-studio'
								) }
								checked={ false !== attributes.showPrice }
								onChange={ ( showPrice ) =>
									setAttributes( { showPrice } )
								}
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Button', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the button',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showButton }
						onChange={ ( showButton ) =>
							setAttributes( { showButton } )
						}
					/>
					{ false !== attributes.showButton && (
						<>
							<Text
								label={ __(
									'Button text',
									'definitivo-commerce-studio'
								) }
								value={ button?.text }
								onChange={ ( text ) => setButton( { text } ) }
							/>
							<Text
								label={ __(
									'Link',
									'definitivo-commerce-studio'
								) }
								help={
									fromProduct
										? __(
												'Empty leads to the product. An address, or an anchor of the page such as #buy, leads there instead.',
												'definitivo-commerce-studio'
											)
										: __(
												'An address, or an anchor of the page such as #buy. A button with no link is not shown.',
												'definitivo-commerce-studio'
											)
								}
								value={ button?.url }
								onChange={ ( url ) => setButton( { url } ) }
							/>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Open in a new tab',
									'definitivo-commerce-studio'
								) }
								checked={ !! button?.opensInNewTab }
								onChange={ ( opensInNewTab ) =>
									setButton( { opensInNewTab } )
								}
							/>
							<IconPicker
								label={ __(
									'Icon after the text',
									'definitivo-commerce-studio'
								) }
								value={ button?.icon }
								onChange={ ( icon ) => setButton( { icon } ) }
							/>
						</>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the notes beside the button',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showNotes }
						onChange={ ( showNotes ) =>
							setAttributes( { showNotes } )
						}
					/>
					{ false !== attributes.showNotes && (
						<>
							{ notes.map( ( note, index ) => {
								const name = sprintf(
									/* translators: %d: position of the note beside the button. */
									__(
										'Note %d',
										'definitivo-commerce-studio'
									),
									index + 1
								);

								return (
									<div
										key={ index }
										className="wpdefcs-cta-item"
										role="group"
										aria-label={ name }
									>
										<Text
											label={ name }
											value={ note }
											onChange={ ( text ) =>
												setNotes(
													notes.map( ( other, at ) =>
														at === index
															? text
															: other
													)
												)
											}
										/>
										<div className="wpdefcs-cta-actions">
											<Button
												size="small"
												icon={ trash }
												isDestructive
												label={ __(
													'Remove',
													'definitivo-commerce-studio'
												) }
												onClick={ () =>
													setNotes(
														notes.filter(
															( other, at ) =>
																at !== index
														)
													)
												}
											/>
										</div>
									</div>
								);
							} ) }
							{ notes.length < MAX_NOTES && (
								<Button
									variant="secondary"
									icon={ plus }
									onClick={ () =>
										setNotes( [ ...notes, '' ] )
									}
								>
									{ __(
										'Add a note beside the button',
										'definitivo-commerce-studio'
									) }
								</Button>
							) }
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Photo', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the photo',
							'definitivo-commerce-studio'
						) }
						help={
							false === attributes.showImage
								? __(
										'Off, the text takes the whole band.',
										'definitivo-commerce-studio'
									)
								: undefined
						}
						checked={ false !== attributes.showImage }
						onChange={ ( showImage ) =>
							setAttributes( { showImage } )
						}
					/>
					{ false !== attributes.showImage && (
						<>
							<PhotoField
								imageId={ attributes.imageId }
								alt={ attributes.imageAlt }
								focalX={ attributes.imageFocalX }
								focalY={ attributes.imageFocalY }
								onChange={ ( changes ) =>
									setAttributes(
										Object.fromEntries(
											Object.entries( changes ).map(
												( [ name, value ] ) => [
													{
														imageId: 'imageId',
														alt: 'imageAlt',
														focalX: 'imageFocalX',
														focalY: 'imageFocalY',
													}[ name ] ?? name,
													value,
												]
											)
										)
									)
								}
							/>
							{ fromProduct && ! attributes.imageId && (
								<SelectControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									label={ __(
										'Part of the photo to keep in view',
										'definitivo-commerce-studio'
									) }
									help={ __(
										'The photo is the one of the product. Where the band crops it, this part stays.',
										'definitivo-commerce-studio'
									) }
									value={ getPart( attributes.imageFocalY ) }
									options={ [
										{
											value: '0',
											label: __(
												'Top',
												'definitivo-commerce-studio'
											),
										},
										{
											value: '0.5',
											label: __(
												'Middle',
												'definitivo-commerce-studio'
											),
										},
										{
											value: '1',
											label: __(
												'Bottom',
												'definitivo-commerce-studio'
											),
										},
									] }
									onChange={ ( part ) =>
										setAttributes( {
											imageFocalY: Number( part ),
										} )
									}
								/>
							) }
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Show the caption',
									'definitivo-commerce-studio'
								) }
								checked={ false !== attributes.showCaption }
								onChange={ ( showCaption ) =>
									setAttributes( { showCaption } )
								}
							/>
							{ false !== attributes.showCaption && (
								<Text
									label={ __(
										'Caption',
										'definitivo-commerce-studio'
									) }
									help={
										fromProduct
											? __(
													'Empty is the name of the product.',
													'definitivo-commerce-studio'
												)
											: undefined
									}
									value={ attributes.caption }
									onChange={ ( caption ) =>
										setAttributes( { caption } )
									}
								/>
							) }
						</>
					) }
				</div>
			</PanelBody>
		</>
	);
}
