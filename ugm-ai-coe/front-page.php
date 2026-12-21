<?php
/**
 * Front page.
 *
 * @package UGM_AI_CoE
 */

get_header();
$focus_areas = ugm_focus_areas();
$programs    = ugm_programs();
$steps       = ugm_process_steps();
$news_query  = new WP_Query( array(
	'posts_per_page'      => 4,
	'ignore_sticky_posts' => true,
	'post_status'         => 'publish',
) );
$gallery_query = new WP_Query( array(
	'posts_per_page'      => 4,
	'ignore_sticky_posts' => true,
	'post_status'         => 'publish',
	'meta_key'            => '_thumbnail_id',
) );
?>

<section class="home-hero">
	<div class="home-hero-washes" aria-hidden="true">
		<span class="hero-wash is-a"></span>
		<span class="hero-wash is-b"></span>
		<span class="hero-wash is-c"></span>
	</div>
	<canvas class="hero-field" aria-hidden="true"></canvas>
	<div class="wrap home-hero-inner">
		<div class="home-hero-main">
			<p class="home-eyebrow"><?php echo esc_html( ugm_mod( 'hero_eyebrow' ) ); ?></p>
			<h1>
				<span><?php echo esc_html( ugm_mod( 'hero_lead' ) ); ?></span>
				<span class="accent"><?php echo esc_html( ugm_mod( 'hero_accent' ) ); ?></span>
			</h1>
			<p class="home-hero-sub"><?php echo esc_html( ugm_mod( 'hero_sub' ) ); ?></p>
			<div class="home-actions">
				<a href="<?php echo esc_url( ugm_page_url( ltrim( wp_parse_url( ugm_mod( 'hero_primary_url' ), PHP_URL_PATH ), '/' ) ) ); ?>" class="btn btn-primary">
					<?php echo esc_html( ugm_mod( 'hero_primary' ) ); ?> <span aria-hidden="true">→</span>
				</a>
				<a href="<?php echo esc_url( ugm_page_url( ltrim( wp_parse_url( ugm_mod( 'hero_secondary_url' ), PHP_URL_PATH ), '/' ) ) ); ?>" class="home-text-link">
					<?php echo esc_html( ugm_mod( 'hero_secondary' ) ); ?> <span aria-hidden="true">↗</span>
				</a>
			</div>
		</div>

		<div class="home-hero-foot">
			<p><?php echo esc_html( ugm_mod( 'hero_foot' ) ); ?></p>
			<div class="home-pills" aria-label="<?php esc_attr_e( 'At a glance', 'ugm-ai-coe' ); ?>">
				<span><?php echo esc_html( count( $focus_areas ) ); ?> <?php esc_html_e( 'AI4 domains', 'ugm-ai-coe' ); ?></span>
				<span>12 <?php esc_html_e( 'expertise areas', 'ugm-ai-coe' ); ?></span>
			</div>
		</div>
	</div>
</section>

