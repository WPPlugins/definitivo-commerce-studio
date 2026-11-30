<?php
/**
 * The pictures of a template, brought to the media library of the site.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Templates;

use WPDef\CommerceStudio\SampleImage;
use WPDef\CommerceStudio\SourceCounts;
use WPDef\CommerceStudio\TemplateCatalog;

defined( 'ABSPATH' ) || exit;

/**
 * A pattern of the server comes with its pictures still on the server. When
 * a page that has them is saved, each picture is downloaded once into the
 * media library, and the page is saved with the copy of the site: from then
 * on the page does not depend on the server.
 *
 * A block of the plugin that names a sample picture gets the
 * copy of the site, or the one of the server until there is a copy.
 */
final class Importer {

	/**
	 * The meta that says which picture of the server an attachment is a copy
	 * of: "slug-of-the-pattern/file".
	 */
	const META = '_wpdefcs_template_image';

	/**
	 * The meta the plugin reads to find the copy of a sample
	 * picture: the name of the file (SampleImage::META there).
	 */
	const SAMPLE_META = SampleImage::META;

	/**
	 * The route that brings the pictures of a template put in the editor.
	 */
	const PICTURES_ROUTE = '/template-pictures';

	/**
	 * Where the numbers that stand for the pictures of the server start: far
	 * above the IDs of a site, and a number JavaScript keeps whole.
	 */
	const STAND_IN_BASE = 2000000000000;

	/**
	 * The script that brings the pictures of a pattern put in the editor.
	 */
	const EDITOR_SCRIPT = 'wpdefcs-template-pictures';

	/**
	 * The name of a picture, as a regular expression with no delimiters.
	 */
	const FILE = '[a-z0-9]+(?:-[a-z0-9]+)*\.(?:webp|jpg|png)';

	/**
	 * The drawing that takes the place of a picture that could not be brought.
	 */
	const MISSING = 'includes/assets/picture-missing.svg';

	/**
	 * Absolute path of the plugin's main file.
	 *
	 * @var string
	 */
	private static $file = '';

