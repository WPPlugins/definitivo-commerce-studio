<?php
/**
 * The library of landing pages, in the editor.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Gives the landing pages of the plugin the two places they are chosen in (a
 * window in the editor of a page, and a screen of the dashboard that creates a
 * page with the one that is chosen) and draws the live preview of each one.
 *
 * The window lists the patterns the plugin registers (PatternRegistry): there
 * is one copy of each landing page, the file of its pattern. The preview is
 * the pattern drawn by the site itself, with the theme and the products of the
 * store, in a page of its own that only who can edit pages may open.
 */
final class PatternLibrary {

	/**
	 * Handle of the script and of the stylesheet of the window.
	 */
	const HANDLE = 'wpdefcs-pattern-library';

	/**
	 * Handle of the stylesheet of the preview of a landing page.
	 */
	const PREVIEW_STYLE = 'wpdefcs-pattern-preview';

	/**
	 * Slug of the menu of the plugin in the dashboard, and of its screen.
	 */
	const MENU = 'wpdefcs-landing-pages';

	/**
	 * The query variable of the preview, and the action of its nonce.
	 */
	const QUERY = 'wpdefcs_pattern_preview';

	/**
	 * The file of the plugin, for the URLs of its assets.
	 *
	 * @var string
	 */
	private $file;

	/**
	 * The patterns of the plugin.
	 *
	 * @var PatternRegistry
	 */
	private $patterns;

	/**
	 * The screen of the landing pages in the dashboard, as WordPress names it;
	 * empty until the menu is made.
	 *
	 * @var string
	 */
	private $screen = '';

