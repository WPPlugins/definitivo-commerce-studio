import {
	Button,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import {
	getCells,
	MAX_COLUMNS,
	MAX_ROWS,
	moveColumn,
	removeColumn,
	toColumn,
	toRow,
} from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-comparison-fields';
const ACTIONS = 'wpdefcs-comparison-actions';
const ICON = __( 'Icon', 'definitivo-commerce-studio' );

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 * @param {string}                 props.type     The type of the field.
 * @return {Object} The field.
 */
function Text( { label, value, onChange, help, type } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			type={ type }
			value={ value ?? '' }
			onChange={ onChange }
		/>
	);
}

/**
 * The buttons that move an item of a list up or down, or take it out.
 *
 * @param {Object}               props
 * @param {number}               props.index    Where the item is.
 * @param {number}               props.count    How many items there are.
 * @param {(to: number) => void} props.onMove   Called with the new place.
 * @param {() => void}           props.onRemove Called to take it out.
 * @param {string}               props.remove   The words of the last button.
 * @return {Object} The buttons.
 */
function ItemActions( { index, count, onMove, onRemove, remove } ) {
	return (
		<div className={ ACTIONS }>
			<Button
				size="small"
				variant="tertiary"
				disabled={ 0 === index }
				onClick={ () => onMove( index - 1 ) }
			>
				{ __( 'Move up', 'definitivo-commerce-studio' ) }
			</Button>
			<Button
				size="small"
				variant="tertiary"
				disabled={ count - 1 === index }
				onClick={ () => onMove( index + 1 ) }
			>
				{ __( 'Move down', 'definitivo-commerce-studio' ) }
			</Button>
			<Button
				size="small"
				variant="tertiary"
				isDestructive
				onClick={ onRemove }
			>
				{ remove }
			</Button>
		</div>
	);
}

// A list with one of its items in another place.
const moved = ( list, from, to ) => {
	const next = [ ...list ];

	next.splice( to, 0, next.splice( from, 1 )[ 0 ] );

	return next;
};

/**
 * The name of a column in the sidebar: its title, or its position.
 *
 * @param {Object} column The column.
 * @param {number} place  Where it is, from 0.
 * @return {string} The name.
 */
function getColumnName( column, place ) {
	return (
		column?.title?.trim() ||
		sprintf(
			/* translators: %d: position of a column of the table. */
			__( 'Column %d', 'definitivo-commerce-studio' ),
			place + 1
		)
	);
}

