<?php
/**
 * Hesaplama araçları: her araç ayrı sayfa (arama motorunda ayrı ayrı bulunur).
 * /hesaplama-araclari/ ana sayfa, altında perde-, boya-, fayans-, duvar-kagidi-hesaplama.
 * Tema etkinleştirilince sayfalar yoksa taslak olmadan, yayımlanmış olarak oluşturulur.
 */
defined( 'ABSPATH' ) || exit;

function dkd_arac_sluglari(): array {
	return [ 'perde' => 'perde-hesaplama', 'boya' => 'boya-hesaplama', 'fayans' => 'fayans-hesaplama', 'duvar' => 'duvar-kagidi-hesaplama' ];
}

/** Ana araç sayfası. */
function dkd_araclar_ana(): ?WP_Post {
	$p = get_page_by_path( 'hesaplama-araclari' );
	return $p instanceof WP_Post ? $p : null;
}

/** Bu sayfa hangi araç? (sayfa alanı _dkd_arac, yoksa kısa ad) */
function dkd_sayfa_araci( $post = null ): string {
	$post = get_post( $post );
	$k    = (string) get_post_meta( $post->ID, '_dkd_arac', true );
	if ( ! $k ) {
		$k = (string) array_search( $post->post_name, dkd_arac_sluglari(), true );
	}
	return isset( dkd_araclar()[ $k ] ) ? $k : '';
}

/** Panelden gelen hesap değerleri (site eklentisi > Hesaplama sekmesi). */
function dkd_hesap_degerleri(): array {
	$a = dkd_ayar( 'hesap', [] );
	return is_array( $a ) ? array_filter( $a, fn( $v ) => '' !== $v && null !== $v ) : [];
}

add_action( 'after_switch_theme', 'dkd_araclari_kur' );
function dkd_araclari_kur(): void {
	if ( ! get_page_by_path( 'kategoriler' ) ) {
		wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Kategoriler', 'post_name' => 'kategoriler', 'meta_input' => [ '_wp_page_template' => 'templates/kategoriler.php' ] ] );
	}
	$ana = dkd_araclar_ana();
	if ( ! $ana ) {
		$id  = wp_insert_post( [
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Hesaplama Araçları',
			'post_name'    => 'hesaplama-araclari',
			'post_excerpt' => 'Perde, boya, fayans ve duvar kağıdı için ölçülerinizi girin, ne kadar malzeme almanız gerektiğini anında görün.',
			'post_content' => '',
			'meta_input'   => [ '_wp_page_template' => 'templates/araclar.php' ],
		] );
		$ana = get_post( $id );
	}
	if ( ! $ana ) {
		return;
	}
	$icerik = require DKD_DIR . '/inc/hesaplama-icerik.php';
	foreach ( dkd_arac_sluglari() as $k => $slug ) {
		if ( get_page_by_path( 'hesaplama-araclari/' . $slug ) ) {
			continue;
		}
		wp_insert_post( [
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_parent'  => $ana->ID,
			'post_title'   => dkd_araclar()[ $k ][0],
			'post_name'    => $slug,
			'post_excerpt' => $icerik[ $k ]['ozet'],
			'post_content' => $icerik[ $k ]['icerik'],
			'menu_order'   => array_search( $k, array_keys( dkd_arac_sluglari() ), true ),
			'meta_input'   => [ '_wp_page_template' => 'templates/hesaplama.php', '_dkd_arac' => $k ],
		] );
	}
}

// Sayfalarda özet alanı (spot için).
add_action( 'init', fn() => add_post_type_support( 'page', 'excerpt' ) );

// Hesaplama sayfasında ek stil (yalnızca bu sayfalarda).
add_action( 'wp_head', function () {
	if ( ! is_page_template( [ 'templates/hesaplama.php', 'templates/araclar.php' ] ) ) {
		return;
	}
	$css = (string) @file_get_contents( DKD_DIR . '/assets/css/hesaplama.css' ); // phpcs:ignore
	$css = preg_replace( [ '#/\*.*?\*/#s', '/\s*([{}:;,])\s*/', '/\s+/' ], [ '', '$1', ' ' ], $css );
	echo '<style id="dkd-hs">' . trim( $css ) . "</style>\n"; // phpcs:ignore
}, 4 );
