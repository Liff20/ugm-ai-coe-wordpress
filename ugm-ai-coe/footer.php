<?php
/**
 * Site footer with the digital Tugu Yogyakarta visual.
 *
 * @package UGM_AI_CoE
 */
?>
</main>
<footer class="footer">
	<canvas class="footer-orbits" data-footer-orbits aria-hidden="true"></canvas>
	<div class="wrap">
		<div class="footer-top">
			<div class="footer-tugu" data-tugu-footer data-tugu-src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer-tugu.png?v=' . ( file_exists( get_template_directory() . '/assets/images/footer-tugu.png' ) ? filemtime( get_template_directory() . '/assets/images/footer-tugu.png' ) : UGM_THEME_VERSION ) ); ?>" aria-hidden="true">
				<img class="footer-tugu-static" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer-tugu.png?v=' . ( file_exists( get_template_directory() . '/assets/images/footer-tugu.png' ) ? filemtime( get_template_directory() . '/assets/images/footer-tugu.png' ) : UGM_THEME_VERSION ) ); ?>" alt="" loading="lazy" decoding="async" />
			</div>

			<div class="footer-brand-block">
				<p class="footer-wordmark"><span>UGM</span> AI CoE</p>
				<p class="footer-brand"><?php echo esc_html( apply_filters( 'ugm_footer_brand', 'UGM AI Center of Excellence' ) ); ?></p>
				<address class="footer-address">
					<?php echo esc_html( ugm_mod( 'footer_address' ) ); ?><br />
					<a href="mailto:<?php echo esc_attr( ugm_mod( 'footer_email' ) ); ?>"><?php echo esc_html( ugm_mod( 'footer_email' ) ); ?></a>
				</address>
			</div>

			<div class="footer-navs">
				<div>
					<h2><?php esc_html_e( 'About', 'ugm-ai-coe' ); ?></h2>
					<?php ugm_footer_menu( 'footer-about', array(
						'Profile'            => 'about',
						'Board & committee'  => 'board-working-committee',
						'Partners'           => 'collaboration',
					) ); ?>
				</div>

				<div>
					<h2><?php esc_html_e( 'Programs', 'ugm-ai-coe' ); ?></h2>
					<?php ugm_footer_menu( 'footer-programs', array(
						'All programs'      => 'programs',
						'AI4Development'    => '#ai4d',
						'AI Talent Factory' => '#aitf',
						'INAITC UGM'        => '#inaitc',
						'UGM AI – Telkom'   => '#telkom',
					) ); ?>
				</div>

				<div>
					<h2><?php esc_html_e( 'Explore', 'ugm-ai-coe' ); ?></h2>
					<?php ugm_footer_menu( 'footer-explore', array(
						'News'                  => 'news',
						'Research'              => 'research',
						'Academics'             => 'academics',
						'Regulation & policy'   => 'regulation',
					) ); ?>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Universitas Gadjah Mada</p>
			<nav aria-label="Universitas Gadjah Mada" class="footer-ugm">
				<a href="https://ugm.ac.id" rel="noreferrer">UGM</a>
				<a href="https://dashboard.ugm.ac.id/" rel="noreferrer">SDGs</a>
				<a href="https://search.ugm.ac.id/" rel="noreferrer">UGM Digital Services</a>
			</nav>
			<p>
				<a href="<?php echo esc_url( ugm_page_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Privacy', 'ugm-ai-coe' ); ?></a>
				· <a href="<?php echo esc_url( ugm_page_url( 'terms' ) ); ?>"><?php esc_html_e( 'Terms', 'ugm-ai-coe' ); ?></a>
			</p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
