import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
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
import { addPhotos, MAX_PHOTOS } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-gallery-grid-fields';
const ACTIONS = 'wpdefcs-gallery-grid-actions';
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
 * The Settings tab of the Grid Gallery block: the heading, the label, the
 * button that adds photos and a panel for each photo, with what it says to
 * who cannot see it and its caption.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description } = attributes;
	const images = attributes.images ?? [];
	const isMosaic = 'mosaic' === attributes.arrangement;

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );

	const setImages = ( next ) => setAttributes( { images: next } );
	const changeImage = ( index, changes ) =>
		setImages(
			images.map( ( image, at ) =>
				at === index ? { ...image, ...changes } : image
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
				title={ __( 'Photos', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<p className="components-base-control__help">
						{ sprintf(
							/* translators: %d: the most photos a gallery shows. */
							__(
								'Each photo has a panel of its own below, with its caption. A gallery shows up to %d photos.',
								'definitivo-commerce-studio'
							),
							MAX_PHOTOS
						) }
					</p>
					<MediaUploadCheck>
						<MediaUpload
							allowedTypes={ [ 'image' ] }
							multiple
							onSelect={ ( chosen ) =>
								setImages( addPhotos( images, chosen ) )
							}
							render={ ( { open } ) => (
								<Button
									variant="secondary"
									disabled={ images.length >= MAX_PHOTOS }
									onClick={ open }
								>
									{ __(
										'Add photos',
										'definitivo-commerce-studio'
									) }
								</Button>
							) }
						/>
					</MediaUploadCheck>
				</div>
			</PanelBody>

			{ images.map( ( image, index ) => (
				<PanelBody
					key={ `${ image?.id }-${ index }` }
					title={ sprintf(
						/* translators: 1: position of the photo; 2: the title of its caption. */
						__( 'Photo %1$d: %2$s', 'definitivo-commerce-studio' ),
						index + 1,
						image?.title?.trim() || '—'
					) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						<PhotoField
							hasFocalPoint={ false }
							imageId={ image?.id }
							alt={ image?.alt }
							onChange={ ( { alt, imageId } ) =>
								changeImage( index, {
									...( undefined === imageId
										? {}
										: { id: imageId } ),
									...( undefined === alt ? {} : { alt } ),
								} )
							}
						/>
						{ isMosaic ? (
							<p className="components-base-control__help">
								{ __(
									'The mosaic shows the photos alone: the captions come back with the grid.',
									'definitivo-commerce-studio'
								) }
							</p>
						) : (
							<>
								<Text
									label={ __(
										'Title of the caption',
										'definitivo-commerce-studio'
									) }
									value={ image?.title }
									onChange={ ( title ) =>
										changeImage( index, { title } )
									}
								/>
								<Text
									label={ __(
										'Line under the title',
										'definitivo-commerce-studio'
									) }
									help={ __(
										'A photo with no title and no line has no caption.',
										'definitivo-commerce-studio'
									) }
									value={ image?.text }
									onChange={ ( text ) =>
										changeImage( index, { text } )
									}
								/>
								<IconPicker
									label={ ICON }
									value={ image?.icon }
									onChange={ ( icon ) =>
										changeImage( index, { icon } )
									}
								/>
							</>
						) }
					</div>
					<ItemActions
						index={ index }
						count={ images.length }
						onMove={ ( to ) =>
							setImages( moved( images, index, to ) )
						}
						onRemove={ () =>
							setImages(
								images.filter( ( _, at ) => at !== index )
							)
						}
						remove={ __(
							'Remove photo',
							'definitivo-commerce-studio'
						) }
					/>
				</PanelBody>
			) ) }
		</>
	);
}
