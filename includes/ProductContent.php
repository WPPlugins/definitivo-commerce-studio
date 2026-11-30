<?php
/**
 * What a product says about itself for the pages made for it.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio;

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce keeps the name, the price, the photos and the attributes of a
 * product, but not what a sales page says of it: its highlights, a figure that
 * stands out and the questions buyers ask. This keeps them with the product,
 * in a tab of its data, so the blocks that show a product read them and a page
 * made for the product comes with them.
 *
 * - The highlights: a title and a text each.
 * - The figure: a short value (a number with its unit) and a text.
 * - The questions: a question and its answer each.
 *
 * All of it is plain text. The tab is the one of the product editor of
 * WooCommerce, and saves with the product.
 */
final class ProductContent {

	/**
	 * The metas of the product that keep each part.
	 */
	const HIGHLIGHTS = '_wpdefcs_highlights';
	const FIGURE     = '_wpdefcs_figure';
	const QUESTIONS  = '_wpdefcs_questions';

	/**
	 * The most highlights and the most questions a product keeps.
	 */
	const MAX_HIGHLIGHTS = 6;
	const MAX_QUESTIONS  = 20;

	/**
	 * Longest text of each field, in characters.
	 */
	const MAX_TITLE    = 120;
	const MAX_TEXT     = 400;
	const MAX_VALUE    = 24;
	const MAX_QUESTION = 200;
	const MAX_ANSWER   = 1200;

	/**
	 * Handle of the script and of the stylesheet of the tab.
	 */
	const HANDLE = 'wpdefcs-product-content';

	/**
	 * The route that says what a product has (get_summary()).
	 */
	const ROUTE = '/product-content';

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
		add_filter( 'woocommerce_product_data_tabs', array( $this, 'add_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( $this, 'render_panel' ) );
		add_action( 'woocommerce_process_product_meta', array( $this, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'rest_api_init', array( self::class, 'register_route' ) );
	}

	/**
	 * The route that says what a product has for a page made for it; only
	 * people who can edit posts may read it.
	 */
	public static function register_route(): void {
		register_rest_route(
			SourceCounts::ROUTE_NAMESPACE,
			self::ROUTE . '/(?P<id>\d+)',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'get_summary' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_posts' );
				},
				'args'                => array(
					'id' => array(
						'type'              => 'integer',
						'required'          => true,
						'sanitize_callback' => 'absint',
					),
				),
			)
		);
	}

	/**
	 * What a product has for a page made for it: how many highlights,
	 * questions, photos in its gallery, reviews and specifications, whether it
	 * has a figure and a short description, and where it is edited. The
	 * library says what is missing before a landing page is used.
	 *
	 * @param \WP_REST_Request $request The request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function get_summary( $request ) {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( absint( $request['id'] ) ) : null;

		if ( ! $product || 'publish' !== $product->get_status() ) {
			return new \WP_Error( 'wpdefcs_no_product', __( 'This product was not found.', 'definitivo-commerce-studio' ), array( 'status' => 404 ) );
		}

		$product_id = $product->get_id();

		return rest_ensure_response(
			array(
				'name'           => wp_strip_all_tags( $product->get_name() ),
				'highlights'     => count( self::get_highlights( $product_id ) ),
				'questions'      => count( self::get_questions( $product_id ) ),
				'hasFigure'      => '' !== self::get_figure( $product_id )['value'],
				'gallery'        => count( array_filter( array_map( 'absint', $product->get_gallery_image_ids() ), 'wp_attachment_is_image' ) ),
				'reviews'        => (int) $product->get_review_count(),
				'specifications' => count(
					Blocks\Specs::get_rows(
						array(
							'productSource' => 'manual',
							'productId'     => $product_id,
						)
					)
				),
				'hasDescription' => '' !== trim( wp_strip_all_tags( $product->get_short_description() ) ),
				'editUrl'        => current_user_can( 'edit_post', $product_id ) ? (string) get_edit_post_link( $product_id, 'raw' ) : '',
			)
		);
	}

	/**
	 * The highlights of a product.
	 *
	 * @param int $product_id The ID of the product.
	 * @return array<int, array{title: string, text: string}>
	 */
	public static function get_highlights( int $product_id ): array {
		return self::clean_highlights( get_post_meta( $product_id, self::HIGHLIGHTS, true ) );
	}

	/**
	 * The figure of a product.
	 *
	 * @param int $product_id The ID of the product.
	 * @return array{value: string, text: string}
	 */
	public static function get_figure( int $product_id ): array {
		return self::clean_figure( get_post_meta( $product_id, self::FIGURE, true ) );
	}

