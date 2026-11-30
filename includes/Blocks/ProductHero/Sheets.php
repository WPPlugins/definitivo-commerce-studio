<?php
/**
 * The stylesheets of the Product Hero.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

defined( 'ABSPATH' ) || exit;

/**
 * The CSS of the Hero is in sheets: the base (the block's own style, which loads
 * with any Hero) and one for each layout. A page loads only the sheets its Heroes
 * use.
 *
 * On the site the sheets that the main content needs are queued early, in
 * wp_enqueue_scripts, so they go to the head; the render of each Hero queues
 * its own again, which is the guarantee for a Hero that comes from somewhere the
 * scan does not look (a template, a pattern, a reusable block). In the editor
 * every sheet loads, from the block's editorStyle.
 *
 * Each sheet depends on the base, so the base is always printed first: the rules
 * of a layout were written to follow it.
 */
final class Sheets {

	/**
	 * The folder of the sheets, from the plugin's root.
	 */
	const FOLDER = 'build/blocks/product-hero/';

	/**
	 * The sheets: key, file. The key of a layout is its name.
	 */
	const FILES = array(
		'split'     => 'layout-split.css',
		'spotlight' => 'layout-spotlight.css',
		'immersive' => 'layout-immersive.css',
	);

	/**
	 * The sheet of the quick buy dialog: no layout's, and not in the editor. A
	 * page loads it only when a button of a Hero opens the dialog.
	 */
	const QUICK_BUY = 'quick-buy.css';

	/**
	 * The block.
	 */
	const BLOCK = 'wpdefcs/product-hero';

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

		// After the blocks are registered (init, 10), which gives the handle of the base.
		add_action( 'init', array( self::class, 'register' ), 20 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_for_content' ) );
	}

	/**
	 * The handle of a sheet.
	 *
	 * @param string $key A layout or "quick-buy".
	 * @return string
	 */
	public static function get_handle( string $key ): string {
		return 'wpdefcs-product-hero-sheet-' . $key;
	}

	/**
	 * The handle of the base, which the block registers as its style.
	 *
	 * @return string Empty when the block is not registered.
	 */
	private static function get_base_handle(): string {
		$block = \WP_Block_Type_Registry::get_instance()->get_registered( self::BLOCK );
		$found = $block && ! empty( $block->style_handles ) ? (array) $block->style_handles : array();

		return (string) reset( $found );
	}

	/**
	 * Register the sheets, each one with the base as its dependency.
	 */
	public static function register(): void {
		$base = self::get_base_handle();

		if ( '' === $base || '' === self::$file ) {
			return;
		}

		foreach ( array_merge( self::FILES, array( 'quick-buy' => self::QUICK_BUY ) ) as $key => $file ) {
			$path = plugin_dir_path( self::$file ) . self::FOLDER . $file;

			if ( ! is_readable( $path ) ) {
				continue;
			}

			$handle = self::get_handle( $key );

			// Versioned by the date of the file: a new build changes it, and nothing
			// reads the file's content on each request.
			wp_register_style( $handle, plugins_url( self::FOLDER . $file, self::$file ), array( $base ), (string) filemtime( $path ) );
			wp_style_add_data( $handle, 'rtl', 'replace' );
		}
	}

	/**
	 * Queue a sheet. A sheet that is not registered (a build without it) is let go.
	 *
	 * @param string $key A layout.
	 */
	public static function use_sheet( string $key ): void {
		if ( isset( self::FILES[ $key ] ) && wp_style_is( self::get_handle( $key ), 'registered' ) ) {
			wp_enqueue_style( self::get_handle( $key ) );
		}
	}

	/**
	 * Queue the sheet of the quick buy dialog, for a Hero that has a button that
	 * opens it. A build without the sheet is let go.
	 */
	public static function use_quick_buy(): void {
		if ( wp_style_is( self::get_handle( 'quick-buy' ), 'registered' ) ) {
			wp_enqueue_style( self::get_handle( 'quick-buy' ) );
		}
	}

	/**
	 * The sheet a Hero of blocks draws with: the one of the Launch for a name that
	 * is no layout (as the ones of the layouts that left, HERO-005).
	 *
	 * @param string $layout The layout of the Hero.
	 * @return string
	 */
	public static function get_layout_key( string $layout ): string {
		return isset( self::FILES[ $layout ] ) ? $layout : 'split';
	}

	/**
	 * The sheets that some blocks need, for the Heroes in them (at any depth).
	 *
	 * @param array $blocks Parsed blocks.
	 * @return string[] Keys of the sheets.
	 */
	public static function get_keys_of( array $blocks ): array {
		$keys = array();

		foreach ( $blocks as $block ) {
			if ( self::BLOCK === ( $block['blockName'] ?? '' ) ) {
				$keys[] = self::get_layout_key( (string) ( $block['attrs']['layoutName'] ?? 'split' ) );
			}

			if ( ! empty( $block['innerBlocks'] ) ) {
				$keys = array_merge( $keys, self::get_keys_of( $block['innerBlocks'] ) );
			}
		}

		return array_values( array_unique( $keys ) );
	}

	/**
	 * Queue, for the page being shown, the sheets that its main content needs.
	 */
	public static function enqueue_for_content(): void {
		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();

		if ( ! $post instanceof \WP_Post || ! has_block( self::BLOCK, $post ) ) {
			return;
		}

		foreach ( self::get_keys_of( parse_blocks( $post->post_content ) ) as $key ) {
			self::use_sheet( $key );
		}
	}
}
