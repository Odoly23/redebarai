<?php
/**
 * Diretóriu membru: tipu konteúdu "Membru" ho munisípiu, kategoria no fokus.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

function rbr_register_members() {
	register_post_type( 'rbr_membru', array(
		'labels'       => array(
			'name'          => 'Membru Rede',
			'singular_name' => 'Membru',
			'add_new_item'  => 'Aumenta membru',
			'edit_item'     => 'Edita membru',
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-groups',
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'rbr_register_members' );

function rbr_member_meta_box() {
	add_meta_box( 'rbr_member_info', 'Detallu membru', 'rbr_member_meta_render', 'rbr_membru', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'rbr_member_meta_box' );

function rbr_member_meta_render( $post ) {
	wp_nonce_field( 'rbr_member_save', 'rbr_member_nonce' );
	$kind  = get_post_meta( $post->ID, 'rbr_kind', true );
	$muni  = get_post_meta( $post->ID, 'rbr_muni', true );
	$url   = get_post_meta( $post->ID, 'rbr_url', true );
	$focus = (array) get_post_meta( $post->ID, 'rbr_focus', true );
	?>
	<p><label><strong>Kategoria</strong><br>
		<select name="rbr_kind">
			<?php foreach ( rbr_data( 'membership' ) as $m ) : ?>
				<option value="<?php echo esc_attr( $m[0] ); ?>" <?php selected( $kind, $m[0] ); ?>><?php echo esc_html( $m[2] ); ?></option>
			<?php endforeach; ?>
		</select></label></p>
	<p><label><strong>Munisípiu baze</strong> (hakerek "Nasionál" se servisu iha munisípiu barak)<br>
		<input type="text" name="rbr_muni" value="<?php echo esc_attr( $muni ); ?>" class="regular-text" list="rbr-munis"></label>
		<datalist id="rbr-munis"><option value="Nasionál"><?php foreach ( rbr_data( 'municipalities' ) as $m ) { echo '<option value="' . esc_attr( $m ) . '">'; } ?></datalist></p>
	<p><strong>Fokus servisu</strong><br>
		<?php foreach ( rbr_data( 'focus_labels' ) as $k => $fl ) : $label = $fl[1]; ?>
			<label style="margin-right:1em"><input type="checkbox" name="rbr_focus[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, $focus, true ) ); ?>> <?php echo esc_html( $label ); ?></label>
		<?php endforeach; ?></p>
	<p><label><strong>Sigla</strong> (ezemplu HAK, KSI)<br><input type="text" name="rbr_short" value="<?php echo esc_attr( get_post_meta( $post->ID, 'rbr_short', true ) ); ?>" class="small-text" style="width:8em"></label></p>
	<p><label><strong>Website</strong><br><input type="url" name="rbr_url" value="<?php echo esc_attr( $url ); ?>" class="regular-text"></label></p>
	<p class="description">Logo: uza "Imajen destakada".</p>
	<?php
}

function rbr_member_save( $post_id ) {
	if ( ! isset( $_POST['rbr_member_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rbr_member_nonce'] ) ), 'rbr_member_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, 'rbr_kind', sanitize_key( wp_unslash( $_POST['rbr_kind'] ?? 'permanente' ) ) );
	update_post_meta( $post_id, 'rbr_muni', sanitize_text_field( wp_unslash( $_POST['rbr_muni'] ?? '' ) ) );
	update_post_meta( $post_id, 'rbr_short', sanitize_text_field( wp_unslash( $_POST['rbr_short'] ?? '' ) ) );
	update_post_meta( $post_id, 'rbr_url', esc_url_raw( wp_unslash( $_POST['rbr_url'] ?? '' ) ) );
	$focus = array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['rbr_focus'] ?? array() ) ), array_keys( rbr_data( 'focus_labels' ) ) );
	update_post_meta( $post_id, 'rbr_focus', array_values( $focus ) );
}
add_action( 'save_post_rbr_membru', 'rbr_member_save' );

/** Membru hotu ba diretóriu (ka lista fallback). */
function rbr_members() {
	$posts = get_posts( array( 'post_type' => 'rbr_membru', 'numberposts' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	if ( ! $posts ) {
		return array( rbr_known_members(), false );
	}
	$kinds = array();
	foreach ( rbr_data( 'membership' ) as $m ) {
		$kinds[ $m[0] ] = $m[2];
	}
	$out = array();
	foreach ( $posts as $p ) {
		$kind  = get_post_meta( $p->ID, 'rbr_kind', true );
		$out[] = array(
			'name'  => get_the_title( $p ),
			'kind'  => isset( $kinds[ $kind ] ) ? $kinds[ $kind ] : '',
			'muni'  => get_post_meta( $p->ID, 'rbr_muni', true ),
			'focus' => (array) get_post_meta( $p->ID, 'rbr_focus', true ),
			'url'   => get_post_meta( $p->ID, 'rbr_url', true ),
			'logo'  => get_the_post_thumbnail_url( $p, 'thumbnail' ),
			'short' => get_post_meta( $p->ID, 'rbr_short', true ),
		);
	}
	return array( $out, true );
}
