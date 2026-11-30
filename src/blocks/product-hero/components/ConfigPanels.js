/**
 * The groups of the sidebar where the content of the Hero is set (decision 0017;
 * docs/design/product-hero-painel-faixa.md): Top, Text, Purchase, Trust, Lists and
 * Media. Each element has an "Show…" switch, and the fields of the element are
 * under it; the text of the product is the sample, in gray, inside the field, and
 * a field left empty uses it. A group only has the elements the layout shows.
 */
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import {
	Button,
	CheckboxControl,
	Notice,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEffect, useRef } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __, _n, sprintf } from '@wordpress/i18n';

import {
	countOn,
	getButtons,
	getElement,
	getList,
	LIMITS,
	moveItem,
	patchButton,
	patchElement,
} from '../elements';
import {
	getButtonLimit,
	getItemLimit,
	getPhotoLimit,
	getPlacement,
	getPlacements,
	getTextLimit,
	getTitleStep,
	showsElement,
} from '../layout-rules';
import useDevice from '../../../editor/use-device';
import { FocalFields } from './DeviceFields';
import IconPicker from '../../../editor/IconPicker';
import { countCharacters, getLengthNotice } from './LengthNotice';

/**
 * The help of a text: what it always says, and under it the soft notice of a
 * text longer than the layout draws well (its table; a layout with no limit for
 * the text has no notice).
 *
 * @param {string}           layout The layout.
 * @param {string}           name   The text, as the table of the layout names it.
 * @param {string}           value  What is written.
 * @param {string|undefined} help   What the field always says.
 * @return {Object|string|undefined} The help.
 */
function helpOf( layout, name, value, help ) {
	const limit = getTextLimit( layout, name );
	const notice = limit ? getLengthNotice( value, limit ) : null;

	return notice ? (
		<>
			{ help }
			{ help && ' ' }
			{ notice }
		</>
	) : (
		help
	);
}

const PRESENTATIONS = () => [
	{
		value: 'auto',
		label: __( 'Automatic', 'definitivo-commerce-studio' ),
	},
	{
		value: 'cutout',
		label: __( 'Cut out', 'definitivo-commerce-studio' ),
	},
	{ value: 'frame', label: __( 'Framed', 'definitivo-commerce-studio' ) },
];

// The Launch has one more: the photo that fills its half of the block.
const LAUNCH_PRESENTATIONS = () => [
	...PRESENTATIONS(),
	{
		value: 'fill',
		label: __( 'Fill the column', 'definitivo-commerce-studio' ),
	},
];

// The size of the image on its stage, in percent (ProductHero::IMAGE_SIZE).
const IMAGE_SIZE = { initial: 100, min: 50, max: 150, step: 5 };

/**
 * A group of the sidebar: one is open at a time, and the title says how many
 * elements of it are on.
 *
 * @param {Object}                  props
 * @param {string}                  props.id       The group.
 * @param {string}                  props.title    Its name.
 * @param {number|null}             props.count    How many elements of it are on, or null.
 * @param {string}                  props.open     The group that is open.
 * @param {number}                  props.focusSeq Counts the clicks on the preview.
 * @param {(group: string) => void} props.setOpen  Opens a group (an empty text closes).
 * @param {Object}                  props.children Its controls.
 * @return {Object} The group.
 */
function Group( {
	id,
	title,
	count = null,
	open,
	setOpen,
	focusSeq = 0,
	children,
} ) {
	const isOpen = [].concat( open ).includes( id );
	const body = useRef( null );
	const seen = useRef( focusSeq );

	// A click on the preview opens the group and takes the focus to its first
	// control; a group opened by its title keeps the focus where it was.
	useEffect( () => {
		if ( focusSeq === seen.current ) {
			return;
		}

		seen.current = focusSeq;

		if ( isOpen ) {
			body.current
				?.querySelector( 'input, select, textarea, button' )
				?.focus();
		}
	}, [ focusSeq, isOpen ] );

	return (
		<PanelBody
			title={ null === count ? title : `${ title } · ${ count }` }
			opened={ isOpen }
			onToggle={ () => setOpen( isOpen ? '' : id ) }
		>
			<div ref={ body }>{ children }</div>
		</PanelBody>
	);
}

/**
 * A line of reading about the product, in the help of a control.
 *
 * @param {Object} props
 * @param {string} props.url Where the product is edited.
 * @return {Object|null} The link.
 */
function EditProduct( { url } ) {
	return url ? (
		<Button variant="link" href={ url } target="_blank" rel="noopener">
			{ __( 'Edit product ↗', 'definitivo-commerce-studio' ) }
		</Button>
	) : null;
}

/**
 * A price the server sends as markup, as the text it is: no tags, and the code
 * of the currency symbol (&#36;) as the symbol.
 *
 * @param {string} html The price.
 * @return {string} The text.
 */
