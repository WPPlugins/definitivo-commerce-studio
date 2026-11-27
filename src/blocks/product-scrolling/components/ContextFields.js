/**
 * Settings of a related, upsell or recently viewed source: the reference
 * product (not for the last), and what to do when it gives no products.
 */
import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { FALLBACK_SOURCES, SOURCES } from '../sources';
import { useIsProductTemplate } from '../use-context-info';
import ProductSelect from './ProductSelect';

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Sets block attributes.
 * @param {boolean}                   props.showPageHint  Whether to tell what happens
 *                                                        outside a product page.
 * @param {boolean}                   props.withReference Whether the source has a
 *                                                        reference product.
 */
export default function ContextFields( {
	attributes,
	setAttributes,
	showPageHint = false,
	withReference = true,
} ) {
	const isTemplate = useIsProductTemplate();
	const { referenceMode, referenceProductId, fallbackMode, fallbackSource } =
		attributes;

	return (
		<div className="wpdefcs-context-fields">
			{ withReference && (
				<>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Reference product',
							'definitivo-commerce-studio'
						) }
						value={ referenceMode }
						options={ [
							{
								value: 'auto',
								label: __(
									'Automatic: the product of the page',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'chosen',
								label: __(
									'Choose a product',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { referenceMode: value } )
						}
					/>
					{ 'chosen' === referenceMode && (
						<div className="wpdefcs-panel-field">
							<ProductSelect
								label={ __(
									'Product',
									'definitivo-commerce-studio'
								) }
								selectedId={ referenceProductId }
								onChange={ ( id ) =>
									setAttributes( { referenceProductId: id } )
								}
							/>
						</div>
					) }
					{ showPageHint &&
						'auto' === referenceMode &&
						! isTemplate && (
							<p className="wpdefcs-panel-help">
								{ __(
									'Outside a product page this carousel has no product to start from. Choose a product, or a source to show instead.',
									'definitivo-commerce-studio'
								) }
							</p>
						) }
				</>
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'When there are no products',
					'definitivo-commerce-studio'
				) }
				value={ fallbackMode }
				options={ [
					{
						value: 'hide',
						label: __(
							'Hide the block',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'source',
						label: __(
							'Show another source',
							'definitivo-commerce-studio'
						),
					},
				] }
				help={
					withReference
						? __(
								'Visitors never see a message, only the products or nothing.',
								'definitivo-commerce-studio'
							)
						: __(
								'Shown until the visitor has opened two products, and to visitors who have none. Visitors never see a message, only the products or nothing.',
								'definitivo-commerce-studio'
							)
				}
				onChange={ ( value ) =>
					setAttributes( { fallbackMode: value } )
				}
			/>
			{ 'source' === fallbackMode && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __(
						'Source to show',
						'definitivo-commerce-studio'
					) }
					value={ fallbackSource }
					options={ SOURCES.filter( ( { value } ) =>
						FALLBACK_SOURCES.includes( value )
					).map( ( { value, label } ) => ( { value, label } ) ) }
					onChange={ ( value ) =>
						setAttributes( { fallbackSource: value } )
					}
				/>
			) }
		</div>
	);
}
