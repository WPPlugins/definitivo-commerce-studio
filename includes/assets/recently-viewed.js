/**
 * Records the product of a product page in the visitor's browser, for the
 * "Recently viewed" source of the Product Scrolling block (decision 0013).
 * Printed inline on product pages, only when a published block uses the source.
 * The page is the same for everyone: the product, the consent category and
 * whether a consent plugin exists are in the attributes of this tag. Nothing
 * leaves the browser. The list is [ { id, t } ], the newest first, up to 24
 * products, each kept for 30 days.
 */
( function () {
	const script = document.currentScript;
	const id = parseInt( script.dataset.product, 10 );
	const category = script.dataset.category;
	const KEY = 'wpdefcs_recently_viewed';

	// With the WP Consent API, only what the visitor allowed in the category.
	// Its script may come after this one: then the event below tells.
	function allowed() {
		return 'function' === typeof window.wp_has_consent
			? !! window.wp_has_consent( category )
			: '1' !== script.dataset.consent;
	}

	function read() {
		try {
			return JSON.parse( window.localStorage.getItem( KEY ) ) || [];
		} catch {
			return [];
		}
	}

	function record() {
		if ( ! ( id > 0 ) || ! allowed() ) {
			return;
		}

		const now = Date.now();
		let list = read();

		list = ( Array.isArray( list ) ? list : [] ).filter( function ( item ) {
			return (
				item && item.id > 0 && item.id !== id && now - item.t < 2592e6
			);
		} );
		list.unshift( { id, t: now } );

		try {
			window.localStorage.setItem(
				KEY,
				JSON.stringify( list.slice( 0, 24 ) )
			);
		} catch {}
	}

	record();
	document.addEventListener(
		'wp_listen_for_consent_change',
		function ( event ) {
			const change = event.detail && event.detail[ category ];

			if ( 'allow' === change ) {
				record();
			} else if ( 'deny' === change ) {
				// Consent taken back: what was kept goes.
				try {
					window.localStorage.removeItem( KEY );
				} catch {}
			}
		}
	);
} )();
