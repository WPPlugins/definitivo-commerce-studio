<?php
/**
 * Server-side rendering for the FAQ block.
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
use WPDef\CommerceStudio\ProductContent;
use WPDef\CommerceStudio\ProductMarkup;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/faq: a heading (a label, a title and a text) with a photo
 * beside it, the questions buyers ask, each with its answer, in one or two
 * columns, and a strip of short facts under them.
 *
 * Everything is written in the sidebar. A question with no answer (or an
 * answer with no question) is left out, and a block with nothing at all is
 * not there.
 *
 * Each question is a disclosure of the browser (details and summary): it
 * opens and closes with a click, a tap or the keyboard, says whether it is
 * open to a screen reader, and its answer is found by the search of the page,
 * all with no script. The block may ask the browser to keep one question open
 * at a time.
 *
 * The questions are also told to search engines, as structured data
 * (schema.org FAQPage, in JSON-LD), unless the block turns it off. A page has
 * one such list: the questions of every FAQ block of the page go in it, and
 * it is printed once, at the end of the page.
 */
final class Faq {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/faq';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-faq';

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'columns' => array( '2', '1' ),
	);

	/**
	 * What is off unless the block turns it on.
	 */
	const SWITCHES_OFF = array( 'oneOpen' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'start' ),
		'titleAlign'       => array( 'title', 'start' ),
		'descriptionAlign' => array( 'description', 'start' ),
		'stripAlign'       => array( 'strip', 'start' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The element that may have a font of its own: the name its class has by
	 * the attribute that keeps the slug of the font.
	 */
	const FONTS = array( 'titleFont' => 'title' );

	/**
	 * The weights of the title; none is the one of the block.
	 */
	const TITLE_WEIGHTS = array( '', '400', '500', '600', '700', '800', '900' );

	/**
	 * The sizes of each element (its text, its corners when it is a box, and
	 * the space between the questions): attribute => [ CSS variable, preset
	 * type ]. Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-faq-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-faq-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-faq-description-size', 'font-size' ),
		'questionSize'    => array( '--wpdefcs-faq-question-size', 'font-size' ),
		'answerSize'      => array( '--wpdefcs-faq-answer-size', 'font-size' ),
		'stripSize'       => array( '--wpdefcs-faq-strip-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-faq-label-radius', 'border-radius' ),
		'itemRadius'      => array( '--wpdefcs-faq-item-radius', 'border-radius' ),
		'stripRadius'     => array( '--wpdefcs-faq-strip-radius', 'border-radius' ),
		'itemGap'         => array( '--wpdefcs-faq-gap', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'          => '--wpdefcs-faq-accent',
		'surfaceColor'         => '--wpdefcs-faq-surface',
		'inkColor'             => '--wpdefcs-faq-ink',
		// The colors of each element, which win over the three above.
		'labelColor'           => '--wpdefcs-faq-label-color',
		'labelBackgroundColor' => '--wpdefcs-faq-label-bg',
		'titleColor'           => '--wpdefcs-faq-title-color',
		'highlightColor'       => '--wpdefcs-faq-highlight-color',
		'descriptionColor'     => '--wpdefcs-faq-description-color',
		'itemBackgroundColor'  => '--wpdefcs-faq-item-bg',
		'questionColor'        => '--wpdefcs-faq-question-color',
		'answerColor'          => '--wpdefcs-faq-answer-color',
		'toggleColor'          => '--wpdefcs-faq-toggle-color',
		'stripBackgroundColor' => '--wpdefcs-faq-strip-bg',
		'stripIconColor'       => '--wpdefcs-faq-strip-icon-color',
		'stripTitleColor'      => '--wpdefcs-faq-strip-title-color',
		'stripTextColor'       => '--wpdefcs-faq-strip-text-color',
	);

	/**
	 * The most questions and the most facts a block shows.
	 */
	const MAX_ITEMS = 20;
	const MAX_FACTS = 4;

	/**
	 * Longest text of each short element, in characters. The title, the
	 * questions and the answers are not cut.
	 */
	const MAX_SHORT_TEXT = 120;

	/**
	 * The questions of the page that are told to search engines, as they are
	 * drawn: [ question, answer ].
	 *
	 * @var array<int, array{0: string, 1: string}>
	 */
	private static $told = array();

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
		$top        = self::render_top( $attributes );
		$items      = self::get_items( $attributes );
		$list       = self::render_list( $items, $design );
		$strip      = self::render_strip( (array) ( $attributes['strip'] ?? array() ) );

		// The questions of a product that has none, or of no product: visitors
		// get nothing, and the editor is told where they are written.
		if ( ProductSource::is_on( $attributes ) && array() === $items ) {
			return $is_preview
				? self::render_notice( ProductSource::get_notice( $attributes, __( 'This product has no questions yet. Write them in the Commerce Studio tab of the product, in the store.', 'definitivo-commerce-studio' ) ) )
				: '';
		}

		// Nothing written: visitors get nothing, and the editor is told where
		// the content goes.
		if ( '' === $top && '' === $list && '' === $strip ) {
			return $is_preview
				? self::render_notice( __( 'Write the title, the questions and the answers of this block in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		// The questions are told to search engines on the site, not in the
		// preview of the editor.
		if ( ! $is_preview && ( ! isset( $attributes['structuredData'] ) || $attributes['structuredData'] ) ) {
			self::tell( $items );
		}

		// A heading with no question yet: the editor says what is missing.
		if ( '' === $list && $is_preview ) {
			$list = self::render_notice( __( 'Write the questions and their answers in the settings sidebar.', 'definitivo-commerce-studio' ) );
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%6$s<div class="%2$s__shell">%3$s%4$s%5$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, count( $items ) ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			self::ROOT,
			$top,
			$list,
			$strip,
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
	 * Keeps the questions of a block to be told to search engines at the end
	 * of the page, each question once.
	 *
	 * @param array $items The questions drawn (get_items()).
	 */
	private static function tell( array $items ): void {
		foreach ( $items as $item ) {
			self::$told[ $item['question'] ] = array( $item['question'], $item['text'] );
		}

		if ( array() !== self::$told && ! has_action( 'wp_footer', array( self::class, 'print_structured_data' ) ) ) {
			add_action( 'wp_footer', array( self::class, 'print_structured_data' ) );
		}
	}

	/**
	 * The questions of the page as structured data: a schema.org FAQPage,
	 * with each question and its answer. The answer is plain text, with its
	 * line breaks as "<br>", which is markup search engines accept in it.
	 *
	 * @return array Empty when the page told no question.
	 */
	public static function get_structured_data(): array {
		if ( array() === self::$told ) {
			return array();
		}

		$questions = array();

		foreach ( self::$told as list( $question, $answer ) ) {
			$questions[] = array(
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => str_replace( "\n", '<br>', $answer ),
				),
			);
		}

		return array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $questions,
		);
	}

	/**
	 * Prints the structured data of the page, once, and forgets the
	 * questions. The JSON has no character that could end the script.
	 */
	public static function print_structured_data(): void {
		$data = self::get_structured_data();

		self::$told = array();

		if ( array() === $data ) {
			return;
		}

		wp_print_inline_script_tag(
			(string) wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ),
			array(
				'type'  => 'application/ld+json',
				'class' => self::ROOT . '-structured-data',
			)
		);
	}

	/**
	 * The questions that have an answer, in order: the question, the answer
	 * as escaped markup (to be drawn) and as plain text. They are the ones
	 * written in the block, or the ones a product keeps in its data
	 * (ProductContent), the first of which starts open.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{question: string, answer: string, text: string, open: bool}>
	 */
	public static function get_items( array $attributes ): array {
		$items  = array();
		$source = (array) ( $attributes['items'] ?? array() );

		if ( ProductSource::is_on( $attributes ) ) {
			$product = ProductSource::get_product( $attributes );
			$source  = $product ? ProductContent::get_questions( $product->get_id() ) : array();

			if ( isset( $source[0] ) ) {
				$source[0]['open'] = true;
			}
		}

		foreach ( $source as $item ) {
			$question = is_array( $item ) ? self::clean_text( $item['question'] ?? '' ) : '';
			$answer   = is_array( $item ) ? self::clean_paragraph( $item['answer'] ?? '' ) : '';

			if ( '' === $question || '' === $answer ) {
				continue;
			}

			$items[] = array(
				'question' => $question,
				'answer'   => $answer,
				'text'     => trim( sanitize_textarea_field( (string) $item['answer'] ) ),
				'open'     => ! empty( $item['open'] ),
			);

			if ( count( $items ) >= self::MAX_ITEMS ) {
				break;
			}
		}

		return $items;
	}

	/**
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $count  Questions drawn.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $count ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'columns-' . ( $count > 1 ? $design['columns'] : '1' ),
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

		if ( '' !== $design['titleWeight'] ) {
			$classes[] = $modifier . 'has-title-weight';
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
		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );
		$theme     = Scheme::get_theme( $design );

		if ( '' !== $design['titleWeight'] ) {
			$variables['--wpdefcs-faq-title-weight'] = $design['titleWeight'];
		}

		$variables['--wpdefcs-faq-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-faq-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-faq-accent'] = Scheme::get_accent( $design );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-faq-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-faq-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-faq-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-faq-content-width'] = $design['contentWidth'] . 'px';
		}

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * The top of the block: the heading and, beside it, the photo.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_top( array $attributes ): string {
		$header = self::render_header( $attributes );
		// The photo is beside the heading: its place is drawn for a block that
		// has a heading and no photo yet, never for a block with nothing.
		$photo = self::render_photo( $attributes, '' !== $header );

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
	 * The photo beside the heading: an image of the media library. Without a
	 * text alternative it is decoration.
	 *
	 * @param array $attributes Block attributes.
	 * @param bool  $has_place  Whether a block with no photo draws its place.
	 * @return string Empty when the photo is turned off, or there is none and
	 *                its place is not drawn.
	 */
	private static function render_photo( array $attributes, bool $has_place ): string {
		if ( ! Placeholder::is_on( $attributes ) ) {
			return '';
		}

		$image_id = absint( $attributes['imageId'] ?? 0 );

		// No photo yet: the drawing that stands for it, in its place.
		if ( ! $image_id || ! Picture::is_image( $image_id ) ) {
			return $has_place ? sprintf( '<div class="%1$s__media">%2$s</div>', self::ROOT, Placeholder::render( self::ROOT . '__photo' ) ) : '';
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
	 * The questions: one column, or two with the first half in the first, so
	 * that a question that opens moves only the ones under it.
	 *
	 * @param array $items  The questions drawn.
	 * @param array $design Normalized design attributes.
	 * @return string Empty when there is no question.
	 */
	private static function render_list( array $items, array $design ): string {
		$count = count( $items );

		if ( 0 === $count ) {
			return '';
		}

		// The questions of a block that keeps one open at a time have the same
		// name, which is how the browser knows they go together.
		$group   = $design['oneOpen'] ? wp_unique_id( self::ROOT . '-' ) : '';
		$is_open = false;
		$columns = '2' === $design['columns'] && $count > 1
			? array_chunk( $items, (int) ceil( $count / 2 ) )
			: array( $items );
		$html    = '';

		foreach ( $columns as $column ) {
			$questions = '';

			foreach ( $column as $item ) {
				// With one open at a time, only the first that asks to start
				// open does.
				$starts_open = $item['open'] && ! ( '' !== $group && $is_open );
				$is_open     = $is_open || $starts_open;

				$questions .= sprintf(
					'<details class="%1$s__item"%2$s%3$s><summary class="%1$s__question"><span class="%1$s__question-text">%4$s</span><span class="%1$s__toggle" aria-hidden="true"></span></summary><div class="%1$s__answer"><p>%5$s</p></div></details>',
					self::ROOT,
					'' !== $group ? ' name="' . esc_attr( $group ) . '"' : '',
					$starts_open ? ' open' : '',
					esc_html( $item['question'] ),
					$item['answer']
				);
			}

			$html .= sprintf( '<div class="%1$s__column">%2$s</div>', self::ROOT, $questions );
		}

		return sprintf( '<div class="%1$s__list">%2$s</div>', self::ROOT, $html );
	}

	/**
	 * The strip under the questions: short facts, each an icon, a title and a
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
