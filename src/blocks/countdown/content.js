/**
 * The content of the Countdown block: what it counts to and what it shows.
 */

// What the block counts to (Countdown::MODES on the server).
export const MODES = [ 'date', 'sale', 'recurring', 'visitor' ];

// The units of the count, from the largest, with the attribute that shows
// each one.
export const UNITS = [
	[ 'days', 'showDays' ],
	[ 'hours', 'showHours' ],
	[ 'minutes', 'showMinutes' ],
	[ 'seconds', 'showSeconds' ],
];

// The time counted for each visitor, in minutes: the least and the most
// (Countdown::VISITOR_MINUTES on the server).
export const MIN_VISITOR_MINUTES = 1;
export const MAX_VISITOR_MINUTES = 43200;

/**
 * @param {Object} attributes Block attributes.
 * @return {string[]} The units the block shows, from the largest. A count
 * with no unit would be nothing: the minutes stay.
 */
export function getUnits( attributes ) {
	const shown = UNITS.filter(
		( [ , name ] ) => false !== attributes[ name ]
	).map( ( [ unit ] ) => unit );

	return shown.length ? shown : [ 'minutes' ];
}

/**
 * @param {Object} attributes Block attributes.
 * @return {number[]} The days of the week a count that repeats ends on,
 * Sunday being 0, in order and once each.
 */
export function getDays( attributes ) {
	const days = Array.isArray( attributes.recurDays )
		? attributes.recurDays
		: [ 0, 1, 2, 3, 4, 5, 6 ];

	return [
		...new Set(
			days
				.map( Number )
				.filter(
					( day ) => Number.isInteger( day ) && day >= 0 && day <= 6
				)
		),
	].sort( ( one, other ) => one - other );
}

/**
 * A day of the week, on or off.
 *
 * @param {Object}  attributes Block attributes.
 * @param {number}  day        The day, Sunday being 0.
 * @param {boolean} isOn       Whether the count ends on it.
 * @return {number[]} The days, with that one changed.
 */
export function toggleDay( attributes, day, isOn ) {
	const days = getDays( attributes ).filter( ( other ) => other !== day );

	return isOn ? [ ...days, day ].sort( ( one, other ) => one - other ) : days;
}

/**
 * The time counted for each visitor, as its number and its unit: the largest
 * unit that holds it whole.
 *
 * @param {number} minutes The time, in minutes.
 * @return {{value: number, unit: string}} Unit is minutes, hours or days.
 */
export function toDuration( minutes ) {
	const total = Math.max( MIN_VISITOR_MINUTES, Math.round( minutes ) || 0 );

	if ( 0 === total % 1440 ) {
		return { value: total / 1440, unit: 'days' };
	}

	if ( 0 === total % 60 ) {
		return { value: total / 60, unit: 'hours' };
	}

	return { value: total, unit: 'minutes' };
}

/**
 * @param {number} value A number of a unit.
 * @param {string} unit  minutes, hours or days.
 * @return {number} The same time in minutes, inside what the block takes.
 */
export function fromDuration( value, unit ) {
	const each = { minutes: 1, hours: 60, days: 1440 }[ unit ] ?? 1;
	const minutes = Math.round( ( Number( value ) || 0 ) * each );

	return Math.min(
		MAX_VISITOR_MINUTES,
		Math.max( MIN_VISITOR_MINUTES, minutes )
	);
}

/**
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether the block has what to count: a count to a date
 * needs the date, and one that repeats needs a day of the week. The others
 * are known only by the server.
 */
export function hasCount( attributes ) {
	if ( 'recurring' === attributes.mode ) {
		return getDays( attributes ).length > 0;
	}

	if ( 'visitor' === attributes.mode || 'sale' === attributes.mode ) {
		return true;
	}

	return /^\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}/.test(
		String( attributes.endDate ?? '' )
	);
}
