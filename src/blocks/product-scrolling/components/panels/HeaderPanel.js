/**
 * "Heading and View all" inspector panel: the level of the title, and where
 * the "View all" link leads. The words themselves are written in the block.
 */
import {
	ComboboxControl,
	PanelBody,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { useDebouncedInput } from '@wordpress/compose';
import { useEntityRecords } from '@wordpress/core-data';
import { useEffect, useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';

import {
	HeaderLabelField,
	ShowField,
} from '../../../../editor/ListHeadingPanel';

const HEADING_TAGS = [
	{ value: 'h2', label: __( 'Heading 2', 'definitivo-commerce-studio' ) },
	{ value: 'h3', label: __( 'Heading 3', 'definitivo-commerce-studio' ) },
	{ value: 'h4', label: __( 'Heading 4', 'definitivo-commerce-studio' ) },
	{ value: 'h5', label: __( 'Heading 5', 'definitivo-commerce-studio' ) },
	{ value: 'h6', label: __( 'Heading 6', 'definitivo-commerce-studio' ) },
	{ value: 'p', label: __( 'Paragraph', 'definitivo-commerce-studio' ) },
];

// Categories asked of the store at once. A full page means there may be more.
const PER_PAGE = 100;

const FIELD_HELP = __(
	'With the Categories source and no choice here, the first category of the source is used.',
	'definitivo-commerce-studio'
);

// A short list is a plain select. A store with more categories than one page
// gets a field that searches the store, and the chosen category is asked for
// by its ID, so it shows whatever the search says.
function CategoryField( { value, onChange } ) {
	const [ , setSearchInput, search ] = useDebouncedInput( '' );
	const [ hasMany, setHasMany ] = useState( false );

	const { records } = useEntityRecords( 'taxonomy', 'product_cat', {
		per_page: PER_PAGE,
		orderby: 'name',
		order: 'asc',
		context: 'view',
		_fields: 'id,name',
		...( search ? { search } : {} ),
	} );
	const { records: chosen } = useEntityRecords(
		'taxonomy',
		'product_cat',
		{
			include: [ value ],
			per_page: 1,
			context: 'view',
			_fields: 'id,name',
		},
		{ enabled: hasMany && value > 0 }
	);

	useEffect( () => {
		if ( ! search && ( records || [] ).length >= PER_PAGE ) {
			setHasMany( true );
		}
	}, [ records, search ] );

	const same = {
		value: '0',
		label: __( 'Same as the source', 'definitivo-commerce-studio' ),
	};
	const options = [
		same,
		...( records || [] ).map( ( term ) => ( {
			value: String( term.id ),
			label: decodeEntities( term.name ),
		} ) ),
	];

	if ( ! hasMany ) {
		return (
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Category', 'definitivo-commerce-studio' ) }
				help={ FIELD_HELP }
				value={ String( value ) }
				options={ options }
				onChange={ ( id ) => onChange( Number( id ) ) }
			/>
		);
	}

	( chosen || [] ).forEach( ( term ) => {
		if (
			! options.some( ( option ) => option.value === String( term.id ) )
		) {
			options.push( {
				value: String( term.id ),
				label: decodeEntities( term.name ),
			} );
		}
	} );

	return (
		<ComboboxControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			className="wpdefcs-panel-field"
			label={ __( 'Category', 'definitivo-commerce-studio' ) }
			help={ FIELD_HELP }
			value={ String( value ) }
			options={ options }
			onFilterValueChange={ setSearchInput }
			onChange={ ( id ) => onChange( Number( id ) || 0 ) }
		/>
	);
}

export default function HeaderPanel( { attributes, setAttributes } ) {
	const set = ( name ) => ( value ) => setAttributes( { [ name ]: value } );
	const { viewAllType } = attributes;

	return (
		<PanelBody
			title={ __(
				'Heading and “View all”',
				'definitivo-commerce-studio'
			) }
			initialOpen={ false }
		>
			<p className="wpdefcs-panel-help">
				{ __(
					'Write the title, the subtitle and the “View all” text in the block itself. Words of the title marked with “Highlight”, in the toolbar of the text, take the accent color.',
					'definitivo-commerce-studio'
				) }
			</p>
			<HeaderLabelField
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<ShowField
				label={ __( 'Show the title', 'definitivo-commerce-studio' ) }
				name="showTitle"
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<ShowField
				label={ __(
					'Show the subtitle',
					'definitivo-commerce-studio'
				) }
				name="showSubtitle"
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Title level', 'definitivo-commerce-studio' ) }
				value={ attributes.headingTag }
				options={ HEADING_TAGS }
				onChange={ set( 'headingTag' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'“View all” leads to',
					'definitivo-commerce-studio'
				) }
				value={ viewAllType }
				options={ [
					{
						value: 'none',
						label: __(
							'Nowhere (hidden)',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'category',
						label: __( 'A category', 'definitivo-commerce-studio' ),
					},
					{
						value: 'shop',
						label: __( 'The shop', 'definitivo-commerce-studio' ),
					},
					{
						value: 'custom',
						label: __( 'An address', 'definitivo-commerce-studio' ),
					},
				] }
				onChange={ set( 'viewAllType' ) }
			/>
			{ 'category' === viewAllType && (
				<CategoryField
					value={ attributes.viewAllCategoryId }
					onChange={ set( 'viewAllCategoryId' ) }
				/>
			) }
			{ 'custom' === viewAllType && (
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					type="url"
					label={ __( 'Address', 'definitivo-commerce-studio' ) }
					value={ attributes.viewAllUrl }
					onChange={ set( 'viewAllUrl' ) }
				/>
			) }
			{ 'none' !== viewAllType && (
				<p className="wpdefcs-panel-help">
					{ __(
						'To add a “View all” card at the end of the row, choose it under Navigation.',
						'definitivo-commerce-studio'
					) }
				</p>
			) }
		</PanelBody>
	);
}
