<?php
/**
 * Yazı içeriği işleme: İçindekiler için H2 kimlikleri, yazı içi 3 reklam,
 * hafif YouTube kutusu, hesaplama aracı kutusu kısa kodu.
 */
defined( 'ABSPATH' ) || exit;

/** İçindekiler için toplanan başlıklar: [ [id, metin], ... ] */
function dkd_basliklar( ?array $yeni = null ): array {
	static $b = [];
	if ( null !== $yeni ) {
		$b = $yeni;
	}
	return $b;
}

/** Türkçe karakterleri sadeleştirip kimlik üretir. */
function dkd_kimlik( string $metin, array &$kullanilan ): string {
	$metin = strtr( wp_strip_all_tags( $metin ), [ 'ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's', 'ğ' => 'g', 'Ğ' => 'g', 'ü' => 'u', 'Ü' => 'u', 'ö' => 'o', 'Ö' => 'o', 'ç' => 'c', 'Ç' => 'c' ] );
	$k     = sanitize_title( $metin ) ?: 'bolum';
	$k     = preg_replace( '/^\d+-/', '', $k ) ?: $k;
	$aday  = $k;
	$i     = 2;
	while ( isset( $kullanilan[ $aday ] ) ) {
		$aday = $k . '-' . $i++;
	}
	$kullanilan[ $aday ] = true;
	return $aday;
}

/** H2'lere kimlik ekler ve başlıkları toplar. */
function dkd_h2_kimlik( string $html ): string {
	$kullanilan = [];
	$liste      = [];
	$html       = preg_replace_callback(
		'#<h2(\s[^>]*)?>(.*?)</h2>#is',
		function ( $m ) use ( &$kullanilan, &$liste ) {
			$ozellik = $m[1] ?? '';
			if ( preg_match( '/\sid="([^"]+)"/', $ozellik, $v ) ) {
				$id = $v[1];
			} else {
				$id       = dkd_kimlik( $m[2], $kullanilan );
				$ozellik .= ' id="' . esc_attr( $id ) . '"';
			}
			$liste[] = [ $id, trim( wp_strip_all_tags( $m[2] ) ) ];
			return '<h2' . $ozellik . '>' . $m[2] . '</h2>';
		},
		$html
	);
	dkd_basliklar( $liste );
	return $html;
}

/**
 * Üst düzey paragrafların bitiş konumları (iç içe liste, tablo, alıntı içindekiler sayılmaz).
 * Dönen dizi: her paragraf için </p> sonrası bayt konumu.
 */
function dkd_paragraf_sonlari( string $html ): array {
	$kapsayici = 'div|blockquote|figure|table|ul|ol|details|section|aside';
	preg_match_all( '#<(/?)(' . $kapsayici . '|p)\b[^>]*>#i', $html, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
	$derinlik = 0;
	$sonlar   = [];
	foreach ( $m as $t ) {
		$kapanis = '/' === $t[1][0];
		$etiket  = strtolower( $t[2][0] );
		if ( 'p' === $etiket ) {
			if ( $kapanis && 0 === $derinlik ) {
				$sonlar[] = $t[0][1] + strlen( $t[0][0] );
			}
			continue;
		}
		$derinlik += $kapanis ? -1 : 1;
		$derinlik  = max( 0, $derinlik );
	}
	return $sonlar;
}

/**
 * Yazı içi reklam yerleri.
 * 1. reklam: 3. paragraftan sonra. 2. reklam: yazının ortası. 3. reklam: SSS başlığından hemen önce, yoksa ~%80.
 * Reklamlar arasında en az 4 paragraf olur. 600 kelime altı 1, 600–1200 arası 2, üstü 3 reklam.
 */
function dkd_yazi_ici_reklam( string $html ): string {
	if ( get_post_meta( get_the_ID(), '_dkd_reklamsiz', true ) ) {
		return $html;
	}
	$kelime = dkd_kelime( $html );
	$adet   = $kelime < 600 ? 1 : ( $kelime <= 1200 ? 2 : 3 );
	$sonlar = dkd_paragraf_sonlari( $html );
	$p      = count( $sonlar );
	if ( $p < 4 ) {
		return $html;
	}

	// SSS başlığı: bu başlıktan hemen önceki paragrafın sonu 3. reklamın yeri olur.
	$sss = null;
	if ( preg_match( '#<h2[^>]*>[^<]*(Sık Sorulan|Sıkça Sorulan|SSS)#iu', $html, $h, PREG_OFFSET_CAPTURE ) ) {
		$sss = $h[0][1];
	}

	$hedef = [ 3 ];
	if ( $adet >= 2 ) {
		$hedef[] = (int) round( $p * 0.5 );
	}
	if ( $adet >= 3 ) {
		$uc = (int) round( $p * 0.8 );
		if ( null !== $sss ) {
			foreach ( $sonlar as $i => $son ) {
				if ( $son <= $sss ) {
					$uc = $i + 1;
				}
			}
		}
		$hedef[] = $uc;
	}

	$secilen = [];
	$onceki  = -10;
	foreach ( $hedef as $sira ) {
		$sira = max( $sira, $onceki + 4 );
		if ( $sira >= $p ) { // son paragraftan sonra reklam koyulmaz
			break;
		}
		$secilen[] = $sira;
		$onceki    = $sira;
	}

	// Sondan başa doğru ekle ki konumlar kaymasın.
	foreach ( array_reverse( $secilen, true ) as $n => $sira ) {
		$ad = dkd_reklam( 'yazi_ici_' . ( $n + 1 ), '336x280' );
		if ( ! $ad ) {
			continue;
		}
		$konum = $sonlar[ $sira - 1 ];
		$html  = substr( $html, 0, $konum ) . '<div class="inad">' . $ad . '</div>' . substr( $html, $konum );
	}
	return $html;
}

/** YouTube gömmelerini tıklayınca yüklenen hafif kutuya çevirir. */
function dkd_youtube_kutu( string $id, string $baslik = 'YouTube videosu' ): string {
	$id = preg_replace( '/[^\w-]/', '', $id );
	return sprintf(
		'<button type="button" class="yt" data-yt="%1$s" aria-label="%2$s"><img src="https://i.ytimg.com/vi/%1$s/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async"><span class="oy" aria-hidden="true"></span></button>',
		esc_attr( $id ),
		esc_attr( 'Videoyu oynat: ' . $baslik )
	);
}

function dkd_youtube_id( string $url ): string {
	if ( preg_match( '#(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([\w-]{11})#', $url, $m ) ) {
		return $m[1];
	}
	return '';
}

// Blok düzenleyici YouTube gömmesi.
add_filter( 'render_block_core/embed', function ( $html, $blok ) {
	if ( 'youtube' !== ( $blok['attrs']['providerNameSlug'] ?? '' ) ) {
		return $html;
	}
	$id = dkd_youtube_id( (string) ( $blok['attrs']['url'] ?? '' ) );
	if ( ! $id ) {
		return $html;
	}
	$alt = '';
	if ( preg_match( '#<figcaption[^>]*>.*?</figcaption>#s', $html, $m ) ) {
		$alt = $m[0];
	}
	return '<figure class="video">' . dkd_youtube_kutu( $id ) . $alt . '</figure>';
}, 10, 2 );

// Klasik düzenleyicide düz bağlantı ile gelen oEmbed.
add_filter( 'embed_oembed_html', function ( $html, $url ) {
	$id = dkd_youtube_id( (string) $url );
	return $id ? '<figure class="video">' . dkd_youtube_kutu( $id ) . '</figure>' : $html;
}, 10, 2 );

// Elle yapıştırılmış YouTube iframe'leri.
add_filter( 'the_content', function ( $html ) {
	return preg_replace_callback(
		'#<iframe[^>]+src="([^"]*youtube[^"]*)"[^>]*>\s*</iframe>#i',
		fn( $m ) => ( $id = dkd_youtube_id( $m[1] ) ) ? dkd_youtube_kutu( $id ) : $m[0],
		$html
	);
}, 9 );

// Yazı sayfasında: kimlikler ve reklamlar (shortcode ve bloklar işlendikten sonra).
add_filter( 'the_content', function ( $html ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$html = dkd_h2_kimlik( $html );
	return dkd_yazi_ici_reklam( $html );
}, 20 );

/**
 * [hesaplama arac="boya" metin="Salonunuz için kaç litre boya gerektiğini hesaplayın."]
 * Yazı içinde ilgili hesaplama aracına giden kutu.
 */
add_shortcode( 'hesaplama', function ( $a ) {
	$a      = shortcode_atts( [ 'arac' => 'boya', 'metin' => '' ], $a, 'hesaplama' );
	$liste  = dkd_araclar();
	$anahtar = sanitize_key( $a['arac'] );
	if ( ! isset( $liste[ $anahtar ] ) ) {
		return '';
	}
	[ $ad, $aciklama ] = $liste[ $anahtar ];
	return sprintf(
		'<a class="tcta" href="%s"><i>%s</i><div><b>%s</b><span>%s</span></div><em>Hesapla →</em></a>',
		esc_url( dkd_arac_url( $anahtar ) ),
		dkd_ikon( $anahtar ),
		esc_html( $ad ),
		esc_html( $a['metin'] ?: $aciklama )
	);
} );
