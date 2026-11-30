=== Definitivo Commerce Studio ===
Contributors: leandrobiffi
Tags: woocommerce, blocks, landing page, product grid, gutenberg
Requires at least: 7.0
Tested up to: 7.1
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.2.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Blocks with ready-made layouts and landing pages for WooCommerce and the block editor.

== Description ==

Definitivo Commerce Studio adds twenty-three blocks to the block editor, made to sell the products of a WooCommerce store, and whole landing pages built with them.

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
* **Testimonials**: what buyers say, written by hand or taken from the reviews of a product, in a row that slides or with the average rating very large beside them.
* **FAQ**: questions that open to show their answers, written by hand or taken from the product, with the FAQ structured data for search engines.
* **Carousel Gallery** and **Grid Gallery**: the photos of a product, or the ones you choose, in a carousel, a grid or a mosaic.
* **Call to Action**: the closing of a page, with a large heading, a button that says the price and a photo of the product.
* **Product Specs**: the specifications of a product, written by hand or taken from its attributes.
* **Tagged Image**: a photo with tags over it, each where you drag it, and a seal.
* **Text Marquee**: a strip of short phrases that runs across the page, or stands still.
* **Pricing Table**: the plans of what you sell side by side, each with its price, its list and its button, and one of them featured.
* **Product Title**: the name of a product as a title that always fits: a long name is written smaller, so no word is broken.
* **Buy Bar**: a bar at the foot of the screen with the photo, the name and the price of a product and one button to buy it, on phones or on every screen.
* **Countdown**: the time that is left until an offer ends, counted to a date, to the end of the sale of a product, to a time that repeats every day or for each visitor; in boxes, flip cards, rings, plain numbers or a bar, with what happens when it reaches zero.
* **Product Highlights**: what makes a product worth buying, as a mosaic: a tall photo with a figure over it, numbered cards and a second photo, written by hand or taken from the product.
* **Button**: a button with its own colors under the pointer, hover effects and an icon, that leads to any address or to a product: its page, the cart or the checkout.
* **Page Header** and **Page Footer**: a bar with links to the sections of a landing page, and a footer for it.

= Landing pages =

The button "Definitivo Commerce Studio", in the top bar of the editor, opens a library of whole pages. Choose one, choose the product it is for and the page is made, ready for your texts and your photos.

The library also has two templates for the page of every product of the store, Simple Single Product and Complete Single Product (photos beside what it takes to buy, then the highlights, the description, the technical sheet, the reviews, the questions and the products that go with it, with a bar to buy on phones): choose one, say whether it is for every product or for one, and it is saved as a template of your site, which you change in the editor of the site.

A block that shows a photo and has none yet draws the place of the photo, so you see the page as it will be before you choose them.

= Fonts =

Four fonts come with the plugin, so a page looks the same on any site: Anton, for large titles; DM Mono, for labels; Plus Jakarta Sans, for texts; and Playfair Display, a serif for titles, with its italic. They are served from your own site, and offered among the fonts of the editor. The newer blocks let you choose the font of each element.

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

Not unless an administrator turns the online library on, in the screen of the library. Until then the plugin makes no request to another server. With it on, the site asks one server of the plugin for the list of landing pages and, when one of them is used, for that landing page and its pictures; the section "External services" says what those requests carry.

The plugin keeps no data of your visitors on your site. The "Recently viewed" source of the Product Carousel keeps the products a visitor opened in the browser of that visitor, for up to 30 days.

= What is removed when I delete the plugin? =

The cached data the plugin keeps (transients with the prefix `wpdefcs_`), the setting that says the online library is on and the copies of the landing pages brought from it. What you made stays: the blocks in the content of your pages (shown again if you install the plugin again), the pictures copied into your media library, and the highlights, the figure and the questions you wrote in the Commerce Studio tab of your products.

== Source code ==

