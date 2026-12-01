<?php
/**
 * Kartaun post ba lista (arkivu, buska, blog).
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
$photos = rbr_post_photos( get_post(), 1 );
$c      = rbr_post_category();
?>
<article <?php post_class( 'rbr-card' ); ?>>
	<a class="rbr-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $photos ) : ?>
			<img src="<?php echo esc_url( $photos[0]['thumb'] ); ?>" alt="" loading="lazy" decoding="async">
		<?php else : ?>
			<span class="rbr-card__ph"><i class="bi bi-file-earmark-text"></i></span>
		<?php endif; ?>
	</a>
	<div class="rbr-card__body">
		<p class="rbr-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time>
			<?php if ( $c ) : ?><span class="rbr-tag rbr-tag--cat"><?php echo esc_html( $c->name ); ?></span><?php endif; ?>
		</p>
		<h2 class="rbr-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="rbr-card__excerpt"><?php echo esc_html( has_excerpt() ? wp_trim_words( get_the_excerpt(), 26 ) : rbr_plain( get_the_content(), 26 ) ); ?></p>
	</div>
</article>
