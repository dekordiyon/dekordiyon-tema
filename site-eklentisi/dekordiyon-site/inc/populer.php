<?php
/**
 * Popüler Yazılar: en çok okunan yazılar (son 30 gün).
 * Sayım tarayıcıdan küçük bir istekle yapılır; önbellekli sayfalarda da çalışır.
 */
defined( 'ABSPATH' ) || exit;

function dkds_okunma_tablosu(): string {
	global $wpdb;
	return $wpdb->prefix . 'dkds_okunma';
}

/** Tabloyu kurar (bir kez). */
add_action( 'init', function () {
	if ( get_option( 'dkds_db' ) === '1' ) {
		return;
	}
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( 'CREATE TABLE ' . dkds_okunma_tablosu() . " (
		post_id bigint(20) unsigned NOT NULL,
		gun date NOT NULL,
		sayi int(10) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY  (post_id,gun),
		KEY gun (gun)
	) {$wpdb->get_charset_collate()};" );
	update_option( 'dkds_db', '1', true );
} );

add_action( 'rest_api_init', function () {
	register_rest_route( 'dkds/v1', '/say', [
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			$id = (int) $r->get_param( 'id' );
			if ( ! $id || 'publish' !== get_post_status( $id ) || 'post' !== get_post_type( $id ) ) {
				return new WP_REST_Response( null, 204 );
			}
			// Tarayıcı her sayfa görüntülemesinde en fazla bir kez, 10 saniye sonra gönderir.
			global $wpdb;
			$wpdb->query( $wpdb->prepare( 'INSERT INTO ' . dkds_okunma_tablosu() . ' (post_id,gun,sayi) VALUES (%d,%s,1) ON DUPLICATE KEY UPDATE sayi=sayi+1', $id, wp_date( 'Y-m-d' ) ) ); // phpcs:ignore
			return new WP_REST_Response( null, 204 );
		},
	] );
} );

/**
 * En çok okunan yazı kimlikleri.
 *
 * @param int $adet Kaç yazı.
 * @param int $gun  Kaç günlük okunma.
 */
function dkds_populer( int $adet = 6, int $gun = 30 ): array {
	$anahtar = 'dkds_populer_' . $adet . '_' . $gun;
	$ids     = get_transient( $anahtar );
	if ( false === $ids ) {
		global $wpdb;
		$ids = array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare(
			'SELECT o.post_id FROM ' . dkds_okunma_tablosu() . " o JOIN {$wpdb->posts} p ON p.ID=o.post_id AND p.post_status='publish' WHERE o.gun >= %s GROUP BY o.post_id ORDER BY SUM(o.sayi) DESC LIMIT %d", // phpcs:ignore
			wp_date( 'Y-m-d', time() - $gun * DAY_IN_SECONDS ),
			$adet
		) ) );
		// Yeterli veri yoksa (ilk günler) liste boş döner; tema son yazıları gösterir.
		$ids = count( $ids ) >= $adet ? $ids : [];
		set_transient( $anahtar, $ids, 3 * HOUR_IN_SECONDS );
	}
	return $ids;
}

// 120 günden eski satırları temizle.
add_action( 'dkds_gunluk', function () {
	global $wpdb;
	$wpdb->query( $wpdb->prepare( 'DELETE FROM ' . dkds_okunma_tablosu() . ' WHERE gun < %s', wp_date( 'Y-m-d', time() - 120 * DAY_IN_SECONDS ) ) ); // phpcs:ignore
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dkds_gunluk' ) ) {
		wp_schedule_event( strtotime( 'tomorrow 04:00' ), 'daily', 'dkds_gunluk' );
	}
} );
