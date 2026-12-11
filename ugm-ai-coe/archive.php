<?php
/**
 * Archive template.
 *
 * @package UGM_AI_CoE
 */

get_header();
?>
<section class="news-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'Archive', 'ugm-ai-coe' ); ?></p>
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<p>', '</p>' ); ?>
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
			<div class="news-pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'ugm-ai-coe' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
