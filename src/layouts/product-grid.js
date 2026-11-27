/**
 * Layouts of wpdefcs/product-grid, the default one first.
 *
 * Each layout only sets attributes of the "layout" group in block.json.
 * Anything left out falls back to the block.json default when the layout is
 * applied.
 */
import { __ } from '@wordpress/i18n';

const layouts = [
	{
		name: 'showcase',
		title: __( 'Showcase', 'definitivo-commerce-studio' ),
		description: __(
			'Cards on a soft surface with the photo inside, the offer in the accent color and a wide button.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 4,
			columnsTablet: 3,
			columnsMobile: 1,
			imageRatio: '1:1',
			cardStyle: 'elevated',
			contentAlign: 'start',
			showRating: true,
			showPrice: true,
			showButton: true,
			showSaleBadge: true,
			showSaving: true,
			hoverEffect: 'lift',
			buttonStyle: 'accent',
			buttonWidth: 'full',
		},
	},
	{
		name: 'classic',
		title: __( 'Classic', 'definitivo-commerce-studio' ),
		description: __(
			'Regular grid with image, title, price and a call to action.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 4,
			columnsTablet: 3,
			columnsMobile: 2,
			imageRatio: '1:1',
			cardStyle: 'outlined',
			contentAlign: 'start',
			showRating: true,
			showPrice: true,
			showButton: true,
			showSaleBadge: true,
			hoverEffect: 'zoom',
			buttonWidth: 'auto',
		},
	},
	{
		name: 'minimal',
		title: __( 'Minimal', 'definitivo-commerce-studio' ),
		description: __(
			'Clean cards with little ornament and a focus on photography.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 4,
			columnsTablet: 2,
			columnsMobile: 2,
			imageRatio: '4:5',
			cardStyle: 'plain',
			radius: '0',
			contentAlign: 'center',
			titleSize: '0.875em',
			showRating: false,
			showPrice: true,
			showButton: false,
			showSaleBadge: false,
			hoverEffect: 'zoom',
			buttonWidth: 'auto',
		},
	},
	{
		name: 'editorial',
		title: __( 'Editorial', 'definitivo-commerce-studio' ),
		description: __(
			'Airy composition with tall images and larger titles.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 3,
			columnsTablet: 2,
			columnsMobile: 1,
			gap: 'var:preset|spacing|60',
			imageRatio: '3:4',
			cardStyle: 'plain',
			contentAlign: 'start',
			titleSize: '1.25em',
			showRating: false,
			showPrice: true,
			showButton: false,
			showSaleBadge: true,
			hoverEffect: 'zoom',
			buttonWidth: 'auto',
		},
	},
	{
		name: 'compact',
		title: __( 'Compact', 'definitivo-commerce-studio' ),
		description: __(
			'Dense grid for catalogs with many products.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 6,
			columnsTablet: 4,
			columnsMobile: 2,
			gap: '0.75rem',
			rowGap: '1.25rem',
			imageRatio: '1:1',
			cardStyle: 'plain',
			contentAlign: 'start',
			titleSize: '0.875em',
			priceSize: '0.875em',
			showRating: false,
			showPrice: true,
			showButton: true,
			showSaleBadge: true,
			buttonStyle: 'link',
			hoverEffect: 'zoom',
			buttonWidth: 'auto',
		},
	},
	{
		name: 'soft-cards',
		title: __( 'Soft Cards', 'definitivo-commerce-studio' ),
		description: __(
			'Cards on a soft surface with rounded corners and inner spacing.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 4,
			columnsTablet: 2,
			columnsMobile: 1,
			imageRatio: '1:1',
			cardStyle: 'soft',
			radius: '1rem',
			cardPadding: '1.25rem',
			contentAlign: 'center',
			showRating: true,
			showPrice: true,
			showButton: true,
			showSaleBadge: true,
			buttonWidth: 'full',
			hoverEffect: 'zoom',
		},
	},
	{
		name: 'overlay',
		title: __( 'Overlay', 'definitivo-commerce-studio' ),
		description: __(
			'Product details over the image, on a shade that keeps them readable.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 3,
			columnsTablet: 2,
			columnsMobile: 1,
			cardLayout: 'overlay',
			imageRatio: '4:5',
			cardStyle: 'plain',
			radius: '0.5rem',
			contentAlign: 'start',
			titleSize: '1.125em',
			showRating: false,
			showPrice: true,
			showButton: true,
			showSaleBadge: true,
			buttonStyle: 'link',
			hoverEffect: 'zoom',
			buttonWidth: 'auto',
		},
	},
	{
		name: 'horizontal',
		title: __( 'Horizontal', 'definitivo-commerce-studio' ),
		description: __(
			'List with the image on the side and the details on the right.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 2,
			columnsTablet: 1,
			columnsMobile: 1,
			cardLayout: 'horizontal',
			imageRatio: '1:1',
			cardStyle: 'outlined',
			radius: '0.5rem',
			contentAlign: 'start',
			titleSize: '1.125em',
			showRating: true,
			showPrice: true,
			showButton: true,
			showSaleBadge: true,
			hoverEffect: 'zoom',
			buttonWidth: 'auto',
		},
	},
	{
		name: 'featured-first',
		title: __( 'Featured First', 'definitivo-commerce-studio' ),
		description: __(
			'The first product is highlighted; the others follow in a grid.',
			'definitivo-commerce-studio'
		),
		design: {
			columnsDesktop: 4,
			columnsTablet: 3,
			columnsMobile: 2,
			featuredFirst: true,
			imageRatio: '1:1',
			cardStyle: 'plain',
			contentAlign: 'start',
			showRating: true,
			showPrice: true,
			showButton: true,
			showSaleBadge: true,
			hoverEffect: 'zoom',
			buttonWidth: 'auto',
		},
	},
];

export default layouts;
