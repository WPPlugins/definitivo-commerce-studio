import { store as blockEditorStore } from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import PhotoField from '../../../editor/PhotoField';
import { getAnchors } from '../../header/content';
import {
	getNextNetwork,
	MAX_COLUMNS,
	MAX_CONTACTS,
	MAX_FACTS,
	MAX_LINKS,
	NETWORKS,
	toColumn,
	toMethods,
} from '../content';

const FIELDS = 'wpdefcs-footer-fields';
const ACTIONS = 'wpdefcs-footer-actions';
const ITEM = 'wpdefcs-footer-item';
const ICON = __( 'Icon', 'definitivo-commerce-studio' );
const ANCHORS = 'wpdefcs-footer-anchors';
const TITLE = __( 'Title', 'definitivo-commerce-studio' );
const ADDRESS = __( 'Address', 'definitivo-commerce-studio' );
const REMOVE = __( 'Remove', 'definitivo-commerce-studio' );

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 * @param {string}                 props.type     The type of the field.
 * @param {string}                 props.list     ID of a list of suggestions.
 * @return {Object} The field.
 */
function Text( { label, value, onChange, help, type, list } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			type={ type }
			list={ list }
			value={ value ?? '' }
			onChange={ onChange }
		/>
	);
}

/**
 * The buttons that move an item of a list up or down, or take it out.
 *
 * @param {Object}               props
 * @param {number}               props.index    Where the item is.
 * @param {number}               props.count    How many items there are.
 * @param {(to: number) => void} props.onMove   Called with the new place.
 * @param {() => void}           props.onRemove Called to take it out.
 * @param {string}               props.remove   The words of the last button.
 * @return {Object} The buttons.
 */
function ItemActions( { index, count, onMove, onRemove, remove } ) {
	return (
		<div className={ ACTIONS }>
			<Button
				size="small"
				variant="tertiary"
				disabled={ 0 === index }
				onClick={ () => onMove( index - 1 ) }
			>
				{ __( 'Move up', 'definitivo-commerce-studio' ) }
			</Button>
			<Button
				size="small"
				variant="tertiary"
				disabled={ count - 1 === index }
				onClick={ () => onMove( index + 1 ) }
			>
				{ __( 'Move down', 'definitivo-commerce-studio' ) }
			</Button>
			<Button
				size="small"
				variant="tertiary"
				isDestructive
				onClick={ onRemove }
			>
				{ remove }
			</Button>
		</div>
	);
}

// A list with one of its items in another place.
const moved = ( list, from, to ) => {
	const next = [ ...list ];

	next.splice( to, 0, next.splice( from, 1 )[ 0 ] );

	return next;
};

