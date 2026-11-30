import { PanelBody } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { useDesignControls } from './design-controls';

/**
 * The panel of the room around the content of a block (Design\Spacing on the
 * server): the room above and below it, and the room at its sides. Each is a
 * length or a spacing of the theme; empty keeps the room of the block, which
 * follows the width of the screen, and zero takes it away.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes: paddingY and paddingX.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {string}                    [props.help]        What to say under the fields, in the place
 *                                                        of what the panel says.
 */
export default function SpacingPanel( { attributes, setAttributes, help } ) {
	const {
		length,
		help: say,
		presets,
	} = useDesignControls( attributes, setAttributes );

	return (
		<PanelBody
			title={ __( 'Spacing', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			{ length(
				'paddingY',
				__(
					'Space above and below the content',
					'definitivo-commerce-studio'
				),
				presets.spacing
			) }
			{ length(
				'paddingX',
				__(
					'Space at the sides of the content',
					'definitivo-commerce-studio'
				),
				presets.spacing
			) }
			{ say(
				help ??
					__(
						'Empty keeps the room of the block, which follows the width of the screen. Zero takes it away.',
						'definitivo-commerce-studio'
					)
			) }
		</PanelBody>
	);
}
