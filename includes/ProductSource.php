<?php
/**
 * The product a block of content takes what it shows from.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

use WC_Product;

defined( 'ABSPATH' ) || exit;

/**
 * A block whose content is written by hand may take it from a product of the
 * store instead: the photos of a gallery, the reviews of the testimonials.
 *
 * The attribute `productSource` says where the content comes from: "none" (it
 * is what the owner wrote or chose in the block, which is how a block is
 * born), "manual" (the product the block names in `productId`) or "page" (the
 * product of the page the block is on, in a product template). The product is
 * never read from the cart or from the shopper's session, so every visitor of
 * a page gets the same content.
 */
final class ProductSource {

	/**
	 * Where the content of a block comes from, default first.
	 */
	const SOURCES = array( 'none', 'manual', 'page' );

	/**
	 * The product that stands for the one a block has yet to name, or 0.
	 *
	 * @var int
	 */
	private static $example = 0;

	/**
	 * Gives the blocks that name no product one to show, for as long as the
	 * request lasts. It is for the preview of a landing page of the library,
	 * whose product is only chosen when the page is used; a page of the site
	 * never has it.
	 *
	 * @param int $product_id The ID of the product; 0 takes it away.
	 */
	public static function set_example( int $product_id ): void {
		self::$example = max( 0, $product_id );
	}

	/**
	 * The source of a block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string One of SOURCES.
	 */
	public static function get_source( array $attributes ): string {
		$source = $attributes['productSource'] ?? '';

		return in_array( $source, self::SOURCES, true ) ? $source : self::SOURCES[0];
	}

	/**
	 * Whether the block takes its content from a product.
	 *
	 * @param array $attributes Block attributes.
	 * @return bool
	 */
	public static function is_on( array $attributes ): bool {
		return 'none' !== self::get_source( $attributes );
	}

	/**
	 * The product of a block: a published product, with no password.
	 *
	 * @param array $attributes Block attributes.
	 * @return WC_Product|null Nothing when the block takes nothing from a product,
	 *                         or when the product is not one the site shows.
	 */
	public static function get_product( array $attributes ): ?WC_Product {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return null;
		}

		$source     = self::get_source( $attributes );
		$product_id = 0;

		if ( 'manual' === $source ) {
			$product_id = absint( $attributes['productId'] ?? 0 );
			$product_id = $product_id ? $product_id : self::$example;
		} elseif ( 'page' === $source ) {
			$product_id = ProductContext::get_page_product_id();
		}

		if ( ! $product_id || 'product' !== get_post_type( $product_id ) || 'publish' !== get_post_status( $product_id ) || post_password_required( $product_id ) ) {
			return null;
		}

		$product = wc_get_product( $product_id );

		return $product instanceof WC_Product ? $product : null;
	}

	/**
	 * What the editor is told when a block has nothing to take from its product.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $missing    What to say when there is a product and it has
	 *                           nothing for the block, such as no photos.
	 * @return string
	 */
	public static function get_notice( array $attributes, string $missing ): string {
		if ( 'page' === self::get_source( $attributes ) ) {
			return __( 'On the site, this block shows the product of the page it is on. The editor has no page product to show.', 'definitivo-commerce-studio' );
		}

		return null === self::get_product( $attributes )
			? __( 'Choose a product in the settings sidebar.', 'definitivo-commerce-studio' )
			: $missing;
	}
}
