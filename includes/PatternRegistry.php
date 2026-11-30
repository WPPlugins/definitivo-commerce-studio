<?php
/**
 * Block pattern registration.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the plugin's patterns, which are whole landing pages.
 *
 * Each file in patterns/{free,pro}/landing-pages/ returns the arguments for
 * register_block_pattern(), so titles and content can use translation
 * functions. The file name becomes the pattern slug.
 */
final class PatternRegistry {

	/**
	 * Pattern category slug.
	 */
	const CATEGORY = 'definitivo-commerce-studio';

	/**
	 * The category of the patterns of the paid tier, which the library marks.
	 */
	const PAID_CATEGORY = 'wpdefcs-pro';

	/**
	 * The page that sells the paid plugin, where the library sends who opens
	 * a landing page that comes with it. Without an address (the filter
	 * "wpdefcs_pro_url" replaces it, and may empty it), the library has no
	 * button to it and shows none of the paid pages this plugin names (see
	 * get_showcase()).
	 */
	const PRO_URL = 'https://wpdefinitivo.com/en/commerce-studio-pro/';

	/**
	 * The folders of the patterns directory: the patterns of this plugin are
	 * the free ones, in their own folder (the paid ones come with the paid
	 * plugin, which registers them itself) and, inside it, what a pattern is: a
	 * whole landing page, the header or the footer of one, or a template of a
	 * page of the store. A landing page is a pattern for the content of a page
	 * ("blockTypes" has core/post-content) and a template says the template of
	 * the site it is for ("templateTypes"): both are what the library lists.
	 */
	const TIER   = 'free';
	const GROUPS = array( 'landing-pages', 'headers', 'footers', 'templates' );

	/**
	 * The filter of the library for the templates of the pages of the store.
	 */
	const STORE_TOPIC = 'wpdefcs-store';

	/**
	 * The filter of the landing pages of a campaign: written by hand, as the
	 * general ones, with some blocks that show products. The library asks for
	 * no product when one is used: its blocks of product come empty, for the
	 * owner to choose the products in the editor.
	 */
	const CAMPAIGN_TOPIC = 'wpdefcs-campaign';

	/**
	 * Absolute path to the patterns directory.
	 *
	 * @var string
	 */
	private $directory;

	/**
	 * The patterns that come with pictures: the file of each, by its slug.
	 *
	 * @var array<string, string>
	 */
	private $with_pictures = array();

	/**
	 * The patterns that are one of the colors of a page: by the slug of each,
	 * the group they are of, the name of the page without its color, the name
	 * of the color and the two colors that show it.
	 *
	 * @var array<string, array<string, string>>
	 */
	private $variants = array();

	/**
	 * Constructor.
	 *
	 * @param string $directory Absolute path to the patterns directory.
	 */
	public function __construct( string $directory ) {
		$this->directory = $directory;
	}

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		// The files of the patterns are read where a pattern is chosen or
		// drawn alone, not for every page of the site.
		if ( self::is_needed() ) {
			add_action( 'init', array( $this, 'register_patterns' ) );
		}

