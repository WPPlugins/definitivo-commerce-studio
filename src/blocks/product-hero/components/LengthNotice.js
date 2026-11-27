import { __, sprintf } from '@wordpress/i18n';

/**
 * How many characters a text has, the way a person counts them: an emoji or a
 * letter with an accent is one.
 *
 * @param {string} text The text.
 * @return {number} The count.
 */
export function countCharacters( text ) {
	return Array.from( 'string' === typeof text ? text : '' ).length;
}

/**
 * A soft notice under a text longer than recommended; nothing before that, no
 * permanent counter and no error color. Meant for the `help` of a field, which
 * the field reads as its description.
 *
 * @param {Object} props
 * @param {string} props.text  The text.
 * @param {number} props.limit The length recommended.
 * @return {Object|null} The notice, or null while the text fits.
 */
export default function LengthNotice( { text, limit } ) {
	const length = countCharacters( text );

	if ( length <= limit ) {
		return null;
	}

	return (
		<span className="wpdefcs-product-hero-length">
			{ sprintf(
				/* translators: 1: characters in the text. 2: characters recommended. */
				__(
					'%1$d of %2$d recommended characters. Long texts take many lines on phones.',
					'definitivo-commerce-studio'
				),
				length,
				limit
			) }
		</span>
	);
}

/**
 * The notice for the `help` of a field: null while the text fits, so the field
 * keeps no empty description.
 *
 * @param {string} text  The text.
 * @param {number} limit The length recommended.
 * @return {Object|null} The notice, or null.
 */
export function getLengthNotice( text, limit ) {
	return countCharacters( text ) > limit ? (
		<LengthNotice text={ text } limit={ limit } />
	) : null;
}
