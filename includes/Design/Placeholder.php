<?php
/**
 * The drawing that stands for a photo a block has yet to get.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * A block that shows a photo is born with its place: until the owner chooses
 * the photo, the place holds a drawing of a picture, in the colors of the
 * block. The editor and the site show the same, so the layout of a block does
 * not change when the photo comes, and what is missing is seen as missing. A
 * block whose photo is turned off draws neither.
 *
 * The drawing says nothing: it is hidden from assistive technology.
 */
final class Placeholder {

	/**
	 * The class of the drawing, which the stylesheets of the blocks style
	 * (styles/_placeholder.scss).
	 */
	const CLASS_NAME = 'wpdefcs-placeholder';

	/**
	 * The drawing, to put where the photo goes.
	 *
	 * @param string $class_name The class the block gives its photo, so the
	 *                           drawing takes the place and the shape of it.
	 * @return string
	 */
	public static function render( string $class_name = '' ): string {
		return sprintf(
			'<span class="%s" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/></svg></span>',
			esc_attr( trim( self::CLASS_NAME . ' ' . $class_name ) )
		);
	}

	/**
	 * Whether a block, or one of its items, shows its photo: it does unless
	 * the owner turned it off.
	 *
	 * @param array  $attributes Block attributes, or an item of the block.
	 * @param string $name       The switch.
	 * @return bool
	 */
	public static function is_on( array $attributes, string $name = 'showImage' ): bool {
		return false !== ( $attributes[ $name ] ?? true );
	}
}
