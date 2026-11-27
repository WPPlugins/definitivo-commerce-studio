/**
 * Automatic rotation of the Product Scrolling row: a timer that runs only
 * while nothing asks it to stop. The reasons that stop it, and the page's part
 * in them, are in motion.js.
 */
import { createMotion } from './motion';

// What the rotation shares with the marquee lives in motion.js.
export { attachProtections } from './motion';

// How long each step of the rotation takes, in milliseconds.
export const DURATIONS = { slow: 900, normal: 500, fast: 250 };

/**
 * @param {string} speed "slow", "normal" or "fast".
 * @return {number} Milliseconds.
 */
export function getDuration( speed ) {
	return DURATIONS[ speed ] ?? DURATIONS.normal;
}

/**
 * Easing for a step: slow at both ends, fast in the middle.
 *
 * @param {number} time Progress from 0 to 1.
 * @return {number} Eased progress from 0 to 1.
 */
export function easeInOut( time ) {
	const t = Math.min( 1, Math.max( 0, time ) );

	return t < 0.5 ? 2 * t * t : 1 - Math.pow( -2 * t + 2, 2 ) / 2;
}

/**
 * The rotation timer. It has no idea of the page: timers and the step it
 * takes are handed in, so it can be tested with fake ones.
 *
 * @param {Object}     options
 * @param {number}     options.interval Milliseconds between steps.
 * @param {() => void} options.tick     Takes one step.
 * @param {Object}     options.timers   setTimeout and clearTimeout.
 * @param {string[]}   options.reasons  Reasons that hold it from the start.
 * @return {Object} Controller.
 */
export function createRotation( {
	interval,
	tick,
	timers,
	reasons: initial = [],
} ) {
	const control = createMotion( initial );
	let timer = 0;

	const stop = () => {
		timers.clearTimeout( timer );
		timer = 0;
	};

	const schedule = () => {
		stop();

		if ( control.isRunning() ) {
			timer = timers.setTimeout( () => {
				timer = 0;
				tick();
				schedule();
			}, interval );
		}
	};

	// The timer is told first, then whoever listens.
	control.onChange( schedule );

	const destroyMotion = control.destroy;

	control.destroy = () => {
		stop();
		destroyMotion();
	};

	schedule();

	return control;
}