function plainPrice( html ) {
	return decodeEntities( String( html ).replace( /<[^>]*>/g, '' ) );
}

// One example of a benefit for each place of the list.
const BENEFITS = () => [
	{
		title: __( 'Noise cancelling', 'definitivo-commerce-studio' ),
		line: __( 'active', 'definitivo-commerce-studio' ),
	},
	{
		title: __( 'Up to 40 hours', 'definitivo-commerce-studio' ),
		line: __( 'of battery', 'definitivo-commerce-studio' ),
	},
	{
		title: __( 'Light design', 'definitivo-commerce-studio' ),
		line: __( 'and comfortable', 'definitivo-commerce-studio' ),
	},
];

// One example of a guarantee for each place of the list.
const EXAMPLES = () => [
	{
		title: __( 'Free shipping', 'definitivo-commerce-studio' ),
		line: __( 'all over the country', 'definitivo-commerce-studio' ),
	},
	{
		title: __( 'Easy returns', 'definitivo-commerce-studio' ),
		line: __( 'within 7 days', 'definitivo-commerce-studio' ),
	},
	{
		title: __( '1-year warranty', 'definitivo-commerce-studio' ),
		line: __( 'straight from the maker', 'definitivo-commerce-studio' ),
	},
];

const SHOW_HELP = () => ( {
	topLabel: __(
		'A short campaign word, like Flash Sale.',
		'definitivo-commerce-studio'
	),
} );

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Attributes of the Hero.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @param {Object|undefined}          props.product       What the server says of the product.
 * @param {string}                    props.open          The group that is open.
 * @param {(group: string) => void}   props.setOpen       Opens a group.
 * @param {number}                    props.focusSeq      Counts the clicks on the preview.
 * @return {Object} The groups of the content.
 */
