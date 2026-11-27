import { PanelBody } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { BlockWidthField, ContentWidthField } from './WidthFields';

/**
 * The panel of the widths every block has: the width of the block and the
 * width of its content.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @return {Object} The panel.
 */
export default function WidthPanel( { attributes, setAttributes } ) {
	return (
		<PanelBody
			title={ __( 'Width', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<div className="wpdefcs-width-fields">
				<BlockWidthField
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<ContentWidthField
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</div>
		</PanelBody>
	);
}
