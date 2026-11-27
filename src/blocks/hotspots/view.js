/**
 * The Product Hotspots on the site. The server draws the first point open,
 * and where there is no script the stylesheet shows every panel. Here a name
 * under the photo, or a point of the photo, opens its point and closes the
 * one that was open.
 *
 * The open point is in the context of the block, one switch for each point
 * ("p0", "p1"…), which the classes and the "aria-expanded" of the markup
 * follow.
 */
import { getContext, getElement, store } from '@wordpress/interactivity';

// The most points a block has (Hotspots::MAX_POINTS on the server).
const MAX_POINTS = 6;

store( 'wpdefcs/hotspots', {
	actions: {
		select() {
			const { ref } = getElement();
			const index = Number( ref?.dataset?.index );

			if ( ! Number.isInteger( index ) || index < 0 ) {
				return;
			}

			const context = getContext();

			for ( let point = 0; point < MAX_POINTS; point++ ) {
				if ( `p${ point }` in context ) {
					context[ `p${ point }` ] = point === index;
				}
			}

			// A point of the photo may open a panel that is out of view, on a
			// narrow screen: its name is brought into view, if it is not.
			if ( ref.classList.contains( 'wpdefcs-hotspots__marker' ) ) {
				ref.closest( '.wpdefcs-hotspots__stage' )
					?.querySelectorAll( '.wpdefcs-hotspots__tab' )
					[ index ]?.scrollIntoView( { block: 'nearest' } );
			}
		},
	},
} );
