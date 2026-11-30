<?php
/**
 * A photo that opens large when it is clicked.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

defined( 'ABSPATH' ) || exit;

/**
 * The galleries may open a photo large, over the page, when it is clicked.
 * On the server the photo becomes a link to its file, so without the script
 * of the visitor a click still shows the photo; the script opens it in a
 * dialog of the browser instead, with the others of the same gallery one
 * step away (src/zoom/zoom.js, src/styles/_zoom.scss).
 */
final class Zoom {

	/**
	 * Whether the block opens its photos large: it does not, unless it says so.
	 *
	 * @param array $attributes Block attributes.
	 * @return bool
	 */
	public static function is_on( array $attributes ): bool {
		return ! empty( $attributes['zoom'] );
	}

	/**
	 * A photo inside the link that opens it large.
	 *
	 * @param string $image   The image, already escaped: the link names it, so
	 *                        it comes with no text of its own.
	 * @param int    $id      ID of the attachment.
	 * @param string $name    What the photo is, for who cannot see it.
	 * @param string $caption What is written under the large photo, if anything.
	 * @param string $css     Class of the link, of the block that has it.
	 * @return string The image as it came, when its file cannot be found.
	 */
	public static function wrap( string $image, int $id, string $name, string $caption, string $css ): string {
		$file = Picture::get_source( $id );

		if ( ! $file ) {
			return $image;
		}

		$label = '' !== $name
			/* translators: %s: what a photo shows. */
			? sprintf( __( 'Enlarge the photo: %s', 'definitivo-commerce-studio' ), $name )
			: __( 'Enlarge the photo', 'definitivo-commerce-studio' );

		return sprintf(
			'<a class="%1$s wpdefcs-zoom-link" href="%2$s" data-wpdefcs-zoom data-zoom-width="%3$d" data-zoom-height="%4$d" data-zoom-alt="%5$s" data-zoom-caption="%6$s" aria-label="%7$s">%8$s</a>',
			esc_attr( $css ),
			esc_url( $file[0] ),
			(int) $file[1],
			(int) $file[2],
			esc_attr( $name ),
			esc_attr( $caption ),
			esc_attr( $label ),
			$image
		);
	}

	/**
	 * What the dialog says, for the element that holds the photos of one
	 * gallery: an attribute with the words of its buttons.
	 *
	 * @return string The attribute, with a space before it.
	 */
	public static function get_labels_attribute(): string {
		return sprintf(
			' data-wpdefcs-zoom-labels="%s"',
			esc_attr(
				(string) wp_json_encode(
					array(
						'dialog'   => __( 'Photo', 'definitivo-commerce-studio' ),
						'close'    => __( 'Close', 'definitivo-commerce-studio' ),
						'previous' => __( 'Previous photo', 'definitivo-commerce-studio' ),
						'next'     => __( 'Next photo', 'definitivo-commerce-studio' ),
					)
				)
			)
		);
	}
}
