<?php
/**
 * Server-side rendering for the Buy Bar block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductHero\ThemeColors;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Picture;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/buy-bar: a bar that stays at the foot of the screen with the
 * photo, the name and the price of a product and one button to buy it, so the
 * way to buy is at hand wherever the visitor is in a long page.
 *
 * The button goes to the place of the page that has the way to buy (an anchor
 * the block is told, such as the one of the form of the product) or, with
 * none, puts the product in the cart; a product that cannot be put in the
 * cart with one click goes to its page.
 *
 * Without JavaScript the bar is always there. The script of the visitor only
 * takes it out of the way while the place the button goes to is in view.
 * A product nobody can buy now (out of stock, with no price) has no bar.
 */
final class BuyBar {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/buy-bar';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-buy-bar';

	/**
	 * The elements that may have a font of their own.
	 */
	const FONTS = array(
		'nameFont'   => 'name',
		'buttonFont' => 'button',
	);

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'devices' => array( 'mobile', 'all' ),
	);

	/**
	 * What is on unless the block turns it off.
	 */
	const SWITCHES_ON = array( 'showPhoto', 'showName', 'showPrice' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ].
	 */
	const SIZES = array(
		'nameSize'     => array( '--wpdefcs-buy-bar-name-size', 'font-size' ),
		'priceSize'    => array( '--wpdefcs-buy-bar-price-size', 'font-size' ),
		'buttonSize'   => array( '--wpdefcs-buy-bar-button-size', 'font-size' ),
		'buttonRadius' => array( '--wpdefcs-buy-bar-button-radius', 'border-radius' ),
		'photoRadius'  => array( '--wpdefcs-buy-bar-photo-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable.
	 */
	const COLORS = array(
		'surfaceColor'          => '--wpdefcs-buy-bar-surface',
		'inkColor'              => '--wpdefcs-buy-bar-ink',
		'priceColor'            => '--wpdefcs-buy-bar-price-color',
		'buttonTextColor'       => '--wpdefcs-buy-bar-button-text',
		'buttonBackgroundColor' => '--wpdefcs-buy-bar-button-bg',
	);

	/**
	 * The longest the text of the button and the anchor are.
	 */
	const MAX_TEXT   = 40;
	const MAX_ANCHOR = 60;

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether it is drawn for the editor; null asks.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$attributes = self::with_source( $attributes );
		$product    = ProductSource::get_product( $attributes );

		if ( ! $product ) {
			return $is_preview ? self::render_notice( ProductSource::get_notice( $attributes, '' ) ) : '';
		}

		// Nothing to buy now: the bar would lead nowhere.
		if ( ! $product->is_purchasable() || ! $product->is_in_stock() || '' === (string) $product->get_price() ) {
			return $is_preview ? self::render_notice( __( 'This product cannot be bought now (it is out of stock or has no price), so the bar does not show on the site.', 'definitivo-commerce-studio' ) ) : '';
		}

		$design = self::get_design( $attributes );
		$anchor = self::get_anchor( $attributes );
		$name   = trim( sanitize_text_field( $product->get_name() ) );
		$text   = self::clean_text( $attributes['buttonText'] ?? '', self::MAX_TEXT );
		$text   = '' !== $text ? $text : __( 'Buy now', 'definitivo-commerce-studio' );
		$photo  = $design['showPhoto'] ? self::render_photo( $product ) : '';
		$parts  = '';

		if ( $design['showName'] && '' !== $name ) {
			$parts .= sprintf( '<span class="%1$s__name">%2$s</span>', self::ROOT, esc_html( $name ) );
		}

		if ( $design['showPrice'] ) {
			$parts .= sprintf( '<span class="%1$s__price">%2$s</span>', self::ROOT, wp_kses( $product->get_price_html(), ProductMarkup::get_allowed_html() ) );
		}

		return sprintf(
			'<div %1$s%7$s><div class="%2$s__inner">%3$s%4$s<a class="%2$s__button wp-element-button" href="%5$s">%6$s</a></div></div>',
			get_block_wrapper_attributes(
				array(
					'class'      => self::get_wrapper_classes( $design ),
					'style'      => self::get_wrapper_style( $design ),
					'role'       => 'region',
					/* translators: %s: name of a product. */
					'aria-label' => sprintf( __( 'Buy %s', 'definitivo-commerce-studio' ), $name ),
				)
			),
			self::ROOT,
			$photo,
			'' !== $parts ? sprintf( '<div class="%1$s__text">%2$s</div>', self::ROOT, $parts ) : '',
			self::get_url( $product, $anchor ),
			esc_html( $text ),
			'' !== $anchor ? sprintf( ' data-wpdefcs-buy-bar-target="%s"', esc_attr( $anchor ) ) : ''
		);
	}

	/**
	 * What the editor is told in the place of the bar.
	 *
	 * @param string $message The message.
	 * @return string
	 */
	private static function render_notice( string $message ): string {
		return sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html( $message ) );
	}

	/**
	 * The block takes its product from the page or from the one chosen: it
	 * has no content of its own.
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
			Design::switches( $attributes, self::SWITCHES_ON, true ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		$design['fonts']       = Fonts::get( $attributes, self::FONTS );
		$design['colorScheme'] = Scheme::get( $attributes );

		return $design;
	}

	/**
	 * The anchor of the place the button goes to, without its "#".
	 *
	 * @param array $attributes Block attributes.
	 * @return string Empty when the block names none.
	 */
	private static function get_anchor( array $attributes ): string {
		$anchor = is_string( $attributes['targetAnchor'] ?? null ) ? ltrim( trim( $attributes['targetAnchor'] ), '#' ) : '';

		return preg_match( '/^[A-Za-z][A-Za-z0-9_-]*$/', $anchor ) && strlen( $anchor ) <= self::MAX_ANCHOR ? $anchor : '';
	}

	/**
	 * Where the button goes: the place of the page that has the way to buy,
	 * the cart with the product in it, or the page of a product that asks for
	 * a choice before it is bought.
	 *
	 * @param WC_Product $product The product.
	 * @param string     $anchor  The anchor of the block, or empty.
	 * @return string Escaped address.
	 */
	private static function get_url( WC_Product $product, string $anchor ): string {
		if ( '' !== $anchor ) {
			return esc_url( '#' . $anchor );
		}

		if ( $product->is_type( 'simple' ) ) {
			return esc_url( add_query_arg( 'add-to-cart', $product->get_id(), wc_get_cart_url() ) );
		}

		return esc_url( $product->get_permalink() );
	}

	/**
	 * The photo of the product, small.
	 *
	 * @param WC_Product $product The product.
	 * @return string Empty for a product with no photo.
	 */
	private static function render_photo( WC_Product $product ): string {
		$image_id = absint( $product->get_image_id() );

		if ( ! $image_id || ! Picture::is_image( $image_id ) ) {
			return '';
		}

		$image = Picture::get_image(
			$image_id,
			'thumbnail',
			false,
			array(
				'class'    => self::ROOT . '__photo',
				// The name is written beside it.
				'alt'      => '',
				'sizes'    => '48px',
				'decoding' => 'async',
				'loading'  => 'lazy',
			)
		);

		return '' !== $image ? wp_kses( $image, ProductMarkup::get_allowed_html() ) : '';
	}

	/**
	 * Classes of the block.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design ): string {
		$classes = array(
			self::ROOT,
			self::ROOT . '--on-' . $design['devices'],
		);

		if ( Scheme::is_dark( $design ) ) {
			$classes[] = self::ROOT . '--scheme-dark';
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors and its sizes. The background
	 * and the text are the ones of the theme, or of the dark scheme, and the
	 * button has the accent, until others are chosen.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_style( array $design ): string {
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
		$theme     = Scheme::get_theme( $design );

		if ( '' === $design['surfaceColor'] ) {
			$variables['--wpdefcs-buy-bar-surface'] = $theme['paper'];
		}

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-buy-bar-ink'] = $theme['ink'];
		}

		$button = '' !== $design['buttonBackgroundColor'] ? $design['buttonBackgroundColor'] : Scheme::get_accent( $design );

		$variables['--wpdefcs-buy-bar-button-bg'] = $button;

		// The text of the button is the one read over its background.
		if ( '' === $design['buttonTextColor'] ) {
			$variables['--wpdefcs-buy-bar-button-text'] = self::get_readable( $button );
		}

		return CssValue::declarations( array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * The text that is read over a background: white, or near black. A color
	 * that cannot be known without a browser takes white.
	 *
	 * @param string $background CSS color.
	 * @return string
	 */
	private static function get_readable( string $background ): string {
		$hex = ThemeColors::to_hex( $background );

		if ( null === $hex ) {
			return '#fff';
		}

		$channels = ThemeColors::channels( $hex );

		return ThemeColors::contrast( $channels, array( 255, 255, 255 ) ) >= ThemeColors::contrast( $channels, array( 17, 17, 17 ) ) ? '#fff' : '#111';
	}

	/**
	 * A short text with no markup.
	 *
	 * @param mixed $value  The value.
	 * @param int   $length The most characters it keeps.
	 * @return string
	 */
	private static function clean_text( $value, int $length ): string {
		$text = is_string( $value ) ? trim( sanitize_text_field( $value ) ) : '';

		return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $length ) : substr( $text, 0, $length );
	}
}
