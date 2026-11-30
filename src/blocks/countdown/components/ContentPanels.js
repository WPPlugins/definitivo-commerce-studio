import {
	CheckboxControl,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import ProductPicker from '../../../editor/ProductPicker';
import {
	fromDuration,
	getDays,
	MAX_VISITOR_MINUTES,
	toDuration,
	toggleDay,
	UNITS,
} from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-countdown-fields';

// The days of the week, as the server counts them: Sunday is 0.
const DAYS = [
	__( 'Sunday', 'definitivo-commerce-studio' ),
	__( 'Monday', 'definitivo-commerce-studio' ),
	__( 'Tuesday', 'definitivo-commerce-studio' ),
	__( 'Wednesday', 'definitivo-commerce-studio' ),
	__( 'Thursday', 'definitivo-commerce-studio' ),
	__( 'Friday', 'definitivo-commerce-studio' ),
	__( 'Saturday', 'definitivo-commerce-studio' ),
];

// The name of each unit, which is also what the block writes under its
// number until another is written.
const UNIT_NAMES = {
	days: __( 'Days', 'definitivo-commerce-studio' ),
	hours: __( 'Hours', 'definitivo-commerce-studio' ),
	minutes: __( 'Minutes', 'definitivo-commerce-studio' ),
	seconds: __( 'Seconds', 'definitivo-commerce-studio' ),
};

/**
 * A line of text of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 * @param {string}                 props.type     Kind of field, when it is not a text.
 */
function Text( { label, value, onChange, help, type, ...props } ) {
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			type={ type }
			value={ value ?? '' }
			onChange={ onChange }
			{ ...props }
		/>
	);
}

