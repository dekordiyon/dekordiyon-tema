<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ] );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );

	register_nav_menus( [
		'ana'   => 'Ana menü (lacivert bant)',
		'mobil' => 'Mobil menü',
	] );

	// Görsel boyutları: kartlar 4:3, öne çıkan 16:9. Discover için en az 1200 px.
	add_image_size( 'dkd-kart', 480, 360, true );
	add_image_size( 'dkd-kart-2x', 960, 720, true );
	add_image_size( 'dkd-buyuk', 1200, 675, true );
	add_image_size( 'dkd-kucuk', 240, 180, true );

	$GLOBALS['content_width'] = 680;
} );

// Yüklemede en fazla 1600 px.
add_filter( 'big_image_size_threshold', fn() => 1600 );

// Yüklenen JPEG/PNG için WebP çıktısı (sunucu destekliyorsa AVIF).
add_filter( 'image_editor_output_format', function ( $formats ) {
	$hedef = ( function_exists( 'wp_image_editor_supports' ) && wp_image_editor_supports( [ 'mime_type' => 'image/avif' ] ) ) ? 'image/avif' : 'image/webp';
	$formats['image/jpeg'] = $hedef;
	$formats['image/png']  = $hedef;
	return $formats;
} );

// Okuma süresi (dakika), yazı kaydedilirken hesaplanır.
add_action( 'save_post_post', function ( $post_id ) {
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	$kelime = dkd_kelime( (string) get_post_field( 'post_content', $post_id ) );
	update_post_meta( $post_id, '_dkd_okuma', max( 1, (int) ceil( $kelime / 200 ) ) );
} );

// Boş arama (alt gezinmedeki "Ara") ana sayfa yerine arama sayfasını açar.
add_filter( 'request', function ( $q ) {
	if ( isset( $_GET['s'] ) && '' === trim( (string) wp_unslash( $_GET['s'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$q['s'] = '';
		$q['dkd_bos_arama'] = 1;
	}
	return $q;
} );
add_filter( 'query_vars', fn( $v ) => array_merge( $v, [ 'dkd_bos_arama' ] ) );
add_action( 'parse_query', function ( $q ) {
	if ( $q->is_main_query() && $q->get( 'dkd_bos_arama' ) ) {
		$q->is_search     = true;
		$q->is_home       = false;
		$q->set( 'post__in', [ 0 ] );
	}
} );
