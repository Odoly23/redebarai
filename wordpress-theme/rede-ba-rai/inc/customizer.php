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
		'lat'             => '-8.552167',
		'lng'             => '125.566621',
		'map_embed'       => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2360.5945143046624!2d125.56662091580151!3d-8.552167039098567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d01e787e508725b%3A0x99f8d258c23d5d75!2sHaburas%20Foundation!5e1!3m2!1sen!2stl!4v1797404542496!5m2!1sen!2stl',
		'maps_link'       => 'https://maps.google.com/?cid=11094848960684973429',
		'hero_image'      => '',
		'about_image'     => '',
		'impact_post'     => '',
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
			'map_embed'  => array( 'Google Maps embed (URL "src" husi Share → Embed a map, ka kódigu &lt;iframe&gt; tomak)', 'textarea' ),
			'maps_link'  => array( 'Link "Loke iha Google Maps"', 'url' ),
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
			'impact_post'     => array( 'ID post ba "Istória Impaktu" (mamuk = post foun ho foto)', 'number' ),
		) ),
	);

	foreach ( $sections as $sid => $sec ) {
		$wp_customize->add_section( $sid, array( 'title' => $sec[0], 'panel' => 'rbr_panel' ) );
		foreach ( $sec[1] as $key => $field ) {
			$sanitize = 'sanitize_text_field';
			if ( 'map_embed' === $key ) {
				$sanitize = 'rbr_sanitize_map_embed';
			}
			if ( 'email' === $field[1] ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'url' === $field[1] ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'textarea' === $field[1] && 'map_embed' !== $key ) {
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

	// Imajen (Media Library).
	foreach ( array(
		'hero_image'  => array( 'rbr_home', 'Foto boot hero (horizontál, ≥ 1920px)' ),
		'about_image' => array( 'rbr_home', 'Foto seksaun "Kona-ba ami"' ),
	) as $key => $cfg ) {
		$wp_customize->add_setting( 'rbr_' . $key, array( 'default' => '', 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'rbr_' . $key, array(
			'label'     => $cfg[1],
			'section'   => $cfg[0],
			'mime_type' => 'image',
		) ) );
	}
}
add_action( 'customize_register', 'rbr_customize_register' );

/** Aseita de'it embed Google Maps (URL ka iframe tomak → URL). */
function rbr_sanitize_map_embed( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '/src=["\']([^"\']+)["\']/i', $value, $m ) ) {
		$value = html_entity_decode( $m[1] );
	}
	$host = wp_parse_url( $value, PHP_URL_HOST );
	$path = (string) wp_parse_url( $value, PHP_URL_PATH );
	if ( in_array( $host, array( 'www.google.com', 'google.com', 'maps.google.com' ), true ) && 0 === strpos( $path, '/maps/embed' ) ) {
		return esc_url_raw( $value );
	}
	return '';
}
