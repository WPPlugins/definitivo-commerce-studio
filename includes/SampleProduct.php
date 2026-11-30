<?php
/**
 * The sample product a store with no products may ask for.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * The landing pages that read a product and the templates of the store have
 * nothing to show in a store with no products. The library then offers a
 * sample product: when its button is pressed, and only then, a product is
 * added to the store with what the plugin brings for it (patterns/free/
 * sample-product.json and its photos, in build/patterns/): its texts, its
 * price, its photos, its attributes and the content of the Commerce Studio
 * tab. It is a product like any other: its owner changes it or deletes it.
 */
final class SampleProduct {

	/**
	 * The route that adds the product.
	 */
	const ROUTE = '/sample-product';

	/**
	 * The meta that says a product is the sample, so it is added once.
	 */
	const META = '_wpdefcs_sample_product';

	/**
	 * Register hooks.
	 */
	public static function register_hooks(): void {
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
	}

	/**
	 * Whether this person may add the product: it is a product with photos.
	 *
	 * @return bool
	 */
	public static function can_add(): bool {
		// phpcs:ignore WordPress.WP.Capabilities.Unknown -- A capability of WooCommerce.
		return current_user_can( 'publish_products' ) && current_user_can( 'upload_files' );
	}

	/**
	 * Register the route.
	 */
	public static function register_route(): void {
		register_rest_route(
			SourceCounts::ROUTE_NAMESPACE,
			self::ROUTE,
			array(
				'methods'             => 'POST',
				'permission_callback' => array( self::class, 'can_add' ),
				'callback'            => static function () {
					$product_id = self::add();

					return $product_id
						? rest_ensure_response( array( 'id' => $product_id ) )
						: new \WP_Error( 'wpdefcs_sample_product', __( 'The sample product could not be added.', 'definitivo-commerce-studio' ), array( 'status' => 500 ) );
				},
			)
		);
	}

	/**
	 * The sample product the store already has.
	 *
	 * @return int 0 when it has none.
	 */
	public static function find(): int {
		$found = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One product, asked for when the button is pressed.
			)
		);

		return $found ? (int) $found[0] : 0;
	}

	/**
	 * Add the sample product to the store, unless it is there.
	 *
	 * @return int ID of the product; 0 when it could not be added.
	 */
	public static function add(): int {
		$known = self::find();

		if ( $known ) {
			return $known;
		}

		$file = dirname( __DIR__ ) . '/patterns/free/sample-product.json';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null;

		if ( ! is_array( $data ) || empty( $data['name'] ) || ! class_exists( '\WC_Product_Simple' ) ) {
			return 0;
		}

		$product = new \WC_Product_Simple();

		$product->set_name( sanitize_text_field( $data['name'] ) );
		$product->set_status( 'publish' );
		$product->set_short_description( wp_kses_post( (string) ( $data['short_description'] ?? '' ) ) );
		$product->set_description( wp_kses_post( (string) ( $data['description'] ?? '' ) ) );
		$product->set_regular_price( (string) ( $data['regular_price'] ?? '' ) );
		$product->set_sale_price( (string) ( $data['sale_price'] ?? '' ) );
		$product->set_weight( (string) ( $data['weight'] ?? '' ) );
		$product->set_length( (string) ( $data['length'] ?? '' ) );
		$product->set_width( (string) ( $data['width'] ?? '' ) );
		$product->set_height( (string) ( $data['height'] ?? '' ) );
		$product->set_attributes( self::get_attributes( (array) ( $data['attributes'] ?? array() ) ) );

		$photos = self::get_photos( (array) ( $data['images'] ?? array() ) );

		if ( $photos ) {
			$product->set_image_id( array_shift( $photos ) );
			$product->set_gallery_image_ids( $photos );
		}

		$product_id = $product->save();

		if ( ! $product_id ) {
			return 0;
		}

		update_post_meta( $product_id, self::META, '1' );
		update_post_meta( $product_id, ProductContent::HIGHLIGHTS, ProductContent::clean_highlights( $data['highlights'] ?? array() ) );
		update_post_meta( $product_id, ProductContent::FIGURE, ProductContent::clean_figure( $data['figure'] ?? array() ) );
		update_post_meta( $product_id, ProductContent::QUESTIONS, ProductContent::clean_questions( $data['questions'] ?? array() ) );

		return (int) $product_id;
	}

	/**
	 * The attributes of the product, written for it alone and shown on its page.
	 *
	 * @param array $items Name and value of each.
	 * @return \WC_Product_Attribute[]
	 */
	private static function get_attributes( array $items ): array {
		$attributes = array();

		foreach ( $items as $position => $item ) {
			$name  = sanitize_text_field( (string) ( $item['name'] ?? '' ) );
			$value = sanitize_text_field( (string) ( $item['value'] ?? '' ) );

			if ( '' === $name || '' === $value ) {
				continue;
			}

			$attribute = new \WC_Product_Attribute();

			$attribute->set_name( $name );
			$attribute->set_options( array( $value ) );
			$attribute->set_position( (int) $position );
			$attribute->set_visible( true );
			$attribute->set_variation( false );

			$attributes[] = $attribute;
		}

		return $attributes;
	}

	/**
	 * The photos of the product, copied into the media library.
	 *
	 * @param array $items File and text alternative of each.
	 * @return int[] IDs of the attachments, the main photo first.
	 */
	private static function get_photos( array $items ): array {
		$photos = array();

		foreach ( $items as $item ) {
			$copy = PatternImages::get_copy( (string) ( $item['file'] ?? '' ) );

			if ( ! $copy ) {
				continue;
			}

			if ( '' === (string) get_post_meta( $copy, '_wp_attachment_image_alt', true ) ) {
				update_post_meta( $copy, '_wp_attachment_image_alt', sanitize_text_field( (string) ( $item['alt'] ?? '' ) ) );
			}

			$photos[] = $copy;
		}

		return $photos;
	}
}
