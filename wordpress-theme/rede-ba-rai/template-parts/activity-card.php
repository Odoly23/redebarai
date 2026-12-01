<?php
/**
 * Kartaun atividade: kolajen foto (to'o 5) + info + fahe.
 * $args: post (WP_Post) KA fallback (array husi rbr_fallback_activities()).
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;

$fb = isset( $args['fallback'] ) ? $args['fallback'] : null;
if ( $fb ) {
	$title    = $fb['title'];
	$url      = home_url( '/#atividade' );
	$date     = $fb['date'];
	$iso      = '';
	$place    = $fb['place'];
	$cat      = $fb['category'];
	$impl     = $fb['implementers'];
	$summary  = $fb['findings'];
	$photos   = array();
	foreach ( $fb['photos'] as $p ) {
		$photos[] = array( 'src' => rbr_img( $p[0] ), 'thumb' => rbr_img( $p[0] ), 'caption' => $p[1] );
	}
	$group = 'act-' . sanitize_title( $title );
} else {
	$post_obj = $args['post'];
	$title    = get_the_title( $post_obj );
	$url      = get_permalink( $post_obj );
	$date     = get_the_date( 'd/m/Y', $post_obj );
	$iso      = get_the_date( 'Y-m-d', $post_obj );
	$place    = rbr_post_place( $post_obj );
	$c        = rbr_post_category( $post_obj );
	$cat      = $c ? $c->name : '';
	$impl     = get_post_meta( $post_obj->ID, 'rbr_implementador', true );
	$summary  = has_excerpt( $post_obj ) ? get_the_excerpt( $post_obj ) : rbr_plain( $post_obj->post_content, 45 );
	$photos   = rbr_post_photos( $post_obj, 5 );
	$group    = 'act-' . $post_obj->ID;
}
$n = count( $photos );
?>
<article class="rbr-act" data-aos="fade-up">
	<?php if ( $n ) : ?>
	<div class="rbr-act__collage rbr-act__collage--<?php echo (int) $n; ?>" data-lb-group="<?php echo esc_attr( $group ); ?>" data-lb-title="<?php echo esc_attr( $title ); ?>">
		<?php foreach ( $photos as $i => $p ) : ?>
			<button type="button" class="rbr-act__ph<?php echo 0 === $i ? ' rbr-act__ph--main' : ''; ?>" data-lb-src="<?php echo esc_url( $p['src'] ); ?>" data-lb-caption="<?php echo esc_attr( $p['caption'] ); ?>" aria-label="<?php echo esc_attr( $p['caption'] ? $p['caption'] : $title ); ?>">
				<img src="<?php echo esc_url( 0 === $i ? $p['src'] : $p['thumb'] ); ?>" alt="<?php echo esc_attr( $p['caption'] ); ?>" loading="lazy" decoding="async">
				<?php if ( 0 === $i && $n > 1 ) : ?>
					<span class="rbr-act__badge"><i class="bi bi-images" aria-hidden="true"></i> <?php echo (int) $n; ?> <span data-i18n="photos">Fotografia</span></span>
				<?php endif; ?>
			</button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<div class="rbr-act__info">
		<ul class="rbr-act__meta">
			<li><i class="bi bi-calendar3" aria-hidden="true"></i> <time<?php echo $iso ? ' datetime="' . esc_attr( $iso ) . '"' : ''; ?>><?php echo esc_html( $date ); ?></time></li>
			<?php if ( $place ) : ?><li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> <?php echo esc_html( $place ); ?></li><?php endif; ?>
			<?php if ( $cat ) : ?><li><span class="rbr-tag rbr-tag--cat"><?php echo esc_html( $cat ); ?></span></li><?php endif; ?>
			<?php if ( $fb ) : ?><li><span class="rbr-tag rbr-tag--sample" data-i18n="sample">Ezemplu</span></li><?php endif; ?>
		</ul>
		<h3 class="rbr-act__title"><?php if ( $fb ) : echo esc_html( $title ); else : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a><?php endif; ?></h3>
		<dl class="rbr-act__facts">
			<?php if ( $impl ) : ?>
			<div><dt data-i18n="act_implementers">Organizasaun implementadór</dt><dd><?php echo esc_html( $impl ); ?></dd></div>
			<?php endif; ?>
			<div<?php echo $impl ? '' : ' class="rbr-act__facts-wide"'; ?>><dt data-i18n="act_findings">Rezultadu iha kampu</dt><dd><?php echo esc_html( $summary ); ?></dd></div>
		</dl>
		<?php get_template_part( 'template-parts/share', null, array( 'url' => $url, 'title' => $title ) ); ?>
	</div>
</article>
