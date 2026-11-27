/**
 * The library of landing pages, in the editor of a page: a button in the top
 * bar opens a window where the landing pages of the plugin are seen and
 * chosen.
 */
import { store as blockEditorStore } from '@wordpress/block-editor';
import { parse } from '@wordpress/blocks';
import { Button, Modal } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { createPortal, useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import { layout } from '@wordpress/icons';

import Library from './Library';
import './library.scss';

// Where the button goes: the group of buttons at the end of the top bar.
const BAR = '.editor-header__settings, .edit-post-header__settings';
const SLOT = 'wpdefcs-library-slot';

/**
 * The place of the button in the top bar of the editor, which WordPress has
 * no slot for: an element of ours, put at the start of the group of buttons
 * and put back when the editor draws the bar again.
 *
 * @return {Element|null} The element, or nothing while the bar is not there.
 */
function useBarSlot() {
	const [ slot, setSlot ] = useState( null );

	useEffect( () => {
		const place = () => {
			const bar = document.querySelector( BAR );

			if ( ! bar ) {
				setSlot( null );
				return;
			}

			let element = bar.querySelector( `.${ SLOT }` );

			if ( ! element ) {
				element = document.createElement( 'div' );
				element.className = SLOT;
				bar.prepend( element );
			}

			setSlot( element );
		};
		const observer = new window.MutationObserver( place );

		place();
		observer.observe( document.body, { childList: true, subtree: true } );

		return () => observer.disconnect();
	}, [] );

	return slot;
}

/**
 * The window of the library over the editor. A page that is used goes to the
 * page being edited: in the place of what it has, or after it.
 *
 * @param {Object}     props
 * @param {() => void} props.onClose Closes the window.
 * @return {Object} The window.
 */
function LibraryWindow( { onClose } ) {
	// A page that was just created has one empty paragraph, which is nothing.
	const hasContent = useSelect(
		( select ) =>
			select( blockEditorStore )
				.getBlocks()
				.some(
					( block ) =>
						'core/paragraph' !== block.name ||
						block.attributes.content?.length > 0
				),
		[]
	);
	const { insertBlocks, resetBlocks } = useDispatch( blockEditorStore );
	const { createSuccessNotice } = useDispatch( 'core/notices' );
	const append = {
		mode: 'append',
		variant: 'primary',
		label: __(
			'Add to the end of this page',
			'definitivo-commerce-studio'
		),
	};
	const replace = {
		mode: 'replace',
		label: __(
			'Replace the content of this page',
			'definitivo-commerce-studio'
		),
	};
	const start = {
		mode: 'replace',
		variant: 'primary',
		label: __( 'Use this landing page', 'definitivo-commerce-studio' ),
	};

	const use = ( page, mode ) => {
		const blocks = parse( page.content );

		if ( 'replace' === mode ) {
			resetBlocks( blocks );
		} else {
			insertBlocks( blocks );
		}

		createSuccessNotice(
			sprintf(
				/* translators: %s: title of a landing page. */
				__( '“%s” is on the page.', 'definitivo-commerce-studio' ),
				page.title
			),
			{ type: 'snackbar' }
		);
		onClose();
	};

	return (
		<Modal
			className="wpdefcs-library"
			title={ __( 'Landing pages', 'definitivo-commerce-studio' ) }
			isFullScreen
			onRequestClose={ onClose }
		>
			<Library
				actions={ hasContent ? [ append, replace ] : [ start ] }
				onUse={ use }
			/>
		</Modal>
	);
}

/**
 * The button, and the window while it is open.
 *
 * @return {Object|null} What the plugin draws.
 */
function LibraryButton() {
	const [ isOpen, setIsOpen ] = useState( false );
	const slot = useBarSlot();

	return (
		<>
			{ slot &&
				createPortal(
					<Button
						className="wpdefcs-library-button"
						variant="primary"
						size="compact"
						icon={ layout }
						aria-haspopup="dialog"
						onClick={ () => setIsOpen( true ) }
					>
						{ __(
							'Definitivo Commerce Studio',
							'definitivo-commerce-studio'
						) }
					</Button>,
					slot
				) }
			{ isOpen && <LibraryWindow onClose={ () => setIsOpen( false ) } /> }
		</>
	);
}

// The plugins of the editor are reached through the global of WordPress.
window.wp?.plugins?.registerPlugin( 'wpdefcs-pattern-library', {
	render: LibraryButton,
} );
