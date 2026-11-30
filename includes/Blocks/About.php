<?php
/**
 * Server-side rendering for the About block.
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
 * Renders wpdefcs/about: a label, a title, a text, a row of highlights, a
 * card with one fact and up to two buttons, beside a photo that fades into
 * the background of the block.
 *
 * Everything it says is written in the sidebar: it reads no product. An
 * element with nothing to say is not drawn, and a block with nothing at all
 * is not there. The page is the same for every visitor, and no script runs.
 */
final class About {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/about';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-about';

	/**
	 * The elements with a font of their own: the attribute and the name of the
	 * element in the classes and the variables.
	 */
	const FONTS = array( 'titleFont' => 'title' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'imageSide' => array( 'end', 'start' ),
		'minHeight' => array( 'medium', 'content', 'large' ),
	);

	/**
	 * How strong the color over the photo is, from 0 (none: the photo shows
	 * whole) to 100, and what a block has when it says nothing.
	 */
	const OVERLAY_DEFAULT = 50;

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: the start (the default), the center or the end of the column of
	 * the content.
	 */
	const ALIGNS = array(
		'labelAlign'       => 'label',
		'titleAlign'       => 'title',
		'descriptionAlign' => 'description',
		'featuresAlign'    => 'features',
		'highlightAlign'   => 'highlight',
		'buttonsAlign'     => 'buttons',
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The sizes of each element (its text, and its corners when it is a box):
	 * attribute => [ CSS variable, preset type ]. Empty keeps what the block
	 * gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-about-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-about-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-about-description-size', 'font-size' ),
		'featureSize'     => array( '--wpdefcs-about-feature-size', 'font-size' ),
		'highlightSize'   => array( '--wpdefcs-about-highlight-size', 'font-size' ),
		'buttonSize'      => array( '--wpdefcs-about-button-size', 'font-size' ),
		// The rounding of the corners of the elements that are a box. Empty keeps
		// the one the block gives the label and the card, and the theme's for
		// the buttons.
		'labelRadius'     => array( '--wpdefcs-about-label-radius', 'border-radius' ),
		'highlightRadius' => array( '--wpdefcs-about-highlight-radius', 'border-radius' ),
		'buttonRadius'    => array( '--wpdefcs-about-button-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'              => '--wpdefcs-about-accent',
		'surfaceColor'             => '--wpdefcs-about-surface',
		'inkColor'                 => '--wpdefcs-about-ink',
		// The color over the photo, on the side of the text: the background of
		// the block until another is chosen.
		'overlayColor'             => '--wpdefcs-about-overlay-color',
		// The colors of each element, which win over the three above.
		'labelColor'               => '--wpdefcs-about-label-color',
		'labelBackgroundColor'     => '--wpdefcs-about-label-bg',
		'titleColor'               => '--wpdefcs-about-title-color',
		'descriptionColor'         => '--wpdefcs-about-description-color',
		'featureIconColor'         => '--wpdefcs-about-feature-icon-color',
		'featureTextColor'         => '--wpdefcs-about-feature-color',
		'highlightTextColor'       => '--wpdefcs-about-highlight-color',
		'highlightBackgroundColor' => '--wpdefcs-about-highlight-bg',
		'highlightIconColor'       => '--wpdefcs-about-highlight-icon-color',
		'buttonTextColor'          => '--wpdefcs-about-button-color',
		'buttonBackgroundColor'    => '--wpdefcs-about-button-bg',
		'secondButtonTextColor'    => '--wpdefcs-about-button-2-color',
		'secondButtonBorderColor'  => '--wpdefcs-about-button-2-border',
	);

	/**
	 * The width of the block as a card: from 480 to 2560 px; empty, which is
	 * what a new block has, is the full width. The block is always full by its
	 * alignment, and the card is centered in it.
	 */
	const BLOCK_WIDTH_MIN = 480;

	const BLOCK_WIDTH_MAX = 2560;

	/**
	 * The width of the content: from 880 to 2560 px, 1280 when the block says
	 * nothing, and no limit when it says "none". The background and the photo
	 * still reach the edges of the block.
	 */
	const CONTENT_WIDTH_MIN = 880;

	const CONTENT_WIDTH_MAX = 2560;

	const CONTENT_WIDTH_DEFAULT = 1280;

	/**
	 * The rounding of the corners of the card, by the name the attribute
	 * "blockRadius" has, in pixels. The large one is the default.
	 */
	const CARD_RADIUS = array(
		'none'   => 0,
		'small'  => 8,
		'medium' => 16,
		'large'  => 24,
	);

	const CARD_RADIUS_DEFAULT = 24;

	/**
	 * The most highlights and buttons a block shows.
	 */
	const MAX_FEATURES = 4;

	const MAX_BUTTONS = 2;

	/**
	 * Longest text of each short element, in characters. The title and the
	 * description are not cut.
	 */
	const MAX_SHORT_TEXT = 120;

	/**
	 * Registered image size of the photo.
	 */
	const IMAGE_SIZE = 'full';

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
		$content    = self::render_content( $attributes );
		$media      = Placeholder::is_on( $attributes ) ? self::render_media( $attributes, $design ) : '';

		// A block that shows its photo and has none yet shows where it goes, in
		// the editor and on the site: the layout is the one the photo will have.
		// With the photo turned off the text takes the whole block.
		if ( '' === $media && '' !== $content && Placeholder::is_on( $attributes ) ) {
			$media = self::render_media_placeholder();
		}

		// Nothing written and no photo: visitors get nothing, and the editor is
		// told where the content goes.
		if ( '' === $content && '' === $media ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html__( 'Write the content of this block in the settings sidebar: the title, the text, the highlights, the buttons and the photo.', 'definitivo-commerce-studio' )
				)
				: '';
		}

