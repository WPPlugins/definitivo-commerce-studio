<?php
/**
 * Template: Simple Single Product.
 *
 * A template for the page of every product of the store, in one centered
 * column: the name and the price at the top, the photos, the button to buy,
 * the description, the reviews and the related products. The library lists it
 * among the templates of the store, and the editor of the site offers it when
 * the Single Product template is replaced.
 *
 * The name, the photos and the related products are blocks of this plugin
 * that read the product of the page; the rest are the blocks of WooCommerce.
 * The header and the footer are the parts the theme calls "header" and
 * "footer", as block themes do.
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

// In a function, so that nothing of this file is left in the one that reads it.
return ( static function (): array {
	$title = wp_json_encode(
		array(
			'productSource' => 'page',
			'level'         => 1,
			'titleAlign'    => 'center',
			'titleSize'     => '3.5rem',
		)
	);

	$gallery = wp_json_encode(
		array(
			'align'         => 'wide',
			'productSource' => 'page',
			'label'         => array(
				'show' => false,
				'icon' => '',
				'text' => '',
			),
		)
	);

	$related = wp_json_encode(
		array(
			'source'     => 'related',
			'layoutName' => 'minimal',
			'title'      => _x( 'Related products', 'Template content', 'definitivo-commerce-studio' ),
		)
	);

	ob_start();
	?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"2.5rem","bottom":"4rem"},"blockGap":"2rem"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<main class="wp-block-group" style="padding-top:2.5rem;padding-bottom:4rem"><!-- wp:woocommerce/breadcrumbs /-->

<!-- wp:woocommerce/store-notices /-->

<!-- wp:wpdefcs/product-title <?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/product-rating {"isDescendentOfSingleProductTemplate":true,"textAlign":"center"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfSingleProductTemplate":true,"textAlign":"center","style":{"typography":{"fontSize":"1.75rem","fontWeight":"700"}}} /--></div>
<!-- /wp:group -->

<!-- wp:wpdefcs/gallery <?php echo $gallery; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:woocommerce/product-summary {"isDescendentOfSingleProductTemplate":true,"showDescriptionIfEmpty":true,"summaryLength":100} /-->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/add-to-cart-form {"quantitySelectorStyle":"stepper"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-description /-->

<!-- wp:woocommerce/product-reviews /-->

<!-- wp:wpdefcs/product-scrolling <?php echo $related; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
	<?php
	$content = trim( (string) ob_get_clean() );

	return array(
		'title'         => _x( 'Simple Single Product', 'Pattern title', 'definitivo-commerce-studio' ),
		'description'   => _x( 'A page for every product of the store, in one centered column: its name and its price, its photos, the button to buy, its description, its reviews and the products related to it.', 'Pattern description', 'definitivo-commerce-studio' ),
		'keywords'      => array(
			_x( 'product', 'Pattern keyword', 'definitivo-commerce-studio' ),
			_x( 'single product', 'Pattern keyword', 'definitivo-commerce-studio' ),
			_x( 'store', 'Pattern keyword', 'definitivo-commerce-studio' ),
		),
		'templateTypes' => array( 'single-product' ),
		'inserter'      => false,
		'viewportWidth' => 1280,
		'content'       => $content,
	);
} )();
