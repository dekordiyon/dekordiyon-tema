<?php
/**
 * Panel: Ayarlar > Dekordiyon. Tüm ayarlar tek seçenekte (dkds_ayarlar) tutulur.
 */
defined( 'ABSPATH' ) || exit;

/** Reklam alanları: anahtar => [ ad, boyut açıklaması ]. */
function dkds_reklam_alanlari(): array {
	return [
		'sponsor_bandi'   => [ 'Üst sponsor bandı', '970×90 masaüstü, 728×90 tablet, 320×100 mobil' ],
		'kenar_1'         => [ 'Kenar çubuğu 1', '300×250 · ana sayfa/kategori 3. hücre, mobilde yazar kutusu altı' ],
		'kenar_2'         => [ 'Kenar çubuğu 2', '300×250 · ana sayfa/kategori 6. hücre' ],
		'kenar_3'         => [ 'Kenar çubuğu 3', '300×600 yazı sayfasında sabit; ızgarada ve mobilde 300×250' ],
		'yazi_ici_1'      => [ 'Yazı içi 1', '336×280 (mobil 300×250) · 3. paragraf sonrası' ],
		'yazi_ici_2'      => [ 'Yazı içi 2', '336×280 (mobil 300×250) · yazının ortası' ],
		'yazi_ici_3'      => [ 'Yazı içi 3', '336×280 (mobil 300×250) · SSS öncesi ya da ~%80' ],
		'hesaplama_sonuc' => [ 'Hesaplama sonucu altı', '336×280 (mobil 300×250)' ],
	];
}

function dkds_varsayilanlar(): array {
	return [
		'adsense_pub'     => 'ca-pub-5955121757133500',
		'ads_txt'         => 'google.com, pub-5955121757133500, DIRECT, f08c47fec0942fa0',
		'reklam_acik'     => 1,
		'reklam_yukleme'  => 'etkilesim',
		'reklam_gecikme'  => 6,
		'iletisim_url'    => '',
		'reklam_url'      => '',
		'kategoriler_url' => '',
		'araclar_sayfa'   => '',
		'sosyal_fb'       => 'https://www.facebook.com/groups/evdekorasyonufikirleri/',
		'sosyal_pi'       => 'https://tr.pinterest.com/dekordiyon/',
		'sosyal_ig'       => 'https://www.instagram.com/ev_dekorasyonu_dekordiyon/',
		'sosyal_yt'       => 'https://www.youtube.com/@dekordiyon',
		'ga4'             => '',
		'cf_token'        => '',
		'cerez_bilgi'     => 1,
		'seo_ayrac'       => '-',
		'ekip_modu'       => 1,
		'ekip_ad'         => 'Dekordiyon Yayın Ekibi',
		'ekip_bio'        => 'Ev dekorasyonu, mobilya ve inşaat alanında uzman bakış açısıyla fikirler paylaşıyoruz.',
		'ekip_url'        => '',
		'video_baslik'    => 'Videolu Anlatımlar',
		'videolar'        => [ [ '', '' ], [ '', '' ], [ '', '' ] ],
		'ucretli'         => '',
		'reklamlar'       => [],
		'hesap'           => [],
	];
}

/** Hesaplama araçlarında panelden değiştirilebilen değerler: anahtar => [ etiket, birim, varsayılan ]. */
function dkds_hesap_alanlari(): array {
	return [
		'boyaVerim'   => [ 'Boya verimi', 'm²/lt', 10 ],
		'astarVerim'  => [ 'Astar verimi', 'm²/lt', 12 ],
		'kovalar'     => [ 'Kova boyları (virgülle)', 'lt', '2.5, 7.5, 15' ],
		'boyaFire'    => [ 'Boya fire payı', '%', 10 ],
		'fayansFire'  => [ 'Fayans fire (düz)', '%', 10 ],
		'caprazFire'  => [ 'Fayans fire (çapraz)', '%', 15 ],
		'kutuM2'      => [ 'Bir kutudaki fayans', 'm²', 1.44 ],
		'yapistirici' => [ 'Seramik yapıştırıcısı', 'kg/m²', 5 ],
		'ruloBoy'     => [ 'Duvar kağıdı rulo boyu', 'm', 10.05 ],
		'kumasEni'    => [ 'Perde kumaşı top eni (boy)', 'cm', 300 ],
		'yanPay'      => [ 'Perde yan kıvrım (kanat başı)', 'cm', 10 ],
		'altUstPay'   => [ 'Perde alt+üst pay', 'cm', 20 ],
	];
}

