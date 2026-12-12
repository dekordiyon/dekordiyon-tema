<?php
/**
 * Başlık yazımı: Her Kelimenin İlk Harfi Büyük, bağlaçlar küçük.
 * Veritabanındaki başlık değişmez; yalnızca gösterimde uygulanır.
 * Örnek: "küçük banyoda büyük karo kullanılır mı?" → "Küçük Banyoda Büyük Karo Kullanılır mı?"
 */
defined( 'ABSPATH' ) || exit;

function dkd_tr_lower( string $s ): string {
	return mb_strtolower( strtr( $s, [ 'I' => 'ı', 'İ' => 'i' ] ), 'UTF-8' );
}

function dkd_tr_upper_first( string $w ): string {
	$ilk = mb_substr( $w, 0, 1, 'UTF-8' );
	$ilk = strtr( $ilk, [ 'i' => 'İ', 'ı' => 'I' ] );
	return mb_strtoupper( $ilk, 'UTF-8' ) . mb_substr( $w, 1, null, 'UTF-8' );
}

function dkd_baslik( string $metin ): string {
	/** Küçük kalacak kelimeler; panelden genişletilebilir. */
	$kucuk = apply_filters( 'dkd_baslik_kucuk_kelimeler', [ 've', 'ile', 'veya', 'ya', 'da', 'de', 'ki', 'mi', 'mı', 'mu', 'mü', 'ama', 'fakat', 'hem', 'ne' ] );
	$parca = preg_split( '/(\s+)/u', trim( $metin ), -1, PREG_SPLIT_DELIM_CAPTURE );
	$sira  = 0;
	foreach ( $parca as $i => $w ) {
		if ( '' === $w || preg_match( '/^\s+$/u', $w ) ) {
			continue;
		}
		// Ortasında büyük harf olan marka adları (YouTube, iPhone) olduğu gibi kalır.
		if ( preg_match( '/^.\X*\p{Lu}/u', $w ) && preg_match( '/\p{Ll}/u', $w ) ) {
			$sira++;
			continue;
		}
		$alt  = dkd_tr_lower( $w );
		$saf  = preg_replace( '/[^\p{L}]/u', '', $alt );
		if ( $sira > 0 && in_array( $saf, $kucuk, true ) ) {
			$parca[ $i ] = $alt;
		} else {
			// Baştaki tırnak/parantez gibi işaretleri atlayıp ilk harfi büyüt.
			$parca[ $i ] = preg_replace_callback( '/^([^\p{L}\p{N}]*)(\p{L})/u', fn( $m ) => $m[1] . dkd_tr_upper_first( $m[2] ), $alt );
		}
		$sira++;
	}
	return implode( '', $parca );
}

// Ön yüzde yazı ve sayfa başlıklarına uygula (panelde ve beslemede değil).
add_filter( 'the_title', function ( $title, $id = 0 ) {
	if ( is_admin() || is_feed() || '' === $title ) {
		return $title;
	}
	return dkd_baslik( $title );
}, 10, 2 );

// <title> etiketine de uygula.
add_filter( 'document_title_parts', function ( $parts ) {
	if ( ! empty( $parts['title'] ) ) {
		$parts['title'] = dkd_baslik( $parts['title'] );
	}
	return $parts;
} );
