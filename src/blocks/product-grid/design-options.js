/**
 * Design choices of the Product Grid, each with a small drawing for the
 * visual pickers in the inspector. Choices shared with other blocks are in
 * src/editor/design-options.js.
 */
import { __ } from '@wordpress/i18n';

import {
	BUTTON_STYLE_OPTIONS,
	BUTTON_WIDTH_OPTIONS,
	cardOutline,
	OptionIcon,
	textLine,
	withInheritOption,
} from '../../editor/design-options';

const cardContent = (
	<>
		<rect
			x="7"
			y="5"
			width="10"
			height="8"
			rx="1"
			fill="currentColor"
			opacity="0.35"
		/>
		<rect
			x="7"
			y="15"
			width="8"
			height="1.5"
			rx="0.75"
			fill="currentColor"
		/>
		<rect
			x="7"
			y="18"
			width="5"
			height="1.5"
			rx="0.75"
			fill="currentColor"
		/>
	</>
);

function badgeIcon( isEnd ) {
	return (
		<OptionIcon>
			{ cardOutline() }
			<rect
				x={ isEnd ? 12 : 7 }
				y="7"
				width="5"
				height="3"
				rx="1.5"
				fill="currentColor"
			/>
		</OptionIcon>
	);
}

export const CARD_STYLE_OPTIONS = [
	{
		value: 'elevated',
		label: __( 'Elevated', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="4"
					y="2"
					width="16"
					height="20"
					rx="4"
					fill="currentColor"
					opacity="0.15"
				/>
				<rect
					x="4.75"
					y="2.75"
					width="14.5"
					height="18.5"
					rx="3.5"
					fill="none"
					stroke="currentColor"
					strokeWidth="1.5"
				/>
				{ cardContent }
			</OptionIcon>
		),
	},
	{
		value: 'plain',
		label: __( 'Plain', 'definitivo-commerce-studio' ),
		icon: <OptionIcon>{ cardContent }</OptionIcon>,
	},
	{
		value: 'outlined',
		label: __( 'Outlined', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="4.75"
					y="2.75"
					width="14.5"
					height="18.5"
					rx="1.5"
					fill="none"
					stroke="currentColor"
					strokeWidth="1.5"
				/>
				{ cardContent }
			</OptionIcon>
		),
	},
	{
		value: 'soft',
		label: __( 'Soft surface', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="4"
					y="2"
					width="16"
					height="20"
					rx="2"
					fill="currentColor"
					opacity="0.15"
				/>
				{ cardContent }
			</OptionIcon>
		),
	},
];

export const CARD_LAYOUT_OPTIONS = [
	{
		value: 'stacked',
		label: __( 'Stacked', 'definitivo-commerce-studio' ),
		icon: <OptionIcon>{ cardContent }</OptionIcon>,
	},
	{
		value: 'overlay',
		label: __( 'Overlay', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="5"
					y="3"
					width="14"
					height="18"
					rx="1"
					fill="currentColor"
					opacity="0.35"
				/>
				{ textLine( 7, 15, 8 ) }
				{ textLine( 7, 18, 5 ) }
			</OptionIcon>
		),
	},
	{
		value: 'horizontal',
		label: __( 'Horizontal', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="3"
					y="6"
					width="8"
					height="12"
					rx="1"
					fill="currentColor"
					opacity="0.35"
				/>
				{ textLine( 13, 9, 8 ) }
				{ textLine( 13, 12, 6 ) }
				{ textLine( 13, 15, 4 ) }
			</OptionIcon>
		),
	},
];

// A small tab, outlined or filled, for the shopper control drawings.
function tabShape( x, y, { filled = false, width = 6 } = {} ) {
	return (
		<rect
			x={ x }
			y={ y }
			width={ width }
			height="4"
			rx="2"
			fill={ filled ? 'currentColor' : 'none' }
			stroke="currentColor"
			strokeWidth="1"
		/>
	);
}

// The sort menu: a box with a small arrow.
function menuShape( x, y ) {
	return (
		<>
			<rect
				x={ x }
				y={ y }
				width="7"
				height="4"
				rx="0.75"
				fill="none"
				stroke="currentColor"
				strokeWidth="1"
			/>
			<path
				d={ `M${ x + 4.5 } ${ y + 1.5 }l1 1 1-1` }
				stroke="currentColor"
				fill="none"
			/>
		</>
	);
}

