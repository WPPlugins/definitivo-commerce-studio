/**
 * The second image of a card, for a visitor with a mouse.
 *
 * The server puts it in a template, which the browser does not load. It is put
 * in the card the first time the pointer or the keyboard reaches that card, so
 * the page asks for no second image when it loads. On a screen that has no
 * hover, and for a visitor without the script, nothing happens and the main
 * image stays. The stylesheet shows it while the card has the pointer or the
 * focus.
 */

const ROOT = 'wpdefcs-product-scrolling';

// The same query the stylesheet uses to show it.
const HOVER = '(hover: hover) and (pointer: fine)';

/**
 * @param {Element} root   The block's element.
 * @param {Window}  win    The window of the page.
 * @param {Object}  signal Abort signal that ends the listeners.
 */
export function attachSecondImage( root, win, signal ) {
	if ( ! root.querySelector( 'template[data-wpdefcs-second]' ) ) {
		return;
	}

	const load = ( target ) => {
		const item = target.closest?.(
			`.${ ROOT }__item, .${ ROOT }__featured`
		);
		const template = item?.querySelector( 'template[data-wpdefcs-second]' );
		const link = item?.querySelector( `.${ ROOT }__image-link` );

		if ( ! template || ! link || ! win.matchMedia?.( HOVER ).matches ) {
			return;
		}

		link.append( template.content.cloneNode( true ) );
		template.remove();
	};

	root.addEventListener(
		'pointerover',
		( event ) => {
			if ( 'mouse' === event.pointerType ) {
				load( event.target );
			}
		},
		{ signal }
	);
	root.addEventListener( 'focusin', ( event ) => load( event.target ), {
		signal,
	} );
}