The JavaScript and the CSS in the `build` folder are compiled. Their source comes with the plugin, in the `src` folder, with the files that build it (`package.json`, `package-lock.json`, `webpack.config.js` and `guard-build-php.js`). To build it again, with Node.js installed, run `npm install` and then `npm run build` in the folder of the plugin. The build uses [@wordpress/scripts](https://www.npmjs.com/package/@wordpress/scripts).

== Screenshots ==

1. Brio One Dark, one of the free landing pages: the top, with the price and four figures over a photo.
2. Red Hoodie Green: a landing page for a limited edition, with tags over the photo of the product.
3. Lumea Light: a landing page for a skincare product.
4. SoundPro X1 Dark: the product at the top, with its rating, its price and what it saves.
5. Volt City Bike Dark: a landing page for an e-bike, with its figures in a row.
6. Gold Flap Bag Dark: a landing page for a fashion accessory.
7. Slow Rise Light: a landing page for an online course.
8. Product Features: cards with a photo, a number or an icon.
9. Product Hotspots: points over a photo of the product, each one with its text.
10. A section of Brio One: the savings of a year in large figures, over a photo.
11. A block in the editor: its content and its styles are set in the sidebar.
12. The library: free landing pages, store templates, sections and the blocks.

== External services ==

The plugin comes with a few landing pages. More free ones, and the ones of Commerce Studio Pro (which the library shows locked), are kept in an online library: a server of the plugin, templates.wpdefinitivo.com.

Nothing is asked of that server until an administrator presses "Turn the online library on" in the screen of the library. From then on:

* when that screen is opened, the site asks the server for the list of landing pages and its signature (two small files, at most twice a day), and the browser of who is looking at the screen loads the picture of each landing page from the same server;
* when a landing page of the online library is used, the site asks the server for that landing page (one file and its signature) and for its pictures, which are copied into the media library of the site. The page made with it does not depend on the server: a picture that could not be copied is replaced by a drawing that comes with the plugin, never left on the server, and is asked again the next time the page is saved.

What comes from the server is content only: text, blocks and pictures. The plugin takes a file only when it is signed by its makers, and takes no code from it.

Every request says only which plugin asks ("Definitivo-Commerce-Studio"): not the address of the site nor the version of WordPress, which WordPress sends by default, and no data about the site, its store or its visitors. As with any request, the server sees the IP address that asks: the one of the site for the lists, the landing pages and their pictures, and the one of the person looking at the screen for the pictures of the library. "Turn it off", in the same screen, stops it.

Only someone who edits the site makes it ask the server: a page of the site is shown to its visitors with no request to it.

The server belongs to WP Definitivo: [terms of use](https://wpdefinitivo.com/en/terms-of-use/) and [privacy policy](https://wpdefinitivo.com/en/privacy-policy/).

== Credits ==

The fonts that come with the plugin are [Anton](https://github.com/googlefonts/AntonFont), [DM Mono](https://github.com/googlefonts/dm-mono), [Plus Jakarta Sans](https://github.com/tokotype/PlusJakartaSans) and [Playfair Display](https://github.com/clauseggers/Playfair-Display), under the SIL Open Font License 1.1. The text of each license comes with the plugin, in `build/fonts/`.

The pictures of the landing pages and of the templates that come with the plugin were made by WP Definitivo with an AI image generator, for this plugin, and are distributed under the same license as the plugin (GPL-2.0-or-later).

The icons are a subset of [Lucide](https://lucide.dev), under the ISC license (with the MIT license of the Feather icons it keeps). The text of the license comes with the plugin, in `includes/assets/icons/LICENSE`.

== Changelog ==

= 1.2.0 =
* An online library: more free landing pages are kept on a server of the plugin and brought to the site, with their pictures, when one is used. Nothing is asked of the server until an administrator turns the online library on.
* The plugin comes with eight landing pages (Brio One and Red Hoodie) and the Simple Single Product template; the other landing pages moved to the online library.
* A new block, Buy Bar, and a new template for the page of a product, Complete Single Product.
* Product Hero: two new layouts, Spotlight and Immersive.
* Call to Action: three new layouts, Statement, Cover and Split, with the height of the band and the part of the photo kept in view.
* Page Header: a link to a section of the page scrolls to it smoothly, with a switch to turn it off.
* A font for the title of About, Comparison Table, Product Features, Carousel Gallery, Pricing Table and the two lists of products, for the brand of Page Header and Page Footer and for the titles of the columns of the footer.
* The soft light at the top of a block can be turned off, and Page Footer takes up to five columns of links.
* Tagged Image: the photo can have a shape of its own, cut to fill it or shown whole over a blurred copy.
* Carousel Gallery: the whole photo can be shown over a blurred copy of itself, so photos of any shape share one frame.
* Carousel Gallery: the background of the block can be turned off, for a gallery placed in a column. Product Highlights: reading a product, the tall place takes the most upright photo of its gallery.
* A switch shows or hides the title, the text and the buttons of each block, and the room around the content of a block can be chosen.
* A size can follow the screen between a smallest and a largest value: clamp(2rem, 4vw, 4rem).
* Call to Action has the font of the block, and in Countdown and Call to Action the font of the title and of the button are kept when the block has a font.
* Pricing Table: three plans no longer leave one alone in a line.
* The online library stays on after the cache of the site is emptied, a page of the site never waits for the server of the library nor loads a picture from it, and About reads the description of a product as plain text.

= 1.1.0 =
* Nine new blocks: Call to Action, Product Specs, Tagged Image, Text Marquee, Button, Pricing Table, Product Highlights, Product Title and Countdown.
* A product keeps its highlights, a figure and its questions in a Commerce Studio tab of its data, and the Product Highlights and FAQ blocks read them.
* Testimonials: a second layout, Spotlight, and a font for each element.
* Text Marquee can show the highlights of a product, and Product Specs can ask for a fewest of specifications.
* The library says what a product is missing before a landing page is made for it.
* A template for the page of a product, Simple Single Product, which the library saves as a template of the site.
* Four fonts come with the plugin (Anton, DM Mono, Plus Jakarta Sans and Playfair Display), and the new blocks let you choose the font of each element.
* The library can show the landing pages of Commerce Studio Pro, once an administrator turns their list on.
* Carousel Gallery and Grid Gallery: a photo can open large when it is clicked.
* Every block has a font of its own, in the Styles tab.

= 1.0.1 =
* The stylesheet of the preview of a landing page and the structured data of the FAQ are printed by the functions of WordPress.
* Translations come from translate.wordpress.org: the plugin no longer carries translation files.

= 1.0.0 =
* The first release: thirteen blocks and two landing pages.
