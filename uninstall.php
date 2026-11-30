<?php
/**
 * Removes what the plugin stored when it is deleted from the Plugins screen.
 *
 * The plugin keeps no tables, cron events or cookies. Its options are the copies
 * of the templates an owner brought from the templates server
 * (`wpdefcs_templates` and one `wpdefcs_template_<slug>` for each), removed
 * here; the pictures that came with them are attachments of the media library,
 * marked with the meta `_wpdefcs_template_image`, and stay, as the pages made
 * with them do. The
 * other data it writes on the site are the transients `wpdefcs_*` that cache
 * product queries, the examples of the editor, whether a block uses the
 * "Recently viewed" source, the copy of the list of the online library, and
 * which picture of the media library is the copy of a sample picture; that an
 * administrator turned the online library on is the option
 * `wpdefcs_templates_connected`, removed here with the copies. What the owner
 * wrote stays: the highlights, the figure and the questions of each product
 * (the post meta `_wpdefcs_highlights`, `_wpdefcs_figure` and
 * `_wpdefcs_questions`) are content of the store, as the pages are. The blocks stay in the content of the posts: they
 * are part of the posts, not of the plugin's data.
 *
 * One thing is kept outside the site, and this file cannot reach it: with the
 * "Recently viewed" source in use, the browser of each visitor keeps the key
 * `wpdefcs_recently_viewed` of its localStorage (product IDs and dates, up to
 * 24 products, each for 30 days). It is never sent to the site except as a list
 * of IDs to draw cards, and nothing on the server keeps it. After the plugin is
 * deleted nothing reads or writes it, and each item expires by itself in at
 * most 30 days (decision 0013).
 *
 * Every piece of data the plugin starts to store must be removed here, in the
 * same change, and use the prefix `wpdefcs_`.
 *
 * This file stands alone on purpose: it loads no class of the plugin and does
 * not need WooCommerce, which may be inactive or gone when the plugin is
 * deleted. It also declares no function, so it can run more than once.
 *
 * @package WPDefCommerceStudio
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

( static function () {
	global $wpdb;

	$delete_transients = static function () use ( $wpdb ) {
		// A transient is an option, and its expiry is another ("_timeout_").
		// "_" is a wildcard of LIKE, so the prefixes are escaped: only names
		// that really start with them go, never one that merely looks alike.
		$value_prefix   = $wpdb->esc_like( '_transient_wpdefcs_' ) . '%';
		$timeout_prefix = $wpdb->esc_like( '_transient_timeout_wpdefcs_' ) . '%';
		// The copies of the templates brought from the templates server:
		// "wpdefcs_templates" and one "wpdefcs_template_<slug>" for each.
		$copies_prefix = $wpdb->esc_like( 'wpdefcs_template' ) . '%';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- No API removes transients by prefix, and a cache of what was just deleted would be wrong.
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- The table name is the core's own.
				$value_prefix,
				$timeout_prefix,
				$copies_prefix
			)
		);
	};

	if ( ! is_multisite() ) {
		$delete_transients();

		return;
	}

	// A network: every site has its own options table, visited in batches so
	// a large network does not load all its sites at once.
	$batch  = 100;
	$offset = 0;

	do {
		$site_ids = get_sites(
			array(
				'fields' => 'ids',
				'number' => $batch,
				'offset' => $offset,
			)
		);

		foreach ( $site_ids as $site_id ) {
			switch_to_blog( $site_id );
			$delete_transients();
			restore_current_blog();
		}

		$found   = count( $site_ids );
		$offset += $batch;
	} while ( $found === $batch );
} )();
