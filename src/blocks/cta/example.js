/**
 * The content a Call to Action block is born with, in the language of the
 * editor: a label, a title, a button that leads to the top of the page and
 * two notes, each a sample that says what to write in its place.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: '',
			text: __( 'Last units', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __( 'Make it yours today.', 'definitivo-commerce-studio' ),
			highlight: '',
			level: 2,
		},
		description: __(
			'Say in one line why now is the time to buy.',
			'definitivo-commerce-studio'
		),
		button: {
			text: __( 'Buy now', 'definitivo-commerce-studio' ),
			url: '#buy',
			opensInNewTab: false,
			icon: 'arrow-right',
		},
		notes: [
			__( 'How it can be paid', 'definitivo-commerce-studio' ),
			__( 'Until when it can be returned', 'definitivo-commerce-studio' ),
		],
	};
}
