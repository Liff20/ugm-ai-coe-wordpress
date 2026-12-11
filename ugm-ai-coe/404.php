<?php
/**
 * 404.
 *
 * @package UGM_AI_CoE
 */

get_header();
?>
<section class="page-hero">
	<div class="wrap">
		<p class="kicker">404</p>
		<h1><?php esc_html_e( 'That page is not here.', 'ugm-ai-coe' ); ?></h1>
		<p><?php esc_html_e( 'Try the news archive or go back to the homepage.', 'ugm-ai-coe' ); ?></p>
		<div class="hero-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'ugm-ai-coe' ); ?></a>
			<a class="text-link" href="<?php echo esc_url( ugm_page_url( 'news' ) ); ?>"><?php esc_html_e( 'News', 'ugm-ai-coe' ); ?></a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
