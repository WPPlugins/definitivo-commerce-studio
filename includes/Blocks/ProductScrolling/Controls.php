<?php
/**
 * Navigation controls of the Product Scrolling block: arrows, indicators and
 * the live region.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductScrolling;

use WPDef\CommerceStudio\Blocks\ProductScrolling;

defined( 'ABSPATH' ) || exit;

/**
 * Builds the controls' markup and the classes that say which of them show at
 * each screen size.
 *
 * The markup is the same with and without JavaScript, and its room is
 * reserved by CSS, so a script that starts later changes nothing's place.
 * The controls only appear where the row scrolls and the script runs.
 */
final class Controls {

	/**
	 * Screen sizes, and the indicator each one follows: tablet uses the
	 * desktop indicator.
	 */
	const TIERS = array(
		'desktop' => 'Desktop',
		'tablet'  => 'Tablet',
		'mobile'  => 'Mobile',
	);

	/**
	 * The icons of the arrows: a fixed set of the plugin, each with the path of
	 * the "previous" and of the "next" arrow in a 24 px square. They are drawn in
	 * the arrow's color and mirrored in right-to-left text by the stylesheet.
	 * The first is the default.
	 */
	const ARROW_ICONS = array(
		'chevron' => array( 'M14.6 7.4 13.2 6l-6 6 6 6 1.4-1.4L10 12z', 'M9.4 7.4 10.8 6l6 6-6 6-1.4-1.4L14 12z' ),
		'arrow'   => array( 'M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z', 'M4 13h12.17l-5.59 5.59L12 20l8-8-8-8-1.41 1.41L16.17 11H4v2z' ),
		'caret'   => array( 'M15 6v12l-7-6z', 'M9 6v12l7-6z' ),
		'angle'   => array( 'M15.4 5.4 14 4l-8 8 8 8 1.4-1.4L8.8 12z', 'M8.6 5.4 10 4l8 8-8 8-1.4-1.4L15.2 12z' ),
	);

	/**
	 * Pixels per second of the marquee, by speed: slow, normal and fast.
	 */
	const MARQUEE_SPEEDS = array(
		'slow'   => 20,
		'normal' => 35,
		'fast'   => 50,
	);

	/**
	 * Row ids handed out in this request, so every row has its own.
	 *
	 * @var int
	 */
	private static $count = 0;

	/**
	 * Whether the row has anywhere to go: one product alone has no
	 * navigation.
	 *
	 * @param int $total Products in the row.
	 * @return bool
	 */
	public static function is_needed( int $total ): bool {
		return $total > 1;
	}

	/**
	 * What the row holds: the products, and the "View all" card when it has one.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return int
	 */
	public static function count_items( array $design, int $total ): int {
		return $total + (int) ( $design['endCard'] ?? 0 );
	}

	/**
	 * A new id for a row's track.
	 *
	 * @return string
	 */
	public static function next_id(): string {
		++self::$count;

		return 'wpdefcs-scrolling-' . self::$count;
	}

	/**
	 * Whether the row may move by itself at a screen size: it rotates or it is
	 * a marquee, and on the phone only if the block says so for that movement.
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $tier   "desktop", "tablet" or "mobile".
	 * @return bool
	 */
	public static function has_rotation( array $design, string $tier ): bool {
		if ( 'mobile' !== $tier ) {
			return $design['rotate'] || $design['marquee'];
		}

		return ( $design['rotate'] && $design['rotateMobile'] ) || ( $design['marquee'] && $design['marqueeMobile'] );
	}

	/**
	 * Whether the arrows show at a screen size.
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $tier   "desktop", "tablet" or "mobile".
	 * @return bool
	 */
	public static function has_arrows( array $design, string $tier ): bool {
		return 'none' !== $design['arrowsPosition'] && $design[ 'showArrows' . self::TIERS[ $tier ] ];
	}

	/**
	 * The indicator a screen size follows: "bar", "dots" or "none".
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $tier   "desktop", "tablet" or "mobile".
	 * @return string
	 */
	public static function get_indicator( array $design, string $tier ): string {
		return 'mobile' === $tier ? $design['indicatorMobile'] : $design['indicatorDesktop'];
	}

