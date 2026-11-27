/**
 * The plugin's own editor settings (`wpdefcs`), added by the server in
 * `block_editor_settings_all`: the product limits and whether the store has
 * brands.
 *
 * The post editor keeps them in the settings of the `core/editor` store; the
 * `core/block-editor` store only gets the keys it knows, so the plugin's are
 * not there. Other editors may hand them to the block editor directly, so that
 * store is the second place to look.
 */
import { store as blockEditorStore } from '@wordpress/block-editor';

const EDITOR_STORE = 'core/editor';

/**
 * @param {(store: string|Object) => Object} select The `select` function of
 *                                                  `useSelect`.
 * @return {Object} The plugin's settings; empty when the editor has none.
 */
export function getPluginSettings( select ) {
	return (
		select( EDITOR_STORE )?.getEditorSettings?.()?.wpdefcs ??
		select( blockEditorStore )?.getSettings?.()?.wpdefcs ??
		{}
	);
}
