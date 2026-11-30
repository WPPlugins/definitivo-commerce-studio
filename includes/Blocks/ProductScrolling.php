<?php
/**
 * Server-side rendering for the Product Scrolling block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductScrolling\Card;
use WPDef\CommerceStudio\Blocks\ProductScrolling\Controls;
use WPDef\CommerceStudio\Blocks\ProductScrolling\Header;
use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CardElements;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\ProductList;
use WPDef\CommerceStudio\Design\ThemeButton;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\ProductContext;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductQuery;
use WPDef\CommerceStudio\RecentlyViewed;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/product-scrolling: products in a horizontal row that
 * scrolls natively.
 *
 * The server renders every product, so the row works without JavaScript.
 * Card widths come from CSS (cards in view per screen size, and a minimum
 * width that follows the block's own width); the server only estimates, per
 * screen size, whether every product fits, so the first paint is right.
 */
final class ProductScrolling {

	/**
	 * Block name, also the name the product limit filter receives.
	 */
	const NAME = 'wpdefcs/product-scrolling';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-product-scrolling';

	/**
	 * Product sources this block offers.
	 */
	const SOURCES = array( 'latest', 'manual', 'category', 'tag', 'featured', 'on-sale', 'best-selling', 'top-rated', 'related', 'upsell', 'recent' );

	/**
	 * The options of the extended product query this block uses (see
	 * ProductQuery::FEATURES): the sales, rating, related and upsell sources,
	 * their orderings, the exclusions, the order of out-of-stock products and the
	 * random order.
	 */
	const QUERY_FEATURES = array( 'sources', 'ordering', 'exclusions', 'stock', 'filters', 'random' );

	/**
	 * What the row may do by itself.
	 */
	const MOTIONS = array( 'none', 'rotation', 'marquee' );

	/**
	 * Sources that stand in for a related or upsell source that has no products.
	 * They need no product or term chosen, so none of them depends on the page.
	 */
	const FALLBACK_SOURCES = array( 'latest', 'featured', 'on-sale', 'best-selling', 'top-rated' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'imageRatio'           => array( '1:1', '4:5', '3:4', '4:3', '16:9' ),
		'cardStyle'            => ProductList::CARD_STYLES,
		'cardLayout'           => array( 'stacked', 'overlay', 'horizontal', 'split' ),
		'arrangement'          => array( 'row', 'centered', 'two-rows', 'featured' ),
		'featuredMode'         => array( 'first', 'choose' ),
		'activeCardShadow'     => array( 'none', 'subtle', 'medium', 'strong' ),
		'contentAlign'         => CardElements::CONTENT_ALIGN,
		'cardBorderStyle'      => array( '', 'solid', 'dashed', 'dotted', 'none' ),
		'cardShadow'           => array( 'auto', 'none', 'subtle', 'medium', 'strong' ),
		'hoverEffect'          => ProductList::HOVER_EFFECTS,
		'imageFit'             => array( 'cover', 'contain', 'original' ),
		'badgePosition'        => array( 'start', 'end' ),
		'stockBadgePosition'   => array( 'end', 'start' ),
		'buttonStyle'          => ProductList::BUTTON_STYLES,
		'buttonWidth'          => ProductList::BUTTON_WIDTHS,
		'arrowsPosition'       => array( 'header', 'sides', 'outside', 'below', 'none' ),
		'indicatorDesktop'     => array( 'bar', 'dots', 'none' ),
		'indicatorMobile'      => array( 'bar', 'dots', 'none' ),
		'advance'              => array( 'item', 'page' ),
		'endAction'            => array( 'stop', 'restart', 'card', 'loop' ),
		'rotateSpeed'          => array( 'normal', 'slow', 'fast' ),
		'marqueeSpeed'         => array( 'normal', 'slow', 'fast' ),
		'imageHover'           => array( 'auto', 'zoom', 'none' ),
		'arrowShape'           => array( 'circle', 'rounded', 'square' ),
		'arrowIcon'            => array( 'chevron', 'arrow', 'caret', 'angle' ),
		'indicatorShape'       => array( 'round', 'square' ),
		'indicatorPosition'    => array( 'center', 'start', 'end' ),
		'headerAlign'          => array( 'start', 'center' ),
		'titleWeight'          => array( '', '100', '200', '300', '400', '500', '600', '700', '800', '900' ),
		'titleTransform'       => array( '', 'none', 'uppercase', 'lowercase', 'capitalize' ),
		'descriptionWeight'    => array( '', '100', '200', '300', '400', '500', '600', '700', '800', '900' ),
		'descriptionTransform' => array( '', 'none', 'uppercase', 'lowercase', 'capitalize' ),
		'priceWeight'          => array( '', '100', '200', '300', '400', '500', '600', '700', '800', '900' ),
		'priceTransform'       => array( '', 'none', 'uppercase', 'lowercase', 'capitalize' ),
		'cardBackgroundMode'   => array( 'solid', 'gradient' ),
	);

	/**
	 * Elements shown unless turned off, and those hidden unless turned on.
	 * "allowDrag" and "freeScroll" are behavior; they live here with the rest
	 * of the on and off values.
	 */
	const SHOWN_BY_DEFAULT = array( 'showRating', 'showPrice', 'showButton', 'showSaleBadge', 'showSaving', 'showStockBadge', 'allowDrag', 'equalHeight' );

	const HIDDEN_BY_DEFAULT = array( 'showDescription', 'dimOutOfStock', 'freeScroll', 'rotate', 'rotateMobile', 'marqueeReverse', 'marqueeMobile', 'arrowsOnHover', 'extendTrack', 'fadeEdges', 'secondImage', 'quickBuy' );

