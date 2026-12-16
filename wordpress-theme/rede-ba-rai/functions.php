<?php
/**
 * Rede ba Rai — funsaun tema.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

define( 'RBR_VERSION', '2.0.0' );
define( 'RBR_URI', get_template_directory_uri() );
define( 'RBR_DIR', get_template_directory() );

require RBR_DIR . '/inc/data.php';
require RBR_DIR . '/inc/helpers.php';
require RBR_DIR . '/inc/customizer.php';
require RBR_DIR . '/inc/members.php';
require RBR_DIR . '/inc/case-report.php';
require RBR_DIR . '/inc/partners.php';
require RBR_DIR . '/inc/contact.php';

/* ── Setup ─────────────────────────────────────────────────────────── */
function rbr_setup() {
	load_theme_textdomain( 'rede-ba-rai', RBR_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 96, 'flex-height' => true, 'flex-width' => true ) );
	add_image_size( 'rbr-card', 960, 600, true );
	add_image_size( 'rbr-thumb', 480, 480, true );

	register_nav_menus(
		array(
			'primary' => __( 'Menu prinsipál (desktop no ponsel)', 'rede-ba-rai' ),
			'footer'  => __( 'Menu footer', 'rede-ba-rai' ),
		)
	);
}
add_action( 'after_setup_theme', 'rbr_setup' );

function rbr_content_width() {
	$GLOBALS['content_width'] = 780;
}
add_action( 'after_setup_theme', 'rbr_content_width', 0 );

/* ── CSS & JS (CDN ho SRI) ─────────────────────────────────────────── */
function rbr_assets() {
	wp_enqueue_style( 'rbr-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css', array(), null );
	wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css', array(), null );
	wp_enqueue_style( 'aos', 'https://unpkg.com/aos@2.3.1/dist/aos.css', array(), null );
	wp_enqueue_style( 'rbr-custom', RBR_URI . '/assets/css/rbr-custom.css', array( 'bootstrap' ), RBR_VERSION );
	wp_enqueue_style( 'rbr-wp', RBR_URI . '/assets/css/rbr-wp.css', array( 'rbr-custom' ), RBR_VERSION );
	wp_enqueue_style( 'rbr-v2', RBR_URI . '/assets/css/rbr-v2.css', array( 'rbr-wp' ), RBR_VERSION );

	wp_enqueue_script( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js', array(), null, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'aos', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), null, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'rbr-app', RBR_URI . '/assets/js/rbr-app.js', array( 'bootstrap' ), RBR_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'rbr_assets' );

/** Subresource Integrity ba fail CDN. */
function rbr_sri_attrs( $tag, $handle ) {
	$sri = array(
		'bootstrap'       => 'sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX',
		'bootstrap-icons' => 'sha384-nWN3KqaaVcbEsCjLSV+2jMjh62Iny/+mN3srM8TZeM8N6aj7eDl5wwYggjAJ4/sJ',
		'aos'             => 'sha384-/rJKQnzOkEo+daG0jMjU1IwwY9unxt1NBw3Ef2fmOJ3PW/TfAg2KXVoWwMZQZtw9',
	);
	if ( isset( $sri[ $handle ] ) && false === strpos( $tag, 'integrity=' ) ) {
		$tag = str_replace( ' href=', ' integrity="' . esc_attr( $sri[ $handle ] ) . '" crossorigin="anonymous" href=', $tag );
	}
	return $tag;
}
add_filter( 'style_loader_tag', 'rbr_sri_attrs', 10, 2 );

function rbr_sri_scripts( $tag, $handle ) {
	$sri = array(
		'bootstrap' => 'sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu',
		'aos'       => 'sha384-wziAfh6b/qT+3LrqebF9WeK4+J5sehS6FA10J1t3a866kJ/fvU5UwofWnQyzLtwu',
	);
	if ( isset( $sri[ $handle ] ) && false === strpos( $tag, 'integrity=' ) ) {
		$tag = str_replace( ' src=', ' integrity="' . esc_attr( $sri[ $handle ] ) . '" crossorigin="anonymous" src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'rbr_sri_scripts', 10, 2 );

/** Klase "js" + fallback AOS (se skript la karrega iha 2.5s, elementu sempre mosu). */
function rbr_head_inline() {
	echo "<script>document.documentElement.classList.replace('no-js','js');setTimeout(function(){if(!window.AOS)document.documentElement.classList.add('aos-off')},2500);</script>\n";
	echo '<meta name="theme-color" content="#1F4A2C">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( RBR_URI . '/assets/img/apple-touch-icon.png' ) . '">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( RBR_URI . '/assets/img/logo-rbr-96.png' ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'rbr_head_inline', 1 );

/** Open Graph báziku (se la iha plugin SEO). */
function rbr_open_graph() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$title = is_singular() ? get_the_title() : get_bloginfo( 'name' );
	$desc  = is_singular() ? wp_strip_all_tags( get_the_excerpt() ) : get_bloginfo( 'description' );
	$img   = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : RBR_URI . '/assets/img/logo-rbr-og.png';
	$url   = is_singular() ? get_permalink() : home_url( '/' );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( wp_trim_words( $desc, 30 ) ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'rbr_open_graph', 5 );

/** Excerpt badak. */
add_filter( 'excerpt_length', function () { return 32; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/** Seguransa ki'ik: subar versaun WordPress iha HTML. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/** Títulu arkivu la ho prefixu "Category:" / "Kategoria:". */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
