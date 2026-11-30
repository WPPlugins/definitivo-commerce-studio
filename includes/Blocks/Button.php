<?php
/**
 * Server-side rendering for the Button block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductHero\ThemeColors;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductSource;
use WPDef\CommerceStudio\Fonts;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/button: one button, with what the Button block of the
 * editor does not have: its colors under the pointer, an effect when the
 * pointer is over it, an icon, sizes, and a product to lead to.
 *
 * It leads where the block says: an address, or a product of the store (its
 * page, the cart with the product in it, or the checkout with the product in
 * it), and with a product it may say the price after its words. A button
 * with no text, or with nowhere to lead, is not there.
 *
 * It is a link, drawn as the buttons of the theme are (their font, their
 * corners and their room) until the block says otherwise; its colors are
 * the accent of the theme, with the text that is read over it, until others
 * are chosen. The effects are of the stylesheet alone, and a visitor who
 * asked for less motion gets the colors without the move. The focus of the
 * keyboard gets what the pointer gets.
 *
 * It is a piece of a page, as wide as its words (or as its place, when the
 * block says so): two of them go side by side in a row of the editor.
 */
final class Button {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/button';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-button';

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array( 'textFont' => 'text' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'variant'       => array( 'fill', 'outline', 'ghost', 'link' ),
		'size'          => array( 'medium', 'small', 'large' ),
		'buttonAlign'   => array( 'start', 'center', 'end' ),
		'hoverEffect'   => array( 'lift', 'none', 'grow', 'sweep', 'icon' ),
		'iconPosition'  => array( 'after', 'before' ),
		'fontWeight'    => array( '', '400', '500', '600', '700', '800', '900' ),
		'productAction' => array( 'product', 'cart', 'checkout' ),
	);

	/**
	 * What is off unless the block turns it on.
	 */
	const SWITCHES_OFF = array( 'fullWidth', 'uppercase', 'shadow' );

	/**
	 * What is on unless the block turns it off.
	 */
	const SWITCHES_ON = array( 'showPrice' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ]. Empty keeps what the
	 * theme, or the size of the button, gives it.
	 */
	const SIZES = array(
		'textSize'      => array( '--wpdefcs-button-size', 'font-size' ),
		'radius'        => array( '--wpdefcs-button-radius', 'border-radius' ),
		'paddingY'      => array( '--wpdefcs-button-padding-y', 'spacing' ),
		'paddingX'      => array( '--wpdefcs-button-padding-x', 'spacing' ),
		'lineWidth'     => array( '--wpdefcs-button-line-width', '' ),
		'letterSpacing' => array( '--wpdefcs-button-letter-spacing', '' ),
		'iconSize'      => array( '--wpdefcs-button-icon-size', 'font-size' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme. The names are not "textColor", "backgroundColor" or "borderColor",
	 * which are of the color support of WordPress.
	 */
	const COLORS = array(
		'inkColor'       => '--wpdefcs-button-ink',
		'fillColor'      => '--wpdefcs-button-fill',
		'lineColor'      => '--wpdefcs-button-line',
		'hoverInkColor'  => '--wpdefcs-button-hover-ink',
		'hoverFillColor' => '--wpdefcs-button-hover-fill',
		'hoverLineColor' => '--wpdefcs-button-hover-line',
	);

	/**
	 * Longest text of the button, in characters.
	 */
	const MAX_TEXT = 80;

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether it is drawn for the editor; null asks.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$design     = self::get_design( $attributes );
		$product    = ProductSource::is_on( $attributes ) ? ProductSource::get_product( $attributes ) : null;
		$text       = self::clean_text( $attributes['text'] ?? '', self::MAX_TEXT );
		$url        = self::get_url( $attributes, $design, $product );

		if ( '' === $text || '' === $url ) {
			if ( ! $is_preview ) {
				return '';
			}

			$message = '' === $text
				? __( 'Write the text of this button in the settings sidebar.', 'definitivo-commerce-studio' )
				: ( ProductSource::is_on( $attributes )
					? ProductSource::get_notice( $attributes, __( 'This product cannot be shown.', 'definitivo-commerce-studio' ) )
					: __( 'Say where this button leads in the settings sidebar.', 'definitivo-commerce-studio' ) );

			return sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html( $message ) );
		}

		$icon  = Icons::render( $attributes['icon'] ?? '', self::ROOT . '__icon' );
		$price = $product && $design['showPrice'] ? self::get_price( $product ) : '';
		$label = sprintf( '<span class="%1$s__text">%2$s</span>', self::ROOT, esc_html( $text ) );

		if ( '' !== $price ) {
			$label .= sprintf( '<span class="%1$s__price">%2$s</span>', self::ROOT, esc_html( $price ) );
		}

		return sprintf(
			'<div %1$s><div class="wp-block-button %2$s__action"><a class="wp-block-button__link wp-element-button %2$s__link" href="%3$s"%4$s>%5$s</a></div></div>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, '' !== $icon ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			self::ROOT,
			$url,
			self::get_link_attributes( $attributes ),
			'before' === $design['iconPosition'] ? $icon . $label : $label . $icon
		);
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
			Design::switches( $attributes, self::SWITCHES_ON, true ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		$design['fonts'] = Fonts::get( $attributes, self::FONTS );

		return $design;
	}

	/**
	 * Where the button leads: the address the block says or, with a product
	 * and no address, the product: its page, or the cart or the checkout with
	 * the product in it. A product that cannot be bought by a link (it has
	 * options to choose, it is out of stock) leads to its page.
	 *
	 * @param array           $attributes Block attributes.
	 * @param array           $design     Normalized design attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @return string Escaped address, or empty.
	 */
	private static function get_url( array $attributes, array $design, ?WC_Product $product ): string {
		$url = is_string( $attributes['url'] ?? null ) ? esc_url( trim( $attributes['url'] ) ) : '';

		if ( '' !== $url || ! $product ) {
			return $url;
		}

		$can_add = 'product' !== $design['productAction'] && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();

		if ( ! $can_add ) {
			return esc_url( $product->get_permalink() );
		}

		$page = 'checkout' === $design['productAction'] ? wc_get_checkout_url() : wc_get_cart_url();

		return esc_url( add_query_arg( 'add-to-cart', $product->get_id(), $page ) );
	}

	/**
	 * What the link says besides its address: that it opens in a new tab, and
	 * that search engines are asked not to follow it.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Attributes with a leading space, or empty.
	 */
	private static function get_link_attributes( array $attributes ): string {
		$rel    = array();
		$target = '';

		if ( ! empty( $attributes['opensInNewTab'] ) ) {
			$target = ' target="_blank"';
			$rel[]  = 'noopener';
		}

		if ( ! empty( $attributes['noFollow'] ) ) {
			$rel[] = 'nofollow';
		}

		return $target . ( $rel ? ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"' : '' );
	}

	/**
	 * The price of a product as plain text, as the shop shows it.
	 *
	 * @param WC_Product $product The product.
	 * @return string Empty for a product with no price.
	 */
	private static function get_price( WC_Product $product ): string {
		if ( '' === (string) $product->get_price() ) {
			return '';
		}

		return trim( html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ), ENT_QUOTES, 'UTF-8' ) );
	}

