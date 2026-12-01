<?php
/**
 * Post ida: kolajen foto 5, detallu, konteúdu, fahe.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$rbr_photos = rbr_post_photos( get_post(), 5 );
	$rbr_cat    = rbr_post_category();
	$rbr_place  = rbr_post_place();
	$rbr_impl   = get_post_meta( get_the_ID(), 'rbr_implementador', true );
	$rbr_pdf    = rbr_post_pdf();
	$rbr_blog   = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/#atividade' );
	?>
	<article <?php post_class( 'rbr-article' ); ?>>
		<div class="container">
			<nav aria-label="Dalan">
				<ol class="breadcrumb rbr-breadcrumb rbr-breadcrumb--dark">
					<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-i18n="nav_home">Uma Pájina</a></li>
					<?php if ( $rbr_cat ) : ?><li class="breadcrumb-item"><a href="<?php echo esc_url( get_category_link( $rbr_cat ) ); ?>"><?php echo esc_html( $rbr_cat->name ); ?></a></li><?php endif; ?>
					<li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( wp_trim_words( get_the_title(), 6 ) ); ?></li>
				</ol>
			</nav>
			<header class="rbr-article__head">
				<ul class="rbr-act__meta">
					<li><i class="bi bi-calendar3" aria-hidden="true"></i> <time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time></li>
					<?php if ( $rbr_place ) : ?><li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> <?php echo esc_html( $rbr_place ); ?></li><?php endif; ?>
					<?php if ( $rbr_cat ) : ?><li><span class="rbr-tag rbr-tag--cat"><?php echo esc_html( $rbr_cat->name ); ?></span></li><?php endif; ?>
				</ul>
				<h1 class="rbr-article__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="rbr-article__lede"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</header>
		</div>

		<?php if ( $rbr_photos ) : ?>
			<div class="container rbr-article__wide">
				<div class="rbr-act rbr-act--bare">
					<div class="rbr-act__collage rbr-act__collage--<?php echo count( $rbr_photos ); ?>" data-lb-group="post-<?php the_ID(); ?>" data-lb-title="<?php echo esc_attr( get_the_title() ); ?>">
						<?php foreach ( $rbr_photos as $i => $p ) : ?>
							<button type="button" class="rbr-act__ph<?php echo 0 === $i ? ' rbr-act__ph--main' : ''; ?>" data-lb-src="<?php echo esc_url( $p['src'] ); ?>" data-lb-caption="<?php echo esc_attr( $p['caption'] ); ?>" aria-label="<?php echo esc_attr( $p['caption'] ? $p['caption'] : get_the_title() ); ?>">
								<img src="<?php echo esc_url( 0 === $i ? $p['src'] : $p['thumb'] ); ?>" alt="<?php echo esc_attr( $p['caption'] ); ?>"<?php echo $i ? ' loading="lazy"' : ''; ?> decoding="async">
								<?php if ( 0 === $i && count( $rbr_photos ) > 1 ) : ?><span class="rbr-act__badge"><i class="bi bi-images" aria-hidden="true"></i> <?php echo count( $rbr_photos ); ?> <span data-i18n="photos">Fotografia</span></span><?php endif; ?>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<div class="container">
			<?php if ( $rbr_impl || $rbr_pdf ) : ?>
				<dl class="rbr-article__facts">
					<?php if ( $rbr_impl ) : ?><div><dt data-i18n="act_implementers">Organizasaun implementadór</dt><dd><?php echo esc_html( $rbr_impl ); ?></dd></div><?php endif; ?>
					<?php if ( $rbr_pdf ) : ?><div><dt>PDF</dt><dd><a class="rbr-doc__dl" href="<?php echo esc_url( $rbr_pdf ); ?>" target="_blank" rel="noopener"><i class="bi bi-download" aria-hidden="true"></i> <span data-i18n="download">Download PDF</span></a></dd></div><?php endif; ?>
				</dl>
			<?php endif; ?>
			<div class="rbr-article__body entry-content">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
			<?php get_template_part( 'template-parts/share', null, array( 'url' => get_permalink(), 'title' => get_the_title() ) ); ?>
			<nav class="rbr-postnav" aria-label="Post seluk">
				<div><?php previous_post_link( '%link', '<i class="bi bi-arrow-left" aria-hidden="true"></i> %title' ); ?></div>
				<div><?php next_post_link( '%link', '%title <i class="bi bi-arrow-right" aria-hidden="true"></i>' ); ?></div>
			</nav>
		</div>
	</article>

	<?php
	$rbr_more = new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true, 'category__in' => $rbr_cat ? array( $rbr_cat->term_id ) : array() ) );
	if ( $rbr_more->have_posts() ) :
		?>
		<section class="rbr-section rbr-section--tint">
			<div class="container">
				<div class="rbr-head rbr-head--split">
					<h2 class="rbr-h3" data-i18n="more_acts">Atividade seluk</h2>
					<a class="rbr-more" href="<?php echo esc_url( $rbr_blog ); ?>"><span data-i18n="act_all">Atividade hotu</span> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
				</div>
				<div class="rbr-cards">
					<?php while ( $rbr_more->have_posts() ) : $rbr_more->the_post(); get_template_part( 'template-parts/post-card' ); endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
