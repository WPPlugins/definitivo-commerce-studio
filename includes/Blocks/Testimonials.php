<?php
/**
 * Server-side rendering for the Testimonials block.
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
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/testimonials: a heading (a label, a title, a text and the
 * average rating, with a photo beside them), a row of cards with what buyers
 * said, and a strip of short facts under it.
 *
 * It has two layouts. In "carousel" the cards are a row that slides. In
 * "spotlight" the average rating is very large beside the cards, the first
 * card is a large one and the others are smaller, in two columns under it.
 *
 * What it says is written in the sidebar or, when the block says so, the
 * average rating and the testimonials are the reviews a product of the store
 * has. An element with nothing to say is not drawn, a card with no quote is
 * left out, and a block with nothing at all is not there.
 *
 * The cards are a row that scrolls sideways and stops at each card, which
 * works with a finger, a trackpad and the keyboard with no script. The script
 * of the visitor only shows the arrows and the dots and moves the row for them.
 */
final class Testimonials {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/testimonials';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-testimonials';

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'start' ),
		'titleAlign'       => array( 'title', 'start' ),
		'descriptionAlign' => array( 'description', 'start' ),
		'summaryAlign'     => array( 'summary', 'start' ),
		'cardAlign'        => array( 'card', 'start' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The layouts of the block; the first is how it is born.
	 */
	const LAYOUTS = array( 'carousel', 'spotlight' );

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array(
		'titleFont'   => 'title',
		'labelFont'   => 'label',
		'scoreFont'   => 'score',
		'summaryFont' => 'summary',
		'quoteFont'   => 'quote',
		'nameFont'    => 'name',
	);

	/**
	 * The weights of the title; none is the one of the block.
	 */
	const TITLE_WEIGHTS = array( '', '400', '500', '600', '700', '800', '900' );

	/**
	 * The sizes of each element (its text, its corners when it is a box, and
	 * the space between the cards): attribute => [ CSS variable, preset type ].
	 * Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-testimonials-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-testimonials-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-testimonials-description-size', 'font-size' ),
		'scoreSize'       => array( '--wpdefcs-testimonials-score-size', 'font-size' ),
		'summarySize'     => array( '--wpdefcs-testimonials-summary-size', 'font-size' ),
		'nameSize'        => array( '--wpdefcs-testimonials-name-size', 'font-size' ),
		'quoteSize'       => array( '--wpdefcs-testimonials-quote-size', 'font-size' ),
		'stripSize'       => array( '--wpdefcs-testimonials-strip-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-testimonials-label-radius', 'border-radius' ),
		'cardRadius'      => array( '--wpdefcs-testimonials-card-radius', 'border-radius' ),
		'stripRadius'     => array( '--wpdefcs-testimonials-strip-radius', 'border-radius' ),
		'arrowRadius'     => array( '--wpdefcs-testimonials-arrow-radius', 'border-radius' ),
		'cardGap'         => array( '--wpdefcs-testimonials-gap', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'               => '--wpdefcs-testimonials-accent',
		'surfaceColor'              => '--wpdefcs-testimonials-surface',
		'inkColor'                  => '--wpdefcs-testimonials-ink',
		// The colors of each element, which win over the three above.
		'labelColor'                => '--wpdefcs-testimonials-label-color',
		'labelBackgroundColor'      => '--wpdefcs-testimonials-label-bg',
		'titleColor'                => '--wpdefcs-testimonials-title-color',
		'highlightColor'            => '--wpdefcs-testimonials-highlight-color',
		'descriptionColor'          => '--wpdefcs-testimonials-description-color',
		'scoreColor'                => '--wpdefcs-testimonials-score-color',
		'starsColor'                => '--wpdefcs-testimonials-stars-color',
		'summaryColor'              => '--wpdefcs-testimonials-summary-color',
		'cardBackgroundColor'       => '--wpdefcs-testimonials-card-bg',
		// The large card and the card in the accent of the spotlight layout.
		'featuredBackgroundColor'   => '--wpdefcs-testimonials-featured-bg',
		'featuredTextColor'         => '--wpdefcs-testimonials-featured-ink',
		'accentCardBackgroundColor' => '--wpdefcs-testimonials-accent-card-bg',
		'accentCardTextColor'       => '--wpdefcs-testimonials-accent-card-ink',
		'nameColor'                 => '--wpdefcs-testimonials-name-color',
		'verifiedColor'             => '--wpdefcs-testimonials-verified-color',
		'verifiedIconColor'         => '--wpdefcs-testimonials-verified-icon-color',
		'quoteColor'                => '--wpdefcs-testimonials-quote-color',
		'quoteMarkColor'            => '--wpdefcs-testimonials-quote-mark-color',
		'stripBackgroundColor'      => '--wpdefcs-testimonials-strip-bg',
		'stripIconColor'            => '--wpdefcs-testimonials-strip-icon-color',
		'stripTitleColor'           => '--wpdefcs-testimonials-strip-title-color',
		'stripTextColor'            => '--wpdefcs-testimonials-strip-text-color',
		'arrowColor'                => '--wpdefcs-testimonials-arrow-color',
		'arrowBackgroundColor'      => '--wpdefcs-testimonials-arrow-bg',
		'dotColor'                  => '--wpdefcs-testimonials-dot-color',
	);

	/**
	 * Cards in view at once on each device: default, minimum, maximum.
	 */
	const VISIBLE = array(
		'visibleDesktop' => array( 3, 1, 4 ),
		'visibleTablet'  => array( 2, 1, 3 ),
		'visibleMobile'  => array( 1, 1, 2 ),
	);

	/**
	 * The most cards and the most facts of the strip a block shows.
	 */
	const MAX_CARDS = 12;
	const MAX_FACTS = 4;

	/**
	 * For the testimonials that are the reviews of a product: the fewest stars
	 * a review shown has and how many reviews are shown (default, minimum,
	 * maximum), and the most words of a review.
	 */
	const MIN_RATING   = array( 4, 1, 5 );
	const REVIEWS      = array( 6, 1, 12 );
	const REVIEW_WORDS = 60;

	/**
	 * The most words of a review in the spotlight layout, where the text is
	 * larger: the one in the large card, and the others.
	 */
	const SPOTLIGHT_WORDS = array( 28, 36 );

	/**
	 * Longest text of each short element, in characters. The titles and the
	 * quotes are not cut.
	 */
	const MAX_SHORT_TEXT = 120;
	const MAX_SCORE      = 8;

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether this is the editor's preview; null asks the request.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$attributes = self::with_reviews( $attributes );
		$design     = self::get_design( $attributes );
		$top        = self::render_top( $attributes );
		$cards      = self::render_cards( $attributes, $design );
		$strip      = self::render_strip( (array) ( $attributes['strip'] ?? array() ) );

		// Nothing written: visitors get nothing, and the editor is told where
		// the content goes.
		// The reviews of a product that has none, or of no product: the editor
		// says what is missing where the cards would be.
		if ( '' === $cards['html'] && $is_preview && ProductSource::is_on( $attributes ) ) {
			$cards['html'] = sprintf(
				'<div class="%1$s__notice"><p>%2$s</p></div>',
				self::ROOT,
				esc_html( ProductSource::get_notice( $attributes, __( 'This product has no reviews with the stars this block asks for.', 'definitivo-commerce-studio' ) ) )
			);
		}

		if ( '' === $top && '' === $cards['html'] && '' === $strip ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html__( 'Write the content of this block in the settings sidebar: the title, the testimonials and the facts.', 'definitivo-commerce-studio' )
				)
				: '';
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%6$s<div class="%2$s__shell">%3$s%4$s%5$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, $cards['count'] ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			self::ROOT,
			$top,
			$cards['html'],
			$strip,
			Backdrop::render( $attributes, self::ROOT )
		);
	}

	/**
	 * The attributes of a block that takes its testimonials from a product: the
	 * average rating and the cards are the ones of the reviews of the product,
	 * in the place of what was written. The heading, the label, the photo and
	 * the facts stay as they are.
	 *
	 * The reviews are the approved ones with at least the stars the block asks
	 * for, the newest first. A review has no photo: the person who wrote it did
	 * not give one to the store.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	private static function with_reviews( array $attributes ): array {
		if ( ! ProductSource::is_on( $attributes ) ) {
			return $attributes;
		}

		$product = ProductSource::get_product( $attributes );
		$summary = (array) ( $attributes['summary'] ?? array() );
		$cards   = array();

		$attributes['cards']   = array();
		$attributes['summary'] = array( 'show' => false );

		if ( null === $product ) {
			return $attributes;
		}

		list( $default_stars, $min_stars, $max_stars ) = self::MIN_RATING;
		list( $default_count, $min_count, $max_count ) = self::REVIEWS;

		$stars = Design::number( $attributes['minRating'] ?? null, $default_stars, $min_stars, $max_stars );
		$most  = Design::number( $attributes['reviewsCount'] ?? null, $default_count, $min_count, $max_count );

		$reviews = get_comments(
			array(
				'post_id'    => $product->get_id(),
				'status'     => 'approve',
				'type'       => 'review',
				'parent'     => 0,
				'number'     => $most,
				'orderby'    => 'comment_date_gmt',
				'order'      => 'DESC',
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- The stars of a review are a meta of the comment.
				'meta_query' => array(
					array(
						'key'     => 'rating',
						'value'   => $stars,
						'compare' => '>=',
						'type'    => 'NUMERIC',
					),
				),
			)
		);

		$spotlight = 'spotlight' === ( $attributes['layoutName'] ?? '' );

		foreach ( $reviews as $index => $review ) {
			$words = self::REVIEW_WORDS;

			if ( $spotlight ) {
				$words = self::SPOTLIGHT_WORDS[ 0 === $index ? 0 : 1 ];
			}

			$cards[] = array(
				'imageId'  => 0,
				'name'     => (string) $review->comment_author,
				'verified' => function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( (int) $review->comment_ID ),
				'rating'   => (float) get_comment_meta( (int) $review->comment_ID, 'rating', true ),
				'text'     => wp_trim_words( wp_strip_all_tags( (string) $review->comment_content ), $words, '…' ),
			);
		}

		$count = (int) $product->get_review_count();

		$attributes['cards'] = $cards;

		if ( $count > 0 && ( ! isset( $summary['show'] ) || $summary['show'] ) ) {
			$attributes['summary'] = array(
				'show'  => true,
				'score' => number_format_i18n( (float) $product->get_average_rating(), 1 ),
				'stars' => (float) $product->get_average_rating(),
				/* translators: %s: number of reviews of a product. */
				'text'  => sprintf( _n( '%s review', '%s reviews', $count, 'definitivo-commerce-studio' ), number_format_i18n( $count ) ),
			);
		}

		return $attributes;
	}

	/**
	 * Normalize the design attributes against their allowed values.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_design( array $attributes ): array {
		$design = array_merge(
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

		foreach ( self::VISIBLE as $name => list( $default, $min, $max ) ) {
			$design[ $name ] = Design::number( $attributes[ $name ] ?? null, $default, $min, $max );
		}

		foreach ( array( 'showArrows', 'showDots' ) as $name ) {
			$design[ $name ] = ! isset( $attributes[ $name ] ) || (bool) $attributes[ $name ];
		}

		$layout                = $attributes['layoutName'] ?? self::LAYOUTS[0];
		$design['layout']      = in_array( $layout, self::LAYOUTS, true ) ? $layout : self::LAYOUTS[0];
		$weight                = $attributes['titleWeight'] ?? '';
		$design['titleWeight'] = in_array( $weight, self::TITLE_WEIGHTS, true ) ? $weight : '';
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
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $count  Cards drawn.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $count ): string {
		$modifier = self::ROOT . '--';
		$classes  = array( self::ROOT, $modifier . 'cards-' . $count, $modifier . 'layout-' . $design['layout'] );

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

		if ( '' !== $design['titleWeight'] ) {
			$classes[] = $modifier . 'has-title-weight';
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes, its widths and how
	 * many cards are in view.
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
		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );
		$theme     = Scheme::get_theme( $design );

		if ( '' !== $design['titleWeight'] ) {
			$variables['--wpdefcs-testimonials-title-weight'] = $design['titleWeight'];
		}

		$variables['--wpdefcs-testimonials-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-testimonials-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-testimonials-accent'] = Scheme::get_accent( $design );
		}

		// The text of the card in the accent, when none was chosen: the one
		// that reads over that color.
		if ( 'spotlight' === $design['layout'] ) {
			$variables['--wpdefcs-testimonials-on-accent'] = About::get_on_accent(
				'' !== $design['accentCardBackgroundColor'] ? $design['accentCardBackgroundColor'] : (string) ( $variables['--wpdefcs-testimonials-accent'] ?? $design['accentColor'] )
			);

			// The mark of a verified purchase is a pill in the accent itself,
			// whatever the color of that card: its text reads over the accent.
			$variables['--wpdefcs-testimonials-on-mark'] = About::get_on_accent( (string) ( $variables['--wpdefcs-testimonials-accent'] ?? $design['accentColor'] ) );
		}

		$variables['--wpdefcs-testimonials-visible-desktop'] = $design['visibleDesktop'];
		$variables['--wpdefcs-testimonials-visible-tablet']  = $design['visibleTablet'];
		$variables['--wpdefcs-testimonials-visible-mobile']  = $design['visibleMobile'];

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-testimonials-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-testimonials-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-testimonials-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-testimonials-content-width'] = $design['contentWidth'] . 'px';
		}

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
	 * The top of the block: the heading and, beside it, a photo.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_top( array $attributes ): string {
		$header = self::render_header( $attributes );
		$photo  = self::render_photo( $attributes );

		if ( '' === $header && '' === $photo ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__top%2$s">%3$s%4$s</div>',
			self::ROOT,
			'' !== $photo ? ' ' . self::ROOT . '__top--has-photo' : '',
			$header,
			$photo
		);
	}

	/**
	 * The heading of the block: a label, the title, a text and the average
	 * rating.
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
			$html .= sprintf(
				'<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>',
				self::get_heading_level( $heading ),
				self::ROOT,
				self::highlight( $title, self::clean_text( $heading['highlight'] ?? '' ) ),
				Words::get_style( $title )
			);
		}

		$description = Design::is_shown( $attributes, 'showDescription' ) ? self::clean_paragraph( $attributes['description'] ?? '' ) : '';

		if ( '' !== $description ) {
			$html .= sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, $description );
		}

		$html .= self::render_summary( (array) ( $attributes['summary'] ?? array() ) );

		return '' !== $html ? sprintf( '<div class="%1$s__header">%2$s</div>', self::ROOT, $html ) : '';
	}

	/**
	 * The title with the part the owner wants to stand out marked: the first
	 * place where those words are in the title, whatever their case. Words that
	 * are not in the title mark nothing.
	 *
	 * @param string $title     The title, as plain text.
	 * @param string $highlight The words to mark.
	 * @return string Escaped markup.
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
	 * The average rating: the score, its stars and a short text, such as the
	 * number of reviews. All of it is what the owner wrote.
	 *
	 * @param array $summary The element.
	 * @return string
	 */
	private static function render_summary( array $summary ): string {
		if ( ! self::is_on( $summary ) ) {
			return '';
		}

		$score = self::clean_text( $summary['score'] ?? '', self::MAX_SCORE );
		$text  = self::clean_text( $summary['text'] ?? '', self::MAX_SHORT_TEXT );
		$stars = self::get_stars( $summary['stars'] ?? 0 );

		if ( '' === $score && '' === $text && $stars <= 0 ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__summary">%2$s%3$s%4$s</div>',
			self::ROOT,
			'' !== $score ? sprintf( '<span class="%1$s__score">%2$s</span>', self::ROOT, esc_html( $score ) ) : '',
			$stars > 0 ? ProductMarkup::rating( $stars, self::ROOT ) : '',
			'' !== $text ? sprintf( '<span class="%1$s__summary-text">%2$s</span>', self::ROOT, esc_html( $text ) ) : ''
		);
	}

	/**
	 * A number of stars, from 0 to 5.
	 *
	 * @param mixed $value Stored value.
	 * @return float
	 */
	private static function get_stars( $value ): float {
		return is_numeric( $value ) ? min( 5, max( 0, round( (float) $value, 1 ) ) ) : 0.0;
	}

	/**
	 * The photo beside the heading: an image of the media library. Without a
	 * text alternative it is decoration.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Empty when the block has no photo, or the file is gone.
	 */
	private static function render_photo( array $attributes ): string {
		$image_id = absint( $attributes['imageId'] ?? 0 );

		if ( ! $image_id || ! Picture::is_image( $image_id ) ) {
			return '';
		}

		$image = Picture::get_image(
			$image_id,
			'large',
			false,
			array(
				'class'    => self::ROOT . '__photo',
				'alt'      => self::clean_text( $attributes['imageAlt'] ?? '' ),
				'sizes'    => '(max-width: 781px) 60vw, 480px',
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);

		return '' !== $image ? sprintf( '<div class="%1$s__media">%2$s</div>', self::ROOT, wp_kses( $image, ProductMarkup::get_allowed_html() ) ) : '';
	}

	/**
	 * The cards: a row that scrolls sideways, with the arrows and the dots the
	 * script of the visitor turns on, or, in the spotlight layout, a large card
	 * and the others under it.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $design     Normalized design attributes.
	 * @return array{html: string, count: int}
	 */
	private static function render_cards( array $attributes, array $design ): array {
		$verified = self::clean_text( $attributes['verifiedText'] ?? '', self::MAX_SHORT_TEXT );
		$verified = '' !== $verified ? $verified : __( 'Verified purchase', 'definitivo-commerce-studio' );
		$html     = '';
		$count    = 0;

		foreach ( (array) ( $attributes['cards'] ?? array() ) as $card ) {
			$drawn = is_array( $card ) ? self::render_card( $card, $verified ) : '';

			if ( '' === $drawn ) {
				continue;
			}

			$html .= $drawn;

			if ( ++$count >= self::MAX_CARDS ) {
				break;
			}
		}

		if ( '' === $html ) {
			return array(
				'html'  => '',
				'count' => 0,
			);
		}

		// In the spotlight layout the cards do not slide: all of them are in
		// view, the first one large.
		if ( 'spotlight' === $design['layout'] ) {
			return array(
				'html'  => sprintf( '<div class="%1$s__grid"><ul class="%1$s__track">%2$s</ul></div>', self::ROOT, $html ),
				'count' => $count,
			);
		}

		return array(
			'html'  => sprintf(
				'<div class="%1$s__carousel" role="group" aria-roledescription="%2$s" aria-label="%3$s" data-wpdefcs-testimonials data-page-label="%6$s"><ul class="%1$s__track" tabindex="0">%4$s</ul>%5$s</div>',
				self::ROOT,
				esc_attr__( 'carousel', 'definitivo-commerce-studio' ),
				esc_attr__( 'Testimonials', 'definitivo-commerce-studio' ),
				$html,
				self::render_controls( $design, $count ),
				/* translators: %d: number of a page of the carousel. */
				esc_attr__( 'Go to page %d', 'definitivo-commerce-studio' )
			),
			'count' => $count,
		);
	}

	/**
	 * The arrows and the dots of the row. They are hidden until the script of
	 * the visitor sees that the row has more cards than fit: without it the row
	 * is moved with a finger, a trackpad or the keyboard. The dots are the ones
	 * of the desktop, which the script redoes for the width of the screen.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $count  Cards drawn.
	 * @return string
	 */
	private static function render_controls( array $design, int $count ): string {
		if ( $count < 2 || ( ! $design['showArrows'] && ! $design['showDots'] ) ) {
			return '';
		}

		$arrow = static function ( string $side, string $label, string $path ): string {
			return sprintf(
				'<button type="button" class="%1$s__arrow %1$s__arrow--%2$s" aria-label="%3$s"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="%4$s"/></svg></button>',
				self::ROOT,
				$side,
				esc_attr( $label ),
				$path
			);
		};

		$dots = '';

		if ( $design['showDots'] ) {
			$pages = (int) ceil( $count / $design['visibleDesktop'] );

			for ( $page = 1; $page <= $pages; $page++ ) {
				$dots .= sprintf( '<span class="%1$s__dot%2$s"></span>', self::ROOT, 1 === $page ? ' is-current' : '' );
			}

			$dots = sprintf( '<div class="%1$s__dots">%2$s</div>', self::ROOT, $dots );
		}

		return sprintf(
			'<div class="%1$s__controls" hidden>%2$s%3$s%4$s</div>',
			self::ROOT,
			$design['showArrows'] ? $arrow( 'prev', __( 'Previous testimonials', 'definitivo-commerce-studio' ), 'm15 18-6-6 6-6' ) : '',
			$dots,
			$design['showArrows'] ? $arrow( 'next', __( 'Next testimonials', 'definitivo-commerce-studio' ), 'm9 18 6-6-6-6' ) : ''
		);
	}

	/**
	 * One card: who said it (a photo, the name, that the purchase is verified
	 * and the stars) and what was said.
	 *
	 * @param array  $card     The card.
	 * @param string $verified The words for a verified purchase.
	 * @return string Empty for a card with no quote.
	 */
	private static function render_card( array $card, string $verified ): string {
		$quote = self::clean_paragraph( $card['text'] ?? '' );

		if ( '' === $quote ) {
			return '';
		}

		$name  = self::clean_text( $card['name'] ?? '', self::MAX_SHORT_TEXT );
		$stars = self::get_stars( $card['rating'] ?? 0 );
		$who   = '';

		if ( '' !== $name ) {
			$who .= sprintf( '<span class="%1$s__name">%2$s</span>', self::ROOT, esc_html( $name ) );
		}

		if ( ! empty( $card['verified'] ) ) {
			$who .= sprintf(
				'<span class="%1$s__verified">%2$s<span>%3$s</span></span>',
				self::ROOT,
				Icons::render( 'badge-check', self::ROOT . '__verified-icon' ),
				esc_html( $verified )
			);
		}

		if ( $stars > 0 ) {
			$who .= ProductMarkup::rating( $stars, self::ROOT );
		}

		$avatar = self::render_avatar( $card, $name );
		$head   = '' !== $who || '' !== $avatar
			? sprintf( '<figcaption class="%1$s__person">%2$s<span class="%1$s__who">%3$s</span></figcaption>', self::ROOT, $avatar, $who )
			: '';

		return sprintf(
			'<li class="%1$s__card"><figure class="%1$s__figure">%2$s<blockquote class="%1$s__quote"><p>%3$s</p></blockquote></figure></li>',
			self::ROOT,
			$head,
			$quote
		);
	}

	/**
	 * The photo of who said it, or the first letter of the name in its place.
	 * It is decoration: the name is beside it.
	 *
	 * @param array  $card The card.
	 * @param string $name The name, as plain text.
	 * @return string
	 */
	private static function render_avatar( array $card, string $name ): string {
		$image_id = absint( $card['imageId'] ?? 0 );

		if ( $image_id && Picture::is_image( $image_id ) ) {
			$image = Picture::get_image(
				$image_id,
				'thumbnail',
				false,
				array(
					'class'    => self::ROOT . '__avatar',
					'alt'      => '',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);

			if ( '' !== $image ) {
				return wp_kses( $image, ProductMarkup::get_allowed_html() );
			}
		}

		return '' !== $name
			? sprintf( '<span class="%1$s__avatar %1$s__avatar--letter" aria-hidden="true">%2$s</span>', self::ROOT, esc_html( mb_strtoupper( mb_substr( $name, 0, 1 ) ) ) )
			: '';
	}

	/**
	 * The strip under the cards: short facts, each an icon, a title and a
	 * line.
	 *
	 * @param array $strip The element.
	 * @return string
	 */
	private static function render_strip( array $strip ): string {
		if ( ! self::is_on( $strip ) ) {
			return '';
		}

		$html  = '';
		$count = 0;

		foreach ( (array) ( $strip['items'] ?? array() ) as $item ) {
			$title = is_array( $item ) ? self::clean_text( $item['title'] ?? '', self::MAX_SHORT_TEXT ) : '';
			$text  = is_array( $item ) ? self::clean_text( $item['text'] ?? '', self::MAX_SHORT_TEXT ) : '';

			if ( '' === $title && '' === $text ) {
				continue;
			}

			$html .= sprintf(
				'<li class="%1$s__fact">%2$s<span class="%1$s__fact-text">%3$s%4$s</span></li>',
				self::ROOT,
				Icons::render( $item['icon'] ?? '', self::ROOT . '__fact-icon' ),
				'' !== $title ? sprintf( '<strong class="%1$s__fact-title">%2$s</strong>', self::ROOT, esc_html( $title ) ) : '',
				'' !== $text ? sprintf( '<span class="%1$s__fact-line">%2$s</span>', self::ROOT, esc_html( $text ) ) : ''
			);

			if ( ++$count >= self::MAX_FACTS ) {
				break;
			}
		}

		return '' !== $html ? sprintf( '<ul class="%1$s__strip %1$s__strip--%2$d">%3$s</ul>', self::ROOT, $count, $html ) : '';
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
