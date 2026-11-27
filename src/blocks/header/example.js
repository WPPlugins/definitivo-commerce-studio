/**
 * The content a Page Header block is born with, in the language of the
 * editor: a brand, four links and a button, for the owner to replace in the
 * sidebar. The links lead to anchors, which the owner gives to the sections
 * of the page (in the "Advanced" panel of each block).
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content group, filled.
 */
export function getExampleContent() {
	return {
		brand: {
			text: __( 'Your brand', 'definitivo-commerce-studio' ),
			icon: 'sparkles',
			imageId: 0,
			imageAlt: '',
			url: '',
		},
		links: [
			{
				text: __( 'Benefits', 'definitivo-commerce-studio' ),
				url: '#benefits',
			},
			{
				text: __( 'Gallery', 'definitivo-commerce-studio' ),
				url: '#gallery',
			},
			{
				text: __( 'Compare', 'definitivo-commerce-studio' ),
				url: '#compare',
			},
			{
				text: __( 'FAQ', 'definitivo-commerce-studio' ),
				url: '#faq',
			},
		],
		button: {
			show: true,
			text: __( 'Buy now', 'definitivo-commerce-studio' ),
			url: '#buy',
			icon: 'shopping-cart',
			opensInNewTab: false,
		},
	};
}