	/**
	 * The questions of a product.
	 *
	 * @param int $product_id The ID of the product.
	 * @return array<int, array{question: string, answer: string}>
	 */
	public static function get_questions( int $product_id ): array {
		return self::clean_questions( get_post_meta( $product_id, self::QUESTIONS, true ) );
	}

	/**
	 * The highlights of a list as it was sent or stored: the ones with a title
	 * or a text, each cut to its length.
	 *
	 * @param mixed $value The list.
	 * @return array<int, array{title: string, text: string}>
	 */
	public static function clean_highlights( $value ): array {
		$list = array();

		foreach ( is_array( $value ) ? $value : array() as $item ) {
			$title = self::clean_line( is_array( $item ) ? ( $item['title'] ?? '' ) : '', self::MAX_TITLE );
			$text  = self::clean_lines( is_array( $item ) ? ( $item['text'] ?? '' ) : '', self::MAX_TEXT );

			if ( '' !== $title || '' !== $text ) {
				$list[] = array(
					'title' => $title,
					'text'  => $text,
				);
			}
		}

		return array_slice( $list, 0, self::MAX_HIGHLIGHTS );
	}

	/**
	 * The figure as it was sent or stored.
	 *
	 * @param mixed $value The figure.
	 * @return array{value: string, text: string}
	 */
	public static function clean_figure( $value ): array {
		$value = is_array( $value ) ? $value : array();

		return array(
			'value' => self::clean_line( $value['value'] ?? '', self::MAX_VALUE ),
			'text'  => self::clean_lines( $value['text'] ?? '', self::MAX_TEXT ),
		);
	}

	/**
	 * The questions of a list as it was sent or stored: the ones with a
	 * question and an answer.
	 *
	 * @param mixed $value The list.
	 * @return array<int, array{question: string, answer: string}>
	 */
	public static function clean_questions( $value ): array {
		$list = array();

		foreach ( is_array( $value ) ? $value : array() as $item ) {
			$question = self::clean_line( is_array( $item ) ? ( $item['question'] ?? '' ) : '', self::MAX_QUESTION );
			$answer   = self::clean_lines( is_array( $item ) ? ( $item['answer'] ?? '' ) : '', self::MAX_ANSWER );

			if ( '' !== $question && '' !== $answer ) {
				$list[] = array(
					'question' => $question,
					'answer'   => $answer,
				);
			}
		}

		return array_slice( $list, 0, self::MAX_QUESTIONS );
	}

	/**
	 * Add the tab to the data of the product.
	 *
	 * @param array $tabs The tabs.
	 * @return array
	 */
	public function add_tab( $tabs ) {
		$tabs = is_array( $tabs ) ? $tabs : array();

		$tabs['wpdefcs_content'] = array(
			'label'    => __( 'Commerce Studio', 'definitivo-commerce-studio' ),
			'target'   => 'wpdefcs_product_content',
			'class'    => array(),
			'priority' => 75,
		);

		return $tabs;
	}

