<?php
/**
 * The widths of a block of products: the width of the block and, independent
 * of it, the width of its content.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Turns the width attributes of a block into wrapper attributes.
 *
 * The block is the full width of its place, or a card of some pixels, centered
 * (`blockWidth`, with the rounding of its corners in `blockRadius`). Inside it
 * the content is as wide as `contentWidth` says: 1280 px while the attribute is
 * empty, another width in pixels, or no limit ("none"). The editor reads the
 * same attributes the same way (src/editor/widths.js).
 */
final class BlockWidth {

	/**
	 * The width of the block as a card, in pixels.
	 */
	const BLOCK_WIDTH_MIN = 480;
	const BLOCK_WIDTH_MAX = 2560;

	/**
	 * The width of the content, in pixels, and the one an empty attribute has.
	 */
	const CONTENT_WIDTH_MIN     = 880;
	const CONTENT_WIDTH_MAX     = 2560;
	const CONTENT_WIDTH_DEFAULT = 1280;

	/**
	 * The rounding of the corners of the card, in pixels, by the name the
	 * attribute has. The large one is the default.
	 */
	const RADIUS         = array(
		'none'   => 0,
		'small'  => 8,
		'medium' => 16,
		'large'  => 24,
	);
	const RADIUS_DEFAULT = 'large';

	/**
	 * A whole number of pixels kept as text ("1280px"), or 0.
	 *
	 * @param mixed $value The attribute.
	 * @return int
	 */
	private static function to_pixels( $value ): int {
		return is_string( $value ) && preg_match( '/^([1-9]\d{2,3})px$/', $value, $matches ) ? (int) $matches[1] : 0;
	}

	/**
	 * The width of the block as a card.
	 *
	 * @param mixed $value The attribute.
	 * @return int Pixels, or 0 for the full width (also for a value out of the range).
	 */
	public static function get_block_width( $value ): int {
		$px = self::to_pixels( $value );

		return $px >= self::BLOCK_WIDTH_MIN && $px <= self::BLOCK_WIDTH_MAX ? $px : 0;
	}

	/**
	 * The width of the content.
	 *
	 * @param mixed $value The attribute.
	 * @return int Pixels, or 0 for no limit. Empty, or out of the range, is the default.
	 */
	public static function get_content_width( $value ): int {
		if ( 'none' === $value ) {
			return 0;
		}

		$px = self::to_pixels( $value );

		return $px >= self::CONTENT_WIDTH_MIN && $px <= self::CONTENT_WIDTH_MAX ? $px : self::CONTENT_WIDTH_DEFAULT;
	}

	/**
	 * The rounding of the corners of the card.
	 *
	 * @param mixed $value The attribute.
	 * @return int Pixels; the large one for anything that is not a name.
	 */
	public static function get_radius( $value ): int {
		return self::RADIUS[ is_string( $value ) && isset( self::RADIUS[ $value ] ) ? $value : self::RADIUS_DEFAULT ];
	}

	/**
	 * The rounding of the corners of a block of the full width, which is square
	 * until its owner chooses a corner (for a block with room at its sides).
	 *
	 * @param mixed $value The attribute.
	 * @return int Pixels; none for anything that is not a name.
	 */
	public static function get_full_radius( $value ): int {
		return is_string( $value ) && isset( self::RADIUS[ $value ] ) ? self::RADIUS[ $value ] : 0;
	}

	/**
	 * Wrapper attributes for the widths.
	 *
	 * A block that is a card is always centered, whatever the theme's layout.
	 * Side margins from the panel become the minimum distance to the edges
	 * instead of pushing the block sideways, so 1280px with 3rem margins stays
	 * centered on wide screens and keeps 3rem of space on phones.
	 *
	 * These declarations come after the panel's own margin styles in the style
	 * attribute, so they win without !important.
	 *
	 * The class "--content-capped" centers what is inside the block in a column,
	 * as wide as the custom property `--wpdefcs-content-width` when the content
	 * has a limit. A block that places its content itself asks for the property
	 * alone. The corners of the card are in a custom property too: the stylesheet
	 * takes them away where the card touches the edges of the window.
	 *
	 * @param array  $attributes  Block attributes.
	 * @param string $root_class  The block's root class, for its modifiers.
	 * @param bool   $cap_content Whether the class of the content is wanted.
	 * @return array{class: string, style: string} The classes with a leading
	 *                                             space, and the declarations.
	 */
	public static function get_wrapper_attributes( array $attributes, string $root_class, bool $cap_content = true ): array {
		$class = '';
		$style = '';
		$block = self::get_block_width( $attributes['blockWidth'] ?? '' );

		if ( $block > 0 ) {
			$margin       = $attributes['style']['spacing']['margin'] ?? array();
			$declarations = wp_style_engine_get_styles(
				array( 'spacing' => array( 'margin' => $margin ) )
			)['declarations'] ?? array();
			$all_sides    = $declarations['margin'] ?? '0px';

			$class .= ' ' . $root_class . '--block-capped';
			$style .= sprintf(
				'--wpdefcs-block-width:%1$dpx;--wpdefcs-block-radius:%4$dpx;width:%1$dpx;max-width:calc(100%% - %2$s - %3$s);margin-left:auto;margin-right:auto;',
				$block,
				self::get_length( $declarations['margin-left'] ?? $all_sides ),
				self::get_length( $declarations['margin-right'] ?? $all_sides ),
				self::get_radius( $attributes['blockRadius'] ?? '' )
			);
		}

		$radius = self::get_full_radius( $attributes['blockRadius'] ?? '' );

		// The full width with the corners its owner chose.
		if ( 0 === $block && $radius > 0 ) {
			$class .= ' ' . $root_class . '--block-rounded';
			$style .= sprintf( '--wpdefcs-block-radius:%dpx;', $radius );
		}

		$content = self::get_content_width( $attributes['contentWidth'] ?? '' );

		// With no limit the content is as wide as the block, less the room a block
		// that goes from edge to edge keeps at its sides.
		$class .= $cap_content ? ' ' . $root_class . '--content-capped' : '';
		$style .= $content > 0 ? sprintf( '--wpdefcs-content-width:%dpx;', $content ) : '';

		return array(
			'class' => $class,
			'style' => $style,
		);
	}

	/**
	 * A margin as a length calc() accepts.
	 *
	 * The editor stores "no margin" as a zero without a unit, and
	 * calc(100% - 0) is not valid CSS: the browser would drop the whole
	 * max-width, and a wide block would run past a narrow screen.
	 *
	 * @param mixed $value Margin from the style engine.
	 * @return string
	 */
	private static function get_length( $value ): string {
		$value = trim( (string) $value );

		return preg_match( '/^-?0*\.?0+$/', $value ) ? '0px' : $value;
	}
}
