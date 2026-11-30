/**
 * The countdowns of the page: the time that is left, by the clock of the
 * visitor.
 *
 * The server says when each count ends and writes the numbers of the moment
 * it drew the page; this script keeps them right from then on, at the turn
 * of the smallest unit shown. The numbers are hidden from a screen reader,
 * which hears the sentence of the block instead, said again once a minute and
 * never announced: it is read when the reader gets there.
 */
import {
	formatSentence,
	formatValue,
	getNextEnd,
	getParts,
	getProgress,
	getVisitorEnd,
	getWait,
} from './view/format';

const ROOT = 'wpdefcs-countdown';

function count( timer ) {
	let config;

	try {
		config = JSON.parse( timer.dataset.wpdefcsCountdown );
	} catch {
		return;
	}

	const block = timer.closest( `.${ ROOT }` );
	const sentence = timer.querySelector( `.${ ROOT }__sentence` );
	const message = timer.querySelector( `.${ ROOT }__message` );
	const bar = timer.querySelector( `.${ ROOT }__bar` );
	const locale = document.documentElement.lang || undefined;
	const units = config.units
		.map( ( name ) => ( {
			name,
			box: timer.querySelector( `[data-unit="${ name }"]` ),
		} ) )
		.filter( ( unit ) => unit.box );
	const reduced = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;
	let spoken = '';

	const getEnd = () => {
		if ( 'recurring' === config.mode ) {
			return getNextEnd( config.ends, Date.now() );
		}

		if ( 'visitor' === config.mode ) {
			return getVisitorEnd(
				window.localStorage,
				config.key,
				config.minutes,
				Date.now(),
				config.restart
			);
		}

		return config.end * 1000;
	};

	let end = getEnd();

	const write = ( left ) => {
		const parts = getParts(
			left,
			units.map( ( unit ) => unit.name )
		);

		units.forEach( ( { name, box }, index ) => {
			const value = box.querySelector( `.${ ROOT }__value` );
			const text = formatValue( parts[ name ], config.zeros );

			if ( value.textContent !== text ) {
				value.textContent = text;

				// The card turns when its number changes.
				if ( ! reduced ) {
					box.classList.remove( 'is-changing' );
					// Reading the width makes the browser start the turn again.
					void box.offsetWidth;
					box.classList.add( 'is-changing' );
				}
			}

			box.style.setProperty(
				'--wpdefcs-countdown-progress',
				getProgress(
					name,
					parts[ name ],
					left,
					config.span,
					0 === index
				).toFixed( 4 )
			);
		} );

		if ( bar ) {
			bar.style.setProperty(
				'--wpdefcs-countdown-progress',
				( config.span > 0
					? Math.min( 1, left / 1000 / config.span )
					: 0
				).toFixed( 4 )
			);
		}

		block.classList.toggle(
			'is-urgent',
			config.urgent > 0 && left > 0 && left <= config.urgent * 60000
		);
	};

	const finish = () => {
		write( 0 );
		block.classList.add( 'is-ended', `is-ended-${ config.onEnd }` );

		if ( 'redirect' === config.onEnd && config.url ) {
			// Never to the page the visitor is already on.
			const target = new URL( config.url, window.location.href );

			if ( target.href !== window.location.href ) {
				window.location.assign( target.href );
			}

			return;
		}

		if ( 'hide' === config.onEnd ) {
			block.hidden = true;
			return;
		}

		if ( 'message' === config.onEnd ) {
			message.hidden = false;
			sentence.textContent = message.textContent;
		}
	};

	const tick = () => {
		let left = end - Date.now();

		// A count that repeats goes on to its next end.
		if ( left < 1 && 'recurring' === config.mode ) {
			end = getEnd();
			left = end - Date.now();
		}

		if ( ! end || left < 1 ) {
			finish();
			return;
		}

		write( left );

		const said = formatSentence( left, config.words, locale );

		if ( said !== spoken ) {
			spoken = said;
			sentence.textContent = said;
		}

		setTimeout(
			tick,
			getWait(
				left,
				units.map( ( unit ) => unit.name )
			)
		);
	};

	block.classList.add( 'is-counting' );
	tick();
}

document
	.querySelectorAll( `.${ ROOT }__timer[data-wpdefcs-countdown]` )
	.forEach( count );