/** Ayar oku. */
function dkds_ayar( string $anahtar, $varsayilan = null ) {
	static $a = null;
	if ( null === $a ) {
		$a = wp_parse_args( (array) get_option( 'dkds_ayarlar', [] ), dkds_varsayilanlar() );
	}
	$v = $a[ $anahtar ] ?? null;
	if ( null === $v || '' === $v ) {
		return $varsayilan ?? ( dkds_varsayilanlar()[ $anahtar ] ?? '' );
	}
	return $v;
}

add_action( 'admin_menu', function () {
	add_options_page( 'Dekordiyon', 'Dekordiyon', 'manage_options', 'dekordiyon', 'dkds_panel' );
} );

add_action( 'admin_init', function () {
	register_setting( 'dkds', 'dkds_ayarlar', [ 'sanitize_callback' => 'dkds_temizle', 'autoload' => true ] );
} );

/** Gelen formu temizler. Sekmeler ayrı kaydedildiği için önceki değerlerle birleştirilir. */
function dkds_temizle( $g ): array {
	$eski = wp_parse_args( (array) get_option( 'dkds_ayarlar', [] ), dkds_varsayilanlar() );
	$g    = (array) $g;
	$y    = $eski;
	$sekme = sanitize_key( $g['_sekme'] ?? '' );
	if ( '' === $sekme ) { // kod içinden update_option ile gelen kayıt (ör. aktarım)
		return wp_parse_args( $g, $eski );
	}

	if ( 'genel' === $sekme ) {
		foreach ( [ 'iletisim_url', 'reklam_url', 'kategoriler_url', 'araclar_sayfa', 'sosyal_fb', 'sosyal_pi', 'sosyal_ig', 'sosyal_yt' ] as $k ) {
			$y[ $k ] = esc_url_raw( trim( (string) ( $g[ $k ] ?? '' ) ) );
		}
		$y['ga4']         = preg_replace( '/[^A-Z0-9-]/', '', strtoupper( (string) ( $g['ga4'] ?? '' ) ) );
		$y['cf_token']    = preg_replace( '/[^a-f0-9]/', '', strtolower( (string) ( $g['cf_token'] ?? '' ) ) );
		$y['cerez_bilgi'] = empty( $g['cerez_bilgi'] ) ? 0 : 1;
		$y['seo_ayrac']   = sanitize_text_field( $g['seo_ayrac'] ?? '-' ) ?: '-';
		$y['ekip_modu']   = empty( $g['ekip_modu'] ) ? 0 : 1;
		$y['ekip_ad']     = sanitize_text_field( $g['ekip_ad'] ?? '' );
		$y['ekip_bio']    = sanitize_textarea_field( $g['ekip_bio'] ?? '' );
		$y['ekip_url']    = esc_url_raw( trim( (string) ( $g['ekip_url'] ?? '' ) ) );
	}
	if ( 'reklam' === $sekme ) {
		$y['adsense_pub']    = preg_replace( '/[^a-z0-9-]/', '', strtolower( (string) ( $g['adsense_pub'] ?? '' ) ) );
		$y['ads_txt']        = sanitize_textarea_field( $g['ads_txt'] ?? '' );
		$y['reklam_acik']    = empty( $g['reklam_acik'] ) ? 0 : 1;
		$y['reklam_yukleme'] = in_array( $g['reklam_yukleme'] ?? '', [ 'etkilesim', 'hemen' ], true ) ? $g['reklam_yukleme'] : 'etkilesim';
		$y['reklam_gecikme'] = max( 0, min( 30, (int) ( $g['reklam_gecikme'] ?? 6 ) ) );
		$y['reklamlar']      = [];
		foreach ( dkds_reklam_alanlari() as $alan => $_ ) {
			$r = (array) ( $g['reklamlar'][ $alan ] ?? [] );
			$y['reklamlar'][ $alan ] = [
				'acik'      => empty( $r['acik'] ) ? 0 : 1,
				'adsense'   => current_user_can( 'unfiltered_html' ) ? trim( (string) ( $r['adsense'] ?? '' ) ) : '',
				'sponsor'   => current_user_can( 'unfiltered_html' ) ? trim( (string) ( $r['sponsor'] ?? '' ) ) : '',
				'baslangic' => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $r['baslangic'] ?? '' ) ? $r['baslangic'] : '',
				'bitis'     => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $r['bitis'] ?? '' ) ? $r['bitis'] : '',
			];
		}
	}
	if ( 'icerik' === $sekme ) {
		$y['video_baslik'] = sanitize_text_field( $g['video_baslik'] ?? '' );
		$y['videolar']     = [];
		for ( $i = 0; $i < 3; $i++ ) {
			$y['videolar'][] = [ esc_url_raw( trim( (string) ( $g['videolar'][ $i ][0] ?? '' ) ) ), sanitize_text_field( $g['videolar'][ $i ][1] ?? '' ) ];
		}
		$y['ucretli']        = sanitize_textarea_field( $g['ucretli'] ?? '' );
		dkds_yonlendirme_kaydet( sanitize_textarea_field( $g['yonlendirmeler'] ?? '' ) );
		unset( $y['yonlendirmeler'] );
	}
	if ( 'hesap' === $sekme ) {
		$y['hesap'] = [];
		foreach ( dkds_hesap_alanlari() as $k => $_ ) {
			$v = trim( (string) ( $g['hesap'][ $k ] ?? '' ) );
			if ( '' === $v ) {
				continue;
			}
			$y['hesap'][ $k ] = 'kovalar' === $k ? preg_replace( '/[^0-9., ]/', '', $v ) : (float) str_replace( ',', '.', $v );
		}
	}
	dkds_onbellek_temizle();
	return $y;
}

