<?php
/**
 * The fonts that come with the plugin.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Four fonts come with the plugin, so a landing page looks on a site as it
 * looks where it was made, with nothing for its owner to install: Anton, a
 * condensed one for titles; DM Mono, a monospace one for labels; Plus Jakarta
 * Sans, for texts; and Playfair Display, a serif one for titles, with its
 * italic. All are under the SIL Open Font License (fonts/OFL-*.txt), and
 * their files are served by the site itself: nothing is asked of another
 * server.
 *
 * They are told to WordPress as fonts of the site, in the lowest layer of its
 * settings (the defaults, under the theme and under what the owner chose), so
 * they are in the list of fonts of the editor beside the ones of the theme.
 * WordPress writes their @font-face rules, and a browser gets the file of a
 * font only on a page that uses it.
 *
 * A block of this plugin keeps the slug of the font of an element, and draws
 * it with the variable WordPress makes for that slug: any font of the site
 * can be chosen, not only these four.
 */
final class Fonts {

	/**
	 * The slugs of the fonts of the plugin.
	 */
	const DISPLAY = 'wpdefcs-display';
	const MONO    = 'wpdefcs-mono';
	const SANS    = 'wpdefcs-sans';
	const SERIF   = 'wpdefcs-serif';

	/**
	 * How wide a letter of a font is, in em, on average and with room for the
	 * wide ones: [ as written, in capital letters ]. A title uses it to stay
	 * small enough for its longest word to fit in a line (Blocks\Words).
	 */
	const LETTER = array(
		self::DISPLAY => array( '0.44', '0.5' ),
		self::MONO    => array( '0.62', '0.62' ),
		self::SANS    => array( '0.58', '0.68' ),
		self::SERIF   => array( '0.54', '0.7' ),
	);

	/**
	 * Absolute path of the main file of the plugin.
	 *
	 * @var string
	 */
	private $file;

	/**
	 * Constructor.
	 *
	 * @param string $file Absolute path of the main file of the plugin.
	 */
	public function __construct( string $file ) {
		$this->file = $file;
	}

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_filter( 'wp_theme_json_data_default', array( $this, 'add_fonts' ) );
	}

	/**
	 * Add the fonts of the plugin to the default settings of WordPress.
	 *
	 * @param \WP_Theme_JSON_Data $theme_json The default settings.
	 * @return \WP_Theme_JSON_Data
	 */
	public function add_fonts( $theme_json ) {
		$face = function ( string $family, string $weight, string $file, string $style = 'normal' ): array {
			return array(
				'fontFamily'  => $family,
				'fontWeight'  => $weight,
				'fontStyle'   => $style,
				'fontDisplay' => 'swap',
				'src'         => array( plugins_url( 'build/fonts/' . $file, $this->file ) ),
			);
		};

		return $theme_json->update_with(
			array(
				'version'  => \WP_Theme_JSON::LATEST_SCHEMA,
				'settings' => array(
					'typography' => array(
						'fontFamilies' => array(
							array(
								'slug'       => self::DISPLAY,
								'name'       => 'Anton',
								'fontFamily' => 'Anton, "Arial Narrow", Impact, sans-serif',
								'fontFace'   => array( $face( 'Anton', '400', 'anton-400.woff2' ) ),
							),
							array(
								'slug'       => self::MONO,
								'name'       => 'DM Mono',
								'fontFamily' => '"DM Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace',
								'fontFace'   => array(
									$face( 'DM Mono', '400', 'dm-mono-400.woff2' ),
									$face( 'DM Mono', '500', 'dm-mono-500.woff2' ),
								),
							),
							array(
								'slug'       => self::SANS,
								'name'       => 'Plus Jakarta Sans',
								'fontFamily' => '"Plus Jakarta Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
								// One file with every weight from 200 to 800.
								'fontFace'   => array( $face( 'Plus Jakarta Sans', '200 800', 'plus-jakarta-sans-variable.woff2' ) ),
							),
							array(
								'slug'       => self::SERIF,
								'name'       => 'Playfair Display',
								'fontFamily' => '"Playfair Display", Georgia, "Times New Roman", serif',
								// Two files with every weight from 400 to 900: the upright and the italic.
								'fontFace'   => array(
									$face( 'Playfair Display', '400 900', 'playfair-display-variable.woff2' ),
									$face( 'Playfair Display', '400 900', 'playfair-display-italic-variable.woff2', 'italic' ),
								),
							),
						),
					),
				),
			)
		);
	}

	/**
	 * The fonts a block chose for its elements.
	 *
	 * @param array                 $attributes Block attributes.
	 * @param array<string, string> $elements   The name of the element (as its
	 *                                          class has it) by the attribute
	 *                                          that keeps its font.
	 * @return array<string, string> Slug of the font by element; only the
	 *                               elements that have one.
	 */
	public static function get( array $attributes, array $elements ): array {
		$fonts = array();

		foreach ( $elements as $attribute => $element ) {
			$slug = $attributes[ $attribute ] ?? '';

			if ( is_string( $slug ) && preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug ) ) {
				$fonts[ $element ] = $slug;
			}
		}

		return $fonts;
	}

	/**
	 * The classes that say which elements of a block have a font of their own.
	 *
	 * @param array<string, string> $fonts Slug of the font by element (get()).
	 * @param string                $root  Root class of the block.
	 * @return string[]
	 */
	public static function classes( array $fonts, string $root ): array {
		$classes = array();

		foreach ( array_keys( $fonts ) as $element ) {
			$classes[] = $root . '--has-' . $element . '-font';
		}

		return $classes;
	}

	/**
	 * The CSS variables of the fonts of a block: the font of each element
	 * and, for a title in a font of the plugin, how wide its letters are.
	 *
	 * @param array<string, string> $fonts Slug of the font by element (get()).
	 * @param string                $root  Root class of the block.
	 * @return array<string, string>
	 */
	public static function variables( array $fonts, string $root ): array {
		$variables = array();

		foreach ( $fonts as $element => $slug ) {
			$variables[ '--' . $root . '-' . $element . '-font' ] = 'var(--wp--preset--font-family--' . $slug . ')';

			if ( 'title' === $element && isset( self::LETTER[ $slug ] ) ) {
				$variables[ '--' . $root . '-letter' ]       = self::LETTER[ $slug ][0];
				$variables[ '--' . $root . '-letter-upper' ] = self::LETTER[ $slug ][1];
			}
		}

		return $variables;
	}
}
