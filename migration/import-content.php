<?php
/**
 * Import the ai.ugm.ac.id news archive into WordPress.
 *
 * Run inside the WordPress container:
 *
 *   docker compose run --rm --entrypoint wp cli eval-file /migration/import-content.php
 *
 * Optional environment:
 *   UGM_IMPORT_LIMIT=5     only import the first N new posts
 *   UGM_IMPORT_INLINE=0    skip inline images in article bodies
 *   UGM_IMPORT_UPDATE=1    update posts that already exist
 *   UGM_IMPORT_DATA=/path  alternate news.json
 *
 * @package UGM_AI_CoE
 */

if ( ! defined( 'ABSPATH' ) ) {
	fwrite( STDERR, "Run this with: wp eval-file /migration/import-content.php\n" );
	exit( 1 );
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

function ugm_import_log( $message ) {
	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::log( $message );
	} else {
		echo $message . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

function ugm_import_warning( $message ) {
	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::warning( $message );
	} else {
		echo 'WARNING: ' . $message . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

function ugm_import_media( $url, $post_id, $description = '' ) {
	static $cache = array();

	$url = trim( (string) $url );
	if ( ! $url || ! preg_match( '#^https?://#i', $url ) ) {
		return 0;
	}
	$url = preg_replace( '#^http://#i', 'https://', $url );
	if ( isset( $cache[ $url ] ) ) {
		return $cache[ $url ];
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array(
					'key'   => '_ugm_source_url',
					'value' => $url,
				),
			),
		)
	);
	if ( $existing ) {
		$cache[ $url ] = (int) $existing[0];
		return $cache[ $url ];
	}

	$attachment_id = media_sideload_image( $url, $post_id, $description, 'id' );
	if ( is_wp_error( $attachment_id ) ) {
		ugm_import_warning( 'Image failed: ' . $url . ' — ' . $attachment_id->get_error_message() );
		$cache[ $url ] = 0;
		return 0;
	}

	update_post_meta( $attachment_id, '_ugm_source_url', $url );
	$cache[ $url ] = (int) $attachment_id;
	return (int) $attachment_id;
}

function ugm_import_inline_images( $content, $post_id ) {
	return preg_replace_callback(
		'#<img\b[^>]*\bsrc=(["\'])(.*?)\1[^>]*>#i',
		function ( $matches ) use ( $post_id ) {
			$original = $matches[0];
			$src      = html_entity_decode( $matches[2], ENT_QUOTES, 'UTF-8' );
			if ( false === stripos( $src, 'ai.ugm.ac.id' ) ) {
				return $original;
			}
			$attachment_id = ugm_import_media( $src, $post_id, '' );
			if ( ! $attachment_id ) {
				return $original;
			}
			$local = wp_get_attachment_url( $attachment_id );
			return $local ? str_replace( $matches[2], esc_url( $local ), $original ) : $original;
		},
		$content
	);
}

function ugm_import_category( $name ) {
	$name = wp_strip_all_tags( (string) $name );
	if ( '' === $name ) {
		$name = 'Programme news';
	}
	$term = term_exists( $name, 'category' );
	if ( ! $term ) {
		$term = wp_insert_term( $name, 'category' );
	}
	if ( is_wp_error( $term ) ) {
		return 0;
	}
	return (int) ( is_array( $term ) ? $term['term_id'] : $term );
}

function ugm_import_terms( $post_id, $terms, $taxonomy ) {
	if ( ! taxonomy_exists( $taxonomy ) || empty( $terms ) ) {
		return;
	}
	$ids = array();
	foreach ( $terms as $term ) {
		$name = wp_strip_all_tags( $term['name'] );
		if ( '' === $name ) {
			continue;
		}
		$found = term_exists( $name, $taxonomy );
		if ( ! $found ) {
			$found = wp_insert_term( $name, $taxonomy );
		}
		if ( ! is_wp_error( $found ) ) {
			$ids[] = (int) ( is_array( $found ) ? $found['term_id'] : $found );
		}
	}
	if ( $ids ) {
		wp_set_object_terms( $post_id, $ids, $taxonomy, false );
	}
}

$data_file = getenv( 'UGM_IMPORT_DATA' ) ?: '/migration/news.json';
$pages_file = getenv( 'UGM_IMPORT_PAGES_DATA' ) ?: '/migration/pages.json';
$limit     = (int) ( getenv( 'UGM_IMPORT_LIMIT' ) ?: 0 );
$update    = '1' === getenv( 'UGM_IMPORT_UPDATE' );
$inline    = '0' !== getenv( 'UGM_IMPORT_INLINE' );

if ( ! is_readable( $data_file ) ) {
	ugm_import_warning( 'Data file not found: ' . $data_file );
	return;
}

$items = json_decode( file_get_contents( $data_file ), true );
if ( ! is_array( $items ) ) {
	ugm_import_warning( 'Invalid JSON in ' . $data_file );
	return;
}

$authors = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
$author  = $authors ? (int) $authors[0] : 1;

$created = 0;
$updated = 0;
$skipped = 0;

foreach ( $items as $item ) {
	if ( $limit && ( $created + $updated ) >= $limit ) {
		break;
	}

	$slug = sanitize_title( $item['slug'] ?? '' );
	if ( ! $slug ) {
		continue;
	}

	$existing = get_page_by_path( $slug, OBJECT, 'post' );
	if ( $existing && ! $update ) {
		$skipped++;
		continue;
	}

	$post_date = $item['date'] ?? current_time( 'mysql' );
	$content   = wp_kses_post( $item['content'] ?? '' );
	$post_data = array(
		'post_type'     => 'post',
		'post_status'   => 'publish',
		'post_name'     => $slug,
		'post_title'    => wp_strip_all_tags( $item['title'] ?? $slug ),
		'post_excerpt'  => wp_strip_all_tags( $item['excerpt'] ?? '' ),
		'post_content'  => $content,
		'post_date'     => $post_date,
		'post_date_gmt' => get_gmt_from_date( $post_date ),
		'post_author'   => $author,
	);

	if ( $existing ) {
		$post_data['ID'] = $existing->ID;
		$post_id         = wp_update_post( $post_data, true );
		$updated++;
	} else {
		$post_id = wp_insert_post( $post_data, true );
		$created++;
	}

	if ( is_wp_error( $post_id ) ) {
		ugm_import_warning( 'Post failed: ' . $slug . ' — ' . $post_id->get_error_message() );
		continue;
	}

	$category_id = ugm_import_category( $item['category']['name'] ?? 'Programme news' );
	if ( $category_id ) {
		wp_set_post_categories( $post_id, array( $category_id ) );
	}

	foreach ( array( 'sdg' => 'sdg', 'ai_domain' => 'domain', 'technology' => 'tech' ) as $taxonomy => $group ) {
		$terms = array_values(
			array_filter(
				$item['tags'] ?? array(),
				static function ( $term ) use ( $group ) {
					return ( $term['group'] ?? '' ) === $group;
				}
			)
		);
		ugm_import_terms( $post_id, $terms, $taxonomy );
	}

	if ( $inline ) {
		$with_images = ugm_import_inline_images( $content, $post_id );
		if ( $with_images !== $content ) {
			wp_update_post(
				array(
					'ID'           => $post_id,
					'post_content' => $with_images,
				)
			);
		}
	}

	$featured = ugm_import_media( $item['featured_image'] ?? '', $post_id, $item['title'] ?? '' );
	if ( $featured ) {
		set_post_thumbnail( $post_id, $featured );
	}

	update_post_meta( $post_id, '_ugm_reading_time', (int) ( $item['reading_time'] ?? 2 ) );
	update_post_meta( $post_id, '_ugm_source_url', esc_url_raw( $item['source_url'] ?? '' ) );
	if ( ! empty( $item['language'] ) ) {
		update_post_meta( $post_id, '_ugm_content_language', sanitize_key( $item['language'] ) );
	}

	ugm_import_log( sprintf( '%s: %s', $existing ? 'updated' : 'created', $item['title'] ?? $slug ) );
}

if ( is_readable( $pages_file ) ) {
	$pages = json_decode( file_get_contents( $pages_file ), true );
	if ( is_array( $pages ) ) {
		foreach ( $pages as $slug => $page_data ) {
			$page = get_page_by_path( $slug, OBJECT, 'page' );
			if ( ! $page ) {
				continue;
			}
			if ( ! $update && '' !== trim( $page->post_content ) ) {
				continue;
			}
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_title'   => wp_strip_all_tags( $page_data['title'] ?? $page->post_title ),
					'post_content' => wp_kses_post( $page_data['content'] ?? '' ),
				)
			);
			ugm_import_log( 'page updated: ' . $slug );
		}
	}
}

ugm_import_log( sprintf( 'Done. Created: %d, updated: %d, skipped: %d.', $created, $updated, $skipped ) );