/**
 * The Settings tab of the Countdown block: what it counts to, what happens
 * when it ends, the units it shows and, around the count, the heading, the
 * label and the button.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description, button, mode, timerOnly } = attributes;
	const setLabel = ( changes ) =>
		setAttributes( { label: { ...label, ...changes } } );
	const setHeading = ( changes ) =>
		setAttributes( { heading: { ...heading, ...changes } } );
	const setButton = ( changes ) =>
		setAttributes( { button: { ...button, ...changes } } );
	const days = getDays( attributes );
	const duration = toDuration( attributes.visitorMinutes );
	const unitLabels = attributes.unitLabels ?? {};
	const fromPage = 'page' === attributes.productSource;
	const hasSpan = 'date' === mode || 'sale' === mode;
	const usesSpan = [ 'rings', 'bar' ].includes( attributes.layoutName );

	return (
		<>
			<PanelBody
				title={ __(
					'What it counts to',
					'definitivo-commerce-studio'
				) }
				initialOpen
			>
				<div className={ FIELDS }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'The countdown ends at',
							'definitivo-commerce-studio'
						) }
						value={ mode }
						options={ [
							{
								value: 'date',
								label: __(
									'A date and a time',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'sale',
								label: __(
									'The end of the sale of a product',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'recurring',
								label: __(
									'A time of the day, every day',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'visitor',
								label: __(
									'A time counted for each visitor',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ ( next ) => setAttributes( { mode: next } ) }
					/>

					{ 'date' === mode && (
						<Text
							type="datetime-local"
							label={ __(
								'Date and time',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'In the time zone of the site (Settings, General), whatever the one of who visits.',
								'definitivo-commerce-studio'
							) }
							value={ String( attributes.endDate ?? '' ).slice(
								0,
								16
							) }
							onChange={ ( endDate ) =>
								setAttributes( { endDate } )
							}
						/>
					) }

					{ 'sale' === mode && (
						<>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Which product',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'The countdown reads the end of the sale from the product, as it is scheduled in the store. With no sale scheduled, the block is not shown.',
									'definitivo-commerce-studio'
								) }
								value={ fromPage ? 'page' : 'manual' }
								options={ [
									{
										value: 'manual',
										label: __(
											'A product I choose',
											'definitivo-commerce-studio'
										),
									},
									{
										value: 'page',
										label: __(
											'The product of the page',
											'definitivo-commerce-studio'
										),
									},
								] }
								onChange={ ( productSource ) =>
									setAttributes( { productSource } )
								}
							/>
							{ ! fromPage && (
								<ProductPicker
									max={ 1 }
									productIds={
										attributes.productId
											? [ attributes.productId ]
											: []
									}
									onChange={ ( ids ) =>
										setAttributes( {
											productId: ids[ 0 ] ?? 0,
										} )
									}
									label={ __(
										'Choose a product',
										'definitivo-commerce-studio'
									) }
									help={ __(
										'Type to search the catalog.',
										'definitivo-commerce-studio'
									) }
								/>
							) }
						</>
					) }

					{ 'recurring' === mode && (
						<>
							<Text
								type="time"
								label={ __(
									'Time of the day',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'In the time zone of the site. When the time comes, the countdown starts again for the next day it is on.',
									'definitivo-commerce-studio'
								) }
								value={ attributes.recurTime }
								onChange={ ( recurTime ) =>
									setAttributes( { recurTime } )
								}
							/>
							<fieldset className="wpdefcs-countdown-days">
								<legend>
									{ __(
										'On these days',
										'definitivo-commerce-studio'
									) }
								</legend>
								{ DAYS.map( ( name, day ) => (
									<CheckboxControl
										key={ day }
										__nextHasNoMarginBottom
										label={ name }
										checked={ days.includes( day ) }
										onChange={ ( isOn ) =>
											setAttributes( {
												recurDays: toggleDay(
													attributes,
													day,
													isOn
												),
											} )
										}
									/>
								) ) }
							</fieldset>
						</>
					) }

					{ 'visitor' === mode && (
						<>
							<div className="wpdefcs-countdown-pair">
								<Text
									type="number"
									min={ 1 }
									label={ __(
										'It lasts',
										'definitivo-commerce-studio'
									) }
									value={ String( duration.value ) }
									onChange={ ( value ) =>
										setAttributes( {
											visitorMinutes: fromDuration(
												value,
												duration.unit
											),
										} )
									}
								/>
								<SelectControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									label={ __(
										'Unit',
										'definitivo-commerce-studio'
									) }
									value={ duration.unit }
									options={ [
										{
											value: 'minutes',
											label: UNIT_NAMES.minutes,
										},
										{
											value: 'hours',
											label: UNIT_NAMES.hours,
										},
										{
											value: 'days',
											label: UNIT_NAMES.days,
										},
									] }
									onChange={ ( unit ) =>
										setAttributes( {
											visitorMinutes: fromDuration(
												duration.value,
												unit
											),
										} )
									}
								/>
							</div>
							{ attributes.visitorMinutes >=
								MAX_VISITOR_MINUTES && (
								<p className="wpdefcs-panel-help">
									{ __(
										'Thirty days is the longest a countdown for a visitor lasts.',
										'definitivo-commerce-studio'
									) }
								</p>
							) }
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'When the visitor comes back after it ended',
									'definitivo-commerce-studio'
								) }
								value={ attributes.visitorRestart }
								options={ [
									{
										value: 'never',
										label: __(
											'It stays ended',
											'definitivo-commerce-studio'
										),
									},
									{
										value: 'visit',
										label: __(
											'It starts again',
											'definitivo-commerce-studio'
										),
									},
								] }
								onChange={ ( visitorRestart ) =>
									setAttributes( { visitorRestart } )
								}
							/>
							<Text
								label={ __(
									'Name of the offer',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Optional. Countdowns with the same name, on any page, are one for the visitor. With no name, each page has its own.',
									'definitivo-commerce-studio'
								) }
								value={ attributes.offerName }
								onChange={ ( offerName ) =>
									setAttributes( { offerName } )
								}
							/>
							<p className="wpdefcs-countdown-warning">
								{ __(
									'The countdown starts when each visitor first opens the page and is kept in the browser of the visitor. Use it for an offer that really ends for that visitor: a countdown for an offer that does not end is misleading, and against consumer law in many countries.',
									'definitivo-commerce-studio'
								) }
							</p>
						</>
					) }

					{ hasSpan && usesSpan && (
						<Text
							type="number"
							min={ 1 }
							max={ 365 }
							label={ __(
								'Days the bar is full with',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'The bar and the first ring are full when this many days are left, and empty as the time goes by. A sale with a start date is measured from it instead.',
								'definitivo-commerce-studio'
							) }
							value={ String( attributes.spanDays ?? 7 ) }
							onChange={ ( value ) =>
								setAttributes( {
									spanDays: Math.min(
										365,
										Math.max(
											1,
											parseInt( value, 10 ) || 1
										)
									),
								} )
							}
						/>
					) }
				</div>
			</PanelBody>

			{ 'recurring' !== mode && (
				<PanelBody
					title={ __( 'When it ends', 'definitivo-commerce-studio' ) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'At zero',
								'definitivo-commerce-studio'
							) }
							value={ attributes.onEnd }
							options={ [
								{
									value: 'message',
									label: __(
										'Show a message in the place of the numbers',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'hide',
									label: __(
										'Hide the block',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'zeros',
									label: __(
										'Keep the numbers at zero',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'redirect',
									label: __(
										'Go to another address',
										'definitivo-commerce-studio'
									),
								},
							] }
							onChange={ ( onEnd ) => setAttributes( { onEnd } ) }
						/>
						{ 'message' === attributes.onEnd && (
							<Text
								label={ __(
									'Message',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Empty says “This offer has ended.”',
									'definitivo-commerce-studio'
								) }
								value={ attributes.endMessage }
								onChange={ ( endMessage ) =>
									setAttributes( { endMessage } )
								}
							/>
						) }
						{ 'redirect' === attributes.onEnd && (
							<Text
								type="url"
								label={ __(
									'Address',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Who is on the page when the countdown ends, or opens it afterwards, is taken there. With no address, the block is hidden instead.',
									'definitivo-commerce-studio'
								) }
								value={ attributes.endUrl }
								onChange={ ( endUrl ) =>
									setAttributes( { endUrl } )
								}
							/>
						) }
					</div>
				</PanelBody>
			) }

			<PanelBody
				title={ __( 'Units', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					{ UNITS.map( ( [ unit, name ] ) => (
						<ToggleControl
							key={ unit }
							__nextHasNoMarginBottom
							label={ UNIT_NAMES[ unit ] }
							checked={ false !== attributes[ name ] }
							onChange={ ( isOn ) =>
								setAttributes( { [ name ]: isOn } )
							}
						/>
					) ) }
					<p className="wpdefcs-panel-help">
						{ __(
							'The first unit shown holds what is above it: with no days, two days are 48 hours.',
							'definitivo-commerce-studio'
						) }
					</p>
					{ UNITS.filter(
						( [ , name ] ) => false !== attributes[ name ]
					).map( ( [ unit ] ) => (
						<Text
							key={ unit }
							label={ sprintf(
								/* translators: %s: a unit of time, such as "Days". */
								__(
									'Name written for: %s',
									'definitivo-commerce-studio'
								),
								UNIT_NAMES[ unit ]
							) }
							placeholder={ UNIT_NAMES[ unit ] }
							value={ unitLabels[ unit ] }
							onChange={ ( text ) =>
								setAttributes( {
									unitLabels: {
										...unitLabels,
										[ unit ]: text,
									},
								} )
							}
						/>
					) ) }
					<Text
						type="number"
						min={ 0 }
						max={ 1440 }
						label={ __(
							'Minutes of hurry',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'In the last minutes, the numbers take the color of the hurry, chosen in the styles. Zero turns it off.',
							'definitivo-commerce-studio'
						) }
						value={ String( attributes.urgentMinutes ?? 0 ) }
						onChange={ ( value ) =>
							setAttributes( {
								urgentMinutes: Math.min(
									1440,
									Math.max( 0, parseInt( value, 10 ) || 0 )
								),
							} )
						}
					/>
				</div>
			</PanelBody>

			<PanelBody
				title={ __(
					'Around the countdown',
					'definitivo-commerce-studio'
				) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Only the countdown',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'With no title, text or button, and as wide as where it is put: a piece for another section, such as a column beside a title.',
							'definitivo-commerce-studio'
						) }
						checked={ !! timerOnly }
						onChange={ ( isOn ) =>
							setAttributes( {
								timerOnly: isOn,
								// A piece takes the width of its place; a
								// section is full by its alignment.
								align: isOn ? '' : 'full',
							} )
						}
					/>
				</div>
			</PanelBody>

			{ ! timerOnly && (
				<>
					<PanelBody
						title={ __(
							'Title and text',
							'definitivo-commerce-studio'
						) }
						initialOpen={ false }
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
										onChange={ ( text ) =>
											setHeading( { text } )
										}
									/>
									<Text
										label={ __(
											'Words to highlight',
											'definitivo-commerce-studio'
										) }
										help={ __(
											'Words of the title, written as they are in it, that take another color.',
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
										options={ HEADING_LEVELS.map(
											( level ) => ( {
												value: String( level ),
												label: `H${ level }`,
											} )
										) }
										onChange={ ( level ) =>
											setHeading( {
												level: Number( level ),
											} )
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
									label={ __(
										'Text',
										'definitivo-commerce-studio'
									) }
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
										onChange={ ( text ) =>
											setLabel( { text } )
										}
									/>
									<IconPicker
										label={ __(
											'Icon',
											'definitivo-commerce-studio'
										) }
										value={ label?.icon }
										onChange={ ( icon ) =>
											setLabel( { icon } )
										}
									/>
								</>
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
									'Show the button',
									'definitivo-commerce-studio'
								) }
								checked={ false !== attributes.showButton }
								onChange={ ( showButton ) =>
									setAttributes( { showButton } )
								}
							/>
							{ false !== attributes.showButton && (
								<>
									<Text
										label={ __(
											'Button text',
											'definitivo-commerce-studio'
										) }
										value={ button?.text }
										onChange={ ( text ) =>
											setButton( { text } )
										}
									/>
									<Text
										label={ __(
											'Link',
											'definitivo-commerce-studio'
										) }
										help={ __(
											'An address, or an anchor of the page such as #buy. A button with no link is not shown.',
											'definitivo-commerce-studio'
										) }
										value={ button?.url }
										onChange={ ( url ) =>
											setButton( { url } )
										}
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
									<IconPicker
										label={ __(
											'Icon after the text',
											'definitivo-commerce-studio'
										) }
										value={ button?.icon }
										onChange={ ( icon ) =>
											setButton( { icon } )
										}
									/>
								</>
							) }
						</div>
					</PanelBody>
				</>
			) }
		</>
	);
}
