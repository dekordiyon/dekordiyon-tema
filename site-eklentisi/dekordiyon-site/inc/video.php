<?php
/** Ana sayfa video bandı: panelde 3 YouTube videosu girilirse görünür. */
defined( 'ABSPATH' ) || exit;

function dkds_video_bandi(): void {
	$v = array_values( array_filter( (array) dkds_ayar( 'videolar', [] ), fn( $x ) => ! empty( $x[0] ) ) );
	if ( count( $v ) < 3 || ! function_exists( 'dkd_youtube_id' ) ) {
		return;
	}
	echo '<section class="vband" aria-label="Videolar"><h2>' . esc_html( (string) dkds_ayar( 'video_baslik', 'Videolu Anlatımlar' ) ) . '</h2><div class="vg">';
	foreach ( array_slice( $v, 0, 3 ) as [ $url, $baslik ] ) {
		$id = dkd_youtube_id( $url );
		if ( $id ) {
			echo '<div>' . dkd_youtube_kutu( $id, $baslik ?: 'YouTube videosu' ) . ( $baslik ? '<b>' . esc_html( $baslik ) . '</b>' : '' ) . '</div>'; // phpcs:ignore
		}
	}
	echo '</div></section>';
}
