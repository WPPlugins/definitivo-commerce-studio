/**
 * Search and order hand-picked products.
 */
import { Button, ComboboxControl, Spinner } from '@wordpress/components';
import { useDebouncedInput } from '@wordpress/compose';
import { useEntityRecords } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import { __, sprintf } from '@wordpress/i18n';
import { chevronDown, chevronUp, close } from '@wordpress/icons';

import './product-picker.scss';

const FIELDS = 'id,title';

function getFallbackTitle( productId ) {
	return sprintf(
		/* translators: %d: product ID. */
		__( 'Product #%d', 'definitivo-commerce-studio' ),
		productId
	);
}

function getTitle( product ) {
	return (
		decodeEntities( product.title?.rendered || '' ) ||
		getFallbackTitle( product.id )
	);
}

/**
 * @param {Object}                  props
 * @param {number[]}                props.productIds     Selected product IDs, in order.
 * @param {(ids: number[]) => void} props.onChange       Called with the new IDs.
 * @param {string}                  props.label          Optional label of the search field.
 * @param {string}                  props.help           Optional help text of the search field.
 * @param {number[]}                props.unavailableIds Products that cannot be added, such as
 *                                                       those another list already holds.
 * @param {number[]}                props.skippedIds     Chosen products that will not show, with the
 *                                                       reason in "skippedLabel".
 * @param {string}                  props.skippedLabel   Text before the names of the skipped ones.
 * @param {number}                  props.max            Most products the list can hold; 0 is no limit. With
 *                                                       1, choosing a product replaces the one chosen.
 */
export default function ProductPicker( {
	productIds,
	onChange,
	label = __( 'Add products', 'definitivo-commerce-studio' ),
	help = __(
		'Type to search the catalog. Products appear in the order listed below.',
		'definitivo-commerce-studio'
	),
	unavailableIds = [],
	skippedIds = [],
	skippedLabel = '',
	max = 0,
} ) {
	const [ searchInput, setSearchInput, search ] = useDebouncedInput( '' );

	const { records: results, isResolving } = useEntityRecords(
		'postType',
		'product',
		{ search, per_page: 20, context: 'view', _fields: FIELDS }
	);

	const { records: selected } = useEntityRecords(
		'postType',
		'product',
		{
			include: productIds,
			per_page: Math.max( productIds.length, 1 ),
			context: 'view',
			_fields: FIELDS,
		},
		{ enabled: productIds.length > 0 }
	);

	const titles = new Map(
		( selected || [] ).map( ( product ) => [
			product.id,
			getTitle( product ),
		] )
	);

	const options = ( results || [] )
		.filter(
			( product ) =>
				! productIds.includes( product.id ) &&
				! unavailableIds.includes( product.id )
		)
		.map( ( product ) => ( {
			value: String( product.id ),
			label: getTitle( product ),
		} ) );

	const move = ( index, offset ) => {
		const next = [ ...productIds ];
		const [ productId ] = next.splice( index, 1 );
		next.splice( index + offset, 0, productId );
		onChange( next );
	};

	return (
		<div className="wpdefcs-product-picker">
			{ ( 0 === max || productIds.length < max || 1 === max ) && (
				<ComboboxControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ label }
					help={ help }
					value={ null }
					options={ options }
					onFilterValueChange={ setSearchInput }
					onChange={ ( value ) => {
						if ( ! value ) {
							return;
						}

						onChange(
							1 === max
								? [ Number( value ) ]
								: [ ...productIds, Number( value ) ]
						);
						setSearchInput( '' );
					} }
				/>
			) }
			{ isResolving && searchInput && <Spinner /> }

			{ skippedIds.length > 0 && (
				<p className="wpdefcs-panel-help">
					{ skippedLabel }{ ' ' }
					{ skippedIds
						.map(
							( id ) => titles.get( id ) || getFallbackTitle( id )
						)
						.join( ', ' ) }
				</p>
			) }

			{ productIds.length > 0 && (
				<ol className="wpdefcs-product-picker__list">
					{ productIds.map( ( productId, index ) => {
						const title =
							titles.get( productId ) ||
							getFallbackTitle( productId );

						return (
							<li
								className="wpdefcs-product-picker__item"
								key={ productId }
							>
								<span className="wpdefcs-product-picker__name">
									{ title }
								</span>
								{ 1 !== max && (
									<>
										<Button
											size="small"
											icon={ chevronUp }
											label={ sprintf(
												/* translators: %s: product name. */
												__(
													'Move %s up',
													'definitivo-commerce-studio'
												),
												title
											) }
											disabled={ index === 0 }
											accessibleWhenDisabled
											onClick={ () => move( index, -1 ) }
										/>
										<Button
											size="small"
											icon={ chevronDown }
											label={ sprintf(
												/* translators: %s: product name. */
												__(
													'Move %s down',
													'definitivo-commerce-studio'
												),
												title
											) }
											disabled={
												index === productIds.length - 1
											}
											accessibleWhenDisabled
											onClick={ () => move( index, 1 ) }
										/>
									</>
								) }
								<Button
									size="small"
									icon={ close }
									label={ sprintf(
										/* translators: %s: product name. */
										__(
											'Remove %s',
											'definitivo-commerce-studio'
										),
										title
									) }
									onClick={ () =>
										onChange(
											productIds.filter(
												( id ) => id !== productId
											)
										)
									}
								/>
							</li>
						);
					} ) }
				</ol>
			) }
		</div>
	);
}
