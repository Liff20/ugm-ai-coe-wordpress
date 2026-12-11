<?php
/**
 * Single post.
 *
 * @package UGM_AI_CoE
 */

get_header();
while ( have_posts() ) :
	the_post();
	$category = ugm_primary_category();
	?>
	<div class="wrap">
		<header class="article-head">
			<p class="article-breadcrumb">
				<a href="<?php echo esc_url( ugm_news_url() ); ?>"><?php esc_html_e( 'News', 'ugm-ai-coe' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php echo $category ? esc_html( $category->name ) : esc_html__( 'Programme news', 'ugm-ai-coe' ); ?></span>
			</p>
			<h1><?php the_title(); ?></h1>
			<p class="article-meta">
				<?php if ( $category ) : ?><span class="article-tag"><?php echo esc_html( $category->name ); ?></span><?php endif; ?>
				<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
				<span aria-hidden="true">·</span>
				<span><?php echo esc_html( ugm_reading_time() ); ?> <?php esc_html_e( 'min read', 'ugm-ai-coe' ); ?></span>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article-hero"><?php the_post_thumbnail( 'full' ); ?></div>
		<?php endif; ?>

		<article class="article-body">
			<?php the_content(); ?>
		</article>

		<?php
		$tag_groups = array();
		foreach ( array( 'sdg' => __( 'SDGs', 'ugm-ai-coe' ), 'ai_domain' => __( 'AI domain', 'ugm-ai-coe' ), 'technology' => __( 'Technology', 'ugm-ai-coe' ) ) as $taxonomy => $label ) {
			$terms = get_the_terms( get_the_ID(), $taxonomy );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$tag_groups[ $label ] = array( 'terms' => $terms, 'taxonomy' => $taxonomy );
			}
		}
		if ( $tag_groups ) :
			?>
			<div class="article-tags">
				<h2><?php esc_html_e( 'Tags', 'ugm-ai-coe' ); ?></h2>
				<div class="article-tag-groups">
					<?php foreach ( $tag_groups as $label => $group ) : ?>
						<div>
							<h3><?php echo esc_html( $label ); ?></h3>
							<ul>
								<?php foreach ( $group['terms'] as $term ) : ?>
									<?php $group_class = 'ai_domain' === $group['taxonomy'] ? 'domain' : ( 'technology' === $group['taxonomy'] ? 'tech' : 'sdg' ); ?>
									<li><a class="tag-chip is-<?php echo esc_attr( $group_class ); ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<p class="article-back"><a href="<?php echo esc_url( ugm_news_url() ); ?>" class="home-text-link">← <?php esc_html_e( 'All news', 'ugm-ai-coe' ); ?></a></p>
	</div>

	<?php
	$related = new WP_Query( array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'category__in'        => $category ? array( $category->term_id ) : array(),
		'ignore_sticky_posts' => true,
	) );
	if ( $related->have_posts() ) :
		?>
		<section class="article-related" aria-labelledby="related-title">
			<div class="wrap">
				<h2 id="related-title"><?php esc_html_e( 'More from the centre', 'ugm-ai-coe' ); ?></h2>
				<ul class="news-grid">
					<?php while ( $related->have_posts() ) : $related->the_post(); ?>
						<li><?php get_template_part( 'template-parts/news-card' ); ?></li>
					<?php endwhile; ?>
				</ul>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
endwhile;
get_footer();
