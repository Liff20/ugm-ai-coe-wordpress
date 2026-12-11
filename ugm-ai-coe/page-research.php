<?php
/**
 * Template Name: Research & Expertise
 *
 * @package UGM_AI_CoE
 */

get_header();
$areas = ugm_expertise_areas();
?>
<section class="expertise-hero">
	<div class="wrap expertise-hero-grid">
		<div>
			<p class="kicker"><?php esc_html_e( 'Expertise', 'ugm-ai-coe' ); ?></p>
			<h1><?php esc_html_e( 'Explore our', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'AI expertise.', 'ugm-ai-coe' ); ?></span></h1>
		</div>
		<div>
			<p class="lede"><?php esc_html_e( 'Twelve areas in two rings: six core methods at the centre, six application domains around them. Each one connects to UGM researchers, centres, and published work.', 'ugm-ai-coe' ); ?></p>
		</div>
	</div>
</section>

<section class="expertise-index">
	<div class="wrap">
		<div class="expertise-index-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'The full map', 'ugm-ai-coe' ); ?></p>
				<h2 class="section-title"><?php esc_html_e( 'Twelve areas,', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'one centre.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<p><?php esc_html_e( 'Six methods and six application domains. Filter by type or browse the cards below.', 'ugm-ai-coe' ); ?></p>
		</div>

		<ul class="expertise-cards">
			<?php foreach ( $areas as $area ) : ?>
				<li class="expertise-card" data-ring="<?php echo esc_attr( $area['ring'] ); ?>">
					<div class="expertise-card-inner">
						<div class="expertise-card-top">
							<span class="expertise-card-icon"><?php echo ugm_expertise_icon( $area['slug'], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="expertise-badge is-<?php echo esc_attr( $area['ring'] ); ?>"><?php echo 'method' === $area['ring'] ? esc_html__( 'Method', 'ugm-ai-coe' ) : esc_html__( 'Domain', 'ugm-ai-coe' ); ?></span>
							<span class="expertise-card-arrow">↗</span>
						</div>
						<h3><?php echo esc_html( $area['name'] ); ?></h3>
						<p><?php echo esc_html( $area['summary'] ); ?></p>
						<ul class="expertise-chips">
							<?php foreach ( $area['apps'] as $app ) : ?>
								<li><span class="expertise-chip"><?php echo esc_html( $app ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="expertise-cta" aria-labelledby="expertise-cta-title">
	<div class="wrap expertise-cta-inner">
		<div>
			<p class="kicker"><?php esc_html_e( 'Work with the centre', 'ugm-ai-coe' ); ?></p>
			<h2 id="expertise-cta-title"><?php esc_html_e( 'Bring one of these areas to a real problem.', 'ugm-ai-coe' ); ?></h2>
			<p><?php esc_html_e( 'The centre connects faculties, government, and industry around applied AI work. If your question sits in one of these twelve areas, start with the collaboration desk.', 'ugm-ai-coe' ); ?></p>
		</div>
		<div class="hero-actions">
			<a href="<?php echo esc_url( ugm_contact_url() ); ?>" class="btn btn-primary"><?php esc_html_e( 'Start a collaboration', 'ugm-ai-coe' ); ?></a>
			<a href="<?php echo esc_url( ugm_page_url( 'research' ) ); ?>" class="text-link"><?php esc_html_e( 'See the research', 'ugm-ai-coe' ); ?></a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
