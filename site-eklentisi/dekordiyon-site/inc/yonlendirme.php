<?php
/**
 * 301 yönlendirmeleri (panelden). Rank Math yönlendirmeleri "Aktarım" sekmesinden buraya alınır.
 * Liste ayrı ve otomatik yüklenmeyen bir seçenekte durur; yalnızca sayfa bulunamadığında (404) bakılır,
 * böylece normal sayfalarda hiçbir ek maliyet olmaz.
 */
defined( 'ABSPATH' ) || exit;

function dkds_yol_normal( string $u ): string {
	$yol = (string) wp_parse_url( $u, PHP_URL_PATH );
	$yol = rawurldecode( $yol );
	return '/' . trim( mb_strtolower( $yol ), '/' );
}

/** Yönlendirme metni (her satır: /eski/ /yeni/). */
function dkds_yonlendirme_metni(): string {
	$m = get_option( 'dkds_yonlendirmeler', null );
	if ( null === $m ) { // eski sürümden taşı
		$a = (array) get_option( 'dkds_ayarlar', [] );
		$m = (string) ( $a['yonlendirmeler'] ?? '' );
		update_option( 'dkds_yonlendirmeler', $m, false );
		if ( isset( $a['yonlendirmeler'] ) ) {
			unset( $a['yonlendirmeler'] );
			update_option( 'dkds_ayarlar', $a );
		}
	}
	return (string) $m;
}

/** Metni kaydeder ve eşleme tablosunu yeniden kurar. */
function dkds_yonlendirme_kaydet( string $metin ): void {
	update_option( 'dkds_yonlendirmeler', $metin, false );
	$liste = [];
	foreach ( explode( "\n", $metin ) as $s ) {
		$s = trim( $s );
		if ( '' === $s || '#' === $s[0] ) {
			continue;
		}
		$p = preg_split( '/\s+/', $s );
		if ( count( $p ) >= 2 && ( $eski = dkds_yol_normal( $p[0] ) ) ) {
			$liste[ $eski ] = $p[1];
		}
	}
	update_option( 'dkds_yon_harita', $liste, false );
}

function dkds_yonlendirme_listesi(): array {
	$l = get_option( 'dkds_yon_harita', null );
	if ( null === $l ) {
		dkds_yonlendirme_kaydet( dkds_yonlendirme_metni() );
		$l = get_option( 'dkds_yon_harita', [] );
	}
	return (array) $l;
}

add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$liste = dkds_yonlendirme_listesi();
	$yol   = dkds_yol_normal( (string) ( $_SERVER['REQUEST_URI'] ?? '' ) ); // phpcs:ignore
	if ( isset( $liste[ $yol ] ) ) {
		$hedef = $liste[ $yol ];
		$hedef = 0 === strpos( $hedef, 'http' ) ? $hedef : home_url( $hedef );
		wp_redirect( esc_url_raw( $hedef ), 301, 'Dekordiyon' ); // phpcs:ignore
		exit;
	}
}, 1 );