	/**
	 * Register hooks.
	 *
	 * @param string $file Absolute path of the plugin's main file.
	 */
	public static function register_hooks( string $file ): void {
		self::$file = $file;

		add_filter( 'wp_insert_post_data', array( self::class, 'import_pictures' ), 10, 1 );
		add_filter( 'wpdefcs_sample_image_url', array( self::class, 'get_sample_url' ), 10, 2 );
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'enqueue_editor_script' ) );
	}

	/**
	 * The number that stands for a picture of the server in a block that
	 * takes its picture by the ID: no attachment has it, so the block draws
	 * the place of the photo until the copy of the site takes its place.
	 *
	 * @param string $slug Slug of the pattern.
	 * @param string $file Name of the file.
	 * @return int
	 */
	public static function get_stand_in( string $slug, string $file ): int {
		return self::STAND_IN_BASE + crc32( $slug . '/' . $file );
	}

	/**
	 * The pictures the numbers stand for.
	 *
	 * @return array<int, array{0: string, 1: string}> Slug of the pattern and
	 * name of the file, by the number.
	 */
	private static function get_stand_ins(): array {
		static $map = null;

		if ( null === $map ) {
			$map = array();

			foreach ( Store::get_all() as $slug => $pattern ) {
				foreach ( array_keys( (array) ( $pattern['images'] ?? array() ) ) as $file ) {
					$map[ self::get_stand_in( (string) $slug, (string) $file ) ] = array( (string) $slug, (string) $file );
				}
			}
		}

		return $map;
	}

	/**
	 * The copy of the site of the picture a number stands for, brought when
	 * there is none yet.
	 *
	 * @param int $stand_in The number.
	 * @return int ID of the attachment; 0 when the number is of no picture or
	 * the picture could not be brought.
	 */
	private static function get_copy( int $stand_in ): int {
		$picture = self::get_stand_ins()[ $stand_in ] ?? null;

		return $picture ? self::get_attachment( $picture[0], $picture[1], true ) : 0;
	}

	/**
	 * The script of the editor: a pattern put in a page by the inserter gets
	 * its pictures right away, not only when the page is saved.
	 */
	public static function enqueue_editor_script(): void {
		// Only where a template of the server may have been put in a page: a
		// site that has the copy of one.
		if ( ! TemplateCatalog::is_on() || ! current_user_can( 'upload_files' ) || array() === Store::get_all() ) {
			return;
		}

		wp_enqueue_script(
			self::EDITOR_SCRIPT,
			plugins_url( 'includes/assets/template-pictures.js', self::$file ),
			array( 'wp-api-fetch', 'wp-data', 'wp-block-editor' ),
			(string) filemtime( dirname( self::$file ) . '/includes/assets/template-pictures.js' ),
			true
		);
		wp_add_inline_script(
			self::EDITOR_SCRIPT,
			'window.wpdefcsTemplatePictures = ' . wp_json_encode(
				array(
					'path' => '/' . SourceCounts::ROUTE_NAMESPACE . self::PICTURES_ROUTE,
					'base' => self::STAND_IN_BASE,
				)
			) . ';',
			'before'
		);
	}

	/**
	 * Register the route that brings the pictures of a template the editor
	 * has just put in a page.
	 */
	public static function register_route(): void {
		register_rest_route(
			SourceCounts::ROUTE_NAMESPACE,
			self::PICTURES_ROUTE,
			array(
				'methods'             => 'POST',
				'permission_callback' => static function () {
					return current_user_can( 'edit_posts' ) && current_user_can( 'upload_files' );
				},
				'args'                => array(
					'ids' => array(
						'type'     => 'array',
						'required' => true,
						'maxItems' => 40,
						'items'    => array( 'type' => 'integer' ),
					),
				),
				'callback'            => static function ( \WP_REST_Request $request ) {
					$copies = array();

					foreach ( array_unique( array_map( 'intval', (array) $request['ids'] ) ) as $stand_in ) {
						$copy = TemplateCatalog::is_on() ? self::get_copy( $stand_in ) : 0;

						if ( $copy ) {
							$copies[ (string) $stand_in ] = $copy;
						}
					}

					return rest_ensure_response( array( 'copies' => (object) $copies ) );
				},
			)
		);
	}

	/**
	 * The content of a template of the server, ready to go in a page: every
	 * picture it has is brought to the media library, the addresses become
	 * the ones of the copies, and the blocks that take a picture by its ID
	 * get the ID of the copy. A picture that cannot be brought is never left
	 * on the server, where the visitors of the page would ask for it: its
	 * address becomes the one of a drawing that comes with the plugin, marked
	 * with the picture it stands for (get_missing_url()), and its block gets
	 * the place of the photo. The picture is asked again when the page is saved.
	 *
	 * @param string $slug Slug of the pattern.
	 * @return string Empty when the site has no such pattern.
	 */
	public static function prepare( string $slug ): string {
		$content = Store::get_template( $slug );

		if ( '' === $content || ! TemplateCatalog::is_on() ) {
			return '';
		}

		$images = Store::get_all()[ $slug ]['images'] ?? array();
		$swap   = array();

		foreach ( array_keys( (array) $images ) as $file ) {
			$needs_url = false !== strpos( $content, '{{images}}' . $file );
			$needs_id  = false !== strpos( $content, '"{{id:' . $file . '}}"' );

			if ( ! $needs_url && ! $needs_id ) {
				continue;
			}

			$copy = self::get_attachment( $slug, $file, true );

			$swap[ '{{images}}' . $file ]     = $copy ? (string) wp_get_attachment_url( $copy ) : self::get_missing_url( $slug, $file );
			$swap[ '"{{id:' . $file . '}}"' ] = (string) $copy;
		}

		$content = strtr( $content, $swap );

		// What is left is of a picture the catalog does not list: it cannot
		// be told from another, so it is not brought nor left on the server.
		$content = (string) preg_replace_callback(
			'/\{\{images\}\}(' . self::FILE . ')?/',
			static function ( array $found ) use ( $slug ) {
				return self::get_missing_url( $slug, $found[1] ?? '' );
			},
			$content
		);

		return (string) preg_replace( '/"\{\{id:[a-z0-9-]+\.(?:webp|jpg|png)\}\}"/', '0', $content );
	}

	/**
	 * Bring the pictures of the server a content has, and write the content
	 * with the copies.
	 *
	 * @param array $data The post about to be saved, slashed.
	 * @return array
	 */
	public static function import_pictures( $data ) {
		$content = is_array( $data ) && is_string( $data['post_content'] ?? null ) ? wp_unslash( $data['post_content'] ) : '';
		$base    = TemplateCatalog::get_url();

		if ( '' === $content || 'revision' === ( $data['post_type'] ?? '' ) ) {
			return $data;
		}

		// Who may bring a picture: someone who uploads, on a site connected to
		// the server. For anyone else the copies the site has are used, and
		// what has no copy becomes the drawing: the address of the server is
		// never left in a page, whoever saves it.
		$brings  = TemplateCatalog::is_on() && current_user_can( 'upload_files' );
		$changed = $content;

		if ( false !== strpos( $content, $base ) && preg_match_all( '#' . preg_quote( $base, '#' ) . '([a-z0-9-]+)/images/([a-z0-9-]+\.(?:webp|jpg|png))#', $content, $found, PREG_SET_ORDER ) ) {
			$copies = array();

			foreach ( $found as list( $url, $slug, $file ) ) {
				if ( ! isset( $copies[ $url ] ) ) {
					$copy = self::get_attachment( $slug, $file, $brings );

					// Never left on the server: see prepare().
					$copies[ $url ] = $copy ? (string) wp_get_attachment_url( $copy ) : self::get_missing_url( $slug, $file );
				}
			}

			$changed = strtr( $content, $copies );
		}

		if ( ! $brings ) {
			if ( $changed !== $content ) {
				$data['post_content'] = wp_slash( $changed );
			}

			return $data;
		}

		// The drawings that stand for a picture that could not be brought: each
		// is asked again, and becomes the copy once there is one.
		$missing = self::get_missing_url( '', '' );

		if ( false !== strpos( $changed, $missing ) && preg_match_all( '#' . preg_quote( $missing, '#' ) . '([a-z0-9-]+)/(' . self::FILE . ')#', $changed, $marked, PREG_SET_ORDER ) ) {
			$copies = array();

			foreach ( $marked as list( $url, $slug, $file ) ) {
				if ( ! isset( $copies[ $url ] ) ) {
					$copy           = self::get_attachment( $slug, $file, true );
					$copies[ $url ] = $copy ? (string) wp_get_attachment_url( $copy ) : '';
				}
			}

			$changed = strtr( $changed, array_filter( $copies ) );
		}

		// The numbers that stand for the pictures, in the blocks that take a
		// picture by its ID: each becomes the ID of the copy.
		if ( false !== strpos( $changed, '<!-- wp:wpdefcs/' ) && false !== strpos( $changed, 'd":2' ) ) {
			$changed = (string) preg_replace_callback(
				'/("(?:id|imageId|[A-Za-z]+ImageId)":)(2\d{12})(?=[,}\]])/',
				static function ( array $found ) {
					$copy = self::get_copy( (int) $found[2] );

					return $found[1] . ( $copy ? $copy : $found[2] );
				},
				$changed
			);
		}

		// The samples of the blocks: only brought, the block finds the copy.
		if ( false !== strpos( $content, '"sampleImage"' ) && preg_match_all( '#"sampleImage":"([a-z0-9-]+\.(?:webp|jpg|png))"#', $content, $named ) ) {
			foreach ( array_unique( $named[1] ) as $file ) {
				$sample = Store::get_sample( $file );

				if ( $sample ) {
					self::get_attachment( $sample['slug'], $file, true );
				}
			}
		}

		if ( $changed !== $content ) {
			$data['post_content'] = wp_slash( $changed );
		}

		return $data;
	}

	/**
	 * The address of the sample picture of a block: the copy of the site, or
	 * the picture on the server.
	 *
	 * @param mixed $url  The address others gave; empty when none did.
	 * @param mixed $file Name of the file.
	 * @return mixed
	 */
	public static function get_sample_url( $url, $file ) {
		if ( ( is_string( $url ) && '' !== $url ) || ! is_string( $file ) ) {
			return $url;
		}

		$sample = Store::get_sample( $file );

		if ( ! $sample ) {
			return $url;
		}

		$copy = self::get_attachment( $sample['slug'], $file, false );

		// A copy brought before the plugin knew its own: it is told now,
		// and from then on the picture does not depend on this plugin.
		if ( $copy ) {
			self::mark_sample( $copy, $file );
		}

		if ( $copy ) {
			return (string) wp_get_attachment_url( $copy );
		}

		// The picture of the server, only in the editor of a site that is
		// connected to it: a visitor of the site is never sent to the server,
		// and sees the place of the photo until there is a copy.
		return TemplateCatalog::is_on() && ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) ? Store::get_images_url( $sample['slug'] ) . $file : $url;
	}

	/**
	 * Say that an attachment is the copy of a sample picture of a block, the
	 * way the plugin reads it: the block then shows the copy
	 * by itself, with this plugin connected or not, active or not.
	 *
	 * @param int    $copy ID of the attachment.
	 * @param string $file Name of the file.
	 */
	private static function mark_sample( int $copy, string $file ): void {
		if ( get_post_meta( $copy, self::SAMPLE_META, true ) === $file ) {
			return;
		}

		update_post_meta( $copy, self::SAMPLE_META, $file );
		delete_transient( 'wpdefcs_sample_' . md5( $file ) );
	}

	/**
	 * The address that takes the place of a picture that could not be
	 * brought: a drawing of the plugin, on this site, with the picture it
	 * stands for after it, so the picture is asked again later.
	 *
	 * @param string $slug Slug of the pattern; empty for the start of every such address.
	 * @param string $file Name of the file.
	 * @return string
	 */
	public static function get_missing_url( string $slug, string $file ): string {
		$base = plugins_url( self::MISSING, self::$file ) . '?wpdefcs-picture=';

		return '' === $slug || '' === $file ? $base : $base . $slug . '/' . $file;
	}

	/**
	 * The copy of a picture of the server in the media library.
	 *
	 * @param string $slug   Slug of the pattern.
	 * @param string $file   Name of the file.
	 * @param bool   $import Whether to download the picture when there is no copy.
	 * @return int ID of the attachment; 0 when there is none.
	 */
	private static function get_attachment( string $slug, string $file, bool $import ): int {
		static $known = array();

		$key = $slug . '/' . $file;

		if ( ! empty( $known[ $key ] ) ) {
			return $known[ $key ];
		}

		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One picture, by its origin.
				'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);

		if ( $found ) {
			$known[ $key ] = (int) $found[0];

			return $known[ $key ];
		}

		// Only a picture the signed template lists is asked of the server, and
		// one that could not be brought is not asked for again for a while.
		if ( ! $import || ! isset( Store::get_all()[ $slug ]['hashes'][ $file ] ) || get_transient( 'wpdefcs_template_miss_' . md5( $key ) ) ) {
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$temporary = download_url( Store::get_images_url( $slug ) . $file, 30 );

		if ( is_wp_error( $temporary ) ) {
			set_transient( 'wpdefcs_template_miss_' . md5( $key ), 1, 10 * MINUTE_IN_SECONDS );

			return 0;
		}

		// A picture changed on the server is not the one the pattern has.
		if ( ! Store::is_picture( $slug, $file, $temporary ) ) {
			wp_delete_file( $temporary );
			set_transient( 'wpdefcs_template_miss_' . md5( $key ), 1, 10 * MINUTE_IN_SECONDS );

			return 0;
		}

		$title = ucfirst( str_replace( '-', ' ', (string) pathinfo( $file, PATHINFO_FILENAME ) ) );
		$copy  = media_handle_sideload(
			array(
				'name'     => $file,
				'tmp_name' => $temporary,
			),
			0,
			$title
		);

		if ( is_wp_error( $copy ) ) {
			wp_delete_file( $temporary );
			set_transient( 'wpdefcs_template_miss_' . md5( $key ), 1, 10 * MINUTE_IN_SECONDS );

			return 0;
		}

		update_post_meta( $copy, self::META, $key );
		update_post_meta( $copy, '_wp_attachment_image_alt', Store::get_alt( $slug, $file ) );

		if ( Store::get_sample( $file ) ) {
			self::mark_sample( (int) $copy, $file );
		}

		$known[ $key ] = (int) $copy;

		return $known[ $key ];
	}
}
