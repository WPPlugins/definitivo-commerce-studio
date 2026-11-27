<?php
/**
 * Product details as markup, shared by the plugin's blocks.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

use WC_Product;

defined( 'ABSPATH' ) || exit;

/**
 * Renders a product's image, price, short description, rating and call to
 * action the way WooCommerce formats them.
 *
 * Class names take the block's root class ("wpdefcs-product-grid"), so each
 * block styles its own elements.
 */
final class ProductMarkup {

	/**
	 * Words kept from a short description; cards show fewer lines.
	 */
	const DESCRIPTION_WORDS = 55;

	/**
	 * The product image, or the store's placeholder.
	 *
	 * @param WC_Product $product    Product.
	 * @param string     $class_name Image class.
	 * @param string     $sizes      Rendered width per device, for srcset.
	 * @param string     $loading    Optional loading attribute, "eager" or
	 *                               "lazy". Empty leaves it to WordPress.
	 * @param string     $size       Registered image size to draw.
	 * @param array      $extra      More attributes for the image, which win
	 *                               over the ones above; "loading" set to
	 *                               false leaves the attribute out, as
	 *                               WordPress does for the image of the top
	 *                               of the page.
	 * @return string
	 */
	public static function image( WC_Product $product, string $class_name, string $sizes, string $loading = '', string $size = 'woocommerce_single', array $extra = array() ): string {
		$attributes = array(
			'class' => $class_name,
			'sizes' => $sizes,
		);

		if ( in_array( $loading, array( 'eager', 'lazy' ), true ) ) {
			$attributes['loading'] = $loading;
		}

		$attributes = array_merge( $attributes, $extra );
		$html       = $product->get_image( $size, $attributes );

		// The store's placeholder prints an attribute set to false as empty.
		if ( isset( $attributes['loading'] ) && ! $attributes['loading'] ) {
			$html = preg_replace( '/\sloading=(""|\'\')/', '', $html );
		}

		return wp_kses( $html, self::get_allowed_html() );
	}

	/**
	 * The second image of a product: the first of its gallery, drawn for a
	 * card to show when the pointer or the keyboard reaches it.
	 *
	 * It is inside a template, which the browser does not load: the page asks
	 * for no second image until the visitor's script puts it in the card. It
	 * is decorative, so it has no text alternative.
	 *
	 * @param WC_Product $product    Product.
	 * @param string     $class_name Image class.
	 * @param string     $sizes      Rendered width per device, for srcset.
	 * @return string Empty when the product has no gallery image.
	 */
	public static function second_image( WC_Product $product, string $class_name, string $sizes ): string {
		$image_id = self::get_second_image_id( $product );

		if ( ! $image_id ) {
			return '';
		}

		$image = wp_get_attachment_image(
			$image_id,
			'woocommerce_single',
			false,
			array(
				'class'       => $class_name,
				'sizes'       => $sizes,
				'alt'         => '',
				'aria-hidden' => 'true',
				'loading'     => 'eager',
			)
		);

		return '' !== $image ? '<template data-wpdefcs-second>' . wp_kses( $image, self::get_allowed_html() ) . '</template>' : '';
	}

	/**
	 * The ID of a product's second image: the first of its gallery.
	 *
	 * @param WC_Product $product Product.
	 * @return int 0 when the product has none.
	 */
	public static function get_second_image_id( WC_Product $product ): int {
		return (int) ( $product->get_gallery_image_ids()[0] ?? 0 );
	}

	/**
	 * Load the images of many products at once.
	 *
	 * Each product's image reads its attachment and the attachment's meta (the
	 * file and the sizes), two queries a card when they load one by one. A block
	 * that lists many products calls this before drawing them, and the images
	 * then come from the cache: three queries in all. Nothing changes in the
	 * markup; a block that does not call it works as before.
	 *
	 * @param WC_Product[] $products    Products about to be drawn.
	 * @param bool         $with_second Whether their second images are drawn too.
	 */
	public static function prime_images( array $products, bool $with_second = false ): void {
		$image_ids = array();

		foreach ( $products as $product ) {
			if ( ! $product instanceof WC_Product ) {
				continue;
			}

			if ( $product->get_image_id() ) {
				$image_ids[] = (int) $product->get_image_id();
			}

			if ( $with_second && self::get_second_image_id( $product ) ) {
				$image_ids[] = self::get_second_image_id( $product );
			}
		}

		$image_ids = array_values( array_unique( $image_ids ) );

		if ( ! $image_ids ) {
			return;
		}

		// Core's own priming: it loads the posts that are not cached yet in one
		// query and their meta in another, by ID, and nothing else touches the
		// list. A query run with the filters on (get_posts() as it comes) would let
		// a third party's plugin change which attachments load, and turning them
		// off in the query is what the Plugin Check forbids. An ID that is not an
		// attachment is simply primed too, which does no harm.
		_prime_post_caches( $image_ids, false, true );
	}

