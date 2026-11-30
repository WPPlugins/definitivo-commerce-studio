import { ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * The switch of the soft light of the accent a block draws at its top. Turned
 * off, the background of the block is one flat color: for a block placed
 * under a title of the page or inside a column, where the light would show
 * as a seam.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Called with what changed.
 * @return {Object} The field.
 */
export default function GlowField( { attributes, setAttributes } ) {
	return (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ __(
				'Soft light at the top',
				'definitivo-commerce-studio'
			) }
			help={ __(
				'A light of the accent color at the top of the block. Turned off, the background is one flat color, with no seam under a title or inside a column.',
				'definitivo-commerce-studio'
			) }
			checked={ false !== attributes.showGlow }
			onChange={ ( showGlow ) => setAttributes( { showGlow } ) }
		/>
	);
}
