<?php
/**
 * Product queries shared by the plugin's blocks.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Turns block query attributes into WooCommerce product queries.
 *
 * Only official WooCommerce APIs are used, so catalog visibility, stock
 * settings and product lookups stay consistent with the store.
 */
final class ProductQuery {

	/**
	 * Sources a block can query. "pending" means the block is not configured.
	 */
	const SOURCES = array( 'latest', 'manual', 'category', 'tag', 'featured', 'on-sale' );

	/**
	 * Supported orderings. "manual" only applies to the manual source.
	 */
	const ORDER_BY = array( 'date', 'title', 'price', 'manual' );

	/**
	 * Sources only the blocks that ask for the extended query know. The Product
	 * Grid never does, so for it they are not sources.
	 */
	const EXTENDED_SOURCES = array( 'best-selling', 'top-rated', 'related', 'upsell', 'recent' );

	/**
	 * Extended sources read from the product lookup table: they filter and sort
	 * by sales or rating.
	 */
	const LOOKUP_SOURCES = array( 'best-selling', 'top-rated' );

	/**
	 * Extended sources that list the products a block was handed, in the
	 * attribute "contextProductIds" (see ProductContext).
	 */
	const CONTEXT_SOURCES = array( 'related', 'upsell' );

	/**
	 * The options of the extended query, which a block asks for one by one:
	 * "sources" (the extended sources and the sales and rating that lead them),
	 * "ordering" (by sales and rating), "exclusions" (products and categories
	 * left out), "stock" (out-of-stock products last or hidden) and "filters"
	 * (categories, tags, brands and attributes that narrow the source) and
	 * "random" (the order "random", drawn from the seed the block hands over).
	 */
	const FEATURES = array( 'sources', 'ordering', 'exclusions', 'stock', 'filters', 'random' );

	/**
	 * Orderings only the extended query knows.
	 */
	const EXTENDED_ORDER_BY = array( 'sales', 'rating' );

	/**
	 * What to do with out-of-stock products in the extended query: follow the
	 * store's setting, send them to the end, or hide them.
	 */
	const STOCK_ORDERS = array( 'store', 'last', 'hide' );

	/**
	 * How long the IDs of a sales or rating query are kept, in seconds.
	 */
	const LOOKUP_CACHE_TTL = HOUR_IN_SECONDS;

	/**
	 * Most products or categories a block can exclude.
	 */
	const MAX_EXCLUSIONS = 50;

	/**
	 * Default maximum number of products per block.
	 */
	const DEFAULT_MAX_PRODUCTS = 24;

	/**
	 * Default maximum number of products a grid can reach through "Load more".
	 */
	const DEFAULT_MAX_LOADED_PRODUCTS = 96;

	/**
	 * Whether an option of the extended query applies.
	 *
	 * @param bool|string[] $extended The options asked for: true is all, false none.
	 * @param string        $feature  One of FEATURES.
	 * @return bool
	 */
	private static function has( $extended, string $feature ): bool {
		return is_array( $extended ) ? in_array( $feature, $extended, true ) : (bool) $extended;
	}

	/**
	 * Maximum number of products a single block may display.
	 *
	 * @param string $block_name Name of the block asking, so the limit can be
	 *                           set per block. Empty when it does not matter.
	 * @return int
	 */
	public static function get_max_products( string $block_name = '' ): int {
		/**
		 * Filters the maximum number of products a single block may display.
		 *
		 * @since 0.1.0
		 *
		 * @param int    $max_products Maximum number of products. Default 24.
		 * @param string $block_name   Block asking, such as "wpdefcs/product-scrolling".
		 *                             Empty for callers that do not say.
		 */
		$max_products = (int) apply_filters( 'wpdefcs_max_products', self::DEFAULT_MAX_PRODUCTS, $block_name );

		return max( 1, $max_products );
	}

