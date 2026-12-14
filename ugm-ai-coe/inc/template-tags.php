<?php
/**
 * Template helpers.
 *
 * @package UGM_AI_CoE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ugm_page_url( $path ) {
	$path = trim( $path, '/' );
	$page = get_page_by_path( $path );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $path . '/' );
}

function ugm_program_url( $tag ) {
	return ugm_page_url( 'programs' ) . '#' . sanitize_title( $tag );
}

function ugm_news_url() {
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		return get_permalink( $posts_page );
	}
	return ugm_page_url( 'news' );
}

function ugm_contact_url() {
	return ugm_page_url( 'contact' );
}

function ugm_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$stored  = (int) get_post_meta( $post_id, '_ugm_reading_time', true );
	if ( $stored > 0 ) {
		return $stored;
	}
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 2, (int) round( $words / 200 ) );
}

function ugm_primary_category( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_category( $post_id );
	if ( ! empty( $terms ) ) {
		return $terms[0];
	}
	return null;
}

function ugm_post_terms( $taxonomy, $post_id = null, $limit = 3 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, $taxonomy );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}
	return array_slice( $terms, 0, $limit );
}

function ugm_is_current_url( $url ) {
	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$current = wp_parse_url( $request, PHP_URL_PATH );
	$target  = wp_parse_url( $url, PHP_URL_PATH );
	return $current && $target && untrailingslashit( $current ) === untrailingslashit( $target );
}

function ugm_nav_icon() {
	return '<svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10.5 9-7.5 9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/></svg>';
}

function ugm_phone_icon() {
	return '<svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.33 1.84.56 2.8.69A2 2 0 0 1 22 16.92Z"/></svg>';
}

function ugm_expertise_icon( $slug, $size = 22 ) {
	$paths = array(
		'machine-learning'    => '<path d="M4 7h16M4 12h16M4 17h16"/><circle cx="8" cy="7" r="2"/><circle cx="16" cy="12" r="2"/><circle cx="10" cy="17" r="2"/>',
		'computer-vision'     => '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
		'data-science'        => '<path d="M4 19V5M4 19h16"/><path d="m7 15 4-5 4 3 5-7"/>',
		'geospatial-ai'       => '<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15M15 6v15"/>',
		'generative-ai'       => '<path d="m12 3 1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8L12 3Z"/><path d="m19 15 .8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15Z"/>',
		'robotics'            => '<rect x="5" y="7" width="14" height="12" rx="3"/><path d="M12 3v4M9 12h.01M15 12h.01M9 16h6"/>',
		'ai4disaster'         => '<path d="m12 3 9 17H3L12 3Z"/><path d="M12 9v5M12 17h.01"/>',
		'ai4health'           => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>',
		'ai4smartagriculture' => '<path d="M12 21V9"/><path d="M12 12c-4 0-7-2.5-7-6 4 0 7 2.5 7 6Z"/><path d="M12 15c4 0 7-2.5 7-6-4 0-7 2.5-7 6Z"/>',
		'ai4humanity'         => '<circle cx="9" cy="8" r="3"/><path d="M3 21v-2a6 6 0 0 1 12 0v2"/><path d="M16 5a3 3 0 0 1 0 6M21 21v-2a5 5 0 0 0-4-4.9"/>',
		'ai4energy'           => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/>',
		'ai4policy-ethics-law'=> '<path d="M12 3v18M5 6h14M7 6l-3 6h6L7 6ZM17 6l-3 6h6l-3-6Z"/>',
	);
	$path = isset( $paths[ $slug ] ) ? $paths[ $slug ] : '<circle cx="12" cy="12" r="8"/>';
	return '<svg aria-hidden="true" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>';
}

function ugm_fallback_nav_items() {
	return array(
		array( 'title' => 'News', 'url' => ugm_page_url( 'news' ) ),
		array( 'title' => 'Academics', 'url' => ugm_page_url( 'academics' ) ),
		array( 'title' => 'Research', 'url' => ugm_page_url( 'research' ) ),
		array( 'title' => 'Programs', 'url' => ugm_page_url( 'programs' ) ),
		array( 'title' => 'Regulation & Policy', 'url' => ugm_page_url( 'regulation' ) ),
		array( 'title' => 'About', 'url' => ugm_page_url( 'about' ) ),
	);
}

function ugm_primary_nav() {
	$locations = get_nav_menu_locations();
	$items     = array();
	if ( ! empty( $locations['primary'] ) ) {
		$items = wp_get_nav_menu_items( $locations['primary'] );
	}
	$has_menu = ! empty( $items );

	if ( ! $has_menu ) {
		$items = array();
		foreach ( ugm_fallback_nav_items() as $index => $item ) {
			$items[] = (object) array(
				'ID'               => 1000 + $index,
				'title'            => $item['title'],
				'url'              => $item['url'],
				'menu_item_parent' => 0,
			);
		}
	}

	$children = array();
	foreach ( $items as $item ) {
		$parent = (int) $item->menu_item_parent;
		if ( $parent ) {
			$children[ $parent ][] = $item;
		}
	}

	$has_home = false;
	foreach ( $items as $item ) {
		if ( untrailingslashit( $item->url ) === untrailingslashit( home_url() ) ) {
			$has_home = true;
			break;
		}
	}

	echo '<ul class="nav-list">';
	if ( ! $has_home && ! is_front_page() ) {
		echo '<li><a class="nav-home" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr__( 'Home', 'ugm-ai-coe' ) . '" title="' . esc_attr__( 'Home', 'ugm-ai-coe' ) . '">' . ugm_nav_icon() . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	foreach ( $items as $item ) {
		$parent = (int) $item->menu_item_parent;
		if ( $parent ) {
			continue;
		}
		$submenu = isset( $children[ $item->ID ] ) ? $children[ $item->ID ] : array();
		$is_home = untrailingslashit( $item->url ) === untrailingslashit( home_url() );

		if ( $is_home ) {
			if ( is_front_page() ) {
				continue;
			}
			echo '<li><a class="nav-home" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr__( 'Home', 'ugm-ai-coe' ) . '" title="' . esc_attr__( 'Home', 'ugm-ai-coe' ) . '">' . ugm_nav_icon() . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			continue;
		}

		$active = ugm_is_current_url( $item->url ) ? ' aria-current="page"' : '';
		if ( empty( $submenu ) ) {
			echo '<li><a class="nav-link" href="' . esc_url( $item->url ) . '"' . $active . '>' . esc_html( $item->title ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			continue;
		}

		$menu_id = 'nav-menu-' . (int) $item->ID;
		echo '<li class="nav-item has-children">';
		echo '<div class="nav-split"><a class="nav-link nav-parent-link" href="' . esc_url( $item->url ) . '"' . $active . '>' . esc_html( $item->title ) . '</a>';
		echo '<button type="button" class="nav-caret-button" aria-expanded="false" aria-controls="' . esc_attr( $menu_id ) . '" aria-haspopup="true" aria-label="' . esc_attr( sprintf( __( '%s submenu', 'ugm-ai-coe' ), $item->title ) ) . '"><span class="nav-caret" aria-hidden="true"></span></button></div>';
		echo '<div class="nav-dropdown" id="' . esc_attr( $menu_id ) . '"><ul>';
		echo '<li><a class="nav-dropdown-link nav-dropdown-overview" href="' . esc_url( $item->url ) . '">' . esc_html__( 'Overview', 'ugm-ai-coe' ) . '</a></li>';
		foreach ( $submenu as $child ) {
			echo '<li><a class="nav-dropdown-link" href="' . esc_url( $child->url ) . '">' . esc_html( $child->title ) . '</a></li>';
		}
		echo '</ul></div></li>';
	}
	echo '</ul>';

	echo '<a href="' . esc_url( ugm_contact_url() ) . '" class="nav-contact" aria-label="' . esc_attr__( 'Contact', 'ugm-ai-coe' ) . '" title="' . esc_attr__( 'Contact', 'ugm-ai-coe' ) . '">' . ugm_phone_icon() . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

function ugm_footer_menu( $location, $fallback = array() ) {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations[ $location ] ) ) {
		wp_nav_menu( array(
			'theme_location' => $location,
			'container'      => false,
			'items_wrap'     => '<ul>%3$s</ul>',
			'depth'          => 1,
			'fallback_cb'    => false,
		) );
		return;
	}
	echo '<ul>';
	foreach ( $fallback as $label => $path ) {
		$url = 0 === strpos( $path, '#' ) ? ugm_page_url( 'programs' ) . $path : ugm_page_url( $path );
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function ugm_language_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}
	$languages = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 1 ) );
	if ( empty( $languages ) ) {
		return;
	}
	$current = null;
	foreach ( $languages as $language ) {
		if ( ! empty( $language['current_lang'] ) ) {
			$current = $language;
			break;
		}
	}
	if ( ! $current ) {
		return;
	}
	echo '<div class="lang-switch"><div class="lang-menu">';
	foreach ( $languages as $language ) {
		$code = strtoupper( $language['slug'] );
		echo '<a class="lang-menu-item" href="' . esc_url( $language['url'] ) . '"><span>' . esc_html( $language['name'] ) . '</span><span class="lang-menu-code">' . esc_html( $code ) . '</span></a>';
	}
	echo '</div></div>';
}
