/**
 * Checklist of product categories or tags, with each term's product count.
 *
 * Every term is listed up front so editors can see what exists and which
 * terms have products, instead of guessing names in a token field.
 */
import {
	CheckboxControl,
	SearchControl,
	Spinner,
	VisuallyHidden,
} from '@wordpress/components';
import { useDebouncedInput } from '@wordpress/compose';
import { useEntityRecords } from '@wordpress/core-data';
import { useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __, _n, sprintf } from '@wordpress/i18n';

import './term-checklist.scss';

// Show a search field once the list no longer fits at a glance.
const SEARCH_THRESHOLD = 8;

// Terms asked of the store at once. A full page means there may be more.
const PER_PAGE = 100;

/**
 * @param {Object}                                  props
 * @param {string}                                  props.taxonomy       Taxonomy name.
 * @param {string}                                  props.label          Group label.
 * @param {string}                                  props.help           Optional help text.
 * @param {number[]}                                props.termIds        Selected term IDs, in order.
 * @param {boolean}                                 props.isAllSelected  Show every term as checked,
 *                                                                       ignoring termIds.
 * @param {(ids: number[], isAll: boolean) => void} props.onChange       Called with the new IDs and
 *                                                                       whether every term is checked.
 * @param {boolean}                                 props.searchOnServer Search in the store instead of in the
 *                                                                       first 100 terms, and show the chosen
 *                                                                       terms that are not among them. For
 *                                                                       stores with more terms than that;
 *                                                                       off by default, which keeps the
 *                                                                       list and its search as they were.
 */
export default function TermChecklist( {
	taxonomy,
	label,
	help,
	termIds,
	isAllSelected = false,
	onChange,
	searchOnServer = false,
} ) {
	const [ search, setSearch ] = useState( '' );
	const [ typed, setTyped, serverSearch ] = useDebouncedInput( '' );

	const { records, isResolving } = useEntityRecords( 'taxonomy', taxonomy, {
		per_page: PER_PAGE,
		orderby: 'name',
		order: 'asc',
		context: 'view',
		_fields: 'id,name,count',
		...( searchOnServer && serverSearch ? { search: serverSearch } : {} ),
	} );

	// The chosen terms may lie past the first page: they are asked for by ID,
	// so they can still be seen and unchecked.
	const { records: chosen } = useEntityRecords(
		'taxonomy',
		taxonomy,
		{
			include: termIds,
			per_page: PER_PAGE,
			orderby: 'name',
			order: 'asc',
			context: 'view',
			_fields: 'id,name,count',
		},
		{ enabled: searchOnServer && termIds.length > 0 }
	);

	const toTerm = ( term ) => ( {
		id: term.id,
		name: decodeEntities( term.name ),
		count: term.count,
	} );

	let terms = ( records || [] ).map( toTerm );

	if ( searchOnServer && ! serverSearch ) {
		terms = [
			...terms,
			...( chosen || [] )
				.filter( ( term ) => ! terms.some( ( t ) => t.id === term.id ) )
				.map( toTerm ),
		];
	}

	// With the search on the server, the list already is the search's result.
	const query = search.trim().toLowerCase();
	const visibleTerms =
		query && ! searchOnServer
			? terms.filter( ( term ) =>
					term.name.toLowerCase().includes( query )
				)
			: terms;
	const hasMore = ( records || [] ).length >= PER_PAGE;

	const allIds = terms.map( ( term ) => term.id );
	const selectedIds = isAllSelected ? allIds : termIds;

	// New selections go to the end, so tabs follow the order they were checked.
	const toggle = ( id, isChecked ) => {
		const nextIds = isChecked
			? [ ...selectedIds, id ]
			: selectedIds.filter( ( termId ) => termId !== id );

		onChange(
			nextIds,
			allIds.every( ( termId ) => nextIds.includes( termId ) )
		);
	};

	return (
		<fieldset className="wpdefcs-term-checklist">
			<legend className="wpdefcs-term-checklist__legend">
				{ label }
			</legend>

			{ ( terms.length > SEARCH_THRESHOLD ||
				( searchOnServer && ( hasMore || '' !== typed ) ) ) && (
				<SearchControl
					__nextHasNoMarginBottom
					className="wpdefcs-term-checklist__search"
					label={ __( 'Search', 'definitivo-commerce-studio' ) }
					value={ searchOnServer ? typed : search }
					onChange={ searchOnServer ? setTyped : setSearch }
				/>
			) }

			{ isResolving && ! records && <Spinner /> }

			{ ! isResolving && visibleTerms.length === 0 && (
				<p className="wpdefcs-panel-help">
					{ __( 'Nothing found.', 'definitivo-commerce-studio' ) }
				</p>
			) }

			{ visibleTerms.length > 0 && (
				<ul className="wpdefcs-term-checklist__list">
					{ visibleTerms.map( ( term ) => (
						<li key={ term.id }>
							<CheckboxControl
								__nextHasNoMarginBottom
								checked={ selectedIds.includes( term.id ) }
								onChange={ ( isChecked ) =>
									toggle( term.id, isChecked )
								}
								label={
									<>
										{ term.name }{ ' ' }
										<span
											className="wpdefcs-term-checklist__count"
											aria-hidden="true"
										>
											({ term.count })
										</span>
										<VisuallyHidden>
											{ sprintf(
												/* translators: %d: number of products. */
												_n(
													'%d product',
													'%d products',
													term.count,
													'definitivo-commerce-studio'
												),
												term.count
											) }
										</VisuallyHidden>
									</>
								}
							/>
						</li>
					) ) }
				</ul>
			) }

			{ help && <p className="wpdefcs-panel-help">{ help }</p> }
		</fieldset>
	);
}
