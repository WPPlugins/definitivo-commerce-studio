/**
 * A drawing of the layout for the gallery: the product beside the text, on the
 * side of the image (the Launch). It uses the layout's own values, and never
 * the theme's.
 */
const WIDTH = 120;
const HEIGHT = 76;

// The lines of the text: a label, a title, two lines and a button.
function Text( { x, y, width } ) {
	return (
		<g fill="currentColor">
			<rect
				x={ x }
				y={ y }
				width={ width * 0.35 }
				height="2.5"
				rx="1"
				opacity="0.6"
			/>
			<rect
				x={ x }
				y={ y + 6 }
				width={ width * 0.8 }
				height="5"
				rx="1.5"
			/>
			<rect
				x={ x }
				y={ y + 15 }
				width={ width * 0.7 }
				height="2.5"
				rx="1"
				opacity="0.5"
			/>
			<rect
				x={ x }
				y={ y + 20 }
				width={ width * 0.55 }
				height="2.5"
				rx="1"
				opacity="0.5"
			/>
			<rect
				x={ x }
				y={ y + 28 }
				width={ width * 0.4 }
				height="7"
				rx="2"
			/>
		</g>
	);
}

// The product, as a bottle on the media.
function Product( { x, y, width, height } ) {
	return (
		<g fill="currentColor">
			<rect
				x={ x + width * 0.3 }
				y={ y }
				width={ width * 0.4 }
				height={ height * 0.18 }
				rx="1.5"
				opacity="0.55"
			/>
			<rect
				x={ x + width * 0.18 }
				y={ y + height * 0.2 }
				width={ width * 0.64 }
				height={ height * 0.8 }
				rx="4"
				opacity="0.7"
			/>
		</g>
	);
}

function Drawing( { design } ) {
	const imageAtStart = 'start' === design.imageSide;
	const mediaWidth = 52;
	const textWidth = 46;

	const textX = imageAtStart ? mediaWidth + 12 : 8;
	const mediaX = imageAtStart ? 6 : WIDTH - mediaWidth - 6;

	return (
		<>
			<rect
				x={ mediaX }
				y="6"
				width={ mediaWidth }
				height={ HEIGHT - 12 }
				rx="3"
				fill="currentColor"
				opacity="0.22"
			/>
			<Product
				x={ mediaX + 6 }
				y={ 10 }
				width={ mediaWidth - 12 }
				height={ HEIGHT - 20 }
			/>
			<Text x={ textX } y={ 20 } width={ textWidth } />
		</>
	);
}

/**
 * @param {Object} props
 * @param {Object} props.design Values of the layout (getLayoutValues()).
 */
export default function HeroThumbnail( { design } ) {
	return (
		<svg
			className="wpdefcs-hero-thumbnail"
			viewBox={ `0 0 ${ WIDTH } ${ HEIGHT }` }
			width="100%"
			aria-hidden="true"
			focusable="false"
		>
			<Drawing design={ design } />
		</svg>
	);
}
