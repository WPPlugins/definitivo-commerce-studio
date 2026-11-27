<?php
/**
 * The two areas of a Product Hero: its content and its media zone.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

use WPDef\CommerceStudio\Blocks\ProductHero;

defined( 'ABSPATH' ) || exit;

/**
 * The Hero holds two fixed areas, "hero-content" (the texts and, later, the
 * elements of the column) and "hero-media" (what sits around the product's
 * image). An area is only a wrapper the layout places; an area with nothing to
 * show gives no element, and no space (principle 4 of the design).
 */
final class Areas {

	/**
	 * The content area.
	 *
	 * @param string $content   The elements of the area, drawn.
	 * @param bool   $assembled Whether the Hero drew them from its attributes.
	 * @return string
	 */
	public static function render_content( string $content, bool $assembled = false ): string {
		return self::wrap( self::without_empty_texts( $content ), ProductHero::ROOT . '__content', $assembled ? 'hero-content' : '' );
	}

	/**
	 * The media zone.
	 *
	 * @param string $content   The elements of the area, drawn.
	 * @param bool   $assembled Whether the Hero drew them from its attributes.
	 * @return string
	 */
	public static function render_media( string $content, bool $assembled = false ): string {
		return self::wrap( self::without_empty_texts( $content ), ProductHero::ROOT . '__zone', $assembled ? 'hero-media' : '' );
	}

	/**
	 * The area as an element, or nothing when it has nothing.
	 *
	 * @param string $content    What is inside.
	 * @param string $class_name Class of the layout.
	 * @param string $block      The block the area was, when the Hero draws it from its attributes
	 *                           (the classes the site always drew for it are then written here).
	 * @return string
	 */
	private static function wrap( string $content, string $class_name, string $block = '' ): string {
		if ( '' === trim( $content ) ) {
			return '';
		}

		$attributes = '' === $block
			? get_block_wrapper_attributes( array( 'class' => $class_name ) )
			: sprintf( 'class="%s"', esc_attr( $class_name . ' wp-block-wpdefcs-' . $block ) );

		return sprintf( '<div %1$s>%2$s</div>', $attributes, $content );
	}

	/**
	 * Take out the paragraphs and headings with no text, as a bound text with
	 * nothing to show (a product with no short description) or a text the
	 * merchant left empty: they would only leave a margin.
	 *
	 * @param string $content Rendered blocks.
	 * @return string
	 */
	private static function without_empty_texts( string $content ): string {
		return (string) preg_replace( '~<(p|h[1-6])\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</\1>~i', '', $content );
	}
}
