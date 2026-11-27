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
	 * The page that sells the paid plugin: its page in the WooCommerce
	 * Marketplace, which serves the two places this plugin is given in (a link
	 * out of the Marketplace is not accepted there, and WordPress.org takes one
	 * to it). It is empty until the paid plugin has that page, and the library
	 * then shows nothing of the paid plugin (see get_showcase()); the filter
	 * "wpdefcs_pro_url" replaces it.
	 */
	const PRO_URL = '';

	/**
	 * The folders of the patterns directory: the patterns of this plugin are
	 * the free ones, in their own folder (the paid ones come with the paid
	 * plugin, which registers them itself) and, inside it, what a pattern is: a
	 * whole landing page, or the header or the footer of one. A landing page is
	 * a pattern for the content of a page ("blockTypes" has core/post-content),
	 * which is what the library lists.
	 */
	const TIER   = 'free';
	const GROUPS = array( 'landing-pages', 'headers', 'footers' );

	/**
	 * Absolute path to the patterns directory.
	 *
	 * @var string
	 */
	private $directory;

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
		add_action( 'init', array( $this, 'register_patterns' ) );
	}

	/**
	 * Register the pattern category and every pattern file.
	 */
	public function register_patterns(): void {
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
	 * What a landing page is for: the filters of the library, by the slug a
	 * pattern names among its categories. They are not registered as pattern
	 * categories, so the inserter of WordPress, which lists every category that
	 * is, shows the landing pages under the category of the plugin alone.
	 *
	 * @return array<string, string> Label by slug.
	 */
	public static function get_topics(): array {
		return array(
			'wpdefcs-product'  => __( 'Product pages', 'definitivo-commerce-studio' ),
			'wpdefcs-campaign' => __( 'Sales and campaigns', 'definitivo-commerce-studio' ),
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
	 * They are shown only when there is where to get them: while the paid
	 * plugin has no page that sells it (the address is empty), the library
	 * shows none, so nothing is announced that cannot be had.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function get_showcase(): array {
		if ( '' === self::get_pro_url() ) {
			return array();
		}

		$file    = $this->directory . '/showcase.php';
		$entries = is_readable( $file ) ? require $file : array();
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
			);
		}

		return $list;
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
