<?php
/**
 * Server-side rendering for the Product Grid block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductGrid\ShopperControls;
use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CardElements;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\ProductList;
use WPDef\CommerceStudio\Design\ThemeButton;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductQuery;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/product-grid.
 */
final class ProductGrid {

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-product-grid';

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'imageRatio'            => array( '1:1', '4:5', '3:4', '4:3', '16:9' ),
		'cardStyle'             => ProductList::CARD_STYLES,
		'cardLayout'            => array( 'stacked', 'overlay', 'horizontal' ),
		'contentAlign'          => CardElements::CONTENT_ALIGN,
		'cardBorderStyle'       => array( '', 'solid', 'dashed', 'dotted', 'none' ),
		'cardShadow'            => array( 'auto', 'none', 'subtle', 'medium', 'strong' ),
		'hoverEffect'           => ProductList::HOVER_EFFECTS,
		'imageFit'              => array( 'cover', 'contain' ),
		'badgePosition'         => array( 'start', 'end' ),
		'stockBadgePosition'    => array( 'end', 'start' ),
		'buttonStyle'           => ProductList::BUTTON_STYLES,
		'buttonWidth'           => ProductList::BUTTON_WIDTHS,
		'headerAlign'           => array( 'start', 'center' ),
		'controlsAlign'         => array( 'split', 'start', 'center', 'end' ),
		'tabStyle'              => array( 'pill', 'underline', 'solid' ),
		'featuredStyle'         => array( 'split', 'banner' ),
		'featuredImagePosition' => array( 'start', 'end' ),
		'featuredButtonStyle'   => array( '', 'theme', 'outline', 'link' ),
		'featuredButtonWidth'   => array( '', 'auto', 'full' ),
	);

	/**
	 * Elements shown unless turned off, and those hidden unless turned on.
	 */
	const SHOWN_BY_DEFAULT = array( 'showRating', 'showPrice', 'showButton', 'showSaleBadge', 'showSaving', 'showStockBadge', 'showSortLabel', 'showFeaturedLabel', 'featuredShowDescription' );

	const HIDDEN_BY_DEFAULT = array( 'featuredFirst', 'showDescription', 'dimOutOfStock', 'quickBuy' );

	/**
	 * Color attributes and the CSS variable each one sets on the grid.
	 * Button colors are read by ThemeButton.
	 */
	const DESIGN_COLORS = array(
		'cardBackgroundColor'          => '--wpdefcs-card-bg',
		'cardBorderColor'              => '--wpdefcs-card-border-color',
		'imageBackgroundColor'         => '--wpdefcs-image-bg',
		'titleColor'                   => '--wpdefcs-title-color',
		'priceColor'                   => '--wpdefcs-price-color',
		'ratingColor'                  => '--wpdefcs-rating-color',
		'badgeBackgroundColor'         => '--wpdefcs-badge-bg',
		'badgeTextColor'               => '--wpdefcs-badge-color',
		'stockBadgeTextColor'          => '--wpdefcs-stock-badge-color',
		'stockBadgeBackgroundColor'    => '--wpdefcs-stock-badge-bg',
		'descriptionColor'             => '--wpdefcs-description-color',
		'featuredBackgroundColor'      => '--wpdefcs-featured-bg',
		'featuredTitleColor'           => '--wpdefcs-featured-title-color',
		'featuredPriceColor'           => '--wpdefcs-featured-price-color',
		'featuredDescriptionColor'     => '--wpdefcs-featured-description-color',
		'featuredLabelColor'           => '--wpdefcs-featured-label-color',
		'featuredLabelBackgroundColor' => '--wpdefcs-featured-label-bg',
		'overlayColor'                 => '--wpdefcs-overlay-color',
		'overlayTextColor'             => '--wpdefcs-overlay-text-color',
		'tabTextColor'                 => '--wpdefcs-tab-color',
		'tabBackgroundColor'           => '--wpdefcs-tab-bg',
		'tabBorderColor'               => '--wpdefcs-tab-border',
		'tabActiveTextColor'           => '--wpdefcs-tab-active-color',
		'tabActiveColor'               => '--wpdefcs-tab-active-bg',
		'sortTextColor'                => '--wpdefcs-sort-color',
		'sortBackgroundColor'          => '--wpdefcs-sort-bg',
		'sortBorderColor'              => '--wpdefcs-sort-border',
		'headerLabelColor'             => '--wpdefcs-header-label-color',
		'headerLabelBackgroundColor'   => '--wpdefcs-header-label-bg',
		'headerTitleColor'             => '--wpdefcs-header-title-color',
		'headerHighlightColor'         => '--wpdefcs-header-highlight-color',
		'headerSubtitleColor'          => '--wpdefcs-header-subtitle-color',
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
	 * Size attributes: the CSS variable each one sets on the grid, and the
	 * theme preset type it can reference. Button sizes are read by
	 * ThemeButton.
	 *
	 * Each stores a preset ("var:preset|spacing|50"), a typed length ("24px")
	 * or nothing, which keeps the default of the grid or of its card style.
	 * Sizes without a preset type accept typed lengths only.
	 */
	const SIZES = array(
		'gap'                     => array( '--wpdefcs-gap', 'spacing' ),
		'rowGap'                  => array( '--wpdefcs-row-gap', 'spacing' ),
		'cardPadding'             => array( '--wpdefcs-card-padding', 'spacing' ),
		'radius'                  => array( '--wpdefcs-radius', 'border-radius' ),
		'titleSize'               => array( '--wpdefcs-title-size', 'font-size' ),
		'descriptionSize'         => array( '--wpdefcs-description-size', 'font-size' ),
		'priceSize'               => array( '--wpdefcs-price-size', 'font-size' ),
		'featuredImageWidth'      => array( '--wpdefcs-featured-image-width', '' ),
		'featuredTitleSize'       => array( '--wpdefcs-featured-title-size', 'font-size' ),
		'featuredDescriptionSize' => array( '--wpdefcs-featured-description-size', 'font-size' ),
		'featuredPriceSize'       => array( '--wpdefcs-featured-price-size', 'font-size' ),
		'featuredPadding'         => array( '--wpdefcs-featured-padding', 'spacing' ),
		'featuredRadius'          => array( '--wpdefcs-featured-radius', 'border-radius' ),
		'imageWidth'              => array( '--wpdefcs-image-width', '' ),
		'controlsFontSize'        => array( '--wpdefcs-controls-font-size', 'font-size' ),
		'tabRadius'               => array( '--wpdefcs-tab-radius', 'border-radius' ),
		'tabGap'                  => array( '--wpdefcs-tab-gap', 'spacing' ),
		'sortRadius'              => array( '--wpdefcs-sort-radius', 'border-radius' ),
		'headerLabelSize'         => array( '--wpdefcs-header-label-size', 'font-size' ),
		'headerLabelRadius'       => array( '--wpdefcs-header-label-radius', 'border-radius' ),
		'headerTitleSize'         => array( '--wpdefcs-header-title-size', 'font-size' ),
		'headerSubtitleSize'      => array( '--wpdefcs-header-subtitle-size', 'font-size' ),
	) + CardElements::SIZES;

	/**
	 * Values that get a wrapper class when set, by attribute.
	 *
	 * Some defaults are kept in :where() so themes can restyle the element;
	 * themes that style form fields, links or headings directly would also
	 * override what is chosen in the panel. These classes let a chosen value
	 * win.
	 */
	const SET_VALUE_CLASSES = array(
		'titleColor'          => 'title-color',
		'priceColor'          => 'price-color',
		'tabTextColor'        => 'tab-color',
		'tabActiveTextColor'  => 'tab-active-color',
		'controlsFontSize'    => 'controls-font-size',
		'sortTextColor'       => 'sort-color',
		'sortBackgroundColor' => 'sort-bg',
		'sortBorderColor'     => 'sort-border',
		'sortRadius'          => 'sort-radius',
		'featuredTitleColor'  => 'featured-title-color',
		'featuredPriceColor'  => 'featured-price-color',
		'headerTitleSize'     => 'header-title-size',
		'headerSubtitleSize'  => 'header-subtitle-size',
		'headerTitleColor'    => 'header-title-color',
		'headerSubtitleColor' => 'header-subtitle-color',
	);

	/**
	 * Lines of short description shown on a card, by default and at most.
	 */
	const DEFAULT_DESCRIPTION_LINES = 2;

	const MAX_DESCRIPTION_LINES = 10;

	const DEFAULT_FEATURED_DESCRIPTION_LINES = 4;

	/**
	 * Longest text for the featured product's label and the out-of-stock
	 * badge.
	 */
	const MAX_LABEL_LENGTH = 40;

	/**
	 * Column ranges per device: default, minimum, maximum.
	 */
	const COLUMNS = array(
		'columnsDesktop' => array( 4, 1, 6 ),
		'columnsTablet'  => array( 3, 1, 4 ),
		'columnsMobile'  => array( 1, 1, 2 ),
	);

	/**
	 * Allowed tags for the product title.
	 */
	const TITLE_TAGS = array( 'h3', 'h2', 'h4', 'h5', 'h6', 'p' );

	/**
	 * Allowed tags for the title above the products.
	 */
	const HEADING_TAGS = array( 'h2', 'h3', 'h4', 'h5', 'h6', 'p' );

	/**
	 * Whether the buttons of the grid being drawn are marked for the script
	 * that adds to the cart without reloading. Never in the editor's preview.
	 *
	 * @var bool
	 */
	private static $marks_purchases = false;

	/**
	 * Whether a button of the grid being drawn was marked.
	 *
	 * @var bool
	 */
	private static $has_purchase = false;

	/**
	 * Render the block.
	 *
	 * Visitors never see configuration or empty-source messages; those only
	 * appear in the editor preview, which is served through the REST API.
	 * The one exception is a shopper's category tab with no products.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function render( array $attributes ): string {
		$is_editor_preview = EditorPreview::allows( wp_is_serving_rest_request() );

		if ( ! function_exists( 'wc_get_products' ) ) {
			return $is_editor_preview
				? self::render_notice( __( 'WooCommerce must be active to display products.', 'definitivo-commerce-studio' ), $attributes )
				: '';
		}

		if ( ! in_array( $attributes['source'] ?? '', ProductQuery::SOURCES, true ) ) {
			return $is_editor_preview
				? self::render_notice( __( 'Choose a product source to start this grid.', 'definitivo-commerce-studio' ), $attributes )
				: '';
		}

		$controls    = ShopperControls::resolve( $attributes );
		$active_term = $controls ? $controls['activeTerm'] : null;
		$results     = ProductQuery::get_results(
			$controls ? ShopperControls::apply_sort( $attributes, $controls ) : $attributes,
			$active_term ? $active_term->term_id : 0,
			$controls ? $controls['limit'] : 0
		);
		$products    = $results['products'];

		// A category tab that matches nothing keeps the controls on screen, so
		// the shopper can go back to another tab.
		if ( ! $products && ! $active_term ) {
			return $is_editor_preview
				? self::render_notice( __( 'No products match this source yet. Choose another source or adjust its settings.', 'definitivo-commerce-studio' ), $attributes )
				: '';
		}

		$design    = self::get_design( $attributes );
		$title_tag = in_array( $attributes['titleTag'] ?? '', self::TITLE_TAGS, true )
			? $attributes['titleTag']
			: self::TITLE_TAGS[0];

		$cards = '';
		$shown = 0;

		// The editor's preview buys nothing: its buttons carry no mark.
		self::$marks_purchases = ! $is_editor_preview;
		self::$has_purchase    = false;

		foreach ( $products as $product ) {
			if ( $product instanceof WC_Product ) {
				$cards .= self::render_card( $product, $design, $title_tag, $design['featuredFirst'] && 0 === $shown ? self::get_featured( $attributes, $design ) : null );
				++$shown;
			}
		}

		$content = $cards
			? '<ul class="wpdefcs-product-grid__items">' . $cards . '</ul>'
			: sprintf(
				'<p class="wpdefcs-product-grid__empty">%s</p>',
				esc_html__( 'No products in this category yet.', 'definitivo-commerce-studio' )
			);

		$interactive_attributes = '';

		if ( $controls ) {
			$content                = ShopperControls::render( $controls, $is_editor_preview )
				. $content
				. ShopperControls::render_load_more( $controls, $shown, $results['total'], $is_editor_preview );
			$interactive_attributes = ShopperControls::get_interactive_attributes( $controls );

			if ( ! $is_editor_preview ) {
				wp_enqueue_script_module( ShopperControls::VIEW_SCRIPT_MODULE );
			}
		}

		// What the script needs to add a product to the cart without reloading.
		// A grid with shopper controls carries it even when no product on show
		// can be bought here: another tab or the next batch may bring one, and
		// the update swaps what is inside the grid, not the grid itself.
		if ( $design['showButton'] && ! $is_editor_preview && ( self::$has_purchase || $controls ) ) {
			$interactive_attributes .= self::get_cart_attributes( $design['quickBuy'] );

			if ( self::$has_purchase ) {
				wp_enqueue_script_module( ShopperControls::VIEW_SCRIPT_MODULE );
			}
		}

		// What the editor should know about the tabs (a tab left out, tabs
		// hidden); visitors never read it.
		if ( $is_editor_preview ) {
			$content = ShopperControls::get_tab_notice( $attributes ) . $content;
		}

		$content = self::render_header( $attributes ) . $content;

		$width    = BlockWidth::get_wrapper_attributes( $attributes, self::ROOT );
		$backdrop = Backdrop::render( $attributes, self::ROOT );

		return sprintf(
			'<div %1$s%2$s>%4$s%3$s</div>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design ) . $width['class'] . ProductList::get_font_classes( $attributes, self::ROOT ) . ( Scheme::is_dark( $attributes ) ? ' ' . self::ROOT . '--scheme-dark' : '' ) . ( '' !== $backdrop ? ' ' . self::ROOT . '--has-backdrop' : '' ),
					'style' => sprintf(
						'--wpdefcs-columns-desktop:%1$d;--wpdefcs-columns-tablet:%2$d;--wpdefcs-columns-mobile:%3$d;',
						$design['columnsDesktop'],
						$design['columnsTablet'],
						$design['columnsMobile']
					) . self::get_design_style( $design ) . CssValue::declarations( ProductList::get_variables( $attributes ) + Backdrop::get_variables( $attributes ) ) . $width['style'],
				)
			),
			$interactive_attributes,
			$content,
			$backdrop
		);
	}

	/**
	 * Normalize the design attributes against their allowed values.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	private static function get_design( array $attributes ): array {
		$design = array_merge(
			Design::choices( $attributes, self::DESIGN_CHOICES ),
			Design::switches( $attributes, self::SHOWN_BY_DEFAULT, true ),
			Design::switches( $attributes, self::HIDDEN_BY_DEFAULT, false ),
			Design::colors( $attributes, array_keys( self::DESIGN_COLORS ) ),
			Design::sizes( $attributes, self::SIZES ),
			CardElements::get_typography( $attributes ),
			CardElements::get_design( $attributes )
		);

		foreach ( self::COLUMNS as $name => list( $default, $min, $max ) ) {
			$design[ $name ] = Design::number( $attributes[ $name ] ?? null, $default, $min, $max );
		}

		$design['descriptionLines']         = Design::number( $attributes['descriptionLines'] ?? null, self::DEFAULT_DESCRIPTION_LINES, 1, self::MAX_DESCRIPTION_LINES );
		$design['featuredDescriptionLines'] = Design::number( $attributes['featuredDescriptionLines'] ?? null, self::DEFAULT_FEATURED_DESCRIPTION_LINES, 1, self::MAX_DESCRIPTION_LINES );

		// Text set for the out-of-stock badge; empty uses WooCommerce's.
		$design['stockBadgeText'] = self::get_label_text( $attributes['stockBadgeText'] ?? '' );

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
	 * Whether cards have a visible surface (outline, background or shadow).
	 *
	 * Such cards round their own corners and pad their content; plain cards
	 * round only the image.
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
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design ): string {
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
			$modifier . 'controls-' . $design['controlsAlign'],
			$modifier . 'tabs-' . $design['tabStyle'],
			$modifier . 'button-' . $design['buttonStyle'],
		);

		if ( 'center' === $design['headerAlign'] ) {
			$classes[] = $modifier . 'header-center';
		}

		if ( self::has_card_surface( $design ) ) {
			$classes[] = $modifier . 'card-surface';
		}

		if ( 'full' === $design['buttonWidth'] ) {
			$classes[] = $modifier . 'button-full';
		}

		if ( $design['featuredFirst'] ) {
			$classes[] = $modifier . 'featured-first';
			$classes[] = $modifier . 'featured-' . $design['featuredStyle'];

			if ( 'end' === $design['featuredImagePosition'] ) {
				$classes[] = $modifier . 'featured-image-end';
			}
		}

		if ( ! $design['showSortLabel'] ) {
			$classes[] = $modifier . 'sort-label-hidden';
		}

		if ( $design['dimOutOfStock'] ) {
			$classes[] = $modifier . 'dim-out-of-stock';
		}

		return implode(
			' ',
			array_merge(
				$classes,
				CardElements::get_classes( $design, $modifier ),
				Design::set_classes( $design, self::SET_VALUE_CLASSES + CardElements::get_typography_classes(), $modifier . 'has-' ),
				ThemeButton::get_classes( $design['button'], $modifier . 'has-' )
			)
		);
	}

	/**
	 * CSS variables for the values set in the block's design panels.
	 *
	 * They are inline on the grid, so they override the defaults that come
	 * with each card style.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_design_style( array $design ): string {
		$variables = Design::variables( $design, self::DESIGN_COLORS );

		$variables['--wpdefcs-card-border-width'] = $design['cardBorderWidth'];
		$variables['--wpdefcs-card-border-style'] = $design['cardBorderStyle'];
		$variables['--wpdefcs-card-shadow']       = self::CARD_SHADOWS[ $design['cardShadow'] ] ?? '';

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
		$variables += CardElements::get_typography_variables( $design );
		$variables += CardElements::get_overlay_variables( $design );

		if ( $design['showDescription'] ) {
			$variables['--wpdefcs-description-lines'] = $design['descriptionLines'];
		}

		if ( $design['featuredFirst'] ) {
			$variables['--wpdefcs-featured-description-lines'] = $design['featuredDescriptionLines'];
		}

		return CssValue::declarations( $variables );
	}

	/**
	 * Render one product card.
	 *
	 * The image link is hidden from assistive technology because the title
	 * link already announces the same destination.
	 *
	 * @param WC_Product $product   Product.
	 * @param array      $design    Normalized design attributes.
	 * @param string     $title_tag Title element.
	 * @param array|null $featured  For the highlighted first product, its
	 *                              settings (see get_featured()); null for
	 *                              other products.
	 * @return string
	 */
	private static function render_card( WC_Product $product, array $design, string $title_tag, ?array $featured = null ): string {
		$url             = $product->get_permalink();
		$is_featured     = null !== $featured;
		$is_out_of_stock = ! $product->is_in_stock();
		$buys            = $design['showButton'] && self::$marks_purchases && self::buys_without_reload( $product );
		$opens_quick_buy = $design['showButton'] && self::$marks_purchases && self::opens_quick_buy( $product, $design );

		if ( $buys || $opens_quick_buy ) {
			self::$has_purchase = true;
		}

		// What the button says after a purchase is drawn over the image, which
		// is why its region sits here and not beside the button.
		$media = sprintf(
			'<div class="wpdefcs-product-grid__media"><a class="wpdefcs-product-grid__image-link" href="%1$s" tabindex="-1" aria-hidden="true">%2$s</a>%3$s%4$s</div>',
			esc_url( $url ),
			ProductMarkup::image( $product, 'wpdefcs-product-grid__image', self::get_image_sizes( $design, $is_featured ) ),
			self::render_badges( $product, $design, $is_out_of_stock ),
			$buys || $opens_quick_buy ? '<div class="wpdefcs-product-grid__cart-status" role="status" data-wpdefcs-cart-status></div>' : ''
		);

		$content = $is_featured && '' !== $featured['label']
			? sprintf( '<span class="wpdefcs-product-grid__featured-label">%s</span>', esc_html( $featured['label'] ) )
			: '';

		$content .= sprintf(
			'<%1$s class="wpdefcs-product-grid__title"><a href="%2$s">%3$s</a></%1$s>',
			tag_escape( $title_tag ),
			esc_url( $url ),
			esc_html( $product->get_name() )
		);

		$show_description = $is_featured ? $design['featuredShowDescription'] : $design['showDescription'];
		$description      = $show_description ? ProductMarkup::short_description( $product ) : '';

		if ( '' !== $description ) {
			$content .= sprintf(
				'<p class="wpdefcs-product-grid__description">%s</p>',
				esc_html( $description )
			);
		}

		if ( $design['showRating'] && $product->get_rating_count() > 0 ) {
			$content .= ProductMarkup::rating( (float) $product->get_average_rating(), self::ROOT );
		}

		$price = $design['showPrice'] ? ProductMarkup::price( $product ) : '';

		if ( '' !== $price ) {
			$content .= sprintf(
				'<div class="wpdefcs-product-grid__price">%1$s%2$s</div>',
				$price,
				$design['showSaving'] ? ProductList::render_saving( $product, self::ROOT ) : ''
			);
		}

		if ( $design['showButton'] ) {
			$button_style = $is_featured ? $featured['button_style'] : $design['buttonStyle'];
			$button       = ProductMarkup::button( $product, 'wpdefcs-product-grid__button' );

			// The mark the script reads. The link stays for everyone else, and for
			// visitors without the script: it adds the product and reloads.
			if ( $buys ) {
				$button = preg_replace( '/^<a /', sprintf( '<a data-product-id="%d" ', $product->get_id() ), $button, 1 );
			}

			// A variable product opens the quick buy dialog, if the block has it. The
			// link to the product stays in the button for everyone else.
			if ( $opens_quick_buy ) {
				$button = preg_replace( '/^<a /', sprintf( '<a data-quick-buy="%d" ', $product->get_id() ), $button, 1 );
			}

			$content .= ThemeButton::wrap(
				$button,
				trim( 'wpdefcs-product-grid__action ' . ThemeButton::get_variant_class( $button_style, 'wpdefcs-product-grid__action--link' ) )
			);
		}

		$classes = array( 'wpdefcs-product-grid__item' );

		if ( $is_featured ) {
			$classes[] = $featured['classes'];
		}

		if ( $is_out_of_stock ) {
			$classes[] = 'wpdefcs-product-grid__item--out-of-stock';
		}

		return sprintf(
			'<li class="%1$s"%2$s><article class="wpdefcs-product-grid__card">%3$s<div class="wpdefcs-product-grid__content">%4$s</div></article></li>',
			esc_attr( implode( ' ', $classes ) ),
			$is_featured && '' !== $featured['style'] ? ' style="' . esc_attr( $featured['style'] ) . '"' : '',
			$media,
			$content
		);
	}

	/**
	 * The heading above the products: a label, the title, with the words to
	 * highlight in the accent, and a text. They are written in the sidebar.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Empty when nothing was written.
	 */
	private static function render_header( array $attributes ): string {
		$html  = ProductList::render_label( $attributes, self::ROOT );
		$title = Design::is_shown( $attributes, 'showTitle' ) ? ProductList::clean_text( $attributes['title'] ?? '' ) : '';

		if ( '' !== $title ) {
			$tag   = in_array( $attributes['headingTag'] ?? '', self::HEADING_TAGS, true ) ? $attributes['headingTag'] : self::HEADING_TAGS[0];
			$html .= sprintf(
				'<%1$s class="%2$s__header-title">%3$s</%1$s>',
				tag_escape( $tag ),
				self::ROOT,
				ProductList::highlight( $title, ProductList::clean_text( $attributes['titleHighlight'] ?? '' ) )
			);
		}

		$subtitle = Design::is_shown( $attributes, 'showSubtitle' ) ? ( $attributes['subtitle'] ?? '' ) : '';
		$subtitle = trim( sanitize_textarea_field( is_string( $subtitle ) ? $subtitle : '' ) );

		if ( '' !== $subtitle ) {
			$html .= sprintf( '<p class="%1$s__header-subtitle">%2$s</p>', self::ROOT, nl2br( esc_html( $subtitle ) ) );
		}

		return '' !== $html
			? sprintf( '<div class="%1$s__header"><div class="%1$s__header-text">%2$s</div></div>', self::ROOT, $html )
			: '';
	}

	/**
	 * Whether the button of a product adds it to the cart from this page: a
	 * simple product that can be bought and is in stock. The others keep the
	 * link WooCommerce gives them (the product's page, or an external URL).
	 *
	 * A product whose page asks for something before the purchase (a field of an
	 * add-ons plugin, say) says so by not supporting "ajax_add_to_cart", which is
	 * WooCommerce's own sign for it: that one keeps its link too.
	 *
	 * The markup is the same for every visitor: nothing here depends on the
	 * cart or the session.
	 *
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	private static function buys_without_reload( WC_Product $product ): bool {
		return $product->is_type( 'simple' ) && $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
	}

	/**
	 * Whether the button of a product opens the quick buy dialog: the block has
	 * the option on, and the product is variable, can be bought and is in stock.
	 * The option is off unless the store owner turns it on: the dialog shows the
	 * options, the price and a photo, and not what else a product's page may ask
	 * or tell.
	 *
	 * @param WC_Product $product Product.
	 * @param array      $design  Normalized design attributes.
	 * @return bool
	 */
	private static function opens_quick_buy( WC_Product $product, array $design ): bool {
		return $design['quickBuy'] && $product->is_type( 'variable' ) && $product->is_purchasable() && $product->is_in_stock();
	}

	/**
	 * Where the cart is and what to say after a purchase, on the grid's root:
	 * addresses and texts, the same for every visitor. The nonce the Store API
	 * asks for is never in the page, because a cached page would hand out a
	 * stale one; the script asks for it at the first purchase.
	 *
	 * @param bool $with_quick_buy Whether the words of the quick buy dialog go too.
	 * @return string Attributes with a leading space.
	 */
	private static function get_cart_attributes( bool $with_quick_buy = false ): string {
		$attributes = sprintf(
			' data-cart-api="%1$s" data-cart-url="%2$s" data-cart-added="%3$s" data-cart-view="%4$s" data-cart-error="%5$s"',
			esc_url( rest_url( 'wc/store/v1/' ) ),
			esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '' ),
			esc_attr__( 'Added to cart', 'definitivo-commerce-studio' ),
			esc_attr__( 'View cart', 'definitivo-commerce-studio' ),
			esc_attr__( 'The product could not be added to the cart. Please try again.', 'definitivo-commerce-studio' )
		);

		if ( ! $with_quick_buy ) {
			return $attributes;
		}

		return $attributes . sprintf(
			' data-quick-texts="%s"',
			esc_attr(
				(string) wp_json_encode(
					array(
						'close'         => __( 'Close', 'definitivo-commerce-studio' ),
						'choose'        => __( 'Choose an option', 'definitivo-commerce-studio' ),
						'addToCart'     => __( 'Add to cart', 'definitivo-commerce-studio' ),
						'unavailable'   => __( 'not available', 'definitivo-commerce-studio' ),
						'chooseAll'     => __( 'Choose every option to add this product to the cart.', 'definitivo-commerce-studio' ),
						'outOfStock'    => __( 'This combination is out of stock.', 'definitivo-commerce-studio' ),
						'missing'       => __( 'This combination does not exist.', 'definitivo-commerce-studio' ),
						'originalPrice' => __( 'Original price was:', 'definitivo-commerce-studio' ),
						'currentPrice'  => __( 'Current price is:', 'definitivo-commerce-studio' ),
					)
				)
			)
		);
	}

	/**
	 * Badges over the product image: "Sale" and "Out of stock", each in the
	 * corner chosen for it, stacked when they share one.
	 *
	 * The out-of-stock badge shows WooCommerce's availability text, so it
	 * follows the store's language and any change made to that text, unless
	 * the block sets its own.
	 *
	 * @param WC_Product $product         Product.
	 * @param array      $design          Normalized design attributes.
	 * @param bool       $is_out_of_stock Whether the product is out of stock.
	 * @return string
	 */
	private static function render_badges( WC_Product $product, array $design, bool $is_out_of_stock ): string {
		$corners = array(
			'start' => '',
			'end'   => '',
		);

		if ( $design['showSaleBadge'] && $product->is_on_sale() ) {
			$corners[ $design['badgePosition'] ] .= sprintf(
				'<span class="wpdefcs-product-grid__badge">%s</span>',
				esc_html__( 'Sale', 'definitivo-commerce-studio' )
			);
		}

		if ( $design['showStockBadge'] && $is_out_of_stock ) {
			$corners[ $design['stockBadgePosition'] ] .= sprintf(
				'<span class="wpdefcs-product-grid__badge wpdefcs-product-grid__badge--stock">%s</span>',
				esc_html( '' !== $design['stockBadgeText'] ? $design['stockBadgeText'] : ProductMarkup::stock_label( $product ) )
			);
		}

		$html = '';

		foreach ( $corners as $corner => $badges ) {
			if ( '' !== $badges ) {
				$html .= sprintf(
					'<div class="wpdefcs-product-grid__badges wpdefcs-product-grid__badges--%1$s">%2$s</div>',
					esc_attr( $corner ),
					$badges
				);
			}
		}

		return $html;
	}

	/**
	 * Settings of the highlighted first product: its label, and its button
	 * when it differs from the other products'.
	 *
	 * Button values set for the featured product go on its list item, with
	 * the same CSS variables the grid uses for every button, so the item
	 * overrides only what was set; everything else follows the Button panel.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $design     Normalized design attributes.
	 * @return array{label: string, button_style: string, classes: string, style: string}
	 */
	private static function get_featured( array $attributes, array $design ): array {
		$button_style = '' !== $design['featuredButtonStyle'] ? $design['featuredButtonStyle'] : $design['buttonStyle'];
		$values       = ThemeButton::get_values( $attributes, 'featuredButton', $button_style );
		$item         = 'wpdefcs-product-grid__item--';
		$classes      = array( $item . 'featured' );

		if ( '' !== $design['featuredButtonWidth'] ) {
			$classes[] = $item . 'button-' . $design['featuredButtonWidth'];
		}

		// A different button style starts from the theme's look for it: the
		// other products' button colors would not fit (a filled background on
		// an outline button, white text on a text link).
		if ( $button_style !== $design['buttonStyle'] ) {
			$classes[] = $item . 'own-button';
		}

		return array(
			'label'        => self::get_featured_label( $attributes, $design ),
			'button_style' => $button_style,
			'classes'      => implode( ' ', array_merge( $classes, ThemeButton::get_classes( $values, $item . 'has-' ) ) ),
			'style'        => CssValue::declarations( ThemeButton::get_variables( $values ) ),
		);
	}

	/**
	 * Label above the featured product's name: the text set in the block, or
	 * "Featured"; empty when the label is turned off.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $design     Normalized design attributes.
	 * @return string
	 */
	private static function get_featured_label( array $attributes, array $design ): string {
		if ( ! $design['showFeaturedLabel'] ) {
			return '';
		}

		$label = self::get_label_text( $attributes['featuredLabel'] ?? '' );

		return '' !== $label ? $label : __( 'Featured', 'definitivo-commerce-studio' );
	}

	/**
	 * Text typed for a label or badge, as short plain text.
	 *
	 * @param mixed $text Stored text.
	 * @return string Empty when nothing was typed.
	 */
	private static function get_label_text( $text ): string {
		$text = trim( sanitize_text_field( is_string( $text ) ? $text : '' ) );

		return mb_substr( $text, 0, self::MAX_LABEL_LENGTH );
	}

	/**
	 * Describe the rendered image width per device for srcset selection.
	 *
	 * Without this, WordPress declares the full width of the image size, and
	 * browsers download images several times larger than a grid card.
	 *
	 * @param array $design      Normalized design attributes.
	 * @param bool  $is_featured Whether the image belongs to the highlighted
	 *                           first product, which takes a full row.
	 * @return string
	 */
	private static function get_image_sizes( array $design, bool $is_featured = false ): string {
		if ( $is_featured ) {
			return 'banner' === $design['featuredStyle']
				? '(max-width: 1340px) 100vw, 1340px'
				: '(max-width: 599px) 100vw, calc(min(100vw, 1340px) / 2)';
		}

		return sprintf(
			'(max-width: 599px) calc(100vw / %1$d), (max-width: 781px) calc(100vw / %2$d), calc(min(100vw, 1340px) / %3$d)',
			$design['columnsMobile'],
			$design['columnsTablet'],
			$design['columnsDesktop']
		);
	}

	/**
	 * Render a message for the editor preview.
	 *
	 * @param string $message    Message.
	 * @param array  $attributes Block attributes.
	 * @return string
	 */
	private static function render_notice( string $message, array $attributes ): string {
		$width = BlockWidth::get_wrapper_attributes( $attributes, self::ROOT );

		return sprintf(
			'<div %1$s><p class="wpdefcs-product-grid__notice">%2$s</p></div>',
			get_block_wrapper_attributes(
				array(
					'class' => self::ROOT . $width['class'],
					'style' => $width['style'],
				)
			),
			esc_html( $message )
		);
	}
}
