/**
 * Links in a block's preview never take the editor away from the canvas.
 *
 * The preview is the site's markup, links included. CSS `pointer-events` only
 * stops the mouse: Enter on a focused link, or a modified click, would still
 * follow it. This stops the navigation for every way of activating a link,
 * and leaves everything else alone: buttons (arrows), dots and focus keep
 * working, and so do links inside text being edited.
 *
 * Use it as `onClickCapture` and `onAuxClick` of the preview's wrapper.
 *
 * @param {Event} event Click event of the preview.
 */
export function preventPreviewNavigation( event ) {
	const link = event.target?.closest?.( 'a[href]' );

	if ( link && ! link.closest( '[contenteditable="true"]' ) ) {
		event.preventDefault();
	}
}

export const PREVIEW_NAVIGATION_PROPS = {
	onClickCapture: preventPreviewNavigation,
	onAuxClick: preventPreviewNavigation,
};
