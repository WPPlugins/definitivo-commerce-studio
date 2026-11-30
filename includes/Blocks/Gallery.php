<?php
/**
 * Server-side rendering for the Carousel Gallery block.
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
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\Design\Spacing;
use WPDef\CommerceStudio\Design\Zoom;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/gallery: a heading (a label, a title and a text) over the
 * photos of a product: one large, the next two beside it, and a row of
 * thumbnails under them.
 *
 * The photos are chosen in the sidebar, from the media library, or are the
 * ones a product of the store has (its image and its gallery), when the block
 * says so. A photo whose file is gone is left out, and a block with nothing at
 * all is not there.
 *
 * The large photo is a row that scrolls sideways and stops at each photo, and
 * every thumbnail is a link to its photo, so the gallery works with a finger,
 * a trackpad, the keyboard and a click with no script. The script of the
 * visitor shows the arrows, keeps the page where it is when a thumbnail is
 * pressed, marks the photo in view and brings the next two beside it.
 */
final class Gallery {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/gallery';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-gallery';

	/**
	 * The elements with a font of their own: the attribute and the name of the
	 * element in the classes and the variables.
	 */
	const FONTS = array( 'titleFont' => 'title' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'sideSide' => array( 'end', 'start' ),
		'ratio'    => array( '3:2', '16:9', '4:3', '1:1' ),
		'imageFit' => array( 'cover', 'contain', 'blur' ),
	);

