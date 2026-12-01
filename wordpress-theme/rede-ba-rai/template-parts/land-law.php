<?php
/**
 * Kaixa Lei N.º 13/2017.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
$law = rbr_data( 'land_law' );
?>
<aside class="rbr-law">
	<p class="rbr-law__num"><?php echo esc_html( $law['number'] ); ?></p>
	<h3 class="rbr-law__title"><?php echo esc_html( $law['title_tet'] ); ?></h3>
	<p class="rbr-law__pt" lang="pt"><?php echo esc_html( $law['title_pt'] . ', ' . $law['date'] ); ?></p>
	<p data-i18n="law_p">Lei Rai ne'e define sé mak na'in ba rai liuhusi levantamentu kadastrál, rekoñese no atribui direitu propriedade iha kazu ne'ebé disputa ka la disputa, no regula kompensasaun bainhira iha direitu duplikadu.</p>
	<p data-i18n="law_p2">Rede ba Rai monitoriza implementasaun lei ne'e atu proteje ema kiak, feto no komunidade ne'ebé hela iha rai lisan.</p>
	<a class="btn rbr-btn-light w-100" href="<?php echo esc_url( $law['url'] ); ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> <span data-i18n="law_read">Lee lei (Tetum, PDF)</span></a>
</aside>