export default function ConfigPanels( {
	attributes,
	setAttributes,
	product,
	open,
	setOpen,
	focusSeq,
} ) {
	const layout = attributes.layoutName ?? 'split';
	const shows = ( name ) => showsElement( layout, name );
	const group = { open, setOpen, focusSeq };
	const set = ( name, patch ) =>
		setAttributes( patchElement( attributes, name, patch ) );
	const label = getElement( attributes, 'topLabel' );
	const heading = getElement( attributes, 'heading' );
	const subtitle = getElement( attributes, 'subtitle' );
	const summary = getElement( attributes, 'summary' );
	const price = getElement( attributes, 'price' );
	const countdown = getElement( attributes, 'countdown' );
	const rating = getElement( attributes, 'rating' );
	const trust = getElement( attributes, 'trust' );
	const proof = getElement( attributes, 'socialProof' );
	// The layout draws some of the buttons; the others stay saved.
	const buttons = getButtons( attributes ).slice(
		0,
		getButtonLimit( layout )
	);
	const editUrl = product?.editUrl ?? '';
	const text = ( value ) => String( value ?? '' );
	const note = ( name, value, help ) => helpOf( layout, name, value, help );
	// The title that is drawn: the one written, or the name of the product.
	const longTitle = getTitleStep( layout, heading.text || product?.name ) > 1;
	const productWords = countCharacters(
		String( product?.shortDescription ?? '' )
			.replace( /<[^>]*>/g, '' )
			.trim()
	);

	return (
		<>
			{ shows( 'topLabel' ) && (
				<Group
					id="top"
					title={ __( 'Top', 'definitivo-commerce-studio' ) }
					count={ countOn( attributes, [ 'topLabel' ] ) }
					{ ...group }
				>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show badge above the title',
							'definitivo-commerce-studio'
						) }
						help={ SHOW_HELP().topLabel }
						checked={ label.show }
						onChange={ ( show ) => set( 'topLabel', { show } ) }
					/>
					{ label.show && (
						<>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Text',
									'definitivo-commerce-studio'
								) }
								placeholder={ __(
									'Flash Sale',
									'definitivo-commerce-studio'
								) }
								value={ label.text }
								help={ note(
									'topLabel',
									label.text,
									'' === text( label.text ).trim()
										? __(
												'Write the text for the badge to show.',
												'definitivo-commerce-studio'
											)
										: undefined
								) }
								onChange={ ( value ) =>
									set( 'topLabel', { text: value } )
								}
							/>
							<IconPicker
								label={ __(
									'Icon',
									'definitivo-commerce-studio'
								) }
								value={ label.icon }
								onChange={ ( icon ) =>
									set( 'topLabel', { icon } )
								}
							/>
						</>
					) }
				</Group>
			) }

			<Group
				id="text"
				title={ __( 'Text', 'definitivo-commerce-studio' ) }
				count={ countOn(
					attributes,
					[
						shows( 'subtitle' ) ? 'subtitle' : '',
						shows( 'summary' ) ? 'summary' : '',
					].filter( Boolean )
				) }
				{ ...group }
			>
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Title', 'definitivo-commerce-studio' ) }
					placeholder={ product?.name ?? '' }
					value={ heading.text }
					help={
						<>
							{ __(
								'Empty uses the product name.',
								'definitivo-commerce-studio'
							) }
							{ getTextLimit( layout, 'heading' )
								? longTitle && (
										<span className="wpdefcs-product-hero-length">
											{ ' ' }
											{ __(
												'Long title: consider a shorter name here.',
												'definitivo-commerce-studio'
											) }
										</span>
									)
								: getLengthNotice( heading.text, 50 ) }
						</>
					}
					onChange={ ( value ) => set( 'heading', { text: value } ) }
				/>
				{ shows( 'subtitle' ) && (
					<>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show subtitle',
								'definitivo-commerce-studio'
							) }
							checked={ subtitle.show }
							onChange={ ( show ) => set( 'subtitle', { show } ) }
						/>
						{ subtitle.show && (
							<TextareaControl
								__nextHasNoMarginBottom
								rows={ 2 }
								label={ __(
									'Text',
									'definitivo-commerce-studio'
								) }
								placeholder={ __(
									'A short sentence about the product',
									'definitivo-commerce-studio'
								) }
								value={ subtitle.text }
								help={ note( 'subtitle', subtitle.text ) }
								onChange={ ( value ) =>
									set( 'subtitle', { text: value } )
								}
							/>
						) }
					</>
				) }
				{ shows( 'summary' ) && (
					<>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show description',
								'definitivo-commerce-studio'
							) }
							checked={ summary.show }
							onChange={ ( show ) => set( 'summary', { show } ) }
						/>
						{ summary.show && (
							<TextareaControl
								__nextHasNoMarginBottom
								rows={ 4 }
								label={ __(
									'Description',
									'definitivo-commerce-studio'
								) }
								placeholder={ product?.shortDescription ?? '' }
								help={
									'' === text( summary.text ).trim() &&
									productWords >
										( getTextLimit( layout, 'summary' ) ??
											Infinity )
										? sprintf(
												/* translators: %d: characters in the short description of the product. */
												__(
													'The product short description has %d characters. The page shows the first 3 lines. To choose the text, write it here.',
													'definitivo-commerce-studio'
												),
												productWords
											)
										: note(
												'summary',
												summary.text,
												__(
													'Empty uses the product short description.',
													'definitivo-commerce-studio'
												)
											)
								}
								value={ summary.text }
								onChange={ ( value ) =>
									set( 'summary', { text: value } )
								}
							/>
						) }
					</>
				) }
			</Group>

			<Group
				id="purchase"
				title={ __( 'Purchase', 'definitivo-commerce-studio' ) }
				count={ countOn( attributes, [
					'price',
					'countdown',
					'buttons',
				] ) }
				{ ...group }
			>
				<p className="components-base-control__help">
					{ product?.price?.current
						? sprintf(
								/* translators: 1: the price, 2: the price before the sale, when there is one. */
								__(
									'From the product: %1$s%2$s',
									'definitivo-commerce-studio'
								),
								plainPrice( product.price.current ),
								product.price.old
									? ` (${ plainPrice( product.price.old ) })`
									: ''
							)
						: __(
								'The price comes from the product.',
								'definitivo-commerce-studio'
							) }
				</p>
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __(
						'Show old price and discount',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'Shows only when the product is on sale.',
						'definitivo-commerce-studio'
					) }
					checked={ price.showOld && price.showBadge }
					onChange={ ( on ) =>
						set( 'price', { showOld: on, showBadge: on } )
					}
				/>
				{ price.showBadge && (
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Discount text',
							'definitivo-commerce-studio'
						) }
						placeholder={
							product?.price?.percent
								? `-${ product.price.percent }%`
								: '-13%'
						}
						help={ note(
							'priceBadge',
							price.badgeText,
							__(
								'Empty shows the percentage.',
								'definitivo-commerce-studio'
							)
						) }
						value={ price.badgeText }
						onChange={ ( value ) =>
							set( 'price', { badgeText: value } )
						}
					/>
				) }
				<hr />
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __(
						'Show line below the price',
						'definitivo-commerce-studio'
					) }
					checked={ price.showNote }
					onChange={ ( showNote ) => set( 'price', { showNote } ) }
				/>
				{ price.showNote && (
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Text', 'definitivo-commerce-studio' ) }
						placeholder={ __(
							'up to 12x with no interest',
							'definitivo-commerce-studio'
						) }
						help={ note(
							'priceNote',
							price.note,
							__(
								'Installments or shipping. Write only what applies to this product.',
								'definitivo-commerce-studio'
							)
						) }
						value={ price.note }
						onChange={ ( value ) =>
							set( 'price', { note: value } )
						}
					/>
				) }
				<hr />
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __(
						'Show countdown',
						'definitivo-commerce-studio'
					) }
					checked={ countdown.show }
					onChange={ ( show ) => set( 'countdown', { show } ) }
				/>
				{ countdown.show && ! product?.saleEnd && (
					<Notice
						status="warning"
						isDismissible={ false }
						className="wpdefcs-product-hero-warning"
					>
						{ __(
							'This product has no sale end date in WooCommerce. The countdown does not show.',
							'definitivo-commerce-studio'
						) }{ ' ' }
						<EditProduct url={ editUrl } />
					</Notice>
				) }
				{ countdown.show && (
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Label', 'definitivo-commerce-studio' ) }
						placeholder={ __(
							'Ends in',
							'definitivo-commerce-studio'
						) }
						help={ note(
							'countdownLabel',
							countdown.label,
							__(
								'Empty shows only the icon and the time.',
								'definitivo-commerce-studio'
							)
						) }
						value={ countdown.label }
						onChange={ ( value ) =>
							set( 'countdown', { label: value } )
						}
					/>
				) }
				{ buttons.map( ( button, index ) => (
					<ButtonFields
						key={ index }
						index={ index }
						button={ button }
						layout={ layout }
						product={ product }
						onChange={ ( patch ) =>
							setAttributes(
								patchButton( attributes, index, patch )
							)
						}
					/>
				) ) }
			</Group>

			<Group
				id="trust"
				title={ __( 'Trust', 'definitivo-commerce-studio' ) }
				count={ countOn(
					attributes,
					[
						'rating',
						'trust',
						shows( 'socialProof' ) ? 'socialProof' : '',
					].filter( Boolean )
				) }
				{ ...group }
			>
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __( 'Show rating', 'definitivo-commerce-studio' ) }
					help={
						product?.rating?.count > 0
							? sprintf(
									/* translators: 1: the average, 2: how many reviews. */
									__(
										'From the product: %1$s · %2$s reviews.',
										'definitivo-commerce-studio'
									),
									product.rating.score ??
										product.rating.average,
									product.rating.counted ??
										product.rating.count
								)
							: __(
									'This product has no reviews yet. The rating does not show.',
									'definitivo-commerce-studio'
								)
					}
					checked={ rating.show }
					onChange={ ( show ) => set( 'rating', { show } ) }
				/>
				{ rating.show && (
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the number of reviews',
							'definitivo-commerce-studio'
						) }
						checked={ rating.showCount }
						onChange={ ( showCount ) =>
							set( 'rating', { showCount } )
						}
					/>
				) }
				<hr />
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __(
						'Show trust badge',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'Shows in the bottom row, at the end.',
						'definitivo-commerce-studio'
					) }
					checked={ trust.show }
					onChange={ ( show ) => set( 'trust', { show } ) }
				/>
				{ trust.show && (
					<>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Text', 'definitivo-commerce-studio' ) }
							placeholder={ __(
								'Safe purchase',
								'definitivo-commerce-studio'
							) }
							help={ note(
								'trust',
								trust.text,
								'' === text( trust.text ).trim()
									? __(
											'Write the text for the badge to show.',
											'definitivo-commerce-studio'
										)
									: undefined
							) }
							value={ trust.text }
							onChange={ ( value ) =>
								set( 'trust', { text: value } )
							}
						/>
						<IconPicker
							label={ __( 'Icon', 'definitivo-commerce-studio' ) }
							value={ trust.icon }
							onChange={ ( icon ) => set( 'trust', { icon } ) }
						/>
					</>
				) }
				{ shows( 'socialProof' ) && (
					<>
						<hr />
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show social proof',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'Faces of customers and a short sentence.',
								'definitivo-commerce-studio'
							) }
							checked={ proof.show }
							onChange={ ( show ) =>
								set( 'socialProof', { show } )
							}
						/>
						{ proof.show && (
							<>
								<TextControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									label={ __(
										'Text',
										'definitivo-commerce-studio'
									) }
									placeholder={ __(
										'Over 50,000 happy customers',
										'definitivo-commerce-studio'
									) }
									help={ note(
										'socialProof',
										proof.text,
										'' === text( proof.text ).trim()
											? __(
													'Write the text for the social proof to show.',
													'definitivo-commerce-studio'
												)
											: undefined
									) }
									value={ proof.text }
									onChange={ ( value ) =>
										set( 'socialProof', { text: value } )
									}
								/>
								<ProofPhotos
									ids={ proof.photoIds }
									limit={ getPhotoLimit( layout ) }
									onChange={ ( photoIds ) =>
										set( 'socialProof', { photoIds } )
									}
								/>
							</>
						) }
					</>
				) }
			</Group>

			{ ( shows( 'guarantees' ) || shows( 'benefits' ) ) && (
				<Group
					id="lists"
					title={ __( 'Lists', 'definitivo-commerce-studio' ) }
					count={ countOn(
						attributes,
						[
							shows( 'benefits' ) ? 'benefits' : '',
							shows( 'guarantees' ) ? 'guarantees' : '',
						].filter( Boolean )
					) }
					{ ...group }
				>
					{ shows( 'benefits' ) && (
						<ListFields
							name="benefits"
							attributes={ attributes }
							setAttributes={ setAttributes }
							layout={ layout }
						/>
					) }
					{ shows( 'guarantees' ) && (
						<ListFields
							name="guarantees"
							attributes={ attributes }
							setAttributes={ setAttributes }
							layout={ layout }
						/>
					) }
				</Group>
			) }

			<Group
				id="media"
				title={ __( 'Media', 'definitivo-commerce-studio' ) }
				{ ...group }
			>
				<MediaFields
					attributes={ attributes }
					setAttributes={ setAttributes }
					layout={ layout }
					product={ product }
				/>
			</Group>
		</>
	);
}

