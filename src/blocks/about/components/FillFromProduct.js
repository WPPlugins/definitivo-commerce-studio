import apiFetch from '@wordpress/api-fetch';
import { Button, Notice } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';

import ProductPicker from '../../../editor/ProductPicker';

/**
 * Plain text from the HTML the store gives for a description.
 *
 * @param {string} html HTML.
 * @return {string} Its text, with the spaces between its parts as one.
 */
export function toPlainText( html ) {
	// Read in a document of its own, which runs nothing of what it is given:
	// the description of a product may carry markup that would run here.
	const holder = new window.DOMParser().parseFromString(
		String( html ?? '' ).replace(
			/<\/(p|li|h[1-6]|div)>|<br\s*\/?>/gi,
			'$& '
		),
		'text/html'
	).body;

	return decodeEntities( holder.textContent ?? '' )
		.replace( /\s+/g, ' ' )
		.trim();
}

/**
 * What a product gives the About block to start from: its name as the title,
 * its short description (or, without one, its description) as the text, and
 * its image as the photo. Only what the product has is given.
 *
 * @param {Object} product A product, as the Store API gives it.
 * @return {Object} Attributes of the block.
 */
export function getProductContent( product ) {
	const content = {};
	const name = decodeEntities( product?.name ?? '' ).trim();
	const text =
		toPlainText( product?.short_description ) ||
		toPlainText( product?.description );
	const image = product?.images?.[ 0 ];

	if ( name ) {
		content.heading = { text: name };
	}

	if ( text ) {
		content.description = text;
	}

	if ( image?.id ) {
		content.imageId = image.id;
		content.imageAlt = image.alt ?? '';
		content.focalX = 0.5;
		content.focalY = 0.5;
	}

	return content;
}

/**
 * Fills the block with what a product of the store has, as a place to start:
 * the title, the text and the photo are copied once and then are the block's,
 * to be changed as any other. Nothing ties the block to the product.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @return {Object} The fields.
 */
export default function FillFromProduct( { attributes, setAttributes } ) {
	const [ productId, setProductId ] = useState( 0 );
	const [ isBusy, setIsBusy ] = useState( false );
	const [ message, setMessage ] = useState( null );

	const fill = () => {
		setIsBusy( true );
		setMessage( null );

		apiFetch( { path: `/wc/store/v1/products/${ productId }` } )
			.then( ( product ) => {
				const { heading, ...content } = getProductContent( product );

				setAttributes( {
					...content,
					...( heading
						? { heading: { ...attributes.heading, ...heading } }
						: {} ),
				} );
				setMessage( {
					status: 'success',
					text: __(
						'The title, the text and the photo are now the ones of the product. Change them as you like.',
						'definitivo-commerce-studio'
					),
				} );
			} )
			.catch( () =>
				setMessage( {
					status: 'error',
					text: __(
						'The product could not be read. Please try again.',
						'definitivo-commerce-studio'
					),
				} )
			)
			.finally( () => setIsBusy( false ) );
	};

	return (
		<>
			<ProductPicker
				max={ 1 }
				productIds={ productId ? [ productId ] : [] }
				onChange={ ( ids ) => setProductId( ids[ 0 ] ?? 0 ) }
				label={ __( 'Choose a product', 'definitivo-commerce-studio' ) }
				help={ __(
					'Type to search the catalog.',
					'definitivo-commerce-studio'
				) }
			/>
			<Button
				variant="secondary"
				disabled={ ! productId || isBusy }
				isBusy={ isBusy }
				onClick={ fill }
			>
				{ __(
					'Fill the block with this product',
					'definitivo-commerce-studio'
				) }
			</Button>
			<p className="components-base-control__help">
				{ __(
					'Copies the name of the product to the title, its short description to the text and its image to the photo. What the block already has in those places is replaced; the rest stays.',
					'definitivo-commerce-studio'
				) }
			</p>
			{ message && (
				<Notice
					status={ message.status }
					isDismissible={ false }
					className="wpdefcs-about-fill__notice"
				>
					{ message.text }
				</Notice>
			) }
		</>
	);
}
