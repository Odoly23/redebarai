<?php
/**
 * Pájina la hetan.
 *
 * @package rede-ba-rai
 */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/page-header', null, array( 'title' => 'Pájina la hetan', 'intro' => "Link ne'e la iha ka muda ona. Buka iha okos ka fila ba uma pájina." ) );
?>
<section class="rbr-section pt-4">
	<div class="container" style="max-width:720px">
		<?php get_search_form(); ?>
		<p class="mt-4"><a class="btn rbr-btn-accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="bi bi-house-door" aria-hidden="true"></i> <span data-i18n="nav_home">Uma Pájina</span></a></p>
	</div>
</section>
<?php
get_footer();
