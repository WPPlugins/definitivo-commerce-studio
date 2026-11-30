/**
 * The screen of the plugin in the dashboard. Its first tab is the library of
 * landing pages, the same list and preview the editor has in a window, where
 * using a page creates a new page with it and opens that page in the editor.
 * The other tabs present the sections and the blocks of the plugin.
 */
import apiFetch from '@wordpress/api-fetch';
import { Button, Notice } from '@wordpress/components';
import { createRoot, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

import Library from './Library';
import { getSettings } from './patterns';
import { BlockList, SectionGallery } from './Showroom';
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
 * The tabs of the screen: a tab with nothing to show is left out.
 *
 * @return {Object[]} Name and label of each.
 */
function getTabs() {
	const { sections = [], blocks = [], catalog = {} } = getSettings();

	return [
		{
			name: 'pages',
			label: __( 'Landing pages', 'definitivo-commerce-studio' ),
		},
		// The sections of the paid plugin are listed once their list is on:
		// until then the tab is where it is turned on.
		( sections.length > 0 || catalog.connectUrl ) && {
			name: 'sections',
			label: sprintf(
				/* translators: %d: number of sections. */
				__( 'Sections (%d)', 'definitivo-commerce-studio' ),
				sections.length
			),
		},
		blocks.length > 0 && {
			name: 'blocks',
			label: sprintf(
				/* translators: %d: number of blocks. */
				__( 'Blocks (%d)', 'definitivo-commerce-studio' ),
				blocks.length
			),
		},
	].filter( Boolean );
}

const TABS = getTabs();

/**
 * The screen: the tabs, the library, and what went wrong when a page could
 * not be created.
 *
 * @return {Object} The screen.
 */
function LibraryScreen() {
	const [ isBusy, setIsBusy ] = useState( false );
	const [ error, setError ] = useState( '' );
	const [ tab, setTab ] = useState( 'pages' );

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
				{ TABS.length > 1 && (
					<div
						className="wpdefcs-library__tabs"
						role="group"
						aria-label={ __(
							'What to see',
							'definitivo-commerce-studio'
						) }
					>
						{ TABS.map( ( item ) => (
							<Button
								key={ item.name }
								className="wpdefcs-library__tab"
								aria-current={
									item.name === tab ? 'true' : undefined
								}
								onClick={ () => setTab( item.name ) }
							>
								{ item.label }
							</Button>
						) ) }
					</div>
				) }
				{ 'pages' === tab && (
					<Library
						actions={ ACTIONS }
						isBusy={ isBusy }
						onUse={ create }
					/>
				) }
				{ 'sections' === tab && <SectionGallery /> }
				{ 'blocks' === tab && <BlockList /> }
			</div>
		</>
	);
}

const root = document.getElementById( 'wpdefcs-library-root' );

if ( root ) {
	createRoot( root ).render( <LibraryScreen /> );
}