	/**
	 * Color attributes and the CSS variable each one sets on the block.
	 * Button colors are read by ThemeButton.
	 */
	const DESIGN_COLORS = array(
		'cardBackgroundColor'          => '--wpdefcs-card-bg',
		'cardBorderColor'              => '--wpdefcs-card-border-color',
		'imageBackgroundColor'         => '--wpdefcs-image-bg',
		'titleColor'                   => '--wpdefcs-title-color',
		'priceColor'                   => '--wpdefcs-price-color',
		'ratingColor'                  => '--wpdefcs-rating-color',
		'descriptionColor'             => '--wpdefcs-description-color',
		'badgeBackgroundColor'         => '--wpdefcs-badge-bg',
		'badgeTextColor'               => '--wpdefcs-badge-color',
		'stockBadgeTextColor'          => '--wpdefcs-stock-badge-color',
		'stockBadgeBackgroundColor'    => '--wpdefcs-stock-badge-bg',
		'overlayColor'                 => '--wpdefcs-overlay-color',
		'overlayTextColor'             => '--wpdefcs-overlay-text-color',
		'arrowColor'                   => '--wpdefcs-arrow-color',
		'arrowBackgroundColor'         => '--wpdefcs-arrow-bg',
		'indicatorColor'               => '--wpdefcs-indicator-color',
		'indicatorActiveColor'         => '--wpdefcs-indicator-active-color',
		'cardShadowColor'              => '--wpdefcs-card-shadow-color',
		'cardGradientStartColor'       => '--wpdefcs-card-gradient-start',
		'cardGradientEndColor'         => '--wpdefcs-card-gradient-end',
		'activeCardBackgroundColor'    => '--wpdefcs-active-card-bg',
		'activeCardBorderColor'        => '--wpdefcs-active-card-border',
		'titleHoverColor'              => '--wpdefcs-title-hover-color',
		'descriptionHoverColor'        => '--wpdefcs-description-hover-color',
		'priceHoverColor'              => '--wpdefcs-price-hover-color',
		'ratingHoverColor'             => '--wpdefcs-rating-hover-color',
		'arrowHoverColor'              => '--wpdefcs-arrow-hover-color',
		'arrowHoverBackgroundColor'    => '--wpdefcs-arrow-hover-bg',
		'arrowDisabledColor'           => '--wpdefcs-arrow-disabled-color',
		'arrowDisabledBackgroundColor' => '--wpdefcs-arrow-disabled-bg',
		'headerTitleColor'             => '--wpdefcs-header-title-color',
		'headerSubtitleColor'          => '--wpdefcs-header-subtitle-color',
		'headerLabelColor'             => '--wpdefcs-header-label-color',
		'headerLabelBackgroundColor'   => '--wpdefcs-header-label-bg',
		'headerHighlightColor'         => '--wpdefcs-header-highlight-color',
	);

	/**
	 * Card shadows. "auto" keeps the one that comes with the card style.
	 *
	 * Colors use hex with alpha: inline styles go through safecss_filter_attr(),
	 * which drops values containing rgb() or hsl().
	 */
	const CARD_SHADOWS = array(
		'none'   => 'none',
		'subtle' => '0 1px 3px #00000014',
		'medium' => '0 4px 14px #0000001a',
		'strong' => '0 12px 32px #00000029',
	);

	/**
	 * The shape of each card shadow, for when its color is chosen: the
	 * stylesheet draws it with that color. "auto" has no shape of its own, so
	 * a color alone gives the medium one.
	 */
	const CARD_SHADOW_SHAPES = array(
		'subtle' => '0 1px 3px',
		'medium' => '0 4px 14px',
		'strong' => '0 12px 32px',
	);

	/**
	 * Size attributes: the CSS variable each one sets on the block, and the
	 * theme preset type it can reference. Button sizes are read by
	 * ThemeButton. Sizes without a preset type accept typed lengths only.
	 */
	const SIZES = array(
		'gap'                => array( '--wpdefcs-gap', 'spacing' ),
		'cardPadding'        => array( '--wpdefcs-card-padding', 'spacing' ),
		'radius'             => array( '--wpdefcs-radius', 'border-radius' ),
		'titleSize'          => array( '--wpdefcs-title-size', 'font-size' ),
		'descriptionSize'    => array( '--wpdefcs-description-size', 'font-size' ),
		'priceSize'          => array( '--wpdefcs-price-size', 'font-size' ),
		'imageWidth'         => array( '--wpdefcs-image-width', '' ),
		'trackMargin'        => array( '--wpdefcs-track-margin', 'spacing' ),
		'arrowSize'          => array( '--wpdefcs-arrow-size', '' ),
		'indicatorSize'      => array( '--wpdefcs-indicator-size', '' ),
		'barHeight'          => array( '--wpdefcs-bar-height', '' ),
		'barRadius'          => array( '--wpdefcs-bar-radius', '' ),
		'headerTitleSize'    => array( '--wpdefcs-header-title-size', 'font-size' ),
		'headerSubtitleSize' => array( '--wpdefcs-header-subtitle-size', 'font-size' ),
		'headerLabelSize'    => array( '--wpdefcs-header-label-size', 'font-size' ),
		'headerLabelRadius'  => array( '--wpdefcs-header-label-radius', 'border-radius' ),
	) + CardElements::SIZES;

	/**
	 * Values that get a wrapper class when set, by attribute, so a chosen
	 * value can win over a theme that styles the element directly.
	 */
	const SET_VALUE_CLASSES = array(
		'titleColor'                   => 'title-color',
		'priceColor'                   => 'price-color',
		'titleHoverColor'              => 'title-hover-color',
		'descriptionHoverColor'        => 'description-hover-color',
		'priceHoverColor'              => 'price-hover-color',
		'ratingHoverColor'             => 'rating-hover-color',
		'cardShadowColor'              => 'shadow-color',
		'titleWeight'                  => 'title-weight',
		'titleLineHeight'              => 'title-line-height',
		'titleTransform'               => 'title-transform',
		'titleLetterSpacing'           => 'title-letter-spacing',
		'descriptionWeight'            => 'description-weight',
		'descriptionLineHeight'        => 'description-line-height',
		'descriptionTransform'         => 'description-transform',
		'descriptionLetterSpacing'     => 'description-letter-spacing',
		'priceWeight'                  => 'price-weight',
		'priceLineHeight'              => 'price-line-height',
		'priceTransform'               => 'price-transform',
		'priceLetterSpacing'           => 'price-letter-spacing',
		'activeCardBackgroundColor'    => 'active-bg',
		'activeCardBorderColor'        => 'active-border',
		'headerTitleColor'             => 'header-title-color',
		'headerSubtitleColor'          => 'header-subtitle-color',
		'headerTitleSize'              => 'header-title-size',
		'headerSubtitleSize'           => 'header-subtitle-size',
		'arrowDisabledColor'           => 'arrow-disabled-color',
		'arrowDisabledBackgroundColor' => 'arrow-disabled-bg',
	);

	/**
	 * Cards in view per screen size: default, minimum, maximum.
	 */
	const VISIBLE = array(
		'visibleDesktop' => array( 4, 1, 6 ),
		'visibleTablet'  => array( 3, 1, 4 ),
		'visibleMobile'  => array( 1, 1, 2 ),
	);

	/**
	 * Whether a part of the next card shows, per screen size, when there are
	 * more products than cards in view.
	 */
	const PEEK = array(
		'peekDesktop' => false,
		'peekTablet'  => false,
		'peekMobile'  => true,
	);

	/**
	 * Whether the arrows show, per screen size.
	 */
	const ARROWS = array(
		'showArrowsDesktop' => true,
		'showArrowsTablet'  => true,
		'showArrowsMobile'  => false,
	);

