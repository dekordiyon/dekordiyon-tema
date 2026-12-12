<?php
/** Yazı/sayfa düzenleme ekranında "Dekordiyon" kutusu: SEO başlık, açıklama, kanonik, noindex, reklamsız, birincil kategori. */
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes', function () {
	foreach ( [ 'post', 'page' ] as $t ) {
		add_meta_box( 'dkds', 'Dekordiyon: SEO ve reklam', 'dkds_meta_kutusu', $t, 'normal', 'high' );
	}
} );

function dkds_meta_kutusu( WP_Post $p ): void {
	wp_nonce_field( 'dkds_meta', 'dkds_meta_n' );
	$m = fn( $k ) => (string) get_post_meta( $p->ID, $k, true );
	$rm_baslik = (string) get_post_meta( $p->ID, 'rank_math_title', true );
	$rm_acik   = (string) get_post_meta( $p->ID, 'rank_math_description', true );
	?>
	<p><label><b>SEO başlığı</b> <span class="description">(boşsa yazı başlığı kullanılır<?php echo $rm_baslik ? '; Rank Math: ' . esc_html( $rm_baslik ) : ''; ?>)</span><br>
	<input type="text" class="widefat" name="_dkds_baslik" value="<?php echo esc_attr( $m( '_dkds_baslik' ) ); ?>" maxlength="70"></label></p>
	<p><label><b>Meta açıklama</b> <span class="description">(150–160 karakter<?php echo $rm_acik ? '; Rank Math: ' . esc_html( $rm_acik ) : ''; ?>)</span><br>
	<textarea class="widefat" rows="2" name="_dkds_aciklama" maxlength="170"><?php echo esc_textarea( $m( '_dkds_aciklama' ) ); ?></textarea></label></p>
	<p><label><b>Kanonik adres</b> <span class="description">(genelde boş bırakılır)</span><br>
	<input type="url" class="widefat" name="_dkds_kanonik" value="<?php echo esc_attr( $m( '_dkds_kanonik' ) ); ?>"></label></p>
	<p><label><input type="checkbox" name="_dkds_noindex" value="1" <?php checked( $m( '_dkds_noindex' ), '1' ); ?>> Arama motorlarında gösterme (noindex)</label></p>
	<?php if ( 'post' === $p->post_type ) : ?>
		<p><label><input type="checkbox" name="_dkd_reklamsiz" value="1" <?php checked( $m( '_dkd_reklamsiz' ), '1' ); ?>> Bu yazıda reklam gösterme (sponsorlu içerik vb.)</label></p>
		<p><label><b>Birincil kategori</b><br>
		<?php
		wp_dropdown_categories( [
			'name'              => '_dkd_birincil_kat',
			'selected'          => (int) ( $m( '_dkd_birincil_kat' ) ?: get_post_meta( $p->ID, 'rank_math_primary_category', true ) ),
			'show_option_none'  => 'İlk kategori',
			'option_none_value' => 0,
			'hide_empty'        => false,
			'hierarchical'      => true,
		] );
		?>
		</label></p>
	<?php endif; ?>
	<?php
}

add_action( 'save_post', function ( $id ) {
	if ( ! isset( $_POST['dkds_meta_n'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dkds_meta_n'] ), 'dkds_meta' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
		return;
	}
	$yaz = function ( $k, $v ) use ( $id ) {
		'' === $v || '0' === $v ? delete_post_meta( $id, $k ) : update_post_meta( $id, $k, $v );
	};
	$yaz( '_dkds_baslik', sanitize_text_field( wp_unslash( $_POST['_dkds_baslik'] ?? '' ) ) );
	$yaz( '_dkds_aciklama', sanitize_textarea_field( wp_unslash( $_POST['_dkds_aciklama'] ?? '' ) ) );
	$yaz( '_dkds_kanonik', esc_url_raw( wp_unslash( $_POST['_dkds_kanonik'] ?? '' ) ) );
	$yaz( '_dkds_noindex', empty( $_POST['_dkds_noindex'] ) ? '' : '1' );
	$yaz( '_dkd_reklamsiz', empty( $_POST['_dkd_reklamsiz'] ) ? '' : '1' );
	$yaz( '_dkd_birincil_kat', (string) absint( $_POST['_dkd_birincil_kat'] ?? 0 ) );
} );
