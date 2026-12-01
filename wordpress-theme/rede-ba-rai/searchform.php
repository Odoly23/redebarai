<?php
/**
 * Formuláriu buska.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
$rbr_sid = wp_unique_id( 'rbr-s-' );
?>
<form role="search" method="get" class="rbr-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $rbr_sid ); ?>">Buka</label>
	<input type="search" id="<?php echo esc_attr( $rbr_sid ); ?>" class="form-control" placeholder="Buka atividade, notísia, dokumentu…" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="btn rbr-btn-accent" aria-label="Buka"><i class="bi bi-search" aria-hidden="true"></i></button>
</form>
