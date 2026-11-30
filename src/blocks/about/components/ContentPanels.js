import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import {
	Button,
	FocalPointPicker,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import PlaceholderNotice from '../../../editor/PlaceholderNotice';
import { MAX_FEATURES } from '../content';
import FillFromProduct from './FillFromProduct';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 * @param {string}                 props.type     Type of the field.
 * @return {Object} The field.
 */
function Text( { label, value, onChange, help, type = 'text' } ) {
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
 * A switch of the sidebar.
 *
 * @param {Object}                props
 * @param {string}                props.label    What it turns on.
 * @param {boolean}               props.checked  Whether it is on.
 * @param {(on: boolean) => void} props.onChange Called with the new state.
 * @return {Object} The switch.
 */
function Switch( { label, checked, onChange } ) {
	return (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			checked={ !! checked }
			onChange={ onChange }
		/>
	);
}

/**
 * The highlights: a list the owner adds to, removes from and puts in order.
 *
 * @param {Object}                    props
 * @param {Object[]}                  props.items    The highlights: { icon, text }.
 * @param {(items: Object[]) => void} props.onChange Called with the new list.
 * @return {Object} The list.
 */
function Highlights( { items, onChange } ) {
	const change = ( index, changes ) =>
		onChange(
			items.map( ( item, place ) =>
				place === index ? { ...item, ...changes } : item
			)
		);
	const move = ( index, to ) => {
		const next = [ ...items ];

		next.splice( to, 0, next.splice( index, 1 )[ 0 ] );
		onChange( next );
	};

	return (
		<>
			{ items.map( ( item, index ) => (
				<div className="wpdefcs-about-item" key={ index }>
					<Text
						label={ sprintf(
							/* translators: %d: position of the highlight in the row. */
							__( 'Highlight %d', 'definitivo-commerce-studio' ),
							index + 1
						) }
						value={ item.text }
						onChange={ ( text ) => change( index, { text } ) }
					/>
					<IconPicker
						label={ __( 'Icon', 'definitivo-commerce-studio' ) }
						value={ item.icon }
						onChange={ ( icon ) => change( index, { icon } ) }
					/>
					<div className="wpdefcs-about-item__actions">
						<Button
							size="small"
							variant="tertiary"
							disabled={ 0 === index }
							onClick={ () => move( index, index - 1 ) }
						>
							{ __( 'Move up', 'definitivo-commerce-studio' ) }
						</Button>
						<Button
							size="small"
							variant="tertiary"
							disabled={ items.length - 1 === index }
							onClick={ () => move( index, index + 1 ) }
						>
							{ __( 'Move down', 'definitivo-commerce-studio' ) }
						</Button>
						<Button
							size="small"
							variant="tertiary"
							isDestructive
							onClick={ () =>
								onChange(
									items.filter(
										( unused, place ) => place !== index
									)
								)
							}
						>
							{ __( 'Remove', 'definitivo-commerce-studio' ) }
						</Button>
					</div>
				</div>
			) ) }
			<Button
				variant="secondary"
				disabled={ items.length >= MAX_FEATURES }
				onClick={ () =>
					onChange( [ ...items, { icon: 'circle-check', text: '' } ] )
				}
			>
				{ __( 'Add a highlight', 'definitivo-commerce-studio' ) }
			</Button>
			{ items.length >= MAX_FEATURES && (
				<p className="components-base-control__help">
					{ sprintf(
						/* translators: %d: the most highlights a block shows. */
						__(
							'A block shows up to %d highlights.',
							'definitivo-commerce-studio'
						),
						MAX_FEATURES
					) }
				</p>
			) }
		</>
	);
}

/**
 * The photo: chosen in the media library, with where it is anchored and what
 * it says to who cannot see it.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @return {Object} The fields of the photo.
 */
function Photo( { attributes, setAttributes } ) {
	const { imageId, imageAlt, focalX, focalY } = attributes;
	const isShown = false !== attributes.showImage;
	const url = useSelect(
		( select ) =>
			imageId
				? select( coreStore ).getMedia( imageId, { context: 'view' } )
						?.source_url
				: undefined,
		[ imageId ]
	);

	if ( ! isShown ) {
		return (
			<div className="wpdefcs-about-photo">
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __(
						'Show the photo',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'Off, the text takes the whole block.',
						'definitivo-commerce-studio'
					) }
					checked={ false }
					onChange={ ( showImage ) => setAttributes( { showImage } ) }
				/>
			</div>
		);
	}

	return (
		<div className="wpdefcs-about-photo">
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Show the photo', 'definitivo-commerce-studio' ) }
				checked
				onChange={ ( showImage ) => setAttributes( { showImage } ) }
			/>
			<PlaceholderNotice isShown={ ! imageId } />
			{ !! imageId && url && (
				<FocalPointPicker
					__nextHasNoMarginBottom
					label={ __(
						'Part of the photo to keep in view',
						'definitivo-commerce-studio'
					) }
					url={ url }
					value={ { x: focalX ?? 0.5, y: focalY ?? 0.5 } }
					onChange={ ( point ) =>
						setAttributes( { focalX: point.x, focalY: point.y } )
					}
				/>
			) }
			<MediaUploadCheck>
				<div className="wpdefcs-about-photo__actions">
					<MediaUpload
						allowedTypes={ [ 'image' ] }
						value={ imageId || undefined }
						onSelect={ ( media ) =>
							setAttributes( {
								imageId: media?.id ?? 0,
								focalX: 0.5,
								focalY: 0.5,
							} )
						}
						render={ ( { open } ) => (
							<Button variant="secondary" onClick={ open }>
								{ imageId
									? __(
											'Replace photo',
											'definitivo-commerce-studio'
										)
									: __(
											'Choose photo',
											'definitivo-commerce-studio'
										) }
							</Button>
						) }
					/>
					{ !! imageId && (
						<Button
							variant="tertiary"
							isDestructive
							onClick={ () => setAttributes( { imageId: 0 } ) }
						>
							{ __(
								'Remove photo',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</div>
			</MediaUploadCheck>
			{ !! imageId && (
				<Text
					label={ __(
						'Text alternative',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'What the photo shows, for who cannot see it. Leave it empty when the photo is only decoration.',
						'definitivo-commerce-studio'
					) }
					value={ imageAlt }
					onChange={ ( text ) => setAttributes( { imageAlt: text } ) }
				/>
			) }
		</div>
	);
}

/**
 * The Settings tab of the About block: the content, element by element, in
 * the order the block draws it. Every panel starts closed but the first.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description, features, highlight, buttons } =
		attributes;

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );
	const setFeatures = setPart( 'features' );
	const setHighlight = setPart( 'highlight' );
	const setButton = ( index, changes ) =>
		setAttributes( {
			buttons: [ 0, 1 ].map( ( place ) => ( {
				show: true,
				text: '',
				url: '',
				opensInNewTab: false,
				icon: '',
				...buttons?.[ place ],
				...( place === index ? changes : {} ),
			} ) ),
		} );

	const buttonTitles = [
		__( 'Main button', 'definitivo-commerce-studio' ),
		__( 'Second button', 'definitivo-commerce-studio' ),
	];
	const buttonSwitches = [
		__( 'Show the main button', 'definitivo-commerce-studio' ),
		__( 'Show the second button', 'definitivo-commerce-studio' ),
	];

	return (
		<>
			<PanelBody
				title={ __( 'Title and text', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className="wpdefcs-about-fields">
					<Switch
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
					<Switch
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
							rows={ 4 }
							value={ description ?? '' }
							onChange={ ( text ) =>
								setAttributes( { description: text } )
							}
						/>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __(
					'Start from a product',
					'definitivo-commerce-studio'
				) }
				initialOpen={ false }
			>
				<div className="wpdefcs-about-fields">
					<FillFromProduct
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Label', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className="wpdefcs-about-fields">
					<Switch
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
								label={ __(
									'Icon',
									'definitivo-commerce-studio'
								) }
								value={ label?.icon }
								onChange={ ( icon ) => setLabel( { icon } ) }
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Highlights', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className="wpdefcs-about-fields">
					<Switch
						label={ __(
							'Show the highlights',
							'definitivo-commerce-studio'
						) }
						checked={ false !== features?.show }
						onChange={ ( show ) => setFeatures( { show } ) }
					/>
					{ false !== features?.show && (
						<Highlights
							items={ features?.items ?? [] }
							onChange={ ( items ) => setFeatures( { items } ) }
						/>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Fact card', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className="wpdefcs-about-fields">
					<Switch
						label={ __(
							'Show the card',
							'definitivo-commerce-studio'
						) }
						checked={ false !== highlight?.show }
						onChange={ ( show ) => setHighlight( { show } ) }
					/>
					{ false !== highlight?.show && (
						<>
							<Text
								label={ __(
									'Text in bold',
									'definitivo-commerce-studio'
								) }
								value={ highlight?.strong }
								onChange={ ( strong ) =>
									setHighlight( { strong } )
								}
							/>
							<Text
								label={ __(
									'Rest of the text',
									'definitivo-commerce-studio'
								) }
								value={ highlight?.text }
								onChange={ ( text ) =>
									setHighlight( { text } )
								}
							/>
							<IconPicker
								label={ __(
									'Icon',
									'definitivo-commerce-studio'
								) }
								value={ highlight?.icon }
								onChange={ ( icon ) =>
									setHighlight( { icon } )
								}
							/>
						</>
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Buttons', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<p className="components-base-control__help">
					{ __(
						'A button shows when it is on and has a text and a link.',
						'definitivo-commerce-studio'
					) }
				</p>
				{ [ 0, 1 ].map( ( index ) => {
					const button = buttons?.[ index ] ?? {};

					return (
						<div className="wpdefcs-about-item" key={ index }>
							<strong>{ buttonTitles[ index ] }</strong>
							<Switch
								label={ buttonSwitches[ index ] }
								checked={ false !== button.show }
								onChange={ ( show ) =>
									setButton( index, { show } )
								}
							/>
							{ false !== button.show && (
								<>
									<Text
										label={ __(
											'Button text',
											'definitivo-commerce-studio'
										) }
										value={ button.text }
										onChange={ ( text ) =>
											setButton( index, { text } )
										}
									/>
									<Text
										type="url"
										label={ __(
											'Link',
											'definitivo-commerce-studio'
										) }
										value={ button.url }
										onChange={ ( url ) =>
											setButton( index, { url } )
										}
									/>
									<Switch
										label={ __(
											'Open in a new tab',
											'definitivo-commerce-studio'
										) }
										checked={ button.opensInNewTab }
										onChange={ ( opensInNewTab ) =>
											setButton( index, {
												opensInNewTab,
											} )
										}
									/>
									<IconPicker
										label={ __(
											'Icon',
											'definitivo-commerce-studio'
										) }
										value={ button.icon }
										onChange={ ( icon ) =>
											setButton( index, { icon } )
										}
									/>
								</>
							) }
						</div>
					);
				} ) }
			</PanelBody>

			<PanelBody
				title={ __( 'Photo', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<Photo
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</PanelBody>
		</>
	);
}