/**
 * The fields of a button: the main one (always the first) and the second.
 *
 * @param {Object}                  props
 * @param {number}                  props.index    0 for the main button.
 * @param {Object}                  props.button   Its fields.
 * @param {string}                  props.layout   The layout.
 * @param {Object}                  props.product  What the server says of the product.
 * @param {(patch: Object) => void} props.onChange Sets some of its fields.
 * @return {Object} The fields.
 */
function ButtonFields( { index, button, layout, product, onChange } ) {
	const main = 0 === index;
	const own = 'link' === button.action;
	const label = main
		? __( 'Show main button', 'definitivo-commerce-studio' )
		: __( 'Show second button', 'definitivo-commerce-studio' );
	const actions = [
		...( main
			? [
					{
						value: 'cart',
						label: __(
							'Add to cart',
							'definitivo-commerce-studio'
						),
					},
				]
			: [] ),
		{
			value: 'product',
			label: __( 'Go to the product', 'definitivo-commerce-studio' ),
		},
		{
			value: 'link',
			label: __( 'Link of your own', 'definitivo-commerce-studio' ),
		},
	];

	return (
		<>
			<hr />
			<ToggleControl
				__nextHasNoMarginBottom
				label={ label }
				checked={ button.show }
				onChange={ ( show ) => onChange( { show } ) }
			/>
			{ button.show && (
				<>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Text', 'definitivo-commerce-studio' ) }
						placeholder={
							main
								? ( product?.buyText ??
									__(
										'Add to cart',
										'definitivo-commerce-studio'
									) )
								: __(
										'See details',
										'definitivo-commerce-studio'
									)
						}
						help={ helpOf(
							layout,
							'button',
							button.text,
							main
								? __(
										'Empty uses the store text.',
										'definitivo-commerce-studio'
									)
								: undefined
						) }
						value={ button.text }
						onChange={ ( text ) => onChange( { text } ) }
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'What the button does',
							'definitivo-commerce-studio'
						) }
						value={
							actions.some(
								( item ) => item.value === button.action
							)
								? button.action
								: actions[ 0 ].value
						}
						options={ actions }
						help={
							main
								? undefined
								: __(
										'Only the main button adds to the cart.',
										'definitivo-commerce-studio'
									)
						}
						onChange={ ( action ) => onChange( { action } ) }
					/>
					{ own && (
						<>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								type="url"
								label={ __(
									'Link',
									'definitivo-commerce-studio'
								) }
								placeholder="https://"
								help={
									'' === String( button.url ).trim()
										? __(
												'Write the link for the button to show.',
												'definitivo-commerce-studio'
											)
										: undefined
								}
								value={ button.url }
								onChange={ ( url ) => onChange( { url } ) }
							/>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Open in a new tab',
									'definitivo-commerce-studio'
								) }
								checked={ button.opensInNewTab }
								onChange={ ( opensInNewTab ) =>
									onChange( { opensInNewTab } )
								}
							/>
						</>
					) }
					{ main &&
						'cart' === button.action &&
						product?.type === 'variable' && (
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Quick buy',
									'definitivo-commerce-studio'
								) }
								checked={ button.quickBuy }
								onChange={ ( quickBuy ) =>
									onChange( { quickBuy } )
								}
							/>
						) }
					<IconPicker
						label={ __(
							'Icon before the text',
							'definitivo-commerce-studio'
						) }
						value={ button.iconBefore }
						onChange={ ( iconBefore ) =>
							onChange( { iconBefore } )
						}
					/>
					<IconPicker
						label={ __(
							'Icon after the text',
							'definitivo-commerce-studio'
						) }
						value={ button.iconAfter }
						onChange={ ( iconAfter ) => onChange( { iconAfter } ) }
					/>
				</>
			) }
		</>
	);
}

