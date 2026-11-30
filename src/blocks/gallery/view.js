/**
 * The gallery on the site. Without this script the large photo already slides
 * with a finger and the keyboard, and each thumbnail is a link to its photo.
 * Here the arrows are turned on, a thumbnail changes the photo without moving
 * the page, the photo in view is marked and the next two come beside it.
 */

import { enhanceZoom } from '../../zoom/zoom';

const ROOT = 'wpdefcs-gallery';

function enhance( viewer ) {
	const track = viewer.querySelector( `.${ ROOT }__track` );

	if ( ! track ) {
		return;
	}

	const count = track.children.length;

	// One photo has nothing to change.
	if ( count < 2 ) {
		return;
	}

	// The thumbnails come after the viewer, in the same block.
	const scope = viewer.parentElement ?? viewer;
	const links = [ ...scope.querySelectorAll( '[data-index]' ) ];
	const thumbs = links.filter( ( link ) =>
		link.classList.contains( `${ ROOT }__thumb` )
	);
	const sideItems = [ ...viewer.querySelectorAll( `.${ ROOT }__side-item` ) ];
	const arrows = [ ...viewer.querySelectorAll( `.${ ROOT }__arrow` ) ];
	const isRtl = 'rtl' === window.getComputedStyle( track ).direction;
	const calm = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	let current = 0;

	const getIndex = () =>
		Math.min(
			count - 1,
			Math.max(
				0,
				Math.round(
					Math.abs( track.scrollLeft ) / ( track.clientWidth || 1 )
				)
			)
		);

	const goTo = ( index ) => {
		// Past the last photo is the first, and before the first the last.
		const to = ( ( index % count ) + count ) % count;
		const left = to * track.clientWidth;

		track.scrollTo( {
			left: isRtl ? -left : left,
			behavior: calm.matches ? 'auto' : 'smooth',
		} );
		mark( to );
	};

	function mark( index ) {
		current = index;

		thumbs.forEach( ( thumb ) => {
			const isCurrent = Number( thumb.dataset.index ) === index;

			thumb.classList.toggle( 'is-current', isCurrent );

			if ( isCurrent ) {
				thumb.setAttribute( 'aria-current', 'true' );
				// The thumbnail of the photo in view is kept in sight, in its
				// own row only.
				const row = thumb.closest( `.${ ROOT }__thumbs` );

				if ( row && row.scrollWidth > row.clientWidth ) {
					row.scrollTo( {
						left:
							thumb.offsetLeft -
							( row.clientWidth - thumb.offsetWidth ) / 2,
						behavior: calm.matches ? 'auto' : 'smooth',
					} );
				}
			} else {
				thumb.removeAttribute( 'aria-current' );
			}
		} );

		// Beside the large photo, the ones that come after it.
		sideItems.forEach( ( item, place ) => {
			const distance = ( place - index + count ) % count;
			const isShown = distance >= 1 && distance <= 2;

			item.hidden = ! isShown;
			item.classList.toggle( 'is-shown', isShown );
			item.style.order = isShown ? String( distance ) : '';
		} );
	}

	links.forEach( ( link ) =>
		link.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			goTo( Number( link.dataset.index ) );
		} )
	);

	arrows.forEach( ( arrow ) => {
		arrow.hidden = false;
		arrow.addEventListener( 'click', () =>
			goTo(
				current +
					( arrow.classList.contains( `${ ROOT }__arrow--prev` )
						? -1
						: 1 )
			)
		);
	} );

	let waiting = false;

	track.addEventListener(
		'scroll',
		() => {
			if ( waiting ) {
				return;
			}

			waiting = true;
			window.requestAnimationFrame( () => {
				waiting = false;

				const index = getIndex();

				if ( index !== current ) {
					mark( index );
				}
			} );
		},
		{ passive: true }
	);

	viewer.classList.add( 'is-enhanced' );
	mark( getIndex() );
}

document
	.querySelectorAll( '[data-wpdefcs-gallery]' )
	.forEach( ( viewer ) => enhance( viewer ) );

// The photos that open large when they are clicked, where the block has them.
enhanceZoom();