	/**
	 * Maximum number of products one grid can show through "Load more".
	 *
	 * Each "Load more" renders every product shown so far again, so the
	 * total is capped to keep those requests light.
	 *
	 * @return int
	 */
	public static function get_max_loaded_products(): int {
		/**
		 * Filters the maximum number of products one grid can show through
		 * "Load more".
		 *
		 * @since 0.1.0
		 *
		 * @param int $max_products Maximum number of products. Default 96.
		 */
		$max_products = (int) apply_filters( 'wpdefcs_load_more_max_products', self::DEFAULT_MAX_LOADED_PRODUCTS );

		return max( 1, $max_products );
	}

	/**
	 * Products per batch, as set in the block and capped by the maximum.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $block_name Block asking, for its own maximum.
	 * @return int
	 */
	public static function get_limit( array $attributes, string $block_name = '' ): int {
		$limit = isset( $attributes['limit'] ) ? absint( $attributes['limit'] ) : 8;

		return min( max( 1, $limit ), self::get_max_products( $block_name ) );
	}

	/**
	 * Fetch the products described by a block's query attributes, together
	 * with how many products the query matches in total.
	 *
	 * @param array         $attributes  Block attributes.
	 * @param int           $category_id Optional product category that results must
	 *                                   also belong to, on top of the source.
	 * @param int           $limit       Optional number of products to return instead
	 *                                   of the block's own limit ("Load more").
	 * @param string        $block_name  Block asking, for its own maximum.
	 * @param bool|string[] $extended The options of the extended query that apply
	 *                            (see FEATURES): the sources "best-selling",
	 *                            "top-rated", "related" and "upsell", the orderings
	 *                            "sales" and "rating", exclusions and the order
	 *                            of out-of-stock products. True is all of them;
	 *                            false, the default, none: the Product Grid gets
	 *                            the same results as ever.
	 * @param bool          $with_total  Whether to count every product the query matches.
	 *                                   The count costs a second query; a caller that never
	 *                                   shows it can skip it, and then "total" is the number
	 *                                   of products returned.
	 * @return array{products: \WC_Product[], total: int}
	 */
	public static function get_results( array $attributes, int $category_id = 0, int $limit = 0, string $block_name = '', $extended = false, bool $with_total = true ): array {
		$empty = array(
			'products' => array(),
			'total'    => 0,
		);

		if ( ! function_exists( 'wc_get_products' ) ) {
			return $empty;
		}

		$args = self::get_query_args( $attributes, $category_id, $block_name, $extended );

		if ( null === $args ) {
			return $empty;
		}

		if ( $limit > 0 ) {
			$args['limit'] = min( $limit, self::get_max_loaded_products() );
		}

		$args['paginate'] = $with_total;

		if ( self::needs_lookup_order( $attributes, $extended ) ) {
			$results = self::query_with_lookup( $args, $attributes, $extended );
		} elseif ( 'price' === self::get_order_by( $attributes, $extended ) ) {
			$results = self::query_ordered_by_price( $args );
		} else {
			$results = wc_get_products( $args );
		}

		// Without the count, WooCommerce returns the list itself.
		if ( is_array( $results ) && ! $with_total ) {
			$results = (object) array(
				'products' => $results,
				'total'    => count( $results ),
			);
		}

		if ( ! is_object( $results ) || ! is_array( $results->products ) ) {
			return $empty;
		}

		return array(
			'products' => $results->products,
			'total'    => (int) $results->total,
		);
	}

	/**
	 * Build wc_get_products() arguments from block attributes.
	 *
	 * @param array         $attributes  Block attributes.
	 * @param int           $category_id Optional product category that results must
	 *                                   also belong to, on top of the source.
	 * @param string        $block_name  Block asking, for its own maximum.
	 * @param bool|string[] $extended The options of the extended query that apply (see get_results()).
	 * @return array|null Null when the attributes cannot match any product.
	 */
	public static function get_query_args( array $attributes, int $category_id = 0, string $block_name = '', $extended = false ): ?array {
		$source = $attributes['source'] ?? '';

		if ( ! in_array( $source, self::SOURCES, true ) && ! ( self::has( $extended, 'sources' ) && in_array( $source, self::EXTENDED_SOURCES, true ) ) ) {
			return null;
		}

		$max_products = self::get_max_products( $block_name );
		$order_by     = self::get_order_by( $attributes, $extended );
		$order        = self::get_order( $attributes, $extended );

		$args = array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => self::get_limit( $attributes, $block_name ),
			'orderby'    => 'title' === $order_by ? 'title' : 'date',
			'order'      => $order,
			'return'     => 'objects',
		);