/**
 * The faces of the social proof: the photos chosen in the library, each in a
 * circle with the button that takes it out.
 *
 * @param {Object}                  props
 * @param {number[]}                props.ids      The photos saved.
 * @param {number}                  props.limit    The most the layout draws.
 * @param {(ids: number[]) => void} props.onChange Saves them.
 * @return {Object} The field.
 */
function ProofPhotos( { ids, limit, onChange } ) {
	const chosen = ( Array.isArray( ids ) ? ids : [] ).slice( 0, limit );
	const photos = useSelect(
		( select ) =>
			chosen.map( ( id ) => select( 'core' )?.getMedia?.( id ) ?? null ),
		[ chosen.join( ',' ) ] // eslint-disable-line react-hooks/exhaustive-deps
	);

	return (
		<div className="wpdefcs-product-hero-photos">
			{ chosen.length > 0 && (
				<ul className="wpdefcs-product-hero-photos__list">
					{ chosen.map( ( id, index ) => (
						<li key={ id }>
							<img
								src={
									photos?.[ index ]?.media_details?.sizes
										?.thumbnail?.source_url ??
									photos?.[ index ]?.source_url ??
									''
								}
								alt=""
								width="32"
								height="32"
							/>
							<Button
								icon="no-alt"
								size="small"
								label={ sprintf(
									/* translators: %d: the number of the photo. */
									__(
										'Remove photo %d',
										'definitivo-commerce-studio'
									),
									index + 1
								) }
								onClick={ () =>
									onChange(
										chosen.filter(
											( unused, place ) => place !== index
										)
									)
								}
							/>
						</li>
					) ) }
				</ul>
			) }
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					multiple
					value={ chosen }
					onSelect={ ( media ) =>
						onChange(
							( Array.isArray( media ) ? media : [ media ] )
								.map( ( item ) => item?.id )
								.filter( Boolean )
								.slice( 0, limit )
						)
					}
					render={ ( { open } ) => (
						<Button variant="secondary" onClick={ open }>
							{ __(
								'Choose photos',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				/>
			</MediaUploadCheck>
			<p className="components-base-control__help">
				{ sprintf(
					/* translators: %d: the most photos. */
					_n(
						'Up to %d. Use photos with the customers’ permission. With no photos, only the text shows.',
						'Up to %d. Use photos with the customers’ permission. With no photos, only the text shows.',
						limit,
						'definitivo-commerce-studio'
					),
					limit
				) }
			</p>
		</div>
	);
}

// What each place of a list is called, and what the limit of each says.
const PLACES = () => ( {
	'end-row': __( 'In the bottom row', 'definitivo-commerce-studio' ),
	stage: __( 'Beside the product', 'definitivo-commerce-studio' ),
} );

/**
 * A list of cards: the switch, and the items one under the other, always open.
 * A layout with places for the list (its table) has the choice of the place,
 * and the limit is the one of the place.
 *
 * @param {Object}                    props
 * @param {string}                    props.name          benefits or guarantees.
 * @param {Object}                    props.attributes    Attributes of the Hero.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @param {string}                    props.layout        The layout.
 * @return {Object} The list.
 */
function ListFields( { name, attributes, setAttributes, layout } ) {
	const guarantees = 'guarantees' === name;
	const list = getList( attributes, name );
	const places = getPlacements( layout, name );
	const placement = getPlacement( layout, name, list.placement );
	const limit = getItemLimit( layout, name, placement );
	// A layout with places says where the list goes, in its own words.
	const placed = places.length > 0;
	const noun = ( number ) =>
		guarantees
			? sprintf(
					/* translators: %d: the number of the guarantee. */
					__( 'Guarantee %d', 'definitivo-commerce-studio' ),
					number
				)
			: sprintf(
					/* translators: %d: the number of the benefit. */
					__( 'Benefit %d', 'definitivo-commerce-studio' ),
					number
				);
	const write = ( items ) =>
		setAttributes( patchElement( attributes, name, { items } ) );
	const change = ( index, patch ) =>
		write(
			list.items.map( ( item, place ) =>
				place === index ? { ...item, ...patch } : item
			)
		);
	const defaults = [ 'truck', 'repeat', 'shield-check' ];
	const examples = guarantees ? EXAMPLES() : BENEFITS();
	const upTo = sprintf(
		/* translators: %d: the most items. */
		_n(
			'Up to %d in the layout.',
			'Up to %d in the layout.',
			limit,
			'definitivo-commerce-studio'
		),
		limit
	);
	let help = upTo;

	if ( placed ) {
		help = guarantees
			? __(
					'They go below the product, on the stage.',
					'definitivo-commerce-studio'
				)
			: __(
					'What the product does best, in a few words.',
					'definitivo-commerce-studio'
				);
	}

	let full = sprintf(
		/* translators: %d: the most items. */
		__( 'The layout shows up to %d.', 'definitivo-commerce-studio' ),
		limit
	);

	if ( placed ) {
		full = guarantees
			? sprintf(
					/* translators: %d: the most guarantees. */
					_n(
						'Below the product %d fits.',
						'Below the product %d fit.',
						limit,
						'definitivo-commerce-studio'
					),
					limit
				)
			: sprintf(
					/* translators: %d: the most benefits. */
					_n(
						'Up to %d fits here.',
						'Up to %d fit here.',
						limit,
						'definitivo-commerce-studio'
					),
					limit
				);
	}

	return (
		<>
			<ToggleControl
				__nextHasNoMarginBottom
				label={
					guarantees
						? __( 'Show guarantees', 'definitivo-commerce-studio' )
						: __( 'Show benefits', 'definitivo-commerce-studio' )
				}
				help={ help }
				checked={ list.show }
				onChange={ ( show ) =>
					setAttributes(
						patchElement( attributes, name, {
							show,
							items:
								show && 0 === list.items.length
									? [
											{
												icon: defaults[ 0 ],
												title: '',
												line: '',
											},
										]
									: list.items,
						} )
					)
				}
			/>
			{ list.show && places.length > 1 && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Where they go',
						'definitivo-commerce-studio'
					) }
					value={ placement }
					options={ places.map( ( value ) => ( {
						value,
						label: PLACES()[ value ] ?? value,
					} ) ) }
					help={ __(
						'Bottom row: one line across, below everything. Beside: cards next to the product, on the stage.',
						'definitivo-commerce-studio'
					) }
					onChange={ ( value ) =>
						setAttributes(
							patchElement( attributes, name, {
								placement: value,
							} )
						)
					}
				/>
			) }
			{ list.show &&
				! guarantees &&
				'stage' === placement &&
				list.items.length > limit && (
					<Notice status="info" isDismissible={ false }>
						{ sprintf(
							/* translators: 1: the most items in the place. 2: the number of the first item left out. */
							__(
								'Beside the product %1$d fit. The %2$dth stays saved and comes back in the bottom row.',
								'definitivo-commerce-studio'
							),
							limit,
							limit + 1
						) }
					</Notice>
				) }
			{ list.show &&
				list.items.map( ( item, index ) => (
					<div className="wpdefcs-product-hero-item" key={ index }>
						<div className="wpdefcs-product-hero-item__head">
							<strong>{ noun( index + 1 ).toUpperCase() }</strong>
							<span>
								<Button
									icon="arrow-up-alt2"
									label={ __(
										'Move up',
										'definitivo-commerce-studio'
									) }
									disabled={ 0 === index }
									onClick={ () =>
										write(
											moveItem(
												list.items,
												index,
												index - 1
											)
										)
									}
								/>
								<Button
									icon="arrow-down-alt2"
									label={ __(
										'Move down',
										'definitivo-commerce-studio'
									) }
									disabled={ index === list.items.length - 1 }
									onClick={ () =>
										write(
											moveItem(
												list.items,
												index,
												index + 1
											)
										)
									}
								/>
								<Button
									icon="trash"
									isDestructive
									label={
										guarantees
											? sprintf(
													/* translators: %d: the number of the guarantee. */
													__(
														'Remove guarantee %d',
														'definitivo-commerce-studio'
													),
													index + 1
												)
											: sprintf(
													/* translators: %d: the number of the benefit. */
													__(
														'Remove benefit %d',
														'definitivo-commerce-studio'
													),
													index + 1
												)
									}
									onClick={ () =>
										write(
											list.items.filter(
												( unused, place ) =>
													place !== index
											)
										)
									}
								/>
							</span>
						</div>
						<IconPicker
							label={ __( 'Icon', 'definitivo-commerce-studio' ) }
							value={ item.icon }
							onChange={ ( icon ) => change( index, { icon } ) }
						/>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Title',
								'definitivo-commerce-studio'
							) }
							placeholder={ examples[ index % 3 ].title }
							value={ item.title }
							onChange={ ( title ) => change( index, { title } ) }
						/>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Supporting line',
								'definitivo-commerce-studio'
							) }
							placeholder={ examples[ index % 3 ].line }
							help={
								placed && guarantees
									? __(
											'Use both lines.',
											'definitivo-commerce-studio'
										)
									: undefined
							}
							value={ item.line }
							onChange={ ( line ) => change( index, { line } ) }
						/>
					</div>
				) ) }
			{ list.show &&
				( list.items.length < Math.min( limit, LIMITS.items ) ? (
					<Button
						variant="secondary"
						className="wpdefcs-product-hero-add-item"
						onClick={ () =>
							write( [
								...list.items,
								{
									icon: defaults[ list.items.length ] ?? '',
									title: '',
									line: '',
								},
							] )
						}
					>
						{ guarantees
							? __(
									'+ Add guarantee',
									'definitivo-commerce-studio'
								)
							: __(
									'+ Add benefit',
									'definitivo-commerce-studio'
								) }
					</Button>
				) : (
					<p className="components-base-control__help">{ full }</p>
				) ) }
		</>
	);
}

