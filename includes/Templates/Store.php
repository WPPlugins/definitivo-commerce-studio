<?php
/**
 * The templates this site brought from the templates server.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Templates;

use WPDef\CommerceStudio\PatternRegistry;
use WPDef\CommerceStudio\TemplateCatalog;

defined( 'ABSPATH' ) || exit;

/**
 * The library lists the templates of the server by their catalog
 * (TemplateCatalog), which is small. The content of a template is asked of
 * the server only when the template is used: it is a file of its own, signed
 * by who makes the templates (Signature), and the site keeps a copy of it, so
 * a page never waits for the server.
 *
 * Nothing is asked of the server before an administrator turns the list on,
 * and nothing about the site is sent: every request says only which plugin
 * asks.
 *
 * The copies are options "wpdefcs_template_*" and "wpdefcs_templates", which
 * the uninstall of the plugin removes.
 */
final class Store {

	/**
	 * The option with what the site has: the version, the pictures and the
	 * samples of each template brought, by slug.
	 */
	const OPTION = 'wpdefcs_templates';

	/**
	 * The start of the name of the option with the content of a template.
	 */
	const CONTENT = 'wpdefcs_template_';

	/**
	 * What the copy keeps of each template. A copy made by a version of the
	 * plugin that kept something else is brought again when it is used.
	 */
	const FORMAT = 1;

	/**
	 * The most a JSON file of the server may weigh, and a picture.
	 */
	const MAX_JSON    = 2 * MB_IN_BYTES;
	const MAX_PICTURE = 8 * MB_IN_BYTES;

	/**
	 * What a slug and the name of a picture look like.
	 */
	const SLUG = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';
	const FILE = '/^[a-z0-9]+(?:-[a-z0-9]+)*\.(?:webp|jpg|png)$/';

	/**
	 * The blocks a template of the server may have: the ones of WordPress, of
	 * WooCommerce and of this plugin, less the ones that take any markup, run
	 * a shortcode or bring a page of another site.
	 */
	const BLOCKS     = '#^(?:core|woocommerce|wpdefcs)/[a-z0-9-]+$#';
	const NOT_BLOCKS = array( 'core/html', 'core/shortcode', 'core/freeform', 'core/embed', 'core/block', 'core/legacy-widget', 'core/widget-group', 'core/missing', 'core/template-part', 'core/rss' );

	/**
	 * The version of the plugin, which a template may ask for.
	 *
	 * @var string
	 */
	private static $version = '';

	/**
	 * Register hooks.
	 *
	 * @param string $file Absolute path of the plugin's main file.
	 */
	public static function register_hooks( string $file ): void {
		$data          = get_file_data( $file, array( 'version' => 'Version' ) );
		self::$version = (string) ( $data['version'] ?? '' );

		add_filter( 'http_request_args', array( self::class, 'set_request_args' ), 10, 2 );
		// After the patterns that come in the plugin, and only where a pattern
		// is chosen or drawn alone: the admin, the REST API the editor asks
		// and the preview of the library. A page of the site is drawn with no
		// word from the server and no query for them.
		if ( PatternRegistry::is_needed() ) {
			add_action( 'init', array( self::class, 'register_patterns' ), 20 );
		}

		add_action( 'rest_api_init', array( self::class, 'register_patterns' ), 20 );
	}

	/**
	 * Every request to the server, the ones that bring the pictures
	 * included, says only which plugin asks, and reads no more than a
	 * picture may weigh.
	 *
	 * @param mixed $args The arguments of the request.
	 * @param mixed $url  The address asked.
	 * @return mixed
	 */
	public static function set_request_args( $args, $url ) {
		if ( ! is_array( $args ) || ! is_string( $url ) || 0 !== strpos( $url, TemplateCatalog::get_url() ) ) {
			return $args;
		}

		$args['user-agent'] = TemplateCatalog::USER_AGENT;

		if ( empty( $args['limit_response_size'] ) ) {
			$args['limit_response_size'] = self::MAX_PICTURE;
		}

		return $args;
	}

