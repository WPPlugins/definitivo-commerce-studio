/**
 * The content a Carousel Gallery block is born with, in the language of the
 * editor: a heading, with a sample of each of its elements, for the owner to
 * replace in the sidebar. The photos are the owner's to choose: a pattern or a
 * new block knows nothing of the media library of the site.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: '',
			text: __( 'Product gallery', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'See the product in detail.',
				'definitivo-commerce-studio'
			),
			level: 2,
		},
		description: __(
			'Explore the design, the finish and the main features up close.',
			'definitivo-commerce-studio'
		),
	};
}
