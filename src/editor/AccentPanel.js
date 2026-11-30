/**
 * "General colors" panel of the Styles tab of the lists of products: the
 * accent, which colors what has no color of its own.
 */
import { __ } from '@wordpress/i18n';

/**
 * @param {Object} props
 * @param {Object} props.controls From useDesignControls().
 */
export default function AccentPanel( { controls } ) {
	const { panel, colorList, help, toggle } = controls;

	return panel(
		__( 'General colors', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'showGlow',
				__( 'Soft light at the top', 'definitivo-commerce-studio' ),
				__(
					'A light of the accent color at the top of the block. Turned off, the background is one flat color, with no seam under a title or inside a column.',
					'definitivo-commerce-studio'
				)
			) }
			{ colorList( [
				[ 'accentColor', __( 'Accent', 'definitivo-commerce-studio' ) ],
			] ) }
			{ help(
				__(
					'A color left empty follows the theme. The accent colors the label, the highlighted words, the price of an offer, the badges and the button, until an element has a color of its own.',
					'definitivo-commerce-studio'
				)
			) }
		</>
	);
}
