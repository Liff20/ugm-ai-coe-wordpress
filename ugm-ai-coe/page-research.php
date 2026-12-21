<?php
/**
 * Template Name: Research & Expertise
 *
 * @package UGM_AI_CoE
 */

get_header();
?>
<section class="expertise-hero">
	<div class="wrap expertise-hero-grid">
		<div>
			<p class="kicker"><?php esc_html_e( 'Expertise', 'ugm-ai-coe' ); ?></p>
			<h1><?php esc_html_e( 'Explore our', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'AI expertise.', 'ugm-ai-coe' ); ?></span></h1>
		</div>
		<div>
			<p class="lede"><?php esc_html_e( 'Twelve areas in two rings: six core methods at the centre, six application domains around them. Hover, focus, or tap a node to see what it does and what it connects to.', 'ugm-ai-coe' ); ?></p>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/expertise-explorer' ); ?>

<?php get_template_part( 'template-parts/expertise-news' ); ?>

<section class="expertise-cta" aria-labelledby="expertise-cta-title">
	<div class="wrap expertise-cta-inner">
		<div>
			<p class="kicker"><?php esc_html_e( 'Work with the centre', 'ugm-ai-coe' ); ?></p>
			<h2 id="expertise-cta-title"><?php esc_html_e( 'Bring one of these areas to a real problem.', 'ugm-ai-coe' ); ?></h2>
			<p><?php esc_html_e( 'The centre connects faculties, government, and industry around applied AI work. If your question sits in one of these twelve areas, start with the collaboration desk.', 'ugm-ai-coe' ); ?></p>
		</div>
		<div class="hero-actions">
			<a href="<?php echo esc_url( ugm_contact_url() ); ?>" class="btn btn-primary"><?php esc_html_e( 'Start a collaboration', 'ugm-ai-coe' ); ?></a>
			<a href="https://research.ugm.ac.id" class="btn btn-outline" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Our Research Platform', 'ugm-ai-coe' ); ?> <span aria-hidden="true">↗</span></a>
			<a href="<?php echo esc_url( ugm_page_url( 'research' ) ); ?>" class="text-link"><?php esc_html_e( 'See the research', 'ugm-ai-coe' ); ?></a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
