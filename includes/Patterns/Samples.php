<?php
/**
 * The sample content of the patterns.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Patterns;

defined( 'ABSPATH' ) || exit;

/**
 * The attributes each block has in a pattern: a design that is ready and
 * words that say what to write in their place, in the language of the site.
 *
 * A pattern knows nothing of the store it lands in, so nothing here names a
 * product, a category or an image of the media library: the blocks of products
 * choose what to show by a rule (the featured product, the newest), and the
 * photos are for the owner to choose.
 */
final class Samples {

	/**
	 * The room above and under a block of products, which has none of its own.
	 */
	const ROOM = array(
		'spacing' => array(
			'padding' => array(
				'top'    => '4rem',
				'bottom' => '4rem',
			),
		),
	);

	/**
	 * A block as it is written in the content of a page.
	 *
	 * @param string $name       Block name, such as "wpdefcs/about".
	 * @param array  $attributes Block attributes.
	 * @return string
	 */
	public static function block( string $name, array $attributes ): string {
		return get_comment_delimited_block_content( $name, $attributes, '' );
	}

	/**
	 * The blocks of a whole page, one after the other and touching: the space
	 * the theme puts between the blocks of a page would show as a band of the
	 * background of the page between two blocks that go from edge to edge.
	 *
	 * @param array ...$blocks Each block as [ name, attributes ].
	 * @return string
	 */
	public static function page( array ...$blocks ): string {
		$written = array();

		foreach ( $blocks as list( $name, $attributes ) ) {
			$attributes['style']['spacing']['margin'] = array(
				'top'    => '0',
				'bottom' => '0',
			);

			$written[] = self::block( $name, $attributes );
		}

		return implode( "\n\n", $written );
	}

