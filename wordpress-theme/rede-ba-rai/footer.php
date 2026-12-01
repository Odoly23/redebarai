<?php
/**
 * Footer + bottom bar + modal kazu + lightbox.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="rbr-footer">
	<div class="rbr-footer__border" aria-hidden="true"></div>
	<div class="container">
		<div class="row g-4 g-lg-5">
			<div class="col-lg-4">
				<a class="rbr-footer__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( rbr_img( 'logo-rbr-96.png' ) ); ?>" alt="" width="56" height="56">
					<span>Rede ba Rai<small>Land Network Timor-Leste</small></span>
				</a>
				<p class="rbr-footer__about" data-i18n="footer_about">Koligasaun sosiedade sivíl ba direitu rai no hela fatin iha Timor-Leste. Hari'i iha 12 Marsu 2001.</p>
				<ul class="rbr-footer__slogans">
					<?php foreach ( rbr_data( 'slogans' ) as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?>
				</ul>
			</div>
			<div class="col-6 col-lg-2 offset-lg-1">
				<h2 class="rbr-footer__h" data-i18n="footer_network">Rede</h2>
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1, 'menu_class' => 'rbr-footer__links' ) ); ?>
				<?php else : ?>
					<ul class="rbr-footer__links">
						<li><a href="<?php echo esc_url( home_url( '/#kona-ba-ami' ) ); ?>" data-i18n="nav_about">Kona-ba Ami</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#programa' ) ); ?>" data-i18n="nav_programs">Programa</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#membru' ) ); ?>" data-i18n="nav_members">Membru</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#atividade' ) ); ?>" data-i18n="nav_activities">Atividade</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#publikasaun' ) ); ?>" data-i18n="nav_publications">Publikasaun</a></li>
					</ul>
				<?php endif; ?>
			</div>
			<div class="col-6 col-lg-2">
				<h2 class="rbr-footer__h" data-i18n="footer_inst">Instituisaun</h2>
				<ul class="rbr-footer__links">
					<?php foreach ( rbr_data( 'external_links' ) as $l ) : ?>
						<li><a href="<?php echo esc_url( $l[1] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $l[0] ); ?> <i class="bi bi-box-arrow-up-right small" aria-hidden="true"></i></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="col-lg-3">
				<h2 class="rbr-footer__h" data-i18n="nav_secretariat">Sekretariadu</h2>
				<address class="rbr-footer__contact">
					<?php echo nl2br( esc_html( rbr_opt( 'address' ) ) ); ?><br>
					<a href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> +670 <?php echo esc_html( rbr_opt( 'whatsapp_1' ) ); ?></a><br>
					<a href="mailto:<?php echo esc_attr( antispambot( rbr_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( rbr_opt( 'email' ) ) ); ?></a>
				</address>
				<?php if ( rbr_socials() ) : ?>
					<div class="rbr-footer__social">
						<?php foreach ( rbr_socials() as $s ) : ?><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i></a><?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="rbr-footer__bottom">
			<p class="mb-0">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Rede ba Rai — Land Network Timor-Leste.</p>
			<a href="#konteudu" class="rbr-footer__top"><span data-i18n="back_top">Fila ba leten</span> <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
		</div>
	</div>
</footer>

<?php
get_template_part( 'template-parts/bottom-bar' );
get_template_part( 'template-parts/case-modal' );
get_template_part( 'template-parts/lightbox' );
?>
<div class="rbr-toast" role="status" aria-live="polite" data-toast hidden></div>
<?php wp_footer(); ?>
</body>
</html>
