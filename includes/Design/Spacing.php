<?php
/**
 * The room around the content of a block, which its owner may choose.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * A block keeps its content away from its edges by a room that follows the
 * width of the screen. Its owner may say another one, above and below the
 * content ("paddingY") and at its sides ("paddingX"): a length, or a spacing
 * of the theme. Empty keeps the room of the block, and zero takes it away.
 *
 * It is a common resource: the stylesheet of each block reads the two
 * variables this class gives, named after the root class of the block
 * ("--wpdefcs-faq-pad-y"), and the editor has the panel of
 * src/editor/SpacingPanel.js.
 */
final class Spacing {

	/**
	 * The attributes of the room, with the end of the name of their variable.
	 */
	const ATTRIBUTES = array(
		'paddingY' => 'pad-y',
		'paddingX' => 'pad-x',
	);

	/**
	 * The room chosen in a block, as CSS: empty for what is not a length nor
	 * a spacing of the theme.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $name       paddingY or paddingX.
	 * @return string
	 */
	public static function get( array $attributes, string $name ): string {
		return isset( self::ATTRIBUTES[ $name ] ) ? CssValue::size( $attributes[ $name ] ?? '', 'spacing' ) : '';
	}

	/**
	 * The CSS variables of the room chosen in a block: none for a block that
	 * keeps its own.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $root       Root class of the block.
	 * @return array<string, string>
	 */
	public static function get_variables( array $attributes, string $root ): array {
		$variables = array();

		foreach ( self::ATTRIBUTES as $name => $end ) {
			$value = self::get( $attributes, $name );

			if ( '' !== $value ) {
				$variables[ '--' . $root . '-' . $end ] = $value;
			}
		}

		return $variables;
	}
}
