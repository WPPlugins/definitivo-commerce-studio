/**
 * Layouts of wpdefcs/product-hero, the default one first: the Launch and the
 * Strip (HERO-005).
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
];

export default layouts;
