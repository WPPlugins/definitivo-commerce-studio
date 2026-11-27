import { registerBlockType } from '@wordpress/blocks';

import '../../editor/preset-guard';
import { brandIcon } from '../../editor/block-icon';
import metadata from './block.json';
import './store';
import Edit from './edit';
import icon from './icon';
import './style.scss';
import './editor.scss';

// The Hero has no blocks inside (decision 0017): the editor shows the preview the
// server draws, the elements are set in the sidebar, and nothing is saved in the
// content but the block's own attributes, so the server draws it.
registerBlockType( metadata.name, {
	icon: brandIcon( icon ),
	edit: Edit,
	save: () => null,
} );
