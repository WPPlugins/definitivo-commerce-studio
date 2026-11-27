<?php
/**
 * Pattern: Page footer.
 *
 * The end of a landing page: the brand, columns of links, the ways to reach
 * the store, a strip of facts and a last line. It goes last in the content of
 * a page whose template has no footer of the theme.
 *
 * @package WPDefCommerceStudio
 */

use WPDef\CommerceStudio\Patterns\Samples;

defined( 'ABSPATH' ) || exit;

return array(
	'title'         => _x( 'Page Footer', 'Pattern title', 'definitivo-commerce-studio' ),
	'description'   => _x( 'The end of a landing page: the brand, columns of links, the contact, short facts and a last line with the rights and the ways to pay. Use it on a page whose template has no footer.', 'Pattern description', 'definitivo-commerce-studio' ),
	'keywords'      => array(
		_x( 'footer', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'links', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'contact', 'Pattern keyword', 'definitivo-commerce-studio' ),
		_x( 'landing page', 'Pattern keyword', 'definitivo-commerce-studio' ),
	),
	'postTypes'     => array( 'page' ),
	'viewportWidth' => 1280,
	'content'       => Samples::page(
		array(
			'wpdefcs/footer',
			Samples::footer(
				array(
					__( 'Benefits', 'definitivo-commerce-studio' ) => '#benefits',
					__( 'Gallery', 'definitivo-commerce-studio' )  => '#gallery',
					__( 'Compare', 'definitivo-commerce-studio' )  => '#compare',
					__( 'FAQ', 'definitivo-commerce-studio' )      => '#faq',
					__( 'Buy now', 'definitivo-commerce-studio' )  => '#buy',
				)
			),
		)
	),
);