/**
 * The Settings tab of the Page Footer block: a panel for each part of the
 * footer (the brand and its text, the form to leave an email, each column of
 * links, the contact, the facts and the last line).
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { brand, newsletter, contact, strip, payments, seal } = attributes;
	const columns = attributes.columns ?? [];
	const social = attributes.social ?? [];
	const contacts = contact?.items ?? [];
	const facts = strip?.items ?? [];
	const anchors = useSelect(
		( select ) => getAnchors( select( blockEditorStore )?.getBlocks?.() ),
		[]
	);

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setBrand = setPart( 'brand' );
	const setNewsletter = setPart( 'newsletter' );
	const setContact = setPart( 'contact' );
	const setStrip = setPart( 'strip' );
	const setPayments = setPart( 'payments' );
	const setSeal = setPart( 'seal' );

	// A list with one of its items changed.
	const changed = ( list, index, changes ) =>
		list.map( ( item, at ) =>
			at === index ? { ...item, ...changes } : item
		);
	const without = ( list, index ) => list.filter( ( _, at ) => at !== index );

	const setColumns = ( next ) => setAttributes( { columns: next } );
	const setLinks = ( place, links ) =>
		setColumns( changed( columns, place, { links } ) );
	const setSocial = ( next ) => setAttributes( { social: next } );
	const setContacts = ( items ) => setContact( { items } );
	const setFacts = ( items ) => setStrip( { items } );

	const toggle = ( label, element, set ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			checked={ false !== element?.show }
			onChange={ ( show ) => set( { show } ) }
		/>
	);

	return (
		<>
			<datalist id={ ANCHORS }>
				{ anchors.map( ( anchor ) => (
					<option key={ anchor } value={ anchor } />
				) ) }
			</datalist>

			<PanelBody
				title={ __( 'Brand', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<Text
						label={ __( 'Name', 'definitivo-commerce-studio' ) }
						value={ brand?.text }
						onChange={ ( text ) => setBrand( { text } ) }
					/>
					<IconPicker
						label={ ICON }
						value={ brand?.icon }
						onChange={ ( icon ) => setBrand( { icon } ) }
					/>
					<PhotoField
						hasFocalPoint={ false }
						imageId={ brand?.imageId }
						alt={ brand?.imageAlt }
						onChange={ ( { alt, imageId } ) =>
							setBrand( {
								...( undefined === imageId ? {} : { imageId } ),
								...( undefined === alt
									? {}
									: { imageAlt: alt } ),
							} )
						}
					/>
					<p className="components-base-control__help">
						{ __(
							'A logo takes the place of the icon. With a logo that already has the name in it, leave the name empty.',
							'definitivo-commerce-studio'
						) }
					</p>
					<Text
						type="url"
						label={ __(
							'Link of the brand',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'Empty leads to the home of the site.',
							'definitivo-commerce-studio'
						) }
						value={ brand?.url }
						onChange={ ( url ) => setBrand( { url } ) }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the text under the brand',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showDescription }
						onChange={ ( showDescription ) =>
							setAttributes( { showDescription } )
						}
					/>
					{ false !== attributes.showDescription && (
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __(
								'Text under the brand',
								'definitivo-commerce-studio'
							) }
							rows={ 3 }
							value={ attributes.description ?? '' }
							onChange={ ( description ) =>
								setAttributes( { description } )
							}
						/>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Email form', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					{ toggle(
						__(
							'Show a form to leave an email',
							'definitivo-commerce-studio'
						),
						newsletter,
						setNewsletter
					) }
					{ false !== newsletter?.show && (
						<>
							<Text
								type="url"
								label={ __(
									'Address the form sends to',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'The address your email service gives for its sign-up form (the "action" of the form). The plugin keeps no email: the form is shown only when it has this address.',
									'definitivo-commerce-studio'
								) }
								value={ newsletter?.action }
								onChange={ ( action ) =>
									setNewsletter( { action } )
								}
							/>
							<Text
								label={ __(
									'Name of the email field',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'The name your email service expects for the email, such as email or EMAIL.',
									'definitivo-commerce-studio'
								) }
								value={ newsletter?.field }
								onChange={ ( field ) =>
									setNewsletter( { field } )
								}
							/>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'How the form is sent',
									'definitivo-commerce-studio'
								) }
								value={ newsletter?.method ?? 'post' }
								options={ [
									{ value: 'post', label: 'POST' },
									{ value: 'get', label: 'GET' },
								] }
								onChange={ ( method ) =>
									setNewsletter( { method } )
								}
							/>
							<Text
								label={ TITLE }
								value={ newsletter?.title }
								onChange={ ( title ) =>
									setNewsletter( { title } )
								}
							/>
							<IconPicker
								label={ ICON }
								value={ newsletter?.icon }
								onChange={ ( icon ) =>
									setNewsletter( { icon } )
								}
							/>
							<Text
								label={ __(
									'Line under the title',
									'definitivo-commerce-studio'
								) }
								value={ newsletter?.text }
								onChange={ ( text ) =>
									setNewsletter( { text } )
								}
							/>
							<Text
								label={ __(
									'Words inside the field',
									'definitivo-commerce-studio'
								) }
								value={ newsletter?.placeholder }
								onChange={ ( placeholder ) =>
									setNewsletter( { placeholder } )
								}
							/>
							<Text
								label={ __(
									'Name of the button',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'The button is an arrow; this is what a screen reader says for it.',
									'definitivo-commerce-studio'
								) }
								value={ newsletter?.button }
								onChange={ ( button ) =>
									setNewsletter( { button } )
								}
							/>
						</>
					) }
				</div>
			</PanelBody>

			{ columns.map( ( column, place ) => (
				<PanelBody
					key={ `column-${ place }` }
					title={ sprintf(
						/* translators: 1: position of the column of links; 2: its title. */
						__( 'Links %1$d: %2$s', 'definitivo-commerce-studio' ),
						place + 1,
						column?.title?.trim() || '—'
					) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						<Text
							label={ TITLE }
							value={ column?.title }
							onChange={ ( title ) =>
								setColumns(
									changed( columns, place, { title } )
								)
							}
						/>
						{ ( column?.links ?? [] ).map( ( link, index ) => (
							<div className={ ITEM } key={ index }>
								<Text
									label={ sprintf(
										/* translators: %d: position of the link in its column. */
										__(
											'Link %d',
											'definitivo-commerce-studio'
										),
										index + 1
									) }
									value={ link?.text }
									onChange={ ( text ) =>
										setLinks(
											place,
											changed( column.links, index, {
												text,
											} )
										)
									}
								/>
								<Text
									label={ ADDRESS }
									list={ ANCHORS }
									value={ link?.url }
									onChange={ ( url ) =>
										setLinks(
											place,
											changed( column.links, index, {
												url,
											} )
										)
									}
								/>
								<ItemActions
									index={ index }
									count={ column.links.length }
									onMove={ ( to ) =>
										setLinks(
											place,
											moved( column.links, index, to )
										)
									}
									onRemove={ () =>
										setLinks(
											place,
											without( column.links, index )
										)
									}
									remove={ REMOVE }
								/>
							</div>
						) ) }
						<Button
							variant="secondary"
							disabled={
								( column?.links ?? [] ).length >= MAX_LINKS
							}
							onClick={ () =>
								setLinks( place, [
									...( column?.links ?? [] ),
									{ text: '', url: '' },
								] )
							}
						>
							{ __( 'Add a link', 'definitivo-commerce-studio' ) }
						</Button>
					</div>
					<ItemActions
						index={ place }
						count={ columns.length }
						onMove={ ( to ) =>
							setColumns( moved( columns, place, to ) )
						}
						onRemove={ () =>
							setColumns( without( columns, place ) )
						}
						remove={ __(
							'Remove column',
							'definitivo-commerce-studio'
						) }
					/>
				</PanelBody>
			) ) }

			<PanelBody
				title={ __( 'Columns of links', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<p className="components-base-control__help">
						{ __(
							'Each column has a panel of its own above. A link to a section of this page is its anchor after a #, as in #benefits.',
							'definitivo-commerce-studio'
						) }
					</p>
					<Button
						variant="secondary"
						disabled={ columns.length >= MAX_COLUMNS }
						onClick={ () =>
							setColumns( [ ...columns, toColumn() ] )
						}
					>
						{ __(
							'Add a column of links',
							'definitivo-commerce-studio'
						) }
					</Button>
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Contact', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					{ toggle(
						__(
							'Show the ways to reach the store',
							'definitivo-commerce-studio'
						),
						contact,
						setContact
					) }
					{ false !== contact?.show && (
						<>
							<Text
								label={ TITLE }
								value={ contact?.title }
								onChange={ ( title ) =>
									setContact( { title } )
								}
							/>
							{ contacts.map( ( item, index ) => (
								<div className={ ITEM } key={ index }>
									<Text
										label={ sprintf(
											/* translators: %d: position of the way to reach the store. */
											__(
												'Contact %d',
												'definitivo-commerce-studio'
											),
											index + 1
										) }
										value={ item?.title }
										onChange={ ( title ) =>
											setContacts(
												changed( contacts, index, {
													title,
												} )
											)
										}
									/>
									<Text
										label={ __(
											'Line under it',
											'definitivo-commerce-studio'
										) }
										value={ item?.text }
										onChange={ ( text ) =>
											setContacts(
												changed( contacts, index, {
													text,
												} )
											)
										}
									/>
									<Text
										label={ ADDRESS }
										help={ __(
											'Makes the line a link: mailto:you@example.com, tel:+15551234567 or the address of a page.',
											'definitivo-commerce-studio'
										) }
										value={ item?.url }
										onChange={ ( url ) =>
											setContacts(
												changed( contacts, index, {
													url,
												} )
											)
										}
									/>
									<IconPicker
										label={ ICON }
										value={ item?.icon }
										onChange={ ( icon ) =>
											setContacts(
												changed( contacts, index, {
													icon,
												} )
											)
										}
									/>
									<ItemActions
										index={ index }
										count={ contacts.length }
										onMove={ ( to ) =>
											setContacts(
												moved( contacts, index, to )
											)
										}
										onRemove={ () =>
											setContacts(
												without( contacts, index )
											)
										}
										remove={ REMOVE }
									/>
								</div>
							) ) }
							<Button
								variant="secondary"
								disabled={ contacts.length >= MAX_CONTACTS }
								onClick={ () =>
									setContacts( [
										...contacts,
										{
											icon: 'phone',
											title: '',
											text: '',
											url: '',
										},
									] )
								}
							>
								{ __(
									'Add a contact',
									'definitivo-commerce-studio'
								) }
							</Button>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Facts', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					{ toggle(
						__(
							'Show the strip of facts',
							'definitivo-commerce-studio'
						),
						strip,
						setStrip
					) }
					{ false !== strip?.show && (
						<>
							{ facts.map( ( fact, index ) => (
								<div className={ ITEM } key={ index }>
									<Text
										label={ sprintf(
											/* translators: %d: position of the fact in the strip. */
											__(
												'Fact %d',
												'definitivo-commerce-studio'
											),
											index + 1
										) }
										value={ fact?.title }
										onChange={ ( title ) =>
											setFacts(
												changed( facts, index, {
													title,
												} )
											)
										}
									/>
									<Text
										label={ __(
											'Line under it',
											'definitivo-commerce-studio'
										) }
										value={ fact?.text }
										onChange={ ( text ) =>
											setFacts(
												changed( facts, index, {
													text,
												} )
											)
										}
									/>
									<IconPicker
										label={ ICON }
										value={ fact?.icon }
										onChange={ ( icon ) =>
											setFacts(
												changed( facts, index, {
													icon,
												} )
											)
										}
									/>
									<ItemActions
										index={ index }
										count={ facts.length }
										onMove={ ( to ) =>
											setFacts(
												moved( facts, index, to )
											)
										}
										onRemove={ () =>
											setFacts( without( facts, index ) )
										}
										remove={ REMOVE }
									/>
								</div>
							) ) }
							<Button
								variant="secondary"
								disabled={ facts.length >= MAX_FACTS }
								onClick={ () =>
									setFacts( [
										...facts,
										{
											icon: 'circle-check',
											title: '',
											text: '',
										},
									] )
								}
							>
								{ __(
									'Add a fact',
									'definitivo-commerce-studio'
								) }
							</Button>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Last line', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the rights',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showCopyright }
						onChange={ ( showCopyright ) =>
							setAttributes( { showCopyright } )
						}
					/>
					{ false !== attributes.showCopyright && (
						<Text
							label={ __(
								'Rights',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'{year} is the current year and {site} is the name of the site.',
								'definitivo-commerce-studio'
							) }
							value={ attributes.copyright }
							onChange={ ( copyright ) =>
								setAttributes( { copyright } )
							}
						/>
					) }
					{ toggle(
						__(
							'Show the ways to pay',
							'definitivo-commerce-studio'
						),
						payments,
						setPayments
					) }
					{ false !== payments?.show && (
						<>
							<Text
								label={ __(
									'Words before the ways to pay',
									'definitivo-commerce-studio'
								) }
								value={ payments?.label }
								onChange={ ( label ) =>
									setPayments( { label } )
								}
							/>
							<Text
								label={ __(
									'Ways to pay',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Their names, between commas: Visa, Mastercard, PayPal.',
									'definitivo-commerce-studio'
								) }
								value={ ( payments?.methods ?? [] ).join(
									', '
								) }
								onChange={ ( text ) =>
									setPayments( {
										methods: text.endsWith( ',' )
											? [ ...toMethods( text ), '' ]
											: toMethods( text ),
									} )
								}
							/>
							<PhotoField
								hasFocalPoint={ false }
								imageId={ payments?.imageId }
								alt={ payments?.imageAlt }
								onChange={ ( { alt, imageId } ) =>
									setPayments( {
										...( undefined === imageId
											? {}
											: { imageId } ),
										...( undefined === alt
											? {}
											: { imageAlt: alt } ),
									} )
								}
							/>
							<p className="components-base-control__help">
								{ __(
									'A picture with the logos of the ways to pay takes the place of their names.',
									'definitivo-commerce-studio'
								) }
							</p>
						</>
					) }
					{ toggle(
						__( 'Show a seal', 'definitivo-commerce-studio' ),
						seal,
						setSeal
					) }
					{ false !== seal?.show && (
						<>
							<Text
								label={ __(
									'Title of the seal',
									'definitivo-commerce-studio'
								) }
								value={ seal?.title }
								onChange={ ( title ) => setSeal( { title } ) }
							/>
							<Text
								label={ __(
									'Line under it',
									'definitivo-commerce-studio'
								) }
								value={ seal?.text }
								onChange={ ( text ) => setSeal( { text } ) }
							/>
							<IconPicker
								label={ ICON }
								value={ seal?.icon }
								onChange={ ( icon ) => setSeal( { icon } ) }
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Social networks', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the social networks',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showSocial }
						onChange={ ( showSocial ) =>
							setAttributes( { showSocial } )
						}
					/>
					{ false !== attributes.showSocial && (
						<>
							{ social.map( ( link, index ) => (
								<div className={ ITEM } key={ index }>
									<SelectControl
										__next40pxDefaultSize
										__nextHasNoMarginBottom
										label={ __(
											'Network',
											'definitivo-commerce-studio'
										) }
										value={ link?.network }
										options={ Object.entries(
											NETWORKS
										).map( ( [ value, label ] ) => ( {
											value,
											label,
										} ) ) }
										onChange={ ( network ) =>
											setSocial(
												changed( social, index, {
													network,
												} )
											)
										}
									/>
									<Text
										type="url"
										label={ ADDRESS }
										value={ link?.url }
										onChange={ ( url ) =>
											setSocial(
												changed( social, index, {
													url,
												} )
											)
										}
									/>
									<ItemActions
										index={ index }
										count={ social.length }
										onMove={ ( to ) =>
											setSocial(
												moved( social, index, to )
											)
										}
										onRemove={ () =>
											setSocial(
												without( social, index )
											)
										}
										remove={ REMOVE }
									/>
								</div>
							) ) }
							<Button
								variant="secondary"
								disabled={
									social.length >=
									Object.keys( NETWORKS ).length
								}
								onClick={ () =>
									setSocial( [
										...social,
										{
											network: getNextNetwork( social ),
											url: '',
										},
									] )
								}
							>
								{ __(
									'Add a social network',
									'definitivo-commerce-studio'
								) }
							</Button>
						</>
					) }
				</div>
			</PanelBody>
		</>
	);
}
