<?php
/**
 * LiteSpeed sunucu önbelleği (LiteSpeed Cache eklentisi olmadan).
 * Sunucuda önbellek modülü açık olmalı ve .htaccess'e şu satırlar eklenmeli (README'de var):
 *   <IfModule LiteSpeed>
 *   CacheLookup on
 *   </IfModule>
 * Test kopyasında "X-LiteSpeed-Cache: hit" başlığı görülmezse LiteSpeed Cache eklentisi tek istisna olarak kurulur.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'send_headers', function () {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$hayir = is_user_logged_in() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) || is_preview() || is_search() || isset( $_GET['preview'] ); // phpcs:ignore
	if ( $hayir ) {
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
		return;
	}
} );

// Şablon belirlendikten sonra süre ve etiket.
add_action( 'template_redirect', function () {
	if ( is_user_logged_in() || is_search() || is_preview() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) { // phpcs:ignore
		return;
	}
	$sure = is_404() ? 3600 : ( is_front_page() ? 3600 : 86400 );
	header( 'X-LiteSpeed-Cache-Control: public,max-age=' . $sure );
	header( 'X-LiteSpeed-Tag: dkd' );
}, 99 );

function dkds_litespeed_temizle(): void {
	if ( ! headers_sent() ) {
		header( 'X-LiteSpeed-Purge: *', false );
	}
}

// Yazı yayımlanınca/güncellenince ya da menü değişince tüm önbelleği temizle (içerik sitesi, en güvenlisi).
add_action( 'transition_post_status', function ( $yeni, $eski, $p ) {
	if ( ( 'publish' === $yeni || 'publish' === $eski ) && in_array( $p->post_type, [ 'post', 'page' ], true ) ) {
		dkds_litespeed_temizle();
		delete_transient( 'dkds_populer_6_30' );
	}
}, 10, 3 );
add_action( 'post_updated', function ( $id ) {
	if ( 'publish' === get_post_status( $id ) ) {
		dkds_litespeed_temizle();
	}
} );
foreach ( [ 'wp_update_nav_menu', 'edited_term', 'switch_theme', 'customize_save_after' ] as $k ) {
	add_action( $k, 'dkds_litespeed_temizle' );
}

// Gece sponsor tarihleri değişmiş olabilir: her gün 00:05'te temizle (tarayıcı tarafında da kontrol var).
add_action( 'dkds_gece', 'dkds_litespeed_temizle' );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dkds_gece' ) ) {
		wp_schedule_event( strtotime( 'tomorrow 00:05' ), 'daily', 'dkds_gece' );
	}
} );
