<?php
/**
 * Title, subtitle and "View all" of the Product Scrolling block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductScrolling;

use WPDef\CommerceStudio\Blocks\ProductScrolling;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\ProductList;
use WPDef\CommerceStudio\ProductQuery;

defined( 'ABSPATH' ) || exit;

/**
 * The text above the row, the link that goes with it, and the card at the end
 * of the row that holds the same link.
 *
 * Title and subtitle are edited in the block with rich text, so they are
 * cleaned here down to inline formatting; the words marked with the highlight
 * of the editor take the accent of the block. The label above the title is
 * written in the sidebar. The editor's preview leaves the
 * heading and the link out: the editor draws them itself, to be edited.
 */
final class Header {

	/**
	 * Elements the title can use.
	 */
	const HEADING_TAGS = array( 'h2', 'h3', 'h4', 'h5', 'h6', 'p' );

	/**
	 * Where "View all" can lead.
	 */
	const VIEW_ALL_TYPES = array( 'none', 'category', 'shop', 'custom' );

	/**
	 * Inline formatting the title and the subtitle keep.
	 */
	const ALLOWED_HTML = array(
		'a'      => array(
			'href'   => true,
			'rel'    => true,
			'target' => true,
		),
		'br'     => array(),
		'em'     => array(),
		'i'      => array(),
		'strong' => array(),
		'b'      => array(),
		's'      => array(),
		'sub'    => array(),
		'sup'    => array(),
		'mark'   => array(),
	);

	/**
	 * A rich text attribute, cleaned.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $name       "title" or "subtitle".
	 * @return string
	 */
	private static function get_rich_text( array $attributes, string $name ): string {
		return trim( wp_kses( (string) ( $attributes[ $name ] ?? '' ), self::ALLOWED_HTML ) );
	}

	/**
	 * The title, as plain text: the carousel's label when none is set.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function get_title_text( array $attributes ): string {
		return trim( html_entity_decode( wp_strip_all_tags( self::get_rich_text( $attributes, 'title' ) ), ENT_QUOTES, 'UTF-8' ) );
	}

	/**
	 * The "View all" link, when the block has one that leads somewhere.
	 *
	 * @param array $attributes Block attributes.
	 * @return array{url: string, text: string, label: string}|null
	 */
	public static function get_view_all( array $attributes ): ?array {
		$type = $attributes['viewAllType'] ?? 'none';
		$url  = '';

		if ( 'category' === $type ) {
			$term_id = absint( $attributes['viewAllCategoryId'] ?? 0 );

			if ( ! $term_id && 'category' === ( $attributes['source'] ?? '' ) ) {
				$term_id = (int) ( ProductQuery::sanitize_ids( $attributes['categoryIds'] ?? array() )[0] ?? 0 );
			}

			$link = $term_id ? get_term_link( $term_id, 'product_cat' ) : '';
			$url  = is_string( $link ) ? $link : '';
		} elseif ( 'shop' === $type && function_exists( 'wc_get_page_permalink' ) ) {
			$url = (string) wc_get_page_permalink( 'shop' );
		} elseif ( 'custom' === $type ) {
			$url = trim( (string) ( $attributes['viewAllUrl'] ?? '' ) );
		}

		$url = '' === $url ? '' : esc_url_raw( $url, array( 'http', 'https', 'mailto', 'tel' ) );

		if ( '' === $url ) {
			return null;
		}

		$text  = trim( wp_strip_all_tags( (string) ( $attributes['viewAllText'] ?? '' ) ) );
		$text  = '' !== $text ? $text : __( 'View all', 'definitivo-commerce-studio' );
		$title = self::get_title_text( $attributes );

		return array(
			'url'   => $url,
			'text'  => $text,
			'label' => '' !== $title
				? sprintf(
					/* translators: 1: text of the link, such as "View all"; 2: title of the carousel. */
					__( '%1$s: %2$s', 'definitivo-commerce-studio' ),
					$text,
					$title
				)
				: $text,
		);
	}

	/**
	 * The text and link above the row, around the arrows when they sit there.
	 *
	 * With neither a heading nor a link, the arrows stand alone as before.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $controls   The arrows of the header, already rendered.
	 * @param bool   $is_preview Whether this is the editor's preview.
	 * @return string
	 */
	public static function render( array $attributes, string $controls, bool $is_preview ): string {
		$root     = ProductScrolling::ROOT;
		$title    = $is_preview || ! Design::is_shown( $attributes, 'showTitle' ) ? '' : self::get_rich_text( $attributes, 'title' );
		$subtitle = $is_preview || ! Design::is_shown( $attributes, 'showSubtitle' ) ? '' : self::get_rich_text( $attributes, 'subtitle' );
		$view_all = $is_preview ? null : self::get_view_all( $attributes );
		$label    = $is_preview ? '' : ProductList::render_label( $attributes, $root );

		if ( '' === $label && '' === $title && '' === $subtitle && ! $view_all ) {
			return $controls;
		}

		$text = $label;

		if ( '' !== $title ) {
			$tag   = in_array( $attributes['headingTag'] ?? '', self::HEADING_TAGS, true ) ? $attributes['headingTag'] : self::HEADING_TAGS[0];
			$text .= sprintf( '<%1$s class="%2$s__header-title">%3$s</%1$s>', tag_escape( $tag ), $root, $title );
		}

		if ( '' !== $subtitle ) {
			$text .= sprintf( '<p class="%1$s__header-subtitle">%2$s</p>', $root, $subtitle );
		}

		return sprintf(
			'<div class="%1$s__header">%2$s<div class="%1$s__header-end">%3$s%4$s</div></div>',
			$root,
			'' !== $text ? sprintf( '<div class="%1$s__header-text">%2$s</div>', $root, $text ) : '',
			$controls,
			$view_all ? self::render_link( $view_all, 'view-all' ) : ''
		);
	}

	/**
	 * The card at the end of the row.
	 *
	 * It is a slide of its own that holds the same link as the header. The
	 * carousel does not count it among the products.
	 *
	 * @param array $view_all The link, from get_view_all().
	 * @return string
	 */
	public static function render_end_card( array $view_all ): string {
		$root = ProductScrolling::ROOT;

		return sprintf(
			'<div class="%1$s__item %1$s__item--all" role="group" aria-roledescription="%2$s" aria-label="%3$s" data-wpdefcs-all>%4$s</div>',
			$root,
			esc_attr__( 'slide', 'definitivo-commerce-studio' ),
			esc_attr( $view_all['text'] ),
			self::render_link( $view_all, 'all-card' )
		);
	}

	/**
	 * A "View all" link.
	 *
	 * @param array  $view_all The link, from get_view_all().
	 * @param string $part     Class of the link, after the block's root.
	 * @return string
	 */
	private static function render_link( array $view_all, string $part ): string {
		return sprintf(
			'<a class="%1$s__%2$s" href="%3$s" aria-label="%4$s"><span>%5$s</span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M9.4 7.4 10.8 6l6 6-6 6-1.4-1.4L14 12z"/></svg></a>',
			ProductScrolling::ROOT,
			$part,
			esc_url( $view_all['url'] ),
			esc_attr( $view_all['label'] ),
			esc_html( $view_all['text'] )
		);
	}
}
