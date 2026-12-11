<?php
/**
 * Template Name: Learning & Research
 *
 * @package UGM_AI_CoE
 */

get_header();
$featured    = ugm_education_featured();
$education   = ugm_education_list();
$centres     = ugm_centres();
$groups      = array_filter( $centres, function ( $item ) { return 'centre' === $item['group']; } );
$research    = array_filter( $centres, function ( $item ) { return 'group' === $item['group']; } );
$theme_uri   = get_template_directory_uri();
?>
<section class="page-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'Learning & Research', 'ugm-ai-coe' ); ?></p>
		<h1><?php esc_html_e( 'Academic,', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'Centers & Research Group', 'ugm-ai-coe' ); ?></span></h1>
		<p><?php esc_html_e( 'Study programmes, AI centres, and research groups at Universitas Gadjah Mada, from artificial intelligence and computer science to robotics, geospatial AI, agriculture, and health.', 'ugm-ai-coe' ); ?></p>
	</div>
</section>

<nav class="academics-jump" aria-label="<?php esc_attr_e( 'On this page', 'ugm-ai-coe' ); ?>">
	<div class="wrap">
		<a href="#programmes"><?php esc_html_e( 'Study programmes', 'ugm-ai-coe' ); ?></a>
		<a href="#centres"><?php esc_html_e( 'Centres', 'ugm-ai-coe' ); ?></a>
		<a href="#groups"><?php esc_html_e( 'Research groups', 'ugm-ai-coe' ); ?></a>
	</div>
</nav>

<section class="education-section" id="programmes">
	<div class="wrap">
		<div class="edu-group-head">
			<p class="kicker"><?php esc_html_e( 'Study programmes', 'ugm-ai-coe' ); ?></p>
			<h2><?php esc_html_e( 'Study AI at UGM.', 'ugm-ai-coe' ); ?></h2>
		</div>
		<ul class="edu-featured">
			<?php foreach ( $featured as $program ) : ?>
				<li>
					<article class="edu-feature-card">
						<div class="edu-feature-media">
							<img src="<?php echo esc_url( $theme_uri . '/assets/images/' . $program['image'] ); ?>" alt="" loading="lazy" decoding="async" />
							<span class="edu-level"><?php echo esc_html( $program['level'] ); ?></span>
						</div>
						<div class="edu-feature-body">
							<h2><?php echo esc_html( $program['title'] ); ?></h2>
							<p><?php echo esc_html( $program['faculty'] ); ?></p>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>

		<div class="edu-group-head">
			<p class="kicker"><?php esc_html_e( 'Graduate programmes', 'ugm-ai-coe' ); ?></p>
			<h2><?php esc_html_e( "Master's and doctoral study.", 'ugm-ai-coe' ); ?></h2>
		</div>
		<ul class="edu-grid">
			<?php foreach ( $education['graduate'] as $program ) : ?>
				<li><article class="edu-card"><span class="edu-level"><?php echo esc_html( $program['level'] ); ?></span><h3><?php echo esc_html( $program['title'] ); ?></h3><p><?php echo esc_html( $program['faculty'] ); ?></p></article></li>
			<?php endforeach; ?>
		</ul>

		<div class="edu-group-head">
			<p class="kicker"><?php esc_html_e( 'Undergraduate programmes', 'ugm-ai-coe' ); ?></p>
			<h2><?php esc_html_e( "Bachelor's study.", 'ugm-ai-coe' ); ?></h2>
		</div>
		<ul class="edu-grid">
			<?php foreach ( $education['undergraduate'] as $program ) : ?>
				<li><article class="edu-card"><span class="edu-level"><?php echo esc_html( $program['level'] ); ?></span><h3><?php echo esc_html( $program['title'] ); ?></h3><p><?php echo esc_html( $program['faculty'] ); ?></p></article></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="centers-section" id="centres">
	<div class="wrap">
		<div class="centers-group-head">
			<p class="kicker"><?php esc_html_e( 'Centers', 'ugm-ai-coe' ); ?></p>
			<h2><?php esc_html_e( 'Shared laboratories and research centres.', 'ugm-ai-coe' ); ?></h2>
		</div>
		<ul class="centers-grid">
			<?php foreach ( $groups as $centre ) : ?>
				<li><article class="centers-card"><div class="centers-media"><img src="<?php echo esc_url( $theme_uri . '/assets/images/' . $centre['image'] ); ?>" alt="" loading="lazy" /></div><div class="centers-body"><h3><?php echo esc_html( $centre['name'] ); ?></h3><p><?php echo esc_html( $centre['desc'] ); ?></p><?php if ( $centre['href'] ) : ?><a class="centers-link" href="<?php echo esc_url( $centre['href'] ); ?>" target="_blank" rel="noreferrer"><?php echo esc_html( $centre['link_label'] ?? __( 'Visit website', 'ugm-ai-coe' ) ); ?> <span aria-hidden="true">↗</span></a><?php endif; ?></div></article></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="centers-section" id="groups">
	<div class="wrap">
		<div class="centers-group-head">
			<p class="kicker"><?php esc_html_e( 'Research groups', 'ugm-ai-coe' ); ?></p>
			<h2><?php esc_html_e( 'Groups working across disciplines.', 'ugm-ai-coe' ); ?></h2>
		</div>
		<ul class="centers-grid is-groups">
			<?php foreach ( $research as $centre ) : ?>
				<li><article class="centers-card is-group"><div class="centers-media"><img src="<?php echo esc_url( $theme_uri . '/assets/images/' . $centre['image'] ); ?>" alt="" loading="lazy" /></div><div class="centers-body"><h3><?php echo esc_html( $centre['name'] ); ?></h3><p><?php echo esc_html( $centre['desc'] ); ?></p><?php if ( $centre['href'] ) : ?><a class="centers-link" href="<?php echo esc_url( $centre['href'] ); ?>" target="_blank" rel="noreferrer"><?php echo esc_html( $centre['link_label'] ?? __( 'Visit website', 'ugm-ai-coe' ) ); ?> <span aria-hidden="true">↗</span></a><?php endif; ?></div></article></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php get_footer(); ?>
