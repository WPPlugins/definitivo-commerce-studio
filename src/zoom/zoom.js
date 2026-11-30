/**
 * A photo that opens large when it is clicked. On the server the photo is a
 * link to its file (Design\Zoom); here the link opens the photo in a dialog
 * of the browser, over the page, with the other photos of its gallery one
 * arrow away. The dialog closes with Escape, with its button and with a
 * click outside the photo, and the focus goes back to the photo it came from.
 */

const DIALOG = 'wpdefcs-zoom';
const ICONS = {
	close: 'M6 6l12 12M18 6L6 18',
	previous: 'M15 5l-7 7 7 7',
	next: 'M9 5l7 7-7 7',
};

/**
 * @param {string} name  Name of the button, which is its class and its icon.
 * @param {string} label What the button says to who cannot see it.
 * @return {HTMLButtonElement} The button.
 */
function createButton( name, label ) {
	const button = document.createElement( 'button' );

	button.type = 'button';
	button.className = `${ DIALOG }__button ${ DIALOG }__${ name }`;
	button.setAttribute( 'aria-label', label );
	button.innerHTML = `<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="${ ICONS[ name ] }"/></svg>`;

	return button;
}

/**
 * The dialog of the page, made the first time a photo is opened.
 *
 * @return {HTMLDialogElement} The dialog, with what it holds in "parts".
 */
function getDialog() {
	let dialog = document.querySelector( `dialog.${ DIALOG }` );

	if ( dialog ) {
		return dialog;
	}

	dialog = document.createElement( 'dialog' );
	dialog.className = DIALOG;

	const figure = document.createElement( 'figure' );
	const photo = document.createElement( 'img' );
	const caption = document.createElement( 'figcaption' );
	const count = document.createElement( 'p' );
	const close = createButton( 'close', '' );
	const previous = createButton( 'previous', '' );
	const next = createButton( 'next', '' );

	figure.className = `${ DIALOG }__figure`;
	photo.className = `${ DIALOG }__photo`;
	caption.className = `${ DIALOG }__caption`;
	count.className = `${ DIALOG }__count`;
	count.setAttribute( 'aria-live', 'polite' );
	figure.append( photo, caption );
	dialog.append( close, previous, figure, next, count );
	document.body.append( dialog );

	dialog.parts = { photo, caption, count, close, previous, next };

	close.addEventListener( 'click', () => dialog.close() );
	previous.addEventListener( 'click', () => dialog.step?.( -1 ) );
	next.addEventListener( 'click', () => dialog.step?.( 1 ) );

	// A click on the dark around the photo closes it.
	dialog.addEventListener( 'click', ( event ) => {
		if ( event.target === dialog || event.target === figure ) {
			dialog.close();
		}
	} );
	dialog.addEventListener( 'keydown', ( event ) => {
		const isRtl = 'rtl' === window.getComputedStyle( dialog ).direction;

		if ( 'ArrowLeft' === event.key ) {
			dialog.step?.( isRtl ? 1 : -1 );
		} else if ( 'ArrowRight' === event.key ) {
			dialog.step?.( isRtl ? -1 : 1 );
		}
	} );
	dialog.addEventListener( 'close', () => {
		document.documentElement.classList.remove( `${ DIALOG }-is-open` );
		photo.removeAttribute( 'src' );
	} );

	return dialog;
}

/**
 * Open the photos of a gallery in the dialog.
 *
 * @param {HTMLAnchorElement[]} links  The links of the gallery, in order.
 * @param {number}              start  The one to show first.
 * @param {Object}              labels The words of the dialog.
 */
function open( links, start, labels ) {
	const dialog = getDialog();
	const { photo, caption, count, close, previous, next } = dialog.parts;
	let current = start;

	const show = ( index ) => {
		current = ( ( index % links.length ) + links.length ) % links.length;

		const link = links[ current ];
		const { zoomWidth, zoomHeight, zoomAlt, zoomCaption } = link.dataset;

		photo.src = link.href;
		photo.alt = zoomAlt ?? '';
		photo.width = Number( zoomWidth ) || 0;
		photo.height = Number( zoomHeight ) || 0;
		caption.textContent = zoomCaption ?? '';
		caption.hidden = ! zoomCaption;
		count.textContent = `${ current + 1 } / ${ links.length }`;
	};

	dialog.setAttribute( 'aria-label', labels.dialog ?? '' );
	close.setAttribute( 'aria-label', labels.close ?? '' );
	previous.setAttribute( 'aria-label', labels.previous ?? '' );
	next.setAttribute( 'aria-label', labels.next ?? '' );
	previous.hidden = next.hidden = count.hidden = links.length < 2;
	dialog.step = ( by ) => show( current + by );

	show( start );
	document.documentElement.classList.add( `${ DIALOG }-is-open` );
	dialog.showModal();
	close.focus();
}

/**
 * Turn on the photos that open large inside an element: the ones of each
 * gallery go together.
 *
 * @param {Document|Element} scope Where to look for them.
 */
export function enhanceZoom( scope = document ) {
	// A browser without the dialog keeps the links as they are.
	if (
		'function' !== typeof window.HTMLDialogElement?.prototype?.showModal
	) {
		return;
	}

	scope
		.querySelectorAll( '[data-wpdefcs-zoom-labels]' )
		.forEach( ( group ) => {
			if ( group.dataset.wpdefcsZoomReady ) {
				return;
			}

			group.dataset.wpdefcsZoomReady = '1';

			let labels = {};

			try {
				labels = JSON.parse( group.dataset.wpdefcsZoomLabels );
			} catch {
				labels = {};
			}

			group.addEventListener( 'click', ( event ) => {
				// A click anywhere on the card of a photo opens the photo.
				const link =
					event.target.closest?.( 'a[data-wpdefcs-zoom]' ) ??
					event.target
						.closest?.( '.wpdefcs-zoom-card' )
						?.querySelector( 'a[data-wpdefcs-zoom]' );

				// A click that opens a tab or a window is left to the browser.
				if (
					! link ||
					event.defaultPrevented ||
					event.button > 0 ||
					event.metaKey ||
					event.ctrlKey ||
					event.shiftKey ||
					event.altKey
				) {
					return;
				}

				const links = [
					...group.querySelectorAll( 'a[data-wpdefcs-zoom]' ),
				];

				event.preventDefault();
				open( links, Math.max( 0, links.indexOf( link ) ), labels );
			} );
		} );
}