	/**
	 * Products shown unless the block says otherwise.
	 */
	const DEFAULT_LIMIT = 12;

	/**
	 * Elements whose text has typography options (weight, line height, case and
	 * letter spacing), with the limits of the numeric ones.
	 */
	const TYPOGRAPHY_ELEMENTS = array( 'title', 'description', 'price' );

	const LINE_HEIGHT_LIMITS = array( 0.8, 3 );

	const LETTER_SPACING_LIMITS = array( -0.1, 0.5 );

	/**
	 * Width of the faded edges of the row, in pixels: default, minimum, maximum.
	 */
	const FADE_WIDTH = array( 48, 16, 96 );

	/**
	 * Seconds between the steps of the rotation: default, minimum, maximum.
	 */
	const ROTATE_INTERVAL = array( 6, 3, 15 );

	/**
	 * Carousels rendered in this request. Only the first one of a page can be
	 * in view when it loads, so only its images load eagerly.
	 *
	 * @var int
	 */
	private static $carousels = 0;

	/**
	 * The products a visitor opened, while the route of the recently viewed
	 * source draws their cards. Null in every other render: a page never holds
	 * anyone's history.
	 *
	 * @var int[]|null
	 */
	private static $recent_ids = null;

	/**
	 * How many products the last render showed.
	 *
	 * @var int
	 */
	private static $rendered_count = 0;

	const DEFAULT_DESCRIPTION_LINES = 2;

	const MAX_DESCRIPTION_LINES = 10;

	/**
	 * Longest text for the out-of-stock badge.
	 */
	const MAX_LABEL_LENGTH = 40;

	/**
	 * Allowed tags for the product title.
	 */
	const TITLE_TAGS = array( 'h3', 'h2', 'h4', 'h5', 'h6', 'p' );

	/**
	 * Whether the render is the editor's preview.
	 *
	 * The REST API also renders blocks for anyone who reads a post, so the
	 * request alone is not enough: only someone who can edit gets the preview,
	 * with its notices and example product.
	 *
	 * @param bool $is_rest_request Whether a REST request is being served.
	 * @return bool
	 */
	public static function allows_preview( bool $is_rest_request ): bool {
		return EditorPreview::allows( $is_rest_request );
	}

	/**
	 * Render the block.
	 *
	 * Visitors never see configuration or empty-source messages; those only
	 * appear in the editor preview, which is served through the REST API.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function render( array $attributes ): string {
		$is_editor_preview = EditorPreview::allows( wp_is_serving_rest_request() );

		if ( ! function_exists( 'wc_get_products' ) ) {
			return $is_editor_preview
				? self::render_notice( __( 'WooCommerce must be active to display products.', 'definitivo-commerce-studio' ) )
				: '';
		}

		if ( ! in_array( $attributes['source'] ?? '', self::SOURCES, true ) ) {
			return $is_editor_preview
				? self::render_notice( __( 'Choose a product source to start this carousel.', 'definitivo-commerce-studio' ) )
				: '';
		}

		$attributes['limit'] = $attributes['limit'] ?? self::DEFAULT_LIMIT;

		// The page of a "Recently viewed" block is the same for everyone: the other
		// source, or a hidden block. The visitor's script asks for the cards.
		$is_recent_shell = RecentlyViewed::SOURCE === $attributes['source'] && null === self::$recent_ids && ! $is_editor_preview;

		// A random order is drawn once for the render, so every query of it agrees.
		if ( 'random' === ( $attributes['orderBy'] ?? '' ) ) {
			$attributes['randomSeed'] = self::get_random_seed( $is_editor_preview );
		}

		$products = self::get_products( $attributes, $is_editor_preview );

		self::$rendered_count = 0;

		if ( ! $products ) {
			if ( $is_recent_shell ) {
				return self::render_recent_shell( $attributes );
			}

			return $is_editor_preview
				? self::render_notice( __( 'No products match this source yet. Choose another source or adjust its settings.', 'definitivo-commerce-studio' ) )
				: '';
		}

		$design   = self::get_design( $attributes );
		$featured = null;

		// The featured layout takes one product out of the row for its large card.
		if ( 'featured' === $design['arrangement'] ) {
			$reference = ProductContext::is_context_source( $attributes['source'] )
				? ProductContext::get_reference_id( $attributes, $is_editor_preview )
				: 0;

			list( $featured, $products ) = self::split_featured( $products, $attributes, $design, $reference );
		}

		$total                = count( $products );
		self::$rendered_count = $total;
		$title_tag            = in_array( $attributes['titleTag'] ?? '', self::TITLE_TAGS, true )
			? $attributes['titleTag']
			: self::TITLE_TAGS[0];

		$cards    = '';
		$is_first = 0 === self::$carousels++;

		// The images of all the cards load together, not one query pair per card.
		ProductMarkup::prime_images( $featured ? array_merge( array( $featured ), $products ) : $products, $design['secondImage'] );

		foreach ( $products as $index => $product ) {
			$cards .= Card::render(
				$product,
				$index + 1,
				$total,
				$design,
				$title_tag,
				$is_first && $index < $design['visibleDesktop'] ? 'eager' : 'lazy'
			);
		}

		// The end card is a slide of its own, after the products.
		if ( $design['endCard'] ) {
			$cards .= Header::render_end_card( Header::get_view_all( $attributes ) );
		}

		$items = Controls::count_items( $design, $total );
		$width = self::get_width_attributes( $attributes, $design );
		$label = trim( (string) ( $attributes['carouselLabel'] ?? '' ) );
		$label = '' !== $label ? $label : Header::get_title_text( $attributes );

		$track_id = Controls::next_id();
		$stage    = sprintf(
			'<div class="%1$s__viewport"><div class="%1$s__track" id="%2$s">%3$s</div></div>%4$s',
			self::ROOT,
			esc_attr( $track_id ),
			$cards,
			Controls::render_side_arrows( $design, $total, $track_id )
		);

		if ( $featured ) {
			// The large card is before the row (it comes first for the keyboard
			// too) and never moves. An empty row is left out.
			$stage = sprintf(
				'<div class="%1$s__featured">%2$s</div>%3$s',
				self::ROOT,
				Card::render( $featured, 1, 1, $design, $title_tag, $is_first ? 'eager' : 'lazy', true ),
				$total ? sprintf( '<div class="%1$s__trail">%2$s</div>', self::ROOT, $stage ) : ''
			);
		}

		// A photo behind the whole block, which is the first thing inside it.
		$backdrop = Backdrop::render( $attributes, self::ROOT );

		return sprintf(
			'<section %1$s%2$s aria-roledescription="%3$s" aria-label="%4$s">%10$s%5$s<div class="%6$s__stage">%7$s</div>%8$s%9$s</section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, $total ) . $width['class'] . ProductList::get_font_classes( $attributes, self::ROOT ) . ( Scheme::is_dark( $attributes ) ? ' ' . self::ROOT . '--scheme-dark' : '' ) . ( '' !== $backdrop ? ' ' . self::ROOT . '--has-backdrop' : '' ),
					'style' => self::get_wrapper_style( $design, $total ) . self::get_design_style( $design ) . CssValue::declarations( ProductList::get_variables( $attributes ) + Backdrop::get_variables( $attributes ) ) . $width['style'],
				)
			),
			Controls::get_attributes( $design, $total ) . ( $is_recent_shell ? RecentlyViewed::get_attributes( $attributes ) : '' ),
			esc_attr__( 'carousel', 'definitivo-commerce-studio' ),
			esc_attr( '' !== $label ? $label : __( 'Products', 'definitivo-commerce-studio' ) ),
			Header::render( $attributes, self::get_header_controls( $design, $total, $track_id ), $is_editor_preview ),
			self::ROOT,
			$stage,
			Controls::render_footer( $design, $total, $track_id ),
			Controls::render_live( $items ),
			$backdrop
		);
	}

	/**
	 * Draw the cards of the products a visitor opened (see RecentlyViewed).
	 *
	 * @param array $attributes Block attributes of the block on the page.
	 * @param int[] $ids        The products the visitor opened, the latest first.
	 * @return array{html: string, count: int}
	 */
	public static function render_recent( array $attributes, array $ids ): array {
		self::$recent_ids = $ids;

		try {
			$html = render_block(
				array(
					'blockName'    => self::NAME,
					'attrs'        => $attributes,
					'innerBlocks'  => array(),
					'innerHTML'    => '',
					'innerContent' => array(),
				)
			);
		} finally {
			self::$recent_ids = null;
		}

		return array(
			'html'  => $html,
			'count' => self::$rendered_count,
		);
	}

