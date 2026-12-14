<?php
/**
 * Create the four programme tags and backfill obvious existing news.
 *
 * Run with:
 *   wp eval-file /migration/ensure-program-tags.php
 *
 * Tags are standard post_tag terms, so editors can assign them from the
 * normal WordPress Tags panel. Safe to run more than once.
 *
 * @package UGM_AI_CoE
 */

$tags = array(
	'ai4d'   => 'AI4Development',
	'aitf'   => 'Komdigi – AI Talent Factory',
	'inaitc' => 'INAITC UGM',
	'telkom' => 'UGM AI – Telkom',
);

foreach ( $tags as $slug => $name ) {
	if ( ! term_exists( $slug, 'post_tag' ) ) {
		$result = wp_insert_term( $name, 'post_tag', array( 'slug' => $slug ) );
		if ( is_wp_error( $result ) ) {
			WP_CLI::warning( $slug . ': ' . $result->get_error_message() );
		} else {
			WP_CLI::log( 'Created tag: ' . $name . ' (' . $slug . ')' );
		}
	}
}

$rules = array(
	'ai4d'   => array( 'AI4Development', 'AI4D' ),
	'aitf'   => array( 'AITF', 'AI Talent Factory' ),
	'inaitc' => array( 'INAITC' ),
	'telkom' => array( 'Telkom' ),
);

$posts = get_posts( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
) );

foreach ( $posts as $post ) {
	foreach ( $rules as $slug => $needles ) {
		foreach ( $needles as $needle ) {
			if ( false !== stripos( $post->post_title, $needle ) ) {
				wp_set_post_tags( $post->ID, array( $slug ), true );
				WP_CLI::log( 'Tagged #' . $post->ID . ' with ' . $slug . ': ' . $post->post_title );
				break;
			}
		}
	}
}
