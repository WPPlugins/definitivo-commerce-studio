<?php
/**
 * The theme's text and background colors, for the Product Hero.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

defined( 'ABSPATH' ) || exit;

/**
 * The Hero reads the text color ("ink") and the background color ("paper") of
 * the theme and prints them as custom properties of the block, so the page is
 * the same for every visitor. A theme with no color for one of them gets black
 * and white (decision 0014).
 */
final class ThemeColors {

	/**
	 * Colors of a theme that declares none.
	 */
	const FALLBACK_INK   = '#000000';
	const FALLBACK_PAPER = '#ffffff';

	/**
	 * The two colors as the block prints them.
	 *
	 * @return array{ink: string, paper: string, paper_hex: ?string, ink_hex: ?string} CSS
	 *               colors, and the text and the background as #rrggbb when they
	 *               can be known.
	 */
	public static function get(): array {
		$styles = function_exists( 'wp_get_global_styles' ) ? wp_get_global_styles( array( 'color' ) ) : array();
		$ink    = self::to_css( $styles['text'] ?? '', self::FALLBACK_INK );
		$paper  = self::to_css( $styles['background'] ?? '', self::FALLBACK_PAPER );

		$paper_hex = self::to_hex( $styles['background'] ?? '' );

		$ink_hex = self::to_hex( $styles['text'] ?? '' );

		return array(
			'ink'       => $ink,
			'paper'     => $paper,
			'paper_hex' => $paper_hex,
			'ink_hex'   => $ink_hex,
		);
	}

	/**
	 * Contrast ratio of two colors (WCAG).
	 *
	 * @param float[] $a Channels, 0 to 255.
	 * @param float[] $b Channels, 0 to 255.
	 * @return float
	 */
	public static function contrast( array $a, array $b ): float {
		$one = self::luminance( $a );
		$two = self::luminance( $b );

		return ( max( $one, $two ) + 0.05 ) / ( min( $one, $two ) + 0.05 );
	}

	/**
	 * Relative luminance (WCAG).
	 *
	 * @param float[] $channels Channels, 0 to 255.
	 * @return float
	 */
	public static function luminance( array $channels ): float {
		list( $red, $green, $blue ) = array_map(
			static function ( $channel ) {
				$value = $channel / 255;

				return $value <= 0.03928 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 );
			},
			$channels
		);

