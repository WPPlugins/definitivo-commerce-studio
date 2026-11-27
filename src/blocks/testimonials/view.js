/**
 * The row of testimonials on the site. Without this script the row already
 * slides with a finger, a trackpad and the keyboard, and stops at each card.
 * Here the arrows and the dots are turned on, when there are more cards than
 * fit, and they move the row a page at a time.
 */

const ROOT = 'wpdefcs-testimonials';

function enhance( carousel ) {
	const track = carousel.querySelector( `.${ ROOT }__track` );
	const controls = carousel.querySelector( `.${ ROOT }__controls` );

	if ( ! track || ! controls ) {
		return;
	}

	const previous = controls.querySelector( `.${ ROOT }__arrow--prev` );
	const next = controls.querySelector( `.${ ROOT }__arrow--next` );
	const dots = controls.querySelector( `.${ ROOT }__dots` );
	const pageLabel = carousel.dataset.pageLabel || '%d';
	const isRtl = 'rtl' === window.getComputedStyle( track ).direction;
	const calm = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	let pages = 0;

	// How far the row is from its start, whatever the direction of the text.
	const getOffset = () => Math.abs( track.scrollLeft );
	const getMost = () => track.scrollWidth - track.clientWidth;
	// A page is what is in view; the last one ends where the row ends.
	const getPages = () =>
		getMost() > 1 ? Math.ceil( getMost() / track.clientWidth ) + 1 : 1;
	const getPage = () =>
		getOffset() >= getMost() - 1
			? pages - 1
			: Math.round( getOffset() / track.clientWidth );

	const goTo = ( page ) => {
		const left = Math.min(
			getMost(),
			Math.max( 0, page ) * track.clientWidth
		);

		track.scrollTo( {
			left: isRtl ? -left : left,
			behavior: calm.matches ? 'auto' : 'smooth',
		} );
	};

	const mark = () => {
		const page = getPage();

		// An arrow at the end of the row is marked as off, and stays where the
		// keyboard finds it: a button that is disabled would lose the focus.
		previous?.setAttribute( 'aria-disabled', String( getOffset() <= 1 ) );
		next?.setAttribute(
			'aria-disabled',
			String( getOffset() >= getMost() - 1 )
		);

		dots?.querySelectorAll( `.${ ROOT }__dot` ).forEach( ( dot, index ) => {
			const isCurrent = index === page;

			dot.classList.toggle( 'is-current', isCurrent );

			if ( isCurrent ) {
				dot.setAttribute( 'aria-current', 'true' );
			} else {
				dot.removeAttribute( 'aria-current' );
			}
		} );
	};

	// The dots are one for each page of this width of the screen.
	const build = () => {
		const count = getPages();

		controls.hidden = count < 2;
		carousel.classList.toggle( 'is-sliding', count > 1 );

		if ( dots && count !== pages ) {
			dots.replaceChildren(
				...Array.from( { length: count }, ( unused, index ) => {
					const dot = document.createElement( 'button' );

					dot.type = 'button';
					dot.className = `${ ROOT }__dot`;
					dot.setAttribute(
						'aria-label',
						pageLabel.replace( '%d', String( index + 1 ) )
					);
					dot.addEventListener( 'click', () => goTo( index ) );

					return dot;
				} )
			);
		}

		pages = count;
		mark();
	};

	previous?.addEventListener( 'click', () => goTo( getPage() - 1 ) );
	next?.addEventListener( 'click', () => goTo( getPage() + 1 ) );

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
				mark();
			} );
		},
		{ passive: true }
	);

	if ( 'ResizeObserver' in window ) {
		new window.ResizeObserver( build ).observe( track );
	} else {
		window.addEventListener( 'resize', build );
	}

	carousel.classList.add( 'is-enhanced' );
	build();
}

document
	.querySelectorAll( '[data-wpdefcs-testimonials]' )
	.forEach( ( carousel ) => enhance( carousel ) );
