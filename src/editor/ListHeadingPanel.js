/**
 * "Heading" panel of the Settings tab of the Product Grid: the label, the
 * title and the text above the products.
 */
import {
	PanelBody,
	SelectControl,
	TextControl,
	TextareaControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export const HEADING_TAGS = [
	{ value: 'h2', label: __( 'Heading 2', 'definitivo-commerce-studio' ) },
	{ value: 'h3', label: __( 'Heading 3', 'definitivo-commerce-studio' ) },
	{ value: 'h4', label: __( 'Heading 4', 'definitivo-commerce-studio' ) },
	{ value: 'h5', label: __( 'Heading 5', 'definitivo-commerce-studio' ) },
	{ value: 'h6', label: __( 'Heading 6', 'definitivo-commerce-studio' ) },
	{ value: 'p', label: __( 'Paragraph', 'definitivo-commerce-studio' ) },
];

/**
 * The field of the label above the title, which both lists have.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @return {Object} The field.
 */
export function HeaderLabelField( { attributes, setAttributes } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			className="wpdefcs-panel-field"
			label={ __( 'Label', 'definitivo-commerce-studio' ) }
			help={ __(
				'A few words above the title, such as “Best sellers”.',
				'definitivo-commerce-studio'
			) }
			value={ attributes.headerLabel ?? '' }
			onChange={ ( headerLabel ) => setAttributes( { headerLabel } ) }
		/>
	);
}

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ListHeadingPanel( { attributes, setAttributes } ) {
	const set = ( name ) => ( value ) => setAttributes( { [ name ]: value } );

	return (
		<PanelBody
			title={ __( 'Heading', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<HeaderLabelField
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<TextControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Title', 'definitivo-commerce-studio' ) }
				value={ attributes.title ?? '' }
				onChange={ set( 'title' ) }
			/>
			<TextControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Words to highlight',
					'definitivo-commerce-studio'
				) }
				help={ __(
					'Words of the title, as they are written in it, that take the accent color.',
					'definitivo-commerce-studio'
				) }
				value={ attributes.titleHighlight ?? '' }
				onChange={ set( 'titleHighlight' ) }
			/>
			<TextareaControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Text', 'definitivo-commerce-studio' ) }
				rows={ 3 }
				value={ attributes.subtitle ?? '' }
				onChange={ set( 'subtitle' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Title level', 'definitivo-commerce-studio' ) }
				value={ attributes.headingTag }
				options={ HEADING_TAGS }
				onChange={ set( 'headingTag' ) }
			/>
		</PanelBody>
	);
}
