/**
 * Filters by product attribute: an attribute of the store and some of its
 * terms. A product needs a term of every attribute chosen, and any of the
 * terms chosen for one attribute.
 *
 * The attributes and their terms come from the store's public API, the one the
 * shop's own blocks use.
 */
import apiFetch from '@wordpress/api-fetch';
import { Button, CheckboxControl, SelectControl } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';

const STORE = '/wc/store/v1/products/attributes';

// Asked once for all the blocks of the editor: attributes change rarely.
let attributesRequest = null;

function loadAttributes() {
	if ( ! attributesRequest ) {
		attributesRequest = apiFetch( { path: STORE } ).catch( () => {
			attributesRequest = null;

			return [];
		} );
	}

	return attributesRequest;
}

function useAttributes() {
	const [ attributes, setAttributes ] = useState( null );

	useEffect( () => {
		let current = true;

		loadAttributes().then( ( list ) => {
			if ( current ) {
				setAttributes( Array.isArray( list ) ? list : [] );
			}
		} );

		return () => {
			current = false;
		};
	}, [] );

	return attributes;
}

function useTerms( attributeId ) {
	const [ terms, setTerms ] = useState( null );

	useEffect( () => {
		let current = true;

		setTerms( null );

		if ( ! attributeId ) {
			return undefined;
		}

		apiFetch( { path: `${ STORE }/${ attributeId }/terms?per_page=100` } )
			.then( ( list ) => {
				if ( current ) {
					setTerms( Array.isArray( list ) ? list : [] );
				}
			} )
			.catch( () => current && setTerms( [] ) );

		return () => {
			current = false;
		};
	}, [ attributeId ] );

	return terms;
}

function AttributeTerms( { attribute, termIds, onChange, onRemove } ) {
	const terms = useTerms( attribute.id );

	return (
		<fieldset className="wpdefcs-attribute-filter">
			<legend>{ decodeEntities( attribute.name ) }</legend>
			{ null === terms && (
				<p>{ __( 'Loading…', 'definitivo-commerce-studio' ) }</p>
			) }
			{ terms?.map( ( term ) => (
				<CheckboxControl
					key={ term.id }
					__nextHasNoMarginBottom
					label={ `${ decodeEntities( term.name ) } (${ term.count })` }
					checked={ termIds.includes( term.id ) }
					onChange={ ( checked ) =>
						onChange(
							checked
								? [ ...termIds, term.id ]
								: termIds.filter( ( id ) => id !== term.id )
						)
					}
				/>
			) ) }
			<Button variant="link" isDestructive onClick={ onRemove }>
				{ __( 'Remove this attribute', 'definitivo-commerce-studio' ) }
			</Button>
		</fieldset>
	);
}

/**
 * @param {Object}                      props
 * @param {Object[]}                    props.value    The filters: { taxonomy, termIds }.
 * @param {(filters: Object[]) => void} props.onChange Called with the new filters.
 */
export default function AttributeFilters( { value, onChange } ) {
	const attributes = useAttributes();

	if ( ! attributes?.length ) {
		return null;
	}

	const chosen = value.filter( ( filter ) =>
		attributes.some(
			( attribute ) => attribute.taxonomy === filter.taxonomy
		)
	);
	const available = attributes.filter(
		( attribute ) =>
			! chosen.some(
				( filter ) => filter.taxonomy === attribute.taxonomy
			)
	);
	const update = ( taxonomy, termIds ) =>
		onChange(
			value.map( ( filter ) =>
				filter.taxonomy === taxonomy ? { taxonomy, termIds } : filter
			)
		);

	return (
		<div className="wpdefcs-panel-field">
			{ chosen.map( ( filter ) => (
				<AttributeTerms
					key={ filter.taxonomy }
					attribute={ attributes.find(
						( attribute ) => attribute.taxonomy === filter.taxonomy
					) }
					termIds={ filter.termIds || [] }
					onChange={ ( termIds ) =>
						update( filter.taxonomy, termIds )
					}
					onRemove={ () =>
						onChange(
							value.filter(
								( item ) => item.taxonomy !== filter.taxonomy
							)
						)
					}
				/>
			) ) }
			{ available.length > 0 && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Filter by attribute',
						'definitivo-commerce-studio'
					) }
					value=""
					options={ [
						{
							value: '',
							label: __(
								'Add an attribute…',
								'definitivo-commerce-studio'
							),
						},
						...available.map( ( attribute ) => ( {
							value: attribute.taxonomy,
							label: decodeEntities( attribute.name ),
						} ) ),
					] }
					onChange={ ( taxonomy ) =>
						taxonomy &&
						onChange( [ ...value, { taxonomy, termIds: [] } ] )
					}
				/>
			) }
		</div>
	);
}
