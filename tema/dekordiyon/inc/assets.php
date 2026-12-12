<?php
/**
 * CSS satır içi basılır (tek istek bile yok), yazı tipi önceden yüklenir.
 * Sayfa başına JavaScript yalnızca gerekiyorsa ve ertelenmiş yüklenir.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	$yol = DKD_DIR . '/assets/css/main.css';
	if ( ! is_readable( $yol ) ) {
		return;
	}
	$css = (string) file_get_contents( $yol );
	// Göreli yazı tipi adreslerini mutlak yap.
	$css = str_replace( 'url(../fonts/', 'url(' . esc_url( DKD_URI . '/assets/fonts/' ), $css );
	// Hafif sıkıştırma: yorumlar ve gereksiz boşluklar.
	$css = preg_replace( '#/\*.*?\*/#s', '', $css );
	$css = preg_replace( '/\s*([{}:;,])\s*/', '$1', $css );
	$css = preg_replace( '/\s+/', ' ', $css );
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( DKD_URI . '/assets/fonts/lora-600-latin.woff2' ) );
	echo '<style id="dkd">' . trim( $css ) . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- kendi dosyamız
}, 2 );

add_action( 'wp_head', function () {
	$img = DKD_URI . '/assets/img/';
	echo '<link rel="icon" href="' . esc_url( DKD_URI . '/assets/favicon.ico' ) . '" sizes="48x48">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $img . 'ikon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'ikon-180.png' ) . '">' . "\n";
	echo '<meta name="theme-color" content="#0E2A47">' . "\n";
}, 3 );

// Varsayılan site simgesi (Özelleştir > Site kimliği) ayarlıysa çift çıkmasın.
add_filter( 'get_site_icon_url', '__return_empty_string' );

add_action( 'wp_enqueue_scripts', function () {
	// Okuma ayarları, YouTube kutusu, popüler yazı sayacı: tek küçük dosya, ertelenmiş.
	wp_enqueue_script( 'dkd', DKD_URI . '/assets/js/site.js', [], DKD_VER, [ 'strategy' => 'defer', 'in_footer' => true ] );
} );
