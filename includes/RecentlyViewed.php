<?php
/**
 * Recently viewed products: the script that records a visit in the browser, and
 * the public route that draws the visitor's cards (SCR-003, decision 0013).
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

use WPDef\CommerceStudio\Blocks\ProductScrolling;

defined( 'ABSPATH' ) || exit;

/**
 * The visitor's history never reaches the server as anything but a list of
 * product IDs asked of the route, and the server does not keep it. Every page
 * is the same for every visitor: the server draws the other source, or a hidden
 * block, and the script in the browser swaps in the visitor's cards.
 */
final class RecentlyViewed {

	/**
	 * The route, in the namespace of the plugin's other routes.
	 */
	const ROUTE = '/recently-viewed';

	/**
	 * The most products a request may name.
	 */
	const MAX_IDS = 24;

	/**
	 * Name of the source in the block's attributes.
	 */
	const SOURCE = 'recent';

	/**
	 * Transient that remembers whether a published block uses the source.
	 */
	const IN_USE_TRANSIENT = 'wpdefcs_rv_in_use';

	/**
	 * How long that answer is kept, in seconds.
	 */
	const IN_USE_TTL = 12 * HOUR_IN_SECONDS;

	/**
	 * Register hooks.
	 *
	 * @param string $plugin_file Absolute path to the main plugin file.
	 */
	public static function register_hooks( string $plugin_file ): void {
		add_action( 'wp_footer', array( self::class, 'print_script' ) );
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
		add_action( 'save_post', array( self::class, 'forget_use' ), 10, 2 );
		add_action( 'post_updated', array( self::class, 'forget_use_on_update' ), 10, 3 );
		add_action( 'deleted_post', array( self::class, 'forget_use' ), 10, 2 );
		add_action( 'transition_post_status', array( self::class, 'forget_use_on_transition' ), 10, 3 );

		// The WP Consent API asks each plugin to say that it follows it.
		add_filter( 'wp_consent_api_registered_' . plugin_basename( $plugin_file ), '__return_true' );
	}

	/**
	 * The signature of the data a block hands to the browser.
	 *
	 * @param string $data The JSON string.
	 * @return string
	 */
	public static function sign( string $data ): string {
		return hash_hmac( 'sha256', $data, wp_salt( 'nonce' ) );
	}

	/**
	 * The attributes a block carries so the browser can ask for the cards: its
	 * settings and the product of the page, signed so that only what this site
	 * emitted can be drawn.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Attributes with a leading space.
	 */
	public static function get_attributes( array $attributes ): string {
		$json = (string) wp_json_encode(
			array(
				'a' => self::get_changed( $attributes ),
				'r' => function_exists( 'is_product' ) && is_product() ? (int) get_queried_object_id() : 0,
				// The consent category, so that the browser reads the history only
				// where the visitor allows it. Same for every visitor.
				'c' => self::get_consent_category(),
			)
		);

		return sprintf(
			' data-wpdefcs-recent="%1$s" data-wpdefcs-sig="%2$s" data-wpdefcs-recent-url="%3$s"%4$s',
			esc_attr( $json ),
			esc_attr( self::sign( $json ) ),
			esc_url( rest_url( SourceCounts::ROUTE_NAMESPACE . self::ROUTE ) ),
			// With a consent plugin on the site, the script that reads the history
			// waits for it to answer, however late its own script comes.
			function_exists( 'wp_has_consent' ) ? ' data-wpdefcs-consent="1"' : ''
		);
	}

