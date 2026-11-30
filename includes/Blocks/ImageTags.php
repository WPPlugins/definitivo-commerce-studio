<?php
/**
 * Server-side rendering for the Tagged Image block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Blocks\ProductHero\ThemeColors;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Picture;
use WPDef\CommerceStudio\Design\Placeholder;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductSource;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\SampleImage;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/image-tags: a photo with short tags that float over it,
 * each where the owner put it, and a round seal.
 *
 * The photo is the one the block chose, or the one of its product. The tags
 * are written in the sidebar and dragged to their place in the editor; each
 * one is light, dark or in the accent color, and they may be numbered. The
 * seal is three short lines in a circle (a line, a large value, a line). A
 * block with no photo and no tag is not there.
 *
 * It is a piece of a page, not a band of it: it is as wide as its place, like
 * an image, so it goes beside a text in the columns of the editor.
 *
 * A tag at the left half of the photo starts at its place and grows to the
 * right; one at the right half ends at its place and grows to the left: so a
 * tag stays over the photo on a narrow screen. The tags are a list after the
 * photo, which a screen reader reads in order.
 */
final class ImageTags {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/image-tags';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-image-tags';

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array(
		'tagFont'  => 'tag',
		'sealFont' => 'seal',
	);

	/**
	 * The shapes of the photo, default first: its own, or one every photo is
	 * given, whatever its own. And how a photo of another shape takes a shape
	 * that is not its own: cut to fill it, or whole, over a blurred copy of
	 * itself.
	 */
	const RATIOS = array( '', '16/9', '4/3', '1/1', '3/4' );
	const FITS   = array( 'cover', 'blur' );

	/**
	 * The tones of a tag, default first.
	 */
	const TONES = array( 'light', 'dark', 'accent' );

	/**
	 * What is on unless the block turns it off.
	 */
	const SWITCHES_ON = array( 'numbered' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ]. Empty keeps what the
	 * block gives it.
	 */
	const SIZES = array(
		'tagSize'     => array( '--wpdefcs-image-tags-tag-size', 'font-size' ),
		'tagRadius'   => array( '--wpdefcs-image-tags-tag-radius', 'border-radius' ),
		'photoRadius' => array( '--wpdefcs-image-tags-photo-radius', 'border-radius' ),
		'photoWidth'  => array( '--wpdefcs-image-tags-width', '' ),
		'sealSize'    => array( '--wpdefcs-image-tags-seal-size', '' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor' => '--wpdefcs-image-tags-accent',
		'lightColor'  => '--wpdefcs-image-tags-light',
		'darkColor'   => '--wpdefcs-image-tags-dark',
		'sealColor'   => '--wpdefcs-image-tags-seal-color',
	);

	/**
	 * The most tags a block shows, and the longest a tag is.
	 */
	const MAX_TAGS = 8;
	const MAX_TEXT = 60;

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
		$tags       = self::get_tags( $attributes );
		$seal       = self::render_seal( (array) ( $attributes['seal'] ?? array() ) );
		$photo      = self::render_photo( $attributes, $product, (bool) $tags || '' !== $seal );
		$classes    = array( self::ROOT );
		$fill       = '';

		if ( '' !== $design['photoWidth'] ) {
			$classes[] = self::ROOT . '--has-width';
		}

		if ( '' !== $design['photoRatio'] ) {
			$classes[] = self::ROOT . '--has-ratio';

			// The whole photo, over a blurred copy of itself: a small copy is
			// enough, since it is blurred.
			if ( 'blur' === $design['photoFit'] ) {
				$classes[] = self::ROOT . '--fit-blur';
				$image_id  = self::get_image_id( $attributes, $product );
				$fill      = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'medium' ) : '';
			}
		}

