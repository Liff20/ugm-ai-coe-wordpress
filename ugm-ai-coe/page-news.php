<?php
/**
 * Template Name: News archive
 *
 * @package UGM_AI_CoE
 */

get_header();
$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$news  = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => $paged,
) );
$total = (int) wp_count_posts()->publish;
$notes_label = sprintf( _n( '%d note', '%d notes', $total, 'ugm-ai-coe' ), $total );
?>
<section class="news-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'News', 'ugm-ai-coe' ); ?></p>
		<h1><?php esc_html_e( 'Fresh from', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'the centre.', 'ugm-ai-coe' ); ?></span></h1>
		<p><?php echo esc_html( sprintf( __( 'Research updates, programme notes, and stories from the faculties and partners we work with. All %s are kept here, newest first.', 'ugm-ai-coe' ), $notes_label ) ); ?></p>
	</div>
</section>

<section class="news-index">
	<div class="wrap">
		<nav class="news-filters" aria-label="<?php esc_attr_e( 'Filter news by category', 'ugm-ai-coe' ); ?>">
			<a href="<?php echo esc_url( get_permalink() ); ?>" class="home-filter" aria-current="page"><?php esc_html_e( 'All', 'ugm-ai-coe' ); ?> (<?php echo esc_html( $total ); ?>)</a>
			<?php foreach ( get_categories( array( 'hide_empty' => true ) ) as $category ) : ?>
				<a href="<?php echo esc_url( get_category_link( $category ) ); ?>" class="home-filter"><?php echo esc_html( $category->name ); ?> (<?php echo esc_html( $category->count ); ?>)</a>
			<?php endforeach; ?>
		</nav>

		<details class="news-tag-filter">
			<summary><?php esc_html_e( 'Browse by tag', 'ugm-ai-coe' ); ?></summary>
			<div class="news-tag-groups">
				<?php foreach ( array( 'sdg' => __( 'SDGs', 'ugm-ai-coe' ), 'ai_domain' => __( 'AI domain', 'ugm-ai-coe' ), 'technology' => __( 'Technology', 'ugm-ai-coe' ) ) as $taxonomy => $label ) : ?>
					<?php $terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true, 'number' => 30 ) ); ?>
					<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
						<section>
							<h2><?php echo esc_html( $label ); ?></h2>
							<ul>
								<?php foreach ( $terms as $term ) : ?>
									<li><a class="tag-chip is-<?php echo esc_attr( 'ai_domain' === $taxonomy ? 'domain' : ( 'technology' === $taxonomy ? 'tech' : 'sdg' ) ); ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?> (<?php echo esc_html( $term->count ); ?>)</a></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</details>

		<p class="news-count" aria-live="polite"><?php echo esc_html( $notes_label ); ?></p>

		<?php if ( $news->have_posts() ) : ?>
			<ul class="news-grid">
				<?php while ( $news->have_posts() ) : $news->the_post(); ?>
					<li><?php get_template_part( 'template-parts/news-card' ); ?></li>
				<?php endwhile; ?>
			</ul>
			<div class="news-pagination">
				<?php
				echo wp_kses_post( paginate_links( array(
					'total'     => $news->max_num_pages,
					'current'   => $paged,
					'prev_text' => '←',
					'next_text' => '→',
				) ) );
				?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No news yet.', 'ugm-ai-coe' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