	/**
	 * Classes of the block.
	 *
	 * @param array $design   Normalized design attributes.
	 * @param bool  $has_icon Whether the button has an icon.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, bool $has_icon ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . $design['variant'],
			$modifier . 'size-' . $design['size'],
			$modifier . 'align-' . $design['buttonAlign'],
			$modifier . 'hover-' . $design['hoverEffect'],
		);

		foreach ( array(
			'fullWidth' => 'full',
			'uppercase' => 'uppercase',
			'shadow'    => 'shadow',
		) as $name => $class ) {
			if ( $design[ $name ] ) {
				$classes[] = $modifier . $class;
			}
		}

		if ( $has_icon ) {
			$classes[] = $modifier . 'has-icon';
		}

		// What is the theme's until the block chooses it.
		foreach ( array(
			'textSize'      => 'has-size',
			'radius'        => 'has-radius',
			'paddingY'      => 'has-padding-y',
			'paddingX'      => 'has-padding-x',
			'letterSpacing' => 'has-letter-spacing',
		) as $name => $class ) {
			if ( '' !== $design[ $name ] ) {
				$classes[] = $modifier . $class;
			}
		}

		if ( '' !== $design['fontWeight'] ) {
			$classes[] = $modifier . 'has-weight';
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors and its sizes.
	 *
	 * The accent is the theme's. A filled button has it as its background,
	 * with the text that is read over it; the others have the color of the
	 * text around them. Under the pointer, each color is the one the block
	 * chose, or one the stylesheet makes from the colors at rest.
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
		$accent    = Scheme::get_accent( array() );

		$variables['--wpdefcs-button-accent']    = $accent;
		$variables['--wpdefcs-button-on-accent'] = self::get_readable( '' !== $design['fillColor'] ? $design['fillColor'] : $accent );

		if ( '' !== $design['hoverFillColor'] ) {
			$variables['--wpdefcs-button-on-hover'] = self::get_readable( $design['hoverFillColor'] );
		}

		if ( '' !== $design['fontWeight'] ) {
			$variables['--wpdefcs-button-weight'] = $design['fontWeight'];
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables );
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
	 * A text of one line, without tags.
	 *
	 * @param mixed $value  The text.
	 * @param int   $length Longest it is, in characters; 0 is not cut.
	 * @return string
	 */
	private static function clean_text( $value, int $length = 0 ): string {
		$text = trim( sanitize_text_field( is_string( $value ) ? $value : '' ) );

		return $length > 0 ? mb_substr( $text, 0, $length ) : $text;
	}
}
