<?php
/**
 * Give the blocks' outline buttons the theme's outline button style.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Applies the Button block's "Outline" style from theme.json to the outline
 * buttons of this plugin's blocks.
 *
 * WordPress applies that style only to Button blocks, through a class unique
 * to each block, so the "is-style-outline" class alone is not enough: the
 * theme's button colors win and the button stays filled. This adds the same
 * declarations (WordPress defaults, the theme's and the Site Editor's
 * changes) to the blocks' stylesheet, which loads on the site and in the
 * editor.
 *
 * The selector has the specificity of the button colors set on a block
 * (Styles → Elements → Button), which load later and so still take priority,
 * and more than the theme's global button colors.
 */
final class OutlineButtonStyle {

	/**
	 * Blocks whose buttons can use the outline style, and their root class.
	 */
	const BLOCKS = array(
		'wpdefcs/product-grid'      => 'wpdefcs-product-grid',
		'wpdefcs/product-scrolling' => 'wpdefcs-product-scrolling',
		'wpdefcs/product-hero'      => 'wpdefcs-product-hero',
	);

	/**
	 * Used when the theme removes the outline style: WordPress's own.
	 */
	const FALLBACK = 'background:transparent none;border:2px solid currentColor;color:currentColor;';

	/**
	 * Whether the style was added in this request.
	 *
	 * @var bool
	 */
	private static $added = false;

	/**
	 * Register hooks.
	 */
	public static function register_hooks(): void {
		// Runs on the site and for the editor's content.
		add_action( 'enqueue_block_assets', array( self::class, 'add_style' ) );
	}

	/**
	 * Attach the outline button CSS to each block's stylesheet.
	 */
	public static function add_style(): void {
		if ( self::$added ) {
			return;
		}

		self::$added  = true;
		$declarations = self::get_declarations();

		foreach ( self::BLOCKS as $block_name => $root_class ) {
			$block_type = \WP_Block_Type_Registry::get_instance()->get_registered( $block_name );

			if ( $block_type && ! empty( $block_type->style_handles ) ) {
				wp_add_inline_style(
					$block_type->style_handles[0],
					sprintf( ':where(.%s) .is-style-outline > .wp-block-button__link{%s}', $root_class, $declarations )
				);
			}
		}
	}

	/**
	 * CSS declarations of the Button block's outline style.
	 *
	 * Only style properties are used; free-form CSS added to the variation
	 * (its "css" key, such as a hover tint) is left out.
	 *
	 * @return string
	 */
	private static function get_declarations(): string {
		$variation = wp_get_global_styles( array( 'blocks', 'core/button', 'variations', 'outline' ) );

		if ( ! is_array( $variation ) || ! $variation ) {
			return self::FALLBACK;
		}

		$styles = wp_style_engine_get_styles( self::resolve_references( $variation ) );

		return ! empty( $styles['css'] ) ? $styles['css'] : self::FALLBACK;
	}

	/**
	 * Replace theme.json references such as
	 * { "ref": "styles.elements.button.color.text" } with their values.
	 *
	 * @param array $styles Style values.
	 * @return array
	 */
	private static function resolve_references( array $styles ): array {
		foreach ( $styles as $key => $value ) {
			if ( ! is_array( $value ) ) {
				continue;
			}

			if ( ! isset( $value['ref'] ) ) {
				$styles[ $key ] = self::resolve_references( $value );
				continue;
			}

			$path  = explode( '.', (string) $value['ref'] );
			$value = 'styles' === array_shift( $path ) ? wp_get_global_styles( $path ) : null;

			if ( is_string( $value ) && '' !== $value ) {
				$styles[ $key ] = $value;
			} else {
				unset( $styles[ $key ] );
			}
		}

		return $styles;
	}
}
