<?php
/**
 * Server-side rendering for the Pricing Table block.
 *
 * @package WPDefCommerceStudio
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

echo WPDef\CommerceStudio\Blocks\Pricing::render( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while rendering.
