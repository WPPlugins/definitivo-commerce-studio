/**
 * The content an About block is born with, in the language of the editor: a
 * sample of every element, for the owner to replace in the sidebar. It has no
 * photo, which is the owner's to choose; the editor shows where it goes.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: 'sparkles',
			text: __( 'New', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __( 'Feel every detail', 'definitivo-commerce-studio' ),
			level: 2,
		},
		description: __(
			'Say in two or three lines what this product does for the person who buys it, and why it is worth their attention.',
			'definitivo-commerce-studio'
		),
		features: {
			show: true,
			items: [
				{
					icon: 'circle-check',
					text: __( 'First benefit', 'definitivo-commerce-studio' ),
				},
				{
					icon: 'shield-check',
					text: __( 'Second benefit', 'definitivo-commerce-studio' ),
				},
				{
					icon: 'feather',
					text: __( 'Third benefit', 'definitivo-commerce-studio' ),
				},
			],
		},
		highlight: {
			show: true,
			icon: 'zap',
			strong: __( 'One strong fact', 'definitivo-commerce-studio' ),
			text: __( 'about the product', 'definitivo-commerce-studio' ),
		},
		buttons: [
			{
				text: __( 'Learn more', 'definitivo-commerce-studio' ),
				url: '#',
				opensInNewTab: false,
				icon: 'arrow-right',
			},
			{
				text: __( 'See it in action', 'definitivo-commerce-studio' ),
				url: '#',
				opensInNewTab: false,
				icon: 'play',
			},
		],
	};
}
