<?php
/**
 * Programs page: programme subheadings followed by their tagged news.
 *
 * Each block queries the standard post_tag whose slug is set in ugm_programs().
 * Add a post and give it the matching tag; it appears here automatically.
 *
 * @package UGM_AI_CoE
 */

get_header();
$programs = ugm_programs();
?>
<section class="page-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'Programs', 'ugm-ai-coe' ); ?></p>
		<h1><?php esc_html_e( 'Programs', 'ugm-ai-coe' ); ?></h1>
		<p><?php esc_html_e( 'Programmes run with ministries, industry, and UGM communities. Each one combines teaching, applied work, and a public record of what it produced.', 'ugm-ai-coe' ); ?></p>
	</div>
</section>

<section class="programs-directory">
	<div class="wrap">
		<div class="programs-grid">
			<?php foreach ( $programs as $program ) : ?>
				<?php
				$tag_slug = $program['tag'];
				$term     = get_term_by( 'slug', $tag_slug, 'post_tag' );
				$tag_link = $term ? get_term_link( $term ) : home_url( '/tag/' . $tag_slug . '/' );
				if ( is_wp_error( $tag_link ) ) {
					$tag_link = home_url( '/tag/' . $tag_slug . '/' );
				}
				$stories  = new WP_Query( array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'tag'                 => $tag_slug,
					'ignore_sticky_posts' => true,
				) );
				?>
				<section class="program-block" id="<?php echo esc_attr( $tag_slug ); ?>">
					<header class="program-block-head">
						<p class="program-block-meta"><?php echo esc_html( $program['meta'] ); ?></p>
						<h2><?php echo esc_html( $program['name'] ); ?></h2>
					</header>

					<?php if ( $stories->have_posts() ) : ?>
						<ul class="program-news-list">
							<?php while ( $stories->have_posts() ) : $stories->the_post(); ?>
								<li>
									<a href="<?php the_permalink(); ?>">
										<span class="program-news-thumb<?php echo has_post_thumbnail() ? '' : ' is-fallback'; ?>">
											<?php if ( has_post_thumbnail() ) : ?>
												<?php the_post_thumbnail( 'ugm-news-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
											<?php else : ?>
												UGM AI
											<?php endif; ?>
										</span>
										<span class="program-news-body">
											<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
											<span class="program-news-title"><?php the_title(); ?></span>
										</span>
										<span class="program-news-arrow" aria-hidden="true">→</span>
									</a>
								</li>
							<?php endwhile; ?>
						</ul>
					<?php else : ?>
						<p class="program-empty"><?php esc_html_e( 'Stories for this programme will appear here once they are tagged.', 'ugm-ai-coe' ); ?></p>
					<?php endif; ?>

					<a class="program-block-link" href="<?php echo esc_url( $tag_link ); ?>">
						<?php esc_html_e( 'All stories', 'ugm-ai-coe' ); ?> <span aria-hidden="true">→</span>
					</a>
				</section>
				<?php wp_reset_postdata(); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_footer();
