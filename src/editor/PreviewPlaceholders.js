/**
 * Loading and empty states for a block's server-rendered preview.
 */
import { Placeholder } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import './preview-placeholders.scss';

/**
 * Keeps the previous render on screen while a new one loads, so the block
 * does not jump; shows the block's own skeleton on the first load.
 *
 * @param {Object}  props
 * @param {Element} props.children Previous render, when there is one.
 * @param {Element} props.fallback Skeleton shown on the first load.
 */
export function LoadingPreview( { children, fallback } ) {
	if ( children ) {
		return (
			<div className="wpdefcs-preview-updating" aria-busy="true">
				{ children }
			</div>
		);
	}

	return fallback;
}

/**
 * Shown when the preview has nothing to display.
 *
 * @param {Object}  props
 * @param {Element} props.icon  Block icon.
 * @param {string}  props.label Block title.
 */
export function EmptyPreview( { icon, label } ) {
	return (
		<Placeholder
			icon={ icon }
			label={ label }
			instructions={ __(
				'Nothing to show yet. Choose another source or adjust its settings.',
				'definitivo-commerce-studio'
			) }
		/>
	);
}
