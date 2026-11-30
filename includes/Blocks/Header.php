<?php
/**
 * Server-side rendering for the Page Header block.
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
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductMarkup;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/header: the bar at the top of a landing page, with the
 * brand (a logo, or an icon and a name), the links to the sections of the
 * page and a button.
 *
 * It is a block of the content of the page, for a page whose template has no
 * header of the theme. A link with no text or no address is left out, and a
 * block with nothing at all is not there.
 *
 * On a wide block the links are in the bar. On a narrow one they are in a
 * menu that a button opens, which is a disclosure of the browser (details and
 * summary), so it opens with no script; the script of the visitor only closes
 * it when a link is followed, when Escape is pressed and on a press outside.
 * The bar may stay at the top while the page scrolls.
 */
final class Header {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/header';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-header';

	/**
	 * The elements with a font of their own: the attribute and the name of the
	 * element in the classes and the variables.
	 */
	const FONTS = array( 'brandFont' => 'brand' );

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'menuAlign' => array( 'center', 'start', 'end' ),
	);

	/**
	 * What is shown unless the block turns it off, and what is off unless it
	 * turns it on.
	 */
	const SWITCHES     = array( 'showLine', 'smoothScroll' );
	const SWITCHES_OFF = array( 'sticky' );

	/**
	 * The sizes of each element: attribute => [ CSS variable, preset type ].
	 * Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'brandSize'    => array( '--wpdefcs-header-brand-size', 'font-size' ),
		'logoHeight'   => array( '--wpdefcs-header-logo-height', '' ),
		'linkSize'     => array( '--wpdefcs-header-link-size', 'font-size' ),
		'buttonSize'   => array( '--wpdefcs-header-button-size', 'font-size' ),
		'buttonRadius' => array( '--wpdefcs-header-button-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'           => '--wpdefcs-header-accent',
		'surfaceColor'          => '--wpdefcs-header-surface',
		'inkColor'              => '--wpdefcs-header-ink',
		// The colors of each element, which win over the three above.
		'brandColor'            => '--wpdefcs-header-brand-color',
		'brandIconColor'        => '--wpdefcs-header-brand-icon-color',
		'linkColor'             => '--wpdefcs-header-link-color',
		'linkHoverColor'        => '--wpdefcs-header-link-hover-color',
		'buttonTextColor'       => '--wpdefcs-header-button-color',
		'buttonBackgroundColor' => '--wpdefcs-header-button-bg',
	);

	/**
	 * The most links a bar has.
	 */
	const MAX_LINKS = 6;

	/**
	 * Longest text of each element, in characters.
	 */
	const MAX_SHORT_TEXT = 60;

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
		$brand      = self::render_brand( (array) ( $attributes['brand'] ?? array() ) );
		$links      = self::get_links( $attributes );
		$button     = self::render_button( (array) ( $attributes['button'] ?? array() ) );

		// Nothing written: visitors get nothing, and the editor is told where
		// the content goes.
		if ( '' === $brand && array() === $links && '' === $button ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html__( 'Write the brand, the links and the button of this bar in the settings sidebar.', 'definitivo-commerce-studio' )
				)
				: '';
		}

		$root  = self::ROOT;
		$label = __( 'Page sections', 'definitivo-commerce-studio' );
		$nav   = array() !== $links
			? sprintf(
				'<nav class="%1$s__nav" aria-label="%2$s">%3$s</nav>',
				$root,
				esc_attr( $label ),
				self::render_links( $links )
			)
			: '';

		// The same links, in the menu of a narrow bar: a disclosure the
		// browser opens. Only one of the two is shown at a time.
		$menu = array() !== $links
			? sprintf(
				'<details class="%1$s__menu"><summary class="%1$s__menu-toggle"><span class="%1$s__reader">%2$s</span><span class="%1$s__menu-icon" aria-hidden="true"></span></summary><nav class="%1$s__menu-nav" aria-label="%3$s">%4$s</nav></details>',
				$root,
				esc_html__( 'Menu', 'definitivo-commerce-studio' ),
				esc_attr( $label ),
				self::render_links( $links )
			)
			: '';

		// The root is the room of the block (always full by its alignment); the
		// panel is the bar as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<header %1$s><div class="%2$s__panel">%7$s<div class="%2$s__shell">%3$s%4$s%5$s%6$s</div></div></header>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			$root,
			$brand,
			$nav,
			$button,
			$menu,
			Backdrop::render( $attributes, $root )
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
			Design::switches( $attributes, self::SWITCHES, true ),
			Design::switches( $attributes, self::SWITCHES_OFF, false ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		$design['colorScheme']  = Scheme::get( $attributes );
		$design['backdrop']     = Backdrop::get_variables( $attributes );
		$design['spacing']      = Spacing::get_variables( $attributes, self::ROOT );
		$design['fonts']        = Fonts::get( $attributes, self::FONTS );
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
	 * The links that have a text and an address, in order.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{text: string, url: string}>
	 */
	public static function get_links( array $attributes ): array {
		$links = array();

		foreach ( (array) ( $attributes['links'] ?? array() ) as $link ) {
			$text = is_array( $link ) ? self::clean_text( $link['text'] ?? '' ) : '';
			$url  = is_array( $link ) ? esc_url( trim( (string) ( $link['url'] ?? '' ) ) ) : '';

			if ( '' === $text || '' === $url ) {
				continue;
			}

			$links[] = array(
				'text' => $text,
				'url'  => $url,
			);

			if ( count( $links ) >= self::MAX_LINKS ) {
				break;
			}
		}

		return $links;
	}

	/**
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'menu-' . $design['menuAlign'],
		);

		// The size and the corners of the button are the theme's until chosen.
		$flags = array(
			'sticky'            => $design['sticky'],
			'has-line'          => $design['showLine'],
			'smooth'            => $design['smoothScroll'],
			'has-backdrop'      => $design['hasBackdrop'],
			'scheme-dark'       => Scheme::is_dark( $design ),
			'block-capped'      => $design['blockWidth'] > 0,
			'block-rounded'     => 0 === $design['blockWidth'] && $design['blockRadius'] > 0,
			'content-capped'    => $design['contentWidth'] > 0,
			'has-button-size'   => '' !== $design['buttonSize'],
			'has-button-radius' => '' !== $design['buttonRadius'],
		);

		foreach ( $flags as $name => $is_on ) {
			if ( $is_on ) {
				$classes[] = $modifier . $name;
			}
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes and its widths.
	 *
	 * The accent, the background and the text are the theme's, or the ones of
	 * the scheme, until others are chosen. The text over the accent (the
	 * button) is white or near black, whichever reads better on it.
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
		$accent    = '' !== $design['accentColor'] ? $design['accentColor'] : Scheme::get_accent( $design );

		$variables['--wpdefcs-header-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-header-ink'] = $theme['ink'];
		}

		$variables['--wpdefcs-header-accent']    = $accent;
		$variables['--wpdefcs-header-on-accent'] = About::get_on_accent( '' !== $design['buttonBackgroundColor'] ? $design['buttonBackgroundColor'] : $accent );

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-header-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-header-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-header-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-header-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * The brand: a logo of the media library, or an icon and a name, as a
	 * link to the address the block says or, without one, to the home of the
	 * site.
	 *
	 * @param array $brand The element.
	 * @return string Empty when it has no logo and no name.
	 */
	private static function render_brand( array $brand ): string {
		$text     = self::clean_text( $brand['text'] ?? '' );
		$image_id = absint( $brand['imageId'] ?? 0 );
		$logo     = '';

		if ( $image_id && Picture::is_image( $image_id ) ) {
			// The logo says the name when the name is not written beside it.
			$logo = wp_kses(
				Picture::get_image(
					$image_id,
					'medium',
					false,
					array(
						'class'    => self::ROOT . '__logo',
						'alt'      => '' !== $text ? '' : self::clean_text( $brand['imageAlt'] ?? '' ),
						'loading'  => 'eager',
						'decoding' => 'async',
					)
				),
				ProductMarkup::get_allowed_html()
			);
		}

		if ( '' === $logo && '' === $text ) {
			return '';
		}

		$url = esc_url( trim( (string) ( $brand['url'] ?? '' ) ) );

		return sprintf(
			'<a class="%1$s__brand" href="%2$s"%3$s>%4$s%5$s</a>',
			self::ROOT,
			'' !== $url ? $url : esc_url( home_url( '/' ) ),
			// A logo with no name and no text of its own: the link is named
			// after the site.
			'' === $text && '' !== $logo && ! preg_match( '/\salt="[^"]+"/', $logo ) ? ' aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . '"' : '',
			'' !== $logo ? $logo : Icons::render( $brand['icon'] ?? '', self::ROOT . '__brand-icon' ),
			'' !== $text ? sprintf( '<span class="%1$s__brand-text">%2$s</span>', self::ROOT, esc_html( $text ) ) : ''
		);
	}

	/**
	 * A list of the links.
	 *
	 * @param array $links The links drawn.
	 * @return string
	 */
	private static function render_links( array $links ): string {
		$items = '';

		foreach ( $links as $link ) {
			$items .= sprintf(
				'<li class="%1$s__item"><a class="%1$s__link" href="%2$s">%3$s</a></li>',
				self::ROOT,
				$link['url'],
				esc_html( $link['text'] )
			);
		}

		return sprintf( '<ul class="%1$s__links">%2$s</ul>', self::ROOT, $items );
	}

	/**
	 * The button of the bar: a link with the markup of the core Button block,
	 * so the theme gives it its shape and type.
	 *
	 * @param array $button The element.
	 * @return string Empty when it is off, or has no text or no address.
	 */
	private static function render_button( array $button ): string {
		$text = self::clean_text( $button['text'] ?? '' );
		$url  = esc_url( trim( is_string( $button['url'] ?? null ) ? $button['url'] : '' ) );

		if ( ( isset( $button['show'] ) && ! $button['show'] ) || '' === $text || '' === $url ) {
			return '';
		}

		return sprintf(
			'<div class="wp-block-button %1$s__action"><a class="wp-block-button__link wp-element-button %1$s__button" href="%2$s"%3$s>%4$s<span>%5$s</span></a></div>',
			self::ROOT,
			$url,
			! empty( $button['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : '',
			Icons::render( $button['icon'] ?? '', self::ROOT . '__button-icon' ),
			esc_html( $text )
		);
	}

	/**
	 * Plain text from a stored value: no markup and no line breaks, and not
	 * longer than a short text is.
	 *
	 * @param mixed $value Stored value.
	 * @return string
	 */
	private static function clean_text( $value ): string {
		return mb_substr( trim( sanitize_text_field( is_string( $value ) ? $value : '' ) ), 0, self::MAX_SHORT_TEXT );
	}
}
