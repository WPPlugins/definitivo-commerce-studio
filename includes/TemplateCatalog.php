<?php
/**
 * The landing pages and sections the templates server lists.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * The library shows the landing pages and the sections of a server of the
 * plugin: the ones of the free tier, which a site uses, and the ones of the
 * paid tier, which it shows locked. The site asks for their list only after
 * an administrator says so, in the screen of the library: until then nothing
 * is asked of the server. What is asked is the catalog and its signature, at
 * most twice a day and only when the library is opened, and the content and
 * the pictures of a template when it is used (Templates\Store, Importer);
 * nothing about the site or its store is sent.
 *
 * Both what the administrator chose and the copy of the catalog are kept as
 * transients "wpdefcs_*", which the uninstall of the plugin removes.
 */
final class TemplateCatalog {

	/**
	 * The address of the server.
	 */
	const URL = 'https://templates.wpdefinitivo.com/';

	/**
	 * What the plugin says it is to the server, in the place of what
	 * WordPress says (its version and the address of the site).
	 */
	const USER_AGENT = 'Definitivo-Commerce-Studio';

	/**
	 * The option that says an administrator turned the list on. It was a
	 * transient, which a site with an object cache loses when the cache is
	 * emptied: one left by an older version is read once and kept as the
	 * option.
	 */
	const CONNECTED = 'wpdefcs_templates_connected';

	/**
	 * The transient with the copy of the catalog.
	 */
	const CACHE = 'wpdefcs_templates_catalog';

	/**
	 * The actions of the links of the library.
	 */
	const ACTIONS = array( 'connect', 'disconnect' );

	/**
	 * Register hooks.
	 */
	public static function register_hooks(): void {
		foreach ( self::ACTIONS as $action ) {
			add_action( 'admin_post_wpdefcs_templates_' . $action, array( self::class, 'handle' ) );
		}
	}

	/**
	 * The address of the server, with the slash at its end. A site may name
	 * another in wp-config.php (WPDEFCS_TEMPLATES_URL), to try a copy of it.
	 *
	 * @return string
	 */
	public static function get_url(): string {
		$url = defined( 'WPDEFCS_TEMPLATES_URL' ) && is_string( WPDEFCS_TEMPLATES_URL ) ? WPDEFCS_TEMPLATES_URL : self::URL;

		return trailingslashit( esc_url_raw( $url ) );
	}

	/**
	 * Whether an administrator turned the list on.
	 *
	 * @return bool
	 */
	public static function is_on(): bool {
		if ( 'yes' === get_option( self::CONNECTED ) ) {
			return true;
		}

		if ( 'yes' !== get_transient( self::CONNECTED ) ) {
			return false;
		}

		update_option( self::CONNECTED, 'yes' );
		delete_transient( self::CONNECTED );

		return true;
	}

	/**
	 * Whether this request may make the site ask the server: only one of who
	 * edits the site. A visitor never waits for the server, nor makes the
	 * site reach it.
	 *
	 * @return bool
	 */
	public static function may_ask(): bool {
		return is_user_logged_in() && current_user_can( 'edit_posts' );
	}

	/**
	 * The address that turns the list on or off, for who may do it.
	 *
	 * @param string $action One of ACTIONS.
	 * @return string Empty for who may not.
	 */
	public static function get_action_url( string $action ): string {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '';
		}

