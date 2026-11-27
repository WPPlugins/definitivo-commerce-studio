/**
 * The content a Product Hotspots block is born with, in the language of the
 * editor: a heading and three points, with a sample of each element for the
 * owner to replace in the sidebar. The photo is the owner's to choose, and
 * the points are then dragged to their places on it.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	const point = ( x, y, icon, title, subtitle, text ) => ( {
		x,
		y,
		icon,
		title,
		subtitle,
		text,
		imageId: 0,
		imageAlt: '',
	} );

	return {
		label: {
			show: true,
			icon: '',
			text: __( 'Design and technology', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __( 'Explore every detail.', 'definitivo-commerce-studio' ),
			highlight: '',
			level: 2,
		},
		description: __(
			'See what makes this product different, point by point.',
			'definitivo-commerce-studio'
		),
		points: [
			point(
				30,
				60,
				'sparkles',
				__( 'The main feature', 'definitivo-commerce-studio' ),
				__(
					'What it does for the buyer.',
					'definitivo-commerce-studio'
				),
				__(
					'Tell in two or three lines how this part of the product works and why it matters in everyday use.',
					'definitivo-commerce-studio'
				)
			),
			point(
				55,
				25,
				'feather',
				__( 'Comfort', 'definitivo-commerce-studio' ),
				__( 'Made for all-day use.', 'definitivo-commerce-studio' ),
				__(
					'Say what makes it comfortable: the fit, the weight, the materials.',
					'definitivo-commerce-studio'
				)
			),
			point(
				70,
				65,
				'shield-check',
				__( 'Built to last', 'definitivo-commerce-studio' ),
				__(
					'Materials that take daily use.',
					'definitivo-commerce-studio'
				),
				__(
					'Say what it is made of and how long the buyer can count on it.',
					'definitivo-commerce-studio'
				)
			),
		],
	};
}
