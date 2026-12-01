<?php
/**
 * Pengaduan kazu rai: formuláriu modal → rai hanesan "Pengaduan kazu" (privadu) + email.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

function rbr_register_cases() {
	register_post_type( 'rbr_kazu', array(
		'labels'          => array(
			'name'          => 'Pengaduan Kazu',
			'singular_name' => 'Pengaduan kazu',
			'edit_item'     => 'Haree pengaduan',
		),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-megaphone',
		'supports'        => array( 'title', 'editor', 'custom-fields' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'rbr_register_cases' );

/** Kolom iha lista admin. */
add_filter( 'manage_rbr_kazu_posts_columns', function ( $cols ) {
	return array(
		'cb'       => $cols['cb'],
		'title'    => 'Kazu',
		'rbr_muni' => 'Munisípiu / suku',
		'rbr_tel'  => 'Telefone',
		'date'     => 'Data',
	);
} );
add_action( 'manage_rbr_kazu_posts_custom_column', function ( $col, $id ) {
	if ( 'rbr_muni' === $col ) {
		echo esc_html( trim( get_post_meta( $id, 'rbr_muni', true ) . ' / ' . get_post_meta( $id, 'rbr_suku', true ), ' /' ) );
	} elseif ( 'rbr_tel' === $col ) {
		$tel = get_post_meta( $id, 'rbr_tel', true );
		echo '<a href="' . esc_url( rbr_wa( $tel ) ) . '" target="_blank" rel="noopener">' . esc_html( $tel ) . '</a>';
	}
}, 10, 2 );

function rbr_handle_case_report() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'kazu' ), $back );

	if ( ! isset( $_POST['rbr_case_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rbr_case_nonce'] ) ), 'rbr_case' ) ) {
		wp_safe_redirect( add_query_arg( 'kazu', 'erru', $back ) . '#sekretariadu' );
		exit;
	}
	// Honeypot anti-spam.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'kazu', 'ok', $back ) . '#sekretariadu' );
		exit;
	}
	// Limite simples: pengaduan 3 kada oras husi IP ida.
	$ip_key = 'rbr_case_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 3 ) {
		wp_safe_redirect( add_query_arg( 'kazu', 'limite', $back ) . '#sekretariadu' );
		exit;
	}

	$types = rbr_data( 'case_types' );
	$name  = sanitize_text_field( wp_unslash( $_POST['rbr_name'] ?? '' ) );
	$tel   = sanitize_text_field( wp_unslash( $_POST['rbr_tel'] ?? '' ) );
	$muni  = sanitize_text_field( wp_unslash( $_POST['rbr_muni'] ?? '' ) );
	$suku  = sanitize_text_field( wp_unslash( $_POST['rbr_suku'] ?? '' ) );
	$type  = sanitize_key( wp_unslash( $_POST['rbr_type'] ?? '' ) );
	$desc  = sanitize_textarea_field( wp_unslash( $_POST['rbr_desc'] ?? '' ) );
	$ok    = ! empty( $_POST['rbr_consent'] );

	if ( '' === $tel || '' === $muni || ! isset( $types[ $type ] ) || strlen( $desc ) < 10 || ! $ok ) {
		wp_safe_redirect( add_query_arg( 'kazu', 'erru', $back ) . '#sekretariadu' );
		exit;
	}

	$title = $types[ $type ] . ' — ' . $muni . ( $suku ? ' / ' . $suku : '' );
	$id    = wp_insert_post( array(
		'post_type'    => 'rbr_kazu',
		'post_status'  => 'private',
		'post_title'   => $title,
		'post_content' => $desc,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, 'rbr_name', $name );
		update_post_meta( $id, 'rbr_tel', $tel );
		update_post_meta( $id, 'rbr_muni', $muni );
		update_post_meta( $id, 'rbr_suku', $suku );
		update_post_meta( $id, 'rbr_type', $type );
	}
	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	$to = rbr_opt( 'case_email' );
	if ( $to ) {
		wp_mail(
			$to,
			'[Rede ba Rai] Kazu foun: ' . $title,
			"Naran: " . ( $name ? $name : '-' ) . "\nTelefone: {$tel}\nMunisípiu: {$muni}\nSuku: {$suku}\nTipu: {$types[ $type ]}\n\n{$desc}\n\nHaree iha admin: " . admin_url( 'post.php?post=' . (int) $id . '&action=edit' )
		);
	}
	wp_safe_redirect( add_query_arg( 'kazu', 'ok', $back ) . '#sekretariadu' );
	exit;
}
add_action( 'admin_post_nopriv_rbr_case', 'rbr_handle_case_report' );
add_action( 'admin_post_rbr_case', 'rbr_handle_case_report' );
