<?php
/**
 * The elements of a Product Hero, drawn from its attributes (decision 0017).
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductHero;
use WPDef\CommerceStudio\ProductMarkup;

defined( 'ABSPATH' ) || exit;

/**
 * The Hero has no blocks inside: each element is an attribute of the Hero, and the
 * server draws them in the order of the layout (includes/assets/hero-layouts.json),
 * calling the renderers that the blocks of the elements used. The HTML is the one
 * the blocks drew: the same classes, the same text, the same order.
 */
final class Assembler {

	/**
	 * The content and the zone of the Hero, as the two areas the layouts place.
	 *
	 * @param array      $attributes Attributes of the Hero.
	 * @param WC_Product $product    Product.
	 * @param string     $layout     The layout.
	 * @return string The two areas drawn (an area with nothing to show gives no element).
	 */
	public static function build( array $attributes, WC_Product $product, string $layout ): string {
		$elements = LayoutRules::get_elements( $layout );
		$content  = '';
		$zone     = '';

		foreach ( $elements['content'] as $name ) {
			$content .= self::draw( $name, $attributes, $product, $layout );
		}

		foreach ( $elements['zone'] as $name ) {
			$zone .= self::draw( $name, $attributes, $product, $layout );
		}

		return Areas::render_content( $content, true ) . Areas::render_media( $zone, true );
	}

	/**
	 * One element.
	 *
	 * @param string     $name       The element.
	 * @param array      $attributes Attributes of the Hero.
	 * @param WC_Product $product    Product.
	 * @param string     $layout     The layout.
	 * @return string Its HTML, or nothing when there is nothing to show.
	 */
	private static function draw( string $name, array $attributes, WC_Product $product, string $layout ): string {
		switch ( $name ) {
			case 'topLabel':
				$label = Elements::get( $attributes, 'topLabel' );

				return $label['show'] ? Children::render_badge(
					array(
						'variant' => 'pill',
						'icon'    => $label['icon'],
						'text'    => $label['text'],
					),
					$product
				) : '';

			case 'heading':
				return self::heading( $attributes, $product );

			case 'subtitle':
				$subtitle = Elements::get( $attributes, 'subtitle' );

				return $subtitle['show'] ? self::paragraph( 'wpdefcs-hero-subtitle', $subtitle['text'] ) : '';

			case 'summary':
				$summary = Elements::get( $attributes, 'summary' );

				if ( ! $summary['show'] ) {
					return '';
				}

				// The text of the product is written for its own page and may be long: it says
				// so by a class, and the layout cuts it. The text of the merchant is whole.
				$own  = '' !== trim( $summary['text'] );
				$text = $own ? $summary['text'] : ProductMarkup::short_description( $product );

				return self::paragraph( ProductHero::ROOT . '__description' . ( $own ? '' : ' ' . ProductHero::ROOT . '__description--product' ), $text );

			case 'rating':
				$rating = Elements::get( $attributes, 'rating' );

				return $rating['show'] ? Children::render_rating( $rating, $product ) : '';

			case 'price':
				$price = Elements::get( $attributes, 'price' );

				return Children::render_price(
					array(
						'showOld'     => $price['showOld'],
						'showBadge'   => $price['showBadge'],
						'showCurrent' => true,
						'badgeText'   => $price['badgeText'],
						'note'        => $price['showNote'] ? $price['note'] : '',
					),
					$product
				);

			case 'countdown':
				$countdown = Elements::get( $attributes, 'countdown' );

				return $countdown['show'] ? Children::render_countdown( $countdown, $product ) : '';

			case 'buttons':
				return self::buttons( $attributes, $product, $layout );

			case 'socialProof':
				$proof = Elements::get( $attributes, 'socialProof' );

				// The photos the layout has room for; the others stay saved.
				$proof['photoIds'] = array_slice( array_filter( array_map( 'absint', (array) $proof['photoIds'] ) ), 0, LayoutRules::get_photo_limit( $layout ) );

				return $proof['show'] ? Children::render_social_proof( $proof, $product ) : '';

			case 'trust':
				$trust = Elements::get( $attributes, 'trust' );

				return $trust['show'] ? Children::render_badge(
					array(
						'variant' => 'trust',
						'icon'    => $trust['icon'],
						'text'    => $trust['text'],
					),
					$product
				) : '';

			case 'benefits':
			case 'guarantees':
				return self::list( $attributes, 'benefits' === $name ? 'benefit' : 'guarantee', $name, $layout );
		}

		return '';
	}

	/**
	 * The title: the text of the Hero, or the name of the product.
	 *
	 * @param array      $attributes Attributes of the Hero.
	 * @param WC_Product $product    Product.
	 * @return string
	 */
	private static function heading( array $attributes, WC_Product $product ): string {
		$heading = Elements::get( $attributes, 'heading' );
		$text    = '' !== trim( $heading['text'] ) ? $heading['text'] : $product->get_name();
		$text    = trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $text ) ) );
		$level   = min( 6, max( 1, (int) $heading['level'] ) );

		if ( '' === $text ) {
			return '';
		}

		return sprintf( '<h%1$d class="wp-block-heading %2$s__title">%3$s</h%1$d>', $level, esc_attr( ProductHero::ROOT ), esc_html( $text ) );
	}

	/**
	 * A text of the Hero (a paragraph, with no formatting).
	 *
	 * @param string $class_name Its class.
	 * @param string $text       The text.
	 * @return string Nothing when the text is empty.
	 */
	private static function paragraph( string $class_name, string $text ): string {
		$text = trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $text ) ) );

		return '' === $text ? '' : sprintf( '<p class="%1$s wp-block-paragraph">%2$s</p>', esc_attr( $class_name ), esc_html( $text ) );
	}

	/**
	 * The row of buttons: the main one, then the others that are on.
	 *
	 * @param array      $attributes Attributes of the Hero.
	 * @param WC_Product $product    Product.
	 * @param string     $layout     The layout.
	 * @return string
	 */
	private static function buttons( array $attributes, WC_Product $product, string $layout ): string {
		Children::reset_count( 'buttons' );

		$html = '';

		foreach ( Elements::get_buttons( $attributes, LayoutRules::get_button_limit( $layout ) ) as $index => $button ) {
			if ( ! $button['show'] ) {
				continue;
			}

			// The look is the layout's: the main button is filled, the others have an outline.
			$button['variant'] = 0 === $index ? 'fill' : 'outline';
			$html             .= Children::render_button( $button, $product );
		}

		return Children::render_buttons( $html );
	}

	/**
	 * A list of cards.
	 *
	 * @param array  $attributes Attributes of the Hero.
	 * @param string $variant    benefit or guarantee.
	 * @param string $name       benefits or guarantees.
	 * @param string $layout     The layout.
	 * @return string
	 */
	private static function list( array $attributes, string $variant, string $name, string $layout ): string {
		// Where the list goes is the layout's to say, and how many items fit there.
		$placement = LayoutRules::get_placement( $layout, $name, (string) Elements::get( $attributes, $name )['placement'] );
		$list      = Elements::get_list( $attributes, $name, LayoutRules::get_item_limit( $layout, $name, $placement ) );

		if ( ! $list['show'] ) {
			return '';
		}

		Children::reset_count( 'features' );

		$items = '';

		foreach ( $list['items'] as $item ) {
			$items .= Children::render_feature(
				array(
					'icon' => $item['icon'],
					'text' => $item['title'],
					'line' => $item['line'],
				)
			);
		}

		// The look of the cards is the layout's: no style of the list is passed on.
		return Children::render_features(
			array(
				'variant'   => $variant,
				'placement' => $placement,
			),
			$items
		);
	}
}
