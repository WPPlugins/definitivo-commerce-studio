<?php
/**
 * What the layouts of the Product Hero say about their elements.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

defined( 'ABSPATH' ) || exit;

/**
 * The table of includes/assets/hero-layouts.json, which the editor reads too:
 * the elements each layout shows, the layouts whose areas are no boxes, the
 * length from which a title is long, and what a layout limits and places.
 */
final class LayoutRules {

	/**
	 * The table, read once.
	 *
	 * @var array|null
	 */
	private static $table = null;

	/**
	 * The table.
	 *
	 * @return array
	 */
	private static function get_table(): array {
		if ( null === self::$table ) {
			$file        = dirname( __DIR__, 2 ) . '/assets/hero-layouts.json';
			$data        = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
			self::$table = is_array( $data ) ? $data : array();
		}

		return self::$table;
	}

	/**
	 * Whether the areas of a layout are no boxes: its lists go to the last row by
	 * the stylesheet, and the server does not move them.
	 *
	 * @param string $layout Layout name.
	 * @return bool
	 */
	public static function is_grid( string $layout ): bool {
		return in_array( $layout, (array) ( self::get_table()['grid'] ?? array() ), true );
	}

	/**
	 * The elements a layout shows, in the order of its drawing (decision 0017).
	 *
	 * @param string $layout Layout name.
	 * @return array{content: string[], zone: string[]}
	 */
	public static function get_elements( string $layout ): array {
		$table = (array) ( self::get_table()['elements'][ $layout ] ?? self::get_table()['elements']['split'] ?? array() );

		return array(
			'content' => array_values( (array) ( $table['content'] ?? array() ) ),
			'zone'    => array_values( (array) ( $table['zone'] ?? array() ) ),
		);
	}

	/**
	 * The most items a list has in a layout, in the place it is in: the limit of
	 * the layout may be one number, or one per place.
	 *
	 * @param string $layout    Layout name.
	 * @param string $name      benefits or guarantees.
	 * @param string $placement Where the list is (the answer of get_placement).
	 * @return int
	 */
	public static function get_item_limit( string $layout, string $name, string $placement = '' ): int {
		$general = Elements::get_limit( 'items' );
		$own     = self::get_table()['itemLimits'][ $layout ][ $name ] ?? $general;
		$own     = is_array( $own ) ? ( $own[ $placement ] ?? $general ) : $own;

		return min( $general, (int) $own );
	}

	/**
	 * The most buttons a layout shows.
	 *
	 * @param string $layout Layout name.
	 * @return int
	 */
	public static function get_button_limit( string $layout ): int {
		$general = Elements::get_limit( 'buttons' );

		return min( $general, (int) ( self::get_table()['itemLimits'][ $layout ]['buttons'] ?? $general ) );
	}

	/**
	 * The most photos the social proof has in a layout.
	 *
	 * @param string $layout Layout name.
	 * @return int
	 */
	public static function get_photo_limit( string $layout ): int {
		$general = Elements::get_limit( 'photos' );

		return min( $general, (int) ( self::get_table()['itemLimits'][ $layout ]['photos'] ?? $general ) );
	}

	/**
	 * Where a list goes in a layout. A layout that says where its lists may go
	 * takes what the Hero saved only when it is one of those places, and its first
	 * place otherwise (an empty placement is "the layout's own"). A layout that
	 * says nothing takes what the Hero saved, as it is.
	 *
	 * @param string $layout Layout name.
	 * @param string $name   benefits or guarantees.
	 * @param string $saved  What the Hero saved.
	 * @return string
	 */
	public static function get_placement( string $layout, string $name, string $saved ): string {
		$places = self::get_table()['placements'][ $layout ][ $name ] ?? null;

		if ( ! is_array( $places ) || array() === $places ) {
			return $saved;
		}

		return in_array( $saved, $places, true ) ? $saved : (string) reset( $places );
	}

	/**
	 * How many of the steps of the title of a layout a title is past: 0 is the
	 * large size, and each step is a smaller one. The length is the one of the
	 * text with no markup, decoded, in characters.
	 *
	 * @param string $layout Layout name.
	 * @param string $html   The title as the block has it.
	 * @return int
	 */
	public static function get_title_step( string $layout, string $html ): int {
		$length = mb_strlen( trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ), 'UTF-8' );
		$past   = 0;

		foreach ( (array) ( self::get_table()['titleSteps'][ $layout ] ?? array() ) as $step ) {
			$past += $length > (int) $step ? 1 : 0;
		}

		return $past;
	}
}
