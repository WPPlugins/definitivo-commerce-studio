import { store as blockEditorStore } from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import PhotoField from '../../../editor/PhotoField';
import { getAnchors, MAX_LINKS, toLink } from '../content';

const FIELDS = 'wpdefcs-header-fields';
const ACTIONS = 'wpdefcs-header-actions';
const ICON = __( 'Icon', 'definitivo-commerce-studio' );
const ANCHORS = 'wpdefcs-header-anchors';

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
 * The Settings tab of the Page Header block: the brand, the links and the
 * button. The address of a link is usually the anchor of a section of the
 * page, and the anchors the page has are suggested as it is typed.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { brand, button } = attributes;
	const links = attributes.links ?? [];
	const anchors = useSelect(
		( select ) => getAnchors( select( blockEditorStore )?.getBlocks?.() ),
		[]
	);

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setBrand = setPart( 'brand' );
	const setButton = setPart( 'button' );

	const setLinks = ( next ) => setAttributes( { links: next } );
	const changeLink = ( index, changes ) =>
		setLinks(
			links.map( ( link, at ) =>
				at === index ? { ...link, ...changes } : link
			)
		);
	const anchorsHelp = __(
		'To lead to a section of this page, give the section an anchor (in the "Advanced" panel of its block) and write it here after a #, as in #benefits.',
		'definitivo-commerce-studio'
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
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Links', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<p className="components-base-control__help">
						{ anchorsHelp }
					</p>
					{ links.map( ( link, index ) => (
						<div className="wpdefcs-header-item" key={ index }>
							<Text
								label={ sprintf(
									/* translators: %d: position of the link in the bar. */
									__(
										'Link %d',
										'definitivo-commerce-studio'
									),
									index + 1
								) }
								value={ link?.text }
								onChange={ ( text ) =>
									changeLink( index, { text } )
								}
							/>
							<Text
								label={ __(
									'Address',
									'definitivo-commerce-studio'
								) }
								list={ ANCHORS }
								value={ link?.url }
								onChange={ ( url ) =>
									changeLink( index, { url } )
								}
							/>
							<ItemActions
								index={ index }
								count={ links.length }
								onMove={ ( to ) =>
									setLinks( moved( links, index, to ) )
								}
								onRemove={ () =>
									setLinks(
										links.filter(
											( _, at ) => at !== index
										)
									)
								}
								remove={ __(
									'Remove',
									'definitivo-commerce-studio'
								) }
							/>
						</div>
					) ) }
					<Button
						variant="secondary"
						disabled={ links.length >= MAX_LINKS }
						onClick={ () => setLinks( [ ...links, toLink() ] ) }
					>
						{ __( 'Add a link', 'definitivo-commerce-studio' ) }
					</Button>
					{ links.length >= MAX_LINKS && (
						<p className="components-base-control__help">
							{ sprintf(
								/* translators: %d: the most links a bar has. */
								__(
									'A bar has up to %d links.',
									'definitivo-commerce-studio'
								),
								MAX_LINKS
							) }
						</p>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Button', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show a button at the end of the bar',
							'definitivo-commerce-studio'
						) }
						checked={ false !== button?.show }
						onChange={ ( show ) => setButton( { show } ) }
					/>
					{ false !== button?.show && (
						<>
							<Text
								label={ __(
									'Button text',
									'definitivo-commerce-studio'
								) }
								value={ button?.text }
								onChange={ ( text ) => setButton( { text } ) }
							/>
							<Text
								label={ __(
									'Address',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'A button with no text or no address is not shown.',
									'definitivo-commerce-studio'
								) }
								list={ ANCHORS }
								value={ button?.url }
								onChange={ ( url ) => setButton( { url } ) }
							/>
							<IconPicker
								label={ ICON }
								value={ button?.icon }
								onChange={ ( icon ) => setButton( { icon } ) }
							/>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __(
									'Open in a new tab',
									'definitivo-commerce-studio'
								) }
								checked={ !! button?.opensInNewTab }
								onChange={ ( opensInNewTab ) =>
									setButton( { opensInNewTab } )
								}
							/>
						</>
					) }
				</div>
			</PanelBody>
		</>
	);
}
