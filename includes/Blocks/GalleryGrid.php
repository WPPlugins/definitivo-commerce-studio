<?php
/**
 * Server-side rendering for the Grid Gallery block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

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

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/gallery-grid: a heading (a label, a title and a text) over
 * the photos of a product in a grid, each with a caption under it (an icon, a
 * title and a line).
 *
 * The photos are arranged as a grid, all the same size, or as a mosaic, in
 * which they have different sizes and no caption: the photo alone.
 *
 * The photos are chosen in the sidebar, from the media library. A photo whose
 * file is gone is left out, and a block with nothing at all is not there. The
 * grid needs no script. The other gallery of the plugin, the Carousel
 * Gallery, shows one large photo at a time.
 */
final class GalleryGrid {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/gallery-grid';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-gallery-grid';

	/**
	 * The script of the visitor, which a page gets only when a gallery opens
	 * its photos large (Plugin::register_blocks()).
	 */
	const VIEW_SCRIPT_MODULE = 'wpdefcs-gallery-grid-view-script-module';

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'arrangement' => array( 'grid', 'mosaic' ),
		'columns'     => array( '3', '2', '4' ),
		'ratio'       => array( '3:2', '4:3', '1:1', '16:9' ),
		'imageFit'    => array( 'cover', 'contain' ),
	);

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'center' ),
		'titleAlign'       => array( 'title', 'center' ),
		'descriptionAlign' => array( 'description', 'center' ),
		'captionAlign'     => array( 'caption', 'start' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The sizes of each element (its text, its corners when it is a box, and
	 * the space between the photos): attribute => [ CSS variable, preset
	 * type ]. Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'labelSize'        => array( '--wpdefcs-gallery-grid-label-size', 'font-size' ),
		'titleSize'        => array( '--wpdefcs-gallery-grid-title-size', 'font-size' ),
		'descriptionSize'  => array( '--wpdefcs-gallery-grid-description-size', 'font-size' ),
		'captionTitleSize' => array( '--wpdefcs-gallery-grid-caption-title-size', 'font-size' ),
		'captionTextSize'  => array( '--wpdefcs-gallery-grid-caption-text-size', 'font-size' ),
		'labelRadius'      => array( '--wpdefcs-gallery-grid-label-radius', 'border-radius' ),
		'cardRadius'       => array( '--wpdefcs-gallery-grid-card-radius', 'border-radius' ),
		'photoGap'         => array( '--wpdefcs-gallery-grid-gap', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'          => '--wpdefcs-gallery-grid-accent',
		'surfaceColor'         => '--wpdefcs-gallery-grid-surface',
		'inkColor'             => '--wpdefcs-gallery-grid-ink',
		// The colors of each element, which win over the three above.
		'labelColor'           => '--wpdefcs-gallery-grid-label-color',
		'labelBackgroundColor' => '--wpdefcs-gallery-grid-label-bg',
		'titleColor'           => '--wpdefcs-gallery-grid-title-color',
		'highlightColor'       => '--wpdefcs-gallery-grid-highlight-color',
		'descriptionColor'     => '--wpdefcs-gallery-grid-description-color',
		'cardBackgroundColor'  => '--wpdefcs-gallery-grid-card-bg',
		'photoBackgroundColor' => '--wpdefcs-gallery-grid-photo-bg',
		'captionIconColor'     => '--wpdefcs-gallery-grid-caption-icon-color',
		'captionTitleColor'    => '--wpdefcs-gallery-grid-caption-title-color',
		'captionTextColor'     => '--wpdefcs-gallery-grid-caption-text-color',
	);

	/**
	 * The most photos a block shows.
	 */
	const MAX_PHOTOS = 12;

	/**
	 * The mosaic is laid on a mesh four units wide (two on a narrow screen).
	 * A photo takes one of these places in it: "big" is two units by two,
	 * "wide" two by one, "tall" one by two, "small" one by one, and "full" the
	 * whole width, two units tall.
	 *
	 * The photos go in bands, each a full rectangle of the mesh, so the mosaic
	 * has no hole whatever the number of photos:
	 * - quad: a big photo, two small ones and a wide one (two rows);
	 * - trio: a big photo and two tall ones (two rows);
	 * - pair: two wide photos (one row);
	 * - duo: two big photos (two rows);
	 * - solo: one full photo.
	 * A band marked "flip" has its big photo at the end.
	 */
	const MOSAIC_BANDS = array(
		'quad'      => array( 'big', 'small', 'small', 'wide' ),
		'quad-flip' => array( 'small', 'small', 'big', 'wide' ),
		'trio'      => array( 'big', 'tall', 'tall' ),
		'trio-flip' => array( 'tall', 'tall', 'big' ),
		'pair'      => array( 'wide', 'wide' ),
		'duo'       => array( 'big', 'big' ),
		'solo'      => array( 'full' ),
	);

	/**
	 * The bands of a mosaic, by the number of its photos.
	 */
	const MOSAIC = array(
		1  => array( 'solo' ),
		2  => array( 'duo' ),
		3  => array( 'trio' ),
		4  => array( 'quad' ),
		5  => array( 'trio', 'pair' ),
		6  => array( 'quad', 'pair' ),
		7  => array( 'quad', 'trio-flip' ),
		8  => array( 'quad', 'quad-flip' ),
		9  => array( 'quad', 'pair', 'trio-flip' ),
		10 => array( 'quad', 'pair', 'quad-flip' ),
		11 => array( 'quad', 'trio-flip', 'quad' ),
		12 => array( 'quad', 'quad-flip', 'quad' ),
	);

	/**
	 * Longest text of each short element, in characters. The title of the
	 * block and its text are not cut.
	 */
	const MAX_SHORT_TEXT = 120;

	/**
	 * The font of an element: attribute => the element. Empty keeps the font
	 * of the block.
	 */
	const FONTS = array(
		'titleFont' => 'title',
	);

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
		$grid       = self::render_grid( $photos, $design );

		// Nothing written and no photo: visitors get nothing, and the editor is
		// told where the content goes.
		if ( '' === $header && '' === $grid ) {
			return $is_preview
				? self::render_notice( __( 'Write the title and choose the photos of this block in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		// A heading with no photo yet: the editor says what is missing.
		if ( '' === $grid && $is_preview ) {
			$grid = self::render_notice( __( 'Choose the photos of the gallery in the settings sidebar.', 'definitivo-commerce-studio' ) );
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
			$grid,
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
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

		$design['zoom']        = Zoom::is_on( $attributes );
		$design['fonts']       = Fonts::get( $attributes, self::FONTS );
		$design['colorScheme'] = Scheme::get( $attributes );
		$design['backdrop']    = Backdrop::get_variables( $attributes );
		$design['spacing']     = Spacing::get_variables( $attributes, self::ROOT );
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
	 * The photos of the block that the site still has, in order, each with
	 * what it says to who cannot see it (the text written for the block or,
	 * without one, the one the media library has) and its caption.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{id: int, alt: string, icon: string, title: string, text: string}>
	 */
	public static function get_photos( array $attributes ): array {
		$photos = array();

		foreach ( (array) ( $attributes['images'] ?? array() ) as $image ) {
			$image_id = is_array( $image ) ? absint( $image['id'] ?? 0 ) : 0;

			if ( ! $image_id || ! Picture::is_image( $image_id ) ) {
				continue;
			}

			$alt      = self::clean_text( $image['alt'] ?? '' );
			$photos[] = array(
				'id'    => $image_id,
				'alt'   => '' !== $alt ? $alt : self::clean_text( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ),
				'icon'  => is_string( $image['icon'] ?? null ) ? $image['icon'] : '',
				'title' => self::clean_text( $image['title'] ?? '', self::MAX_SHORT_TEXT ),
				'text'  => self::clean_text( $image['text'] ?? '', self::MAX_SHORT_TEXT ),
			);

			if ( count( $photos ) >= self::MAX_PHOTOS ) {
				break;
			}
		}

		return $photos;
	}

	/**
	 * The place each photo of a mosaic takes, in order.
	 *
	 * @param int $count How many photos the mosaic has.
	 * @return string[] One of big, wide, tall, small and full for each photo.
	 */
	public static function get_mosaic( int $count ): array {
		$places = array();

		foreach ( self::MOSAIC[ min( self::MAX_PHOTOS, max( 1, $count ) ) ] as $band ) {
			$places = array_merge( $places, self::MOSAIC_BANDS[ $band ] );
		}

		return $places;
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
			$modifier . 'arrangement-' . $design['arrangement'],
			$modifier . 'columns-' . $design['columns'],
			$modifier . 'ratio-' . str_replace( ':', '-', $design['ratio'] ),
			$modifier . 'fit-' . $design['imageFit'],
		);

		if ( $design['hasBackdrop'] ) {
			$classes[] = $modifier . 'has-backdrop';
		}

		if ( ! $design['showGlow'] ) {
			$classes[] = $modifier . 'no-glow';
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

		$variables['--wpdefcs-gallery-grid-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-gallery-grid-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-gallery-grid-accent'] = Scheme::get_accent( $design );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-gallery-grid-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-gallery-grid-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-gallery-grid-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-gallery-grid-content-width'] = $design['contentWidth'] . 'px';
		}

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] + Fonts::variables( $design['fonts'], self::ROOT ) );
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
			$level = absint( $heading['level'] ?? 2 );
			$html .= sprintf(
				'<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>',
				$level >= 1 && $level <= 6 ? $level : 2,
				self::ROOT,
				self::highlight( $title, self::clean_text( $heading['highlight'] ?? '' ) ),
				Words::get_style( $title )
			);
		}

		$description = Design::is_shown( $attributes, 'showDescription' ) ? self::clean_paragraph( $attributes['description'] ?? '' ) : '';

		if ( '' !== $description ) {
			$html .= sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, $description );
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
	 * The photos: a list, each photo a figure with its caption under it when
	 * it has one.
	 *
	 * @param array $photos Photos of the block.
	 * @param array $design Normalized design attributes.
	 * @return string Empty when the block has no photo.
	 */
	private static function render_grid( array $photos, array $design ): string {
		if ( array() === $photos ) {
			return '';
		}

		$is_mosaic = 'mosaic' === $design['arrangement'];
		$places    = $is_mosaic ? self::get_mosaic( count( $photos ) ) : array();

		// How wide a photo is at most, for the browser to choose its file.
		$sizes = array(
			'2'     => '(max-width: 639px) 100vw, 640px',
			'3'     => '(max-width: 639px) 100vw, (max-width: 1023px) 50vw, 430px',
			'4'     => '(max-width: 639px) 100vw, (max-width: 1023px) 50vw, 320px',
			'small' => '(max-width: 639px) 50vw, 320px',
			'tall'  => '(max-width: 639px) 50vw, 320px',
			'wide'  => '(max-width: 639px) 100vw, 640px',
			'big'   => '(max-width: 639px) 100vw, 640px',
			'full'  => '(max-width: 639px) 100vw, 1280px',
		);
		$items = '';

		foreach ( $photos as $index => $photo ) {
			$place = $is_mosaic ? $places[ $index ] : '';
			$image = wp_kses(
				Picture::get_image(
					$photo['id'],
					'large',
					false,
					array(
						'class'    => self::ROOT . '__photo',
						// Inside the link that opens it, the link names the photo.
						'alt'      => $design['zoom'] ? '' : $photo['alt'],
						'sizes'    => $sizes[ $is_mosaic ? $place : $design['columns'] ],
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				),
				ProductMarkup::get_allowed_html()
			);

			if ( $design['zoom'] ) {
				$image = Zoom::wrap( $image, $photo['id'], '' !== $photo['alt'] ? $photo['alt'] : $photo['title'], trim( $photo['title'] . ( '' !== $photo['title'] && '' !== $photo['text'] ? ': ' : '' ) . $photo['text'] ), self::ROOT . '__zoom' );
			}

			// A mosaic is the photos alone: it has no caption.
			$caption = ! $is_mosaic && ( '' !== $photo['title'] || '' !== $photo['text'] )
				? sprintf(
					'<figcaption class="%1$s__caption">%2$s<span class="%1$s__caption-text">%3$s%4$s</span></figcaption>',
					self::ROOT,
					Icons::render( $photo['icon'], self::ROOT . '__caption-icon' ),
					'' !== $photo['title'] ? sprintf( '<strong class="%1$s__caption-title">%2$s</strong>', self::ROOT, esc_html( $photo['title'] ) ) : '',
					'' !== $photo['text'] ? sprintf( '<span class="%1$s__caption-line">%2$s</span>', self::ROOT, esc_html( $photo['text'] ) ) : ''
				)
				: '';

			$items .= sprintf(
				'<li class="%1$s__item%2$s"><figure class="%1$s__card%5$s"><div class="%1$s__media">%3$s</div>%4$s</figure></li>',
				self::ROOT,
				'' !== $place ? ' ' . self::ROOT . '__item--' . $place : '',
				$image,
				$caption,
				// The whole card says, and with the script does, what its photo does.
				$design['zoom'] ? ' wpdefcs-zoom-card' : ''
			);
		}

		if ( $design['zoom'] ) {
			// The script that opens the photos comes only with a gallery that has them.
			wp_enqueue_script_module( self::VIEW_SCRIPT_MODULE );
		}

		return sprintf( '<ul class="%1$s__grid"%3$s>%2$s</ul>', self::ROOT, $items, $design['zoom'] ? Zoom::get_labels_attribute() : '' );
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
