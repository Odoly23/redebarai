<?php
/**
 * Header: top bar, header sticky, menu offcanvas.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

$rbr_default_nav = array(
	array( 'kona-ba-ami', 'nav_about', 'Kona-ba Ami', 'bi-tree' ),
	array( 'programa', 'nav_programs', 'Programa', 'bi-diagram-3' ),
	array( 'membru', 'nav_members', 'Membru', 'bi-people' ),
	array( 'atividade', 'nav_activities', 'Atividade', 'bi-camera' ),
	array( 'publikasaun', 'nav_publications', 'Publikasaun', 'bi-file-earmark-pdf' ),
	array( 'sekretariadu', 'nav_secretariat', 'Sekretariadu', 'bi-geo-alt' ),
);
$rbr_logo = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'thumbnail' ) : rbr_img( 'logo-rbr-96.png' );
?><!doctype html>
<html <?php language_attributes(); ?> data-lang="tet" class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="rbr-progress" aria-hidden="true"><span></span></div>
<a class="visually-hidden-focusable rbr-skip" href="#konteudu" data-i18n="skip">Ba konteúdu prinsipál</a>

<div class="rbr-topbar d-none d-md-block">
	<div class="container d-flex align-items-center justify-content-between gap-3">
		<p class="mb-0" data-i18n="topbar_since">Hari'i dezde 12 Marsu 2001 • Membru 24 Organizasaun</p>
		<div class="d-flex align-items-center gap-3">
			<a class="rbr-topbar__link" href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> +670 <?php echo esc_html( rbr_opt( 'whatsapp_1' ) ); ?></a>
			<a class="rbr-topbar__link d-none d-lg-inline" href="mailto:<?php echo esc_attr( antispambot( rbr_opt( 'email' ) ) ); ?>"><i class="bi bi-envelope" aria-hidden="true"></i> <?php echo esc_html( antispambot( rbr_opt( 'email' ) ) ); ?></a>
			<?php foreach ( rbr_socials() as $s ) : ?>
				<a class="rbr-topbar__icon" href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i></a>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<header class="rbr-header sticky-top">
	<div class="container rbr-header__inner">
		<a class="rbr-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img src="<?php echo esc_url( $rbr_logo ); ?>" alt="" width="44" height="44">
			<span class="rbr-brand__text">
				<span class="rbr-brand__name">Rede ba Rai</span>
				<span class="rbr-brand__tag">Land Network Timor-Leste</span>
			</span>
		</a>

		<nav class="rbr-nav d-none d-xl-flex" aria-label="<?php esc_attr_e( 'Navegasaun prinsipál', 'rede-ba-rai' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'menu_class' => 'rbr-nav__list' ) );
			} else {
				foreach ( $rbr_default_nav as $n ) {
					printf( '<a href="%s" data-i18n="%s">%s</a>', esc_url( rbr_anchor( $n[0] ) ), esc_attr( $n[1] ), esc_html( $n[2] ) );
				}
			}
			?>
		</nav>

		<div class="rbr-header__actions">
			<div class="rbr-lang" role="group" aria-label="Lian / Language">
				<button type="button" data-lang-btn="tet" aria-pressed="true" lang="tet">TET</button>
				<button type="button" data-lang-btn="id" aria-pressed="false" lang="id">ID</button>
				<button type="button" data-lang-btn="pt" aria-pressed="false" lang="pt">PT</button>
				<button type="button" data-lang-btn="en" aria-pressed="false" lang="en">EN</button>
			</div>
			<button type="button" class="btn rbr-btn-accent d-none d-xl-inline-flex" data-bs-toggle="modal" data-bs-target="#rbrCaseModal">
				<i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span data-i18n="cta_case">Hato'o Kazu</span>
			</button>
			<button class="rbr-menu-btn d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#rbrMenu" aria-controls="rbrMenu" aria-label="Menu">
				<i class="bi bi-list" aria-hidden="true"></i>
			</button>
		</div>
	</div>
</header>

<div class="offcanvas offcanvas-end rbr-offcanvas" tabindex="-1" id="rbrMenu" aria-labelledby="rbrMenuLabel">
	<div class="offcanvas-header">
		<p class="offcanvas-title rbr-offcanvas__title" id="rbrMenuLabel"><img src="<?php echo esc_url( $rbr_logo ); ?>" alt="" width="36" height="36"> Rede ba Rai</p>
		<button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Taka"></button>
	</div>
	<div class="offcanvas-body">
		<nav aria-label="Menu">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 2, 'menu_class' => 'rbr-offcanvas__nav' ) ); ?>
			<?php else : ?>
				<ul class="rbr-offcanvas__nav">
					<li><a href="<?php echo esc_url( rbr_anchor( 'uma' ) ); ?>" data-close-menu><i class="bi bi-house-door" aria-hidden="true"></i><span data-i18n="nav_home">Uma Pájina</span></a></li>
					<?php foreach ( $rbr_default_nav as $n ) : ?>
						<li><a href="<?php echo esc_url( rbr_anchor( $n[0] ) ); ?>" data-close-menu><i class="bi <?php echo esc_attr( $n[3] ); ?>" aria-hidden="true"></i><span data-i18n="<?php echo esc_attr( $n[1] ); ?>"><?php echo esc_html( $n[2] ); ?></span></a></li>
					<?php endforeach; ?>
					<?php if ( get_option( 'page_for_posts' ) ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><i class="bi bi-newspaper" aria-hidden="true"></i><span data-i18n="nav_news">Notísia</span></a></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</nav>
		<button type="button" class="btn rbr-btn-accent w-100 mt-4" data-bs-toggle="modal" data-bs-target="#rbrCaseModal"><i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span data-i18n="cta_case">Hato'o Kazu</span></button>
		<a class="btn rbr-btn-wa w-100 mt-2" href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp +670 <?php echo esc_html( rbr_opt( 'whatsapp_1' ) ); ?></a>
		<?php if ( rbr_socials() ) : ?>
			<div class="rbr-offcanvas__social">
				<?php foreach ( rbr_socials() as $s ) : ?><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i></a><?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php
$rbr_case_msg = isset( $_GET['kazu'] ) ? sanitize_key( wp_unslash( $_GET['kazu'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( $rbr_case_msg ) :
	$msgs = array(
		'ok'     => array( 'success', 'Ami simu ona ita-nia kazu. Ekipa Kazu sei kontaktu ita iha loron servisu tolu nia laran.' ),
		'erru'   => array( 'danger', "Kazu seidauk haruka. Favór prenche telefone, munisípiu, tipu kazu, deskrisaun no konkorda kontaktu." ),
		'limite' => array( 'warning', 'Ita haruka ona kazu barak. Favór kontaktu Ekipa Kazu liuhusi WhatsApp.' ),
	);
	if ( isset( $msgs[ $rbr_case_msg ] ) ) :
		?>
		<div class="container" role="status" aria-live="polite">
			<div class="alert alert-<?php echo esc_attr( $msgs[ $rbr_case_msg ][0] ); ?> alert-dismissible fade show mt-3" role="alert">
				<?php echo esc_html( $msgs[ $rbr_case_msg ][1] ); ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Taka"></button>
			</div>
		</div>
		<?php
	endif;
endif;
?>
<main id="konteudu">
