/**
 * The Page Header on the site. The menu of a narrow bar is a disclosure of
 * the browser, which opens and closes it with no script. Here it is closed
 * when one of its links is followed, when Escape is pressed and on a press
 * outside of it, so it does not stay over the section the visitor went to.
 */

const MENU = '.wpdefcs-header__menu';

/**
 * Listens to a document for what closes the open menus of its bars.
 *
 * @param {Document} doc The document.
 */
export function attach( doc ) {
	const open = () => [ ...doc.querySelectorAll( `${ MENU }[open]` ) ];

	doc.addEventListener( 'click', ( event ) => {
		const target = event.target;

		open().forEach( ( menu ) => {
			const isLink = !! target?.closest?.( 'a[href]' );

			if ( ! menu.contains( target ) || isLink ) {
				menu.open = false;
			}
		} );
	} );

	doc.addEventListener( 'keydown', ( event ) => {
		if ( 'Escape' !== event.key ) {
			return;
		}

		open().forEach( ( menu ) => {
			menu.open = false;

			// The focus goes back to the button that opened the menu.
			if ( menu.contains( doc.activeElement ) ) {
				menu.querySelector( 'summary' )?.focus();
			}
		} );
	} );
}

if ( 'undefined' !== typeof document ) {
	attach( document );
}
