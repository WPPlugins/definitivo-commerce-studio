<?php
/**
 * Server-side rendering for the Text Marquee block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\ProductContent;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/marquee: a band of short phrases, with a mark between them,
 * that runs across the page without stopping, or stands still.
 *
 * The phrases are written in the sidebar. A block with none is not there.
 *
 * The band that runs is made of two rows that follow each other, each as
 * wide as the band at least, and is moved by the stylesheet alone: there is
 * no script. The phrases are in the page once for who listens to it; the
 * copies that fill the rows are hidden from a screen reader. It stops under
 * the pointer and while something in it has the focus, and has a button that
 * stops it for good (a checkbox, which works without a script). For a
 * visitor who asked for less motion, and when the block says so, the band
 * stands still: the phrases once, in the middle, in as many lines as they
 * need.
 */
final class Marquee {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/marquee';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-marquee';

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array( 'textFont' => 'text' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'direction' => array( 'left', 'right' ),
		'speed'     => array( 'normal', 'slow', 'fast' ),
	);

	/**
	 * What is on unless the block turns it off.
	 */
	const SWITCHES_ON = array( 'moving', 'uppercase' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ]. Empty keeps what the
	 * block gives it.
	 */
	const SIZES = array(
		'textSize' => array( '--wpdefcs-marquee-text-size', 'font-size' ),
		'iconSize' => array( '--wpdefcs-marquee-icon-size', 'font-size' ),
		'itemGap'  => array( '--wpdefcs-marquee-gap', 'spacing' ),
		'padding'  => array( '--wpdefcs-marquee-padding', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * scheme.
	 */
	const COLORS = array(
		'surfaceColor'   => '--wpdefcs-marquee-surface',
		// Not "textColor": that name is of the color support of WordPress, which
		// keeps the slug of a color of the theme in it.
		'inkColor'       => '--wpdefcs-marquee-ink',
		'separatorColor' => '--wpdefcs-marquee-separator',
	);

	/**
	 * The most phrases a block shows, and the longest a phrase is.
	 */
	const MAX_ITEMS = 12;
	const MAX_TEXT  = 120;

	/**
	 * How many phrases a row has at least: the phrases are repeated until
	 * then, so a row is long even with one or two of them.
	 */
	const ROW_ITEMS = 10;

	/**
	 * Seconds a row takes to pass, for each character it has, by speed.
	 */
	const PACE = array(
		'slow'   => 0.34,
		'normal' => 0.21,
		'fast'   => 0.12,
	);

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether it is drawn for the editor; null asks.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$items      = self::get_items( $attributes );

		if ( ! $items ) {
			$message = ProductSource::is_on( $attributes )
				? ProductSource::get_notice( $attributes, __( 'This product has no highlights yet. Write them in the Commerce Studio tab of the product, in the store.', 'definitivo-commerce-studio' ) )
				: __( 'Write the phrases of this band in the settings sidebar.', 'definitivo-commerce-studio' );

			return $is_preview
				? sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html( $message ) )
				: '';
		}

		$design = self::get_design( $attributes );
		$mark   = self::render_mark( $attributes );
		$band   = $design['moving']
			? self::render_moving( $items, $mark )
			: self::render_row( $items, $mark, 1, false );

		return sprintf(
			'<div %1$s><div class="%2$s__panel"><div class="%2$s__shell">%3$s</div></div></div>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design ),
					'style' => self::get_wrapper_style( $design, $items ),
				)
			),
			self::ROOT,
			$band
		);
	}

	/**
	 * The phrases of the block, as plain text, without the empty ones: the
	 * ones written in it, or the titles of the highlights a product keeps in
	 * its data (ProductContent).
	 *
	 * @param array $attributes Block attributes.
	 * @return string[]
	 */
	public static function get_items( array $attributes ): array {
		$items  = array();
		$source = (array) ( $attributes['items'] ?? array() );

		if ( ProductSource::is_on( $attributes ) ) {
			$product = ProductSource::get_product( $attributes );
			$source  = $product ? array_column( ProductContent::get_highlights( $product->get_id() ), 'title' ) : array();
		}

		foreach ( $source as $item ) {
			$text = is_string( $item ) ? trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $item ) ) ) : '';

			if ( '' !== $text ) {
				$items[] = mb_substr( $text, 0, self::MAX_TEXT );
			}
		}

		return array_slice( $items, 0, self::MAX_ITEMS );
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
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		$design['fonts']        = Fonts::get( $attributes, self::FONTS );
		$design['colorScheme']  = Scheme::get( $attributes );
		$design['blockWidth']   = BlockWidth::get_block_width( $attributes['blockWidth'] ?? '' );
		$design['contentWidth'] = BlockWidth::get_content_width( $attributes['contentWidth'] ?? 'none' );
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
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . ( $design['moving'] ? 'moving' : 'still' ),
		);

		if ( $design['moving'] && 'right' === $design['direction'] ) {
			$classes[] = $modifier . 'to-right';
		}

		if ( $design['uppercase'] ) {
			$classes[] = $modifier . 'uppercase';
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

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes, its widths and how
	 * long a row takes to pass.
	 *
	 * The band is the reverse of the page until its owner chooses its colors:
	 * the color of the text of the scheme is its background, and the
	 * background of the scheme is its text.
	 *
	 * @param array    $design Normalized design attributes.
	 * @param string[] $items  The phrases.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, array $items ): string {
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

		if ( '' === $design['surfaceColor'] ) {
			$variables['--wpdefcs-marquee-surface'] = $theme['ink'];
		}

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-marquee-ink'] = $theme['paper'];
		}

		if ( $design['moving'] ) {
			$variables['--wpdefcs-marquee-duration'] = self::get_duration( $items, $design['speed'] ) . 's';
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-marquee-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-marquee-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-marquee-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-marquee-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables );
	}

	/**
	 * How many times the phrases are written in a row.
	 *
	 * @param string[] $items The phrases.
	 * @return int
	 */
	private static function get_repeats( array $items ): int {
		return (int) max( 1, ceil( self::ROW_ITEMS / count( $items ) ) );
	}

	/**
	 * Seconds a row takes to pass: the longer it is, the more time it has, so
	 * the text runs at the same pace whatever is written.
	 *
	 * @param string[] $items The phrases.
	 * @param string   $speed One of the speeds.
	 * @return int
	 */
	public static function get_duration( array $items, string $speed ): int {
		// Each phrase counts as its characters and three more, for its mark.
		$characters = ( mb_strlen( implode( '', $items ) ) + 3 * count( $items ) ) * self::get_repeats( $items );

		return (int) max( 8, round( $characters * ( self::PACE[ $speed ] ?? self::PACE['normal'] ) ) );
	}

	/**
	 * The mark between two phrases: the icon the block chose, or a dot.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_mark( array $attributes ): string {
		$icon = $attributes['icon'] ?? '';
		$icon = is_string( $icon ) && Icons::exists( $icon ) ? Icons::render( $icon, self::ROOT . '__icon' ) : '';

		return sprintf(
			'<span class="%1$s__mark%2$s" aria-hidden="true">%3$s</span>',
			self::ROOT,
			'' === $icon ? ' ' . self::ROOT . '__mark--dot' : '',
			$icon
		);
	}

	/**
	 * A row of phrases, each followed by the mark.
	 *
	 * @param string[] $items   The phrases.
	 * @param string   $mark    The mark between two phrases.
	 * @param int      $repeats How many times the phrases are written.
	 * @param bool     $is_copy Whether the whole row is a copy, hidden from a
	 *                          screen reader.
	 * @return string
	 */
	private static function render_row( array $items, string $mark, int $repeats, bool $is_copy ): string {
		$list = '';

		for ( $repeat = 0; $repeat < $repeats; $repeat++ ) {
			foreach ( $items as $item ) {
				// What is read is the first writing of the first row.
				$list .= sprintf(
					'<li class="%1$s__item%2$s"%3$s><span class="%1$s__text">%4$s</span>%5$s</li>',
					self::ROOT,
					$repeat > 0 || $is_copy ? ' ' . self::ROOT . '__item--copy' : '',
					$repeat > 0 && ! $is_copy ? ' aria-hidden="true"' : '',
					esc_html( $item ),
					$mark
				);
			}
		}

		return sprintf(
			'<ul class="%1$s__row"%2$s>%3$s</ul>',
			self::ROOT,
			$is_copy ? ' aria-hidden="true"' : '',
			$list
		);
	}

	/**
	 * The band that runs: the button that stops it and two rows, the second
	 * a copy of the first, which takes its place as it leaves.
	 *
	 * @param string[] $items The phrases.
	 * @param string   $mark  The mark between two phrases.
	 * @return string
	 */
	private static function render_moving( array $items, string $mark ): string {
		$repeats = self::get_repeats( $items );
		$id      = wp_unique_id( self::ROOT . '-pause-' );

		return sprintf(
			'<input type="checkbox" role="switch" class="%1$s__pause" id="%2$s" aria-label="%3$s"><label class="%1$s__pause-button" for="%2$s" aria-hidden="true">%4$s%5$s</label><div class="%1$s__track">%6$s%7$s</div>',
			self::ROOT,
			esc_attr( $id ),
			esc_attr__( 'Pause the moving text', 'definitivo-commerce-studio' ),
			Icons::render( 'pause', self::ROOT . '__pause-icon ' . self::ROOT . '__pause-icon--pause' ),
			Icons::render( 'play', self::ROOT . '__pause-icon ' . self::ROOT . '__pause-icon--play' ),
			self::render_row( $items, $mark, $repeats, false ),
			self::render_row( $items, $mark, $repeats, true )
		);
	}
}
