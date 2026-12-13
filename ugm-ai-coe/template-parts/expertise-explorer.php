<?php
/**
 * Two-ring expertise explorer.
 *
 * Port of the Next.js ExpertiseExplorer. The map is rendered in PHP; site.js
 * only swaps the active node and the detail panel.
 *
 * @package UGM_AI_CoE
 */

$areas   = ugm_expertise_areas();
$methods = array_values( array_filter( $areas, static fn( $area ) => 'method' === $area['ring'] ) );
$domains = array_values( array_filter( $areas, static fn( $area ) => 'domain' === $area['ring'] ) );

$points = array();
foreach ( $domains as $index => $area ) {
	$angle = deg2rad( -90 + ( $index * 360 ) / max( 1, count( $domains ) ) );
	$points[ $area['slug'] ] = array(
		'x' => 50 + 40 * cos( $angle ),
		'y' => 50 + 40 * sin( $angle ),
	);
}
foreach ( $methods as $index => $area ) {
	$angle = deg2rad( -60 + ( $index * 360 ) / max( 1, count( $methods ) ) );
	$points[ $area['slug'] ] = array(
		'x' => 50 + 22 * cos( $angle ),
		'y' => 50 + 22 * sin( $angle ),
	);
}

$active = $domains[0] ?? $areas[0];
$by_slug = array();
foreach ( $areas as $area ) {
	$by_slug[ $area['slug'] ] = $area;
}

/**
 * Keep internal links inside the WordPress pages that exist.
 */
