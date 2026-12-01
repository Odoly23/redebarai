<?php
/**
 * Aparénsia → Personaliza → Rede ba Rai.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

function rbr_option_defaults() {
	return array(
		'email'           => 'vieiraloivacho@gmail.com',
		'whatsapp_1'      => '77811481',
		'whatsapp_2'      => '77542969',
		'address'         => "Fundasaun Haburas, Rua Celestino da Silva\nFarol, Díli, Timor-Leste",
		'hours'           => 'Segunda – Sesta, 08:30 – 17:00',
		'lat'             => '-8.5545',
		'lng'             => '125.5640',
		'facebook'        => '',
		'youtube'         => '',
		'instagram'       => '',
		'stat_members'    => '24',
		'stat_munis'      => '13',
		'stat_cases'      => '180',
		'stat_year'       => '2001',
		'activity_cat'    => '',
		'publication_cat' => 'publikasaun',
		'case_email'      => 'ameuredebarai@gmail.com',
		'hero_images'     => '',
	);
}

function rbr_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'rbr_panel', array( 'title' => 'Rede ba Rai', 'priority' => 20 ) );

	$sections = array(
		'rbr_contact' => array( 'Kontaktu & lokasi', array(
			'email'      => array( 'Email sekretariadu', 'email' ),
			'whatsapp_1' => array( 'WhatsApp hotline 1 (la ho +670)', 'text' ),
			'whatsapp_2' => array( 'WhatsApp hotline 2 / Ekipa Kazu', 'text' ),
			'address'    => array( 'Enderesu', 'textarea' ),
			'hours'      => array( 'Oras servisu', 'text' ),
			'lat'        => array( 'Latitude mapa', 'text' ),
			'lng'        => array( 'Longitude mapa', 'text' ),
			'case_email' => array( "Email simu pengaduan kazu", 'email' ),
		) ),
		'rbr_social'  => array( 'Média sosiál', array(
			'facebook'  => array( 'Facebook Page URL', 'url' ),
			'youtube'   => array( 'YouTube URL', 'url' ),
			'instagram' => array( 'Instagram URL', 'url' ),
		) ),
		'rbr_home'    => array( 'Uma pájina', array(
			'stat_members'    => array( 'Estatístika: organizasaun membru', 'number' ),
			'stat_munis'      => array( 'Estatístika: munisípiu', 'number' ),
			'stat_cases'      => array( 'Estatístika: kazu rai dokumentadu', 'number' ),
			'stat_year'       => array( "Estatístika: tinan hari'i", 'number' ),
			'activity_cat'    => array( 'Slug kategoria atividade (mamuk = post hotu ho foto)', 'text' ),
			'publication_cat' => array( 'Slug kategoria publikasaun', 'text' ),
			'hero_images'     => array( 'ID imajen fundu hero (separa ho vírgula, ezemplu 12,34,56)', 'text' ),
		) ),
	);

	foreach ( $sections as $sid => $sec ) {
		$wp_customize->add_section( $sid, array( 'title' => $sec[0], 'panel' => 'rbr_panel' ) );
		foreach ( $sec[1] as $key => $field ) {
			$sanitize = 'sanitize_text_field';
			if ( 'email' === $field[1] ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'url' === $field[1] ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'textarea' === $field[1] ) {
				$sanitize = 'sanitize_textarea_field';
			}
			$wp_customize->add_setting( 'rbr_' . $key, array(
				'default'           => rbr_option_defaults()[ $key ],
				'sanitize_callback' => $sanitize,
			) );
			$wp_customize->add_control( 'rbr_' . $key, array(
				'label'   => $field[0],
				'section' => $sid,
				'type'    => $field[1],
			) );
		}
	}
}
add_action( 'customize_register', 'rbr_customize_register' );
