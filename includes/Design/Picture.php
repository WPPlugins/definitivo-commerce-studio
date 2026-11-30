<?php
/**
 * The picture a block draws from the ID it keeps.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

use WPDef\CommerceStudio\PatternImages;

defined( 'ABSPATH' ) || exit;

/**
 * A block of the plugin keeps a picture by its ID in the media library, and
 * draws it through here. On the site that is all there is to it: the picture
 * is the attachment with that ID.
 *
 * The preview of a pattern of the plugin is the exception. Its pictures are
 * files of the plugin, which are copied into the media library only when the
 * pattern is used: looking at it writes nothing on the site. So, for that one
 * request, the library gives each of those pictures a number that stands for
 * it, and a block that is given such a number draws the file of the plugin.
 * No other request has such numbers, and they are not kept anywhere.
 */
final class Picture {

	/**
	 * The first of the numbers that stand for a file of the plugin: far above
	 * the IDs a site gets to, and still an integer wherever PHP runs.
	 */
	const FIRST = 2000000000;

	/**
	 * The files of the plugin by the number that stands for each, in the
	 * preview of a pattern.
	 *
	 * @var array<int, string>
	 */
	private static $stand_ins = array();

	/**
	 * The number that stands for a file of the plugin in this request.
	 *
	 * @param string $file Name of a picture of the plugin (PatternImages).
	 * @return int 0 when the plugin has no such picture.
	 */
	public static function stand_in( string $file ): int {
		$known = array_search( $file, self::$stand_ins, true );

		if ( false !== $known ) {
			return (int) $known;
		}

		if ( '' === PatternImages::get_path( $file ) ) {
			return 0;
		}

		$id                     = self::FIRST + count( self::$stand_ins );
		self::$stand_ins[ $id ] = $file;

		return $id;
	}

	/**
	 * Forget the numbers given in this request.
	 */
	public static function forget(): void {
		self::$stand_ins = array();
	}

	/**
	 * Whether an ID is a picture a block can draw.
	 *
	 * @param int $id ID of an attachment, or a number that stands for a file.
	 * @return bool
	 */
	public static function is_image( int $id ): bool {
		return isset( self::$stand_ins[ $id ] ) || ( $id > 0 && wp_attachment_is_image( $id ) );
	}

	/**
	 * The address and the size of a picture, in full.
	 *
	 * @param int $id ID of an attachment, or a number that stands for a file.
	 * @return array{0: string, 1: int, 2: int}|false False when it cannot be found.
	 */
	public static function get_source( int $id ) {
		if ( ! isset( self::$stand_ins[ $id ] ) ) {
			return wp_get_attachment_image_src( $id, 'full' );
		}

		$file = self::$stand_ins[ $id ];
		$size = wp_getimagesize( PatternImages::get_path( $file ) );

		return array( PatternImages::get_url( $file ), (int) ( $size[0] ?? 0 ), (int) ( $size[1] ?? 0 ) );
	}

	/**
	 * The image of a picture, as wp_get_attachment_image() gives it.
	 *
	 * @param int          $id         ID of an attachment, or a number that
	 *                                 stands for a file.
	 * @param string|int[] $size       Size of the image.
	 * @param bool         $icon       Whether a file that is not an image is
	 *                                 shown by an icon.
	 * @param array|string $attributes Attributes of the image.
	 * @return string Empty when there is no such picture.
	 */
	public static function get_image( int $id, $size = 'thumbnail', bool $icon = false, $attributes = '' ): string {
		if ( ! isset( self::$stand_ins[ $id ] ) ) {
			return wp_get_attachment_image( $id, $size, $icon, $attributes );
		}

		$source = self::get_source( $id );
		$given  = is_array( $attributes ) ? $attributes : array();
		$image  = array_merge(
			array(
				'src'    => $source[0],
				'width'  => $source[1] ? $source[1] : null,
				'height' => $source[2] ? $source[2] : null,
				'alt'    => '',
			),
			// The file is one size: it has no list of sizes to choose from.
			array_diff_key( $given, array_flip( array( 'src', 'srcset', 'sizes', 'width', 'height' ) ) )
		);
		$html = '<img';

		foreach ( $image as $name => $value ) {
			if ( null === $value || false === $value || ! preg_match( '/^[a-z][a-z0-9-]*$/', (string) $name ) ) {
				continue;
			}

			$html .= sprintf( ' %s="%s"', $name, 'src' === $name ? esc_url( (string) $value ) : esc_attr( (string) $value ) );
		}

		return $html . ' />';
	}
}