	/**
	 * The script and the stylesheet of the tab, in the screen of a product.
	 */
	public function enqueue(): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen || 'product' !== $screen->id ) {
			return;
		}

		$asset = dirname( $this->file ) . '/build/product-content/index.asset.php';

		if ( ! is_readable( $asset ) ) {
			return;
		}

		$meta = require $asset;

		wp_enqueue_script( self::HANDLE, plugins_url( 'build/product-content/index.js', $this->file ), $meta['dependencies'], $meta['version'], true );
		wp_enqueue_style( self::HANDLE, plugins_url( 'build/product-content/index.css', $this->file ), array(), $meta['version'] );
		wp_style_add_data( self::HANDLE, 'rtl', 'replace' );
	}

	/**
	 * Draw the tab: the highlights, the figure and the questions.
	 */
	public function render_panel(): void {
		global $post;

		$product_id = $post instanceof \WP_Post ? (int) $post->ID : 0;
		$highlights = self::get_highlights( $product_id );
		$figure     = self::get_figure( $product_id );
		$questions  = self::get_questions( $product_id );

		echo '<div id="wpdefcs_product_content" class="panel woocommerce_options_panel wpdefcs-product-content hidden">';

		printf(
			'<p class="wpdefcs-product-content__intro">%s</p>',
			esc_html__( 'What the pages made for this product say about it. The blocks of Commerce Studio that show a product read it from here.', 'definitivo-commerce-studio' )
		);

		// The highlights.
		self::render_list(
			'highlights',
			__( 'Highlights', 'definitivo-commerce-studio' ),
			__( 'What makes this product worth buying, each with a short title and one or two lines.', 'definitivo-commerce-studio' ),
			__( 'Add a highlight', 'definitivo-commerce-studio' ),
			self::MAX_HIGHLIGHTS,
			$highlights,
			static function ( string $index, array $item ): void {
				self::render_field( 'highlights', $index, 'title', __( 'Title', 'definitivo-commerce-studio' ), $item['title'] ?? '', self::MAX_TITLE );
				self::render_field( 'highlights', $index, 'text', __( 'Text', 'definitivo-commerce-studio' ), $item['text'] ?? '', self::MAX_TEXT, 2 );
			}
		);

		// The figure.
		printf(
			'<div class="wpdefcs-product-content__group" role="group" aria-labelledby="wpdefcs-content-figure"><h4 id="wpdefcs-content-figure" class="wpdefcs-product-content__title">%1$s</h4><p class="wpdefcs-product-content__help">%2$s</p><div class="wpdefcs-product-content__item">',
			esc_html__( 'Figure', 'definitivo-commerce-studio' ),
			esc_html__( 'A number of the product that stands out, with its unit, and what it means: "320 g/m²", "12 h", "100%".', 'definitivo-commerce-studio' )
		);
		self::render_field( 'figure', '', 'value', __( 'Value', 'definitivo-commerce-studio' ), $figure['value'], self::MAX_VALUE );
		self::render_field( 'figure', '', 'text', __( 'Text', 'definitivo-commerce-studio' ), $figure['text'], self::MAX_TEXT, 2 );
		echo '</div></div>';

		// The questions.
		self::render_list(
			'questions',
			__( 'Questions', 'definitivo-commerce-studio' ),
			__( 'What buyers ask before they buy this product, and the answer to each.', 'definitivo-commerce-studio' ),
			__( 'Add a question', 'definitivo-commerce-studio' ),
			self::MAX_QUESTIONS,
			$questions,
			static function ( string $index, array $item ): void {
				self::render_field( 'questions', $index, 'question', __( 'Question', 'definitivo-commerce-studio' ), $item['question'] ?? '', self::MAX_QUESTION );
				self::render_field( 'questions', $index, 'answer', __( 'Answer', 'definitivo-commerce-studio' ), $item['answer'] ?? '', self::MAX_ANSWER, 3 );
			}
		);

		echo '</div>';
	}

	/**
	 * A list of the tab: its items, an empty one to be filled and, for the
	 * script, the model of a new item and the button that adds one.
	 *
	 * Without the script the list still works: the empty item is there, and
	 * another comes after the product is saved.
	 *
	 * @param string   $name   The name of the list in the form.
	 * @param string   $title  Its title.
	 * @param string   $help   What it is for.
	 * @param string   $add    The label of the button that adds an item.
	 * @param int      $most   The most items it has.
	 * @param array    $items  The items it has.
	 * @param callable $fields Draws the fields of an item: its index, the item.
	 */
	private static function render_list( string $name, string $title, string $help, string $add, int $most, array $items, callable $fields ): void {
		printf(
			'<div class="wpdefcs-product-content__group" role="group" aria-labelledby="wpdefcs-content-%1$s" data-wpdefcs-list="%1$s" data-most="%2$d"><h4 id="wpdefcs-content-%1$s" class="wpdefcs-product-content__title">%3$s</h4><p class="wpdefcs-product-content__help">%4$s</p><div class="wpdefcs-product-content__items">',
			esc_attr( $name ),
			(int) $most,
			esc_html( $title ),
			esc_html( $help )
		);

		// One empty item after the ones the product has, while there is room.
		if ( count( $items ) < $most ) {
			$items[] = array();
		}

		foreach ( array_values( $items ) as $index => $item ) {
			self::render_item( (string) $index, $item, $fields );
		}

		echo '</div>';

		// The model of a new item, which the script copies with its position.
		echo '<template>';
		self::render_item( '__index__', array(), $fields );
		echo '</template>';

		printf(
			'<p class="wpdefcs-product-content__add" hidden><button type="button" class="button" data-wpdefcs-add>%s</button></p></div>',
			esc_html( $add )
		);
	}

	/**
	 * One item of a list: its fields and the button that takes it out, which
	 * the script turns on.
	 *
	 * @param string   $index  Its position, or the mark the script replaces.
	 * @param array    $item   The item.
	 * @param callable $fields Draws the fields of the item.
	 */
	private static function render_item( string $index, array $item, callable $fields ): void {
		echo '<div class="wpdefcs-product-content__item" data-wpdefcs-item>';
		$fields( $index, $item );
		printf(
			'<p class="wpdefcs-product-content__remove" hidden><button type="button" class="button-link button-link-delete" data-wpdefcs-remove>%s</button></p></div>',
			esc_html__( 'Remove', 'definitivo-commerce-studio' )
		);
	}

	/**
	 * One field: a line of text, or a text of more lines.
	 *
	 * @param string $group The name of the list, or of the group, in the form.
	 * @param string $index The position of the item; empty for a group that is not a list.
	 * @param string $field The name of the field.
	 * @param string $label Its label.
	 * @param string $value Its value.
	 * @param int    $most  The most characters it takes.
	 * @param int    $rows  Lines of a text of more lines; 0 is one line.
	 */
	private static function render_field( string $group, string $index, string $field, string $label, string $value, int $most, int $rows = 0 ): void {
		$name = 'wpdefcs_' . $group . ( '' !== $index ? '[' . $index . ']' : '' ) . '[' . $field . ']';
		$id   = 'wpdefcs_' . $group . ( '' !== $index ? '_' . $index : '' ) . '_' . $field;

		printf( '<p class="wpdefcs-product-content__field"><label for="%1$s">%2$s</label>', esc_attr( $id ), esc_html( $label ) );

		if ( $rows > 0 ) {
			printf(
				'<textarea id="%1$s" name="%2$s" rows="%3$d" maxlength="%4$d">%5$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				(int) $rows,
				(int) $most,
				esc_textarea( $value )
			);
		} else {
			printf(
				'<input type="text" id="%1$s" name="%2$s" value="%3$s" maxlength="%4$d">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				(int) $most
			);
		}

		echo '</p>';
	}

	/**
	 * Save what the tab sent, with the product.
	 *
	 * WooCommerce calls this after it checked its nonce and that the person may
	 * edit the product; both are checked here again, since the metas are of
	 * this plugin.
	 *
	 * @param int $product_id The ID of the product.
	 */
	public function save( $product_id ): void {
		$product_id = absint( $product_id );
		$nonce      = isset( $_POST['woocommerce_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ) : '';

		if ( ! $product_id || ! wp_verify_nonce( $nonce, 'woocommerce_save_data' ) || ! current_user_can( 'edit_post', $product_id ) ) {
			return;
		}

		// A form that does not have the tab (a quick edit) changes nothing.
		if ( ! isset( $_POST['wpdefcs_figure'] ) ) {
			return;
		}

		// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each text is cleaned by clean_*().
		$highlights = self::clean_highlights( isset( $_POST['wpdefcs_highlights'] ) ? wp_unslash( $_POST['wpdefcs_highlights'] ) : array() );
		$figure     = self::clean_figure( wp_unslash( $_POST['wpdefcs_figure'] ) );
		$questions  = self::clean_questions( isset( $_POST['wpdefcs_questions'] ) ? wp_unslash( $_POST['wpdefcs_questions'] ) : array() );
		// phpcs:enable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		self::store( $product_id, self::HIGHLIGHTS, $highlights );
		self::store( $product_id, self::FIGURE, '' !== $figure['value'] || '' !== $figure['text'] ? $figure : array() );
		self::store( $product_id, self::QUESTIONS, $questions );
	}

	/**
	 * Keep a part of the content of a product, or forget it when it is empty.
	 *
	 * @param int    $product_id The ID of the product.
	 * @param string $key        The meta.
	 * @param array  $value      The part.
	 */
	public static function store( int $product_id, string $key, array $value ): void {
		if ( $value ) {
			update_post_meta( $product_id, $key, wp_slash( $value ) );
		} else {
			delete_post_meta( $product_id, $key );
		}
	}

	/**
	 * A text of one line, without tags.
	 *
	 * @param mixed $value  The text.
	 * @param int   $length Longest it is, in characters.
	 * @return string
	 */
	private static function clean_line( $value, int $length ): string {
		return mb_substr( trim( sanitize_text_field( is_string( $value ) ? $value : '' ) ), 0, $length );
	}

	/**
	 * A text of more than one line, without tags.
	 *
	 * @param mixed $value  The text.
	 * @param int   $length Longest it is, in characters.
	 * @return string
	 */
	private static function clean_lines( $value, int $length ): string {
		return mb_substr( trim( sanitize_textarea_field( is_string( $value ) ? $value : '' ) ), 0, $length );
	}
}
