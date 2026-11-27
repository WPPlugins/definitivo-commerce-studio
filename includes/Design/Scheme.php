<?php
/**
 * The color scheme of a block: light or dark.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

use WPDef\CommerceStudio\Blocks\ProductHero\ThemeColors;

defined( 'ABSPATH' ) || exit;

/**
 * A block is drawn on the colors of the theme: its background ("paper"), its
 * text ("ink") and its accent. The attribute `colorScheme` turns the three at
 * once: "light", which is how a block is born, is the theme as it is; "dark"
 * is a dark background, a light text and a light accent, so a block over a
 * dark photo, or a dark band in a light page, is one choice and not a color
 * for each element.
 *
 * The scheme only stands for the theme. A color the owner chose (the
 * background, the text, the accent, or the one of an element) wins over it,
 * as it wins over the theme.
 */
final class Scheme {

	/**
	 * The schemes, default first.
	 */
	const SCHEMES = array( 'light', 'dark' );

	/**
	 * The background and the text of the dark scheme.
	 */
	const DARK_PAPER = '#0f1319';
	const DARK_INK   = '#f4f6f8';

	/**
	 * How much of the accent of the theme the accent of the dark scheme keeps;
	 * the rest is white.
	 */
	const DARK_ACCENT_PART = 28;

	/**
	 * The scheme of a block.
	 *
	 * @param array $attributes Block attributes, or a design with the scheme.
	 * @return string One of SCHEMES.
	 */
	public static function get( array $attributes ): string {
		$scheme = $attributes['colorScheme'] ?? '';

		return in_array( $scheme, self::SCHEMES, true ) ? $scheme : self::SCHEMES[0];
	}

	/**
	 * Whether the block is dark.
	 *
	 * @param array $attributes Block attributes, or a design with the scheme.
	 * @return bool
	 */
	public static function is_dark( array $attributes ): bool {
		return 'dark' === self::get( $attributes );
	}

	/**
	 * The background and the text the block is drawn on, as ThemeColors gives
	 * the ones of the theme.
	 *
	 * @param array $attributes Block attributes, or a design with the scheme.
	 * @return array{ink: string, paper: string, paper_hex: ?string, ink_hex: ?string}
	 */
	public static function get_theme( array $attributes ): array {
		if ( ! self::is_dark( $attributes ) ) {
			return ThemeColors::get();
		}

		return array(
			'ink'       => self::DARK_INK,
			'paper'     => self::DARK_PAPER,
			'paper_hex' => self::DARK_PAPER,
			'ink_hex'   => self::DARK_INK,
		);
	}

	/**
	 * The accent of a block that chose none: the theme's, or in the dark
	 * scheme a light color with the hue of the theme's, which is read over the
	 * dark background and takes a dark text over it (the main button). An
	 * accent that cannot be known without a browser is the light text.
	 *
	 * @param array $attributes Block attributes, or a design with the scheme.
	 * @return string CSS color.
	 */
	public static function get_accent( array $attributes ): string {
		$accent = ThemeColors::get_theme_accent();

		if ( ! self::is_dark( $attributes ) ) {
			return $accent;
		}

		$hex = ThemeColors::to_hex( $accent );

		if ( null === $hex ) {
			return self::DARK_INK;
		}

		$light = '#';

		foreach ( ThemeColors::channels( $hex ) as $channel ) {
			$light .= sprintf( '%02x', (int) round( ( $channel * self::DARK_ACCENT_PART + 255 * ( 100 - self::DARK_ACCENT_PART ) ) / 100 ) );
		}

		return $light;
	}
}
