import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';

const FIELDS = 'wpdefcs-button-fields';

/**
 * The Settings tab of the Button block: its text, where it leads (an address
 * the owner writes, or a product of the store) and its icon.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const fromProduct = hasProductSource( attributes );

	return (
		<>
			<PanelBody
				title={ __( 'Button', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Text', 'definitivo-commerce-studio' ) }
						value={ attributes.text ?? '' }
						onChange={ ( text ) => setAttributes( { text } ) }
					/>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the button leads',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'A link I write',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'A product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct && (
						<>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'What the button does',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'A product with options to choose, or out of stock, always leads to its page.',
									'definitivo-commerce-studio'
								) }
								value={ attributes.productAction }
								options={ [
									{
										value: 'product',
										label: __(
											'Opens the page of the product',
											'definitivo-commerce-studio'
										),
									},
									{
										value: 'cart',
										label: __(
											'Adds the product and opens the cart',
											'definitivo-commerce-studio'
										),
									},
									{
										value: 'checkout',
										label: __(
											'Adds the product and opens the checkout',
											'definitivo-commerce-studio'
										),
									},
								] }
								onChange={ ( productAction ) =>
									setAttributes( { productAction } )
								}
							/>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Say the price after the text',
									'definitivo-commerce-studio'
								) }
								checked={ false !== attributes.showPrice }
								onChange={ ( showPrice ) =>
									setAttributes( { showPrice } )
								}
							/>
						</>
					) }
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						type="text"
						label={
							fromProduct
								? __(
										'Custom link (optional)',
										'definitivo-commerce-studio'
									)
								: __( 'Link', 'definitivo-commerce-studio' )
						}
						help={
							fromProduct
								? __(
										'An address written here takes the place of the product: the button leads there, and still says the price.',
										'definitivo-commerce-studio'
									)
								: __(
										'Any address: a page, a section of this page (#buy), an email (mailto:), a phone (tel:) or a chat link.',
										'definitivo-commerce-studio'
									)
						}
						value={ attributes.url ?? '' }
						onChange={ ( url ) => setAttributes( { url } ) }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Open in a new tab',
							'definitivo-commerce-studio'
						) }
						checked={ !! attributes.opensInNewTab }
						onChange={ ( opensInNewTab ) =>
							setAttributes( { opensInNewTab } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Ask search engines not to follow the link',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'For a sponsored or an affiliate link (rel="nofollow").',
							'definitivo-commerce-studio'
						) }
						checked={ !! attributes.noFollow }
						onChange={ ( noFollow ) =>
							setAttributes( { noFollow } )
						}
					/>
				</div>
			</PanelBody>
			<PanelBody
				title={ __( 'Icon', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<IconPicker
						label={ __( 'Icon', 'definitivo-commerce-studio' ) }
						value={ attributes.icon }
						onChange={ ( icon ) => setAttributes( { icon } ) }
					/>
					{ !! attributes.icon && (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Where the icon is',
								'definitivo-commerce-studio'
							) }
							value={ attributes.iconPosition }
							options={ [
								{
									value: 'after',
									label: __(
										'After the text',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'before',
									label: __(
										'Before the text',
										'definitivo-commerce-studio'
									),
								},
							] }
							onChange={ ( iconPosition ) =>
								setAttributes( { iconPosition } )
							}
						/>
					) }
				</div>
			</PanelBody>
		</>
	);
}
