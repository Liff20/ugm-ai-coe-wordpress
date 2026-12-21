<?php
/**
 * Editorial content used by the theme templates.
 *
 * These arrays are the defaults. News is always pulled from WordPress posts;
 * these are the static sections that can later move to blocks or custom fields.
 *
 * @package UGM_AI_CoE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ugm_focus_areas() {
	return array(
		array(
			'slug'    => 'ai4disaster',
			'name'    => 'AI4Disaster',
			'summary' => 'Models and maps for hazard, response, and recovery, including the Tech4Disaster programme.',
		),
		array(
			'slug'    => 'ai4health',
			'name'    => 'AI4Health',
			'summary' => 'Big data and machine learning for clinical and public-health questions, with the Faculty of Medicine, Public Health and Nursing.',
		),
		array(
			'slug'    => 'ai4smartagriculture',
			'name'    => 'AI4SmartAgriculture',
			'summary' => 'Precision agriculture with the Smart Agriculture Research Center: field sensing, drone imagery, and decision support.',
		),
		array(
			'slug'    => 'ai4humanity',
			'name'    => 'AI4Humanity',
			'summary' => 'AI in education, culture, and society, including ethics, psychology, and public deliberation.',
		),
		array(
			'slug'    => 'ai4energy',
			'name'    => 'AI4Energy',
			'summary' => 'AI for coal, oil, gas, and energy systems, with the Faculty of Engineering and the Faculty of Mathematics and Natural Sciences.',
		),
		array(
			'slug'    => 'ai4policy-ethics-law',
			'name'    => 'AI4Policy, ethics & law',
			'summary' => "Governance, ethics, and regulation for AI, with the Center for AI Ethics and UGM's regulation and policy work.",
		),
	);
}

function ugm_programs() {
	return array(
		array(
			'name'    => 'AI4Development',
			'meta'    => 'AI for development',
			'summary' => 'Research and partnerships that apply AI to development challenges across government, industry, and communities.',
			'tag'     => 'ai4d',
			'icon'    => 'ai4smartagriculture',
		),
		array(
			'name'    => 'Komdigi – AI Talent Factory',
			'meta'    => 'Komdigi × UGM · 2026',
			'summary' => 'Intensive AI training with the Ministry of Communication and Digital Affairs: learning paths, workshops, and a demo day.',
			'tag'     => 'aitf',
			'icon'    => 'generative-ai',
		),
		array(
			'name'    => 'INAITC UGM',
			'meta'    => 'INAITC UGM',
			'summary' => 'News, activities, and collaborations from INAITC UGM.',
			'tag'     => 'inaitc',
			'icon'    => 'ai4humanity',
		),
		array(
			'name'    => 'UGM AI – Telkom',
			'meta'    => 'UGM × PT Telkom Indonesia',
			'summary' => 'Collaboration between UGM and PT Telkom Indonesia to develop the AI Center of Excellence and the national AI ecosystem.',
			'tag'     => 'telkom',
			'icon'    => 'robotics',
		),
	);
}

function ugm_process_steps() {
	return array(
		array(
			'number' => '01',
			'title'  => 'Bring the question',
			'body'   => 'Tell the centre which problem you are working on: a service, a dataset, a policy question, or a field trial.',
		),
		array(
			'number' => '02',
			'title'  => 'Match the expertise',
			'body'   => 'The centre pairs the question with researchers and a focus area, then agrees on scope and an honest timeline.',
		),
		array(
			'number' => '03',
			'title'  => 'Run a pilot',
			'body'   => 'A small, time-boxed project tests the approach with real data and the people who will use it.',
		),
		array(
			'number' => '04',
			'title'  => 'Publish and hand over',
			'body'   => 'Results, documentation, and lessons are published, and the team that runs the system is trained to keep it.',
		),
	);
}

function ugm_expertise_areas() {
	$areas = array(
		array( 'slug' => 'machine-learning', 'name' => 'Machine learning & deep learning', 'ring' => 'method', 'summary' => 'Models that learn from data: prediction, classification, and pattern finding, from faculty datasets to deep networks.', 'apps' => array( 'Prediction', 'Classification', 'Signal analysis' ) ),
		array( 'slug' => 'computer-vision', 'name' => 'Computer vision', 'ring' => 'method', 'summary' => 'Image and video models for detection, counting, and grading, used in drone surveys, robotics, and quality inspection.', 'apps' => array( 'Crop health mapping', 'Product grading', 'Drone survey' ) ),
		array( 'slug' => 'data-science', 'name' => 'Data science & big data', 'ring' => 'method', 'summary' => 'Statistical analysis, pipelines, and visualisation for academic, financial, and health data.', 'apps' => array( 'Academic analytics', 'Financial analysis', 'Health data' ) ),
		array( 'slug' => 'geospatial-ai', 'name' => 'Geospatial AI', 'ring' => 'method', 'summary' => 'Spatial models and maps from the GeoAI and GeoBigData Research Group: remote sensing, spatial data, and high-performance computing.', 'apps' => array( 'Land use mapping', 'Disaster exposure', 'Natural resources' ) ),
		array( 'slug' => 'generative-ai', 'name' => 'Generative AI', 'ring' => 'method', 'summary' => 'Large language models, retrieval, and fine-tuning for institutional work, taught through the AITF LLM Practitioner path.', 'apps' => array( 'Document assistance', 'Content drafting', 'Question answering' ) ),
		array( 'slug' => 'robotics', 'name' => 'Robotics & embedded systems', 'ring' => 'method', 'summary' => 'Sensing, control, and instrumentation: robotic arms, portable processing equipment, and embedded devices.', 'apps' => array( 'Agricultural sorting', 'Portable processing', 'Instrumented vehicles' ) ),
		array( 'slug' => 'ai4disaster', 'name' => 'AI4Disaster', 'ring' => 'domain', 'summary' => 'Models and maps for hazard, response, and recovery, including the Tech4Disaster programme.', 'apps' => array( 'Disaster mapping', 'Rapid assessment', 'Response planning' ) ),
		array( 'slug' => 'ai4health', 'name' => 'AI4Health', 'ring' => 'domain', 'summary' => 'Big data and machine learning for clinical and public-health questions, with the Faculty of Medicine, Public Health and Nursing.', 'apps' => array( 'Health analytics', 'Surveillance', 'Service planning' ) ),
		array( 'slug' => 'ai4smartagriculture', 'name' => 'AI4SmartAgriculture', 'ring' => 'domain', 'summary' => 'Precision agriculture with the Smart Agriculture Research Center: field sensing, drone imagery, and decision support.', 'apps' => array( 'Crop monitoring', 'Irrigation scheduling', 'Yield estimation' ) ),
		array( 'slug' => 'ai4humanity', 'name' => 'AI4Humanity', 'ring' => 'domain', 'summary' => 'AI in education, culture, and society, including ethics, psychology, and public deliberation.', 'apps' => array( 'Learning tools', 'Heritage access', 'Public deliberation' ) ),
		array( 'slug' => 'ai4energy', 'name' => 'AI4Energy', 'ring' => 'domain', 'summary' => 'AI for coal, oil, gas, and energy systems, with the Faculty of Engineering and the Faculty of Mathematics and Natural Sciences.', 'apps' => array( 'Resource analysis', 'Demand forecasting', 'Process monitoring' ) ),
		array( 'slug' => 'ai4policy-ethics-law', 'name' => 'AI4Policy, ethics & law', 'ring' => 'domain', 'summary' => "Governance, ethics, and regulation for AI, with the Center for AI Ethics and UGM's regulation and policy work.", 'apps' => array( 'Ethics review', 'Policy drafting', 'Public consultation' ) ),
	);

	$meta = array(
		'machine-learning' => array(
			'covers' => array( 'Supervised and unsupervised learning', 'Deep networks for images, signals, and text', 'Evaluation with domain experts' ),
			'connected' => array( 'computer-vision', 'data-science', 'generative-ai' ),
			'related' => array(
				array( 'label' => 'Deep Learning Research Center, FMIPA', 'href' => 'https://dlrc.dcseugm.id/', 'external' => true ),
				array( 'label' => 'AI Talent Factory', 'href' => '/programs/aitf' ),
			),
		),
		'computer-vision' => array(
			'covers' => array( 'Object detection and segmentation', 'Image classification and grading', 'Models trained on local field imagery' ),
			'connected' => array( 'machine-learning', 'robotics', 'ai4smartagriculture' ),
			'related' => array(
				array( 'label' => 'Smart Agriculture Research Center', 'href' => 'https://www.smart-agri.id/', 'external' => true ),
				array( 'label' => 'AI Center, Faculty of Engineering', 'href' => 'https://aicenter.ft.ugm.ac.id/', 'external' => true ),
			),
		),
		'data-science' => array(
			'covers' => array( 'Data cleaning and integration', 'Statistical modelling', 'Dashboards and visualisation' ),
			'connected' => array( 'machine-learning', 'ai4health', 'ai4energy' ),
			'related' => array(
				array( 'label' => 'Research at the centre', 'href' => '/research' ),
				array( 'label' => 'Education programmes', 'href' => '/academics' ),
			),
		),
		'geospatial-ai' => array(
			'covers' => array( 'Spatial data and remote sensing', 'GeoAI and GeoBigData methods', 'Maps for planning and response' ),
			'connected' => array( 'computer-vision', 'data-science', 'ai4disaster' ),
			'related' => array(
				array( 'label' => 'GeoAI and GeoBigData Research Group', 'href' => 'https://geoai.geo.ugm.ac.id/', 'external' => true ),
				array( 'label' => 'Research at the centre', 'href' => '/research' ),
			),
		),
		'generative-ai' => array(
			'covers' => array( 'Retrieval over institutional documents', 'Fine-tuning for domain tasks', 'Evaluation and guardrails' ),
			'connected' => array( 'data-science', 'machine-learning', 'ai4policy-ethics-law' ),
			'related' => array(
				array( 'label' => 'AI Talent Factory', 'href' => '/programs/aitf' ),
				array( 'label' => 'Collaboration', 'href' => '/academics' ),
			),
		),
		'robotics' => array(
			'covers' => array( 'Robotic manipulation and control', 'Sensor integration', 'Embedded and edge computing' ),
			'connected' => array( 'computer-vision', 'machine-learning', 'ai4smartagriculture' ),
			'related' => array(
				array( 'label' => 'AI Center, Faculty of Engineering', 'href' => 'https://aicenter.ft.ugm.ac.id/', 'external' => true ),
				array( 'label' => 'Smart Agriculture Research Center', 'href' => 'https://www.smart-agri.id/', 'external' => true ),
			),
		),
		'ai4disaster' => array(
			'covers' => array( 'Hazard and exposure mapping', 'Damage assessment from imagery', 'Response and logistics planning' ),
			'connected' => array( 'computer-vision', 'geospatial-ai', 'data-science' ),
			'related' => array(
				array( 'label' => 'Tech4Disaster programme', 'href' => '/programs/tech4disaster' ),
				array( 'label' => 'AI4Disaster research', 'href' => '/research' ),
			),
		),
		'ai4health' => array(
			'covers' => array( 'Clinical and health data', 'Public-health surveillance', 'Service planning' ),
			'connected' => array( 'data-science', 'computer-vision', 'ai4policy-ethics-law' ),
			'related' => array(
				array( 'label' => 'AI4Health research', 'href' => '/research' ),
				array( 'label' => 'Education programmes', 'href' => '/academics' ),
			),
		),
		'ai4smartagriculture' => array(
			'covers' => array( 'Field and climate sensing', 'Drone and multispectral imagery', 'Irrigation and harvest decisions' ),
			'connected' => array( 'computer-vision', 'robotics', 'geospatial-ai' ),
			'related' => array(
				array( 'label' => 'Smart Agriculture Research Center', 'href' => 'https://www.smart-agri.id/', 'external' => true ),
				array( 'label' => 'AI4SmartAgriculture research', 'href' => '/research' ),
			),
		),
		'ai4humanity' => array(
			'covers' => array( 'Learning and assessment tools', 'Cultural heritage work', 'Social and psychological impact' ),
			'connected' => array( 'generative-ai', 'ai4policy-ethics-law', 'data-science' ),
			'related' => array(
				array( 'label' => 'Center for AI Ethics, Faculty of Philosophy', 'href' => 'https://filsafat.ugm.ac.id/', 'external' => true ),
				array( 'label' => 'AI4Humanity research', 'href' => '/research' ),
			),
		),
		'ai4energy' => array(
			'covers' => array( 'Subsurface and reservoir data', 'Energy demand modelling', 'Industrial process monitoring' ),
			'connected' => array( 'data-science', 'machine-learning', 'geospatial-ai' ),
			'related' => array(
				array( 'label' => 'AI4Energy research', 'href' => '/research' ),
				array( 'label' => 'AI Center, Faculty of Engineering', 'href' => 'https://aicenter.ft.ugm.ac.id/', 'external' => true ),
			),
		),
		'ai4policy-ethics-law' => array(
			'covers' => array( 'Ethics review and guidelines', 'Regulation and policy analysis', 'Deliberative forums' ),
			'connected' => array( 'generative-ai', 'ai4humanity', 'ai4health' ),
			'related' => array(
				array( 'label' => 'Regulation and policy', 'href' => '/regulation' ),
				array( 'label' => 'Center for AI Ethics, Faculty of Philosophy', 'href' => 'https://filsafat.ugm.ac.id/', 'external' => true ),
			),
		),
	);

	foreach ( $areas as &$area ) {
		if ( isset( $meta[ $area['slug'] ] ) ) {
			$area = array_merge( $area, $meta[ $area['slug'] ] );
		}
	}
	unset( $area );

	return $areas;
}

function ugm_education_featured() {
	return array(
		array( 'title' => 'Magister in Artificial Intelligence', 'faculty' => 'Faculty of Mathematics and Natural Sciences', 'level' => "Master's", 'image' => 'magister-ai.png' ),
		array( 'title' => 'Doctor in Computer Science', 'faculty' => 'Faculty of Mathematics and Natural Sciences', 'level' => 'Doctorate', 'image' => 'doctor-cs.png' ),
		array( 'title' => 'Magister in Electrical Engineering', 'faculty' => 'Faculty of Engineering', 'level' => "Master's", 'image' => 'magister-ee.png' ),
	);
}

function ugm_education_list() {
	return array(
		'graduate' => array(
			array( 'title' => 'Magister in Computer Science', 'faculty' => 'Faculty of Mathematics and Natural Sciences', 'level' => "Master's" ),
			array( 'title' => 'Magister in Information technology', 'faculty' => 'Faculty of Engineering', 'level' => "Master's" ),
			array( 'title' => 'Magister in Biotechnology', 'faculty' => 'Postgraduate Schools', 'level' => "Master's" ),
			array( 'title' => 'Magister in Electronics & Instrumentation', 'faculty' => 'Faculty of Mathematics and Natural Sciences', 'level' => "Master's" ),
		),
		'undergraduate' => array(
			array( 'title' => 'Bachelor in Computer Science', 'faculty' => 'Faculty of Mathematics and Natural Sciences', 'level' => "Bachelor's" ),
			array( 'title' => 'Bachelor in Information technology', 'faculty' => 'Faculty of Engineering', 'level' => "Bachelor's" ),
			array( 'title' => 'Bachelor in Biomedical', 'faculty' => 'Postgraduate Schools', 'level' => "Bachelor's" ),
			array( 'title' => 'Bachelor Applied', 'faculty' => 'Faculty of Mathematics and Natural Sciences', 'level' => "Bachelor's" ),
		),
	);
}

function ugm_centres() {
	return array(
		array(
			'name'    => 'AI Center, Faculty of Engineering',
			'desc'    => "Deep learning research for robotics, computer vision, parallel processing, and embedded systems, supported by the faculty's devices and equipment.",
			'image'   => 'ai-center-ft.png',
			'href'    => 'https://aicenter.ft.ugm.ac.id/',
			'group'   => 'centre',
		),
		array(
			'name'    => 'Deep Learning Research Center, FMIPA',
			'desc'    => 'A research centre for deep learning and its applications across domains, based in the Faculty of Mathematics and Natural Sciences.',
			'image'   => 'dlrc.png',
			'href'    => 'https://dlrc.dcseugm.id/',
			'group'   => 'centre',
		),
		array(
			'name'    => 'Center for Artificial Intelligence Ethics, Faculty of Philosophy',
			'desc'    => 'Research centre for AI ethics, governance, and the philosophical questions raised by artificial intelligence.',
			'image'   => 'ai-ethics.png',
			'href'    => 'https://filsafat.ugm.ac.id/',
			'group'   => 'centre',
		),
		array(
			'name'    => 'GeoAI and GeoBigData Research Group',
			'desc'    => 'GeoAI combines spatial science, GIS, AI, data mining, and high-performance computing to extract knowledge from spatial big data.',
			'image'   => 'geoai.png',
			'href'    => 'https://geoai.geo.ugm.ac.id/',
			'group'   => 'group',
		),
		array(
			'name'    => 'Smart Agriculture Research Center',
			'desc'    => 'Sense. Analyze. Grow. Field sensing and imaging, AI and data analysis helping farmers grow more sustainably, from precision irrigation to early disease detection.',
			'image'   => 'smartagri.png',
			'href'    => 'https://www.smart-agri.id/',
			'group'   => 'group',
		),
		array(
			'name'    => 'TraceTB AI for Healthcare',
			'desc'    => 'Breathe. Analyze. Detect. Electronic nose technology, AI, and edge-cloud computing read tuberculosis-associated VOC patterns in exhaled breath for faster, non-invasive screening.',
			'image'      => 'tracetb.png',
			'href'       => 'https://trace-tb.org/',
			'group'      => 'group',
		),
	);
}

function ugm_partner_names() {
	$names = array_map( 'trim', explode( ',', ugm_mod( 'partners' ) ) );
	$last  = array();
	$rest  = array();
	foreach ( $names as $name ) {
		if ( 'ugm ai society' === strtolower( $name ) ) {
			$last[] = $name;
		} else {
			$rest[] = $name;
		}
	}
	return array_merge( $rest, $last );
}

/**
 * Map a partner name to its logo file in assets/images/partners/.
 * Unknown names fall back to text so the customizer stays flexible.
 */
