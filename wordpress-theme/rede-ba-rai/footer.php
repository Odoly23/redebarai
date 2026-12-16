<?php
/**
 * Footer + butaun fila ba leten + bottom bar + modal kazu + lightbox.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;
$rbr_mail = antispambot( rbr_opt( 'email' ) );
?>
</main>

<footer class="rbr-footer">
	<div class="rbr-footer__border" aria-hidden="true"></div>
	<div class="container">
		<div class="row g-4 g-lg-5">
			<div class="col-lg-4">
				<a class="rbr-footer__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( rbr_img( 'logo-rbr-96.png' ) ); ?>" alt="" width="52" height="52">
					<span>Rede ba Rai<small>Land Network Timor-Leste</small></span>
				</a>
				<p class="rbr-footer__about" data-i18n="footer_about">Rede advokasia nasionál ho organizasaun sosiedade sivíl 24 ne'ebé servisu ba direitu rai, direitu hela fatin no justisa sosiál iha Timor-Leste, dezde 12 Marsu 2001.</p>
				<?php if ( rbr_socials() ) : ?>
					<div class="rbr-social rbr-social--dark">
						<?php foreach ( rbr_socials() as $s ) : ?><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i></a><?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="col-sm-6 col-lg-4">
				<h2 class="rbr-footer__h" data-i18n="quick_links">Link lalais</h2>
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1, 'menu_class' => 'rbr-footer__links rbr-footer__links--2col' ) ); ?>
				<?php else : ?>
					<ul class="rbr-footer__links rbr-footer__links--2col">
						<li><a href="<?php echo esc_url( rbr_anchor( 'kona-ba-ami' ) ); ?>" data-i18n="nav_about">Kona-ba Ami</a></li>
						<li><a href="<?php echo esc_url( rbr_anchor( 'membru' ) ); ?>" data-i18n="nav_members">Membru</a></li>
						<li><a href="<?php echo esc_url( rbr_anchor( 'programa' ) ); ?>" data-i18n="nav_programs">Programa</a></li>
						<li><a href="<?php echo esc_url( rbr_anchor( 'notisia' ) ); ?>" data-i18n="nav_news">Notísia</a></li>
						<li><a href="<?php echo esc_url( rbr_anchor( 'publikasaun' ) ); ?>" data-i18n="nav_publications">Publikasaun</a></li>
						<li><a href="<?php echo esc_url( rbr_anchor( 'parseiru' ) ); ?>" data-i18n="nav_partners">Parseiru &amp; Doadór</a></li>
						<li><a href="<?php echo esc_url( rbr_anchor( 'kontaktu' ) ); ?>" data-i18n="nav_contact">Kontaktu</a></li>
					</ul>
				<?php endif; ?>
				<h2 class="rbr-footer__h mt-4" data-i18n="footer_inst">Instituisaun</h2>
				<ul class="rbr-footer__links rbr-footer__links--2col">
					<?php foreach ( rbr_data( 'external_links' ) as $l ) : ?>
						<li><a href="<?php echo esc_url( $l[1] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $l[0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="col-sm-6 col-lg-4">
				<h2 class="rbr-footer__h" data-i18n="nav_contact">Kontaktu</h2>
				<address class="rbr-footer__contact">
					<?php echo nl2br( esc_html( rbr_opt( 'address' ) ) ); ?><br>
					<a href="mailto:<?php echo esc_attr( $rbr_mail ); ?>"><?php echo esc_html( $rbr_mail ); ?></a><br>
					<a href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> +670 <?php echo esc_html( rbr_opt( 'whatsapp_1' ) ); ?></a>
				</address>
				<ul class="rbr-footer__slogans">
					<?php foreach ( rbr_data( 'slogans' ) as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
	<div class="rbr-footer__bottom">
		<div class="container"><p class="mb-0">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Rede ba Rai — Land Network Timor-Leste. <span data-i18n="rights">Direitu hotu rezervadu.</span></p></div>
	</div>
</footer>

<a href="#konteudu" class="rbr-totop" data-totop aria-label="Fila ba leten"><i class="bi bi-arrow-up" aria-hidden="true"></i></a>
<?php
get_template_part( 'template-parts/bottom-bar' );
get_template_part( 'template-parts/case-modal' );
get_template_part( 'template-parts/lightbox' );
?>
<div class="rbr-toast" role="status" aria-live="polite" data-toast hidden></div>
<?php wp_footer(); ?>
</body>
</html>