function ugm_expertise_link( $href ) {
	if ( 0 === strpos( $href, 'http' ) ) {
		return $href;
	}
	if ( 0 === strpos( $href, '/research' ) ) {
		return ugm_page_url( 'research' );
	}
	if ( 0 === strpos( $href, '/programs' ) ) {
		return ugm_page_url( 'programs' );
	}
	if ( 0 === strpos( $href, '/academics' ) ) {
		return ugm_page_url( 'academics' );
	}
	if ( 0 === strpos( $href, '/regulation' ) ) {
		return ugm_page_url( 'regulation' );
	}
	return home_url( $href );
}
?>
<section class="expertise-explorer" aria-labelledby="expertise-map-title" data-expertise-explorer>
	<div class="wrap expertise-explorer-grid">
		<div class="expertise-map-card">
			<h2 id="expertise-map-title" class="visually-hidden"><?php esc_html_e( 'Map of twelve expertise areas', 'ugm-ai-coe' ); ?></h2>

			<div class="expertise-map" data-expertise-map>
				<div class="expertise-ring expertise-ring-outer" aria-hidden="true"></div>
				<div class="expertise-ring expertise-ring-inner" aria-hidden="true"></div>

				<div class="expertise-core" aria-hidden="true">
					<span class="expertise-core-mark">AI</span>
					<span class="expertise-core-label">UGM AI CoE</span>
				</div>

				<svg class="expertise-links" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" data-expertise-links></svg>

				<?php foreach ( $areas as $area ) : ?>
					<?php
					$point       = $points[ $area['slug'] ] ?? array( 'x' => 50, 'y' => 50 );
					$connections = $area['connected'] ?? array();
					$is_active   = $area['slug'] === $active['slug'];
					$label_class = $point['y'] > 60 ? 'label-above' : 'label-below';
					?>
					<button
						type="button"
						class="expertise-node is-<?php echo esc_attr( $area['ring'] ); ?> <?php echo $is_active ? 'is-active' : ''; ?> <?php echo esc_attr( $label_class ); ?>"
						style="left:<?php echo esc_attr( round( $point['x'], 3 ) ); ?>%;top:<?php echo esc_attr( round( $point['y'], 3 ) ); ?>%"
						data-expertise-node
						data-slug="<?php echo esc_attr( $area['slug'] ); ?>"
						data-name="<?php echo esc_attr( $area['name'] ); ?>"
						data-connections="<?php echo esc_attr( implode( ',', $connections ) ); ?>"
						data-x="<?php echo esc_attr( round( $point['x'], 3 ) ); ?>"
						data-y="<?php echo esc_attr( round( $point['y'], 3 ) ); ?>"
						aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>"
						aria-controls="expertise-panel-<?php echo esc_attr( $area['slug'] ); ?>"
						aria-label="<?php echo esc_attr( $area['name'] . ', ' . ( 'method' === $area['ring'] ? __( 'core method', 'ugm-ai-coe' ) : __( 'application domain', 'ugm-ai-coe' ) ) ); ?>"
					>
						<span class="expertise-node-dot"><?php echo ugm_expertise_icon( $area['slug'], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="expertise-node-label" aria-hidden="true"><?php echo esc_html( $area['name'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<p class="expertise-map-caption">
				<span><?php esc_html_e( 'Selected', 'ugm-ai-coe' ); ?></span>
				<strong data-expertise-caption><?php echo esc_html( $active['name'] ); ?></strong>
			</p>

			<ul class="expertise-legend">
				<li><span class="expertise-legend-dot is-method" aria-hidden="true"></span><?php esc_html_e( 'Inner ring: core methods', 'ugm-ai-coe' ); ?></li>
				<li><span class="expertise-legend-dot is-domain" aria-hidden="true"></span><?php esc_html_e( 'Outer ring: application domains', 'ugm-ai-coe' ); ?></li>
			</ul>
		</div>

		<div class="expertise-details">
			<?php foreach ( $areas as $area ) : ?>
				<?php
				$is_active = $area['slug'] === $active['slug'];
				$connections = $area['connected'] ?? array();
				$related     = $area['related'] ?? array();
				?>
				<article
					class="expertise-detail"
					id="expertise-panel-<?php echo esc_attr( $area['slug'] ); ?>"
					data-expertise-panel="<?php echo esc_attr( $area['slug'] ); ?>"
					<?php echo $is_active ? '' : 'hidden'; ?>
				>
					<p class="expertise-detail-kicker"><?php echo 'method' === $area['ring'] ? esc_html__( 'Core method', 'ugm-ai-coe' ) : esc_html__( 'Application domain', 'ugm-ai-coe' ); ?></p>
					<h2><?php echo esc_html( $area['name'] ); ?></h2>
					<p class="expertise-detail-summary"><?php echo esc_html( $area['summary'] ); ?></p>

					<div class="expertise-detail-pair">
						<div>
							<h3><?php esc_html_e( 'What it covers', 'ugm-ai-coe' ); ?></h3>
							<ul class="expertise-covers">
								<?php foreach ( (array) ( $area['covers'] ?? array() ) as $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div>
							<h3><?php esc_html_e( 'Common applications', 'ugm-ai-coe' ); ?></h3>
							<ul class="expertise-chips">
								<?php foreach ( (array) ( $area['apps'] ?? array() ) as $item ) : ?>
									<li><span class="expertise-chip"><?php echo esc_html( $item ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>

					<div class="expertise-detail-block">
						<h3><?php esc_html_e( 'Connected expertise', 'ugm-ai-coe' ); ?></h3>
						<ul class="expertise-connected">
							<?php foreach ( $connections as $slug ) : ?>
								<?php if ( isset( $by_slug[ $slug ] ) ) : ?>
									<li>
										<button type="button" class="expertise-connected-btn" data-expertise-target="<?php echo esc_attr( $slug ); ?>">
											<?php echo ugm_expertise_icon( $slug, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<?php echo esc_html( $by_slug[ $slug ]['name'] ); ?>
										</button>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</div>

					<?php if ( $related ) : ?>
						<div class="expertise-detail-block">
							<h3><?php esc_html_e( 'Where it is used', 'ugm-ai-coe' ); ?></h3>
							<ul class="expertise-related">
								<?php foreach ( $related as $item ) : ?>
									<li>
										<a href="<?php echo esc_url( ugm_expertise_link( $item['href'] ) ); ?>"<?php echo ! empty( $item['external'] ) ? ' target="_blank" rel="noreferrer"' : ''; ?>>
											<span><?php echo esc_html( $item['label'] ); ?></span>
											<span aria-hidden="true"><?php echo ! empty( $item['external'] ) ? '↗' : '→'; ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="expertise-index" aria-labelledby="expertise-index-title">
	<div class="wrap">
		<div class="expertise-index-head">
			<div>
				<p class="kicker"><?php esc_html_e( 'The full map', 'ugm-ai-coe' ); ?></p>
				<h2 id="expertise-index-title" class="section-title"><?php esc_html_e( 'Twelve areas,', 'ugm-ai-coe' ); ?> <span class="accent"><?php esc_html_e( 'one centre.', 'ugm-ai-coe' ); ?></span></h2>
			</div>
			<p><?php esc_html_e( 'Six methods and six application domains. Pick any card to open it on the map above.', 'ugm-ai-coe' ); ?></p>
		</div>

		<ul class="expertise-cards">
			<?php foreach ( $areas as $area ) : ?>
				<?php $point = $points[ $area['slug'] ] ?? array(); ?>
				<li class="expertise-card" data-ring="<?php echo esc_attr( $area['ring'] ); ?>">
					<button type="button" class="expertise-card-hit" data-expertise-open="<?php echo esc_attr( $area['slug'] ); ?>" aria-label="<?php echo esc_attr( $area['name'] . '. ' . __( 'Show on the map.', 'ugm-ai-coe' ) ); ?>"></button>
					<div class="expertise-card-inner" aria-hidden="true">
						<div class="expertise-card-top">
							<span class="expertise-card-icon"><?php echo ugm_expertise_icon( $area['slug'], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="expertise-badge is-<?php echo esc_attr( $area['ring'] ); ?>"><?php echo 'method' === $area['ring'] ? esc_html__( 'Method', 'ugm-ai-coe' ) : esc_html__( 'Domain', 'ugm-ai-coe' ); ?></span>
							<span class="expertise-card-arrow">↗</span>
						</div>
						<h3><?php echo esc_html( $area['name'] ); ?></h3>
						<p><?php echo esc_html( $area['summary'] ); ?></p>
						<ul class="expertise-chips">
							<?php foreach ( (array) $area['apps'] as $app ) : ?>
								<li><span class="expertise-chip"><?php echo esc_html( $app ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
