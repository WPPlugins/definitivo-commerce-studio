<?php
/**
 * Pattern: Brio One Light Product.
 *
 * A light landing page for one product of the store, with condensed titles and a warm palette: its name, its description, its price and its photo at the top, then its highlights, its gallery, its technical sheet, its reviews and its questions, and a closing call with its price.
 *
 * Written by bin/export-template.sh of the paid plugin, from a page of the
 * development site: the content is in brio-one-product-light.html, beside this file, and the
 * pictures it names are files of the plugin (PatternImages).
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'         => __( 'Brio One Light Product', 'definitivo-commerce-studio' ),
	'description'   => __( 'A light landing page for one product of the store, with condensed titles and a warm palette: its name, its description, its price and its photo at the top, then its highlights, its gallery, its technical sheet, its reviews and its questions, and a closing call with its price.', 'definitivo-commerce-studio' ),
	'keywords'      => array(
		__( 'product', 'definitivo-commerce-studio' ),
		__( 'appliance', 'definitivo-commerce-studio' ),
		__( 'kitchen', 'definitivo-commerce-studio' ),
		__( 'coffee', 'definitivo-commerce-studio' ),
		__( 'light', 'definitivo-commerce-studio' ),
		__( 'premium', 'definitivo-commerce-studio' ),
	),
	'categories'    => array( 'wpdefcs-product' ),
	'blockTypes'    => array( 'core/post-content' ),
	'postTypes'     => array( 'page' ),
	'viewportWidth' => 1280,
	// One of the colors of a page: the library shows them as one entry.
	'variant'       => array(
		'group'  => 'brio-one-product',
		'name'   => __( 'Brio One Product', 'definitivo-commerce-studio' ),
		'label'  => __( 'Light', 'definitivo-commerce-studio' ),
		'color'  => '#FBF7F1',
		'accent' => '#8A4A16',
	),
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
	'content'       => (string) file_get_contents( __DIR__ . '/brio-one-product-light.html' ),
);
