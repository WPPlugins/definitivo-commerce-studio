import { registerBlockType } from '@wordpress/blocks';

import '../../editor/preset-guard';
import { brandIcon } from '../../editor/block-icon';
import metadata from './block.json';
import Edit from './edit';
import icon from './icon';
import './style.scss';
import './editor.scss';

registerBlockType( metadata.name, {
	icon: brandIcon( icon ),
	edit: Edit,
	save: () => null,
} );