	/**
	 * The attributes that differ from the block's defaults, so the data stays
	 * small, without what the render adds for itself.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	private static function get_changed( array $attributes ): array {
		$type     = \WP_Block_Type_Registry::get_instance()->get_registered( ProductScrolling::NAME );
		$defaults = $type ? $type->attributes : array();
		$changed  = array();

		unset( $attributes['randomSeed'] );

		foreach ( $attributes as $name => $value ) {
			if ( ! array_key_exists( 'default', $defaults[ $name ] ?? array() ) || $defaults[ $name ]['default'] !== $value ) {
				$changed[ $name ] = $value;
			}
		}

		return $changed;
	}

	/**
	 * Register the public route.
	 */
	public static function register_route(): void {
		register_rest_route(
			SourceCounts::ROUTE_NAMESPACE,
			self::ROUTE,
			array(
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => array( self::class, 'get_cards' ),
				// Public on purpose: it draws what any visitor may see, from a list of
				// IDs, and keeps and changes nothing.
				'permission_callback' => '__return_true',
				'args'                => array(
					'ids'   => array(
						'type'     => 'array',
						'items'    => array( 'type' => 'integer' ),
						'maxItems' => self::MAX_IDS,
						'required' => true,
					),
					'block' => array(
						'type'      => 'string',
						'maxLength' => 20000,
						'required'  => true,
					),
					'sig'   => array(
						'type'     => 'string',
						'required' => true,
					),
				),
			)
		);
	}

	/**
	 * Draw the cards of the products a visitor opened.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function get_cards( \WP_REST_Request $request ) {
		$block = (string) $request->get_param( 'block' );

		if ( ! hash_equals( self::sign( $block ), (string) $request->get_param( 'sig' ) ) ) {
			return new \WP_Error( 'wpdefcs_invalid_signature', __( 'This block was not made by this site.', 'definitivo-commerce-studio' ), array( 'status' => 403 ) );
		}

		$data = json_decode( $block, true );

		if ( ! is_array( $data ) || ! is_array( $data['a'] ?? null ) ) {
			return new \WP_Error( 'wpdefcs_invalid_block', __( 'The block could not be read.', 'definitivo-commerce-studio' ), array( 'status' => 400 ) );
		}

		$attributes            = $data['a'];
		$attributes['source']  = self::SOURCE;
		$attributes['orderBy'] = 'manual';

		// The product of the page the block is on never shows in its own row.
		$reference = absint( $data['r'] ?? 0 );

		if ( $reference ) {
			$attributes['excludeProductIds'] = array_merge( array( $reference ), ProductQuery::sanitize_ids( $attributes['excludeProductIds'] ?? array() ) );
		}

		$ids      = array_slice( ProductQuery::sanitize_ids( (array) $request->get_param( 'ids' ) ), 0, self::MAX_IDS );
		$rendered = ProductScrolling::render_recent( $attributes, $ids );

		return new \WP_REST_Response(
			array(
				'html'  => $rendered['html'],
				'count' => $rendered['count'],
			)
		);
	}

	/**
	 * The WP Consent API category that must be allowed to keep and read the
	 * history.
	 *
	 * @return string
	 */
	public static function get_consent_category(): string {
		/**
		 * The WP Consent API category that must be allowed to record a visit.
		 * The categories are functional, statistics-anonymous, statistics,
		 * preferences and marketing.
		 *
		 * @since 0.1.0
		 *
		 * @param string $category The category; "preferences" by default.
		 */
		return (string) apply_filters( 'wpdefcs_recently_viewed_consent_category', 'preferences' );
	}

	/**
	 * Print the script that records the visit, on a product page, when a block
	 * uses the source.
	 */
	public static function print_script(): void {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}

		$product_id = (int) get_queried_object_id();

		/**
		 * Turns the recording of visits on or off. By default it is on when a
		 * published block uses the "Recently viewed" source; a block in a file
		 * of the theme, which the check does not see, needs this filter.
		 *
		 * @since 0.1.0
		 *
		 * @param bool $tracking   Whether to record.
		 * @param int  $product_id The product of the page.
		 */
		if ( ! apply_filters( 'wpdefcs_recently_viewed_tracking', self::is_in_use(), $product_id ) ) {
			return;
		}

		$category = self::get_consent_category();
		$code     = file_get_contents( __DIR__ . '/assets/recently-viewed.js' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- The plugin's own file.

		if ( false === $code ) {
			return;
		}

		wp_print_inline_script_tag(
			$code,
			array(
				'id'            => 'wpdefcs-recently-viewed',
				'data-product'  => (string) $product_id,
				'data-category' => $category,
				'data-consent'  => function_exists( 'wp_has_consent' ) ? '1' : '0',
			)
		);
	}