/**
 * The Settings tab of the Comparison Table block: the heading, the label, a
 * panel for each column, a panel for each feature (with what each column has
 * for it) and the button. Every panel starts closed but the first.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description, button } = attributes;
	const columns = attributes.columns ?? [];
	const rows = attributes.rows ?? [];
	const featured = attributes.featuredColumn ?? 0;

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );
	const setButton = setPart( 'button' );

	const changeColumn = ( place, changes ) =>
		setAttributes( {
			columns: columns.map( ( column, at ) =>
				at === place ? { ...column, ...changes } : column
			),
		} );
	const setRows = ( next ) => setAttributes( { rows: next } );
	const changeRow = ( index, changes ) =>
		setRows(
			rows.map( ( row, at ) =>
				at === index ? { ...row, ...changes } : row
			)
		);
	const changeCell = ( index, place, changes ) =>
		changeRow( index, {
			cells: getCells( rows[ index ], columns.length ).map(
				( cell, at ) =>
					at === place ? { ...cell, ...changes } : cell
			),
		} );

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
								label={ ICON }
								value={ label?.icon }
								onChange={ ( icon ) => setLabel( { icon } ) }
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Columns', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<Text
						label={ __(
							'Title of the column of features',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'The first column, with the name of each feature.',
							'definitivo-commerce-studio'
						) }
						value={ attributes.featuresTitle }
						onChange={ ( featuresTitle ) =>
							setAttributes( { featuresTitle } )
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Featured column',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'The column drawn in the accent color, with its badge.',
							'definitivo-commerce-studio'
						) }
						value={ String( featured ) }
						options={ [
							{
								value: '0',
								label: __(
									'None',
									'definitivo-commerce-studio'
								),
							},
							...columns.map( ( column, place ) => ( {
								value: String( place + 1 ),
								label: getColumnName( column, place ),
							} ) ),
						] }
						onChange={ ( value ) =>
							setAttributes( { featuredColumn: Number( value ) } )
						}
					/>
					<Button
						variant="secondary"
						disabled={ columns.length >= MAX_COLUMNS }
						onClick={ () =>
							setAttributes( {
								columns: [ ...columns, toColumn() ],
							} )
						}
					>
						{ __( 'Add a column', 'definitivo-commerce-studio' ) }
					</Button>
					{ columns.length >= MAX_COLUMNS && (
						<p className="components-base-control__help">
							{ sprintf(
								/* translators: %d: the most columns a table has. */
								__(
									'A table compares up to %d columns.',
									'definitivo-commerce-studio'
								),
								MAX_COLUMNS
							) }
						</p>
					) }
				</div>
			</PanelBody>

			{ columns.map( ( column, place ) => (
				<PanelBody
					key={ `column-${ place }` }
					title={ sprintf(
						/* translators: 1: position of the column; 2: its name. */
						__( 'Column %1$d: %2$s', 'definitivo-commerce-studio' ),
						place + 1,
						column?.title?.trim() || '—'
					) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						<Text
							label={ __( 'Name', 'definitivo-commerce-studio' ) }
							help={ __(
								'A column with no name is not shown.',
								'definitivo-commerce-studio'
							) }
							value={ column?.title }
							onChange={ ( title ) =>
								changeColumn( place, { title } )
							}
						/>
						<IconPicker
							label={ ICON }
							value={ column?.icon }
							onChange={ ( icon ) =>
								changeColumn( place, { icon } )
							}
						/>
						{ featured === place + 1 && (
							<>
								<Text
									label={ __(
										'Badge',
										'definitivo-commerce-studio'
									) }
									help={ __(
										'A few words beside the name of the featured column, such as "Best choice".',
										'definitivo-commerce-studio'
									) }
									value={ column?.badge }
									onChange={ ( badge ) =>
										changeColumn( place, { badge } )
									}
								/>
								<IconPicker
									label={ __(
										'Icon of the badge',
										'definitivo-commerce-studio'
									) }
									value={ column?.badgeIcon }
									onChange={ ( badgeIcon ) =>
										changeColumn( place, { badgeIcon } )
									}
								/>
							</>
						) }
					</div>
					<ItemActions
						index={ place }
						count={ columns.length }
						onMove={ ( to ) =>
							setAttributes( moveColumn( attributes, place, to ) )
						}
						onRemove={ () =>
							setAttributes( removeColumn( attributes, place ) )
						}
						remove={ __(
							'Remove column',
							'definitivo-commerce-studio'
						) }
					/>
				</PanelBody>
			) ) }

			<PanelBody
				title={ __( 'Features', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<p className="components-base-control__help">
						{ __(
							'Each feature is a row of the table, with a panel of its own below: its name, its icon and what each column has for it.',
							'definitivo-commerce-studio'
						) }
					</p>
					<Button
						variant="secondary"
						disabled={ rows.length >= MAX_ROWS }
						onClick={ () =>
							setRows( [ ...rows, toRow( columns.length ) ] )
						}
					>
						{ __( 'Add a feature', 'definitivo-commerce-studio' ) }
					</Button>
				</div>
			</PanelBody>

			{ rows.map( ( row, index ) => (
				<PanelBody
					key={ `row-${ index }` }
					title={ sprintf(
						/* translators: 1: position of the feature; 2: its name. */
						__(
							'Feature %1$d: %2$s',
							'definitivo-commerce-studio'
						),
						index + 1,
						row?.label?.trim() || '—'
					) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						<Text
							label={ __( 'Name', 'definitivo-commerce-studio' ) }
							help={ __(
								'A feature with no name is not shown.',
								'definitivo-commerce-studio'
							) }
							value={ row?.label }
							onChange={ ( text ) =>
								changeRow( index, { label: text } )
							}
						/>
						<IconPicker
							label={ ICON }
							value={ row?.icon }
							onChange={ ( icon ) =>
								changeRow( index, { icon } )
							}
						/>
						{ getCells( row, columns.length ).map(
							( cell, place ) => (
								<fieldset
									key={ place }
									className="wpdefcs-comparison-cell"
								>
									<legend>
										{ getColumnName(
											columns[ place ],
											place
										) }
									</legend>
									<Text
										label={ __(
											'Text',
											'definitivo-commerce-studio'
										) }
										value={ cell.text }
										onChange={ ( text ) =>
											changeCell( index, place, { text } )
										}
									/>
									<SelectControl
										__next40pxDefaultSize
										__nextHasNoMarginBottom
										label={ __(
											'Mark',
											'definitivo-commerce-studio'
										) }
										value={ cell.mark }
										options={ [
											{
												value: 'none',
												label: __(
													'None',
													'definitivo-commerce-studio'
												),
											},
											{
												value: 'yes',
												label: __(
													'Check (it has it)',
													'definitivo-commerce-studio'
												),
											},
											{
												value: 'no',
												label: __(
													'Cross (it does not)',
													'definitivo-commerce-studio'
												),
											},
										] }
										onChange={ ( mark ) =>
											changeCell( index, place, { mark } )
										}
									/>
								</fieldset>
							)
						) }
					</div>
					<ItemActions
						index={ index }
						count={ rows.length }
						onMove={ ( to ) => setRows( moved( rows, index, to ) ) }
						onRemove={ () =>
							setRows( rows.filter( ( _, at ) => at !== index ) )
						}
						remove={ __(
							'Remove feature',
							'definitivo-commerce-studio'
						) }
					/>
				</PanelBody>
			) ) }

			<PanelBody
				title={ __( 'Button', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show a button under the table',
							'definitivo-commerce-studio'
						) }
						checked={ false !== button?.show }
						onChange={ ( show ) => setButton( { show } ) }
					/>
					{ false !== button?.show && (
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
								type="url"
								label={ __(
									'Link',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'A button with no text or no link is not shown.',
									'definitivo-commerce-studio'
								) }
								value={ button?.url }
								onChange={ ( url ) => setButton( { url } ) }
							/>
							<IconPicker
								label={ ICON }
								value={ button?.icon }
								onChange={ ( icon ) => setButton( { icon } ) }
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
						</>
					) }
				</div>
			</PanelBody>
		</>
	);
}
