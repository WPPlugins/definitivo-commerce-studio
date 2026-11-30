<?php
/**
 * Product Hero block: the opening highlight of a page for one product.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductHero\Accent;
use WPDef\CommerceStudio\Blocks\ProductHero\Assembler;
use WPDef\CommerceStudio\Blocks\ProductHero\Elements;
use WPDef\CommerceStudio\Blocks\ProductHero\ImageAlpha;
use WPDef\CommerceStudio\Blocks\ProductHero\LayoutRules;
use WPDef\CommerceStudio\Blocks\ProductHero\ProductRoute;
use WPDef\CommerceStudio\Blocks\ProductHero\Sheets;
use WPDef\CommerceStudio\Blocks\ProductHero\ThemeColors;
use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\ProductContext;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductQuery;

defined( 'ABSPATH' ) || exit;

/**
 * Renders one product as the opening of a page: image, a free label, the
 * title, the description, the price and up to two buttons.
 *
 * The block is independent of the plugin's other blocks (decision 0002): it
 * uses only the shared product markup and design helpers. It never reads the cart or the session (decision 0009), so the page is the same
 * for every visitor. A product that cannot be shown makes the whole block
 * disappear on the site; the editor's preview says why.
 */
final class ProductHero {

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-product-hero';

	/**
	 * Script module that adds to the cart without reloading, enqueued only for a
	 * Hero whose main button buys (decision 0008).
	 */
	const VIEW_SCRIPT_MODULE = 'wpdefcs-product-hero-view-script-module';

	/**
	 * The name of the block.
	 */
	const NAME = 'wpdefcs/product-hero';

	/**
	 * The context the block gives to what is inside it: the product it shows.
	 */
	const CONTEXT_PRODUCT = 'wpdefcs/productId';

	/**
	 * Where the product comes from (HERO-002, E7), given to what is inside as well:
	 * "manual" (the one chosen), "page" (the product of the page, in a product
	 * template) or "auto" (the store picks one by a criterion).
	 */
	const CONTEXT_SOURCE    = 'wpdefcs/productSource';
	const CONTEXT_CRITERION = 'wpdefcs/autoCriterion';
	const SOURCES           = array( 'manual', 'page', 'auto' );
	const CRITERIA          = array( 'featured', 'sale' );

	/**
	 * What the product query knows for the Hero: the stock, so that a product that
	 * is out of stock is left out of the automatic choice.
	 */
	const QUERY_FEATURES = array( 'stock' );

	/**
	 * How many products the automatic choice looks at, in the order of the store,
	 * before it finds one the Hero can show.
	 */
	const AUTO_CANDIDATES = 12;

	/**
	 * The widest window of a phone, in pixels (the collection's breakpoint).
	 */
	const PHONE_MAX = 599;

	/**
	 * The layouts, default first: the Launch (Split), with the text beside the
	 * product; the Spotlight, with the text in the middle and the product on a
	 * wide stage under it; and the Immersive, with the photo behind the text. Any
	 * other name, as the ones of the layouts that left (the Strip was the last),
	 * is read as the default.
	 */
	const LAYOUTS = array( 'split', 'spotlight', 'immersive' );

	/**
	 * The size of the image on its stage, in percent of the one the layout
	 * gives it: default, smallest and largest.
	 */
	const IMAGE_SIZE = array( 100, 50, 150 );

	/**
	 * Enumerated options, default first.
	 */
	const DESIGN_CHOICES = array(
		'layoutName'        => self::LAYOUTS,
		'imageSource'       => array( 'product', 'campaign' ),
		'topOfPage'         => array( 'auto', 'yes', 'no' ),
		'imageSide'         => array( 'end', 'start' ),
		'height'            => array( 'content', 'large', 'full' ),
		// The values of the tablet and of the phone: empty is the one of the larger
		// device (the desktop's is the attribute without a suffix).
		'heightTablet'      => array( '', 'content', 'large', 'full' ),
		'heightMobile'      => array( '', 'content', 'large', 'full' ),
		'imagePresentation' => array( 'auto', 'cutout', 'frame', 'fill' ),
		// The background of a Hero of blocks: the color of the theme, a soft
		// gradient toward the accent, or the gradient with decoration.
		'backgroundStyle'   => array( 'gradient', 'plain', 'decorated' ),
		// The controls of the Hero of blocks (E8b); the first value is the default and
		// leaves the look the layout gave before the control existed (for the tone,
		// empty is the layout's).
		'toneStrength'      => array( '', 'soft', 'medium', 'strong' ),
		'spacingScale'      => array( 'medium', 'compact', 'roomy' ),
	);