	/**
	 * The block of a "Recently viewed" source that has nothing to show on the
	 * page: hidden, with what the script needs to draw the visitor's cards.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_recent_shell( array $attributes ): string {
		$design = self::get_design( $attributes );

		return sprintf(
			'<section %1$s%2$s%3$s hidden><div class="%4$s__stage"><div class="%4$s__viewport"><div class="%4$s__track" id="%5$s"></div></div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, 0 ) . ( Scheme::is_dark( $attributes ) ? ' ' . self::ROOT . '--scheme-dark' : '' ),
					'style' => CssValue::declarations( ProductList::get_variables( $attributes ) ),
				)
			),
			Controls::get_attributes( $design, 0 ),
			RecentlyViewed::get_attributes( $attributes ),
			self::ROOT,
			esc_attr( Controls::next_id() )
		);
	}

	/**
	 * The seed of the random order of this render.
	 *
	 * Each render draws its own, so without a page cache the order changes at
	 * every visit; with one, the page keeps the order it was cached with. The
	 * editor's preview sends the same seed for as long as the post is open
	 * ("wpdefcs_seed" in the URL of the request), so the order does not jump
	 * while the owner works. The filter fixes it.
	 *
	 * @param bool $is_preview Whether this is the editor's preview.
	 * @return int Positive integer.
	 */
	private static function get_random_seed( bool $is_preview ): int {
		$seed = 0;

		if ( $is_preview ) {
			$seed = absint( wp_unslash( $_GET['wpdefcs_seed'] ?? 0 ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Read-only preview seed, an integer by absint() and used only for editors.
		}

		if ( $seed < 1 ) {
			$seed = wp_rand( 1, 2147483647 );
		}

		/**
		 * Fixes the seed of the random order (a positive integer).
		 *
		 * @since 0.1.0
		 *
		 * @param int  $seed       The seed of this render.
		 * @param bool $is_preview Whether this is the editor's preview.
		 */
		return max( 1, absint( apply_filters( 'wpdefcs_random_seed', $seed, $is_preview ) ) );
	}

	/**
	 * The class and style the block's width asks for.
	 *
	 * With the row extended to the edges of the block the content is not centered
	 * in a column: its width is where the heading, the controls and the first
	 * card start, which the stylesheet works out from the custom property.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $design     Normalized design attributes.
	 * @return array{class: string, style: string}
	 */
	private static function get_width_attributes( array $attributes, array $design ): array {
		return BlockWidth::get_wrapper_attributes( $attributes, self::ROOT, ! $design['extendTrack'] );
	}

	/**
	 * Takes the product of the large card out of the list.
	 *
	 * It is the first of the list, or the one the block chose when that product
	 * can be shown: published, visible in the catalog and, in a block that hides
	 * out-of-stock products, in stock. Otherwise the first of the list takes its
	 * place. The product chosen leaves the row, so nothing shows twice, and the
	 * limit of products counts the large card.
	 *
	 * @param WC_Product[] $products   Products of the block, in order.
	 * @param array        $attributes Block attributes.
	 * @param array        $design     Normalized design attributes.
	 * @param int          $reference  Reference product of a related or upsell source, or 0.
	 * @return array{0: WC_Product|null, 1: WC_Product[]} The large card's product
	 *                                                    and those of the row.
	 */
	private static function split_featured( array $products, array $attributes, array $design, int $reference ): array {
		$chosen = 'choose' === $design['featuredMode'] ? self::get_chosen_product( $attributes, $reference ) : null;

		if ( ! $chosen ) {
			return array( $products[0] ?? null, array_slice( $products, 1 ) );
		}

		$rest = array_values(
			array_filter(
				$products,
				static function ( $product ) use ( $chosen ) {
					return $product->get_id() !== $chosen->get_id();
				}
			)
		);

		// A product that was not in the list takes the place of the last one.
		if ( count( $rest ) === count( $products ) ) {
			$limit = ProductQuery::get_limit( $attributes, self::NAME );
			$rest  = array_slice( $rest, 0, max( 0, $limit - 1 ) );
		}

		return array( $chosen, $rest );
	}

	/**
	 * The product the block chose for its large card, when it can be shown.
	 *
	 * It must be able to be shown in the row too: published, visible in the
	 * catalog, in stock where the block hides out-of-stock products, and neither
	 * the reference product of a related or upsell source nor a product or a
	 * category the block excludes (the exclusions win over every choice).
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $reference  Reference product of a related or upsell source, or 0.
	 * @return WC_Product|null
	 */
	private static function get_chosen_product( array $attributes, int $reference ): ?WC_Product {
		$id = absint( $attributes['featuredProductId'] ?? 0 );

		if ( $id === $reference || in_array( $id, ProductQuery::sanitize_ids( $attributes['excludeProductIds'] ?? array() ), true ) || self::is_in_excluded_category( $id, $attributes ) ) {
			return null;
		}

		$product = wc_get_product( $id );

		if ( ! $product instanceof WC_Product || 'publish' !== $product->get_status() || ! $product->is_visible() ) {
			return null;
		}

		return self::hides_out_of_stock( $attributes ) && ! $product->is_in_stock() ? null : $product;
	}

	/**
	 * Whether a product is in a category the block excludes, or in one of its
	 * subcategories (as the query's own exclusion counts).
	 *
	 * @param int   $product_id Product ID.
	 * @param array $attributes Block attributes.
	 * @return bool
	 */
	private static function is_in_excluded_category( int $product_id, array $attributes ): bool {
		$excluded = array_slice( ProductQuery::sanitize_ids( $attributes['excludeCategoryIds'] ?? array() ), 0, ProductQuery::MAX_EXCLUSIONS );

		if ( ! $excluded || ! $product_id ) {
			return false;
		}

		$left_out = $excluded;

		foreach ( $excluded as $term_id ) {
			$children = get_term_children( $term_id, 'product_cat' );

			if ( is_array( $children ) ) {
				$left_out = array_merge( $left_out, array_map( 'intval', $children ) );
			}
		}

		return (bool) array_intersect( $left_out, array_map( 'intval', wc_get_product_term_ids( $product_id, 'product_cat' ) ) );
	}

	/**
	 * What goes in the end group of the heading: the arrows with the pause button
	 * before them, or the pause button alone when the arrows sit elsewhere. With
	 * no heading, the group is just the row of controls above the row.
	 *
	 * @param array  $design   Normalized design attributes.
	 * @param int    $total    Products in the row.
	 * @param string $track_id Id of the track.
	 * @return string
	 */
	private static function get_header_controls( array $design, int $total, string $track_id ): string {
		$controls = Controls::render_header( $design, $total, $track_id );

		return '' !== $controls ? $controls : Controls::render_rotation( $design, $total );
	}

	/**
	 * The products of the block: those pinned to the start, then the source's.
	 *
	 * Nothing here reads the cart or the shopper's session.
	 *
	 * @param array $attributes Block attributes.
	 * @param bool  $is_preview Whether this is the editor's preview.
	 * @return WC_Product[]
	 */
	private static function get_products( array $attributes, bool $is_preview ): array {
		$reference = ProductContext::is_context_source( $attributes['source'] )
			? ProductContext::get_reference_id( $attributes, $is_preview )
			: 0;
		$pinned    = self::get_pinned( $attributes, $reference );

		if ( ! $pinned ) {
			return self::get_source_products( $attributes, $reference, $is_preview );
		}

		// The pinned products count in the limit, and the source gives the rest,
		// without them.
		$pinned_ids                      = array_map( array( self::class, 'get_id' ), $pinned );
		$room                            = max( 0, ProductQuery::get_limit( $attributes, self::NAME ) - count( $pinned ) );
		$attributes['excludeProductIds'] = array_merge( ProductQuery::sanitize_ids( $attributes['excludeProductIds'] ?? array() ), $pinned_ids );
		// The query keeps only the first 50 exclusions, so a pinned product can come
		// back from the source: it asks for the whole limit, and the repeated ones
		// are dropped below, leaving at least the room that is left.
		$rest = $room > 0 ? self::get_source_products( $attributes, $reference, $is_preview ) : array();

		// The exclusions are capped, so the pinned products are also filtered out here.
		$rest = array_values(
			array_filter(
				$rest,
				static function ( $product ) use ( $pinned_ids ) {
					return ! in_array( $product->get_id(), $pinned_ids, true );
				}
			)
		);

		return array_merge( $pinned, array_slice( $rest, 0, $room ) );
	}

	/**
	 * The ID of a product, to map over a list of them.
	 *
	 * @param WC_Product $product Product.
	 * @return int
	 */
	private static function get_id( WC_Product $product ): int {
		return $product->get_id();
	}

	/**
	 * The products the block pins to the start of the row.
	 *
	 * They come in the order chosen, ahead of the source, whatever the source and
	 * the filters say. They are the products that can be shown, though: published
	 * and visible in the catalog, and in stock when the block or the store hides
	 * out-of-stock products. The reference product of a related or upsell source
	 * never comes in, and a product the block excludes does not either. The list
	 * of hand-picked products is already the owner's order, so it has no pins.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $reference  Reference product ID, or 0.
	 * @return WC_Product[]
	 */
	private static function get_pinned( array $attributes, int $reference ): array {
		if ( 'manual' === ( $attributes['source'] ?? '' ) ) {
			return array();
		}

		$left_out = array_merge( array( $reference ), ProductQuery::sanitize_ids( $attributes['excludeProductIds'] ?? array() ) );
		$ids      = array_slice(
			array_values( array_diff( ProductQuery::sanitize_ids( $attributes['pinnedProductIds'] ?? array() ), $left_out ) ),
			0,
			ProductQuery::get_limit( $attributes, self::NAME )
		);

		if ( ! $ids ) {
			return array();
		}

		$args = array(
			'include'    => $ids,
			'orderby'    => 'include',
			'limit'      => count( $ids ),
			'return'     => 'objects',
			'status'     => 'publish',
			'visibility' => 'catalog',
		);

		if ( self::hides_out_of_stock( $attributes ) ) {
			$args['stock_status'] = array( 'instock', 'onbackorder' );
		}

		// A category the block excludes takes its products out of the pins too.
		$excluded_categories = array_slice( ProductQuery::sanitize_ids( $attributes['excludeCategoryIds'] ?? array() ), 0, ProductQuery::MAX_EXCLUSIONS );

		if ( $excluded_categories ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Excluded categories (sanitize_ids(), at most MAX_EXCLUSIONS) over the short include list of pinned products.
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => $excluded_categories,
					'operator' => 'NOT IN',
				),
			);
		}

		return array_values(
			array_filter(
				wc_get_products( $args ),
				static function ( $product ) {
					return $product instanceof WC_Product;
				}
			)
		);
	}

