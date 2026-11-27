/**
 * What the Comparison Table block has to show, read from its attributes, and
 * the changes to its columns and features that keep the cells in their place.
 */

// The most columns and features of a table (Comparison on the server).
export const MAX_COLUMNS = 4;
export const MAX_ROWS = 20;

// What a cell may be marked with.
export const MARKS = [ 'none', 'yes', 'no' ];

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * Whether the block has anything to draw: a text of its heading, a table (a
 * column and a feature with a name) or a button. The server draws nothing for
 * a block that has none, and the editor then shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { label, heading, description, columns, rows, button } = attributes;

	return (
		has( heading?.text ) ||
		has( description ) ||
		( false !== label?.show && has( label?.text ) ) ||
		( ( columns ?? [] ).some( ( column ) => has( column?.title ) ) &&
			( rows ?? [] ).some( ( row ) => has( row?.label ) ) ) ||
		( false !== button?.show && has( button?.text ) && has( button?.url ) )
	);
}

/**
 * A new column, with no name yet.
 *
 * @return {Object} The column.
 */
export function toColumn() {
	return { title: '', icon: '', badge: '', badgeIcon: '' };
}

/**
 * A cell as the block keeps it: a text and a mark.
 *
 * @param {Object=} cell What is stored.
 * @return {Object} The cell.
 */
export function toCell( cell ) {
	return {
		text: 'string' === typeof cell?.text ? cell.text : '',
		mark: MARKS.includes( cell?.mark ) ? cell.mark : MARKS[ 0 ],
	};
}

/**
 * A new feature, with an empty cell for each column.
 *
 * @param {number} columns How many columns the table has.
 * @return {Object} The feature.
 */
export function toRow( columns ) {
	return {
		icon: '',
		label: '',
		cells: Array.from( { length: columns }, () => toCell() ),
	};
}

/**
 * The cells of a feature, one for each column, in the order of the columns.
 *
 * @param {Object} row     The feature.
 * @param {number} columns How many columns the table has.
 * @return {Object[]} The cells.
 */
export function getCells( row, columns ) {
	return Array.from( { length: columns }, ( _, place ) =>
		toCell( row?.cells?.[ place ] )
	);
}

/**
 * The table without one of its columns: the column is taken out, and so is
 * its cell in every feature. The featured column stays the same column, or is
 * none when it is the one taken out.
 *
 * @param {Object} attributes Block attributes.
 * @param {number} place      Where the column is, from 0.
 * @return {Object} The attributes that change.
 */
export function removeColumn( attributes, place ) {
	const columns = attributes.columns ?? [];
	const featured = attributes.featuredColumn ?? 0;
	let next = featured;

	if ( featured === place + 1 ) {
		next = 0;
	} else if ( featured > place + 1 ) {
		next = featured - 1;
	}

	return {
		columns: columns.filter( ( _, at ) => at !== place ),
		rows: ( attributes.rows ?? [] ).map( ( row ) => ( {
			...row,
			cells: getCells( row, columns.length ).filter(
				( _, at ) => at !== place
			),
		} ) ),
		featuredColumn: next,
	};
}

/**
 * The table with one of its columns in another place: the column moves, and
 * so does its cell in every feature, and the featured column stays the same
 * column.
 *
 * @param {Object} attributes Block attributes.
 * @param {number} from       Where the column is, from 0.
 * @param {number} to         Where it goes.
 * @return {Object} The attributes that change.
 */
export function moveColumn( attributes, from, to ) {
	const columns = attributes.columns ?? [];

	if ( to < 0 || to >= columns.length || from === to ) {
		return {};
	}

	const moved = ( list ) => {
		const next = [ ...list ];

		next.splice( to, 0, next.splice( from, 1 )[ 0 ] );

		return next;
	};
	const featured = attributes.featuredColumn ?? 0;
	const order = moved( columns.map( ( _, at ) => at + 1 ) );

	return {
		columns: moved( columns ),
		rows: ( attributes.rows ?? [] ).map( ( row ) => ( {
			...row,
			cells: moved( getCells( row, columns.length ) ),
		} ) ),
		featuredColumn: featured > 0 ? order.indexOf( featured ) + 1 : 0,
	};
}
