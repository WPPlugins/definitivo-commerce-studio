import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useEffect, useMemo, useRef, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import metadata from './block.json';
import ContentPanels from './components/ContentPanels';
import EmptyPreview from './components/EmptyPreview';
import StylePanels from './components/StylePanels';
import { getPlace, hasContent, withPlace } from './content';

const ROOT = 'wpdefcs-hotspots';

// How far, in pixels, a pointer moves before a press on a point is a drag.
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

/**
 * Shows a point of the block as the open one in the preview: its point on the
 * photo, its name and its panel. The preview is the HTML of the server, which
 * always has the first point open, so this is done again each time it comes.
 *
 * @param {Element} preview The preview.
 * @param {number}  place   The place of the point among the points of the
 *                          block, from 0.
 */
export function showPoint( preview, place ) {
	const tabs = [ ...preview.querySelectorAll( `.${ ROOT }__tab` ) ];

	// A point that is not drawn (it has no title) leaves the preview as it is.
	if ( ! tabs.some( ( tab ) => Number( tab.dataset.place ) === place ) ) {
		return;
	}

	tabs.forEach( ( tab ) => {
		const isOpen = Number( tab.dataset.place ) === place;

		tab.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		tab.closest( `.${ ROOT }__item` )?.classList.toggle(
			'is-active',
			isOpen
		);
	} );

	preview.querySelectorAll( `.${ ROOT }__marker` ).forEach( ( marker ) => {
		marker.classList.toggle(
			'is-active',
			Number( marker.dataset.place ) === place
		);
	} );
}

// While a new preview comes, the last one stays, with no spinner over it.
function KeepPreview( { children } ) {
	return <>{ children }</>;
}

/**
 * The editor of the Product Hotspots block. The canvas is a preview of the
 * block, which is the HTML of the server, and the sidebar is where the
 * content is written, as in the other blocks. One thing is done on the
 * canvas: a point is dragged to its place on the photo, and a press on a
 * point, or on its name, chooses it, which opens its panel in the preview and
 * its fields in the sidebar.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {boolean}                   props.isSelected    Whether the block is selected.
 */
export default function Edit( { attributes, setAttributes, isSelected } ) {
	const [ selected, setSelected ] = useState( 0 );
	const preview = useRef( null );
	const drag = useRef( null );
	const previewAttributes = useMemo(
		() => getPreviewAttributes( attributes ),
		[ attributes ]
	);
	const points = attributes.points ?? [];

	// The chosen point is the open one of the preview, each time the server
	// sends a new one.
	useEffect( () => {
		const element = preview.current;
		const Observer = element?.ownerDocument?.defaultView?.MutationObserver;

		if ( ! Observer ) {
			return undefined;
		}

		showPoint( element, selected );

		const observer = new Observer( () => showPoint( element, selected ) );

		observer.observe( element, { childList: true, subtree: true } );

		return () => observer.disconnect();
	}, [ selected ] );

	const onPointerDown = ( event ) => {
		const marker = event.target?.closest?.( `.${ ROOT }__marker` );
		const box = marker?.closest( `.${ ROOT }__photo-box` );

		if ( ! marker || ! box || 0 !== event.button ) {
			return;
		}

		drag.current = {
			place: Number( marker.dataset.place ),
			spot: marker.parentElement,
			box,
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

		// The point follows the pointer in the preview; the block gets its
		// new place when it is dropped.
		current.moved = getPlace(
			event.clientX,
			event.clientY,
			current.box.getBoundingClientRect()
		);
		current.spot.style.left = `${ current.moved.x }%`;
		current.spot.style.top = `${ current.moved.y }%`;
		current.spot.classList.add( 'is-dragged' );
	};

	const onPointerUp = ( event ) => {
		const current = drag.current;

		if ( ! current ) {
			return;
		}

		drag.current = null;
		event.currentTarget.releasePointerCapture?.( event.pointerId );
		current.spot.classList.remove( 'is-dragged' );
		setSelected( current.place );

		if ( current.moved ) {
			setAttributes( {
				points: withPlace( points, current.place, current.moved ),
			} );
		}
	};

	// A press on the name of a point chooses it.
	const onClick = ( event ) => {
		const tab = event.target?.closest?.( `.${ ROOT }__tab` );

		if ( tab ) {
			setSelected( Number( tab.dataset.place ) );
		}
	};

	const blockProps = useBlockProps( {
		className: `${ ROOT }-editor`,
		...PREVIEW_NAVIGATION_PROPS,
	} );
	const panelProps = {
		attributes,
		setAttributes,
		selected,
		onSelect: setSelected,
	};
	// The points are dragged over a photo: the one chosen, or the one that
	// came with a pattern.
	const canDrag =
		( attributes.imageId > 0 || !! attributes.sampleImage ) &&
		points.length > 0;

	return (
		<>
			<InspectorControls>
				<ContentPanels { ...panelProps } />
			</InspectorControls>

			<InspectorControls group="styles">
				<StylePanels
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>

			<div { ...blockProps }>
				{ hasContent( attributes ) ? (
					// The preview takes the presses on its points and on their
					// names; the same can be done in the sidebar, with the
					// keyboard.
					// eslint-disable-next-line jsx-a11y/click-events-have-key-events, jsx-a11y/no-static-element-interactions
					<div
						ref={ preview }
						className={ `${ ROOT }-editor__preview` }
						onPointerDown={ onPointerDown }
						onPointerMove={ onPointerMove }
						onPointerUp={ onPointerUp }
						onPointerCancel={ onPointerUp }
						onClick={ onClick }
					>
						<ServerSideRender
							block={ metadata.name }
							attributes={ previewAttributes }
							httpMethod="POST"
							LoadingResponsePlaceholder={ KeepPreview }
						/>
					</div>
				) : (
					<EmptyPreview />
				) }
				{ isSelected && canDrag && (
					<p className={ `${ ROOT }-editor__hint` }>
						{ __(
							'Drag a point to its place on the photo. Press a point, or its name, to edit it in the sidebar.',
							'definitivo-commerce-studio'
						) }
					</p>
				) }
			</div>
		</>
	);
}
