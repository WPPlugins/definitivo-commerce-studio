/**
 * Design choices shared by the blocks, each with a small drawing for the
 * visual pickers in the inspector (VisualOptionControl).
 */
import { __ } from '@wordpress/i18n';

/**
 * A 24 × 24 drawing for an option.
 *
 * @param {Object}  props
 * @param {Element} props.children Shapes.
 */
export function OptionIcon( { children } ) {
	return (
		<svg
			xmlns="http://www.w3.org/2000/svg"
			viewBox="0 0 24 24"
			width="24"
			height="24"
			aria-hidden="true"
			focusable="false"
		>
			{ children }
		</svg>
	);
}

/**
 * Square card outline; "auto" options draw it dashed.
 *
 * @param {Object}  options
 * @param {boolean} options.dashed Whether the outline is dashed.
 * @return {Element} Shape.
 */
export function cardOutline( { dashed = false } = {} ) {
	return (
		<rect
			x="5"
			y="5"
			width="14"
			height="14"
			rx="1.5"
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
			strokeDasharray={ dashed ? '2 2' : undefined }
		/>
	);
}

/**
 * A line of text in the drawings.
 *
 * @param {number} x     Left.
 * @param {number} y     Top.
 * @param {number} width Width.
 * @return {Element} Shape.
 */
export function textLine( x, y, width ) {
	return (
		<rect
			x={ x }
			y={ y }
			width={ width }
			height="1.5"
			rx="0.75"
			fill="currentColor"
		/>
	);
}

// An "A" in a dashed card: automatic, or the same as another setting.
export const autoIcon = (
	<OptionIcon>
		{ cardOutline( { dashed: true } ) }
		<text
			x="12"
			y="15.5"
			textAnchor="middle"
			fontSize="8"
			fontWeight="600"
			fill="currentColor"
		>
			A
		</text>
	</OptionIcon>
);

/**
 * Rectangle with the given proportions, fitted inside a 20 × 16 area.
 *
 * @param {number} width  Ratio width.
 * @param {number} height Ratio height.
 * @return {Element} Icon.
 */
function ratioIcon( width, height ) {
	const scale = Math.min( 20 / width, 16 / height );
	const w = width * scale;
	const h = height * scale;

	return (
		<OptionIcon>
			<rect
				x={ ( 24 - w ) / 2 }
				y={ ( 24 - h ) / 2 }
				width={ w }
				height={ h }
				rx="1.5"
				fill="none"
				stroke="currentColor"
				strokeWidth="1.5"
			/>
		</OptionIcon>
	);
}

// Where the lines of the icon start, by the side they are aligned to.
const ALIGN_ICON_X = {
	start: () => 4,
	center: ( width ) => ( 24 - width ) / 2,
	end: ( width ) => 20 - width,
};

function alignIcon( side ) {
	return (
		<OptionIcon>
			{ [
				[ 6, 16 ],
				[ 11, 10 ],
				[ 16, 13 ],
			].map( ( [ y, width ] ) => (
				<rect
					key={ y }
					x={ ALIGN_ICON_X[ side ]( width ) }
					y={ y }
					width={ width }
					height="2"
					rx="1"
					fill="currentColor"
				/>
			) ) }
		</OptionIcon>
	);
}

function shadowIcon( level ) {
	return (
		<OptionIcon>
			{ level > 0 && (
				<rect
					x={ 5 + level }
					y={ 5 + level }
					width="14"
					height="14"
					rx="1.5"
					fill="currentColor"
					opacity={ 0.15 + level * 0.07 }
				/>
			) }
			<rect
				x="5"
				y="5"
				width="14"
				height="14"
				rx="1.5"
				fill="#fff"
				stroke="currentColor"
				strokeWidth="1.5"
			/>
		</OptionIcon>
	);
}

const MEDIUM = __( 'Medium', 'definitivo-commerce-studio' );
const AUTO = __( 'Auto', 'definitivo-commerce-studio' );
const NONE = __( 'None', 'definitivo-commerce-studio' );

export const RATIO_OPTIONS = [
	{
		value: '1:1',
		label: __( 'Square (1:1)', 'definitivo-commerce-studio' ),
		shortLabel: '1:1',
		icon: ratioIcon( 1, 1 ),
	},
	{
		value: '4:5',
		label: __( 'Portrait (4:5)', 'definitivo-commerce-studio' ),
		shortLabel: '4:5',
		icon: ratioIcon( 4, 5 ),
	},
	{
		value: '3:4',
		label: __( 'Tall (3:4)', 'definitivo-commerce-studio' ),
		shortLabel: '3:4',
		icon: ratioIcon( 3, 4 ),
	},
	{
		value: '4:3',
		label: __( 'Landscape (4:3)', 'definitivo-commerce-studio' ),
		shortLabel: '4:3',
		icon: ratioIcon( 4, 3 ),
	},
	{
		value: '16:9',
		label: __( 'Wide (16:9)', 'definitivo-commerce-studio' ),
		shortLabel: '16:9',
		icon: ratioIcon( 16, 9 ),
	},
];

