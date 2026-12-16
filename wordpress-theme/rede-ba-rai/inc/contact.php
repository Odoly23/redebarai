<?php
/**
 * Formuláriu kontaktu + newsletter → rai iha admin (privadu) no haruka email.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

function rbr_register_inbox() {
	$common = array(
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'edit.php?post_type=rbr_kazu',
		'supports'        => array( 'title', 'editor', 'custom-fields' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	);
	register_post_type( 'rbr_mensajen', array_merge( $common, array( 'labels' => array( 'name' => 'Mensajen kontaktu', 'singular_name' => 'Mensajen' ) ) ) );
	register_post_type( 'rbr_newsletter', array_merge( $common, array( 'labels' => array( 'name' => 'Newsletter', 'singular_name' => 'Subskritór' ), 'supports' => array( 'title' ) ) ) );
}
add_action( 'init', 'rbr_register_inbox' );

/** Limite simples ba spam: $max kada oras husi IP ida. */
function rbr_rate_ok( $bucket, $max ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'rbr_' . $bucket . '_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= $max ) {
		return false;
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	return true;
}

function rbr_form_back( $param, $value, $anchor ) {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'kontaktu', 'newsletter', 'kazu' ), $back );
	wp_safe_redirect( add_query_arg( $param, $value, $back ) . '#' . $anchor );
	exit;
}

function rbr_handle_contact() {
	if ( ! isset( $_POST['rbr_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rbr_contact_nonce'] ) ), 'rbr_contact' ) ) {
		rbr_form_back( 'kontaktu', 'erru', 'kontaktu' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		rbr_form_back( 'kontaktu', 'ok', 'kontaktu' );
	}
	$name  = sanitize_text_field( wp_unslash( $_POST['rbr_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['rbr_email'] ?? '' ) );
	$org   = sanitize_text_field( wp_unslash( $_POST['rbr_org'] ?? '' ) );
	$msg   = sanitize_textarea_field( wp_unslash( $_POST['rbr_msg'] ?? '' ) );
	if ( '' === $name || ! is_email( $email ) || strlen( $msg ) < 5 ) {
		rbr_form_back( 'kontaktu', 'erru', 'kontaktu' );
	}
	if ( ! rbr_rate_ok( 'contact', 5 ) ) {
		rbr_form_back( 'kontaktu', 'limite', 'kontaktu' );
	}
	$id = wp_insert_post( array(
		'post_type'    => 'rbr_mensajen',
		'post_status'  => 'private',
		'post_title'   => $name . ( $org ? ' — ' . $org : '' ),
		'post_content' => $msg,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, 'rbr_email', $email );
		update_post_meta( $id, 'rbr_org', $org );
	}
	$to = rbr_opt( 'email' );
	if ( $to ) {
		wp_mail( $to, '[Website Rede ba Rai] Mensajen husi ' . $name, "Naran: {$name}\nEmail: {$email}\nOrganizasaun: {$org}\n\n{$msg}", array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	}
	rbr_form_back( 'kontaktu', 'ok', 'kontaktu' );
}
add_action( 'admin_post_nopriv_rbr_contact', 'rbr_handle_contact' );
add_action( 'admin_post_rbr_contact', 'rbr_handle_contact' );

function rbr_handle_newsletter() {
	if ( ! isset( $_POST['rbr_news_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rbr_news_nonce'] ) ), 'rbr_newsletter' ) ) {
		rbr_form_back( 'newsletter', 'erru', 'kontaktu' );
	}
	$email = sanitize_email( wp_unslash( $_POST['rbr_email'] ?? '' ) );
	if ( ! is_email( $email ) || ! empty( $_POST['website'] ) ) {
		rbr_form_back( 'newsletter', 'erru', 'kontaktu' );
	}
	if ( ! rbr_rate_ok( 'news', 5 ) ) {
		rbr_form_back( 'newsletter', 'limite', 'kontaktu' );
	}
	$exists = get_posts( array( 'post_type' => 'rbr_newsletter', 'post_status' => 'private', 'title' => $email, 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( ! $exists ) {
		wp_insert_post( array( 'post_type' => 'rbr_newsletter', 'post_status' => 'private', 'post_title' => $email ) );
	}
	rbr_form_back( 'newsletter', 'ok', 'kontaktu' );
}
add_action( 'admin_post_nopriv_rbr_newsletter', 'rbr_handle_newsletter' );
add_action( 'admin_post_rbr_newsletter', 'rbr_handle_newsletter' );

/** Mensajen rezultadu formuláriu hotu (kazu, kontaktu, newsletter). */
function rbr_form_notice() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$map = array(
		'kazu'       => array(
			'ok'     => array( 'success', 'Ami simu ona ita-nia kazu. Ekipa Kazu sei kontaktu ita iha loron servisu tolu nia laran.' ),
			'erru'   => array( 'danger', 'Kazu seidauk haruka. Favór prenche telefone, munisípiu, tipu kazu, deskrisaun no konkorda kontaktu.' ),
			'limite' => array( 'warning', 'Ita haruka ona kazu barak. Favór kontaktu Ekipa Kazu liuhusi WhatsApp.' ),
		),
		'kontaktu'   => array(
			'ok'     => array( 'success', 'Obrigadu! Sekretariadu simu ona ita-nia mensajen no sei responde lalais.' ),
			'erru'   => array( 'danger', 'Mensajen seidauk haruka. Favór prenche naran, email ne\'ebé loos no mensajen.' ),
			'limite' => array( 'warning', 'Ita haruka ona mensajen barak. Favór koko fali iha oras ida nia laran.' ),
		),
		'newsletter' => array(
			'ok'     => array( 'success', 'Obrigadu! Ita-nia email rejista ona ba newsletter.' ),
			'erru'   => array( 'danger', 'Favór hakerek email ne\'ebé loos.' ),
			'limite' => array( 'warning', 'Koko fali iha oras ida nia laran.' ),
		),
	);
	foreach ( $map as $param => $states ) {
		if ( isset( $_GET[ $param ] ) ) {
			$v = sanitize_key( wp_unslash( $_GET[ $param ] ) );
			if ( isset( $states[ $v ] ) ) {
				return $states[ $v ];
			}
		}
	}
	// phpcs:enable
	return null;
}
