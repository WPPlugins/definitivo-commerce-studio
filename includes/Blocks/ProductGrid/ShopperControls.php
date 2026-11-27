<?php
/**
 * Product Grid shopper controls: category tabs, sort menu and "Load more".
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductGrid;

use WPDef\CommerceStudio\Design\ThemeButton;
use WPDef\CommerceStudio\ProductQuery;

defined( 'ABSPATH' ) || exit;

/**
 * Shopper controls work as plain links and a GET form without JavaScript;
 * the view script turns them into in-place updates. Their state lives in
 * the URL, with parameters numbered per grid.
 */
final class ShopperControls {

	/**
	 * Shopper sort options and the ordering each one applies.
	 */
	const SORTS = array(
		'latest'     => array( 'date', 'desc' ),
		'price-asc'  => array( 'price', 'asc' ),
		'price-desc' => array( 'price', 'desc' ),
		'name'       => array( 'title', 'asc' ),
	);

	/**
	 * Script module behind the shopper controls, enqueued only when used.
	 */
	const VIEW_SCRIPT_MODULE = 'wpdefcs-product-grid-view-script-module';

	/**
	 * Grids with shopper controls rendered in this request.
	 *
	 * Numbers each grid's URL parameters and router region, so several grids
	 * on one page keep their own tab and sort order.
	 *
	 * @var int
	 */
	private static $controls_count = 0;

	/**
	 * Resolve the shopper controls enabled on the block and their current
	 * values from the URL.
	 *
	 * @param array $attributes Block attributes.
	 * @return array|null Null when the block shows no shopper controls.
	 */
	public static function resolve( array $attributes ): ?array {
		$has_sort  = ! empty( $attributes['showSortControl'] );
		$tab_terms = empty( $attributes['showCategoryTabs'] )
			? array()
			: self::get_tab_terms( $attributes );

		// Hand-picked products are a fixed list, so there is nothing more to load.
		$has_load_more = ! empty( $attributes['showLoadMore'] )
			&& 'manual' !== ( $attributes['source'] ?? '' );

		if ( ! $has_sort && ! $tab_terms && ! $has_load_more ) {
			return null;
		}

		$instance       = ++self::$controls_count;
		$sort_param     = 'wpdefcs_sort_' . $instance;
		$category_param = 'wpdefcs_cat_' . $instance;
		$page_param     = 'wpdefcs_page_' . $instance;

		$sort        = $has_sort ? sanitize_key( self::get_url_parameter( $sort_param ) ) : '';
		$slug        = $tab_terms ? sanitize_title( self::get_url_parameter( $category_param ) ) : '';
		$active_term = null;

		// "Load more" shows this many batches of the block's product count.
		$per_page  = ProductQuery::get_limit( $attributes );
		$max_pages = max( 1, intdiv( ProductQuery::get_max_loaded_products(), $per_page ) );
		$pages     = $has_load_more
			? min( $max_pages, max( 1, absint( self::get_url_parameter( $page_param ) ) ) )
			: 1;

		foreach ( $tab_terms as $term ) {
			if ( '' !== $slug && $term->slug === $slug ) {
				$active_term = $term;
				break;
			}
		}

		return array(
			'instance'      => $instance,
			'sortParam'     => $sort_param,
			'categoryParam' => $category_param,
			'pageParam'     => $page_param,
			'hasSort'       => $has_sort,
			'sort'          => isset( self::SORTS[ $sort ] ) ? $sort : '',
			'tabTerms'      => $tab_terms,
			'activeTerm'    => $active_term,
			'hasLoadMore'   => $has_load_more,
			'pages'         => $pages,
			'maxPages'      => $max_pages,
			'limit'         => $has_load_more ? $per_page * $pages : 0,
		);
	}

	/**
	 * Replace the configured ordering with the shopper's choice.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $controls   Resolved shopper controls.
	 * @return array
	 */
	public static function apply_sort( array $attributes, array $controls ): array {
		if ( isset( self::SORTS[ $controls['sort'] ] ) ) {
			list( $attributes['orderBy'], $attributes['order'] ) = self::SORTS[ $controls['sort'] ];
		}

		return $attributes;
	}

	/**
	 * Attributes that make the grid an Interactivity API region.
	 *
	 * @param array $controls Resolved shopper controls.
	 * @return string Attributes with a leading space.
	 */
	public static function get_interactive_attributes( array $controls ): string {
		return sprintf(
			' data-wp-interactive="wpdefcs/product-grid" data-wp-router-region="wpdefcs-product-grid-%1$d" %2$s data-wp-bind--aria-busy="context.isLoading" data-wp-class--is-loading="context.isLoading"',
			$controls['instance'],
			wp_interactivity_data_wp_context( array( 'isLoading' => false ) )
		);
	}

