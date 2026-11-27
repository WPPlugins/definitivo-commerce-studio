/**
 * Visitor script of the Product Grid: the shopper controls (category tabs,
 * the sort menu and "Load more") and the purchase without reloading.
 *
 * Without JavaScript the tabs and "Load more" are links and the sort menu
 * submits a GET form. This script swaps only the grid's router region
 * instead, keeping the URL shareable and the rest of the page untouched.
 *
 * The "Add to cart" button is the WooCommerce link that adds the product and
 * reloads; here it adds the product in place (purchase.js). The server puts
 * this script on a page only for a grid that has controls or such a button.
 */
import {
	getContext,
	getElement,
	store,
	withSyncEvent,
} from '@wordpress/interactivity';

import { attachPurchase } from './purchase';

attachPurchase( document, window );

/**
 * Whether a click should keep its default behavior, such as opening the
 * link in a new tab.
 *
 * @param {MouseEvent} event Click event.
 * @return {boolean} True for modified or non-primary clicks.
 */
function isModifiedClick( event ) {
	return (
		event.button !== 0 ||
		event.metaKey ||
		event.ctrlKey ||
		event.shiftKey ||
		event.altKey
	);
}

/**
 * Load the grid for a URL, then move focus to an element of the new grid,
 * since the update replaces the control that was used.
 *
 * @param {string}  url                   Destination URL.
 * @param {Object}  options
 * @param {boolean} options.replace       Replace the history entry instead of
 *                                        adding one.
 * @param {string}  options.focusSelector Element to focus, relative to the
 *                                        grid. Defaults to the control used.
 */
function* updateGrid( url, { replace = false, focusSelector } = {} ) {
	const context = getContext();
	const { ref } = getElement();
	const regionId = ref.closest( '[data-wp-router-region]' )?.dataset
		.wpRouterRegion;
	const target =
		focusSelector ?? `[data-wpdefcs-focus="${ ref.dataset.wpdefcsFocus }"]`;

	context.isLoading = true;

	// The router keeps the region's context across updates, so the loading
	// state has to be cleared here, also when the request fails.
	try {
		const { actions } = yield import( '@wordpress/interactivity-router' );
		yield actions.navigate( url, { replace } );
	} finally {
		context.isLoading = false;
	}

	document
		.querySelector( `[data-wp-router-region="${ regionId }"] ${ target }` )
		?.focus();
}

store( 'wpdefcs/product-grid', {
	actions: {
		openTab: withSyncEvent( function* ( event ) {
			if ( isModifiedClick( event ) ) {
				return;
			}

			event.preventDefault();
			yield* updateGrid( getElement().ref.href );
		} ),

		sort: withSyncEvent( function* ( event ) {
			const { name, value, dataset } = event.target;
			const url = new URL( window.location.href );

			if ( value ) {
				url.searchParams.set( name, value );
			} else {
				url.searchParams.delete( name );
			}

			// A new order starts the "Load more" count over.
			url.searchParams.delete( dataset.wpdefcsReset );

			yield* updateGrid( url.toString() );
		} ),

		// Each click adds a batch below the current products, so it replaces
		// the history entry and focuses the first new product.
		loadMore: withSyncEvent( function* ( event ) {
			if ( isModifiedClick( event ) ) {
				return;
			}

			event.preventDefault();

			const { ref } = getElement();
			const loaded = ref
				.closest( '[data-wp-router-region]' )
				.querySelectorAll( '.wpdefcs-product-grid__item' ).length;

			yield* updateGrid( ref.href, {
				replace: true,
				focusSelector: `.wpdefcs-product-grid__item:nth-child(${
					loaded + 1
				}) .wpdefcs-product-grid__title a`,
			} );
		} ),

		preventSubmit: withSyncEvent( ( event ) => {
			event.preventDefault();
		} ),
	},
} );
