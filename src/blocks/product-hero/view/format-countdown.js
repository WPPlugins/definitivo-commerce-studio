/**
 * The time that is left of a sale, as the countdown says it (decision 0015).
 *
 * The compact form is the visible one ("2 d 5 h 10 min"); its words come from
 * the server, in the language of the store, because no browser abbreviates the
 * days the same way in every language. The long form is the one the screen
 * reader hears, and the browser says it in the language of the page
 * (Intl.NumberFormat and Intl.ListFormat), with no plural of ours.
 * Seconds are never shown: the clock ticks once a minute.
 */

/**
 * @param {number} ms What is left, in milliseconds.
 * @return {{d: number, h: number, m: number}} Whole days, hours and minutes.
 */
export function getParts( ms ) {
	const minutes = Math.floor( Math.max( 0, ms ) / 60000 );

	return {
		d: Math.floor( minutes / 1440 ),
		h: Math.floor( ( minutes % 1440 ) / 60 ),
		m: minutes % 60,
	};
}

/**
 * The units to say: from the first one that is not zero down to the minute
 * (a zero inside stays: "2 d 0 h 10 min"), or none when less than a minute is
 * left.
 *
 * @param {number} ms What is left, in milliseconds.
 * @return {Array<[string, number]>} Pairs of unit (d, h or m) and value.
 */
function getUnits( ms ) {
	const parts = getParts( ms );
	const all = [
		[ 'd', parts.d ],
		[ 'h', parts.h ],
		[ 'm', parts.m ],
	];
	const first = all.findIndex( ( [ , value ] ) => value > 0 );

	return -1 === first ? [] : all.slice( first );
}

/**
 * @param {number} ms    What is left, in milliseconds.
 * @param {Object} words The server's words: d, h and m with {n}, and less.
 * @return {string} The compact time, such as "2 d 5 h 10 min".
 */
export function formatCompact( ms, words ) {
	const units = getUnits( ms );

	return units.length
		? units
				.map( ( [ unit, value ] ) =>
					words[ unit ].replace( '{n}', String( value ) )
				)
				.join( ' ' )
		: words.less;
}

/**
 * @param {number} ms       What is left, in milliseconds.
 * @param {Object} words    The server's words: less and the sentence, which has {time}.
 * @param {string} [locale] Language of the page.
 * @return {string} The sentence for the screen reader.
 */
export function formatSentence( ms, words, locale ) {
	const units = getUnits( ms );
	const unitName = { d: 'day', h: 'hour', m: 'minute' };
	let time = words.less;

	if ( units.length ) {
		const parts = units.map( ( [ unit, value ] ) =>
			new Intl.NumberFormat( locale, {
				style: 'unit',
				unit: unitName[ unit ],
				unitDisplay: 'long',
			} ).format( value )
		);

		time = new Intl.ListFormat( locale, {
			style: 'long',
			type: 'conjunction',
		} ).format( parts );
	}

	return words.sentence.replace( '{time}', time );
}
