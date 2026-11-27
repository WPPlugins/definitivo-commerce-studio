/**
 * The fields that have a value for each device (HERO-002, E6): the height and
 * the focal point of the image. The desktop's
 * is the attribute without a suffix; the tablet's and the phone's are empty
 * until they are set, and an empty one is the value of the larger device. The
 * device shown is the one the editor previews.
 */
import { Button, RangeControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import ResponsiveControl from '../../../editor/ResponsiveControl';

const HEIGHTS = [
	{
		value: 'content',
		label: __( 'Content', 'definitivo-commerce-studio' ),
	},
	{ value: 'large', label: __( 'Large', 'definitivo-commerce-studio' ) },
	{
		value: 'full',
		label: __( 'Full screen', 'definitivo-commerce-studio' ),
	},
];

/**
 * @param {string} name   The attribute of the desktop.
 * @param {string} device Desktop, Tablet or Mobile.
 * @return {string} The attribute of the device.
 */
export function getAttributeName( name, device ) {
	return 'Desktop' === device ? name : `${ name }${ device }`;
}

/**
 * The value each device really has: its own, or the one of the larger device.
 *
 * @param {Object} attributes Block attributes.
 * @param {string} name       The attribute of the desktop.
 * @return {{Desktop: string, Tablet: string, Mobile: string}} The values.
 */
export function getValuesByDevice( attributes, name ) {
	const desktop = attributes[ name ];
	const tablet = attributes[ `${ name }Tablet` ] || desktop;
	const mobile = attributes[ `${ name }Mobile` ] || tablet;

	return { Desktop: desktop, Tablet: tablet, Mobile: mobile };
}

const SAME = {
	value: '',
	label: __( 'Same as the larger device', 'definitivo-commerce-studio' ),
};

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {string}                    props.device        The device shown.
 * @param {(device: string) => void}  props.onDevice      Changes the device.
 * @param {Element}                   props.help          What the desktop's field explains.
 * @return {Object} The height, for each device.
 */
export function HeightField( {
	attributes,
	setAttributes,
	device,
	onDevice,
	help,
} ) {
	return (
		<ResponsiveControl
			label={ __( 'Height', 'definitivo-commerce-studio' ) }
			values={ getValuesByDevice( attributes, 'height' ) }
			device={ device }
			onDevice={ onDevice }
		>
			{ ( current ) => (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Height', 'definitivo-commerce-studio' ) }
					hideLabelFromVision
					value={
						attributes[ getAttributeName( 'height', current ) ]
					}
					options={
						'Desktop' === current ? HEIGHTS : [ SAME, ...HEIGHTS ]
					}
					help={ help }
					onChange={ ( value ) =>
						setAttributes( {
							[ getAttributeName( 'height', current ) ]: value,
						} )
					}
				/>
			) }
		</ResponsiveControl>
	);
}

/**
 * The focal point: the desktop's and the tablet's are the same (the tablet has
 * none of its own); the phone's can differ.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {string}                    props.device        The device shown.
 * @param {(device: string) => void}  props.onDevice      Changes the device.
 * @return {Object} The two ranges, for each device.
 */
export function FocalFields( { attributes, setAttributes, device, onDevice } ) {
	const isMobile = 'Mobile' === device;
	const x = isMobile ? attributes.focalXMobile : '';
	const y = isMobile ? attributes.focalYMobile : '';
	const point = ( own, desktop ) =>
		'' !== own && undefined !== own ? Number( own ) : desktop;

	return (
		<ResponsiveControl
			label={ __( 'Focal point', 'definitivo-commerce-studio' ) }
			values={ {
				Desktop: `${ attributes.focalX }:${ attributes.focalY }`,
				Tablet: `${ attributes.focalX }:${ attributes.focalY }`,
				Mobile: `${ point( attributes.focalXMobile, attributes.focalX ) }:${ point(
					attributes.focalYMobile,
					attributes.focalY
				) }`,
			} }
			device={ device }
			onDevice={ onDevice }
		>
			{ () => (
				<>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Horizontal',
							'definitivo-commerce-studio'
						) }
						value={
							isMobile
								? point( x, attributes.focalX )
								: attributes.focalX
						}
						min={ 0 }
						max={ 100 }
						onChange={ ( value ) =>
							setAttributes(
								isMobile
									? { focalXMobile: String( value ) }
									: { focalX: value }
							)
						}
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __( 'Vertical', 'definitivo-commerce-studio' ) }
						value={
							isMobile
								? point( y, attributes.focalY )
								: attributes.focalY
						}
						min={ 0 }
						max={ 100 }
						onChange={ ( value ) =>
							setAttributes(
								isMobile
									? { focalYMobile: String( value ) }
									: { focalY: value }
							)
						}
					/>
					{ isMobile && ( x || y ) && (
						<Button
							variant="tertiary"
							onClick={ () =>
								setAttributes( {
									focalXMobile: '',
									focalYMobile: '',
								} )
							}
						>
							{ __(
								'Same as the larger device',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</>
			) }
		</ResponsiveControl>
	);
}
