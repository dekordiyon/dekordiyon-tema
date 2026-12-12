<?php
/** Yazar profiline unvan ve fotoğraf (Gravatar yerine; dış istek yok). */
defined( 'ABSPATH' ) || exit;

$dkds_profil = function ( $u ) {
	$unvan = get_user_meta( $u->ID, 'dkd_unvan', true );
	$foto  = (int) get_user_meta( $u->ID, 'dkd_foto', true );
	?>
	<h2>Dekordiyon yazar bilgileri</h2>
	<table class="form-table" role="presentation">
		<tr><th><label for="dkd_unvan">Unvan</label></th><td><input class="regular-text" id="dkd_unvan" name="dkd_unvan" value="<?php echo esc_attr( $unvan ); ?>" placeholder="Örn. İç Mimar"></td></tr>
		<tr><th><label for="dkd_foto">Fotoğraf (ortam kimliği)</label></th><td>
			<input type="number" min="0" id="dkd_foto" name="dkd_foto" value="<?php echo $foto ?: ''; ?>" style="width:120px">
			<?php if ( $foto ) { echo wp_get_attachment_image( $foto, [ 60, 60 ], false, [ 'style' => 'vertical-align:middle;border-radius:50%;margin-left:8px' ] ); } ?>
			<p class="description">Ortam kitaplığında fotoğrafı açın; adres çubuğundaki "item=" sonrasındaki sayıyı yazın. Kare, en az 160×160 px önerilir. Kısa biyografi yukarıdaki "Biyografik bilgiler" alanından alınır.</p>
		</td></tr>
	</table>
	<?php
};
add_action( 'show_user_profile', $dkds_profil );
add_action( 'edit_user_profile', $dkds_profil );

$dkds_profil_kaydet = function ( $id ) {
	if ( ! current_user_can( 'edit_user', $id ) || ! check_admin_referer( 'update-user_' . $id ) ) {
		return;
	}
	update_user_meta( $id, 'dkd_unvan', sanitize_text_field( wp_unslash( $_POST['dkd_unvan'] ?? '' ) ) );
	update_user_meta( $id, 'dkd_foto', absint( $_POST['dkd_foto'] ?? 0 ) );
};
add_action( 'personal_options_update', $dkds_profil_kaydet );
add_action( 'edit_user_profile_update', $dkds_profil_kaydet );

// Gravatar isteklerini kapat (yönetim panelindeki listeler dahil).
add_filter( 'option_show_avatars', '__return_false' );
