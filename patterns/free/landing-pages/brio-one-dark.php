<?php
/**
 * Pattern: Brio One Dark.
 *
 * A dark landing page for a home appliance, written by hand: a top over a full-width photo with the price and four figures, the steps in photos, a pressure chart, the parts on numbered points, the savings in large figures with a comparison table, the technical sheet, reviews, questions and a closing call drawn as a café receipt.
 *
 * Written by bin/export-template.sh of the paid plugin, from a page of the
 * development site: the content is in brio-one-dark.html, beside this file, and the
 * pictures it names are files of the plugin (PatternImages).
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'         => __( 'Brio One Dark', 'definitivo-commerce-studio' ),
	'description'   => __( 'A dark landing page for a home appliance, written by hand: a top over a full-width photo with the price and four figures, the steps in photos, a pressure chart, the parts on numbered points, the savings in large figures with a comparison table, the technical sheet, reviews, questions and a closing call drawn as a café receipt.', 'definitivo-commerce-studio' ),
	'keywords'      => array(
		__( 'coffee', 'definitivo-commerce-studio' ),
		__( 'espresso', 'definitivo-commerce-studio' ),
		__( 'appliance', 'definitivo-commerce-studio' ),
		__( 'kitchen', 'definitivo-commerce-studio' ),
		__( 'dark', 'definitivo-commerce-studio' ),
		__( 'premium', 'definitivo-commerce-studio' ),
	),
	'categories'    => array( 'wpdefcs-general' ),
	'blockTypes'    => array( 'core/post-content' ),
	'postTypes'     => array( 'page' ),
	'viewportWidth' => 1280,
	// One of the colors of a page: the library shows them as one entry.
	'variant'       => array(
		'group'  => 'brio-one',
		'name'   => __( 'Brio One', 'definitivo-commerce-studio' ),
		'label'  => __( 'Dark', 'definitivo-commerce-studio' ),
		'color'  => '#110C09',
		'accent' => '#D08C4E',
	),
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of the plugin.
	'content'       => (string) file_get_contents( __DIR__ . '/brio-one-dark.html' ),
);
