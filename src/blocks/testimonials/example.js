/**
 * The content a Testimonials block is born with, in the language of the
 * editor: a heading with the average rating, three testimonials and three
 * facts, with a sample of every element, for the owner to replace in the
 * sidebar. Nobody has stars, which only a real buyer gives, nor a photo, which
 * is the owner's to choose: without one the card shows the first letter of the
 * name.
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
			icon: 'star',
			text: __( 'Reviews', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'Those who try it, recommend it.',
				'definitivo-commerce-studio'
			),
			highlight: __( 'recommend it.', 'definitivo-commerce-studio' ),
			level: 2,
		},
		description: __(
			'Say in one line why so many buyers rate this product well.',
			'definitivo-commerce-studio'
		),
		summary: {
			show: true,
			score: '0.0',
			stars: 0,
			text: __( 'Number of reviews', 'definitivo-commerce-studio' ),
		},
		verifiedText: __( 'Verified purchase', 'definitivo-commerce-studio' ),
		cards: [
			toCard( {
				rating: 0,
				name: __( 'Name of a buyer', 'definitivo-commerce-studio' ),
				text: __(
					'A short quote about what the buyer liked most, in their own words.',
					'definitivo-commerce-studio'
				),
			} ),
			toCard( {
				rating: 0,
				name: __( 'Another buyer', 'definitivo-commerce-studio' ),
				text: __(
					'A second quote, about another quality of the product: comfort, battery, finish.',
					'definitivo-commerce-studio'
				),
			} ),
			toCard( {
				rating: 0,
				name: __( 'A third buyer', 'definitivo-commerce-studio' ),
				text: __(
					'A third quote, about how the product fits into everyday life.',
					'definitivo-commerce-studio'
				),
			} ),
			toCard( {
				rating: 0,
				name: __( 'One more buyer', 'definitivo-commerce-studio' ),
				text: __(
					'With more testimonials than fit in the row, arrows and dots appear to move it.',
					'definitivo-commerce-studio'
				),
			} ),
		],
		strip: {
			show: true,
			items: [
				{
					icon: 'thumbs-up',
					title: __(
						'A fact about your store',
						'definitivo-commerce-studio'
					),
					text: __( 'in a few words', 'definitivo-commerce-studio' ),
				},
				{
					icon: 'truck',
					title: __( 'Fast delivery', 'definitivo-commerce-studio' ),
					text: __(
						'all over the country',
						'definitivo-commerce-studio'
					),
				},
				{
					icon: 'headphones',
					title: __(
						'Dedicated support',
						'definitivo-commerce-studio'
					),
					text: __(
						'from people who know the product',
						'definitivo-commerce-studio'
					),
				},
			],
		},
	};
}
