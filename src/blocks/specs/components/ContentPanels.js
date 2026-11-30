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
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { getChips, getRows, MAX_CHIPS, MAX_ROWS } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-specs-fields';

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
		<div className="wpdefcs-specs-actions">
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
 * The Settings tab of the Product Specs block: the heading, the label, the
 * options under the heading and the specifications, which are written here or
 * taken from a product.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description } = attributes;
	const chips = getChips( attributes );
	const rows = getRows( attributes );
	const fromProduct = hasProductSource( attributes );
	const setLabel = ( changes ) =>
		setAttributes( { label: { ...label, ...changes } } );
	const setHeading = ( changes ) =>
		setAttributes( { heading: { ...heading, ...changes } } );
	const setChips = ( next ) => setAttributes( { chips: next } );
	const setRows = ( next ) => setAttributes( { rows: next } );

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
				title={ __( 'Options', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<p className="wpdefcs-panel-help">
						{ __(
							'Short words shown under the text, each in its own box: the sizes, the colors, the versions.',
							'definitivo-commerce-studio'
						) }
					</p>
					{ chips.map( ( chip, index ) => {
						const name = sprintf(
							/* translators: %d: position of the option in its row. */
							__( 'Option %d', 'definitivo-commerce-studio' ),
							index + 1
						);

						return (
							<div
								key={ index }
								className="wpdefcs-specs-item"
								role="group"
								aria-label={ name }
							>
								<Text
									label={ name }
									value={ chip }
									onChange={ ( text ) =>
										setChips(
											chips.map( ( other, at ) =>
												at === index ? text : other
											)
										)
									}
								/>
								<ItemActions
									index={ index }
									count={ chips.length }
									onMove={ ( from, to ) =>
										setChips( moved( chips, from, to ) )
									}
									onRemove={ ( at ) =>
										setChips(
											chips.filter(
												( other, position ) =>
													position !== at
											)
										)
									}
								/>
							</div>
						);
					} ) }
					{ chips.length < MAX_CHIPS && (
						<Button
							variant="secondary"
							icon={ plus }
							onClick={ () => setChips( [ ...chips, '' ] ) }
						>
							{ __(
								'Add an option',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Specifications', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the specifications come from',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'Specifications I write',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'The attributes of a product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The attributes of the product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct && (
						<p className="wpdefcs-panel-help">
							{ __(
								'The block lists the weight, the dimensions and the attributes the product shows on its page, as they are in the store.',
								'definitivo-commerce-studio'
							) }
						</p>
					) }
					{ fromProduct && (
						<RangeControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Fewest specifications to show the block',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'A product with fewer than this shows no technical sheet.',
								'definitivo-commerce-studio'
							) }
							value={ attributes.minRows ?? 1 }
							min={ 1 }
							max={ 6 }
							onChange={ ( minRows ) =>
								setAttributes( { minRows: minRows ?? 1 } )
							}
						/>
					) }
					{ ! fromProduct &&
						rows.map( ( row, index ) => {
							const name = sprintf(
								/* translators: %d: position of the specification in the list. */
								__(
									'Specification %d',
									'definitivo-commerce-studio'
								),
								index + 1
							);
							const change = ( changes ) =>
								setRows(
									rows.map( ( other, at ) =>
										at === index
											? { ...other, ...changes }
											: other
									)
								);

							return (
								<div
									key={ index }
									className="wpdefcs-specs-item"
									role="group"
									aria-label={ name }
								>
									<Text
										label={ __(
											'Name',
											'definitivo-commerce-studio'
										) }
										value={ row.name }
										onChange={ ( text ) =>
											change( { name: text } )
										}
									/>
									<Text
										label={ __(
											'Value',
											'definitivo-commerce-studio'
										) }
										value={ row.value }
										onChange={ ( text ) =>
											change( { value: text } )
										}
									/>
									<ItemActions
										index={ index }
										count={ rows.length }
										onMove={ ( from, to ) =>
											setRows( moved( rows, from, to ) )
										}
										onRemove={ ( at ) =>
											setRows(
												rows.filter(
													( other, position ) =>
														position !== at
												)
											)
										}
									/>
								</div>
							);
						} ) }
					{ ! fromProduct && rows.length < MAX_ROWS && (
						<Button
							variant="secondary"
							icon={ plus }
							onClick={ () =>
								setRows( [ ...rows, { name: '', value: '' } ] )
							}
						>
							{ __(
								'Add a specification',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</div>
			</PanelBody>
		</>
	);
}