export const CONTROLS_ALIGN_OPTIONS = [
	{
		value: 'split',
		label: __( 'Split', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ tabShape( 2, 10, { width: 5 } ) }
				{ tabShape( 8, 10, { width: 5 } ) }
				{ menuShape( 15, 10 ) }
			</OptionIcon>
		),
	},
	{
		value: 'start',
		label: __( 'Start', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ tabShape( 2, 10, { width: 5 } ) }
				{ tabShape( 8, 10, { width: 5 } ) }
				{ menuShape( 14, 4 ) }
			</OptionIcon>
		),
	},
	{
		value: 'center',
		label: __( 'Center', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ tabShape( 6, 13, { width: 5 } ) }
				{ tabShape( 12, 13, { width: 5 } ) }
				{ menuShape( 8.5, 6 ) }
			</OptionIcon>
		),
	},
	{
		value: 'end',
		label: __( 'End', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ tabShape( 10, 13, { width: 5 } ) }
				{ tabShape( 16, 13, { width: 5 } ) }
				{ menuShape( 14, 6 ) }
			</OptionIcon>
		),
	},
];

export const TAB_STYLE_OPTIONS = [
	{
		value: 'pill',
		label: __( 'Pill', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ tabShape( 2, 10, { filled: true } ) }
				{ tabShape( 9, 10 ) }
				{ tabShape( 16, 10 ) }
			</OptionIcon>
		),
	},
	{
		value: 'underline',
		label: __( 'Underline', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ textLine( 2, 10, 5 ) }
				{ textLine( 9.5, 10, 5 ) }
				{ textLine( 17, 10, 5 ) }
				<rect x="2" y="14" width="5" height="1.5" fill="currentColor" />
			</OptionIcon>
		),
	},
	{
		value: 'solid',
		label: __( 'Solid', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="2"
					y="10"
					width="6"
					height="4"
					rx="2"
					fill="currentColor"
				/>
				<rect
					x="9"
					y="10"
					width="6"
					height="4"
					rx="2"
					fill="currentColor"
					opacity="0.3"
				/>
				<rect
					x="16"
					y="10"
					width="6"
					height="4"
					rx="2"
					fill="currentColor"
					opacity="0.3"
				/>
			</OptionIcon>
		),
	},
];

// The featured product: image and details side by side on a panel.
function splitIcon( imageFirst ) {
	const imageX = imageFirst ? 3 : 13;
	const textX = imageFirst ? 13.5 : 4;

	return (
		<OptionIcon>
			<rect
				x="2"
				y="5"
				width="20"
				height="14"
				rx="1.5"
				fill="currentColor"
				opacity="0.12"
			/>
			<rect
				x={ imageX }
				y="6"
				width="8"
				height="12"
				rx="1"
				fill="currentColor"
				opacity="0.45"
			/>
			{ textLine( textX, 9, 6 ) }
			{ textLine( textX, 12, 4.5 ) }
			<rect
				x={ textX }
				y="14.5"
				width="4"
				height="2"
				rx="1"
				fill="currentColor"
			/>
		</OptionIcon>
	);
}

export const FEATURED_STYLE_OPTIONS = [
	{
		value: 'split',
		label: __( 'Split', 'definitivo-commerce-studio' ),
		icon: splitIcon( true ),
	},
	{
		value: 'banner',
		label: __( 'Banner', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="2"
					y="5"
					width="20"
					height="14"
					rx="1.5"
					fill="currentColor"
					opacity="0.45"
				/>
				<rect
					x="4"
					y="9"
					width="7"
					height="1.5"
					rx="0.75"
					fill="#fff"
				/>
				<rect
					x="4"
					y="12"
					width="5"
					height="1.5"
					rx="0.75"
					fill="#fff"
				/>
				<rect x="4" y="14.5" width="4" height="2" rx="1" fill="#fff" />
			</OptionIcon>
		),
	},
];

export const FEATURED_IMAGE_POSITION_OPTIONS = [
	{
		value: 'start',
		label: __( 'Start', 'definitivo-commerce-studio' ),
		icon: splitIcon( true ),
	},
	{
		value: 'end',
		label: __( 'End', 'definitivo-commerce-studio' ),
		icon: splitIcon( false ),
	},
];

export const BADGE_POSITION_OPTIONS = [
	{
		value: 'start',
		label: __( 'Top left', 'definitivo-commerce-studio' ),
		icon: badgeIcon( false ),
	},
	{
		value: 'end',
		label: __( 'Top right', 'definitivo-commerce-studio' ),
		icon: badgeIcon( true ),
	},
];

// For the featured product: the first option keeps the other products'
// button setting.
const SAME_AS_OTHERS = __(
	'Same as the other products',
	'definitivo-commerce-studio'
);
const SAME = __( 'Same', 'definitivo-commerce-studio' );

export const FEATURED_BUTTON_STYLE_OPTIONS = withInheritOption(
	BUTTON_STYLE_OPTIONS,
	SAME_AS_OTHERS,
	SAME
);

export const FEATURED_BUTTON_WIDTH_OPTIONS = withInheritOption(
	BUTTON_WIDTH_OPTIONS,
	SAME_AS_OTHERS,
	SAME
);
