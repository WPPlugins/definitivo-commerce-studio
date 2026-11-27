<?php
/**
 * What the editor reads, once, about the product of a Product Hero.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;
use WPDef\CommerceStudio\Blocks\ProductHero;
use WPDef\CommerceStudio\ProductContext;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\SourceCounts;

defined( 'ABSPATH' ) || exit;

/**
 * The sidebar of the Hero (the Product panel, the notices, the fields that show
 * what the product gives when nothing is typed) reads the product once, kept by
 * product. The route answers with what the server would draw, so the editor and
 * the site cannot drift apart: the same short description cut at the same 55
 * words, the image with its srcset, the price as the store formats it, and the
 * notices about the product.
 *
 * A product that is not public (a draft, a private one, one with a password) gives
 * only its situation, unless the user can edit it.
 */
final class ProductRoute {

	const ROUTE = '/hero-product';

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
			SourceCounts::ROUTE_NAMESPACE,
			self::ROUTE,
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'get_product_info' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_posts' );
				},
				'args'                => array(
					'id'          => array(
						'type'              => 'integer',
						'default'           => 0,
						'sanitize_callback' => 'absint',
					),
					'source'      => array(
						'type'    => 'string',
						'enum'    => ProductHero::SOURCES,
						'default' => 'manual',
					),
					'criterion'   => array(
						'type'    => 'string',
						'enum'    => ProductHero::CRITERIA,
						'default' => 'featured',
					),
					'layoutName'  => array(
						'type'    => 'string',
						'enum'    => ProductHero::LAYOUTS,
						'default' => 'split',
					),
					'imageSource' => array(
						'type'    => 'string',
						'enum'    => array( 'product', 'campaign' ),
						'default' => 'product',
					),
					'imageId'     => array(
						'type'              => 'integer',
						'default'           => 0,
						'sanitize_callback' => 'absint',
					),
				),
			)
		);
	}

	/**
	 * The answer.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public static function get_product_info( WP_REST_Request $request ): WP_REST_Response {
		$source     = ProductHero::get_source( array( 'productSource' => $request['source'] ) );
		$criterion  = ProductHero::get_criterion( array( 'autoCriterion' => $request['criterion'] ) );
		$product_id = (int) $request['id'];
		$notice     = null;

		if ( 'page' === $source ) {
			// The editor has no page: an example product stands in, and the site
			// shows the product of the page.
			$product_id = self::get_example_product_id();
			$notice     = array(
				'level'   => 'info',
				'message' => __( 'This is an example product. On the site, the Hero shows the product of the page it is on, and nothing on a page that is not a product.', 'definitivo-commerce-studio' ),
			);
		} elseif ( 'auto' === $source ) {
			$product_id = ProductHero::find_auto_product_id( $criterion );

			if ( ! $product_id ) {
				return new WP_REST_Response(
					array(
						'shown'     => false,
						'source'    => $source,
						'productId' => 0,
						'notices'   => array(
							array(
								'level'   => 'warning',
								'message' => __( 'No product fits this choice right now, so the block does not show on the site.', 'definitivo-commerce-studio' ),
							),
						),
					)
				);
			}
		}

		$attributes = array(
			'productId'   => $product_id,
			'layoutName'  => $request['layoutName'],
			'imageSource' => $request['imageSource'],
			'imageId'     => $request['imageId'],
		);
		$info       = self::describe( $attributes, current_user_can( 'edit_post', $product_id ) );

		$info['source']    = $source;
		$info['productId'] = $product_id;
		$info['isExample'] = 'page' === $source;

		if ( null !== $notice && ! empty( $info['shown'] ) ) {
			$info['notices'][] = $notice;
		}

		return new WP_REST_Response( $info );
	}

	/**
	 * A product the editor shows while the Hero takes the product of the page: the
	 * newest published one that the Hero can show and sell. Kept for ten minutes,
	 * and looked at again on each read: a product that was unpublished, put under
	 * a password, sold out or left without a price in the meantime is not kept.
	 *
	 * @return int Product ID, or 0 when the store has none.
	 */
	public static function get_example_product_id(): int {
		$key    = 'wpdefcs_hero_example';
		$cached = get_transient( $key );

		if ( false !== $cached && ( 0 === (int) $cached || self::can_stand_in( (int) $cached ) ) ) {
			return (int) $cached;
		}

		$found = 0;

		if ( function_exists( 'wc_get_products' ) ) {
			foreach ( (array) wc_get_products(
				array(
					'status'  => 'publish',
					'limit'   => ProductHero::AUTO_CANDIDATES,
					'orderby' => 'date',
					'order'   => 'DESC',
				)
			) as $product ) {
				if ( self::can_stand_in( $product->get_id() ) ) {
					$found = $product->get_id();
					break;
				}
			}
		}

		set_transient( $key, $found, ProductContext::EDITOR_CACHE_TTL );

		return $found;
	}

	/**
	 * Whether a product can be the example: published, in stock, with no password
	 * and with a price.
	 *
	 * @param int $product_id Product ID.
	 * @return bool
	 */
	private static function can_stand_in( int $product_id ): bool {
		$product = $product_id > 0 && function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : null;

		return $product instanceof \WC_Product
			&& 'publish' === $product->get_status()
			&& $product->is_in_stock()
			&& '' === $product->get_post_password()
			&& ProductHero::has_price( $product );
	}

	/**
	 * What the editor knows of the product of a Hero.
	 *
	 * @param array $attributes   The Hero's: productId, layoutName, imageSource and imageId.
	 * @param bool  $can_edit_it  Whether the user can edit the product.
	 * @return array
	 */
	public static function describe( array $attributes, bool $can_edit_it ): array {
		$state   = ProductHero::get_product( $attributes );
		$product = $state['product'];
		$notices = array_map(
			static function ( array $notice ) {
				return array(
					'level'   => $notice[0],
					'message' => $notice[1],
				);
			},
			$state['notices']
		);

		if ( null === $product || ( ! $state['shown'] && ! $can_edit_it ) ) {
			return array(
				'shown'   => false,
				'notices' => $notices,
			);
		}

		$media = ProductHero::get_media_preview( $product, $attributes );

		if ( ! $media['has_photo'] ) {
			$notices[] = array(
				'level'   => 'warning',
				'message' => __( 'This product has no photo, so the store placeholder is shown. Choose an image in the Media panel.', 'definitivo-commerce-studio' ),
			);
		}

		$percent = ProductHero::get_discount_percent( $product );
		$has     = ProductHero::has_price( $product );
		$sale    = ProductHero::get_sale_end( $product );

		return array(
			'shown'            => $state['shown'],
			'notices'          => $notices,
			'name'             => $product->get_name(),
			'shortDescription' => ProductMarkup::short_description( $product ),
			'hasPrice'         => $has,
			'price'            => array(
				'current' => $has ? ( null !== $percent ? wc_price( wc_get_price_to_display( $product ) ) : ProductMarkup::price( $product ) ) : '',
				'old'     => $has && null !== $percent ? wc_price( wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) ) ) : '',
				'percent' => $has ? $percent : null,
			),
			'rating'           => array(
				'average' => (float) $product->get_average_rating(),
				'score'   => number_format_i18n( (float) $product->get_average_rating(), 1 ),
				'count'   => (int) $product->get_rating_count(),
				'counted' => number_format_i18n( (int) $product->get_rating_count() ),
			),
			'saleEnd'          => $sale['end'],
			'saleEndReason'    => $sale['reason'],
			'buyText'          => $product->add_to_cart_text(),
			'type'             => $product->get_type(),
			'editUrl'          => (string) get_edit_post_link( $product->get_id(), 'raw' ),
			'media'            => array(
				'photo'      => $media['photo'],
				'background' => $media['background'],
				'hasPhoto'   => (bool) $media['has_photo'],
				'cutout'     => ProductHero::is_cutout( $product, $attributes, ProductHero::get_design( $attributes ) ),
			),
		);
	}
}