	/**
	 * On/off options and their defaults.
	 */
	const SWITCHES = array(
		'decorPodium'     => true,
		'decorGlow'       => true,
		'decorShapes'     => true,
		'imageDecorative' => false,
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty is the
	 * theme's (decision 0014).
	 */
	const COLORS = array(
		// The secondary text and the background of the cards, for all the cards at
		// once: they replace the tones the server worked out.
		'secondaryColor' => '--wpdefcs-hero-muted',
		'cardsColor'     => '--wpdefcs-hero-card-solid',
	);

	/**
	 * The colors each element may have for itself: attribute => CSS variable.
	 * Empty is what the layout, the accent and the theme give the element. Each
	 * one that is set also puts a class on the root ("--own-…", the name of the
	 * variable without its prefix), which is how the stylesheet knows the element
	 * has a value of its own.
	 */
	const ELEMENT_COLORS = array(
		'labelColor'              => '--wpdefcs-hero-own-label-color',
		'labelBackgroundColor'    => '--wpdefcs-hero-own-label-bg',
		'titleColor'              => '--wpdefcs-hero-own-title-color',
		'subtitleColor'           => '--wpdefcs-hero-own-subtitle-color',
		'summaryColor'            => '--wpdefcs-hero-own-summary-color',
		'priceColor'              => '--wpdefcs-hero-own-price-color',
		'oldPriceColor'           => '--wpdefcs-hero-own-old-price-color',
		'saleBadgeColor'          => '--wpdefcs-hero-own-sale-badge-color',
		'saleBadgeBackground'     => '--wpdefcs-hero-own-sale-badge-bg',
		'ratingColor'             => '--wpdefcs-hero-own-rating-color',
		'countdownColor'          => '--wpdefcs-hero-own-countdown-color',
		'buttonTextColor'         => '--wpdefcs-hero-own-button-color',
		'buttonBackgroundColor'   => '--wpdefcs-hero-own-button-bg',
		'secondButtonTextColor'   => '--wpdefcs-hero-own-second-button-color',
		'secondButtonBorderColor' => '--wpdefcs-hero-own-second-button-border',
		'trustColor'              => '--wpdefcs-hero-own-trust-color',
		'trustIconColor'          => '--wpdefcs-hero-own-trust-icon-color',
		'proofColor'              => '--wpdefcs-hero-own-proof-color',
		'cardTitleColor'          => '--wpdefcs-hero-own-card-title-color',
		'cardTextColor'           => '--wpdefcs-hero-own-card-text-color',
		'cardIconColor'           => '--wpdefcs-hero-own-card-icon-color',
	);

	/**
	 * The font of an element: attribute => the element. Empty keeps the font
	 * of the block or, with none, the one the theme gives its titles.
	 */
	const FONTS = array(
		'titleFont' => 'title',
	);

	/**
	 * The size of the text of each element and, for the ones that are a box, the
	 * rounding of its corners: attribute => [ CSS variable, preset type ]. Empty
	 * is the size of the layout, which follows the width of the block.
	 */
	const ELEMENT_SIZES = array(
		'labelSize'       => array( '--wpdefcs-hero-own-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-hero-own-title-size', 'font-size' ),
		'subtitleSize'    => array( '--wpdefcs-hero-own-subtitle-size', 'font-size' ),
		'summarySize'     => array( '--wpdefcs-hero-own-summary-size', 'font-size' ),
		'priceSize'       => array( '--wpdefcs-hero-own-price-size', 'font-size' ),
		'ratingSize'      => array( '--wpdefcs-hero-own-rating-size', 'font-size' ),
		'countdownSize'   => array( '--wpdefcs-hero-own-countdown-size', 'font-size' ),
		'buttonSize'      => array( '--wpdefcs-hero-own-button-size', 'font-size' ),
		'trustSize'       => array( '--wpdefcs-hero-own-trust-size', 'font-size' ),
		'proofSize'       => array( '--wpdefcs-hero-own-proof-size', 'font-size' ),
		'cardSize'        => array( '--wpdefcs-hero-own-card-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-hero-own-label-radius', 'border-radius' ),
		'saleBadgeRadius' => array( '--wpdefcs-hero-own-sale-badge-radius', 'border-radius' ),
		'buttonRadius'    => array( '--wpdefcs-hero-own-button-radius', 'border-radius' ),
		'cardRadius'      => array( '--wpdefcs-hero-own-card-radius', 'border-radius' ),
		'imageRadius'     => array( '--wpdefcs-hero-own-image-radius', 'border-radius' ),
	);

	/**
	 * Where each element sits in its place: attribute => the name the class has
	 * ("--align-title-center"). Empty is where the layout puts it.
	 */
	const ELEMENT_ALIGNS = array(
		'labelAlign'     => 'label',
		'titleAlign'     => 'title',
		'subtitleAlign'  => 'subtitle',
		'summaryAlign'   => 'summary',
		'priceAlign'     => 'price',
		'ratingAlign'    => 'rating',
		'countdownAlign' => 'countdown',
		'buttonsAlign'   => 'buttons',
		'trustAlign'     => 'trust',
		'proofAlign'     => 'proof',
	);
	const ALIGN_CHOICES  = array( '', 'start', 'center', 'end' );

	/**
	 * Registered image size drawn for each layout.
	 */
	const IMAGE_SIZES = array(
		'split'     => 'large',
		'spotlight' => '1536x1536',
		'immersive' => '2048x2048',
	);

	/**
	 * The most variations a countdown reads (the cap on the queries of the Hero).
	 */
	const MAX_SALE_VARIATIONS = 100;

	/**
	 * The width of the content (HERO-004): from 880 px, where the text and the
	 * stage are side by side, to 2560 px.
	 */
	const CONTENT_WIDTH_MIN = 880;
	const CONTENT_WIDTH_MAX = 2560;

	/**
	 * The width of the block as a card (HERO-004): from 480 to 2560 px; empty is
	 * the full width.
	 */
	const BLOCK_WIDTH_MIN = 480;
	const BLOCK_WIDTH_MAX = 2560;

	/**
	 * The rounding of the corners of the card (HERO-004), by the name the attribute
	 * `blockRadius` has: in pixels. The large one is the default, and what a Hero
	 * saved before the control has.
	 */
	const CARD_RADIUS         = array(
		'none'   => 0,
		'small'  => 8,
		'medium' => 16,
		'large'  => 24,
	);
	const CARD_RADIUS_DEFAULT = 24;

	/**
	 * The layouts that have the widths of the block and of the content (HERO-004).
	 */
	const WIDTH_LAYOUTS = array( 'split', 'spotlight', 'immersive' );

	/**
	 * The width of the content each layout has while the attribute is empty
	 * (decision 0016); 0 is no limit, which a Hero saved before keeps (GE1).
	 */
	const CONTENT_WIDTH_OF_LAYOUT = array(
		'split'     => 1280,
		'spotlight' => 1280,
		'immersive' => 1280,
	);

	/**
	 * Heroes drawn in this request, to give the first one the priority of the
	 * top of the page (decision 0014).
	 *
	 * @var int
	 */
	private static $heroes = 0;

	/**
	 * Whether a button of the Hero being drawn already buys without reloading: only
	 * one does per Hero (the others are links), and the Hero needs to know to put
	 * the script and what it reads on the page (decision 0008).
	 *
	 * @var bool
	 */
	private static $buying = false;

	/**
	 * Whether the button that has the purchase opens the quick buy dialog.
	 *
	 * @var bool
	 */
	private static $quick_buy = false;

	/**
	 * Whether the Hero being drawn is the editor's preview.
	 *
	 * @var bool
	 */
	private static $preview = false;

	/**
	 * Lists of cards that ask to sit in a row at the end of the block, drawn: the
	 * Hero puts them after its content, in the order they were drawn.
	 *
	 * @var string[]
	 */
	private static $end_row = array();

	/**
	 * The layouts of the Heroes being drawn, innermost last: what is inside a Hero
	 * asks which layout it is in (the elements the layout does not show, and the
	 * layouts whose lists the stylesheet moves).
	 *
	 * @var string[]
	 */
	private static $layouts = array();

	/**
	 * The product each context resolved to in this request, by ID: the Hero, what
	 * is inside it and the binding source all read the same product.
	 *
	 * The key says the source, the criterion, the product of the page and the one
	 * chosen: two Heroes with different sources never share an answer.
	 *
	 * @var array<string, WC_Product|null>
	 */
	private static $resolved = array();

	/**
	 * Render a Hero that has no blocks inside: each element is an attribute of the
	 * Hero, and the server draws them in the order of the layout (decision 0017).
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether this is the editor's preview; null asks the request.
	 * @return string
	 */
	public static function render_configured( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$context    = self::get_context_of( $attributes );
		$product    = self::resolve_product( $context );

		// The editor has no page: an example product stands in for the product of
		// the page, as the Product panel says. On the site nothing ever does.
		if ( null === $product && $is_preview && 'page' === $context[ self::CONTEXT_SOURCE ] ) {
			$state   = self::get_product( array( 'productId' => ProductRoute::get_example_product_id() ) );
			$product = $state['shown'] ? $state['product'] : null;
		}

		if ( null === $product ) {
			self::$end_row = array();

			// Visitors get nothing; the editor is told why the canvas is empty.
			return $is_preview ? self::render_preview_notice( $context ) : '';
		}

		$layout = (string) ( $attributes['layoutName'] ?? 'split' );
		$layout = in_array( $layout, self::LAYOUTS, true ) ? $layout : 'split';

		self::start( $layout );

		self::$preview = $is_preview;

		$html = self::render_composed( $attributes, $is_preview, Assembler::build( $attributes, $product, $layout ), $product );

		self::finish( $html );

		return $html;
	}

	/**
	 * What the editor's canvas says in the place of a Hero that does not show:
	 * why, in the words the Product panel uses. Visitors never get it.
	 *
	 * @param array $context The source, the criterion and the product of the Hero.
	 * @return string
	 */
	private static function render_preview_notice( array $context ): string {
		$source = $context[ self::CONTEXT_SOURCE ];
		$notice = array( 'info', '' );

		if ( 'page' === $source ) {
			$notice = array( 'warning', __( 'The store has no product to show here as an example. On the site, the Hero shows the product of the page it is on, and nothing on a page that is not a product.', 'definitivo-commerce-studio' ) );
		} elseif ( 'auto' === $source ) {
			$notice = array( 'warning', __( 'No product fits this choice right now, so the block does not show on the site.', 'definitivo-commerce-studio' ) );
		} else {
			$state  = self::get_product( array( 'productId' => $context[ self::CONTEXT_PRODUCT ] ) );
			$notice = $state['notices'][0] ?? $notice;
		}

		if ( '' === $notice[1] ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__notices"><p class="%1$s__notice %1$s__notice--%2$s">%3$s</p></div>',
			self::ROOT,
			esc_attr( $notice[0] ),
			esc_html( $notice[1] )
		);
	}

	/**
	 * Claim the purchase of the Hero being drawn for a button.
	 *
	 * @return bool True for the first button that asks; false when another has it.
	 */
	public static function claim_purchase(): bool {
		// The editor's preview buys nothing: it carries no mark and no script.
		if ( self::$buying || self::$preview ) {
			return false;
		}

		self::$buying = true;

		return true;
	}

	/**
	 * Whether the button of a product opens the quick buy dialog: the product is
	 * variable, it can be bought, it is in stock and it has a price.
	 *
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	public static function opens_quick_buy( WC_Product $product ): bool {
		return $product->is_type( 'variable' )
			&& $product->is_purchasable()
			&& $product->is_in_stock()
			&& self::has_price( $product );
	}

	/**
	 * Claim the purchase of the Hero being drawn for a button that opens the quick
	 * buy dialog. Like the other purchase, one for each Hero: the first button
	 * that asks has it.
	 *
	 * @return bool True for the first button that asks; false when another has it.
	 */
	public static function claim_quick_buy(): bool {
		if ( ! self::claim_purchase() ) {
			return false;
		}

		self::$quick_buy = true;

		return true;
	}

	/**
	 * A Hero starts being drawn: its blocks have not claimed the purchase yet. The
	 * claim is reset here, before they are drawn, and not when the Hero ends: a Hero
	 * that does not show must not leave one for the next.
	 *
	 * @param string $layout The layout the Hero asks for.
	 */
	public static function start( string $layout = 'split' ): void {
		self::$buying    = false;
		self::$quick_buy = false;
		self::$end_row   = array();

		self::$layouts[] = in_array( $layout, self::LAYOUTS, true ) ? $layout : 'split';
	}

	/**
	 * A Hero ends: the layout it pushed goes out. Run for every Hero, shown or not.
	 *
	 * @param mixed $content What the Hero drew.
	 * @return mixed
	 */
	public static function finish( $content ) {
		array_pop( self::$layouts );

		self::$preview = false;

		return $content;
	}

	/**
	 * The layout of the Hero being drawn.
	 *
	 * @return string The layout, or an empty text outside a Hero.
	 */
	public static function get_current_layout(): string {
		return (string) end( self::$layouts );
	}

	/**
	 * A list of cards asks to sit in the row at the end of the block: the Hero puts
	 * it there, whatever the layout does with the zone of the cards.
	 *
	 * @param string $html The list, drawn.
	 */
	public static function queue_end_row( string $html ): void {
		self::$end_row[] = $html;
	}

	/**
	 * Whether a button of the Hero being drawn has the purchase.
	 *
	 * @return bool
	 */
	public static function is_buying(): bool {
		return self::$buying;
	}

	/**
	 * What the editor's preview needs of the images of the Hero: the product's
	 * photo, or the campaign image, drawn as the site draws it (the same sizes and
	 * srcset), with no priority.
	 *
	 * @param WC_Product $product    Product.
	 * @param array      $attributes Attributes of the Hero that matter to the images.
	 * @return array{photo: string, background: string, has_photo: bool, campaign: bool}
	 */
	public static function get_media_preview( WC_Product $product, array $attributes ): array {
		return self::render_media( $product, $attributes, self::get_design( $attributes ), null );
	}

	/**
	 * The font of the headings of the theme, as a CSS value for the price (which
	 * is not a heading but speaks in the same voice): the one the global styles of
	 * a theme with a theme.json give them, else "inherit".
	 *
	 * @return string
	 */
	public static function get_heading_font(): string {
		if ( ! function_exists( 'wp_theme_has_theme_json' ) || ! wp_theme_has_theme_json() || ! function_exists( 'wp_get_global_styles' ) ) {
			return 'inherit';
		}

		$font = wp_get_global_styles( array( 'elements', 'heading', 'typography', 'fontFamily' ) );

		if ( ! is_string( $font ) || '' === $font ) {
			return 'inherit';
		}

		if ( preg_match( '/^var:preset\|font-family\|([a-z0-9-]+)$/', $font, $matches ) ) {
			return 'var(--wp--preset--font-family--' . $matches[1] . ')';
		}

		return preg_match( '/^var\(--wp--preset--font-family--[a-z0-9-]+\)$/', $font ) ? $font : 'inherit';
	}

	/**
	 * The product a context points to, when the Hero can show it: one that is
	 * published and has no password. It is read once per request, so the Hero and
	 * every block inside it get the same product and no query repeats (G10).
	 *
	 * @param array $context Block context; the product is "wpdefcs/productId".
	 * @return WC_Product|null Null when there is none or it cannot be shown.
	 */
	public static function resolve_product( array $context ): ?WC_Product {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return null;
		}

		$source    = self::get_source( $context );
		$criterion = self::get_criterion( $context );
		$chosen    = absint( $context[ self::CONTEXT_PRODUCT ] ?? 0 );
		$page      = 'page' === $source ? ProductContext::get_page_product_id() : 0;
		$key       = implode( '|', array( $source, 'auto' === $source ? $criterion : '', $page, 'manual' === $source ? $chosen : 0 ) );

		if ( ! array_key_exists( $key, self::$resolved ) ) {
			$product_id = $chosen;

			if ( 'page' === $source ) {
				$product_id = $page;
			} elseif ( 'auto' === $source ) {
				$product_id = self::find_auto_product_id( $criterion );
			}

			if ( ! $product_id ) {
				self::$resolved[ $key ] = null;
			} else {
				$state = self::get_product( array( 'productId' => $product_id ) );

				self::$resolved[ $key ] = $state['shown'] ? $state['product'] : null;
			}
		}

		return self::$resolved[ $key ];
	}

