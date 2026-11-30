<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// This file is generated. Do not modify it manually.
return array(
	'about' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/about',
		'version' => '1.0.0',
		'title' => 'About the Product',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'info',
		'description' => 'Present a product or an idea: a title, a text, highlights and buttons beside a photo.',
		'keywords' => array(
			'about',
			'features',
			'benefits',
			'presentation',
			'banner',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'showcase'
				),
				'default' => 'showcase'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'features' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'items' => array(
						
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'highlight' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'strong' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'buttons' => array(
				'type' => 'array',
				'default' => array(
					array(
						'show' => true,
						'text' => '',
						'url' => '',
						'opensInNewTab' => false,
						'icon' => 'arrow-right'
					),
					array(
						'show' => true,
						'text' => '',
						'url' => '',
						'opensInNewTab' => false,
						'icon' => ''
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'showImage' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'focalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'focalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'imageSide' => array(
				'type' => 'string',
				'enum' => array(
					'end',
					'start'
				),
				'default' => 'end',
				'wpdefcsGroup' => 'layout'
			),
			'minHeight' => array(
				'type' => 'string',
				'enum' => array(
					'content',
					'medium',
					'large'
				),
				'default' => 'medium',
				'wpdefcsGroup' => 'layout'
			),
			'overlayStrength' => array(
				'type' => 'number',
				'default' => 50,
				'wpdefcsGroup' => 'layout'
			),
			'featureDividers' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featureSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'highlightSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'highlightRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'featuresAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'highlightAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'buttonsAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'overlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featureIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featureTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'secondButtonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'secondButtonBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'button' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/button',
		'version' => '1.1.0',
		'title' => 'Button',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'button',
		'description' => 'A button with its own colors under the pointer, hover effects, an icon and sizes. It leads to any address, or to a product: its page, the cart or the checkout.',
		'keywords' => array(
			'button',
			'link',
			'call to action',
			'buy',
			'cart',
			'checkout',
			'hover'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'text' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'url' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'opensInNewTab' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'noFollow' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'productAction' => array(
				'type' => 'string',
				'enum' => array(
					'product',
					'cart',
					'checkout'
				),
				'default' => 'product',
				'wpdefcsGroup' => 'content'
			),
			'showPrice' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'icon' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'iconPosition' => array(
				'type' => 'string',
				'enum' => array(
					'after',
					'before'
				),
				'default' => 'after',
				'wpdefcsGroup' => 'layout'
			),
			'variant' => array(
				'type' => 'string',
				'enum' => array(
					'fill',
					'outline',
					'ghost',
					'link'
				),
				'default' => 'fill',
				'wpdefcsGroup' => 'layout'
			),
			'size' => array(
				'type' => 'string',
				'enum' => array(
					'medium',
					'small',
					'large'
				),
				'default' => 'medium',
				'wpdefcsGroup' => 'layout'
			),
			'buttonAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'fullWidth' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'hoverEffect' => array(
				'type' => 'string',
				'enum' => array(
					'lift',
					'none',
					'grow',
					'sweep',
					'icon'
				),
				'default' => 'lift',
				'wpdefcsGroup' => 'layout'
			),
			'uppercase' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'shadow' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'fontWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'textSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'radius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'lineWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'letterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'iconSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'fillColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'lineColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'hoverInkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'hoverFillColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'hoverLineColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'textFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'buy-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/buy-bar',
		'version' => '1.2.0',
		'title' => 'Buy Bar',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'cart',
		'description' => 'A bar that stays at the foot of the screen with the photo, the name and the price of a product and one button to buy it, so the way to buy is always at hand in a long page.',
		'keywords' => array(
			'buy',
			'sticky',
			'bar',
			'cart',
			'product',
			'mobile'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'manual',
					'page'
				),
				'default' => 'manual',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'targetAnchor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showPhoto' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showName' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showPrice' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'devices' => array(
				'type' => 'string',
				'enum' => array(
					'mobile',
					'all'
				),
				'default' => 'mobile',
				'wpdefcsGroup' => 'layout'
			),
			'nameFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'nameSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'priceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			)
		),
		'supports' => array(
			'html' => false,
			'multiple' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'comparison' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/comparison',
		'version' => '1.0.0',
		'title' => 'Comparison Table',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'editor-table',
		'description' => 'Compare what you sell with the alternatives, feature by feature, in a table with a featured column and a button.',
		'keywords' => array(
			'comparison',
			'table',
			'compare',
			'versus',
			'features',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'featuresTitle' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'columns' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'featuredColumn' => array(
				'type' => 'integer',
				'default' => 1,
				'wpdefcsGroup' => 'content'
			),
			'rows' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'button' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'text' => '',
					'url' => '',
					'icon' => 'arrow-right',
					'opensInNewTab' => false
				),
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'showIcons' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showMarks' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showLines' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featureSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cellSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tableRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'cellAlign' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'buttonAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tableBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tableLineColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featureColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featureIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cellColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'markYesColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'markNoColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredHeadColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredHeadBackground' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredCellColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgeColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgeBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'countdown' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/countdown',
		'version' => '1.1.0',
		'title' => 'Countdown',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'clock',
		'description' => 'The time that is left until an offer ends: a date, the end of the sale of a product, a time that repeats every day, or a time counted for each visitor. In boxes, flip cards, rings, plain numbers or a bar, with what happens when it ends.',
		'keywords' => array(
			'countdown',
			'timer',
			'deadline',
			'sale',
			'offer',
			'urgency',
			'clock'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'timerOnly' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'button' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'url' => '',
					'opensInNewTab' => false,
					'icon' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showButton' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'mode' => array(
				'type' => 'string',
				'enum' => array(
					'date',
					'sale',
					'recurring',
					'visitor'
				),
				'default' => 'date',
				'wpdefcsGroup' => 'content'
			),
			'endDate' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'manual',
					'page'
				),
				'default' => 'manual',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'recurTime' => array(
				'type' => 'string',
				'default' => '16:00',
				'wpdefcsGroup' => 'content'
			),
			'recurDays' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					0,
					1,
					2,
					3,
					4,
					5,
					6
				),
				'wpdefcsGroup' => 'content'
			),
			'visitorMinutes' => array(
				'type' => 'integer',
				'default' => 15,
				'wpdefcsGroup' => 'content'
			),
			'visitorRestart' => array(
				'type' => 'string',
				'enum' => array(
					'never',
					'visit'
				),
				'default' => 'never',
				'wpdefcsGroup' => 'content'
			),
			'offerName' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'onEnd' => array(
				'type' => 'string',
				'enum' => array(
					'message',
					'hide',
					'zeros',
					'redirect'
				),
				'default' => 'message',
				'wpdefcsGroup' => 'content'
			),
			'endMessage' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'endUrl' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showDays' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showHours' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showMinutes' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showSeconds' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'unitLabels' => array(
				'type' => 'object',
				'default' => array(
					'days' => '',
					'hours' => '',
					'minutes' => '',
					'seconds' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'urgentMinutes' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'spanDays' => array(
				'type' => 'integer',
				'default' => 7,
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'boxes',
					'cards',
					'rings',
					'plain',
					'bar'
				),
				'default' => 'boxes',
				'wpdefcsGroup' => 'layout'
			),
			'timerPlace' => array(
				'type' => 'string',
				'enum' => array(
					'below',
					'side'
				),
				'default' => 'below',
				'wpdefcsGroup' => 'layout'
			),
			'showUnitLabels' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'unitLabelPlace' => array(
				'type' => 'string',
				'enum' => array(
					'below',
					'above'
				),
				'default' => 'below',
				'wpdefcsGroup' => 'layout'
			),
			'leadingZeros' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'separator' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'colon',
					'dot',
					'line'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'layout'
			),
			'unitShadow' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'ringWidth' => array(
				'type' => 'string',
				'enum' => array(
					'regular',
					'thin',
					'thick'
				),
				'default' => 'regular',
				'wpdefcsGroup' => 'layout'
			),
			'numberWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'timerAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'buttonAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'labelStyle' => array(
				'type' => 'string',
				'enum' => array(
					'pill',
					'plain'
				),
				'default' => 'pill',
				'wpdefcsGroup' => 'layout'
			),
			'titleUppercase' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'numberFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'unitLabelFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'numberSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'unitLabelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'messageSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'unitGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'unitPadding' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'unitRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'numberColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'unitBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'unitBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'unitLabelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'separatorColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'trackColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'progressColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'urgentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'messageColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScriptModule' => 'file:./view.js'
	),
	'cta' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/cta',
		'version' => '1.1.0',
		'title' => 'Call to Action',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'megaphone',
		'description' => 'The call that closes a page: a large title, one button with short notes beside it and a photo in a frame, straight or tilted.',
		'keywords' => array(
			'call to action',
			'cta',
			'closing',
			'buy',
			'banner',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'button' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'url' => '',
					'opensInNewTab' => false,
					'icon' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'showButton' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showPrice' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'notes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'showNotes' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showImage' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'sampleImage' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'sampleAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'imageFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'imageFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'caption' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showCaption' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'framed',
					'statement',
					'cover',
					'split'
				),
				'default' => 'framed',
				'wpdefcsGroup' => 'layout'
			),
			'photoStyle' => array(
				'type' => 'string',
				'enum' => array(
					'tilted',
					'frame',
					'plain'
				),
				'default' => 'tilted',
				'wpdefcsGroup' => 'layout'
			),
			'photoSize' => array(
				'type' => 'string',
				'enum' => array(
					'medium',
					'large',
					'xlarge'
				),
				'default' => 'medium',
				'wpdefcsGroup' => 'layout'
			),
			'coverHeight' => array(
				'type' => 'string',
				'enum' => array(
					'short',
					'medium',
					'tall'
				),
				'default' => 'medium',
				'wpdefcsGroup' => 'layout'
			),
			'photoSide' => array(
				'type' => 'string',
				'enum' => array(
					'end',
					'start'
				),
				'default' => 'end',
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'noteSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'captionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'buttonAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'noteColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'frameColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'captionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelStyle' => array(
				'type' => 'string',
				'enum' => array(
					'pill',
					'plain'
				),
				'default' => 'pill',
				'wpdefcsGroup' => 'layout'
			),
			'titleUppercase' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'noteFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'captionFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'faq' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/faq',
		'version' => '1.0.0',
		'title' => 'FAQ',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'editor-help',
		'description' => 'Answer the questions buyers ask: a heading with a photo, the questions that open to show their answers, and a strip of short facts.',
		'keywords' => array(
			'faq',
			'questions',
			'answers',
			'accordion',
			'help',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'showImage' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'items' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'structuredData' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'strip' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'items' => array(
						
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'columns' => array(
				'type' => 'string',
				'default' => '2',
				'enum' => array(
					'2',
					'1'
				),
				'wpdefcsGroup' => 'layout'
			),
			'oneOpen' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'questionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'answerSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stripSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'itemRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stripRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'itemGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'stripAlign' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'itemBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'questionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'answerColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'toggleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'features' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/features',
		'version' => '1.0.0',
		'title' => 'Product Features',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'grid-view',
		'description' => 'Show the details of a product in cards: a photo behind an icon, a number or a small label, a title and a text.',
		'keywords' => array(
			'features',
			'benefits',
			'cards',
			'bento',
			'details',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'bento'
				),
				'default' => 'bento'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'cards' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'arrangement' => array(
				'type' => 'string',
				'enum' => array(
					'featured',
					'grid'
				),
				'default' => 'featured',
				'wpdefcsGroup' => 'layout'
			),
			'featuredSide' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'columns' => array(
				'type' => 'integer',
				'default' => 3,
				'wpdefcsGroup' => 'layout'
			),
			'cardHeight' => array(
				'type' => 'string',
				'enum' => array(
					'compact',
					'medium',
					'tall'
				),
				'default' => 'medium',
				'wpdefcsGroup' => 'layout'
			),
			'cardGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardLabelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardStatSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardTitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardTextSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'cardTopAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'cardTitleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'cardTextAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardLabelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardStatColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'footer' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/footer',
		'version' => '1.0.0',
		'title' => 'Page Footer',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'align-full-width',
		'description' => 'The end of a landing page: the brand, columns of links, the ways to reach the store, short facts and a last line with the rights, the ways to pay and the social networks. For a page whose template has no footer.',
		'keywords' => array(
			'footer',
			'links',
			'contact',
			'newsletter',
			'social',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'brand' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'icon' => '',
					'imageId' => 0,
					'imageAlt' => '',
					'url' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'newsletter' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => 'mail',
					'title' => '',
					'text' => '',
					'placeholder' => '',
					'button' => '',
					'action' => '',
					'field' => 'email',
					'method' => 'post'
				),
				'wpdefcsGroup' => 'content'
			),
			'columns' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'contact' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'title' => '',
					'items' => array(
						
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'strip' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'items' => array(
						
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'copyright' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showCopyright' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'payments' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'label' => '',
					'methods' => array(
						
					),
					'imageId' => 0,
					'imageAlt' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'seal' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => 'lock',
					'title' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'social' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'showSocial' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'showDividers' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'brandSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'brandFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'logoHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headingSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headingFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'textSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stripSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'bottomSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stripRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'brandColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'brandIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headingColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'bodyColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'linkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'linkHoverColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'iconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'bottomColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'gallery' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/gallery',
		'version' => '1.0.0',
		'title' => 'Carousel Gallery',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'format-gallery',
		'description' => 'Show the photos of a product as a carousel: one large photo that slides, the next two beside it and a row of thumbnails, under a heading.',
		'keywords' => array(
			'gallery',
			'carousel',
			'photos',
			'images',
			'product',
			'slider'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'showcase'
				),
				'default' => 'showcase'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'images' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'sideSide' => array(
				'type' => 'string',
				'enum' => array(
					'end',
					'start'
				),
				'default' => 'end',
				'wpdefcsGroup' => 'layout'
			),
			'ratio' => array(
				'type' => 'string',
				'enum' => array(
					'3:2',
					'16:9',
					'4:3',
					'1:1'
				),
				'default' => '3:2',
				'wpdefcsGroup' => 'layout'
			),
			'imageFit' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'blur'
				),
				'default' => 'cover',
				'wpdefcsGroup' => 'layout'
			),
			'zoom' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'showSide' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showSurface' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'color'
			),
			'showThumbs' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showArrows' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'thumbRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'arrowRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'thumbSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'thumbsAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'photoBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'thumbActiveColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'gallery-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/gallery-grid',
		'version' => '1.0.0',
		'title' => 'Grid Gallery',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'grid-view',
		'description' => 'Show the photos of a product in a grid, each with a caption under it, or as a mosaic of photos of different sizes, under a heading.',
		'keywords' => array(
			'gallery',
			'grid',
			'mosaic',
			'photos',
			'images',
			'captions'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'images' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'arrangement' => array(
				'type' => 'string',
				'default' => 'grid',
				'enum' => array(
					'grid',
					'mosaic'
				),
				'wpdefcsGroup' => 'layout'
			),
			'columns' => array(
				'type' => 'string',
				'default' => '3',
				'enum' => array(
					'3',
					'2',
					'4'
				),
				'wpdefcsGroup' => 'layout'
			),
			'ratio' => array(
				'type' => 'string',
				'default' => '3:2',
				'enum' => array(
					'3:2',
					'4:3',
					'1:1',
					'16:9'
				),
				'wpdefcsGroup' => 'layout'
			),
			'imageFit' => array(
				'type' => 'string',
				'default' => 'cover',
				'enum' => array(
					'cover',
					'contain'
				),
				'wpdefcsGroup' => 'layout'
			),
			'zoom' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'captionTitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'captionTextSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'captionAlign' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'photoBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'captionIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'captionTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'captionTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'header' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/header',
		'version' => '1.0.0',
		'title' => 'Page Header',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'menu',
		'description' => 'The bar at the top of a landing page: the brand, the links to the sections of the page and a button. For a page whose template has no header.',
		'keywords' => array(
			'header',
			'navigation',
			'menu',
			'bar',
			'logo',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'brand' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'icon' => '',
					'imageId' => 0,
					'imageAlt' => '',
					'url' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'links' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'button' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'text' => '',
					'url' => '',
					'icon' => 'shopping-cart',
					'opensInNewTab' => false
				),
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'menuAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'center',
					'start',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'sticky' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'showLine' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'smoothScroll' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'brandSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'brandFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'logoHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'linkSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'brandColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'brandIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'linkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'linkHoverColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScriptModule' => 'file:./view.js'
	),
	'highlights' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/highlights',
		'version' => '1.1.0',
		'title' => 'Product Highlights',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'star-filled',
		'description' => 'What makes a product worth buying, as a mosaic: a tall photo with a figure over it, the highlights in numbered cards and a second photo, written by you or taken from the product.',
		'keywords' => array(
			'highlights',
			'features',
			'benefits',
			'mosaic',
			'product',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'labelStyle' => array(
				'type' => 'string',
				'enum' => array(
					'pill',
					'plain'
				),
				'default' => 'pill',
				'wpdefcsGroup' => 'layout'
			),
			'titleUppercase' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'items' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'figure' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'value' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'showImage' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'secondImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'secondImageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'galleryStart' => array(
				'type' => 'integer',
				'default' => 1,
				'wpdefcsGroup' => 'content'
			),
			'itemTitleUppercase' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'numberFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'itemTitleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'figureFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'numberSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'itemTitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'itemTextSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'figureSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'figureTextSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'firstCardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'firstCardTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'numberColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'lineColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'figureColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'overlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'overlayStrength' => array(
				'type' => 'integer',
				'default' => 70,
				'wpdefcsGroup' => 'color'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'hotspots' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/hotspots',
		'version' => '1.0.0',
		'title' => 'Product Hotspots',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'location',
		'description' => 'Show the details of a product on its photo: numbered points that open a panel with what is there.',
		'keywords' => array(
			'hotspots',
			'points',
			'features',
			'details',
			'interactive',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'sampleImage' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'sampleAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'points' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'photoSide' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'showPulse' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showNumbers' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'markerSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'panelTitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'panelTextSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tabSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'panelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tabRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'markerColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'markerBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'panelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'panelIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'panelTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'panelSubtitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'panelTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabActiveColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabActiveBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'interactivity' => true,
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScriptModule' => 'file:./view.js'
	),
	'image-tags' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/image-tags',
		'version' => '1.1.0',
		'title' => 'Tagged Image',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'tag',
		'description' => 'A photo with short tags that float over it, each where you put it, and a round seal: name the parts of a product on its own photo.',
		'keywords' => array(
			'image',
			'photo',
			'tags',
			'labels',
			'callouts',
			'seal',
			'badge',
			'product'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'sampleImage' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'sampleAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'tags' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'numbered' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'seal' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'top' => '',
					'value' => '',
					'bottom' => '',
					'x' => 82,
					'y' => 16
				),
				'wpdefcsGroup' => 'content'
			),
			'photoRatio' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'16/9',
					'4/3',
					'1/1',
					'3/4'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoFit' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'blur'
				),
				'default' => 'cover',
				'wpdefcsGroup' => 'layout'
			),
			'photoWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'photoRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tagSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tagRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'sealSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'lightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'darkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'sealColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tagFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'sealFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'marquee' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/marquee',
		'version' => '1.1.0',
		'title' => 'Text Marquee',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'slides',
		'description' => 'A band of short phrases that runs across the page, or stands still: free shipping, a deadline, what makes the product different.',
		'keywords' => array(
			'marquee',
			'ticker',
			'scrolling text',
			'announcement',
			'band',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'items' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'icon' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'moving' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'direction' => array(
				'type' => 'string',
				'enum' => array(
					'left',
					'right'
				),
				'default' => 'left',
				'wpdefcsGroup' => 'layout'
			),
			'speed' => array(
				'type' => 'string',
				'enum' => array(
					'normal',
					'slow',
					'fast'
				),
				'default' => 'normal',
				'wpdefcsGroup' => 'layout'
			),
			'uppercase' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'textSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'iconSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'itemGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'padding' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'separatorColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'textFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'pricing' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/pricing',
		'version' => '1.1.0',
		'title' => 'Pricing Table',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'money-alt',
		'description' => 'Show the plans of what you sell side by side: each one with its name, its price, what it has and a button, and one of them featured.',
		'keywords' => array(
			'pricing',
			'price',
			'plans',
			'table',
			'subscription',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'plans' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'planNameSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'planTextSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featureSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'noteSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'planRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'planGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'planAlign' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'buttonAlign' => array(
				'type' => 'string',
				'default' => 'center',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'planBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'planLineColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredBackgroundEndColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'planNameColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'priceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'planTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featureColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'markColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgeColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgeBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'noteColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'product-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/product-grid',
		'version' => '1.0.0',
		'title' => 'Product Grid',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'grid-view',
		'description' => 'Show WooCommerce products in a grid with ready-made layouts.',
		'keywords' => array(
			'products',
			'woocommerce',
			'grid',
			'shop',
			'campaign'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'pending',
					'latest',
					'manual',
					'category',
					'tag',
					'featured',
					'on-sale'
				),
				'default' => 'pending',
				'wpdefcsGroup' => 'content'
			),
			'productIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'categoryIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'tagIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'orderBy' => array(
				'type' => 'string',
				'enum' => array(
					'date',
					'title',
					'price',
					'manual'
				),
				'default' => 'date',
				'wpdefcsGroup' => 'content'
			),
			'order' => array(
				'type' => 'string',
				'enum' => array(
					'asc',
					'desc'
				),
				'default' => 'desc',
				'wpdefcsGroup' => 'content'
			),
			'limit' => array(
				'type' => 'integer',
				'default' => 8,
				'wpdefcsGroup' => 'content'
			),
			'titleTag' => array(
				'type' => 'string',
				'enum' => array(
					'h2',
					'h3',
					'h4',
					'h5',
					'h6',
					'p'
				),
				'default' => 'h3',
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'showcase',
					'classic',
					'minimal',
					'editorial',
					'compact',
					'soft-cards',
					'overlay',
					'horizontal',
					'featured-first'
				),
				'default' => 'showcase'
			),
			'showSortControl' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'showCategoryTabs' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'tabCategories' => array(
				'type' => 'string',
				'enum' => array(
					'all',
					'custom'
				),
				'default' => 'all',
				'wpdefcsGroup' => 'content'
			),
			'tabCategoryIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'showLoadMore' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'quickBuy' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'columnsDesktop' => array(
				'type' => 'integer',
				'default' => 4,
				'wpdefcsGroup' => 'layout'
			),
			'columnsTablet' => array(
				'type' => 'integer',
				'default' => 3,
				'wpdefcsGroup' => 'layout'
			),
			'columnsMobile' => array(
				'type' => 'integer',
				'default' => 1,
				'wpdefcsGroup' => 'layout'
			),
			'gap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'rowGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredFirst' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'featuredStyle' => array(
				'type' => 'string',
				'enum' => array(
					'split',
					'banner'
				),
				'default' => 'split',
				'wpdefcsGroup' => 'layout'
			),
			'featuredImagePosition' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'featuredImageWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'showFeaturedLabel' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'featuredLabel' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'featuredShowDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'featuredDescriptionLines' => array(
				'type' => 'integer',
				'default' => 4,
				'wpdefcsGroup' => 'layout'
			),
			'featuredDescriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredDescriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredTitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredPriceSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredPriceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredPadding' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredLabelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredLabelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredButtonStyle' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'theme',
					'outline',
					'link'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredButtonWidth' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'auto',
					'full'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredButtonFontSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredButtonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredButtonPaddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredButtonPaddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'featuredButtonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredButtonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredButtonBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredButtonHoverTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredButtonHoverBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'imageRatio' => array(
				'type' => 'string',
				'enum' => array(
					'1:1',
					'4:5',
					'3:4',
					'4:3',
					'16:9'
				),
				'default' => '1:1',
				'wpdefcsGroup' => 'layout'
			),
			'cardStyle' => array(
				'type' => 'string',
				'enum' => array(
					'elevated',
					'plain',
					'outlined',
					'soft'
				),
				'default' => 'elevated',
				'wpdefcsGroup' => 'layout'
			),
			'cardLayout' => array(
				'type' => 'string',
				'enum' => array(
					'stacked',
					'overlay',
					'horizontal'
				),
				'default' => 'stacked',
				'wpdefcsGroup' => 'layout'
			),
			'radius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'contentAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'showRating' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showPrice' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showButton' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showSaleBadge' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionLines' => array(
				'type' => 'integer',
				'default' => 2,
				'wpdefcsGroup' => 'layout'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardBorderWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardBorderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'solid',
					'dashed',
					'dotted',
					'none'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardShadow' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'none',
					'subtle',
					'medium',
					'strong'
				),
				'default' => 'auto',
				'wpdefcsGroup' => 'layout'
			),
			'cardPadding' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'hoverEffect' => array(
				'type' => 'string',
				'enum' => array(
					'zoom',
					'lift',
					'none'
				),
				'default' => 'lift',
				'wpdefcsGroup' => 'layout'
			),
			'imageFit' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain'
				),
				'default' => 'cover',
				'wpdefcsGroup' => 'layout'
			),
			'imageWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'imageBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'priceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'priceSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'ratingColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgePosition' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'badgeBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgeTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'showStockBadge' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'stockBadgeText' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'stockBadgePosition' => array(
				'type' => 'string',
				'default' => 'end',
				'wpdefcsGroup' => 'layout'
			),
			'stockBadgeTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stockBadgeBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'dimOutOfStock' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'overlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'overlayTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonStyle' => array(
				'type' => 'string',
				'enum' => array(
					'accent',
					'theme',
					'outline',
					'link'
				),
				'default' => 'accent',
				'wpdefcsGroup' => 'layout'
			),
			'buttonWidth' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'full'
				),
				'default' => 'full',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonFontSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonPaddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonPaddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonHoverTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonHoverBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'controlsAlign' => array(
				'type' => 'string',
				'enum' => array(
					'split',
					'start',
					'center',
					'end'
				),
				'default' => 'split',
				'wpdefcsGroup' => 'layout'
			),
			'controlsFontSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tabStyle' => array(
				'type' => 'string',
				'enum' => array(
					'pill',
					'underline',
					'solid'
				),
				'default' => 'pill',
				'wpdefcsGroup' => 'layout'
			),
			'tabRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tabGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'tabTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabActiveTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'tabActiveColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'showSortLabel' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'sortRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'sortTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'sortBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'sortBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'ratingAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stockBadgeRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'overlayStrength' => array(
				'type' => 'integer',
				'default' => 50,
				'wpdefcsGroup' => 'layout'
			),
			'ratingSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stockBadgeSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'100',
					'200',
					'300',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleLineHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleTransform' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'uppercase',
					'lowercase',
					'capitalize'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleLetterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'100',
					'200',
					'300',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionLineHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionTransform' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'uppercase',
					'lowercase',
					'capitalize'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionLetterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'100',
					'200',
					'300',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceLineHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceTransform' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'uppercase',
					'lowercase',
					'capitalize'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceLetterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showSaving' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'color'
			),
			'headerTitleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerLabel' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showHeaderLabel' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'headerLabelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerLabelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerHighlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerLabelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headerLabelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'title' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'titleHighlight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showSubtitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'headingTag' => array(
				'type' => 'string',
				'default' => 'h2',
				'wpdefcsGroup' => 'content'
			),
			'headerAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'headerTitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headerSubtitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headerTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerSubtitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'gradients' => true,
				'__experimentalDefaultControls' => array(
					'background' => false,
					'text' => false
				)
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'__experimentalDefaultControls' => array(
					'margin' => false,
					'padding' => false
				)
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => false,
					'lineHeight' => false,
					'fontFamily' => true
				),
				'__experimentalFontFamily' => true
			),
			'interactivity' => true
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'product-hero' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/product-hero',
		'version' => '1.0.0',
		'title' => 'Product Hero',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'cover-image',
		'description' => 'Opening highlight for a product, with image, text and purchase.',
		'keywords' => array(
			'highlight',
			'banner',
			'cover',
			'hero',
			'landing',
			'woocommerce'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'split',
					'spotlight',
					'immersive'
				),
				'default' => 'split'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'manual',
					'page',
					'auto'
				),
				'default' => 'manual',
				'wpdefcsGroup' => 'content'
			),
			'autoCriterion' => array(
				'type' => 'string',
				'enum' => array(
					'featured',
					'sale'
				),
				'default' => 'featured',
				'wpdefcsGroup' => 'content'
			),
			'imageSource' => array(
				'type' => 'string',
				'enum' => array(
					'product',
					'campaign'
				),
				'default' => 'product',
				'wpdefcsGroup' => 'content'
			),
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'imageDecorative' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'topOfPage' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'yes',
					'no'
				),
				'default' => 'auto',
				'wpdefcsGroup' => 'content'
			),
			'backgroundStyle' => array(
				'type' => 'string',
				'enum' => array(
					'gradient',
					'plain',
					'decorated'
				),
				'default' => 'gradient',
				'wpdefcsGroup' => 'layout'
			),
			'imagePresentation' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'cutout',
					'frame',
					'fill'
				),
				'default' => 'auto',
				'wpdefcsGroup' => 'layout'
			),
			'imageSize' => array(
				'type' => 'integer',
				'default' => 100,
				'wpdefcsGroup' => 'layout'
			),
			'decorPodium' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'decorGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'decorShapes' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'toneStrength' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'soft',
					'medium',
					'strong'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'spacingScale' => array(
				'type' => 'string',
				'enum' => array(
					'compact',
					'medium',
					'roomy'
				),
				'default' => 'medium',
				'wpdefcsGroup' => 'layout'
			),
			'imageSide' => array(
				'type' => 'string',
				'enum' => array(
					'end',
					'start'
				),
				'default' => 'end',
				'wpdefcsGroup' => 'layout'
			),
			'height' => array(
				'type' => 'string',
				'enum' => array(
					'content',
					'large',
					'full'
				),
				'default' => 'content',
				'wpdefcsGroup' => 'layout'
			),
			'heightTablet' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'content',
					'large',
					'full'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'heightMobile' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'content',
					'large',
					'full'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'focalX' => array(
				'type' => 'integer',
				'default' => 50,
				'wpdefcsGroup' => 'layout'
			),
			'focalY' => array(
				'type' => 'integer',
				'default' => 50,
				'wpdefcsGroup' => 'layout'
			),
			'focalXMobile' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'focalYMobile' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'secondaryColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardsColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'topLabel' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'text' => '',
					'icon' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2
				),
				'wpdefcsGroup' => 'content'
			),
			'subtitle' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'summary' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'rating' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'showStars' => true,
					'showScore' => true,
					'showCount' => true,
					'countText' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'price' => array(
				'type' => 'object',
				'default' => array(
					'showOld' => true,
					'showBadge' => true,
					'badgeText' => '',
					'showNote' => false,
					'note' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'countdown' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'label' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'buttons' => array(
				'type' => 'array',
				'default' => array(
					array(
						'show' => true,
						'action' => 'cart',
						'text' => '',
						'url' => '',
						'opensInNewTab' => false,
						'quickBuy' => false,
						'iconBefore' => '',
						'iconAfter' => 'arrow-right'
					),
					array(
						'show' => false,
						'action' => 'product',
						'text' => '',
						'url' => '',
						'opensInNewTab' => false,
						'quickBuy' => false,
						'iconBefore' => '',
						'iconAfter' => ''
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'socialProof' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'text' => '',
					'photoIds' => array(
						
					),
					'url' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'trust' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'text' => '',
					'icon' => 'shield-check'
				),
				'wpdefcsGroup' => 'content'
			),
			'benefits' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'style' => '',
					'placement' => '',
					'items' => array(
						
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'guarantees' => array(
				'type' => 'object',
				'default' => array(
					'show' => false,
					'style' => '',
					'placement' => '',
					'items' => array(
						
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'subtitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'summarySize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'ratingSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'countdownSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'trustSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'proofSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'saleBadgeRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'imageRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'subtitleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'summaryAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'ratingAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'countdownAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonsAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'trustAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'proofAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'subtitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'summaryColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'priceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'oldPriceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'saleBadgeColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'saleBadgeBackground' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'ratingColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'countdownColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'secondButtonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'secondButtonBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'trustColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'trustIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'proofColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'gradients' => true,
				'__experimentalDefaultControls' => array(
					'background' => false,
					'text' => false
				)
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'__experimentalDefaultControls' => array(
					'margin' => false,
					'padding' => false
				)
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => false,
					'lineHeight' => false,
					'fontFamily' => true
				),
				'__experimentalFontFamily' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => array(
			'file:./layout-split.css',
			'file:./layout-spotlight.css',
			'file:./layout-immersive.css',
			'file:./index.css'
		),
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'product-scrolling' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/product-scrolling',
		'version' => '1.0.0',
		'title' => 'Product Carousel',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'slides',
		'description' => 'Show WooCommerce products in a horizontal row that scrolls, with ready-made layouts.',
		'keywords' => array(
			'products',
			'woocommerce',
			'carousel',
			'slider',
			'scroll',
			'shop'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'showcase',
					'classic',
					'compact',
					'minimal',
					'soft-cards',
					'overlay',
					'horizontal',
					'editorial',
					'spotlight',
					'centered',
					'two-rows',
					'featured-first'
				),
				'default' => 'showcase'
			),
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'pending',
					'latest',
					'manual',
					'category',
					'tag',
					'featured',
					'on-sale',
					'best-selling',
					'top-rated',
					'related',
					'upsell',
					'recent'
				),
				'default' => 'pending',
				'wpdefcsGroup' => 'content'
			),
			'productIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'categoryIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'tagIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'orderBy' => array(
				'type' => 'string',
				'enum' => array(
					'date',
					'title',
					'price',
					'manual',
					'sales',
					'rating',
					'random'
				),
				'default' => 'date',
				'wpdefcsGroup' => 'content'
			),
			'order' => array(
				'type' => 'string',
				'enum' => array(
					'asc',
					'desc'
				),
				'default' => 'desc',
				'wpdefcsGroup' => 'content'
			),
			'limit' => array(
				'type' => 'integer',
				'default' => 12,
				'wpdefcsGroup' => 'content'
			),
			'referenceMode' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'chosen'
				),
				'default' => 'auto',
				'wpdefcsGroup' => 'content'
			),
			'referenceProductId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'fallbackMode' => array(
				'type' => 'string',
				'enum' => array(
					'hide',
					'source'
				),
				'default' => 'hide',
				'wpdefcsGroup' => 'content'
			),
			'fallbackSource' => array(
				'type' => 'string',
				'enum' => array(
					'latest',
					'featured',
					'on-sale',
					'best-selling',
					'top-rated'
				),
				'default' => 'latest',
				'wpdefcsGroup' => 'content'
			),
			'previewProductId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'pinnedProductIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'filterCategoryIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'filterTagIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'filterBrandIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'filterAttributes' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'object'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'featuredMode' => array(
				'type' => 'string',
				'enum' => array(
					'first',
					'choose'
				),
				'default' => 'first',
				'wpdefcsGroup' => 'content'
			),
			'featuredProductId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'excludeProductIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'excludeCategoryIds' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'outOfStock' => array(
				'type' => 'string',
				'enum' => array(
					'store',
					'last',
					'hide'
				),
				'default' => 'store',
				'wpdefcsGroup' => 'content'
			),
			'title' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showSubtitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'headingTag' => array(
				'type' => 'string',
				'enum' => array(
					'h2',
					'h3',
					'h4',
					'h5',
					'h6',
					'p'
				),
				'default' => 'h2',
				'wpdefcsGroup' => 'content'
			),
			'viewAllType' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'category',
					'shop',
					'custom'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'viewAllCategoryId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'viewAllUrl' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'viewAllText' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'titleTag' => array(
				'type' => 'string',
				'enum' => array(
					'h2',
					'h3',
					'h4',
					'h5',
					'h6',
					'p'
				),
				'default' => 'h3',
				'wpdefcsGroup' => 'content'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'carouselLabel' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'advance' => array(
				'type' => 'string',
				'enum' => array(
					'item',
					'page'
				),
				'default' => 'item',
				'wpdefcsGroup' => 'content'
			),
			'endAction' => array(
				'type' => 'string',
				'enum' => array(
					'stop',
					'restart',
					'card',
					'loop'
				),
				'default' => 'stop',
				'wpdefcsGroup' => 'content'
			),
			'quickBuy' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'allowDrag' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'freeScroll' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'rotate' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'rotateInterval' => array(
				'type' => 'integer',
				'default' => 6,
				'wpdefcsGroup' => 'content'
			),
			'rotateSpeed' => array(
				'type' => 'string',
				'enum' => array(
					'slow',
					'normal',
					'fast'
				),
				'default' => 'normal',
				'wpdefcsGroup' => 'content'
			),
			'rotateMobile' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'motion' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'rotation',
					'marquee'
				),
				'wpdefcsGroup' => 'content'
			),
			'marqueeSpeed' => array(
				'type' => 'string',
				'enum' => array(
					'slow',
					'normal',
					'fast'
				),
				'default' => 'normal',
				'wpdefcsGroup' => 'content'
			),
			'marqueeReverse' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'marqueeMobile' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'stockBadgeText' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'dimOutOfStock' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'visibleDesktop' => array(
				'type' => 'integer',
				'default' => 4,
				'wpdefcsGroup' => 'layout'
			),
			'visibleTablet' => array(
				'type' => 'integer',
				'default' => 3,
				'wpdefcsGroup' => 'layout'
			),
			'visibleMobile' => array(
				'type' => 'integer',
				'default' => 1,
				'wpdefcsGroup' => 'layout'
			),
			'peekDesktop' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'peekTablet' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'peekMobile' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'gap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'arrangement' => array(
				'type' => 'string',
				'enum' => array(
					'row',
					'centered',
					'two-rows',
					'featured'
				),
				'default' => 'row',
				'wpdefcsGroup' => 'layout'
			),
			'activeCardShadow' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'subtle',
					'medium',
					'strong'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'layout'
			),
			'cardLayout' => array(
				'type' => 'string',
				'enum' => array(
					'stacked',
					'overlay',
					'horizontal',
					'split'
				),
				'default' => 'stacked',
				'wpdefcsGroup' => 'layout'
			),
			'cardStyle' => array(
				'type' => 'string',
				'enum' => array(
					'elevated',
					'plain',
					'outlined',
					'soft'
				),
				'default' => 'elevated',
				'wpdefcsGroup' => 'layout'
			),
			'imageRatio' => array(
				'type' => 'string',
				'enum' => array(
					'1:1',
					'4:5',
					'3:4',
					'4:3',
					'16:9'
				),
				'default' => '1:1',
				'wpdefcsGroup' => 'layout'
			),
			'imageFit' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'original'
				),
				'default' => 'cover',
				'wpdefcsGroup' => 'layout'
			),
			'secondImage' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'imageWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'radius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'contentAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'100',
					'200',
					'300',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleLineHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleTransform' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'uppercase',
					'lowercase',
					'capitalize'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleLetterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'100',
					'200',
					'300',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionLineHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionTransform' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'uppercase',
					'lowercase',
					'capitalize'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionLetterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'100',
					'200',
					'300',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceLineHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceTransform' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'uppercase',
					'lowercase',
					'capitalize'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceLetterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'showRating' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showPrice' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showButton' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showSaleBadge' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showStockBadge' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'descriptionLines' => array(
				'type' => 'integer',
				'default' => 2,
				'wpdefcsGroup' => 'layout'
			),
			'cardPadding' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardBorderWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardBorderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'solid',
					'dashed',
					'dotted',
					'none'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardShadow' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'none',
					'subtle',
					'medium',
					'strong'
				),
				'default' => 'auto',
				'wpdefcsGroup' => 'layout'
			),
			'hoverEffect' => array(
				'type' => 'string',
				'enum' => array(
					'zoom',
					'lift',
					'none'
				),
				'default' => 'lift',
				'wpdefcsGroup' => 'layout'
			),
			'badgePosition' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'stockBadgePosition' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'end'
				),
				'default' => 'end',
				'wpdefcsGroup' => 'layout'
			),
			'buttonStyle' => array(
				'type' => 'string',
				'enum' => array(
					'accent',
					'theme',
					'outline',
					'link'
				),
				'default' => 'accent',
				'wpdefcsGroup' => 'layout'
			),
			'buttonWidth' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'full'
				),
				'default' => 'full',
				'wpdefcsGroup' => 'layout'
			),
			'buttonRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonFontSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonPaddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonPaddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'arrowsPosition' => array(
				'type' => 'string',
				'enum' => array(
					'header',
					'sides',
					'outside',
					'below',
					'none'
				),
				'default' => 'header',
				'wpdefcsGroup' => 'layout'
			),
			'showArrowsDesktop' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showArrowsTablet' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showArrowsMobile' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'indicatorDesktop' => array(
				'type' => 'string',
				'enum' => array(
					'bar',
					'dots',
					'none'
				),
				'default' => 'bar',
				'wpdefcsGroup' => 'layout'
			),
			'indicatorMobile' => array(
				'type' => 'string',
				'enum' => array(
					'bar',
					'dots',
					'none'
				),
				'default' => 'bar',
				'wpdefcsGroup' => 'layout'
			),
			'extendTrack' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'fadeEdges' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'fadeWidth' => array(
				'type' => 'integer',
				'default' => 48,
				'wpdefcsGroup' => 'layout'
			),
			'trackMargin' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'equalHeight' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'imageHover' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'zoom',
					'none'
				),
				'default' => 'auto',
				'wpdefcsGroup' => 'layout'
			),
			'ratingSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stockBadgeSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'arrowShape' => array(
				'type' => 'string',
				'enum' => array(
					'circle',
					'rounded',
					'square'
				),
				'default' => 'circle',
				'wpdefcsGroup' => 'layout'
			),
			'arrowIcon' => array(
				'type' => 'string',
				'enum' => array(
					'chevron',
					'arrow',
					'caret',
					'angle'
				),
				'default' => 'chevron',
				'wpdefcsGroup' => 'layout'
			),
			'arrowsOnHover' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'arrowSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'indicatorShape' => array(
				'type' => 'string',
				'enum' => array(
					'round',
					'square'
				),
				'default' => 'round',
				'wpdefcsGroup' => 'layout'
			),
			'indicatorSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'indicatorPosition' => array(
				'type' => 'string',
				'enum' => array(
					'center',
					'start',
					'end'
				),
				'default' => 'center',
				'wpdefcsGroup' => 'layout'
			),
			'barHeight' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'barRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headerAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'headerTitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headerSubtitleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'imageBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'priceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'ratingColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgeBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'badgeTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stockBadgeTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stockBadgeBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'overlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'overlayTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonHoverTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'buttonHoverBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'indicatorColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'indicatorActiveColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardShadowColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'activeCardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'activeCardBorderColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardBackgroundMode' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'gradient'
				),
				'default' => 'solid',
				'wpdefcsGroup' => 'color'
			),
			'cardGradientStartColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardGradientEndColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardGradientAngle' => array(
				'type' => 'integer',
				'default' => 180,
				'wpdefcsGroup' => 'color'
			),
			'titleHoverColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionHoverColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'priceHoverColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'ratingHoverColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowHoverColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowHoverBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowDisabledColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowDisabledBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerSubtitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'ratingAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'priceAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'buttonAlign' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'start',
					'center',
					'end'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'badgeRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stockBadgeRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'overlayStrength' => array(
				'type' => 'integer',
				'default' => 50,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showSaving' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'color'
			),
			'headerTitleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerLabel' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showHeaderLabel' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'headerLabelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerLabelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerHighlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'headerLabelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'headerLabelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'gradients' => true,
				'__experimentalDefaultControls' => array(
					'background' => false,
					'text' => false
				)
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'__experimentalDefaultControls' => array(
					'margin' => false,
					'padding' => false
				)
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalDefaultControls' => array(
					'fontSize' => false,
					'lineHeight' => false,
					'fontFamily' => true
				),
				'__experimentalFontFamily' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'product-title' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/product-title',
		'version' => '1.1.0',
		'title' => 'Product Title',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'heading',
		'description' => 'The name of a product as a title that always fits: a long name is written smaller, so no word is broken and the name keeps to its lines.',
		'keywords' => array(
			'title',
			'name',
			'product',
			'heading',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'manual',
					'page'
				),
				'default' => 'manual',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'level' => array(
				'type' => 'integer',
				'default' => 2,
				'wpdefcsGroup' => 'content'
			),
			'isLink' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'content'
			),
			'maxLines' => array(
				'type' => 'integer',
				'default' => 3,
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleUppercase' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'letterSpacing' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'lineHeight' => array(
				'type' => 'number',
				'wpdefcsGroup' => 'layout'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'specs' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/specs',
		'version' => '1.1.0',
		'title' => 'Product Specs',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'list-view',
		'description' => 'The technical sheet of a product: a heading with its sizes or options, and its specifications, written by you or taken from the attributes of the product.',
		'keywords' => array(
			'specs',
			'specifications',
			'technical',
			'attributes',
			'details',
			'sizes',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'level' => 2,
					'highlight' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'chips' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'minRows' => array(
				'type' => 'integer',
				'default' => 1,
				'wpdefcsGroup' => 'content'
			),
			'rows' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'columns' => array(
				'type' => 'string',
				'enum' => array(
					'2',
					'1'
				),
				'default' => '2',
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'chipSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'nameSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'valueSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'chipRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'rowGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'chipsAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'chipColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'chipBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'chipLineColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'nameColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'valueColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'lineColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelStyle' => array(
				'type' => 'string',
				'enum' => array(
					'pill',
					'plain'
				),
				'default' => 'pill',
				'wpdefcsGroup' => 'layout'
			),
			'titleUppercase' => array(
				'type' => 'boolean',
				'default' => false,
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'chipFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'nameFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'testimonials' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpdefcs/testimonials',
		'version' => '1.0.0',
		'title' => 'Testimonials',
		'category' => 'definitivo-commerce-studio',
		'icon' => 'format-quote',
		'description' => 'Show what buyers say in a row of cards that slides: a photo, a name, stars and a quote, under a heading with the average rating.',
		'keywords' => array(
			'testimonials',
			'reviews',
			'quotes',
			'rating',
			'carousel',
			'social proof',
			'landing'
		),
		'textdomain' => 'definitivo-commerce-studio',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full',
				'wpdefcsGroup' => 'content'
			),
			'layoutName' => array(
				'type' => 'string',
				'enum' => array(
					'carousel',
					'spotlight'
				),
				'default' => 'carousel'
			),
			'blockWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'blockRadius' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'none',
					'small',
					'medium',
					'large'
				),
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'contentWidth' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'label' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'icon' => '',
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'heading' => array(
				'type' => 'object',
				'default' => array(
					'text' => '',
					'highlight' => '',
					'level' => 2
				),
				'wpdefcsGroup' => 'content'
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'showDescription' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'content'
			),
			'summary' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'score' => '',
					'stars' => 0,
					'text' => ''
				),
				'wpdefcsGroup' => 'content'
			),
			'imageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'cards' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'wpdefcsGroup' => 'content'
			),
			'verifiedText' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'content'
			),
			'strip' => array(
				'type' => 'object',
				'default' => array(
					'show' => true,
					'items' => array(
						
					)
				),
				'wpdefcsGroup' => 'content'
			),
			'visibleDesktop' => array(
				'type' => 'integer',
				'default' => 3,
				'wpdefcsGroup' => 'layout'
			),
			'visibleTablet' => array(
				'type' => 'integer',
				'default' => 2,
				'wpdefcsGroup' => 'layout'
			),
			'visibleMobile' => array(
				'type' => 'integer',
				'default' => 1,
				'wpdefcsGroup' => 'layout'
			),
			'showArrows' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'showDots' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'labelSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleWeight' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'400',
					'500',
					'600',
					'700',
					'800',
					'900'
				),
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'titleFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'scoreFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'summaryFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'quoteFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'nameFont' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'scoreSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'summarySize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'nameSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'quoteSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stripSize' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'stripRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'arrowRadius' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'cardGap' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'labelAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'titleAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'descriptionAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'summaryAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'cardAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end'
				),
				'default' => 'start',
				'wpdefcsGroup' => 'layout'
			),
			'accentColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'surfaceColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'inkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'labelBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'titleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'highlightColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'descriptionColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'scoreColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'starsColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'summaryColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'cardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'featuredTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'accentCardBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'accentCardTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'nameColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'verifiedColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'verifiedIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'quoteColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'quoteMarkColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripIconColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripTitleColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'stripTextColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'dotColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'arrowBackgroundColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'backgroundImageId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalX' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundFocalY' => array(
				'type' => 'number',
				'default' => 0.5,
				'wpdefcsGroup' => 'content'
			),
			'backgroundOverlayStrength' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'layout'
			),
			'backgroundOverlayColor' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'color'
			),
			'colorScheme' => array(
				'type' => 'string',
				'enum' => array(
					'light',
					'dark'
				),
				'default' => 'light',
				'wpdefcsGroup' => 'color'
			),
			'showGlow' => array(
				'type' => 'boolean',
				'default' => true,
				'wpdefcsGroup' => 'layout'
			),
			'productSource' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'manual',
					'page'
				),
				'default' => 'none',
				'wpdefcsGroup' => 'content'
			),
			'productId' => array(
				'type' => 'integer',
				'default' => 0,
				'wpdefcsGroup' => 'content'
			),
			'minRating' => array(
				'type' => 'integer',
				'default' => 4,
				'wpdefcsGroup' => 'content'
			),
			'reviewsCount' => array(
				'type' => 'integer',
				'default' => 6,
				'wpdefcsGroup' => 'content'
			),
			'paddingY' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			),
			'paddingX' => array(
				'type' => 'string',
				'default' => '',
				'wpdefcsGroup' => 'layout'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => false,
				'__experimentalDefaultControls' => array(
					'margin' => false
				)
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'__experimentalDefaultControls' => array(
					'fontFamily' => true
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	)
);
