<?php
/** 301 yönlendirmeleri (panelden). Rank Math yönlendirmeleri "Aktarım" sekmesinden buraya alınabilir. */
defined( 'ABSPATH' ) || exit;

/** Satırları [eski yol => yeni adres] dizisine çevirir (sonuç önbelleğe alınır). */
function dkds_yonlendirme_listesi(): array {
	$liste = wp_cache_get( 'dkds_yon', 'dkds' );
	if ( false !== $liste ) {
		return $liste;
	}
	$liste = [];
	foreach ( explode( "\n", (string) dkds_ayar( 'yonlendirmeler', '' ) ) as $s ) {
		$s = trim( $s );
		if ( '' === $s || '#' === $s[0] ) {
			continue;
		}
		$p = preg_split( '/\s+/', $s );
		if ( count( $p ) < 2 ) {
			continue;
		}
		$eski = dkds_yol_normal( $p[0] );
		if ( $eski ) {
			$liste[ $eski ] = $p[1];
		}
	}
	wp_cache_set( 'dkds_yon', $liste, 'dkds' );
	return $liste;
}

function dkds_yol_normal( string $u ): string {
	$yol = (string) wp_parse_url( $u, PHP_URL_PATH );
	$yol = rawurldecode( $yol );
	return '/' . trim( mb_strtolower( $yol ), '/' );
}

add_action( 'parse_request', function () {
	$liste = dkds_yonlendirme_listesi();
	if ( ! $liste ) {
		return;
	}
	$yol = dkds_yol_normal( (string) ( $_SERVER['REQUEST_URI'] ?? '' ) ); // phpcs:ignore
	if ( isset( $liste[ $yol ] ) ) {
		$hedef = $liste[ $yol ];
		$hedef = 0 === strpos( $hedef, 'http' ) ? $hedef : home_url( $hedef );
		wp_redirect( esc_url_raw( $hedef ), 301, 'Dekordiyon' ); // phpcs:ignore
		exit;
	}
}, 2 );