	/**
	 * Whether a published block uses the source.
	 *
	 * The answer is kept for twelve hours and forgotten when content is saved,
	 * trashed, deleted or published. Widgets of blocks and templates that only
	 * exist as a file of the theme are not seen: the filter covers them.
	 *
	 * @return bool
	 */
	public static function is_in_use(): bool {
		$cached = get_transient( self::IN_USE_TRANSIENT );

		if ( false !== $cached ) {
			return '1' === $cached;
		}

		global $wpdb;

		$types        = self::get_content_types();
		$placeholders = implode( ',', array_fill( 0, count( $types ), '%s' ) );
		$arguments    = array_merge(
			$types,
			array(
				'%' . $wpdb->esc_like( 'wp:' . ProductScrolling::NAME ) . '%',
				// The value of the attribute, whatever the spaces around the colon: the
				// editor writes none, but content written by hand or by a tool may.
				'%' . $wpdb->esc_like( '"' . self::SOURCE . '"' ) . '%',
			)
		);

		// A search of the content for a block, once in twelve hours. The query is
		// prepared; the number of placeholders follows the list of types.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- Cached in a transient below; the placeholders are generated.
		$found = $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type IN ( {$placeholders} ) AND post_content LIKE %s AND post_content LIKE %s LIMIT 1", $arguments ) );

		set_transient( self::IN_USE_TRANSIENT, null === $found ? '0' : '1', self::IN_USE_TTL );

		return null !== $found;
	}

	/**
	 * The kinds of content where a block may be: the public types except
	 * products and files, and the templates and reusable blocks.
	 *
	 * @return string[]
	 */
	private static function get_content_types(): array {
		$types = array_diff( array_values( get_post_types( array( 'public' => true ) ) ), array( 'product', 'attachment' ) );

		return array_values( array_unique( array_merge( $types, array( 'wp_template', 'wp_template_part', 'wp_block' ) ) ) );
	}

	/**
	 * Whether a piece of content has a block with the source: the same two
	 * marks the search of is_in_use() looks for.
	 *
	 * @param mixed $post Post.
	 * @return bool
	 */
	private static function holds_source( $post ): bool {
		return $post instanceof \WP_Post
			&& in_array( $post->post_type, self::get_content_types(), true )
			&& false !== strpos( $post->post_content, 'wp:' . ProductScrolling::NAME )
			&& false !== strpos( $post->post_content, '"' . self::SOURCE . '"' );
	}

	/**
	 * Forget whether the source is in use, when content that has the block is
	 * saved or deleted. Content that never had it changes nothing: the answer
	 * is kept, and the search of every post is not run again for it.
	 *
	 * @param int      $post_id Post ID.
	 * @param \WP_Post $post    Post.
	 */
	public static function forget_use( $post_id, $post = null ): void {
		$post = $post instanceof \WP_Post ? $post : get_post( $post_id );

		if ( self::holds_source( $post ) ) {
			delete_transient( self::IN_USE_TRANSIENT );
		}
	}

	/**
	 * Forget it as well when the block leaves a piece of content: the content
	 * as it was had the source, and as it is saved may not.
	 *
	 * @param int      $post_id     Post ID.
	 * @param \WP_Post $post_after  The post as saved.
	 * @param \WP_Post $post_before The post as it was.
	 */
	public static function forget_use_on_update( $post_id, $post_after, $post_before ): void {
		if ( self::holds_source( $post_before ) ) {
			delete_transient( self::IN_USE_TRANSIENT );
		}
	}

	/**
	 * Forget it as well when content is published, trashed or unpublished.
	 *
	 * @param string   $new_status New status.
	 * @param string   $old_status Old status.
	 * @param \WP_Post $post       Post.
	 */
	public static function forget_use_on_transition( $new_status, $old_status, $post ): void {
		if ( $new_status !== $old_status ) {
			self::forget_use( 0, $post );
		}
	}
}
