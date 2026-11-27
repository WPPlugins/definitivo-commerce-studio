<?php
/**
 * Buttons that take the theme's design.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Markup and design values of the blocks' buttons.
 *
 * Buttons use the core Button block's markup, so the theme styles them as
 * its own buttons. Values chosen in a block's button options (colors, text
 * size, corner radius, padding) become CSS variables named after their
 * suffix ("--wpdefcs-button-color"), with a "has-…" class that lets them win
 * over the theme; the block's stylesheet applies them.
 */
final class ThemeButton {

	/**
	 * Button styles, default first.
	 */
	const STYLES = array( 'theme', 'outline', 'link' );

	/**
	 * Sizes: attribute suffix => [ variable and class suffix, preset type ].
	 */
	const SIZES = array(
		'FontSize' => array( 'button-font-size', 'font-size' ),
		'Radius'   => array( 'button-radius', 'border-radius' ),
		'PaddingY' => array( 'button-padding-y', 'spacing' ),
		'PaddingX' => array( 'button-padding-x', 'spacing' ),
	);

	/**
	 * Colors: attribute suffix => variable and class suffix.
	 */
	const COLORS = array(
		'TextColor'            => 'button-color',
		'BackgroundColor'      => 'button-bg',
		'BorderColor'          => 'button-border',
		'HoverTextColor'       => 'button-hover-color',
		'HoverBackgroundColor' => 'button-hover-bg',
	);

	/**
	 * Values a text link has no use for: it has no box to round, fill or pad.
	 */
	const LINK_IGNORES = array( 'Radius', 'PaddingY', 'PaddingX', 'BackgroundColor', 'BorderColor', 'HoverBackgroundColor' );

	/**
	 * Button values set in a block, as CSS.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $prefix     Attribute prefix: "button" reads buttonTextColor
	 *                           and buttonRadius, "featuredButton" reads
	 *                           featuredButtonTextColor, and so on.
	 * @param string $style      Button style the values apply to.
	 * @return array<string, string> CSS values by suffix ("button-color"), only
	 *                               for values that are set.
	 */
	public static function get_values( array $attributes, string $prefix, string $style ): array {
		$values = array();

		foreach ( self::COLORS as $name => $suffix ) {
			$values[ $name ] = array( $suffix, CssValue::color( $attributes[ $prefix . $name ] ?? '' ) );
		}

		foreach ( self::SIZES as $name => list( $suffix, $preset_type ) ) {
			$values[ $name ] = array( $suffix, CssValue::size( $attributes[ $prefix . $name ] ?? '', $preset_type ) );
		}

		$css = array();

		foreach ( $values as $name => list( $suffix, $value ) ) {
			if ( '' !== $value && ! ( 'link' === $style && in_array( $name, self::LINK_IGNORES, true ) ) ) {
				$css[ $suffix ] = $value;
			}
		}

		return $css;
	}

	/**
	 * CSS variables for button values.
	 *
	 * @param array<string, string> $values Values by suffix (get_values()).
	 * @return array<string, string> Values by CSS variable.
	 */
	public static function get_variables( array $values ): array {
		$variables = array();

		foreach ( $values as $suffix => $value ) {
			$variables[ '--wpdefcs-' . $suffix ] = $value;
		}

		return $variables;
	}

	/**
	 * Classes that let button values win over the theme's.
	 *
	 * @param array<string, string> $values Values by suffix (get_values()).
	 * @param string                $prefix Class prefix, such as
	 *                                      "wpdefcs-product-grid--has-".
	 * @return string[]
	 */
	public static function get_classes( array $values, string $prefix ): array {
		return array_map(
			static function ( $suffix ) use ( $prefix ) {
				return $prefix . $suffix;
			},
			array_keys( $values )
		);
	}

	/**
	 * Class of the button's wrapper for a style: the Button block's Outline
	 * variation (see OutlineButtonStyle), or the block's own link class.
	 *
	 * @param string $style      Button style.
	 * @param string $link_class The block's class for text links.
	 * @return string
	 */
	public static function get_variant_class( string $style, string $link_class ): string {
		$classes = array(
			'outline' => 'is-style-outline',
			'link'    => $link_class,
		);

		return $classes[ $style ] ?? '';
	}

	/**
	 * Give a link the markup of a core Button block.
	 *
	 * Themes style buttons either as the generic button element or through
	 * the Button block (".wp-block-button .wp-block-button__link"). Matching
	 * that markup, as WooCommerce's own product button does, lets the blocks'
	 * buttons take the theme's full design: size, spacing, border and shape.
	 *
	 * @param string $link    Link markup with the button classes.
	 * @param string $classes The block's classes for the wrapper.
	 * @return string
	 */
	public static function wrap( string $link, string $classes ): string {
		// Core's Button styles hold the defaults themes build on. Classic
		// themes load them with the whole block library instead.
		if ( wp_style_is( 'wp-block-button', 'registered' ) ) {
			wp_enqueue_style( 'wp-block-button' );
		}

		return sprintf(
			'<div class="%1$s">%2$s</div>',
			esc_attr( trim( 'wp-block-button ' . $classes ) ),
			$link
		);
	}
}
