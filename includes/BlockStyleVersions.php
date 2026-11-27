<?php
/**
 * Version the blocks' stylesheets by their content.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Sets the version of each block stylesheet to a hash of its file.
 *
 * WordPress registers a block's style, editorStyle and viewStyle with the
 * block.json "version", which stays the same when the CSS is rebuilt, while
 * the scripts get the hash from their *.asset.php. Browsers could then keep
 * an old stylesheet next to new scripts and markup. A hash of the file
 * changes only when its content does, so the URL follows the CSS, and stays
 * the same across builds and deploys that leave it as it was.
 *
 * The registered version is used both for the site's links and for the
 * editor's iframe, which copies the registered styles.
 */
final class BlockStyleVersions {

	/**
	 * Name prefix of this plugin's blocks.
	 */
	const PREFIX = 'wpdefcs/';

	/**
	 * Block type properties that list style handles.
	 */
	const HANDLE_PROPERTIES = array( 'style_handles', 'editor_style_handles', 'view_style_handles' );

	/**
	 * Characters of the MD5 hash kept as the version.
	 */
	const LENGTH = 12;

	/**
	 * Version the stylesheets of every registered block of this plugin.
	 *
	 * Blocks of WordPress and of other plugins keep their versions.
	 */
	public static function apply(): void {
		foreach ( \WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type ) {
			if ( 0 !== strpos( $name, self::PREFIX ) ) {
				continue;
			}

			foreach ( self::HANDLE_PROPERTIES as $property ) {
				$handles = isset( $block_type->$property ) ? (array) $block_type->$property : array();

				foreach ( $handles as $handle ) {
					self::version_handle( $handle );
				}
			}
		}
	}

	/**
	 * Set a registered stylesheet's version to the hash of its file.
	 *
	 * WordPress keeps the file in the handle's "path" data: the CSS file, or
	 * its RTL version on right-to-left sites. Without a readable file, the
	 * version stays as registered.
	 *
	 * @param string $handle Style handle.
	 */
	private static function version_handle( string $handle ): void {
		$styles = wp_styles();

		if ( ! isset( $styles->registered[ $handle ] ) ) {
			return;
		}

		$path = $styles->get_data( $handle, 'path' );

		if ( ! is_string( $path ) || ! is_file( $path ) || ! is_readable( $path ) ) {
			return;
		}

		$hash = md5_file( $path );

		if ( false !== $hash ) {
			$styles->registered[ $handle ]->ver = substr( $hash, 0, self::LENGTH );
		}
	}
}