	/**
	 * The price as WooCommerce formats it: currency, sale prices, ranges.
	 *
	 * @param WC_Product $product Product.
	 * @return string Empty when the product has no price.
	 */
	public static function price( WC_Product $product ): string {
		$price_html = $product->get_price_html();

		return $price_html ? wp_kses( $price_html, self::get_allowed_html() ) : '';
	}

	/**
	 * The product's short description as plain text.
	 *
	 * Cards show a few lines of it, so markup, shortcodes and very long texts
	 * are left out.
	 *
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function short_description( WC_Product $product ): string {
		// What a product with a password says is for who has the password, as
		// WordPress does with the excerpt of a protected post.
		if ( post_password_required( $product->get_id() ) ) {
			return '';
		}

		return wp_trim_words(
			strip_shortcodes( $product->get_short_description() ),
			self::DESCRIPTION_WORDS,
			'…'
		);
	}

	/**
	 * What WooCommerce says about a product that cannot be bought now, such
	 * as "Out of stock", in the store's language and with any change the
	 * store made to that text.
	 *
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function stock_label( WC_Product $product ): string {
		$availability = $product->get_availability();
		$label        = trim( wp_strip_all_tags( (string) ( $availability['availability'] ?? '' ) ) );

		return '' !== $label ? $label : __( 'Out of stock', 'definitivo-commerce-studio' );
	}

	/**
	 * The average rating as stars with an accessible label.
	 *
	 * @param float  $average_rating Average rating from 0 to 5.
	 * @param string $root_class     The block's root class.
	 * @return string
	 */
	public static function rating( float $average_rating, string $root_class ): string {
		$percentage = min( 100, max( 0, $average_rating / 5 * 100 ) );

		return sprintf(
			'<div class="%1$s__rating" role="img" aria-label="%2$s"><span class="%1$s__stars" style="--wpdefcs-rating:%3$s%%" aria-hidden="true"></span></div>',
			esc_attr( $root_class ),
			esc_attr(
				sprintf(
					/* translators: %s: average product rating from 0 to 5. */
					__( 'Rated %s out of 5', 'definitivo-commerce-studio' ),
					number_format_i18n( $average_rating, 1 )
				)
			),
			esc_attr( round( $percentage, 2 ) )
		);
	}

	/**
	 * The product's call to action, as a Button block link.
	 *
	 * WooCommerce decides the URL and label for each product type: simple
	 * products add to cart, while variable, grouped, external or unavailable
	 * products link to their page or external URL.
	 *
	 * @param WC_Product $product    Product.
	 * @param string     $class_name The block's class for the link.
	 * @return string Link markup; wrap it with ThemeButton::wrap().
	 */
	public static function button( WC_Product $product, string $class_name ): string {
		$adds_to_cart = $product->supports( 'ajax_add_to_cart' )
			&& $product->is_purchasable()
			&& $product->is_in_stock();

		return sprintf(
			'<a class="wp-block-button__link wp-element-button %1$s" href="%2$s" aria-label="%3$s"%4$s>%5$s</a>',
			esc_attr( $class_name ),
			esc_url( $product->add_to_cart_url() ),
			esc_attr( wp_strip_all_tags( $product->add_to_cart_description() ) ),
			$adds_to_cart ? ' rel="nofollow"' : '',
			esc_html( $product->add_to_cart_text() )
		);
	}

	/**
	 * Post HTML plus the markup WooCommerce uses for images and prices.
	 *
	 * Post kses drops srcset/sizes, which would make every card download a
	 * single fixed image size, and bdi, which isolates currency symbols.
	 *
	 * @return array
	 */
	public static function get_allowed_html(): array {
		static $allowed_html = null;

		if ( null === $allowed_html ) {
			$allowed_html        = wp_kses_allowed_html( 'post' );
			$allowed_html['bdi'] = array();
			$allowed_html['img'] = array_merge(
				$allowed_html['img'],
				array(
					'srcset'        => true,
					'sizes'         => true,
					'decoding'      => true,
					'fetchpriority' => true,
				)
			);
		}

		return $allowed_html;
	}
}
