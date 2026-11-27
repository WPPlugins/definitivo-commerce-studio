/**
 * The theme's text and background colors, as the editor's canvas draws them.
 *
 * The canvas can be an iframe, so they are read from the document that holds the
 * block, not from the one that holds the panels.
 */
import { useEffect, useState } from '@wordpress/element';

const TRANSPARENT = /^(transparent|rgba\(\s*0,\s*0,\s*0,\s*0\s*\))$/i;
const FALLBACK = { ink: 'rgb(0, 0, 0)', paper: 'rgb(255, 255, 255)' };

/**
 * @param {Document|null} doc Document of the canvas.
 * @return {{ink: string, paper: string}} The color of the text and of the page
 * as rgb(), or black and white when they cannot be read.
 */
export function readThemeColors( doc ) {
	const view = doc?.defaultView;

	if ( ! view || ! doc.body ) {
		return FALLBACK;
	}

	const body = view.getComputedStyle( doc.body );
	const page = [ doc.body, doc.documentElement ]
		.map( ( element ) => view.getComputedStyle( element ).backgroundColor )
		.find( ( color ) => color && ! TRANSPARENT.test( color.trim() ) );

	return {
		ink: body.color || FALLBACK.ink,
		paper: page || FALLBACK.paper,
	};
}

/**
 * @param {Element|null} element An element of the block, whose document is read.
 * @return {{ink: string, paper: string}} See readThemeColors().
 */
export default function useThemeColors( element ) {
	const [ colors, setColors ] = useState( FALLBACK );

	useEffect( () => {
		if ( element?.ownerDocument ) {
			setColors( readThemeColors( element.ownerDocument ) );
		}
	}, [ element ] );

	return colors;
}
