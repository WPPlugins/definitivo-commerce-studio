<?php
/**
 * Server-side rendering for the Product Specs block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WC_Product;
use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\Design\Spacing;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductSource;
use WPDef\CommerceStudio\Fonts;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/specs: the technical sheet of a product. A heading (a
 * label, a title and a text) with a row of short options under it (the sizes,
 * the colors), and beside them the specifications, each a name and its value
 * with a line under it.
 *
 * The specifications are written in the sidebar, or are the ones the product
 * has in the store: its attributes, its weight and its dimensions, as the
 * "Additional information" of WooCommerce lists them. A block with nothing
 * at all is not there.
 *
 * The specifications are a description list (dl), so a screen reader says
 * each name with its value.
 */
final class Specs {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/specs';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-specs';

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array(
		'titleFont' => 'title',
		'labelFont' => 'label',
		'chipFont'  => 'chip',
		'nameFont'  => 'name',
	);

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'columns'     => array( '2', '1' ),
		'labelStyle'  => array( 'pill', 'plain' ),
		'titleWeight' => array( '', '400', '500', '600', '700', '800', '900' ),
	);

	/**
	 * What is off unless the block turns it on.
	 */
	const SWITCHES_OFF = array( 'titleUppercase' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'start' ),
		'titleAlign'       => array( 'title', 'start' ),
		'descriptionAlign' => array( 'description', 'start' ),
		'chipsAlign'       => array( 'chips', 'start' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ]. Empty keeps what the
	 * block gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-specs-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-specs-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-specs-description-size', 'font-size' ),
		'chipSize'        => array( '--wpdefcs-specs-chip-size', 'font-size' ),
		'nameSize'        => array( '--wpdefcs-specs-name-size', 'font-size' ),
		'valueSize'       => array( '--wpdefcs-specs-value-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-specs-label-radius', 'border-radius' ),
		'chipRadius'      => array( '--wpdefcs-specs-chip-radius', 'border-radius' ),
		'rowGap'          => array( '--wpdefcs-specs-row-gap', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme, or the scheme.
	 */
	const COLORS = array(
		'accentColor'          => '--wpdefcs-specs-accent',
		'surfaceColor'         => '--wpdefcs-specs-surface',
		'inkColor'             => '--wpdefcs-specs-ink',
		// The colors of each element, which win over the three above.
		'labelColor'           => '--wpdefcs-specs-label-color',
		'labelBackgroundColor' => '--wpdefcs-specs-label-bg',
		'titleColor'           => '--wpdefcs-specs-title-color',
		'highlightColor'       => '--wpdefcs-specs-highlight-color',
		'descriptionColor'     => '--wpdefcs-specs-description-color',
		'chipColor'            => '--wpdefcs-specs-chip-color',
		'chipBackgroundColor'  => '--wpdefcs-specs-chip-bg',
		'chipLineColor'        => '--wpdefcs-specs-chip-line',
		'nameColor'            => '--wpdefcs-specs-name-color',
		'valueColor'           => '--wpdefcs-specs-value-color',
		'lineColor'            => '--wpdefcs-specs-line',
	);

	/**
	 * The most options and the most specifications a block shows.
	 */
	const MAX_CHIPS = 12;
	const MAX_ROWS  = 30;

	/**
	 * The fewest specifications a product has for the block to be shown:
	 * default, minimum, maximum. A sheet with a line or two looks empty.
	 */
	const MIN_ROWS = array( 1, 1, 6 );

	/**
	 * Longest text of each short element, in characters.
	 */
	const MAX_SHORT_TEXT = 120;
	const MAX_VALUE      = 400;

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
		$header     = self::render_header( $attributes );
		$chips      = self::render_chips( $attributes );
		$rows       = self::get_rows( $attributes );
		$list       = self::render_rows( $rows );

		// A product with fewer specifications than the block asks for: visitors
		// get nothing, and the editor is told why.
		if ( ProductSource::is_on( $attributes ) ) {
			list( $default, $min, $max ) = self::MIN_ROWS;

			$fewest = Design::number( $attributes['minRows'] ?? null, $default, $min, $max );

			if ( array() !== $rows && count( $rows ) < $fewest ) {
				return $is_preview
					? self::render_notice(
						sprintf(
							/* translators: 1: number of specifications the product has, 2: the fewest the block shows. */
							__( 'This product has %1$d specification(s) in the store, and this block is shown from %2$d on.', 'definitivo-commerce-studio' ),
							count( $rows ),
							$fewest
						)
					)
					: '';
			}
		}

		if ( '' === $header && '' === $chips && '' === $list ) {
			return $is_preview
				? self::render_notice( __( 'Write the title and the specifications of this block in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		// A heading with no specification yet: the editor says what is missing.
		if ( '' === $list && $is_preview ) {
			$list = self::render_notice(
				ProductSource::is_on( $attributes )
					? ProductSource::get_notice( $attributes, __( 'This product has no attributes, weight or dimensions in the store.', 'definitivo-commerce-studio' ) )
					: __( 'Write the specifications in the settings sidebar.', 'definitivo-commerce-studio' )
			);
		}

		$side = '' !== $header || '' !== $chips
			? sprintf( '<div class="%1$s__side">%2$s%3$s</div>', self::ROOT, $header, $chips )
			: '';

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%5$s<div class="%2$s__shell"><div class="%2$s__grid">%3$s%4$s</div></div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, '' !== $side && '' !== $list ),
					'style' => self::get_wrapper_style( $design, Words::longest( self::clean_text( ( (array) ( $attributes['heading'] ?? array() ) )['text'] ?? '' ) ) ),
				)
			),
			self::ROOT,
			$side,
			$list,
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
	 * @param bool  $has_both  Whether the block has a heading and specifications.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, bool $has_both ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'columns-' . ( $has_both ? $design['columns'] : '1' ),
		);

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
		$theme     = Scheme::get_theme( $design );

		$variables['--wpdefcs-specs-paper'] = $theme['paper'];

		// How long the longest word of the title is: the stylesheet keeps the
		// title small enough for that word to fit in a line (Words).
		if ( $longest > 0 ) {
			$variables['--wpdefcs-specs-longest'] = (string) $longest;
		}

		if ( '' !== $design['titleWeight'] ) {
			$variables['--wpdefcs-specs-title-weight'] = $design['titleWeight'];
		}

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-specs-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-specs-accent'] = Scheme::get_accent( $design );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-specs-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-specs-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-specs-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-specs-content-width'] = $design['contentWidth'] . 'px';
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
	 * The short options under the heading (the sizes, the colors): a list of
	 * words, each in its own box. They are only shown, not chosen.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_chips( array $attributes ): string {
		$chips = '';
		$count = 0;

		foreach ( (array) ( $attributes['chips'] ?? array() ) as $chip ) {
			$text = self::clean_text( $chip, 40 );

			if ( '' === $text || $count >= self::MAX_CHIPS ) {
				continue;
			}

			$chips .= sprintf( '<li class="%1$s__chip">%2$s</li>', self::ROOT, esc_html( $text ) );
			++$count;
		}

		return '' !== $chips ? sprintf( '<ul class="%1$s__chips">%2$s</ul>', self::ROOT, $chips ) : '';
	}

	/**
	 * The specifications of the block: the ones of its product, or the ones
	 * written in it.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{name: string, value: string}>
	 */
	public static function get_rows( array $attributes ): array {
		if ( ProductSource::is_on( $attributes ) ) {
			$product = ProductSource::get_product( $attributes );

			return $product ? array_slice( self::get_product_rows( $product ), 0, self::MAX_ROWS ) : array();
		}

		$rows = array();

		foreach ( (array) ( $attributes['rows'] ?? array() ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$name  = self::clean_text( $row['name'] ?? '', self::MAX_SHORT_TEXT );
			$value = self::clean_text( $row['value'] ?? '', self::MAX_VALUE );

			// A name with no value, or a value with no name, is left out.
			if ( '' !== $name && '' !== $value ) {
				$rows[] = array(
					'name'  => $name,
					'value' => $value,
				);
			}
		}

		return array_slice( $rows, 0, self::MAX_ROWS );
	}

	/**
	 * What a product has in the store: its weight, its dimensions and the
	 * attributes it shows on its page, in that order, as the "Additional
	 * information" of WooCommerce lists them.
	 *
	 * @param WC_Product $product The product.
	 * @return array<int, array{name: string, value: string}>
	 */
	private static function get_product_rows( WC_Product $product ): array {
		$rows = array();

		/** This filter is documented in WooCommerce: includes/wc-template-functions.php. */
		$with_dimensions = apply_filters( 'wc_product_enable_dimensions_display', $product->has_weight() || $product->has_dimensions() ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment, WooCommerce.Commenting.CommentHooks.MissingSinceComment, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- A filter of WooCommerce.

		if ( $with_dimensions && $product->has_weight() ) {
			$rows[] = array(
				'name'  => __( 'Weight', 'definitivo-commerce-studio' ),
				'value' => self::clean_text( wc_format_weight( $product->get_weight() ), self::MAX_VALUE ),
			);
		}

		if ( $with_dimensions && $product->has_dimensions() ) {
			$rows[] = array(
				'name'  => __( 'Dimensions', 'definitivo-commerce-studio' ),
				'value' => self::clean_text( html_entity_decode( wc_format_dimensions( $product->get_dimensions( false ) ), ENT_QUOTES, 'UTF-8' ), self::MAX_VALUE ),
			);
		}

		foreach ( $product->get_attributes() as $attribute ) {
			// A variation keeps its attributes as plain values, with no name to show.
			if ( ! is_object( $attribute ) || ! $attribute->get_visible() ) {
				continue;
			}

			$values = $attribute->is_taxonomy()
				? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) )
				: $attribute->get_options();
			$name   = self::clean_text( wc_attribute_label( $attribute->get_name(), $product ), self::MAX_SHORT_TEXT );
			$value  = self::clean_text( implode( ', ', array_map( 'strval', (array) $values ) ), self::MAX_VALUE );

			if ( '' !== $name && '' !== $value ) {
				$rows[] = array(
					'name'  => $name,
					'value' => $value,
				);
			}
		}

		return $rows;
	}

	/**
	 * The specifications, as a description list.
	 *
	 * @param array $rows The specifications (get_rows()).
	 * @return string Empty when there is none.
	 */
	private static function render_rows( array $rows ): string {
		$html = '';

		foreach ( $rows as $row ) {
			$html .= sprintf(
				'<div class="%1$s__row"><dt class="%1$s__name">%2$s</dt><dd class="%1$s__value">%3$s</dd></div>',
				self::ROOT,
				esc_html( $row['name'] ),
				esc_html( $row['value'] )
			);
		}

		return '' !== $html ? sprintf( '<dl class="%1$s__rows">%2$s</dl>', self::ROOT, $html ) : '';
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
