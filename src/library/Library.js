import { Button, Notice, SearchControl, Spinner } from '@wordpress/components';
import apiFetch from '@wordpress/api-fetch';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { useEffect, useMemo, useRef, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';

import ProductChoice from './ProductChoice';
import TemplateStep from './TemplateStep';
import { isTemplate } from './templates';
import {
	applyProduct,
	filterPages,
	getKind,
	getMissingParts,
	getProductNeeds,
	getLandingPages,
	getPreviewUrl,
	getSettings,
	getTopics,
	groupVariants,
	asksForProduct,
} from './patterns';

// What a product may be missing for a landing page, as the library says it.
const MISSING_LABELS = {
	highlights: __(
		'Highlights (the Commerce Studio tab of the product)',
		'definitivo-commerce-studio'
	),
	questions: __(
		'Questions and answers (the Commerce Studio tab of the product)',
		'definitivo-commerce-studio'
	),
	reviews: __( 'Reviews of buyers', 'definitivo-commerce-studio' ),
	specifications: __(
		'Enough attributes, weight or dimensions for the technical sheet',
		'definitivo-commerce-studio'
	),
	gallery: __( 'Photos in its gallery', 'definitivo-commerce-studio' ),
};

// What can be done with a template of the store, wherever the library is.
const TEMPLATE_ACTIONS = [
	{
		mode: 'template',
		variant: 'primary',
		label: __( 'Use this template', 'definitivo-commerce-studio' ),
	},
];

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

// What the large preview of a page that reads a product shows.
const VIEWS = [
	{
		name: 'designed',
		label: __( 'As designed', 'definitivo-commerce-studio' ),
	},
	{
		name: 'live',
		label: __( 'With my product', 'definitivo-commerce-studio' ),
	},
];

/**
 * @param {Object} page A landing page.
 * @return {boolean} Whether the page is shown by its picture, as it was
 * designed: one this site has, that reads a product or is of a campaign, and
 * came with a picture. Drawn live, either would show the products of this
 * store, or none, and not the page that was made.
 */
function hasDesignedPicture( page ) {
	return (
		! page.isLocked &&
		// One not brought yet has only its picture: there is nothing to
		// change to.
		! page.isRemote &&
		( !! page.readsProduct || !! page.isCampaign ) &&
		!! page.image
	);
}

/**
 * The preview of a landing page: the page the site draws for it, live, or a
 * picture of it when the page is of the paid tier and this site does not have
 * it.
 *
 * @param {Object}  props
 * @param {Object}  props.page      The landing page.
 * @param {boolean} props.isThumb   Whether it is the small one of the list,
 *                                  which is only looked at.
 * @param {boolean} props.asPicture Whether the picture of the page as it was
 *                                  designed is shown, not the live preview.
 * @param {number}  props.productId The product chosen for the live preview,
 *                                  or 0 for the one the site picks.
 * @return {Object} The frame.
 */
export function Preview( {
	page,
	isThumb = false,
	asPicture = false,
	productId = 0,
} ) {
	// A page this site does not have is shown by its picture, and so are one
	// of the templates server not brought yet and one that reads a product,
	// when it is shown as it was designed.
	if ( page.isLocked || page.isRemote || asPicture ) {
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
		) : (
			// One that came without a picture keeps the place of it.
			<span className="wpdefcs-library__picture wpdefcs-library__picture--none">
				<svg
					viewBox="0 0 24 24"
					width="48"
					height="48"
					aria-hidden="true"
					focusable="false"
				>
					<path
						fill="currentColor"
						d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Zm.5 16a.5.5 0 0 1-.5.5H5a.5.5 0 0 1-.5-.5v-2.4l3.6-3.6 2.9 2.9 4.5-4.5 4 4V19Zm0-5.7-4-4-4.5 4.5-2.9-2.9-3.6 3.6V5a.5.5 0 0 1 .5-.5h14a.5.5 0 0 1 .5.5v8.3ZM8.5 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"
					/>
				</svg>
				{ ! isThumb && (
					<span>
						{ __(
							'This landing page has no picture yet.',
							'definitivo-commerce-studio'
						) }
					</span>
				) }
			</span>
		);
	}

	const url = getPreviewUrl( page.slug, undefined, productId );

	if ( ! url ) {
		return null;
	}

	return (
		<iframe
			className="wpdefcs-library__frame"
			src={ url }
			// The page is looked at, not used: no script runs in the frame.
			sandbox="allow-same-origin"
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
export function PaidBadge() {
	return (
		<span className="wpdefcs-library__badge">
			{ __( 'Pro', 'definitivo-commerce-studio' ) }
		</span>
	);
}

/**
 * What the library says of the landing pages of the paid plugin, whose list
 * comes from a server: an invitation to see them, with what turning the list
 * on does, or where the ones shown come from and the way to stop.
 *
 * @return {Object|null} The notice; nothing where the list cannot be turned
 *                       on or off (in the editor, or for who may not).
 */
export function CatalogNotice() {
	const { isOn, host, connectUrl, disconnectUrl } =
		getSettings().catalog ?? {};

	if ( isOn && disconnectUrl ) {
		return (
			<p className="wpdefcs-library__catalog wpdefcs-library__catalog--on">
				{ sprintf(
					/* translators: %s: address of a server, such as templates.example.com. */
					__(
						'The landing pages of the online library and the Pro ones shown here are listed by %s.',
						'definitivo-commerce-studio'
					),
					host
				) }{ ' ' }
				<a href={ disconnectUrl }>
					{ __( 'Turn it off', 'definitivo-commerce-studio' ) }
				</a>
			</p>
		);
	}

	if ( isOn || ! connectUrl ) {
		return null;
	}

	return (
		<div className="wpdefcs-library__catalog">
			<div className="wpdefcs-library__catalog-text">
				<strong>
					{ __(
						'Get more free landing pages from the online library',
						'definitivo-commerce-studio'
					) }
				</strong>
				<p>
					{ sprintf(
						/* translators: %s: address of a server, such as templates.example.com. */
						__(
							'More free landing pages, and the ones of Commerce Studio Pro, are kept on %s. Turning the online library on makes this site ask that server for their list when you open this screen, and for a landing page and its pictures when you use it. Nothing about your site or your store is sent.',
							'definitivo-commerce-studio'
						),
						host
					) }
				</p>
			</div>
			<Button variant="secondary" href={ connectUrl }>
				{ __(
					'Turn the online library on',
					'definitivo-commerce-studio'
				) }
			</Button>
		</div>
	);
}

/**
 * What a store with no products is told: the previews that read a product are
 * incomplete, and a sample product may be added, by who may add one. The
 * library is loaded again after it is, so every preview is drawn with it.
 *
 * @return {Object|null} The notice; nothing in a store that has a product.
 */
function StoreNotice() {
	const store = getSettings().store;
	const [ isAdding, setIsAdding ] = useState( false );
	const [ hasFailed, setHasFailed ] = useState( false );

	if ( ! store || store.hasProduct ) {
		return null;
	}

	const add = () => {
		setIsAdding( true );
		setHasFailed( false );
		apiFetch( { path: store.samplePath, method: 'POST' } )
			.then( () => window.location.reload() )
			.catch( () => {
				setIsAdding( false );
				setHasFailed( true );
			} );
	};

	return (
		<Notice
			className="wpdefcs-library__store-notice"
			status={ hasFailed ? 'error' : 'warning' }
			isDismissible={ false }
		>
			<p>
				{ hasFailed
					? __(
							'The sample product could not be added. Try again, or add a product of your own.',
							'definitivo-commerce-studio'
						)
					: __(
							'Your store has no products yet, so the templates that read a product are shown incomplete. Add a product to see them whole.',
							'definitivo-commerce-studio'
						) }
			</p>
			{ store.samplePath && (
				<Button
					variant="secondary"
					isBusy={ isAdding }
					disabled={ isAdding }
					accessibleWhenDisabled
					onClick={ add }
				>
					{ __(
						'Add a sample product',
						'definitivo-commerce-studio'
					) }
				</Button>
			) }
		</Notice>
	);
}

/**
 * The colors a page comes in, to choose one: a dot for each, in the color of
 * the page with a ring in the one of its accent.
 *
 * @param {Object}                 props
 * @param {Object[]}               props.pages     The page in each color.
 * @param {string}                 props.chosen    Slug of the one in view.
 * @param {(page: Object) => void} props.onChoose  Called with the page of a dot.
 * @param {boolean}                props.hasLabels Whether the name of each
 *                                                 color is written beside
 *                                                 its dot.
 * @return {Object} The dots.
 */
function Swatches( { pages, chosen, onChoose, hasLabels = false } ) {
	return (
		<div
			className={
				hasLabels
					? 'wpdefcs-library__swatches wpdefcs-library__swatches--labeled'
					: 'wpdefcs-library__swatches'
			}
			role="group"
			aria-label={ __( 'Color', 'definitivo-commerce-studio' ) }
		>
			{ pages.map( ( page ) => (
				<button
					key={ page.slug }
					type="button"
					className="wpdefcs-library__swatch"
					aria-pressed={ page.slug === chosen }
					aria-label={ hasLabels ? undefined : page.variant.label }
					title={ hasLabels ? undefined : page.variant.label }
					onClick={ () => onChoose( page ) }
				>
					<span
						className="wpdefcs-library__swatch-dot"
						aria-hidden="true"
						style={ {
							'--wpdefcs-swatch': page.variant.color || '#fff',
							'--wpdefcs-swatch-accent':
								page.variant.accent || '#0c1530',
						} }
					/>
					{ hasLabels && page.variant.label }
				</button>
			) ) }
		</div>
	);
}

/**
 * The list of landing pages: the topics, the search and a card for each page.
 * The colors of one page are one card, which shows the color chosen on it.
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
	const [ tier, setTier ] = useState( '' );
	// The color in view on each card that has more than one, by its key.
	const [ picked, setPicked ] = useState( {} );
	const shown = groupVariants( filterPages( pages, topic, search, tier ) );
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
					<div
						className="wpdefcs-library__tiers"
						role="group"
						aria-label={ __(
							'Plan',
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
							{
								name: 'free',
								label: __(
									'Free',
									'definitivo-commerce-studio'
								),
							},
							{
								name: 'pro',
								label: __(
									'PRO',
									'definitivo-commerce-studio'
								),
							},
						].map( ( item ) => (
							<Button
								key={ item.name }
								size="compact"
								variant={
									tier === item.name ? 'primary' : 'secondary'
								}
								aria-pressed={ tier === item.name }
								onClick={ () => setTier( item.name ) }
							>
								{ item.label }
							</Button>
						) ) }
					</div>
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
			<StoreNotice />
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
					{ shown.map( ( entry ) => {
						const page =
							entry.pages.find(
								( item ) =>
									item.slug ===
									( picked[ entry.key ] ?? entry.first )
							) ?? entry.pages[ 0 ];
						const hasColors = entry.pages.length > 1;

						return (
							<li
								key={ entry.key }
								className="wpdefcs-library__item"
							>
								<button
									type="button"
									className={ [
										'wpdefcs-library__card',
										page.isLocked &&
											'wpdefcs-library__card--locked',
										hasColors &&
											'wpdefcs-library__card--colors',
									]
										.filter( Boolean )
										.join( ' ' ) }
									onClick={ () => onChoose( page ) }
								>
									<span className="wpdefcs-library__thumb">
										<Preview
											key={ page.slug }
											page={ page }
											isThumb
											asPicture={ hasDesignedPicture(
												page
											) }
										/>
										{ getKind( page ) && (
											<span className="wpdefcs-library__kind">
												{ getKind( page ) }
											</span>
										) }
									</span>
									<span className="wpdefcs-library__name">
										{ hasColors ? entry.name : page.title }
										{ page.isPaid && <PaidBadge /> }
									</span>
								</button>
								{ hasColors && (
									<Swatches
										pages={ entry.pages }
										chosen={ page.slug }
										onChoose={ ( item ) =>
											setPicked( ( before ) => ( {
												...before,
												[ entry.key ]: item.slug,
											} ) )
										}
									/>
								) }
							</li>
						);
					} ) }
				</ul>
			) : (
				<p className="wpdefcs-library__none">
					{ __(
						'No landing page matches. Try other words or another kind of page.',
						'definitivo-commerce-studio'
					) }
				</p>
			) }
			<CatalogNotice />
		</div>
	);
}

/**
 * One landing page: its preview, large and at the width of each device, and
 * the buttons that use it.
 *
 * @param {Object}                    props
 * @param {Object}                    props.page      The landing page.
 * @param {Object[]}                  props.colors    The same page in each of its
 *                                                    colors, when it has more
 *                                                    than one.
 * @param {Object[]}                  props.actions   What can be done with it: mode,
 *                                                    label and variant of a button.
 * @param {boolean}                   props.isBusy    Whether an action is under way.
 * @param {() => void}                props.onBack    Goes back to the list.
 * @param {(mode: string) => void}    props.onUse     Called with the mode of the
 *                                                    button that was pressed.
 * @param {(page: Object) => void}    props.onSwitch  Called with the page in
 *                                                    the color that was chosen.
 * @param {?Object}                   props.product   The product chosen for the
 *                                                    preview: ID and title.
 * @param {(product: Object) => void} props.onProduct Called with the product
 *                                                    chosen for the preview.
 * @return {Object} The view.
 */
function PageDetails( {
	page,
	colors = [],
	actions,
	isBusy,
	onBack,
	onUse,
	onSwitch,
	product = null,
	onProduct = () => {},
} ) {
	const [ device, setDevice ] = useState( 'desktop' );
	// Whether the list of products to choose from, for the preview, is open.
	const [ isChoosing, setIsChoosing ] = useState( false );
	// A page that reads a product is shown first as it was designed, and then,
	// when asked, with a product of this store.
	const hasPicture = hasDesignedPicture( page );
	const [ view, setView ] = useState( 'designed' );
	const asPicture = hasPicture && 'designed' === view;
	// What a page this site does not have asks for, when it is not the plugin.
	const { locked, store } = getSettings();
	// What the card of the product of the preview shows: the one chosen or,
	// with none, the one the site picks, which the server names.
	const inPreview = product ?? store?.example ?? null;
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
		! page.isRemote &&
		! asPicture &&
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
				{ colors.length > 1 && (
					<Swatches
						pages={ colors }
						chosen={ page.slug }
						onChoose={ onSwitch }
						hasLabels
					/>
				) }
				{ hasPicture && ! page.isCampaign && (
					<div
						className="wpdefcs-library__devices wpdefcs-library__views"
						role="group"
						aria-label={ __(
							'What the preview shows',
							'definitivo-commerce-studio'
						) }
					>
						{ VIEWS.map( ( item ) => (
							<Button
								key={ item.name }
								size="compact"
								variant={
									view === item.name ? 'primary' : 'secondary'
								}
								aria-pressed={ view === item.name }
								onClick={ () => setView( item.name ) }
							>
								{ item.label }
							</Button>
						) ) }
					</div>
				) }
				{ hasPicture &&
					! asPicture &&
					! page.isCampaign &&
					! page.isRemote && (
						<div className="wpdefcs-library__shown">
							<div className="wpdefcs-library__shown-row">
								<span
									className="wpdefcs-library__shown-photo"
									aria-hidden="true"
								>
									{ inPreview?.image ? (
										<img src={ inPreview.image } alt="" />
									) : (
										<svg
											viewBox="0 0 24 24"
											width="22"
											height="22"
											focusable="false"
										>
											<path
												fill="none"
												stroke="currentColor"
												strokeWidth="1.6"
												strokeLinecap="round"
												strokeLinejoin="round"
												d="M6 8h12l-1 12H7L6 8Zm3 0V6.5a3 3 0 0 1 6 0V8"
											/>
										</svg>
									) }
								</span>
								<p className="wpdefcs-library__shown-text">
									<span className="wpdefcs-library__shown-label">
										{ __(
											'In the preview',
											'definitivo-commerce-studio'
										) }
									</span>
									<strong>
										{ inPreview
											? inPreview.title
											: __(
													'A product picked from your store',
													'definitivo-commerce-studio'
												) }
									</strong>
								</p>
								<Button
									className="wpdefcs-library__shown-button"
									size="compact"
									variant="secondary"
									aria-expanded={ isChoosing }
									onClick={ () =>
										setIsChoosing( ! isChoosing )
									}
								>
									{ isChoosing
										? __(
												'Close',
												'definitivo-commerce-studio'
											)
										: __(
												'Change',
												'definitivo-commerce-studio'
											) }
								</Button>
							</div>
							{ isChoosing && (
								<ProductChoice
									productId={ inPreview?.id ?? 0 }
									onChange={ ( id, chosen ) => {
										onProduct( chosen );
										setIsChoosing( false );
									} }
								/>
							) }
						</div>
					) }
				{ ! page.isLocked && ! page.isRemote && ! asPicture && (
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
							{ locked?.message ||
								__(
									'This landing page comes with Commerce Studio Pro.',
									'definitivo-commerce-studio'
								) }
						</p>
						{ locked?.url && (
							<div className="wpdefcs-library__actions">
								<Button variant="primary" href={ locked.url }>
									{ locked.label }
								</Button>
							</div>
						) }
						{ ! locked && getSettings().proUrl && (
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
						{ page.isRemote && (
							<p className="wpdefcs-library__note">
								{ __(
									'This landing page is in the online library: it is brought to your site, with its pictures, when you use it.',
									'definitivo-commerce-studio'
								) }
							</p>
						) }
						<p className="wpdefcs-library__note">
							{ asPicture &&
								! page.isCampaign &&
								__(
									'The picture shows it as it was designed, with a sample product. Choose “With my product” to see it with a product of your store.',
									'definitivo-commerce-studio'
								) }
							{ asPicture &&
								page.isCampaign &&
								__(
									'The picture shows it as it was designed, with sample products. On your page the blocks of products come empty: choose the products of each one in the editor.',
									'definitivo-commerce-studio'
								) }
							{ ! asPicture &&
								page.isRemote &&
								( page.readsProduct
									? __(
											'The picture shows it as it was designed, with a sample product. On your page it is drawn with the product you choose.',
											'definitivo-commerce-studio'
										)
									: __(
											'The picture shows it as it was designed. After it is on the page, every text, photo and color is changed in the sidebar of each block.',
											'definitivo-commerce-studio'
										) ) }
							{ ! asPicture &&
								! page.isRemote &&
								( isTemplate( page )
									? __(
											'The preview shows a product of your store. After it is used, the template is changed in the editor of the site, in Appearance.',
											'definitivo-commerce-studio'
										)
									: __(
											'The preview shows the products of your store. After it is on the page, every text, photo and color is changed in the sidebar of each block.',
											'definitivo-commerce-studio'
										) ) }
						</p>
					</>
				) }
			</div>
			<div className="wpdefcs-library__stage">
				<div
					className="wpdefcs-library__window"
					style={ {
						width: asPicture || page.isRemote ? '100%' : width,
					} }
				>
					<div className="wpdefcs-library__chrome" aria-hidden="true">
						<span />
						<span />
						<span />
					</div>
					<div
						ref={ screen }
						className={ [
							'wpdefcs-library__screen',
							page.isLocked || page.isRemote || asPicture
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
						<Preview
							page={ page }
							asPicture={ asPicture }
							productId={ product?.id ?? 0 }
						/>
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
 * @param {number}                      props.initial  The product chosen for
 *                                                     the preview, or 0.
 * @return {Object} The step.
 */
function ProductStep( { page, isBusy, onBack, onChoose, initial = 0 } ) {
	// It starts with the product chosen for the preview, when there was one.
	const [ productId, setProductId ] = useState( initial );
	// What the product chosen has, as the server says it.
	const [ summary, setSummary ] = useState( null );
	const needs = useMemo(
		() => getProductNeeds( page.content ),
		[ page.content ]
	);

	useEffect( () => {
		let isCurrent = true;

		setSummary( null );

		if ( ! productId || 0 === Object.keys( needs ).length ) {
			return undefined;
		}

		apiFetch( { path: `/wpdefcs/v1/product-content/${ productId }` } )
			.then( ( answer ) => {
				if ( isCurrent ) {
					setSummary( answer );
				}
			} )
			.catch( () => {} );

		return () => {
			isCurrent = false;
		};
	}, [ productId, needs ] );

	const missing = summary ? getMissingParts( needs, summary ) : [];

	return (
		<div className="wpdefcs-library__step">
			<div className="wpdefcs-library__step-card">
				<div className="wpdefcs-library__step-page" aria-hidden="true">
					<span className="wpdefcs-library__thumb">
						<Preview
							page={ page }
							isThumb
							asPicture={ hasDesignedPicture( page ) }
						/>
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
					<ProductChoice
						productId={ productId }
						onChange={ setProductId }
					/>
					{ missing.length > 0 && (
						<Notice status="warning" isDismissible={ false }>
							<p className="wpdefcs-library__missing-title">
								{ __(
									'This product does not have everything this page shows:',
									'definitivo-commerce-studio'
								) }
							</p>
							<ul className="wpdefcs-library__missing">
								{ missing.map( ( part ) => (
									<li key={ part }>
										{ MISSING_LABELS[ part ] ?? part }
									</li>
								) ) }
							</ul>
							<p>
								{ __(
									'The sections that show them are left out of the page until the product has them. You can go on and fill them in later.',
									'definitivo-commerce-studio'
								) }
							</p>
							{ summary?.editUrl && (
								<p>
									<a
										href={ summary.editUrl }
										target="_blank"
										rel="noopener noreferrer"
									>
										{ __(
											'Open the product in the store ↗',
											'definitivo-commerce-studio'
										) }
									</a>
								</p>
							) }
						</Notice>
					) }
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
	// Whether the content of a page is being made ready to be used.
	const [ isPreparing, setIsPreparing ] = useState( false );
	const { patterns, isLoading } = useSelect( ( select ) => {
		const core = select( coreStore );

		return {
			patterns: core.getBlockPatterns(),
			isLoading: ! core.hasFinishedResolution( 'getBlockPatterns' ),
		};
	}, [] );
	const pages = useMemo( () => getLandingPages( patterns ), [ patterns ] );
	const topics = useMemo( () => getTopics( pages ), [ pages ] );
	// The product chosen for the preview: it is kept from one page to the
	// next, and it is the one the page is first offered with when used.
	const [ shown, setShown ] = useState( null );

	if ( isLoading ) {
		return (
			<div className="wpdefcs-library__loading">
				<Spinner />
			</div>
		);
	}

	// A page may have something to do before it is used, such as bringing its
	// pictures to the media library: who has it gives the address that does it, and
	// answers with the content to use. Without an answer, the page is used as
	// it is. The product is put in the content after that.
	const use = ( page, mode, productId = 0 ) => {
		const finish = ( content ) =>
			onUse(
				{ ...page, content: applyProduct( content, productId ) },
				mode
			);
		const settings = getSettings();
		const own = settings.ownPrepare ?? {};
		// A page of this plugin that comes with pictures is made ready by
		// the plugin itself; a paid one, by the plugin that brought it.
		let path = '';

		if ( ( own.slugs ?? [] ).includes( page.slug ) ) {
			path = own.path;
		} else if ( page.isPaid ) {
			path = settings.preparePath;
		}

		if ( ! path ) {
			finish( page.content );
			return;
		}

		setIsPreparing( true );
		apiFetch( { path, method: 'POST', data: { slug: page.slug } } )
			.then( ( answer ) =>
				'string' === typeof answer?.content && answer.content
					? answer.content
					: page.content
			)
			.catch( () => page.content )
			.then( ( content ) => {
				setIsPreparing( false );
				finish( content );
			} );
	};

	// A template of the store is not put on a page: it is saved as a template
	// of the site, after it is said which products it is for.
	if ( chosen && asking && isTemplate( chosen ) ) {
		return (
			<TemplateStep
				page={ chosen }
				thumb={
					<Preview
						page={ chosen }
						isThumb
						asPicture={ hasDesignedPicture( chosen ) }
					/>
				}
				onBack={ () => setAsking( null ) }
			/>
		);
	}

	if ( chosen && asking ) {
		return (
			<ProductStep
				page={ chosen }
				isBusy={ isBusy || isPreparing }
				initial={ shown?.id ?? 0 }
				onBack={ () => setAsking( null ) }
				onChoose={ ( productId ) => use( chosen, asking, productId ) }
			/>
		);
	}

	if ( chosen ) {
		return (
			<PageDetails
				page={ chosen }
				// The same page in its other colors, to change to.
				colors={
					groupVariants( pages ).find( ( entry ) =>
						entry.pages.some(
							( item ) => item.slug === chosen.slug
						)
					)?.pages ?? []
				}
				onSwitch={ setChosen }
				product={ shown }
				onProduct={ setShown }
				actions={ isTemplate( chosen ) ? TEMPLATE_ACTIONS : actions }
				isBusy={ isBusy || isPreparing }
				onBack={ () => setChosen( null ) }
				onUse={ ( mode ) =>
					isTemplate( chosen ) || asksForProduct( chosen )
						? setAsking( mode )
						: use( chosen, mode )
				}
			/>
		);
	}

	return (
		<PageList pages={ pages } topics={ topics } onChoose={ setChosen } />
	);
}
