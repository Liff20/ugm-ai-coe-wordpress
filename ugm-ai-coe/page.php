<?php
/**
 * Default page template.
 *
 * @package UGM_AI_CoE
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero">
		<div class="wrap">
			<p class="kicker"><?php echo esc_html( get_the_title() ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div>
	</section>
	<section class="about-section">
		<div class="wrap about-grid">
			<article class="about-copy">
				<?php the_content(); ?>
			</article>
		</div>
	</section>
	<?php
endwhile;
get_footer();
