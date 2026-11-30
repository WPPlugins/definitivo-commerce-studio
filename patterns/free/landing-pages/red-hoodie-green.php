<?php
/**
 * Pattern: Red Hoodie Green.
 *
 * A dark green landing page for a product sold as a limited edition, written by hand: a bold top with the name, the price and a tagged photo, a band in motion, a mosaic of details, the specifications, reviews, questions and a closing call.
 *
 * Written by bin/export-template.sh of the paid plugin, from a page of the
 * development site: the content is in red-hoodie-green.html, beside this file, and the
 * pictures it names are files of the plugin (PatternImages).
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'         => __( 'Red Hoodie Green', 'definitivo-commerce-studio' ),
	'description'   => __( 'A dark green landing page for a product sold as a limited edition, written by hand: a bold top with the name, the price and a tagged photo, a band in motion, a mosaic of details, the specifications, reviews, questions and a closing call.', 'definitivo-commerce-studio' ),
	'keywords'      => array(
		__( 'fashion', 'definitivo-commerce-studio' ),
		__( 'streetwear', 'definitivo-commerce-studio' ),
		__( 'limited edition', 'definitivo-commerce-studio' ),
		__( 'bold', 'definitivo-commerce-studio' ),
		__( 'dark', 'definitivo-commerce-studio' ),
	),
	'categories'    => array( 'wpdefcs-general' ),
	'blockTypes'    => array( 'core/post-content' ),
	'postTypes'     => array( 'page' ),
	'viewportWidth' => 1280,
	// One of the colors of a page: the library shows them as one entry.
	'variant'       => array(
		'group'  => 'red-hoodie',
		'name'   => __( 'Red Hoodie', 'definitivo-commerce-studio' ),
		'label'  => __( 'Green', 'definitivo-commerce-studio' ),
		'color'  => '#213021',
		'accent' => '#D8C38E',
	),
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
	'content'       => (string) file_get_contents( __DIR__ . '/red-hoodie-green.html' ),
);
