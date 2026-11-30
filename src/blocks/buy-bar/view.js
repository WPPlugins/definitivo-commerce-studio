/**
 * The Buy Bar on the site. Without this script the bar is always at the foot
 * of the screen. Here it is taken out of the way while the place its button
 * goes to (the form of the product) is in view: the way to buy is already
 * there.
 */

const ROOT = 'wpdefcs-buy-bar';

function enhance( bar ) {
	const anchor = bar.dataset.wpdefcsBuyBarTarget;
	const target = anchor ? document.getElementById( anchor ) : null;

	if ( ! target || 'function' !== typeof window.IntersectionObserver ) {
		return;
	}

	const observer = new window.IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			bar.classList.toggle( `${ ROOT }--away`, entry.isIntersecting );
			// A bar out of the way is not reached by the keyboard nor read.
			bar.toggleAttribute( 'inert', entry.isIntersecting );
		} );
	} );

	observer.observe( target );
}

document.querySelectorAll( `.${ ROOT }` ).forEach( enhance );
