/**
 * One product source of a block's quick start, as a card.
 */
import { Button } from '@wordpress/components';
import { Icon } from '@wordpress/icons';

import './quick-start.scss';

/**
 * One product source as a card, with how much it offers in this store.
 *
 * @param {Object}           props
 * @param {Object}           props.source     Source: icon, label and description.
 * @param {number|undefined} props.count      Store count, once loaded.
 * @param {string|undefined} props.countLabel Text for the count, once loaded.
 * @param {string|undefined} props.note       Text that takes the place of the count, for a
 *                                            source with nothing to count.
 * @param {() => void}       props.onClick    Called when the card is chosen.
 */
export default function SourceCard( {
	source,
	count,
	countLabel,
	note,
	onClick,
} ) {
	const isLoaded = 'number' === typeof count;
	const isEmpty = ! note && isLoaded && 0 === count;

	return (
		<Button
			className={ [ 'wpdefcs-quick-start__source', isEmpty && 'is-empty' ]
				.filter( Boolean )
				.join( ' ' ) }
			onClick={ onClick }
		>
			<span className="wpdefcs-quick-start__source-icon">
				<Icon icon={ source.icon } />
			</span>
			<span className="wpdefcs-quick-start__source-body">
				<span className="wpdefcs-quick-start__source-label">
					{ source.label }
				</span>
				<span className="wpdefcs-quick-start__source-description">
					{ source.description }
				</span>
				<span className="wpdefcs-quick-start__source-count">
					{ note ?? ( isLoaded ? countLabel : '…' ) }
				</span>
			</span>
		</Button>
	);
}
