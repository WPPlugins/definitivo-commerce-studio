<?php
/**
 * The icons of the plugin: a subset of Lucide, drawn inline.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Icons come from includes/assets/icons/icons.json, which the editor gets too:
 * a name for the inner markup of a 24 x 24 drawing (Lucide, ISC license, a fixed
 * version; see the README next to the file). What the content keeps is the name
 * only. On the site the icon is an inline SVG, drawn in the color of the text and
 * hidden from assistive technology: it sits beside a text, or the element that
 * holds it has a name of its own. Nothing is requested and no font is loaded.
 */
final class Icons {

	/**
	 * The icon table, read once.
	 *
	 * @var array<string, string>|null
	 */
	private static $icons = null;

	/**
	 * Register hooks.
	 */
	public static function register_hooks(): void {
		add_action( 'enqueue_block_editor_assets', array( self::class, 'expose_table' ) );
	}

	/**
	 * The blocks whose editor lets the owner choose an icon.
	 */
	const BLOCKS = array( 'wpdefcs/product-hero', 'wpdefcs/about', 'wpdefcs/features', 'wpdefcs/testimonials', 'wpdefcs/gallery', 'wpdefcs/comparison', 'wpdefcs/faq', 'wpdefcs/hotspots', 'wpdefcs/header', 'wpdefcs/footer', 'wpdefcs/gallery-grid', 'wpdefcs/pricing' );

	/**
	 * Give the editor of each of those blocks the table, before its script: the
	 * script does not carry the drawings, which keeps it light.
	 */
	public static function expose_table(): void {
		$script = sprintf(
			'window.wpdefcsIcons = %s;',
			wp_json_encode(
				array(
					'viewBox' => '0 0 24 24',
					'icons'   => self::load(),
				)
			)
		);

		foreach ( self::BLOCKS as $name ) {
			$block_type = \WP_Block_Type_Registry::get_instance()->get_registered( $name );

			foreach ( $block_type ? $block_type->editor_script_handles : array() as $handle ) {
				wp_add_inline_script( $handle, $script, 'before' );
			}
		}
	}

	/**
	 * Every icon name, in the order of the file.
	 *
	 * @return string[]
	 */
	public static function get_names(): array {
		return array_keys( self::load() );
	}

	/**
	 * Whether the plugin has an icon by that name.
	 *
	 * @param mixed $name Name stored in the content.
	 * @return bool
	 */
	public static function exists( $name ): bool {
		return is_string( $name ) && isset( self::load()[ $name ] );
	}

	/**
	 * An icon as an inline SVG, or an empty string for a name the plugin does not
	 * have (the content may come from a later version, or be edited by hand).
	 *
	 * @param mixed  $name       Name stored in the content.
	 * @param string $class_name Extra class of the element.
	 * @return string
	 */
	public static function render( $name, string $class_name = '' ): string {
		if ( ! self::exists( $name ) ) {
			return '';
		}

		return sprintf(
			'<svg class="%1$s" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
			esc_attr( trim( 'wpdefcs-icon wpdefcs-icon--' . $name . ' ' . $class_name ) ),
			self::load()[ $name ] // Trusted: the table is part of the plugin, and a test limits it to drawing elements.
		);
	}

	/**
	 * Read the table.
	 *
	 * @return array<string, string>
	 */
	private static function load(): array {
		if ( null === self::$icons ) {
			$file        = __DIR__ . '/assets/icons/icons.json';
			$data        = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
			self::$icons = is_array( $data['icons'] ?? null ) ? $data['icons'] : array();
		}

		return self::$icons;
	}
}
