import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useMemo, useRef, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import { getPlace, toPlace } from '../hotspots/content';
import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import metadata from './block.json';
import ContentPanels from './components/ContentPanels';
import StylePanels from './components/StylePanels';
import { getTags, hasContent } from './content';

const ROOT = 'wpdefcs-image-tags';

// How far, in pixels, a pointer moves before a press on a tag is a drag.
const DRAG_START = 4;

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
 * The editor of the Tagged Image block. The canvas is a preview of the block,
 * which is the HTML of the server, and the sidebar is where the tags are
 * written, as in the other blocks. One thing is done on the canvas: a tag, or
 * the seal, is dragged to its place on the photo, and a press on a tag
 * chooses it, which opens its fields in the sidebar. The same is done in the
 * sidebar with the keyboard.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {boolean}                   props.isSelected    Whether the block is selected.
 */
export default function Edit( { attributes, setAttributes, isSelected } ) {
	const [ selected, setSelected ] = useState( 0 );
	const drag = useRef( null );
	const previewAttributes = useMemo(
		() => getPreviewAttributes( attributes ),
		[ attributes ]
	);
	const tags = getTags( attributes );

	const onPointerDown = ( event ) => {
		const piece = event.target?.closest?.( '[data-place]' );
		const canvas = piece?.closest( `.${ ROOT }__canvas` );

		if ( ! piece || ! canvas || 0 !== event.button ) {
			return;
		}

		drag.current = {
			place: piece.dataset.place,
			piece,
			canvas,
			startX: event.clientX,
			startY: event.clientY,
			moved: null,
		};
		event.currentTarget.setPointerCapture?.( event.pointerId );
		event.preventDefault();
	};

	const onPointerMove = ( event ) => {
		const current = drag.current;

		if ( ! current ) {
			return;
		}

		if (
			! current.moved &&
			Math.hypot(
				event.clientX - current.startX,
				event.clientY - current.startY
			) < DRAG_START
		) {
			return;
		}

		// The piece follows the pointer in the preview as it will be drawn: a
		// tag of the right half of the photo ends at the pointer, and grows to
		// the left. The block gets its new place when it is dropped.
		current.moved = getPlace(
			event.clientX,
			event.clientY,
			current.canvas.getBoundingClientRect()
		);

		const atEnd = 'seal' !== current.place && current.moved.x > 50;

		current.piece.style.left = atEnd ? 'auto' : `${ current.moved.x }%`;
		current.piece.style.right = atEnd
			? `${ 100 - current.moved.x }%`
			: 'auto';
		current.piece.style.top = `${ current.moved.y }%`;
		current.piece.classList.add( 'is-dragged' );
	};

	const onPointerUp = ( event ) => {
		const current = drag.current;

		if ( ! current ) {
			return;
		}

		drag.current = null;
		event.currentTarget.releasePointerCapture?.( event.pointerId );
		current.piece.classList.remove( 'is-dragged' );

		const place = current.moved
			? { x: toPlace( current.moved.x ), y: toPlace( current.moved.y ) }
			: null;

		if ( 'seal' === current.place ) {
			setSelected( -1 );

			if ( place ) {
				setAttributes( { seal: { ...attributes.seal, ...place } } );
			}

			return;
		}

		setSelected( Number( current.place ) );

		if ( place ) {
			setAttributes( {
				tags: tags.map( ( tag, at ) =>
					at === Number( current.place ) ? { ...tag, ...place } : tag
				),
			} );
		}
	};

	const blockProps = useBlockProps( {
		className: `${ ROOT }-editor`,
		...PREVIEW_NAVIGATION_PROPS,
	} );
	const canDrag = tags.length > 0 || !! attributes.seal?.show;

	return (
		<>
			<InspectorControls>
				<ContentPanels
					attributes={ attributes }
					setAttributes={ setAttributes }
					selected={ selected }
					onSelect={ setSelected }
				/>
			</InspectorControls>

			<InspectorControls group="styles">
				<StylePanels
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>

			<div { ...blockProps }>
				{ hasContent( attributes ) ? (
					// The preview takes the presses on its tags; the same can be
					// done in the sidebar, with the keyboard.

					<div
						className={ `${ ROOT }-editor__preview` }
						onPointerDown={ onPointerDown }
						onPointerMove={ onPointerMove }
						onPointerUp={ onPointerUp }
						onPointerCancel={ onPointerUp }
					>
						<ServerSideRender
							block={ metadata.name }
							attributes={ previewAttributes }
							httpMethod="POST"
							LoadingResponsePlaceholder={ KeepPreview }
						/>
					</div>
				) : (
					<div className={ `${ ROOT }-empty` }>
						<div
							className={ `${ ROOT }-empty__photo` }
							aria-hidden="true"
						>
							<span />
							<span />
							<span />
						</div>
						<p className={ `${ ROOT }-empty__hint` }>
							<strong>
								{ __(
									'Tagged Image',
									'definitivo-commerce-studio'
								) }
							</strong>
							{ __(
								'Choose the photo and write the tags in the settings sidebar.',
								'definitivo-commerce-studio'
							) }
						</p>
					</div>
				) }
				{ isSelected && canDrag && hasContent( attributes ) && (
					<p className={ `${ ROOT }-editor__hint` }>
						{ __(
							'Drag a tag, or the seal, to its place on the photo. Press a tag to edit it in the sidebar.',
							'definitivo-commerce-studio'
						) }
					</p>
				) }
			</div>
		</>
	);
}
