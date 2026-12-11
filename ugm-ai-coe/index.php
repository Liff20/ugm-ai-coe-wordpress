<?php
/**
 * Fallback template.
 *
 * @package UGM_AI_CoE
 */

get_header();
?>
<section class="page-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'Latest', 'ugm-ai-coe' ); ?></p>
		<h1><?php esc_html_e( 'News and updates.', 'ugm-ai-coe' ); ?></h1>
	</div>
</section>
<section class="news-index">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<ul class="news-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<li><?php get_template_part( 'template-parts/news-card' ); ?></li>
				<?php endwhile; ?>
			</ul>
			<div class="news-pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'ugm-ai-coe' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
