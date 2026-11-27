<?php
/**
 * What the elements of a Product Hero are, from its attributes (decision 0017).
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks\ProductHero;

defined( 'ABSPATH' ) || exit;

/**
 * Each element of the Hero is an attribute of its own, an object of the content
 * group. The attribute a Hero saves replaces the whole object, so what the Hero
 * has is read over the defaults of includes/assets/hero-elements.json, field by
 * field, and a field that is not of the element is dropped. The editor reads the
 * same table (src/blocks/product-hero/elements.js).
 */
final class Elements {

	/**
	 * The table, read once.
	 *
	 * @var array|null
	 */
	private static $table = null;

	/**
	 * The table of the defaults and the limits.
	 *
	 * @return array
	 */
	public static function get_table(): array {
		if ( null === self::$table ) {
			$file        = dirname( __DIR__, 2 ) . '/assets/hero-elements.json';
			$data        = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
			self::$table = is_array( $data ) ? $data : array();
		}

		return self::$table;
	}

	/**
	 * The most buttons a Hero shows, the most items a list has and the most photos
	 * the social proof has.
	 *
	 * @param string $name buttons, items or photos.
	 * @return int
	 */
	public static function get_limit( string $name ): int {
		return (int) ( self::get_table()['limits'][ $name ] ?? 0 );
	}

	/**
	 * One object read over its defaults.
	 *
	 * @param mixed $saved    What the Hero has.
	 * @param array $defaults The defaults.
	 * @return array
	 */
	private static function merge( $saved, array $defaults ): array {
		$saved = is_array( $saved ) ? $saved : array();
		$out   = $defaults;

		foreach ( $defaults as $field => $value ) {
			if ( array_key_exists( $field, $saved ) && gettype( $saved[ $field ] ) === gettype( $value ) ) {
				$out[ $field ] = $saved[ $field ];
			}
		}

		return $out;
	}

	/**
	 * An element of the Hero.
	 *
	 * @param array  $attributes Attributes of the Hero.
	 * @param string $name       The element: topLabel, heading, subtitle, summary, rating, price, countdown, socialProof, trust.
	 * @return array Its fields.
	 */
	public static function get( array $attributes, string $name ): array {
		$defaults = (array) ( self::get_table()['elements'][ $name ] ?? array() );

		return self::merge( $attributes[ $name ] ?? null, $defaults );
	}

	/**
	 * The buttons of the Hero: the main one, then the second, and so on up to the
	 * limit. Each one is read over the default of its place (the last default is
	 * the one of the places that have none).
	 *
	 * @param array $attributes Attributes of the Hero.
	 * @param int   $limit      The most buttons the layout has (0 is the general limit).
	 * @return array[] The buttons, shown or not.
	 */
	public static function get_buttons( array $attributes, int $limit = 0 ): array {
		$defaults = (array) ( self::get_table()['elements']['buttons'] ?? array() );
		$saved    = is_array( $attributes['buttons'] ?? null ) ? array_values( $attributes['buttons'] ) : array();
		$buttons  = array();
		$most     = $limit > 0 ? min( $limit, self::get_limit( 'buttons' ) ) : self::get_limit( 'buttons' );
		$count    = min( $most, max( count( $defaults ), count( $saved ) ) );

		for ( $index = 0; $index < $count; $index++ ) {
			$base      = $defaults[ $index ] ?? end( $defaults );
			$buttons[] = self::merge( $saved[ $index ] ?? null, array_merge( (array) $base, array( 'show' => isset( $defaults[ $index ] ) ? $base['show'] : false ) ) );
		}

		return $buttons;
	}

	/**
	 * A list of items (benefits or guarantees) of the Hero.
	 *
	 * @param array  $attributes Attributes of the Hero.
	 * @param string $name       benefits or guarantees.
	 * @param int    $limit      The most items it shows.
	 * @return array The list, with its items cut to the limit and made of icon, title and line only.
	 */
	public static function get_list( array $attributes, string $name, int $limit ): array {
		$defaults = (array) ( self::get_table()['elements'][ $name ] ?? array() );
		$list     = self::merge( $attributes[ $name ] ?? null, $defaults );
		$items    = array();

		foreach ( array_values( (array) $list['items'] ) as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$items[] = array(
				'icon'  => is_string( $item['icon'] ?? null ) ? $item['icon'] : '',
				'title' => is_string( $item['title'] ?? null ) ? $item['title'] : '',
				'line'  => is_string( $item['line'] ?? null ) ? $item['line'] : '',
			);
		}

		$list['items'] = array_slice( $items, 0, max( 0, $limit ) );

		return $list;
	}
}
