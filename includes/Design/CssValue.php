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
	 * A size that follows the screen between a smallest and a largest value:
	 * "clamp(2rem, 4vw, 4rem)" or "clamp(17px, 0.3vw + 15px, 19px)". Three
	 * parts, each a length, the middle one a length or the sum of two.
	 */
	const CLAMP = '/^clamp\(\s*\d{1,4}(?:\.\d{1,4})?(?:px|em|rem|%|vw|vh|cqi)\s*,\s*\d{1,4}(?:\.\d{1,4})?(?:px|em|rem|%|vw|vh|cqi)(\s*\+\s*\d{1,4}(?:\.\d{1,4})?(?:px|em|rem|%|vw|vh|cqi))?\s*,\s*\d{1,4}(?:\.\d{1,4})?(?:px|em|rem|%|vw|vh|cqi)\s*\)$/';

	/**
	 * Convert a stored size to CSS.
	 *
	 * Accepts a theme preset of the given type ("var:preset|spacing|50"), a
	 * plain length such as "24px" or "1.25rem", or a clamp() of plain lengths.
	 * Anything else is dropped.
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
		} elseif ( preg_match( self::CLAMP, $value ) ) {
			// A size with a floor and a ceiling: it follows the screen between the two.
			return (string) preg_replace( '/\s*,\s*/', ', ', (string) preg_replace( '/\s*\+\s*/', ' + ', $value ) );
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
	 * A color written as rgb() or rgba(), as a page made by a script or a value
	 * pasted in the code editor may have it, is the same color: it is kept, as
	 * the hex it stands for.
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

		if ( preg_match( '/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value ) ) {
			return $value;
		}

		return self::rgb_to_hex( $value );
	}

	/**
	 * The hex of a color written as rgb() or rgba(): three channels from 0 to
	 * 255 and, for a color that is not opaque, how opaque it is, from 0 to 1 or
	 * as a percentage. The channels and the opacity are parted by commas, or by
	 * spaces and a slash.
	 *
	 * @param string $value The color.
	 * @return string "#rrggbb", "#rrggbbaa" for a color that is not opaque, or
	 *                an empty string for what is not such a color.
	 */
	private static function rgb_to_hex( string $value ): string {
		if ( ! preg_match( '/^rgba?\(\s*(\d{1,3})(?:\s*,\s*|\s+)(\d{1,3})(?:\s*,\s*|\s+)(\d{1,3})\s*(?:[,\/]\s*(\d{1,3}(?:\.\d{1,4})?|\.\d{1,4})(%?)\s*)?\)$/i', $value, $parts ) ) {
			return '';
		}

		$hex = '#';

		foreach ( array( 1, 2, 3 ) as $channel ) {
			if ( (int) $parts[ $channel ] > 255 ) {
				return '';
			}

			$hex .= sprintf( '%02x', (int) $parts[ $channel ] );
		}

		if ( ! isset( $parts[4] ) || '' === $parts[4] ) {
			return $hex;
		}

		$alpha = (float) $parts[4] / ( '%' === ( $parts[5] ?? '' ) ? 100 : 1 );

		if ( $alpha > 1 ) {
			return '';
		}

		return $alpha < 1 ? $hex . sprintf( '%02x', (int) round( $alpha * 255 ) ) : $hex;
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
