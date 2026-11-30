<?php
/**
 * What the two lists of products (the Product Grid and the Product Carousel)
 * share in their look, so that both are drawn as the other blocks are.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

use WC_Product;
use WPDef\CommerceStudio\Blocks\About;
use WPDef\CommerceStudio\Fonts;

defined( 'ABSPATH' ) || exit;

/**
 * The accent of a list, the label above its title, the title with its words
 * in the accent, and how much a product on sale saves.
 */
final class ProductList {

	/**
	 * How a card is drawn, default first. "elevated" is the card of the
	 * plugin: a soft surface with round corners and the photo inside it.
	 */
	const CARD_STYLES = array( 'elevated', 'outlined', 'plain', 'soft' );

	/**
	 * How the button of a card is drawn, default first. "accent" is filled
	 * with the accent of the block; the others are the theme's (ThemeButton).
	 */
	const BUTTON_STYLES = array( 'accent', 'theme', 'outline', 'link' );

	/**
	 * What a card does under the pointer, default first.
	 */
	const HOVER_EFFECTS = array( 'lift', 'zoom', 'none' );

	/**
	 * How wide the button of a card is, default first.
	 */
	const BUTTON_WIDTHS = array( 'full', 'auto' );

	/**
	 * Longest label above the title.
	 */
	const MAX_LABEL_LENGTH = 60;

	/**
	 * The elements of the heading of a list with a font of their own: the
	 * attribute and the name of the element in the class and the variable.
	 */
	const FONTS = array( 'headerTitleFont' => 'header-title' );

	/**
	 * The classes that say which elements of the heading have a font of their
	 * own, to add to the ones of the root.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $root       Root class of the block.
	 * @return string Empty, or the classes after a space.
	 */
	public static function get_font_classes( array $attributes, string $root ): string {
		$classes = Fonts::classes( Fonts::get( $attributes, self::FONTS ), $root );

		return $classes ? ' ' . implode( ' ', $classes ) : '';
	}

	/**
	 * The colors the list is drawn with: the accent the owner chose, or the
	 * one of the scheme, the text that is read over it, and the background of
	 * the scheme, which the cards are made from.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<string, string> Values by CSS variable.
	 */
	public static function get_variables( array $attributes ): array {
		$accent = CssValue::color( $attributes['accentColor'] ?? '' );
		$theme  = Scheme::get_theme( $attributes );

		$accent = '' !== $accent ? $accent : Scheme::get_accent( $attributes );

		$variables = array(
			'--wpdefcs-accent'    => $accent,
			'--wpdefcs-on-accent' => About::get_on_accent( $accent ),
			'--wpdefcs-paper'     => $theme['paper'],
		);

		// The soft light of the accent at the top of the block, until it is turned off.
		if ( false === ( $attributes['showGlow'] ?? true ) ) {
			$variables['--wpdefcs-glow'] = 'none';
		}

		$variables = array_merge( $variables, Fonts::variables( Fonts::get( $attributes, self::FONTS ), 'wpdefcs' ) );

		return $variables;
	}

	/**
	 * A short plain text typed in the sidebar.
	 *
	 * @param mixed $text   Stored text.
	 * @param int   $length The most characters it keeps; 0 keeps them all.
	 * @return string Empty when nothing was typed.
	 */
	public static function clean_text( $text, int $length = 0 ): string {
		$text = trim( sanitize_text_field( is_string( $text ) ? $text : '' ) );

		return $length > 0 ? mb_substr( $text, 0, $length ) : $text;
	}

	/**
	 * The label above the title of a list.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $root       The block's root class.
	 * @return string Empty when the block has none.
	 */
	public static function render_label( array $attributes, string $root ): string {
		$label = Design::is_shown( $attributes, 'showHeaderLabel' ) ? self::clean_text( $attributes['headerLabel'] ?? '', self::MAX_LABEL_LENGTH ) : '';

		return '' !== $label
			? sprintf( '<p class="%1$s__header-label">%2$s</p>', esc_attr( $root ), esc_html( $label ) )
			: '';
	}

	/**
	 * A title with the words to highlight marked, the first time they are in
	 * it, whatever their case.
	 *
	 * @param string $title     The title, as plain text.
	 * @param string $highlight The words to mark.
	 * @return string Escaped HTML.
	 */
	public static function highlight( string $title, string $highlight ): string {
		$at = '' !== $highlight ? mb_stripos( $title, $highlight ) : false;

		if ( false === $at ) {
			return esc_html( $title );
		}

		$length = mb_strlen( $highlight );

		return esc_html( mb_substr( $title, 0, $at ) )
			. '<mark>' . esc_html( mb_substr( $title, $at, $length ) ) . '</mark>'
			. esc_html( mb_substr( $title, $at + $length ) );
	}

	/**
	 * How much of its regular price a product on sale saves, in percent. For
	 * a product with variations it is the most one of them saves.
	 *
	 * @param WC_Product $product Product.
	 * @return int 0 when the product is not on sale or the saving is not known.
	 */
	public static function get_saving( WC_Product $product ): int {
		if ( ! $product->is_on_sale() ) {
			return 0;
		}

		$pairs = array();

		if ( $product->is_type( 'variable' ) && method_exists( $product, 'get_variation_prices' ) ) {
			$prices = $product->get_variation_prices();

			foreach ( (array) ( $prices['regular_price'] ?? array() ) as $id => $regular ) {
				$pairs[] = array( (float) $regular, (float) ( $prices['price'][ $id ] ?? $regular ) );
			}
		} else {
			$pairs[] = array( (float) $product->get_regular_price(), (float) $product->get_price() );
		}

		$saving = 0;

		foreach ( $pairs as list( $regular, $price ) ) {
			if ( $regular > 0 && $price < $regular ) {
				$saving = max( $saving, (int) round( ( $regular - $price ) / $regular * 100 ) );
			}
		}

		return min( 99, $saving );
	}

	/**
	 * The saving of a product on sale, to show beside its price.
	 *
	 * @param WC_Product $product Product.
	 * @param string     $root    The block's root class.
	 * @return string Empty when there is nothing to say.
	 */
	public static function render_saving( WC_Product $product, string $root ): string {
		$saving = self::get_saving( $product );

		if ( $saving < 1 ) {
			return '';
		}

		return sprintf(
			' <span class="%1$s__saving">%2$s</span>',
			esc_attr( $root ),
			esc_html(
				sprintf(
					/* translators: %d: how much of the regular price a product on sale saves, in percent. */
					__( '-%d%%', 'definitivo-commerce-studio' ),
					$saving
				)
			)
		);
	}
}