	/**
	 * The source of the product, from a context or from the attributes: a value
	 * the Hero does not know is the product chosen, as a block saved before it had
	 * a source.
	 *
	 * @param array $values Context or attributes.
	 * @return string
	 */
	public static function get_source( array $values ): string {
		$source = $values[ self::CONTEXT_SOURCE ] ?? $values['productSource'] ?? 'manual';

		return in_array( $source, self::SOURCES, true ) ? $source : 'manual';
	}

	/**
	 * The criterion of the automatic choice.
	 *
	 * @param array $values Context or attributes.
	 * @return string
	 */
	public static function get_criterion( array $values ): string {
		$criterion = $values[ self::CONTEXT_CRITERION ] ?? $values['autoCriterion'] ?? 'featured';

		return in_array( $criterion, self::CRITERIA, true ) ? $criterion : 'featured';
	}

	/**
	 * The context a Hero gives to what is inside it, from its attributes.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_context_of( array $attributes ): array {
		return array(
			self::CONTEXT_PRODUCT   => absint( $attributes['productId'] ?? 0 ),
			self::CONTEXT_SOURCE    => self::get_source( $attributes ),
			self::CONTEXT_CRITERION => self::get_criterion( $attributes ),
		);
	}

	/**
	 * The product the store picks for a criterion: the first of the featured or
	 * of the ones on sale, in the order of the store, that the Hero can show and
	 * sell: in stock, with no password and with a price. The product query is the
	 * one of the other blocks (visibility, stock settings, lookups), with the
	 * out-of-stock products left out.
	 *
	 * @param string $criterion "featured" or "sale".
	 * @return int Product ID, or 0 when there is none.
	 */
	public static function find_auto_product_id( string $criterion ): int {
		$found = ProductQuery::get_results(
			array(
				'source'     => 'sale' === $criterion ? 'on-sale' : 'featured',
				'limit'      => self::AUTO_CANDIDATES,
				'outOfStock' => 'hide',
			),
			0,
			self::AUTO_CANDIDATES,
			self::NAME,
			self::QUERY_FEATURES,
			false
		)['products'];

		foreach ( $found as $product ) {
			if ( $product instanceof WC_Product && 'publish' === $product->get_status() && $product->is_in_stock() && '' === $product->get_post_password() && self::has_price( $product ) ) {
				return $product->get_id();
			}
		}

		return 0;
	}

