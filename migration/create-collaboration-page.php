<?php
/**
 * Create the Partners page used by the About footer link.
 * Run with: wp eval-file /migration/create-collaboration-page.php
 *
 * @package UGM_AI_CoE
 */

$slug = 'collaboration';
$page = get_page_by_path( $slug );

if ( $page ) {
	wp_update_post( array(
		'ID'          => $page->ID,
		'post_title'  => 'Partners',
		'post_status' => 'publish',
	) );
	$page_id = $page->ID;
	WP_CLI::log( 'Updated page: ' . $page_id );
} else {
	$page_id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Partners',
		'post_name'    => $slug,
		'post_content' => '',
	) );
	if ( is_wp_error( $page_id ) ) {
		WP_CLI::error( $page_id->get_error_message() );
	}
	WP_CLI::log( 'Created page: ' . $page_id );
}

update_post_meta( $page_id, '_wp_page_template', 'page-collaboration.php' );
WP_CLI::log( 'Template set: page-collaboration.php' );
