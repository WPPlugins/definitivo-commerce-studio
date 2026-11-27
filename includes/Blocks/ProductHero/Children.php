<?php
/**
 * The elements of a Product Hero that draw the store's data: the price, the rating
 * and the buttons.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductHero;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductMarkup;

defined( 'ABSPATH' ) || exit;

/**
 * The elements of the Hero that are alive (decision 0016): the price with its
 * old value and its percentage, the rating, and the row of buttons, the first of
 * which can add the product to the cart without reloading. They read the product
 * the Hero gives them through the context, and an element with nothing to show
 * gives nothing, not even a space. Every text that is not the store's is the
 * merchant's; the plugin writes none of them.
 */
final class Children {

	/**
	 * The most buttons a Hero shows.
	 */
	const MAX_BUTTONS = 3;

	/**
	 * The most cards a list shows, and the most photos the social proof shows.
	 */
	const MAX_FEATURES = 4;
	const MAX_PHOTOS   = 5;

	/**
	 * Cards drawn in the list being drawn.
	 *
	 * @var int
	 */
	private static $features = 0;

	/**
	 * Buttons drawn in the row being drawn.
	 *
	 * @var int
	 */
	private static $buttons = 0;

	/**
	 * A row of buttons and a list of cards start counting (the Hero that draws its
	 * elements from its attributes does it by hand).
	 *
	 * @param string $what buttons or features.
	 */
	public static function reset_count( string $what ): void {
		if ( 'buttons' === $what ) {
			self::$buttons = 0;
		} else {
			self::$features = 0;
		}
	}

