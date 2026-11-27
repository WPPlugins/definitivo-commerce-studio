<?php
/**
 * Server-side rendering for the Page Footer block.
 *
 * @package WPDefCommerceStudio
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

echo WPDef\CommerceStudio\Blocks\Footer::render( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while rendering.