	/**
	 * Read one URL parameter as a plain string.
	 *
	 * @param string $name Parameter name.
	 * @return string Unsanitized value; callers sanitize it for their use.
	 */
	private static function get_url_parameter( string $name ): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Public read-only catalog parameters (sort, tab, page), no state change. Each caller sanitizes and allow-lists: sanitize_key + SORTS, sanitize_title + tab slugs, absint + range, sanitize_text_field + esc_attr.
		$value = isset( $_GET[ $name ] ) ? wp_unslash( $_GET[ $name ] ) : '';

		return is_string( $value ) ? $value : '';
	}

	/**
	 * Product categories shown as tabs.
	 *
	 * Only categories that lead somewhere: the ones the products of the block's
	 * source belong to, plus their parents (a parent's tab includes its
	 * subcategories). By default they are sorted by name, so categories added
	 * later appear on their own; a custom selection keeps the order it was
	 * picked in. With a single category the tabs are left out, since they would
	 * only repeat "All".
	 *
	 * @param array $attributes Block attributes.
	 * @return \WP_Term[]
	 */
	private static function get_tab_terms( array $attributes ): array {
		return self::analyze_tabs( $attributes )['tabs'];
	}

	/**
	 * What the tabs of a block would be, and why some categories are missing.
	 *
	 * @param array $attributes Block attributes.
	 * @return array{tabs: \WP_Term[], missing: string[], hidden: bool} The tabs
	 *         to show; the names of chosen categories that lead nowhere; and
	 *         whether the tabs are left out for lack of a choice.
	 */
	private static function analyze_tabs( array $attributes ): array {
		$none   = array(
			'tabs'    => array(),
			'missing' => array(),
			'hidden'  => false,
		);
		$args   = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'orderby'    => 'name',
		);
		$custom = 'custom' === ( $attributes['tabCategories'] ?? 'all' );

		if ( $custom ) {
			$term_ids = ProductQuery::sanitize_ids( $attributes['tabCategoryIds'] ?? array() );

			if ( ! $term_ids ) {
				return $none;
			}

			$args['include'] = $term_ids;
			$args['orderby'] = 'include';
		}

		$terms = get_terms( $args );

		if ( ! is_array( $terms ) ) {
			return $none;
		}

		$direct = self::get_source_category_ids( $attributes );

		if ( ! $direct ) {
			return $none;
		}

		// A subcategory's products also belong to its parents.
		$reached = $direct;

		foreach ( $direct as $term_id ) {
			$reached = array_merge( $reached, array_map( 'intval', get_ancestors( $term_id, 'product_cat', 'taxonomy' ) ) );
		}

		$reached = array_unique( $reached );
		$tabs    = array_values(
			array_filter(
				$terms,
				static function ( $term ) use ( $reached ) {
					return in_array( $term->term_id, $reached, true );
				}
			)
		);

		$missing = array();

		if ( $custom ) {
			foreach ( $terms as $term ) {
				if ( ! in_array( $term, $tabs, true ) ) {
					$missing[] = $term->name;
				}
			}
		}

		// "All" and a single tab show the same products; so do a parent and
		// its only subcategory.
		if ( count( $tabs ) < 2 || count( $direct ) < 2 ) {
			return array(
				'tabs'    => array(),
				'missing' => $missing,
				'hidden'  => true,
			);
		}

		return array(
			'tabs'    => $tabs,
			'missing' => $missing,
			'hidden'  => false,
		);
	}

	/**
	 * IDs of the categories the products of the block's source belong to
	 * directly, whatever the block's limit.
	 *
	 * One query, kept for an hour by the versions WooCommerce changes when a
	 * product's status, stock, visibility, categories or data change. It reads
	 * the same products the grid would show (same source, status, visibility
	 * and stock settings), without the limit and the ordering.
	 *
	 * @param array $attributes Block attributes.
	 * @return int[]
	 */
	private static function get_source_category_ids( array $attributes ): array {
		$args = ProductQuery::get_query_args( $attributes );

		if ( null === $args || ! function_exists( 'wc_get_products' ) ) {
			return array();
		}

		$args['limit']  = -1;
		$args['return'] = 'ids';

		$key    = 'wpdefcs_tabs_' . md5(
			wp_json_encode( $args )
			. \WC_Cache_Helper::get_transient_version( 'product_query' )
			. \WC_Cache_Helper::get_transient_version( 'product' )
		);
		$cached = get_transient( $key );

		if ( is_array( $cached ) ) {
			return array_map( 'intval', $cached );
		}

		// The query returns categories instead of products: the filter swaps
		// what it selects and joins, so WordPress and WooCommerce still build
		// the source's conditions.
		$swap = static function ( $clauses ) {
			global $wpdb;

			$clauses['fields']  = 'DISTINCT wpdefcs_tt.term_id';
			$clauses['join']   .= " INNER JOIN {$wpdb->term_relationships} wpdefcs_tr ON {$wpdb->posts}.ID = wpdefcs_tr.object_id INNER JOIN {$wpdb->term_taxonomy} wpdefcs_tt ON wpdefcs_tr.term_taxonomy_id = wpdefcs_tt.term_taxonomy_id AND wpdefcs_tt.taxonomy = 'product_cat' ";
			$clauses['orderby'] = '';
			$clauses['groupby'] = '';
			$clauses['limits']  = '';

			return $clauses;
		};

		add_filter( 'posts_clauses', $swap );

		try {
			$ids = wc_get_products( $args );
		} finally {
			remove_filter( 'posts_clauses', $swap );
		}

		$ids = is_array( $ids ) ? array_values( array_unique( array_map( 'intval', $ids ) ) ) : array();

		set_transient( $key, $ids, HOUR_IN_SECONDS );

		return $ids;
	}

	/**
	 * The editor's note about the tabs: chosen categories whose tab is left
	 * out because the source has no product in them, and tabs left out because
	 * only one category remains.
	 *
	 * Only for those who can edit; the visitor never reads it.
	 *
	 * @param array $attributes Block attributes.
	 * @return string The note's markup, or an empty string when there is nothing to say.
	 */
	public static function get_tab_notice( array $attributes ): string {
		if ( empty( $attributes['showCategoryTabs'] ) || ! current_user_can( 'edit_posts' ) ) {
			return '';
		}

		$tabs     = self::analyze_tabs( $attributes );
		$messages = array();

		if ( $tabs['missing'] ) {
			$messages[] = sprintf(
				/* translators: %s: names of product categories, separated by commas. */
				_n(
					'The category %s has no products from this source, so it gets no tab.',
					'The categories %s have no products from this source, so they get no tabs.',
					count( $tabs['missing'] ),
					'definitivo-commerce-studio'
				),
				implode( ', ', $tabs['missing'] )
			);
		}

		if ( $tabs['hidden'] ) {
			$messages[] = __( 'The category tabs are hidden on the site: the products of this source are in only one category, so the tabs would only repeat “All”.', 'definitivo-commerce-studio' );
		}

		if ( ! $messages ) {
			return '';
		}

		return sprintf( '<p class="wpdefcs-product-grid__notice">%s</p>', esc_html( implode( ' ', $messages ) ) );
	}

	/**
	 * Render the category tabs and the sort menu.
	 *
	 * Switching tab starts the "Load more" count over.
	 *
	 * @param array $controls          Resolved shopper controls.
	 * @param bool  $is_editor_preview Whether this is the editor preview.
	 * @return string
	 */
	public static function render( array $controls, bool $is_editor_preview ): string {
		$html = '';

		if ( $controls['tabTerms'] ) {
			$tabs = self::render_tab(
				__( 'All', 'definitivo-commerce-studio' ),
				remove_query_arg( array( $controls['categoryParam'], $controls['pageParam'] ) ),
				null === $controls['activeTerm'],
				'all'
			);

			foreach ( $controls['tabTerms'] as $term ) {
				$tabs .= self::render_tab(
					$term->name,
					remove_query_arg(
						$controls['pageParam'],
						add_query_arg( $controls['categoryParam'], $term->slug )
					),
					$controls['activeTerm'] && $controls['activeTerm']->term_id === $term->term_id,
					(string) $term->term_id
				);
			}

			$html .= sprintf(
				'<nav class="wpdefcs-product-grid__tabs" aria-label="%1$s"><ul>%2$s</ul></nav>',
				esc_attr__( 'Product categories', 'definitivo-commerce-studio' ),
				$tabs
			);
		}

		if ( $controls['hasSort'] ) {
			$html .= self::render_sort( $controls );
		}

		if ( '' === $html ) {
			return '';
		}

		// The editor preview shows the controls without letting them navigate.
		return sprintf(
			'<div class="wpdefcs-product-grid__controls"%1$s>%2$s</div>',
			$is_editor_preview ? ' inert' : '',
			$html
		);
	}

	/**
	 * Render one category tab.
	 *
	 * @param string $label      Tab label.
	 * @param string $url        Destination URL.
	 * @param bool   $is_current Whether the tab is active.
	 * @param string $key        Stable key used to restore focus after updates.
	 * @return string
	 */
	private static function render_tab( string $label, string $url, bool $is_current, string $key ): string {
		return sprintf(
			'<li><a class="wpdefcs-product-grid__tab" href="%1$s"%2$s data-wpdefcs-focus="tab-%3$s" data-wp-on--click="actions.openTab">%4$s</a></li>',
			esc_url( $url ),
			$is_current ? ' aria-current="true"' : '',
			esc_attr( $key ),
			esc_html( $label )
		);
	}

	/**
	 * Render the sort menu as a GET form.
	 *
	 * @param array $controls Resolved shopper controls.
	 * @return string
	 */
	private static function render_sort( array $controls ): string {
		$labels = array(
			''           => __( 'Recommended', 'definitivo-commerce-studio' ),
			'latest'     => __( 'Newest', 'definitivo-commerce-studio' ),
			'price-asc'  => __( 'Price: low to high', 'definitivo-commerce-studio' ),
			'price-desc' => __( 'Price: high to low', 'definitivo-commerce-studio' ),
			'name'       => __( 'Name: A to Z', 'definitivo-commerce-studio' ),
		);

		$options = '';

		foreach ( $labels as $value => $label ) {
			$options .= sprintf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $value ),
				selected( $controls['sort'], $value, false ),
				esc_html( $label )
			);
		}

		$field_id = 'wpdefcs-sort-' . $controls['instance'];

		// Changing the order starts the "Load more" count over, so the form
		// drops that parameter and the script removes it too.
		return sprintf(
			'<form class="wpdefcs-product-grid__sort" method="get" data-wp-on--submit="actions.preventSubmit"><label for="%1$s">%2$s</label><select id="%1$s" name="%3$s" data-wpdefcs-focus="sort" data-wpdefcs-reset="%4$s" data-wp-on--change="actions.sort">%5$s</select>%6$s<noscript><button type="submit" class="wp-element-button">%7$s</button></noscript></form>',
			esc_attr( $field_id ),
			esc_html__( 'Sort by', 'definitivo-commerce-studio' ),
			esc_attr( $controls['sortParam'] ),
			esc_attr( $controls['pageParam'] ),
			$options,
			self::render_hidden_url_fields( array( $controls['sortParam'], $controls['pageParam'] ) ),
			esc_html__( 'Apply', 'definitivo-commerce-studio' )
		);
	}

	/**
	 * Render the product count and the "Load more" link.
	 *
	 * Each step asks for one more batch of the block's product count. The
	 * link is a plain URL without JavaScript; the view script loads the next
	 * products in place and moves focus to the first new one.
	 *
	 * @param array $controls          Resolved shopper controls.
	 * @param int   $shown             Products rendered.
	 * @param int   $total             Products matching the query.
	 * @param bool  $is_editor_preview Whether this is the editor preview.
	 * @return string
	 */
	public static function render_load_more( array $controls, int $shown, int $total, bool $is_editor_preview ): string {
		if ( ! $controls['hasLoadMore'] || 0 === $shown ) {
			return '';
		}

		$button = '';

		if ( $shown < $total && $controls['pages'] < $controls['maxPages'] ) {
			$button = ThemeButton::wrap(
				sprintf(
					'<a class="wp-block-button__link wp-element-button wpdefcs-product-grid__load-more" href="%1$s" rel="nofollow" data-wpdefcs-focus="load-more" data-wp-on--click="actions.loadMore">%2$s</a>',
					esc_url( add_query_arg( $controls['pageParam'], $controls['pages'] + 1 ) ),
					esc_html__( 'Load more products', 'definitivo-commerce-studio' )
				),
				'wpdefcs-product-grid__action'
			);
		}

		return sprintf(
			'<div class="wpdefcs-product-grid__more"%1$s><p class="wpdefcs-product-grid__count">%2$s</p>%3$s</div>',
			$is_editor_preview ? ' inert' : '',
			esc_html(
				sprintf(
					/* translators: 1: number of products shown, 2: total number of products. */
					_n( 'Showing %1$d of %2$d product', 'Showing %1$d of %2$d products', $total, 'definitivo-commerce-studio' ),
					$shown,
					$total
				)
			),
			$button
		);
	}

	/**
	 * Carry the page's other URL parameters through the sort form.
	 *
	 * Without JavaScript the GET form replaces the whole query string, which
	 * would drop the active tab and any other grid's choices.
	 *
	 * @param string[] $exclude Parameters the form sets or resets itself.
	 * @return string
	 */
	private static function render_hidden_url_fields( array $exclude ): string {
		$fields = '';

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only: carries the page's own GET parameters through the no-JS sort form; names and values are sanitized and escaped below.
		foreach ( array_keys( $_GET ) as $name ) {
			$value = self::get_url_parameter( (string) $name );

			if ( in_array( $name, $exclude, true ) || '' === $value ) {
				continue;
			}

			$fields .= sprintf(
				'<input type="hidden" name="%1$s" value="%2$s">',
				esc_attr( sanitize_text_field( (string) $name ) ),
				esc_attr( sanitize_text_field( $value ) )
			);
		}

		return $fields;
	}
}
