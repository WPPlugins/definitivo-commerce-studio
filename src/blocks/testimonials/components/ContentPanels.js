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

import IconPicker from '../../../editor/IconPicker';
import PhotoField from '../../../editor/PhotoField';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { MAX_CARDS, MAX_FACTS, toCard } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-testimonials-fields';
const ACTIONS = 'wpdefcs-testimonials-actions';

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 * @return {Object} The field.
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
 * A number of stars, from none to five, in halves.
 *
 * @param {Object}                  props
 * @param {string}                  props.label    What the stars are of.
 * @param {number}                  props.value    The stars.
 * @param {(stars: number) => void} props.onChange Called with the new number.
 * @return {Object} The field.
 */
function Stars( { label, value, onChange } ) {
	return (
		<RangeControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			value={ Number( value ) || 0 }
			min={ 0 }
			max={ 5 }
			step={ 0.5 }
			onChange={ ( stars ) => onChange( stars ?? 0 ) }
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
 * The Settings tab of the Testimonials block: the heading, the average rating,
 * the photo, a panel for each testimonial and the facts of the strip. Every
 * panel starts closed but the first and the list of testimonials.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description, summary, strip } = attributes;
	const cards = attributes.cards ?? [];
	const facts = strip?.items ?? [];
	const fromProduct = hasProductSource( attributes );

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );
	const setSummary = setPart( 'summary' );
	const setStrip = setPart( 'strip' );
	const setCards = ( next ) => setAttributes( { cards: next } );
	const changeCard = ( index, changes ) =>
		setCards(
			cards.map( ( card, place ) =>
				place === index ? { ...toCard( card ), ...changes } : card
			)
		);
	const setFacts = ( items ) => setStrip( { items } );
	const changeFact = ( index, changes ) =>
		setFacts(
			facts.map( ( fact, place ) =>
				place === index ? { ...fact, ...changes } : fact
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
				title={ __( 'Average rating', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the average rating',
							'definitivo-commerce-studio'
						) }
						checked={ false !== summary?.show }
						onChange={ ( show ) => setSummary( { show } ) }
					/>
					{ false !== summary?.show && fromProduct && (
						<p className="components-base-control__help">
							{ __(
								'The score, the stars and the number of reviews are the ones of the product.',
								'definitivo-commerce-studio'
							) }
						</p>
					) }
					{ false !== summary?.show && ! fromProduct && (
						<>
							<Text
								label={ __(
									'Score',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'The number in large type, such as 4.9. It is the text you write, not a number read from the store.',
									'definitivo-commerce-studio'
								) }
								value={ summary?.score }
								onChange={ ( score ) =>
									setSummary( { score } )
								}
							/>
							<Stars
								label={ __(
									'Stars',
									'definitivo-commerce-studio'
								) }
								value={ summary?.stars }
								onChange={ ( stars ) =>
									setSummary( { stars } )
								}
							/>
							<Text
								label={ __(
									'Text beside the stars',
									'definitivo-commerce-studio'
								) }
								value={ summary?.text }
								onChange={ ( text ) => setSummary( { text } ) }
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
					<PhotoField
						hasFocalPoint={ false }
						imageId={ attributes.imageId }
						alt={ attributes.imageAlt }
						onChange={ ( { alt, imageId } ) =>
							setAttributes( {
								...( undefined === imageId ? {} : { imageId } ),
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
				</div>
			</PanelBody>

			{ ! fromProduct &&
				cards.map( ( card, index ) => (
					<PanelBody
						key={ index }
						title={
							card?.name
								? sprintf(
										/* translators: 1: position of the testimonial; 2: name of who gave it. */
										__(
											'Testimonial %1$d: %2$s',
											'definitivo-commerce-studio'
										),
										index + 1,
										card.name
									)
								: sprintf(
										/* translators: %d: position of the testimonial. */
										__(
											'Testimonial %d',
											'definitivo-commerce-studio'
										),
										index + 1
									)
						}
						initialOpen={ false }
					>
						<div className={ FIELDS }>
							<Text
								label={ __(
									'Name',
									'definitivo-commerce-studio'
								) }
								value={ card?.name }
								onChange={ ( name ) =>
									changeCard( index, { name } )
								}
							/>
							<TextareaControl
								__nextHasNoMarginBottom
								label={ __(
									'Quote',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'A testimonial with no quote is not shown.',
									'definitivo-commerce-studio'
								) }
								rows={ 4 }
								value={ card?.text ?? '' }
								onChange={ ( text ) =>
									changeCard( index, { text } )
								}
							/>
							<Stars
								label={ __(
									'Stars',
									'definitivo-commerce-studio'
								) }
								value={ toCard( card ).rating }
								onChange={ ( rating ) =>
									changeCard( index, { rating } )
								}
							/>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Verified purchase',
									'definitivo-commerce-studio'
								) }
								checked={ !! toCard( card ).verified }
								onChange={ ( verified ) =>
									changeCard( index, { verified } )
								}
							/>
							<PhotoField
								hasFocalPoint={ false }
								hasAlt={ false }
								imageId={ toCard( card ).imageId }
								onChange={ ( { imageId } ) =>
									undefined !== imageId &&
									changeCard( index, { imageId } )
								}
							/>
						</div>
						<ItemActions
							index={ index }
							count={ cards.length }
							onMove={ ( to ) =>
								setCards( moved( cards, index, to ) )
							}
							onRemove={ () =>
								setCards(
									cards.filter(
										( unused, place ) => place !== index
									)
								)
							}
							remove={ __(
								'Remove testimonial',
								'definitivo-commerce-studio'
							) }
						/>
					</PanelBody>
				) ) }

			<PanelBody
				title={ __( 'Testimonials', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the testimonials come from',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'Testimonials I write',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'The reviews of a product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The reviews of the product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct ? (
						<>
							<RangeControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Show reviews with at least this many stars',
									'definitivo-commerce-studio'
								) }
								value={ attributes.minRating ?? 4 }
								min={ 1 }
								max={ 5 }
								onChange={ ( minRating ) =>
									setAttributes( {
										minRating: minRating ?? 4,
									} )
								}
							/>
							<RangeControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'How many reviews to show',
									'definitivo-commerce-studio'
								) }
								value={ attributes.reviewsCount ?? 6 }
								min={ 1 }
								max={ MAX_CARDS }
								onChange={ ( reviewsCount ) =>
									setAttributes( {
										reviewsCount: reviewsCount ?? 6,
									} )
								}
							/>
							<p className="components-base-control__help">
								{ __(
									'The newest approved reviews of the product are shown, with the name of who wrote each one. A new review appears here by itself. The reviews have no photo.',
									'definitivo-commerce-studio'
								) }
							</p>
						</>
					) : (
						<>
							<Button
								variant="secondary"
								disabled={ cards.length >= MAX_CARDS }
								onClick={ () =>
									setCards( [ ...cards, toCard() ] )
								}
							>
								{ __(
									'Add a testimonial',
									'definitivo-commerce-studio'
								) }
							</Button>
							<p className="components-base-control__help">
								{ sprintf(
									/* translators: %d: the most testimonials a block shows. */
									__(
										'A block shows up to %d testimonials. Each one has a panel of its own above. When they do not fit in the row, the row slides.',
										'definitivo-commerce-studio'
									),
									MAX_CARDS
								) }
							</p>
						</>
					) }
					<Text
						label={ __(
							'Words for a verified purchase',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'Shown beside a check mark in the testimonials that are verified.',
							'definitivo-commerce-studio'
						) }
						value={ attributes.verifiedText }
						onChange={ ( verifiedText ) =>
							setAttributes( { verifiedText } )
						}
					/>
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Facts', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the strip of facts under the testimonials',
							'definitivo-commerce-studio'
						) }
						checked={ false !== strip?.show }
						onChange={ ( show ) => setStrip( { show } ) }
					/>
					{ false !== strip?.show && (
						<>
							{ facts.map( ( fact, index ) => (
								<div
									className="wpdefcs-testimonials-item"
									key={ index }
								>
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
										label={ __(
											'Icon',
											'definitivo-commerce-studio'
										) }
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
													( unused, place ) =>
														place !== index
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
