<?php
/**
 * What the product cards of the Grid and of the Scrolling share in their
 * design, so that a card is set the same way in both blocks.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * The alignment of each element of a card, the typography of its texts, the
 * sizes and corners of its badges and the color that covers the photo.
 */
final class CardElements {

	/**
	 * Where each element sits in the card: attribute => the name its class has
	 * ("--align-title-center"). Empty follows the alignment of the content.
	 */
	const ALIGNS = array(
		'titleAlign'       => 'title',
		'descriptionAlign' => 'description',
		'ratingAlign'      => 'rating',
		'priceAlign'       => 'price',
		'buttonAlign'      => 'button',
	);

	const ALIGN_CHOICES = array( '', 'start', 'center', 'end' );

	/**
	 * Where the content of a card sits, default first.
	 */
	const CONTENT_ALIGN = array( 'start', 'center', 'end' );

	/**
	 * Sizes of the rating and of the badges, and the corners of the badges:
	 * attribute => [ CSS variable, preset type ].
	 */
	const SIZES = array(
		'ratingSize'       => array( '--wpdefcs-rating-size', 'font-size' ),
		'badgeSize'        => array( '--wpdefcs-badge-size', 'font-size' ),
		'stockBadgeSize'   => array( '--wpdefcs-stock-badge-size', 'font-size' ),
		'badgeRadius'      => array( '--wpdefcs-badge-radius', 'border-radius' ),
		'stockBadgeRadius' => array( '--wpdefcs-stock-badge-radius', 'border-radius' ),
	);

	/**
	 * Elements whose text has typography options (weight, line height, case and
	 * letter spacing), with the limits of the numeric ones.
	 */
	const TYPOGRAPHY_ELEMENTS   = array( 'title', 'description', 'price' );
	const LINE_HEIGHT_LIMITS    = array( 0.8, 3 );
	const LETTER_SPACING_LIMITS = array( -0.1, 0.5 );
	const WEIGHTS               = array( '', '100', '200', '300', '400', '500', '600', '700', '800', '900' );
	const TRANSFORMS            = array( '', 'none', 'uppercase', 'lowercase', 'capitalize' );

	/**
	 * How strong the color over the photo is, from 0 to 100, while the block
	 * says nothing: the look the card always had.
	 */
	const OVERLAY_DEFAULT = 50;

	/**
	 * The enumerated attributes of the typography, for Design::choices().
	 *
	 * @return array<string, string[]>
	 */
	public static function get_typography_choices(): array {
		$choices = array();

		foreach ( self::TYPOGRAPHY_ELEMENTS as $element ) {
			$choices[ $element . 'Weight' ]    = self::WEIGHTS;
			$choices[ $element . 'Transform' ] = self::TRANSFORMS;
		}

		return $choices;
	}

	/**
	 * The class each typography value gets when it is set, by attribute, for
	 * Design::set_classes().
	 *
	 * @return array<string, string>
	 */
	public static function get_typography_classes(): array {
		$classes = array();

		foreach ( self::TYPOGRAPHY_ELEMENTS as $element ) {
			$classes[ $element . 'Weight' ]        = $element . '-weight';
			$classes[ $element . 'LineHeight' ]    = $element . '-line-height';
			$classes[ $element . 'Transform' ]     = $element . '-transform';
			$classes[ $element . 'LetterSpacing' ] = $element . '-letter-spacing';
		}

		return $classes;
	}

	/**
	 * The typography of the texts of the card, normalized.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_typography( array $attributes ): array {
		$design = Design::choices( $attributes, self::get_typography_choices() );

		foreach ( self::TYPOGRAPHY_ELEMENTS as $element ) {
			$design[ $element . 'LineHeight' ]    = Design::decimal( $attributes[ $element . 'LineHeight' ] ?? '', self::LINE_HEIGHT_LIMITS[0], self::LINE_HEIGHT_LIMITS[1] );
			$design[ $element . 'LetterSpacing' ] = Design::decimal( $attributes[ $element . 'LetterSpacing' ] ?? '', self::LETTER_SPACING_LIMITS[0], self::LETTER_SPACING_LIMITS[1] );
		}

		return $design;
	}

	/**
	 * The custom properties of the typography that is set.
	 *
	 * @param array $design Normalized design attributes.
	 * @return array<string, string>
	 */
	public static function get_typography_variables( array $design ): array {
		$variables = array();

		foreach ( self::TYPOGRAPHY_ELEMENTS as $element ) {
			$prefix = '--wpdefcs-' . $element . '-';

			if ( '' !== $design[ $element . 'Weight' ] ) {
				$variables[ $prefix . 'weight' ] = $design[ $element . 'Weight' ];
			}

			if ( '' !== $design[ $element . 'LineHeight' ] ) {
				$variables[ $prefix . 'line-height' ] = $design[ $element . 'LineHeight' ];
			}

			if ( '' !== $design[ $element . 'Transform' ] ) {
				$variables[ $prefix . 'transform' ] = $design[ $element . 'Transform' ];
			}

			if ( '' !== $design[ $element . 'LetterSpacing' ] ) {
				$variables[ $prefix . 'letter-spacing' ] = $design[ $element . 'LetterSpacing' ] . 'em';
			}
		}

		return $variables;
	}

	/**
	 * The alignment of each element and the strength of the color over the
	 * photo, normalized.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_design( array $attributes ): array {
		$design = Design::choices( $attributes, array_fill_keys( array_keys( self::ALIGNS ), self::ALIGN_CHOICES ) );

		$design['overlayStrength'] = Design::number( $attributes['overlayStrength'] ?? null, self::OVERLAY_DEFAULT, 0, 100 );

		return $design;
	}

	/**
	 * The classes of the elements that have an alignment of their own.
	 *
	 * @param array  $design   Normalized design attributes.
	 * @param string $modifier The prefix of the modifiers of the block.
	 * @return string[]
	 */
	public static function get_classes( array $design, string $modifier ): array {
		$classes = array();

		foreach ( self::ALIGNS as $name => $element ) {
			if ( '' !== $design[ $name ] ) {
				$classes[] = $modifier . 'align-' . $element . '-' . $design[ $name ];
			}
		}

		return $classes;
	}

	/**
	 * How much of the color covers the photo, at the foot of the card and in
	 * its middle. At 50 it is the look the card always had (85% and 55%), none
	 * at 0 and the whole color at 100. Nothing is sent for the default.
	 *
	 * @param array $design Normalized design attributes.
	 * @return array<string, string>
	 */
	public static function get_overlay_variables( array $design ): array {
		$strength = (int) $design['overlayStrength'];

		if ( self::OVERLAY_DEFAULT === $strength ) {
			return array();
		}

		$part = $strength / 50;

		return array(
			'--wpdefcs-overlay-strong' => min( 100, (int) round( 85 * $part ) ) . '%',
			'--wpdefcs-overlay-mid'    => min( 100, (int) round( 55 * $part ) ) . '%',
		);
	}
}
