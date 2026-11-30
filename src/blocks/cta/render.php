<?php
/**
 * Server-side rendering for the Call to Action block.
 *
 * @package WPDefCommerceStudio
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

echo WPDef\CommerceStudio\Blocks\Cta::render( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while rendering.
