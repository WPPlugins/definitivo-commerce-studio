/**
 * Design choices of the Product Scrolling block, each with a small drawing
 * for the visual pickers in the inspector. Choices shared with other blocks
 * are in src/editor/design-options.js.
 */
import { __ } from '@wordpress/i18n';

import {
	cardOutline,
	FIT_OPTIONS,
	OptionIcon,
	textLine,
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
		{ textLine( 7, 15, 8 ) }
		{ textLine( 7, 18, 5 ) }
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
			</OptionIcon>
		),
	},
	{
		value: 'split',
		label: __( 'Split', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="2"
					y="4"
					width="12"
					height="16"
					rx="1"
					fill="currentColor"
					opacity="0.35"
				/>
				{ textLine( 15, 8, 7 ) }
				{ textLine( 15, 11, 5 ) }
				{ textLine( 15, 14, 7 ) }
			</OptionIcon>
		),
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

/**
 * How the image sits in its area. Fill and Fit are shared with the other
 * blocks; "Original" is only offered here: the image keeps its own proportions
 * and is never cut, so images of different shapes have different heights.
 */
export const IMAGE_FIT_OPTIONS = [
	...FIT_OPTIONS,
	{
		value: 'original',
		label: __( 'Original', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="4"
					y="5"
					width="7"
					height="14"
					rx="1"
					fill="currentColor"
					opacity="0.45"
				/>
				<rect
					x="13"
					y="5"
					width="7"
					height="9"
					rx="1"
					fill="currentColor"
					opacity="0.45"
				/>
			</OptionIcon>
		),
	},
];
