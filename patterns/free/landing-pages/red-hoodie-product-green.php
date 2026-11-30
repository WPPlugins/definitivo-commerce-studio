<?php
/**
 * Pattern: Red Hoodie Green Product.
 *
 * A dark green landing page for one product of the store, in a bold style: its name in huge letters, its description, its price and its photo at the top, a band in motion, then its highlights, its technical sheet, its reviews and its questions.
 *
 * Written by bin/export-template.sh of the paid plugin, from a page of the
 * development site: the content is in red-hoodie-product-green.html, beside this file, and the
 * pictures it names are files of the plugin (PatternImages).
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'         => __( 'Red Hoodie Green Product', 'definitivo-commerce-studio' ),
	'description'   => __( 'A dark green landing page for one product of the store, in a bold style: its name in huge letters, its description, its price and its photo at the top, a band in motion, then its highlights, its technical sheet, its reviews and its questions.', 'definitivo-commerce-studio' ),
	'keywords'      => array(
		__( 'product', 'definitivo-commerce-studio' ),
		__( 'fashion', 'definitivo-commerce-studio' ),
		__( 'streetwear', 'definitivo-commerce-studio' ),
		__( 'bold', 'definitivo-commerce-studio' ),
		__( 'dark', 'definitivo-commerce-studio' ),
	),
	'categories'    => array( 'wpdefcs-product' ),
	'blockTypes'    => array( 'core/post-content' ),
	'postTypes'     => array( 'page' ),
	'viewportWidth' => 1280,
	// One of the colors of a page: the library shows them as one entry.
	'variant'       => array(
		'group'  => 'red-hoodie-product',
		'name'   => __( 'Red Hoodie Product', 'definitivo-commerce-studio' ),
		'label'  => __( 'Green', 'definitivo-commerce-studio' ),
		'color'  => '#213021',
		'accent' => '#D8C38E',
	),
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
	'content'       => (string) file_get_contents( __DIR__ . '/red-hoodie-product-green.html' ),
);