	/**
	 * What is shown unless the block turns it off.
	 */
	const SWITCHES = array( 'showSide', 'showThumbs', 'showArrows', 'showSurface' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'center' ),
		'titleAlign'       => array( 'title', 'center' ),
		'descriptionAlign' => array( 'description', 'center' ),
		'thumbsAlign'      => array( 'thumbs', 'center' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The sizes of each element (its text, its corners when it is a box, the
	 * space between the photos and the width of a thumbnail): attribute =>
	 * [ CSS variable, preset type ]. Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-gallery-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-gallery-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-gallery-description-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-gallery-label-radius', 'border-radius' ),
		'photoRadius'     => array( '--wpdefcs-gallery-photo-radius', 'border-radius' ),
		'thumbRadius'     => array( '--wpdefcs-gallery-thumb-radius', 'border-radius' ),
		'arrowRadius'     => array( '--wpdefcs-gallery-arrow-radius', 'border-radius' ),
		'photoGap'        => array( '--wpdefcs-gallery-gap', 'spacing' ),
		'thumbSize'       => array( '--wpdefcs-gallery-thumb-size', '' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'          => '--wpdefcs-gallery-accent',
		'surfaceColor'         => '--wpdefcs-gallery-surface',
		'inkColor'             => '--wpdefcs-gallery-ink',
		// The colors of each element, which win over the three above.
		'labelColor'           => '--wpdefcs-gallery-label-color',
		'labelBackgroundColor' => '--wpdefcs-gallery-label-bg',
		'titleColor'           => '--wpdefcs-gallery-title-color',
		'descriptionColor'     => '--wpdefcs-gallery-description-color',
		'photoBackgroundColor' => '--wpdefcs-gallery-photo-bg',
		'thumbActiveColor'     => '--wpdefcs-gallery-thumb-active',
		'arrowColor'           => '--wpdefcs-gallery-arrow-color',
		'arrowBackgroundColor' => '--wpdefcs-gallery-arrow-bg',
	);

	/**
	 * The most photos a block shows, and the photos beside the large one.
	 */
	const MAX_PHOTOS = 12;
	const SIDE       = 2;

	/**
	 * Longest text of the label, in characters. The title and the text are not
	 * cut.
	 */
	const MAX_SHORT_TEXT = 120;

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
		$header     = self::render_header( $attributes );
		$photos     = self::get_photos( $attributes );
		$viewer     = self::render_viewer( $photos, $design );

		// Nothing written and no photo: visitors get nothing, and the editor is
		// told where the content goes.
		if ( '' === $header && '' === $viewer ) {
			if ( ! $is_preview ) {
				return '';
			}

			return self::render_notice(
				ProductSource::is_on( $attributes )
					? ProductSource::get_notice( $attributes, __( 'This product has no photos.', 'definitivo-commerce-studio' ) )
					: __( 'Write the title and choose the photos of this block in the settings sidebar.', 'definitivo-commerce-studio' )
			);
		}

		// A heading with no photo yet: the editor says what is missing.
		if ( '' === $viewer && $is_preview ) {
			$viewer = self::render_notice(
				ProductSource::is_on( $attributes )
					? ProductSource::get_notice( $attributes, __( 'This product has no photos.', 'definitivo-commerce-studio' ) )
					: __( 'Choose the photos of the gallery in the settings sidebar.', 'definitivo-commerce-studio' )
			);
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%5$s<div class="%2$s__shell">%3$s%4$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, count( $photos ) ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			self::ROOT,
			$header,
			$viewer,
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
			Design::switches( $attributes, self::SWITCHES, true ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

		$design['zoom']        = Zoom::is_on( $attributes );
		$design['colorScheme'] = Scheme::get( $attributes );
		$design['backdrop']    = Backdrop::get_variables( $attributes );
		$design['spacing']     = Spacing::get_variables( $attributes, self::ROOT );
		$design['fonts']       = Fonts::get( $attributes, self::FONTS );
		$design['hasBackdrop'] = Backdrop::get_image_id( $attributes ) > 0;
		// The soft light of the accent at the top of the block, until it is turned off.
		$design['showGlow']     = false !== ( $attributes['showGlow'] ?? true );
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
	 * The photos of the block that the site still has, in order: the ID of the
	 * image and what it says to who cannot see it (the text written for the
	 * block or, without one, the one the media library has). They are the ones
	 * chosen in the block, or the ones of its product.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{id: int, alt: string}>
	 */
	public static function get_photos( array $attributes ): array {
		$photos = array();
		$seen   = array();
		$images = (array) ( $attributes['images'] ?? array() );

		// The photos of a product: its image and then its gallery, with what the
		// media library says of each.
		if ( ProductSource::is_on( $attributes ) ) {
			$product = ProductSource::get_product( $attributes );
			$images  = array();

			foreach ( $product ? array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) : array() as $image_id ) {
				$images[] = array( 'id' => $image_id );
			}
		}

		foreach ( $images as $image ) {
			$image_id = is_array( $image ) ? absint( $image['id'] ?? 0 ) : 0;

			if ( ! $image_id || isset( $seen[ $image_id ] ) || ! Picture::is_image( $image_id ) ) {
				continue;
			}

			$seen[ $image_id ] = true;
			$alt               = self::clean_text( $image['alt'] ?? '' );
			$photos[]          = array(
				'id'  => $image_id,
				'alt' => '' !== $alt ? $alt : self::clean_text( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ),
			);

			if ( count( $photos ) >= self::MAX_PHOTOS ) {
				break;
			}
		}

		return $photos;
	}

	/**
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $count  Photos drawn.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $count ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'photos-' . $count,
			$modifier . 'ratio-' . str_replace( ':', '-', $design['ratio'] ),
			$modifier . 'fit-' . $design['imageFit'],
		);

		if ( $design['hasBackdrop'] ) {
			$classes[] = $modifier . 'has-backdrop';
		}

		if ( ! $design['showGlow'] ) {
			$classes[] = $modifier . 'no-glow';
		}

		// With no background of its own, the block is a piece of where it is.
		if ( ! $design['showSurface'] ) {
			$classes[] = $modifier . 'no-surface';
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

		$variables['--wpdefcs-gallery-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-gallery-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-gallery-accent'] = Scheme::get_accent( $design );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-gallery-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-gallery-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-gallery-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-gallery-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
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
			$html .= sprintf( '<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>', $level >= 1 && $level <= 6 ? $level : 2, self::ROOT, esc_html( $title ), Words::get_style( $title ) );
		}

		$description = Design::is_shown( $attributes, 'showDescription' ) ? is_string( $attributes['description'] ?? null ) ? trim( sanitize_textarea_field( $attributes['description'] ) ) : '' : '';

		if ( '' !== $description ) {
			$html .= sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, nl2br( esc_html( $description ), false ) );
		}

		return '' !== $html ? sprintf( '<div class="%1$s__header">%2$s</div>', self::ROOT, $html ) : '';
	}

	/**
	 * The photos: the large one, which is a row with every photo, the next two
	 * beside it and the thumbnails under them.
	 *
	 * @param array $photos Photos of the block.
	 * @param array $design Normalized design attributes.
	 * @return string Empty when the block has no photo.
	 */
	private static function render_viewer( array $photos, array $design ): string {
		$count = count( $photos );

		if ( 0 === $count ) {
			return '';
		}

		$uid      = wp_unique_id( self::ROOT . '-' );
		$has_side = $design['showSide'] && $count > self::SIDE;
		$slides   = '';

		foreach ( $photos as $index => $photo ) {
			// Inside the link that opens it large, the link names the photo.
			$image = self::image( $photo, 'large', self::ROOT . '__photo', $has_side ? '(max-width: 781px) 100vw, 820px' : '(max-width: 781px) 100vw, 1280px', $design['zoom'] ? '' : $photo['alt'] );

			if ( $design['zoom'] ) {
				$image = Zoom::wrap( $image, $photo['id'], $photo['alt'], '', self::ROOT . '__zoom' );
			}

			// The whole photo over itself out of focus: what the frame has left
			// at its sides is filled with the photo, not with a flat color. A
			// small file is enough for what is seen blurred.
			$fill = 'blur' === $design['imageFit'] ? (string) wp_get_attachment_image_url( $photo['id'], 'medium' ) : '';

			$slides .= sprintf(
				'<li class="%1$s__slide" id="%2$s" aria-label="%3$s"%5$s>%4$s</li>',
				self::ROOT,
				esc_attr( $uid . '-' . ( $index + 1 ) ),
				/* translators: 1: position of a photo; 2: number of photos. */
				esc_attr( sprintf( __( '%1$d of %2$d', 'definitivo-commerce-studio' ), $index + 1, $count ) ),
				$image,
				'' !== $fill ? sprintf( ' style="--wpdefcs-gallery-fill:url(%s)"', esc_url( $fill ) ) : ''
			);
		}

		$stage = sprintf(
			'<div class="%1$s__stage"><ul class="%1$s__track" tabindex="0"%4$s>%2$s</ul>%3$s</div>',
			self::ROOT,
			$slides,
			$design['showArrows'] && $count > 1 ? self::render_arrows() : '',
			$design['zoom'] ? Zoom::get_labels_attribute() : ''
		);

		return sprintf(
			'<div class="%1$s__viewer %1$s__viewer--side-%2$s%3$s" role="group" aria-roledescription="%4$s" aria-label="%5$s" data-wpdefcs-gallery>%6$s%7$s</div>%8$s',
			self::ROOT,
			$design['sideSide'],
			$has_side ? '' : ' ' . self::ROOT . '__viewer--no-side',
			esc_attr__( 'carousel', 'definitivo-commerce-studio' ),
			esc_attr__( 'Photos', 'definitivo-commerce-studio' ),
			$stage,
			$has_side ? self::render_side( $photos, $uid ) : '',
			$design['showThumbs'] && $count > 1 ? self::render_thumbs( $photos, $uid ) : ''
		);
	}

	/**
	 * The arrows over the large photo. They are hidden until the script of the
	 * visitor turns them on: without it the photos are changed by the
	 * thumbnails, a finger or the keyboard.
	 *
	 * @return string
	 */
	private static function render_arrows(): string {
		$arrow = static function ( string $side, string $label, string $path ): string {
			return sprintf(
				'<button type="button" class="%1$s__arrow %1$s__arrow--%2$s" aria-label="%3$s" hidden><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="%4$s"/></svg></button>',
				self::ROOT,
				$side,
				esc_attr( $label ),
				$path
			);
		};

		return $arrow( 'prev', __( 'Previous photo', 'definitivo-commerce-studio' ), 'm15 18-6-6 6-6' )
			. $arrow( 'next', __( 'Next photo', 'definitivo-commerce-studio' ), 'm9 18 6-6-6-6' );
	}

	/**
	 * The photos beside the large one: every photo, of which two are shown, the
	 * ones after the photo in view. Without the script they are the second and
	 * the third. Each is a link to its photo.
	 *
	 * @param array  $photos Photos of the block.
	 * @param string $uid    The ID of this gallery, which the IDs of its photos start with.
	 * @return string
	 */
	private static function render_side( array $photos, string $uid ): string {
		$items = '';

		foreach ( $photos as $index => $photo ) {
			$is_shown = $index >= 1 && $index <= self::SIDE;

			$items .= sprintf(
				'<li class="%1$s__side-item%2$s"%3$s><a class="%1$s__side-link" href="#%4$s" data-index="%5$d" aria-label="%6$s">%7$s</a></li>',
				self::ROOT,
				$is_shown ? ' is-shown' : '',
				$is_shown ? '' : ' hidden',
				esc_attr( $uid . '-' . ( $index + 1 ) ),
				$index,
				esc_attr( self::get_photo_label( $photo, $index ) ),
				self::image( $photo, 'medium_large', self::ROOT . '__side-photo', '(max-width: 781px) 50vw, 440px', '' )
			);
		}

		return sprintf( '<ul class="%1$s__side">%2$s</ul>', self::ROOT, $items );
	}

	/**
	 * The thumbnails: a link to each photo, the first one marked as the photo
	 * in view.
	 *
	 * @param array  $photos Photos of the block.
	 * @param string $uid    The ID of this gallery.
	 * @return string
	 */
	private static function render_thumbs( array $photos, string $uid ): string {
		$items = '';

		foreach ( $photos as $index => $photo ) {
			$items .= sprintf(
				'<li class="%1$s__thumb-item"><a class="%1$s__thumb%2$s" href="#%3$s" data-index="%4$d" aria-label="%5$s"%6$s>%7$s</a></li>',
				self::ROOT,
				0 === $index ? ' is-current' : '',
				esc_attr( $uid . '-' . ( $index + 1 ) ),
				$index,
				esc_attr( self::get_photo_label( $photo, $index ) ),
				0 === $index ? ' aria-current="true"' : '',
				self::image( $photo, 'thumbnail', self::ROOT . '__thumb-photo', '96px', '' )
			);
		}

		return sprintf( '<ul class="%1$s__thumbs">%2$s</ul>', self::ROOT, $items );
	}

	/**
	 * The name of the link to a photo: its position and what it shows.
	 *
	 * @param array $photo The photo.
	 * @param int   $index Where it is, from 0.
	 * @return string
	 */
	private static function get_photo_label( array $photo, int $index ): string {
		/* translators: %d: position of a photo. */
		$label = sprintf( __( 'Photo %d', 'definitivo-commerce-studio' ), $index + 1 );

		return '' !== $photo['alt'] ? $label . ': ' . $photo['alt'] : $label;
	}

	/**
	 * An image of the media library.
	 *
	 * @param array  $photo      The photo.
	 * @param string $size       Registered image size.
	 * @param string $class_name Class of the image.
	 * @param string $sizes      The sizes attribute.
	 * @param string $alt        Text alternative; empty inside a link that has a name.
	 * @return string
	 */
	private static function image( array $photo, string $size, string $class_name, string $sizes, string $alt ): string {
		return wp_kses(
			Picture::get_image(
				$photo['id'],
				$size,
				false,
				array(
					'class'    => $class_name,
					'alt'      => $alt,
					'sizes'    => $sizes,
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			),
			ProductMarkup::get_allowed_html()
		);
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
