<?php
/**
 * Related news and programme notes for the expertise rings.
 *
 * @package UGM_AI_CoE
 */

$method_ids = get_posts( ugm_expertise_query_args( 'method', 4 ) );
$domain_ids = get_posts( ugm_expertise_query_args( 'domain', 5 ) );
$post_ids   = array_values( array_unique( array_merge( $method_ids, $domain_ids ) ) );

if ( empty( $post_ids ) ) {
	return;
}

$posts = get_posts( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'post__in'       => $post_ids,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'posts_per_page' => 9,
) );

if ( empty( $posts ) ) {
	return;
}

$areas_by_slug = array();
foreach ( ugm_expertise_areas() as $area ) {
	$areas_by_slug[ $area['slug'] ] = $area;
}

$program_tags = array(
	'ai4d'   => 'AI4Development',
	'aitf'   => 'AI Talent Factory',
	'inaitc' => 'INAITC UGM',
	'telkom' => 'UGM AI – Telkom',
);

$cards = array();
foreach ( $posts as $post ) {
	$slugs = ugm_expertise_post_areas( $post->ID );
	if ( empty( $slugs ) ) {
		continue;
	}

	$card_areas = array();
	$rings      = array();
	foreach ( $slugs as $slug ) {
		if ( ! isset( $areas_by_slug[ $slug ] ) ) {
			continue;
		}
		$card_areas[] = $areas_by_slug[ $slug ];
		$rings[]      = $areas_by_slug[ $slug ]['ring'];
	}

	$programs = array();
	foreach ( $program_tags as $tag => $label ) {
		if ( has_tag( $tag, $post->ID ) ) {
			$programs[] = $label;
		}
	}

	$cards[] = array(
		'post'     => $post,
		'areas'    => $card_areas,
		'rings'    => array_values( array_unique( $rings ) ),
		'programs' => $programs,
	);
}

if ( empty( $cards ) ) {
	return;
}
?>
<section class="expertise-news" aria-labelledby="expertise-news-title">
	<div class="wrap">
		<div class="expertise-news-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'In practice', 'ugm-ai-coe' ); ?></p>
				<h2 id="expertise-news-title"><?php esc_html_e( 'Related news &', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'programmes.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<div class="expertise-news-side">
				<p><?php esc_html_e( 'News and programme notes linked to the six core methods and six application domains.', 'ugm-ai-coe' ); ?></p>
				<div class="expertise-news-filters" role="group" aria-label="<?php esc_attr_e( 'Filter related content', 'ugm-ai-coe' ); ?>">
					<button type="button" class="is-active" data-expertise-news-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'ugm-ai-coe' ); ?></button>
					<button type="button" data-expertise-news-filter="method" aria-pressed="false"><?php esc_html_e( 'Core methods', 'ugm-ai-coe' ); ?></button>
					<button type="button" data-expertise-news-filter="domain" aria-pressed="false"><?php esc_html_e( 'Application domains', 'ugm-ai-coe' ); ?></button>
				</div>
			</div>
		</div>

		<ul class="expertise-news-grid">
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$post    = $card['post'];
				$rings   = implode( ' ', $card['rings'] );
				?>
				<li class="expertise-news-item" data-rings="<?php echo esc_attr( $rings ); ?>">
					<article class="expertise-news-card">
						<a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="expertise-news-media" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail( $post ) ) : ?>
								<?php echo get_the_post_thumbnail( $post, 'ugm-news-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php else : ?>
								<span class="news-card-fallback">UGM AI</span>
							<?php endif; ?>
						</a>
						<div class="expertise-news-body">
							<p class="expertise-news-meta"><?php echo esc_html( get_the_date( 'M j, Y', $post ) ); ?></p>
							<h3><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
							<ul class="expertise-news-chips" aria-label="<?php esc_attr_e( 'Related expertise', 'ugm-ai-coe' ); ?>">
								<?php foreach ( array_slice( $card['areas'], 0, 2 ) as $area ) : ?>
									<li class="is-<?php echo esc_attr( $area['ring'] ); ?>">
										<span class="expertise-news-dot" aria-hidden="true"></span>
										<?php echo esc_html( $area['name'] ); ?>
									</li>
								<?php endforeach; ?>
								<?php if ( count( $card['areas'] ) > 2 ) : ?>
									<li class="is-more">+<?php echo esc_html( count( $card['areas'] ) - 2 ); ?></li>
								<?php endif; ?>
							</ul>
							<?php if ( $card['programs'] ) : ?>
								<ul class="expertise-news-programs" aria-label="<?php esc_attr_e( 'Programmes', 'ugm-ai-coe' ); ?>">
									<?php foreach ( array_slice( $card['programs'], 0, 2 ) as $program ) : ?>
										<li><?php echo esc_html( $program ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>

		<p class="expertise-news-empty" data-expertise-news-empty hidden><?php esc_html_e( 'No news in this category yet.', 'ugm-ai-coe' ); ?></p>
	</div>
</section>
