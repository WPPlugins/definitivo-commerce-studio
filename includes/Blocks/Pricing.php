<?php
/**
 * Server-side rendering for the Pricing Table block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\Design\Spacing;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\Icons;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/pricing: a heading (a label, a title and a text) over the
 * plans of what is sold, side by side. Each plan is a card with its name, its
 * price, what the price is for, a text, the list of what it has, a button and
 * a note; one of the plans may be the featured one, drawn over a dark color.
 *
 * Everything it says is written in the sidebar: it reads no product and no
 * price of the store. An element with nothing to say is not drawn, a plan
 * with nothing is left out, and a block with nothing at all is not there. The
 * page is the same for every visitor, and no script runs.
 */
final class Pricing {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/pricing';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-pricing';

	/**
	 * The elements with a font of their own: the attribute and the name of the
	 * element in the classes and the variables.
	 */
	const FONTS = array( 'titleFont' => 'title' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'center' ),
		'titleAlign'       => array( 'title', 'center' ),
		'descriptionAlign' => array( 'description', 'center' ),
		'planAlign'        => array( 'plan', 'start' ),
		'buttonAlign'      => array( 'button', 'center' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The sizes of each element (its text, its corners when it is a box, and
	 * the space between the plans): attribute => [ CSS variable, preset type ].
	 * Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-pricing-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-pricing-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-pricing-description-size', 'font-size' ),
		'planNameSize'    => array( '--wpdefcs-pricing-name-size', 'font-size' ),
		'priceSize'       => array( '--wpdefcs-pricing-price-size', 'font-size' ),
		'planTextSize'    => array( '--wpdefcs-pricing-text-size', 'font-size' ),
		'featureSize'     => array( '--wpdefcs-pricing-feature-size', 'font-size' ),
		'badgeSize'       => array( '--wpdefcs-pricing-badge-size', 'font-size' ),
		'buttonSize'      => array( '--wpdefcs-pricing-button-size', 'font-size' ),
		'noteSize'        => array( '--wpdefcs-pricing-note-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-pricing-label-radius', 'border-radius' ),
		'planRadius'      => array( '--wpdefcs-pricing-plan-radius', 'border-radius' ),
		'badgeRadius'     => array( '--wpdefcs-pricing-badge-radius', 'border-radius' ),
		'buttonRadius'    => array( '--wpdefcs-pricing-button-radius', 'border-radius' ),
		'planGap'         => array( '--wpdefcs-pricing-gap', 'spacing' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'                => '--wpdefcs-pricing-accent',
		'surfaceColor'               => '--wpdefcs-pricing-surface',
		'inkColor'                   => '--wpdefcs-pricing-ink',
		// The colors of each element, which win over the three above.
		'labelColor'                 => '--wpdefcs-pricing-label-color',
		'labelBackgroundColor'       => '--wpdefcs-pricing-label-bg',
		'titleColor'                 => '--wpdefcs-pricing-title-color',
		'highlightColor'             => '--wpdefcs-pricing-highlight-color',
		'descriptionColor'           => '--wpdefcs-pricing-description-color',
		'planBackgroundColor'        => '--wpdefcs-pricing-plan-bg',
		'planLineColor'              => '--wpdefcs-pricing-plan-line',
		'featuredBackgroundColor'    => '--wpdefcs-pricing-featured-bg',
		'featuredBackgroundEndColor' => '--wpdefcs-pricing-featured-bg-end',
		'featuredTextColor'          => '--wpdefcs-pricing-featured-ink',
		'planNameColor'              => '--wpdefcs-pricing-name-color',
		'priceColor'                 => '--wpdefcs-pricing-price-color',
		'planTextColor'              => '--wpdefcs-pricing-text-color',
		'featureColor'               => '--wpdefcs-pricing-feature-color',
		'markColor'                  => '--wpdefcs-pricing-mark-color',
		'badgeColor'                 => '--wpdefcs-pricing-badge-color',
		'badgeBackgroundColor'       => '--wpdefcs-pricing-badge-bg',
		'buttonTextColor'            => '--wpdefcs-pricing-button-color',
		'buttonBackgroundColor'      => '--wpdefcs-pricing-button-bg',
		'noteColor'                  => '--wpdefcs-pricing-note-color',
	);

	/**
	 * The most plans a block shows, and the most lines the list of a plan has.
	 */
	const MAX_PLANS    = 4;
	const MAX_FEATURES = 20;

	/**
	 * Longest text of each short element, in characters. The texts of more
	 * than one line are not cut.
	 */
	const MAX_SHORT_TEXT = 120;
	const MAX_PRICE      = 24;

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
		$heading    = (array) ( $attributes['heading'] ?? array() );
		$level      = absint( $heading['level'] ?? 2 );
		$level      = $level >= 1 && $level <= 6 ? $level : 2;
		$header     = self::render_header( $attributes, $level );
		$plans      = self::render_plans( (array) ( $attributes['plans'] ?? array() ), min( 6, $level + 1 ) );

		// Nothing written and no plan: visitors get nothing, and the editor is
		// told where the content goes.
		if ( '' === $header && '' === $plans['html'] ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html__( 'Write the content of this block in the settings sidebar: the title, the text and the plans.', 'definitivo-commerce-studio' )
				)
				: '';
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%5$s<div class="%2$s__shell">%3$s%4$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, $plans['count'], $plans['featured'] ),
					'style' => self::get_wrapper_style( $design, $plans['count'] ),
				)
			),
			self::ROOT,
			$header,
			$plans['html'],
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
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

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
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design   Normalized design attributes.
	 * @param int   $count    Plans drawn.
	 * @param bool  $featured Whether one of them is the featured plan.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $count, bool $featured ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'plans-' . $count,
		);

		// Beside a featured plan the button of the others is an outline,
		// unless a color was chosen to fill the buttons.
		if ( $featured ) {
			$classes[] = $modifier . 'has-featured';
		}

		if ( '' !== $design['buttonBackgroundColor'] ) {
			$classes[] = $modifier . 'has-button-fill';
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

		// The size and the corners of the button are the theme's until chosen.
		foreach ( array( 'buttonSize', 'buttonRadius' ) as $name ) {
			if ( '' !== $design[ $name ] ) {
				$classes[] = $modifier . 'has-' . strtolower( preg_replace( '/([a-z])([A-Z])/', '$1-$2', $name ) );
			}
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
	 * button, the badge) is white or near black, whichever reads better on it.
	 *
	 * @param array $design Normalized design attributes.
	 * @param int   $count  Plans drawn.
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

		$variables['--wpdefcs-pricing-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-pricing-ink'] = $theme['ink'];
		}

		$variables['--wpdefcs-pricing-accent']    = $accent;
		$variables['--wpdefcs-pricing-on-accent'] = About::get_on_accent( $accent );
		$variables['--wpdefcs-pricing-columns']   = (string) max( 1, $count );

		// The text over a background chosen for the button or for the badge,
		// when no text color was chosen for it.
		if ( '' !== $design['buttonBackgroundColor'] ) {
			$variables['--wpdefcs-pricing-on-button'] = About::get_on_accent( $design['buttonBackgroundColor'] );
		}

		if ( '' !== $design['badgeBackgroundColor'] ) {
			$variables['--wpdefcs-pricing-on-badge'] = About::get_on_accent( $design['badgeBackgroundColor'] );
		}

		// The text of the featured plan, over the color chosen for it.
		if ( '' !== $design['featuredBackgroundColor'] && '' === $design['featuredTextColor'] ) {
			$variables['--wpdefcs-pricing-featured-ink'] = About::get_on_accent( $design['featuredBackgroundColor'] );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-pricing-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-pricing-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-pricing-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-pricing-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * The heading of the block: a label, the title and a text.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $level      Level of the title.
	 * @return string
	 */
	private static function render_header( array $attributes, int $level ): string {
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
			$html .= sprintf(
				'<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>',
				$level,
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
	 * The plans, as a list.
	 *
	 * @param array $plans The plans of the block.
	 * @param int   $level Level of the name of a plan: one below the title.
	 * @return array{html: string, count: int, featured: bool}
	 */
	private static function render_plans( array $plans, int $level ): array {
		$html     = '';
		$count    = 0;
		$featured = false;

		foreach ( $plans as $plan ) {
			$drawn = is_array( $plan ) ? self::render_plan( $plan, $level ) : '';

			if ( '' === $drawn ) {
				continue;
			}

			$html    .= $drawn;
			$featured = $featured || ! empty( $plan['featured'] );

			if ( ++$count >= self::MAX_PLANS ) {
				break;
			}
		}

		return array(
			'html'     => '' !== $html ? sprintf( '<ul class="%1$s__plans">%2$s</ul>', self::ROOT, $html ) : '',
			'count'    => $count,
			'featured' => $featured,
		);
	}

	/**
	 * One plan: a badge, its name, the price beside what the price is for, a
	 * text, the list of what the plan has, the button and a note.
	 *
	 * @param array $plan  The plan.
	 * @param int   $level Level of the name of the plan.
	 * @return string Empty for a plan with nothing to show.
	 */
	private static function render_plan( array $plan, int $level ): string {
		$badge    = self::clean_text( $plan['badge'] ?? '', self::MAX_SHORT_TEXT );
		$name     = self::clean_text( $plan['name'] ?? '', self::MAX_SHORT_TEXT );
		$price    = self::clean_text( $plan['price'] ?? '', self::MAX_PRICE );
		$period   = self::clean_paragraph( $plan['period'] ?? '' );
		$text     = self::clean_paragraph( $plan['text'] ?? '' );
		$features = self::render_features( $plan['features'] ?? '' );
		$button   = self::render_button( (array) ( $plan['button'] ?? array() ) );
		$note     = self::clean_text( $plan['note'] ?? '', self::MAX_SHORT_TEXT );

		if ( '' === $name && '' === $price && '' === $period && '' === $text && '' === $features && '' === $button ) {
			return '';
		}

		$html = '';

		if ( '' !== $badge ) {
			$html .= sprintf( '<p class="%1$s__badge">%2$s</p>', self::ROOT, esc_html( $badge ) );
		}

		if ( '' !== $name ) {
			$html .= sprintf( '<h%1$d class="%2$s__name">%3$s</h%1$d>', $level, self::ROOT, esc_html( $name ) );
		}

		if ( '' !== $price || '' !== $period ) {
			$html .= sprintf(
				'<div class="%1$s__cost">%2$s%3$s</div>',
				self::ROOT,
				'' !== $price ? sprintf( '<p class="%1$s__price">%2$s</p>', self::ROOT, esc_html( $price ) ) : '',
				'' !== $period ? sprintf( '<p class="%1$s__period">%2$s</p>', self::ROOT, $period ) : ''
			);
		}

		if ( '' !== $text ) {
			$html .= sprintf( '<p class="%1$s__text">%2$s</p>', self::ROOT, $text );
		}

		$html .= $features . $button;

		if ( '' !== $note ) {
			$html .= sprintf( '<p class="%1$s__note">%2$s</p>', self::ROOT, esc_html( $note ) );
		}

		return sprintf(
			'<li class="%1$s__plan%2$s">%3$s</li>',
			self::ROOT,
			! empty( $plan['featured'] ) ? ' ' . self::ROOT . '__plan--featured' : '',
			$html
		);
	}

	/**
	 * What a plan has, one line each, as it is written in the sidebar: a line
	 * that starts with a hyphen is something the plan does not have.
	 *
	 * @param mixed $value The lines, as one text.
	 * @return array<int, array{text: string, has: bool}>
	 */
	public static function get_features( $value ): array {
		$features = array();
		$lines    = is_string( $value ) ? preg_split( '/\R/u', $value ) : array();

		foreach ( is_array( $lines ) ? $lines : array() as $line ) {
			$line = self::clean_text( $line );
			$has  = ! preg_match( '/^[\-\x{2010}-\x{2014}]\s*/u', $line, $mark );
			$line = $has ? $line : trim( mb_substr( $line, mb_strlen( $mark[0] ) ) );

			if ( '' === $line ) {
				continue;
			}

			$features[] = array(
				'text' => $line,
				'has'  => $has,
			);

			if ( count( $features ) >= self::MAX_FEATURES ) {
				break;
			}
		}

		return $features;
	}

	/**
	 * The list of what a plan has: a mark and a text for each line. What the
	 * plan does not have is said in words to who does not see the mark.
	 *
	 * @param mixed $value The lines, as one text.
	 * @return string Empty for a plan with no list.
	 */
	private static function render_features( $value ): string {
		$html = '';

		foreach ( self::get_features( $value ) as $feature ) {
			$html .= sprintf(
				'<li class="%1$s__feature%2$s">%3$s<span>%4$s%5$s</span></li>',
				self::ROOT,
				$feature['has'] ? '' : ' ' . self::ROOT . '__feature--off',
				Icons::render( $feature['has'] ? 'check' : 'x', self::ROOT . '__mark' ),
				$feature['has'] ? '' : sprintf( '<span class="%1$s__reader">%2$s </span>', self::ROOT, esc_html__( 'Not included:', 'definitivo-commerce-studio' ) ),
				esc_html( $feature['text'] )
			);
		}

		return '' !== $html ? sprintf( '<ul class="%1$s__features">%2$s</ul>', self::ROOT, $html ) : '';
	}

	/**
	 * The button of a plan: a link with the markup of the core Button block,
	 * so the theme gives it its shape. Without a text or an address it is not
	 * drawn.
	 *
	 * @param array $button The element.
	 * @return string
	 */
	private static function render_button( array $button ): string {
		$text = self::clean_text( $button['text'] ?? '', self::MAX_SHORT_TEXT );
		$url  = esc_url( is_string( $button['url'] ?? null ) ? trim( $button['url'] ) : '' );

		if ( '' === $text || '' === $url ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__actions"><div class="wp-block-button %1$s__action"><a class="wp-block-button__link wp-element-button %1$s__button" href="%2$s"%3$s><span>%4$s</span>%5$s</a></div></div>',
			self::ROOT,
			$url,
			! empty( $button['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : '',
			esc_html( $text ),
			Icons::render( $button['icon'] ?? '', self::ROOT . '__button-icon' )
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
