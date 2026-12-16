<?php
/**
 * Parseiru no Doadór: tipu konteúdu ho logo (imajen destakada), tipu no website.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

function rbr_partner_kinds() {
	return array(
		'doador'   => 'Doadór',
		'parseiru' => 'Parseiru',
		'rede'     => 'Rede nasionál / internasionál',
	);
}

function rbr_register_partners() {
	register_post_type( 'rbr_parseiru', array(
		'labels'       => array(
			'name'          => 'Parseiru & Doadór',
			'singular_name' => 'Parseiru / Doadór',
			'add_new_item'  => 'Aumenta parseiru ka doadór',
			'edit_item'     => 'Edita parseiru / doadór',
			'featured_image'     => 'Logo',
			'set_featured_image' => 'Hili logo',
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-heart',
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'rbr_register_partners' );

function rbr_partner_meta_box() {
	add_meta_box( 'rbr_partner_info', 'Detallu parseiru / doadór', 'rbr_partner_meta_render', 'rbr_parseiru', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'rbr_partner_meta_box' );

function rbr_partner_meta_render( $post ) {
	wp_nonce_field( 'rbr_partner_save', 'rbr_partner_nonce' );
	$kind = get_post_meta( $post->ID, 'rbr_kind', true );
	$url  = get_post_meta( $post->ID, 'rbr_url', true );
	?>
	<p><label><strong>Tipu</strong><br>
		<select name="rbr_kind">
			<?php foreach ( rbr_partner_kinds() as $k => $label ) : ?>
				<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $kind ? $kind : 'parseiru', $k ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select></label></p>
	<p><label><strong>Website</strong><br><input type="url" name="rbr_url" value="<?php echo esc_attr( $url ); ?>" class="regular-text"></label></p>
	<p class="description">Logo: uza "Hili logo" iha sidebar (PNG/SVG ho fundu transparente, ≥ 300px luan). Orden: "Atributu pájina → Orden".</p>
	<?php
}

function rbr_partner_save( $post_id ) {
	if ( ! isset( $_POST['rbr_partner_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rbr_partner_nonce'] ) ), 'rbr_partner_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$kind = sanitize_key( wp_unslash( $_POST['rbr_kind'] ?? 'parseiru' ) );
	update_post_meta( $post_id, 'rbr_kind', array_key_exists( $kind, rbr_partner_kinds() ) ? $kind : 'parseiru' );
	update_post_meta( $post_id, 'rbr_url', esc_url_raw( wp_unslash( $_POST['rbr_url'] ?? '' ) ) );
}
add_action( 'save_post_rbr_parseiru', 'rbr_partner_save' );

/** Kolom logo iha lista admin. */
add_filter( 'manage_rbr_parseiru_posts_columns', function ( $cols ) {
	return array( 'cb' => $cols['cb'], 'rbr_logo' => 'Logo', 'title' => 'Naran', 'rbr_kind' => 'Tipu', 'date' => $cols['date'] );
} );
add_action( 'manage_rbr_parseiru_posts_custom_column', function ( $col, $id ) {
	if ( 'rbr_logo' === $col ) {
		echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, array( 80, 40 ), array( 'style' => 'max-height:40px;width:auto' ) ) : '—';
	} elseif ( 'rbr_kind' === $col ) {
		$k = rbr_partner_kinds();
		$v = get_post_meta( $id, 'rbr_kind', true );
		echo esc_html( isset( $k[ $v ] ) ? $k[ $v ] : '' );
	}
}, 10, 2 );

/**
 * Parseiru hotu, grupu tuir tipu: [ 'doador' => [...], 'parseiru' => [...], 'rede' => [...] ].
 * Kada item: name, url, logo.
 */
function rbr_partners() {
	$out   = array( 'doador' => array(), 'parseiru' => array(), 'rede' => array() );
	$posts = get_posts( array( 'post_type' => 'rbr_parseiru', 'numberposts' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	foreach ( $posts as $p ) {
		$kind = get_post_meta( $p->ID, 'rbr_kind', true );
		$kind = isset( $out[ $kind ] ) ? $kind : 'parseiru';
		$out[ $kind ][] = array(
			'name' => get_the_title( $p ),
			'url'  => get_post_meta( $p->ID, 'rbr_url', true ),
			'logo' => get_the_post_thumbnail_url( $p, 'medium' ),
		);
	}
	return $out;
}
