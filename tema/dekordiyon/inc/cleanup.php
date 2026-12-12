<?php
/**
 * Gereksiz çekirdek çıktılarını kapatır (Perfmatters'ın yaptığı işin karşılığı).
 */
defined( 'ABSPATH' ) || exit;

// Emoji betiği ve stilleri.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

// Başlıktaki gereksiz etiketler.
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'feed_links_extra', 3 );

// oEmbed ön uç betiği.
add_action( 'wp_footer', function () {
	wp_dequeue_script( 'wp-embed' );
} );

// Ön uçta blok kütüphanesi stilleri: yalnızca kullanılan blokların stili yüklenir.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

// Tema renk/aralık değişkenleri (global styles) kullanılmıyor: tema kendi CSS'ini basıyor.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );

// Temanın zaten biçimlendirdiği blokların çekirdek stilleri basılmaz. Görsel, galeri, sütun, tablo gibi
// blokların stilleri yalnızca o blok sayfada varsa yüklenir (ayrı blok stilleri açık).
add_action( 'wp_enqueue_scripts', function () {
	foreach ( [ 'classic-theme-styles', 'global-styles', 'wp-block-library', 'wp-block-heading', 'wp-block-paragraph', 'wp-block-list', 'wp-block-embed', 'wp-block-details', 'wp-block-shortcode' ] as $h ) {
		wp_dequeue_style( $h );
	}
}, 100 );
add_action( 'wp_footer', function () {
	foreach ( [ 'wp-block-heading', 'wp-block-paragraph', 'wp-block-list', 'wp-block-embed', 'wp-block-details' ] as $h ) {
		wp_dequeue_style( $h );
	}
}, 1 );
add_filter( 'render_block', function ( $html, $b ) {
	// Tek tek bloklar stillerini render sırasında kuyruğa ekler; temanın karşıladıklarını geri al.
	if ( in_array( $b['blockName'] ?? '', [ 'core/heading', 'core/paragraph', 'core/list', 'core/embed', 'core/details' ], true ) ) {
		wp_dequeue_style( 'wp-block-' . substr( $b['blockName'], 5 ) );
	}
	return $html;
}, 99, 2 );

// Ön uçta jQuery yok.
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_admin() ) {
		wp_deregister_script( 'jquery' );
	}
}, 1 );
