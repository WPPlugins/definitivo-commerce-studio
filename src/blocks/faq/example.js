/**
 * The content a FAQ block is born with, in the language of the editor: a
 * heading, six questions with their answers (the first ones open) and three
 * facts, with a sample of each element for the owner to replace in the
 * sidebar. The photo is the owner's to choose.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: 'message-circle',
			text: __( 'Frequent questions', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'Your questions. Our answers.',
				'definitivo-commerce-studio'
			),
			highlight: __( 'answers.', 'definitivo-commerce-studio' ),
			level: 2,
		},
		description: __(
			'Clear up your doubts about the product and buy with confidence.',
			'definitivo-commerce-studio'
		),
		items: [
			{
				question: __(
					'What makes this product different?',
					'definitivo-commerce-studio'
				),
				answer: __(
					'Say in two or three lines what the product does better than the others, in words the buyer would use.',
					'definitivo-commerce-studio'
				),
				open: true,
			},
			{
				question: __(
					'How long does delivery take?',
					'definitivo-commerce-studio'
				),
				answer: __(
					'Say how long it takes, where you deliver and how the buyer follows the order.',
					'definitivo-commerce-studio'
				),
				open: false,
			},
			{
				question: __(
					'Which payment methods do you accept?',
					'definitivo-commerce-studio'
				),
				answer: __(
					'List the ways to pay and say whether the buyer can pay in installments.',
					'definitivo-commerce-studio'
				),
				open: false,
			},
			{
				question: __(
					'Does it come with a warranty?',
					'definitivo-commerce-studio'
				),
				answer: __(
					'Say how long the warranty lasts, what it covers and how to use it.',
					'definitivo-commerce-studio'
				),
				open: true,
			},
			{
				question: __(
					'How do returns work?',
					'definitivo-commerce-studio'
				),
				answer: __(
					'Say how many days the buyer has to return the product and who pays for the shipping.',
					'definitivo-commerce-studio'
				),
				open: false,
			},
			{
				question: __(
					'How do I get help after buying?',
					'definitivo-commerce-studio'
				),
				answer: __(
					'Say where the buyer finds you (chat, email, phone) and when you answer.',
					'definitivo-commerce-studio'
				),
				open: false,
			},
		],
		strip: {
			show: true,
			items: [
				{
					icon: 'shield-check',
					title: __(
						'Secure checkout',
						'definitivo-commerce-studio'
					),
					text: __(
						'your data protected from start to finish',
						'definitivo-commerce-studio'
					),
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
