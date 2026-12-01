<?php
/**
 * Bar asaun ponsel (d-md-none fixed-bottom).
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
?>
<nav class="rbr-bottombar d-md-none fixed-bottom" aria-label="Pintasan">
	<a href="<?php echo esc_url( rbr_anchor( 'uma' ) ); ?>"><i class="bi bi-house-door" aria-hidden="true"></i><span data-i18n="bb_home">Uma</span></a>
	<a href="<?php echo esc_url( rbr_anchor( 'atividade' ) ); ?>"><i class="bi bi-camera" aria-hidden="true"></i><span data-i18n="bb_activities">Atividade</span></a>
	<a href="<?php echo esc_url( rbr_anchor( 'publikasaun' ) ); ?>"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><span data-i18n="bb_publications">Publikasaun</span></a>
	<button type="button" class="rbr-bottombar__sos" data-bs-toggle="modal" data-bs-target="#rbrCaseModal"><i class="bi bi-megaphone-fill" aria-hidden="true"></i><span data-i18n="cta_case">Hato'o Kazu</span></button>
</nav>
