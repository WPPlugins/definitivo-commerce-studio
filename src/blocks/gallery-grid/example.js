/**
 * The content a Grid Gallery block is born with, in the language of the
 * editor: a heading, with a sample of each of its elements, for the owner to
 * replace in the sidebar. The photos are the owner's to choose: a pattern or
 * a new block knows nothing of the media library of the site.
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
			text: __( 'Image gallery', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'See the product in every detail.',
				'definitivo-commerce-studio'
			),
			highlight: __( 'every detail.', 'definitivo-commerce-studio' ),
			level: 2,
		},
		description: __(
			'Explore the photos and get to know the design, the comfort and the finish.',
			'definitivo-commerce-studio'
		),
	};
}
