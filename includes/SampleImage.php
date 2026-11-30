<?php
/**
 * The pictures a pattern brings for its blocks.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * A sample picture of a block: what the block shows while its owner has
 * chosen no photo and its product has none. The block keeps the name of a
 * file, not its address, so the content of a page says nothing of the site
 * it was made in. The picture is the one of the media library that says it is
 * a copy of that file (an attachment with the meta "_wpdefcs_sample_image",
 * which the plugin that brought it writes), so a page keeps its pictures when
 * that plugin is gone; with no copy, it is the file of this plugin, when the
 * picture came with one of its patterns (PatternImages), or who has the file
 * (a plugin with patterns) says where it is, through the filter
 * "wpdefcs_sample_image_url".
 */
final class SampleImage {

	/**
	 * The meta of an attachment that is the copy of a sample picture: the
	 * name of the file. This plugin writes it for the pictures of its own
	 * patterns (PatternImages), and reads the ones other plugins write.
	 */
	const META = '_wpdefcs_sample_image';

	/**
	 * The copy of a sample picture in the media library.
	 *
	 * @param string $name Name of the file.
	 * @return int ID of the attachment; 0 when there is none.
	 */
	public static function get_copy( string $name ): int {
		$key   = 'wpdefcs_sample_' . md5( $name );
		$known = get_transient( $key );

		if ( is_numeric( $known ) && ( 0 === (int) $known || wp_attachment_is_image( (int) $known ) ) ) {
			return (int) $known;
		}

		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One picture, by its name, and the answer is kept.
				'meta_value'     => $name, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		$copy  = $found && wp_attachment_is_image( (int) $found[0] ) ? (int) $found[0] : 0;

		// A picture that is not there is looked for again in a while.
		set_transient( $key, $copy, $copy ? DAY_IN_SECONDS : 10 * MINUTE_IN_SECONDS );

		return $copy;
	}

	/**
	 * The address of a sample picture.
	 *
	 * @param mixed $name Name of the file, such as "red-hoodie-front.webp".
	 * @return string Empty when no one has such a picture.
	 */
	public static function get_url( $name ): string {
		if ( ! is_string( $name ) || ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*\.(?:webp|jpg|png)$/', $name ) ) {
			return '';
		}

		$copy = self::get_copy( $name );

		if ( $copy ) {
			return esc_url_raw( (string) wp_get_attachment_image_url( $copy, 'large' ) );
		}

		// A picture that came with a pattern of this plugin is one of its files.
		$own = PatternImages::get_url( $name );

		if ( '' !== $own ) {
			return esc_url_raw( $own );
		}

		/**
		 * The address of a sample picture of a block.
		 *
		 * @since 1.1.0
		 *
		 * @param string $url  The address; empty when no one has the picture. It is
		 *                     asked only while the media library has no copy.
		 * @param string $name Name of the file.
		 */
		$url = apply_filters( 'wpdefcs_sample_image_url', '', $name );

		return is_string( $url ) ? esc_url_raw( $url ) : '';
	}

	/**
	 * The picture, as an image of a block.
	 *
	 * @param array  $attributes Block attributes: "sampleImage" and "sampleAlt".
	 * @param string $css_class  Class of the image.
	 * @param string $style      Inline style of the image, if any.
	 * @return string Empty when the block names no sample, or one no one has.
	 */
	public static function render( array $attributes, string $css_class, string $style = '' ): string {
		$url = self::get_url( $attributes['sampleImage'] ?? '' );

		if ( '' === $url ) {
			return '';
		}

		$alt = is_string( $attributes['sampleAlt'] ?? null ) ? trim( sanitize_text_field( $attributes['sampleAlt'] ) ) : '';

		return sprintf(
			'<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy" decoding="async"%4$s />',
			esc_attr( $css_class ),
			esc_url( $url ),
			esc_attr( $alt ),
			'' !== $style ? ' style="' . esc_attr( $style ) . '"' : ''
		);
	}
}