	/**
	 * Wrapper classes for the controls that show at each screen size.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return string[]
	 */
	public static function get_classes( array $design, int $total ): array {
		if ( ! self::is_needed( self::count_items( $design, $total ) ) ) {
			return array();
		}

		$classes = array( ProductScrolling::ROOT . '--arrows-' . $design['arrowsPosition'] );

		// Arrows shown only with the pointer: for the arrows at the sides.
		if ( $design['arrowsOnHover'] && in_array( $design['arrowsPosition'], array( 'sides', 'outside' ), true ) ) {
			$classes[] = ProductScrolling::ROOT . '--arrows-on-hover';
		}

		foreach ( array_keys( self::TIERS ) as $tier ) {
			$arrows    = self::has_arrows( $design, $tier );
			$indicator = 'none' !== self::get_indicator( $design, $tier );

			if ( self::has_rotation( $design, $tier ) ) {
				$classes[] = 'has-rotation-' . $tier;
			}

			if ( $arrows ) {
				$classes[] = 'has-arrows-' . $tier;
			}

			if ( $indicator ) {
				$classes[] = 'has-indicator-' . $tier;
			}

			// The row below the track exists where it has something to hold.
			if ( $indicator || ( $arrows && 'below' === $design['arrowsPosition'] ) ) {
				$classes[] = 'has-footer-' . $tier;
			}
		}

		return $classes;
	}

	/**
	 * Attributes that make the row an Interactivity API element and carry the
	 * options the script reads.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return string Attributes with a leading space.
	 */
	public static function get_attributes( array $design, int $total = 0 ): string {
		/* translators: 1: position of the product in the list, 2: number of products. */
		$position = __( '%1$d of %2$d', 'definitivo-commerce-studio' );

		$attributes = sprintf(
			' data-wp-interactive="wpdefcs/product-scrolling" data-wp-init="callbacks.init" data-advance="%1$s" data-end-action="%2$s" data-drag="%3$d" data-free="%4$d" data-position="%5$s"',
			esc_attr( $design['advance'] ),
			esc_attr( $design['endAction'] ),
			(int) $design['allowDrag'],
			(int) $design['freeScroll'],
			esc_attr( $position )
		);

		// The width of the faded edges, for the script that keeps focus out of them.
		if ( $design['fadeEdges'] ) {
			$attributes .= sprintf( ' data-fade="%d"', (int) $design['fadeWidth'] );
		}

		// How the row is arranged, for the script: the plain row has no attribute.
		if ( 'row' !== $design['arrangement'] ) {
			$attributes .= sprintf( ' data-arrangement="%s"', esc_attr( $design['arrangement'] ) );
		}

		return $attributes . self::get_rotation_attributes( $design, $total ) . self::get_cart_attributes( $design );
	}

