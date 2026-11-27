/**
 * Suggestions for the first step of the quick start: three short lists of
 * products, each a card, and a click on a product chooses it.
 */
import { Button } from '@wordpress/components';
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';

import useSuggestions from '../use-suggestions';

const TITLES = {
	featured: __( 'Featured', 'definitivo-commerce-studio' ),
	onSale: __( 'On sale', 'definitivo-commerce-studio' ),
	newest: __( 'Newest', 'definitivo-commerce-studio' ),
};

/**
 * @param {Object}               props
 * @param {(id: number) => void} props.onChoose Called with the product chosen.
 */
export default function ProductSuggestions( { onChoose } ) {
	const { lists } = useSuggestions();

	if ( ! lists ) {
		return (
			<p className="wpdefcs-hero-suggestions__loading">
				{ __( 'Loading suggestions…', 'definitivo-commerce-studio' ) }
			</p>
		);
	}

	const shown = Object.keys( TITLES ).filter(
		( key ) => lists[ key ]?.length
	);

	if ( ! shown.length ) {
		return null;
	}

	return (
		<ul className="wpdefcs-hero-suggestions">
			{ shown.map( ( key ) => (
				<li key={ key } className="wpdefcs-hero-suggestions__list">
					<h3 className="wpdefcs-hero-suggestions__title">
						{ TITLES[ key ] }
					</h3>
					<ul>
						{ lists[ key ].map( ( product ) => (
							<li key={ product.id }>
								<Button
									className="wpdefcs-hero-suggestions__product"
									onClick={ () => onChoose( product.id ) }
								>
									{ product.images?.[ 0 ]?.thumbnail ? (
										<img
											src={
												product.images[ 0 ].thumbnail
											}
											alt=""
											width="40"
											height="40"
										/>
									) : (
										<span
											className="wpdefcs-hero-suggestions__no-image"
											aria-hidden="true"
										/>
									) }
									<span>
										{ decodeEntities( product.name ) }
									</span>
								</Button>
							</li>
						) ) }
					</ul>
				</li>
			) ) }
		</ul>
	);
}
