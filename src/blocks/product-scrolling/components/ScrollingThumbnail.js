/**
 * Miniature drawing of a Product Scrolling layout, used by the layout
 * gallery: the cards in view on desktop, the cut-off card, the shape of the
 * card, where the arrows sit and which indicator the layout uses.
 */
const RATIOS = {
	'1:1': '1 / 1',
	'4:5': '4 / 5',
	'3:4': '3 / 4',
	'4:3': '4 / 3',
	'16:9': '16 / 9',
};

const MAX_DRAWN = 6;

function Arrows( { className } ) {
	return (
		<span className={ `wpdefcs-scrolling-thumb__arrows ${ className }` }>
			<span className="wpdefcs-scrolling-thumb__arrow" />
			<span className="wpdefcs-scrolling-thumb__arrow" />
		</span>
	);
}

function Indicator( { type } ) {
	if ( 'none' === type ) {
		return null;
	}

	return (
		<span
			className={ `wpdefcs-scrolling-thumb__indicator wpdefcs-scrolling-thumb__indicator--${ type }` }
		>
			{ 'dots' === type &&
				[ 0, 1, 2 ].map( ( dot ) => (
					<span
						className="wpdefcs-scrolling-thumb__dot"
						key={ dot }
					/>
				) ) }
		</span>
	);
}

function Card( { design } ) {
	return (
		<span className="wpdefcs-scrolling-thumb__card">
			<span className="wpdefcs-scrolling-thumb__image" />
			<span className="wpdefcs-scrolling-thumb__body">
				<span className="wpdefcs-scrolling-thumb__title" />
				{ design.showPrice && (
					<span className="wpdefcs-scrolling-thumb__price" />
				) }
				{ design.showButton && (
					<span className="wpdefcs-scrolling-thumb__button" />
				) }
			</span>
		</span>
	);
}

/**
 * @param {Object} props
 * @param {Object} props.design Values of the layout's "layout" group.
 */
export default function ScrollingThumbnail( { design } ) {
	const visible = Math.min( design.visibleDesktop, MAX_DRAWN );
	// The featured layout draws its large card besides the row.
	const cards =
		visible +
		( design.peekDesktop ? 1 : 0 ) +
		( 'featured' === design.arrangement ? 1 : 0 );
	const className = [
		'wpdefcs-scrolling-thumb',
		`wpdefcs-scrolling-thumb--card-${ design.cardStyle }`,
		`wpdefcs-scrolling-thumb--layout-${ design.cardLayout }`,
		`wpdefcs-scrolling-thumb--align-${ design.contentAlign }`,
		`wpdefcs-scrolling-thumb--arrows-${ design.arrowsPosition }`,
		design.peekDesktop && 'wpdefcs-scrolling-thumb--peek',
		'centered' === design.arrangement &&
			'wpdefcs-scrolling-thumb--centered',
		'two-rows' === design.arrangement && 'wpdefcs-scrolling-thumb--rows',
		'featured' === design.arrangement &&
			'wpdefcs-scrolling-thumb--featured',
	]
		.filter( Boolean )
		.join( ' ' );
	const arrows = design.arrowsPosition;
	const isTwoRows = 'two-rows' === design.arrangement;

	return (
		<span
			className={ className }
			style={ {
				'--wpdefcs-thumb-visible': visible,
				'--wpdefcs-thumb-peek': design.peekDesktop ? 0.5 : 0,
				'--wpdefcs-thumb-ratio': RATIOS[ design.imageRatio ],
			} }
		>
			{ 'header' === arrows && <Arrows className="is-header" /> }
			<span className="wpdefcs-scrolling-thumb__row">
				{ Array.from( { length: cards } ).map( ( _, index ) =>
					isTwoRows ? (
						// Two cards, one above the other, in each column.
						<span
							className="wpdefcs-scrolling-thumb__column"
							key={ index }
						>
							<Card design={ design } />
							<Card design={ design } />
						</span>
					) : (
						<Card design={ design } key={ index } />
					)
				) }
				{ ( 'sides' === arrows || 'outside' === arrows ) && (
					<Arrows className="is-sides" />
				) }
			</span>
			<span className="wpdefcs-scrolling-thumb__footer">
				{ 'below' === arrows && <Arrows className="is-below" /> }
				<Indicator type={ design.indicatorDesktop } />
			</span>
		</span>
	);
}
