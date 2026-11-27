/**
 * Product Scrolling icon: a row of product cards, the outer ones cut off by
 * the edges. Drawn on the 24 × 24 grid used by WordPress block icons.
 */
const cards = [
	[ -3, 5, 5 ],
	[ 4, 3.5, 8 ],
	[ 15, 5, 5 ],
];

const productScrollingIcon = (
	<svg
		xmlns="http://www.w3.org/2000/svg"
		viewBox="0 0 24 24"
		width="24"
		height="24"
		aria-hidden="true"
		focusable="false"
	>
		{ cards.map( ( [ x, y, width ] ) => (
			<g key={ x }>
				<rect x={ x } y={ y } width={ width } height="9" rx="1.25" />
				<rect
					x={ x }
					y={ y + 10.5 }
					width={ width * 0.7 }
					height="1.5"
					rx="0.75"
				/>
			</g>
		) ) }
	</svg>
);

export default productScrollingIcon;
