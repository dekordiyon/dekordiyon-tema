<?php
/**
 * Plugin Name: Dekordiyon Site
 * Description: Dekordiyon'un eklentisiz altyapısı: panel ayarları, reklam alanları, SEO, popüler yazı sayacı, yönlendirmeler, güvenlik ve önbellek.
 * Version: 0.1.0
 * Author: Dekordiyon
 *
 * Kurulum: bu dosya ve "dekordiyon-site" klasörü wp-content/mu-plugins/ içine kopyalanır.
 */
defined( 'ABSPATH' ) || exit;

define( 'DKDS_VER', '0.1.0' );
define( 'DKDS_DIR', __DIR__ . '/dekordiyon-site' );

foreach ( [ 'ayarlar', 'reklam', 'seo', 'populer', 'video', 'ucretli', 'genel', 'guvenlik', 'onbellek', 'analitik', 'yonlendirme', 'yazar', 'meta-kutusu', 'aktarim' ] as $dosya ) {
	require DKDS_DIR . '/inc/' . $dosya . '.php';
}
