<?php
/**
 * Stored design values as CSS.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Converts what the blocks' design panels store into CSS.
 *
 * Only the forms the panels produce are accepted; anything else becomes an
 * empty string, which keeps the block's default. The results are safe to
 * print in a style attribute.
 */
final class CssValue {

	/**
	 * Block widths that follow the theme's layout settings.
	 */
	const LAYOUT_WIDTHS = array(
		'content' => 'var(--wp--style--global--content-size, 100%)',
		'wide'    => 'var(--wp--style--global--wide-size, 100%)',
	);

	/**
	 * Convert a stored size to CSS.
	 *
	 * Accepts a theme preset of the given type ("var:preset|spacing|50") or a
	 * plain length such as "24px" or "1.25rem". Anything else is dropped.
	 *
	 * @param mixed  $value       Stored size.
	 * @param string $preset_type Preset type the size may reference, if any.
	 * @return string CSS value, or an empty string for the default.
	 */
	public static function size( $value, string $preset_type = '' ): string {
		if ( ! is_string( $value ) || '' === $value ) {
			return '';
		}

		if ( '' !== $preset_type && preg_match( '/^var:preset\|' . preg_quote( $preset_type, '/' ) . '\|([a-z0-9-]+)$/', $value, $matches ) ) {
			return 'var(--wp--preset--' . $preset_type . '--' . $matches[1] . ')';
		} elseif ( ! preg_match( '/^(0|\d{1,4}(\.\d{1,3})?(px|em|rem|%|vw|vh))$/', $value ) ) {
			return '';
		}

		// A unitless zero breaks the calc() and max() the stylesheets build on.
		return '0' === $value ? '0px' : $value;
	}

	/**
	 * Convert a stored color to CSS.
	 *
	 * Palette colors are stored as "var:preset|color|slug" so they follow the
	 * theme. Custom colors are kept only as hex, including 8-digit hex with
	 * alpha, which is what the editor's color picker produces and what inline
	 * styles accept (safecss_filter_attr() drops rgb() and hsl()).
	 *
	 * @param mixed $value Stored color.
	 * @return string CSS color, or an empty string.
	 */
	public static function color( $value ): string {
		if ( ! is_string( $value ) || '' === $value ) {
			return '';
		}

		if ( preg_match( '/^var:preset\|color\|([a-z0-9-]+)$/', $value, $matches ) ) {
			return 'var(--wp--preset--color--' . $matches[1] . ')';
		}

		return preg_match( '/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value ) ? $value : '';
	}

	/**
	 * Convert a stored block width to CSS: the theme's content or wide
	 * width, a dimension preset, or a typed length.
	 *
	 * @param mixed $value Stored width.
	 * @return string CSS width, or an empty string for the full width.
	 */
	public static function width( $value ): string {
		if ( is_string( $value ) && isset( self::LAYOUT_WIDTHS[ $value ] ) ) {
			return self::LAYOUT_WIDTHS[ $value ];
		}

		return self::size( $value, 'dimension' );
	}

	/**
	 * Join CSS declarations for a style attribute, skipping empty values.
	 *
	 * @param array<string, string|int> $declarations Values by property.
	 * @return string
	 */
	public static function declarations( array $declarations ): string {
		$css = '';

		foreach ( $declarations as $property => $value ) {
			if ( '' !== (string) $value ) {
				$css .= $property . ':' . $value . ';';
			}
		}

		return $css;
	}
}
