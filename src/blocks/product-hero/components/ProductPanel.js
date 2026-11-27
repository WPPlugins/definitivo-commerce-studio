import { useDispatch } from '@wordpress/data';
import { useEntityRecord } from '@wordpress/core-data';
import {
	Button,
	Notice,
	PanelBody,
	SelectControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { store as blockEditorStore } from '@wordpress/block-editor';

import ProductPicker from '../../../editor/ProductPicker';

const getSources = () => [
	{
		value: 'manual',
		label: __( 'A product I choose', 'definitivo-commerce-studio' ),
	},
	{
		value: 'page',
		label: __( 'The product of the page', 'definitivo-commerce-studio' ),
	},
	{
		value: 'auto',
		label: __( 'Chosen by the store', 'definitivo-commerce-studio' ),
	},
];

const getCriteria = () => [
	{
		value: 'featured',
		label: __( 'The first featured product', 'definitivo-commerce-studio' ),
	},
	{
		value: 'sale',
		label: __( 'The first product on sale', 'definitivo-commerce-studio' ),
	},
];

const PROBLEMS = {
	missing: __(
		'The chosen product no longer exists, so this block does not show on the site.',
		'definitivo-commerce-studio'
	),
	unpublished: __(
		'The chosen product is not published, so this block does not show on the site.',
		'definitivo-commerce-studio'
	),
	protected: __(
		'The chosen product is protected by a password, so this block does not show on the site.',
		'definitivo-commerce-studio'
	),
};

/**
 * What is wrong with the chosen product, if anything: it no longer exists, it
 * is not published or it has a password, so the block does not show on the
 * site. The editor reads the password from the product as it loads it for
 * editing (the REST API gives it only to those who can edit).
 *
 * @param {Object|null} record      The product, as the editor loaded it.
 * @param {boolean}     hasResolved Whether it finished loading.
 * @return {string|null} The reason, or null when the product is fine.
 */
export function getProductProblem( record, hasResolved ) {
	if ( ! hasResolved ) {
		return null;
	}

	if ( ! record ) {
		return 'missing';
	}

	if ( 'publish' !== record.status ) {
		return 'unpublished';
	}

	return record.password ? 'protected' : null;
}

/**
 * The product of the block: its search, and what to do when it cannot show.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {string}                    props.clientId      ID of the block.
 * @param {Object|undefined}          props.product       What the server says of the product.
 */
export default function ProductPanel( {
	attributes,
	setAttributes,
	clientId,
	product,
} ) {
	const { productId, productSource = 'manual', autoCriterion } = attributes;
	const isManual = 'manual' === productSource;
	const { record, hasResolved } = useEntityRecord(
		'postType',
		'product',
		productId,
		{ enabled: isManual && productId > 0 }
	);
	const { removeBlock } = useDispatch( blockEditorStore );
	const problem =
		isManual && productId ? getProductProblem( record, hasResolved ) : null;

	return (
		<PanelBody title={ __( 'Product', 'definitivo-commerce-studio' ) }>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __(
					'Where the product comes from',
					'definitivo-commerce-studio'
				) }
				value={ productSource }
				options={ getSources() }
				help={
					'page' === productSource
						? __(
								'On a product page the block shows that product, and on any other page it does not show.',
								'definitivo-commerce-studio'
							)
						: undefined
				}
				onChange={ ( value ) =>
					setAttributes( { productSource: value } )
				}
			/>
			{ 'auto' === productSource && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'The store picks',
						'definitivo-commerce-studio'
					) }
					value={ autoCriterion }
					options={ getCriteria() }
					help={ __(
						'A product that is in stock, has a price and no password. With none, the block does not show.',
						'definitivo-commerce-studio'
					) }
					onChange={ ( value ) =>
						setAttributes( { autoCriterion: value } )
					}
				/>
			) }
			{ problem && (
				<Notice
					className="wpdefcs-product-hero-problem"
					status="error"
					isDismissible={ false }
				>
					{ PROBLEMS[ problem ] }
					<div className="wpdefcs-product-hero-problem__actions">
						<Button
							variant="secondary"
							onClick={ () => setAttributes( { productId: 0 } ) }
						>
							{ __(
								'Choose another product',
								'definitivo-commerce-studio'
							) }
						</Button>
						<Button
							variant="tertiary"
							isDestructive
							onClick={ () => removeBlock( clientId ) }
						>
							{ __(
								'Remove block',
								'definitivo-commerce-studio'
							) }
						</Button>
					</div>
				</Notice>
			) }
			{ isManual && (
				<ProductPicker
					max={ 1 }
					productIds={ productId ? [ productId ] : [] }
					onChange={ ( ids ) =>
						setAttributes( { productId: ids[ 0 ] ?? 0 } )
					}
					label={ __(
						'Choose a product',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'Type to search the catalog.',
						'definitivo-commerce-studio'
					) }
				/>
			) }
			{ product?.editUrl && (
				<div className="wpdefcs-product-hero-from-product">
					<p className="components-base-control__help">
						{ __(
							'From the product: the name, the image, the price, the discount, the rating and the sale end date. To change this data, edit the product in WooCommerce.',
							'definitivo-commerce-studio'
						) }
					</p>
					<Button
						variant="link"
						href={ product.editUrl }
						target="_blank"
						rel="noopener"
					>
						{ __( 'Edit product ↗', 'definitivo-commerce-studio' ) }
					</Button>
				</div>
			) }
		</PanelBody>
	);
}
