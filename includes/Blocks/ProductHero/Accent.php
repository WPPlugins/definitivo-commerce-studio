<?php
/**
 * The accent color of the Product Hero.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

use WPDef\CommerceStudio\Blocks\ProductHero;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Scheme;

defined( 'ABSPATH' ) || exit;

/**
 * One color tints the block: the button, the highlighted words, the icons, the
 * podium. Left empty it is the theme's (ThemeColors::get_theme_accent), and the
 * merchant can choose another. Everything the stylesheet needs of it is worked
 * out here from three colors (the accent, the theme's text and background), so
 * the page is the same for every visitor and no script runs:
 *
 * - the tone of the block: "neutral" when the accent has almost no color (chroma
 *   below 0.12: black, gray, the text color itself), "weak-accent" when it needed
 *   35% of the text color or more to be read as text (yellow, lime), else
 *   "normal"; and whether the theme is dark (its background darker than its text);
 * - the tints over the background (the standard of docs/design/padrao-visual.md:
 *   of the accent, 6, 12 and up to 15 percent; in the neutral tone, the "studio",
 *   of the text color, 2, 4 and up to 5), the last one the largest on which the
 *   text still reads;
 * - the button: the accent, or in the neutral tone the text color, with the color
 *   of its text; and, on a dark theme, the surface of the cards;
 * - the accent as text, darkened toward the text color until it reads on every
 *   background it sits on (4.5:1, in the titles too);
 * - the color of the text on the accent, the muted color of the secondary texts,
 *   and the colors of the promotion pill.
 *
 * Every color is a whole-channel hex color and the contrast is measured on it, as
 * the screen shows it. The editor has the same rules (src/blocks/product-hero/
 * accent.js); both are tested with the same table, tests/fixtures/hero-accent.json,
 * made by a third implementation.
 */
final class Accent {

	/**
	 * Contrast of normal text (WCAG 2.2, 1.4.3). The accent as text always has it,
	 * the titles included.
	 */
	const MIN_TEXT = 4.5;

	/**
	 * What the accent as text is worked out to: a little above the minimum, so
	 * that a pill or a card whose color is rounded by the browser still has it.
	 */
	const TEXT_TARGET = 4.6;

	/**
	 * Below this chroma ((max - min) / 255) the accent has no color of its own.
	 */
	const NEUTRAL_CHROMA = 0.12;

	/**
	 * The accent is weak when, to be read as text, it takes this much of the
	 * text color (percent).
	 */
	const WEAK_DARKENING = 35;

	/**
	 * The shares of the accent in the tints, in percent: normal and neutral. The
	 * third is the most it can be; it gives way where the text would not read.
	 */
	const TINTS         = array( 6, 12, 15 );
	const TINTS_NEUTRAL = array( 2, 4, 5 );

	/**
	 * The promotion pill: its colors, and how near the accent's hue can be to the
	 * pill's before it takes the accent's tint instead (degrees).
	 */
	const PROMO_BACKGROUND = '#fce7f3';
	const PROMO_TEXT       = '#be185d';
	const PROMO_HUE_RANGE  = 45;

