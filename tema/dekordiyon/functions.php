<?php
/**
 * Dekordiyon tema giriş dosyası.
 *
 * Görünümle ilgili her şey burada; site işlevleri (SEO, schema, reklam paneli)
 * mu-plugins/dekordiyon-site içinde durur ki tema değişse de kaybolmasın.
 */

defined( 'ABSPATH' ) || exit;

define( 'DKD_VER', '0.1.2' );
define( 'DKD_DIR', get_template_directory() );
define( 'DKD_URI', get_template_directory_uri() );

require DKD_DIR . '/inc/setup.php';
require DKD_DIR . '/inc/assets.php';
require DKD_DIR . '/inc/cleanup.php';
require DKD_DIR . '/inc/title-case.php';
require DKD_DIR . '/inc/template-tags.php';
require DKD_DIR . '/inc/icerik.php';
require DKD_DIR . '/inc/hesaplama.php';
