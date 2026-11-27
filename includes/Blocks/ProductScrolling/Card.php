<?php
/**
 * One product card of the Product Scrolling block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductScrolling;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductScrolling;
use WPDef\CommerceStudio\Design\ProductList;
use WPDef\CommerceStudio\Design\ThemeButton;
use WPDef\CommerceStudio\ProductMarkup;

defined( 'ABSPATH' ) || exit;

/**
 * Builds the card markup, from the plugin's shared product markup.
 *
 * The card is the block's own: the Product Grid keeps its card, so a change
 * to one never changes the other.
 */
final class Card {

	/**
	 * Render one card as a slide of the carousel.
	 *
	 * The image link is hidden from assistive technology because the title
	 * link already announces the same destination. The slide's position uses
	 * the product's place in the list, so it stays right when the row loops.
	 *
	 * @param WC_Product $product   Product.
	 * @param int        $position  Place in the list, from 1.
	 * @param int        $total     Products in the list.
	 * @param array      $design    Normalized design attributes.
	 * @param string     $title_tag Title element.
	 * @param string     $loading   Image loading, "eager" or "lazy".
	 * @param bool       $featured  Whether this is the large card of the featured
	 *                              layout, which is outside the row and is not a
	 *                              slide: no position, and none of the row's classes.
	 * @return string
	 */
	public static function render( WC_Product $product, int $position, int $total, array $design, string $title_tag, string $loading, bool $featured = false ): string {
		$root            = ProductScrolling::ROOT;
		$url             = $product->get_permalink();
		$is_out_of_stock = ! $product->is_in_stock();

		// What the button says after a purchase is drawn over the image, which
		// is why its region sits here and not beside the button.
		$status = $design['showButton'] && ( self::buys_without_reload( $product ) || self::opens_quick_buy( $product, $design ) )
			? sprintf( '<div class="%1$s__cart-status" role="status" data-wpdefcs-cart-status></div>', $root )
			: '';

		$image_sizes = self::get_image_sizes( $design );
		$second      = $design['secondImage'] ? ProductMarkup::second_image( $product, $root . '__image ' . $root . '__image--second', $image_sizes ) : '';
		$media       = sprintf(
			'<div class="%1$s__media"><a class="%1$s__image-link" href="%2$s" tabindex="-1" aria-hidden="true">%3$s</a>%4$s%5$s</div>',
			$root,
			esc_url( $url ),
			ProductMarkup::image( $product, $root . '__image', $image_sizes, $loading ) . $second,
			self::render_badges( $product, $design, $is_out_of_stock ),
			$status
		);

		$content = sprintf(
			'<%1$s class="%2$s__title"><a href="%3$s">%4$s</a></%1$s>',
			tag_escape( $title_tag ),
			$root,
			esc_url( $url ),
			esc_html( $product->get_name() )
		);

		$description = $design['showDescription'] ? ProductMarkup::short_description( $product ) : '';

		if ( '' !== $description ) {
			$content .= sprintf( '<p class="%1$s__description">%2$s</p>', $root, esc_html( $description ) );
		}

		if ( $design['showRating'] && $product->get_rating_count() > 0 ) {
			$content .= ProductMarkup::rating( (float) $product->get_average_rating(), $root );
		}

		$price = $design['showPrice'] ? ProductMarkup::price( $product ) : '';

		if ( '' !== $price ) {
			$content .= sprintf( '<div class="%1$s__price">%2$s%3$s</div>', $root, $price, $design['showSaving'] ? ProductList::render_saving( $product, $root ) : '' );
		}

		if ( $design['showButton'] ) {
			$content .= self::render_button( $product, $design );
		}

		if ( $featured ) {
			return sprintf(
				'<div class="%1$s__featured-item"><article class="%1$s__card">%2$s<div class="%1$s__content">%3$s</div></article></div>',
				$root,
				$media,
				$content
			);
		}

		return sprintf(
			'<div class="%1$s" role="group" aria-roledescription="%2$s" aria-label="%3$s" data-index="%4$d"><article class="%5$s__card">%6$s<div class="%5$s__content">%7$s</div></article></div>',
			esc_attr( $root . '__item' . ( $is_out_of_stock ? ' ' . $root . '__item--out-of-stock' : '' ) ),
			esc_attr__( 'slide', 'definitivo-commerce-studio' ),
			esc_attr(
				sprintf(
					/* translators: 1: position of the product in the list, 2: number of products. */
					__( '%1$d of %2$d', 'definitivo-commerce-studio' ),
					$position,
					$total
				)
			),
			$position - 1,
			$root,
			$media,
			$content
		);
	}

