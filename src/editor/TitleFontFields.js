/**
 * The font and the weight of the title of a block: the attributes `titleFont`
 * (the slug of one of the fonts of the site) and `titleWeight`.
 */
import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import FontField from './FontField';

const WEIGHTS = [ '400', '500', '600', '700', '800', '900' ];

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @return {Object} The two fields.
 */
export default function TitleFontFields( { attributes, setAttributes } ) {
	return (
		<>
			<FontField
				attributes={ attributes }
				setAttributes={ setAttributes }
				name="titleFont"
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Weight', 'definitivo-commerce-studio' ) }
				value={ attributes.titleWeight ?? '' }
				options={ [
					{
						value: '',
						label: __(
							'The one of the block',
							'definitivo-commerce-studio'
						),
					},
					...WEIGHTS.map( ( weight ) => ( {
						value: weight,
						label: weight,
					} ) ),
				] }
				onChange={ ( titleWeight ) => setAttributes( { titleWeight } ) }
			/>
		</>
	);
}
