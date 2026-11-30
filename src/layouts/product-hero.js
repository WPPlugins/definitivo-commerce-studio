/**
 * Layouts of wpdefcs/product-hero, the default one first: the Launch, the
 * Spotlight and the Immersive.
 *
 * Each layout only sets attributes of the "layout" group in block.json: the
 * height of the block, how the background is drawn, what decorates it and the
 * level of the shadows. Anything left out falls back to the block.json default
 * (the values of the first layout) when the layout is applied. No layout sets a
 * color (rule L5): the colors come from the theme, and the accent of the block
 * from the theme's accent, until the merchant chooses others; the layouts choose
 * how those colors are used.
 */
import { __, _x } from '@wordpress/i18n';

const layouts = [
	{
		name: 'split',
		title: _x(
			'Launch',
			'Product Hero layout',
			'definitivo-commerce-studio'
		),
		description: __(
			'Text on one side and the product on a stage on the other: a framed photo, or a cut-out one on a podium.',
			'definitivo-commerce-studio'
		),
		design: {
			backgroundStyle: 'gradient',
			imageSide: 'end',
			height: 'content',
			imagePresentation: 'auto',
			decorPodium: true,
			decorGlow: true,
			decorShapes: true,
		},
	},
	{
		name: 'spotlight',
		title: _x(
			'Spotlight',
			'Product Hero layout',
			'definitivo-commerce-studio'
		),
		description: __(
			'The text in the middle, with a very large title, and the product under it on a wide stage.',
			'definitivo-commerce-studio'
		),
		design: {
			backgroundStyle: 'gradient',
			imageSide: 'end',
			height: 'content',
			imagePresentation: 'auto',
			decorPodium: false,
			decorGlow: true,
			decorShapes: false,
		},
	},
	{
		name: 'immersive',
		title: _x(
			'Immersive',
			'Product Hero layout',
			'definitivo-commerce-studio'
		),
		description: __(
			'The photo from edge to edge behind the text, with the color of the block rising over it on the side of the words.',
			'definitivo-commerce-studio'
		),
		design: {
			backgroundStyle: 'plain',
			imageSide: 'end',
			height: 'content',
			imagePresentation: 'frame',
			decorPodium: false,
			decorGlow: false,
			decorShapes: false,
		},
	},
];

export default layouts;
