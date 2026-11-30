import { registerBlockType } from '@wordpress/blocks';

import { brandIcon } from '../../editor/block-icon';
import metadata from './block.json';
import Edit from './edit';
import icon from './icon';
import './style.scss';
import './editor.scss';

// The Buy Bar block has nothing saved in the content but its attributes: the
// server draws the bar, and the editor shows that drawing as a preview.
registerBlockType( metadata.name, {
	icon: brandIcon( icon ),
	edit: Edit,
	save: () => null,
} );