		// The root is the room of the block (always full by its alignment); the
		// card is the block as it is seen, as wide as the owner says; the shell is
		// how wide the content is, centered in the card, while the photo and the
		// background reach the edges of the card.
		// A photo behind the whole block, when it has no photo of its own beside
		// the text: with one, that photo is what is behind the text.
		$backdrop = '' === $media ? Backdrop::render( $attributes, self::ROOT ) : '';

		return sprintf(
			'<section %1$s><div class="%2$s__card">%5$s%3$s%4$s</div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, '' !== $media ) . ( '' !== $backdrop ? ' ' . self::ROOT . '--has-backdrop' : '' ),
					'style' => self::get_wrapper_style( $design ) . ( '' !== $backdrop ? CssValue::declarations( Backdrop::get_variables( $attributes ) ) : '' ),
				)
			),
			self::ROOT,
			$media,
			'' !== $content ? sprintf( '<div class="%1$s__shell"><div class="%1$s__content">%2$s</div></div>', self::ROOT, $content ) : '',
			$backdrop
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
			Design::choices( $attributes, array_fill_keys( array_keys( self::ALIGNS ), self::ALIGN_CHOICES ) ),
			Design::switches( $attributes, array( 'featureDividers' ), true ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		// Where the photo is anchored: 0 to 100 % of each axis, the middle when
		// the block says nothing.
		foreach ( array( 'focalX', 'focalY' ) as $axis ) {
			$value           = $attributes[ $axis ] ?? 0.5;
			$design[ $axis ] = is_numeric( $value ) ? (int) round( min( 1, max( 0, (float) $value ) ) * 100 ) : 50;
		}

		$strength                  = $attributes['overlayStrength'] ?? self::OVERLAY_DEFAULT;
		$design['overlayStrength'] = is_numeric( $strength ) ? (int) round( min( 100, max( 0, (float) $strength ) ) ) : self::OVERLAY_DEFAULT;

		$design['colorScheme']  = Scheme::get( $attributes );
		$design['spacing']      = Spacing::get_variables( $attributes, self::ROOT );
		$design['fonts']        = Fonts::get( $attributes, self::FONTS );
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
	 * pixels ("1200px") from 480 to 2560, and empty (or anything else) for the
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
	 * The rounding of the corners of the card, from the attribute, in pixels.
	 *
	 * @param mixed $value The attribute.
	 * @return int
	 */
	public static function get_block_radius( $value ): int {
		return is_string( $value ) && isset( self::CARD_RADIUS[ $value ] ) ? self::CARD_RADIUS[ $value ] : self::CARD_RADIUS_DEFAULT;
	}

	/**
	 * A whole number of pixels written as "1200px".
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
	 * @param array $design    Normalized design attributes.
	 * @param bool  $has_media Whether the block has a photo.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, bool $has_media ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'image-' . $design['imageSide'],
			$modifier . 'height-' . $design['minHeight'],
			$modifier . ( $has_media ? 'has-media' : 'no-media' ),
		);

		if ( $design['blockWidth'] > 0 ) {
			$classes[] = $modifier . 'block-capped';
		} elseif ( $design['blockRadius'] > 0 ) {
			$classes[] = $modifier . 'block-rounded';
		}

		if ( $design['contentWidth'] > 0 ) {
			$classes[] = $modifier . 'content-capped';
		}

		// An element away from the start of the column says so in a class.
		foreach ( self::ALIGNS as $name => $element ) {
			if ( 'start' !== $design[ $name ] ) {
				$classes[] = $modifier . $element . '-' . $design[ $name ];
			}
		}

		// The size and the corners of the buttons are the theme's until chosen.
		if ( '' !== $design['buttonSize'] ) {
			$classes[] = $modifier . 'has-button-size';
		}

		if ( '' !== $design['buttonRadius'] ) {
			$classes[] = $modifier . 'has-button-radius';
		}

		if ( $design['featureDividers'] ) {
			$classes[] = $modifier . 'dividers';
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors and where the photo is anchored.
	 *
	 * The accent is the theme's until another is chosen. The text over the
	 * accent (the main button) is white or near black, whichever reads better
	 * on it, when the accent can be known without a browser.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_style( array $design ): string {
		$variables = Design::variables( $design, self::COLORS );
		$variables = array_merge(
			$variables,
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
		$accent    = '' !== $design['accentColor'] ? $design['accentColor'] : Scheme::get_accent( $design );
		$theme     = Scheme::get_theme( $design );

		// The background and the text of the theme: what the block is drawn on
		// (the cards, and the tint of its own background) until the owner chooses.
		$variables['--wpdefcs-about-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-about-ink'] = $theme['ink'];
		}

		$variables['--wpdefcs-about-accent']    = $accent;
		$variables['--wpdefcs-about-on-accent'] = self::get_on_accent( '' !== $design['buttonBackgroundColor'] ? $design['buttonBackgroundColor'] : $accent );
		$variables['--wpdefcs-about-focal']     = $design['focalX'] . '% ' . $design['focalY'] . '%';

		// The color over the photo, by its strength. The stylesheet has the
		// numbers of the default; another strength sends its own.
		if ( self::OVERLAY_DEFAULT !== $design['overlayStrength'] ) {
			$variables = array_merge( $variables, self::get_overlay_variables( $design['overlayStrength'] ) );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-about-block-width'] = $design['blockWidth'] . 'px';

			if ( self::CARD_RADIUS_DEFAULT !== $design['blockRadius'] ) {
				$variables['--wpdefcs-about-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-about-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-about-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['spacing'] );
	}

	/**
	 * What a strength of the color over the photo is, for the stylesheet.
	 *
	 * The color is solid under the text, then clears, and from some point on the
	 * photo shows whole: the three points move towards the photo as the strength
	 * grows, as parts of the width of the content. Below the middle of the scale
	 * the color itself also thins out, down to nothing at zero. On a narrow
	 * screen with the photo behind the text, the color covers all of it, by the
	 * "veil".
	 *
	 * @param int $strength From 0 to 100.
	 * @return array<string, string> Values by CSS variable.
	 */
	public static function get_overlay_variables( int $strength ): array {
		$part  = min( 100, max( 0, $strength ) ) / 100;
		$alpha = min( 1, $part * 2 );

		return array(
			'--wpdefcs-about-scrim-solid'   => Design::decimal( 0.10 + 0.42 * $part, 0, 1 ),
			'--wpdefcs-about-scrim-mid'     => Design::decimal( 0.29 + 0.36 * $part, 0, 1 ),
			'--wpdefcs-about-scrim-clear'   => Design::decimal( 0.51 + 0.43 * $part, 0, 1 ),
			'--wpdefcs-about-overlay-alpha' => (int) round( $alpha * 100 ) . '%',
			'--wpdefcs-about-veil'          => (int) round( ( 65 + 30 * $part ) * $alpha ) . '%',
		);
	}

	/**
	 * The color of a text over the accent: white, or near black on a light
	 * accent, by the contrast each one has with it (WCAG).
	 *
	 * @param string $accent CSS color.
	 * @return string
	 */
	public static function get_on_accent( string $accent ): string {
		$hex = ThemeColors::to_hex( $accent );

		if ( null === $hex ) {
			return '#fff';
		}

		$channels = ThemeColors::channels( $hex );
		$on_white = ThemeColors::contrast( $channels, array( 255, 255, 255 ) );
		$on_black = ThemeColors::contrast( $channels, array( 17, 17, 17 ) );

		return $on_white >= $on_black ? '#fff' : '#111';
	}

	/**
	 * The photo: an image of the media library, anchored where the block says.
	 * Without a text alternative it is decoration, and says nothing to a screen
	 * reader.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $design     Normalized design attributes.
	 * @return string Empty when the block has no photo, or the file is gone.
	 */
	private static function render_media( array $attributes, array $design ): string {
		$image_id = absint( $attributes['imageId'] ?? 0 );

		if ( ! $image_id || ! Picture::is_image( $image_id ) ) {
			return '';
		}

		$image = Picture::get_image(
			$image_id,
			self::IMAGE_SIZE,
			false,
			array(
				'class'    => self::ROOT . '__image',
				'alt'      => self::clean_text( $attributes['imageAlt'] ?? '' ),
				// The photo is as wide as the card: the window, or the width the
				// owner gave the block.
				'sizes'    => $design['blockWidth'] > 0 ? sprintf( '(max-width: %1$dpx) 100vw, %1$dpx', $design['blockWidth'] ) : '100vw',
				'decoding' => 'async',
			)
		);

		if ( '' === $image ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__media">%2$s</div>',
			self::ROOT,
			wp_kses( $image, ProductMarkup::get_allowed_html() )
		);
	}

	/**
	 * The place of the photo of a block that has none yet: the drawing that
	 * stands for it, where the photo will be.
	 *
	 * @return string
	 */
	private static function render_media_placeholder(): string {
		return sprintf(
			'<div class="%1$s__media %1$s__media--placeholder">%2$s</div>',
			self::ROOT,
			Placeholder::render( self::ROOT . '__image' )
		);
	}

	/**
	 * The elements of the block, in the order of the layout.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_content( array $attributes ): string {
		return self::render_label( (array) ( $attributes['label'] ?? array() ) )
			. ( Design::is_shown( $attributes, 'showTitle' ) ? self::render_heading( (array) ( $attributes['heading'] ?? array() ) ) : '' )
			. ( Design::is_shown( $attributes, 'showDescription' ) ? self::render_description( $attributes['description'] ?? '' ) : '' )
			. self::render_features( (array) ( $attributes['features'] ?? array() ) )
			. self::render_highlight( (array) ( $attributes['highlight'] ?? array() ) )
			. self::render_buttons( (array) ( $attributes['buttons'] ?? array() ) );
	}

	/**
	 * The label above the title: an icon and a few words.
	 *
	 * @param array $label The element.
	 * @return string
	 */
	private static function render_label( array $label ): string {
		$text = self::clean_text( $label['text'] ?? '', self::MAX_SHORT_TEXT );

		if ( ! self::is_on( $label ) || '' === $text ) {
			return '';
		}

		return sprintf(
			'<p class="%1$s__label">%2$s<span>%3$s</span></p>',
			self::ROOT,
			Icons::render( $label['icon'] ?? '', self::ROOT . '__label-icon' ),
			esc_html( $text )
		);
	}

	/**
	 * The title, at the level the block says (2 when it says nothing).
	 *
	 * @param array $heading The element.
	 * @return string
	 */
	private static function render_heading( array $heading ): string {
		$text = self::clean_text( $heading['text'] ?? '' );

		if ( '' === $text ) {
			return '';
		}

		$level = absint( $heading['level'] ?? 2 );
		$level = $level >= 1 && $level <= 6 ? $level : 2;

		return sprintf( '<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>', $level, self::ROOT, esc_html( $text ), Words::get_style( $text ) );
	}

	/**
	 * The text under the title. A line break typed in the sidebar is kept.
	 *
	 * @param mixed $description Stored text.
	 * @return string
	 */
	private static function render_description( $description ): string {
		$text = is_string( $description ) ? trim( sanitize_textarea_field( $description ) ) : '';

		if ( '' === $text ) {
			return '';
		}

		return sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, nl2br( esc_html( $text ), false ) );
	}

	/**
	 * The row of highlights: each one an icon and a short text.
	 *
	 * @param array $features The element.
	 * @return string
	 */
	private static function render_features( array $features ): string {
		if ( ! self::is_on( $features ) ) {
			return '';
		}

		$items = '';
		$count = 0;

		foreach ( (array) ( $features['items'] ?? array() ) as $item ) {
			$text = is_array( $item ) ? self::clean_text( $item['text'] ?? '', self::MAX_SHORT_TEXT ) : '';

			if ( '' === $text ) {
				continue;
			}

			$items .= sprintf(
				'<li class="%1$s__feature">%2$s<span class="%1$s__feature-text">%3$s</span></li>',
				self::ROOT,
				Icons::render( $item['icon'] ?? '', self::ROOT . '__feature-icon' ),
				esc_html( $text )
			);

			if ( ++$count >= self::MAX_FEATURES ) {
				break;
			}
		}

		return '' !== $items ? sprintf( '<ul class="%1$s__features">%2$s</ul>', self::ROOT, $items ) : '';
	}

	/**
	 * The card with one fact: an icon, a few words in bold and the rest.
	 *
	 * @param array $highlight The element.
	 * @return string
	 */
	private static function render_highlight( array $highlight ): string {
		$strong = self::clean_text( $highlight['strong'] ?? '', self::MAX_SHORT_TEXT );
		$text   = self::clean_text( $highlight['text'] ?? '', self::MAX_SHORT_TEXT );

		if ( ! self::is_on( $highlight ) || ( '' === $strong && '' === $text ) ) {
			return '';
		}

		$icon = Icons::render( $highlight['icon'] ?? '' );

		return sprintf(
			'<p class="%1$s__highlight">%2$s<span class="%1$s__highlight-text">%3$s%4$s</span></p>',
			self::ROOT,
			'' !== $icon ? sprintf( '<span class="%1$s__highlight-icon">%2$s</span>', self::ROOT, $icon ) : '',
			'' !== $strong ? '<strong>' . esc_html( $strong ) . '</strong>' . ( '' !== $text ? ' ' : '' ) : '',
			esc_html( $text )
		);
	}

	/**
	 * The buttons: the first one filled, with its icon after the text, and the
	 * second an outline, with its icon before. A button needs a text and an
	 * address; without either, or with its switch off, it is not drawn.
	 *
	 * They have the markup of the core Button block, so the theme gives them
	 * its shape and type; the colors are the block's.
	 *
	 * @param array $buttons The element.
	 * @return string
	 */
	private static function render_buttons( array $buttons ): string {
		$html  = '';
		$index = 0;

		foreach ( array_slice( array_values( $buttons ), 0, self::MAX_BUTTONS ) as $button ) {
			$is_main = 0 === $index++;
			$text    = is_array( $button ) ? self::clean_text( $button['text'] ?? '', self::MAX_SHORT_TEXT ) : '';
			$url     = is_array( $button ) ? esc_url( (string) ( $button['url'] ?? '' ) ) : '';

			if ( '' === $text || '' === $url || ! self::is_on( $button ) ) {
				continue;
			}

			$icon  = Icons::render( $button['icon'] ?? '', self::ROOT . '__button-icon' );
			$label = '<span>' . esc_html( $text ) . '</span>';

			$html .= sprintf(
				'<div class="wp-block-button %1$s__action %1$s__action--%2$s"><a class="wp-block-button__link wp-element-button %1$s__button" href="%3$s"%4$s>%5$s</a></div>',
				self::ROOT,
				$is_main ? 'fill' : 'outline',
				$url,
				! empty( $button['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : '',
				$is_main ? $label . $icon : $icon . $label
			);
		}

		return '' !== $html ? sprintf( '<div class="%1$s__buttons">%2$s</div>', self::ROOT, $html ) : '';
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
}
