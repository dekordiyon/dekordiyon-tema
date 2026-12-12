<?php
/**
 * Aktarım: Rank Math SEO verileri ve yönlendirmeleri. Kategori adresi değişince otomatik 301.
 * Rank Math kaldırılmadan ÖNCE test kopyasında çalıştırılır. Var olan verimizin üzerine yazmaz.
 */
defined( 'ABSPATH' ) || exit;

function dkds_aktarim_paneli(): void {
	$mesaj = get_transient( 'dkds_aktarim_mesaj' );
	if ( $mesaj ) {
		echo '<div class="notice notice-success"><p>' . esc_html( $mesaj ) . '</p></div>';
		delete_transient( 'dkds_aktarim_mesaj' );
	}
	global $wpdb;
	$rm_meta = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key IN ('rank_math_title','rank_math_description','rank_math_robots','rank_math_canonical_url','rank_math_primary_category') AND meta_value<>''" ); // phpcs:ignore
	$tablo   = $wpdb->prefix . 'rank_math_redirections';
	$rm_yon  = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $tablo ) ) ? (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$tablo} WHERE status='active'" ) : 0; // phpcs:ignore
	$form    = function ( $islem, $dugme, $aciklama ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:16px 0">';
		wp_nonce_field( 'dkds_aktar' );
		echo '<input type="hidden" name="action" value="dkds_aktar"><input type="hidden" name="islem" value="' . esc_attr( $islem ) . '">';
		echo '<p>' . esc_html( $aciklama ) . '</p>';
		submit_button( $dugme, 'secondary', 'submit', false );
		echo '</form>';
	};
	echo '<h2>Rank Math</h2>';
	$form( 'meta', 'SEO verilerini aktar', "Bulunan Rank Math kaydı: {$rm_meta}. SEO başlığı, açıklama, kanonik adres, noindex ve birincil kategori kopyalanır." );
	$form( 'yon', 'Yönlendirmeleri aktar', "Etkin Rank Math yönlendirmesi: {$rm_yon}. Tam eşleşen 301/302 kayıtları yönlendirme listesine eklenir." );
}

add_action( 'admin_post_dkds_aktar', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'dkds_aktar' ) ) {
		wp_die( 'Yetki yok.' );
	}
	global $wpdb;
	$islem = sanitize_key( $_POST['islem'] ?? '' );
	$n     = 0;
	if ( 'meta' === $islem ) {
		$esle = [ 'rank_math_title' => '_dkds_baslik', 'rank_math_description' => '_dkds_aciklama', 'rank_math_canonical_url' => '_dkds_kanonik', 'rank_math_primary_category' => '_dkd_birincil_kat' ];
		foreach ( $esle as $kaynak => $hedef ) {
			$n += (int) $wpdb->query( $wpdb->prepare(
				"INSERT INTO {$wpdb->postmeta} (post_id, meta_key, meta_value)
				 SELECT k.post_id, %s, k.meta_value FROM {$wpdb->postmeta} k
				 WHERE k.meta_key=%s AND k.meta_value<>'' AND k.meta_value<>'0'
				 AND NOT EXISTS (SELECT 1 FROM {$wpdb->postmeta} h WHERE h.post_id=k.post_id AND h.meta_key=%s)",
				$hedef, $kaynak, $hedef
			) ); // phpcs:ignore
		}
		$n += (int) $wpdb->query(
			"INSERT INTO {$wpdb->postmeta} (post_id, meta_key, meta_value)
			 SELECT k.post_id, '_dkds_noindex', '1' FROM {$wpdb->postmeta} k
			 WHERE k.meta_key='rank_math_robots' AND k.meta_value LIKE '%noindex%'
			 AND NOT EXISTS (SELECT 1 FROM {$wpdb->postmeta} h WHERE h.post_id=k.post_id AND h.meta_key='_dkds_noindex')"
		); // phpcs:ignore
		wp_cache_flush();
		set_transient( 'dkds_aktarim_mesaj', "{$n} SEO kaydı aktarıldı.", 60 );
	}
	if ( 'yon' === $islem ) {
		$tablo = $wpdb->prefix . 'rank_math_redirections';
		$satir = $wpdb->get_results( "SELECT sources, url_to, header_code FROM {$tablo} WHERE status='active'" ); // phpcs:ignore
		$yeni  = [];
		foreach ( (array) $satir as $r ) {
			if ( ! in_array( (int) $r->header_code, [ 301, 302, 307, 308 ], true ) || ! $r->url_to ) {
				continue;
			}
			foreach ( (array) maybe_unserialize( $r->sources ) as $k ) {
				if ( 'exact' === ( $k['comparison'] ?? '' ) && ! empty( $k['pattern'] ) ) {
					$yeni[] = '/' . ltrim( $k['pattern'], '/' ) . ' ' . $r->url_to;
				}
			}
		}
		dkds_yonlendirme_ekle( $yeni, '# Rank Math aktarımı ' . wp_date( 'Y-m-d' ) );
		set_transient( 'dkds_aktarim_mesaj', count( $yeni ) . ' yönlendirme eklendi.', 60 );
	}
	wp_safe_redirect( admin_url( 'options-general.php?page=dekordiyon&sekme=araclar' ) );
	exit;
} );

/** Yönlendirme listesine satır ekler (tekrar edenleri atlar). */
function dkds_yonlendirme_ekle( array $satirlar, string $not = '' ): void {
	$a     = (array) get_option( 'dkds_ayarlar', [] );
	$mevcut = (string) ( $a['yonlendirmeler'] ?? '' );
	$var   = function_exists( 'dkds_yonlendirme_listesi' ) ? dkds_yonlendirme_listesi() : [];
	$ekle  = [];
	foreach ( $satirlar as $s ) {
		$eski = dkds_yol_normal( strtok( $s, ' ' ) );
		if ( ! isset( $var[ $eski ] ) ) {
			$ekle[]       = $s;
			$var[ $eski ] = true;
		}
	}
	if ( ! $ekle ) {
		return;
	}
	$a['yonlendirmeler'] = trim( $mevcut . "\n" . ( $not ? $not . "\n" : '' ) . implode( "\n", $ekle ) );
	update_option( 'dkds_ayarlar', $a );
	wp_cache_delete( 'dkds_yon', 'dkds' );
}

// Kategori adresi (kısa adı ya da üst kategorisi) değişirse eski adres otomatik 301 ile yeni adrese yönlenir.
add_action( 'edit_terms', function ( $id, $tax ) {
	if ( 'category' === $tax ) {
		$GLOBALS['dkds_eski_kat'][ $id ] = get_term_link( (int) $id, 'category' );
	}
}, 10, 2 );
add_action( 'edited_category', function ( $id ) {
	$eski = $GLOBALS['dkds_eski_kat'][ $id ] ?? '';
	$yeni = get_term_link( (int) $id, 'category' );
	if ( $eski && ! is_wp_error( $eski ) && ! is_wp_error( $yeni ) && $eski !== $yeni ) {
		dkds_yonlendirme_ekle( [ dkds_yol_normal( $eski ) . '/ ' . wp_parse_url( $yeni, PHP_URL_PATH ) ], '# Kategori değişikliği ' . wp_date( 'Y-m-d' ) );
	}
} );
