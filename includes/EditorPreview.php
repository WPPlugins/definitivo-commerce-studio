<?php
/**
 * Who gets the editor's preview of a block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * The editor draws a block through the REST API, but the REST API also renders
 * blocks for anyone who reads a post. The preview, with its notices and
 * example products, is for those who can edit.
 */
final class EditorPreview {

	/**
	 * Whether a request is the editor's preview.
	 *
	 * @param bool $is_rest_request Whether a REST request is being served.
	 * @return bool
	 */
	public static function allows( bool $is_rest_request ): bool {
		return $is_rest_request && current_user_can( 'edit_posts' );
	}

	/**
	 * Whether the current request is the editor's preview.
	 *
	 * @return bool
	 */
	public static function is_active(): bool {
		return self::allows( wp_is_serving_rest_request() );
	}

	/**
	 * Registers what the preview changes in the markup of the blocks.
	 *
	 * @return void
	 */
	public static function register_hooks(): void {
		add_filter( 'render_block', array( self::class, 'leave_the_tab_order' ), 10, 2 );
	}

	/**
	 * Takes the links and the form fields of a preview out of the tab order.
	 *
	 * In the editor a link of the preview is not followed and a form is not
	 * sent, so the keyboard would stop at each one for nothing. What works in
	 * the preview (the arrows of a carousel, the points of a photo, a question
	 * that opens) stays reachable.
	 *
	 * @param string $content The markup of the block.
	 * @param array  $block   The block.
	 * @return string
	 */
	public static function leave_the_tab_order( $content, $block ) {
		if ( ! is_string( $content ) || '' === $content || 0 !== strpos( (string) ( $block['blockName'] ?? '' ), 'wpdefcs/' ) || ! self::is_active() ) {
			return $content;
		}

		return self::without_tab_stops( $content );
	}

	/**
	 * The markup with its links, its form fields and its submit buttons out of
	 * the tab order.
	 *
	 * @param string $content Markup.
	 * @return string
	 */
	public static function without_tab_stops( string $content ): string {
		$tags = new \WP_HTML_Tag_Processor( $content );

		while ( $tags->next_tag() ) {
			$tag = $tags->get_tag();

			if ( 'A' === $tag || 'INPUT' === $tag || ( 'BUTTON' === $tag && 'submit' === $tags->get_attribute( 'type' ) ) ) {
				$tags->set_attribute( 'tabindex', '-1' );
			}
		}

		return $tags->get_updated_html();
	}
}
