<?php
/**
 * Theme bootstrap.
 *
 * @package UGM_AI_CoE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UGM_THEME_VERSION', '1.0.11' );

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/taxonomies.php';
require get_template_directory() . '/inc/content.php';
