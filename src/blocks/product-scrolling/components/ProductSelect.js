/**
 * Search and choose one product.
 */
import { ComboboxControl } from '@wordpress/components';
import { useDebouncedInput } from '@wordpress/compose';
import { useEntityRecords } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import { __, sprintf } from '@wordpress/i18n';

const FIELDS = 'id,title';

/**
 * @param {Object}               props
 * @param {string}               props.label      Label of the field.
 * @param {string}               props.help       Optional help text.
 * @param {number}               props.selectedId Product chosen so far, if any.
 * @param {(id: number) => void} props.onChange   Called with the product chosen.
 */
export default function ProductSelect( {
	label,
	help,
	selectedId = 0,
	onChange,
} ) {
	const [ , setSearchInput, search ] = useDebouncedInput( '' );

	const { records } = useEntityRecords( 'postType', 'product', {
		search,
		per_page: 20,
		context: 'view',
		_fields: FIELDS,
	} );

	const { records: selected } = useEntityRecords(
		'postType',
		'product',
		{
			include: [ selectedId ],
			per_page: 1,
			context: 'view',
			_fields: FIELDS,
		},
		{ enabled: selectedId > 0 }
	);

	return (
		<>
			{ selectedId > 0 && (
				<p className="wpdefcs-panel-help">
					{ sprintf(
						/* translators: %s: product name. */
						__( 'Chosen: %s', 'definitivo-commerce-studio' ),
						decodeEntities(
							selected?.[ 0 ]?.title?.rendered || ''
						) || `#${ selectedId }`
					) }
				</p>
			) }
			<ComboboxControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ label }
				help={ help }
				value={ null }
				options={ ( records || [] ).map( ( product ) => ( {
					value: String( product.id ),
					label: decodeEntities( product.title?.rendered || '' ),
				} ) ) }
				onFilterValueChange={ setSearchInput }
				onChange={ ( value ) => value && onChange( Number( value ) ) }
			/>
		</>
	);
}
