/**
 * The content a Countdown block is born with, in the language of the
 * editor: a label, a title, a text and a button, each a sample that says
 * what to write in its place, and a count to a date three days from now.
 */
import { __ } from '@wordpress/i18n';

/**
 * A date some days from a moment, as the block keeps it: in the clock of who
 * is editing, at the end of the day.
 *
 * @param {number} days  How many days from the moment.
 * @param {Date}   [now] The moment.
 * @return {string} "2026-11-30T23:59".
 */
export function getDateIn( days, now = new Date() ) {
	const date = new Date( now.getTime() );
	const two = ( number ) => String( number ).padStart( 2, '0' );

	date.setDate( date.getDate() + days );

	return `${ date.getFullYear() }-${ two( date.getMonth() + 1 ) }-${ two(
		date.getDate()
	) }T23:59`;
}

/**
 * @return {Object} Attributes of the content, filled.
 */
export function getExampleContent() {
	return {
		label: {
			show: true,
			icon: 'clock',
			text: __( 'Limited offer', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __( 'The offer ends soon.', 'definitivo-commerce-studio' ),
			highlight: '',
			level: 2,
		},
		description: __(
			'Say in one line what ends when the count reaches zero.',
			'definitivo-commerce-studio'
		),
		button: {
			text: __( 'Buy now', 'definitivo-commerce-studio' ),
			url: '#',
			opensInNewTab: false,
			icon: 'arrow-right',
		},
		mode: 'date',
		endDate: getDateIn( 3 ),
	};
}