	/**
	 * Whether the block hides out-of-stock products: it says so, or the store does.
	 *
	 * @param array $attributes Block attributes.
	 * @return bool
	 */
	private static function hides_out_of_stock( array $attributes ): bool {
		return 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) || 'hide' === ( $attributes['outOfStock'] ?? 'store' );
	}

	/**
	 * The products of the source, with its filters and exclusions.
	 *
	 * A related or upsell source lists the products tied to its reference
	 * product. With none, the block shows the other source it was set to, if
	 * any, and otherwise nothing: the visitor never sees a message. Nothing
	 * here reads the cart or the shopper's session.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $reference  Reference product ID of a related or upsell source.
	 * @param bool  $is_preview Whether this is the editor's preview.
	 * @return WC_Product[]
	 */
	private static function get_source_products( array $attributes, int $reference, bool $is_preview = false ): array {
		$is_recent = RecentlyViewed::SOURCE === $attributes['source'];

		if ( $is_recent || ProductContext::is_context_source( $attributes['source'] ) ) {
			$attributes['contextProductIds'] = $is_recent
				? self::get_recent_ids( $attributes, $is_preview )
				: ProductContext::get_product_ids( $attributes, $reference );
			$products                        = self::query( $attributes );

			if ( ! $products && 'source' === ( $attributes['fallbackMode'] ?? 'hide' ) && in_array( $attributes['fallbackSource'] ?? '', self::FALLBACK_SOURCES, true ) ) {
				$attributes['source']  = $attributes['fallbackSource'];
				$attributes['orderBy'] = 'date';
				$attributes['order']   = 'desc';

				// The reference never shows, here either: it goes first, because the
				// query keeps only the first exclusions.
				if ( $reference ) {
					$attributes['excludeProductIds'] = array_merge( array( $reference ), ProductQuery::sanitize_ids( $attributes['excludeProductIds'] ?? array() ) );
				}

				$products = self::query( $attributes );
			}

			return $products;
		}

		return self::query( $attributes );
	}

	/**
	 * The products the "Recently viewed" source lists: those the visitor opened
	 * when the route draws their cards, an example in the editor's preview, and
	 * none on the page.
	 *
	 * @param array $attributes Block attributes.
	 * @param bool  $is_preview Whether this is the editor's preview.
	 * @return int[]
	 */
	private static function get_recent_ids( array $attributes, bool $is_preview ): array {
		if ( $is_preview ) {
			// The editor never reads anyone's history: it shows the newest products.
			return array_map(
				'intval',
				(array) wc_get_products(
					array(
						'status'     => 'publish',
						'visibility' => 'catalog',
						'limit'      => ProductQuery::get_limit( $attributes, self::NAME ),
						'return'     => 'ids',
					)
				)
			);
		}

		if ( null === self::$recent_ids ) {
			return array();
		}

		return array_values( array_diff( ProductQuery::sanitize_ids( self::$recent_ids ), ProductQuery::sanitize_ids( $attributes['excludeProductIds'] ?? array() ) ) );
	}

	/**
	 * Run the block's query.
	 *
	 * @param array $attributes Block attributes.
	 * @return WC_Product[]
	 */
	private static function query( array $attributes ): array {
		return array_values(
			array_filter(
				// The row never shows how many products match, so nothing counts them.
				ProductQuery::get_results( $attributes, 0, 0, self::NAME, self::QUERY_FEATURES, false )['products'],
				static function ( $product ) {
					return $product instanceof WC_Product;
				}
			)
		);
	}

	/**
	 * Normalize the design attributes against their allowed values.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_design( array $attributes ): array {
		$design = array_merge(
			Design::choices( $attributes, self::DESIGN_CHOICES ),
			Design::switches( $attributes, self::SHOWN_BY_DEFAULT, true ),
			Design::switches( $attributes, self::HIDDEN_BY_DEFAULT, false ),
			Design::colors( $attributes, array_keys( self::DESIGN_COLORS ) ),
			Design::sizes( $attributes, self::SIZES ),
			CardElements::get_design( $attributes )
		);

		foreach ( self::VISIBLE as $name => list( $default, $min, $max ) ) {
			$design[ $name ] = Design::number( $attributes[ $name ] ?? null, $default, $min, $max );
		}

		foreach ( array_merge( self::PEEK, self::ARROWS ) as $name => $default ) {
			$design[ $name ] = isset( $attributes[ $name ] ) ? (bool) $attributes[ $name ] : $default;
		}

		list( $default_interval, $min_interval, $max_interval ) = self::ROTATE_INTERVAL;

		$design['rotateInterval'] = Design::number( $attributes['rotateInterval'] ?? null, $default_interval, $min_interval, $max_interval );

		self::normalize_motion( $design, $attributes );

		// The loop leaves out the two rows: with an odd number of products the first
		// copy would fill the empty place of the last column and shift the grid.
		if ( 'loop' === $design['endAction'] && 'two-rows' === $design['arrangement'] ) {
			$design['endAction'] = 'stop';
		}

		// The centered arrangement always loops: its current card is in the
		// middle, so a row with ends would start with an empty place before the
		// first product and end with one after the last. In the loop the last
		// product is before the first. A marquee, which has no loop, is never
		// centered: normalize_motion() says so.
		if ( 'centered' === $design['arrangement'] ) {
			$design['endAction'] = 'loop';
		}

		$design['endCard']          = (int) ( 'card' === $design['endAction'] && null !== Header::get_view_all( $attributes ) );
		$design['descriptionLines'] = Design::number( $attributes['descriptionLines'] ?? null, self::DEFAULT_DESCRIPTION_LINES, 1, self::MAX_DESCRIPTION_LINES );

		// Typography of the card's texts. Empty is the layout's and the theme's;
		// a value outside the limits is dropped, not corrected.
		foreach ( self::TYPOGRAPHY_ELEMENTS as $element ) {
			$design[ $element . 'LineHeight' ]    = Design::decimal( $attributes[ $element . 'LineHeight' ] ?? '', self::LINE_HEIGHT_LIMITS[0], self::LINE_HEIGHT_LIMITS[1] );
			$design[ $element . 'LetterSpacing' ] = Design::decimal( $attributes[ $element . 'LetterSpacing' ] ?? '', self::LETTER_SPACING_LIMITS[0], self::LETTER_SPACING_LIMITS[1] );
		}

		list( $default_fade, $min_fade, $max_fade ) = self::FADE_WIDTH;

		$design['fadeWidth'] = Design::number( $attributes['fadeWidth'] ?? null, $default_fade, $min_fade, $max_fade );

		// The row reaches the edges of the window only in a full-width block.
		$design['extendTrack'] = $design['extendTrack'] && 'full' === ( $attributes['align'] ?? '' );

		// A gradient needs both of its colors; the angle is a turn of 0 to 360 degrees.
		$design['cardGradient']      = 'gradient' === $design['cardBackgroundMode'] && '' !== $design['cardGradientStartColor'] && '' !== $design['cardGradientEndColor'];
		$design['cardGradientAngle'] = Design::number( $attributes['cardGradientAngle'] ?? null, 180, 0, 360 );

		// Text set for the out-of-stock badge; empty uses WooCommerce's.
		$text                     = trim( wp_strip_all_tags( (string) ( $attributes['stockBadgeText'] ?? '' ) ) );
		$design['stockBadgeText'] = function_exists( 'mb_substr' ) ? mb_substr( $text, 0, self::MAX_LABEL_LENGTH ) : substr( $text, 0, self::MAX_LABEL_LENGTH );

		$border_width = (string) ( $attributes['cardBorderWidth'] ?? '' );

		$design['cardBorderWidth'] = preg_match( '/^\d{1,2}(\.\d+)?(px|em|rem)$/', $border_width ) ? $border_width : '';

		// A border color or style on its own still needs a width to show.
		if ( '' === $design['cardBorderWidth'] && ( '' !== $design['cardBorderColor'] || ! in_array( $design['cardBorderStyle'], array( '', 'none' ), true ) ) ) {
			$design['cardBorderWidth'] = '1px';
		}

		// Values from the Button panel, as CSS by variable suffix.
		$design['button'] = ThemeButton::get_values( $attributes, 'button', $design['buttonStyle'] );

		return $design;
	}

	/**
	 * Movement of the row: "none", "rotation" (the row turns by itself, step by
	 * step) or "marquee" (it moves without stopping). A block saved before there
	 * were choices has only the switch "rotate", which means "rotation".
	 *
	 * The marquee needs a row of several columns in one line (not the spotlight,
	 * the centered arrangement or the two rows): elsewhere the block does not move.
	 * A marquee has no ends, so it takes the arrows, the indicators, the "View
	 * all" card and the loop away, and it never moves with the row paused either.
	 *
	 * @param array $design     Normalized design attributes, changed in place.
	 * @param array $attributes Block attributes.
	 */
	private static function normalize_motion( array &$design, array $attributes ): void {
		$motion = $attributes['motion'] ?? '';

		if ( ! in_array( $motion, self::MOTIONS, true ) ) {
			$motion = $design['rotate'] ? 'rotation' : 'none';
		}

		if ( 'marquee' === $motion && ( ! in_array( $design['arrangement'], array( 'row', 'featured' ), true ) || $design['visibleDesktop'] < 2 ) ) {
			$motion = 'none';
		}

		$design['motion']  = $motion;
		$design['rotate']  = 'rotation' === $motion;
		$design['marquee'] = 'marquee' === $motion;

		if ( ! $design['marquee'] ) {
			return;
		}

		$design['endAction']        = 'stop';
		$design['arrowsPosition']   = 'none';
		$design['indicatorDesktop'] = 'none';
		$design['indicatorMobile']  = 'none';
	}

	/**
	 * Whether the current card of the centered arrangement has a shadow chosen
	 * for it.
	 *
	 * @param array $design Normalized design attributes.
	 * @return bool
	 */
	private static function has_active_shadow( array $design ): bool {
		return 'centered' === $design['arrangement'] && 'none' !== $design['activeCardShadow'];
	}

	/**
	 * Whether cards cast a shadow: the soft style has one of its own, a strength
	 * can be chosen, and a color alone gives the medium one; "none" turns it off.
	 *
	 * @param array $design Normalized design attributes.
	 * @return bool
	 */
	private static function has_card_shadow( array $design ): bool {
		// The active card's shadow needs the room the row leaves for shadows.
		if ( self::has_active_shadow( $design ) ) {
			return true;
		}

		if ( 'none' === $design['cardShadow'] ) {
			return false;
		}

		return in_array( $design['cardStyle'], array( 'elevated', 'soft' ), true )
			|| in_array( $design['cardShadow'], array( 'subtle', 'medium', 'strong' ), true )
			|| '' !== $design['cardShadowColor'];
	}

	/**
	 * Whether cards have a visible surface (outline, background or shadow).
	 *
	 * @param array $design Normalized design attributes.
	 * @return bool
	 */
	private static function has_card_surface( array $design ): bool {
		return 'plain' !== $design['cardStyle']
			|| ( '' !== $design['cardBorderWidth'] && 'none' !== $design['cardBorderStyle'] )
			|| '' !== $design['cardBackgroundColor']
			|| in_array( $design['cardShadow'], array( 'subtle', 'medium', 'strong' ), true );
	}

	/**
	 * Whether every product fits in view at a screen size.
	 *
	 * This is the server's estimate for the first paint. A block narrower
	 * than the screen can only fit fewer cards, never more, so the estimate
	 * errs to one side: it may call a row static that scrolls, and the
	 * scrolling still works, because card widths come from CSS.
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $device "Desktop", "Tablet" or "Mobile".
	 * @param int    $total  Products in the row.
	 * @return bool
	 */
	public static function fits( array $design, string $device, int $total ): bool {
		return self::get_columns( $design, $device, Controls::count_items( $design, $total ) ) <= $design[ 'visible' . $device ];
	}

	/**
	 * Whether the row has two lines at a screen size: the two-rows arrangement,
	 * when there are more items than columns in view. With fewer it is a single
	 * line, with no empty space under it.
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $device "Desktop", "Tablet" or "Mobile".
	 * @param int    $items  Items in the row (products and the "View all" card).
	 * @return bool
	 */
	public static function has_two_rows( array $design, string $device, int $items ): bool {
		return 'two-rows' === $design['arrangement'] && $items > $design[ 'visible' . $device ];
	}

	/**
	 * Columns the row takes at a screen size: one for each item, or one for each
	 * pair when it has two lines.
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $device "Desktop", "Tablet" or "Mobile".
	 * @param int    $items  Items in the row.
	 * @return int
	 */
	private static function get_columns( array $design, string $device, int $items ): int {
		return self::has_two_rows( $design, $device, $items ) ? (int) ceil( $items / 2 ) : $items;
	}

	/**
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $total ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'ratio-' . str_replace( ':', '-', $design['imageRatio'] ),
			$modifier . 'card-' . $design['cardStyle'],
			$modifier . 'layout-' . $design['cardLayout'],
			$modifier . 'align-' . $design['contentAlign'],
			$modifier . 'hover-' . $design['hoverEffect'],
			$modifier . 'fit-' . $design['imageFit'],
			$modifier . 'badge-' . $design['badgePosition'],
			$modifier . 'button-' . $design['buttonStyle'],
		);

		// How the row is arranged: the plain row of the F1 has no class.
		if ( 'row' !== $design['arrangement'] ) {
			$classes[] = $modifier . 'arrangement-' . $design['arrangement'];
		}

		// A featured card with no row beside it stands alone.
		if ( 'featured' === $design['arrangement'] && ! $total ) {
			$classes[] = $modifier . 'featured-alone';
		}

		if ( $design['cardGradient'] ) {
			$classes[] = $modifier . 'card-gradient';
		}

		if ( $design['extendTrack'] ) {
			$classes[] = $modifier . 'extend-track';
		}

		if ( $design['fadeEdges'] ) {
			$classes[] = $modifier . 'fade-edges';
		}

		// The current card of the centered arrangement can cast a shadow of its own.
		if ( self::has_active_shadow( $design ) ) {
			$classes[] = $modifier . 'has-active-shadow';
		}

		if ( self::has_card_surface( $design ) ) {
			$classes[] = $modifier . 'card-surface';
		}

		// The row scrolls, so it clips what is outside it: a shadow needs room.
		if ( self::has_card_shadow( $design ) ) {
			$classes[] = $modifier . 'card-shadow';
		}

		if ( 'full' === $design['buttonWidth'] ) {
			$classes[] = $modifier . 'button-full';
		}

		if ( $design['dimOutOfStock'] ) {
			$classes[] = $modifier . 'dim-out-of-stock';
		}

		if ( ! $design['equalHeight'] ) {
			$classes[] = $modifier . 'auto-height';
		}

		// Shapes and places that only differ from the default when chosen.
		$classes[] = $modifier . 'image-hover-' . $design['imageHover'];
		$classes[] = $modifier . 'arrow-shape-' . $design['arrowShape'];
		$classes[] = $modifier . 'indicator-shape-' . $design['indicatorShape'];
		$classes[] = $modifier . 'indicator-at-' . $design['indicatorPosition'];
		$classes[] = $modifier . 'header-' . $design['headerAlign'];

		foreach ( array( 'Desktop', 'Tablet', 'Mobile' ) as $device ) {
			$name = strtolower( $device );

			if ( self::has_two_rows( $design, $device, Controls::count_items( $design, $total ) ) ) {
				$classes[] = 'has-rows-' . $name;
			}

			if ( self::fits( $design, $device, $total ) ) {
				$classes[] = 'is-static-' . $name;
			} elseif ( $design[ 'peek' . $device ] ) {
				// A cut-off card only shows when there is a next one.
				$classes[] = 'has-peek-' . $name;
			}
		}

		return implode(
			' ',
			array_merge(
				$classes,
				Controls::get_classes( $design, $total ),
				CardElements::get_classes( $design, $modifier ),
				Design::set_classes( $design, self::SET_VALUE_CLASSES, $modifier . 'has-' ),
				ThemeButton::get_classes( $design['button'], $modifier . 'has-' )
			)
		);
	}

	/**
	 * Cards in view per screen size, as CSS variables.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $total  Products in the row.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, int $total ): string {
		return sprintf(
			'--wpdefcs-visible-desktop:%1$d;--wpdefcs-visible-tablet:%2$d;--wpdefcs-visible-mobile:%3$d;--wpdefcs-peek-desktop:%4$d;--wpdefcs-peek-tablet:%5$d;--wpdefcs-peek-mobile:%6$d;',
			$design['visibleDesktop'],
			$design['visibleTablet'],
			$design['visibleMobile'],
			(int) ( $design['peekDesktop'] && ! self::fits( $design, 'Desktop', $total ) ),
			(int) ( $design['peekTablet'] && ! self::fits( $design, 'Tablet', $total ) ),
			(int) ( $design['peekMobile'] && ! self::fits( $design, 'Mobile', $total ) )
		);
	}

	/**
	 * CSS variables for the values set in the block's design panels.
	 *
	 * They are inline on the block, so they override the defaults that come
	 * with each card style.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_design_style( array $design ): string {
		$variables = Design::variables( $design, self::DESIGN_COLORS );

		// A gradient takes the place of the solid color of the card's background;
		// going back to a solid color gives the old look again.
		if ( $design['cardGradient'] ) {
			unset( $variables['--wpdefcs-card-bg'] );
		}

		$variables['--wpdefcs-card-border-width'] = $design['cardBorderWidth'];
		$variables['--wpdefcs-card-border-style'] = $design['cardBorderStyle'];
		$variables['--wpdefcs-card-shadow']       = self::CARD_SHADOWS[ $design['cardShadow'] ] ?? '';

		// The shadow of the active card, only in the layout that has one.
		if ( 'centered' === $design['arrangement'] && 'none' !== $design['activeCardShadow'] ) {
			$variables['--wpdefcs-active-card-shadow'] = self::CARD_SHADOWS[ $design['activeCardShadow'] ];
		}

		// A shadow color is drawn by the stylesheet, which mixes it with
		// transparency: inline styles cannot carry color functions.
		if ( '' !== $design['cardShadowColor'] && 'none' !== $design['cardShadow'] ) {
			$variables['--wpdefcs-card-shadow-shape'] = self::CARD_SHADOW_SHAPES[ $design['cardShadow'] ] ?? self::CARD_SHADOW_SHAPES['medium'];
		}

		$variables += Design::variables(
			$design,
			array_map(
				static function ( $size ) {
					return $size[0];
				},
				self::SIZES
			)
		);
		$variables += ThemeButton::get_variables( $design['button'] );
		$variables += CardElements::get_overlay_variables( $design );

		if ( $design['showDescription'] ) {
			$variables['--wpdefcs-description-lines'] = $design['descriptionLines'];
		}

		foreach ( self::TYPOGRAPHY_ELEMENTS as $element ) {
			$prefix = '--wpdefcs-' . $element . '-';

			if ( '' !== $design[ $element . 'Weight' ] ) {
				$variables[ $prefix . 'weight' ] = $design[ $element . 'Weight' ];
			}

			if ( '' !== $design[ $element . 'LineHeight' ] ) {
				$variables[ $prefix . 'line-height' ] = $design[ $element . 'LineHeight' ];
			}

			if ( '' !== $design[ $element . 'Transform' ] ) {
				$variables[ $prefix . 'transform' ] = $design[ $element . 'Transform' ];
			}

			if ( '' !== $design[ $element . 'LetterSpacing' ] ) {
				$variables[ $prefix . 'letter-spacing' ] = $design[ $element . 'LetterSpacing' ] . 'em';
			}
		}

		if ( $design['fadeEdges'] ) {
			$variables['--wpdefcs-fade-width'] = $design['fadeWidth'] . 'px';
		}

		if ( $design['cardGradient'] ) {
			$variables['--wpdefcs-card-gradient-angle'] = $design['cardGradientAngle'] . 'deg';
		}

		return CssValue::declarations( $variables );
	}

	/**
	 * A message for the editor preview.
	 *
	 * @param string $message Message.
	 * @return string
	 */
	private static function render_notice( string $message ): string {
		return sprintf( '<div class="%1$s__notice">%2$s</div>', self::ROOT, esc_html( $message ) );
	}
}