		add_action( 'rest_api_init', array( $this, 'register_patterns' ) );
	}

	/**
	 * Whether this request is one that may need the patterns from its start:
	 * the admin, or the preview of the library, which draws one pattern in a
	 * page of the site. The REST API, which the editor asks, registers them
	 * by its own hook.
	 *
	 * @return bool
	 */
	public static function is_needed(): bool {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only whether the preview is asked; the preview verifies its nonce.
		return is_admin() || isset( $_GET[ PatternLibrary::QUERY ] );
	}

	/**
	 * Register the pattern category and every pattern file.
	 */
	public function register_patterns(): void {
		// Once in a request: the admin fires both of its hooks.
		if ( \WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( self::CATEGORY ) ) {
			return;
		}

		register_block_pattern_category(
			self::CATEGORY,
			array(
				'label'       => __( 'Definitivo Commerce Studio', 'definitivo-commerce-studio' ),
				'description' => __( 'Landing pages built with Definitivo Commerce Studio blocks.', 'definitivo-commerce-studio' ),
			)
		);

		foreach ( self::GROUPS as $group ) {
			$files = glob( $this->directory . '/' . self::TIER . '/' . $group . '/*.php' );

			foreach ( $files ? $files : array() as $file ) {
				$this->register_pattern_file( $file );
			}
		}
	}

	/**
	 * What the library has: the landing page that reads a product of the store
	 * (its name, its price, its photos), the one written by hand, with nothing
	 * from a product, the one of a campaign, written by hand with blocks that
	 * show products, and the template of a page of the store, such as the one
	 * of every product. They are the filters of the library: a landing page
	 * names its filter among its categories, and a template, which says the
	 * template of the site it is for ("templateTypes"), is of the last one. They are not registered as pattern
	 * categories, so the inserter of WordPress, which lists every category that
	 * is, shows the landing pages under the category of the plugin alone.
	 *
	 * @return array<string, string> Label by slug.
	 */
	public static function get_topics(): array {
		return array(
			'wpdefcs-product'    => __( 'Product Landing Pages', 'definitivo-commerce-studio' ),
			'wpdefcs-general'    => __( 'General Landing Pages', 'definitivo-commerce-studio' ),
			self::CAMPAIGN_TOPIC => __( 'Campaign Landing Pages', 'definitivo-commerce-studio' ),
			self::STORE_TOPIC    => __( 'Store Templates', 'definitivo-commerce-studio' ),
		);
	}

	/**
	 * What one entry of each filter is called: the library says it on the
	 * picture of each entry, so its kind is known when no filter is chosen.
	 *
	 * @return array<string, string> Label by slug.
	 */
	public static function get_kinds(): array {
		return array(
			'wpdefcs-product'    => __( 'Product Landing Page', 'definitivo-commerce-studio' ),
			'wpdefcs-general'    => __( 'General Landing Page', 'definitivo-commerce-studio' ),
			self::CAMPAIGN_TOPIC => __( 'Campaign Landing Page', 'definitivo-commerce-studio' ),
			self::STORE_TOPIC    => __( 'Store Template', 'definitivo-commerce-studio' ),
		);
	}

	/**
	 * Where a visitor of the library is sent to get the paid plugin.
	 *
	 * @return string
	 */
	public static function get_pro_url(): string {
		/**
		 * The address of the page that sells the paid plugin.
		 *
		 * @since 0.1.0
		 *
		 * @param string $url The address.
		 */
		return esc_url_raw( (string) apply_filters( 'wpdefcs_pro_url', self::PRO_URL ) );
	}

	/**
	 * The landing pages of the paid tier that this site does not have, for the
	 * library to show: slug, title, description, keywords and topics. The
	 * picture of each one comes with the script of the library, by its slug
	 * (src/library/showcase/).
	 *
	 * The ones this plugin names are shown only when there is where to get
	 * them: while the paid plugin has no page that sells it (the address is
	 * empty), none of them is shown. The ones the templates server lists are
	 * shown once an administrator turned their list on, each with the address
	 * of its picture.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function get_showcase(): array {
		// The pages this plugin names are shown only when there is where to get
		// them; the ones of the templates server, once an administrator turned
		// their list on (TemplateCatalog).
		$file    = $this->directory . '/showcase.php';
		$entries = '' !== self::get_pro_url() && is_readable( $file ) ? require $file : array();
		$entries = array_merge( is_array( $entries ) ? $entries : array(), TemplateCatalog::get_entries() );
		$known   = \WP_Block_Patterns_Registry::get_instance();
		$topics  = array_keys( self::get_topics() );
		$list    = array();

		foreach ( is_array( $entries ) ? $entries : array() as $slug => $entry ) {
			// A page this site has is shown as it is, not as a picture.
			if ( $known->is_registered( self::CATEGORY . '/' . $slug ) ) {
				continue;
			}

			$list[] = array(
				'slug'        => (string) $slug,
				'title'       => (string) ( $entry['title'] ?? '' ),
				'description' => (string) ( $entry['description'] ?? '' ),
				'keywords'    => array_values( (array) ( $entry['keywords'] ?? array() ) ),
				'topics'      => array_values( array_intersect( (array) ( $entry['categories'] ?? array() ), $topics ) ),
				// The address of its picture, when it does not come with the library.
				'image'       => (string) ( $entry['image'] ?? '' ),
			);
		}

		return $list;
	}

	/**
	 * The sections, which are parts of a page, for the screen of the plugin to
	 * present: the ones this site has (the header and the footer of a page,
	 * and the ones a plugin registered under the category of this one), which
	 * the inserter of the editor lists, and the ones of the paid plugin the
	 * templates server lists, once an administrator turned their list on.
	 *
	 * @param array<string, string> $pictures Address of a picture by slug, for
	 *                                        the ones this site has.
	 * @return array<int, array<string, mixed>> Slug, title, description, address
	 *                                          of a picture (empty for none),
	 *                                          whether it is of the paid tier and
	 *                                          whether this site does not have it.
	 */
	public function get_sections( array $pictures = array() ): array {
		$list = array();
		$has  = array();

		foreach ( \WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			$name       = (string) ( $pattern['name'] ?? '' );
			$categories = (array) ( $pattern['categories'] ?? array() );

			// A landing page is for the content of a page, and a template says
			// the template of the site it is for: what is left is a section.
			if ( 0 !== strpos( $name, self::CATEGORY . '/' ) || ! in_array( self::CATEGORY, $categories, true ) || in_array( 'core/post-content', (array) ( $pattern['blockTypes'] ?? array() ), true ) || ! empty( $pattern['templateTypes'] ) ) {
				continue;
			}

			$slug         = substr( $name, strlen( self::CATEGORY ) + 1 );
			$has[ $slug ] = true;
			$list[]       = array(
				'slug'        => $slug,
				'title'       => (string) ( $pattern['title'] ?? '' ),
				'description' => (string) ( $pattern['description'] ?? '' ),
				'image'       => (string) ( $pictures[ $slug ] ?? '' ),
				'isPaid'      => in_array( self::PAID_CATEGORY, $categories, true ),
				'isLocked'    => false,
			);
		}

		foreach ( TemplateCatalog::get_sections() as $slug => $entry ) {
			if ( isset( $has[ $slug ] ) ) {
				continue;
			}

			$list[] = array(
				'slug'        => (string) $slug,
				'title'       => (string) ( $entry['title'] ?? '' ),
				'description' => (string) ( $entry['description'] ?? '' ),
				'image'       => (string) ( $entry['image'] ?? '' ),
				'isPaid'      => true,
				'isLocked'    => true,
			);
		}

		return $list;
	}

	/**
	 * The patterns that are one of the colors of a page, which the library
	 * shows as one entry with its colors to choose from. A pattern file says
	 * it under "variant": the group (the same in every color of the page),
	 * the name of the page, the name of the color, the color of the page and
	 * the one of its accent.
	 *
	 * @return array<string, array{group: string, name: string, label: string, color: string, accent: string}>
	 */
	public function get_variants(): array {
		return $this->variants;
	}

	/**
	 * The slugs of the patterns that come with pictures, which the library
	 * asks to be made ready before it uses them.
	 *
	 * @return string[]
	 */
	public function get_slugs_with_pictures(): array {
		return array_keys( $this->with_pictures );
	}

	/**
	 * The content of a pattern that comes with pictures, ready to go in a
	 * page: every picture has its copy in the media library.
	 *
	 * @param string $slug Slug of the pattern.
	 * @return string Empty when no pattern with pictures has the slug.
	 */
	public function get_ready_content( string $slug ): string {
		$pattern = isset( $this->with_pictures[ $slug ] ) ? require $this->with_pictures[ $slug ] : null;

		return is_array( $pattern ) ? PatternImages::fill( (string) ( $pattern['content'] ?? '' ), true ) : '';
	}

	/**
	 * The content of a pattern that comes with pictures, for its preview:
	 * every picture is the file of the plugin, the ones a block keeps by the
	 * ID included.
	 *
	 * @param string $slug Slug of the pattern.
	 * @return string Empty when no pattern with pictures has the slug.
	 */
	public function get_preview_content( string $slug ): string {
		$pattern = isset( $this->with_pictures[ $slug ] ) ? require $this->with_pictures[ $slug ] : null;

		return is_array( $pattern ) ? PatternImages::fill_for_preview( (string) ( $pattern['content'] ?? '' ) ) : '';
	}

	/**
	 * Register the pattern described by one file.
	 *
	 * @param string $file Absolute path to the pattern file.
	 */
	private function register_pattern_file( string $file ): void {
		$pattern = require $file;

		if ( ! is_array( $pattern ) || empty( $pattern['title'] ) || empty( $pattern['content'] ) ) {
			return;
		}

		// A pattern that comes with pictures names them, not where they are:
		// until it is used, they are the files of the plugin.
		if ( PatternImages::has_any( (string) $pattern['content'] ) ) {
			$this->with_pictures[ basename( $file, '.php' ) ] = $file;
			$pattern['content']                               = PatternImages::fill( (string) $pattern['content'] );
		}

		// What the library needs to show the colors of a page as one entry is
		// kept apart: it is not of the pattern as WordPress knows it.
		if ( is_array( $pattern['variant'] ?? null ) ) {
			$variant = $pattern['variant'];
			$group   = sanitize_key( (string) ( $variant['group'] ?? '' ) );
			$label   = sanitize_text_field( (string) ( $variant['label'] ?? '' ) );

			if ( '' !== $group && '' !== $label ) {
				$this->variants[ basename( $file, '.php' ) ] = array(
					'group'  => $group,
					'name'   => sanitize_text_field( (string) ( $variant['name'] ?? '' ) ),
					'label'  => $label,
					'color'  => (string) sanitize_hex_color( (string) ( $variant['color'] ?? '' ) ),
					'accent' => (string) sanitize_hex_color( (string) ( $variant['accent'] ?? '' ) ),
				);
			}
		}

		unset( $pattern['variant'] );

		$pattern['categories'] = array_values(
			array_unique(
				array_merge(
					array( self::CATEGORY ),
					$pattern['categories'] ?? array()
				)
			)
		);

		register_block_pattern(
			'definitivo-commerce-studio/' . basename( $file, '.php' ),
			$pattern
		);
	}
}
