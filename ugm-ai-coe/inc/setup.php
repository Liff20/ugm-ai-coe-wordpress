<?php
/**
 * Theme setup and assets.
 *
 * @package UGM_AI_CoE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ugm_theme_setup() {
	load_theme_textdomain( 'ugm-ai-coe', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/site.css' );

	add_image_size( 'ugm-news-card', 900, 560, true );
	add_image_size( 'ugm-news-wide', 1800, 1000, true );

	register_nav_menus( array(
		'primary'        => __( 'Primary menu', 'ugm-ai-coe' ),
		'footer-about'   => __( 'Footer: About', 'ugm-ai-coe' ),
		'footer-programs'=> __( 'Footer: Programs', 'ugm-ai-coe' ),
		'footer-explore' => __( 'Footer: Explore', 'ugm-ai-coe' ),
	) );
}
add_action( 'after_setup_theme', 'ugm_theme_setup' );

function ugm_theme_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'ugm-tokens', $uri . '/assets/css/tokens.css', array(), UGM_THEME_VERSION );
	wp_enqueue_style( 'ugm-fonts', $uri . '/assets/css/fonts.css', array( 'ugm-tokens' ), UGM_THEME_VERSION );
	wp_enqueue_style( 'ugm-site', $uri . '/assets/css/site.css', array( 'ugm-tokens', 'ugm-fonts' ), UGM_THEME_VERSION );
	wp_enqueue_style( 'ugm-theme', get_stylesheet_uri(), array( 'ugm-site' ), UGM_THEME_VERSION );
	wp_enqueue_style( 'ugm-footer-fx', $uri . '/assets/css/footer-ugmfx.css', array( 'ugm-site' ), UGM_THEME_VERSION );

	wp_enqueue_script(
		'ugm-site',
		$uri . '/assets/js/site.js',
		array(),
		UGM_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'ugm-footer-fx',
		$uri . '/assets/js/footer-ugmfx.js',
		array(),
		UGM_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ugm_theme_assets' );

function ugm_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'ugm_content_width', 0 );

function ugm_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'ugm_excerpt_length' );

function ugm_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'ugm_excerpt_more' );

function ugm_body_classes( $classes ) {
	$classes[] = 'ugm-wp';
	if ( is_front_page() ) {
		$classes[] = 'ugm-front';
	}
	return $classes;
}
add_filter( 'body_class', 'ugm_body_classes' );

function ugm_skip_link() {
	echo '<a class="skip-link" href="#main">' . esc_html__( 'Skip to content', 'ugm-ai-coe' ) . '</a>';
}
add_action( 'wp_body_open', 'ugm_skip_link' );

/**
 * When WordPress is served from a subpath through a reverse proxy, the
 * wp-login redirect_to URL is built from the stripped upstream path. Send
 * logged-in users back to the WordPress admin under the configured subpath.
 */
function ugm_subpath_login_redirect( $redirect_to, $requested, $user ) {
	if ( is_wp_error( $user ) ) {
		return $redirect_to;
	}
	$path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $path && '/' !== $path ) {
		return home_url( '/wp-admin/' );
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'ugm_subpath_login_redirect', 10, 3 );

/**
 * A subpath reverse proxy strips /ugmai before WordPress sees the request.
 * WordPress would otherwise canonical-redirect the stripped path back to
 * /ugmai forever. Disable that redirect only when a subpath is configured.
 */
function ugm_subpath_disable_canonical( $redirect_url, $requested_url ) {
	$path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $path && '/' !== $path ) {
		return false;
	}
	return $redirect_url;
}
add_filter( 'redirect_canonical', 'ugm_subpath_disable_canonical', 10, 2 );

/**
 * The reverse proxy strips /ugmai before PHP sees the request. WordPress then
 * builds auth_redirect URLs without the prefix, which can send a successful
 * login to the site root. Restore the prefix for admin/login requests only.
 */
function ugm_subpath_request_uri() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$prefix = '';
	if ( ! empty( $_SERVER['HTTP_X_FORWARDED_PREFIX'] ) ) {
		$prefix = '/' . trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PREFIX'] ) ), '/' );
	} else {
		$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( $home_path ) {
			$prefix = '/' . trim( $home_path, '/' );
		}
	}
	if ( ! $prefix || '/' === $prefix ) {
		return;
	}
	$uri = wp_unslash( $_SERVER['REQUEST_URI'] );
	if ( 0 === strpos( $uri, $prefix ) ) {
		return;
	}
	if ( preg_match( '#^/(wp-admin|wp-login\.php)#', $uri ) ) {
		$_SERVER['REQUEST_URI'] = $prefix . $uri;
	}
}
ugm_subpath_request_uri();