	/**
	 * The address of the folder of the pictures of a template.
	 *
	 * @param string $slug Slug of the template.
	 * @return string
	 */
	public static function get_images_url( string $slug ): string {
		return TemplateCatalog::get_url() . $slug . '/images/';
	}

	/**
	 * A JSON file of the server, taken only when it has the signature of who
	 * makes the templates: the signature is the file beside it, and it is
	 * checked over the file as the server gave it.
	 *
	 * @param string $path Path of the file, from the address of the server.
	 * @return array|null Null when it cannot be read, or when it is not signed
	 *                    as it is.
	 */
	public static function get_json( string $path ): ?array {
		$text = self::get_text( $path, self::MAX_JSON );

		if ( '' === $text || ! Signature::is_good( $text, self::get_text( $path . Signature::SUFFIX, KB_IN_BYTES ) ) ) {
			return null;
		}

		$data = json_decode( $text, true );

		return is_array( $data ) ? $data : null;
	}

	/**
	 * A text file of the server.
	 *
	 * @param string $path  Path of the file, from the address of the server.
	 * @param int    $limit The most of it that is read, in bytes.
	 * @return string Empty when it cannot be read.
	 */
	private static function get_text( string $path, int $limit ): string {
		$response = wp_safe_remote_get(
			TemplateCatalog::get_url() . ltrim( $path, '/' ),
			array(
				'timeout'             => 15,
				'limit_response_size' => $limit,
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return '';
		}

		return (string) wp_remote_retrieve_body( $response );
	}

	/**
	 * The templates the site has a copy of, by slug: the version, the text
	 * of each picture, the samples and the SHA-256 of the pictures.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		$stored = get_option( self::OPTION );

		return is_array( $stored ) && self::FORMAT === (int) ( $stored['format'] ?? 0 ) && is_array( $stored['templates'] ?? null ) ? $stored['templates'] : array();
	}

	/**
	 * Whether the site has the copy of a template, in the version the server
	 * lists.
	 *
	 * @param string $slug Slug of the template.
	 * @return bool
	 */
	public static function has( string $slug ): bool {
		$have  = self::get_all()[ $slug ] ?? null;
		$entry = TemplateCatalog::get_all()[ $slug ] ?? null;

		// A template the server no longer lists, or cannot list now, stays
		// as the site has it.
		return is_array( $have ) && false !== get_option( self::CONTENT . $slug ) && ( ! is_array( $entry ) || (int) $entry['version'] === (int) $have['version'] );
	}

	/**
	 * Bring a template from the server, when the site has no copy of it in
	 * the version the server lists.
	 *
	 * @param string $slug Slug of the template.
	 * @return bool False when the site may not have it, or it could not be
	 *              brought; a copy the site had stays.
	 */
	public static function fetch( string $slug ): bool {
		if ( ! preg_match( self::SLUG, $slug ) || ! TemplateCatalog::is_on() ) {
			return false;
		}

		$entry = TemplateCatalog::get_all()[ $slug ] ?? null;
		$have  = self::get_all()[ $slug ] ?? null;

		// The tier is asked before the copy: a template of the paid tier the
		// site brought while it could is not used for something new once it
		// no longer can. With no list to read, the tier is the one the copy
		// was brought with.
		$tier = is_array( $entry ) ? $entry : ( is_array( $have ) && isset( $have['tier'] ) ? array( 'tier' => $have['tier'] ) : null );

		if ( is_array( $tier ) && ! TemplateCatalog::may_use( $tier ) ) {
			return false;
		}

		if ( self::has( $slug ) ) {
			return true;
		}

		if ( ! is_array( $entry ) || ! self::is_met( (string) $entry['requires'] ) ) {
			return false;
		}

		$pattern = self::get_json( $slug . '/pattern.json' );

		// A signed file is of the template it says it is, in the version it
		// says: one put in the place of another is not taken.
		if ( ! is_array( $pattern ) || ( $pattern['slug'] ?? '' ) !== $slug || (int) ( $pattern['version'] ?? 0 ) !== (int) $entry['version'] ) {
			return false;
		}

		$content = self::clean_content( is_string( $pattern['content'] ?? null ) ? $pattern['content'] : '' );

		if ( '' === $content ) {
			return false;
		}

		$images             = self::read_images( $pattern['images'] ?? array() );
		$templates          = self::get_all();
		$templates[ $slug ] = array(
			'version' => (int) $entry['version'],
			'tier'    => (string) $entry['tier'],
			'images'  => $images['all'],
			'samples' => $images['samples'],
			// The SHA-256 of each picture, which the signed file says.
			'hashes'  => $images['hashes'],
		);

		update_option( self::CONTENT . $slug, $content, false );
		update_option(
			self::OPTION,
			array(
				'format'    => self::FORMAT,
				'templates' => $templates,
			),
			false
		);

		return true;
	}

	/**
	 * Bring the sections the site may use and has no copy of. A landing page
	 * is brought when the library uses it; a section is put in a page by the
	 * inserter of the editor, which lists only what the site already has.
	 *
	 * Nothing is asked of the server for a section the site has.
	 *
	 * @return int How many were brought.
	 */
	public static function fetch_sections(): int {
		$brought = 0;

		foreach ( TemplateCatalog::get_all() as $slug => $entry ) {
			if ( 'section' === $entry['type'] && TemplateCatalog::may_use( $entry ) && ! self::has( (string) $slug ) && self::fetch( (string) $slug ) ) {
				++$brought;
			}
		}

		return $brought;
	}

	/**
	 * The content of a template as the server gave it: "{{images}}" stands
	 * for the address of the folder of its pictures, and "{{id:file}}", as
	 * the value of an attribute, for the ID a picture has in the media
	 * library.
	 *
	 * @param string $slug Slug of the template.
	 * @return string Empty when the site has no copy of it.
	 */
	public static function get_template( string $slug ): string {
		$content = isset( self::get_all()[ $slug ] ) ? get_option( self::CONTENT . $slug ) : '';

		return is_string( $content ) ? $content : '';
	}

	/**
	 * The content of a template as it is registered and previewed: its
	 * pictures are the ones of the server, and a block that takes a picture
	 * of the media library has a number that stands for it. The pictures
	 * come to the site when the template is used (Importer).
	 *
	 * @param string $slug Slug of the template.
	 * @return string Empty when the site has no copy of it.
	 */
	public static function get_content( string $slug ): string {
		$content = str_replace( '{{images}}', self::get_images_url( $slug ), self::get_template( $slug ) );

		return (string) preg_replace_callback(
			'/"\{\{id:([a-z0-9-]+\.(?:webp|jpg|png))\}\}"/',
			static function ( array $found ) use ( $slug ) {
				return (string) Importer::get_stand_in( $slug, $found[1] );
			},
			$content
		);
	}

	/**
	 * The template that has a picture a block names as its sample, and the
	 * text that stands for the picture.
	 *
	 * @param string $file Name of the file.
	 * @return array{slug: string, alt: string}|null
	 */
	public static function get_sample( string $file ): ?array {
		foreach ( self::get_all() as $slug => $template ) {
			if ( in_array( $file, (array) ( $template['samples'] ?? array() ), true ) ) {
				return array(
					'slug' => (string) $slug,
					'alt'  => (string) ( $template['images'][ $file ] ?? '' ),
				);
			}
		}

		return null;
	}

	/**
	 * The text that stands for a picture of a template.
	 *
	 * @param string $slug Slug of the template.
	 * @param string $file Name of the file.
	 * @return string
	 */
	public static function get_alt( string $slug, string $file ): string {
		$images = self::get_all()[ $slug ]['images'] ?? array();

		return is_string( $images[ $file ] ?? null ) ? $images[ $file ] : '';
	}

	/**
	 * Whether a file is the picture of a template as it left who made it:
	 * the signed file of the template says the SHA-256 of each of its
	 * pictures.
	 *
	 * @param string $slug Slug of the template.
	 * @param string $file Name of the picture.
	 * @param string $path Where the file brought from the server is.
	 * @return bool False for a picture changed on the server, or one the
	 *              template does not say the SHA-256 of.
	 */
	public static function is_picture( string $slug, string $file, string $path ): bool {
		$expected = (string) ( self::get_all()[ $slug ]['hashes'][ $file ] ?? '' );

		return '' !== $expected && is_readable( $path ) && hash_equals( $expected, (string) hash_file( 'sha256', $path ) );
	}

	/**
	 * Whether this site has what a template needs: the version of the plugin
	 * it was made with, or a newer one.
	 *
	 * @param string $requires The version the template asks for; empty for any.
	 * @return bool
	 */
	public static function is_met( string $requires ): bool {
		if ( '' === $requires || '' === self::$version || ! preg_match( '/^\d+(?:\.\d+){0,3}$/', $requires ) ) {
			return true;
		}

		return version_compare( self::$version, $requires, '>=' );
	}

	/**
	 * Register the templates the site has a copy of and may use, as patterns
	 * of the plugin: one of a page goes to the library, and one of a section
	 * to the inserter. Their pictures are on the server until a page that
	 * has them is saved (Importer).
	 */
	public static function register_patterns(): void {
		if ( ! TemplateCatalog::is_on() ) {
			return;
		}

		$registry = \WP_Block_Patterns_Registry::get_instance();
		$catalog  = TemplateCatalog::get_all();

		foreach ( array_keys( self::get_all() ) as $slug ) {
			$name    = PatternRegistry::CATEGORY . '/' . $slug;
			$entry   = $catalog[ $slug ] ?? null;
			$content = is_array( $entry ) && TemplateCatalog::may_use( $entry ) && self::is_met( (string) $entry['requires'] ) && ! $registry->is_registered( $name ) ? self::get_content( (string) $slug ) : '';

			if ( '' === $content ) {
				continue;
			}

			$settings = array(
				'title'         => $entry['title'],
				'description'   => $entry['description'],
				'keywords'      => $entry['keywords'],
				'categories'    => array_values(
					array_unique(
						array_merge(
							array( PatternRegistry::CATEGORY ),
							'pro' === $entry['tier'] ? array( PatternRegistry::PAID_CATEGORY ) : array(),
							$entry['categories']
						)
					)
				),
				'viewportWidth' => $entry['viewportWidth'],
				'content'       => $content,
			);

			if ( 'page' === $entry['type'] ) {
				$settings['blockTypes'] = array( 'core/post-content' );
				$settings['postTypes']  = array( 'page' );
			}

			register_block_pattern( $name, $settings );
		}
	}

	/**
	 * Forget the copies of the templates.
	 */
	public static function clear(): void {
		foreach ( array_keys( self::get_all() ) as $slug ) {
			delete_option( self::CONTENT . $slug );
		}

		delete_option( self::OPTION );
	}

	/**
	 * The content of a template, as the site keeps it: what comes from the
	 * server is not trusted. A block that is not allowed is left out with
	 * what it holds, and the markup of the others keeps only what a post may
	 * have (no script, no handler of events, no address that runs code). The
	 * attributes stay as they are: each block escapes its own when it draws.
	 *
	 * @param string $content The content the server gave.
	 * @return string Empty when nothing is left.
	 */
	public static function clean_content( string $content ): string {
		if ( '' === trim( $content ) || strlen( $content ) > self::MAX_JSON ) {
			return '';
		}

		// A color with transparency is not an attack: without it, the blocks of the
		// editor that have one would come out with a markup they do not accept.
		add_filter( 'safecss_filter_attr_allow_css', array( __CLASS__, 'allow_colors' ), 10, 2 );

		$clean = static function ( array $blocks ) use ( &$clean ): array {
			$kept = array();

			foreach ( $blocks as $block ) {
				$name = $block['blockName'] ?? null;

				// What is between two blocks is only the space between them.
				if ( null === $name ) {
					if ( '' === trim( (string) ( $block['innerHTML'] ?? '' ) ) ) {
						$kept[] = $block;
					}

					continue;
				}

				if ( ! is_string( $name ) || ! preg_match( self::BLOCKS, $name ) || in_array( $name, self::NOT_BLOCKS, true ) ) {
					continue;
				}

				$inner = $clean( (array) ( $block['innerBlocks'] ?? array() ) );

				// A block left out takes its place in the markup with it.
				if ( count( $inner ) !== count( (array) ( $block['innerBlocks'] ?? array() ) ) ) {
					continue;
				}

				$block['innerBlocks']  = $inner;
				$block['innerHTML']    = wp_kses_post( (string) ( $block['innerHTML'] ?? '' ) );
				$block['innerContent'] = array_map(
					static function ( $piece ) {
						return is_string( $piece ) ? wp_kses_post( $piece ) : null;
					},
					(array) ( $block['innerContent'] ?? array() )
				);
				$block['attrs']        = is_array( $block['attrs'] ?? null ) ? $block['attrs'] : array();
				$kept[]                = $block;
			}

			return $kept;
		};

		$cleaned = trim( serialize_blocks( $clean( parse_blocks( $content ) ) ) );

		remove_filter( 'safecss_filter_attr_allow_css', array( __CLASS__, 'allow_colors' ), 10 );

		return $cleaned;
	}

	/**
	 * Lets a declaration of style keep a color written as rgb(), rgba(),
	 * hsl() or hsla(): WordPress takes out any declaration with a function it
	 * does not know, and these are only numbers. Whatever else the
	 * declaration has is judged as WordPress judges it.
	 *
	 * @param mixed $allow Whether WordPress keeps the declaration.
	 * @param mixed $css   The declaration, without the functions WordPress knows.
	 * @return bool
	 */
	public static function allow_colors( $allow, $css ): bool {
		if ( $allow || ! is_string( $css ) ) {
			return (bool) $allow;
		}

		$rest = preg_replace( '#\b(?:rgb|hsl)a?\(\s*[0-9.]+(?:deg|%)?(?:\s*[,/\s]\s*[0-9.]+%?){2,3}\s*\)#i', '', $css );

		return is_string( $rest ) && $rest !== $css && ! preg_match( '%[\\\\\(&=}]|/\*%', $rest );
	}

	/**
	 * The pictures a template lists: the text of each by its file, and the
	 * ones a block names as its sample.
	 *
	 * @param mixed $images What pattern.json says.
	 * @return array{all: array<string, string>, samples: string[], hashes: array<string, string>}
	 */
	private static function read_images( $images ): array {
		$all     = array();
		$samples = array();
		$hashes  = array();

		foreach ( (array) $images as $image ) {
			$file = is_array( $image ) && is_string( $image['file'] ?? null ) ? $image['file'] : '';

			if ( ! preg_match( self::FILE, $file ) ) {
				continue;
			}

			$all[ $file ] = sanitize_text_field( (string) ( $image['alt'] ?? '' ) );

			if ( ! empty( $image['sample'] ) ) {
				$samples[] = $file;
			}

			if ( is_string( $image['sha256'] ?? null ) && preg_match( '/^[a-f0-9]{64}$/', $image['sha256'] ) ) {
				$hashes[ $file ] = $image['sha256'];
			}
		}

		return array(
			'all'     => $all,
			'samples' => $samples,
			'hashes'  => $hashes,
		);
	}
}
