<?php
/**
 * Funsaun ajuda ba template.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

/** Opsaun husi Customizer ho valór default. */
function rbr_opt( $key ) {
	$defaults = rbr_option_defaults();
	return get_theme_mod( 'rbr_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

function rbr_img( $file ) {
	return RBR_URI . '/assets/img/' . ltrim( $file, '/' );
}

/** Link WhatsApp (+670). */
function rbr_wa( $number, $text = '' ) {
	$n = preg_replace( '/\D+/', '', (string) $number );
	if ( '' === $n ) {
		return '';
	}
	if ( 0 !== strpos( $n, '670' ) ) {
		$n = '670' . $n;
	}
	return 'https://wa.me/' . $n . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

/** Média sosiál ne'ebé prenche iha Customizer. */
function rbr_socials() {
	$out = array();
	foreach ( array( 'facebook' => array( 'Facebook', 'bi-facebook' ), 'youtube' => array( 'YouTube', 'bi-youtube' ), 'instagram' => array( 'Instagram', 'bi-instagram' ) ) as $k => $v ) {
		$url = rbr_opt( $k );
		if ( $url ) {
			$out[] = array( 'label' => $v[0], 'icon' => $v[1], 'url' => $url );
		}
	}
	return $out;
}

/** URL embed mapa: Google Maps husi Customizer, ka OpenStreetMap husi koordenada. */
function rbr_map_src() {
	$g = rbr_opt( 'map_embed' );
	return $g ? $g : rbr_map_embed();
}

/** URL imajen husi ID Customizer. */
function rbr_opt_image( $key, $size = 'large' ) {
	$id = absint( rbr_opt( $key ) );
	return $id ? wp_get_attachment_image_url( $id, $size ) : '';
}

/** URL embed OpenStreetMap husi koordenada. */
function rbr_map_embed() {
	$lat = (float) rbr_opt( 'lat' );
	$lng = (float) rbr_opt( 'lng' );
	$d   = 0.006;
	return sprintf(
		'https://www.openstreetmap.org/export/embed.html?bbox=%1$F%%2C%2$F%%2C%3$F%%2C%4$F&layer=mapnik&marker=%5$F%%2C%6$F',
		$lng - $d, $lat - $d, $lng + $d, $lat + $d, $lat, $lng
	);
}

/**
 * Foto atividade ida (to'o $max): imajen destakada + imajen anexa + imajen iha konteúdu.
 * Retorna lista [ [ 'src' => full, 'thumb' => médiu, 'caption' => '' ], ... ].
 */
function rbr_post_photos( $post = null, $max = 5 ) {
	$post   = get_post( $post );
	$photos = array();
	$seen   = array();
	if ( ! $post ) {
		return $photos;
	}
	$add = function ( $id ) use ( &$photos, &$seen ) {
		$id = (int) $id;
		if ( ! $id || isset( $seen[ $id ] ) || ! wp_attachment_is_image( $id ) ) {
			return;
		}
		$seen[ $id ] = true;
		$caption     = wp_get_attachment_caption( $id );
		if ( ! $caption ) {
			$caption = get_post_meta( $id, '_wp_attachment_image_alt', true );
		}
		$photos[] = array(
			'src'     => wp_get_attachment_image_url( $id, 'large' ),
			'thumb'   => wp_get_attachment_image_url( $id, 'rbr-card' ),
			'caption' => $caption,
		);
	};

	if ( has_post_thumbnail( $post ) ) {
		$add( get_post_thumbnail_id( $post ) );
	}
	// Imajen iha blok galeria / konteúdu (klase wp-image-123).
	if ( preg_match_all( '/wp-image-(\d+)/', $post->post_content, $m ) ) {
		foreach ( $m[1] as $id ) {
			$add( $id );
		}
	}
	// Imajen anexa ba post.
	if ( count( $photos ) < $max ) {
		$attached = get_attached_media( 'image', $post->ID );
		foreach ( $attached as $att ) {
			$add( $att->ID );
		}
	}
	// Imajen ho URL de'it (konteúdu antigu).
	if ( count( $photos ) < $max && preg_match_all( '/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $post->post_content, $m2 ) ) {
		foreach ( $m2[1] as $src ) {
			if ( count( $photos ) >= $max ) {
				break;
			}
			$photos[] = array( 'src' => $src, 'thumb' => $src, 'caption' => '' );
		}
	}
	return array_slice( $photos, 0, $max );
}

/** Link PDF dahuluk iha post (anexu ka link iha konteúdu). */
function rbr_post_pdf( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$custom = get_post_meta( $post->ID, 'rbr_pdf', true );
	if ( $custom ) {
		return $custom;
	}
	if ( preg_match( '/href=["\']([^"\']+\.pdf)["\']/i', $post->post_content, $m ) ) {
		return $m[1];
	}
	$pdfs = get_attached_media( 'application/pdf', $post->ID );
	if ( $pdfs ) {
		return wp_get_attachment_url( reset( $pdfs )->ID );
	}
	return '';
}

/** Testu planu husi HTML (espasu entre blok, la ho shortcode). */
function rbr_plain( $html, $words = 45 ) {
	$text = preg_replace( '/<[^>]+>/', ' ', strip_shortcodes( (string) $html ) );
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) );
	return wp_trim_words( $text, $words );
}

/** Kódigu lian dokumentu (custom field "rbr_lang", ezemplu "TET, EN"). */
function rbr_post_langs( $post = null ) {
	$post = get_post( $post );
	$raw  = $post ? get_post_meta( $post->ID, 'rbr_lang', true ) : '';
	$raw  = $raw ? $raw : 'TET';
	return array_filter( array_map( 'trim', explode( ',', strtoupper( $raw ) ) ) );
}

/** Kategoria primeiru post nian. */
function rbr_post_category( $post = null ) {
	$cats = get_the_category( $post );
	return $cats ? $cats[0] : null;
}

/** Munisípiu/fatin (custom field "rbr_fatin" ka "rbr_munisipiu"). */
function rbr_post_place( $post = null ) {
	$post  = get_post( $post );
	$place = $post ? get_post_meta( $post->ID, 'rbr_fatin', true ) : '';
	if ( ! $place && $post ) {
		$place = get_post_meta( $post->ID, 'rbr_munisipiu', true );
	}
	return $place;
}

/** Ezemplu atividade ho foto 5 (bainhira seidauk iha post ho imajen). */
function rbr_fallback_activities() {
	return array(
		array(
			'title'        => 'Advokasia ho komunidade afetadu iha Suku Uma-Quic',
			'date'         => '14/10/2026',
			'place'        => 'Suku Uma-Quic, Vikeke',
			'category'     => 'Advokasia',
			'implementers' => 'Ass. HAK, KSI',
			'findings'     => "Família sira hato'o preokupasaun kona-ba rai agríkola ne'ebé afetadu husi projetu. Ekipa rejista kazu no prepara karta ba instituisaun relevante.",
			'photos'       => array( array( 'placeholder-1.svg', "Enkontru ho xefe suku no lia-na'in" ), array( 'placeholder-4.svg', "Komunidade hatudu rai to'os afetadu" ), array( 'placeholder-2.svg', 'Rejistu kazu ho família sira' ), array( 'placeholder-5.svg', 'Diskusaun grupu feto' ), array( 'placeholder-3.svg', 'Prepara karta advokasia' ) ),
		),
		array(
			'title'        => 'Konsultasaun públiku kona-ba Lei Rai iha Lissadila',
			'date'         => '02/09/2026',
			'place'        => 'Lissadila, Likisá',
			'category'     => 'Konsultasaun Públiku',
			'implementers' => 'MDI, Fundasaun Haburas',
			'findings'     => 'Partisipante barak seidauk hatene prosesu rejistu rai tuir Lei N.º 13/2017. Komunidade husu sesaun edukasaun legál tan.',
			'photos'       => array( array( 'placeholder-6.svg', 'Sesaun konsultasaun iha sentru komunidade' ), array( 'placeholder-2.svg', 'Esplika prosesu rejistu rai' ), array( 'placeholder-7.svg', 'Pergunta husi partisipante' ), array( 'placeholder-1.svg', 'Mapa partisipativu' ), array( 'placeholder-8.svg', 'Foto hamutuk ho komunidade' ) ),
		),
	);
}

/** Query post atividade (ho imajen) ba uma pájina. */
function rbr_activity_query( $count = 3 ) {
	$args = array(
		'post_type'           => 'post',
		'posts_per_page'      => $count * 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$cat = rbr_opt( 'activity_cat' );
	if ( $cat ) {
		$args['category_name'] = $cat;
	}
	$q     = new WP_Query( $args );
	$posts = array();
	foreach ( $q->posts as $p ) {
		if ( count( $posts ) >= $count ) {
			break;
		}
		if ( rbr_post_photos( $p, 1 ) ) {
			$posts[] = $p;
		}
	}
	return $posts;
}

/** Post publikasaun: kategoria husi Customizer, ka post ho liafuan xave. */
function rbr_publication_posts( $count = 6 ) {
	$cat = rbr_opt( 'publication_cat' );
	if ( $cat && get_category_by_slug( $cat ) ) {
		return get_posts( array( 'category_name' => $cat, 'numberposts' => $count ) );
	}
	$found = array();
	foreach ( array( 'submisaun', 'relatoriu', 'info sheet', 'peskiza', 'CEDAW' ) as $term ) {
		foreach ( get_posts( array( 's' => $term, 'numberposts' => $count ) ) as $p ) {
			$found[ $p->ID ] = $p;
		}
	}
	usort( $found, function ( $a, $b ) { return strcmp( $b->post_date, $a->post_date ); } );
	return array_slice( $found, 0, $count );
}

/** Kategoria dokumentu (husi títulu) ba filtru. */
function rbr_doc_kind( $title ) {
	$t = strtolower( remove_accents( $title ) );
	if ( false !== strpos( $t, 'cedaw' ) ) {
		return array( 'cedaw', 'Relatóriu UN CEDAW' );
	}
	if ( false !== strpos( $t, 'submisaun' ) || false !== strpos( $t, 'oje' ) || false !== strpos( $t, 'orsamentu' ) ) {
		return array( 'submisaun', 'Submisaun Komisaun C / OJE' );
	}
	if ( false !== strpos( $t, 'info sheet' ) || false !== strpos( $t, 'peskiza' ) || false !== strpos( $t, 'relatoriu' ) ) {
		return array( 'peskiza', 'Info Sheet / Peskiza' );
	}
	return array( 'advokasia', 'Advokasia' );
}

/** Link home + âncora (iha uma pájina: âncora de'it). */
function rbr_anchor( $id ) {
	return ( is_front_page() ? '' : home_url( '/' ) ) . '#' . $id;
}
