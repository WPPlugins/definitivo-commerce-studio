/**
 * The library of landing pages in the dashboard: the same list and preview
 * the editor has in a window, where using a page creates a new page with it
 * and opens that page in the editor.
 */
import apiFetch from '@wordpress/api-fetch';
import { Notice } from '@wordpress/components';
import { createRoot, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import Library from './Library';
import { getSettings } from './patterns';
import './library.scss';

const ACTIONS = [
	{
		mode: 'create',
		variant: 'primary',
		label: __(
			'Create a page with this landing page',
			'definitivo-commerce-studio'
		),
	},
];

/**
 * The screen: the library, and what went wrong when a page could not be
 * created.
 *
 * @return {Object} The screen.
 */
function LibraryScreen() {
	const [ isBusy, setIsBusy ] = useState( false );
	const [ error, setError ] = useState( '' );

	// The page is created as a draft, with the title of the landing page, and
	// the editor opens it: nothing is published by this screen.
	const create = ( page ) => {
		setIsBusy( true );
		setError( '' );

		apiFetch( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: {
				title: page.title,
				content: page.content,
				status: 'draft',
			},
		} )
			.then( ( created ) => {
				window.location.assign(
					getSettings().editUrl.replace( '%d', String( created.id ) )
				);
			} )
			.catch( ( failure ) => {
				setIsBusy( false );
				setError(
					failure?.message ||
						__(
							'The page could not be created. Please try again.',
							'definitivo-commerce-studio'
						)
				);
			} );
	};

	return (
		<>
			{ error && (
				<Notice status="error" onRemove={ () => setError( '' ) }>
					{ error }
				</Notice>
			) }
			<div className="wpdefcs-library wpdefcs-library--screen">
				<Library
					actions={ ACTIONS }
					isBusy={ isBusy }
					onUse={ create }
				/>
			</div>
		</>
	);
}

const root = document.getElementById( 'wpdefcs-library-root' );

if ( root ) {
	createRoot( root ).render( <LibraryScreen /> );
}
