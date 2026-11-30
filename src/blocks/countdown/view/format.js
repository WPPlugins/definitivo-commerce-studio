/**
 * The time of a countdown: what is left, how it is written and when it ends.
 * Plain functions, with no page around them.
 */

// The seconds each unit has, from the largest.
export const UNITS = {
	days: 86400,
	hours: 3600,
	minutes: 60,
	seconds: 1,
};

// How many of each unit make a whole turn of its ring.
const TURN = { hours: 24, minutes: 60, seconds: 60 };

/**
 * The parts of a time, for the units that are shown: the first one of them
 * holds everything above it (with no days, 49 hours).
 *
 * @param {number}   ms    What is left, in milliseconds.
 * @param {string[]} units The units shown, from the largest.
 * @return {Object} Value by unit.
 */
export function getParts( ms, units ) {
	let left = Math.floor( Math.max( 0, ms ) / 1000 );
	const parts = {};

	units.forEach( ( unit ) => {
		parts[ unit ] = Math.floor( left / UNITS[ unit ] );
		left -= parts[ unit ] * UNITS[ unit ];
	} );

	return parts;
}

/**
 * @param {number}  value The value of a unit.
 * @param {boolean} zeros Whether a value under ten takes a zero before it.
 * @return {string} The value as the block writes it.
 */
export function formatValue( value, zeros ) {
	return zeros ? String( value ).padStart( 2, '0' ) : String( value );
}

/**
 * How full the ring of a unit is, from 0 to 1: the part of its turn that is
 * left. The first unit shown is measured against the whole count.
 *
 * @param {string}  unit    The unit.
 * @param {number}  value   Its value.
 * @param {number}  ms      What is left, in milliseconds.
 * @param {number}  span    How long the whole count is, in seconds.
 * @param {boolean} isFirst Whether it is the first unit shown.
 * @return {number} From 0 to 1.
 */
export function getProgress( unit, value, ms, span, isFirst ) {
	if ( isFirst ) {
		return span > 0 ? Math.min( 1, Math.max( 0, ms / 1000 / span ) ) : 0;
	}

	return TURN[ unit ] ? Math.min( 1, value / TURN[ unit ] ) : 0;
}

/**
 * The end a count that repeats is counting to: the first one that has not
 * come yet.
 *
 * @param {number[]} ends The next ends, as timestamps in seconds.
 * @param {number}   now  This moment, in milliseconds.
 * @return {number} The end, in milliseconds; 0 when every one has passed.
 */
export function getNextEnd( ends, now ) {
	const next = ( ends ?? [] ).find( ( end ) => end * 1000 > now );

	return next ? next * 1000 : 0;
}

/**
 * The end of the count of a visitor: the one the browser keeps from the
 * first visit, or a new one. A count that ended starts again only when the
 * block says so.
 *
 * @param {Object}  storage Where the end is kept (localStorage).
 * @param {string}  key     The name it is kept under.
 * @param {number}  minutes How long the count is.
 * @param {number}  now     This moment, in milliseconds.
 * @param {boolean} restart Whether a count that ended starts again.
 * @return {number} The end, in milliseconds.
 */
export function getVisitorEnd( storage, key, minutes, now, restart ) {
	const fresh = now + minutes * 60000;
	let kept = 0;

	try {
		kept = Number( storage.getItem( key ) ) || 0;
	} catch {
		// A browser that keeps nothing counts from every visit.
		return fresh;
	}

	// A time the browser kept that is longer than the count is not of this
	// count: the block changed, or the clock of the visitor did.
	if ( kept > 0 && kept <= fresh && ( kept > now || ! restart ) ) {
		return kept;
	}

	try {
		storage.setItem( key, String( fresh ) );
	} catch {
		// Nothing to do: the count runs for this visit.
	}

	return fresh;
}

/**
 * When the numbers change next: at the turn of the smallest unit shown, or
 * at the end, whichever comes first.
 *
 * @param {number}   ms    What is left, in milliseconds.
 * @param {string[]} units The units shown, from the largest.
 * @return {number} Milliseconds to wait.
 */
export function getWait( ms, units ) {
	const step = UNITS[ units[ units.length - 1 ] ] * 1000;
	const toTurn = ms % step || step;

	return Math.max( 20, Math.min( toTurn, ms ) );
}

/**
 * The time that is left as a sentence, for who listens to the page: in the
 * language of the page, from the first unit that is not zero down to the
 * minute, never with seconds.
 *
 * @param {number} ms       What is left, in milliseconds.
 * @param {Object} words    The words of the server: "sentence", with {time}, and "less".
 * @param {string} [locale] Language of the page.
 * @return {string} The sentence.
 */
export function formatSentence( ms, words, locale ) {
	const parts = getParts( ms, [ 'days', 'hours', 'minutes' ] );
	const all = [
		[ 'day', parts.days ],
		[ 'hour', parts.hours ],
		[ 'minute', parts.minutes ],
	];
	const first = all.findIndex( ( [ , value ] ) => value > 0 );
	let time = words.less;

	if ( -1 !== first ) {
		time = new Intl.ListFormat( locale, {
			style: 'long',
			type: 'conjunction',
		} ).format(
			all.slice( first ).map( ( [ unit, value ] ) =>
				new Intl.NumberFormat( locale, {
					style: 'unit',
					unit,
					unitDisplay: 'long',
				} ).format( value )
			)
		);
	}

	return words.sentence.replace( '{time}', time );
}
