<?php
/** Genel: yorumlar tamamen kapalı, gereksiz özellikler kapalı. */
defined( 'ABSPATH' ) || exit;

// Yorumlar kapalı.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );
add_action( 'init', function () {
	foreach ( get_post_types() as $t ) {
		remove_post_type_support( $t, 'comments' );
		remove_post_type_support( $t, 'trackbacks' );
	}
} );
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
	remove_submenu_page( 'options-general.php', 'options-discussion.php' );
} );
add_action( 'admin_bar_menu', fn( $b ) => $b->remove_node( 'comments' ), 99 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );
add_action( 'template_redirect', function () {
	if ( is_comment_feed() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
add_filter( 'rest_endpoints', function ( $e ) {
	unset( $e['/wp/v2/comments'], $e['/wp/v2/comments/(?P<id>[\d]+)'] );
	return $e;
} );

// Kendine geri bildirim yok, sürüm sayısı sınırlı.
add_action( 'pre_ping', function ( &$l ) {
	$l = array_filter( $l, fn( $u ) => 0 !== strpos( $u, home_url() ) );
} );
add_filter( 'wp_revisions_to_keep', fn() => 10 );

// Kalp atışı (Heartbeat) seyrek.
add_filter( 'heartbeat_settings', function ( $s ) {
	$s['interval'] = 60;
	return $s;
} );

// Ek görsel sayfaları yazıya ya da dosyaya yönlenir (ince içerik oluşmaz).
add_action( 'template_redirect', function () {
	if ( is_attachment() ) {
		$ust = wp_get_post_parent_id( get_queried_object_id() );
		wp_safe_redirect( $ust ? get_permalink( $ust ) : wp_get_attachment_url( get_queried_object_id() ), 301 );
		exit;
	}
} );

/** Site önbelleğini ve geçici popüler listesini temizler. */
function dkds_onbellek_temizle(): void {
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_dkds\_populer\_%' OR option_name LIKE '\_transient\_timeout\_dkds\_populer\_%'" ); // phpcs:ignore
	if ( function_exists( 'dkds_litespeed_temizle' ) ) {
		dkds_litespeed_temizle();
	}
}
