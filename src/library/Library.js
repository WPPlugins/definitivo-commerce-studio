import {
	Button,
	SearchControl,
	Spinner,
	ToggleControl,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { useEffect, useMemo, useRef, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';

import ProductPicker from '../editor/ProductPicker';
import {
	applyProduct,
	filterPages,
	getLandingPages,
	getPreviewUrl,
	getSettings,
	getTopics,
	hasProductBlocks,
} from './patterns';

// How wide the page is drawn for the preview of a computer: when the window
// has less room, the page is drawn at this width and shown smaller, so that
// what is seen is the page of a computer and not the one of a tablet.
const DESKTOP_WIDTH = 1280;

// The widths the large preview is shown at.
const DEVICES = [
	{
		name: 'desktop',
		label: __( 'Computer', 'definitivo-commerce-studio' ),
		width: '100%',
	},
	{
		name: 'tablet',
		label: __( 'Tablet', 'definitivo-commerce-studio' ),
		width: '820px',
	},
	{
		name: 'phone',
		label: __( 'Phone', 'definitivo-commerce-studio' ),
		width: '390px',
	},
];

/**
 * The preview of a landing page: the page the site draws for it, live, or a
 * picture of it when the page is of the paid tier and this site does not have
 * it.
 *
 * @param {Object}  props
 * @param {Object}  props.page    The landing page.
 * @param {boolean} props.isThumb Whether it is the small one of the list,
 *                                which is only looked at.
 * @return {Object} The frame.
 */
function Preview( { page, isThumb = false } ) {
	// A page this site does not have is shown by its picture.
	if ( page.isLocked ) {
		return page.image ? (
			<img
				className="wpdefcs-library__picture"
				src={ page.image }
				alt={
					isThumb
						? ''
						: sprintf(
								/* translators: %s: title of a landing page. */
								__(
									'Picture of the landing page %s',
									'definitivo-commerce-studio'
								),
								page.title
							)
				}
				loading="lazy"
			/>
		) : null;
	}

	const url = getPreviewUrl( page.slug );

	if ( ! url ) {
		return null;
	}

	return (
		<iframe
			className="wpdefcs-library__frame"
			src={ url }
			loading={ isThumb ? 'lazy' : undefined }
			tabIndex={ isThumb ? -1 : undefined }
			aria-hidden={ isThumb ? 'true' : undefined }
			title={ sprintf(
				/* translators: %s: title of a landing page. */
				__( 'Preview of %s', 'definitivo-commerce-studio' ),
				page.title
			) }
		/>
	);
}

/**
 * The mark of a landing page of the paid tier.
 *
 * @return {Object} The mark.
 */
function PaidBadge() {
	return (
		<span className="wpdefcs-library__badge">
			{ __( 'Pro', 'definitivo-commerce-studio' ) }
		</span>
	);
}

/**
 * The list of landing pages: the topics, the search and a card for each page.
 *
 * @param {Object}                 props
 * @param {Object[]}               props.pages    Landing pages.
 * @param {Object[]}               props.topics   Topics: name and label.
 * @param {(page: Object) => void} props.onChoose Called with the page of a card.
 * @return {Object} The list.
 */
function PageList( { pages, topics, onChoose } ) {
	const [ topic, setTopic ] = useState( '' );
	const [ search, setSearch ] = useState( '' );
	const [ onlyFree, setOnlyFree ] = useState( false );
	const shown = filterPages( pages, topic, search, onlyFree );
	const hasPaid = pages.some( ( page ) => page.isPaid );

	return (
		<div className="wpdefcs-library__list">
			<div className="wpdefcs-library__bar">
				{ topics.length > 0 && (
					<div
						className="wpdefcs-library__topics"
						role="group"
						aria-label={ __(
							'Kind of page',
							'definitivo-commerce-studio'
						) }
					>
						{ [
							{
								name: '',
								label: __(
									'All',
									'definitivo-commerce-studio'
								),
							},
							...topics,
						].map( ( item ) => (
							<Button
								key={ item.name }
								size="compact"
								variant={
									topic === item.name
										? 'primary'
										: 'secondary'
								}
								aria-pressed={ topic === item.name }
								onClick={ () => setTopic( item.name ) }
							>
								{ item.label }
							</Button>
						) ) }
					</div>
				) }
				{ hasPaid && (
					<ToggleControl
						__nextHasNoMarginBottom
						className="wpdefcs-library__free"
						label={ __(
							'Only free',
							'definitivo-commerce-studio'
						) }
						checked={ onlyFree }
						onChange={ setOnlyFree }
					/>
				) }
				<SearchControl
					__nextHasNoMarginBottom
					className="wpdefcs-library__search"
					label={ __(
						'Search landing pages',
						'definitivo-commerce-studio'
					) }
					value={ search }
					onChange={ setSearch }
				/>
			</div>
			<p className="wpdefcs-library__count" role="status">
				{ sprintf(
					/* translators: %d: number of landing pages. */
					_n(
						'%d landing page',
						'%d landing pages',
						shown.length,
						'definitivo-commerce-studio'
					),
					shown.length
				) }
			</p>
			{ shown.length > 0 ? (
				<ul className="wpdefcs-library__grid">
					{ shown.map( ( page ) => (
						<li key={ page.slug } className="wpdefcs-library__item">
							<button
								type="button"
								className={
									page.isLocked
										? 'wpdefcs-library__card wpdefcs-library__card--locked'
										: 'wpdefcs-library__card'
								}
								onClick={ () => onChoose( page ) }
							>
								<span className="wpdefcs-library__thumb">
									<Preview page={ page } isThumb />
								</span>
								<span className="wpdefcs-library__name">
									{ page.title }
									{ page.isPaid && <PaidBadge /> }
								</span>
							</button>
						</li>
					) ) }
				</ul>
			) : (
				<p className="wpdefcs-library__none">
					{ __(
						'No landing page matches. Try other words or another kind of page.',
						'definitivo-commerce-studio'
					) }
				</p>
			) }
		</div>
	);
}

/**
 * One landing page: its preview, large and at the width of each device, and
 * the buttons that use it.
 *
 * @param {Object}                 props
 * @param {Object}                 props.page    The landing page.
 * @param {Object[]}               props.actions What can be done with it: mode,
 *                                               label and variant of a button.
 * @param {boolean}                props.isBusy  Whether an action is under way.
 * @param {() => void}             props.onBack  Goes back to the list.
 * @param {(mode: string) => void} props.onUse   Called with the mode of the
 *                                               button that was pressed.
 * @return {Object} The view.
 */
function PageDetails( { page, actions, isBusy, onBack, onUse } ) {
	const [ device, setDevice ] = useState( 'desktop' );
	const width = DEVICES.find( ( item ) => item.name === device ).width;
	const screen = useRef( null );
	const [ room, setRoom ] = useState( { width: 0, height: 0 } );

	// The room the preview has, which changes with the window.
	useEffect( () => {
		const element = screen.current;

		if ( ! element || 'function' !== typeof window.ResizeObserver ) {
			return undefined;
		}

		const observer = new window.ResizeObserver( () =>
			setRoom( {
				width: element.clientWidth,
				height: element.clientHeight,
			} )
		);

		observer.observe( element );

		return () => observer.disconnect();
	}, [] );

	const scale =
		'desktop' === device &&
		! page.isLocked &&
		room.width > 0 &&
		room.width < DESKTOP_WIDTH
			? room.width / DESKTOP_WIDTH
			: 1;

	return (
		<div className="wpdefcs-library__details">
			<div className="wpdefcs-library__side">
				<Button
					className="wpdefcs-library__back"
					variant="tertiary"
					onClick={ onBack }
				>
					{ __(
						'← All landing pages',
						'definitivo-commerce-studio'
					) }
				</Button>
				<h2 className="wpdefcs-library__title">
					{ page.title }
					{ page.isPaid && <PaidBadge /> }
				</h2>
				{ page.description && (
					<p className="wpdefcs-library__description">
						{ page.description }
					</p>
				) }
				{ ! page.isLocked && (
					<div
						className="wpdefcs-library__devices"
						role="group"
						aria-label={ __(
							'Width of the preview',
							'definitivo-commerce-studio'
						) }
					>
						{ DEVICES.map( ( item ) => (
							<Button
								key={ item.name }
								size="compact"
								variant={
									device === item.name
										? 'primary'
										: 'secondary'
								}
								aria-pressed={ device === item.name }
								onClick={ () => setDevice( item.name ) }
							>
								{ item.label }
							</Button>
						) ) }
					</div>
				) }
				{ page.isLocked ? (
					<>
						<p className="wpdefcs-library__locked">
							{ __(
								'This landing page comes with Commerce Studio Pro.',
								'definitivo-commerce-studio'
							) }
						</p>
						{ getSettings().proUrl && (
							<div className="wpdefcs-library__actions">
								<Button
									variant="primary"
									href={ getSettings().proUrl }
									target="_blank"
									rel="noopener noreferrer"
								>
									{ __(
										'Get Commerce Studio Pro ↗',
										'definitivo-commerce-studio'
									) }
								</Button>
							</div>
						) }
						<p className="wpdefcs-library__note">
							{ __(
								'The picture shows the page with sample products. On your site it is drawn with the products of your store.',
								'definitivo-commerce-studio'
							) }
						</p>
					</>
				) : (
					<>
						<div className="wpdefcs-library__actions">
							{ actions.map( ( action ) => (
								<Button
									key={ action.mode }
									variant={ action.variant ?? 'secondary' }
									isBusy={ isBusy }
									disabled={ isBusy }
									onClick={ () => onUse( action.mode ) }
								>
									{ action.label }
								</Button>
							) ) }
						</div>
						<p className="wpdefcs-library__note">
							{ __(
								'The preview shows the products of your store. After it is on the page, every text, photo and color is changed in the sidebar of each block.',
								'definitivo-commerce-studio'
							) }
						</p>
					</>
				) }
			</div>
			<div className="wpdefcs-library__stage">
				<div className="wpdefcs-library__window" style={ { width } }>
					<div className="wpdefcs-library__chrome" aria-hidden="true">
						<span />
						<span />
						<span />
					</div>
					<div
						ref={ screen }
						className={ [
							'wpdefcs-library__screen',
							page.isLocked
								? 'wpdefcs-library__screen--picture'
								: '',
							scale < 1 ? 'wpdefcs-library__screen--scaled' : '',
						]
							.filter( Boolean )
							.join( ' ' ) }
						style={
							scale < 1
								? {
										'--wpdefcs-lib-scale': scale,
										'--wpdefcs-lib-frame-width': `${ DESKTOP_WIDTH }px`,
										'--wpdefcs-lib-frame-height': `${
											room.height / scale
										}px`,
									}
								: undefined
						}
					>
						<Preview page={ page } />
					</div>
				</div>
			</div>
		</div>
	);
}

/**
 * The question a landing page that shows a product asks before it is used:
 * which product the page is about. The blocks of the page that show a product
 * then show that one. It may be left for later, and the page is used as it
 * comes.
 *
 * @param {Object}                      props
 * @param {Object}                      props.page     The landing page.
 * @param {boolean}                     props.isBusy   Whether an action is under way.
 * @param {() => void}                  props.onBack   Goes back to the page.
 * @param {(productId: number) => void} props.onChoose Called with the product,
 *                                                     or 0 to leave it for later.
 * @return {Object} The step.
 */
function ProductStep( { page, isBusy, onBack, onChoose } ) {
	const [ productId, setProductId ] = useState( 0 );

	return (
		<div className="wpdefcs-library__step">
			<div className="wpdefcs-library__step-card">
				<div className="wpdefcs-library__step-page" aria-hidden="true">
					<span className="wpdefcs-library__thumb">
						<Preview page={ page } isThumb />
					</span>
					<span className="wpdefcs-library__step-name">
						{ page.title }
					</span>
				</div>
				<div className="wpdefcs-library__step-box">
					<Button
						className="wpdefcs-library__back"
						variant="tertiary"
						onClick={ onBack }
					>
						{ sprintf(
							/* translators: %s: title of a landing page. */
							__( '← Back to %s', 'definitivo-commerce-studio' ),
							page.title
						) }
					</Button>
					<p className="wpdefcs-library__eyebrow">
						{ __( 'One more step', 'definitivo-commerce-studio' ) }
					</p>
					<h2 className="wpdefcs-library__title">
						{ __(
							'Which product is this page about?',
							'definitivo-commerce-studio'
						) }
					</h2>
					<p className="wpdefcs-library__description">
						{ __(
							'The parts of the page that show a product (the top and the photos) will show the one you choose. You can change it later in each block.',
							'definitivo-commerce-studio'
						) }
					</p>
					<ProductPicker
						max={ 1 }
						productIds={ productId ? [ productId ] : [] }
						onChange={ ( ids ) => setProductId( ids[ 0 ] ?? 0 ) }
						label={ __(
							'Choose a product',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'Type to search the catalog.',
							'definitivo-commerce-studio'
						) }
					/>
					<div className="wpdefcs-library__actions">
						<Button
							variant="primary"
							disabled={ ! productId || isBusy }
							isBusy={ isBusy && !! productId }
							onClick={ () => onChoose( productId ) }
						>
							{ __(
								'Continue with this product',
								'definitivo-commerce-studio'
							) }
						</Button>
						<Button
							variant="tertiary"
							disabled={ isBusy }
							onClick={ () => onChoose( 0 ) }
						>
							{ __(
								'Decide later',
								'definitivo-commerce-studio'
							) }
						</Button>
					</div>
				</div>
			</div>
		</div>
	);
}

/**
 * The library of landing pages: the list and, for a page that is chosen, its
 * preview and the buttons to use it. The editor shows it in a window, and the
 * dashboard in a screen of its own; each says what using a page does.
 *
 * @param {Object}                               props
 * @param {Object[]}                             props.actions What can be done
 *                                                             with a page: mode,
 *                                                             label and variant.
 * @param {boolean}                              props.isBusy  Whether an action
 *                                                             is under way.
 * @param {(page: Object, mode: string) => void} props.onUse   Called with the
 *                                                             page and the mode
 *                                                             of the button.
 * @return {Object} The library.
 */
export default function Library( { actions, isBusy = false, onUse } ) {
	const [ chosen, setChosen ] = useState( null );
	// The way the page is to be used, while its product is being asked.
	const [ asking, setAsking ] = useState( null );
	const { patterns, isLoading } = useSelect( ( select ) => {
		const core = select( coreStore );

		return {
			patterns: core.getBlockPatterns(),
			isLoading: ! core.hasFinishedResolution( 'getBlockPatterns' ),
		};
	}, [] );
	const pages = useMemo( () => getLandingPages( patterns ), [ patterns ] );
	const topics = useMemo( () => getTopics( pages ), [ pages ] );

	if ( isLoading ) {
		return (
			<div className="wpdefcs-library__loading">
				<Spinner />
			</div>
		);
	}

	if ( chosen && asking ) {
		return (
			<ProductStep
				page={ chosen }
				isBusy={ isBusy }
				onBack={ () => setAsking( null ) }
				onChoose={ ( productId ) =>
					onUse(
						{
							...chosen,
							content: applyProduct( chosen.content, productId ),
						},
						asking
					)
				}
			/>
		);
	}

	if ( chosen ) {
		return (
			<PageDetails
				page={ chosen }
				actions={ actions }
				isBusy={ isBusy }
				onBack={ () => setChosen( null ) }
				onUse={ ( mode ) =>
					hasProductBlocks( chosen.content )
						? setAsking( mode )
						: onUse( chosen, mode )
				}
			/>
		);
	}

	return (
		<PageList pages={ pages } topics={ topics } onChoose={ setChosen } />
	);
}
