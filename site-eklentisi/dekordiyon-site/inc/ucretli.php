<?php
/** Altbilgi bağlantıları (panelden). Varsayılan rel="sponsored". Liste boşsa hiçbir şey basılmaz. */
defined( 'ABSPATH' ) || exit;

function dkds_ucretli_baglantilar(): void {
	$satirlar = array_filter( array_map( 'trim', explode( "\n", (string) dkds_ayar( 'ucretli', '' ) ) ) );
	$linkler  = [];
	foreach ( $satirlar as $s ) {
		$p = array_map( 'trim', explode( '|', $s ) );
		if ( count( $p ) < 2 || ! wp_http_validate_url( $p[1] ) ) {
			continue;
		}
		$tur = strtolower( $p[2] ?? 'sponsored' );
		$rel = [ 'sponsored' => 'sponsored noopener', 'nofollow' => 'nofollow noopener', 'dofollow' => 'noopener' ][ $tur ] ?? 'sponsored noopener';
		$linkler[] = sprintf( '<a href="%s" rel="%s" target="_blank">%s</a>', esc_url( $p[1] ), esc_attr( $rel ), esc_html( $p[0] ) );
	}
	if ( $linkler ) {
		echo '<div class="paid">' . implode( ' · ', $linkler ) . '</div>'; // phpcs:ignore
	}
}