	/**
	 * The Hero around its elements: the media (the product's photo or the
	 * campaign image), the areas the layout places, the colors and what the
	 * visitor's script reads on the root.
	 *
	 * The elements come already drawn, from the Hero's attributes (Assembler). A
	 * product the Hero cannot show takes the whole block away.
	 *
	 * @param array           $attributes Block attributes.
	 * @param bool            $is_preview Whether this is the editor's preview.
	 * @param string          $content    The elements of the Hero, drawn.
	 * @param WC_Product|null $product    The product to draw, when the caller already has
	 *                                    it (the example product of the editor's preview).
	 * @return string
	 */
	private static function render_composed( array $attributes, bool $is_preview, string $content, ?WC_Product $product = null ): string {
		$product = $product ?? self::resolve_product( self::get_context_of( $attributes ) );

		if ( null === $product ) {
			// A Hero that does not show leaves no list waiting for the next one.
			self::$end_row = array();

			return '';
		}

		$design = self::get_design( $attributes );

		// The sheet of its layout, whatever the page's scan found.
		if ( ! $is_preview ) {
			Sheets::use_sheet( Sheets::get_layout_key( $design['layoutName'] ) );
		}

		$is_first = ! $is_preview && 0 === self::$heroes++;
		$priority = $is_preview ? null : self::get_priority( $design, $is_first );
		$media    = self::render_media( $product, $attributes, $design, $priority );
		$root     = self::ROOT;

		// The decoration is a layer of CSS drawings behind the product: no image and
		// no request, hidden from assistive technology.
		$decor = $design['decorPodium'] || $design['decorGlow'] || $design['decorShapes']
			? sprintf( '<div class="%1$s__decor" aria-hidden="true"><span class="%1$s__decor-shape"></span><span class="%1$s__decor-glow"></span><span class="%1$s__decor-podium"></span></div>', $root )
			: '';
		// Nothing is drawn for the stage of a Launch, or the thumbnail of a Strip, with
		// no photo (HERO-004).
		$stage = $media['has_photo'] ? sprintf( '<div class="%1$s__media">%2$s%3$s</div>', $root, $decor, $media['photo'] ) : '';
		$body  = $stage . $content;

		$name   = self::name_by_title( $body );
		$by     = '' !== $name['id'] ? array( 'aria-labelledby' => $name['id'] ) : array( 'aria-label' => $product->get_name() );
		$accent = Accent::get_variables(
			is_string( $attributes['accentColor'] ?? null ) ? $attributes['accentColor'] : '',
			$design['backgroundStyle'],
			$design
		);
		$buys   = self::$buying;

		// The script is only for a button that buys, and reads these from the root.
		if ( $buys ) {
			wp_enqueue_script_module( self::VIEW_SCRIPT_MODULE );
		}

		// The dialog of a button that opens it: its sheet is queued, and its words
		// are in the root. A page with no such button has neither.
		$quick = $buys && self::$quick_buy;

		if ( $quick ) {
			Sheets::use_quick_buy();
		}

		// A photo behind the whole Hero, which is the first thing in the card:
		// it covers the background the layout draws.
		$backdrop = Backdrop::render( $attributes, self::ROOT );

		// The root carries the colors and the tone and is always as wide as the
		// page gives it; the shell is the card (its width, its corners, and the
		// container the composition follows), and the grid is its child, which
		// carries the layout (HERO-004).
		$classes = array_merge(
			array( self::ROOT, self::ROOT . '--blocks', self::ROOT . '--background-' . $design['backgroundStyle'] ),
			self::get_control_classes( $design ),
			self::get_title_classes( $design, $body ),
			self::get_element_classes( $design ),
			$accent['classes'],
			'' !== $backdrop ? array( self::ROOT . '--has-backdrop' ) : array(),
			Scheme::is_dark( $design ) ? array( self::ROOT . '--scheme-dark' ) : array()
		);
		$inner   = self::ROOT . '__inner ' . substr( self::get_wrapper_classes( $design ), strlen( self::ROOT ) + 1 )
			. ' ' . self::ROOT . '--presentation-' . ( self::is_cutout( $product, $attributes, $design ) ? 'cutout' : 'frame' )
			// A photo that fills its half of the block is a framed photo with no
			// frame: it keeps what the frame has (the cut, the focal point) and
			// the stylesheet of the Split takes the rest. The Strip has no half.
			. ( 'fill' === $design['imagePresentation'] && 'split' === $design['layoutName'] ? ' ' . self::ROOT . '--presentation-fill' : '' );

		foreach ( array(
			'decorPodium' => 'podium',
			'decorGlow'   => 'glow',
			'decorShapes' => 'shapes',
		) as $switch => $name_of ) {
			$inner .= $design[ $switch ] ? ' ' . self::ROOT . '--decor-' . $name_of : '';
		}

		// The Launch (Split) of a product with no photo is a column in the middle,
		// with no stage and no placeholder of the store, and the Strip has no
		// thumbnail (HERO-004).
		$inner .= $media['has_photo'] ? '' : ' ' . self::ROOT . '--no-photo';

		// The lists that asked for the row at the end come after everything else.
		$end_row       = self::$end_row;
		self::$end_row = array();

		return sprintf(
			'<section %1$s><div class="%5$s__shell">%6$s<div class="%2$s">%3$s%4$s</div></div></section>',
			get_block_wrapper_attributes(
				array_merge(
					array(
						'class' => implode( ' ', $classes ),
						'style' => self::get_wrapper_style( $design, $accent['variables'] + array( '--wpdefcs-hero-heading-font' => self::get_heading_font() ) + ( '' !== $backdrop ? Backdrop::get_variables( $attributes ) : array() ) ),
					),
					$buys ? self::get_cart_attributes() : array(),
					$quick ? self::get_quick_buy_attributes() : array(),
					$by
				)
			),
			esc_attr( $inner ),
			$name['html'],
			array() !== $end_row ? sprintf( '<div class="%1$s__end-row">%2$s</div>', self::ROOT, implode( '', $end_row ) ) : '',
			self::ROOT,
			$backdrop
		);
	}

