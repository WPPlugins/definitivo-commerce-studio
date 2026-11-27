<?php
/**
 * Products that depend on a reference product: related and upsells.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Finds the reference product of a block and the products tied to it.
 *
 * The reference is only ever a product: the product of the page ("auto") or a
 * product the block names ("chosen"). It is never read from the cart or from
 * the shopper's session, so every visitor of a page gets the same products.
 * The editor's preview has no page, so it uses an example product that the
 * block remembers in "previewProductId", which the site never reads.
 */
final class ProductContext {

	const ROUTE = '/context-preview';

	/**
	 * How long the editor's example product and upsell count are kept, in seconds.
	 */
	const EDITOR_CACHE_TTL = 10 * MINUTE_IN_SECONDS;

	/**
	 * How many of the newest products are tried as the editor's example.
	 */
	const EXAMPLE_CANDIDATES = 30;

	/**
	 * Register hooks.
	 */
	public static function register_hooks(): void {
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
	}

	/**
	 * Register the editor's route; only people who can edit posts may read it.
	 */
	public static function register_route(): void {
		register_rest_route(
			SourceCounts::ROUTE_NAMESPACE,
			self::ROUTE,
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'get_preview_info' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_posts' );
				},
				'args'                => array(
					'source'  => array(
						'type'     => 'string',
						'enum'     => ProductQuery::CONTEXT_SOURCES,
						'required' => true,
					),
					'product' => array(
						'type'              => 'integer',
						'default'           => 0,
						'sanitize_callback' => 'absint',
					),
				),
			)
		);
	}

	/**
	 * Whether a source depends on a reference product.
	 *
	 * @param mixed $source Source.
	 * @return bool
	 */
	public static function is_context_source( $source ): bool {
		return in_array( $source, ProductQuery::CONTEXT_SOURCES, true );
	}

	/**
	 * Whether an ID is a published product.
	 *
	 * @param int $product_id Product ID.
	 * @return bool
	 */
	private static function is_published_product( int $product_id ): bool {
		return $product_id > 0 && 'product' === get_post_type( $product_id ) && 'publish' === get_post_status( $product_id );
	}

	/**
	 * The reference product of a block.
	 *
	 * @param array $attributes Block attributes.
	 * @param bool  $is_preview Whether this is the editor's preview.
	 * @return int Product ID, or 0 when there is none.
	 */
	public static function get_reference_id( array $attributes, bool $is_preview = false ): int {
		if ( 'chosen' === ( $attributes['referenceMode'] ?? 'auto' ) ) {
			$product_id = absint( $attributes['referenceProductId'] ?? 0 );
		} elseif ( $is_preview ) {
			$product_id = absint( $attributes['previewProductId'] ?? 0 );
		} else {
			$product_id = self::get_page_product_id();
		}

		return self::is_published_product( $product_id ) ? $product_id : 0;
	}

	/**
	 * The product of the page being shown: the single product page, and only that.
	 * Neutral: it knows no block, so each block that reads the product of its page
	 * (the related and upsell sources, the Product Hero) asks it the same way.
	 * Never read from the cart or the session.
	 *
	 * @return int Product ID, or 0 when the page is not that of a published product.
	 */
	public static function get_page_product_id(): int {
		$product_id = function_exists( 'is_product' ) && is_product() ? (int) get_queried_object_id() : 0;

		return self::is_published_product( $product_id ) ? $product_id : 0;
	}

	/**
	 * The products a context source lists, before the query: the upsells in the
	 * order the store set, or the related products WooCommerce finds.
	 *
	 * The reference itself and the products the block excludes are left out.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $reference  Reference product ID.
	 * @return int[]
	 */
	public static function get_product_ids( array $attributes, int $reference ): array {
		$product = $reference > 0 && function_exists( 'wc_get_product' ) ? wc_get_product( $reference ) : null;

		if ( ! $product ) {
			return array();
		}

		$ids = 'upsell' === ( $attributes['source'] ?? '' )
			? $product->get_upsell_ids()
			: self::get_related_ids( $reference, ProductQuery::get_max_products( 'wpdefcs/product-scrolling' ) );

		$excluded = array_merge(
			array( $reference ),
			ProductQuery::sanitize_ids( $attributes['excludeProductIds'] ?? array() )
		);

		return array_values( array_diff( ProductQuery::sanitize_ids( $ids ), $excluded ) );
	}

	/**
	 * The products WooCommerce finds related to a product, in a fixed order.
	 *
	 * WooCommerce shuffles them on every call; it is turned off for this call
	 * only, so a page shows the same products every time and the block can
	 * apply the order its panel asks for.
	 *
	 * @param int $product_id Product ID.
	 * @param int $limit      How many candidates to take.
	 * @return int[]
	 */
	private static function get_related_ids( int $product_id, int $limit ): array {
		if ( ! function_exists( 'wc_get_related_products' ) ) {
			return array();
		}

		add_filter( 'woocommerce_product_related_posts_shuffle', '__return_false' );

		try {
			$ids = wc_get_related_products( $product_id, $limit );
		} finally {
			remove_filter( 'woocommerce_product_related_posts_shuffle', '__return_false' );
		}

		return array_map( 'intval', (array) $ids );
	}

	/**
	 * What the editor needs to explain a source and preview it: the product it
	 * is asked about, how many products it gives, and an example product that
	 * has some.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response
	 */
	public static function get_preview_info( \WP_REST_Request $request ): \WP_REST_Response {
		$source     = (string) $request->get_param( 'source' );
		$product_id = absint( $request->get_param( 'product' ) );
		$product    = null;

		if ( self::is_published_product( $product_id ) ) {
			$product = array(
				'id'    => $product_id,
				'title' => html_entity_decode( get_the_title( $product_id ), ENT_QUOTES, 'UTF-8' ),
				'count' => self::count_for( $source, $product_id ),
			);
		}

		return rest_ensure_response(
			array(
				'product'    => $product,
				'suggestion' => self::get_example( $source ),
			)
		);
	}

	/**
	 * How many products a source lists for a reference.
	 *
	 * @param string $source     "related" or "upsell".
	 * @param int    $product_id Reference product ID.
	 * @return int
	 */
	private static function count_for( string $source, int $product_id ): int {
		$attributes = array(
			'source'            => $source,
			'contextProductIds' => self::get_product_ids( array( 'source' => $source ), $product_id ),
			'limit'             => ProductQuery::get_max_products( 'wpdefcs/product-scrolling' ),
		);

		return (int) ProductQuery::get_results( $attributes, 0, 1, 'wpdefcs/product-scrolling', true )['total'];
	}

	/**
	 * A published product that has products for a source, to preview it.
	 *
	 * @param string $source "related" or "upsell".
	 * @return array{id: int, title: string}|null
	 */
	private static function get_example( string $source ): ?array {
		$key    = 'wpdefcs_example_' . $source;
		$cached = get_transient( $key );

		if ( is_array( $cached ) ) {
			return $cached ? $cached : null;
		}

		$example = array();

		foreach ( self::get_example_candidates() as $candidate ) {
			if ( self::count_for( $source, $candidate ) > 0 ) {
				$example = array(
					'id'    => $candidate,
					'title' => html_entity_decode( get_the_title( $candidate ), ENT_QUOTES, 'UTF-8' ),
				);
				break;
			}
		}

		// An empty answer is kept too, as an empty array, so the scan is not repeated.
		set_transient( $key, $example, self::EDITOR_CACHE_TTL );

		return $example ? $example : null;
	}

	/**
	 * The newest published products, tried as the editor's example.
	 *
	 * @return int[]
	 */
	private static function get_example_candidates(): array {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return array();
		}

		return array_map(
			'intval',
			(array) wc_get_products(
				array(
					'status'  => 'publish',
					'limit'   => self::EXAMPLE_CANDIDATES,
					'orderby' => 'date',
					'order'   => 'DESC',
					'return'  => 'ids',
				)
			)
		);
	}

	/**
	 * How many published products have upsells.
	 *
	 * Kept for ten minutes and only asked for by the editor's route.
	 *
	 * @return int
	 */
	public static function count_products_with_upsells(): int {
		$key    = 'wpdefcs_upsell_count';
		$cached = get_transient( $key );

		if ( false !== $cached ) {
			return (int) $cached;
		}

		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Editor-only count with no input (edit_posts route), cached in a transient for EDITOR_CACHE_TTL; a single COUNT instead of a meta_query on serialized values.
		$count = (int) $wpdb->get_var(
			"SELECT COUNT( DISTINCT p.ID ) FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_upsell_ids'
			WHERE p.post_type = 'product' AND p.post_status = 'publish'
			AND m.meta_value NOT IN ( '', 'a:0:{}' )"
		);

		set_transient( $key, $count, self::EDITOR_CACHE_TTL );

		return $count;
	}
}
