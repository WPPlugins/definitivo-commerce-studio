import { Notice, PanelBody, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * What the choice gives this block, in the words of the panel.
 *
 * @param {string} topOfPage The block's choice.
 * @param {Object} top       What the post gives each Hero.
 * @return {string} The sentence.
 */
function describePriority( topOfPage, top ) {
	if ( 'yes' === topOfPage ) {
		return __(
			'The image of this block loads first.',
			'definitivo-commerce-studio'
		);
	}

	if ( 'no' === topOfPage ) {
		return __(
			'The image of this block loads later, as the page needs.',
			'definitivo-commerce-studio'
		);
	}

	return top.first
		? __(
				'Automatic: this is the first Product Hero of the post, so its image loads first.',
				'definitivo-commerce-studio'
			)
		: __(
				'Automatic: another Product Hero comes first, so the image of this block loads later.',
				'definitivo-commerce-studio'
			);
}

/**
 * Whether the block is at the top of the page, which decides how the image
 * loads. What Automatic gives this block, and a warning when more than one
 * Hero of the post loads its image first.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {Object}                    props.top           What the post gives each Hero (top-of-page.js).
 */
export default function PerformancePanel( { attributes, setAttributes, top } ) {
	const { topOfPage } = attributes;

	return (
		<PanelBody
			title={ __( 'Performance', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __(
					'This block is at the top of the page',
					'definitivo-commerce-studio'
				) }
				help={ __(
					'At the top, the image loads first. Automatic does it for the first Product Hero of the page.',
					'definitivo-commerce-studio'
				) }
				value={ topOfPage }
				options={ [
					{
						value: 'auto',
						label: __( 'Automatic', 'definitivo-commerce-studio' ),
					},
					{
						value: 'yes',
						label: __( 'Yes', 'definitivo-commerce-studio' ),
					},
					{
						value: 'no',
						label: __( 'No', 'definitivo-commerce-studio' ),
					},
				] }
				onChange={ ( value ) => setAttributes( { topOfPage: value } ) }
			/>
			{ top && (
				<p className="wpdefcs-product-hero-panel-help">
					{ describePriority( topOfPage, top ) }
				</p>
			) }
			{ top && top.priority && top.count > 1 && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'More than one Product Hero of this post loads its image first. Choose “No” in the others, so the first one gets the priority.',
						'definitivo-commerce-studio'
					) }
				</Notice>
			) }
		</PanelBody>
	);
}
