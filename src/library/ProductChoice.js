/**
 * The product a page or a template of the library is about: a search and,
 * under it, the products of the store, each with its photo. The list is
 * always open, so the products are seen before anything is typed, and the one
 * that was chosen stays marked in it.
 */
import apiFetch from '@wordpress/api-fetch';
import { SearchControl, Spinner } from '@wordpress/components';
import { useDebounce, useInstanceId } from '@wordpress/compose';
import { useEffect, useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __, _n, sprintf } from '@wordpress/i18n';

const PER_PAGE = 20;

/**
 * What the list shows of a product of the store.
 *
 * @param {Object} product The product, as the REST API of WordPress gives it.
 * @return {{id: number, title: string, image: string}} Its ID, name and photo.
 */
export function readProduct( product ) {
	const media = product?._embedded?.[ 'wp:featuredmedia' ]?.[ 0 ];
	const sizes = media?.media_details?.sizes ?? {};

	return {
		id: Number( product?.id ) || 0,
		title:
			decodeEntities( product?.title?.rendered || '' ) ||
			sprintf(
				/* translators: %d: product ID. */
				__( 'Product #%d', 'definitivo-commerce-studio' ),
				Number( product?.id ) || 0
			),
		image:
			sizes.thumbnail?.source_url ||
			sizes.woocommerce_thumbnail?.source_url ||
			sizes.medium?.source_url ||
			media?.source_url ||
			'',
	};
}

/**
 * @param {Object}                      props
 * @param {number}                      props.productId The product chosen, or 0.
 * @param {(productId: number) => void} props.onChange  Called with the product
 *                                                      chosen, or 0 when it is
 *                                                      let go.
 * @return {Object} The field.
 */
export default function ProductChoice( { productId, onChange } ) {
	const id = useInstanceId( ProductChoice, 'wpdefcs-product-choice' );
	const [ input, setInput ] = useState( '' );
	const [ search, setSearch ] = useState( '' );
	// The products found: null while they are looked for.
	const [ found, setFound ] = useState( null );
	const [ hasFailed, setHasFailed ] = useState( false );
	// The product chosen, kept to be shown when the search leaves it out.
	const [ chosen, setChosen ] = useState( null );
	const setSearchLater = useDebounce( setSearch, 300 );

	useEffect( () => {
		let isCurrent = true;

		setFound( null );
		setHasFailed( false );

		apiFetch( {
			path:
				'/wp/v2/product?' +
				new URLSearchParams( {
					search,
					per_page: PER_PAGE,
					_embed: 'wp:featuredmedia',
					_fields: 'id,title,_links,_embedded',
				} ).toString(),
		} )
			.then( ( answer ) => {
				if ( ! isCurrent ) {
					return;
				}

				const products = ( Array.isArray( answer ) ? answer : [] ).map(
					readProduct
				);

				setFound( products );
			} )
			.catch( () => {
				if ( isCurrent ) {
					setFound( [] );
					setHasFailed( true );
				}
			} );

		return () => {
			isCurrent = false;
		};
	}, [ search ] );

	const isKept = chosen && chosen.id === productId;
	// The product chosen comes first when the search does not bring it.
	const products = [
		...( isKept &&
		! ( found || [] ).some( ( { id: one } ) => one === productId )
			? [ chosen ]
			: [] ),
		...( found || [] ),
	];

	let message = '';

	if ( hasFailed ) {
		message = __(
			'The products could not be read. Try again in a moment.',
			'definitivo-commerce-studio'
		);
	} else if ( found && 0 === found.length ) {
		message = search
			? sprintf(
					/* translators: %s: what was searched. */
					__(
						'No product found for “%s”.',
						'definitivo-commerce-studio'
					),
					search
				)
			: __(
					'Your store has no products yet.',
					'definitivo-commerce-studio'
				);
	}

	return (
		<div className="wpdefcs-product-choice">
			<SearchControl
				__nextHasNoMarginBottom
				className="wpdefcs-product-choice__search"
				label={ __( 'Search products', 'definitivo-commerce-studio' ) }
				placeholder={ __(
					'Search products by name',
					'definitivo-commerce-studio'
				) }
				value={ input }
				onChange={ ( value ) => {
					setInput( value );
					setSearchLater( value.trim() );
				} }
			/>
			<div
				className="wpdefcs-product-choice__list"
				role="radiogroup"
				aria-label={ __(
					'Choose a product',
					'definitivo-commerce-studio'
				) }
				aria-busy={ null === found }
			>
				{ products.map( ( product ) => {
					const isChosen = product.id === productId;

					return (
						<label
							key={ product.id }
							htmlFor={ `${ id }-${ product.id }` }
							className={
								'wpdefcs-product-choice__item' +
								( isChosen ? ' is-chosen' : '' )
							}
						>
							<input
								className="wpdefcs-product-choice__radio"
								type="radio"
								id={ `${ id }-${ product.id }` }
								name={ id }
								checked={ isChosen }
								onChange={ () => {
									setChosen( product );
									onChange( product.id, product );
								} }
							/>
							<span
								className="wpdefcs-product-choice__photo"
								aria-hidden="true"
							>
								{ product.image && (
									<img
										src={ product.image }
										alt=""
										loading="lazy"
									/>
								) }
							</span>
							<span className="wpdefcs-product-choice__name">
								{ product.title }
							</span>
							<span
								className="wpdefcs-product-choice__mark"
								aria-hidden="true"
							/>
						</label>
					);
				} ) }
				{ null === found && (
					<p className="wpdefcs-product-choice__note">
						<Spinner />
						{ __(
							'Looking for products…',
							'definitivo-commerce-studio'
						) }
					</p>
				) }
				{ message && (
					<p className="wpdefcs-product-choice__note">{ message }</p>
				) }
			</div>
			<p className="screen-reader-text" role="status">
				{ found && found.length > 0
					? sprintf(
							/* translators: %d: number of products. */
							_n(
								'%d product found.',
								'%d products found.',
								found.length,
								'definitivo-commerce-studio'
							),
							found.length
						)
					: message }
			</p>
		</div>
	);
}