	/**
	 * The custom properties and the classes of the block's root.
	 *
	 * @param string $chosen The merchant's choice as stored ("var:preset|color|x" or hex), or empty.
	 * @param string $style  How the background is drawn: plain, gradient or decorated.
	 * @param array  $design The design of the block, for its color scheme.
	 * @return array{variables: array<string, string>, classes: string[]}
	 */
	public static function get_variables( string $chosen, string $style, array $design = array() ): array {
		$theme  = Scheme::get_theme( $design );
		$css    = CssValue::color( $chosen );
		$css    = '' !== $css ? $css : Scheme::get_accent( $design );
		$ink    = $theme['ink_hex'] ?? ThemeColors::FALLBACK_INK;
		$paper  = $theme['paper_hex'] ?? ThemeColors::FALLBACK_PAPER;
		$accent = ThemeColors::to_hex( $css );

		if ( null === $accent ) {
			// An accent that cannot be read counts as the text color.
			$accent = $ink;
			$css    = $theme['ink'];
		}

		$derived = self::derive( $accent, $ink, $paper, $style );

		$variables = array(
			'--wpdefcs-hero-accent'         => $css,
			'--wpdefcs-hero-accent-text'    => $derived['accentText'],
			'--wpdefcs-hero-on-accent'      => $derived['onAccent'],
			'--wpdefcs-hero-button-bg'      => $derived['buttonBg'],
			'--wpdefcs-hero-on-button'      => $derived['onButton'],
			'--wpdefcs-hero-tint-1'         => $derived['tint1'],
			'--wpdefcs-hero-tint-2'         => $derived['tint2'],
			'--wpdefcs-hero-tint-3'         => $derived['tint3'],
			'--wpdefcs-hero-muted'          => $derived['muted'],
			'--wpdefcs-hero-promo-bg'       => $derived['promoBg'],
			'--wpdefcs-hero-promo-text'     => $derived['promoText'],
			'--wpdefcs-hero-label-bg'       => $derived['labelBg'],
			'--wpdefcs-hero-countdown-text' => $derived['countdownText'],
		);

		// On a dark theme the cards are a step lighter than the background, in a hex
		// color; on a light one the stylesheet makes them glass (the paper at 88%).
		if ( '' !== $derived['surface'] ) {
			$variables['--wpdefcs-hero-surface'] = $derived['surface'];
		}

		return array(
			'variables' => $variables,
			'classes'   => array_filter(
				array(
					ProductHero::ROOT . '--tone-' . $derived['tone'],
					$derived['isDark'] ? ProductHero::ROOT . '--is-dark' : '',
				)
			),
		);
	}