	/**
	 * The classes of a long title, read from the first heading of what is inside:
	 * the steps of the table of the layout (the Launch has two). Past the first the
	 * title is long, and past the second it is longer still (each has a smaller
	 * size).
	 *
	 * @param array  $design Normalized design attributes.
	 * @param string $body   What is inside the grid, drawn.
	 * @return string[]
	 */
	private static function get_title_classes( array $design, string $body ): array {
		if ( ! preg_match( '~<h[1-6][^>]*>(.*?)</h[1-6]>~is', $body, $title ) ) {
			return array();
		}

		return array_slice( array( self::ROOT . '--long-title', self::ROOT . '--longer-title' ), 0, LayoutRules::get_title_step( $design['layoutName'], $title[1] ) );
	}

	/**
	 * Classes of the controls of the Hero of blocks, on its root: only the values
	 * that are not the default, so a Hero saved before the control stays as it was.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string[]
	 */
	private static function get_control_classes( array $design ): array {
		$classes = array();
		$root    = self::ROOT;

		foreach ( array(
			'toneStrength' => array( '', 'tint' ),
			'spacingScale' => array( 'medium', 'spacing' ),
		) as $name => $rule ) {
			if ( $rule[0] !== $design[ $name ] ) {
				$classes[] = $root . '--' . $rule[1] . '-' . $design[ $name ];
			}
		}

		if ( '' !== $design['cardsColor'] ) {
			$classes[] = $root . '--cards-color';
		}

		// A width of the content caps the card.
		if ( $design['blockWidth'] > 0 ) {
			$classes[] = $root . '--block-capped';
		} elseif ( $design['blockRadius'] > 0 ) {
			// The full width with rounded corners: for a block with room at its sides.
			$classes[] = $root . '--block-rounded';
		}

		if ( $design['contentWidth'] > 0 ) {
			$classes[] = $root . '--content-capped';
		}

		return $classes;
	}

	/**
	 * Whether the image of the Hero is shown cut out (flying on the stage, with the
	 * podium) or in a frame. "Automatic" goes by what the file declares in its
	 * header (ImageAlpha): only a file that says it has transparency is cut out, and
	 * a JPEG, an AVIF, a file with no alpha and one that is not on the disk are framed.
	 *
	 * @param WC_Product $product    Product.
	 * @param array      $attributes Block attributes.
	 * @param array      $design     Normalized design attributes.
	 * @return bool
	 */
	public static function is_cutout( WC_Product $product, array $attributes, array $design ): bool {
		if ( 'cutout' === $design['imagePresentation'] ) {
			return true;
		}

		if ( in_array( $design['imagePresentation'], array( 'frame', 'fill' ), true ) ) {
			return false;
		}

		$id = 'campaign' === $design['imageSource'] ? absint( $attributes['imageId'] ?? 0 ) : 0;
		$id = $id ? $id : (int) $product->get_image_id();

		return $id > 0 && ImageAlpha::declares( (string) get_attached_file( $id ) );
	}

	/**
	 * Let the first heading of the block name it: the block is a region named by
	 * its title, as in the F1. The heading gets an ID when it has none.
	 *
	 * @param string $html The block's inside.
	 * @return array{id: string, html: string}
	 */
	private static function name_by_title( string $html ): array {
		$processor = new \WP_HTML_Tag_Processor( $html );

		while ( $processor->next_tag() ) {
			if ( ! preg_match( '/^H[1-6]$/', (string) $processor->get_tag() ) ) {
				continue;
			}

			$id = (string) $processor->get_attribute( 'id' );

			if ( '' === $id ) {
				$id = wp_unique_id( self::ROOT . '-title-' );

				$processor->set_attribute( 'id', $id );
			}

			return array(
				'id'   => $id,
				'html' => $processor->get_updated_html(),
			);
		}

		return array(
			'id'   => '',
			'html' => $html,
		);
	}

