<?php
/**
 * Rename the academics page and its menu labels to "Academics".
 *
 * Run with:
 *   wp eval-file /migration/rename-academic.php
 *
 * Safe to run more than once.
 *
 * @package UGM_AI_CoE
 */

$page = get_page_by_path( 'academics' );
if ( ! $page ) {
	WP_CLI::error( 'Page with slug "academics" was not found.' );
}

wp_update_post( array(
	'ID'         => $page->ID,
	'post_title' => 'Academics',
) );
WP_CLI::log( 'Page updated: ' . $page->ID . ' => Academics' );

foreach ( wp_get_nav_menus() as $menu ) {
	$items = wp_get_nav_menu_items( $menu->term_id );
	if ( ! $items ) {
		continue;
	}
	foreach ( $items as $item ) {
		if ( (int) $item->object_id === (int) $page->ID ) {
			wp_update_post( array(
				'ID'         => $item->ID,
				'post_title' => 'Academics',
			) );
			WP_CLI::log( 'Menu updated: ' . $menu->name . ' item ' . $item->ID );
		}
	}
}
