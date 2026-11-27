<?php
/**
 * Server-side rendering for the Product Scrolling block.
 *
 * @package WPDefCommerceStudio
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

echo WPDef\CommerceStudio\Blocks\ProductScrolling::render( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while rendering.