	/**
	 * The price: the old value, the percentage taken off, the current value and a
	 * line of the merchant's, each of which can be turned off.
	 *
	 * @param array           $attributes Attributes of the element.
	 * @param WC_Product|null $product    The product of the Hero, or null when it has none.
	 * @return string
	 */
	public static function render_price( array $attributes, ?WC_Product $product ): string {

		if ( null === $product || ! ProductHero::has_price( $product ) ) {
			return '';
		}

		$root     = ProductHero::ROOT;
		$percent  = ProductHero::get_discount_percent( $product );
		$single   = null !== $percent;
		$show_old = $single && self::is_on( $attributes, 'showOld' );
		$show_pct = $single && self::is_on( $attributes, 'showBadge' );
		$current  = '';
		$top      = '';
		$reader   = '';

		if ( self::is_on( $attributes, 'showCurrent' ) ) {
			$current = $single ? wc_price( wc_get_price_to_display( $product ) ) : ProductMarkup::price( $product );
		}

		if ( $show_old ) {
			$regular = wc_price( wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) ) );
			$top    .= sprintf( '<del class="%1$s__price-old" aria-hidden="true">%2$s</del>', esc_attr( $root ), $regular );
			$reader  = sprintf(
				/* translators: 1: the price before the sale, 2: the price now, both formatted by the store. */
				__( 'Original price: %1$s. Current price: %2$s.', 'definitivo-commerce-studio' ),
				wp_strip_all_tags( $regular ),
				wp_strip_all_tags( $single ? wc_price( wc_get_price_to_display( $product ) ) : '' )
			);
		}

		if ( $show_pct ) {
			$text = self::clean_text( $attributes['badgeText'] ?? '' );
			$text = '' !== $text ? $text : '-{n}%';
			$top .= sprintf( '<span class="%1$s__price-badge" data-wpdefcs-sale-badge>%2$s</span>', esc_attr( $root ), esc_html( str_replace( '{n}', (string) $percent, $text ) ) );
		}

		// Out of stock: a neutral pill with the store's own words for it, read
		// with the price (it is not hidden from assistive technology).
		if ( ! $product->is_in_stock() ) {
			$top .= sprintf( '<span class="%1$s__stock">%2$s</span>', esc_attr( $root ), esc_html( ProductMarkup::stock_label( $product ) ) );
		}

		$note = self::clean_text( $attributes['note'] ?? '' );
		$html = '';

		if ( '' !== $top ) {
			$html .= sprintf( '<div class="%1$s__price-top">%2$s</div>', esc_attr( $root ), $top );
		}

		if ( '' !== $current ) {
			// With the old price the reader line says both prices: the visible current
			// one is then left out of the tree, or it would be read twice.
			$html .= sprintf( '<div class="%1$s__price-current"%3$s>%2$s</div>', esc_attr( $root ), $current, '' !== $reader ? ' aria-hidden="true"' : '' );
		}

		if ( '' !== $note ) {
			$html .= sprintf( '<p class="%1$s__price-note">%2$s</p>', esc_attr( $root ), esc_html( $note ) );
		}

		if ( '' === $html ) {
			return '';
		}

		if ( '' !== $reader ) {
			$html .= sprintf( '<span class="%1$s__reader">%2$s</span>', esc_attr( $root ), esc_html( $reader ) );
		}

		return sprintf( '<div %1$s>%2$s</div>', self::wrapper( 'hero-price' ), $html );
	}

	/**
	 * The countdown to the end of the sale the store scheduled. It draws nothing
	 * when there is no such sale (no sale, no date, a date that has passed, or a
	 * variable product whose variations end at different moments).
	 *
	 * The page is the same for every visitor: the server prints the end as a
	 * timestamp (UTC) and the sentence of the date in the time zone of the store,
	 * which is all that shows without JavaScript. The time that is left is the
	 * visitor's clock's, in a piece of script that comes after the page has loaded.
	 *
	 * @param array           $attributes Attributes of the element.
	 * @param WC_Product|null $product    The product of the Hero, or null when it has none.
	 * @return string
	 */
	public static function render_countdown( array $attributes, ?WC_Product $product ): string {
		$sale = null === $product ? array( 'end' => 0 ) : ProductHero::get_sale_end( $product );

		if ( ! $sale['end'] ) {
			return '';
		}

		$root  = ProductHero::ROOT;
		$date  = wp_date( _x( 'F j', 'sale end date', 'definitivo-commerce-studio' ), $sale['end'] );
		$time  = wp_date( _x( 'g:i A', 'sale end time', 'definitivo-commerce-studio' ), $sale['end'] );
		$label = self::clean_text( $attributes['label'] ?? '' );
		$words = array(
			'd'        => _x( '{n} d', 'countdown: days, short', 'definitivo-commerce-studio' ),
			'h'        => _x( '{n} h', 'countdown: hours, short', 'definitivo-commerce-studio' ),
			'm'        => _x( '{n} min', 'countdown: minutes, short', 'definitivo-commerce-studio' ),
			'less'     => _x( 'less than 1 min', 'countdown: less than a minute, short', 'definitivo-commerce-studio' ),
			/* translators: 1: the date, such as "November 15"; 2: the time, such as "11:59 PM". {time} is replaced by what is left ("2 days, 5 hours and 10 minutes"): keep it. */
			'sentence' => sprintf( __( 'The sale ends in {time}, on %1$s at %2$s.', 'definitivo-commerce-studio' ), $date, $time ),
		);

		// The script of the Hero counts it; the page that has it asks for the script.
		wp_enqueue_script_module( ProductHero::VIEW_SCRIPT_MODULE );

		return sprintf(
			'<div %1$s data-sale-end="%2$d" data-texts="%3$s">%4$s%5$s<span class="%6$s__countdown-text">%7$s</span><span class="%6$s__countdown-time" aria-hidden="true"></span></div>',
			self::wrapper( 'hero-countdown', $root . '__countdown' ),
			(int) $sale['end'],
			esc_attr( (string) wp_json_encode( $words ) ),
			Icons::render( 'timer', $root . '__countdown-icon' ),
			'' !== $label ? sprintf( '<span class="%1$s__countdown-label">%2$s</span>', esc_attr( $root ), esc_html( $label ) ) : '',
			esc_attr( $root ),
			/* translators: 1: the date, such as "November 15"; 2: the time, such as "11:59 PM". */
			esc_html( sprintf( __( 'Sale until %1$s, at %2$s.', 'definitivo-commerce-studio' ), $date, $time ) )
		);
	}

	/**
	 * The rating: the stars, the score and the number of reviews, each of which
	 * can be turned off, and a link to the reviews when the merchant gives one. A
	 * product with no reviews has no rating.
	 *
	 * @param array           $attributes Attributes of the element.
	 * @param WC_Product|null $product    The product of the Hero, or null when it has none.
	 * @return string
	 */
	public static function render_rating( array $attributes, ?WC_Product $product ): string {

		if ( null === $product || $product->get_rating_count() < 1 ) {
			return '';
		}

		$root    = ProductHero::ROOT;
		$average = (float) $product->get_average_rating();
		$count   = (int) $product->get_rating_count();
		$parts   = '';

		if ( self::is_on( $attributes, 'showStars' ) ) {
			$parts .= sprintf( '<span class="%1$s__stars" style="--wpdefcs-rating:%2$s%%" aria-hidden="true"></span>', esc_attr( $root ), esc_attr( round( min( 100, max( 0, $average / 5 * 100 ) ), 2 ) ) );
		}

		if ( self::is_on( $attributes, 'showScore' ) ) {
			$parts .= sprintf( '<span class="%1$s__rating-score" aria-hidden="true">%2$s</span>', esc_attr( $root ), esc_html( number_format_i18n( $average, 1 ) ) );
		}

		if ( self::is_on( $attributes, 'showCount' ) ) {
			$text   = self::clean_text( $attributes['countText'] ?? '' );
			$text   = '' !== $text ? $text : '({n})';
			$parts .= sprintf( '<span class="%1$s__rating-count" aria-hidden="true">%2$s</span>', esc_attr( $root ), esc_html( str_replace( '{n}', number_format_i18n( $count ), $text ) ) );
		}

		if ( '' === $parts ) {
			return '';
		}

		$reader = sprintf(
			/* translators: 1: the average rating, such as 4.9. 2: the number of reviews. */
			_n( 'Rated %1$s out of 5, %2$s review', 'Rated %1$s out of 5, %2$s reviews', $count, 'definitivo-commerce-studio' ),
			number_format_i18n( $average, 1 ),
			number_format_i18n( $count )
		);
		$parts .= sprintf( '<span class="%1$s__reader">%2$s</span>', esc_attr( $root ), esc_html( $reader ) );
		$url    = esc_url( (string) ( $attributes['url'] ?? '' ) );

		if ( '' !== $url ) {
			$parts = sprintf( '<a class="%1$s__rating-link" href="%2$s">%3$s</a>', esc_attr( $root ), $url, $parts );
		}

		$stars = CssValue::color( $attributes['starsColor'] ?? '' );

		return sprintf(
			'<div %1$s>%2$s</div>',
			self::wrapper( 'hero-rating', $root . '__rating', '' !== $stars ? '--wpdefcs-rating-color:' . $stars : '' ),
			$parts
		);
	}

	/**
	 * The row of buttons, with the live region the purchase speaks in.
	 *
	 * @param string $content The buttons, drawn.
	 * @return string
	 */
	public static function render_buttons( string $content ): string {
		if ( '' === trim( $content ) ) {
			return '';
		}

		$root   = ProductHero::ROOT;
		$status = ProductHero::is_buying() ? sprintf( '<div class="%1$s__status" role="status" data-wpdefcs-cart-status></div>', esc_attr( $root ) ) : '';

		return sprintf( '<div %1$s>%2$s%3$s</div>', self::wrapper( 'hero-buttons', $root . '__buttons' ), $content, $status );
	}

	/**
	 * A button: the add to cart of the store, the page of the product or a link of
	 * the merchant's, with an icon before the text, after it or both. Only the
	 * first button that asks buys without reloading; the others go to the page.
	 *
	 * @param array           $attributes Attributes of the element.
	 * @param WC_Product|null $product    The product of the Hero, or null when it has none.
	 * @return string
	 */
	public static function render_button( array $attributes, ?WC_Product $product ): string {
		if ( self::$buttons >= self::MAX_BUTTONS ) {
			return '';
		}

		if ( null === $product ) {
			return '';
		}

		$action = in_array( $attributes['action'] ?? '', array( 'cart', 'product', 'link' ), true ) ? $attributes['action'] : 'link';
		$text   = self::clean_text( $attributes['text'] ?? '' );
		$label  = self::clean_text( $attributes['label'] ?? '' );
		$extra  = '';
		$about  = '';
		$style  = in_array( $attributes['variant'] ?? '', array( 'fill', 'outline', 'text' ), true ) ? $attributes['variant'] : 'fill';
		$main   = '';

		if ( 'link' === $action ) {
			$url = esc_url_raw( (string) ( $attributes['url'] ?? '' ) );

			if ( '' === $url || ( '' === $text && '' === $label ) ) {
				return '';
			}

			if ( ! empty( $attributes['opensInNewTab'] ) ) {
				$extra = ' target="_blank" rel="noopener"';
			}
		} elseif ( 'product' === $action ) {
			$url   = $product->get_permalink();
			$text  = '' !== $text ? $text : __( 'View product', 'definitivo-commerce-studio' );
			$about = $product->get_name();
		} elseif ( ProductHero::adds_to_cart( $product ) ) {
			$url   = $product->add_to_cart_url();
			$text  = '' !== $text ? $text : $product->add_to_cart_text();
			$about = $product->get_name();
			$extra = ProductHero::claim_purchase() ? sprintf( ' rel="nofollow" data-product-id="%d"', $product->get_id() ) : ' rel="nofollow"';
		} elseif ( ! empty( $attributes['quickBuy'] ) && ProductHero::opens_quick_buy( $product ) && ProductHero::claim_quick_buy() ) {
			// A variable product opens the dialog where the options are chosen. The
			// link to the product stays in the button for everyone else.
			$url   = $product->add_to_cart_url();
			$text  = '' !== $text ? $text : $product->add_to_cart_text();
			$about = $product->get_name();
			$extra = sprintf( ' rel="nofollow" data-quick-buy="%d"', $product->get_id() );
		} elseif ( $product->is_in_stock() && ProductHero::has_price( $product ) && ! $product->is_type( 'simple' ) ) {
			// Variable, grouped or external: the store says where it goes and why.
			$url   = $product->add_to_cart_url();
			$text  = $product->add_to_cart_text();
			$about = $product->get_name();
		} else {
			// Out of stock or without a price: nothing to buy, the page tells more.
			$url   = $product->get_permalink();
			$text  = __( 'View product', 'definitivo-commerce-studio' );
			$about = $product->get_name();

			// Out of stock, the button that would buy is an outline. It is still
			// the main button of the block: the colors the owner chose for the
			// main button are its colors (the class says which one it is).
			if ( ! $product->is_in_stock() ) {
				if ( 'fill' === $style ) {
					$main = ' ' . ProductHero::ROOT . '__action--main';
				}

				$style = 'outline';
			}
		}

		++self::$buttons;

		$name = $label;

		if ( '' === $name && '' !== $about ) {
			$name = sprintf(
				/* translators: 1: text of the button, 2: product name. */
				__( '%1$s: %2$s', 'definitivo-commerce-studio' ),
				$text,
				$about
			);
		}

		$root  = ProductHero::ROOT;
		$inner = Icons::render( $attributes['iconBefore'] ?? '', $root . '__button-icon' )
			. ( '' !== $text ? '<span class="' . esc_attr( $root ) . '__button-text">' . esc_html( $text ) . '</span>' : '' )
			. Icons::render( $attributes['iconAfter'] ?? '', $root . '__button-icon' );

		return sprintf(
			'<div %1$s><a class="wp-block-button__link wp-element-button %2$s__button" href="%3$s"%4$s%5$s>%6$s</a></div>',
			self::wrapper( 'hero-button', 'wp-block-button ' . $root . '__action ' . $root . '__action--' . $style . $main ),
			esc_attr( $root ),
			esc_url( $url ),
			'' !== $name ? ' aria-label="' . esc_attr( $name ) . '"' : '',
			$extra,
			$inner
		);
	}

	/**
	 * The badge: a pill (the selo) or a line of trust, with an icon and the
	 * merchant's text, and a link when the merchant gives one. Without a text it is
	 * not drawn.
	 *
	 * @param array           $attributes Attributes of the element.
	 * @param WC_Product|null $product    The product of the Hero, or null when it has none.
	 * @return string
	 */
	public static function render_badge( array $attributes, ?WC_Product $product ): string {
		$text = self::clean_text( $attributes['text'] ?? '' );

		if ( '' === $text || null === $product ) {
			return '';
		}

		$root    = ProductHero::ROOT;
		$variant = 'trust' === ( $attributes['variant'] ?? '' ) ? 'trust' : 'pill';
		$inner   = Icons::render( $attributes['icon'] ?? '', 'wpdefcs-hero-badge__icon' ) . '<span class="wpdefcs-hero-badge__text">' . esc_html( $text ) . '</span>';

		return sprintf(
			'<div %1$s>%2$s</div>',
			self::wrapper( 'hero-badge', 'wpdefcs-hero-badge wpdefcs-hero-badge--' . $variant ),
			self::link( $attributes, $inner, $root . '__link' )
		);
	}

	/**
	 * A list of cards: benefits beside the product or guarantees at its foot. The
	 * markup is a list, and the fifth card on does not show.
	 *
	 * @param array  $attributes Attributes of the list.
	 * @param string $content    The cards, drawn.
	 * @return string
	 */
	public static function render_features( array $attributes, string $content ): string {
		if ( '' === trim( $content ) ) {
			return '';
		}

		$variant = 'guarantee' === ( $attributes['variant'] ?? '' ) ? 'guarantee' : 'benefit';
		$class   = 'wpdefcs-hero-features wpdefcs-hero-features--' . $variant;

		// A list with a link in a card stays in the order of the editor: a layout that
		// takes a list out of the flow (to float it) leaves this one where it is.
		if ( false !== strpos( $content, 'wpdefcs-hero-feature__link' ) ) {
			$class .= ' wpdefcs-hero-features--has-link';
		}

		// "End row": the list leaves the zone of the cards for the row at the end of
		// the block, which the Hero draws .
		$to_end = 'end-row' === ( $attributes['placement'] ?? '' );
		$class .= $to_end ? ' wpdefcs-hero-features--end-row' : '';

		// The style of the list.
		$style  = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) ( $attributes['style'] ?? '' ) ) );
		$class .= '' !== $style ? ' is-style-' . $style : '';

		$html = sprintf(
			'<ul %1$s>%2$s</ul>',
			self::wrapper( 'hero-features', $class ),
			$content
		);

		// The layouts of a grid by type put their lists in the last row by the stylesheet.
		if ( $to_end && ! LayoutRules::is_grid( ProductHero::get_current_layout() ) ) {
			ProductHero::queue_end_row( $html );

			return '';
		}

		return $html;
	}

	/**
	 * A card: an icon, a title and, for a guarantee, a line under it; the whole
	 * card is a link when the merchant gives one. Without a title it is not drawn.
	 *
	 * @param array $attributes Attributes of the card.
	 * @return string
	 */
	public static function render_feature( array $attributes ): string {
		$title = self::clean_text( $attributes['text'] ?? '' );

		if ( '' === $title || self::$features >= self::MAX_FEATURES ) {
			return '';
		}

		++self::$features;

		$line  = self::clean_text( $attributes['line'] ?? '' );
		$inner = Icons::render( $attributes['icon'] ?? '', 'wpdefcs-hero-feature__icon' )
			. '<span class="wpdefcs-hero-feature__text"><span class="wpdefcs-hero-feature__title">' . esc_html( $title ) . '</span>'
			. ( '' !== $line ? '<span class="wpdefcs-hero-feature__line">' . esc_html( $line ) . '</span>' : '' )
			. '</span>';

		return sprintf(
			'<li %1$s>%2$s</li>',
			self::wrapper( 'hero-feature', 'wpdefcs-hero-feature' ),
			self::link( $attributes, $inner, 'wpdefcs-hero-feature__link' )
		);
	}

	/**
	 * The social proof: round photos of customers, overlapping, and a text of the
	 * merchant's with bold stretches. The photos are decoration (an empty text
	 * alternative), small, with their size, and loaded when they are about to show.
	 * The plugin invents no number: the text is the merchant's.
	 *
	 * @param array           $attributes Attributes of the element.
	 * @param WC_Product|null $product    The product of the Hero, or null when it has none.
	 * @return string
	 */
	public static function render_social_proof( array $attributes, ?WC_Product $product ): string {
		$text = wp_kses(
			(string) ( $attributes['text'] ?? '' ),
			array(
				'strong' => array(),
				'b'      => array(),
				'em'     => array(),
			)
		); // phpcs:ignore Universal.Arrays.MultiLineArrayItem

		$text = trim( (string) preg_replace( '/\s+/', ' ', $text ) );

		if ( '' === wp_strip_all_tags( $text ) || null === $product ) {
			return '';
		}

		$photos = '';
		$ids    = array_slice( array_filter( array_map( 'absint', (array) ( $attributes['photoIds'] ?? array() ) ) ), 0, self::MAX_PHOTOS );

		foreach ( $ids as $id ) {
			if ( wp_attachment_is_image( $id ) ) {
				$photos .= wp_get_attachment_image(
					$id,
					array( 72, 72 ),
					false,
					array(
						'class'    => 'wpdefcs-hero-proof__photo',
						'alt'      => '',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
			}
		}

		$inner = ( '' !== $photos ? '<span class="wpdefcs-hero-proof__photos">' . $photos . '</span>' : '' ) . '<span class="wpdefcs-hero-proof__text">' . $text . '</span>';

		return sprintf(
			'<div %1$s>%2$s</div>',
			self::wrapper( 'hero-social-proof', 'wpdefcs-hero-proof' ),
			self::link( $attributes, $inner, 'wpdefcs-hero-proof__link' )
		);
	}

	/**
	 * The classes (and the style) of the wrapper of an element: the class of the
	 * element and the name of the block the site always drew it as (decision 0017),
	 * so that the CSS of the layouts reads them.
	 *
	 * @param string $name       Block name without the namespace.
	 * @param string $class_name Class of the element.
	 * @param string $style      Style of the element.
	 * @return string The attributes, ready to print.
	 */
	private static function wrapper( string $name, string $class_name = '', string $style = '' ): string {
		$out = sprintf( 'class="%s"', esc_attr( trim( $class_name . ' wp-block-wpdefcs-' . $name ) ) );

		return '' === $style ? $out : $out . sprintf( ' style="%s"', esc_attr( $style ) );
	}

	/**
	 * The inside of an element, as a link when the merchant gave an address.
	 *
	 * @param array  $attributes Block attributes: url and opensInNewTab.
	 * @param string $inner      The inside.
	 * @param string $class_name Class of the link.
	 * @return string
	 */
	private static function link( array $attributes, string $inner, string $class_name ): string {
		$url = esc_url( (string) ( $attributes['url'] ?? '' ) );

		if ( '' === $url ) {
			return $inner;
		}

		return sprintf(
			'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
			esc_attr( $class_name ),
			$url,
			! empty( $attributes['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : '',
			$inner
		);
	}

	/**
	 * Whether a part is on: it is, unless the block says it is not.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $name       Attribute.
	 * @return bool
	 */
	private static function is_on( array $attributes, string $name ): bool {
		return ! isset( $attributes[ $name ] ) || (bool) $attributes[ $name ];
	}

	/**
	 * Plain text from a stored value: no markup, no line breaks, never cut.
	 *
	 * @param mixed $value Stored value.
	 * @return string
	 */
	private static function clean_text( $value ): string {
		return is_string( $value ) ? trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $value ) ) ) : '';
	}
}
