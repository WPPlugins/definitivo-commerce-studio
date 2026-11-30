<?php
/**
 * Server-side rendering for the Features block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WPDef\CommerceStudio\Blocks\ProductHero\ThemeColors;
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
use WPDef\CommerceStudio\ProductMarkup;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/features: a heading (a label, a title and a text) over a
 * grid of cards, each one a detail of a product: a photo behind an icon, a
 * small label or a number, a title and a text.
 *
 * Everything it says is written in the sidebar: it reads no product. An
 * element with nothing to say is not drawn, a card with nothing is left out,
 * and a block with nothing at all is not there. The page is the same for
 * every visitor, and no script runs.
 */
final class Features {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/features';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-features';

	/**
	 * The elements with a font of their own: the attribute and the name of the
	 * element in the classes and the variables.
	 */
	const FONTS = array( 'titleFont' => 'title' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'arrangement'  => array( 'featured', 'grid' ),
		'featuredSide' => array( 'start', 'end' ),
		'cardHeight'   => array( 'medium', 'compact', 'tall' ),
	);

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it, with the one each has when the block says nothing: the heading
	 * is centered, and what is in a card starts where the card does.
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'center' ),
		'titleAlign'       => array( 'title', 'center' ),
		'descriptionAlign' => array( 'description', 'center' ),
		'cardTopAlign'     => array( 'card-top', 'start' ),
		'cardTitleAlign'   => array( 'card-title', 'start' ),
		'cardTextAlign'    => array( 'card-text', 'start' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The sizes of each element (its text, its corners when it is a box, and
	 * the space between the cards): attribute => [ CSS variable, preset type ].
	 * Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-features-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-features-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-features-description-size', 'font-size' ),
		'cardLabelSize'   => array( '--wpdefcs-features-card-label-size', 'font-size' ),
		'cardStatSize'    => array( '--wpdefcs-features-card-stat-size', 'font-size' ),
		'cardTitleSize'   => array( '--wpdefcs-features-card-title-size', 'font-size' ),
		'cardTextSize'    => array( '--wpdefcs-features-card-text-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-features-label-radius', 'border-radius' ),
		'cardRadius'      => array( '--wpdefcs-features-card-radius', 'border-radius' ),
		'cardGap'         => array( '--wpdefcs-features-gap', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme, or the tone of each card.
	 */
	const COLORS = array(
		'accentColor'          => '--wpdefcs-features-accent',
		'surfaceColor'         => '--wpdefcs-features-surface',
		'inkColor'             => '--wpdefcs-features-ink',
		// The colors of each element, which win over the three above and, in
		// the cards, over the tone of the card.
		'labelColor'           => '--wpdefcs-features-label-color',
		'labelBackgroundColor' => '--wpdefcs-features-label-bg',
		'titleColor'           => '--wpdefcs-features-title-color',
		'descriptionColor'     => '--wpdefcs-features-description-color',
		'cardIconColor'        => '--wpdefcs-features-card-icon-color',
		'cardLabelColor'       => '--wpdefcs-features-card-label-color',
		'cardStatColor'        => '--wpdefcs-features-card-stat-color',
		'cardTitleColor'       => '--wpdefcs-features-card-title-color',
		'cardTextColor'        => '--wpdefcs-features-card-text-color',
	);

	/**
	 * The width of the block as a card: from 480 to 2560 px; empty, which is
	 * what a new block has, is the full width.
	 */
	const BLOCK_WIDTH_MIN = 480;

	const BLOCK_WIDTH_MAX = 2560;

	/**
	 * The width of the content: from 880 to 2560 px, 1280 when the block says
	 * nothing, and no limit when it says "none".
	 */
	const CONTENT_WIDTH_MIN = 880;

	const CONTENT_WIDTH_MAX = 2560;

	const CONTENT_WIDTH_DEFAULT = 1280;

	/**
	 * The rounding of the corners of the block as a card, by the name the
	 * attribute "blockRadius" has, in pixels. The large one is the default.
	 */
	const BLOCK_RADIUS = array(
		'none'   => 0,
		'small'  => 8,
		'medium' => 16,
		'large'  => 24,
	);

	const BLOCK_RADIUS_DEFAULT = 24;

	/**
	 * The most cards a block shows, and the columns of the plain grid: default,
	 * minimum, maximum.
	 */
	const MAX_CARDS = 6;

	const COLUMNS = array( 3, 2, 4 );

	/**
	 * How strong the color over the photo of a card is, from 0 (none) to 100,
	 * and what a card has when it says nothing.
	 */
	const OVERLAY_DEFAULT = 50;

	/**
	 * The text of a card over its photo: light (over a dark color) or dark
	 * (over a light one). The first is the default.
	 */
	const TONES = array( 'light', 'dark' );

	/**
	 * Longest text of each short element, in characters. The titles and the
	 * texts are not cut.
	 */
	const MAX_SHORT_TEXT = 120;

	const MAX_STAT = 12;

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether this is the editor's preview; null asks the request.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$design     = self::get_design( $attributes );
		$level      = self::get_heading_level( (array) ( $attributes['heading'] ?? array() ) );
		$header     = self::render_header( $attributes, $level );
		$cards      = self::render_cards( (array) ( $attributes['cards'] ?? array() ), $design, $level );

		// Nothing written and no card: visitors get nothing, and the editor is
		// told where the content goes.
		if ( '' === $header && '' === $cards['html'] ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html__( 'Write the content of this block in the settings sidebar: the title, the text and the cards.', 'definitivo-commerce-studio' )
				)
				: '';
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%5$s<div class="%2$s__shell">%3$s%4$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, $cards['count'] ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			self::ROOT,
			$header,
			$cards['html'],
			Backdrop::render( $attributes, self::ROOT )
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
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

		list( $default, $min, $max ) = self::COLUMNS;

		$design['columns']     = Design::number( $attributes['columns'] ?? null, $default, $min, $max );
		$design['colorScheme'] = Scheme::get( $attributes );
		$design['backdrop']    = Backdrop::get_variables( $attributes );
		$design['spacing']     = Spacing::get_variables( $attributes, self::ROOT );
		$design['fonts']       = Fonts::get( $attributes, self::FONTS );
		$design['hasBackdrop'] = Backdrop::get_image_id( $attributes ) > 0;
		// The soft light of the accent at the top of the block, until it is turned off.
		$design['showGlow']     = false !== ( $attributes['showGlow'] ?? true );
		$design['blockWidth']   = self::get_block_width( $attributes['blockWidth'] ?? '' );
		$design['contentWidth'] = self::get_content_width( $attributes['contentWidth'] ?? '' );
		$design['blockRadius']  = self::get_block_radius( $attributes['blockRadius'] ?? '' );

		// The full width is square until its owner chooses a corner.
		if ( 0 === $design['blockWidth'] ) {
			$design['blockRadius'] = BlockWidth::get_full_radius( $attributes['blockRadius'] ?? '' );
		}

		return $design;
	}

	/**
	 * The width of the block as a card, from the attribute: a whole number of
	 * pixels ("1280px") from 480 to 2560, and empty (or anything else) for the
	 * full width. The editor reads it the same way (src/editor/widths.js).
	 *
	 * @param mixed $value The attribute.
	 * @return int Pixels, or 0 for the full width.
	 */
	public static function get_block_width( $value ): int {
		$px = self::get_pixels( $value );

		return $px >= self::BLOCK_WIDTH_MIN && $px <= self::BLOCK_WIDTH_MAX ? $px : 0;
	}

	/**
	 * The width of the content, from the attribute: a whole number of pixels in
	 * the range, "none" for no limit, and empty (or out of the range) for 1280.
	 *
	 * @param mixed $value The attribute.
	 * @return int Pixels, or 0 for no limit.
	 */
	public static function get_content_width( $value ): int {
		if ( 'none' === $value ) {
			return 0;
		}

		$px = self::get_pixels( $value );

		return $px >= self::CONTENT_WIDTH_MIN && $px <= self::CONTENT_WIDTH_MAX ? $px : self::CONTENT_WIDTH_DEFAULT;
	}

	/**
	 * The rounding of the corners of the block as a card, in pixels.
	 *
	 * @param mixed $value The attribute.
	 * @return int
	 */
	public static function get_block_radius( $value ): int {
		return is_string( $value ) && isset( self::BLOCK_RADIUS[ $value ] ) ? self::BLOCK_RADIUS[ $value ] : self::BLOCK_RADIUS_DEFAULT;
	}

	/**
	 * A whole number of pixels written as "1280px".
	 *
	 * @param mixed $value Stored value.
	 * @return int 0 when it is not one.
	 */
	private static function get_pixels( $value ): int {
		return is_string( $value ) && preg_match( '/^([1-9]\d{2,3})px$/', $value, $matches ) ? (int) $matches[1] : 0;
	}

	/**
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $count  Cards drawn.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $count ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'arrangement-' . $design['arrangement'],
			$modifier . 'featured-' . $design['featuredSide'],
			$modifier . 'height-' . $design['cardHeight'],
			$modifier . 'cards-' . $count,
		);

		// With the first card large and more than three beside it, the others
		// go in two columns instead of one tall pile.
		if ( 'featured' === $design['arrangement'] && $count > 4 ) {
			$classes[] = $modifier . 'side-wide';
		}

		if ( $design['hasBackdrop'] ) {
			$classes[] = $modifier . 'has-backdrop';
		}

		if ( ! $design['showGlow'] ) {
			$classes[] = $modifier . 'no-glow';
		}

		if ( $design['blockWidth'] > 0 ) {
			$classes[] = $modifier . 'block-capped';
		} elseif ( $design['blockRadius'] > 0 ) {
			$classes[] = $modifier . 'block-rounded';
		}

		if ( $design['contentWidth'] > 0 ) {
			$classes[] = $modifier . 'content-capped';
		}

		foreach ( self::ALIGNS as $name => list( $element ) ) {
			$classes[] = $modifier . $element . '-' . $design[ $name ];
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes and its widths.
	 *
	 * The accent, the background and the text are the theme's until others are
	 * chosen.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_style( array $design ): string {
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

		$variables['--wpdefcs-features-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-features-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-features-accent'] = Scheme::get_accent( $design );
		}

		$variables['--wpdefcs-features-columns'] = $design['columns'];

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-features-block-width'] = $design['blockWidth'] . 'px';

			if ( self::BLOCK_RADIUS_DEFAULT !== $design['blockRadius'] ) {
				$variables['--wpdefcs-features-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-features-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-features-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * The level of the title of the block: 2 when it says nothing.
	 *
	 * @param array $heading The element.
	 * @return int
	 */
	private static function get_heading_level( array $heading ): int {
		$level = absint( $heading['level'] ?? 2 );

		return $level >= 1 && $level <= 6 ? $level : 2;
	}

	/**
	 * The heading of the block: a label, the title and a text.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $level      Level of the title.
	 * @return string
	 */
	private static function render_header( array $attributes, int $level ): string {
		$label   = (array) ( $attributes['label'] ?? array() );
		$heading = (array) ( $attributes['heading'] ?? array() );
		$html    = '';

		$text = self::clean_text( $label['text'] ?? '', self::MAX_SHORT_TEXT );

		if ( self::is_on( $label ) && '' !== $text ) {
			$html .= sprintf(
				'<p class="%1$s__label">%2$s<span>%3$s</span></p>',
				self::ROOT,
				Icons::render( $label['icon'] ?? '', self::ROOT . '__label-icon' ),
				esc_html( $text )
			);
		}

		$title = Design::is_shown( $attributes, 'showTitle' ) ? self::clean_text( $heading['text'] ?? '' ) : '';

		if ( '' !== $title ) {
			$html .= sprintf( '<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>', $level, self::ROOT, esc_html( $title ), Words::get_style( $title ) );
		}

		$description = Design::is_shown( $attributes, 'showDescription' ) ? self::clean_paragraph( $attributes['description'] ?? '' ) : '';

		if ( '' !== $description ) {
			$html .= sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, $description );
		}

		return '' !== $html ? sprintf( '<div class="%1$s__header">%2$s</div>', self::ROOT, $html ) : '';
	}

	/**
	 * The cards, as a list.
	 *
	 * @param array $cards  The cards of the block.
	 * @param array $design Normalized design attributes.
	 * @param int   $level  Level of the title of the block: the titles of the
	 *                      cards are one level below it.
	 * @return array{html: string, count: int}
	 */
	private static function render_cards( array $cards, array $design, int $level ): array {
		$html  = '';
		$count = 0;

		foreach ( $cards as $card ) {
			$drawn = is_array( $card ) ? self::render_card( $card, $design, min( 6, $level + 1 ), 0 === $count ) : '';

			if ( '' === $drawn ) {
				continue;
			}

			$html .= $drawn;

			if ( ++$count >= self::MAX_CARDS ) {
				break;
			}
		}

		return array(
			'html'  => '' !== $html ? sprintf( '<ul class="%1$s__cards">%2$s</ul>', self::ROOT, $html ) : '',
			'count' => $count,
		);
	}

	/**
	 * One card: a photo behind, under a color that keeps the text readable, and
	 * over it an icon with a small label or a number, a title and a text.
	 *
	 * @param array $card     The card.
	 * @param array $design   Normalized design attributes.
	 * @param int   $level    Level of the title of the card.
	 * @param bool  $is_first Whether it is the first card drawn, which is the
	 *                        large one when the block has one.
	 * @return string Empty for a card with nothing to show.
	 */
	private static function render_card( array $card, array $design, int $level, bool $is_first ): string {
		$label = self::clean_text( $card['label'] ?? '', self::MAX_SHORT_TEXT );
		$stat  = self::clean_text( $card['stat'] ?? '', self::MAX_STAT );
		$title = self::clean_text( $card['title'] ?? '' );
		$text  = self::clean_paragraph( $card['text'] ?? '' );
		$icon  = Icons::render( $card['icon'] ?? '', self::ROOT . '__card-icon' );
		$media = self::render_card_media( $card, $design, $is_first );

		if ( '' === $label && '' === $stat && '' === $title && '' === $text && '' === $media ) {
			return '';
		}

		// The top of the card: the icon beside the number when there is one, or
		// beside the small label; a number has its label above it.
		$top = '';

		if ( '' !== $stat ) {
			$top = ( '' !== $label ? sprintf( '<p class="%1$s__card-label">%2$s</p>', self::ROOT, esc_html( $label ) ) : '' )
				. sprintf( '<p class="%1$s__card-stat">%2$s<span>%3$s</span></p>', self::ROOT, $icon, esc_html( $stat ) );
		} elseif ( '' !== $label ) {
			$top = sprintf( '<p class="%1$s__card-label">%2$s<span>%3$s</span></p>', self::ROOT, $icon, esc_html( $label ) );
		} elseif ( '' !== $icon ) {
			$top = sprintf( '<p class="%1$s__card-symbol">%2$s</p>', self::ROOT, $icon );
		}

		$content = ( '' !== $top ? sprintf( '<div class="%1$s__card-top">%2$s</div>', self::ROOT, $top ) : '' )
			. ( '' !== $title ? sprintf( '<h%1$d class="%2$s__card-title">%3$s</h%1$d>', $level, self::ROOT, esc_html( $title ) ) : '' )
			. ( '' !== $text ? sprintf( '<p class="%1$s__card-text">%2$s</p>', self::ROOT, $text ) : '' );

		$tone    = in_array( $card['tone'] ?? '', self::TONES, true ) ? $card['tone'] : self::TONES[0];
		$classes = array(
			self::ROOT . '__card',
			self::ROOT . '__card--text-' . $tone,
			self::ROOT . '__card--' . ( '' !== $media ? 'has-photo' : 'no-photo' ),
		);

		if ( $is_first && 'featured' === $design['arrangement'] ) {
			$classes[] = self::ROOT . '__card--featured';
		}

		$style = self::get_card_style( $card );

		return sprintf(
			'<li class="%1$s"%2$s>%3$s%4$s</li>',
			esc_attr( implode( ' ', $classes ) ),
			'' !== $style ? ' style="' . esc_attr( $style ) . '"' : '',
			$media,
			'' !== $content ? sprintf( '<div class="%1$s__card-content">%2$s</div>', self::ROOT, $content ) : ''
		);
	}

	/**
	 * The photo of a card: an image of the media library, anchored where the
	 * card says. Without a text alternative it is decoration.
	 *
	 * @param array $card     The card.
	 * @param array $design   Normalized design attributes.
	 * @param bool  $is_large Whether the card is the large one.
	 * @return string Empty when the card has no photo.
	 */
	private static function render_card_media( array $card, array $design, bool $is_large ): string {
		$image_id = absint( $card['imageId'] ?? 0 );
		$has_file = $image_id && Picture::is_image( $image_id );

		// A card says whether it has a photo (`showImage`); one that says nothing
		// has it when a photo was chosen for it. A card with a photo to come
		// shows the drawing that stands for it, under the color of the card.
		if ( ! ( $card['showImage'] ?? $has_file ) ) {
			return '';
		}

		if ( ! $has_file ) {
			return sprintf( '<div class="%1$s__card-media">%2$s</div>', self::ROOT, Placeholder::render( self::ROOT . '__card-image' ) );
		}

		// How wide a card is drawn: the whole content on a narrow screen, and a
		// share of it otherwise (half for the large card and its neighbours).
		$content = $design['contentWidth'] > 0 ? $design['contentWidth'] : 1920;
		$share   = 'grid' === $design['arrangement'] && ! $is_large ? (int) ceil( $content / $design['columns'] ) : (int) ceil( $content / 2 );

		$focal = array();

		foreach ( array( 'focalX', 'focalY' ) as $axis ) {
			$value   = $card[ $axis ] ?? 0.5;
			$focal[] = ( is_numeric( $value ) ? (int) round( min( 1, max( 0, (float) $value ) ) * 100 ) : 50 ) . '%';
		}

		$image = Picture::get_image(
			$image_id,
			'large',
			false,
			array(
				'class'    => self::ROOT . '__card-image',
				'alt'      => self::clean_text( $card['imageAlt'] ?? '' ),
				'sizes'    => sprintf( '(max-width: 781px) 100vw, %dpx', $share ),
				'loading'  => 'lazy',
				'decoding' => 'async',
				'style'    => 'object-position:' . implode( ' ', $focal ),
			)
		);

		if ( '' === $image ) {
			return '';
		}

		$allowed                 = ProductMarkup::get_allowed_html();
		$allowed['img']['style'] = true;

		return sprintf( '<div class="%1$s__card-media">%2$s</div>', self::ROOT, wp_kses( $image, $allowed ) );
	}

	/**
	 * The color over the photo of a card, and how strong it is, as CSS
	 * variables of the card. The stylesheet has the color of each tone and the
	 * numbers of the default strength; a card sends only what it changes.
	 *
	 * The color is solid under the text, then clears, and from some point on
	 * the photo shows whole: the three points move towards the photo as the
	 * strength grows. Below the middle of the scale the color itself also thins
	 * out, down to nothing at zero.
	 *
	 * @param array $card The card.
	 * @return string
	 */
	private static function get_card_style( array $card ): string {
		$variables = array();
		$color     = CssValue::color( $card['overlayColor'] ?? '' );

		if ( '' !== $color ) {
			$variables['--wpdefcs-features-card-overlay'] = $color;
		}

		$strength = $card['overlayStrength'] ?? self::OVERLAY_DEFAULT;
		$strength = is_numeric( $strength ) ? (int) round( min( 100, max( 0, (float) $strength ) ) ) : self::OVERLAY_DEFAULT;

		if ( self::OVERLAY_DEFAULT !== $strength ) {
			$part  = $strength / 100;
			$alpha = min( 1, $part * 2 );

			$variables['--wpdefcs-features-card-solid'] = Design::decimal( 0.10 + 0.42 * $part, 0, 1 );
			$variables['--wpdefcs-features-card-mid']   = Design::decimal( 0.29 + 0.36 * $part, 0, 1 );
			$variables['--wpdefcs-features-card-clear'] = Design::decimal( 0.51 + 0.43 * $part, 0, 1 );
			$variables['--wpdefcs-features-card-alpha'] = (int) round( $alpha * 100 ) . '%';
		}

		return CssValue::declarations( $variables );
	}

	/**
	 * Whether an element is on: it is, unless the block says it is not.
	 *
	 * @param array $element The element.
	 * @return bool
	 */
	private static function is_on( array $element ): bool {
		return ! isset( $element['show'] ) || (bool) $element['show'];
	}

	/**
	 * Plain text from a stored value: no markup and no line breaks.
	 *
	 * @param mixed $value  Stored value.
	 * @param int   $length The most characters kept; 0 keeps all.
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
	 * @param mixed $value Stored value.
	 * @return string Escaped markup, or an empty string.
	 */
	private static function clean_paragraph( $value ): string {
		$text = is_string( $value ) ? trim( sanitize_textarea_field( $value ) ) : '';

		return '' !== $text ? nl2br( esc_html( $text ), false ) : '';
	}
}
