/**
 * The countdowns of the page (decision 0015): the time that is left to the end
 * of the sale, by the visitor's clock, said once a minute and never with seconds.
 *
 * The server prints the end as a timestamp and the sentence of the date, which
 * is what shows without this script. The script puts the time next to the icon,
 * and the sentence with the time left becomes the text for the screen reader
 * (no live region: it is read when the reader gets there). At zero, and when the
 * page comes from a cache already expired, the countdown and the discount pill
 * of its Hero are hidden but keep their room, so nothing moves.
 */
import { formatCompact, formatSentence } from './format-countdown';

const ROOT = '.wpdefcs-product-hero';
const MINUTE = 60000;

function count( element ) {
	const end = Number( element.dataset.saleEnd ) * 1000;
	let words;

	try {
		words = JSON.parse( element.dataset.texts );
	} catch {
		return;
	}

	const time = element.querySelector( `${ ROOT }__countdown-time` );
	const text = element.querySelector( `${ ROOT }__countdown-text` );
	const locale = document.documentElement.lang || undefined;

	const tick = () => {
		const left = end - Date.now();

		if ( left < 1 ) {
			// Hidden, not removed: both keep their room, so that nothing above or
			// beside them moves (the content of some layouts is centered).
			element.classList.add( 'is-ended' );
			element
				.closest( ROOT )
				?.querySelectorAll( '[data-wpdefcs-sale-badge]' )
				.forEach( ( badge ) => {
					badge.classList.add( 'is-ended' );
				} );

			return;
		}

		time.textContent = formatCompact( left, words );
		text.textContent = formatSentence( left, words, locale );
		element.classList.add( 'is-counting' );
		// The next minute, aligned to the clock, so that the number changes once;
		// or the end, if it comes first, so that the zero is not a minute late.
		setTimeout(
			tick,
			Math.min( MINUTE - ( Date.now() % MINUTE ), left ) + 50
		);
	};

	tick();
}

/**
 * Counts every countdown of the page.
 */
export function start() {
	document.querySelectorAll( '[data-sale-end]' ).forEach( count );
}
