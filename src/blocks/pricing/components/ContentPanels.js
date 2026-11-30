import {
	Button,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import IconPicker from '../../../editor/IconPicker';
import { MAX_PLANS, toPlan } from '../content';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const FIELDS = 'wpdefcs-pricing-fields';
const ACTIONS = 'wpdefcs-pricing-actions';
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
 * A text of more than one line of the sidebar.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the text is.
 * @param {string}                 props.value    The text.
 * @param {(text: string) => void} props.onChange Called with the new text.
 * @param {string}                 props.help     Explanation under the field.
 * @param {number}                 props.rows     Lines the field shows.
 * @return {Object} The field.
 */
function Lines( { label, value, onChange, help, rows = 3 } ) {
	return (
		<TextareaControl
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			rows={ rows }
			value={ value ?? '' }
			onChange={ onChange }
		/>
	);
}

/**
 * The fields of one plan: whether it is the featured one, what it says, the
 * list of what it has and its button.
 *
 * @param {Object}                    props
 * @param {Object}                    props.plan     The plan.
 * @param {(changes: Object) => void} props.onChange Called with what changed.
 * @return {Object} The fields.
 */
function PlanFields( { plan, onChange } ) {
	const setButton = ( changes ) =>
		onChange( { button: { ...plan.button, ...changes } } );

	return (
		<div className={ FIELDS }>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Featured plan', 'definitivo-commerce-studio' ) }
				help={ __(
					'The featured plan is drawn over a dark color, to stand out from the others.',
					'definitivo-commerce-studio'
				) }
				checked={ !! plan.featured }
				onChange={ ( featured ) => onChange( { featured } ) }
			/>
			<Text
				label={ __( 'Name of the plan', 'definitivo-commerce-studio' ) }
				value={ plan.name }
				onChange={ ( name ) => onChange( { name } ) }
			/>
			<Text
				label={ __( 'Price', 'definitivo-commerce-studio' ) }
				help={ __(
					'As it is to be read, with the currency: $49, R$ 297, Free.',
					'definitivo-commerce-studio'
				) }
				value={ plan.price }
				onChange={ ( price ) => onChange( { price } ) }
			/>
			<Lines
				label={ __( 'Beside the price', 'definitivo-commerce-studio' ) }
				help={ __(
					'What the price is for, in one or two short lines: per month, one payment.',
					'definitivo-commerce-studio'
				) }
				rows={ 2 }
				value={ plan.period }
				onChange={ ( period ) => onChange( { period } ) }
			/>
			<Lines
				label={ __( 'Text', 'definitivo-commerce-studio' ) }
				rows={ 2 }
				value={ plan.text }
				onChange={ ( text ) => onChange( { text } ) }
			/>
			<Lines
				label={ __(
					'What the plan has',
					'definitivo-commerce-studio'
				) }
				help={ __(
					'One line for each item. Start a line with a hyphen (-) for something this plan does not have.',
					'definitivo-commerce-studio'
				) }
				rows={ 6 }
				value={ plan.features }
				onChange={ ( features ) => onChange( { features } ) }
			/>
			<Text
				label={ __( 'Button text', 'definitivo-commerce-studio' ) }
				value={ plan.button.text }
				onChange={ ( text ) => setButton( { text } ) }
			/>
			<Text
				type="url"
				label={ __( 'Link', 'definitivo-commerce-studio' ) }
				help={ __(
					'A button with no text or no link is not shown.',
					'definitivo-commerce-studio'
				) }
				value={ plan.button.url }
				onChange={ ( url ) => setButton( { url } ) }
			/>
			<IconPicker
				label={ ICON }
				value={ plan.button.icon }
				onChange={ ( icon ) => setButton( { icon } ) }
			/>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __(
					'Open in a new tab',
					'definitivo-commerce-studio'
				) }
				checked={ !! plan.button.opensInNewTab }
				onChange={ ( opensInNewTab ) => setButton( { opensInNewTab } ) }
			/>
			<Text
				label={ __(
					'Note under the button',
					'definitivo-commerce-studio'
				) }
				help={ __(
					'A short line, such as the guarantee.',
					'definitivo-commerce-studio'
				) }
				value={ plan.note }
				onChange={ ( note ) => onChange( { note } ) }
			/>
			<Text
				label={ __( 'Badge', 'definitivo-commerce-studio' ) }
				help={ __(
					'A few words at the top of the plan, such as "Most chosen".',
					'definitivo-commerce-studio'
				) }
				value={ plan.badge }
				onChange={ ( badge ) => onChange( { badge } ) }
			/>
		</div>
	);
}

