<?php
/**
 * Site footer with the digital Tugu Yogyakarta visual.
 *
 * @package UGM_AI_CoE
 */
?>
</main>
<footer class="footer">
	<div class="wrap">
		<div class="footer-top">
			<div class="footer-tugu" data-tugu-footer aria-hidden="true">
				<span class="footer-tugu-orbit footer-tugu-orbit-1"></span>
				<span class="footer-tugu-orbit footer-tugu-orbit-2"></span>
				<canvas class="footer-tugu-canvas" data-tugu-canvas></canvas>
				<svg class="footer-tugu-fallback" viewBox="0 0 240 340" role="presentation" focusable="false">
					<defs>
						<linearGradient id="tugu-body" x1="0" y1="0" x2="1" y2="1">
							<stop offset="0" stop-color="#EAF3FF"></stop>
							<stop offset="0.65" stop-color="#9CC9E8"></stop>
							<stop offset="1" stop-color="#287BFF"></stop>
						</linearGradient>
						<linearGradient id="tugu-gold" x1="0" y1="0" x2="1" y2="1">
							<stop offset="0" stop-color="#F6D77A"></stop>
							<stop offset="1" stop-color="#E6B325"></stop>
						</linearGradient>
						<radialGradient id="tugu-glow" cx="50%" cy="50%" r="50%">
							<stop offset="0" stop-color="#43D9FF" stop-opacity="0.55"></stop>
							<stop offset="1" stop-color="#43D9FF" stop-opacity="0"></stop>
						</radialGradient>
					</defs>
					<ellipse cx="120" cy="322" rx="104" ry="20" fill="url(#tugu-glow)"></ellipse>
					<g fill="none" stroke="#43D9FF" stroke-opacity="0.35">
						<ellipse cx="120" cy="322" rx="78" ry="13"></ellipse>
						<ellipse cx="120" cy="322" rx="100" ry="18" stroke-opacity="0.2"></ellipse>
					</g>
					<g fill="url(#tugu-body)" stroke="#EAF3FF" stroke-opacity="0.65" stroke-width="1">
						<rect x="52" y="308" width="136" height="12" rx="2"></rect>
						<rect x="66" y="292" width="108" height="18" rx="2"></rect>
						<rect x="86" y="270" width="68" height="24" rx="2"></rect>
						<path d="M84 270 L101 154 L139 154 L156 270 Z" fill-opacity="0.92"></path>
						<rect x="94" y="145" width="52" height="11" rx="2"></rect>
						<rect x="98" y="132" width="10" height="15"></rect>
						<rect x="115" y="132" width="10" height="15"></rect>
						<rect x="132" y="132" width="10" height="15"></rect>
						<path d="M90 124 L120 94 L150 124 Z" fill-opacity="0.9"></path>
					</g>
					<g fill="url(#tugu-gold)" stroke="#F6D77A" stroke-width="1">
						<rect x="84" y="268" width="72" height="6" rx="2"></rect>
						<rect x="96" y="151" width="48" height="5" rx="2"></rect>
						<rect x="108" y="77" width="24" height="4" rx="1"></rect>
						<path d="M112 94 L120 78 L128 94 Z"></path>
						<rect x="117" y="52" width="6" height="26" rx="2"></rect>
						<circle cx="120" cy="48" r="5"></circle>
					</g>
				</svg>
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
