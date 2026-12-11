<?php
/**
 * News card.
 *
 * @package UGM_AI_CoE
 */

$featured = ! empty( $args['featured'] );
$category = ugm_primary_category();
?>
<article class="news-card<?php echo $featured ? ' is-featured' : ''; ?>">
	<a href="<?php the_permalink(); ?>" class="news-card-media" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'ugm-news-card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="news-card-fallback">UGM AI</span>
		<?php endif; ?>
		<?php if ( $category ) : ?>
			<span class="news-card-tag"><?php echo esc_html( $category->name ); ?></span>
		<?php endif; ?>
	</a>

	<div class="news-card-body">
		<p class="news-card-meta">
			<?php echo esc_html( get_the_date( 'M j, Y' ) ); ?> <span aria-hidden="true">·</span>
			<?php echo esc_html( ugm_reading_time() ); ?> <?php esc_html_e( 'min read', 'ugm-ai-coe' ); ?>
		</p>
		<h3 class="news-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="news-card-summary"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>

		<?php
		$card_tags = array();
		foreach ( array( 'sdg', 'ai_domain', 'technology' ) as $taxonomy ) {
			$terms = ugm_post_terms( $taxonomy, null, 1 );
			if ( ! empty( $terms ) ) {
				$card_tags[] = array( 'term' => $terms[0], 'taxonomy' => $taxonomy );
			}
		}
		?>
		<?php if ( $card_tags ) : ?>
			<ul class="news-card-tags" aria-label="<?php esc_attr_e( 'Tags', 'ugm-ai-coe' ); ?>">
				<?php foreach ( $card_tags as $tag ) : ?>
					<?php
					$group = 'ai_domain' === $tag['taxonomy'] ? 'domain' : ( 'technology' === $tag['taxonomy'] ? 'tech' : 'sdg' );
					?>
					<li>
						<a class="tag-chip is-<?php echo esc_attr( $group ); ?>" href="<?php echo esc_url( get_term_link( $tag['term'] ) ); ?>">
							<?php echo esc_html( $tag['term']->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<a href="<?php the_permalink(); ?>" class="news-card-link"><?php esc_html_e( 'Read the note', 'ugm-ai-coe' ); ?> <span aria-hidden="true">→</span></a>
	</div>
</article>
