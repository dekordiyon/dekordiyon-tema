<?php
defined( 'ABSPATH' ) || exit;
echo '<div class="soc">';
foreach ( dkd_sosyal() as $k => [ $ad, $url, $renk ] ) {
	if ( $url ) {
		printf( '<a href="%s" target="_blank" rel="noopener me" aria-label="%s" style="color:%s">%s</a>', esc_url( $url ), esc_attr( $ad ), esc_attr( $renk ), dkd_ikon( $k ) ); // phpcs:ignore
	}
}
echo '</div>';