		if ( '' === $photo ) {
			return $is_preview
				? sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html__( 'Choose the photo and write the tags of this block in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		return sprintf(
			'<figure %1$s><div class="%2$s__canvas"%6$s>%3$s%4$s%5$s</div></figure>',
			get_block_wrapper_attributes(
				array(
					'class' => implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			self::ROOT,
			$photo,
			self::render_tags( $tags, $design['numbered'] ),
			$seal,
			'' !== $fill ? sprintf( ' style="--wpdefcs-image-tags-fill:url(%s)"', esc_url( $fill ) ) : ''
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
			Design::switches( $attributes, self::SWITCHES_ON, true ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		$design['fonts'] = Fonts::get( $attributes, self::FONTS );

		$ratio                = (string) ( $attributes['photoRatio'] ?? '' );
		$fit                  = (string) ( $attributes['photoFit'] ?? '' );
		$design['photoRatio'] = in_array( $ratio, self::RATIOS, true ) ? $ratio : self::RATIOS[0];
		$design['photoFit']   = in_array( $fit, self::FITS, true ) ? $fit : self::FITS[0];

		return $design;
	}

	/**
	 * CSS variables of the block: its colors and its sizes.
	 *
	 * The light and the dark of the tags are the background and the text of
	 * the theme, and the accent is the theme's, until others are chosen. What
	 * is written over the accent is the light or the dark text, whichever is
	 * read better.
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
		$theme     = Scheme::get_theme( array() );
		$accent    = '' !== $design['accentColor'] ? $design['accentColor'] : Scheme::get_accent( array() );

		if ( '' === $design['lightColor'] ) {
			$variables['--wpdefcs-image-tags-light'] = $theme['paper'];
		}

		if ( '' === $design['darkColor'] ) {
			$variables['--wpdefcs-image-tags-dark'] = $theme['ink'];
		}

		$variables['--wpdefcs-image-tags-accent']    = $accent;
		$variables['--wpdefcs-image-tags-on-accent'] = self::get_readable( $accent );

		if ( '' !== $design['photoRatio'] ) {
			$variables['--wpdefcs-image-tags-ratio'] = str_replace( '/', ' / ', $design['photoRatio'] );
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables );
	}

	/**
	 * The photo of the block: the one chosen for it or, with none, the one
	 * of its product.
	 *
	 * @param array           $attributes Block attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @return int 0 when there is none in the media library.
	 */
	private static function get_image_id( array $attributes, ?WC_Product $product ): int {
		$image_id = absint( $attributes['imageId'] ?? 0 );

		if ( ( ! $image_id || ! Picture::is_image( $image_id ) ) && $product ) {
			$image_id = absint( $product->get_image_id() );
		}

		return $image_id && Picture::is_image( $image_id ) ? $image_id : 0;
	}

	/**
	 * The text that is read over a background: white, or near black. A color
	 * that cannot be known without a browser takes white.
	 *
	 * @param string $background CSS color.
	 * @return string
	 */
	private static function get_readable( string $background ): string {
		$hex = ThemeColors::to_hex( $background );

		if ( null === $hex ) {
			return '#fff';
		}

		$channels = ThemeColors::channels( $hex );

		return ThemeColors::contrast( $channels, array( 255, 255, 255 ) ) >= ThemeColors::contrast( $channels, array( 17, 17, 17 ) ) ? '#fff' : '#111';
	}

	/**
	 * A place over the photo, across or down: a percentage, from 0 to 100.
	 *
	 * @param mixed $value      The place kept in the block.
	 * @param float $default_to The place of a value that is not a number.
	 * @return float
	 */
	private static function get_place( $value, float $default_to ): float {
		return is_numeric( $value ) ? round( min( 100, max( 0, (float) $value ) ), 1 ) : $default_to;
	}

	/**
	 * The tags of the block that have a text, each with its place, its tone
	 * and the place it has among the tags of the block (which the editor uses
	 * to know which one is dragged).
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{text: string, x: float, y: float, tone: string, place: int}>
	 */
	public static function get_tags( array $attributes ): array {
		$tags = array();

		foreach ( array_values( (array) ( $attributes['tags'] ?? array() ) ) as $place => $tag ) {
			$text = is_array( $tag ) ? self::clean_text( $tag['text'] ?? '', self::MAX_TEXT ) : '';

			if ( '' === $text || count( $tags ) >= self::MAX_TAGS ) {
				continue;
			}

			$tags[] = array(
				'text'  => $text,
				'x'     => self::get_place( $tag['x'] ?? null, 50.0 ),
				'y'     => self::get_place( $tag['y'] ?? null, 50.0 ),
				'tone'  => in_array( $tag['tone'] ?? '', self::TONES, true ) ? $tag['tone'] : self::TONES[0],
				'place' => $place,
			);
		}

		return $tags;
	}

	/**
	 * The photo: the image the block chose, or the one of its product, or the
	 * sample that came with a pattern, or the drawing that stands for a photo
	 * yet to be chosen.
	 *
	 * @param array           $attributes Block attributes.
	 * @param WC_Product|null $product    The product of the block, if it has one.
	 * @param bool            $has_place  Whether a block with no photo draws its place.
	 * @return string
	 */
	private static function render_photo( array $attributes, ?WC_Product $product, bool $has_place ): string {
		$own      = absint( $attributes['imageId'] ?? 0 );
		$image_id = self::get_image_id( $attributes, $product );
		$alt      = self::clean_text( $attributes['imageAlt'] ?? '' );

		// The photo of the product is said by the name of the product.
		if ( $product && $image_id && $image_id !== $own && '' === $alt ) {
			$alt = self::clean_text( $product->get_name() );
		}

		if ( $image_id && Picture::is_image( $image_id ) ) {
			$image = Picture::get_image(
				$image_id,
				'large',
				false,
				array(
					'class'    => self::ROOT . '__photo',
					'alt'      => $alt,
					'sizes'    => '(max-width: 781px) 100vw, 640px',
					'decoding' => 'async',
				)
			);

			if ( '' !== $image ) {
				return wp_kses( $image, ProductMarkup::get_allowed_html() );
			}
		}

		// The picture that came with a pattern, while there is no other.
		$sample = SampleImage::render( $attributes, self::ROOT . '__photo' );

		if ( '' !== $sample ) {
			return $sample;
		}

		return $has_place ? Placeholder::render( self::ROOT . '__photo' ) : '';
	}

	/**
	 * The tags, as a list over the photo.
	 *
	 * @param array $tags     The tags (get_tags()).
	 * @param bool  $numbered Whether each tag says its number before its text.
	 * @return string Empty when there is none.
	 */
	private static function render_tags( array $tags, bool $numbered ): string {
		$html   = '';
		$number = 0;

		foreach ( $tags as $tag ) {
			++$number;

			// A tag of the right half ends at its place: it grows to the left.
			$at_end = $tag['x'] > 50;
			$html  .= sprintf(
				'<li class="%1$s__tag %1$s__tag--%2$s%3$s" data-place="%4$d" style="%5$s:%6$s%%;top:%7$s%%">%8$s<span>%9$s</span></li>',
				self::ROOT,
				$tag['tone'],
				$at_end ? ' ' . self::ROOT . '__tag--at-end' : '',
				$tag['place'],
				$at_end ? 'right' : 'left',
				$at_end ? 100 - $tag['x'] : $tag['x'],
				$tag['y'],
				$numbered ? sprintf( '<span class="%1$s__tag-number">%2$02d</span><span class="%1$s__tag-dash" aria-hidden="true">&mdash;</span>', self::ROOT, $number ) : '',
				esc_html( $tag['text'] )
			);
		}

		return '' !== $html ? sprintf( '<ul class="%1$s__tags">%2$s</ul>', self::ROOT, $html ) : '';
	}

	/**
	 * The seal: three short lines in a circle, the one in the middle large.
	 *
	 * @param array $seal The seal of the block.
	 * @return string Empty when it is off, or has nothing written.
	 */
	private static function render_seal( array $seal ): string {
		$top    = self::clean_text( $seal['top'] ?? '', 24 );
		$value  = self::clean_text( $seal['value'] ?? '', 8 );
		$bottom = self::clean_text( $seal['bottom'] ?? '', 24 );

		if ( empty( $seal['show'] ) || ( '' === $top && '' === $value && '' === $bottom ) ) {
			return '';
		}

		$lines = '';

		foreach ( array(
			'top'    => $top,
			'value'  => $value,
			'bottom' => $bottom,
		) as $name => $text ) {
			if ( '' !== $text ) {
				$lines .= sprintf( '<span class="%1$s__seal-%2$s">%3$s</span>', self::ROOT, $name, esc_html( $text ) );
			}
		}

		return sprintf(
			'<p class="%1$s__seal" data-place="seal" style="left:%2$s%%;top:%3$s%%">%4$s</p>',
			self::ROOT,
			min( 90, max( 10, self::get_place( $seal['x'] ?? null, 82.0 ) ) ),
			min( 90, max( 10, self::get_place( $seal['y'] ?? null, 16.0 ) ) ),
			$lines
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
