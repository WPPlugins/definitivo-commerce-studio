<?php
/**
 * Server-side rendering for the Product Highlights block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Picture;
use WPDef\CommerceStudio\Design\Placeholder;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\Design\Spacing;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductContent;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/highlights: what makes a product worth buying, as a mosaic.
 * A heading (a label, a title and a text) and, under it, a tall photo with a
 * figure over it, the highlights in numbered cards and a second photo among
 * them.
 *
 * The highlights, the figure and the photos are written in the sidebar, or
 * are the ones of a product: the highlights and the figure it keeps in its
 * data (ProductContent) and the photos of its gallery. What the product does
 * not have is not drawn, and a block with nothing at all is not there.
 */
final class Highlights {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/highlights';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-highlights';

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array(
		'titleFont'     => 'title',
		'labelFont'     => 'label',
		'numberFont'    => 'number',
		'itemTitleFont' => 'item-title',
		'figureFont'    => 'figure',
	);

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'labelStyle'  => array( 'pill', 'plain' ),
		'titleWeight' => array( '', '400', '500', '600', '700', '800', '900' ),
	);

	/**
	 * What is off unless the block turns it on.
	 */
	const SWITCHES_OFF = array( 'titleUppercase', 'itemTitleUppercase' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'start' ),
		'titleAlign'       => array( 'title', 'start' ),
		'descriptionAlign' => array( 'description', 'start' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ]. Empty keeps what the
	 * block gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-highlights-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-highlights-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-highlights-description-size', 'font-size' ),
		'numberSize'      => array( '--wpdefcs-highlights-number-size', 'font-size' ),
		'itemTitleSize'   => array( '--wpdefcs-highlights-item-title-size', 'font-size' ),
		'itemTextSize'    => array( '--wpdefcs-highlights-item-text-size', 'font-size' ),
		'figureSize'      => array( '--wpdefcs-highlights-figure-size', 'font-size' ),
		'figureTextSize'  => array( '--wpdefcs-highlights-figure-text-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-highlights-label-radius', 'border-radius' ),
		'cardRadius'      => array( '--wpdefcs-highlights-card-radius', 'border-radius' ),
		'cardGap'         => array( '--wpdefcs-highlights-gap', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme, or the scheme.
	 */
	const COLORS = array(
		'accentColor'              => '--wpdefcs-highlights-accent',
		'surfaceColor'             => '--wpdefcs-highlights-surface',
		'inkColor'                 => '--wpdefcs-highlights-ink',
		// The colors of each element, which win over the three above.
		'labelColor'               => '--wpdefcs-highlights-label-color',
		'labelBackgroundColor'     => '--wpdefcs-highlights-label-bg',
		'titleColor'               => '--wpdefcs-highlights-title-color',
		'highlightColor'           => '--wpdefcs-highlights-highlight-color',
		'descriptionColor'         => '--wpdefcs-highlights-description-color',
		'cardBackgroundColor'      => '--wpdefcs-highlights-card-bg',
		'cardTextColor'            => '--wpdefcs-highlights-card-ink',
		'firstCardBackgroundColor' => '--wpdefcs-highlights-first-bg',
		'firstCardTextColor'       => '--wpdefcs-highlights-first-ink',
		'numberColor'              => '--wpdefcs-highlights-number-color',
		'lineColor'                => '--wpdefcs-highlights-line',
		'figureColor'              => '--wpdefcs-highlights-figure-color',
		'overlayColor'             => '--wpdefcs-highlights-overlay-color',
	);

	/**
	 * How strong the color over the tall photo is, in percent: default,
	 * minimum, maximum.
	 */
	const OVERLAY = array( 70, 0, 100 );

	/**
	 * The most highlights a block shows, and the photo of the gallery of the
	 * product the block starts from: default, minimum, maximum.
	 */
	const MAX_ITEMS     = 6;
	const GALLERY_START = array( 1, 1, 12 );

	/**
	 * Longest text of each element, in characters.
	 */
	const MAX_SHORT_TEXT = 120;
	const MAX_TEXT       = 400;
	const MAX_VALUE      = 24;

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether it is drawn for the editor; null asks.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$design     = self::get_design( $attributes );
		$product    = ProductSource::is_on( $attributes ) ? ProductSource::get_product( $attributes ) : null;
		$from_store = ProductSource::is_on( $attributes );
		$items      = self::get_items( $attributes, $product );
		$figure     = self::get_figure( $attributes, $product );
		$photos     = self::get_photos( $attributes, $product, array() !== $items );
		$header     = self::render_header( $attributes );
		$mosaic     = self::render_mosaic( $attributes, $items, $figure, $photos );

		// The highlights of a product that has none: visitors get nothing, and
		// the editor is told where they are written.
		if ( $from_store && array() === $items ) {
			return $is_preview
				? self::render_notice( ProductSource::get_notice( $attributes, __( 'This product has no highlights yet. Write them in the Commerce Studio tab of the product, in the store.', 'definitivo-commerce-studio' ) ) )
				: '';
		}

		if ( '' === $header && '' === $mosaic['html'] ) {
			return $is_preview
				? self::render_notice( __( 'Write the title and the highlights of this block in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%5$s<div class="%2$s__shell">%3$s%4$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, $mosaic ),
					'style' => self::get_wrapper_style( $design, $mosaic ),
				)
			),
			self::ROOT,
			$header,
			$mosaic['html'],
			Backdrop::render( $attributes, self::ROOT )
		);
	}

	/**
	 * What the server says in the editor in the place of what is missing.
	 *
	 * @param string $message The message.
	 * @return string
	 */
	private static function render_notice( string $message ): string {
		return sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html( $message ) );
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
			Design::switches( $attributes, self::SWITCHES_OFF, false ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

		list( $default, $min, $max ) = self::OVERLAY;

		$design['overlayStrength'] = Design::number( $attributes['overlayStrength'] ?? null, $default, $min, $max );
		$design['fonts']           = Fonts::get( $attributes, self::FONTS );
		$design['colorScheme']     = Scheme::get( $attributes );
		$design['backdrop']        = Backdrop::get_variables( $attributes );
		$design['spacing']         = Spacing::get_variables( $attributes, self::ROOT );
		$design['hasBackdrop']     = Backdrop::get_image_id( $attributes ) > 0;
		$design['blockWidth']      = BlockWidth::get_block_width( $attributes['blockWidth'] ?? '' );
		$design['contentWidth']    = BlockWidth::get_content_width( $attributes['contentWidth'] ?? '' );
		$design['blockRadius']     = BlockWidth::get_radius( $attributes['blockRadius'] ?? '' );

		// The full width is square until its owner chooses a corner.
		if ( 0 === $design['blockWidth'] ) {
			$design['blockRadius'] = BlockWidth::get_full_radius( $attributes['blockRadius'] ?? '' );
		}

		return $design;
	}

	/**
	 * Classes of the block.
	 *
	 * @param array $design Normalized design attributes.
	 * @param array $mosaic What the mosaic has (render_mosaic()).
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, array $mosaic ): string {
		$modifier = self::ROOT . '--';
		$classes  = array( self::ROOT );

		if ( $mosaic['hasTall'] ) {
			$classes[] = $modifier . 'has-tall';
		}

		if ( $design['hasBackdrop'] ) {
			$classes[] = $modifier . 'has-backdrop';
		}

		if ( Scheme::is_dark( $design ) ) {
			$classes[] = $modifier . 'scheme-dark';
		}

		if ( $design['blockWidth'] > 0 ) {
			$classes[] = $modifier . 'block-capped';
		} elseif ( $design['blockRadius'] > 0 ) {
			$classes[] = $modifier . 'block-rounded';
		}

		if ( $design['contentWidth'] > 0 ) {
			$classes[] = $modifier . 'content-capped';
		}

		// How the heading is written: the label as plain text, the titles in
		// capital letters, and the weight of the title.
		if ( 'plain' === $design['labelStyle'] ) {
			$classes[] = $modifier . 'label-plain';
		}

		if ( $design['titleUppercase'] ) {
			$classes[] = $modifier . 'title-uppercase';
		}

		if ( $design['itemTitleUppercase'] ) {
			$classes[] = $modifier . 'item-title-uppercase';
		}

		if ( '' !== $design['titleWeight'] ) {
			$classes[] = $modifier . 'has-title-weight';
		}

		foreach ( self::ALIGNS as $name => list( $element ) ) {
			$classes[] = $modifier . $element . '-' . $design[ $name ];
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes and its widths.
	 *
	 * The accent, the background and the text are the theme's, or the ones of
	 * the scheme, until others are chosen.
	 *
	 * @param array $design Normalized design attributes.
	 * @param array $mosaic What the mosaic has (render_mosaic()).
	 * @return string
	 */
	private static function get_wrapper_style( array $design, array $mosaic ): string {
		$variables = array_merge(
			Design::variables( $design, self::COLORS ),
			Design::variables(
				$design,
				array_map(
					static function ( $size ) {
						return $size[0];
					},
					self::SIZES
				)
			)
		);
		$theme     = Scheme::get_theme( $design );

		$variables['--wpdefcs-highlights-paper'] = $theme['paper'];

		if ( '' !== $design['titleWeight'] ) {
			$variables['--wpdefcs-highlights-title-weight'] = $design['titleWeight'];
		}

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-highlights-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-highlights-accent'] = Scheme::get_accent( $design );
		}

		// How many rows the cells beside the tall photo take, which the tall
		// photo spans, and how strong the color over it is.
		$variables['--wpdefcs-highlights-rows']    = (string) max( 1, $mosaic['rows'] );
		$variables['--wpdefcs-highlights-overlay'] = $design['overlayStrength'] . '%';

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-highlights-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-highlights-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-highlights-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-highlights-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * The heading of the block: a label and the title, and a text beside them.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_header( array $attributes ): string {
		$label   = (array) ( $attributes['label'] ?? array() );
		$heading = (array) ( $attributes['heading'] ?? array() );
		$lead    = '';

		$text = self::clean_text( $label['text'] ?? '', self::MAX_SHORT_TEXT );

		if ( ( ! isset( $label['show'] ) || $label['show'] ) && '' !== $text ) {
			$lead .= sprintf(
				'<p class="%1$s__label">%2$s<span>%3$s</span></p>',
				self::ROOT,
				Icons::render( $label['icon'] ?? '', self::ROOT . '__label-icon' ),
				esc_html( $text )
			);
		}

		$title = Design::is_shown( $attributes, 'showTitle' ) ? self::clean_text( $heading['text'] ?? '' ) : '';

		if ( '' !== $title ) {
			$lead .= sprintf(
				'<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>',
				self::get_heading_level( $heading ),
				self::ROOT,
				self::highlight( $title, self::clean_text( $heading['highlight'] ?? '' ) ),
				Words::get_style( $title )
			);
		}

		$description = Design::is_shown( $attributes, 'showDescription' ) ? self::clean_paragraph( $attributes['description'] ?? '', self::MAX_TEXT ) : '';

		if ( '' === $lead && '' === $description ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__header%4$s">%2$s%3$s</div>',
			self::ROOT,
			'' !== $lead ? sprintf( '<div class="%1$s__lead">%2$s</div>', self::ROOT, $lead ) : '',
			'' !== $description ? sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, $description ) : '',
			'' !== $lead && '' !== $description ? ' ' . self::ROOT . '__header--split' : ''
		);
	}

	/**
	 * The level of the title of the block, from 1 to 6.
	 *
	 * @param array $heading The element.
	 * @return int
	 */
	private static function get_heading_level( array $heading ): int {
		$level = absint( $heading['level'] ?? 2 );

		return $level >= 1 && $level <= 6 ? $level : 2;
	}

	/**
	 * The title with the words to highlight marked, the first time they are
	 * in it, whatever their case.
	 *
	 * @param string $title     The title.
	 * @param string $highlight The words to mark.
	 * @return string Escaped HTML.
	 */
	private static function highlight( string $title, string $highlight ): string {
		$at = '' !== $highlight ? mb_stripos( $title, $highlight ) : false;

		if ( false === $at ) {
			return esc_html( $title );
		}

		$length = mb_strlen( $highlight );

		return esc_html( mb_substr( $title, 0, $at ) )
			. sprintf( '<em class="%1$s__highlight">%2$s</em>', self::ROOT, esc_html( mb_substr( $title, $at, $length ) ) )
			. esc_html( mb_substr( $title, $at + $length ) );
	}

	/**
	 * The highlights of the block: the ones of its product, or the ones
	 * written in it. One with no title and no text is left out.
	 *
	 * @param array           $attributes Block attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @return array<int, array{title: string, text: string}>
	 */
	public static function get_items( array $attributes, ?WC_Product $product = null ): array {
		if ( ProductSource::is_on( $attributes ) ) {
			return $product ? array_slice( ProductContent::get_highlights( $product->get_id() ), 0, self::MAX_ITEMS ) : array();
		}

		$items = array();

		foreach ( (array) ( $attributes['items'] ?? array() ) as $item ) {
			$title = self::clean_text( is_array( $item ) ? ( $item['title'] ?? '' ) : '', self::MAX_SHORT_TEXT );
			$text  = trim( sanitize_textarea_field( is_array( $item ) && is_string( $item['text'] ?? null ) ? $item['text'] : '' ) );

			if ( '' !== $title || '' !== $text ) {
				$items[] = array(
					'title' => $title,
					'text'  => mb_substr( $text, 0, self::MAX_TEXT ),
				);
			}
		}

		return array_slice( $items, 0, self::MAX_ITEMS );
	}

	/**
	 * The figure over the tall photo: a short value and a text, the ones of
	 * the product or the ones written in the block. None when the block turns
	 * it off, or when it has no value.
	 *
	 * @param array           $attributes Block attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @return array{value: string, text: string}|null
	 */
	public static function get_figure( array $attributes, ?WC_Product $product = null ): ?array {
		$figure = (array) ( $attributes['figure'] ?? array() );

		if ( isset( $figure['show'] ) && ! $figure['show'] ) {
			return null;
		}

		if ( ProductSource::is_on( $attributes ) ) {
			$figure = $product ? ProductContent::get_figure( $product->get_id() ) : array();
		}

		$value = self::clean_text( $figure['value'] ?? '', self::MAX_VALUE );

		if ( '' === $value ) {
			return null;
		}

		return array(
			'value' => $value,
			'text'  => mb_substr( trim( sanitize_textarea_field( is_string( $figure['text'] ?? null ) ? $figure['text'] : '' ) ), 0, self::MAX_TEXT ),
		);
	}

	/**
	 * The two photos of the mosaic, the tall one and the one among the cards:
	 * the ones of the gallery of the product, from the one the block starts
	 * at, or the ones chosen in the block. A block with highlights and no
	 * photo of its own draws the place of each; with a product, a photo the
	 * gallery does not have is not there.
	 *
	 * @param array           $attributes Block attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @param bool            $has_items  Whether the block has highlights.
	 * @return array{tall: string, small: string} The markup of each, or an empty string.
	 */
	private static function get_photos( array $attributes, ?WC_Product $product, bool $has_items ): array {
		$none = array(
			'tall'  => '',
			'small' => '',
		);

		if ( ! Placeholder::is_on( $attributes ) ) {
			return $none;
		}

		$sizes = array(
			'tall'  => '(max-width: 781px) 100vw, 520px',
			'small' => '(max-width: 781px) 50vw, 360px',
		);

		if ( ProductSource::is_on( $attributes ) ) {
			if ( ! $product ) {
				return $none;
			}

			list( $default, $min, $max ) = self::GALLERY_START;

			$start = Design::number( $attributes['galleryStart'] ?? null, $default, $min, $max );
			$ids   = self::pick_by_shape( array_slice( array_values( array_filter( array_map( 'absint', $product->get_gallery_image_ids() ), 'wp_attachment_is_image' ) ), $start - 1 ) );
			$alt   = self::clean_text( $product->get_name(), self::MAX_SHORT_TEXT );

			return array(
				'tall'  => $ids[0] ? self::render_image( $ids[0], '', $alt, $sizes['tall'] ) : '',
				'small' => $ids[1] ? self::render_image( $ids[1], '', $alt, $sizes['small'] ) : '',
			);
		}

		$photos = array();

		foreach ( array(
			'tall'  => array( 'imageId', 'imageAlt' ),
			'small' => array( 'secondImageId', 'secondImageAlt' ),
		) as $place => list( $id, $alt ) ) {
			$image = self::render_image( absint( $attributes[ $id ] ?? 0 ), self::clean_text( $attributes[ $alt ] ?? '', self::MAX_SHORT_TEXT ), '', $sizes[ $place ] );

			// The place of a photo the owner has yet to choose.
			$photos[ $place ] = '' === $image && $has_items ? Placeholder::render( self::ROOT . '__photo' ) : $image;
		}

		return $photos;
	}

	/**
	 * The two photos of a gallery that suit the two places of the mosaic: the
	 * tall place takes the photo that is tallest for its width, so the least of
	 * it is cut, and the small place, which is wide, takes the widest of the
	 * others. Photos of the same shape keep the order of the gallery.
	 *
	 * @param int[] $ids The photos of the gallery, in order.
	 * @return int[] The photo of the tall place and the one of the small place; 0 for none.
	 */
	public static function pick_by_shape( array $ids ): array {
		$shapes = array();

		foreach ( array_values( $ids ) as $id ) {
			$meta   = wp_get_attachment_metadata( $id );
			$width  = (int) ( $meta['width'] ?? 0 );
			$height = (int) ( $meta['height'] ?? 0 );

			// A photo of unknown size counts as a square one.
			$shapes[ $id ] = $width > 0 && $height > 0 ? $width / $height : 1.0;
		}

		if ( ! $shapes ) {
			return array( 0, 0 );
		}

		$tall = (int) array_search( min( $shapes ), $shapes, true );

		unset( $shapes[ $tall ] );

		return array( $tall, $shapes ? (int) array_search( max( $shapes ), $shapes, true ) : 0 );
	}

	/**
	 * A photo of the media library.
	 *
	 * @param int    $image_id The ID of the image.
	 * @param string $alt      Its text alternative; empty keeps the one of the image.
	 * @param string $fallback The text alternative when the image has none.
	 * @param string $sizes    How wide it is drawn.
	 * @return string Empty when the image is gone.
	 */
	private static function render_image( int $image_id, string $alt, string $fallback, string $sizes ): string {
		if ( ! $image_id || ! Picture::is_image( $image_id ) ) {
			return '';
		}

		if ( '' === $alt ) {
			$alt = self::clean_text( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ), self::MAX_SHORT_TEXT );
			$alt = '' !== $alt ? $alt : $fallback;
		}

		$image = Picture::get_image(
			$image_id,
			'large',
			false,
			array(
				'class'    => self::ROOT . '__photo',
				'alt'      => $alt,
				'sizes'    => $sizes,
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);

		return '' !== $image ? wp_kses( $image, ProductMarkup::get_allowed_html() ) : '';
	}

	/**
	 * The mosaic: the tall photo with the figure over it, and beside it the
	 * cards with the second photo after the first of them.
	 *
	 * @param array      $attributes Block attributes.
	 * @param array      $items      The highlights (get_items()).
	 * @param array|null $figure     The figure (get_figure()).
	 * @param array      $photos     The photos (get_photos()).
	 * @return array{html: string, hasTall: bool, rows: int}
	 */
	private static function render_mosaic( array $attributes, array $items, ?array $figure, array $photos ): array {
		if ( array() === $items ) {
			return array(
				'html'    => '',
				'hasTall' => false,
				'rows'    => 0,
			);
		}

		$heading = (array) ( $attributes['heading'] ?? array() );
		$level   = min( 6, self::get_heading_level( $heading ) + 1 );
		$tall    = '';

		// The tall cell: the photo, or a plain surface when there is only the
		// figure to show.
		if ( '' !== $photos['tall'] || null !== $figure ) {
			$tall = sprintf(
				'<div class="%1$s__tall%4$s">%2$s%3$s</div>',
				self::ROOT,
				$photos['tall'],
				null !== $figure
					? sprintf(
						'<p class="%1$s__figure"><span class="%1$s__figure-value">%2$s</span>%3$s</p>',
						self::ROOT,
						esc_html( $figure['value'] ),
						'' !== $figure['text'] ? sprintf( '<span class="%1$s__figure-text">%2$s</span>', self::ROOT, nl2br( esc_html( $figure['text'] ), false ) ) : ''
					)
					: '',
				'' === $photos['tall'] ? ' ' . self::ROOT . '__tall--plain' : ''
			);
		}

		$cells = '';
		$count = 0;

		foreach ( $items as $index => $item ) {
			$cells .= sprintf(
				'<div class="%1$s__card %1$s__card--%2$d"><p class="%1$s__number" aria-hidden="true">%3$s</p><div class="%1$s__card-body">%4$s%5$s</div></div>',
				self::ROOT,
				$index % 3 + 1,
				esc_html( sprintf( '%02d', $index + 1 ) ),
				'' !== $item['title'] ? sprintf( '<h%1$d class="%2$s__card-title">%3$s</h%1$d>', $level, self::ROOT, esc_html( $item['title'] ) ) : '',
				'' !== $item['text'] ? sprintf( '<p class="%1$s__card-text">%2$s</p>', self::ROOT, nl2br( esc_html( $item['text'] ), false ) ) : ''
			);
			++$count;

			// The second photo, after the first card.
			if ( 0 === $index && '' !== $photos['small'] ) {
				$cells .= sprintf( '<div class="%1$s__small">%2$s</div>', self::ROOT, $photos['small'] );
				++$count;
			}
		}

		return array(
			'html'    => sprintf(
				'<div class="%1$s__mosaic %1$s__mosaic--cells-%4$d%5$s">%2$s%3$s</div>',
				self::ROOT,
				$tall,
				$cells,
				$count,
				1 === $count % 2 ? ' ' . self::ROOT . '__mosaic--odd' : ''
			),
			'hasTall' => '' !== $tall,
			'rows'    => (int) ceil( $count / 2 ),
		);
	}

	/**
	 * A text of one line, without tags.
	 *
	 * @param mixed $value  The text.
	 * @param int   $length Longest it is, in characters; 0 is not cut.
	 * @return string
	 */
	private static function clean_text( $value, int $length = 0 ): string {
		$text = trim( sanitize_text_field( is_string( $value ) ? $value : '' ) );

		return $length > 0 ? mb_substr( $text, 0, $length ) : $text;
	}

	/**
	 * A text of more than one line, escaped: a line break typed in the sidebar
	 * is kept.
	 *
	 * @param mixed $value  Stored value.
	 * @param int   $length Longest it is, in characters.
	 * @return string Escaped markup, or an empty string.
	 */
	private static function clean_paragraph( $value, int $length ): string {
		$text = is_string( $value ) ? mb_substr( trim( sanitize_textarea_field( $value ) ), 0, $length ) : '';

		return '' !== $text ? nl2br( esc_html( $text ), false ) : '';
	}
}
