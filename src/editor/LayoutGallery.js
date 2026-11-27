/**
 * Layout gallery shared by every block.
 */
import { Button, Modal } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import './layout-gallery.scss';

/**
 * Grid of layout cards with a thumbnail, name and short description.
 *
 * @param {Object}                      props
 * @param {Object[]}                    props.layouts          Layouts to list.
 * @param {string}                      props.activeLayoutName Name of the layout the block follows.
 * @param {boolean}                     props.isModified       Whether the active layout was changed.
 * @param {(layout: Object) => void}    props.onSelect         Called with the chosen layout.
 * @param {(layout: Object) => Element} props.renderThumbnail  Renders a layout's thumbnail.
 */
export default function LayoutGallery( {
	layouts,
	activeLayoutName,
	isModified,
	onSelect,
	renderThumbnail,
} ) {
	return (
		<ul className="wpdefcs-layout-gallery">
			{ layouts.map( ( layout ) => {
				const isActive = layout.name === activeLayoutName;

				return (
					<li key={ layout.name }>
						<Button
							className="wpdefcs-layout-card"
							onClick={ () => onSelect( layout ) }
							aria-pressed={ isActive }
						>
							<span
								className="wpdefcs-layout-card__thumbnail"
								aria-hidden="true"
							>
								{ renderThumbnail( layout ) }
							</span>
							<span className="wpdefcs-layout-card__title">
								{ layout.title }
								{ isActive && (
									<span className="wpdefcs-layout-card__status">
										{ isModified
											? __(
													'Modified',
													'definitivo-commerce-studio'
												)
											: __(
													'Current',
													'definitivo-commerce-studio'
												) }
									</span>
								) }
							</span>
							<span className="wpdefcs-layout-card__description">
								{ layout.description }
							</span>
						</Button>
					</li>
				);
			} ) }
		</ul>
	);
}

/**
 * The "Choose layout" dialog.
 *
 * @param {Object}                   props
 * @param {() => void}               props.onClose  Closes the dialog.
 * @param {(layout: Object) => void} props.onSelect Called with the chosen layout.
 * @param {string}                   props.help     Text above the gallery, from the block.
 */
export function LayoutGalleryModal( { onClose, onSelect, help, ...props } ) {
	return (
		<Modal
			title={ __( 'Choose layout', 'definitivo-commerce-studio' ) }
			onRequestClose={ onClose }
			size="large"
		>
			{ help && <p className="wpdefcs-layout-gallery__help">{ help }</p> }
			<LayoutGallery
				{ ...props }
				onSelect={ ( layout ) => {
					onSelect( layout );
					onClose();
				} }
			/>
		</Modal>
	);
}
