<?php
/**
 * Plugin bootstrap.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

use Automattic\WooCommerce\Utilities\FeaturesUtil;

defined( 'ABSPATH' ) || exit;

/**
 * Wires the plugin into WordPress and WooCommerce.
 */
final class Plugin {

	/**
	 * Absolute path to the main plugin file.
	 *
	 * @var string
	 */
	private $file;

	/**
	 * Absolute path to the plugin directory, without trailing slash.
	 *
	 * @var string
	 */
	private $dir;

	/**
	 * Constructor.
	 *
	 * @param string $file Absolute path to the main plugin file.
	 */
	public function __construct( string $file ) {
		$this->file = $file;
		$this->dir  = dirname( $file );
	}

	/**
	 * Register every hook the plugin relies on.
	 */
	public function register_hooks(): void {
		add_action( 'init', array( $this, 'register_blocks' ) );
		add_action( 'before_woocommerce_init', array( $this, 'declare_woocommerce_compatibility' ) );

		add_filter( 'block_categories_all', array( $this, 'add_block_category' ) );
		add_filter( 'block_editor_settings_all', array( $this, 'add_editor_settings' ) );

		$patterns = new PatternRegistry( $this->dir . '/patterns' );

		$patterns->register_hooks();
		( new PatternLibrary( $this->file, $patterns ) )->register_hooks();
		PresetGuard::register_hooks();
		Icons::register_hooks();
		Blocks\ProductHero\Sheets::register_hooks( $this->file );
		Blocks\ProductHero\ProductRoute::register_hooks();
		OutlineButtonStyle::register_hooks();
		SourceCounts::register_hooks();
		ProductContext::register_hooks();
		RecentlyViewed::register_hooks( $this->file );
		EditorPreview::register_hooks();
		( new Fonts( $this->file ) )->register_hooks();
		TemplateCatalog::register_hooks();
		Templates\Store::register_hooks( $this->file );
		Templates\Importer::register_hooks( $this->file );
		SampleProduct::register_hooks();
		( new ProductContent( $this->file ) )->register_hooks();
	}

	/**
	 * Declare compatibility with WooCommerce features.
	 *
	 * The plugin never reads or writes orders. The Product Scrolling button adds
	 * to the cart from the visitor's browser, through the Store API that the Cart
	 * and Checkout blocks use, and tells the page with the event those blocks
	 * listen to. Nothing on the server reads or changes the cart or the session,
	 * and the plugin does not alter the cart or checkout pages, so both features
	 * are safe.
	 */
	public function declare_woocommerce_compatibility(): void {
		if ( ! class_exists( FeaturesUtil::class ) ) {
			return;
		}

		FeaturesUtil::declare_compatibility( 'custom_order_tables', $this->file, true );
		FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', $this->file, true );
	}

	/**
	 * Add the plugin's block category to the inserter.
	 *
	 * @param array $categories Registered block categories.
	 * @return array
	 */
	public function add_block_category( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'definitivo-commerce-studio',
				'title' => __( 'Definitivo Commerce Studio', 'definitivo-commerce-studio' ),
			)
		);

		return $categories;
	}

	/**
	 * Expose server-side limits to the block editor.
	 *
	 * @param array $settings Block editor settings.
	 * @return array
	 */
	public function add_editor_settings( $settings ) {
		$settings['wpdefcs'] = array(
			'maxProducts'          => ProductQuery::get_max_products(),
			'maxScrollingProducts' => ProductQuery::get_max_products( 'wpdefcs/product-scrolling' ),
			// The brands the store keeps (WooCommerce 9.6 on), which a block can filter by.
			'hasBrands'            => taxonomy_exists( 'product_brand' ),
			// The accent of the theme, which a Product Hero shows until another is chosen.
			'heroAccent'           => array(
				'css' => Blocks\ProductHero\ThemeColors::get_theme_accent(),
				'hex' => (string) Blocks\ProductHero\ThemeColors::to_hex( Blocks\ProductHero\ThemeColors::get_theme_accent() ),
			),
		);

		return $settings;
	}

	/**
	 * Register the blocks of the manifest, each from its own folder, with the
	 * metadata still read from the manifest where it can be.
	 *
	 * @param string $path     Folder of the compiled blocks.
	 * @param string $manifest Path of the manifest.
	 */
	private function register_block_types( string $path, string $manifest ): void {
		wp_register_block_metadata_collection( $path, $manifest );

		foreach ( self::get_block_folders( $path, $manifest ) as $folder ) {
			register_block_type_from_metadata( $folder );
		}
	}

	/**
	 * The folder of each block of the manifest, by the name the manifest gives it
	 * (the name of the folder).
	 *
	 * @param string $path     Folder of the compiled blocks.
	 * @param string $manifest Path of the manifest.
	 * @return array<string, string>
	 */
	public static function get_block_folders( string $path, string $manifest ): array {
		$folders = array();

		foreach ( array_keys( require $manifest ) as $name ) {
			$folders[ $name ] = $path . '/' . $name;
		}

		return $folders;
	}

	/**
	 * Register every block compiled to build/blocks.
	 *
	 * The manifest is generated by `wp-scripts build --blocks-manifest`.
	 */
	public function register_blocks(): void {
		$manifest = $this->dir . '/build/blocks-manifest.php';

		if ( ! file_exists( $manifest ) ) {
			return;
		}

		$this->register_block_types( $this->dir . '/build/blocks', $manifest );

		// Block stylesheets get the block.json "version", which a new build
		// does not change; version them by their content instead.
		BlockStyleVersions::apply();

		// WordPress would load the view script of these blocks on every page with
		// them. The Product Grid needs it only when shopper controls are on or a
		// button buys without reloading, and the Product Hero only when its button
		// does, and the Grid Gallery only when its photos open large: each
		// one's render() enqueues it on demand instead.
		foreach ( array( 'wpdefcs/product-grid', 'wpdefcs/product-hero', 'wpdefcs/gallery-grid' ) as $name ) {
			$block_type = \WP_Block_Type_Registry::get_instance()->get_registered( $name );

			if ( $block_type ) {
				$block_type->view_script_module_ids = array();
			}
		}
	}
}
