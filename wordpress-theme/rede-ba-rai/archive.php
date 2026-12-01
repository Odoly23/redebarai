<?php
/**
 * Arkivu kategoria / tinan / autór (uza index.php).
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
get_header();

if ( is_home() && get_option( 'page_for_posts' ) ) {
	$rbr_title = get_the_title( get_option( 'page_for_posts' ) );
} elseif ( is_search() ) {
	/* translators: %s: search term */
	$rbr_title = sprintf( 'Rezultadu buska: "%s"', get_search_query() );
} elseif ( is_archive() ) {
	$rbr_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$rbr_title = 'Atividade no notísia';
}
$rbr_intro = is_archive() ? wp_strip_all_tags( get_the_archive_description() ) : 'Workshop, treinamentu, advokasia no notísia husi rede.';
get_template_part( 'template-parts/page-header', null, array( 'title' => $rbr_title, 'intro' => $rbr_intro ) );
?>
<section class="rbr-section pt-4">
	<div class="container">
		<?php
		$rbr_cats = get_categories( array( 'hide_empty' => true, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
		if ( $rbr_cats && ! is_search() ) :
			$rbr_current = is_category() ? get_queried_object_id() : 0;
			?>
			<nav class="rbr-filter" aria-label="Kategoria">
				<a class="rbr-chip<?php echo $rbr_current ? '' : ' is-active'; ?>" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/?post_type=post' ) ); ?>" data-i18n="all">Hotu</a>
				<?php foreach ( $rbr_cats as $c ) : ?>
					<a class="rbr-chip<?php echo (int) $c->term_id === (int) $rbr_current ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="rbr-cards">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/post-card' ); endwhile; ?>
			</div>
			<?php
			the_posts_pagination( array(
				'mid_size'  => 1,
				'prev_text' => '<i class="bi bi-chevron-left" aria-hidden="true"></i><span class="visually-hidden">Molok</span>',
				'next_text' => '<span class="visually-hidden">Tuir mai</span><i class="bi bi-chevron-right" aria-hidden="true"></i>',
				'class'     => 'rbr-pager',
			) );
			?>
		<?php else : ?>
			<p class="rbr-empty">Seidauk iha konteúdu iha ne'e.</p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
