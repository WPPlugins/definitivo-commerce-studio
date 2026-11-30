import { registerBlockType } from '@wordpress/blocks';

import { brandIcon } from '../../editor/block-icon';
import metadata from './block.json';
import Edit from './edit';
import { getExampleContent } from './example';
import icon from './icon';
import './style.scss';
import './editor.scss';

// The Button block has nothing saved in the content but its attributes: the
// server draws it, and the editor shows that drawing as a preview.
registerBlockType( metadata.name, {
	icon: brandIcon( icon ),
	edit: Edit,
	save: () => null,
	// A block put on the page from the inserter is born with a text and an
	// address to replace. It is the default variation: a block already on a
	// page is never touched.
	variations: [
		{
			name: 'button',
			isDefault: true,
			scope: [ 'inserter' ],
			attributes: getExampleContent(),
		},
	],
} );
