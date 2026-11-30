<?php
/**
 * Server-side rendering for the Product Hotspots block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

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
use WPDef\CommerceStudio\SampleImage;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/hotspots: a heading over a photo of the product with
 * numbered points on it, and for each point a name and a panel that tells
 * what is there (an icon, a title, a line, a text and a picture).
 *
 * The photo is an image of its own, shown whole, so a point is a place in it
 * (so much of its width and of its height) on every screen; the scene behind
 * is the background of the block. A point with no title is left out, and a
 * block with nothing at all is not there.
 *
 * One point is open at a time. On a wide block the names are a row of buttons
 * under the photo and the open panel is beside it; on a narrow one each name
 * is a line with its panel under it. The script of the visitor (the
 * Interactivity API of WordPress) changes the open point when a name or a
 * point of the photo is pressed. The server draws the first one open, and
 * where there is no script the stylesheet shows every panel.
 */
final class Hotspots {

	/**
	 * Block name, and the name of its store in the Interactivity API.
	 */
	const NAME = 'wpdefcs/hotspots';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-hotspots';

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'photoSide' => array( 'start', 'end' ),
	);

	/**
	 * What is shown unless the block turns it off.
	 */
	const SWITCHES = array( 'showPulse', 'showNumbers' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'center' ),
		'titleAlign'       => array( 'title', 'center' ),
		'descriptionAlign' => array( 'description', 'center' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The sizes of each element (its text, its corners when it is a box):
	 * attribute => [ CSS variable, preset type ]. Empty keeps what the block
	 * gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-hotspots-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-hotspots-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-hotspots-description-size', 'font-size' ),
		'markerSize'      => array( '--wpdefcs-hotspots-marker-size', '' ),
		'photoSize'       => array( '--wpdefcs-hotspots-photo-size', '' ),
		'panelTitleSize'  => array( '--wpdefcs-hotspots-panel-title-size', 'font-size' ),
		'panelTextSize'   => array( '--wpdefcs-hotspots-panel-text-size', 'font-size' ),
		'tabSize'         => array( '--wpdefcs-hotspots-tab-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-hotspots-label-radius', 'border-radius' ),
		'photoRadius'     => array( '--wpdefcs-hotspots-photo-radius', 'border-radius' ),
		'panelRadius'     => array( '--wpdefcs-hotspots-panel-radius', 'border-radius' ),
		'tabRadius'       => array( '--wpdefcs-hotspots-tab-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'              => '--wpdefcs-hotspots-accent',
		'surfaceColor'             => '--wpdefcs-hotspots-surface',
		'inkColor'                 => '--wpdefcs-hotspots-ink',
		// The colors of each element, which win over the three above.
		'labelColor'               => '--wpdefcs-hotspots-label-color',
		'labelBackgroundColor'     => '--wpdefcs-hotspots-label-bg',
		'titleColor'               => '--wpdefcs-hotspots-title-color',
		'highlightColor'           => '--wpdefcs-hotspots-highlight-color',
		'descriptionColor'         => '--wpdefcs-hotspots-description-color',
		'markerColor'              => '--wpdefcs-hotspots-marker-color',
		'markerBackgroundColor'    => '--wpdefcs-hotspots-marker-bg',
		'panelBackgroundColor'     => '--wpdefcs-hotspots-panel-bg',
		'panelIconColor'           => '--wpdefcs-hotspots-panel-icon-color',
		'panelTitleColor'          => '--wpdefcs-hotspots-panel-title-color',
		'panelSubtitleColor'       => '--wpdefcs-hotspots-panel-subtitle-color',
		'panelTextColor'           => '--wpdefcs-hotspots-panel-text-color',
		'tabColor'                 => '--wpdefcs-hotspots-tab-color',
		'tabBackgroundColor'       => '--wpdefcs-hotspots-tab-bg',
		'tabActiveColor'           => '--wpdefcs-hotspots-tab-active-color',
		'tabActiveBackgroundColor' => '--wpdefcs-hotspots-tab-active-bg',
	);

	/**
	 * The most points a photo has: the names fit in one row under it.
	 */
	const MAX_POINTS = 6;

	/**
	 * Longest text of each short element, in characters. The title of the
	 * block and the text of a point are not cut.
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
		$points     = self::get_points( $attributes );
		// The place of the photo is drawn for a block that has something to say
		// and no photo yet, never for a block with nothing.
		$photo = self::render_photo( $attributes, '' !== $header || array() !== $points );
		$stage = self::render_stage( $attributes, $points, $photo, $design );

		// Nothing written and no photo: visitors get nothing, and the editor is
		// told where the content goes.
		if ( '' === $header && '' === $stage ) {
			return $is_preview
				? self::render_notice( __( 'Choose the photo and write the points of this block in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		// A heading with no photo and no point yet: the editor says what is
		// missing.
		if ( '' === $stage && $is_preview ) {
			$stage = self::render_notice( __( 'Choose the photo and add its points in the settings sidebar.', 'definitivo-commerce-studio' ) );
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%5$s<div class="%2$s__shell">%3$s%4$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, count( $points ), '' !== $photo ),
					'style' => self::get_wrapper_style( $design, count( $points ) ),
				)
			),
			self::ROOT,
			$header,
			$stage,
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
	 * A place in the photo, on one axis: from 0 to 100 % of it, with one
	 * decimal, and the middle for what is not a number.
	 *
	 * @param mixed $value Stored value.
	 * @return float
	 */
	public static function get_place( $value ): float {
		return is_numeric( $value ) ? round( min( 100, max( 0, (float) $value ) ), 1 ) : 50.0;
	}

	/**
	 * The points that have a title, in order, each with the place it has in
	 * the block (which is its number in the editor).
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{place: int, x: float, y: float, icon: string, title: string, subtitle: string, text: string, imageId: int, imageAlt: string}>
	 */
	public static function get_points( array $attributes ): array {
		$points = array();

		foreach ( array_values( (array) ( $attributes['points'] ?? array() ) ) as $place => $point ) {
			$title = is_array( $point ) ? self::clean_text( $point['title'] ?? '', self::MAX_SHORT_TEXT ) : '';

			if ( '' === $title ) {
				continue;
			}

			$image_id = absint( $point['imageId'] ?? 0 );

			$points[] = array(
				'place'    => $place,
				'x'        => self::get_place( $point['x'] ?? null ),
				'y'        => self::get_place( $point['y'] ?? null ),
				'icon'     => is_string( $point['icon'] ?? null ) ? $point['icon'] : '',
				'title'    => $title,
				'subtitle' => self::clean_text( $point['subtitle'] ?? '', self::MAX_SHORT_TEXT ),
				'text'     => self::clean_paragraph( $point['text'] ?? '' ),
				'imageId'  => $image_id && Picture::is_image( $image_id ) ? $image_id : 0,
				'imageAlt' => self::clean_text( $point['imageAlt'] ?? '' ),
			);

			if ( count( $points ) >= self::MAX_POINTS ) {
				break;
			}
		}

		return $points;
	}

	/**
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design    Normalized design attributes.
	 * @param int   $count     Points drawn.
	 * @param bool  $has_photo Whether the block has its photo.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $count, bool $has_photo ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'points-' . $count,
			$modifier . 'photo-' . ( $has_photo ? $design['photoSide'] : 'none' ),
		);

		if ( $design['showPulse'] ) {
			$classes[] = $modifier . 'has-pulse';
		}

		// The photo as wide as its owner says, and not as it comes.
		if ( $has_photo && '' !== $design['photoSize'] ) {
			$classes[] = $modifier . 'has-photo-size';
		}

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
	 * the scheme, until others are chosen. The text over the accent (the
	 * number of a point, the name of the open one) is white or near black,
	 * whichever reads better on it.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $count  Points drawn.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, int $count ): string {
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
		$accent    = '' !== $design['accentColor'] ? $design['accentColor'] : Scheme::get_accent( $design );

		$variables['--wpdefcs-hotspots-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-hotspots-ink'] = $theme['ink'];
		}

		$variables['--wpdefcs-hotspots-accent']    = $accent;
		$variables['--wpdefcs-hotspots-on-accent'] = About::get_on_accent( $accent );
		$variables['--wpdefcs-hotspots-count']     = (string) max( 1, $count );

		// The text over a background chosen for the points or for the open
		// name, when no text color was chosen for it.
		if ( '' !== $design['markerBackgroundColor'] ) {
			$variables['--wpdefcs-hotspots-on-marker'] = About::get_on_accent( $design['markerBackgroundColor'] );
		}

		if ( '' !== $design['tabActiveBackgroundColor'] ) {
			$variables['--wpdefcs-hotspots-on-tab'] = About::get_on_accent( $design['tabActiveBackgroundColor'] );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-hotspots-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-hotspots-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-hotspots-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-hotspots-content-width'] = $design['contentWidth'] . 'px';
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
	 * The photo of the product: an image of the media library, shown whole.
	 * Without a text alternative it is decoration.
	 *
	 * @param array $attributes Block attributes.
	 * @param bool  $has_place  Whether a block with no photo draws its place.
	 * @return string The photo or the drawing that stands for it; empty when
	 *                there is no photo and its place is not drawn.
	 */
	private static function render_photo( array $attributes, bool $has_place ): string {
		$image_id = absint( $attributes['imageId'] ?? 0 );

		// No photo yet: the drawing that stands for it, which the points are
		// placed over as they will be over the photo.
		if ( ! $image_id || ! Picture::is_image( $image_id ) ) {
			// The picture that came with a pattern, while there is no other.
			$sample = SampleImage::render( $attributes, self::ROOT . '__photo' );

			if ( '' !== $sample ) {
				return $sample;
			}

			return $has_place ? Placeholder::render( self::ROOT . '__photo' ) : '';
		}

		return wp_kses(
			Picture::get_image(
				$image_id,
				'large',
				false,
				array(
					'class'    => self::ROOT . '__photo',
					'alt'      => self::clean_text( $attributes['imageAlt'] ?? '' ),
					'sizes'    => '(max-width: 781px) 100vw, 640px',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			),
			ProductMarkup::get_allowed_html()
		);
	}

	/**
	 * The photo with its points, and the names and the panels of the points.
	 *
	 * The open point is kept in the context of the Interactivity API, one
	 * switch for each point ("p0", "p1"…), so the server and the script read
	 * it the same way. The first point starts open.
	 *
	 * @param array  $attributes Block attributes.
	 * @param array  $points     The points drawn.
	 * @param string $photo      The photo, or an empty string.
	 * @param array  $design     Normalized design attributes.
	 * @return string Empty when there is no photo and no point.
	 */
	private static function render_stage( array $attributes, array $points, string $photo, array $design ): string {
		if ( '' === $photo && array() === $points ) {
			return '';
		}

		$root    = self::ROOT;
		$uid     = wp_unique_id( $root . '-' );
		$heading = (array) ( $attributes['heading'] ?? array() );
		$level   = absint( $heading['level'] ?? 2 );
		$level   = min( 6, ( $level >= 1 && $level <= 6 ? $level : 2 ) + 1 );
		$context = array();
		$markers = '';
		$items   = '';

		foreach ( $points as $index => $point ) {
			$is_open            = 0 === $index;
			$switch             = 'p' . $index;
			$context[ $switch ] = $is_open;
			$name               = $design['showNumbers']
				/* translators: 1: number of a point of the photo; 2: its title. */
				? sprintf( __( '%1$d. %2$s', 'definitivo-commerce-studio' ), $index + 1, $point['title'] )
				: $point['title'];

			// A point of the photo is a shortcut for who points and taps: the
			// names under the photo do the same for a keyboard and a screen
			// reader, so the points are kept out of their way.
			$markers .= sprintf(
				'<li class="%1$s__spot" style="left:%2$s%%;top:%3$s%%"><button type="button" class="%1$s__marker%4$s" tabindex="-1" aria-hidden="true" data-index="%5$d" data-place="%6$d" data-wp-on--click="actions.select" data-wp-class--is-active="context.%7$s">%8$d</button></li>',
				$root,
				esc_attr( (string) $point['x'] ),
				esc_attr( (string) $point['y'] ),
				$is_open ? ' is-active' : '',
				$index,
				$point['place'],
				$switch,
				$index + 1
			);

			$items .= sprintf(
				'<div class="%1$s__item%2$s" data-wp-class--is-active="context.%3$s"><h%4$d class="%1$s__name"><button type="button" class="%1$s__tab" id="%5$s-tab-%6$d" aria-controls="%5$s-panel-%6$d" aria-expanded="%7$s" data-index="%6$d" data-place="%8$d" data-wp-on--click="actions.select" data-wp-bind--aria-expanded="context.%3$s">%9$s<span class="%1$s__tab-text">%10$s</span></button></h%4$d>%11$s</div>',
				$root,
				$is_open ? ' is-active' : '',
				$switch,
				$level,
				esc_attr( $uid ),
				$index,
				$is_open ? 'true' : 'false',
				$point['place'],
				Icons::render( $point['icon'], $root . '__tab-icon' ),
				esc_html( $name ),
				self::render_point( $point, $uid, $index )
			);
		}

		$figure = '' !== $photo
			? sprintf(
				'<div class="%1$s__figure"><div class="%1$s__photo-box">%2$s%3$s</div></div>',
				$root,
				$photo,
				'' !== $markers ? sprintf( '<ol class="%1$s__spots">%2$s</ol>', $root, $markers ) : ''
			)
			: '';

		return sprintf(
			'<div class="%1$s__stage" data-wp-interactive="%2$s" %3$s>%4$s%5$s</div>',
			$root,
			esc_attr( self::NAME ),
			wp_interactivity_data_wp_context( $context ),
			$figure,
			'' !== $items ? sprintf( '<div class="%1$s__items">%2$s</div>', $root, $items ) : ''
		);
	}

	/**
	 * The panel of a point: an icon beside its title and a line, a text and a
	 * picture.
	 *
	 * @param array  $point The point.
	 * @param string $uid   The ID of this block, which the IDs of its parts start with.
	 * @param int    $index Where the point is among the ones drawn, from 0.
	 * @return string
	 */
	private static function render_point( array $point, string $uid, int $index ): string {
		$root = self::ROOT;
		$icon = Icons::render( $point['icon'], $root . '__point-icon' );
		$head = sprintf(
			'<div class="%1$s__point-head">%2$s<div class="%1$s__point-names"><p class="%1$s__point-title">%3$s</p>%4$s</div></div>',
			$root,
			'' !== $icon ? sprintf( '<span class="%1$s__point-badge">%2$s</span>', $root, $icon ) : '',
			esc_html( $point['title'] ),
			'' !== $point['subtitle'] ? sprintf( '<p class="%1$s__point-subtitle">%2$s</p>', $root, esc_html( $point['subtitle'] ) ) : ''
		);

		$image = $point['imageId']
			? wp_kses(
				Picture::get_image(
					$point['imageId'],
					'large',
					false,
					array(
						'class'    => $root . '__point-image',
						'alt'      => $point['imageAlt'],
						'sizes'    => '(max-width: 781px) 100vw, 520px',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				),
				ProductMarkup::get_allowed_html()
			)
			: '';

		return sprintf(
			'<div class="%1$s__point" id="%2$s-panel-%3$d" role="region" aria-labelledby="%2$s-tab-%3$d">%4$s%5$s%6$s</div>',
			$root,
			esc_attr( $uid ),
			$index,
			$head,
			'' !== $point['text'] ? sprintf( '<p class="%1$s__point-text">%2$s</p>', $root, $point['text'] ) : '',
			$image
		);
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
