<?php
/**
 * Collaboration page: partner list from the homepage Customizer setting.
 *
 * @package UGM_AI_CoE
 */

get_header();
$partners = ugm_partner_names();
?>
<section class="page-hero partners-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'Collaboration', 'ugm-ai-coe' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p><?php esc_html_e( 'Joint programmes, shared laboratories, and training cohorts run with ministries, companies, and UGM communities.', 'ugm-ai-coe' ); ?></p>
	</div>
</section>

<section class="partners-directory">
	<div class="wrap">
		<?php if ( $partners ) : ?>
			<ul class="partners-directory-grid">
				<?php foreach ( $partners as $partner ) : ?>
					<?php
					$logo      = ugm_partner_logo( $partner );
					$logo_file = $logo ? get_template_directory() . '/assets/images/partners/' . $logo : '';
					$logo_ver  = $logo_file && file_exists( $logo_file ) ? filemtime( $logo_file ) : UGM_THEME_VERSION;
					?>
					<li class="partner-item">
						<?php if ( $logo ) : ?>
							<span class="partner-logo-box">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/partners/' . $logo . '?v=' . $logo_ver ); ?>" alt="<?php echo esc_attr( $partner ); ?>" loading="lazy" decoding="async" />
							</span>
						<?php endif; ?>
						<span class="partner-name"><?php echo esc_html( $partner ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p><?php esc_html_e( 'Partner information will be added here.', 'ugm-ai-coe' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
