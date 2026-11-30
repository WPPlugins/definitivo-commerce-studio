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
	 * The version of that stylesheet, which changes when its rules do.
	 */
	const PREVIEW_STYLE_VERSION = '1.1.0';

	/**
	 * Slug of the menu of the plugin in the dashboard, and of its screen.
	 */
	const MENU = 'wpdefcs-landing-pages';

	/**
	 * The query variable of the preview, and the action of its nonce.
	 */
	const QUERY = 'wpdefcs_pattern_preview';

	/**
	 * The query variable of the product the preview shows, when who looks at
	 * it chose one.
	 */
	const PRODUCT_QUERY = 'wpdefcs_preview_product';

	/**
	 * The route that makes a landing page of this plugin ready to be used.
	 */
	const PREPARE_ROUTE = '/prepare-pattern';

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
		add_action( 'rest_api_init', array( $this, 'register_route' ) );
	}

	/**
	 * The route that makes a landing page of this plugin ready to be used: the
	 * pictures that come with it are copied into the media library, and the
	 * answer is its content with the copies.
	 */
	public function register_route(): void {
		register_rest_route(
			SourceCounts::ROUTE_NAMESPACE,
			self::PREPARE_ROUTE,
			array(
				'methods'             => 'POST',
				'permission_callback' => static function () {
					return current_user_can( 'edit_pages' ) && current_user_can( 'upload_files' );
				},
				'args'                => array(
					'slug' => array(
						'type'     => 'string',
						'required' => true,
						'pattern'  => '^[a-z0-9]+(-[a-z0-9]+)*$',
					),
				),
				'callback'            => function ( \WP_REST_Request $request ) {
					$slug    = (string) $request['slug'];
					$content = $this->patterns->get_ready_content( $slug );

					// One of the templates server: its content is brought now, if
					// the site has no copy of it yet, and then its pictures.
					if ( '' === $content && Templates\Store::fetch( $slug ) ) {
						$content = Templates\Importer::prepare( $slug );
					}

					return rest_ensure_response( array( 'content' => $content ) );
				},
			)
		);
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
			esc_html__( 'Templates and blocks', 'definitivo-commerce-studio' ),
			esc_html__( 'Landing pages and store templates to start from, sections for your pages and the blocks they are all built with.', 'definitivo-commerce-studio' ),
			'Definitivo Commerce Studio'
		);
	}

	/**
	 * Load the library in its screen of the dashboard.
	 *
	 * @param string $hook_suffix The screen being loaded.
	 */
	public function enqueue_screen( string $hook_suffix ): void {
		// The sections of the templates server this site may use are brought
		// when the screen of the library is opened, so the inserter has them.
		if ( false !== strpos( $hook_suffix, self::MENU ) && current_user_can( 'manage_options' ) && Templates\Store::fetch_sections() > 0 ) {
			Templates\Store::register_patterns();
		}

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
						'category'      => PatternRegistry::CATEGORY,
						'paid'          => PatternRegistry::PAID_CATEGORY,
						// The filters of the library: label by slug.
						'topics'        => PatternRegistry::get_topics(),
						// What one entry of each filter is called.
						'kinds'         => PatternRegistry::get_kinds(),
						// The pages of the paid tier this site does not have, and
						// where the paid plugin is sold.
						'showcase'      => $this->patterns->get_showcase(),
						'proUrl'        => PatternRegistry::get_pro_url(),
						// The list of the pages of the paid plugin, which comes from a
						// server: whether it is on, and the addresses that turn it on
						// and off, in the screen of the dashboard and for who may.
						'catalog'       => array(
							'isOn'          => TemplateCatalog::is_on(),
							'host'          => (string) wp_parse_url( TemplateCatalog::get_url(), PHP_URL_HOST ),
							'connectUrl'    => 'screen' === $entry ? TemplateCatalog::get_action_url( 'connect' ) : '',
							'disconnectUrl' => 'screen' === $entry ? TemplateCatalog::get_action_url( 'disconnect' ) : '',
						),
						// What a locked landing page asks for in the place of the paid
						// plugin, when the site has it and something else is missing.
						'locked'        => self::get_locked_action(),
						// What makes a landing page ready to be used, when a plugin
						// that brings landing pages has something to do first.
						'preparePath'   => self::get_prepare_path(),
						// The same for the landing pages of this plugin that come with
						// pictures: the path, and the slugs of those pages.
						'ownPrepare'    => array(
							'path'  => current_user_can( 'upload_files' ) ? '/' . SourceCounts::ROUTE_NAMESPACE . self::PREPARE_ROUTE : '',
							'slugs' => array_values( array_unique( array_merge( $this->patterns->get_slugs_with_pictures(), array_keys( TemplateCatalog::get_all() ) ) ) ),
						),
						// The landing pages of the templates server this site may use
						// and has not brought yet: shown by their picture, and brought
						// when one is used.
						'remote'        => self::get_remote(),
						// The slug of the pattern takes the place of "%s".
						'previewUrl'    => add_query_arg(
							array(
								self::QUERY => '%s',
								'_wpnonce'  => wp_create_nonce( self::QUERY ),
							),
							home_url( '/' )
						),
						// The ID of the page takes the place of "%d".
						'editUrl'       => admin_url( 'post.php?post=%d&action=edit' ),
						// For a template of a page of the store: the filter it is
						// listed under, the theme its templates are saved for, whether
						// the theme has templates and this person may change them, and
						// the address of the editor of the site, where the ID of the
						// template takes the place of "%s".
						// The picture of each page as it was designed, by its slug.
						'pictures'      => self::get_pictures(),
						// Whether the store has a product for the previews to show,
						// and the route that adds the sample one, for who may add it.
						'store'         => array(
							'hasProduct' => self::find_example_product() > 0,
							// The product the previews show until another is chosen.
							'example'    => self::get_example(),
							'samplePath' => SampleProduct::can_add() ? '/' . SourceCounts::ROUTE_NAMESPACE . SampleProduct::ROUTE : '',
						),
						// What the screen of the dashboard presents besides the landing
						// pages: the sections and the blocks of the plugin.
						'sections'      => 'screen' === $entry ? $this->patterns->get_sections( self::get_pictures() ) : array(),
						'blocks'        => 'screen' === $entry ? self::get_blocks() : array(),
						// The landing pages that are one of the colors of a page.
						'variants'      => array_merge( self::get_remote_variants(), $this->patterns->get_variants() ),
						'storeTopic'    => PatternRegistry::STORE_TOPIC,
						'campaignTopic' => PatternRegistry::CAMPAIGN_TOPIC,
						'templates'     => array(
							'theme'   => get_stylesheet(),
							'isOn'    => wp_is_block_theme(),
							'canEdit' => current_user_can( 'edit_theme_options' ),
							'editUrl' => admin_url( 'site-editor.php?p=%s&canvas=edit' ),
						),
					)
				)
			),
			'before'
		);
	}

	/**
	 * The blocks of the plugin, for the screen of the dashboard to present:
	 * the name, the title and the description of each, in the language of the
	 * dashboard and in the order of their titles.
	 *
	 * @return array<int, array{name: string, title: string, description: string}>
	 */
	private static function get_blocks(): array {
		$blocks = array();

		foreach ( \WP_Block_Type_Registry::get_instance()->get_all_registered() as $block ) {
			if ( 0 === strpos( (string) $block->name, 'wpdefcs/' ) ) {
				$blocks[] = array(
					'name'        => (string) $block->name,
					'title'       => (string) $block->title,
					'description' => (string) $block->description,
				);
			}
		}

		usort(
			$blocks,
			static function ( array $one, array $other ) {
				return strnatcasecmp( $one['title'], $other['title'] );
			}
		);

		return $blocks;
	}

	/**
	 * The landing pages of the templates server this site may use and has no
	 * copy of: slug, title, description, keywords, topics and the address of
	 * its picture.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function get_remote(): array {
		$known  = \WP_Block_Patterns_Registry::get_instance();
		$topics = array_keys( PatternRegistry::get_topics() );
		$list   = array();

		foreach ( TemplateCatalog::get_available() as $slug => $entry ) {
			if ( $known->is_registered( PatternRegistry::CATEGORY . '/' . $slug ) ) {
				continue;
			}

			$list[] = array(
				'slug'        => (string) $slug,
				'title'       => (string) $entry['title'],
				'description' => (string) $entry['description'],
				'keywords'    => array_values( (array) $entry['keywords'] ),
				'topics'      => array_values( array_intersect( (array) $entry['categories'], $topics ) ),
				'image'       => (string) $entry['image'],
				'isPaid'      => 'pro' === $entry['tier'],
			);
		}

		return $list;
	}

	/**
	 * The landing pages of the templates server that are one of the colors
	 * of a page, as PatternRegistry::get_variants() gives the ones of the
	 * plugin.
	 *
	 * @return array<string, array<string, string>>
	 */
	private static function get_remote_variants(): array {
		$variants = array();

		foreach ( TemplateCatalog::get_all() as $slug => $entry ) {
			if ( 'page' === $entry['type'] && array() !== $entry['variant'] ) {
				$variants[ (string) $slug ] = $entry['variant'];
			}
		}

		return $variants;
	}

	/**
	 * What the library says and offers in a landing page of the paid tier
	 * this site does not have yet. None, unless a plugin gives one: the
	 * library then says the page comes with the paid plugin.
	 *
	 * @return array{message: string, label: string, url: string}|null
	 */
	private static function get_locked_action(): ?array {
		/**
		 * What a locked landing page says and offers, for a site that has
		 * the plugin of the paid pages and still has something to do before
		 * it gets them: array( 'message' => '', 'label' => '', 'url' => '' ).
		 * The address is one of the dashboard of this site; without it and
		 * its label, only the message is shown.
		 *
		 * @since 1.1.0
		 *
		 * @param array|null $action The message, the label and the address; null for none.
		 */
		$action  = apply_filters( 'wpdefcs_library_locked_action', null );
		$message = is_array( $action ) && is_string( $action['message'] ?? null ) ? sanitize_text_field( $action['message'] ) : '';

		if ( '' === $message ) {
			return null;
		}

		$url   = is_string( $action['url'] ?? null ) ? esc_url_raw( $action['url'] ) : '';
		$label = is_string( $action['label'] ?? null ) ? sanitize_text_field( $action['label'] ) : '';
		$own   = '' !== $url && '' !== $label && 0 === strpos( $url, admin_url() );

		return array(
			'message' => $message,
			'label'   => $own ? $label : '',
			'url'     => $own ? $url : '',
		);
	}

	/**
	 * The path of the REST route that makes a landing page ready to be used:
	 * the library sends it the slug of the page, and uses the content it
	 * answers with. None, unless a plugin gives one.
	 *
	 * @return string
	 */
	private static function get_prepare_path(): string {
		/**
		 * The path of the REST route that makes a landing page of another
		 * plugin ready to be used, such as "/my-plugin/v1/prepare". It gets
		 * { slug } by POST and answers { content }.
		 *
		 * @since 1.1.0
		 *
		 * @param string $path The path; empty for none.
		 */
		$path = apply_filters( 'wpdefcs_library_prepare_path', '' );

		return is_string( $path ) && preg_match( '#^/[a-z0-9/_-]+$#', $path ) ? $path : '';
	}

	/**
	 * Make this request the one for the page of a product, for the preview of
	 * a template: the product in view, or the newest one of the store.
	 *
	 * @param int $product_id The product the preview shows, or 0.
	 */
	private static function become_product_page( int $product_id ): void {
		global $wp_query, $wp_the_query, $post;

		if ( ! $product_id ) {
			$newest     = get_posts(
				array(
					'post_type'   => 'product',
					'post_status' => 'publish',
					'numberposts' => 1,
					'fields'      => 'ids',
				)
			);
			$product_id = (int) ( $newest[0] ?? 0 );
		}

		if ( ! $product_id ) {
			return;
		}

		// phpcs:disable WordPress.WP.GlobalVariablesOverride.Prohibited -- The preview is the page of a product, and the request ends with it.
		$wp_query     = new \WP_Query(
			array(
				'post_type' => 'product',
				'p'         => $product_id,
			)
		);
		$wp_the_query = $wp_query;

		if ( $wp_query->have_posts() ) {
			$wp_query->the_post();
		}
		// phpcs:enable WordPress.WP.GlobalVariablesOverride.Prohibited
	}

	/**
	 * The picture of each landing page and template as it was designed, with
	 * the product it was made with: the library shows it for the ones that read
	 * a product, which the live preview draws with a product of this store,
	 * whatever it has. The ones of this plugin are files of it
	 * (build/patterns/<slug>-preview.webp); a plugin that brings more pages
	 * says where theirs are.
	 *
	 * @return array<string, string> Address by slug.
	 */
	private static function get_pictures(): array {
		$pictures = array();

		foreach ( \WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			$name = (string) ( $pattern['name'] ?? '' );

			if ( 0 !== strpos( $name, PatternRegistry::CATEGORY . '/' ) ) {
				continue;
			}

			$slug = substr( $name, strlen( PatternRegistry::CATEGORY ) + 1 );
			$url  = PatternImages::get_url( $slug . '-preview.webp' );

			if ( '' !== $url ) {
				$pictures[ $slug ] = $url;
			}
		}

		// A page brought from the templates server has its picture there.
		foreach ( array_keys( Templates\Store::get_all() ) as $slug ) {
			$url = (string) ( TemplateCatalog::get_all()[ $slug ]['image'] ?? '' );

			if ( '' !== $url && ! isset( $pictures[ $slug ] ) ) {
				$pictures[ $slug ] = $url;
			}
		}

		/**
		 * The pictures of the landing pages and templates as they were
		 * designed, which the library shows for the ones that read a product.
		 *
		 * @since 1.1.0
		 *
		 * @param array<string, string> $pictures Address by slug of the pattern.
		 */
		$pictures = apply_filters( 'wpdefcs_library_pictures', $pictures );
		$clean    = array();

		foreach ( is_array( $pictures ) ? $pictures : array() as $slug => $url ) {
			if ( is_string( $slug ) && is_string( $url ) && '' !== $url ) {
				$clean[ sanitize_key( $slug ) ] = esc_url_raw( $url );
			}
		}

		return $clean;
	}

	/**
	 * The product the previews show: the featured one, as in the Hero; in a
	 * store with none, one on sale; in a store with neither, its newest product
	 * that is in stock, a product with a photo before one without.
	 *
	 * @return int 0 when the store has no product to show.
	 */
	private static function find_example_product(): int {
		foreach ( array( 'featured', 'sale' ) as $criterion ) {
			$found = Blocks\ProductHero::find_auto_product_id( $criterion );

			if ( $found ) {
				return $found;
			}
		}

		if ( ! function_exists( 'wc_get_products' ) ) {
			return 0;
		}

		$newest = wc_get_products(
			array(
				'status'       => 'publish',
				'stock_status' => 'instock',
				'visibility'   => 'catalog',
				'orderby'      => 'date',
				'order'        => 'DESC',
				'limit'        => 12,
			)
		);
		$first  = 0;

		foreach ( $newest as $product ) {
			if ( '' !== $product->get_post_password() ) {
				continue;
			}

			if ( $product->get_image_id() ) {
				return $product->get_id();
			}

			$first = $first ? $first : $product->get_id();
		}

		return $first;
	}

	/**
	 * What the library says of the product the previews show until another
	 * is chosen: its ID, its name and a small photo of it.
	 *
	 * @return array{id:int,title:string,image:string}|null Null when the store has no product to show.
	 */
	private static function get_example(): ?array {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( self::find_example_product() ) : null;

		if ( ! $product ) {
			return null;
		}

		$image = $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';

		return array(
			'id'    => $product->get_id(),
			'title' => html_entity_decode( wp_strip_all_tags( $product->get_name() ), ENT_QUOTES, 'UTF-8' ),
			'image' => $image ? esc_url_raw( $image ) : '',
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

		// A pattern of this plugin that comes with pictures is drawn with all
		// of them, the ones its blocks keep by the ID included.
		$content = $this->patterns->get_preview_content( $slug );

		// The product who looks at the preview chose for it: one of the store
		// that is published.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Verified above.
		$product_id = isset( $_GET[ self::PRODUCT_QUERY ] ) ? absint( wp_unslash( $_GET[ self::PRODUCT_QUERY ] ) ) : 0;

		if ( $product_id && ( 'product' !== get_post_type( $product_id ) || 'publish' !== get_post_status( $product_id ) ) ) {
			$product_id = 0;
		}

		self::render_preview( '' !== $content ? $content : (string) $pattern['content'], ! empty( $pattern['templateTypes'] ), $product_id );
		exit;
	}

	/**
	 * A page with nothing but the landing page, drawn with the theme.
	 *
	 * The blocks are drawn before the head, so that the stylesheets and the
	 * scripts they ask for are printed. Nothing in the preview is followed or
	 * pressed, with the mouse or with the keyboard, and no script runs in it:
	 * it is there to be looked at and scrolled.
	 *
	 * A template of the page of a product is drawn as that page: the request
	 * becomes the one for a product of the store, so the blocks that read the
	 * product of the page have one.
	 *
	 * @param string $content     The content of the pattern.
	 * @param bool   $is_template Whether the pattern is a template of the site.
	 * @param int    $product_id  The product chosen for the preview, or 0 for the one the site picks.
	 */
	private static function render_preview( string $content, bool $is_template = false, int $product_id = 0 ): void {
		add_filter( 'show_admin_bar', '__return_false' );
		nocache_headers();

		// The preview is a picture that scrolls: no script runs in it, whatever
		// its content has, nothing in it is sent, and no page is put inside it.
		header( "Content-Security-Policy: script-src 'none'; object-src 'none'; base-uri 'none'; form-action 'none'; frame-src 'none'" );
		header( 'X-Content-Type-Options: nosniff' );

		// The product of the page is chosen when the page is used. Until then
		// the blocks that wait for it show the one chosen for the preview or,
		// with none chosen, the one the Hero shows.
		$example = $product_id ? $product_id : self::find_example_product();

		ProductSource::set_example( $example );

		if ( $is_template ) {
			self::become_product_page( $example );
		}

		// The stylesheet of the preview has no file: it is a few rules, added
		// to a handle of its own and printed with the others, in the head.
		wp_register_style( self::PREVIEW_STYLE, false, array(), self::PREVIEW_STYLE_VERSION );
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
<div class="wp-site-blocks" inert>
		<?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered blocks. ?>
</div>
		<?php wp_footer(); ?>
</body>
</html>
		<?php
	}
}
