<?php
/**
 * The words of a title.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * What the blocks need to know of the words of a title, to keep a word from
 * being broken in the middle.
 *
 * A title may be as large as its owner says, and a screen as narrow as a
 * phone: a word that does not fit in a line is broken by the browser. The
 * block tells the stylesheet how long the longest word is, and the stylesheet
 * keeps the title small enough for that word to fit.
 */
final class Words {

	/**
	 * How many characters the longest word of a text has. A hyphen, a dash
	 * and a slash end a word, as a space does: a line may break there.
	 *
	 * @param string $text The text, without tags.
	 * @return int 0 for an empty text.
	 */
	public static function longest( string $text ): int {
		$longest = 0;
		$words   = preg_split( '/[\s\-\x{2010}-\x{2014}\/]+/u', $text );

		foreach ( is_array( $words ) ? $words : array() as $word ) {
			$longest = max( $longest, mb_strlen( $word ) );
		}

		return $longest;
	}

	/**
	 * The attribute that tells the stylesheet how long the longest word of a
	 * title is, for the title itself.
	 *
	 * @param string $text The text, without tags.
	 * @return string The attribute, with a space before it; empty for an
	 * empty text.
	 */
	public static function get_style( string $text ): string {
		$longest = self::longest( $text );

		return $longest > 0 ? sprintf( ' style="--wpdefcs-longest:%d"', $longest ) : '';
	}
}