		if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) || 'hide' === self::get_stock_order( $attributes, $extended ) ) {
			$args['stock_status'] = array( 'instock', 'onbackorder' );
		}

		switch ( $source ) {
			case 'manual':
				$product_ids = self::sanitize_ids( $attributes['productIds'] ?? array() );

				if ( ! $product_ids ) {
					return null;
				}

				$args['include'] = array_slice( $product_ids, 0, $max_products );
				$args['limit']   = count( $args['include'] );

				if ( 'manual' === $order_by ) {
					$args['orderby'] = 'include';
				}
				break;

			case 'category':
				$category_ids = self::sanitize_ids( $attributes['categoryIds'] ?? array() );

				if ( ! $category_ids ) {
					return null;
				}

				$args['product_category_id'] = $category_ids;
				break;

			case 'tag':
				$tag_ids = self::sanitize_ids( $attributes['tagIds'] ?? array() );

				if ( ! $tag_ids ) {
					return null;
				}

				$args['product_tag_id'] = $tag_ids;
				break;

			case 'related':
			case 'upsell':
			case 'recent':
				$context_ids = self::sanitize_ids( $attributes['contextProductIds'] ?? array() );

				if ( ! $context_ids ) {
					return null;
				}

				$args['include'] = array_slice( $context_ids, 0, $max_products );

				if ( 'manual' === $order_by ) {
					$args['orderby'] = 'include';
				}
				break;

			case 'featured':
				$args['featured'] = true;
				break;

			case 'on-sale':
				$sale_ids = array_filter( array_map( 'absint', wc_get_product_ids_on_sale() ) );

				if ( ! $sale_ids ) {
					return null;
				}

				$args['include'] = array_values( $sale_ids );
				break;
		}

		// A random order draws from the whole source, not from the newest, and
		// shuffles a list of IDs (hand-picked, related, upsell) too.
		if ( 'random' === $order_by ) {
			$args['orderby'] = self::get_random_order_by( $attributes );
		}

		// WooCommerce appends the source's own taxonomy clauses to this one,
		// so the category narrows the source instead of replacing it.
		if ( $category_id > 0 ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- One category term ID (int, > 0) narrowing the source; indexed term join, as in WooCommerce's category archives.
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => array( $category_id ),
				),
			);
		}

		if ( self::has( $extended, 'filters' ) ) {
			$args = self::add_filters( $args, $attributes );

			if ( null === $args ) {
				return null;
			}
		}

		if ( self::has( $extended, 'exclusions' ) ) {
			return self::add_exclusions( $args, $attributes, $source );
		}

		return $args;
	}

	/**
	 * Narrow the source with the block's filters.
	 *
	 * Each group is a clause of the same query: a product must match every
	 * group (AND), and any term of a group is enough (OR). The groups are the
	 * categories, the tags, the brands, and each attribute chosen. The
	 * exclusions come after and win over all of them.
	 *
	 * @param array $args       wc_get_products() arguments.
	 * @param array $attributes Block attributes.
	 * @return array|null Null when a group cannot match any product: a
	 *                    taxonomy that does not exist.
	 */
	private static function add_filters( array $args, array $attributes ): ?array {
		// Hand-picked products are the owner's own list: filters do not narrow it.
		if ( 'manual' === ( $attributes['source'] ?? '' ) ) {
			return $args;
		}

		$groups = array(
			'product_cat'   => $attributes['filterCategoryIds'] ?? array(),
			'product_tag'   => $attributes['filterTagIds'] ?? array(),
			'product_brand' => $attributes['filterBrandIds'] ?? array(),
		);

		foreach ( self::get_attribute_filters( $attributes ) as $taxonomy => $term_ids ) {
			$groups[ $taxonomy ] = $term_ids;
		}

		foreach ( $groups as $taxonomy => $term_ids ) {
			$term_ids = array_slice( self::sanitize_ids( $term_ids ), 0, self::MAX_EXCLUSIONS );

			if ( ! $term_ids ) {
				continue;
			}

			// An attribute the store no longer has cannot match any product.
			if ( ! taxonomy_exists( $taxonomy ) || ( 0 === strpos( $taxonomy, 'pa_' ) && ! in_array( $taxonomy, self::get_attribute_taxonomies(), true ) ) ) {
				return null;
			}

			$args['tax_query']   = $args['tax_query'] ?? array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Block filters: term IDs from sanitize_ids(), at most MAX_EXCLUSIONS per group, on validated taxonomies; indexed term join.
			$args['tax_query'][] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'term_id',
				'terms'    => $term_ids,
				'operator' => 'IN',
			);
		}

		return $args;
	}

	/**
	 * The attribute filters of a block: the terms to match, by attribute
	 * taxonomy.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<string, int[]>
	 */
	private static function get_attribute_filters( array $attributes ): array {
		$filters = array();

		foreach ( array_slice( (array) ( $attributes['filterAttributes'] ?? array() ), 0, self::MAX_EXCLUSIONS ) as $filter ) {
			$taxonomy = is_array( $filter ) ? (string) ( $filter['taxonomy'] ?? '' ) : '';

			// Only an attribute's name: a block cannot make the query read any other
			// taxonomy. The group checks that the store still has it.
			if ( 0 !== strpos( $taxonomy, 'pa_' ) ) {
				continue;
			}

			$term_ids = self::sanitize_ids( $filter['termIds'] ?? array() );

			if ( $term_ids ) {
				$filters[ $taxonomy ] = array_values( array_unique( array_merge( $filters[ $taxonomy ] ?? array(), $term_ids ) ) );
			}
		}

		return $filters;
	}

	/**
	 * The taxonomies of the store's global product attributes ("pa_color").
	 *
	 * @return string[]
	 */
	private static function get_attribute_taxonomies(): array {
		return function_exists( 'wc_get_attribute_taxonomy_names' ) ? wc_get_attribute_taxonomy_names() : array();
	}

	/**
	 * Leave out the products and categories a block excludes.
	 *
	 * @param array  $args       wc_get_products() arguments.
	 * @param array  $attributes Block attributes.
	 * @param string $source     Product source of the block.
	 * @return array|null Null when the exclusions leave nothing to list.
	 */
	private static function add_exclusions( array $args, array $attributes, string $source ): ?array {
		$product_ids = array_slice( self::sanitize_ids( $attributes['excludeProductIds'] ?? array() ), 0, self::MAX_EXCLUSIONS );
		$term_ids    = array_slice( self::sanitize_ids( $attributes['excludeCategoryIds'] ?? array() ), 0, self::MAX_EXCLUSIONS );

		if ( $product_ids && isset( $args['include'] ) && 'manual' !== $source ) {
			// WP_Query drops "exclude" when it also gets "include", so the
			// source's own list loses them here. Hand-picked products are the
			// owner's explicit choice and stay.
			$args['include'] = array_values( array_diff( array_map( 'intval', (array) $args['include'] ), $product_ids ) );

			if ( ! $args['include'] ) {
				return null;
			}
		} elseif ( $product_ids ) {
			// A "NOT IN" list of at most MAX_EXCLUSIONS (50) IDs, checked against the
			// posts' primary key after the other conditions, in the query that is
			// cached by ID. Leaving them out afterwards would break the limit and the
			// total that the editor shows.
			$args['exclude'] = $product_ids; // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Bounded list of integers; see above.
		}

		if ( $term_ids ) {
			$args['tax_query']   = $args['tax_query'] ?? array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Excluded categories: term IDs from sanitize_ids(), at most MAX_EXCLUSIONS; indexed term join.
			$args['tax_query'][] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => $term_ids,
				'operator' => 'NOT IN',
			);
		}

		return $args;
	}

	/**
	 * What to do with out-of-stock products: "store", "last" or "hide". Without
	 * the "stock" option, they follow the store.
	 *
	 * @param array         $attributes Block attributes.
	 * @param bool|string[] $extended   The options of the extended query that apply.
	 * @return string
	 */
	private static function get_stock_order( array $attributes, $extended ): string {
		if ( ! self::has( $extended, 'stock' ) ) {
			return 'store';
		}

		$stock_order = $attributes['outOfStock'] ?? 'store';

		return in_array( $stock_order, self::STOCK_ORDERS, true ) ? $stock_order : 'store';
	}

	/**
	 * Resolve the direction: the sales and rating sources always start with
	 * the highest.
	 *
	 * @param array         $attributes Block attributes.
	 * @param bool|string[] $extended   The options of the extended query that apply.
	 * @return string "ASC" or "DESC".
	 */
	private static function get_order( array $attributes, $extended ): string {
		if ( self::has( $extended, 'sources' ) && in_array( $attributes['source'] ?? '', self::LOOKUP_SOURCES, true ) ) {
			return 'DESC';
		}

		return isset( $attributes['order'] ) && 'asc' === $attributes['order'] ? 'ASC' : 'DESC';
	}

	/**
	 * The seed of a random order, as a positive integer: the same seed gives the
	 * same order, so a render draws once and every query of it agrees.
	 *
	 * @param array $attributes Block attributes ("randomSeed" is set by the block
	 *                          for each render, never saved).
	 * @return int Zero when the block handed no seed.
	 */
	private static function get_random_seed( array $attributes ): int {
		return absint( $attributes['randomSeed'] ?? 0 );
	}

	/**
	 * The "orderby" of a random order: "RAND( seed )" of WP_Query, or a plain
	 * "rand" without a seed.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function get_random_order_by( array $attributes ): string {
		$seed = self::get_random_seed( $attributes );

		return $seed > 0 ? 'RAND(' . $seed . ')' : 'rand';
	}

	/**
	 * Resolve the ordering, falling back to date when it does not apply.
	 *
	 * @param array         $attributes Block attributes.
	 * @param bool|string[] $extended   The options of the extended query that
	 *                                  apply: "ordering" adds the orderings
	 *                                  "sales" and "rating", which the sources
	 *                                  "best-selling" and "top-rated" always use.
	 * @return string
	 */
	private static function get_order_by( array $attributes, $extended = false ): string {
		if ( self::has( $extended, 'sources' ) ) {
			$by_source = array(
				'best-selling' => 'sales',
				'top-rated'    => 'rating',
			);

			if ( isset( $by_source[ $attributes['source'] ?? '' ] ) ) {
				return $by_source[ $attributes['source'] ];
			}
		}

		$order_by = $attributes['orderBy'] ?? 'date';
		$allowed  = self::has( $extended, 'ordering' ) ? array_merge( self::ORDER_BY, self::EXTENDED_ORDER_BY ) : self::ORDER_BY;

		if ( self::has( $extended, 'random' ) ) {
			$allowed[] = 'random';
		}

		if ( ! in_array( $order_by, $allowed, true ) ) {
			return 'date';
		}

		// The upsells keep the order the store gave them, like hand-picked products.
		$keeps_order = array( 'manual' );

		if ( self::has( $extended, 'sources' ) ) {
			$keeps_order[] = 'upsell';
			// The products a visitor opened come from the most recent to the oldest.
			$keeps_order[] = 'recent';
		}

		if ( 'manual' === $order_by && ! in_array( $attributes['source'] ?? '', $keeps_order, true ) ) {
			return 'date';
		}

		return $order_by;
	}

	/**
	 * Order by price using WooCommerce's product lookup table.
	 *
	 * Mirrors the catalog ordering WooCommerce uses on shop pages: lowest
	 * minimum price first when ascending, highest maximum price first when
	 * descending.
	 *
	 * @param array $args wc_get_products() arguments.
	 * @return array|object What wc_get_products() returns for those arguments.
	 */
	private static function query_ordered_by_price( array $args ) {
		$order = $args['order'];

		$add_price_order = static function ( $clauses ) use ( $order ) {
			global $wpdb;

			$clauses['join']   .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} wpdefcs_price ON {$wpdb->posts}.ID = wpdefcs_price.product_id ";
			$clauses['orderby'] = 'ASC' === $order
				? "wpdefcs_price.min_price ASC, {$wpdb->posts}.ID ASC"
				: "wpdefcs_price.max_price DESC, {$wpdb->posts}.ID DESC";

			return $clauses;
		};

		add_filter( 'posts_clauses', $add_price_order );

		try {
			return wc_get_products( $args );
		} finally {
			remove_filter( 'posts_clauses', $add_price_order );
		}
	}

	/**
	 * Whether a query reads the product lookup table: ordering by sales or
	 * rating, the sources built on them, and out-of-stock products last.
	 *
	 * @param array         $attributes Block attributes.
	 * @param bool|string[] $extended   The options of the extended query that apply.
	 * @return bool
	 */
	private static function needs_lookup_order( array $attributes, $extended ): bool {
		return ( self::has( $extended, 'sources' ) && in_array( $attributes['source'] ?? '', self::LOOKUP_SOURCES, true ) )
			|| in_array( self::get_order_by( $attributes, $extended ), self::EXTENDED_ORDER_BY, true )
			|| 'last' === self::get_stock_order( $attributes, $extended );
	}

	/**
	 * Run a query that sorts or filters by the product lookup table, with the
	 * IDs kept for an hour.
	 *
	 * The lookup columns for sales and rating have no index, so the query reads
	 * the published catalog. Its IDs are kept in a transient, named after the
	 * query and after WooCommerce's transient versions: "product_query" changes
	 * when a product's status, stock, visibility or categories move, and
	 * "product" whenever a product is saved. The list follows those edits at
	 * once, and sales recorded since then show within the hour. Products are
	 * loaded by ID afterwards, with the same status, visibility and stock
	 * filters, so a product that left the catalog never comes back.
	 *
	 * @param array         $args       wc_get_products() arguments, paginated.
	 * @param array         $attributes Block attributes.
	 * @param bool|string[] $extended   The options of the extended query that apply.
	 * @return object What wc_get_products() returns for a paginated query.
	 */
	private static function query_with_lookup( array $args, array $attributes, $extended ) {
		$order_by    = self::get_order_by( $attributes, $extended );
		$order       = $args['order'];
		$source      = $attributes['source'] ?? '';
		$stock_order = self::get_stock_order( $attributes, $extended );
		$key         = 'wpdefcs_ids_' . md5(
			wp_json_encode( array( $args, $order_by, $source, $stock_order ) )
			. \WC_Cache_Helper::get_transient_version( 'product_query' )
			. \WC_Cache_Helper::get_transient_version( 'product' )
		);
		// A random order is drawn again for every render: its IDs are never kept.
		// Nor are the ones of the products a visitor opened: the list comes from
		// the browser, through a public route, and each different list would be
		// one more transient, as many as anyone cared to send.
		$is_volatile = 'random' === $order_by || RecentlyViewed::SOURCE === $source;
		$cached      = $is_volatile ? false : get_transient( $key );

		if ( ! is_array( $cached ) || ! isset( $cached['ids'], $cached['total'] ) ) {
			$ids_args           = $args;
			$ids_args['return'] = 'ids';

			$seed        = self::get_random_seed( $attributes );
			$add_clauses = static function ( $clauses ) use ( $args, $order_by, $order, $source, $stock_order, $seed ) {
				global $wpdb;

				$parts   = array();
				$include = isset( $args['include'] ) ? array_map( 'intval', (array) $args['include'] ) : array();

				if ( 'last' === $stock_order ) {
					$parts[] = "( wpdefcs_lookup.stock_status = 'outofstock' ) ASC";
				}

				switch ( $order_by ) {
					case 'sales':
						$parts[] = "wpdefcs_lookup.total_sales {$order}";
						break;
					case 'rating':
						$parts[] = "wpdefcs_lookup.average_rating {$order}";
						$parts[] = "wpdefcs_lookup.rating_count {$order}";
						break;
					case 'price':
						$parts[] = 'ASC' === $order ? 'wpdefcs_lookup.min_price ASC' : 'wpdefcs_lookup.max_price DESC';
						break;
					case 'title':
						$parts[] = "{$wpdb->posts}.post_title {$order}";
						break;
					case 'random':
						$parts[] = $seed > 0 ? 'RAND( ' . $seed . ' )' : 'RAND()';
						break;
					case 'manual':
						if ( $include ) {
							$parts[] = "FIELD( {$wpdb->posts}.ID, " . implode( ',', $include ) . ' )';
						}
						break;
					default:
						$parts[] = "{$wpdb->posts}.post_date {$order}";
				}

				$parts[] = "{$wpdb->posts}.ID {$order}";

				$clauses['join']   .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} wpdefcs_lookup ON {$wpdb->posts}.ID = wpdefcs_lookup.product_id ";
				$clauses['orderby'] = implode( ', ', $parts );

				if ( 'best-selling' === $source ) {
					$clauses['where'] .= ' AND wpdefcs_lookup.total_sales > 0 ';
				} elseif ( 'top-rated' === $source ) {
					$clauses['where'] .= ' AND wpdefcs_lookup.rating_count > 0 ';
				}

				return $clauses;
			};

			add_filter( 'posts_clauses', $add_clauses );

			try {
				$found = wc_get_products( $ids_args );
			} finally {
				remove_filter( 'posts_clauses', $add_clauses );
			}

			$found_ids = is_object( $found ) && is_array( $found->products ) ? $found->products : ( is_array( $found ) ? $found : array() );
			$cached    = array(
				'ids'   => array_map( 'intval', $found_ids ),
				'total' => is_object( $found ) ? (int) $found->total : count( $found_ids ),
			);

			if ( ! $is_volatile ) {
				set_transient( $key, $cached, self::LOOKUP_CACHE_TTL );
			}
		}

		if ( ! $cached['ids'] ) {
			return (object) array(
				'products' => array(),
				'total'    => $cached['total'],
			);
		}

		return (object) array(
			'products' => wc_get_products(
				array(
					'include'    => $cached['ids'],
					'orderby'    => 'include',
					'limit'      => count( $cached['ids'] ),
					'return'     => 'objects',
					// The list can be an hour old: a product that has since left
					// the catalog must not come back through its ID.
					'status'     => $args['status'],
					'visibility' => $args['visibility'],
				) + ( isset( $args['stock_status'] ) ? array( 'stock_status' => $args['stock_status'] ) : array() )
			),
			'total'    => $cached['total'],
		);
	}

	/**
	 * Keep positive, unique integer IDs while preserving their order.
	 *
	 * Anything else is dropped rather than converted: absint() would turn -5
	 * into 5, another product.
	 *
	 * @param mixed $ids Raw IDs.
	 * @return int[]
	 */
	public static function sanitize_ids( $ids ): array {
		if ( ! is_array( $ids ) ) {
			return array();
		}

		$ids = array_filter(
			$ids,
			static function ( $id ) {
				return ( is_int( $id ) && $id > 0 ) || ( is_string( $id ) && ctype_digit( $id ) && (int) $id > 0 );
			}
		);

		return array_values( array_unique( array_map( 'intval', $ids ) ) );
	}
}
