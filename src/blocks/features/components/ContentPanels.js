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

import ColorDropdownList from '../../../editor/ColorDropdownList';
import {
	fromColorValue,
	toColorValue,
	useColorSettings,
} from '../../../editor/colors';
import IconPicker from '../../../editor/IconPicker';
import PhotoField from '../../../editor/PhotoField';
import PlaceholderNotice from '../../../editor/PlaceholderNotice';
import { MAX_CARDS, toCard } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];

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
 * The fields of one card: what it says, its photo, and the color that goes
 * over the photo to keep the text readable.
 *
 * @param {Object}                    props
 * @param {Object}                    props.card     The card.
 * @param {(changes: Object) => void} props.onChange Called with what changed.
 * @return {Object} The fields.
 */
function CardFields( { card, onChange } ) {
	// A card says whether it has a photo; one that says nothing has it when
	// a photo was chosen for it (Features::render_card_media on the server).
	const hasPhoto = card.showImage ?? !! card.imageId;

	const { colors, palette, allowCustom } = useColorSettings();

	return (
		<div className="wpdefcs-features-fields">
			<Text
				label={ __( 'Title', 'definitivo-commerce-studio' ) }
				value={ card.title }
				onChange={ ( title ) => onChange( { title } ) }
			/>
			<TextareaControl
				__nextHasNoMarginBottom
				label={ __( 'Text', 'definitivo-commerce-studio' ) }
				rows={ 3 }
				value={ card.text ?? '' }
				onChange={ ( text ) => onChange( { text } ) }
			/>
			<IconPicker
				label={ __( 'Icon', 'definitivo-commerce-studio' ) }
				value={ card.icon }
				onChange={ ( icon ) => onChange( { icon } ) }
			/>
			<Text
				label={ __( 'Small label', 'definitivo-commerce-studio' ) }
				help={ __(
					'A few words in capitals, beside the icon.',
					'definitivo-commerce-studio'
				) }
				value={ card.label }
				onChange={ ( label ) => onChange( { label } ) }
			/>
			<Text
				label={ __( 'Number', 'definitivo-commerce-studio' ) }
				help={ __(
					'A short number in large type, such as 40h. With a number, the icon goes beside it and the small label above.',
					'definitivo-commerce-studio'
				) }
				value={ card.stat }
				onChange={ ( stat ) => onChange( { stat } ) }
			/>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __(
					'Show a photo in the card',
					'definitivo-commerce-studio'
				) }
				checked={ hasPhoto }
				onChange={ ( showImage ) => onChange( { showImage } ) }
			/>
			{ hasPhoto && (
				<>
					<PlaceholderNotice isShown={ ! card.imageId } />
					<PhotoField
						imageId={ card.imageId }
						alt={ card.imageAlt }
						focalX={ card.focalX }
						focalY={ card.focalY }
						onChange={ ( { alt, ...changes } ) =>
							onChange(
								undefined === alt
									? changes
									: { ...changes, imageAlt: alt }
							)
						}
					/>
				</>
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Text of the card', 'definitivo-commerce-studio' ) }
				help={ __(
					'Light text goes over a dark color, and dark text over a light one.',
					'definitivo-commerce-studio'
				) }
				value={ 'dark' === card.tone ? 'dark' : 'light' }
				options={ [
					{
						value: 'light',
						label: __( 'Light text', 'definitivo-commerce-studio' ),
					},
					{
						value: 'dark',
						label: __( 'Dark text', 'definitivo-commerce-studio' ),
					},
				] }
				onChange={ ( tone ) => onChange( { tone } ) }
			/>
			<ColorDropdownList
				colors={ colors }
				allowCustom={ allowCustom }
				settings={ [
					{
						label: __(
							'Color over the photo',
							'definitivo-commerce-studio'
						),
						value: toColorValue( card.overlayColor, palette ),
						onChange: ( value ) =>
							onChange( {
								overlayColor: fromColorValue( value, palette ),
							} ),
					},
				] }
			/>
			<RangeControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Intensity', 'definitivo-commerce-studio' ) }
				help={ __(
					'How much of the photo the color covers under the text. At zero the photo shows whole. Without a photo, the color is the background of the card.',
					'definitivo-commerce-studio'
				) }
				value={ card.overlayStrength ?? 50 }
				min={ 0 }
				max={ 100 }
				step={ 5 }
				onChange={ ( overlayStrength ) =>
					onChange( { overlayStrength: overlayStrength ?? 50 } )
				}
			/>
		</div>
	);
}

/**
 * The Settings tab of the Features block: the heading, then a panel for each
 * card, in the order the block draws them. Every panel starts closed but the
 * first.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description } = attributes;
	const cards = attributes.cards ?? [];

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );
	const setCards = ( next ) => setAttributes( { cards: next } );
	const changeCard = ( index, changes ) =>
		setCards(
			cards.map( ( card, place ) =>
				place === index ? { ...toCard( card ), ...changes } : card
			)
		);
	const moveCard = ( index, to ) => {
		const next = [ ...cards ];

		next.splice( to, 0, next.splice( index, 1 )[ 0 ] );
		setCards( next );
	};

	return (
		<>
			<PanelBody
				title={ __( 'Title and text', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className="wpdefcs-features-fields">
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
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Title level',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'The titles of the cards are one level below it.',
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
				<div className="wpdefcs-features-fields">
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

			{ cards.map( ( card, index ) => (
				<PanelBody
					key={ index }
					title={
						card?.title
							? sprintf(
									/* translators: 1: position of the card; 2: its title. */
									__(
										'Card %1$d: %2$s',
										'definitivo-commerce-studio'
									),
									index + 1,
									card.title
								)
							: sprintf(
									/* translators: %d: position of the card. */
									__(
										'Card %d',
										'definitivo-commerce-studio'
									),
									index + 1
								)
					}
					initialOpen={ false }
				>
					<CardFields
						card={ toCard( card ) }
						onChange={ ( changes ) => changeCard( index, changes ) }
					/>
					<div className="wpdefcs-features-card-actions">
						<Button
							size="small"
							variant="tertiary"
							disabled={ 0 === index }
							onClick={ () => moveCard( index, index - 1 ) }
						>
							{ __( 'Move up', 'definitivo-commerce-studio' ) }
						</Button>
						<Button
							size="small"
							variant="tertiary"
							disabled={ cards.length - 1 === index }
							onClick={ () => moveCard( index, index + 1 ) }
						>
							{ __( 'Move down', 'definitivo-commerce-studio' ) }
						</Button>
						<Button
							size="small"
							variant="tertiary"
							isDestructive
							onClick={ () =>
								setCards(
									cards.filter(
										( unused, place ) => place !== index
									)
								)
							}
						>
							{ __(
								'Remove card',
								'definitivo-commerce-studio'
							) }
						</Button>
					</div>
				</PanelBody>
			) ) }

			<PanelBody
				title={ __( 'Cards', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className="wpdefcs-features-fields">
					<Button
						variant="secondary"
						disabled={ cards.length >= MAX_CARDS }
						onClick={ () =>
							setCards( [
								...cards,
								toCard( {
									icon: 'circle-check',
									tone: 'dark',
								} ),
							] )
						}
					>
						{ __( 'Add a card', 'definitivo-commerce-studio' ) }
					</Button>
					<p className="components-base-control__help">
						{ sprintf(
							/* translators: %d: the most cards a block shows. */
							__(
								'A block shows up to %d cards. Each card has a panel of its own above; the first card is the large one.',
								'definitivo-commerce-studio'
							),
							MAX_CARDS
						) }
					</p>
				</div>
			</PanelBody>
		</>
	);
}