	/**
	 * The attributes checked against what the block allows.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_design( array $attributes ): array {
		$design = array_merge(
			Design::choices( $attributes, self::DESIGN_CHOICES ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::colors( $attributes, array_keys( self::ELEMENT_COLORS ) ),
			Design::sizes( $attributes, self::ELEMENT_SIZES ),
			Design::choices( $attributes, array_fill_keys( array_keys( self::ELEMENT_ALIGNS ), self::ALIGN_CHOICES ) )
		);

		$design['fonts'] = Fonts::get( $attributes, self::FONTS );

		// Each switch has its own default: some start on, some off.
		foreach ( self::SWITCHES as $name => $default ) {
			$design[ $name ] = isset( $attributes[ $name ] ) ? (bool) $attributes[ $name ] : $default;
		}

		// The width of the content: a width in px in the range, or none (no limit).
		$design['colorScheme']  = Scheme::get( $attributes );
		$design['contentWidth'] = self::get_content_width( $attributes['contentWidth'] ?? '', $design['layoutName'] );
		$design['blockWidth']   = self::get_card_width( $attributes['blockWidth'] ?? '', $design['layoutName'] );
		$design['blockRadius']  = self::get_card_radius( $attributes['blockRadius'] ?? '' );

		// A block of the full width has square corners until its owner rounds them.
		if ( 0 === $design['blockWidth'] ) {
			$design['blockRadius'] = BlockWidth::get_full_radius( $attributes['blockRadius'] ?? '' );
		}

		// The focal point of the phone: empty, the desktop's (a number is kept as text).
		foreach ( array( 'focalXMobile', 'focalYMobile' ) as $name ) {
			$value           = $attributes[ $name ] ?? '';
			$design[ $name ] = '' !== (string) $value && is_numeric( $value ) ? Design::number( $value, 50, 0, 100 ) : null;
		}

		// How large the image is on its stage, in percent of the size of the layout.
		$design['imageSize'] = Design::number( $attributes['imageSize'] ?? null, self::IMAGE_SIZE[0], self::IMAGE_SIZE[1], self::IMAGE_SIZE[2] );

		$design['focalX'] = Design::number( $attributes['focalX'] ?? null, 50, 0, 100 );
		$design['focalY'] = Design::number( $attributes['focalY'] ?? null, 50, 0, 100 );

		return $design;
	}

	/**
	 * The chosen product and whether the block shows it.
	 *
	 * A product shows only when it is published and has no password. The
	 * catalog visibility is a choice of the merchant: a product hidden from the
	 * catalog still shows.
	 *
	 * @param array $attributes Block attributes.
	 * @return array{product: ?WC_Product, shown: bool, notices: array<int, array{0: string, 1: string}>}
	 *               Notices are [ level, message ] for the editor's preview.
	 */
	public static function get_product( array $attributes ): array {
		$product_id = absint( $attributes['productId'] ?? 0 );

		if ( ! $product_id ) {
			return self::state( null, false, array( 'info', __( 'Choose a product to start this Product Hero.', 'definitivo-commerce-studio' ) ) );
		}

		$product = wc_get_product( $product_id );

		if ( ! $product instanceof WC_Product || $product->is_type( 'variation' ) ) {
			return self::state( null, false, array( 'error', __( 'The chosen product no longer exists. Choose another product or remove this block.', 'definitivo-commerce-studio' ) ) );
		}

		if ( 'publish' !== $product->get_status() ) {
			return self::state( $product, false, array( 'error', __( 'The chosen product is not published, so this block does not show on the site. Choose another product or remove this block.', 'definitivo-commerce-studio' ) ) );
		}

		// The name, price and description of a product with a password are for those who know it.
		if ( '' !== $product->get_post_password() ) {
			return self::state( $product, false, array( 'error', __( 'The chosen product is protected by a password, so this block does not show on the site. Choose another product or remove this block.', 'definitivo-commerce-studio' ) ) );
		}

		$notices = array();

		if ( 'hidden' === $product->get_catalog_visibility() ) {
			$notices[] = array( 'info', __( 'This product is hidden in the catalog. The block shows it anyway.', 'definitivo-commerce-studio' ) );
		}

		if ( ! $product->is_in_stock() ) {
			$notices[] = array( 'warning', __( 'This product is out of stock. The button leads to the product page.', 'definitivo-commerce-studio' ) );
		}

		if ( ! self::has_price( $product ) ) {
			$notices[] = array( 'warning', __( 'This product has no price. The price and the purchase button are hidden, and the button leads to the product page.', 'definitivo-commerce-studio' ) );
		}

		return array(
			'product' => $product,
			'shown'   => true,
			'notices' => $notices,
		);
	}

	/**
	 * A state in which the block does not show.
	 *
	 * @param WC_Product|null $product Product, when there is one.
	 * @param bool            $shown   Whether the block shows.
	 * @param array           $notice  [ level, message ].
	 * @return array
	 */
	private static function state( ?WC_Product $product, bool $shown, array $notice ): array {
		return array(
			'product' => $product,
			'shown'   => $shown,
			'notices' => array( $notice ),
		);
	}

	/**
	 * Whether the product has a price to show and to charge.
	 *
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	public static function has_price( WC_Product $product ): bool {
		return '' !== (string) $product->get_price();
	}

	/**
	 * When the sale of the product ends, from the dates WooCommerce keeps.
	 *
	 * A countdown only counts what the store scheduled: a sale that is on, with an
	 * end in the future. A variable product has no date of its own, so every
	 * variation that is on sale must end at the same moment, and it has no more
	 * than 100 variations (the read of their dates is one query for all of them).
	 *
	 * @param WC_Product $product Product.
	 * @return array{end: int, reason: string} The end as a timestamp (0 when there is none) and
	 *                                         why there is none: "not-on-sale", "no-date", "past",
	 *                                         "mixed" or "many".
	 */
	public static function get_sale_end( WC_Product $product ): array {
		$none = static function ( string $reason ): array {
			return array(
				'end'    => 0,
				'reason' => $reason,
			);
		};

		if ( ! $product->is_on_sale() ) {
			return $none( 'not-on-sale' );
		}

		$ends = array();

		if ( $product->is_type( 'variable' ) ) {
			$ids = array_map( 'absint', $product->get_children() );

			if ( count( $ids ) > self::MAX_SALE_VARIATIONS ) {
				return $none( 'many' );
			}

			// The posts and their meta, in a query each, for every variation at once.
			_prime_post_caches( $ids, false, true );

			foreach ( $ids as $id ) {
				$variation = wc_get_product( $id );

				if ( $variation instanceof WC_Product && $variation->is_on_sale() ) {
					$date   = $variation->get_date_on_sale_to();
					$ends[] = $date ? $date->getTimestamp() : 0;
				}
			}
		} else {
			$date   = $product->get_date_on_sale_to();
			$ends[] = $date ? $date->getTimestamp() : 0;
		}

		$ends = array_values( array_unique( $ends ) );

		if ( array() === $ends || in_array( 0, $ends, true ) ) {
			return $none( 'no-date' );
		}

		if ( count( $ends ) > 1 ) {
			return $none( 'mixed' );
		}

		return $ends[0] > time() ? array(
			'end'    => $ends[0],
			'reason' => '',
		) : $none( 'past' );
	}