export const ALIGN_OPTIONS = [
	{
		value: 'start',
		label: __( 'Start', 'definitivo-commerce-studio' ),
		icon: alignIcon( 'start' ),
	},
	{
		value: 'center',
		label: __( 'Center', 'definitivo-commerce-studio' ),
		icon: alignIcon( 'center' ),
	},
	{
		value: 'end',
		label: __( 'End', 'definitivo-commerce-studio' ),
		icon: alignIcon( 'end' ),
	},
];

// Where one element of a card sits; the first follows the content of the card.
export const ELEMENT_ALIGN_OPTIONS = [
	{ value: '', label: __( 'Card', 'definitivo-commerce-studio' ) },
	...ALIGN_OPTIONS,
];

export const SHADOW_OPTIONS = [
	{ value: 'auto', label: AUTO, icon: autoIcon },
	{ value: 'none', label: NONE, icon: shadowIcon( 0 ) },
	{
		value: 'subtle',
		label: __( 'Subtle', 'definitivo-commerce-studio' ),
		icon: shadowIcon( 1 ),
	},
	{ value: 'medium', label: MEDIUM, icon: shadowIcon( 2 ) },
	{
		value: 'strong',
		label: __( 'Strong', 'definitivo-commerce-studio' ),
		icon: shadowIcon( 3 ),
	},
];

export const HOVER_OPTIONS = [
	{
		value: 'zoom',
		label: __( 'Zoom image', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ cardOutline() }
				<path
					d="M9 12h6M12 9v6"
					stroke="currentColor"
					strokeWidth="1.5"
					strokeLinecap="round"
				/>
			</OptionIcon>
		),
	},
	{
		value: 'lift',
		label: __( 'Lift card', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="5"
					y="3"
					width="14"
					height="13"
					rx="1.5"
					fill="none"
					stroke="currentColor"
					strokeWidth="1.5"
				/>
				<path
					d="M8 20h8"
					stroke="currentColor"
					strokeWidth="1.5"
					strokeLinecap="round"
					opacity="0.4"
				/>
			</OptionIcon>
		),
	},
	{
		value: 'none',
		label: NONE,
		icon: <OptionIcon>{ cardOutline() }</OptionIcon>,
	},
];

export const FIT_OPTIONS = [
	{
		value: 'cover',
		label: __( 'Fill', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="4"
					y="5"
					width="16"
					height="14"
					rx="1.5"
					fill="currentColor"
					opacity="0.45"
				/>
			</OptionIcon>
		),
	},
	{
		value: 'contain',
		label: __( 'Fit', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="4"
					y="5"
					width="16"
					height="14"
					rx="1.5"
					fill="none"
					stroke="currentColor"
					strokeWidth="1.5"
				/>
				<rect
					x="8.5"
					y="7"
					width="7"
					height="10"
					fill="currentColor"
					opacity="0.45"
				/>
			</OptionIcon>
		),
	},
];

export const BUTTON_STYLE_OPTIONS = [
	{
		value: 'accent',
		label: __( 'Accent', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="2"
					y="7"
					width="20"
					height="10"
					rx="5"
					fill="currentColor"
				/>
			</OptionIcon>
		),
	},
	{
		value: 'theme',
		label: __( 'Theme', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="3"
					y="8"
					width="18"
					height="8"
					rx="2"
					fill="currentColor"
				/>
			</OptionIcon>
		),
	},
	{
		value: 'outline',
		label: __( 'Outline', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<rect
					x="3.75"
					y="8.75"
					width="16.5"
					height="6.5"
					rx="2"
					fill="none"
					stroke="currentColor"
					strokeWidth="1.5"
				/>
			</OptionIcon>
		),
	},
	{
		value: 'link',
		label: __( 'Link', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				<path
					d="M5 15h14"
					stroke="currentColor"
					strokeWidth="1.5"
					strokeLinecap="round"
				/>
				<path
					d="M6 11h12"
					stroke="currentColor"
					strokeWidth="2.5"
					strokeLinecap="round"
				/>
			</OptionIcon>
		),
	},
];

export const BUTTON_WIDTH_OPTIONS = [
	{
		value: 'auto',
		label: AUTO,
		icon: (
			<OptionIcon>
				{ cardOutline() }
				<rect
					x="7"
					y="13"
					width="6"
					height="3"
					rx="1"
					fill="currentColor"
				/>
			</OptionIcon>
		),
	},
	{
		value: 'full',
		label: __( 'Full width', 'definitivo-commerce-studio' ),
		icon: (
			<OptionIcon>
				{ cardOutline() }
				<rect
					x="7"
					y="13"
					width="10"
					height="3"
					rx="1"
					fill="currentColor"
				/>
			</OptionIcon>
		),
	},
];

/**
 * Options preceded by one that keeps another setting's value, stored as an
 * empty string.
 *
 * @param {Object[]} options    Options.
 * @param {string}   label      Label of the extra option.
 * @param {string}   shortLabel Short label shown on the picker.
 * @return {Object[]} Options.
 */
export function withInheritOption( options, label, shortLabel ) {
	return [ { value: '', label, shortLabel, icon: autoIcon }, ...options ];
}