function ugm_partner_logo( $name ) {
	$key = trim( preg_replace( '/[^a-z0-9]+/', ' ', strtolower( $name ) ) );
	$map = array(
		'komdigi'                                 => 'komdigi.png',
		'kementerian komunikasi dan digital'      => 'komdigi.png',
		'kementerian komunikasi dan digital ri'   => 'komdigi.png',
		'nvidia'                                  => 'nvidia.svg',
		'telkom'                                  => 'telkom.png',
		'pt telkom indonesia'                     => 'telkom.png',
		'telkom indonesia'                        => 'telkom.png',
		'microsoft'                               => 'microsoft.svg',
		'google gemini'                           => 'gemini.svg',
		'gemini'                                  => 'gemini.svg',
		'ugm ai society'                          => 'ugm-ai-society.png',
		'positive technologies'                   => 'positive-technologies.png',
		'positive technology'                     => 'positive-technologies.png',
		'positive technology rusia'               => 'positive-technologies.png',
		'indosat ooredoo hutchison'               => 'indosat.png',
		'indosat'                                 => 'indosat.png',
		'indomobil'                               => 'indomobil.png',
		'indomobil group'                         => 'indomobil.png',
		'mit'                                     => 'mit.png',
		'massachusetts institute of technology'   => 'mit.png',
		'state of qatar'                          => 'qatar.png',
		'qatar'                                   => 'qatar.png',
		'ai4development'                          => 'ai4d.png',
		'ai4d'                                    => 'ai4d.png',
		'ntu singapore'                           => 'ntu.png',
		'ntu'                                     => 'ntu.png',
		'nanyang technological university'        => 'ntu.png',
		'sit singapore'                           => 'sit.png',
		'sit'                                     => 'sit.png',
		'singapore institute of technology'       => 'sit.png',
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : '';
}

/**
 * Map news taxonomies to the twelve expertise areas.
 *
 * @return array<string, array<string, string[]>>
 */
function ugm_expertise_content_map() {
	return array(
		'machine-learning'    => array( 'technology' => array( 'machine-learning', 'deep-learning' ) ),
		'computer-vision'     => array( 'technology' => array( 'computer-vision' ) ),
		'data-science'        => array( 'technology' => array( 'data-science' ) ),
		'geospatial-ai'       => array( 'technology' => array( 'geospatial-ai' ) ),
		'generative-ai'       => array( 'technology' => array( 'generative-ai', 'natural-language-processing-nlp' ) ),
		'robotics'            => array( 'technology' => array( 'robotics' ) ),
		'ai4disaster'         => array( 'ai_domain' => array( 'disaster', 'climate' ), 'category' => array( 'ai4disaster' ) ),
		'ai4health'           => array( 'ai_domain' => array( 'health' ), 'category' => array( 'ai4health' ) ),
		'ai4smartagriculture' => array( 'ai_domain' => array( 'smart-agriculture' ), 'category' => array( 'ai4smartagriculture' ) ),
		'ai4humanity'         => array( 'ai_domain' => array( 'humanity', 'policy-society' ), 'category' => array( 'ai4humanity' ) ),
		'ai4energy'           => array( 'ai_domain' => array( 'energy' ) ),
		'ai4policy-ethics-law'=> array( 'ai_domain' => array( 'policy-ethics', 'policy-society' ) ),
	);
}

/**
 * Expertise area slugs matched by a post's categories and tags.
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function ugm_expertise_post_areas( $post_id ) {
	$matched = array();
	foreach ( ugm_expertise_content_map() as $slug => $groups ) {
		foreach ( $groups as $taxonomy => $terms ) {
			if ( has_term( $terms, $taxonomy, $post_id ) ) {
				$matched[] = $slug;
				break;
			}
		}
	}
	return array_values( array_unique( $matched ) );
}

/**
 * WP_Query tax_query for the method or domain ring.
 *
 * @param string $ring  method|domain.
 * @param int    $limit Posts per page.
 * @return array
 */
function ugm_expertise_query_args( $ring, $limit = 6 ) {
	$areas     = ugm_expertise_areas();
	$rings     = array();
	foreach ( $areas as $area ) {
		$rings[ $area['slug'] ] = $area['ring'];
	}
	$tax_query = array( 'relation' => 'OR' );
	foreach ( ugm_expertise_content_map() as $slug => $groups ) {
		if ( ( $rings[ $slug ] ?? '' ) !== $ring ) {
			continue;
		}
		foreach ( $groups as $taxonomy => $terms ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $terms,
			);
		}
	}
	return array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'ignore_sticky_posts' => true,
		'fields'              => 'ids',
		'tax_query'           => $tax_query,
	);
}