/**
 * The Settings tab of the Pricing Table block: the heading, then a panel for
 * each plan, in the order the block draws them. Every panel starts closed but
 * the first.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const { label, heading, description } = attributes;
	const plans = attributes.plans ?? [];

	// An element is an object: a change replaces the object, with the rest of
	// it as it was.
	const setPart = ( name ) => ( changes ) =>
		setAttributes( { [ name ]: { ...attributes[ name ], ...changes } } );
	const setLabel = setPart( 'label' );
	const setHeading = setPart( 'heading' );
	const setPlans = ( next ) => setAttributes( { plans: next } );
	const changePlan = ( index, changes ) =>
		setPlans(
			plans.map( ( plan, place ) =>
				place === index ? { ...toPlan( plan ), ...changes } : plan
			)
		);
	const movePlan = ( index, to ) => {
		const next = [ ...plans ];

		next.splice( to, 0, next.splice( index, 1 )[ 0 ] );
		setPlans( next );
	};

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
									'Words of the title, as they are written in it, that take the accent color.',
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
									'The names of the plans are one level below it.',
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
						<Lines
							label={ __( 'Text', 'definitivo-commerce-studio' ) }
							value={ description }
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

			{ plans.map( ( plan, index ) => (
				<PanelBody
					key={ index }
					title={
						plan?.name
							? sprintf(
									/* translators: 1: position of the plan; 2: its name. */
									__(
										'Plan %1$d: %2$s',
										'definitivo-commerce-studio'
									),
									index + 1,
									plan.name
								)
							: sprintf(
									/* translators: %d: position of the plan. */
									__(
										'Plan %d',
										'definitivo-commerce-studio'
									),
									index + 1
								)
					}
					initialOpen={ false }
				>
					<PlanFields
						plan={ toPlan( plan ) }
						onChange={ ( changes ) => changePlan( index, changes ) }
					/>
					<div className={ ACTIONS }>
						<Button
							size="small"
							variant="tertiary"
							disabled={ 0 === index }
							onClick={ () => movePlan( index, index - 1 ) }
						>
							{ __( 'Move up', 'definitivo-commerce-studio' ) }
						</Button>
						<Button
							size="small"
							variant="tertiary"
							disabled={ plans.length - 1 === index }
							onClick={ () => movePlan( index, index + 1 ) }
						>
							{ __( 'Move down', 'definitivo-commerce-studio' ) }
						</Button>
						<Button
							size="small"
							variant="tertiary"
							isDestructive
							onClick={ () =>
								setPlans(
									plans.filter(
										( unused, place ) => place !== index
									)
								)
							}
						>
							{ __(
								'Remove plan',
								'definitivo-commerce-studio'
							) }
						</Button>
					</div>
				</PanelBody>
			) ) }

			<PanelBody
				title={ __( 'Plans', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<Button
						variant="secondary"
						disabled={ plans.length >= MAX_PLANS }
						onClick={ () => setPlans( [ ...plans, toPlan() ] ) }
					>
						{ __( 'Add a plan', 'definitivo-commerce-studio' ) }
					</Button>
					<p className="components-base-control__help">
						{ sprintf(
							/* translators: %d: the most plans a block shows. */
							__(
								'A block shows up to %d plans, side by side. Each plan has a panel of its own above.',
								'definitivo-commerce-studio'
							),
							MAX_PLANS
						) }
					</p>
				</div>
			</PanelBody>
		</>
	);
}