/**
 * The image and how it is presented. The Launch has the focal point of a framed
 * photo and the decoration of a cut-out one; with no photo, neither.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Attributes of the Hero.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @param {string}                    props.layout        The layout.
 * @param {Object}                    props.product       What the server says of the product.
 * @return {Object} The fields.
 */
function MediaFields( { attributes, setAttributes, layout, product } ) {
	const [ device, setDevice ] = useDevice();
	const own = 'campaign' === attributes.imageSource && attributes.imageId > 0;
	const launch = 'split' === layout;
	// The Immersive has the photo behind the text: it is never cut out nor
	// sized.
	const cover = 'immersive' === layout;
	const noPhoto = false === product?.media?.hasPhoto && ! own;
	const presentation = attributes.imagePresentation ?? 'auto';
	// Automatic follows what the server found in the photo.
	const fills = launch && 'fill' === presentation;
	const framed =
		fills ||
		cover ||
		'frame' === presentation ||
		( ! launch && 'fill' === presentation ) ||
		( 'auto' === presentation && false === product?.media?.cutout );

	return (
		<>
			{ noPhoto && (
				<Notice status="info" isDismissible={ false }>
					{ __(
						'This product has no image. The Hero shows as a column of text.',
						'definitivo-commerce-studio'
					) }
				</Notice>
			) }
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ attributes.imageId }
					onSelect={ ( media ) =>
						setAttributes( {
							imageSource: 'campaign',
							imageId: media?.id ?? 0,
						} )
					}
					render={ ( { open } ) => (
						<Button variant="secondary" onClick={ open }>
							{ __(
								'Use another image',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				/>
			</MediaUploadCheck>
			{ own && (
				<Button
					variant="link"
					onClick={ () =>
						setAttributes( { imageSource: 'product', imageId: 0 } )
					}
				>
					{ __(
						'Back to the product image',
						'definitivo-commerce-studio'
					) }
				</Button>
			) }
			{ ! noPhoto && ! cover && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Presentation', 'definitivo-commerce-studio' ) }
					value={ presentation }
					options={
						launch ? LAUNCH_PRESENTATIONS() : PRESENTATIONS()
					}
					help={
						launch
							? __(
									'Cut out: the product with no background, on the podium. Framed: the photo with its background, in a frame with a shadow. Fill the column: the photo takes its whole half of the block, from edge to edge.',
									'definitivo-commerce-studio'
								)
							: __(
									'Cut out: the product with no background, on its glow. Framed: the photo with its background, in a wide frame with a shadow.',
									'definitivo-commerce-studio'
								)
					}
					onChange={ ( imagePresentation ) =>
						setAttributes( { imagePresentation } )
					}
				/>
			) }
			{ ! cover && ! noPhoto && ! fills && (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Image size (%)',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'100 is the size of the layout. The image never grows past the room it has.',
						'definitivo-commerce-studio'
					) }
					value={ attributes.imageSize ?? IMAGE_SIZE.initial }
					min={ IMAGE_SIZE.min }
					max={ IMAGE_SIZE.max }
					step={ IMAGE_SIZE.step }
					allowReset
					resetFallbackValue={ IMAGE_SIZE.initial }
					onChange={ ( imageSize ) =>
						setAttributes( {
							imageSize: imageSize ?? IMAGE_SIZE.initial,
						} )
					}
				/>
			) }
			{ ! noPhoto && framed && (
				<FocalFields
					attributes={ attributes }
					setAttributes={ setAttributes }
					device={ device }
					onDevice={ setDevice }
				/>
			) }
			{ launch && ! noPhoto && ! framed && (
				<>
					<p className="wpdefcs-panel-subheading">
						{ __( 'Decoration', 'definitivo-commerce-studio' ) }
					</p>
					{ [
						[
							'decorPodium',
							__( 'Podium', 'definitivo-commerce-studio' ),
						],
						[
							'decorGlow',
							__( 'Glow', 'definitivo-commerce-studio' ),
						],
						[
							'decorShapes',
							__( 'Arc', 'definitivo-commerce-studio' ),
						],
					].map( ( [ key, label ] ) => (
						<CheckboxControl
							__nextHasNoMarginBottom
							key={ key }
							label={ label }
							checked={ false !== attributes[ key ] }
							onChange={ ( value ) =>
								setAttributes( { [ key ]: value } )
							}
						/>
					) ) }
				</>
			) }
		</>
	);
}
