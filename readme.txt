=== Definitivo Commerce Studio ===
Contributors: leandrobiffi
Tags: woocommerce, blocks, landing page, product grid, gutenberg
Requires at least: 7.0
Tested up to: 7.1
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.0.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Blocks with ready-made layouts and landing pages for WooCommerce and the block editor.

== Description ==

Definitivo Commerce Studio adds thirteen blocks to the block editor, made to sell the products of a WooCommerce store, and whole landing pages built with them.

Every block is drawn by the server, works without JavaScript, follows the colors of your theme and has a light and a dark color scheme. Each element of a block has its own panel in the Styles tab: colors, sizes, alignment and corner radius.

= Blocks of products =

* **Product Hero**: the product at the top of a page, with its price, its buttons and what makes a visitor trust the purchase.
* **Product Grid**: products in a grid, with ready-made layouts, category tabs, sorting and "load more".
* **Product Carousel**: products in a row that scrolls, with arrows, indicators and several arrangements.

= Blocks of content =

* **About the Product**: the story of the product over a photo, with highlights and buttons.
* **Product Features**: cards with a photo, a number or an icon.
* **Product Hotspots**: points over a photo of the product, each one with its text.
* **Comparison Table**: the product beside the others, feature by feature.
* **Testimonials**: what buyers say, written by hand or taken from the reviews of a product.
* **FAQ**: questions that open to show their answers, with the FAQ structured data for search engines.
* **Carousel Gallery** and **Grid Gallery**: the photos of a product, or the ones you choose, in a carousel, a grid or a mosaic.
* **Page Header** and **Page Footer**: a bar with links to the sections of a landing page, and a footer for it.

= Landing pages =

The button "Definitivo Commerce Studio", in the top bar of the editor, opens a library of whole pages. Choose one, choose the product it is for and the page is made, ready for your texts and your photos:

* **Landing Page Light**
* **Landing Page Dark**

A block that shows a photo and has none yet draws the place of the photo, so you see the page as it will be before you choose them.

= Made to be read by everyone =

The blocks follow the WCAG 2.2 as a reference: they are used with the keyboard, read by screen readers, and their default colors are checked for contrast.

= Languages =

The plugin is written in English and is ready to be translated to other languages.

== Installation ==

1. Install and activate WooCommerce.
2. In "Plugins > Add New Plugin", search for "Definitivo Commerce Studio", install it and activate it. Or upload the ZIP file of the plugin in "Plugins > Add New Plugin > Upload Plugin".
3. Open a page in the block editor and add a block of the category "Definitivo Commerce Studio", or click the button "Definitivo Commerce Studio" in the top bar to start from a whole landing page.

== Frequently Asked Questions ==

= Does it need WooCommerce? =

Yes. The blocks of products show the products of a WooCommerce store, and the plugin is not activated without it.

= Does it work with my theme? =

It is made for block themes and works with classic ones. The blocks take the colors and the buttons of the theme until you choose others.

For a landing page with its own header and footer, use a page template of your theme that has neither.

= Do the blocks need JavaScript on the site? =

No. Every block is drawn by the server and works without JavaScript; the script of a block only makes better what the page already does (a carousel that slides, a product added to the cart without a reload).

= Does it send data to another site? =

No. The plugin makes no request to another server and keeps no data of your visitors on your site. The "Recently viewed" source of the Product Carousel keeps the products a visitor opened in the browser of that visitor, for up to 30 days.

= What is removed when I delete the plugin? =

The cached data the plugin keeps (transients with the prefix `wpdefcs_`). The blocks stay in the content of your pages, and are shown again if you install the plugin again.

== Source code ==

The JavaScript and the CSS in the `build` folder are compiled. Their source comes with the plugin, in the `src` folder, with the files that build it (`package.json`, `webpack.config.js` and `guard-build-php.js`). To build it again, with Node.js installed, run `npm install` and then `npm run build` in the folder of the plugin. The build uses [@wordpress/scripts](https://www.npmjs.com/package/@wordpress/scripts).

== Screenshots ==

1. A landing page in the dark scheme: the Page Header and the Product Hero.
2. The same page in the light scheme.
3. Product Features: cards with a photo, a number or an icon.
4. Product Hotspots: points over a photo of the product, each one with its text.
5. Comparison Table: the product beside the others, feature by feature.
6. Testimonials: what buyers say, with the rating of the product.
7. About the Product: the story of the product over a photo.
8. FAQ: questions that open to show their answers.
9. Product Grid: products in a grid, with ready-made layouts.
10. Product Carousel: products in a row that scrolls.
11. The Product Hero in the editor: the content and the styles are set in the sidebar.
12. The library of landing pages, opened from the top bar of the editor.

== Credits ==

The icons are a subset of [Lucide](https://lucide.dev), under the ISC license (with the MIT license of the Feather icons it keeps). The text of the license comes with the plugin, in `includes/assets/icons/LICENSE`.

== Changelog ==

= 1.0.1 =
* The stylesheet of the preview of a landing page and the structured data of the FAQ are printed by the functions of WordPress.
* Translations come from translate.wordpress.org: the plugin no longer carries translation files.

= 1.0.0 =
* The first release: thirteen blocks and two landing pages.
