<?php
/**
 * Pájina (Kona-ba ami, Membru, Kontaktu, Sekretariadu, ...).
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$rbr_crumbs = array();
	foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $anc ) {
		$rbr_crumbs[] = array( get_the_title( $anc ), get_permalink( $anc ) );
	}
	get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title(), 'intro' => has_excerpt() ? get_the_excerpt() : '', 'crumbs' => $rbr_crumbs ) );
	?>
	<section class="rbr-section pt-4">
		<div class="container">
			<div class="row g-4 g-lg-5">
				<div class="col-lg-8">
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="rbr-page__img"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>
					<div class="rbr-article__body entry-content"><?php the_content(); ?></div>
					<?php wp_link_pages(); ?>
				</div>
				<aside class="col-lg-4">
					<div class="rbr-side">
						<?php
						$rbr_children = get_pages( array( 'child_of' => wp_get_post_parent_id( get_the_ID() ) ? wp_get_post_parent_id( get_the_ID() ) : get_the_ID(), 'sort_column' => 'menu_order,post_title' ) );
						if ( $rbr_children ) :
							?>
							<div class="rbr-side__box">
								<h2 class="rbr-side__h">Pájina relasionadu</h2>
								<ul class="rbr-side__list">
									<?php foreach ( $rbr_children as $ch ) : ?>
										<li><a href="<?php echo esc_url( get_permalink( $ch ) ); ?>"<?php echo (int) $ch->ID === get_the_ID() ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $ch ) ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>
						<div class="rbr-side__box rbr-side__box--cta">
							<h2 class="rbr-side__h" data-i18n="desk_title">Iha problema rai ka hela fatin?</h2>
							<button type="button" class="btn rbr-btn-accent w-100" data-bs-toggle="modal" data-bs-target="#rbrCaseModal"><i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span data-i18n="cta_case">Hato'o Kazu</span></button>
							<a class="btn rbr-btn-wa w-100 mt-2" href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp</a>
						</div>
					</div>
				</aside>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
