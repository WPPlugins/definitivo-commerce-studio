/**
 * "Products" inspector panel: everything that decides which products appear.
 */
import { PanelBody, RangeControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { getSourceAttributes, SOURCES } from '../sources';
import SourceSelection from './SourceSelection';

const DIRECTION_LABELS = {
	date: {
		desc: __( 'Newest first', 'definitivo-commerce-studio' ),
		asc: __( 'Oldest first', 'definitivo-commerce-studio' ),
	},
	title: {
		asc: __( 'A to Z', 'definitivo-commerce-studio' ),
		desc: __( 'Z to A', 'definitivo-commerce-studio' ),
	},
	price: {
		asc: __( 'Lowest price first', 'definitivo-commerce-studio' ),
		desc: __( 'Highest price first', 'definitivo-commerce-studio' ),
	},
};

export default function ProductsPanel( {
	attributes,
	setAttributes,
	maxProducts,
} ) {
	const { source, orderBy, order, limit } = attributes;

	const orderByOptions = [
		{
			value: 'date',
			label: __( 'Publish date', 'definitivo-commerce-studio' ),
		},
		{
			value: 'title',
			label: __( 'Name', 'definitivo-commerce-studio' ),
		},
		{
			value: 'price',
			label: __( 'Price', 'definitivo-commerce-studio' ),
		},
	];

	if ( 'manual' === source ) {
		orderByOptions.unshift( {
			value: 'manual',
			label: __( 'Order picked', 'definitivo-commerce-studio' ),
		} );
	}

	return (
		<PanelBody
			title={ __( 'Products', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<p className="wpdefcs-panel-help">
				{ __(
					'Choose which products appear. Layouts never change these settings.',
					'definitivo-commerce-studio'
				) }
			</p>

			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Source', 'definitivo-commerce-studio' ) }
				value={ source }
				options={ SOURCES.map( ( { value, label } ) => ( {
					value,
					label,
				} ) ) }
				onChange={ ( value ) =>
					setAttributes( getSourceAttributes( value, attributes ) )
				}
			/>

			<div className="wpdefcs-panel-field">
				<SourceSelection
					source={ source }
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</div>

			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Order by', 'definitivo-commerce-studio' ) }
				value={ orderBy }
				options={ orderByOptions }
				onChange={ ( value ) => setAttributes( { orderBy: value } ) }
			/>

			{ 'manual' !== orderBy && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __( 'Direction', 'definitivo-commerce-studio' ) }
					value={ order }
					options={ [ 'desc', 'asc' ].map( ( value ) => ( {
						value,
						label: DIRECTION_LABELS[ orderBy ][ value ],
					} ) ) }
					onChange={ ( value ) => setAttributes( { order: value } ) }
				/>
			) }

			{ 'manual' !== source && (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __(
						'Number of products',
						'definitivo-commerce-studio'
					) }
					value={ Math.min( limit, maxProducts ) }
					min={ 1 }
					max={ maxProducts }
					onChange={ ( value ) =>
						setAttributes( { limit: value || 1 } )
					}
				/>
			) }
		</PanelBody>
	);
}
