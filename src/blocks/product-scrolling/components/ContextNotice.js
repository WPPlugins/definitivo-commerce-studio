/**
 * The warning and the actions of a related or upsell source, above the
 * preview and in the Products panel; and the label of the preview's example.
 */
import { Button, Notice, SelectControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

import { getSituationMessage } from '../context';
import { FALLBACK_SOURCES, getSourceAttributes, SOURCES } from '../sources';
import ProductSelect from './ProductSelect';

/**
 * @param {Object}                    props
 * @param {Object|null}               props.situation     From getContextSituation().
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Sets block attributes.
 */
export default function ContextNotice( {
	situation,
	attributes,
	setAttributes,
} ) {
	const [ action, setAction ] = useState( null );

	if ( ! situation ) {
		return null;
	}

	const sourceOptions = SOURCES.filter( ( { value } ) =>
		FALLBACK_SOURCES.includes( value )
	);
	const fallbackLabel =
		'source' === attributes.fallbackMode
			? sourceOptions.find(
					( { value } ) => value === attributes.fallbackSource
				)?.label
			: '';
	const message = getSituationMessage( situation, fallbackLabel );
	const example = situation.example;

	return (
		<div className="wpdefcs-context-notice">
			{ message && (
				<Notice
					status="warning"
					isDismissible={ false }
					actions={ [
						{
							label: __(
								'Choose a product',
								'definitivo-commerce-studio'
							),
							onClick: () => setAction( 'product' ),
						},
						{
							label: __(
								'Use another source',
								'definitivo-commerce-studio'
							),
							onClick: () => setAction( 'source' ),
						},
					] }
				>
					{ message }
				</Notice>
			) }
			{ 'product' === action && (
				<ProductSelect
					label={ __(
						'Reference product',
						'definitivo-commerce-studio'
					) }
					onChange={ ( id ) => {
						setAttributes( {
							referenceMode: 'chosen',
							referenceProductId: id,
						} );
						setAction( null );
					} }
				/>
			) }
			{ 'source' === action && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Use this source',
						'definitivo-commerce-studio'
					) }
					value=""
					options={ [
						{
							value: '',
							label: __(
								'Choose a source',
								'definitivo-commerce-studio'
							),
						},
						...sourceOptions,
					].map( ( { value, label } ) => ( { value, label } ) ) }
					onChange={ ( value ) => {
						if ( value ) {
							setAttributes(
								getSourceAttributes( value, attributes )
							);
							setAction( null );
						}
					} }
				/>
			) }
			{ example && 'auto' === attributes.referenceMode && (
				<p className="wpdefcs-context-notice__preview">
					{ sprintf(
						/* translators: %s: product name. */
						__( 'Preview with %s', 'definitivo-commerce-studio' ),
						example.title
					) }{ ' ' }
					<Button
						variant="link"
						onClick={ () => setAction( 'example' ) }
					>
						{ __( 'Change', 'definitivo-commerce-studio' ) }
					</Button>
				</p>
			) }
			{ 'example' === action && (
				<ProductSelect
					label={ __( 'Preview with', 'definitivo-commerce-studio' ) }
					selectedId={ attributes.previewProductId }
					onChange={ ( id ) => {
						setAttributes( { previewProductId: id } );
						setAction( null );
					} }
				/>
			) }
		</div>
	);
}
