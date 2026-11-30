/**
 * The content a Product Highlights block is born with, in the language of
 * the editor: a heading, a figure and three highlights, each a sample that
 * says what to write in its place.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content, filled.
 */
export function getExampleContent() {
	const item = ( title, text ) => ( { title, text } );

	return {
		label: {
			show: true,
			icon: '',
			text: __( 'Why it is different', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __( 'Made to last for years.', 'definitivo-commerce-studio' ),
			highlight: '',
			level: 2,
		},
		description: __(
			'Say in one or two lines what all the highlights have in common: what the product is made for.',
			'definitivo-commerce-studio'
		),
		figure: {
			show: true,
			value: '100%',
			text: __(
				'A number of the product that stands out, and what it means.',
				'definitivo-commerce-studio'
			),
		},
		items: [
			item(
				__( 'The first highlight', 'definitivo-commerce-studio' ),
				__(
					'What it is and why it matters to who buys.',
					'definitivo-commerce-studio'
				)
			),
			item(
				__( 'The second highlight', 'definitivo-commerce-studio' ),
				__(
					'A detail of how the product is made.',
					'definitivo-commerce-studio'
				)
			),
			item(
				__( 'The third highlight', 'definitivo-commerce-studio' ),
				__(
					'What it does in the day of who uses it.',
					'definitivo-commerce-studio'
				)
			),
		],
	};
}
