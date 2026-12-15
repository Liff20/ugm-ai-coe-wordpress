<?php
/**
 * Customizer settings and defaults.
 *
 * @package UGM_AI_CoE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ugm_defaults() {
	return array(
		'hero_eyebrow'     => 'Universitas Gadjah Mada · AI Center of Excellence',
		'hero_lead'        => 'Research. Teach.',
		'hero_accent'      => 'Apply.',
		'hero_sub'         => 'Turning AI research into tools for health, agriculture, disaster response, and public policy.',
		'hero_primary'     => 'Explore our expertise',
		'hero_primary_url' => '/research/',
		'hero_secondary'   => 'Read the latest news',
		'hero_secondary_url' => '/news/',
		'hero_foot'        => 'The centre connects AI researchers across UGM faculties, trains practitioners with government and industry partners, and publishes what the work produces.',
		'stat_news'        => 'News notes',
		'stat_domains'     => 'AI4 domains',
		'stat_centres'     => 'Research centres',
		'stat_expertise'   => 'Expertise areas',
		'footer_address'   => 'UGM Central Building, 3rd Floor, West Wing, Bulaksumur, Yogyakarta 55281',
		'footer_email'     => 'transformasidigital@ugm.ac.id',
		'contact_url'      => '/contact/',
		'partners'         => 'Komdigi, NVIDIA, Telkom, Microsoft, Google Gemini, UGM AI Society, Positive Technologies, Indosat Ooredoo Hutchison, Indomobil, MIT, State of Qatar, AI4Development, NTU Singapore, SIT Singapore',
	);
}

function ugm_mod( $key ) {
	$defaults = ugm_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'ugm_' . $key, $default );
}

function ugm_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'ugm_theme', array(
		'title'    => __( 'UGM AI CoE settings', 'ugm-ai-coe' ),
		'priority' => 30,
	) );

	$wp_customize->add_section( 'ugm_hero', array(
		'title' => __( 'Homepage hero', 'ugm-ai-coe' ),
		'panel' => 'ugm_theme',
	) );

	$fields = array(
		'hero_eyebrow'       => __( 'Eyebrow', 'ugm-ai-coe' ),
		'hero_lead'          => __( 'Title — first part', 'ugm-ai-coe' ),
		'hero_accent'        => __( 'Title — accented part', 'ugm-ai-coe' ),
		'hero_sub'           => __( 'Subtitle', 'ugm-ai-coe' ),
		'hero_primary'       => __( 'Primary button label', 'ugm-ai-coe' ),
		'hero_secondary'     => __( 'Secondary link label', 'ugm-ai-coe' ),
		'hero_foot'          => __( 'Hero footer paragraph', 'ugm-ai-coe' ),
	);

	foreach ( $fields as $key => $label ) {
		$wp_customize->add_setting( 'ugm_' . $key, array(
			'default'           => ugm_defaults()[ $key ],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'ugm_' . $key, array(
			'label'   => $label,
			'section' => 'ugm_hero',
			'type'    => 'text',
		) );
	}

	foreach ( array( 'hero_primary_url', 'hero_secondary_url', 'contact_url' ) as $key ) {
		$wp_customize->add_setting( 'ugm_' . $key, array(
			'default'           => ugm_defaults()[ $key ],
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'ugm_' . $key, array(
			'label'   => $key,
			'section' => 'ugm_hero',
			'type'    => 'url',
		) );
	}

	$wp_customize->add_section( 'ugm_stats', array(
		'title' => __( 'Homepage statistics', 'ugm-ai-coe' ),
		'panel' => 'ugm_theme',
	) );
	foreach ( array( 'stat_news', 'stat_domains', 'stat_centres', 'stat_expertise' ) as $key ) {
		$wp_customize->add_setting( 'ugm_' . $key, array(
			'default'           => ugm_defaults()[ $key ],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'ugm_' . $key, array(
			'label'   => $key,
			'section' => 'ugm_stats',
			'type'    => 'text',
		) );
	}

	$wp_customize->add_section( 'ugm_footer', array(
		'title' => __( 'Footer and contact', 'ugm-ai-coe' ),
		'panel' => 'ugm_theme',
	) );
	foreach ( array( 'footer_address', 'footer_email', 'partners' ) as $key ) {
		$wp_customize->add_setting( 'ugm_' . $key, array(
			'default'           => ugm_defaults()[ $key ],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'ugm_' . $key, array(
			'label'   => $key,
			'section' => 'ugm_footer',
			'type'    => 'text',
		) );
	}
}
add_action( 'customize_register', 'ugm_customize_register' );
