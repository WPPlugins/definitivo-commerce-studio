/**
 * What the sidebar says while a block shows the drawing that stands for a
 * photo: the visitors see it too, until the photo is chosen.
 */
import { Notice } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * @param {Object}  props
 * @param {boolean} props.isShown Whether the block shows the drawing now.
 * @param {string}  props.text    Other words for the notice.
 * @return {Object|null} The notice, or nothing.
 */
export default function PlaceholderNotice( { isShown, text } ) {
	if ( ! isShown ) {
		return null;
	}

	return (
		<Notice
			className="wpdefcs-placeholder-notice"
			status="warning"
			isDismissible={ false }
		>
			{ text ??
				__(
					'No photo chosen yet. Visitors see a placeholder in its place until you choose one.',
					'definitivo-commerce-studio'
				) }
		</Notice>
	);
}
