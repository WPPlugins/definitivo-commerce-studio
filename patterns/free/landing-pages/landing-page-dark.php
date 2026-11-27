<?php
/**
 * Pattern: Landing Page Dark.
 *
 * A whole page for one product, in the dark color scheme: every block of
 * the page follows the theme, with a dark background and a light text.
 *
 * @package WPDefCommerceStudio
 */

use WPDef\CommerceStudio\Patterns\Samples;

defined( 'ABSPATH' ) || exit;

return array(
	'title'         => _x( 'Landing Page Dark', 'Pattern title', 'definitivo-commerce-studio' ),
	'description'   => _x( 'A landing page for one product on a dark background: a bar with links to its sections, the product at the top, its photos, its story, its details, the product point by point and beside the others, what buyers say, their questions, more products and a footer.', 'Pattern description', 'definitivo-commerce-studio' ),
	'keywords'      => array(
		_x( 'landing page', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'product', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'dark', 'Pattern keyword', 'definitivo-commerce-studio' ),
	),
	'categories'    => array( 'wpdefcs-product' ),
	'blockTypes'    => array( 'core/post-content' ),
	'postTypes'     => array( 'page' ),
	'viewportWidth' => 1280,
	'content'       => Samples::landing_page( 'dark' ),
);
