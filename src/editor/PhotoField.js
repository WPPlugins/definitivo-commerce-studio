import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button, FocalPointPicker, TextControl } from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

import './photo-field.scss';

/**
 * A photo of the media library, with where it is anchored and what it says to
 * who cannot see it. What is kept is the ID of the image, the text and the
 * point, each from 0 to 1.
 *
 * @param {Object}                    props
 * @param {number}                    props.imageId       ID of the image, or 0.
 * @param {string}                    props.alt           Text alternative.
 * @param {number}                    props.focalX        Point kept in view, across.
 * @param {number}                    props.focalY        Point kept in view, down.
 * @param {(changes: Object) => void} props.onChange      Called with what changed:
 *                                                        imageId, alt, focalX, focalY.
 * @param {boolean}                   props.hasFocalPoint Whether the point is asked;
 *                                                        not for a photo shown whole.
 * @param {boolean}                   props.hasAlt        Whether the text is asked; not
 *                                                        for a photo that is decoration.
 * @return {Object} The fields.
 */
export default function PhotoField( {
	imageId,
	alt,
	focalX,
	focalY,
	onChange,
	hasFocalPoint = true,
	hasAlt = true,
} ) {
	const url = useSelect(
		( select ) =>
			imageId
				? select( coreStore ).getMedia( imageId, { context: 'view' } )
						?.source_url
				: undefined,
		[ imageId ]
	);

	return (
		<div className="wpdefcs-photo-field">
			{ hasFocalPoint && !! imageId && url && (
				<FocalPointPicker
					__nextHasNoMarginBottom
					label={ __(
						'Part of the photo to keep in view',
						'definitivo-commerce-studio'
					) }
					url={ url }
					value={ { x: focalX ?? 0.5, y: focalY ?? 0.5 } }
					onChange={ ( point ) =>
						onChange( { focalX: point.x, focalY: point.y } )
					}
				/>
			) }
			<MediaUploadCheck>
				<div className="wpdefcs-photo-field__actions">
					<MediaUpload
						allowedTypes={ [ 'image' ] }
						value={ imageId || undefined }
						onSelect={ ( media ) =>
							onChange( {
								imageId: media?.id ?? 0,
								focalX: 0.5,
								focalY: 0.5,
							} )
						}
						render={ ( { open } ) => (
							<Button variant="secondary" onClick={ open }>
								{ imageId
									? __(
											'Replace photo',
											'definitivo-commerce-studio'
										)
									: __(
											'Choose photo',
											'definitivo-commerce-studio'
										) }
							</Button>
						) }
					/>
					{ !! imageId && (
						<Button
							variant="tertiary"
							isDestructive
							onClick={ () => onChange( { imageId: 0 } ) }
						>
							{ __(
								'Remove photo',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</div>
			</MediaUploadCheck>
			{ hasAlt && !! imageId && (
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Text alternative',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'What the photo shows, for who cannot see it. Leave it empty when the photo is only decoration.',
						'definitivo-commerce-studio'
					) }
					value={ alt ?? '' }
					onChange={ ( text ) => onChange( { alt: text } ) }
				/>
			) }
		</div>
	);
}
