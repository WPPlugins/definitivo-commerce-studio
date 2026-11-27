<?php
/**
 * Whether an image file declares transparency, read from its header.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

defined( 'ABSPATH' ) || exit;

/**
 * The Hero shows a product cut out (flying on a stage, over a podium) only when the
 * file says it has transparency; a photo with a background is put in a frame.
 * The answer comes from the first bytes of the file, never from the pixels:
 *
 * - PNG: a color type with an alpha channel (4 or 6), or a tRNS chunk (a palette
 *   or a color with a transparent entry);
 * - WebP: the alpha flag of the VP8X header, or the alpha bit of a lossless
 *   (VP8L) one;
 * - GIF: a graphic control block with the transparent color flag.
 *
 * An AVIF (its header says it only by reading boxes that take more than a header
 * to read), a JPEG, a file the plugin cannot read and one that is not on the disk
 * are not declared: the frame is the safe look.
 */
final class ImageAlpha {

	/**
	 * How much of the file is read: the headers are at the start.
	 */
	const READ_BYTES = 65536;

	/**
	 * Whether the file declares transparency.
	 *
	 * @param string $file Path of the file.
	 * @return bool
	 */
	public static function declares( string $file ): bool {
		if ( '' === $file || ! is_readable( $file ) || is_dir( $file ) ) {
			return false;
		}

		$handle = fopen( $file, 'rb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- A local file of the media library.

		if ( false === $handle ) {
			return false;
		}

		$bytes = (string) fread( $handle, self::READ_BYTES ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread

		fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose

		if ( 0 === strpos( $bytes, "\x89PNG\r\n\x1a\n" ) ) {
			return self::png_declares( $bytes );
		}

		if ( 'RIFF' === substr( $bytes, 0, 4 ) && 'WEBP' === substr( $bytes, 8, 4 ) ) {
			return self::webp_declares( $bytes );
		}

		if ( 0 === strpos( $bytes, 'GIF87a' ) || 0 === strpos( $bytes, 'GIF89a' ) ) {
			return self::gif_declares( $bytes );
		}

		return false;
	}

	/**
	 * PNG: the color type of the header, or a tRNS chunk before the image data.
	 *
	 * @param string $bytes The start of the file.
	 * @return bool
	 */
	private static function png_declares( string $bytes ): bool {
		if ( strlen( $bytes ) < 26 ) {
			return false;
		}

		$color_type = ord( $bytes[25] );

		if ( 4 === $color_type || 6 === $color_type ) {
			return true;
		}

		$offset = 8;
		$length = strlen( $bytes );

		while ( $offset + 8 <= $length ) {
			$size = unpack( 'N', substr( $bytes, $offset, 4 ) )[1];
			$type = substr( $bytes, $offset + 4, 4 );

			if ( 'tRNS' === $type ) {
				return true;
			}

			if ( 'IDAT' === $type || 'IEND' === $type ) {
				return false;
			}

			$offset += 12 + $size;
		}

		return false;
	}

	/**
	 * WebP: the alpha flag of VP8X, or the alpha bit of the lossless header.
	 *
	 * @param string $bytes The start of the file.
	 * @return bool
	 */
	private static function webp_declares( string $bytes ): bool {
		$chunk = substr( $bytes, 12, 4 );

		if ( 'VP8X' === $chunk && strlen( $bytes ) >= 21 ) {
			return (bool) ( ord( $bytes[20] ) & 0x10 );
		}

		if ( 'VP8L' === $chunk && strlen( $bytes ) >= 25 && "\x2f" === $bytes[20] ) {
			// 14 bits of width, 14 of height, then the alpha bit.
			return (bool) ( ord( $bytes[24] ) & 0x10 );
		}

		return false;
	}

	/**
	 * GIF: a graphic control extension with the transparent color flag.
	 *
	 * @param string $bytes The start of the file.
	 * @return bool
	 */
	private static function gif_declares( string $bytes ): bool {
		$position = strpos( $bytes, "\x21\xf9\x04" );

		while ( false !== $position ) {
			if ( isset( $bytes[ $position + 3 ] ) && ( ord( $bytes[ $position + 3 ] ) & 0x01 ) ) {
				return true;
			}

			$position = strpos( $bytes, "\x21\xf9\x04", $position + 1 );
		}

		return false;
	}
}