	/**
	 * Constructor.
	 *
	 * @param string          $file     Main file of the plugin.
	 * @param PatternRegistry $patterns The patterns of the plugin.
	 */
	public function __construct( string $file, PatternRegistry $patterns ) {
		$this->file     = $file;
		$this->patterns = $patterns;
	}

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue' ) );
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_screen' ) );
		add_action( 'template_redirect', array( $this, 'maybe_render_preview' ), 0 );
	}

	/**
	 * Load the window in the editor of a page.
	 */
	public function enqueue(): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( $screen && 'page' === $screen->post_type && current_user_can( 'edit_pages' ) ) {
			// The window is a plugin of the editor, which the script reaches
			// through the globals of WordPress.
			$this->enqueue_entry( 'index', array( 'wp-plugins', 'wp-editor' ) );
		}
	}

	/**
	 * The menu of the plugin in the dashboard, with the screen of the landing
	 * pages.
	 */
	public function add_menu(): void {
		$this->screen = (string) add_menu_page(
			__( 'Landing pages', 'definitivo-commerce-studio' ),
			__( 'Commerce Studio', 'definitivo-commerce-studio' ),
			'edit_pages',
			self::MENU,
			array( $this, 'render_screen' ),
			'dashicons-layout',
			58
		);
		add_submenu_page(
			self::MENU,
			__( 'Landing pages', 'definitivo-commerce-studio' ),
			__( 'Landing pages', 'definitivo-commerce-studio' ),
			'edit_pages',
			self::MENU,
			array( $this, 'render_screen' )
		);
	}

	/**
	 * The screen: its title, and the place where the script draws the library.
	 */
	public function render_screen(): void {
		// The notices of the dashboard go where "wp-header-end" is, above the
		// header of the screen and not inside it.
		printf(
			'<div class="wrap wpdefcs-library-wrap"><hr class="wp-header-end"><header class="wpdefcs-library-hero"><span class="wpdefcs-library-hero__mark" aria-hidden="true"><svg viewBox="0 0 48 48" width="48" height="48" focusable="false"><rect x="6" y="6" width="36" height="12" rx="3.5" fill="#f3f5ff"/><rect x="6" y="21" width="16.5" height="21" rx="3.5" fill="#f3f5ff"/><rect x="25.5" y="21" width="16.5" height="21" rx="3.5" fill="#7088ff"/></svg></span><div class="wpdefcs-library-hero__body"><p class="wpdefcs-library-hero__brand">%3$s</p><h1 class="wpdefcs-library-hero__title">%1$s</h1><p class="wpdefcs-library-hero__text">%2$s</p></div></header><div id="wpdefcs-library-root"></div></div>',
			esc_html__( 'Landing pages', 'definitivo-commerce-studio' ),
			esc_html__( 'Choose a landing page to see it with the products of your store, and create a page with it.', 'definitivo-commerce-studio' ),
			'Definitivo Commerce Studio'
		);
	}

	/**
	 * Load the library in its screen of the dashboard.
	 *
	 * @param string $hook_suffix The screen being loaded.
	 */
	public function enqueue_screen( string $hook_suffix ): void {
		if ( '' !== $this->screen && $this->screen === $hook_suffix ) {
			$this->enqueue_entry( 'screen' );
		}
	}

	/**
	 * Load one of the two scripts of the library, with its stylesheet, its
	 * translations and what it needs to know.
	 *
	 * @param string   $entry "index" (the editor) or "admin" (the dashboard).
	 * @param string[] $more  Script handles it depends on besides the ones its
	 *                        build lists.
	 */
	private function enqueue_entry( string $entry, array $more = array() ): void {
		$asset = dirname( $this->file ) . '/build/library/' . $entry . '.asset.php';

		if ( ! is_readable( $asset ) ) {
			return;
		}

		$meta   = require $asset;
		$handle = self::HANDLE . '-' . $entry;

		wp_enqueue_script(
			$handle,
			plugins_url( 'build/library/' . $entry . '.js', $this->file ),
			array_values( array_unique( array_merge( $meta['dependencies'], $more ) ) ),
			$meta['version'],
			true
		);
		wp_set_script_translations( $handle, 'definitivo-commerce-studio' );
		wp_enqueue_style(
			$handle,
			plugins_url( 'build/library/' . $entry . '.css', $this->file ),
			array( 'wp-components' ),
			$meta['version']
		);
		wp_style_add_data( $handle, 'rtl', 'replace' );
		wp_add_inline_script(
			$handle,
			sprintf(
				'window.wpdefcsLibrary = %s;',
				wp_json_encode(
					array(
						'category'   => PatternRegistry::CATEGORY,
						'paid'       => PatternRegistry::PAID_CATEGORY,
						// The filters of the library: label by slug.
						'topics'     => PatternRegistry::get_topics(),
						// The pages of the paid tier this site does not have, and
						// where the paid plugin is sold.
						'showcase'   => $this->patterns->get_showcase(),
						'proUrl'     => PatternRegistry::get_pro_url(),
						// The slug of the pattern takes the place of "%s".
						'previewUrl' => add_query_arg(
							array(
								self::QUERY => '%s',
								'_wpnonce'  => wp_create_nonce( self::QUERY ),
							),
							home_url( '/' )
						),
						// The ID of the page takes the place of "%d".
						'editUrl'    => admin_url( 'post.php?post=%d&action=edit' ),
					)
				)
			),
			'before'
		);
	}

	/**
	 * Draw the preview of a landing page when the request asks for one.
	 *
	 * Only for who can edit pages, with the nonce the editor was given. Anyone
	 * else gets the site as it is.
	 */
	public function maybe_render_preview(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Verified right below.
		$slug = isset( $_GET[ self::QUERY ] ) ? sanitize_key( wp_unslash( $_GET[ self::QUERY ] ) ) : '';

		if ( '' === $slug ) {
			return;
		}

		$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

		if ( ! current_user_can( 'edit_pages' ) || ! wp_verify_nonce( $nonce, self::QUERY ) ) {
			return;
		}

		$pattern = \WP_Block_Patterns_Registry::get_instance()->get_registered( PatternRegistry::CATEGORY . '/' . $slug );

		if ( ! $pattern || ! in_array( PatternRegistry::CATEGORY, (array) ( $pattern['categories'] ?? array() ), true ) ) {
			return;
		}

		self::render_preview( (string) $pattern['content'] );
		exit;
	}

	/**
	 * A page with nothing but the landing page, drawn with the theme.
	 *
	 * The blocks are drawn before the head, so that the stylesheets and the
	 * scripts they ask for are printed. Nothing in the preview is followed or
	 * pressed: it is there to be looked at and scrolled.
	 *
	 * @param string $content The content of the pattern.
	 */
	private static function render_preview( string $content ): void {
		add_filter( 'show_admin_bar', '__return_false' );
		nocache_headers();

		// The product of the page is chosen when the page is used. Until then
		// the blocks that wait for it show the one the Hero shows.
		ProductSource::set_example( Blocks\ProductHero::find_auto_product_id( 'featured' ) );

		// The stylesheet of the preview has no file: it is a few rules, added
		// to a handle of its own and printed with the others, in the head.
		wp_register_style( self::PREVIEW_STYLE, false, array(), '1.0.1' );
		wp_add_inline_style(
			self::PREVIEW_STYLE,
			'a, button, input, select, textarea, summary { pointer-events: none !important; }'
			. ' html { scroll-behavior: auto; }'
			. ' .wpdefcs-pattern-preview .wp-site-blocks { padding-block: 0; }'
			. ' .wpdefcs-pattern-preview .wp-site-blocks > :first-child { margin-block-start: 0; }'
		);
		wp_enqueue_style( self::PREVIEW_STYLE );

		$body = do_blocks( $content );

		ProductSource::set_example( 0 );

		?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php esc_html_e( 'Preview', 'definitivo-commerce-studio' ); ?></title>
		<?php wp_head(); ?>
</head>
<body <?php body_class( 'wpdefcs-pattern-preview' ); ?>>
<div class="wp-site-blocks">
		<?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered blocks. ?>
</div>
		<?php wp_footer(); ?>
</body>
</html>
		<?php
	}
}
