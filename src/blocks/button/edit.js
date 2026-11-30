import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useMemo } from '@wordpress/element';
import ServerSideRender from '@wordpress/server-side-render';

import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import metadata from './block.json';
import ContentPanels from './components/ContentPanels';
import StylePanels from './components/StylePanels';

/**
 * What the server gets to draw the preview: the margin, the class and the
 * anchor stay out, because the wrapper of the editor already has them and the
 * preview would have them twice.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} The attributes of the preview.
 */
export function getPreviewAttributes( attributes ) {
	const { className, anchor, style, ...rest } = attributes;

	return rest;
}

// While a new preview comes, the last one stays, with no spinner over it.
function KeepPreview( { children } ) {
	return <>{ children }</>;
}

/**
 * The editor of the Button block: the canvas is a preview of the button,
 * which is the HTML of the server and is not edited, and the sidebar is where
 * its text, where it leads and its looks are said. A button with nothing to
 * show says, in its place, what is missing.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: `wpdefcs-button-editor${
			attributes.fullWidth ? ' wpdefcs-button-editor--full' : ''
		}`,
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
				<ServerSideRender
					block={ metadata.name }
					attributes={ previewAttributes }
					httpMethod="POST"
					LoadingResponsePlaceholder={ KeepPreview }
				/>
			</div>
		</>
	);
}
