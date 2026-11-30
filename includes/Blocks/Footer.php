<?php
/**
 * Server-side rendering for the Page Footer block.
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
 * Renders wpdefcs/footer: the end of a landing page. The brand with a text
 * and a form to leave an email, columns of links, the ways to reach the
 * store, a strip of short facts and a last line with the rights, the ways to
 * pay, a seal and the social networks.
 *
 * It is a block of the content of the page, for a page whose template has no
 * footer of the theme. Each part is left out when it has nothing to show, and
 * a block with nothing at all is not there.
 *
 * The form sends the email to the address the owner gives (the one of the
 * service that keeps the list); the plugin keeps nothing. Without an address
 * there is no form. Nothing here needs a script.
 */
final class Footer {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/footer';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-footer';

	/**
	 * The elements with a font of their own: the attribute and the name of the
	 * element in the classes and the variables.
	 */
	const FONTS = array(
		'brandFont'   => 'brand',
		'headingFont' => 'heading',
	);

	/**
	 * What is shown unless the block turns it off.
	 */
	const SWITCHES = array( 'showDividers' );

	/**
	 * The sizes of each element: attribute => [ CSS variable, preset type ].
	 * Empty keeps what the block gives it.
	 */
	const SIZES = array(
		'brandSize'    => array( '--wpdefcs-footer-brand-size', 'font-size' ),
		'logoHeight'   => array( '--wpdefcs-footer-logo-height', '' ),
		'headingSize'  => array( '--wpdefcs-footer-heading-size', 'font-size' ),
		'textSize'     => array( '--wpdefcs-footer-text-size', 'font-size' ),
		'stripSize'    => array( '--wpdefcs-footer-strip-size', 'font-size' ),
		'bottomSize'   => array( '--wpdefcs-footer-bottom-size', 'font-size' ),
		'stripRadius'  => array( '--wpdefcs-footer-strip-radius', 'border-radius' ),
		'buttonRadius' => array( '--wpdefcs-footer-button-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'           => '--wpdefcs-footer-accent',
		'surfaceColor'          => '--wpdefcs-footer-surface',
		'inkColor'              => '--wpdefcs-footer-ink',
		// The colors of each element, which win over the three above.
		'brandColor'            => '--wpdefcs-footer-brand-color',
		'brandIconColor'        => '--wpdefcs-footer-brand-icon-color',
		'headingColor'          => '--wpdefcs-footer-heading-color',
		'bodyColor'             => '--wpdefcs-footer-text-color',
		'linkColor'             => '--wpdefcs-footer-link-color',
		'linkHoverColor'        => '--wpdefcs-footer-link-hover-color',
		'iconColor'             => '--wpdefcs-footer-icon-color',
		'buttonTextColor'       => '--wpdefcs-footer-button-color',
		'buttonBackgroundColor' => '--wpdefcs-footer-button-bg',
		'stripBackgroundColor'  => '--wpdefcs-footer-strip-bg',
		'bottomColor'           => '--wpdefcs-footer-bottom-color',
	);

	/**
	 * The most of each list.
	 */
	const MAX_COLUMNS  = 5;
	const MAX_LINKS    = 8;
	const MAX_CONTACTS = 4;
	const MAX_FACTS    = 4;
	const MAX_PAYMENTS = 8;

	/**
	 * Longest text of each short element, in characters. The text under the
	 * brand is not cut.
	 */
	const MAX_SHORT_TEXT = 120;

	/**
	 * The social networks a link may be of: its name, and its drawing on a
	 * grid of 24 by 24, in lines.
	 */
	const NETWORKS = array(
		'instagram' => array( 'Instagram', '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>' ),
		'facebook'  => array( 'Facebook', '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>' ),
		'youtube'   => array( 'YouTube', '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>' ),
		'tiktok'    => array( 'TikTok', '<path d="M9 12a4 4 0 1 0 4 4V3a5 5 0 0 0 5 5"/>' ),
		'x'         => array( 'X', '<path d="M4 4l16 16"/><path d="M20 4 4 20"/>' ),
		'linkedin'  => array( 'LinkedIn', '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>' ),
		'whatsapp'  => array( 'WhatsApp', '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/>' ),
		'pinterest' => array( 'Pinterest', '<path d="M12 12 9 22"/><path d="M17.5 6.5A5.5 5.5 0 0 0 6.5 9c0 1.6.6 3 1.9 3.6"/><path d="M11 16c3.5 1 7-1.5 7-6 0-1.3-.2-2.5-.5-3.5"/><circle cx="12" cy="12" r="10"/>' ),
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
		$about      = self::render_about( $attributes, $is_preview );
		$columns    = self::render_columns( $attributes );
		$contact    = self::render_contact( (array) ( $attributes['contact'] ?? array() ) );
		$strip      = self::render_strip( (array) ( $attributes['strip'] ?? array() ) );
		$bottom     = self::render_bottom( $attributes );
		$count      = (int) ( '' !== $about ) + $columns['count'] + (int) ( '' !== $contact );

		// Nothing written: visitors get nothing, and the editor is told where
		// the content goes.
		if ( 0 === $count && '' === $strip && '' === $bottom ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html__( 'Write the brand, the links and the rest of this footer in the settings sidebar.', 'definitivo-commerce-studio' )
				)
				: '';
		}

		$main = $count > 0
			? sprintf( '<div class="%1$s__main %1$s__main--%2$d">%3$s%4$s%5$s</div>', self::ROOT, $count, $about, $columns['html'], $contact )
			: '';

		// The root is the room of the block (always full by its alignment); the
		// panel is the footer as it is seen, as wide as the owner says; the
		// shell is how wide the content is, centered in the panel.
		return sprintf(
			'<footer %1$s><div class="%2$s__panel">%6$s<div class="%2$s__shell">%3$s%4$s%5$s</div></div></footer>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design ),
					'style' => self::get_wrapper_style( $design ),
				)
			),
			self::ROOT,
			$main,
			$strip,
			$bottom,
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
			Design::switches( $attributes, self::SWITCHES, true ),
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
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design ): string {
		$modifier = self::ROOT . '--';
		$classes  = array( self::ROOT );
		$flags    = array(
			'has-dividers'      => $design['showDividers'],
			'has-backdrop'      => $design['hasBackdrop'],
			'scheme-dark'       => Scheme::is_dark( $design ),
			'block-capped'      => $design['blockWidth'] > 0,
			'block-rounded'     => 0 === $design['blockWidth'] && $design['blockRadius'] > 0,
			'content-capped'    => $design['contentWidth'] > 0,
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
	 * button of the form) is white or near black, whichever reads better.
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

		$variables['--wpdefcs-footer-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-footer-ink'] = $theme['ink'];
		}

		$variables['--wpdefcs-footer-accent']    = $accent;
		$variables['--wpdefcs-footer-on-accent'] = About::get_on_accent( '' !== $design['buttonBackgroundColor'] ? $design['buttonBackgroundColor'] : $accent );

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-footer-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-footer-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-footer-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-footer-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * The first column: the brand, a text about the store and the form to
	 * leave an email.
	 *
	 * @param array $attributes Block attributes.
	 * @param bool  $is_preview Whether this is the editor's preview.
	 * @return string Empty when it has none of them.
	 */
	private static function render_about( array $attributes, bool $is_preview ): string {
		$brand = self::render_brand( (array) ( $attributes['brand'] ?? array() ) );
		$text  = Design::is_shown( $attributes, 'showDescription' ) && is_string( $attributes['description'] ?? null ) ? trim( sanitize_textarea_field( $attributes['description'] ) ) : '';
		$form  = self::render_newsletter( (array) ( $attributes['newsletter'] ?? array() ), $is_preview );

		if ( '' === $brand && '' === $text && '' === $form ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__about">%2$s%3$s%4$s</div>',
			self::ROOT,
			$brand,
			'' !== $text ? sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, nl2br( esc_html( $text ), false ) ) : '',
			$form
		);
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
						'loading'  => 'lazy',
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
	 * The invitation to leave an email: a title, a line and a form that sends
	 * the email to the address the owner gave, which is the one of the service
	 * that keeps the list. The plugin keeps nothing.
	 *
	 * Without an address there is no form: visitors get nothing, and the
	 * editor is told what is missing.
	 *
	 * @param array $newsletter The element.
	 * @param bool  $is_preview Whether this is the editor's preview.
	 * @return string
	 */
	private static function render_newsletter( array $newsletter, bool $is_preview ): string {
		if ( isset( $newsletter['show'] ) && ! $newsletter['show'] ) {
			return '';
		}

		$action = esc_url( trim( (string) ( $newsletter['action'] ?? '' ) ), array( 'http', 'https' ) );

		if ( '' === $action ) {
			return $is_preview
				? sprintf(
					'<div class="%1$s__notice"><p>%2$s</p></div>',
					self::ROOT,
					esc_html__( 'The form to leave an email is shown once it has the address it sends to, in the settings sidebar.', 'definitivo-commerce-studio' )
				)
				: '';
		}

		$title       = self::clean_text( $newsletter['title'] ?? '' );
		$text        = self::clean_text( $newsletter['text'] ?? '' );
		$placeholder = self::clean_text( $newsletter['placeholder'] ?? '' );
		$button      = self::clean_text( $newsletter['button'] ?? '' );
		$method      = isset( $newsletter['method'] ) && 'get' === $newsletter['method'] ? 'get' : 'post';
		$uid         = wp_unique_id( self::ROOT . '-email-' );
		$label       = '' !== $placeholder ? $placeholder : __( 'Your email', 'definitivo-commerce-studio' );

		// The name the service expects for the email, as it writes it (some
		// write it in capitals): letters, digits, and the signs a name has.
		$field = preg_replace( '/[^A-Za-z0-9_\-\[\]]/', '', is_string( $newsletter['field'] ?? null ) ? $newsletter['field'] : '' );
		$field = '' !== $field ? $field : 'email';

		return sprintf(
			'<div class="%1$s__newsletter">%2$s%3$s<form class="%1$s__form" action="%4$s" method="%5$s" target="_blank" rel="noopener"><label class="%1$s__reader" for="%6$s">%7$s</label><input class="%1$s__input" id="%6$s" type="email" name="%8$s" placeholder="%9$s" autocomplete="email" required><button class="%1$s__submit" type="submit" aria-label="%10$s">%11$s</button></form></div>',
			self::ROOT,
			'' !== $title ? sprintf( '<p class="%1$s__newsletter-title">%2$s<span>%3$s</span></p>', self::ROOT, Icons::render( $newsletter['icon'] ?? '', self::ROOT . '__icon' ), esc_html( $title ) ) : '',
			'' !== $text ? sprintf( '<p class="%1$s__newsletter-text">%2$s</p>', self::ROOT, esc_html( $text ) ) : '',
			$action,
			$method,
			esc_attr( $uid ),
			esc_html( $label ),
			esc_attr( $field ),
			esc_attr( $label ),
			esc_attr( '' !== $button ? $button : __( 'Subscribe', 'definitivo-commerce-studio' ) ),
			Icons::render( 'arrow-right', self::ROOT . '__submit-icon' )
		);
	}

	/**
	 * The columns of links: each a title over a list, as a navigation named
	 * after its title.
	 *
	 * @param array $attributes Block attributes.
	 * @return array{html: string, count: int} The markup and how many columns were drawn.
	 */
	private static function render_columns( array $attributes ): array {
		$html  = '';
		$count = 0;

		foreach ( (array) ( $attributes['columns'] ?? array() ) as $column ) {
			$title = is_array( $column ) ? self::clean_text( $column['title'] ?? '' ) : '';
			$items = '';
			$links = 0;

			foreach ( is_array( $column ) ? (array) ( $column['links'] ?? array() ) : array() as $link ) {
				$text = is_array( $link ) ? self::clean_text( $link['text'] ?? '' ) : '';
				$url  = is_array( $link ) ? esc_url( trim( (string) ( $link['url'] ?? '' ) ) ) : '';

				if ( '' === $text || '' === $url ) {
					continue;
				}

				$items .= sprintf( '<li class="%1$s__item"><a class="%1$s__link" href="%2$s">%3$s</a></li>', self::ROOT, $url, esc_html( $text ) );

				if ( ++$links >= self::MAX_LINKS ) {
					break;
				}
			}

			if ( '' === $items ) {
				continue;
			}

			$uid   = wp_unique_id( self::ROOT . '-links-' );
			$html .= sprintf(
				'<nav class="%1$s__column"%2$s>%3$s<ul class="%1$s__links">%4$s</ul></nav>',
				self::ROOT,
				'' !== $title ? ' aria-labelledby="' . esc_attr( $uid ) . '"' : ' aria-label="' . esc_attr__( 'Links', 'definitivo-commerce-studio' ) . '"',
				'' !== $title ? sprintf( '<h2 class="%1$s__heading" id="%2$s">%3$s</h2>', self::ROOT, esc_attr( $uid ), esc_html( $title ) ) : '',
				$items
			);

			if ( ++$count >= self::MAX_COLUMNS ) {
				break;
			}
		}

		return array(
			'html'  => $html,
			'count' => $count,
		);
	}

	/**
	 * The ways to reach the store: a title over a list, each an icon beside a
	 * name and a line, which is a link when it has an address.
	 *
	 * @param array $contact The element.
	 * @return string
	 */
	private static function render_contact( array $contact ): string {
		if ( isset( $contact['show'] ) && ! $contact['show'] ) {
			return '';
		}

		$items = '';
		$count = 0;

		foreach ( (array) ( $contact['items'] ?? array() ) as $item ) {
			$title = is_array( $item ) ? self::clean_text( $item['title'] ?? '' ) : '';
			$text  = is_array( $item ) ? self::clean_text( $item['text'] ?? '' ) : '';

			if ( '' === $title && '' === $text ) {
				continue;
			}

			$url  = esc_url( trim( (string) ( $item['url'] ?? '' ) ), array( 'http', 'https', 'mailto', 'tel' ) );
			$line = '' !== $text
				? ( '' !== $url
					? sprintf( '<a class="%1$s__contact-line %1$s__link" href="%2$s">%3$s</a>', self::ROOT, $url, esc_html( $text ) )
					: sprintf( '<span class="%1$s__contact-line">%2$s</span>', self::ROOT, esc_html( $text ) ) )
				: '';
			$icon = Icons::render( $item['icon'] ?? '', self::ROOT . '__icon' );

			$items .= sprintf(
				'<li class="%1$s__contact-item">%2$s<span class="%1$s__contact-text">%3$s%4$s</span></li>',
				self::ROOT,
				'' !== $icon ? sprintf( '<span class="%1$s__contact-badge">%2$s</span>', self::ROOT, $icon ) : '',
				'' !== $title ? sprintf( '<strong class="%1$s__contact-title">%2$s</strong>', self::ROOT, esc_html( $title ) ) : '',
				$line
			);

			if ( ++$count >= self::MAX_CONTACTS ) {
				break;
			}
		}

		if ( '' === $items ) {
			return '';
		}

		$title = self::clean_text( $contact['title'] ?? '' );

		return sprintf(
			'<div class="%1$s__column %1$s__column--contact">%2$s<ul class="%1$s__contacts">%3$s</ul></div>',
			self::ROOT,
			'' !== $title ? sprintf( '<h2 class="%1$s__heading">%2$s</h2>', self::ROOT, esc_html( $title ) ) : '',
			$items
		);
	}

	/**
	 * The strip of short facts: each an icon, a title and a line.
	 *
	 * @param array $strip The element.
	 * @return string
	 */
	private static function render_strip( array $strip ): string {
		if ( isset( $strip['show'] ) && ! $strip['show'] ) {
			return '';
		}

		$html  = '';
		$count = 0;

		foreach ( (array) ( $strip['items'] ?? array() ) as $item ) {
			$title = is_array( $item ) ? self::clean_text( $item['title'] ?? '' ) : '';
			$text  = is_array( $item ) ? self::clean_text( $item['text'] ?? '' ) : '';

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
	 * The last line: the rights, the ways to pay, a seal and the social
	 * networks.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Empty when it has none of them.
	 */
	private static function render_bottom( array $attributes ): string {
		$parts = array_filter(
			array(
				Design::is_shown( $attributes, 'showCopyright' ) ? self::render_copyright( $attributes['copyright'] ?? '' ) : '',
				self::render_payments( (array) ( $attributes['payments'] ?? array() ) ),
				self::render_seal( (array) ( $attributes['seal'] ?? array() ) ),
				Design::is_shown( $attributes, 'showSocial' ) ? self::render_social( $attributes['social'] ?? array() ) : '',
			)
		);

		return array() !== $parts ? sprintf( '<div class="%1$s__bottom">%2$s</div>', self::ROOT, implode( '', $parts ) ) : '';
	}

	/**
	 * The line of the rights. "{year}" is the year the page is read in, and
	 * "{site}" the name of the site, so the line is written once.
	 *
	 * @param mixed $value The text.
	 * @return string
	 */
	private static function render_copyright( $value ): string {
		$text = self::clean_text( $value );

		if ( '' === $text ) {
			return '';
		}

		$text = str_replace( array( '{year}', '{site}' ), array( wp_date( 'Y' ), get_bloginfo( 'name' ) ), $text );

		return sprintf( '<p class="%1$s__copyright">%2$s</p>', self::ROOT, esc_html( $text ) );
	}

	/**
	 * The ways to pay: a label before a picture of them or, without one, their
	 * names.
	 *
	 * @param array $payments The element.
	 * @return string
	 */
	private static function render_payments( array $payments ): string {
		if ( isset( $payments['show'] ) && ! $payments['show'] ) {
			return '';
		}

		$label    = self::clean_text( $payments['label'] ?? '' );
		$image_id = absint( $payments['imageId'] ?? 0 );
		$names    = array();

		foreach ( (array) ( $payments['methods'] ?? array() ) as $method ) {
			$name = self::clean_text( $method );

			if ( '' !== $name ) {
				$names[] = $name;
			}
		}

		$names = array_slice( $names, 0, self::MAX_PAYMENTS );
		$what  = '';

		if ( $image_id && Picture::is_image( $image_id ) ) {
			// The picture says the ways to pay: its text, or their names.
			$alt  = self::clean_text( $payments['imageAlt'] ?? '' );
			$what = wp_kses(
				Picture::get_image(
					$image_id,
					'medium',
					false,
					array(
						'class'    => self::ROOT . '__payments-image',
						'alt'      => '' !== $alt ? $alt : implode( ', ', $names ),
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				),
				ProductMarkup::get_allowed_html()
			);
		} elseif ( array() !== $names ) {
			$items = '';

			foreach ( $names as $name ) {
				$items .= sprintf( '<li class="%1$s__payment">%2$s</li>', self::ROOT, esc_html( $name ) );
			}

			$what = sprintf( '<ul class="%1$s__payments-list">%2$s</ul>', self::ROOT, $items );
		}

		if ( '' === $what ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__payments">%2$s%3$s</div>',
			self::ROOT,
			'' !== $label ? sprintf( '<span class="%1$s__payments-label">%2$s</span>', self::ROOT, esc_html( $label ) ) : '',
			$what
		);
	}

	/**
	 * The seal: an icon beside a title and a line.
	 *
	 * @param array $seal The element.
	 * @return string
	 */
	private static function render_seal( array $seal ): string {
		$title = self::clean_text( $seal['title'] ?? '' );
		$text  = self::clean_text( $seal['text'] ?? '' );

		if ( ( isset( $seal['show'] ) && ! $seal['show'] ) || ( '' === $title && '' === $text ) ) {
			return '';
		}

		return sprintf(
			'<p class="%1$s__seal">%2$s<span class="%1$s__seal-text">%3$s%4$s</span></p>',
			self::ROOT,
			Icons::render( $seal['icon'] ?? '', self::ROOT . '__seal-icon' ),
			'' !== $title ? sprintf( '<strong class="%1$s__seal-title">%2$s</strong>', self::ROOT, esc_html( $title ) ) : '',
			'' !== $text ? sprintf( '<span class="%1$s__seal-line">%2$s</span>', self::ROOT, esc_html( $text ) ) : ''
		);
	}

	/**
	 * The social networks: a link to each, with its drawing and its name for
	 * who cannot see it. A network the block does not know, and one with no
	 * address, are left out, and each network is there once.
	 *
	 * @param mixed $social The links: network and address.
	 * @return string
	 */
	private static function render_social( $social ): string {
		$items = '';
		$seen  = array();

		foreach ( is_array( $social ) ? $social : array() as $link ) {
			$network = is_array( $link ) && is_string( $link['network'] ?? null ) ? $link['network'] : '';
			$url     = is_array( $link ) ? esc_url( trim( (string) ( $link['url'] ?? '' ) ), array( 'http', 'https' ) ) : '';

			if ( ! isset( self::NETWORKS[ $network ] ) || isset( $seen[ $network ] ) || '' === $url ) {
				continue;
			}

			$seen[ $network ] = true;

			list( $name, $drawing ) = self::NETWORKS[ $network ];

			$items .= sprintf(
				'<li class="%1$s__social-item"><a class="%1$s__social-link" href="%2$s" target="_blank" rel="noopener" aria-label="%3$s"><svg class="%1$s__social-icon" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg></a></li>',
				self::ROOT,
				$url,
				/* translators: %s: name of a social network. */
				esc_attr( sprintf( __( '%s (opens in a new tab)', 'definitivo-commerce-studio' ), $name ) ),
				$drawing
			);
		}

		return '' !== $items ? sprintf( '<ul class="%1$s__social">%2$s</ul>', self::ROOT, $items ) : '';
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
