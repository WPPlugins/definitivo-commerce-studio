<?php
/**
 * Plugin Name:          Definitivo Commerce Studio
 * Plugin URI:           https://wpdefinitivo.com/en/commerce-studio/
 * Description:          Blocks with ready-made layouts and landing pages for WooCommerce and Gutenberg.
 * Version:              1.2.0
 * Requires at least:    7.0
 * Requires PHP:         7.4
 * Requires Plugins:     woocommerce
 * Author:               WP Definitivo
 * Author URI:           https://wpdefinitivo.com/en/
 * License:              GPL-2.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          definitivo-commerce-studio
 * WC requires at least: 11.0
 * WC tested up to:      11.3
 *
 * @package WPDefCommerceStudio
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register(
	static function ( $class_name ) {
		$prefix = 'WPDef\\CommerceStudio\\';

		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$relative_class = substr( $class_name, strlen( $prefix ) );
		$file           = __DIR__ . '/includes/' . str_replace( '\\', '/', $relative_class ) . '.php';

		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

( new WPDef\CommerceStudio\Plugin( __FILE__ ) )->register_hooks();
