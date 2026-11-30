import {
	Button,
	PanelBody,
	RangeControl,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { arrowDown, arrowUp, plus, trash } from '@wordpress/icons';

import IconPicker from '../../../editor/IconPicker';
import PhotoField from '../../../editor/PhotoField';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { getItems, MAX_ITEMS } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-highlights-fields';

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
 * What moves an item of a list up or down and takes it out.
 *
 * @param {Object}                             props
 * @param {number}                             props.index    Position of the item.
 * @param {number}                             props.count    How many items there are.
 * @param {(from: number, to: number) => void} props.onMove   Moves the item.
 * @param {(index: number) => void}            props.onRemove Takes the item out.
 */
function ItemActions( { index, count, onMove, onRemove } ) {
	return (
		<div className="wpdefcs-highlights-actions">
			<Button
				size="small"
				icon={ arrowUp }
				label={ __( 'Move up', 'definitivo-commerce-studio' ) }
				disabled={ 0 === index }
				accessibleWhenDisabled
				onClick={ () => onMove( index, index - 1 ) }
			/>
			<Button
				size="small"
				icon={ arrowDown }
				label={ __( 'Move down', 'definitivo-commerce-studio' ) }
				disabled={ index === count - 1 }
				accessibleWhenDisabled
				onClick={ () => onMove( index, index + 1 ) }
			/>
			<Button
				size="small"
				icon={ trash }
				isDestructive
				label={ __( 'Remove', 'definitivo-commerce-studio' ) }
				onClick={ () => onRemove( index ) }
			/>
		</div>
	);
}

/**
 * @param {Array}  list The list.
 * @param {number} from Where the item is.
 * @param {number} to   Where it goes.
 * @return {Array} The list with the item in its new place.
 */
function moved( list, from, to ) {
	const next = [ ...list ];

	next.splice( to, 0, next.splice( from, 1 )[ 0 ] );

	return next;
}

/**
 * One of the two photos of the block, chosen in the media library.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {string}                    props.id            The attribute of the ID.
 * @param {string}                    props.alt           The attribute of the text.
 * @param {string}                    props.title         What the photo is.
 */
function Photo( { attributes, setAttributes, id, alt, title } ) {
	return (
		<div
			className="wpdefcs-highlights-item"
			role="group"
			aria-label={ title }
		>
			<p className="wpdefcs-highlights-item__title">{ title }</p>
			<PhotoField
				imageId={ attributes[ id ] }
				alt={ attributes[ alt ] }
				hasFocalPoint={ false }
				onChange={ ( changes ) =>
					setAttributes( {
						...( 'imageId' in changes
							? { [ id ]: changes.imageId }
							: {} ),
						...( 'alt' in changes ? { [ alt ]: changes.alt } : {} ),
					} )
				}
			/>
		</div>
	);
}

/**
 * The Settings tab of the Product Highlights block: where the highlights
 * come from, the heading, the label, the highlights, the figure and the
 * photos.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description, figure } = attributes;
	const items = getItems( attributes );
	const fromProduct = hasProductSource( attributes );
	const setLabel = ( changes ) =>
		setAttributes( { label: { ...label, ...changes } } );
	const setHeading = ( changes ) =>
		setAttributes( { heading: { ...heading, ...changes } } );
	const setFigure = ( changes ) =>
		setAttributes( { figure: { ...figure, ...changes } } );
	const setItems = ( next ) => setAttributes( { items: next } );

	return (
		<>
			<PanelBody
				title={ __( 'Highlights', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the highlights come from',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'Highlights I write',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'The highlights of a product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The highlights of the product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct && (
						<p className="wpdefcs-panel-help">
							{ __(
								'The block shows the highlights and the figure written in the Commerce Studio tab of the product, in the store, and the photos of its gallery.',
								'definitivo-commerce-studio'
							) }
						</p>
					) }
					{ ! fromProduct &&
						items.map( ( item, index ) => {
							const name = sprintf(
								/* translators: %d: position of the highlight in the list. */
								__(
									'Highlight %d',
									'definitivo-commerce-studio'
								),
								index + 1
							);
							const change = ( changes ) =>
								setItems(
									items.map( ( other, at ) =>
										at === index
											? { ...other, ...changes }
											: other
									)
								);

							return (
								<div
									key={ index }
									className="wpdefcs-highlights-item"
									role="group"
									aria-label={ name }
								>
									<Text
										label={ __(
											'Title',
											'definitivo-commerce-studio'
										) }
										value={ item.title }
										onChange={ ( title ) =>
											change( { title } )
										}
									/>
									<TextareaControl
										__nextHasNoMarginBottom
										label={ __(
											'Text',
											'definitivo-commerce-studio'
										) }
										rows={ 2 }
										value={ item.text }
										onChange={ ( text ) =>
											change( { text } )
										}
									/>
									<ItemActions
										index={ index }
										count={ items.length }
										onMove={ ( from, to ) =>
											setItems( moved( items, from, to ) )
										}
										onRemove={ ( at ) =>
											setItems(
												items.filter(
													( other, position ) =>
														position !== at
												)
											)
										}
									/>
								</div>
							);
						} ) }
					{ ! fromProduct && items.length < MAX_ITEMS && (
						<Button
							variant="secondary"
							icon={ plus }
							onClick={ () =>
								setItems( [
									...items,
									{ title: '', text: '' },
								] )
							}
						>
							{ __(
								'Add a highlight',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Title and text', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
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
									'Words of the title, written as they are in it, that take the accent color.',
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
				title={ __( 'Figure', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the figure over the tall photo',
							'definitivo-commerce-studio'
						) }
						help={
							fromProduct
								? __(
										'It is the figure of the product, written in its Commerce Studio tab. A product with no figure shows none.',
										'definitivo-commerce-studio'
									)
								: undefined
						}
						checked={ false !== figure?.show }
						onChange={ ( show ) => setFigure( { show } ) }
					/>
					{ ! fromProduct && false !== figure?.show && (
						<>
							<Text
								label={ __(
									'Value',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'A number with its unit: "320 g/m²", "12 h", "100%".',
									'definitivo-commerce-studio'
								) }
								value={ figure?.value }
								onChange={ ( value ) => setFigure( { value } ) }
							/>
							<TextareaControl
								__nextHasNoMarginBottom
								label={ __(
									'Text',
									'definitivo-commerce-studio'
								) }
								rows={ 2 }
								value={ figure?.text ?? '' }
								onChange={ ( text ) => setFigure( { text } ) }
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Photos', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the photos',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showImage }
						onChange={ ( showImage ) =>
							setAttributes( { showImage } )
						}
					/>
					{ false !== attributes.showImage && fromProduct && (
						<RangeControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'First photo of the gallery to show',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'The block shows two photos of the gallery of the product, one after the other, starting at this one. A photo the gallery does not have is not shown.',
								'definitivo-commerce-studio'
							) }
							value={ attributes.galleryStart ?? 1 }
							min={ 1 }
							max={ 12 }
							onChange={ ( galleryStart ) =>
								setAttributes( {
									galleryStart: galleryStart ?? 1,
								} )
							}
						/>
					) }
					{ false !== attributes.showImage && ! fromProduct && (
						<>
							<Photo
								attributes={ attributes }
								setAttributes={ setAttributes }
								id="imageId"
								alt="imageAlt"
								title={ __(
									'The tall photo',
									'definitivo-commerce-studio'
								) }
							/>
							<Photo
								attributes={ attributes }
								setAttributes={ setAttributes }
								id="secondImageId"
								alt="secondImageAlt"
								title={ __(
									'The photo among the cards',
									'definitivo-commerce-studio'
								) }
							/>
						</>
					) }
				</div>
			</PanelBody>
		</>
	);
}
