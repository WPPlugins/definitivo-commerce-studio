<?php
/**
 * Server-side rendering for the Product Title block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/product-title: the name of a product as a title that always
 * fits. However large the size chosen, the title is never so large that its
 * longest word does not fit in a line (a word is never broken in the middle),
 * nor that the whole name takes more lines than the block allows: a long name
 * is written smaller.
 *
 * The stylesheet does the count, from two numbers this class gives it: how
 * long the longest word is and how long the name is. The width they are
 * measured against is the one of the block, so the title follows the column it
 * is in.
 */
final class ProductTitle {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/product-title';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-product-title';

	/**
	 * The element that may have a font of its own: the name its class has by
	 * the attribute that keeps the slug of the font.
	 */
	const FONTS = array( 'titleFont' => 'title' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'titleAlign'  => array( 'start', 'center', 'end' ),
		'titleWeight' => array( '', '400', '500', '600', '700', '800', '900' ),
	);

	/**
	 * What is off unless the block turns it on.
	 */
	const SWITCHES_OFF = array( 'titleUppercase', 'isLink' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ].
	 */
	const SIZES = array(
		'titleSize'     => array( '--wpdefcs-product-title-size', 'font-size' ),
		'letterSpacing' => array( '--wpdefcs-product-title-spacing', '' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable.
	 */
	const COLORS = array(
		'titleColor' => '--wpdefcs-product-title-color',
	);

	/**
	 * The most lines the name takes on a wide block: default, minimum,
	 * maximum. 0 sets no limit.
	 */
	const MAX_LINES = array( 3, 0, 6 );

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether it is drawn for the editor; null asks.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$product    = ProductSource::get_product( self::with_source( $attributes ) );

		if ( ! $product ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html( ProductSource::get_notice( self::with_source( $attributes ), '' ) )
				)
				: '';
		}

		$design = self::get_design( $attributes );
		$name   = trim( sanitize_text_field( $product->get_name() ) );

		if ( '' === $name ) {
			return '';
		}

		$level = absint( $attributes['level'] ?? 2 );
		$level = $level >= 1 && $level <= 6 ? $level : 2;
		$text  = esc_html( $name );

		if ( $design['isLink'] ) {
			$text = sprintf( '<a class="%1$s__link" href="%2$s">%3$s</a>', self::ROOT, esc_url( $product->get_permalink() ), $text );
		}

		return sprintf(
			'<div %1$s><h%2$d class="%3$s__title">%4$s</h%2$d></div>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design ),
					'style' => self::get_wrapper_style( $design, $name ),
				)
			),
			$level,
			self::ROOT,
			$text
		);
	}

	/**
	 * The attributes with a source of the product: the block always shows a
	 * product, the one chosen in it unless it says the one of the page.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	private static function with_source( array $attributes ): array {
		$attributes['productSource'] = 'page' === ( $attributes['productSource'] ?? '' ) ? 'page' : 'manual';

		return $attributes;
	}

	/**
	 * Normalize the design attributes against their allowed values.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_design( array $attributes ): array {
		$design = array_merge(
			Design::choices( $attributes, self::DESIGN_CHOICES ),
			Design::switches( $attributes, self::SWITCHES_OFF, false ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		list( $default, $min, $max ) = self::MAX_LINES;

		$design['maxLines']   = Design::number( $attributes['maxLines'] ?? null, $default, $min, $max );
		$design['lineHeight'] = is_numeric( $attributes['lineHeight'] ?? null ) ? (string) min( 2, max( 0.8, round( (float) $attributes['lineHeight'], 2 ) ) ) : '';
		$design['fonts']      = Fonts::get( $attributes, self::FONTS );

		return $design;
	}

	/**
	 * Classes of the block.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design ): string {
		$modifier = self::ROOT . '--';
		$classes  = array( self::ROOT, $modifier . 'align-' . $design['titleAlign'] );

		if ( $design['titleUppercase'] ) {
			$classes[] = $modifier . 'uppercase';
		}

		if ( '' !== $design['titleWeight'] ) {
			$classes[] = $modifier . 'has-weight';
		}

		if ( $design['maxLines'] > 0 ) {
			$classes[] = $modifier . 'has-lines';
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its color, its size, and what the
	 * stylesheet needs to keep the name in its lines.
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $name   The name of the product, as plain text.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, string $name ): string {
		$variables = array_merge(
			Design::variables( $design, self::COLORS ),
			Design::variables(
				$design,
				array_map(
					static function ( $size ) {
						return $size[0];
					},
					self::SIZES
				)
			)
		);

		// The longest word, which fits in a line, and the whole name, which
		// fits in the lines the block allows.
		$variables['--wpdefcs-product-title-longest'] = (string) max( 1, Words::longest( $name ) );
		$variables['--wpdefcs-product-title-length']  = (string) max( 1, mb_strlen( $name ) );

		if ( $design['maxLines'] > 0 ) {
			$variables['--wpdefcs-product-title-lines'] = (string) $design['maxLines'];
		}

		if ( '' !== $design['titleWeight'] ) {
			$variables['--wpdefcs-product-title-weight'] = $design['titleWeight'];
		}

		if ( '' !== $design['lineHeight'] ) {
			$variables['--wpdefcs-product-title-line-height'] = $design['lineHeight'];
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables );
	}
}
