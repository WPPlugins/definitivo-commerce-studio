import {
	BaseControl,
	Button,
	Dropdown,
	SearchControl,
} from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import { getIconLabel, hasIcon, Icon, searchIcons } from './icons';
import './icon-picker.scss';

/**
 * The choice of an icon: a button with the one in use, and a search by name (in
 * English and in the language of the editor) with a grid of the icons. What is
 * stored is the name.
 *
 * @param {Object}                 props
 * @param {string}                 props.label    What the icon is for.
 * @param {string}                 props.value    Name of the icon in use, or empty.
 * @param {(name: string) => void} props.onChange Called with a name, or empty for none.
 * @return {Object} The picker.
 */
export default function IconPicker( { label, value, onChange } ) {
	const [ query, setQuery ] = useState( '' );
	const found = searchIcons( query );
	const id = useInstanceId( IconPicker, 'wpdefcs-icon-picker' );

	return (
		<BaseControl
			__nextHasNoMarginBottom
			id={ id }
			label={ label }
			className="wpdefcs-icon-picker-field"
		>
			<Dropdown
				className="wpdefcs-icon-picker"
				popoverProps={ { placement: 'bottom-start' } }
				renderToggle={ ( { isOpen, onToggle } ) => (
					<Button
						id={ id }
						variant="secondary"
						aria-expanded={ isOpen }
						onClick={ onToggle }
					>
						{ hasIcon( value ) ? (
							<>
								<Icon name={ value } />
								<span>{ getIconLabel( value ) }</span>
							</>
						) : (
							__( 'No icon', 'definitivo-commerce-studio' )
						) }
					</Button>
				) }
				renderContent={ ( { onClose } ) => (
					<div className="wpdefcs-icon-picker__panel">
						<SearchControl
							__nextHasNoMarginBottom
							label={ __(
								'Search icons',
								'definitivo-commerce-studio'
							) }
							value={ query }
							onChange={ setQuery }
						/>
						<div
							className="wpdefcs-icon-picker__grid"
							role="listbox"
							aria-label={ label }
						>
							<Button
								variant={ value ? 'tertiary' : 'primary' }
								onClick={ () => {
									onChange( '' );
									onClose();
								} }
							>
								{ __(
									'No icon',
									'definitivo-commerce-studio'
								) }
							</Button>
							{ found.map( ( name ) => (
								<Button
									key={ name }
									role="option"
									aria-selected={ name === value }
									variant={
										name === value ? 'primary' : 'tertiary'
									}
									label={ getIconLabel( name ) }
									showTooltip
									onClick={ () => {
										onChange( name );
										onClose();
									} }
								>
									<Icon name={ name } />
								</Button>
							) ) }
						</div>
						{ ! found.length && (
							<p>
								{ __(
									'No icon matches.',
									'definitivo-commerce-studio'
								) }
							</p>
						) }
					</div>
				) }
			/>
		</BaseControl>
	);
}
