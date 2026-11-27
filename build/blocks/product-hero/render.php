<?php
/**
 * Server-side rendering for the Product Hero block.
 *
 * The Hero has no blocks inside (decision 0017): its elements are attributes, and
 * the server draws them in the order of the layout. Blocks saved inside a Hero
 * before that are not read; the Hero draws with what its attributes say.
 *
 * @package WPDefCommerceStudio
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

echo WPDef\CommerceStudio\Blocks\ProductHero::render_configured( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while rendering.