		// As it is: the script of the library writes it in a link.
		return add_query_arg(
			array(
				'action'   => 'wpdefcs_templates_' . $action,
				'_wpnonce' => wp_create_nonce( 'wpdefcs_templates_' . $action ),
			),
			admin_url( 'admin-post.php' )
		);
	}

	/**
	 * Turn the list on or off, and go back to the library.
	 */
	public static function handle(): void {
		$action = str_replace( 'admin_post_wpdefcs_templates_', '', (string) current_action() );

		if ( ! in_array( $action, self::ACTIONS, true ) || ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'definitivo-commerce-studio' ), 403 );
		}

		check_admin_referer( 'wpdefcs_templates_' . $action );
		delete_transient( self::CACHE );

		delete_transient( self::CONNECTED );

		if ( 'connect' === $action ) {
			update_option( self::CONNECTED, 'yes' );
		} else {
			delete_option( self::CONNECTED );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . PatternLibrary::MENU ) );
		exit;
	}

	/**
	 * Whether this site may use the templates of the paid tier. It may not,
	 * unless a plugin says so.
	 *
	 * @return bool
	 */
	public static function is_unlocked(): bool {
		/**
		 * Whether this site may use the templates of the paid tier the
		 * templates server lists.
		 *
		 * @since 1.2.0
		 *
		 * @param bool $unlocked False.
		 */
		return true === apply_filters( 'wpdefcs_templates_unlocked', false );
	}

	/**
	 * Whether this site may use a template the server lists: one of the free
	 * tier, or any when the site has the paid tier.
	 *
	 * @param array $entry The template, as get_all() gives it.
	 * @return bool
	 */
	public static function may_use( array $entry ): bool {
		return 'free' === ( $entry['tier'] ?? '' ) || self::is_unlocked();
	}

	/**
	 * Everything the server lists, by slug: type, tier, version, title,
	 * description, keywords, topics, the address of a picture and, for one
	 * of the colors of a page, which page and which color.
	 *
	 * @return array<string, array<string, mixed>> Empty while the list is off,
	 *                                             or when it cannot be read.
	 */
	public static function get_all(): array {
		return self::read();
	}

	/**
	 * The landing pages the server lists that this site may not use: the
	 * ones of the paid tier, which the library shows locked.
	 *
	 * @return array<string, array<string, mixed>> Empty while the list is off,
	 *                                             or when it cannot be read.
	 */
	public static function get_entries(): array {
		return array_filter(
			self::get_of_type( 'page' ),
			static function ( $entry ) {
				return ! self::may_use( $entry );
			}
		);
	}

	/**
	 * The landing pages the server lists that this site may use: the library
	 * shows each by its picture, and brings its content when it is used.
	 *
	 * @return array<string, array<string, mixed>> Empty while the list is off,
	 *                                             or when it cannot be read.
	 */
	public static function get_available(): array {
		return array_filter(
			self::get_of_type( 'page' ),
			static function ( $entry ) {
				return self::may_use( $entry ) && Templates\Store::is_met( (string) $entry['requires'] );
			}
		);
	}

	/**
	 * The sections the server lists that this site may not use, which are
	 * parts of a page: the same of each as of a landing page.
	 *
	 * @return array<string, array<string, mixed>> Empty while the list is off,
	 *                                             or when it cannot be read.
	 */
	public static function get_sections(): array {
		return array_filter(
			self::get_of_type( 'section' ),
			static function ( $entry ) {
				return ! self::may_use( $entry );
			}
		);
	}

	/**
	 * What the server lists of one type.
	 *
	 * @param string $type "page" or "section".
	 * @return array<string, array<string, mixed>>
	 */
	private static function get_of_type( string $type ): array {
		return array_filter(
			self::read(),
			static function ( $entry ) use ( $type ) {
				return is_array( $entry ) && ( $entry['type'] ?? '' ) === $type;
			}
		);
	}

	/**
	 * Everything the server lists, by slug, each with its type and its tier.
	 * The catalog is taken only with the signature of who makes the
	 * templates (Templates\Signature).
	 *
	 * @return array<string, array<string, mixed>> Empty while the list is off,
	 *                                             or when it cannot be read.
	 */
	private static function read(): array {
		if ( ! self::is_on() ) {
			return array();
		}

		$entries = get_transient( self::CACHE );
		$first   = is_array( $entries ) ? reset( $entries ) : null;

		// A copy kept from before the tier and the version of each entry were
		// is read again.
		if ( is_array( $entries ) && ( ! $first || isset( $first['version'] ) ) ) {
			return $entries;
		}

		// The copy is renewed by who edits the site, never by a visitor.
		if ( ! self::may_ask() ) {
			return array();
		}

		$entries = array();
		$catalog = Templates\Store::get_json( 'catalog.json' );

		if ( ! is_array( $catalog ) || ! is_array( $catalog['patterns'] ?? null ) ) {
			// A server that does not answer is asked again in a while.
			set_transient( self::CACHE, array(), 10 * MINUTE_IN_SECONDS );

			return array();
		}

		foreach ( $catalog['patterns'] as $entry ) {
			$slug = is_array( $entry ) && is_string( $entry['slug'] ?? null ) ? $entry['slug'] : '';
			$type = (string) ( is_array( $entry ) ? $entry['type'] ?? '' : '' );

			if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug ) || ! in_array( $type, array( 'page', 'section' ), true ) ) {
				continue;
			}

			$picture = is_string( $entry['thumbnail'] ?? null ) && preg_match( '/^[a-z0-9-]+\.(?:webp|jpg|png)$/', $entry['thumbnail'] ) ? $entry['thumbnail'] : '';
			$variant = is_array( $entry['variant'] ?? null ) ? $entry['variant'] : array();
			$color   = static function ( $value ): string {
				return is_string( $value ) && preg_match( '/^#[0-9a-fA-F]{6}$/', $value ) ? $value : '';
			};

			$entries[ $slug ] = array(
				'type'          => $type,
				// A tier the plugin does not know is the paid one.
				'tier'          => 'free' === ( $entry['tier'] ?? '' ) ? 'free' : 'pro',
				'version'       => (int) ( $entry['version'] ?? 0 ),
				'requires'      => sanitize_text_field( (string) ( $entry['requires'] ?? '' ) ),
				'viewportWidth' => max( 320, (int) ( $entry['viewportWidth'] ?? 1280 ) ),
				'title'         => sanitize_text_field( (string) ( $entry['title'] ?? $slug ) ),
				'description'   => sanitize_text_field( (string) ( $entry['description'] ?? '' ) ),
				'keywords'      => array_values( array_map( 'sanitize_text_field', array_filter( (array) ( $entry['keywords'] ?? array() ), 'is_string' ) ) ),
				'categories'    => array_values( array_map( 'sanitize_key', array_filter( (array) ( $entry['topics'] ?? array() ), 'is_string' ) ) ),
				'image'         => '' !== $picture ? esc_url_raw( self::get_url() . $slug . '/' . $picture ) : '',
				// One of the colors of a page: the library shows them as one entry.
				'variant'       => is_string( $variant['group'] ?? null ) && preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $variant['group'] )
					? array(
						'group'  => $variant['group'],
						'name'   => sanitize_text_field( (string) ( $variant['name'] ?? '' ) ),
						'label'  => sanitize_text_field( (string) ( $variant['label'] ?? '' ) ),
						'color'  => $color( $variant['color'] ?? '' ),
						'accent' => $color( $variant['accent'] ?? '' ),
					)
					: array(),
			);
		}

		set_transient( self::CACHE, $entries, 12 * HOUR_IN_SECONDS );

		return $entries;
	}
}
