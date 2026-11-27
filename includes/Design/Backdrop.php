<?php
/**
 * A photo behind the whole block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Design;

use WPDef\CommerceStudio\ProductMarkup;

defined( 'ABSPATH' ) || exit;

/**
 * The background image a block may have: a photo of the media library that
 * fills the block, anchored where the owner says, under a color of the owner's
 * choice, as strong as the owner says, that keeps what is over it readable.
 *
 * The attributes are the same in every block that has one: `backgroundImageId`,
 * `backgroundFocalX` and `backgroundFocalY` (from 0 to 1), `backgroundOverlayColor`
 * and `backgroundOverlayStrength` (from 0 to 100). The editor has one panel for
 * them (src/editor/BackdropPanel.js) and the stylesheet one mixin
 * (src/styles/_backdrop.scss).
 */
final class Backdrop {

	/**
	 * How strong the color over the photo is while the block says nothing:
	 * none, so that a photo made to be a background is seen as it is.
	 */
	const OVERLAY_DEFAULT = 0;

	/**
	 * The ID of the photo, when it is an image the site still has.
	 *
	 * @param array $attributes Block attributes.
	 * @return int 0 when the block has no background image.
	 */
	public static function get_image_id( array $attributes ): int {
		$image_id = absint( $attributes['backgroundImageId'] ?? 0 );

		return $image_id && wp_attachment_is_image( $image_id ) ? $image_id : 0;
	}

	/**
	 * The photo, to be put first inside the box that has the background of the
	 * block. It is decoration: it has no text alternative.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $root       Root class of the block.
	 * @return string Empty when the block has no background image.
	 */
	public static function render( array $attributes, string $root ): string {
		$image_id = self::get_image_id( $attributes );

		if ( ! $image_id ) {
			return '';
		}

		$focal = array();

		foreach ( array( 'backgroundFocalX', 'backgroundFocalY' ) as $axis ) {
			$value   = $attributes[ $axis ] ?? 0.5;
			$focal[] = ( is_numeric( $value ) ? (int) round( min( 1, max( 0, (float) $value ) ) * 100 ) : 50 ) . '%';
		}

		$image = wp_get_attachment_image(
			$image_id,
			'full',
			false,
			array(
				'class'    => $root . '__backdrop-image',
				'alt'      => '',
				'sizes'    => '100vw',
				'loading'  => 'lazy',
				'decoding' => 'async',
				'style'    => 'object-position:' . implode( ' ', $focal ),
			)
		);

		if ( '' === $image ) {
			return '';
		}

		$allowed                 = ProductMarkup::get_allowed_html();
		$allowed['img']['style'] = true;

		return sprintf( '<div class="%1$s__backdrop" aria-hidden="true">%2$s</div>', $root, wp_kses( $image, $allowed ) );
	}

	/**
	 * The color over the photo and how strong it is, as custom properties of
	 * the root. Nothing is sent for a block with no background image, nor for
	 * what the block left as it comes.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<string, string>
	 */
	public static function get_variables( array $attributes ): array {
		if ( ! self::get_image_id( $attributes ) ) {
			return array();
		}

		$variables = array();
		$color     = CssValue::color( $attributes['backgroundOverlayColor'] ?? '' );
		$strength  = Design::number( $attributes['backgroundOverlayStrength'] ?? null, self::OVERLAY_DEFAULT, 0, 100 );

		if ( '' !== $color ) {
			$variables['--wpdefcs-backdrop-overlay'] = $color;
		}

		if ( self::OVERLAY_DEFAULT !== $strength ) {
			$variables['--wpdefcs-backdrop-alpha'] = $strength . '%';
		}

		return $variables;
	}
}
