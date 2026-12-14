<?php
/**
 * Contact page: keep the page hero and surface the centre email first.
 *
 * @package UGM_AI_CoE
 */

get_header();
while ( have_posts() ) :
	the_post();
	$email = ugm_mod( 'footer_email' );
	?>
	<section class="page-hero contact-hero">
		<div class="wrap">
			<p class="kicker"><?php esc_html_e( 'Contact', 'ugm-ai-coe' ); ?></p>
			<h1><?php the_title(); ?></h1>

			<?php if ( $email ) : ?>
				<a class="contact-email" href="mailto:<?php echo esc_attr( $email ); ?>">
					<span class="contact-email-icon" aria-hidden="true">
						<svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
							<rect x="3" y="5" width="18" height="14" rx="2"></rect>
							<path d="m3 7 9 6 9-6"></path>
						</svg>
					</span>
					<span class="contact-email-copy">
						<span class="contact-email-label"><?php esc_html_e( 'Email', 'ugm-ai-coe' ); ?></span>
						<span class="contact-email-address"><?php echo esc_html( $email ); ?></span>
					</span>
					<span class="contact-email-arrow" aria-hidden="true">↗</span>
				</a>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="about-section">
			<div class="wrap about-grid">
				<article class="about-copy">
					<?php the_content(); ?>
				</article>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