	/**
	 * Everything worked out from the three colors.
	 *
	 * @param string $accent Accent, #rrggbb.
	 * @param string $ink    Text color of the theme, #rrggbb.
	 * @param string $paper  Background color of the theme, #rrggbb.
	 * @param string $style  plain, gradient or decorated.
	 * @return array
	 */
	public static function derive( string $accent, string $ink, string $paper, string $style ): array {
		$from   = ThemeColors::channels( $accent );
		$text   = ThemeColors::channels( $ink );
		$ground = ThemeColors::channels( $paper );
		$chroma = ( max( $from ) - min( $from ) ) / 255;
		$flat   = $chroma < self::NEUTRAL_CHROMA;
		$shares = $flat ? self::TINTS_NEUTRAL : self::TINTS;

		// The neutral tone (the studio) tints the background with the text color.
		$base   = $flat ? $text : $from;
		$tint_1 = self::mix( $ground, $base, $shares[0] );
		$tint_2 = self::mix( $ground, $base, $shares[1] );
		$last   = 0;

		for ( $percent = $shares[2]; $percent >= 0; $percent-- ) {
			if ( ThemeColors::contrast( $text, self::mix( $ground, $base, $percent ) ) >= self::MIN_TEXT ) {
				$last = $percent;
				break;
			}
		}

		$tint_3      = self::mix( $ground, $base, $last );
		$backgrounds = array( $ground, $tint_2 );
		$gradient    = 'plain' !== $style;
		$is_dark     = ThemeColors::luminance( $ground ) < ThemeColors::luminance( $text );
		$surface     = self::mix( $ground, $text, 8 );

		if ( $gradient ) {
			$backgrounds[] = $tint_3;
		}

		$base_backgrounds = $backgrounds;

		// On a dark theme the cards are a step lighter than the background, and the
		// accent as text sits on them too (the titles of the cards, the pills).
		if ( $is_dark ) {
			$backgrounds[] = $surface;
		}

		// The tone is told by how much the accent needs on the page itself, and the
		// color of the text is worked out on everything it sits on, the cards too.
		$tone_text = self::darken( $from, $text, $base_backgrounds, self::MIN_TEXT );
		$darken    = $tone_text[0];
		$as_text   = self::darken( $from, $text, $backgrounds, self::TEXT_TARGET )[1];

		$on_accent = self::get_on_accent( $from, $text, $ground );
		$button    = $flat ? $text : $from;
		$on_button = $flat ? self::get_on_accent( $text, $ground, $text ) : $on_accent;
		$tone      = $flat ? 'neutral' : ( $darken >= self::WEAK_DARKENING ? 'weak-accent' : 'normal' );
		$near      = ! $flat && self::hue_distance( $from, ThemeColors::channels( self::PROMO_TEXT ) ) <= self::PROMO_HUE_RANGE;

		// The line of the countdown reads on every ground of the page (the paper, the three tints and, on a dark theme, the surface of the cards): the text of the promotion pill when it has 4.6:1 on all of them, else the accent as text.
		$promo_text        = $near ? $as_text : ThemeColors::channels( self::PROMO_TEXT );
		$countdown_grounds = array( $ground, $tint_1, $tint_2, $tint_3 );

		if ( $is_dark ) {
			$countdown_grounds[] = $surface;
		}

		$countdown_text = self::darken( $from, $text, $countdown_grounds, self::TEXT_TARGET )[1];
		$promo_contrast = array();

		foreach ( $countdown_grounds as $color ) {
			$promo_contrast[] = ThemeColors::contrast( $promo_text, $color );
		}

		if ( min( $promo_contrast ) >= self::TEXT_TARGET ) {
			$countdown_text = $promo_text;
		}

		// The label and the tag on the field of the Strip: the accent mixed 18% toward the color opposite to the text on it, so the pill never takes the contrast away from its own text.
		$label_bg = self::mix( $from, ThemeColors::luminance( $on_accent ) > 0.5 ? array( 0, 0, 0 ) : array( 255, 255, 255 ), 18 );

		return array(
			'tone'          => $tone,
			'isDark'        => $is_dark,
			'darken'        => $darken,
			'tint1'         => self::to_hex( $tint_1 ),
			'tint2'         => self::to_hex( $tint_2 ),
			'tint3'         => self::to_hex( $tint_3 ),
			'tint3Percent'  => $last,
			'accentText'    => self::to_hex( $as_text ),
			'onAccent'      => self::to_hex( $on_accent ),
			'buttonBg'      => self::to_hex( $button ),
			'onButton'      => self::to_hex( $on_button ),
			'surface'       => $is_dark ? self::to_hex( $surface ) : '',
			'muted'         => self::to_hex( self::get_muted( $text, $ground, $gradient ? $tint_3 : $tint_2 ) ),
			'promoBg'       => $near ? self::to_hex( $tint_2 ) : self::PROMO_BACKGROUND,
			'promoText'     => $near ? self::to_hex( $as_text ) : self::PROMO_TEXT,
			'labelBg'       => self::to_hex( $label_bg ),
			'countdownText' => self::to_hex( $countdown_text ),
		);
	}

	/**
	 * The color of the text on the accent: the theme's text or background color
	 * when it reads on the accent (4.5:1), else black or white, whichever reads
	 * better.
	 *
	 * @param int[] $accent Channels.
	 * @param int[] $ink    Channels.
	 * @param int[] $paper  Channels.
	 * @return int[]
	 */
	private static function get_on_accent( array $accent, array $ink, array $paper ): array {
		$best = self::best( $accent, array( $ink, $paper ) );

		if ( ThemeColors::contrast( $accent, $best ) >= self::MIN_TEXT ) {
			return $best;
		}

		return self::best( $accent, array( array( 0, 0, 0 ), array( 255, 255, 255 ) ) );
	}

	/**
	 * The color of the secondary texts: the text color at 70% over the
	 * background, more of it until it reads on the background and on the tint.
	 *
	 * @param int[] $ink    Channels.
	 * @param int[] $paper  Channels.
	 * @param int[] $tinted The tinted background it can sit on.
	 * @return int[]
	 */
	private static function get_muted( array $ink, array $paper, array $tinted ): array {
		for ( $percent = 70; $percent <= 100; $percent++ ) {
			$color = self::mix( $paper, $ink, $percent );

			if ( min( ThemeColors::contrast( $color, $paper ), ThemeColors::contrast( $color, $tinted ) ) >= self::MIN_TEXT ) {
				return $color;
			}
		}

		return $ink;
	}

