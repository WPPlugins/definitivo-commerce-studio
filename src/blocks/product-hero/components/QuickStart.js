/**
 * Two-step setup shown when the block has no product yet: choose the product,
 * then the layout. The preview follows.
 */
import { Button, Placeholder } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { chevronLeft } from '@wordpress/icons';

import LayoutGallery from '../../../editor/LayoutGallery';
import ProductPicker from '../../../editor/ProductPicker';
import QuickStartSteps from '../../../editor/QuickStartSteps';
import productHeroIcon from '../icon';
import ProductSuggestions from './ProductSuggestions';

const STEPS = [
	__( 'Product', 'definitivo-commerce-studio' ),
	__( 'Layout', 'definitivo-commerce-studio' ),
];

/**
 * @param {Object}                      props
 * @param {Object}                      props.attributes       Block attributes.
 * @param {(changes: Object) => void}   props.setAttributes    Sets block attributes.
 * @param {Object[]}                    props.layouts          The layouts.
 * @param {string}                      props.activeLayoutName The layout in use.
 * @param {(layout: Object) => Element} props.renderThumbnail  Draws a layout.
 * @param {(layout: Object) => void}    props.onApplyLayout    Applies a layout.
 * @param {() => void}                  props.onFinish         Closes the quick start.
 */
export default function QuickStart( {
	attributes,
	setAttributes,
	layouts,
	activeLayoutName,
	renderThumbnail,
	onApplyLayout,
	onFinish,
} ) {
	// With one layout there is nothing to choose after the product.
	const hasLayouts = layouts.length > 1;
	const [ step, setStep ] = useState(
		attributes.productId && hasLayouts ? 'layout' : 'product'
	);

	const placeholderProps = {
		className: 'wpdefcs-quick-start',
		icon: productHeroIcon,
		label: __( 'Product Hero', 'definitivo-commerce-studio' ),
	};

	if ( 'layout' === step ) {
		return (
			<Placeholder { ...placeholderProps }>
				<QuickStartSteps current={ 2 } steps={ STEPS } />
				<p className="wpdefcs-quick-start__question">
					{ __(
						'Choose a layout. You can change it at any time.',
						'definitivo-commerce-studio'
					) }
				</p>
				<LayoutGallery
					layouts={ layouts }
					activeLayoutName={ activeLayoutName }
					isModified={ false }
					renderThumbnail={ renderThumbnail }
					onSelect={ ( layout ) => {
						onApplyLayout( layout );
						onFinish();
					} }
				/>
				<div className="wpdefcs-quick-start__footer">
					<Button
						variant="tertiary"
						icon={ chevronLeft }
						onClick={ () => setStep( 'product' ) }
					>
						{ __( 'Back', 'definitivo-commerce-studio' ) }
					</Button>
					<Button variant="link" onClick={ onFinish }>
						{ __(
							'Keep the default layout',
							'definitivo-commerce-studio'
						) }
					</Button>
				</div>
			</Placeholder>
		);
	}

	const choose = ( productId ) => {
		setAttributes( { productId } );

		if ( hasLayouts ) {
			setStep( 'layout' );
		} else {
			onFinish();
		}
	};

	return (
		<Placeholder { ...placeholderProps }>
			{ hasLayouts && <QuickStartSteps current={ 1 } steps={ STEPS } /> }
			<p className="wpdefcs-quick-start__question">
				{ __(
					'Which product is the highlight of this page?',
					'definitivo-commerce-studio'
				) }
			</p>
			<ProductPicker
				max={ 1 }
				productIds={ [] }
				onChange={ ( ids ) => ids[ 0 ] && choose( ids[ 0 ] ) }
				label={ __(
					'Search for a product',
					'definitivo-commerce-studio'
				) }
				help=""
			/>
			<ProductSuggestions onChoose={ choose } />
		</Placeholder>
	);
}