	/**
	 * The "Add to cart" button of a card.
	 *
	 * Simple products that can be bought and are in stock are marked with
	 * their ID, so the visitor's script can add them without reloading; the
	 * link is there for everyone else, and for visitors without the script.
	 * The markup is the same for every visitor: nothing here depends on the
	 * cart or the session.
	 *
	 * @param WC_Product $product Product.
	 * @param array      $design  Normalized design attributes.
	 * @return string
	 */
	private static function render_button( WC_Product $product, array $design ): string {
		$root   = ProductScrolling::ROOT;
		$button = ProductMarkup::button( $product, $root . '__button' );

		if ( self::buys_without_reload( $product ) ) {
			$button = preg_replace( '/^<a /', sprintf( '<a data-product-id="%d" ', $product->get_id() ), $button, 1 );
		}

		// A variable product opens the quick buy dialog, if the block has it. The
		// link to the product stays in the button for everyone else.
		if ( self::opens_quick_buy( $product, $design ) ) {
			$button = preg_replace( '/^<a /', sprintf( '<a data-quick-buy="%d" ', $product->get_id() ), $button, 1 );
		}

		return ThemeButton::wrap(
			$button,
			trim( $root . '__action ' . ThemeButton::get_variant_class( $design['buttonStyle'], $root . '__action--link' ) )
		);
	}

	/**
	 * Whether the button of a product opens the quick buy dialog: the block has
	 * it, and the product is variable and can be bought.
	 *
	 * @param WC_Product $product Product.
	 * @param array      $design  Normalized design attributes.
	 * @return bool
	 */
	private static function opens_quick_buy( WC_Product $product, array $design ): bool {
		return $design['quickBuy'] && $product->is_type( 'variable' ) && $product->is_purchasable() && $product->is_in_stock();
	}

	/**
	 * Whether the visitor's script can add a product without reloading: simple
	 * products that can be bought and are in stock.
	 *
	 * A product whose page asks for something before the purchase (a field of an
	 * add-ons plugin, say) says so by not supporting "ajax_add_to_cart", which is
	 * WooCommerce's own sign for it: that one keeps its link to the product.
	 *
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	private static function buys_without_reload( WC_Product $product ): bool {
		return $product->is_type( 'simple' ) && $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
	}

	/**
	 * Badges over the product image: "Sale" and "Out of stock", each in the
	 * corner chosen for it, stacked when they share one.
	 *
	 * The out-of-stock badge shows WooCommerce's availability text, so it
	 * follows the store's language, unless the block sets its own.
	 *
	 * @param WC_Product $product         Product.
	 * @param array      $design          Normalized design attributes.
	 * @param bool       $is_out_of_stock Whether the product is out of stock.
	 * @return string
	 */
	private static function render_badges( WC_Product $product, array $design, bool $is_out_of_stock ): string {
		$root    = ProductScrolling::ROOT;
		$corners = array(
			'start' => '',
			'end'   => '',
		);

		if ( $design['showSaleBadge'] && $product->is_on_sale() ) {
			$corners[ $design['badgePosition'] ] .= sprintf(
				'<span class="%1$s__badge">%2$s</span>',
				$root,
				esc_html__( 'Sale', 'definitivo-commerce-studio' )
			);
		}

		if ( $design['showStockBadge'] && $is_out_of_stock ) {
			$corners[ $design['stockBadgePosition'] ] .= sprintf(
				'<span class="%1$s__badge %1$s__badge--stock">%2$s</span>',
				$root,
				esc_html( '' !== $design['stockBadgeText'] ? $design['stockBadgeText'] : ProductMarkup::stock_label( $product ) )
			);
		}

		$html = '';

		foreach ( $corners as $corner => $badges ) {
			if ( '' !== $badges ) {
				$html .= sprintf(
					'<div class="%1$s__badges %1$s__badges--%2$s">%3$s</div>',
					$root,
					esc_attr( $corner ),
					$badges
				);
			}
		}

		return $html;
	}

	/**
	 * The width the image renders at, per screen size, for the browser to
	 * pick a file from the srcset. Cards in view set it; the block's own
	 * width can only make it smaller.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_image_sizes( array $design ): string {
		$width = static function ( $device ) use ( $design ) {
			$cards = $design[ 'visible' . $device ] + ( $design[ 'peek' . $device ] ? 0.5 : 0 );

			return max( 1, (int) round( 100 / $cards ) );
		};

		return sprintf(
			'(max-width: 599px) %1$dvw, (max-width: 781px) %2$dvw, %3$dvw',
			$width( 'Mobile' ),
			$width( 'Tablet' ),
			$width( 'Desktop' )
		);
	}
}