	/**
	 * How much of the text color to mix into the accent for the result to reach a
	 * contrast on every background.
	 *
	 * @param int[]   $accent      Channels.
	 * @param int[]   $ink         Channels.
	 * @param int[][] $backgrounds Channels of each.
	 * @param float   $minimum     Contrast to reach.
	 * @return array{0: int, 1: int[]} Percent of the text color, and the color.
	 */
	private static function darken( array $accent, array $ink, array $backgrounds, float $minimum ): array {
		for ( $percent = 0; $percent <= 100; $percent++ ) {
			$color = self::mix( $accent, $ink, $percent );
			$worst = min(
				array_map(
					static function ( array $background ) use ( $color ) {
						return ThemeColors::contrast( $color, $background );
					},
					$backgrounds
				)
			);

			if ( $worst >= $minimum ) {
				return array( $percent, $color );
			}
		}

		return array( 100, self::mix( $accent, $ink, 100 ) );
	}

	/**
	 * A mix in sRGB, as color-mix() does it, in whole channels: the second one's
	 * share is the percent.
	 *
	 * @param int[] $first   Channels.
	 * @param int[] $second  Channels.
	 * @param int   $percent Share of the second.
	 * @return int[]
	 */
	public static function mix( array $first, array $second, int $percent ): array {
		$share = $percent / 100;

		return array(
			(int) floor( ( 1 - $share ) * $first[0] + $share * $second[0] + 0.5 ),
			(int) floor( ( 1 - $share ) * $first[1] + $share * $second[1] + 0.5 ),
			(int) floor( ( 1 - $share ) * $first[2] + $share * $second[2] + 0.5 ),
		);
	}

	/**
	 * Of some colors, the one with the most contrast against a color; the first
	 * when two tie.
	 *
	 * @param int[]   $color      Channels.
	 * @param int[][] $candidates Channels of each.
	 * @return int[]
	 */
	private static function best( array $color, array $candidates ): array {
		$best = $candidates[0];

		foreach ( $candidates as $candidate ) {
			if ( ThemeColors::contrast( $color, $candidate ) > ThemeColors::contrast( $color, $best ) ) {
				$best = $candidate;
			}
		}

		return $best;
	}

	/**
	 * The distance between the hues of two colors, in degrees (0 to 180).
	 *
	 * @param int[] $first  Channels.
	 * @param int[] $second Channels.
	 * @return float
	 */
	private static function hue_distance( array $first, array $second ): float {
		$distance = abs( self::hue( $first ) - self::hue( $second ) );

		return min( $distance, 360 - $distance );
	}

	/**
	 * The hue of a color, in degrees.
	 *
	 * @param int[] $channels Channels.
	 * @return float
	 */
	private static function hue( array $channels ): float {
		list( $red, $green, $blue ) = array_map(
			static function ( $channel ) {
				return $channel / 255;
			},
			$channels
		);

		$most  = max( $red, $green, $blue );
		$delta = $most - min( $red, $green, $blue );

		if ( 0.0 === (float) $delta ) {
			return 0.0;
		}

		if ( $most === $red ) {
			$hue = fmod( ( $green - $blue ) / $delta + 6, 6 );
		} elseif ( $most === $green ) {
			$hue = ( $blue - $red ) / $delta + 2;
		} else {
			$hue = ( $red - $green ) / $delta + 4;
		}

		return $hue * 60;
	}

	/**
	 * Channels as #rrggbb.
	 *
	 * @param int[] $channels Channels.
	 * @return string
	 */
	private static function to_hex( array $channels ): string {
		return sprintf( '#%02x%02x%02x', $channels[0], $channels[1], $channels[2] );
	}
}
