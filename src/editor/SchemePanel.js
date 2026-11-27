import { PanelBody } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import VisualOptionControl from './VisualOptionControl';

const drawing = ( isDark ) => (
	<svg
		xmlns="http://www.w3.org/2000/svg"
		width="24"
		height="24"
		viewBox="0 0 24 24"
		aria-hidden="true"
		focusable="false"
	>
		<rect
			x="3.5"
			y="5.5"
			width="17"
			height="13"
			rx="2.5"
			fill={ isDark ? 'currentColor' : 'none' }
			stroke="currentColor"
		/>
		<path
			d="M7 10h7M7 13.5h4.5"
			fill="none"
			stroke={ isDark ? '#fff' : 'currentColor' }
			strokeWidth="1.5"
			strokeLinecap="round"
		/>
	</svg>
);

/**
 * The panel of the color scheme every block has: light, which is the theme as
 * it is, or dark, a dark background with a light text and a light accent. One
 * choice turns every element that has no color of its own; a color chosen for
 * the block or for an element still wins. The server reads the same attribute
 * (Scheme).
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @return {Object} The panel.
 */
export default function SchemePanel( { attributes, setAttributes } ) {
	return (
		<PanelBody
			title={ __( 'Color scheme', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<VisualOptionControl
				className="wpdefcs-panel-field"
				label={ __( 'Color scheme', 'definitivo-commerce-studio' ) }
				value={ 'dark' === attributes.colorScheme ? 'dark' : 'light' }
				options={ [
					{
						value: 'light',
						label: __( 'Light', 'definitivo-commerce-studio' ),
						icon: drawing( false ),
					},
					{
						value: 'dark',
						label: __( 'Dark', 'definitivo-commerce-studio' ),
						icon: drawing( true ),
					},
				] }
				onChange={ ( colorScheme ) => setAttributes( { colorScheme } ) }
			/>
			<p className="components-base-control__help">
				{ __(
					'Dark gives the block a dark background, a light text and a light accent, for a dark band in the page or a dark color over the background image. The colors you chose for the block or for an element are kept.',
					'definitivo-commerce-studio'
				) }
			</p>
		</PanelBody>
	);
}
