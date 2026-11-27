/**
 * Miniature drawing of a Product Grid design, used by the layout gallery.
 */
import { parseLength } from '../../../editor/sizes';

const RATIOS = {
	'1:1': '1 / 1',
	'4:5': '4 / 5',
	'3:4': '3 / 4',
	'4:3': '4 / 3',
	'16:9': '16 / 9',
};

// Theme spacing steps ("20"… "80") grow with the number; 40 is about 1rem.
const SPACING_STEP = /^var:preset\|spacing\|(\d+)$/;

/**
 * Size of a stored value in rem, roughly, to scale the drawing.
 *
 * @param {string} value Stored size.
 * @return {number|null} Size in rem, or null when unknown.
 */
function toRem( value ) {
	const length = parseLength( value );

	if ( ! length ) {
		return null;
	}

	return 'px' === length.unit ? length.quantity / 16 : length.quantity;
}

/**
 * Space between the drawn cards: tighter or looser than the default.
 *
 * @param {string} gap Stored space between columns.
 * @return {string} CSS length.
 */
function getThumbGap( gap ) {
	const step = gap?.match( SPACING_STEP );
	const rem = step ? Number( step[ 1 ] ) / 40 : toRem( gap );

	if ( null === rem ) {
		return '5px';
	}

	if ( rem <= 0.75 ) {
		return '3px';
	}

	return rem >= 1.5 ? '9px' : '5px';
}

export default function LayoutThumbnail( { design } ) {
	const columns = Math.min( design.columnsDesktop, 6 );
	const className = [
		'wpdefcs-layout-thumb',
		`wpdefcs-layout-thumb--card-${ design.cardStyle }`,
		`wpdefcs-layout-thumb--layout-${ design.cardLayout }`,
		`wpdefcs-layout-thumb--align-${ design.contentAlign }`,
		toRem( design.titleSize ) >= 1.2 && 'wpdefcs-layout-thumb--title-large',
		design.featuredFirst && 'wpdefcs-layout-thumb--featured-first',
	]
		.filter( Boolean )
		.join( ' ' );

	return (
		<span
			className={ className }
			style={ {
				'--wpdefcs-thumb-columns': columns,
				'--wpdefcs-thumb-ratio': RATIOS[ design.imageRatio ],
				'--wpdefcs-thumb-gap': getThumbGap( design.gap ),
			} }
		>
			{ Array.from( { length: columns * 2 } ).map( ( _, index ) => (
				<span className="wpdefcs-layout-thumb__card" key={ index }>
					<span className="wpdefcs-layout-thumb__image" />
					<span className="wpdefcs-layout-thumb__body">
						<span className="wpdefcs-layout-thumb__title" />
						{ design.showRating && (
							<span className="wpdefcs-layout-thumb__rating" />
						) }
						{ design.showPrice && (
							<span className="wpdefcs-layout-thumb__price" />
						) }
						{ design.showButton && (
							<span className="wpdefcs-layout-thumb__button" />
						) }
					</span>
				</span>
			) ) }
		</span>
	);
}
