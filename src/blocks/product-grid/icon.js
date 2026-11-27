/**
 * Product Grid icon: three product cards of a grid and, in the place of the
 * fourth, a price tag, which is what tells it from a grid of photos. Drawn on
 * the 24 × 24 grid used by WordPress block icons.
 */
const cards = [
	[ 3, 3 ],
	[ 13, 3 ],
	[ 3, 13 ],
];

const productGridIcon = (
	<svg
		xmlns="http://www.w3.org/2000/svg"
		viewBox="0 0 24 24"
		width="24"
		height="24"
		aria-hidden="true"
		focusable="false"
	>
		{ cards.map( ( [ x, y ] ) => (
			<rect
				key={ `${ x }-${ y }` }
				x={ x }
				y={ y }
				width="8"
				height="8"
				rx="1.5"
			/>
		) ) }
		<path
			d="M13.9 12.5h3.6c.4 0 .8.16 1.06.44l2.5 2.5c.59.59.59 1.54 0 2.12l-3 3c-.58.59-1.53.59-2.12 0l-2.5-2.5a1.5 1.5 0 0 1-.44-1.06v-3.6c0-.5.4-.9.9-.9Zm1.6 2a1 1 0 1 0 0 2 1 1 0 0 0 0-2Z"
			fillRule="evenodd"
		/>
	</svg>
);

export default productGridIcon;
