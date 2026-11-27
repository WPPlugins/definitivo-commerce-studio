/**
 * Visitor script of the Product Scrolling block: arrows, indicators,
 * keyboard, dragging and the live region of each row on the page.
 *
 * Without it, the row is a complete list that scrolls natively; the markup
 * and the room for the controls are the same, so nothing moves when it loads.
 */
import { getConfig, getElement, store } from '@wordpress/interactivity';

import { createCarousel } from './view/carousel';
import { attachPurchase } from './view/purchase';

store( 'wpdefcs/product-scrolling', {
	callbacks: {
		init() {
			const { ref } = getElement();
			// The words of the quick buy dialog come with the page, once.
			const texts =
				getConfig( 'wpdefcs/product-scrolling' )?.quickBuy ?? null;
			// Buying is the visitor's alone: the editor's preview does not get it.
			const options = {
				attachPurchase: ( root, win ) =>
					attachPurchase( root, win, { texts } ),
				// A piece of its own, loaded only for a row that has a marquee.
				attachMarquee: async ( root, win ) =>
					( await import( './view/marquee' ) ).attachMarquee(
						root,
						win
					),
			};
			const state = { carousel: createCarousel( ref, options ) };

			// The visitor's own cards, for a block that carries the signed data.
			if ( ref.dataset.wpdefcsRecent ) {
				import( './view/recently-viewed' )
					.then( ( { recentlyViewed } ) =>
						recentlyViewed( ref, createCarousel, options, state )
					)
					.catch( () => {} );
			}

			return () => state.carousel?.destroy();
		},
	},
} );
