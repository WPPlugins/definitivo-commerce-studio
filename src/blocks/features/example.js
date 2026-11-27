/**
 * The content a Features block is born with, in the language of the editor: a
 * heading and three cards, with a sample of every element, for the owner to
 * replace in the sidebar. The cards have no photo, which is the owner's to
 * choose: without one a card is the plain color of its tone.
 */
import { __ } from '@wordpress/i18n';

import { toCard } from './content';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: 'sparkles',
			text: __( 'Made to last', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'Every detail makes a difference.',
				'definitivo-commerce-studio'
			),
			level: 2,
		},
		description: __(
			'Say in one line what these details have in common, and why they matter to the person who buys.',
			'definitivo-commerce-studio'
		),
		cards: [
			toCard( {
				icon: 'audio-lines',
				label: __( 'Main feature', 'definitivo-commerce-studio' ),
				title: __(
					'The strongest point.',
					'definitivo-commerce-studio'
				),
				text: __(
					'One or two lines about what it does for the person who uses the product.',
					'definitivo-commerce-studio'
				),
				tone: 'light',
				showImage: true,
			} ),
			toCard( {
				icon: 'battery-charging',
				stat: '00',
				title: __(
					'A number that matters.',
					'definitivo-commerce-studio'
				),
				text: __(
					'What the number means in everyday use.',
					'definitivo-commerce-studio'
				),
				tone: 'dark',
			} ),
			toCard( {
				showImage: true,
				icon: 'feather',
				title: __(
					'Another good reason.',
					'definitivo-commerce-studio'
				),
				text: __(
					'A short text about one more detail of the product.',
					'definitivo-commerce-studio'
				),
				tone: 'dark',
			} ),
		],
	};
}
