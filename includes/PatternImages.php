<?php
/**
 * The pictures that come with the patterns of the plugin.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * A pattern of the plugin may come with pictures, which are files of the
 * plugin (build/patterns/). Its content names them without saying where they
 * are: "{{images}}file" is the address of a picture, and "{{id:file}}" (in
 * quotes) is the ID of a picture a block of the plugin keeps by its ID.
 *
 * While a pattern is only looked at, its pictures are the files of the
 * plugin. When it is used from the library, each picture is copied once into
 * the media library, and the page is made with the copies: from then on the
 * page keeps its pictures whatever the next version of the plugin brings, and
 * its owner changes them as any other.
 */
final class PatternImages {

	/**
	 * The meta that says which picture of the plugin an attachment is a copy
	 * of: the name of the file.
	 */
	const META = '_wpdefcs_pattern_image';

	/**
	 * The name of a picture: small letters, digits and hyphens.
	 */
	const FILE = '[a-z0-9]+(?:-[a-z0-9]+)*\.(?:webp|jpg|png)';

	/**
	 * Where the picture is among the files of the plugin.
	 *
	 * @param string $file Name of the file.
	 * @return string Empty when the plugin has no such picture.
	 */
	public static function get_path( string $file ): string {
		if ( ! preg_match( '/^' . self::FILE . '$/', $file ) ) {
			return '';
		}

		$path = dirname( __DIR__ ) . '/build/patterns/' . $file;

		return is_readable( $path ) ? $path : '';
	}

	/**
	 * The address of the picture among the files of the plugin.
	 *
	 * @param string $file Name of the file.
	 * @return string Empty when the plugin has no such picture.
	 */
	public static function get_url( string $file ): string {
		return '' !== self::get_path( $file ) ? plugins_url( 'build/patterns/' . $file, __DIR__ ) : '';
	}

	/**
	 * Whether a content names pictures of the plugin.
	 *
	 * @param string $content Content of a pattern, as its file has it.
	 * @return bool
	 */
	public static function has_any( string $content ): bool {
		return false !== strpos( $content, '{{images}}' ) || false !== strpos( $content, '"{{id:' ) || false !== strpos( $content, '"sampleImage":"' );
	}

	/**
	 * The content of a pattern with its pictures in the place of their names.
	 *
	 * @param string $content Content of the pattern, as its file has it.
	 * @param bool   $copy    Whether the pictures are the copies of the media
	 *                        library, made now when there are none. Without it
	 *                        nothing is looked for (a pattern is registered at
	 *                        every request): a picture is the file of the
	 *                        plugin, and a block that keeps its picture by the
	 *                        ID has none.
	 * @return string
	 */
	public static function fill( string $content, bool $copy = false ): string {
		if ( ! self::has_any( $content ) ) {
			return $content;
		}

		$content = (string) preg_replace_callback(
			'/\{\{images\}\}(' . self::FILE . ')/',
			static function ( array $found ) use ( $copy ) {
				$id  = $copy ? self::get_copy( $found[1] ) : 0;
				$url = $id ? (string) wp_get_attachment_url( $id ) : self::get_url( $found[1] );

				return esc_url_raw( $url );
			},
			$content
		);

		$content = (string) preg_replace_callback(
			'/"\{\{id:(' . self::FILE . ')\}\}"/',
			static function ( array $found ) use ( $copy ) {
				return (string) ( $copy ? self::get_copy( $found[1] ) : 0 );
			},
			$content
		);

		// The sample of a block is found by the block: it only gets its copy.
		if ( $copy && preg_match_all( '/"sampleImage":"(' . self::FILE . ')"/', $content, $named ) ) {
			foreach ( array_unique( $named[1] ) as $file ) {
				$id = self::get_copy( $file );

				if ( $id && get_post_meta( $id, SampleImage::META, true ) !== $file ) {
					update_post_meta( $id, SampleImage::META, $file );
					delete_transient( 'wpdefcs_sample_' . md5( $file ) );
				}
			}
		}

		return $content;
	}

	/**
	 * The content of a pattern for its preview: as it is registered, but a
	 * block that keeps its picture by the ID is given the number that stands
	 * for the file of the plugin in this request (Design\Picture), so the
	 * preview shows every picture and nothing is written on the site.
	 *
	 * @param string $content Content of the pattern, as its file has it.
	 * @return string
	 */
	public static function fill_for_preview( string $content ): string {
		$content = (string) preg_replace_callback(
			'/"\{\{id:(' . self::FILE . ')\}\}"/',
			static function ( array $found ) {
				return (string) Design\Picture::stand_in( $found[1] );
			},
			$content
		);

		return self::fill( $content );
	}

	/**
	 * The copy of a picture of the plugin in the media library, made when
	 * there is none.
	 *
	 * @param string $file Name of the file.
	 * @return int ID of the attachment; 0 when it could not be made.
	 */
	public static function get_copy( string $file ): int {
		static $known = array();

		if ( ! empty( $known[ $file ] ) ) {
			return $known[ $file ];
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
				'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One picture, by its name.
				'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);

		if ( $found && wp_attachment_is_image( (int) $found[0] ) ) {
			$known[ $file ] = (int) $found[0];

			return $known[ $file ];
		}

		$path = self::get_path( $file );

		if ( '' === $path || ! current_user_can( 'upload_files' ) ) {
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		// The media library takes the file it is given: it gets a copy.
		$temporary = wp_tempnam( $file );

		if ( ! $temporary || ! copy( $path, $temporary ) ) {
			return 0;
		}

		$id = media_handle_sideload(
			array(
				'name'     => $file,
				'tmp_name' => $temporary,
			),
			0,
			ucfirst( str_replace( '-', ' ', (string) pathinfo( $file, PATHINFO_FILENAME ) ) )
		);

		if ( is_wp_error( $id ) ) {
			wp_delete_file( $temporary );

			return 0;
		}

		update_post_meta( $id, self::META, $file );

		$known[ $file ] = (int) $id;

		return $known[ $file ];
	}
}
