import { registerBlockType } from '@wordpress/blocks';

import '../../editor/preset-guard';
import { brandIcon } from '../../editor/block-icon';
import metadata from './block.json';
import Edit from './edit';
import { getExampleContent } from './example';
import icon from './icon';
import './style.scss';
import './editor.scss';

// The Comparison Table block has nothing saved in the content but its
// attributes: the server draws it, and the editor shows that drawing as a
// preview.
registerBlockType( metadata.name, {
	icon: brandIcon( icon ),
	edit: Edit,
	save: () => null,
	// A block put on the page from the inserter is born with a sample of every
	// element, in the language of the editor, for the owner to replace. It is
	// the default variation, which is how WordPress gives a new block its
	// attributes: a block already on a page is never touched. It has no title
	// or description of its own, so the block shows in the inserter as it is.
	variations: [
		{
			name: 'comparison',
			isDefault: true,
			scope: [ 'inserter' ],
			attributes: getExampleContent(),
		},
	],
} );