	/**
	 * What the script needs to add to the cart without reloading.
	 *
	 * Only addresses and texts, the same for every visitor: the nonce the
	 * Store API asks for is never in the page, because a cached page would
	 * hand out a stale one.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string Attributes with a leading space, or nothing when the block
	 *                has no button.
	 */
	private static function get_cart_attributes( array $design ): string {
		if ( ! $design['showButton'] ) {
			return '';
		}

		// The quick buy dialog is a module of its own, loaded at the first click; its
		// texts come with the page once, through the Interactivity API's config.
		$quick_buy = '';

		if ( $design['quickBuy'] ) {
			$quick_buy = ' data-quick-buy="1"';

			if ( function_exists( 'wp_interactivity_config' ) ) {
				wp_interactivity_config( 'wpdefcs/product-scrolling', array( 'quickBuy' => self::get_quick_buy_texts() ) );
			}
		}

		return sprintf(
			' data-cart-api="%1$s" data-cart-url="%2$s" data-cart-added="%3$s" data-cart-view="%4$s" data-cart-error="%5$s"',
			esc_url( rest_url( 'wc/store/v1/' ) ),
			esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '' ),
			esc_attr__( 'Added to cart', 'definitivo-commerce-studio' ),
			esc_attr__( 'View cart', 'definitivo-commerce-studio' ),
			esc_attr__( 'The product could not be added to the cart. Please try again.', 'definitivo-commerce-studio' )
		) . $quick_buy;
	}

	/**
	 * The words of the quick buy dialog, in the store's language.
	 *
	 * @return array<string, string>
	 */
	private static function get_quick_buy_texts(): array {
		return array(
			'close'         => __( 'Close', 'definitivo-commerce-studio' ),
			'choose'        => __( 'Choose an option', 'definitivo-commerce-studio' ),
			'loading'       => __( 'Loading the options…', 'definitivo-commerce-studio' ),
			'addToCart'     => __( 'Add to cart', 'definitivo-commerce-studio' ),
			'unavailable'   => __( 'not available', 'definitivo-commerce-studio' ),
			'chooseAll'     => __( 'Choose every option to add this product to the cart.', 'definitivo-commerce-studio' ),
			'outOfStock'    => __( 'This combination is out of stock.', 'definitivo-commerce-studio' ),
			'missing'       => __( 'This combination does not exist.', 'definitivo-commerce-studio' ),
			'inStock'       => __( 'In stock', 'definitivo-commerce-studio' ),
			'originalPrice' => __( 'Original price was:', 'definitivo-commerce-studio' ),
			'currentPrice'  => __( 'Current price is:', 'definitivo-commerce-studio' ),
		);
	}

	/**
	 * The rotation's options, when the row rotates.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return string Attributes with a leading space.
	 */
	private static function get_rotation_attributes( array $design, int $total ): string {
		if ( ! self::is_needed( self::count_items( $design, $total ) ) ) {
			return '';
		}

		if ( $design['marquee'] ) {
			return sprintf(
				' data-marquee="1" data-marquee-speed="%1$d" data-marquee-reverse="%2$d" data-marquee-mobile="%3$d"',
				self::MARQUEE_SPEEDS[ $design['marqueeSpeed'] ] ?? self::MARQUEE_SPEEDS['normal'],
				(int) $design['marqueeReverse'],
				(int) $design['marqueeMobile']
			);
		}

		if ( ! $design['rotate'] ) {
			return '';
		}

		return sprintf(
			' data-rotate="1" data-interval="%1$d" data-speed="%2$s" data-rotate-mobile="%3$d"',
			$design['rotateInterval'] * 1000,
			esc_attr( $design['rotateSpeed'] ),
			(int) $design['rotateMobile']
		);
	}

	/**
	 * The button that pauses and starts the rotation, in a row of its own.
	 *
	 * It comes first in the row, so it is the first stop of the Tab order
	 * (the carousel pattern of the W3C). It is hidden until the script has
	 * checked that the row rotates, and its room is kept meanwhile. With the
	 * arrows in the header it sits in their row instead (see render_header()),
	 * so this returns nothing.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return string
	 */
	public static function render_rotation( array $design, int $total ): string {
		if ( 'header' === $design['arrowsPosition'] ) {
			return '';
		}

		return self::rotation_toggle( $design, $total );
	}

	/**
	 * The pause button and the box that holds it.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return string
	 */
	private static function rotation_toggle( array $design, int $total ): string {
		if ( ! ( $design['rotate'] || $design['marquee'] ) || ! self::is_needed( self::count_items( $design, $total ) ) ) {
			return '';
		}

		$pause = $design['marquee']
			? __( 'Pause marquee', 'definitivo-commerce-studio' )
			: __( 'Pause automatic rotation', 'definitivo-commerce-studio' );
		$play  = $design['marquee']
			? __( 'Play marquee', 'definitivo-commerce-studio' )
			: __( 'Start automatic rotation', 'definitivo-commerce-studio' );
		$icon  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="%s"/></svg>';

		return sprintf(
			'<div class="%1$s__rotation"><button type="button" class="%1$s__rotation-toggle" data-wpdefcs-rotation aria-label="%2$s" data-label-pause="%2$s" data-label-play="%3$s"><span class="%1$s__icon-pause">%4$s</span><span class="%1$s__icon-play">%5$s</span></button></div>',
			ProductScrolling::ROOT,
			esc_attr( $pause ),
			esc_attr( $play ),
			sprintf( $icon, 'M6 5h4v14H6zM14 5h4v14h-4z' ),
			sprintf( $icon, 'M8 5v14l11-7z' )
		);
	}

	/**
	 * The arrows at the top of the row, with the pause button before them
	 * when the row rotates: one row of controls, and the pause stays the
	 * first stop of the Tab order.
	 *
	 * @param array  $design   Normalized design attributes.
	 * @param int    $total    Products in the row.
	 * @param string $track_id Id of the track the arrows move.
	 * @return string
	 */
	public static function render_header( array $design, int $total, string $track_id ): string {
		if ( ! self::is_needed( self::count_items( $design, $total ) ) || 'header' !== $design['arrowsPosition'] ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__controls">%2$s%3$s</div>',
			ProductScrolling::ROOT,
			self::rotation_toggle( $design, $total ),
			self::arrows( $design, $track_id )
		);
	}

	/**
	 * The arrows over or beside the track.
	 *
	 * @param array  $design   Normalized design attributes.
	 * @param int    $total    Products in the row.
	 * @param string $track_id Id of the track the arrows move.
	 * @return string
	 */
	public static function render_side_arrows( array $design, int $total, string $track_id ): string {
		if ( ! self::is_needed( self::count_items( $design, $total ) ) || ! in_array( $design['arrowsPosition'], array( 'sides', 'outside' ), true ) ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__side-arrows">%2$s</div>',
			ProductScrolling::ROOT,
			self::arrows( $design, $track_id )
		);
	}

	/**
	 * The row below the track: the indicators, and the arrows when they sit
	 * there.
	 *
	 * @param array  $design   Normalized design attributes.
	 * @param int    $total    Products in the row.
	 * @param string $track_id Id of the track the arrows move.
	 * @return string
	 */
	public static function render_footer( array $design, int $total, string $track_id ): string {
		if ( ! self::is_needed( self::count_items( $design, $total ) ) ) {
			return '';
		}

		$html = '';

		if ( 'below' === $design['arrowsPosition'] ) {
			$html .= sprintf( '<div class="%1$s__footer-arrows">%2$s</div>', ProductScrolling::ROOT, self::arrows( $design, $track_id ) );
		}

		foreach ( array(
			'desktop' => $design['indicatorDesktop'],
			'mobile'  => $design['indicatorMobile'],
		) as $tier => $type ) {
			if ( 'none' !== $type ) {
				$html .= self::indicator( $tier, $type );
			}
		}

		return '' === $html ? '' : sprintf( '<div class="%1$s__footer">%2$s</div>', ProductScrolling::ROOT, $html );
	}

	/**
	 * The region that tells screen readers where the row moved to.
	 *
	 * @param int $total Products in the row.
	 * @return string
	 */
	public static function render_live( int $total ): string {
		return self::is_needed( $total )
			? sprintf( '<div class="%s__live" aria-live="polite" aria-atomic="true" data-wpdefcs-live></div>', ProductScrolling::ROOT )
			: '';
	}

	/**
	 * The previous and next buttons.
	 *
	 * They keep the keyboard focus where it was, and an edge is marked with
	 * aria-disabled instead of disabled, so a button never loses the focus.
	 *
	 * @param array  $design   Normalized design attributes.
	 * @param string $track_id Id of the track the arrows move.
	 * @return string
	 */
	private static function arrows( array $design, string $track_id ): string {
		$html  = '';
		$paths = self::ARROW_ICONS[ $design['arrowIcon'] ] ?? self::ARROW_ICONS['chevron'];

		foreach ( array(
			'prev' => array( __( 'Previous products', 'definitivo-commerce-studio' ), $paths[0] ),
			'next' => array( __( 'Next products', 'definitivo-commerce-studio' ), $paths[1] ),
		) as $direction => list( $label, $path ) ) {
			$html .= sprintf(
				'<button type="button" class="%1$s__arrow %1$s__arrow--%2$s" data-wpdefcs-arrow="%2$s" aria-label="%3$s" aria-controls="%4$s"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="%5$s"/></svg></button>',
				ProductScrolling::ROOT,
				$direction,
				esc_attr( $label ),
				esc_attr( $track_id ),
				esc_attr( $path )
			);
		}

		return $html;
	}

	/**
	 * One indicator, for a group of screen sizes.
	 *
	 * Dots are drawn by the script, one per page, because how many pages
	 * there are depends on the width the row has in the browser. They are
	 * only visual: hidden from screen readers and out of the Tab order.
	 *
	 * @param string $tier  "desktop" or "mobile".
	 * @param string $type  "bar" or "dots".
	 * @return string
	 */
	private static function indicator( string $tier, string $type ): string {
		$root = ProductScrolling::ROOT;

		switch ( $type ) {
			case 'dots':
				$inner = '<span class="' . $root . '__dots" data-wpdefcs-dots aria-hidden="true"></span>';
				break;

			default:
				$inner = '<span class="' . $root . '__bar" data-wpdefcs-bar aria-hidden="true"><span class="' . $root . '__bar-fill"></span></span>';
		}

		return sprintf(
			'<div class="%1$s__indicator %1$s__indicator--%2$s %1$s__indicator--%3$s">%4$s</div>',
			$root,
			esc_attr( $tier ),
			esc_attr( $type ),
			$inner
		);
	}
}
