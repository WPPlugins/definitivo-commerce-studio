/**
 * A setting that has one value per device (Desktop, Tablet and Mobile).
 *
 * Shows the control for the device being previewed, and marks the devices
 * whose value differs from the desktop one, so editors see where a block
 * behaves differently.
 */
import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { desktop, mobile, tablet } from '@wordpress/icons';

import './responsive-control.scss';

const DEVICE_LABELS = {
	Desktop: __( 'Desktop', 'definitivo-commerce-studio' ),
	Tablet: __( 'Tablet', 'definitivo-commerce-studio' ),
	Mobile: __( 'Mobile', 'definitivo-commerce-studio' ),
};

const DEVICE_ICONS = { Desktop: desktop, Tablet: tablet, Mobile: mobile };

/**
 * @param {Object}                      props
 * @param {string}                      props.label    Name of the setting.
 * @param {Object}                      props.values   Value per device: Desktop, Tablet and Mobile.
 * @param {string}                      props.device   Device shown.
 * @param {(device: string) => void}    props.onDevice Called with the device chosen.
 * @param {(device: string) => Element} props.children Renders the control for a device.
 */
export default function ResponsiveControl( {
	label,
	values,
	device,
	onDevice,
	children,
} ) {
	return (
		<div className="wpdefcs-responsive-control">
			<div className="wpdefcs-responsive-control__header">
				<span className="wpdefcs-responsive-control__label">
					{ label }
				</span>
				<div
					className="wpdefcs-responsive-control__devices"
					role="group"
					aria-label={ __( 'Device', 'definitivo-commerce-studio' ) }
				>
					{ Object.keys( DEVICE_LABELS ).map( ( name ) => {
						const isDifferent =
							'Desktop' !== name &&
							values[ name ] !== values.Desktop;

						return (
							<Button
								key={ name }
								className={
									isDifferent ? 'is-different' : undefined
								}
								size="small"
								icon={ DEVICE_ICONS[ name ] }
								label={ DEVICE_LABELS[ name ] }
								isPressed={ name === device }
								onClick={ () => onDevice( name ) }
							/>
						);
					} ) }
				</div>
			</div>
			{ children( device ) }
		</div>
	);
}
