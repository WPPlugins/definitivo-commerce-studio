/**
 * The content a Tagged Image block is born with, in the language of the
 * editor: three tags that say what to write in their place, and a seal. The
 * photo is the owner's to choose: its place is drawn.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content, filled.
 */
export function getExampleContent() {
	return {
		tags: [
			{
				text: __(
					'A part of the product',
					'definitivo-commerce-studio'
				),
				x: 8,
				y: 14,
				tone: 'light',
			},
			{
				text: __( 'Another detail', 'definitivo-commerce-studio' ),
				x: 94,
				y: 50,
				tone: 'dark',
			},
			{
				text: __( 'One more detail', 'definitivo-commerce-studio' ),
				x: 6,
				y: 84,
				tone: 'light',
			},
		],
		seal: {
			show: true,
			top: __( 'Edition of', 'definitivo-commerce-studio' ),
			value: '00',
			bottom: __( 'pieces', 'definitivo-commerce-studio' ),
			x: 84,
			y: 14,
		},
	};
}
