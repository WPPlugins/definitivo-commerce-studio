<?php
/**
 * Template: Complete Single Product.
 *
 * A template for the page of every product of the store. At the top, the
 * photos at one side and, at the other, what it takes to buy: the name, the
 * rating, the price, the summary and the form of the product, which stay in
 * view while the photos pass. Under it, a section for each thing the product
 * has: its highlights, its description, its technical sheet, its reviews, its
 * questions, the products that go with it, the related ones and the ones seen
 * before, and a closing call. On a phone, a bar with the price and a button
 * stays at the foot of the screen.
 *
 * The sections take turns in their background: the one of the page, the dark
 * scheme for the highlights, a soft tone for the technical sheet and the
 * questions, and the accent of the theme for the closing call.
 *
 * A section whose product has nothing for it is not drawn: the highlights and
 * the questions come from the Commerce Studio tab of the product, the
 * technical sheet from its attributes, and the lists from the store.
 *
 * The colors and the fonts are the ones of the theme. The header and the
 * footer are the parts the theme calls "header" and "footer", as block themes
 * do.
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

// In a function, so that nothing of this file is left in the one that reads it.
return ( static function (): array {
	$label = static function ( string $text ): array {
		return array(
			'show' => true,
			'icon' => '',
			'text' => $text,
		);
	};

	$heading = static function ( string $text ): array {
		return array(
			'text'      => $text,
			'level'     => 2,
			'highlight' => '',
		);
	};

	// The background of the sections that are set apart from the page: a gray
	// that lets most of the page through, so it is a step from the background
	// of any theme, light or dark.
	$tone = '#8080801f';

	$title = wp_json_encode(
		array(
			'productSource' => 'page',
			'level'         => 1,
			'maxLines'      => 4,
			'titleSize'     => 'clamp(1.9rem, 3.2vw, 2.9rem)',
			'lineHeight'    => 1.12,
		)
	);

	$gallery = wp_json_encode(
		array(
			'productSource'   => 'page',
			'label'           => array(
				'show' => false,
				'icon' => '',
				'text' => '',
			),
			'showTitle'       => false,
			'showDescription' => false,
			'imageFit'        => 'blur',
			'showSurface'     => false,
			'paddingY'        => '0',
			'paddingX'        => '0',
		)
	);

	$highlights = wp_json_encode(
		array(
			'productSource' => 'page',
			'label'         => $label( _x( 'Highlights', 'Template content', 'definitivo-commerce-studio' ) ),
			'heading'       => $heading( _x( 'Why you will want it.', 'Template content', 'definitivo-commerce-studio' ) ),
			'colorScheme'   => 'dark',
		)
	);

	$specs = wp_json_encode(
		array(
			'productSource' => 'page',
			'label'         => $label( _x( 'Specifications', 'Template content', 'definitivo-commerce-studio' ) ),
			'heading'       => $heading( _x( 'The details.', 'Template content', 'definitivo-commerce-studio' ) ),
			'surfaceColor'  => $tone,
		)
	);

	$faq = wp_json_encode(
		array(
			'productSource' => 'page',
			'label'         => $label( _x( 'Questions', 'Template content', 'definitivo-commerce-studio' ) ),
			'heading'       => $heading( _x( 'Before you buy.', 'Template content', 'definitivo-commerce-studio' ) ),
			'showImage'     => false,
			'strip'         => array(
				'show'  => false,
				'items' => array(),
			),
		)
	);

	$list = static function ( string $source, string $text ): string {
		return (string) wp_json_encode(
			array(
				'source'     => $source,
				'layoutName' => 'minimal',
				'title'      => $text,
			)
		);
	};

	$cta = wp_json_encode(
		array(
			'productSource' => 'page',
			'label'         => $label( _x( 'Ready to order?', 'Template content', 'definitivo-commerce-studio' ) ),
			'heading'       => $heading( _x( 'Ready when you are.', 'Template content', 'definitivo-commerce-studio' ) ),
			'button'        => array(
				'text'          => _x( 'Buy now', 'Template content', 'definitivo-commerce-studio' ),
				'url'           => '',
				'opensInNewTab' => false,
				'icon'          => 'arrow-right',
			),
			'showPrice'     => true,
			'layoutName'    => 'cover',
			'imageFocalY'   => 0,
			'buttonRadius'  => '8px',
		)
	);

	$bar = wp_json_encode(
		array(
			'productSource' => 'page',
			'targetAnchor'  => 'buy',
			'buttonRadius'  => '8px',
		)
	);

	$side = 'clamp(16px, 4vw, 40px)';

	ob_start();
	?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0"><!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(20px, 3vw, 40px)","bottom":"clamp(40px, 6vw, 80px)","left":"<?php echo esc_attr( $side ); ?>","right":"<?php echo esc_attr( $side ); ?>"},"margin":{"top":"0","bottom":"0"},"blockGap":"1.5rem"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:clamp(20px, 3vw, 40px);padding-right:<?php echo esc_attr( $side ); ?>;padding-bottom:clamp(40px, 6vw, 80px);padding-left:<?php echo esc_attr( $side ); ?>"><!-- wp:woocommerce/breadcrumbs /-->

<!-- wp:woocommerce/store-notices /-->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"2rem","left":"clamp(28px, 4vw, 64px)"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"54%"} -->
<div class="wp-block-column" style="flex-basis:54%"><!-- wp:wpdefcs/gallery <?php echo $gallery; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"46%"} -->
<div class="wp-block-column" style="flex-basis:46%"><!-- wp:group {"style":{"spacing":{"blockGap":"1.1rem"},"position":{"type":"sticky","top":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:wpdefcs/product-title <?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:woocommerce/product-rating {"isDescendentOfSingleProductTemplate":true} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfSingleProductTemplate":true,"style":{"typography":{"fontSize":"1.9rem","fontWeight":"700"}}} /-->

<!-- wp:woocommerce/product-summary {"isDescendentOfSingleProductTemplate":true,"showDescriptionIfEmpty":true,"summaryLength":60} /-->

<!-- wp:group {"anchor":"buy","style":{"spacing":{"padding":{"top":"1.25rem"},"margin":{"top":"0.5rem"}},"border":{"top":{"width":"1px","style":"solid","color":"#8080803d"}}},"layout":{"type":"default"}} -->
<div id="buy" class="wp-block-group" style="border-top-color:#8080803d;border-top-style:solid;border-top-width:1px;margin-top:0.5rem;padding-top:1.25rem"><!-- wp:woocommerce/add-to-cart-form {"quantitySelectorStyle":"stepper"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:wpdefcs/highlights <?php echo $highlights; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:woocommerce/product-description {"align":"full","style":{"spacing":{"padding":{"top":"clamp(40px, 6vw, 80px)","bottom":"clamp(40px, 6vw, 80px)","left":"<?php echo esc_attr( $side ); ?>","right":"<?php echo esc_attr( $side ); ?>"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"760px"}} /-->

<!-- wp:wpdefcs/specs <?php echo $specs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(40px, 6vw, 80px)","bottom":"clamp(40px, 6vw, 80px)","left":"<?php echo esc_attr( $side ); ?>","right":"<?php echo esc_attr( $side ); ?>"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:clamp(40px, 6vw, 80px);padding-right:<?php echo esc_attr( $side ); ?>;padding-bottom:clamp(40px, 6vw, 80px);padding-left:<?php echo esc_attr( $side ); ?>"><!-- wp:woocommerce/product-reviews /--></div>
<!-- /wp:group -->

<!-- wp:wpdefcs/faq <?php echo $faq; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:wpdefcs/product-scrolling <?php echo $list( 'upsell', _x( 'Goes well with', 'Template content', 'definitivo-commerce-studio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:wpdefcs/product-scrolling <?php echo $list( 'related', _x( 'You may also like', 'Template content', 'definitivo-commerce-studio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:wpdefcs/product-scrolling <?php echo $list( 'recent', _x( 'Recently viewed', 'Template content', 'definitivo-commerce-studio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:wpdefcs/cta <?php echo $cta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /-->

<!-- wp:wpdefcs/buy-bar <?php echo $bar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of a block comment. ?> /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
	<?php
	$content = trim( (string) ob_get_clean() );

	return array(
		'title'         => _x( 'Complete Single Product', 'Pattern title', 'definitivo-commerce-studio' ),
		'description'   => _x( 'A page for every product of the store: its photos beside what it takes to buy, then its highlights, its description, its technical sheet, its reviews, its questions and the products that go with it, with a bar to buy at the foot of the screen on a phone.', 'Pattern description', 'definitivo-commerce-studio' ),
		'keywords'      => array(
			_x( 'product', 'Pattern keyword', 'definitivo-commerce-studio' ),
			_x( 'single product', 'Pattern keyword', 'definitivo-commerce-studio' ),
			_x( 'store', 'Pattern keyword', 'definitivo-commerce-studio' ),
			_x( 'buy bar', 'Pattern keyword', 'definitivo-commerce-studio' ),
		),
		'templateTypes' => array( 'single-product' ),
		'inserter'      => false,
		'viewportWidth' => 1280,
		'content'       => $content,
	);
} )();
