/**
 * Progress through a block's quick start: Products, then Layout.
 */
import { __ } from '@wordpress/i18n';
import { check, Icon } from '@wordpress/icons';

import './quick-start.scss';

const STEPS = [
	__( 'Products', 'definitivo-commerce-studio' ),
	__( 'Layout', 'definitivo-commerce-studio' ),
];

/**
 * Progress through the setup: done, current and upcoming steps.
 *
 * @param {Object}   props
 * @param {number}   props.current Current step, starting at 1.
 * @param {string[]} props.steps   Names of the steps, when the block's are not
 *                                 Products and Layout.
 */
export default function QuickStartSteps( { current, steps = STEPS } ) {
	return (
		<ol className="wpdefcs-quick-start__steps">
			{ steps.map( ( label, index ) => {
				const number = index + 1;
				let state = 'upcoming';

				if ( number < current ) {
					state = 'done';
				} else if ( number === current ) {
					state = 'current';
				}

				return (
					<li
						key={ label }
						className={ `wpdefcs-quick-start__step is-${ state }` }
						aria-current={
							'current' === state ? 'step' : undefined
						}
					>
						<span
							className="wpdefcs-quick-start__step-number"
							aria-hidden="true"
						>
							{ 'done' === state ? (
								<Icon icon={ check } size={ 16 } />
							) : (
								number
							) }
						</span>
						<span className="wpdefcs-quick-start__step-label">
							{ label }
						</span>
					</li>
				);
			} ) }
		</ol>
	);
}
