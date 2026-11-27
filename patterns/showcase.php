<?php
/**
 * The landing pages of the paid tier, as the library shows them to who does
 * not have them: what each one is called, what it is for and a picture of it.
 *
 * The page itself is not here. It comes with the paid plugin, and when it is
 * registered the library shows the real one, with its live preview, in the
 * place of this entry. The picture is a file of src/library/showcase/, by the
 * slug of the page, which the build of the library carries.
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

return array(
	'flash-sale' => array(
		'title'       => _x( 'Flash Sale', 'Pattern title', 'definitivo-commerce-studio' ),
		'description' => _x( 'A dark landing page for a sale that ends soon: the product on sale with the time left, more products on sale, three reasons to buy now, what buyers say and a bar to buy at the end.', 'Pattern description', 'definitivo-commerce-studio' ),
		'keywords'    => array(
			_x( 'landing page', 'Pattern keyword', 'definitivo-commerce-studio' ),
			_x( 'sale', 'Pattern keyword', 'definitivo-commerce-studio' ),
			_x( 'campaign', 'Pattern keyword', 'definitivo-commerce-studio' ),
		),
		'categories'  => array( 'wpdefcs-campaign' ),
	),
);
