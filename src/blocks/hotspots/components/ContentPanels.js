import {
	Button,
	PanelBody,
	RangeControl,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import PhotoField from '../../../editor/PhotoField';
import PlaceholderNotice from '../../../editor/PlaceholderNotice';
import { MAX_POINTS, toPlace, toPoint } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-hotspots-fields';
const ACTIONS = 'wpdefcs-hotspots-actions';
const ICON = __( 'Icon', 'definitivo-commerce-studio' );

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 * @param {string}                 props.type     The type of the field.
 * @return {Object} The field.
 */
function Text( { label, value, onChange, help, type } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			type={ type }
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
 * Where a point is on one axis of the photo.
 *
 * @param {Object}                  props
 * @param {string}                  props.label    Which axis.
 * @param {number}                  props.value    The place, in %.
 * @param {(place: number) => void} props.onChange Called with the new place.
 * @return {Object} The field.
 */
function Place( { label, value, onChange } ) {
	return (
		<RangeControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			value={ toPlace( value ) }
			min={ 0 }
			max={ 100 }
			step={ 0.5 }
			onChange={ ( place ) => onChange( toPlace( place ) ) }
		/>
	);
}

/**
 * The Settings tab of the Product Hotspots block: the heading, the label, the
 * photo and a panel for each point. The panel of the chosen point is the open
 * one: a point is chosen here, or by pressing it in the preview.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {number}                    props.selected      The chosen point, from 0.
 * @param {(index: number) => void}   props.onSelect      Chooses a point; -1 chooses none.
 */
export default function ContentPanels( {
	attributes,
	setAttributes,
	selected,
	onSelect,
} ) {
	const { label, heading, description } = attributes;
	const points = attributes.points ?? [];

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );

	const setPoints = ( next ) => setAttributes( { points: next } );
	const changePoint = ( index, changes ) =>
		setPoints(
			points.map( ( point, at ) =>
				at === index ? { ...point, ...changes } : point
			)
		);

	return (
		<>
			<PanelBody
				title={ __( 'Title and text', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the title',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showTitle }
						onChange={ ( showTitle ) =>
							setAttributes( { showTitle } )
						}
					/>
					{ false !== attributes.showTitle && (
						<>
							<Text
								label={ __(
									'Title',
									'definitivo-commerce-studio'
								) }
								value={ heading?.text }
								onChange={ ( text ) => setHeading( { text } ) }
							/>
							<Text
								label={ __(
									'Words to highlight',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Words of the title, written as they are in it, that take the accent color.',
									'definitivo-commerce-studio'
								) }
								value={ heading?.highlight }
								onChange={ ( highlight ) =>
									setHeading( { highlight } )
								}
							/>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Title level',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Use H1 only when this is the main title of the page.',
									'definitivo-commerce-studio'
								) }
								value={ String( heading?.level ?? 2 ) }
								options={ HEADING_LEVELS.map( ( level ) => ( {
									value: String( level ),
									label: `H${ level }`,
								} ) ) }
								onChange={ ( level ) =>
									setHeading( { level: Number( level ) } )
								}
							/>
						</>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the text',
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
							label={ __( 'Text', 'definitivo-commerce-studio' ) }
							rows={ 3 }
							value={ description ?? '' }
							onChange={ ( text ) =>
								setAttributes( { description: text } )
							}
						/>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Label', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the label above the title',
							'definitivo-commerce-studio'
						) }
						checked={ false !== label?.show }
						onChange={ ( show ) => setLabel( { show } ) }
					/>
					{ false !== label?.show && (
						<>
							<Text
								label={ __(
									'Label text',
									'definitivo-commerce-studio'
								) }
								value={ label?.text }
								onChange={ ( text ) => setLabel( { text } ) }
							/>
							<IconPicker
								label={ ICON }
								value={ label?.icon }
								onChange={ ( icon ) => setLabel( { icon } ) }
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Photo', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<PlaceholderNotice
						isShown={
							! attributes.imageId && ! attributes.sampleImage
						}
					/>
					<PhotoField
						hasFocalPoint={ false }
						imageId={ attributes.imageId }
						alt={ attributes.imageAlt }
						onChange={ ( { alt, imageId } ) =>
							setAttributes( {
								...( undefined === imageId ? {} : { imageId } ),
								...( undefined === alt
									? {}
									: { imageAlt: alt } ),
							} )
						}
					/>
					<p className="components-base-control__help">
						{ __(
							'The photo of the product, on which the points go. It is shown whole. A photo with a transparent background sits best over the background of the block.',
							'definitivo-commerce-studio'
						) }
					</p>
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Points', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<p className="components-base-control__help">
						{ __(
							'Each point has a panel of its own below. Drag a point on the photo of the preview to put it in its place.',
							'definitivo-commerce-studio'
						) }
					</p>
					<Button
						variant="secondary"
						disabled={ points.length >= MAX_POINTS }
						onClick={ () => {
							setPoints( [
								...points,
								toPoint( points.length ),
							] );
							onSelect( points.length );
						} }
					>
						{ __( 'Add a point', 'definitivo-commerce-studio' ) }
					</Button>
					{ points.length >= MAX_POINTS && (
						<p className="components-base-control__help">
							{ sprintf(
								/* translators: %d: the most points a photo has. */
								__(
									'A photo has up to %d points.',
									'definitivo-commerce-studio'
								),
								MAX_POINTS
							) }
						</p>
					) }
				</div>
			</PanelBody>

			{ points.map( ( point, index ) => (
				<PanelBody
					key={ index }
					title={ sprintf(
						/* translators: 1: number of the point; 2: its title. */
						__( 'Point %1$d: %2$s', 'definitivo-commerce-studio' ),
						index + 1,
						point?.title?.trim() || '—'
					) }
					opened={ selected === index }
					onToggle={ ( isOpen ) => onSelect( isOpen ? index : -1 ) }
				>
					<div className={ FIELDS }>
						<Text
							label={ __(
								'Title',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'A point with no title is not shown.',
								'definitivo-commerce-studio'
							) }
							value={ point?.title }
							onChange={ ( title ) =>
								changePoint( index, { title } )
							}
						/>
						<Text
							label={ __(
								'Line under the title',
								'definitivo-commerce-studio'
							) }
							value={ point?.subtitle }
							onChange={ ( subtitle ) =>
								changePoint( index, { subtitle } )
							}
						/>
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __( 'Text', 'definitivo-commerce-studio' ) }
							rows={ 4 }
							value={ point?.text ?? '' }
							onChange={ ( text ) =>
								changePoint( index, { text } )
							}
						/>
						<IconPicker
							label={ ICON }
							value={ point?.icon }
							onChange={ ( icon ) =>
								changePoint( index, { icon } )
							}
						/>
						<Place
							label={ __(
								'Place across the photo (%)',
								'definitivo-commerce-studio'
							) }
							value={ point?.x }
							onChange={ ( x ) => changePoint( index, { x } ) }
						/>
						<Place
							label={ __(
								'Place down the photo (%)',
								'definitivo-commerce-studio'
							) }
							value={ point?.y }
							onChange={ ( y ) => changePoint( index, { y } ) }
						/>
						<PhotoField
							hasFocalPoint={ false }
							imageId={ point?.imageId }
							alt={ point?.imageAlt }
							onChange={ ( { alt, imageId } ) =>
								changePoint( index, {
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
								'A picture for the panel of this point, under its text: a chart, a close-up, a comparison.',
								'definitivo-commerce-studio'
							) }
						</p>
					</div>
					<ItemActions
						index={ index }
						count={ points.length }
						onMove={ ( to ) => {
							setPoints( moved( points, index, to ) );
							onSelect( to );
						} }
						onRemove={ () => {
							setPoints(
								points.filter( ( _, at ) => at !== index )
							);
							onSelect( Math.max( 0, index - 1 ) );
						} }
						remove={ __(
							'Remove point',
							'definitivo-commerce-studio'
						) }
					/>
				</PanelBody>
			) ) }
		</>
	);
}