<section class="home-section" aria-labelledby="home-focus">
	<div class="wrap">
		<div class="home-section-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'What we work on', 'ugm-ai-coe' ); ?></p>
				<h2 id="home-focus"><?php esc_html_e( 'AI research for', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'real-world problems.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<p><?php esc_html_e( "Six focus areas mark where UGM's AI work lands. Each one is backed by faculty researchers, a partner network, and published results.", 'ugm-ai-coe' ); ?></p>
		</div>

		<ul class="home-focus-grid">
			<?php foreach ( $focus_areas as $area ) : ?>
				<li>
					<a href="<?php echo esc_url( ugm_page_url( 'research/' . $area['slug'] ) ); ?>" class="home-focus-card">
						<span class="home-focus-icon"><?php echo ugm_expertise_icon( $area['slug'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="home-focus-arrow" aria-hidden="true">↗</span>
						<h3><?php echo esc_html( $area['name'] ); ?></h3>
						<p><?php echo esc_html( $area['summary'] ); ?></p>
						<span class="home-focus-link"><?php esc_html_e( 'Explore the area', 'ugm-ai-coe' ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="home-stats-band" aria-label="<?php esc_attr_e( 'The centre in numbers', 'ugm-ai-coe' ); ?>">
	<div class="wrap home-stats">
		<div>
			<strong><?php echo esc_html( wp_count_posts()->publish ); ?></strong>
			<span><?php echo esc_html( ugm_mod( 'stat_news' ) ); ?></span>
		</div>
		<div>
			<strong><?php echo esc_html( count( $focus_areas ) ); ?></strong>
			<span><?php echo esc_html( ugm_mod( 'stat_domains' ) ); ?></span>
		</div>
		<div>
			<strong>6</strong>
			<span><?php echo esc_html( ugm_mod( 'stat_centres' ) ); ?></span>
		</div>
		<div>
			<strong>12</strong>
			<span><?php echo esc_html( ugm_mod( 'stat_expertise' ) ); ?></span>
		</div>
	</div>
</section>

<section class="home-section" aria-labelledby="home-programs">
	<div class="wrap">
		<div class="home-section-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'Programs', 'ugm-ai-coe' ); ?></p>
				<h2 id="home-programs"><?php esc_html_e( 'Training and research', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'in the same place.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<p><?php esc_html_e( 'Programmes run with ministries, industry, and UGM communities. Each one combines teaching, applied work, and a public record of what it produced.', 'ugm-ai-coe' ); ?></p>
		</div>

		<ul class="home-program-list">
			<?php foreach ( $programs as $program ) : ?>
				<li>
					<a href="<?php echo esc_url( ugm_program_url( $program['tag'] ) ); ?>" class="home-program">
						<span class="home-program-icon"><?php echo ugm_expertise_icon( $program['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="home-program-main">
							<span class="home-program-meta"><?php echo esc_html( $program['meta'] ); ?></span>
							<span class="home-program-title"><?php echo esc_html( $program['name'] ); ?></span>
							<span class="home-program-summary"><?php echo esc_html( $program['summary'] ); ?></span>
						</span>
						<span class="home-program-arrow" aria-hidden="true">↗</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="home-news" aria-labelledby="home-news-title">
	<div class="wrap">
		<div class="home-section-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'News', 'ugm-ai-coe' ); ?></p>
				<h2 id="home-news-title"><?php esc_html_e( 'Fresh from', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'the centre.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<div class="home-news-head-side">
				<p><?php esc_html_e( 'Research updates, programme notes, and stories from the faculties and partners we work with.', 'ugm-ai-coe' ); ?></p>
				<a href="<?php echo esc_url( ugm_page_url( 'news' ) ); ?>" class="home-text-link"><?php esc_html_e( 'All news', 'ugm-ai-coe' ); ?> <span aria-hidden="true">→</span></a>
			</div>
		</div>

		<ul class="home-news-filters" aria-label="<?php esc_attr_e( 'News categories', 'ugm-ai-coe' ); ?>">
			<li><a href="<?php echo esc_url( ugm_page_url( 'news' ) ); ?>" class="home-filter"><?php esc_html_e( 'All', 'ugm-ai-coe' ); ?></a></li>
			<?php foreach ( get_categories( array( 'number' => 6, 'hide_empty' => true ) ) as $category ) : ?>
				<li><a href="<?php echo esc_url( get_category_link( $category ) ); ?>" class="home-filter"><?php echo esc_html( $category->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>

		<?php if ( $news_query->have_posts() ) : ?>
			<?php $index = 0; $grid_open = false; ?>
			<?php while ( $news_query->have_posts() ) : $news_query->the_post(); ?>
				<?php if ( 0 === $index ) : ?>
					<div class="home-news-lead">
						<?php get_template_part( 'template-parts/news-card', null, array( 'featured' => true ) ); ?>
					</div>
				<?php else : ?>
					<?php if ( ! $grid_open ) : ?><ul class="home-news-grid"><?php $grid_open = true; ?><?php endif; ?>
					<li><?php get_template_part( 'template-parts/news-card' ); ?></li>
				<?php endif; ?>
				<?php $index++; ?>
			<?php endwhile; ?>
			<?php if ( $grid_open ) : ?></ul><?php endif; ?>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</div>
</section>

<section class="home-section" aria-labelledby="home-gallery">
	<div class="wrap">
		<div class="home-section-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'Moments', 'ugm-ai-coe' ); ?></p>
				<h2 id="home-gallery"><?php esc_html_e( 'From the work', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'itself.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<p><?php esc_html_e( "Workshops, field visits, launches, and the people behind the programmes, drawn from the centre's news archive.", 'ugm-ai-coe' ); ?></p>
		</div>

		<?php if ( $gallery_query->have_posts() ) : ?>
			<ul class="home-gallery">
				<?php $gallery_index = 0; ?>
				<?php while ( $gallery_query->have_posts() ) : $gallery_query->the_post(); ?>
					<li class="<?php echo 0 === $gallery_index ? 'is-large' : ''; ?>">
						<a href="<?php the_permalink(); ?>" class="home-gallery-item">
							<?php the_post_thumbnail( 'large' ); ?>
							<span class="home-gallery-tag"><?php $cat = ugm_primary_category(); echo $cat ? esc_html( $cat->name ) : esc_html__( 'From the archive', 'ugm-ai-coe' ); ?></span>
							<span class="home-gallery-title"><?php the_title(); ?></span>
						</a>
					</li>
					<?php $gallery_index++; ?>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</ul>
		<?php endif; ?>
	</div>
</section>

<section class="home-section home-process" aria-labelledby="home-process">
	<div class="wrap">
		<div class="home-section-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'How it works', 'ugm-ai-coe' ); ?></p>
				<h2 id="home-process"><?php esc_html_e( 'From first question', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'to real use.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<p><?php esc_html_e( 'A collaboration runs in four steps, from the first conversation to a system the partner team can run with confidence.', 'ugm-ai-coe' ); ?></p>
		</div>

		<ol class="home-steps">
			<?php foreach ( $steps as $step ) : ?>
				<li class="home-step">
					<span class="home-step-number"><?php echo esc_html( $step['number'] ); ?></span>
					<span class="home-step-dot" aria-hidden="true"></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo esc_html( $step['body'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="home-section" aria-labelledby="home-partners">
	<div class="wrap home-partners">
		<div>
			<p class="kicker"><?php esc_html_e( 'Partners', 'ugm-ai-coe' ); ?></p>
			<h2 id="home-partners"><?php esc_html_e( 'Built', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'together.', 'ugm-ai-coe' ); ?></span></h2>
			<p><?php esc_html_e( 'Joint programmes, shared laboratories, and training cohorts run with ministries, companies, and UGM communities.', 'ugm-ai-coe' ); ?></p>
		</div>
		<ul>
			<?php foreach ( ugm_partner_names() as $partner ) : ?>
				<?php $logo = ugm_partner_logo( $partner ); ?>
				<li class="partner-item<?php echo $logo ? '' : ' no-logo'; ?>">
					<?php if ( $logo ) : ?>
						<?php
						$logo_file = get_template_directory() . '/assets/images/partners/' . $logo;
						$logo_ver  = file_exists( $logo_file ) ? filemtime( $logo_file ) : UGM_THEME_VERSION;
						?>
						<span class="partner-logo-box">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/partners/' . $logo . '?v=' . $logo_ver ); ?>" alt="<?php echo esc_attr( $partner ); ?>" loading="lazy" decoding="async" />
						</span>
					<?php endif; ?>
					<span class="partner-name"><?php echo esc_html( $partner ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="home-cta-wrap" aria-labelledby="home-cta">
	<div class="wrap">
		<div class="home-cta">
			<div class="home-cta-grid" aria-hidden="true"></div>
			<div>
				<p class="kicker"><?php esc_html_e( 'Work with the centre', 'ugm-ai-coe' ); ?></p>
				<h2 id="home-cta"><?php esc_html_e( "Let's build AI that", 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'serves Indonesia.', 'ugm-ai-coe' ); ?></span></h2>
				<p><?php esc_html_e( 'Bring a research question, a training cohort, or a public problem. The centre will route it to the right faculty and programme.', 'ugm-ai-coe' ); ?></p>
			</div>
			<div class="home-cta-actions">
				<a href="<?php echo esc_url( ugm_contact_url() ); ?>" class="btn btn-primary"><?php esc_html_e( 'Start a collaboration', 'ugm-ai-coe' ); ?> <span aria-hidden="true">→</span></a>
				<a href="https://research.ugm.ac.id" class="btn btn-outline" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Our Research Platform', 'ugm-ai-coe' ); ?> <span aria-hidden="true">↗</span></a>
				<a href="<?php echo esc_url( ugm_page_url( 'about' ) ); ?>" class="home-text-link"><?php esc_html_e( 'About the centre', 'ugm-ai-coe' ); ?> <span aria-hidden="true">↗</span></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
