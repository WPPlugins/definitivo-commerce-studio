import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { MAX_PHOTOS, toPhotos } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-gallery-fields';

/**
 * One photo of the list of the sidebar: a small picture of it, what it says
 * to who cannot see it, and the buttons that move it or take it out.
 *
 * @param {Object}                    props
 * @param {Object}                    props.image    The photo: id and alt.
 * @param {number}                    props.index    Where it is.
 * @param {number}                    props.count    How many photos there are.
 * @param {(changes: Object) => void} props.onChange Called with what changed.
 * @param {(to: number) => void}      props.onMove   Called with the new place.
 * @param {() => void}                props.onRemove Called to take it out.
 * @return {Object} The row.
 */
function PhotoRow( { image, index, count, onChange, onMove, onRemove } ) {
	const media = useSelect(
		( select ) =>
			image.id
				? select( coreStore ).getMedia( image.id, { context: 'view' } )
				: undefined,
		[ image.id ]
	);
	const url =
		media?.media_details?.sizes?.thumbnail?.source_url ?? media?.source_url;

	return (
		<div className="wpdefcs-gallery-item">
			<div className="wpdefcs-gallery-item__head">
				{ url ? (
					<img
						className="wpdefcs-gallery-item__picture"
						src={ url }
						alt=""
					/>
				) : (
					<span className="wpdefcs-gallery-item__picture" />
				) }
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ sprintf(
						/* translators: %d: position of a photo. */
						__(
							'Text alternative of photo %d',
							'definitivo-commerce-studio'
						),
						index + 1
					) }
					placeholder={ media?.alt_text || undefined }
					value={ image.alt ?? '' }
					onChange={ ( alt ) => onChange( { alt } ) }
				/>
			</div>
			<div className="wpdefcs-gallery-actions">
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
					{ __( 'Remove', 'definitivo-commerce-studio' ) }
				</Button>
			</div>
		</div>
	);
}

/**
 * The Settings tab of the Carousel Gallery block: the heading and the photos,
 * chosen in the media library and listed in the order they are shown.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description } = attributes;
	const images = attributes.images ?? [];

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );
	const setImages = ( next ) => setAttributes( { images: next } );
	const move = ( from, to ) => {
		const next = [ ...images ];

		next.splice( to, 0, next.splice( from, 1 )[ 0 ] );
		setImages( next );
	};

	// The button that opens the media library: to choose the photos of a
	// gallery that has none, and to add more to one that has some, which keeps
	// the ones it has. It is shown over the list and, in a long list, under it.
	const isFull = images.length >= MAX_PHOTOS;
	const fromProduct = hasProductSource( attributes );
	const chooser = (
		<MediaUploadCheck>
			<MediaUpload
				allowedTypes={ [ 'image' ] }
				multiple
				gallery
				addToGallery={ images.length > 0 }
				value={ images.map( ( image ) => image.id ) }
				onSelect={ ( chosen ) =>
					setImages( toPhotos( chosen, images ) )
				}
				render={ ( { open } ) => (
					<Button
						variant="secondary"
						disabled={ isFull }
						onClick={ open }
					>
						{ images.length
							? __( 'Add photos', 'definitivo-commerce-studio' )
							: __(
									'Choose the photos',
									'definitivo-commerce-studio'
								) }
					</Button>
				) }
			/>
		</MediaUploadCheck>
	);

	return (
		<>
			<PanelBody
				title={ __( 'Photos', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the photos come from',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'Photos I choose',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'The photos of a product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The photos of the product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct && (
						<p className="components-base-control__help">
							{ __(
								'The gallery shows the image of the product and then the photos of its gallery, as they are in the product. To change them, edit the product.',
								'definitivo-commerce-studio'
							) }
						</p>
					) }
					{ ! fromProduct && chooser }
					{ ! fromProduct && (
						<>
							<p className="components-base-control__help">
								{ sprintf(
									/* translators: %d: the most photos a block shows. */
									__(
										'A gallery shows up to %d photos. The first one is the large photo when the page opens; the next two go beside it.',
										'definitivo-commerce-studio'
									),
									MAX_PHOTOS
								) }
							</p>
							{ images.map( ( image, index ) => (
								<PhotoRow
									key={ image.id }
									image={ image }
									index={ index }
									count={ images.length }
									onChange={ ( changes ) =>
										setImages(
											images.map( ( item, place ) =>
												place === index
													? { ...item, ...changes }
													: item
											)
										)
									}
									onMove={ ( to ) => move( index, to ) }
									onRemove={ () =>
										setImages(
											images.filter(
												( unused, place ) =>
													place !== index
											)
										)
									}
								/>
							) ) }
							{ images.length > 2 && chooser }
						</>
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
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Title',
									'definitivo-commerce-studio'
								) }
								value={ heading?.text ?? '' }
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
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Label text',
									'definitivo-commerce-studio'
								) }
								value={ label?.text ?? '' }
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
		</>
	);
}
