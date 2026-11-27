<?php
/**
 * How many products each product source offers, for the editor.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * REST route behind the Product Grid's quick start, which shows on each
 * source how many products (or categories and tags) it would use, so an
 * empty source is visible before it is chosen.
 *
 * Counts use the same query as the grid, so they match what visitors see.
 */
final class SourceCounts {

	const ROUTE_NAMESPACE = 'wpdefcs/v1';

	const ROUTE = '/source-counts';

	const MATCH_ROUTE = '/match-count';

	/**
	 * Register hooks.
	 */
	public static function register_hooks(): void {
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
	}

	/**
	 * Register the route; only people who can edit posts may read it.
	 */
	public static function register_route(): void {
		register_rest_route(
			self::ROUTE_NAMESPACE,
			self::MATCH_ROUTE,
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'get_match_count' ),
				'args'                => array(
					'attributes' => array(
						'description' => 'The block\'s attributes, as JSON.',
						'type'        => 'string',
						'required'    => true,
					),
				),
				'permission_callback' => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);

		register_rest_route(
			self::ROUTE_NAMESPACE,
			self::ROUTE,
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'get_counts' ),
				'args'                => array(
					'sources' => array(
						'description'       => 'Comma-separated extra sources to count, such as "best-selling".',
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
				'permission_callback' => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	/**
	 * Attributes of a block the editor's count of matching products reads.
	 */
	const MATCH_KEYS = array( 'source', 'productIds', 'categoryIds', 'tagIds', 'outOfStock', 'excludeProductIds', 'excludeCategoryIds', 'filterCategoryIds', 'filterTagIds', 'filterBrandIds', 'filterAttributes' );

	/**
	 * How many products a block's criteria match, before its limit: what the
	 * editor shows as "N products match".
	 *
	 * @param \WP_REST_Request $request Request, with the block's attributes as JSON.
	 * @return \WP_REST_Response
	 */
	public static function get_match_count( \WP_REST_Request $request ): \WP_REST_Response {
		$decoded    = json_decode( (string) $request->get_param( 'attributes' ), true );
		$attributes = array_intersect_key( is_array( $decoded ) ? $decoded : array(), array_flip( self::MATCH_KEYS ) );

		return rest_ensure_response(
			array(
				'total' => (int) ProductQuery::get_results( $attributes, 0, 1, Blocks\ProductScrolling::NAME, Blocks\ProductScrolling::QUERY_FEATURES )['total'],
			)
		);
	}

	/**
	 * Counts per source.
	 *
	 * Without "sources" the answer is the Product Grid's, as ever. With it, the
	 * extra sources it names are counted too: those built on sales and rating by
	 * the same extended query the blocks that offer them use, and "upsell" as the
	 * number of products that have upsells. "related" has no count.
	 *
	 * @param \WP_REST_Request|null $request Request.
	 * @return \WP_REST_Response
	 */
	public static function get_counts( $request = null ): \WP_REST_Response {
		$products = self::count_products( 'latest' );
		$counts   = array(
			'latest'   => $products,
			'manual'   => $products,
			'category' => self::count_terms( 'product_cat' ),
			'tag'      => self::count_terms( 'product_tag' ),
			'featured' => self::count_products( 'featured' ),
			'on-sale'  => self::count_products( 'on-sale' ),
		);

		$sources = $request instanceof \WP_REST_Request ? (string) $request->get_param( 'sources' ) : '';

		foreach ( array_unique( array_filter( array_map( 'trim', explode( ',', $sources ) ) ) ) as $source ) {
			if ( in_array( $source, ProductQuery::LOOKUP_SOURCES, true ) ) {
				$counts[ $source ] = self::count_products( $source, true );
			} elseif ( 'upsell' === $source ) {
				$counts[ $source ] = ProductContext::count_products_with_upsells();
			}
		}

		return rest_ensure_response( $counts );
	}

	/**
	 * Products a source would show, without the grid's limit.
	 *
	 * @param string $source   Source.
	 * @param bool   $extended Whether the extended query applies.
	 * @return int
	 */
	private static function count_products( string $source, bool $extended = false ): int {
		return (int) ProductQuery::get_results( array( 'source' => $source ), 0, 1, '', $extended )['total'];
	}

	/**
	 * Terms that have products.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @return int
	 */
	private static function count_terms( string $taxonomy ): int {
		$count = wp_count_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);

		return is_wp_error( $count ) ? 0 : (int) $count;
	}
}
