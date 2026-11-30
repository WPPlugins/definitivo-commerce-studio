import {
	Button,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { plus, trash } from '@wordpress/icons';

import { toPlace } from '../../hotspots/content';
import PhotoField from '../../../editor/PhotoField';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { getTags, MAX_TAGS, toTag } from '../content';

const FIELDS = 'wpdefcs-image-tags-fields';

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 */
function Text( { label, value, onChange } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			value={ value ?? '' }
			onChange={ onChange }
		/>
	);
}

/**
 * A place over the photo, across or down: what the pointer does on the
 * canvas, done with the keyboard.
 *
 * @param {Object}                  props
 * @param {string}                  props.label    Which place it is.
 * @param {number}                  props.value    The place, from 0 to 100.
 * @param {(place: number) => void} props.onChange Called with the new place.
 */
function Place( { label, value, onChange } ) {
	return (
		<RangeControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			value={ toPlace( value ) }
			min={ 0 }
			max={ 100 }
			step={ 0.5 }
			onChange={ ( place ) => onChange( toPlace( place ) ) }
		/>
	);
}

const ACROSS = __( 'Place across (%)', 'definitivo-commerce-studio' );
const DOWN = __( 'Place down (%)', 'definitivo-commerce-studio' );

/**
 * The Settings tab of the Tagged Image block: the photo, a panel for each
 * tag and the seal. The panel of the chosen tag is the open one: a tag is
 * chosen here, or by pressing it in the preview.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {number}                    props.selected      The chosen tag, from 0.
 * @param {(index: number) => void}   props.onSelect      Chooses a tag; -1 chooses none.
 */
export default function ContentPanels( {
	attributes,
	setAttributes,
	selected,
	onSelect,
} ) {
	const tags = getTags( attributes );
	const seal = attributes.seal ?? {};
	const fromProduct = hasProductSource( attributes );
	const setTags = ( next ) => setAttributes( { tags: next } );
	const setSeal = ( changes ) =>
		setAttributes( { seal: { ...seal, ...changes } } );

	return (
		<>
			<PanelBody
				title={ __( 'Photo', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the photo comes from',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'A photo I choose',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'The photo of a product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The photo of the product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct && (
						<p className="wpdefcs-panel-help">
							{ __(
								'A photo chosen here takes the place of the one of the product.',
								'definitivo-commerce-studio'
							) }
						</p>
					) }
					<PhotoField
						imageId={ attributes.imageId }
						alt={ attributes.imageAlt }
						hasFocalPoint={ false }
						onChange={ ( changes ) => {
							const next = {};

							if ( 'imageId' in changes ) {
								next.imageId = changes.imageId;
							}

							if ( 'alt' in changes ) {
								next.imageAlt = changes.alt;
							}

							setAttributes( next );
						} }
					/>
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Tags', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Number the tags',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.numbered }
						onChange={ ( numbered ) =>
							setAttributes( { numbered } )
						}
					/>
					{ tags.length < MAX_TAGS && (
						<Button
							variant="secondary"
							icon={ plus }
							onClick={ () => {
								setTags( [ ...tags, toTag( tags.length ) ] );
								onSelect( tags.length );
							} }
						>
							{ __( 'Add a tag', 'definitivo-commerce-studio' ) }
						</Button>
					) }
				</div>
			</PanelBody>

			{ tags.map( ( tag, index ) => {
				const change = ( changes ) =>
					setTags(
						tags.map( ( other, at ) =>
							at === index ? { ...other, ...changes } : other
						)
					);

				return (
					<PanelBody
						key={ index }
						title={
							tag.text.trim() ||
							sprintf(
								/* translators: %d: number of a tag of the photo. */
								__( 'Tag %d', 'definitivo-commerce-studio' ),
								index + 1
							)
						}
						opened={ selected === index }
						onToggle={ ( isOpen ) =>
							onSelect( isOpen ? index : -1 )
						}
					>
						<div className={ FIELDS }>
							<Text
								label={ __(
									'Text',
									'definitivo-commerce-studio'
								) }
								value={ tag.text }
								onChange={ ( text ) => change( { text } ) }
							/>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Color',
									'definitivo-commerce-studio'
								) }
								value={ tag.tone }
								options={ [
									{
										value: 'light',
										label: __(
											'Light',
											'definitivo-commerce-studio'
										),
									},
									{
										value: 'dark',
										label: __(
											'Dark',
											'definitivo-commerce-studio'
										),
									},
									{
										value: 'accent',
										label: __(
											'Accent',
											'definitivo-commerce-studio'
										),
									},
								] }
								onChange={ ( tone ) => change( { tone } ) }
							/>
							<Place
								label={ ACROSS }
								value={ tag.x }
								onChange={ ( x ) => change( { x } ) }
							/>
							<Place
								label={ DOWN }
								value={ tag.y }
								onChange={ ( y ) => change( { y } ) }
							/>
							<div className="wpdefcs-image-tags-actions">
								<Button
									size="small"
									icon={ trash }
									isDestructive
									onClick={ () => {
										setTags(
											tags.filter(
												( other, at ) => at !== index
											)
										);
										onSelect( -1 );
									} }
								>
									{ __(
										'Remove this tag',
										'definitivo-commerce-studio'
									) }
								</Button>
							</div>
						</div>
					</PanelBody>
				);
			} ) }

			<PanelBody
				title={ __( 'Seal', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show a round seal over the photo',
							'definitivo-commerce-studio'
						) }
						checked={ !! seal.show }
						onChange={ ( show ) => setSeal( { show } ) }
					/>
					{ !! seal.show && (
						<>
							<Text
								label={ __(
									'Line above',
									'definitivo-commerce-studio'
								) }
								value={ seal.top }
								onChange={ ( top ) => setSeal( { top } ) }
							/>
							<Text
								label={ __(
									'Large value',
									'definitivo-commerce-studio'
								) }
								value={ seal.value }
								onChange={ ( value ) => setSeal( { value } ) }
							/>
							<Text
								label={ __(
									'Line under',
									'definitivo-commerce-studio'
								) }
								value={ seal.bottom }
								onChange={ ( bottom ) => setSeal( { bottom } ) }
							/>
							<Place
								label={ ACROSS }
								value={ seal.x ?? 82 }
								onChange={ ( x ) => setSeal( { x } ) }
							/>
							<Place
								label={ DOWN }
								value={ seal.y ?? 16 }
								onChange={ ( y ) => setSeal( { y } ) }
							/>
						</>
					) }
				</div>
			</PanelBody>
		</>
	);
}
