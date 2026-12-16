<?php
/**
 * Header: top bar, header sticky (kiik bainhira scroll), menu offcanvas.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

$rbr_nav = array(
	array( 'uma', 'nav_home', 'Uma', 'bi-house-door' ),
	array( 'kona-ba-ami', 'nav_about', 'Kona-ba Ami', 'bi-tree' ),
	array( 'membru', 'nav_members', 'Membru', 'bi-people' ),
	array( 'programa', 'nav_programs', 'Programa', 'bi-diagram-3' ),
	array( 'notisia', 'nav_news', 'Notísia', 'bi-newspaper' ),
	array( 'publikasaun', 'nav_publications', 'Publikasaun', 'bi-file-earmark-pdf' ),
	array( 'kontaktu', 'nav_contact', 'Kontaktu', 'bi-geo-alt' ),
);
$rbr_logo = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'thumbnail' ) : rbr_img( 'logo-rbr-96.png' );
$rbr_mail = antispambot( rbr_opt( 'email' ) );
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

<div class="rbr-topbar">
	<div class="container d-flex align-items-center justify-content-between gap-3">
		<div class="rbr-topbar__info">
			<a class="d-none d-md-inline-flex" href="mailto:<?php echo esc_attr( $rbr_mail ); ?>"><i class="bi bi-envelope" aria-hidden="true"></i> <?php echo esc_html( $rbr_mail ); ?></a>
			<a href="<?php echo esc_url( rbr_opt( 'maps_link' ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-geo-alt" aria-hidden="true"></i> Farol, Díli<span class="d-none d-sm-inline">, Timor-Leste</span></a>
		</div>
		<div class="d-flex align-items-center gap-2 gap-md-3">
			<?php foreach ( rbr_socials() as $s ) : ?>
				<a class="rbr-topbar__icon d-none d-md-inline-grid" href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i></a>
			<?php endforeach; ?>
			<div class="rbr-lang" role="group" aria-label="Lian / Language">
				<i class="bi bi-globe2 d-none d-md-inline" aria-hidden="true"></i>
				<button type="button" data-lang-btn="tet" aria-pressed="true" lang="tet">TET</button>
				<button type="button" data-lang-btn="id" aria-pressed="false" lang="id">ID</button>
				<button type="button" data-lang-btn="pt" aria-pressed="false" lang="pt">PT</button>
				<button type="button" data-lang-btn="en" aria-pressed="false" lang="en">EN</button>
			</div>
		</div>
	</div>
</div>

<header class="rbr-header sticky-top" data-header>
	<div class="container rbr-header__inner">
		<a class="rbr-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img src="<?php echo esc_url( $rbr_logo ); ?>" alt="" width="46" height="46">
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
				foreach ( $rbr_nav as $n ) {
					printf( '<a href="%s" data-i18n="%s">%s</a>', esc_url( rbr_anchor( $n[0] ) ), esc_attr( $n[1] ), esc_html( $n[2] ) );
				}
			}
			?>
		</nav>

		<div class="rbr-header__actions">
			<a class="btn rbr-btn-accent rbr-btn-sm d-none d-md-inline-flex" href="<?php echo esc_url( rbr_anchor( 'kontaktu' ) ); ?>"><span data-i18n="cta_join">Hamutuk ho Ami</span> <i class="bi bi-arrow-right rbr-arrow" aria-hidden="true"></i></a>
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
					<?php foreach ( $rbr_nav as $n ) : ?>
						<li><a href="<?php echo esc_url( rbr_anchor( $n[0] ) ); ?>" data-close-menu><i class="bi <?php echo esc_attr( $n[3] ); ?>" aria-hidden="true"></i><span data-i18n="<?php echo esc_attr( $n[1] ); ?>"><?php echo esc_html( $n[2] ); ?></span></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( rbr_anchor( 'parseiru' ) ); ?>" data-close-menu><i class="bi bi-heart" aria-hidden="true"></i><span data-i18n="nav_partners">Parseiru &amp; Doadór</span></a></li>
				</ul>
			<?php endif; ?>
		</nav>
		<a class="btn rbr-btn-accent w-100 mt-4" href="<?php echo esc_url( rbr_anchor( 'kontaktu' ) ); ?>" data-close-menu><span data-i18n="cta_join">Hamutuk ho Ami</span> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
		<button type="button" class="btn rbr-btn-outline-light w-100 mt-2" data-bs-toggle="modal" data-bs-target="#rbrCaseModal"><i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span data-i18n="cta_case">Hato'o Kazu</span></button>
		<a class="btn rbr-btn-wa w-100 mt-2" href="<?php echo esc_url( rbr_wa( rbr_opt( 'whatsapp_1' ) ) ); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp +670 <?php echo esc_html( rbr_opt( 'whatsapp_1' ) ); ?></a>
		<?php if ( rbr_socials() ) : ?>
			<div class="rbr-offcanvas__social">
				<?php foreach ( rbr_socials() as $s ) : ?><a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><i class="bi <?php echo esc_attr( $s['icon'] ); ?>" aria-hidden="true"></i></a><?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php $rbr_notice = rbr_form_notice(); ?>
<?php if ( $rbr_notice ) : ?>
	<div class="rbr-notice container" role="status" aria-live="polite">
		<div class="alert alert-<?php echo esc_attr( $rbr_notice[0] ); ?> alert-dismissible fade show" role="alert">
			<?php echo esc_html( $rbr_notice[1] ); ?>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Taka"></button>
		</div>
	</div>
<?php endif; ?>
<main id="konteudu">
