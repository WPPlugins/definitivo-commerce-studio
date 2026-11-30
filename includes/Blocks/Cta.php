<?php
/**
 * Server-side rendering for the Call to Action block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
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
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductSource;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\SampleImage;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/cta: the call that closes a page. A label, a large title, a
 * text, one button with short notes beside it and, at its side, a photo in a
 * frame, straight or tilted, with a caption.
 *
 * Everything is written in the sidebar. With a product, the button leads to
 * it and may say its price, and the photo and the caption are the ones of the
 * product until others are chosen. A block with nothing at all is not there.
 *
 * The band is in the accent color until its owner chooses a background: it
 * is the last thing of the page, and asks for the purchase. Its text is the
 * light or the dark one, whichever is read better over the background.
 */
final class Cta {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/cta';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-cta';

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array(
		'titleFont'       => 'title',
		'descriptionFont' => 'description',
		'labelFont'       => 'label',
		'buttonFont'      => 'button',
		'noteFont'        => 'note',
		'captionFont'     => 'caption',
	);

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'layoutName'  => array( 'framed', 'statement', 'cover', 'split' ),
		'photoStyle'  => array( 'tilted', 'frame', 'plain' ),
		'photoSide'   => array( 'end', 'start' ),
		'photoSize'   => array( 'medium', 'large', 'xlarge' ),
		'coverHeight' => array( 'medium', 'short', 'tall' ),
		'labelStyle'  => array( 'pill', 'plain' ),
		'titleWeight' => array( '', '400', '500', '600', '700', '800', '900' ),
	);

	/**
	 * What is off unless the block turns it on.
	 */
	const SWITCHES_OFF = array( 'titleUppercase' );

	/**
	 * What is on unless the block turns it off.
	 */
	const SWITCHES_ON = array( 'showPrice' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'start' ),
		'titleAlign'       => array( 'title', 'start' ),
		'descriptionAlign' => array( 'description', 'start' ),
		'buttonAlign'      => array( 'actions', 'start' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ]. Empty keeps what the
	 * block, or the theme, gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-cta-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-cta-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-cta-description-size', 'font-size' ),
		'buttonSize'      => array( '--wpdefcs-cta-button-size', 'font-size' ),
		'noteSize'        => array( '--wpdefcs-cta-note-size', 'font-size' ),
		'captionSize'     => array( '--wpdefcs-cta-caption-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-cta-label-radius', 'border-radius' ),
		'buttonRadius'    => array( '--wpdefcs-cta-button-radius', 'border-radius' ),
		'photoRadius'     => array( '--wpdefcs-cta-photo-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * accent of the theme, or of the scheme.
	 */
	const COLORS = array(
		'surfaceColor'          => '--wpdefcs-cta-surface',
		'inkColor'              => '--wpdefcs-cta-ink',
		// The colors of each element, which win over the two above.
		'labelColor'            => '--wpdefcs-cta-label-color',
		'labelBackgroundColor'  => '--wpdefcs-cta-label-bg',
		'titleColor'            => '--wpdefcs-cta-title-color',
		'highlightColor'        => '--wpdefcs-cta-highlight-color',
		'descriptionColor'      => '--wpdefcs-cta-description-color',
		'buttonTextColor'       => '--wpdefcs-cta-button-color',
		'buttonBackgroundColor' => '--wpdefcs-cta-button-bg',
		'noteColor'             => '--wpdefcs-cta-note-color',
		'frameColor'            => '--wpdefcs-cta-frame',
		'captionColor'          => '--wpdefcs-cta-caption-color',
	);

	/**
	 * The most notes beside the button.
	 */
	const MAX_NOTES = 3;

	/**
	 * Longest text of each short element, in characters. The title and the
	 * text are not cut.
	 */
	const MAX_SHORT_TEXT = 120;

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
		$header     = self::render_header( $attributes );
		$actions    = self::render_actions( $attributes, $design, $product );

		if ( '' === $header && '' === $actions ) {
			return $is_preview
				? sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html__( 'Write the title and the button of this block in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		// The statement is words alone: it has no photo.
		$media = 'statement' === $design['layoutName'] ? '' : self::render_media( $attributes, $design, $product );

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%6$s<div class="%2$s__shell"><div class="%2$s__grid"><div class="%2$s__content">%3$s%4$s</div>%5$s</div></div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, '' !== $media ),
					'style' => self::get_wrapper_style( $design, self::get_longest_word( $attributes ) ),
				)
			),
			self::ROOT,
			$header,
			$actions,
			$media,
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
			Design::switches( $attributes, self::SWITCHES_ON, true ),
			Design::switches( $attributes, self::SWITCHES_OFF, false ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

		$design['fonts']        = Fonts::get( $attributes, self::FONTS );
		$design['colorScheme']  = Scheme::get( $attributes );
		$design['backdrop']     = Backdrop::get_variables( $attributes );
		$design['spacing']      = Spacing::get_variables( $attributes, self::ROOT );
		$design['hasBackdrop']  = Backdrop::get_image_id( $attributes ) > 0;
		$design['blockWidth']   = BlockWidth::get_block_width( $attributes['blockWidth'] ?? '' );
		$design['contentWidth'] = BlockWidth::get_content_width( $attributes['contentWidth'] ?? '' );
		$design['blockRadius']  = BlockWidth::get_radius( $attributes['blockRadius'] ?? '' );

		// The full width is square until its owner chooses a corner.
		if ( 0 === $design['blockWidth'] ) {
			$design['blockRadius'] = BlockWidth::get_full_radius( $attributes['blockRadius'] ?? '' );
		}

		return $design;
	}

	/**
	 * Classes of the block.
	 *
	 * @param array $design    Normalized design attributes.
	 * @param bool  $has_photo Whether the block shows a photo, or its place.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, bool $has_photo ): string {
		$modifier = self::ROOT . '--';
		$classes  = array( self::ROOT );

		// How the band is laid out: the framed photo is how the block is drawn.
		if ( 'framed' !== $design['layoutName'] ) {
			$classes[] = $modifier . 'layout-' . $design['layoutName'];
		}

		// How tall the band of the cover is: the medium one is how it is drawn.
		if ( 'cover' === $design['layoutName'] && 'medium' !== $design['coverHeight'] ) {
			$classes[] = $modifier . 'cover-' . $design['coverHeight'];
		}

		if ( $has_photo ) {
			$classes[] = $modifier . 'has-photo';
			$classes[] = $modifier . 'photo-' . $design['photoStyle'];
			$classes[] = $modifier . 'photo-at-' . $design['photoSide'];

			// The size of the photo: the medium one is how the block is drawn.
			if ( 'medium' !== $design['photoSize'] ) {
				$classes[] = $modifier . 'photo-size-' . $design['photoSize'];
			}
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

		// How the heading is written: the label as plain text, the title in
		// capital letters, and its weight.
		if ( 'plain' === $design['labelStyle'] ) {
			$classes[] = $modifier . 'label-plain';
		}

		if ( $design['titleUppercase'] ) {
			$classes[] = $modifier . 'title-uppercase';
		}

		if ( '' !== $design['titleWeight'] ) {
			$classes[] = $modifier . 'has-title-weight';
		}

		if ( '' !== $design['buttonSize'] ) {
			$classes[] = $modifier . 'has-button-size';
		}

		if ( '' !== $design['buttonRadius'] ) {
			$classes[] = $modifier . 'has-button-radius';
		}

		foreach ( self::ALIGNS as $name => list( $element ) ) {
			$classes[] = $modifier . $element . '-' . $design[ $name ];
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes and its widths.
	 *
	 * The background is the accent of the theme, or of the scheme, until one
	 * is chosen, and the text is the light or the dark one, whichever is read
	 * better over that background, until one is chosen.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $longest Length of the longest word of the title, in characters.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, int $longest = 0 ): string {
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
		$surface   = '' !== $design['surfaceColor'] ? $design['surfaceColor'] : Scheme::get_accent( $design );

		$variables['--wpdefcs-cta-surface'] = $surface;

		// How long the longest word of the title is: the stylesheet keeps the
		// title small enough for that word to fit in a line, so no word is
		// broken in the middle, whatever the size chosen and however narrow
		// the screen.
		if ( $longest > 0 ) {
			$variables['--wpdefcs-cta-longest'] = (string) $longest;
		}

		if ( '' !== $design['titleWeight'] ) {
			$variables['--wpdefcs-cta-title-weight'] = $design['titleWeight'];
		}

		if ( '' === $design['inkColor'] ) {
			// Over a photo that fills the band, under a dark veil, the text is light.
			$variables['--wpdefcs-cta-ink'] = 'cover' === $design['layoutName'] ? '#fff' : self::get_readable( $surface );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-cta-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-cta-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-cta-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-cta-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * How many characters the longest word of the title has.
	 *
	 * @param array $attributes Block attributes.
	 * @return int 0 for a block with no title.
	 */
	public static function get_longest_word( array $attributes ): int {
		$heading = (array) ( $attributes['heading'] ?? array() );

		return Words::longest( self::clean_text( $heading['text'] ?? '' ) );
	}

	/**
	 * The text that is read over a background: white, or near black. A color
	 * that cannot be known without a browser takes white.
	 *
	 * @param string $background CSS color.
	 * @return string
	 */
	public static function get_readable( string $background ): string {
		$hex = ThemeColors::to_hex( $background );

		if ( null === $hex ) {
			return '#fff';
		}

		$channels = ThemeColors::channels( $hex );

		return ThemeColors::contrast( $channels, array( 255, 255, 255 ) ) >= ThemeColors::contrast( $channels, array( 17, 17, 17 ) ) ? '#fff' : '#111';
	}

	/**
	 * The heading of the block: a label, the title and a text.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_header( array $attributes ): string {
		$label   = (array) ( $attributes['label'] ?? array() );
		$heading = (array) ( $attributes['heading'] ?? array() );
		$html    = '';

		$text = self::clean_text( $label['text'] ?? '', self::MAX_SHORT_TEXT );

		if ( ( ! isset( $label['show'] ) || $label['show'] ) && '' !== $text ) {
			$html .= sprintf(
				'<p class="%1$s__label">%2$s<span>%3$s</span></p>',
				self::ROOT,
				Icons::render( $label['icon'] ?? '', self::ROOT . '__label-icon' ),
				esc_html( $text )
			);
		}

		$title = Design::is_shown( $attributes, 'showTitle' ) ? self::clean_text( $heading['text'] ?? '' ) : '';

		if ( '' !== $title ) {
			$level = absint( $heading['level'] ?? 2 );
			$html .= sprintf(
				'<h%1$d class="%2$s__title">%3$s</h%1$d>',
				$level >= 1 && $level <= 6 ? $level : 2,
				self::ROOT,
				self::highlight( $title, self::clean_text( $heading['highlight'] ?? '' ) )
			);
		}

		$description = Design::is_shown( $attributes, 'showDescription' ) ? self::clean_text( $attributes['description'] ?? '' ) : '';

		if ( '' !== $description ) {
			$html .= sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, esc_html( $description ) );
		}

		return '' !== $html ? sprintf( '<div class="%1$s__header">%2$s</div>', self::ROOT, $html ) : '';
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
	 * The button and the notes beside it.
	 *
	 * The button leads where the block says, or to its product when the block
	 * says nowhere; with a product it may say the price after its words.
	 *
	 * @param array           $attributes Block attributes.
	 * @param array           $design     Normalized design attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @return string
	 */
	private static function render_actions( array $attributes, array $design, ?WC_Product $product ): string {
		$button = (array) ( $attributes['button'] ?? array() );
		$text   = self::clean_text( $button['text'] ?? '', self::MAX_SHORT_TEXT );
		$url    = is_string( $button['url'] ?? null ) ? esc_url( $button['url'] ) : '';
		$html   = '';

		if ( '' === $url && $product ) {
			$url = esc_url( $product->get_permalink() );
		}

		if ( Design::is_shown( $attributes, 'showButton' ) && '' !== $text && '' !== $url ) {
			$price = $product && $design['showPrice'] ? self::get_price( $product ) : '';
			$html .= sprintf(
				'<div class="wp-block-button %1$s__action"><a class="wp-block-button__link wp-element-button %1$s__button" href="%2$s"%3$s><span>%4$s</span>%5$s%6$s</a></div>',
				self::ROOT,
				$url,
				! empty( $button['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : '',
				esc_html( $text ),
				'' !== $price ? sprintf( '<span class="%1$s__button-price">%2$s</span>', self::ROOT, esc_html( $price ) ) : '',
				Icons::render( $button['icon'] ?? '', self::ROOT . '__button-icon' )
			);
		}

		$notes = '';
		$count = 0;

		$all = Design::is_shown( $attributes, 'showNotes' ) ? (array) ( $attributes['notes'] ?? array() ) : array();

		foreach ( $all as $note ) {
			$note = self::clean_text( $note, self::MAX_SHORT_TEXT );

			if ( '' !== $note && $count < self::MAX_NOTES ) {
				$notes .= sprintf( '<li class="%1$s__note">%2$s</li>', self::ROOT, esc_html( $note ) );
				++$count;
			}
		}

		if ( '' !== $notes ) {
			$html .= sprintf( '<ul class="%1$s__notes">%2$s</ul>', self::ROOT, $notes );
		}

		return '' !== $html ? sprintf( '<div class="%1$s__actions">%2$s</div>', self::ROOT, $html ) : '';
	}

	/**
	 * The price of a product as plain text, as the shop shows it.
	 *
	 * @param WC_Product $product The product.
	 * @return string Empty for a product with no price.
	 */
	private static function get_price( WC_Product $product ): string {
		if ( '' === (string) $product->get_price() ) {
			return '';
		}

		return trim( html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ), ENT_QUOTES, 'UTF-8' ) );
	}

	/**
	 * The photo, in its frame, with its caption: the image the block chose, or
	 * the one of its product, or the drawing that stands for a photo yet to
	 * be chosen.
	 *
	 * @param array           $attributes Block attributes.
	 * @param array           $design     Normalized design attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @return string Empty when the photo is turned off.
	 */
	private static function render_media( array $attributes, array $design, ?WC_Product $product ): string {
		if ( ! Placeholder::is_on( $attributes ) ) {
			return '';
		}

		$image_id = absint( $attributes['imageId'] ?? 0 );
		$alt      = self::clean_text( $attributes['imageAlt'] ?? '' );

		if ( ( ! $image_id || ! Picture::is_image( $image_id ) ) && $product ) {
			$image_id = absint( $product->get_image_id() );
		}

		$image = '';

		if ( $image_id && Picture::is_image( $image_id ) ) {
			$focal = array();

			foreach ( array( 'imageFocalX', 'imageFocalY' ) as $axis ) {
				$value   = $attributes[ $axis ] ?? 0.5;
				$focal[] = ( is_numeric( $value ) ? (int) round( min( 1, max( 0, (float) $value ) ) * 100 ) : 50 ) . '%';
			}

			$allowed                 = ProductMarkup::get_allowed_html();
			$allowed['img']['style'] = true;
			$image                   = wp_kses(
				Picture::get_image(
					$image_id,
					'large',
					false,
					array(
						'class'    => self::ROOT . '__photo',
						'alt'      => $alt,
						'sizes'    => '(max-width: 781px) 80vw, 480px',
						'loading'  => 'lazy',
						'decoding' => 'async',
						'style'    => 'object-position:' . implode( ' ', $focal ),
					)
				),
				$allowed
			);
		}

		// The picture that came with a pattern, while there is no other.
		if ( '' === $image ) {
			$image = SampleImage::render( $attributes, self::ROOT . '__photo' );
		}

		if ( '' === $image ) {
			$image = Placeholder::render( self::ROOT . '__photo' );
		}

		$show    = Design::is_shown( $attributes, 'showCaption' );
		$caption = $show ? self::clean_text( $attributes['caption'] ?? '', self::MAX_SHORT_TEXT ) : '';

		if ( $show && '' === $caption && $product && 'plain' !== $design['photoStyle'] ) {
			$caption = self::clean_text( $product->get_name(), self::MAX_SHORT_TEXT );
		}

		return sprintf(
			'<div class="%1$s__media"><figure class="%1$s__frame">%2$s%3$s</figure></div>',
			self::ROOT,
			$image,
			'' !== $caption ? sprintf( '<figcaption class="%1$s__caption">%2$s</figcaption>', self::ROOT, esc_html( $caption ) ) : ''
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
}
