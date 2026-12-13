<?php
/**
 * Plugin Name: Dekordiyon Site
 * Description: Dekordiyon'un eklentisiz altyapısı: panel ayarları, reklam alanları, SEO, popüler yazı sayacı, yönlendirmeler, güvenlik ve önbellek.
 * Version: 0.1.2
 * Author: Dekordiyon
 *
 * Kurulum: Eklentiler › Yeni ekle › Eklenti yükle ile dekordiyon-site.zip yüklenir ve etkinleştirilir.
 * (İsteğe bağlı: bu dosya ve "dekordiyon-site" klasörü wp-content/mu-plugins/ içine kopyalanarak
 *  kapatılamayan zorunlu eklenti olarak da kullanılabilir.)
 */
defined( 'ABSPATH' ) || exit;
if ( defined( 'DKDS_VER' ) ) {
	return; // iki kez yüklenmesin
}

define( 'DKDS_VER', '0.1.2' );
define( 'DKDS_DIR', is_dir( __DIR__ . '/dekordiyon-site/inc' ) ? __DIR__ . '/dekordiyon-site' : __DIR__ );

foreach ( [ 'ayarlar', 'reklam', 'seo', 'populer', 'video', 'ucretli', 'genel', 'guvenlik', 'onbellek', 'analitik', 'yonlendirme', 'yazar', 'meta-kutusu', 'aktarim' ] as $dosya ) {
	require DKDS_DIR . '/inc/' . $dosya . '.php';
}
