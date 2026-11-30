import { registerBlockType } from '@wordpress/blocks';

import { brandIcon } from '../../editor/block-icon';
import metadata from './block.json';
import Edit from './edit';
import { getExampleContent } from './example';
import icon from './icon';
import './style.scss';
import './editor.scss';

// The Countdown block has nothing saved in the content but its attributes:
// the server draws it, and the editor shows that drawing as a preview.
registerBlockType( metadata.name, {
	icon: brandIcon( icon ),
	edit: Edit,
	save: () => null,
	// A block put on the page from the inserter is born with a sample of every
	// element, in the language of the editor, and a count to a date three days
	// from then, for the owner to replace. It is the default variation: a block
	// already on a page is never touched.
	variations: [
		{
			name: 'countdown',
			isDefault: true,
			scope: [ 'inserter' ],
			attributes: getExampleContent(),
		},
	],
} );
