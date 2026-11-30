import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useMemo } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import metadata from './block.json';
import ContentPanels from './components/ContentPanels';
import StylePanels from './components/StylePanels';
import { hasContent } from './content';

/**
 * What the server gets to draw the preview: the alignment, the margin, the
 * class and the anchor stay out, because the wrapper of the editor already has
 * them and the preview would have them twice.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} The attributes of the preview.
 */
export function getPreviewAttributes( attributes ) {
	const { align, className, anchor, style, ...rest } = attributes;

	return rest;
}

// While a new preview comes, the last one stays, with no spinner over it.
function KeepPreview( { children } ) {
	return <>{ children }</>;
}

/**
 * The editor of the Product Specs block: the canvas is a preview of the
 * block, which is the HTML of the server and is not edited, and the sidebar
 * is where the content is written. A block with nothing written shows a
 * drawing of the layout in its place.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: 'wpdefcs-specs-editor',
		...PREVIEW_NAVIGATION_PROPS,
	} );
	const previewAttributes = useMemo(
		() => getPreviewAttributes( attributes ),
		[ attributes ]
	);
	const panelProps = { attributes, setAttributes };

	return (
		<>
			<InspectorControls>
				<ContentPanels { ...panelProps } />
			</InspectorControls>

			<InspectorControls group="styles">
				<StylePanels { ...panelProps } />
			</InspectorControls>

			<div { ...blockProps }>
				{ hasContent( attributes ) ? (
					<ServerSideRender
						block={ metadata.name }
						attributes={ previewAttributes }
						httpMethod="POST"
						LoadingResponsePlaceholder={ KeepPreview }
					/>
				) : (
					<div className="wpdefcs-specs-empty">
						<div
							className="wpdefcs-specs-empty__drawing"
							aria-hidden="true"
						>
							<div className="wpdefcs-specs-empty__side">
								<span />
								<span />
								<span />
							</div>
							<div className="wpdefcs-specs-empty__rows">
								{ [ 1, 2, 3, 4, 5 ].map( ( key ) => (
									<span key={ key } />
								) ) }
							</div>
						</div>
						<p className="wpdefcs-specs-empty__hint">
							<strong>
								{ __(
									'Product Specs',
									'definitivo-commerce-studio'
								) }
							</strong>
							{ __(
								'Write the title and the specifications in the settings sidebar.',
								'definitivo-commerce-studio'
							) }
						</p>
					</div>
				) }
			</div>
		</>
	);
}
