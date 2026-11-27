import { __ } from '@wordpress/i18n';

import ButtonControls from '../../../../editor/ButtonControls';
import {
	BUTTON_STYLE_OPTIONS,
	BUTTON_WIDTH_OPTIONS,
	ELEMENT_ALIGN_OPTIONS,
} from '../../../../editor/design-options';
import {
	ALIGNMENT,
	BACKGROUND,
	BORDER,
	TEXT,
	THEME,
} from '../../../../editor/labels';

const COLOR_LABELS = {
	text: TEXT,
	background: BACKGROUND,
	border: BORDER,
	hoverText: __( 'Text on hover', 'definitivo-commerce-studio' ),
	hoverBackground: __( 'Background on hover', 'definitivo-commerce-studio' ),
};

/**
 * The products' call to action, and the "Load more" button.
 *
 * @param {Object} props
 * @param {Object} props.attributes Block attributes.
 * @param {Object} props.controls   From useDesignControls().
 */
export default function ButtonPanel( { attributes, controls } ) {
	const { panel, toggle, help } = controls;

	return panel(
		__( 'Button', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'showButton',
				__( 'Show button', 'definitivo-commerce-studio' )
			) }
			{ attributes.showButton &&
				toggle(
					'quickBuy',
					__(
						'Quick buy for variable products',
						'definitivo-commerce-studio'
					),
					__(
						'The button opens a window to choose the options and add to the cart without leaving the page. Other products keep their link.',
						'definitivo-commerce-studio'
					)
				) }
			{ help(
				__(
					'Buttons follow the theme’s design until you change them here. These options also apply to the “Load more” button.',
					'definitivo-commerce-studio'
				)
			) }
			<ButtonControls
				controls={ controls }
				prefix="button"
				styleOptions={ BUTTON_STYLE_OPTIONS }
				widthOptions={ BUTTON_WIDTH_OPTIONS }
				isLink={ 'link' === attributes.buttonStyle }
				emptyLabel={ THEME }
				colorLabels={ COLOR_LABELS }
			/>
			{ controls.option(
				'buttonAlign',
				ALIGNMENT,
				ELEMENT_ALIGN_OPTIONS
			) }
		</>
	);
}
