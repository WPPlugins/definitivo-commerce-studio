<?php
/**
 * Pattern: Page header.
 *
 * The bar at the top of a landing page: the brand, the links to the sections
 * of the page and a button. It goes first in the content of a page whose
 * template has no header of the theme.
 *
 * @package WPDefCommerceStudio
 */

use WPDef\CommerceStudio\Patterns\Samples;

defined( 'ABSPATH' ) || exit;

return array(
	'title'         => _x( 'Page Header', 'Pattern title', 'definitivo-commerce-studio' ),
	'description'   => _x( 'The bar at the top of a landing page: the brand, the links to the sections of the page and a button. Use it on a page whose template has no header.', 'Pattern description', 'definitivo-commerce-studio' ),
	'keywords'      => array(
		_x( 'header', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'navigation', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'menu', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'landing page', 'Pattern keyword', 'definitivo-commerce-studio' ),
	),
	'postTypes'     => array( 'page' ),
	'viewportWidth' => 1280,
	'content'       => Samples::page(
		array(
			'wpdefcs/header',
			Samples::header(
				array(
					__( 'Benefits', 'definitivo-commerce-studio' ) => '#benefits',
					__( 'Gallery', 'definitivo-commerce-studio' )  => '#gallery',
					__( 'Compare', 'definitivo-commerce-studio' )  => '#compare',
					__( 'FAQ', 'definitivo-commerce-studio' )      => '#faq',
				),
				'#buy'
			),
		)
	),
);
