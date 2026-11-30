/**
 * The content a Text Marquee block is born with, in the language of the
 * editor: four phrases that say what to write in their place.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content, filled.
 */
export function getExampleContent() {
	return {
		items: [
			__( 'Free shipping over a value', 'definitivo-commerce-studio' ),
			__( 'What the product is made of', 'definitivo-commerce-studio' ),
			__( 'Ships in one day', 'definitivo-commerce-studio' ),
			__( 'A limited edition', 'definitivo-commerce-studio' ),
		],
	};
}
