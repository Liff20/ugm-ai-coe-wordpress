<?php
/**
 * Search results.
 *
 * @package UGM_AI_CoE
 */

get_header();
?>
<section class="news-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'Search', 'ugm-ai-coe' ); ?></p>
		<h1><?php echo esc_html( sprintf( __( 'Results for “%s”', 'ugm-ai-coe' ), get_search_query() ) ); ?></h1>
		<?php get_search_form(); ?>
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
			<p><?php esc_html_e( 'No results. Try another phrase.', 'ugm-ai-coe' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