function dkds_panel(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$sekmeler = [ 'genel' => 'Genel', 'reklam' => 'Reklam alanları', 'icerik' => 'Video, bağlantılar, yönlendirmeler', 'hesap' => 'Hesaplama araçları', 'araclar' => 'Aktarım' ];
	$sekme    = sanitize_key( $_GET['sekme'] ?? 'genel' ); // phpcs:ignore WordPress.Security.NonceVerification
	$sekme    = isset( $sekmeler[ $sekme ] ) ? $sekme : 'genel';
	$a        = wp_parse_args( (array) get_option( 'dkds_ayarlar', [] ), dkds_varsayilanlar() );
	$a['yonlendirmeler'] = 'icerik' === $sekme ? dkds_yonlendirme_metni() : '';
	$ad       = fn( $k ) => 'dkds_ayarlar[' . $k . ']';
	echo '<div class="wrap"><h1>Dekordiyon</h1><nav class="nav-tab-wrapper">';
	foreach ( $sekmeler as $k => $etiket ) {
		printf( '<a class="nav-tab%s" href="%s">%s</a>', $k === $sekme ? ' nav-tab-active' : '', esc_url( admin_url( 'options-general.php?page=dekordiyon&sekme=' . $k ) ), esc_html( $etiket ) );
	}
	echo '</nav>';

	if ( 'araclar' === $sekme ) {
		dkds_aktarim_paneli();
		echo '</div>';
		return;
	}

	echo '<form method="post" action="options.php">';
	settings_fields( 'dkds' );
	printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $ad( '_sekme' ) ), esc_attr( $sekme ) );
	echo '<table class="form-table" role="presentation">';

	$metin = function ( $k, $etiket, $aciklama = '', $tur = 'url' ) use ( $a, $ad ) {
		printf( '<tr><th><label for="dk-%1$s">%2$s</label></th><td><input class="regular-text" type="%5$s" id="dk-%1$s" name="%3$s" value="%4$s">%6$s</td></tr>',
			esc_attr( $k ), esc_html( $etiket ), esc_attr( $ad( $k ) ), esc_attr( (string) $a[ $k ] ), esc_attr( $tur ),
			$aciklama ? '<p class="description">' . esc_html( $aciklama ) . '</p>' : '' );
	};
	$kutu = function ( $k, $etiket, $aciklama = '' ) use ( $a, $ad ) {
		printf( '<tr><th>%s</th><td><label><input type="checkbox" name="%s" value="1"%s> %s</label></td></tr>', esc_html( $etiket ), esc_attr( $ad( $k ) ), checked( ! empty( $a[ $k ] ), true, false ), esc_html( $aciklama ) );
	};
	$alan = function ( $k, $etiket, $aciklama = '', $satir = 6 ) use ( $a, $ad ) {
		printf( '<tr><th><label for="dk-%1$s">%2$s</label></th><td><textarea class="large-text code" rows="%5$d" id="dk-%1$s" name="%3$s">%4$s</textarea>%6$s</td></tr>',
			esc_attr( $k ), esc_html( $etiket ), esc_attr( $ad( $k ) ), esc_textarea( (string) $a[ $k ] ), $satir,
			$aciklama ? '<p class="description">' . esc_html( $aciklama ) . '</p>' : '' );
	};

	if ( 'genel' === $sekme ) {
		$metin( 'iletisim_url', 'İletişim sayfası', 'Boş bırakılırsa /iletisim/' );
		$metin( 'reklam_url', 'Reklam Verin sayfası', 'Boş bırakılırsa /reklam/' );
		$metin( 'kategoriler_url', 'Kategoriler sayfası (alt gezinme)', 'Boş bırakılırsa /kategoriler/' );
		$metin( 'araclar_sayfa', 'Hesaplama Araçları sayfası', 'Boş bırakılırsa /hesaplama-araclari/' );
		$metin( 'sosyal_fb', 'Facebook' );
		$metin( 'sosyal_pi', 'Pinterest' );
		$metin( 'sosyal_ig', 'Instagram' );
		$metin( 'sosyal_yt', 'YouTube' );
		$metin( 'ga4', 'Google Analytics 4 ölçüm kimliği', 'G-XXXXXXX. Ziyaretçi sayfayla etkileşime geçince yüklenir, hızı etkilemez.', 'text' );
		$metin( 'cf_token', 'Cloudflare Web Analytics anahtarı', 'Cloudflare panelinde otomatik ekleme açıksa boş bırakın.', 'text' );
		$kutu( 'cerez_bilgi', 'Çerez bilgilendirmesi', 'Türkiye ziyaretçileri için alt köşede küçük bilgilendirme göster (AB ziyaretçilerine Google onay penceresi çıkar).' );
		$metin( 'seo_ayrac', 'Başlık ayıracı', 'Örn. - veya |', 'text' );
		$kutu( 'ekip_modu', 'Yazar imzası', 'Tüm yazılarda "Yayın Ekibi" imzası kullan (fotoğraf yerine logo). Kapatılırsa her yazarın kendi profili görünür.' );
		$metin( 'ekip_ad', 'Ekip adı', '', 'text' );
		$alan( 'ekip_bio', 'Ekip açıklaması', 'Yazar kutusunda görünür.', 2 );
		$metin( 'ekip_url', 'Ekip bağlantısı', 'Boş bırakılırsa /hakkimizda/' );
	}

	if ( 'reklam' === $sekme ) {
		$kutu( 'reklam_acik', 'Reklamlar', 'Tüm reklam alanlarını aç' );
		$metin( 'adsense_pub', 'AdSense yayıncı kimliği', 'ca-pub-...', 'text' );
		printf( '<tr><th>Yükleme zamanı</th><td><select name="%s"><option value="etkilesim"%s>İlk etkileşimde ya da birkaç saniye sonra (en hızlı)</option><option value="hemen"%s>Sayfa açılır açılmaz</option></select> <label>Gecikme: <input type="number" min="0" max="30" name="%s" value="%d" style="width:60px"> sn</label><p class="description">Hız puanı için "etkileşimde" önerilir. Gecikme 0 ise yalnızca kaydırma/dokunmada yüklenir.</p></td></tr>',
			esc_attr( $ad( 'reklam_yukleme' ) ), selected( $a['reklam_yukleme'], 'etkilesim', false ), selected( $a['reklam_yukleme'], 'hemen', false ), esc_attr( $ad( 'reklam_gecikme' ) ), (int) $a['reklam_gecikme'] );
		$alan( 'ads_txt', 'ads.txt', 'Her satıra bir kayıt. /ads.txt adresinden yayınlanır.', 3 );
		echo '</table><h2>Alanlar</h2><p>Her alan için AdSense kodu ya da reklam birimi numarası (data-ad-slot) girin. Sponsor kodu girilirse ve tarih aralığındaysa sponsor gösterilir; bitiş tarihinden sonra otomatik olarak AdSense\'e döner. Kutu ölçüsü sabittir, sayfada kayma olmaz.</p><table class="form-table" role="presentation">';
		foreach ( dkds_reklam_alanlari() as $k => [ $etiket, $boyut ] ) {
			$r = wp_parse_args( (array) ( $a['reklamlar'][ $k ] ?? [] ), [ 'acik' => 1, 'adsense' => '', 'sponsor' => '', 'baslangic' => '', 'bitis' => '' ] );
			$n = $ad( 'reklamlar' ) . '[' . $k . ']';
			printf(
				'<tr><th>%1$s<p class="description" style="font-weight:400">%2$s</p></th><td>
				<label><input type="checkbox" name="%3$s[acik]" value="1"%4$s> Açık</label><br><br>
				<label>AdSense kodu ya da birim numarası<br><textarea class="large-text code" rows="3" name="%3$s[adsense]">%5$s</textarea></label>
				<label>Sponsor kodu (HTML)<br><textarea class="large-text code" rows="3" name="%3$s[sponsor]">%6$s</textarea></label>
				<label>Başlangıç <input type="date" name="%3$s[baslangic]" value="%7$s"></label>
				<label>Bitiş <input type="date" name="%3$s[bitis]" value="%8$s"></label></td></tr>',
				esc_html( $etiket ), esc_html( $boyut ), esc_attr( $n ), checked( ! empty( $r['acik'] ), true, false ),
				esc_textarea( $r['adsense'] ), esc_textarea( $r['sponsor'] ), esc_attr( $r['baslangic'] ), esc_attr( $r['bitis'] )
			);
		}
	}

	if ( 'icerik' === $sekme ) {
		$metin( 'video_baslik', 'Video bandı başlığı', '', 'text' );
		for ( $i = 0; $i < 3; $i++ ) {
			$v = $a['videolar'][ $i ] ?? [ '', '' ];
			printf( '<tr><th>Video %1$d</th><td><input class="regular-text" type="url" placeholder="YouTube adresi" name="%2$s[%3$d][0]" value="%4$s"> <input class="regular-text" type="text" placeholder="Başlık" name="%2$s[%3$d][1]" value="%5$s"></td></tr>',
				$i + 1, esc_attr( $ad( 'videolar' ) ), $i, esc_attr( $v[0] ), esc_attr( $v[1] ) );
		}
		echo '<tr><td colspan="2"><p class="description">Üç video da girilirse ana sayfada video bandı görünür; biri bile boşsa bant gizlenir.</p></td></tr>';
		$alan( 'ucretli', 'Altbilgi bağlantıları', 'Her satıra: Metin | https://adres | sponsored (son kısım isteğe bağlı: sponsored, nofollow ya da dofollow). Boşsa altbilgide hiçbir şey görünmez.' );
		$alan( 'yonlendirmeler', '301 yönlendirmeleri', 'Her satıra: /eski-adres/ /yeni-adres/ (yeni adres tam adres de olabilir). # ile başlayan satırlar not kabul edilir.', 10 );
	}
	if ( 'hesap' === $sekme ) {
		echo '<tr><td colspan="2"><p class="description">Boş bırakılan alan varsayılan değeri kullanır. Değişiklik kaydedilince tüm hesaplama sayfalarına yansır.</p></td></tr>';
		foreach ( dkds_hesap_alanlari() as $k => [ $etiket, $birim, $vars ] ) {
			printf( '<tr><th><label for="hs-%1$s">%2$s</label></th><td><input type="text" id="hs-%1$s" name="%3$s[%1$s]" value="%4$s" placeholder="%5$s" style="width:140px"> %6$s</td></tr>',
				esc_attr( $k ), esc_html( $etiket ), esc_attr( $ad( 'hesap' ) ), esc_attr( (string) ( $a['hesap'][ $k ] ?? '' ) ), esc_attr( (string) $vars ), esc_html( $birim ) );
		}
	}
	echo '</table>';
	submit_button( 'Kaydet' );
	echo '</form></div>';
}
