/**
 * The content a Button block is born with, in the language of the editor: a
 * text and an address to replace.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content, filled.
 */
export function getExampleContent() {
	return {
		text: __( 'Buy now', 'definitivo-commerce-studio' ),
		url: '#',
		icon: 'arrow-right',
	};
}
