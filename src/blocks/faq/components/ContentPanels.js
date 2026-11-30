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
import PhotoField from '../../../editor/PhotoField';
import PlaceholderNotice from '../../../editor/PlaceholderNotice';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { MAX_FACTS, MAX_ITEMS, toItem } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-faq-fields';
const ACTIONS = 'wpdefcs-faq-actions';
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
 * The Settings tab of the FAQ block: the heading, the label, the photo, a
 * panel for each question and the facts of the strip. Every panel starts
 * closed but the first and the list of questions.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description, strip } = attributes;
	const fromProduct = hasProductSource( attributes );
	// With a product the questions are the ones of the product, not these.
	const items = fromProduct ? [] : ( attributes.items ?? [] );
	const facts = strip?.items ?? [];

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );
	const setStrip = setPart( 'strip' );

	const setItems = ( next ) => setAttributes( { items: next } );
	const changeItem = ( index, changes ) =>
		setItems(
			items.map( ( item, at ) =>
				at === index ? { ...item, ...changes } : item
			)
		);
	const setFacts = ( next ) => setStrip( { items: next } );
	const changeFact = ( index, changes ) =>
		setFacts(
			facts.map( ( fact, at ) =>
				at === index ? { ...fact, ...changes } : fact
			)
		);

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
										'Off, the heading takes the whole row.',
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
							<PlaceholderNotice
								isShown={ ! attributes.imageId }
							/>
							<PhotoField
								hasFocalPoint={ false }
								imageId={ attributes.imageId }
								alt={ attributes.imageAlt }
								onChange={ ( { alt, imageId } ) =>
									setAttributes( {
										...( undefined === imageId
											? {}
											: { imageId } ),
										...( undefined === alt
											? {}
											: { imageAlt: alt } ),
									} )
								}
							/>
							<p className="components-base-control__help">
								{ __(
									'A photo of the product beside the heading. A photo with a transparent background sits best.',
									'definitivo-commerce-studio'
								) }
							</p>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Questions', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the questions come from',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'Questions I write',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'The questions of a product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The questions of the product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct ? (
						<p className="components-base-control__help">
							{ __(
								'The block shows the questions written in the Commerce Studio tab of the product, in the store. The first one starts open.',
								'definitivo-commerce-studio'
							) }
						</p>
					) : (
						<>
							<p className="components-base-control__help">
								{ __(
									'Each question has a panel of its own below: the question, its answer and whether it starts open.',
									'definitivo-commerce-studio'
								) }
							</p>
							<Button
								variant="secondary"
								disabled={ items.length >= MAX_ITEMS }
								onClick={ () =>
									setItems( [ ...items, toItem() ] )
								}
							>
								{ __(
									'Add a question',
									'definitivo-commerce-studio'
								) }
							</Button>
						</>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Tell search engines these are questions and answers',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'Adds the structured data of a FAQ (schema.org FAQPage) to the page, which search engines read. Visitors see no difference.',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.structuredData }
						onChange={ ( structuredData ) =>
							setAttributes( { structuredData } )
						}
					/>
					{ items.length >= MAX_ITEMS && (
						<p className="components-base-control__help">
							{ sprintf(
								/* translators: %d: the most questions a block shows. */
								__(
									'A block shows up to %d questions.',
									'definitivo-commerce-studio'
								),
								MAX_ITEMS
							) }
						</p>
					) }
				</div>
			</PanelBody>

			{ items.map( ( item, index ) => (
				<PanelBody
					key={ index }
					title={ sprintf(
						/* translators: 1: position of the question; 2: the question. */
						__(
							'Question %1$d: %2$s',
							'definitivo-commerce-studio'
						),
						index + 1,
						item?.question?.trim() || '—'
					) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						<Text
							label={ __(
								'Question',
								'definitivo-commerce-studio'
							) }
							value={ item?.question }
							onChange={ ( question ) =>
								changeItem( index, { question } )
							}
						/>
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __(
								'Answer',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'A question with no answer is not shown.',
								'definitivo-commerce-studio'
							) }
							rows={ 4 }
							value={ item?.answer ?? '' }
							onChange={ ( answer ) =>
								changeItem( index, { answer } )
							}
						/>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Start open',
								'definitivo-commerce-studio'
							) }
							checked={ !! item?.open }
							onChange={ ( open ) =>
								changeItem( index, { open } )
							}
						/>
					</div>
					<ItemActions
						index={ index }
						count={ items.length }
						onMove={ ( to ) =>
							setItems( moved( items, index, to ) )
						}
						onRemove={ () =>
							setItems(
								items.filter( ( _, at ) => at !== index )
							)
						}
						remove={ __(
							'Remove question',
							'definitivo-commerce-studio'
						) }
					/>
				</PanelBody>
			) ) }

			<PanelBody
				title={ __( 'Facts', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the strip of facts under the questions',
							'definitivo-commerce-studio'
						) }
						checked={ false !== strip?.show }
						onChange={ ( show ) => setStrip( { show } ) }
					/>
					{ false !== strip?.show && (
						<>
							{ facts.map( ( fact, index ) => (
								<div className="wpdefcs-faq-item" key={ index }>
									<Text
										label={ sprintf(
											/* translators: %d: position of the fact in the strip. */
											__(
												'Fact %d',
												'definitivo-commerce-studio'
											),
											index + 1
										) }
										value={ fact?.title }
										onChange={ ( title ) =>
											changeFact( index, { title } )
										}
									/>
									<Text
										label={ __(
											'Line under it',
											'definitivo-commerce-studio'
										) }
										value={ fact?.text }
										onChange={ ( text ) =>
											changeFact( index, { text } )
										}
									/>
									<IconPicker
										label={ ICON }
										value={ fact?.icon }
										onChange={ ( icon ) =>
											changeFact( index, { icon } )
										}
									/>
									<ItemActions
										index={ index }
										count={ facts.length }
										onMove={ ( to ) =>
											setFacts(
												moved( facts, index, to )
											)
										}
										onRemove={ () =>
											setFacts(
												facts.filter(
													( _, at ) => at !== index
												)
											)
										}
										remove={ __(
											'Remove',
											'definitivo-commerce-studio'
										) }
									/>
								</div>
							) ) }
							<Button
								variant="secondary"
								disabled={ facts.length >= MAX_FACTS }
								onClick={ () =>
									setFacts( [
										...facts,
										{
											icon: 'circle-check',
											title: '',
											text: '',
										},
									] )
								}
							>
								{ __(
									'Add a fact',
									'definitivo-commerce-studio'
								) }
							</Button>
							{ facts.length >= MAX_FACTS && (
								<p className="components-base-control__help">
									{ sprintf(
										/* translators: %d: the most facts a block shows. */
										__(
											'A block shows up to %d facts.',
											'definitivo-commerce-studio'
										),
										MAX_FACTS
									) }
								</p>
							) }
						</>
					) }
				</div>
			</PanelBody>
		</>
	);
}
