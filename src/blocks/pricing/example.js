/**
 * The content a Pricing Table block is born with, in the language of the
 * editor: a heading and two plans, the second one featured, with a sample of
 * every element, for the owner to replace in the sidebar.
 */
import { __ } from '@wordpress/i18n';

import { toPlan } from './content';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: 'tag',
			text: __( 'Plans', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'Choose the plan that fits you.',
				'definitivo-commerce-studio'
			),
			level: 2,
			highlight: __( 'fits you', 'definitivo-commerce-studio' ),
		},
		description: __(
			'Say in one line what changes from one plan to the other.',
			'definitivo-commerce-studio'
		),
		plans: [
			toPlan( {
				name: __( 'Free plan', 'definitivo-commerce-studio' ),
				price: '$0',
				text: __(
					'What this plan is for, in one line.',
					'definitivo-commerce-studio'
				),
				features: [
					__(
						'Something this plan has',
						'definitivo-commerce-studio'
					),
					__( 'Another thing it has', 'definitivo-commerce-studio' ),
					__( 'One more', 'definitivo-commerce-studio' ),
					'- ' +
						__(
							'Something only the other plan has',
							'definitivo-commerce-studio'
						),
				].join( '\n' ),
				button: {
					text: __( 'Start free', 'definitivo-commerce-studio' ),
					url: '#',
				},
			} ),
			toPlan( {
				featured: true,
				badge: __( 'Most chosen', 'definitivo-commerce-studio' ),
				name: __( 'Complete plan', 'definitivo-commerce-studio' ),
				price: '$00',
				period: [
					__( 'one payment', 'definitivo-commerce-studio' ),
					__( '12 months of access', 'definitivo-commerce-studio' ),
				].join( '\n' ),
				text: __(
					'What this plan is for, in one line.',
					'definitivo-commerce-studio'
				),
				features: [
					__(
						'Everything of the free plan',
						'definitivo-commerce-studio'
					),
					__(
						'Something this plan has',
						'definitivo-commerce-studio'
					),
					__( 'Another thing it has', 'definitivo-commerce-studio' ),
					__( 'One more', 'definitivo-commerce-studio' ),
				].join( '\n' ),
				button: {
					text: __( 'Get this plan', 'definitivo-commerce-studio' ),
					url: '#',
					icon: 'arrow-right',
				},
				note: __(
					'A short note, such as the guarantee.',
					'definitivo-commerce-studio'
				),
			} ),
		],
	};
}