		return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
	}

	/**
	 * Channels of a #rrggbb color.
	 *
	 * @param string $hex Color.
	 * @return int[]
	 */
	public static function channels( string $hex ): array {
		return array(
			hexdec( substr( $hex, 1, 2 ) ),
			hexdec( substr( $hex, 3, 2 ) ),
			hexdec( substr( $hex, 5, 2 ) ),
		);
	}

	/**
	 * A theme color as CSS: a palette reference becomes its custom property.
	 *
	 * @param mixed  $value    Color from the theme's styles.
	 * @param string $fallback Color when there is none the block can print.
	 * @return string
	 */
	private static function to_css( $value, string $fallback ): string {
		if ( ! is_string( $value ) ) {
			return $fallback;
		}

		if ( preg_match( '/^var:preset\|color\|([a-z0-9-]+)$/', $value, $matches ) ) {
			return 'var(--wp--preset--color--' . $matches[1] . ')';
		}

		if ( preg_match( '/^var\(--wp--preset--color--[a-z0-9-]+\)$/', $value ) ) {
			return $value;
		}

		return preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $value ) ? $value : $fallback;
	}

	/**
	 * A color as #rrggbb, looking a palette color up when it is one. A color the
	 * merchant chose is read the same way (a palette reference or a hex color).
	 *
	 * @param mixed      $value   Color from the theme's styles, or CSS from the block.
	 * @param array|null $palette The palette by origin; the site's, when null.
	 * @return string|null Null when it cannot be known without a browser.
	 */
	public static function to_hex( $value, ?array $palette = null ): ?string {
		if ( ! is_string( $value ) ) {
			return null;
		}

		if ( preg_match( '/^var:preset\|color\|([a-z0-9-]+)$/', $value, $matches ) || preg_match( '/^var\(--wp--preset--color--([a-z0-9-]+)\)$/', $value, $matches ) ) {
			$value = self::find_in_palette( $matches[1], $palette );
		}

		if ( ! is_string( $value ) || ! preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $value ) ) {
			return null;
		}

		$value = strtolower( $value );

		if ( 4 === strlen( $value ) ) {
			$value = '#' . $value[1] . $value[1] . $value[2] . $value[2] . $value[3] . $value[3];
		}

		return $value;
	}

	/**
	 * The accent of the theme, as the block draws it when the merchant has not
	 * chosen one (see choose_accent() for the order).
	 *
	 * @return string CSS color: a palette property, or a hex color.
	 */
	public static function get_theme_accent(): string {
		$styles = function_exists( 'wp_get_global_styles' ) ? wp_get_global_styles( array( 'color' ) ) : array();

		$buttons = self::get_button_colors();

		return self::choose_accent(
			array(
				'has_theme_json' => function_exists( 'wp_theme_has_theme_json' ) && wp_theme_has_theme_json(),
				'button'         => $buttons['button'],
				'core_button'    => $buttons['core_button'],
				'palette'        => function_exists( 'wp_get_global_settings' ) ? (array) wp_get_global_settings( array( 'color', 'palette' ) ) : array(),
				'ink'            => self::to_css( $styles['text'] ?? '', self::FALLBACK_INK ),
			)
		);
	}

	/**
	 * The background of the buttons in the global styles, when it is not the one
	 * WordPress gives every theme: the core's theme.json sets #32373c, and a theme
	 * with a theme.json that says nothing about its buttons inherits it, so that
	 * value tells nothing about the theme. It is compared with the core's own file,
	 * through public functions only.
	 *
	 * @return array{button: string, core_button: string} The button of the global
	 *               styles and the core's, as the theme.json has them.
	 */
	private static function get_button_colors(): array {
		$button = function_exists( 'wp_get_global_styles' ) ? wp_get_global_styles( array( 'elements', 'button', 'color', 'background' ) ) : '';
		$core   = defined( 'ABSPATH' ) && defined( 'WPINC' ) && function_exists( 'wp_json_file_decode' )
			? wp_json_file_decode( ABSPATH . WPINC . '/theme.json', array( 'associative' => true ) )
			: null;
		$value  = is_array( $core ) ? ( $core['styles']['elements']['button']['color']['background'] ?? '' ) : '';

		return array(
			'button'      => is_string( $button ) ? $button : '',
			'core_button' => is_string( $value ) ? $value : '',
		);
	}

	/**
	 * Choose the accent of a theme, in this order:
	 *
	 * 1. the background of the buttons of the global styles, only for a theme with a
	 *    theme.json and only when it differs from the core's own (#32373c is what
	 *    WordPress gives every theme, not a choice);
	 * 2. the palette's "primary", "accent" or "accent-1";
	 * 3. the first color with some chroma (0.12 or more) of the palette the theme
	 *    itself declares, which is how a classic theme tells its colors;
	 * 4. the text color.
	 *
	 * @param array $inputs has_theme_json (bool), button (string, as the global
	 *                      styles have it), core_button (the core's own), palette
	 *                      (the palette by origin) and ink (CSS color of the text).
	 * @return string CSS color: a palette property, or a hex color.
	 */
	public static function choose_accent( array $inputs ): string {
		$palette = (array) ( $inputs['palette'] ?? array() );
		$button  = (string) ( $inputs['button'] ?? '' );

		$core = (string) ( $inputs['core_button'] ?? '' );

		// A button color equal to the core's is not the theme's choice.
		if ( ! empty( $inputs['has_theme_json'] ) && '' !== $button && strtolower( $button ) !== strtolower( $core ) && null !== self::to_hex( $button, $palette ) ) {
			return self::to_css( $button, self::FALLBACK_INK );
		}

		foreach ( array( 'primary', 'accent', 'accent-1' ) as $slug ) {
			if ( null !== self::find_in_palette( $slug, $palette ) ) {
				return 'var(--wp--preset--color--' . $slug . ')';
			}
		}

		foreach ( (array) ( $palette['theme'] ?? array() ) as $color ) {
			$hex = self::to_hex( $color['color'] ?? '', $palette );

			if ( null !== $hex ) {
				$channels = self::channels( $hex );

				if ( ( max( $channels ) - min( $channels ) ) / 255 >= 0.12 ) {
					return $hex;
				}
			}
		}

		return (string) ( $inputs['ink'] ?? self::FALLBACK_INK );
	}

	/**
	 * The color of a palette slug: the site's own, then the theme's, then
	 * WordPress's.
	 *
	 * @param string     $slug    Palette slug.
	 * @param array|null $palette The palette by origin; the site's, when null.
	 * @return string|null
	 */
	private static function find_in_palette( string $slug, ?array $palette = null ): ?string {
		$palette = $palette ?? ( function_exists( 'wp_get_global_settings' ) ? wp_get_global_settings( array( 'color', 'palette' ) ) : array() );

		foreach ( array( 'custom', 'theme', 'default' ) as $origin ) {
			foreach ( (array) ( $palette[ $origin ] ?? array() ) as $color ) {
				if ( ( $color['slug'] ?? '' ) === $slug && isset( $color['color'] ) ) {
					return $color['color'];
				}
			}
		}

		return null;
	}
}
