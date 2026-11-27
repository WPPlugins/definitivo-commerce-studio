/**
 * The widths of the Hero (HERO-004): the width of the block (the full width or
 * a card of 480 to 2560 px) and, independent of it, the width of the content (from
 * 880 to 2560 px, or with no limit).
 */
import {
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import {
	BLOCK_RADIUS,
	BLOCK_RADIUS_DEFAULT,
	BLOCK_WIDTH_MAX,
	BLOCK_WIDTH_MIN,
	CONTENT_WIDTH_DEFAULT,
	CONTENT_WIDTH_MAX,
	CONTENT_WIDTH_MIN,
	CONTENT_WIDTH_NONE,
	getBlockRadius,
	getBlockWidth,
	getContentWidth,
} from '../content-width';

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @return {Object} The width of the block: the full width, or a card of some
 * pixels (the block then is always full by the alignment, and the card is
 * centered inside it) and, for a card, the rounding of its corners.
 */
export function BlockWidthField( { attributes, setAttributes } ) {
	const width = getBlockWidth( attributes.blockWidth, attributes.layoutName );
	// A card is large until another corner is chosen; the full width is square.
	const chosen = attributes.blockRadius in BLOCK_RADIUS;
	const radius =
		width > 0 || chosen
			? ( Object.keys( BLOCK_RADIUS ).find(
					( name ) =>
						BLOCK_RADIUS[ name ] ===
						getBlockRadius( attributes.blockRadius )
				) ?? BLOCK_RADIUS_DEFAULT )
			: 'none';

	return (
		<>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Block width', 'definitivo-commerce-studio' ) }
				value={ width > 0 ? 'card' : 'full' }
				options={ [
					{
						value: 'full',
						label: __( 'Full width', 'definitivo-commerce-studio' ),
					},
					{
						value: 'card',
						label: __( 'Card', 'definitivo-commerce-studio' ),
					},
				] }
				onChange={ ( mode ) =>
					setAttributes( {
						align: 'full',
						blockWidth:
							'card' === mode ? CONTENT_WIDTH_DEFAULT : '',
					} )
				}
				help={ __(
					'Full width goes from one edge of the screen to the other; a card is as wide as you say, centered, with rounded corners where it does not touch the edge.',
					'definitivo-commerce-studio'
				) }
			/>
			{ width > 0 && (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Card width (px)',
						'definitivo-commerce-studio'
					) }
					value={ width }
					min={ BLOCK_WIDTH_MIN }
					max={ BLOCK_WIDTH_MAX }
					step={ 10 }
					onChange={ ( next ) =>
						setAttributes( {
							align: 'full',
							blockWidth: next
								? `${ next }px`
								: CONTENT_WIDTH_DEFAULT,
						} )
					}
				/>
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Corner roundness', 'definitivo-commerce-studio' ) }
				value={ radius }
				options={ [
					{
						value: 'none',
						label: __( 'None', 'definitivo-commerce-studio' ),
					},
					{
						value: 'small',
						label: __(
							'Small (8 px)',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'medium',
						label: __(
							'Medium (16 px)',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'large',
						label: __(
							'Large (24 px)',
							'definitivo-commerce-studio'
						),
					},
				] }
				onChange={ ( blockRadius ) => setAttributes( { blockRadius } ) }
				help={
					width > 0
						? __(
								'The corners show only where the card does not touch the edge of the screen.',
								'definitivo-commerce-studio'
							)
						: __(
								'For a block with a margin at its sides: the corners show where it does not touch the edge of the screen.',
								'definitivo-commerce-studio'
							)
				}
			/>
		</>
	);
}

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @return {Object} The width of the content: off (no limit) or a number of pixels.
 */
export function ContentWidthField( { attributes, setAttributes } ) {
	const width = getContentWidth(
		attributes.contentWidth,
		attributes.layoutName
	);

	return (
		<>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __(
					'Limit the width of the content',
					'definitivo-commerce-studio'
				) }
				help={ __(
					'The content stays this wide, centered. The background still reaches the edge of the block.',
					'definitivo-commerce-studio'
				) }
				checked={ width > 0 }
				onChange={ ( on ) =>
					setAttributes( {
						contentWidth: on
							? CONTENT_WIDTH_DEFAULT
							: CONTENT_WIDTH_NONE,
					} )
				}
			/>
			{ width > 0 && (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Width of the content (px)',
						'definitivo-commerce-studio'
					) }
					value={ width }
					min={ CONTENT_WIDTH_MIN }
					max={ CONTENT_WIDTH_MAX }
					step={ 10 }
					onChange={ ( next ) =>
						setAttributes( {
							contentWidth: next ? `${ next }px` : '',
						} )
					}
				/>
			) }
		</>
	);
}