	/**
	 * Where the buttons of a pattern lead: the shop.
	 *
	 * @return string
	 */
	public static function shop_url(): string {
		return function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'shop' ) : home_url( '/' );
	}

	/**
	 * The opening of a page: the featured product of the store, in the Launch
	 * layout, with what makes a visitor trust the purchase.
	 *
	 * The title is a heading of level 2: the theme already shows the title of the
	 * page as the first heading.
	 *
	 * @return array
	 */
	public static function hero_launch(): array {
		return array(
			'layoutName'    => 'split',
			'productSource' => 'auto',
			'autoCriterion' => 'featured',
			'topLabel'      => array(
				'show' => true,
				'text' => __( 'New arrival', 'definitivo-commerce-studio' ),
				'icon' => 'sparkles',
			),
			'trust'         => array(
				'show' => true,
				'text' => __( 'Secure checkout', 'definitivo-commerce-studio' ),
				'icon' => 'shield-check',
			),
			'buttons'       => array(
				array(
					'show'          => true,
					'action'        => 'cart',
					'text'          => '',
					'url'           => '',
					'opensInNewTab' => false,
					'quickBuy'      => false,
					'iconBefore'    => '',
					'iconAfter'     => 'arrow-right',
				),
				array(
					'show'          => true,
					'action'        => 'product',
					'text'          => '',
					'url'           => '',
					'opensInNewTab' => false,
					'quickBuy'      => false,
					'iconBefore'    => '',
					'iconAfter'     => '',
				),
			),
			'benefits'      => array(
				'show'      => true,
				'style'     => '',
				'placement' => '',
				'items'     => array(
					array(
						'icon'  => 'truck',
						'title' => __( 'Fast delivery', 'definitivo-commerce-studio' ),
						'line'  => __( 'all over the country', 'definitivo-commerce-studio' ),
					),
					array(
						'icon'  => 'refresh-cw',
						'title' => __( 'Easy returns', 'definitivo-commerce-studio' ),
						'line'  => __( 'say how many days', 'definitivo-commerce-studio' ),
					),
					array(
						'icon'  => 'award',
						'title' => __( 'Warranty', 'definitivo-commerce-studio' ),
						'line'  => __( 'say how long it lasts', 'definitivo-commerce-studio' ),
					),
				),
			),
		);
	}

	/**
	 * The story of the product: a label, a title, a text, three highlights, a
	 * fact and two buttons.
	 *
	 * @return array
	 */
	public static function about(): array {
		return array(
			'label'       => array(
				'show' => true,
				'icon' => 'sparkles',
				'text' => __( 'About the product', 'definitivo-commerce-studio' ),
			),
			'heading'     => array(
				'text'  => __( 'Made for the way you live.', 'definitivo-commerce-studio' ),
				'level' => 2,
			),
			'description' => __( 'Tell in a few lines what the product is, who it is for and what makes it different. Choose a photo in the sidebar to show it in use.', 'definitivo-commerce-studio' ),
			'features'    => array(
				'show'  => true,
				'items' => array(
					array(
						'icon' => 'circle-check',
						'text' => __( 'The first reason to choose it', 'definitivo-commerce-studio' ),
					),
					array(
						'icon' => 'shield-check',
						'text' => __( 'A second reason, about quality', 'definitivo-commerce-studio' ),
					),
					array(
						'icon' => 'feather',
						'text' => __( 'A third one, about everyday use', 'definitivo-commerce-studio' ),
					),
				),
			),
			'highlight'   => array(
				'show'   => true,
				'icon'   => 'award',
				'strong' => __( 'A number', 'definitivo-commerce-studio' ),
				'text'   => __( 'and what it says about you', 'definitivo-commerce-studio' ),
			),
			'buttons'     => array(
				array(
					'text'          => __( 'Shop now', 'definitivo-commerce-studio' ),
					'url'           => self::shop_url(),
					'opensInNewTab' => false,
					'icon'          => 'arrow-right',
				),
				array(
					'text'          => '',
					'url'           => '',
					'opensInNewTab' => false,
					'icon'          => '',
				),
			),
		);
	}

	/**
	 * The bar at the top of a page: the name of the site as the brand, the
	 * links to sections of the page and a button.
	 *
	 * @param array<string, string> $links  Where each link leads, by its text.
	 * @param string                $button Where the button leads.
	 * @return array
	 */
	public static function header( array $links, string $button ): array {
		$items = array();

		foreach ( $links as $text => $url ) {
			$items[] = array(
				'text' => $text,
				'url'  => $url,
			);
		}

		return array(
			'brand'  => array(
				'text'     => get_bloginfo( 'name' ),
				'icon'     => 'sparkles',
				'imageId'  => 0,
				'imageAlt' => '',
				'url'      => '',
			),
			'links'  => $items,
			'button' => array(
				'show'          => true,
				'text'          => __( 'Buy now', 'definitivo-commerce-studio' ),
				'url'           => $button,
				'icon'          => 'shopping-cart',
				'opensInNewTab' => false,
			),
		);
	}

	/**
	 * The end of a page: the name of the site as the brand, the links to the
	 * sections of the page and to the pages of the store, the contact, a strip
	 * of facts and the last line. The form to leave an email is shown once the
	 * owner gives the address it sends to.
	 *
	 * @param array<string, string> $links Where each link to a section of the
	 *                                     page leads, by its text.
	 * @return array
	 */
	public static function footer( array $links ): array {
		$sections = array();

		foreach ( $links as $text => $url ) {
			$sections[] = array(
				'text' => $text,
				'url'  => $url,
			);
		}

		$fact = static function ( string $icon, string $title, string $text ): array {
			return array(
				'icon'  => $icon,
				'title' => $title,
				'text'  => $text,
			);
		};

		return array(
			'colorScheme' => 'dark',
			'brand'       => array(
				'text'     => get_bloginfo( 'name' ),
				'icon'     => 'sparkles',
				'imageId'  => 0,
				'imageAlt' => '',
				'url'      => '',
			),
			'description' => __( 'Say in two lines what the store sells and what it stands for.', 'definitivo-commerce-studio' ),
			'newsletter'  => array(
				'show'        => true,
				'icon'        => 'mail',
				'title'       => __( 'Get our news', 'definitivo-commerce-studio' ),
				'text'        => __( 'Offers and new products in your email.', 'definitivo-commerce-studio' ),
				'placeholder' => __( 'Your email', 'definitivo-commerce-studio' ),
				'button'      => __( 'Subscribe', 'definitivo-commerce-studio' ),
				'action'      => '',
				'field'       => 'email',
				'method'      => 'post',
			),
			'columns'     => array(
				array(
					'title' => __( 'Navigation', 'definitivo-commerce-studio' ),
					'links' => $sections,
				),
				array(
					'title' => __( 'Store', 'definitivo-commerce-studio' ),
					'links' => array(
						array(
							'text' => __( 'Shop', 'definitivo-commerce-studio' ),
							'url'  => self::shop_url(),
						),
						array(
							'text' => __( 'My account', 'definitivo-commerce-studio' ),
							'url'  => function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'myaccount' ) : home_url( '/' ),
						),
						array(
							'text' => __( 'Privacy policy', 'definitivo-commerce-studio' ),
							'url'  => '' !== (string) get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/' ),
						),
					),
				),
			),
			'contact'     => array(
				'show'  => true,
				'title' => __( 'Contact us', 'definitivo-commerce-studio' ),
				'items' => array(
					array(
						'icon'  => 'headphones',
						'title' => __( 'Customer support', 'definitivo-commerce-studio' ),
						'text'  => 'support@example.com',
						'url'   => 'mailto:support@example.com',
					),
					array(
						'icon'  => 'clock',
						'title' => __( 'Opening hours', 'definitivo-commerce-studio' ),
						'text'  => __( 'Monday to Friday, 9 am to 6 pm', 'definitivo-commerce-studio' ),
						'url'   => '',
					),
				),
			),
			'strip'       => array(
				'show'  => true,
				'items' => array(
					$fact( 'truck', __( 'Fast delivery', 'definitivo-commerce-studio' ), __( 'all over the country', 'definitivo-commerce-studio' ) ),
					$fact( 'shield-check', __( 'Secure checkout', 'definitivo-commerce-studio' ), __( 'your data protected', 'definitivo-commerce-studio' ) ),
					$fact( 'credit-card', __( 'Easy payment', 'definitivo-commerce-studio' ), __( 'card and other methods', 'definitivo-commerce-studio' ) ),
					$fact( 'refresh-cw', __( 'Easy returns', 'definitivo-commerce-studio' ), __( 'say how many days', 'definitivo-commerce-studio' ) ),
				),
			),
			'copyright'   => __( '© {year} {site}. All rights reserved.', 'definitivo-commerce-studio' ),
			'payments'    => array(
				'show'     => true,
				'label'    => __( 'We accept:', 'definitivo-commerce-studio' ),
				'methods'  => array( 'Visa', 'Mastercard', 'PayPal' ),
				'imageId'  => 0,
				'imageAlt' => '',
			),
			'seal'        => array(
				'show'  => true,
				'icon'  => 'lock',
				'title' => __( 'Secure site', 'definitivo-commerce-studio' ),
				'text'  => __( 'SSL certificate', 'definitivo-commerce-studio' ),
			),
			'social'      => array(),
		);
	}

	/**
	 * The photos of the product of the page: the block takes them from the
	 * product the owner chooses when the page is used, or later.
	 *
	 * @return array
	 */
	public static function gallery(): array {
		return array(
			'productSource' => 'manual',
			'productId'     => 0,
			'label'         => array(
				'show' => true,
				'icon' => '',
				'text' => __( 'Product gallery', 'definitivo-commerce-studio' ),
			),
			'heading'       => array(
				'text'  => __( 'See the product in detail.', 'definitivo-commerce-studio' ),
				'level' => 2,
			),
			'description'   => __( 'Explore the design, the finish and the main features up close.', 'definitivo-commerce-studio' ),
		);
	}

	/**
	 * A card of the Features block, with every field it has.
	 *
	 * @param array $card What the card says.
	 * @return array
	 */
	private static function feature_card( array $card ): array {
		return array_merge(
			array(
				'showImage'       => false,
				'imageId'         => 0,
				'imageAlt'        => '',
				'focalX'          => 0.5,
				'focalY'          => 0.5,
				'icon'            => '',
				'label'           => '',
				'stat'            => '',
				'title'           => '',
				'text'            => '',
				'tone'            => 'dark',
				'overlayColor'    => '',
				'overlayStrength' => 50,
			),
			$card
		);
	}

	/**
	 * The details of the product in cards: the first one large beside two
	 * others, or three equal columns.
	 *
	 * @param string $arrangement "featured" or "grid".
	 * @return array
	 */
	public static function features( string $arrangement = 'featured' ): array {
		return array(
			'arrangement' => $arrangement,
			'label'       => array(
				'show' => true,
				'icon' => 'sparkles',
				'text' => __( 'Made to last', 'definitivo-commerce-studio' ),
			),
			'heading'     => array(
				'text'  => __( 'Every detail makes a difference.', 'definitivo-commerce-studio' ),
				'level' => 2,
			),
			'description' => __( 'Say in one line what these details have in common, and why they matter to the person who buys.', 'definitivo-commerce-studio' ),
			'cards'       => array(
				self::feature_card(
					array(
						'icon'      => 'audio-lines',
						'label'     => __( 'Main feature', 'definitivo-commerce-studio' ),
						'title'     => __( 'The strongest point.', 'definitivo-commerce-studio' ),
						'text'      => __( 'One or two lines about what it does for the person who uses the product.', 'definitivo-commerce-studio' ),
						'tone'      => 'light',
						// The photo is the owner's to choose: its place is drawn.
						'showImage' => true,
					)
				),
				self::feature_card(
					array(
						'icon'  => 'battery-charging',
						'stat'  => '00',
						'title' => __( 'A number that matters.', 'definitivo-commerce-studio' ),
						'text'  => __( 'What the number means in everyday use.', 'definitivo-commerce-studio' ),
					)
				),
				self::feature_card(
					array(
						'icon'      => 'feather',
						'showImage' => true,
						'title'     => __( 'Another good reason.', 'definitivo-commerce-studio' ),
						'text'      => __( 'A short text about one more detail of the product.', 'definitivo-commerce-studio' ),
					)
				),
			),
		);
	}

	/**
	 * What buyers say: the average rating, four testimonials in a row that
	 * slides and three facts.
	 *
	 * @return array
	 */
	public static function testimonials(): array {
		$card = static function ( string $name, string $text ): array {
			return array(
				'imageId'  => 0,
				'name'     => $name,
				'verified' => false,
				'rating'   => 0,
				'text'     => $text,
			);
		};

		return array(
			'label'        => array(
				'show' => true,
				'icon' => 'star',
				'text' => __( 'Reviews', 'definitivo-commerce-studio' ),
			),
			'heading'      => array(
				'text'      => __( 'Those who try it, recommend it.', 'definitivo-commerce-studio' ),
				'highlight' => __( 'recommend it.', 'definitivo-commerce-studio' ),
				'level'     => 2,
			),
			'description'  => __( 'Say in one line why so many buyers rate this product well.', 'definitivo-commerce-studio' ),
			'summary'      => array(
				'show'  => true,
				'score' => '0.0',
				'stars' => 0,
				'text'  => __( 'Number of reviews', 'definitivo-commerce-studio' ),
			),
			'verifiedText' => __( 'Verified purchase', 'definitivo-commerce-studio' ),
			'cards'        => array(
				$card( __( 'Name of a buyer', 'definitivo-commerce-studio' ), __( 'A short quote about what the buyer liked most, in their own words.', 'definitivo-commerce-studio' ) ),
				$card( __( 'Another buyer', 'definitivo-commerce-studio' ), __( 'A second quote, about another quality of the product: comfort, battery, finish.', 'definitivo-commerce-studio' ) ),
				$card( __( 'A third buyer', 'definitivo-commerce-studio' ), __( 'A third quote, about how the product fits into everyday life.', 'definitivo-commerce-studio' ) ),
				$card( __( 'One more buyer', 'definitivo-commerce-studio' ), __( 'With more testimonials than fit in the row, arrows and dots appear to move it.', 'definitivo-commerce-studio' ) ),
			),
			'strip'        => array(
				'show'  => true,
				'items' => array(
					array(
						'icon'  => 'thumbs-up',
						'title' => __( 'A fact about your store', 'definitivo-commerce-studio' ),
						'text'  => __( 'in a few words', 'definitivo-commerce-studio' ),
					),
					array(
						'icon'  => 'truck',
						'title' => __( 'Fast delivery', 'definitivo-commerce-studio' ),
						'text'  => __( 'all over the country', 'definitivo-commerce-studio' ),
					),
					array(
						'icon'  => 'headphones',
						'title' => __( 'Dedicated support', 'definitivo-commerce-studio' ),
						'text'  => __( 'from people who know the product', 'definitivo-commerce-studio' ),
					),
				),
			),
		);
	}

	/**
	 * A row of the newest products of the store, with a title.
	 *
	 * @return array
	 */
	public static function new_arrivals(): array {
		return array(
			'source'   => 'latest',
			'limit'    => 8,
			'title'    => __( 'New arrivals', 'definitivo-commerce-studio' ),
			'subtitle' => __( 'Fresh in the store this week.', 'definitivo-commerce-studio' ),
			'style'    => self::ROOM,
		);
	}

	/**
	 * The product point by point: a heading and three points over the place of
	 * a photo the owner chooses.
	 *
	 * @return array
	 */
	public static function hotspots(): array {
		$point = static function ( int $x, int $y, string $icon, string $title, string $subtitle, string $text ): array {
			return array(
				'x'        => $x,
				'y'        => $y,
				'icon'     => $icon,
				'title'    => $title,
				'subtitle' => $subtitle,
				'text'     => $text,
				'imageId'  => 0,
				'imageAlt' => '',
			);
		};

		return array(
			'label'       => array(
				'show' => true,
				'icon' => '',
				'text' => __( 'Design and technology', 'definitivo-commerce-studio' ),
			),
			'heading'     => array(
				'text'      => __( 'Explore every detail.', 'definitivo-commerce-studio' ),
				'highlight' => '',
				'level'     => 2,
			),
			'description' => __( 'See what makes this product different, point by point.', 'definitivo-commerce-studio' ),
			'points'      => array(
				$point( 30, 60, 'sparkles', __( 'The main feature', 'definitivo-commerce-studio' ), __( 'What it does for the buyer.', 'definitivo-commerce-studio' ), __( 'Tell in two or three lines how this part of the product works and why it matters in everyday use.', 'definitivo-commerce-studio' ) ),
				$point( 55, 25, 'feather', __( 'Comfort', 'definitivo-commerce-studio' ), __( 'Made for all-day use.', 'definitivo-commerce-studio' ), __( 'Say what makes it comfortable: the fit, the weight, the materials.', 'definitivo-commerce-studio' ) ),
				$point( 70, 65, 'shield-check', __( 'Built to last', 'definitivo-commerce-studio' ), __( 'Materials that take daily use.', 'definitivo-commerce-studio' ), __( 'Say what it is made of and how long the buyer can count on it.', 'definitivo-commerce-studio' ) ),
			),
		);
	}

	/**
	 * The product beside the others: two columns and six features, with a
	 * button that leads to where the page sells.
	 *
	 * @param string $button Where the button leads.
	 * @return array
	 */
	public static function comparison( string $button ): array {
		$row = static function ( string $icon, string $label, string $ours, string $theirs ): array {
			return array(
				'icon'  => $icon,
				'label' => $label,
				'cells' => array(
					array(
						'text' => $ours,
						'mark' => 'yes',
					),
					array(
						'text' => $theirs,
						'mark' => 'no',
					),
				),
			);
		};

		return array(
			'label'          => array(
				'show' => true,
				'icon' => 'zap',
				'text' => __( 'Compare and see', 'definitivo-commerce-studio' ),
			),
			'heading'        => array(
				'text'      => __( 'The difference is in the details.', 'definitivo-commerce-studio' ),
				'highlight' => __( 'details.', 'definitivo-commerce-studio' ),
				'level'     => 2,
			),
			'description'    => '',
			'featuresTitle'  => __( 'Features', 'definitivo-commerce-studio' ),
			'columns'        => array(
				array(
					'title'     => __( 'Your product', 'definitivo-commerce-studio' ),
					'icon'      => 'star',
					'badge'     => __( 'Best choice', 'definitivo-commerce-studio' ),
					'badgeIcon' => 'award',
				),
				array(
					'title'     => __( 'Others', 'definitivo-commerce-studio' ),
					'icon'      => '',
					'badge'     => '',
					'badgeIcon' => '',
				),
			),
			'featuredColumn' => 1,
			'rows'           => array(
				$row( 'sparkles', __( 'Quality', 'definitivo-commerce-studio' ), __( 'Premium materials', 'definitivo-commerce-studio' ), __( 'Standard', 'definitivo-commerce-studio' ) ),
				$row( 'battery-charging', __( 'Battery', 'definitivo-commerce-studio' ), __( 'What yours offers', 'definitivo-commerce-studio' ), __( 'What others offer', 'definitivo-commerce-studio' ) ),
				$row( 'feather', __( 'Comfort', 'definitivo-commerce-studio' ), __( 'Made for all-day use', 'definitivo-commerce-studio' ), __( 'Basic', 'definitivo-commerce-studio' ) ),
				$row( 'truck', __( 'Delivery', 'definitivo-commerce-studio' ), __( 'Fast and tracked', 'definitivo-commerce-studio' ), __( 'Varies', 'definitivo-commerce-studio' ) ),
				$row( 'message-circle', __( 'Support', 'definitivo-commerce-studio' ), __( 'From people who know the product', 'definitivo-commerce-studio' ), __( 'Limited', 'definitivo-commerce-studio' ) ),
				$row( 'shield-check', __( 'Warranty', 'definitivo-commerce-studio' ), __( 'How long yours lasts', 'definitivo-commerce-studio' ), __( 'Limited', 'definitivo-commerce-studio' ) ),
			),
			'button'         => array(
				'show'          => true,
				'text'          => __( 'Choose this product', 'definitivo-commerce-studio' ),
				'url'           => $button,
				'icon'          => 'arrow-right',
				'opensInNewTab' => false,
			),
		);
	}

	/**
	 * The questions buyers ask: a heading with the place of a photo, six
	 * questions and three facts.
	 *
	 * @return array
	 */
	public static function faq(): array {
		$item = static function ( string $question, string $answer, bool $open = false ): array {
			return array(
				'question' => $question,
				'answer'   => $answer,
				'open'     => $open,
			);
		};
		$fact = static function ( string $icon, string $title, string $text ): array {
			return array(
				'icon'  => $icon,
				'title' => $title,
				'text'  => $text,
			);
		};

		return array(
			'label'       => array(
				'show' => true,
				'icon' => 'message-circle',
				'text' => __( 'Frequent questions', 'definitivo-commerce-studio' ),
			),
			'heading'     => array(
				'text'      => __( 'Your questions. Our answers.', 'definitivo-commerce-studio' ),
				'highlight' => __( 'answers.', 'definitivo-commerce-studio' ),
				'level'     => 2,
			),
			'description' => __( 'Clear up your doubts about the product and buy with confidence.', 'definitivo-commerce-studio' ),
			'items'       => array(
				$item( __( 'What makes this product different?', 'definitivo-commerce-studio' ), __( 'Say in two or three lines what the product does better than the others, in words the buyer would use.', 'definitivo-commerce-studio' ), true ),
				$item( __( 'How long does delivery take?', 'definitivo-commerce-studio' ), __( 'Say how long it takes, where you deliver and how the buyer follows the order.', 'definitivo-commerce-studio' ) ),
				$item( __( 'Which payment methods do you accept?', 'definitivo-commerce-studio' ), __( 'List the ways to pay and say whether the buyer can pay in installments.', 'definitivo-commerce-studio' ) ),
				$item( __( 'Does it come with a warranty?', 'definitivo-commerce-studio' ), __( 'Say how long the warranty lasts, what it covers and how to use it.', 'definitivo-commerce-studio' ), true ),
				$item( __( 'How do returns work?', 'definitivo-commerce-studio' ), __( 'Say how many days the buyer has to return the product and who pays for the shipping.', 'definitivo-commerce-studio' ) ),
				$item( __( 'How do I get help after buying?', 'definitivo-commerce-studio' ), __( 'Say where the buyer finds you (chat, email, phone) and when you answer.', 'definitivo-commerce-studio' ) ),
			),
			'strip'       => array(
				'show'  => true,
				'items' => array(
					$fact( 'shield-check', __( 'Secure checkout', 'definitivo-commerce-studio' ), __( 'your data protected from start to finish', 'definitivo-commerce-studio' ) ),
					$fact( 'truck', __( 'Fast delivery', 'definitivo-commerce-studio' ), __( 'all over the country', 'definitivo-commerce-studio' ) ),
					$fact( 'headphones', __( 'Dedicated support', 'definitivo-commerce-studio' ), __( 'from people who know the product', 'definitivo-commerce-studio' ) ),
				),
			),
		);
	}

	/**
	 * A whole landing page for one product, in a color scheme: the bar with
	 * links to its sections, the product at the top, its photos, its story,
	 * its details, the product point by point and beside the others, what
	 * buyers say, their questions, more products and a footer.
	 * Every block follows the theme, in the scheme the page says, so the same
	 * page is the light one and the dark one.
	 *
	 * @param string $scheme "light" or "dark" (Scheme::SCHEMES).
	 * @return string The content of the page.
	 */
	public static function landing_page( string $scheme ): string {
		$sections = array(
			__( 'Gallery', 'definitivo-commerce-studio' )  => '#gallery',
			__( 'About', 'definitivo-commerce-studio' )    => '#about',
			__( 'Benefits', 'definitivo-commerce-studio' ) => '#benefits',
			__( 'Details', 'definitivo-commerce-studio' )  => '#details',
			__( 'Reviews', 'definitivo-commerce-studio' )  => '#reviews',
			__( 'Questions', 'definitivo-commerce-studio' ) => '#questions',
		);
		$blocks   = array(
			// The bar at the top leads to the sections below, by their anchors.
			array( 'wpdefcs/header', self::header( $sections, '#buy' ) ),
			// The product at the top is where the page sells: the buttons of the
			// bar, of the comparison and of the footer lead to it.
			array( 'wpdefcs/product-hero', self::hero_launch() + array( 'anchor' => 'buy' ) ),
			array( 'wpdefcs/gallery', self::gallery() + array( 'anchor' => 'gallery' ) ),
			array( 'wpdefcs/about', self::about() + array( 'anchor' => 'about' ) ),
			array( 'wpdefcs/features', self::features() + array( 'anchor' => 'benefits' ) ),
			array( 'wpdefcs/hotspots', self::hotspots() + array( 'anchor' => 'details' ) ),
			array( 'wpdefcs/comparison', self::comparison( '#buy' ) ),
			array( 'wpdefcs/testimonials', self::testimonials() + array( 'anchor' => 'reviews' ) ),
			array( 'wpdefcs/faq', self::faq() + array( 'anchor' => 'questions' ) ),
			array( 'wpdefcs/product-scrolling', self::new_arrivals() ),
			// The footer leads to the same sections, and to where the page sells.
			array( 'wpdefcs/footer', self::footer( $sections + array( __( 'Buy now', 'definitivo-commerce-studio' ) => '#buy' ) ) ),
		);

		// The light scheme is how a block is born: only the dark one is said.
		if ( 'dark' === $scheme ) {
			foreach ( $blocks as &$block ) {
				$block[1]['colorScheme'] = 'dark';

				// The cards of the features say the color of their own text: on
				// a dark page every card is a dark one, with light text.
				if ( 'wpdefcs/features' === $block[0] ) {
					foreach ( $block[1]['cards'] as &$card ) {
						$card['tone'] = 'light';
					}

					unset( $card );
				}
			}

			unset( $block );
		}

		return self::page( ...$blocks );
	}
}
