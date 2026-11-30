<?php
/**
 * Design attributes, checked against what each block allows.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Normalizes the design attributes of the plugin's blocks.
 *
 * Each block declares its options (choices, colors, sizes…) as constants;
 * these helpers read the stored attributes against them, so every value
 * that reaches the markup is one the block allows.
 */
final class Design {

	/**
	 * Enumerated options: each value when it is one of its choices, else
	 * the first choice, which is the default.
	 *
	 * @param array                   $attributes Block attributes.
	 * @param array<string, string[]> $choices    Allowed values by attribute,
	 *                                            default first.
	 * @return array<string, string>
	 */
	public static function choices( array $attributes, array $choices ): array {
		$values = array();

		foreach ( $choices as $name => $allowed ) {
			$value           = $attributes[ $name ] ?? '';
			$values[ $name ] = in_array( $value, $allowed, true ) ? $value : $allowed[0];
		}

		return $values;
	}

	/**
	 * On/off options.
	 *
	 * @param array    $attributes Block attributes.
	 * @param string[] $names      Attribute names.
	 * @param bool     $default_on Value when the attribute is not set.
	 * @return array<string, bool>
	 */
	public static function switches( array $attributes, array $names, bool $default_on ): array {
		$values = array();

		foreach ( $names as $name ) {
			$values[ $name ] = isset( $attributes[ $name ] ) ? (bool) $attributes[ $name ] : $default_on;
		}

		return $values;
	}

	/**
	 * Whether an element the block can hide is shown: it is, unless its
	 * switch is off. Leaving the element empty hides it too; the switch keeps
	 * what was written.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $name       Name of the switch.
	 * @return bool
	 */
	public static function is_shown( array $attributes, string $name ): bool {
		return ! isset( $attributes[ $name ] ) || (bool) $attributes[ $name ];
	}

	/**
	 * A whole number within a range.
	 *
	 * @param mixed $value      Stored value.
	 * @param int   $default_to Value when nothing is stored.
	 * @param int   $min        Minimum.
	 * @param int   $max        Maximum.
	 * @return int
	 */
	public static function number( $value, int $default_to, int $min, int $max ): int {
		return null === $value ? $default_to : min( $max, max( $min, absint( $value ) ) );
	}

	/**
	 * A decimal number within a range, as a short string for CSS.
	 *
	 * @param mixed $value Stored value.
	 * @param float $min   Smallest value allowed.
	 * @param float $max   Largest value allowed.
	 * @return string The number with at most two decimals, or an empty string
	 *                when there is none or it is out of the range: a value
	 *                outside the limits is not applied.
	 */
	public static function decimal( $value, float $min, float $max ): string {
		if ( ! is_numeric( $value ) ) {
			return '';
		}

		$number = (float) $value;

		if ( $number < $min || $number > $max ) {
			return '';
		}

		$text = rtrim( rtrim( number_format( $number, 2, '.', '' ), '0' ), '.' );

		return '-0' === $text || '' === $text ? '0' : $text;
	}

	/**
	 * Colors as CSS.
	 *
	 * @param array    $attributes Block attributes.
	 * @param string[] $names      Attribute names.
	 * @return array<string, string> Empty strings for colors not set.
	 */
	public static function colors( array $attributes, array $names ): array {
		$values = array();

		foreach ( $names as $name ) {
			$values[ $name ] = CssValue::color( $attributes[ $name ] ?? '' );
		}

		return $values;
	}

	/**
	 * Sizes as CSS.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $sizes      [ CSS variable, preset type ] by attribute.
	 * @return array<string, string> Empty strings for sizes not set.
	 */
	public static function sizes( array $attributes, array $sizes ): array {
		$values = array();

		foreach ( $sizes as $name => list( , $preset_type ) ) {
			$values[ $name ] = CssValue::size( $attributes[ $name ] ?? '', $preset_type );
		}

		return $values;
	}

	/**
	 * CSS variables for the values that are set.
	 *
	 * @param array                 $values    Normalized values by name.
	 * @param array<string, string> $variables CSS variable by name.
	 * @return array<string, string> Values by CSS variable.
	 */
	public static function variables( array $values, array $variables ): array {
		$css = array();

		foreach ( $variables as $name => $variable ) {
			if ( '' !== ( $values[ $name ] ?? '' ) ) {
				$css[ $variable ] = $values[ $name ];
			}
		}

		return $css;
	}

	/**
	 * Classes for values that are set, so a chosen value can win over a
	 * theme that styles the element directly.
	 *
	 * @param array                 $values   Normalized values by name.
	 * @param array<string, string> $suffixes Class suffix by name.
	 * @param string                $prefix   Class prefix.
	 * @return string[]
	 */
	public static function set_classes( array $values, array $suffixes, string $prefix ): array {
		$classes = array();

		foreach ( $suffixes as $name => $suffix ) {
			if ( '' !== ( $values[ $name ] ?? '' ) ) {
				$classes[] = $prefix . $suffix;
			}
		}

		return $classes;
	}
}
