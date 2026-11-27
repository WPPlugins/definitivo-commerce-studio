import { PanelBody, RangeControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { useDesignControls } from './design-controls';
import PhotoField from './PhotoField';

/**
 * The panel of the background image every block has: a photo of the media
 * library that fills the block, the part of it to keep in view, and the color
 * that goes over it, with how strong it is, to keep the text readable. The
 * server reads the same attributes (Backdrop).
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @return {Object} The panel.
 */
export default function BackdropPanel( { attributes, setAttributes } ) {
	const { colorList, help } = useDesignControls( attributes, setAttributes );
	const hasImage = !! attributes.backgroundImageId;

	return (
		<PanelBody
			title={ __( 'Background image', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<PhotoField
				hasAlt={ false }
				imageId={ attributes.backgroundImageId }
				focalX={ attributes.backgroundFocalX }
				focalY={ attributes.backgroundFocalY }
				onChange={ ( { imageId, focalX, focalY } ) =>
					setAttributes( {
						...( undefined === imageId
							? {}
							: { backgroundImageId: imageId } ),
						...( undefined === focalX
							? {}
							: { backgroundFocalX: focalX } ),
						...( undefined === focalY
							? {}
							: { backgroundFocalY: focalY } ),
					} )
				}
			/>
			{ hasImage && (
				<>
					{ colorList( [
						[
							'backgroundOverlayColor',
							__(
								'Color over the image',
								'definitivo-commerce-studio'
							),
						],
					] ) }
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Intensity',
							'definitivo-commerce-studio'
						) }
						value={ attributes.backgroundOverlayStrength ?? 0 }
						min={ 0 }
						max={ 100 }
						step={ 5 }
						onChange={ ( backgroundOverlayStrength ) =>
							setAttributes( {
								backgroundOverlayStrength:
									backgroundOverlayStrength ?? 0,
							} )
						}
					/>
				</>
			) }
			{ help(
				hasImage
					? __(
							'The color covers the image to keep the text readable. At zero the image shows as it is; without a color of its own, it is the background of the block.',
							'definitivo-commerce-studio'
						)
					: __(
							'A photo that fills the whole block, behind everything it holds.',
							'definitivo-commerce-studio'
						)
			) }
		</PanelBody>
	);
}
