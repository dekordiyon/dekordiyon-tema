<?php
/** Güvenlik (AIOS yerine): giriş denemesi sınırı, yazar adı gizleme, XML-RPC kapalı, güvenlik başlıkları. */
defined( 'ABSPATH' ) || exit;

// XML-RPC kapalı.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $h ) {
	unset( $h['X-Pingback'] );
	return $h;
} );

// Kullanıcı adlarını gizle: ?author=1 taraması ve REST kullanıcı listesi (giriş yapmamış ziyaretçiye).
add_action( 'template_redirect', function () {
	if ( isset( $_GET['author'] ) && ! is_admin() ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );
add_filter( 'rest_endpoints', function ( $e ) {
	if ( ! is_user_logged_in() ) {
		unset( $e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $e;
} );
add_filter( 'oembed_response_data', function ( $d ) {
	unset( $d['author_url'] );
	return $d;
} );

// Genel giriş hata mesajı.
add_filter( 'login_errors', fn() => 'Kullanıcı adı ya da parola hatalı.' );

// Giriş denemesi sınırı: aynı IP'den 15 dakikada 5 hatalı denemeden sonra 30 dakika bekleme.
function dkds_ip(): string {
	return preg_replace( '/[^0-9a-f:.]/i', '', (string) ( $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '' ) ); // phpcs:ignore
}
add_filter( 'authenticate', function ( $kullanici ) {
	if ( (int) get_transient( 'dkds_kilit_' . md5( dkds_ip() ) ) ) {
		return new WP_Error( 'dkds_kilit', 'Çok fazla hatalı deneme. Lütfen 30 dakika sonra tekrar deneyin.' );
	}
	return $kullanici;
}, 1 );
add_action( 'wp_login_failed', function () {
	$a = 'dkds_deneme_' . md5( dkds_ip() );
	$n = (int) get_transient( $a ) + 1;
	set_transient( $a, $n, 15 * MINUTE_IN_SECONDS );
	if ( $n >= 5 ) {
		set_transient( 'dkds_kilit_' . md5( dkds_ip() ), 1, 30 * MINUTE_IN_SECONDS );
		delete_transient( $a );
	}
} );

// Güvenlik başlıkları.
add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
} );

// Sürüm bilgisini gizle.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