	/**
	 * Whether the product's button adds it to the cart from this page.
	 *
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	public static function adds_to_cart( WC_Product $product ): bool {
		return $product->supports( 'ajax_add_to_cart' )
			&& $product->is_purchasable()
			&& $product->is_in_stock()
			&& self::has_price( $product );
	}

	/**
	 * What the script needs to add to the cart without reloading: addresses and
	 * texts, the same for every visitor. The nonce the Store API asks for is never
	 * in the page, because a cached page would hand out a stale one (0008).
	 *
	 * @return array<string, string> Attributes of the block's root.
	 */
	private static function get_cart_attributes(): array {
		return array(
			'data-cart-api'   => esc_url( rest_url( 'wc/store/v1/' ) ),
			'data-cart-url'   => esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '' ),
			'data-cart-added' => __( 'Added to cart', 'definitivo-commerce-studio' ),
			'data-cart-view'  => __( 'View cart', 'definitivo-commerce-studio' ),
			'data-cart-error' => __( 'The product could not be added to the cart. Please try again.', 'definitivo-commerce-studio' ),
		);
	}

	/**
	 * The words of the quick buy dialog, in the store's language, for the script
	 * to read from the root (the page is the same for every visitor).
	 *
	 * @return array<string, string> Attributes of the block's root.
	 */
	private static function get_quick_buy_attributes(): array {
		return array(
			'data-quick-texts' => (string) wp_json_encode(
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
			),
		);
	}

	/**
	 * Classes of the block's root.
	 *
	 * The classes of the position, of the share of the text and of the fit of the
	 * image are the ones every Launch and every Strip always had: no rule reads
	 * them since the layouts that had those controls left (HERO-005), and they stay
	 * so that the markup of a page is what it was.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design ): string {
		$classes = array(
			self::ROOT,
			self::ROOT . '--' . $design['layoutName'],
			self::ROOT . '--height-' . $design['height'],
			self::ROOT . '--position-center',
			self::ROOT . '--side-' . $design['imageSide'],
			self::ROOT . '--ratio-45-55',
			self::ROOT . '--fit-fill',
		);

		// What the tablet and the phone set for themselves, by a class that the
		// stylesheet reads in the media query of each.
		foreach ( array(
			'Tablet' => 'tablet',
			'Mobile' => 'mobile',
		) as $suffix => $device ) {
			if ( '' !== $design[ 'height' . $suffix ] ) {
				$classes[] = self::ROOT . '--height-' . $device . '-' . $design[ 'height' . $suffix ];
			}
		}

		if ( null !== $design['focalXMobile'] || null !== $design['focalYMobile'] ) {
			$classes[] = self::ROOT . '--has-focal-mobile';
		}

		return implode( ' ', $classes );
	}

	/**
	 * Custom properties of the block: the theme's two colors, the colors and
	 * widths chosen and the focal point.
	 *
	 * @param array                $design Normalized design attributes.
	 * @param array<string,string> $extra  More custom properties, by name.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, array $extra = array() ): string {
		$theme     = Scheme::get_theme( $design );
		$variables = array(
			'--wpdefcs-hero-ink'   => $theme['ink'],
			'--wpdefcs-hero-paper' => $theme['paper'],
		);

		$variables += Design::variables( $design, self::COLORS );
		$variables += $extra;
		$variables += self::get_element_variables( $design );

		// The color of the cards enters whole in the solid cards and through in the
		// glass ones: the stylesheet works the surface out of it (class "--cards-color"),
		// so the surface the accent worked out is not sent.
		if ( isset( $variables['--wpdefcs-hero-card-solid'] ) ) {
			unset( $variables['--wpdefcs-hero-surface'] );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-hero-block-width'] = $design['blockWidth'] . 'px';

			// The large corner is the stylesheet's own, so only the others are sent.
			if ( self::CARD_RADIUS_DEFAULT !== $design['blockRadius'] ) {
				$variables['--wpdefcs-hero-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-hero-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-hero-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables['--wpdefcs-hero-focal'] = $design['focalX'] . '% ' . $design['focalY'] . '%';

		if ( self::IMAGE_SIZE[0] !== $design['imageSize'] ) {
			$variables['--wpdefcs-hero-image-scale'] = Design::decimal( $design['imageSize'] / 100, 0, 2 );
		}

		if ( null !== $design['focalXMobile'] || null !== $design['focalYMobile'] ) {
			$variables['--wpdefcs-hero-focal-mobile'] = ( $design['focalXMobile'] ?? $design['focalX'] ) . '% ' . ( $design['focalYMobile'] ?? $design['focalY'] ) . '%';
		}

		return CssValue::declarations( $variables );
	}

	/**
	 * The custom properties of what an element has of its own: its colors, the
	 * size of its text, the rounding of its corners and the font of the title.
	 *
	 * @param array $design Normalized design attributes.
	 * @return array<string,string> Values by custom property.
	 */
	private static function get_element_variables( array $design ): array {
		$sizes = array();

		foreach ( self::ELEMENT_SIZES as $name => list( $variable ) ) {
			$sizes[ $name ] = $variable;
		}

		$variables = Design::variables( $design, self::ELEMENT_COLORS ) + Design::variables( $design, $sizes );

		// The font chosen for the title: one of the fonts of the site.
		if ( isset( $design['fonts']['title'] ) ) {
			$variables['--wpdefcs-hero-own-title-font'] = 'var(--wp--preset--font-family--' . $design['fonts']['title'] . ')';
		}

		return $variables;
	}

	/**
	 * The classes of what an element has of its own: one for each value that is
	 * set ("--own-title-color"), and one for where it sits ("--align-title-center").
	 *
	 * @param array $design Normalized design attributes.
	 * @return string[]
	 */
	private static function get_element_classes( array $design ): array {
		$classes = array();

		foreach ( array_keys( self::get_element_variables( $design ) ) as $variable ) {
			$classes[] = self::ROOT . '--' . substr( $variable, strlen( '--wpdefcs-hero-' ) );
		}

		foreach ( self::ELEMENT_ALIGNS as $name => $element ) {
			if ( '' !== $design[ $name ] ) {
				$classes[] = self::ROOT . '--align-' . $element . '-' . $design[ $name ];
			}
		}

		return $classes;
	}

	/**
	 * What the image of a Hero asks of the browser: "high" for the top of the
	 * page, "lazy" for the rest, or null for the editor's preview.
	 *
	 * @param array $design   Normalized design attributes.
	 * @param bool  $is_first Whether this is the first Hero of the request.
	 * @return string
	 */
	private static function get_priority( array $design, bool $is_first ): string {
		$on_top = 'yes' === $design['topOfPage'] || ( 'auto' === $design['topOfPage'] && $is_first );

		return $on_top ? 'high' : 'lazy';
	}

	/**
	 * The images of the block.
	 *
	 * Every image is an img in the page, with its width, height, srcset and sizes
	 * (never a background), so the browser reserves the room before it loads and
	 * can find it early. The first Hero of the page asks for a high priority and
	 * is never lazy; the others are lazy (decision 0014).
	 *
	 * The image is the campaign's when the merchant chose one, else the product's
	 * photo. The image behind a card is of a layout that left, and is always empty.
	 *
	 * @param WC_Product  $product    Product.
	 * @param array       $attributes Block attributes.
	 * @param array       $design     Normalized design attributes.
	 * @param string|null $priority   "high", "lazy", or null in the editor's
	 *                                preview, which asks for neither.
	 * @return array{photo: string, background: string, has_photo: bool, campaign: bool}
	 *               The image of the media cell, the image behind the card (always
	 *               empty), whether the Hero has a photo to show and whether a
	 *               campaign image is in use.
	 */
	private static function render_media( WC_Product $product, array $attributes, array $design, ?string $priority ): array {
		$layout      = $design['layoutName'];
		$campaign_id = 'campaign' === $design['imageSource'] ? absint( $attributes['imageId'] ?? 0 ) : 0;
		$campaign_id = $campaign_id && wp_attachment_is_image( $campaign_id ) ? $campaign_id : 0;
		$photo_id    = (int) $product->get_image_id();

		return array(
			'photo'      => self::image(
				$product,
				$campaign_id,
				self::ROOT . '__image',
				self::IMAGE_SIZES[ $layout ],
				self::get_sizes(),
				$priority,
				self::get_alt( $campaign_id ? $campaign_id : $photo_id, $attributes, $design, $product )
			),
			'background' => '',
			'has_photo'  => $campaign_id > 0 || $photo_id > 0,
			'campaign'   => $campaign_id > 0,
		);
	}

	/**
	 * One image: the product's photo (image ID 0) or one from the library.
	 *
	 * @param WC_Product  $product    Product.
	 * @param int         $image_id   Attachment ID, or 0 for the product's photo.
	 * @param string      $class_name Image class.
	 * @param string      $size       Registered image size.
	 * @param string      $sizes      The "sizes" attribute.
	 * @param string|null $priority   "high", "normal" (nothing is said), "lazy" or
	 *                                null in the editor's preview.
	 * @param string      $alt        Text alternative.
	 * @return string
	 */
	private static function image( WC_Product $product, int $image_id, string $class_name, string $size, string $sizes, ?string $priority, string $alt ): string {
		$extra   = array( 'alt' => $alt );
		$loading = '';

		if ( 'high' === $priority ) {
			$extra['fetchpriority'] = 'high';
			$extra['loading']       = false;
		} elseif ( 'normal' === $priority ) {
			$extra['loading'] = false;
		} elseif ( 'lazy' === $priority ) {
			$loading = 'lazy';
		}

		if ( ! $image_id ) {
			return ProductMarkup::image( $product, $class_name, $sizes, $loading, $size, $extra );
		}

		$attributes = array(
			'class' => $class_name,
			'sizes' => $sizes,
		);

		if ( '' !== $loading ) {
			$attributes['loading'] = $loading;
		}

		return wp_kses(
			wp_get_attachment_image( $image_id, $size, false, array_merge( $attributes, $extra ) ),
			ProductMarkup::get_allowed_html()
		);
	}

	/**
	 * The "sizes" attribute of the image: how wide the browser will draw it, so
	 * it picks the right file before the stylesheet is read.
	 *
	 * @return string
	 */
	private static function get_sizes(): string {
		// The Launch draws the product in a box of its own: 432 where the content has
		// its 1200, 420 from the wide band, 360 down to the phone, and the window there.
		return sprintf( '(min-width: 1328px) 432px, (min-width: 1100px) 420px, (min-width: %dpx) 360px, 100vw', self::PHONE_MAX + 1 );
	}

	/**
	 * The width of the block as a card, from the attribute: a whole number of
	 * pixels ("1200px") from 480 to 2560, and empty (or anything else) for the
	 * full width. The table tests/fixtures/hero-content-width.json is the editor's
	 * too (content-width.js).
	 *
	 * @param mixed  $value  The attribute.
	 * @param string $layout The layout.
	 * @return int Pixels, or 0 for the full width.
	 */
	public static function get_card_width( $value, string $layout = '' ): int {
		if ( ! in_array( $layout, self::WIDTH_LAYOUTS, true ) || ! is_string( $value ) || ! preg_match( '/^([1-9]\d{2,3})px$/', $value, $matches ) ) {
			return 0;
		}

		$px = (int) $matches[1];

		return $px >= self::BLOCK_WIDTH_MIN && $px <= self::BLOCK_WIDTH_MAX ? $px : 0;
	}

	/**
	 * The rounding of the corners of the card, from the attribute: none, small,
	 * medium or large, in pixels; empty, or anything else, is large. The table
	 * tests/fixtures/hero-content-width.json ("radiusCases") is the editor's too
	 * (content-width.js).
	 *
	 * @param mixed $value The attribute.
	 * @return int Pixels.
	 */
	public static function get_card_radius( $value ): int {
		return is_string( $value ) && isset( self::CARD_RADIUS[ $value ] ) ? self::CARD_RADIUS[ $value ] : self::CARD_RADIUS_DEFAULT;
	}

	/**
	 * The width of the content, from the attribute: a whole number of pixels
	 * ("1200px") in the range of the control, "none" for no limit, and empty (or
	 * out of the range) for the width of the layout. The table
	 * tests/fixtures/hero-content-width.json is the editor's too (content-width.js).
	 *
	 * @param mixed  $value  The attribute.
	 * @param string $layout The layout.
	 * @return int Pixels, or 0 for no limit.
	 */
	public static function get_content_width( $value, string $layout = '' ): int {
		if ( ! in_array( $layout, self::WIDTH_LAYOUTS, true ) || 'none' === $value ) {
			return 0;
		}

		if ( is_string( $value ) && preg_match( '/^([1-9]\d{2,3})px$/', $value, $matches ) ) {
			$px = (int) $matches[1];

			if ( $px >= self::CONTENT_WIDTH_MIN && $px <= self::CONTENT_WIDTH_MAX ) {
				return $px;
			}
		}

		return self::CONTENT_WIDTH_OF_LAYOUT[ $layout ];
	}

	/**
	 * The text alternative of the image: empty when the merchant marked it as
	 * decorative; the one written for the block; the library's; the product's
	 * name.
	 *
	 * @param int        $image_id   Attachment ID, or 0 for the placeholder.
	 * @param array      $attributes Block attributes.
	 * @param array      $design     Normalized design attributes.
	 * @param WC_Product $product    Product.
	 * @return string
	 */
	private static function get_alt( int $image_id, array $attributes, array $design, WC_Product $product ): string {
		if ( $design['imageDecorative'] ) {
			return '';
		}

		$own = self::clean_text( $attributes['imageAlt'] ?? '' );

		if ( '' !== $own && 'campaign' === $design['imageSource'] ) {
			return $own;
		}

		$library = $image_id ? trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) : '';

		return '' !== $library ? $library : $product->get_name();
	}

	/**
	 * The percentage a product on sale has taken off, the real one: only for a
	 * product with a single price, which has a regular price and a sale price.
	 *
	 * @param WC_Product $product Product.
	 * @return int|null Null when the product is not on sale or has no single price to compare.
	 */
	public static function get_discount_percent( WC_Product $product ): ?int {
		if ( ! $product->is_on_sale() || $product->is_type( array( 'variable', 'grouped' ) ) ) {
			return null;
		}

		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		$percent = $regular > 0 ? (int) round( ( $regular - $sale ) / $regular * 100 ) : 0;

		return $percent >= 1 && $percent <= 100 ? $percent : null;
	}

	/**
	 * Plain text from a stored value: no markup, no line breaks, trimmed. The
	 * text is never cut: the editor advises on its length and the site shows it
	 * whole.
	 *
	 * @param mixed $value Stored value.
	 * @return string
	 */
	private static function clean_text( $value ): string {
		if ( ! is_string( $value ) ) {
			return '';
		}

		return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $value ) ) );
	}
}
