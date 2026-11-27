/**
 * The content a Comparison Table block is born with, in the language of the
 * editor: a heading, two columns (the first one featured), six features and a
 * button, with a sample of each element for the owner to replace in the
 * sidebar.
 */
import { __ } from '@wordpress/i18n';

const row = ( icon, label, ours, theirs ) => ( {
	icon,
	label,
	cells: [
		{ text: ours, mark: 'yes' },
		{ text: theirs, mark: 'no' },
	],
} );

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: 'zap',
			text: __( 'Compare and see', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'The difference is in the details.',
				'definitivo-commerce-studio'
			),
			highlight: __( 'details.', 'definitivo-commerce-studio' ),
			level: 2,
		},
		description: '',
		featuresTitle: __( 'Features', 'definitivo-commerce-studio' ),
		columns: [
			{
				title: __( 'Your product', 'definitivo-commerce-studio' ),
				icon: 'star',
				badge: __( 'Best choice', 'definitivo-commerce-studio' ),
				badgeIcon: 'award',
			},
			{
				title: __( 'Others', 'definitivo-commerce-studio' ),
				icon: '',
				badge: '',
				badgeIcon: '',
			},
		],
		featuredColumn: 1,
		rows: [
			row(
				'sparkles',
				__( 'Quality', 'definitivo-commerce-studio' ),
				__( 'Premium materials', 'definitivo-commerce-studio' ),
				__( 'Standard', 'definitivo-commerce-studio' )
			),
			row(
				'battery-charging',
				__( 'Battery', 'definitivo-commerce-studio' ),
				__( 'What yours offers', 'definitivo-commerce-studio' ),
				__( 'What others offer', 'definitivo-commerce-studio' )
			),
			row(
				'feather',
				__( 'Comfort', 'definitivo-commerce-studio' ),
				__( 'Made for all-day use', 'definitivo-commerce-studio' ),
				__( 'Basic', 'definitivo-commerce-studio' )
			),
			row(
				'truck',
				__( 'Delivery', 'definitivo-commerce-studio' ),
				__( 'Fast and tracked', 'definitivo-commerce-studio' ),
				__( 'Varies', 'definitivo-commerce-studio' )
			),
			row(
				'message-circle',
				__( 'Support', 'definitivo-commerce-studio' ),
				__(
					'From people who know the product',
					'definitivo-commerce-studio'
				),
				__( 'Limited', 'definitivo-commerce-studio' )
			),
			row(
				'shield-check',
				__( 'Warranty', 'definitivo-commerce-studio' ),
				__( 'How long yours lasts', 'definitivo-commerce-studio' ),
				__( 'Limited', 'definitivo-commerce-studio' )
			),
		],
		button: {
			show: true,
			text: __( 'Choose this product', 'definitivo-commerce-studio' ),
			url: '#',
			icon: 'arrow-right',
			opensInNewTab: false,
		},
	};
}
