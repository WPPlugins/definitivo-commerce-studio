<?php
/**
 * Server-side rendering for the Page Header block.
 *
 * @package WPDefCommerceStudio
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

echo WPDef\CommerceStudio\Blocks\Header::render( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while rendering.
