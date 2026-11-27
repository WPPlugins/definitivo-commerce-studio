/**
 * The content a Page Footer block is born with, in the language of the
 * editor: a sample of each part, for the owner to replace in the sidebar.
 * The form to leave an email is shown once the owner gives the address it
 * sends to.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	const link = ( text, url ) => ( { text, url } );
	const fact = ( icon, title, text ) => ( { icon, title, text } );

	return {
		brand: {
			text: __( 'Your brand', 'definitivo-commerce-studio' ),
			icon: 'sparkles',
			imageId: 0,
			imageAlt: '',
			url: '',
		},
		description: __(
			'Say in two lines what the store sells and what it stands for.',
			'definitivo-commerce-studio'
		),
		newsletter: {
			show: true,
			icon: 'mail',
			title: __( 'Get our news', 'definitivo-commerce-studio' ),
			text: __(
				'Offers and new products in your email.',
				'definitivo-commerce-studio'
			),
			placeholder: __( 'Your email', 'definitivo-commerce-studio' ),
			button: __( 'Subscribe', 'definitivo-commerce-studio' ),
			action: '',
			field: 'email',
			method: 'post',
		},
		columns: [
			{
				title: __( 'Navigation', 'definitivo-commerce-studio' ),
				links: [
					link(
						__( 'Benefits', 'definitivo-commerce-studio' ),
						'#benefits'
					),
					link(
						__( 'Gallery', 'definitivo-commerce-studio' ),
						'#gallery'
					),
					link(
						__( 'Reviews', 'definitivo-commerce-studio' ),
						'#reviews'
					),
					link( __( 'FAQ', 'definitivo-commerce-studio' ), '#faq' ),
					link(
						__( 'Buy now', 'definitivo-commerce-studio' ),
						'#buy'
					),
				],
			},
			{
				title: __( 'Company', 'definitivo-commerce-studio' ),
				links: [
					link( __( 'About us', 'definitivo-commerce-studio' ), '#' ),
					link(
						__( 'Privacy policy', 'definitivo-commerce-studio' ),
						'#'
					),
					link(
						__( 'Terms of use', 'definitivo-commerce-studio' ),
						'#'
					),
					link(
						__(
							'Returns and exchanges',
							'definitivo-commerce-studio'
						),
						'#'
					),
				],
			},
		],
		contact: {
			show: true,
			title: __( 'Contact us', 'definitivo-commerce-studio' ),
			items: [
				{
					icon: 'headphones',
					title: __(
						'Customer support',
						'definitivo-commerce-studio'
					),
					text: 'support@example.com',
					url: 'mailto:support@example.com',
				},
				{
					icon: 'clock',
					title: __( 'Opening hours', 'definitivo-commerce-studio' ),
					text: __(
						'Monday to Friday, 9 am to 6 pm',
						'definitivo-commerce-studio'
					),
					url: '',
				},
			],
		},
		strip: {
			show: true,
			items: [
				fact(
					'truck',
					__( 'Fast delivery', 'definitivo-commerce-studio' ),
					__( 'all over the country', 'definitivo-commerce-studio' )
				),
				fact(
					'shield-check',
					__( 'Secure checkout', 'definitivo-commerce-studio' ),
					__( 'your data protected', 'definitivo-commerce-studio' )
				),
				fact(
					'credit-card',
					__( 'Easy payment', 'definitivo-commerce-studio' ),
					__( 'card and other methods', 'definitivo-commerce-studio' )
				),
				fact(
					'refresh-cw',
					__( 'Easy returns', 'definitivo-commerce-studio' ),
					__( 'say how many days', 'definitivo-commerce-studio' )
				),
			],
		},
		copyright: __(
			'© {year} {site}. All rights reserved.',
			'definitivo-commerce-studio'
		),
		payments: {
			show: true,
			label: __( 'We accept:', 'definitivo-commerce-studio' ),
			methods: [ 'Visa', 'Mastercard', 'PayPal' ],
			imageId: 0,
			imageAlt: '',
		},
		seal: {
			show: true,
			icon: 'lock',
			title: __( 'Secure site', 'definitivo-commerce-studio' ),
			text: __( 'SSL certificate', 'definitivo-commerce-studio' ),
		},
		social: [],
	};
}
