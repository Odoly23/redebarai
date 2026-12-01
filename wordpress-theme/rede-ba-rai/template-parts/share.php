<?php
/**
 * Butaun fahe. $args: url, title.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
$u = isset( $args['url'] ) ? $args['url'] : home_url( '/' );
$t = isset( $args['title'] ) ? $args['title'] : get_bloginfo( 'name' );
?>
<div class="rbr-share" role="group" aria-label="Fahe">
	<span class="rbr-share__label" data-i18n="share">Fahe:</span>
	<a class="rbr-share__btn rbr-share__btn--fb" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $u ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i><span class="d-none d-sm-inline">Facebook</span></a>
	<a class="rbr-share__btn rbr-share__btn--wa" href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . rawurlencode( $t . ' ' . $u ) ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp" aria-hidden="true"></i><span class="d-none d-sm-inline">WhatsApp</span></a>
	<button type="button" class="rbr-share__btn" data-copy-link="<?php echo esc_attr( $u ); ?>"><i class="bi bi-link-45deg" aria-hidden="true"></i><span data-i18n="copy_link">Kopia link</span></button>
</div>
