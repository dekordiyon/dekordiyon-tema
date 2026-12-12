<?php
defined( 'ABSPATH' ) || exit;

/** Panel ayarı oku (ayarlar site eklentisinde tutulur; eklenti yoksa varsayılan döner). */
function dkd_ayar( string $anahtar, $varsayilan = '' ) {
	if ( function_exists( 'dkds_ayar' ) ) {
		return dkds_ayar( $anahtar, $varsayilan );
	}
	return $varsayilan;
}

/** Satır içi SVG ikon. */
function dkd_ikon( string $ad ): string {
	static $i = null;
	if ( null === $i ) {
		$i = [
			'ara'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>',
			'menu'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
			'fb'     => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9V7c0-1 .5-1.5 1.5-1.5H17V2h-2.5C11.6 2 10.5 3.8 10.5 6.5V9H8v3.5h2.5V22H14v-9.5h2.6L17 9z"/></svg>',
			'pi'     => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.6 19.3c-.1-.8-.2-2 0-2.9l1.3-5.4s-.3-.6-.3-1.6c0-1.5.9-2.6 2-2.6.9 0 1.4.7 1.4 1.5 0 .9-.6 2.3-.9 3.6-.3 1.1.5 2 1.6 2 1.9 0 3.4-2 3.4-5 0-2.6-1.9-4.4-4.5-4.4-3.1 0-4.9 2.3-4.9 4.7 0 .9.4 1.9.8 2.5l-.3 1.5c-1.4-.7-2.2-2.7-2.2-4.3 0-3.5 2.5-6.7 7.3-6.7 3.8 0 6.8 2.7 6.8 6.4 0 3.8-2.4 6.9-5.8 6.9-1.1 0-2.2-.6-2.6-1.3l-.7 2.7c-.3 1-1 2.2-1.4 2.9A10 10 0 1 0 12 2z"/></svg>',
			'ig'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
			'yt'     => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12 31 31 0 0 0 2 15.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.3-1.2.4-2.5.4-3.8s-.1-2.6-.4-3.8zM10 15V9l5.2 3z"/></svg>',
			'posta'  => '<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>',
			'hoparlor' => '<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><path d="M3 11v2a1 1 0 0 0 1 1h3l5 4V6L7 10H4a1 1 0 0 0-1 1zM16 9a4 4 0 0 1 0 6"/></svg>',
			'ev'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11 12 4l9 7v9h-6v-6H9v6H3z"/></svg>',
			'izgara' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>',
			'hesap'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M8 6.5h8M8 11h2M14 11h2M8 15h2M14 15h2M8 18.5h2M14 18.5h2"/></svg>',
			'yildiz' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.5 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z"/></svg>',
			'perde'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M3 4h18M6 4c0 6-1 11-2 16h6c-1-5-2-10-2-16M18 4c0 6 1 11 2 16h-6c1-5 2-10 2-16"/></svg>',
			'boya'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="15" height="6" rx="1.5"/><path d="M18 6h3v5h-9v3"/><rect x="10.5" y="14" width="3" height="7" rx="1"/></svg>',
			'fayans' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="1.5"/><path d="M3 12h18M12 3v18"/></svg>',
			'duvar'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h12v14H7z"/><ellipse cx="7" cy="10" rx="3" ry="7"/><path d="M7 17v4h12"/></svg>',
		];
	}
	return $i[ $ad ] ?? '';
}

/** Logo (satır içi SVG). */
function dkd_logo( bool $beyaz = false ): string {
	$dosya = DKD_DIR . '/parts/' . ( $beyaz ? 'logo-beyaz.svg' : 'logo.svg' );
	return is_readable( $dosya ) ? (string) file_get_contents( $dosya ) : 'Dekordiyon';
}

/** Sosyal hesaplar (panelden değiştirilebilir). */
function dkd_sosyal(): array {
	return [
		'fb' => [ 'Facebook', dkd_ayar( 'sosyal_fb', 'https://www.facebook.com/groups/evdekorasyonufikirleri/' ), '#1877F2' ],
		'pi' => [ 'Pinterest', dkd_ayar( 'sosyal_pi', 'https://tr.pinterest.com/dekordiyon/' ), '#E60023' ],
		'ig' => [ 'Instagram', dkd_ayar( 'sosyal_ig', 'https://www.instagram.com/ev_dekorasyonu_dekordiyon/' ), '#C13584' ],
		'yt' => [ 'YouTube', dkd_ayar( 'sosyal_yt', 'https://www.youtube.com/@dekordiyon' ), '#FF0000' ],
	];
}

/** Hesaplama araçları listesi. */
function dkd_araclar(): array {
	return [
		'perde'  => [ 'Perde Hesaplama', 'Kumaş metrajı, pile payı ve panel sayısı' ],
		'boya'   => [ 'Boya Hesaplama', 'Kaç litre boya ve kaç kat gerektiği' ],
		'fayans' => [ 'Fayans Hesaplama', 'Kutu sayısı, fire payı ve derz' ],
		'duvar'  => [ 'Duvar Kağıdı Hesaplama', 'Rulo sayısı ve desen payı' ],
	];
}

function dkd_arac_url( string $anahtar = '' ): string {
	$taban = trailingslashit( dkd_ayar( 'araclar_sayfa', home_url( '/hesaplama-araclari/' ) ) );
	$slug  = function_exists( 'dkd_arac_sluglari' ) ? ( dkd_arac_sluglari()[ $anahtar ] ?? '' ) : '';
	return $slug ? $taban . $slug . '/' : $taban;
}

/** İlk kategori (Yoast/Rank Math birincil kategorisi aktarılırsa o). */
function dkd_kategori( $post = null ): ?WP_Term {
	$post = get_post( $post );
	$birincil = (int) ( get_post_meta( $post->ID, '_dkd_birincil_kat', true ) ?: get_post_meta( $post->ID, 'rank_math_primary_category', true ) );
	if ( $birincil && ( $t = get_term( $birincil, 'category' ) ) && ! is_wp_error( $t ) ) {
		return $t;
	}
	$kat = get_the_category( $post->ID );
	return $kat ? $kat[0] : null;
}

function dkd_okuma( $post = null ): int {
	$post = get_post( $post );
	$dk   = (int) get_post_meta( $post->ID, '_dkd_okuma', true );
	if ( ! $dk ) {
		$dk = max( 1, (int) ceil( dkd_kelime( $post->post_content ) / 200 ) );
	}
	return $dk;
}

/** Kart görseli: boyutları belirtilmiş, tembel yüklenen <img>. $oncelik ilk ekrandaki görsel için. */
function dkd_gorsel( $post, string $boyut = 'dkd-kart', bool $oncelik = false, string $sizes = '' ): string {
	$id = get_post_thumbnail_id( $post );
	if ( ! $id ) {
		return '';
	}
	$ozellik = [
		'loading'  => $oncelik ? 'eager' : 'lazy',
		'decoding' => 'async',
		'alt'      => '',
	];
	if ( $oncelik ) {
		$ozellik['fetchpriority'] = 'high';
	}
	if ( $sizes ) {
		$ozellik['sizes'] = $sizes;
	}
	return wp_get_attachment_image( $id, $boyut, false, $ozellik );
}

/** Yazı kartı. */
function dkd_kart( $post = null, bool $okuma = true ): void {
	$post = get_post( $post );
	$kat  = dkd_kategori( $post );
	?>
	<a class="card" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
		<div class="th"><?php echo dkd_gorsel( $post, 'dkd-kart', false, '(min-width:1001px) 360px, (min-width:701px) 45vw, 92vw' ); // phpcs:ignore ?></div>
		<?php if ( $kat ) : ?><span class="lbl"><?php echo esc_html( $kat->name ); ?></span><?php endif; ?>
		<h3><?php echo esc_html( get_the_title( $post ) ); ?></h3>
		<?php if ( $okuma ) : ?><div class="meta"><?php echo esc_html( dkd_yazar( (int) $post->post_author )['ad'] . ' · ' . dkd_okuma( $post ) . ' dk okuma' ); ?></div><?php endif; ?>
	</a>
	<?php
}

/**
 * Reklam alanı HTML'i. Site eklentisi alanı yönetir (AdSense/Sponsor, tarih, aç/kapat).
 * Alan kapalıysa boş döner; çağıran taraf sarmalayıcıyı da basmaz, böylece boş kutu kalmaz.
 */
function dkd_reklam( string $alan, string $boyut = '300x250' ): string {
	if ( ! function_exists( 'dkds_reklam' ) ) {
		return '';
	}
	return (string) dkds_reklam( $alan, $boyut );
}

/** Kelime sayısı (Türkçe karakterleri doğru sayar). */
function dkd_kelime( string $html ): int {
	return (int) preg_match_all( '/[\p{L}\p{N}]+/u', wp_strip_all_tags( $html ) );
}

/** Kısa tarih (ör. 12 Aralık 2026). */
function dkd_tarih( $post = null, bool $guncel = false ): string {
	return $guncel ? get_the_modified_date( 'j F Y', $post ) : get_the_date( 'j F Y', $post );
}

/**
 * Yazar bilgisi. "Yayın ekibi" modu açıksa (varsayılan) tüm yazılarda tek imza kullanılır:
 * ad, açıklama panelden; fotoğraf olarak site simgesi (logo).
 */
function dkd_yazar( int $yazar = 0 ): array {
	$yazar = $yazar ?: (int) get_post_field( 'post_author', get_the_ID() );
	if ( dkd_ayar( 'ekip_modu', 1 ) ) {
		return [
			'ekip'  => true,
			'ad'    => (string) dkd_ayar( 'ekip_ad', 'Dekordiyon Yayın Ekibi' ),
			'unvan' => '',
			'bio'   => (string) dkd_ayar( 'ekip_bio', 'Ev dekorasyonu, mobilya ve inşaat alanında uzman bakış açısıyla fikirler paylaşıyoruz.' ),
			'url'   => (string) dkd_ayar( 'ekip_url', home_url( '/hakkimizda/' ) ),
		];
	}
	return [
		'ekip'  => false,
		'ad'    => (string) get_the_author_meta( 'display_name', $yazar ),
		'unvan' => (string) get_user_meta( $yazar, 'dkd_unvan', true ),
		'bio'   => (string) get_the_author_meta( 'description', $yazar ),
		'url'   => get_author_posts_url( $yazar ),
		'id'    => $yazar,
	];
}

/** Yazar fotoğrafı: ekip modunda logo simgesi; değilse profildeki fotoğraf. Gravatar yok: dış istek yok. */
function dkd_yazar_foto( int $yazar, int $boyut = 80 ): string {
	$b = dkd_yazar( $yazar );
	if ( $b['ekip'] ) {
		return sprintf( '<img class="av lav" src="%s" width="%2$d" height="%2$d" alt="" loading="lazy" decoding="async">', esc_url( DKD_URI . '/assets/img/ikon.svg' ), $boyut );
	}
	$id = (int) get_user_meta( $yazar, 'dkd_foto', true );
	if ( $id ) {
		return wp_get_attachment_image( $id, [ $boyut, $boyut ], false, [ 'class' => 'av', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ] );
	}
	return '<span class="av" aria-hidden="true">' . esc_html( mb_substr( $b['ad'], 0, 1 ) ) . '</span>';
}

/** Sayfalama. */
function dkd_sayfalama(): void {
	$l = paginate_links( [ 'type' => 'list', 'prev_text' => '← Önceki', 'next_text' => 'Sonraki →', 'mid_size' => 1 ] );
	if ( $l ) {
		echo '<nav class="sayfa" aria-label="Sayfalar">' . $l . '</nav>'; // phpcs:ignore
	}
}

/** Kart ızgarası: her 2 karttan sonra (3., 6., 9. hücre) kenar çubuğu reklamı. */
function dkd_izgara( WP_Query $q, int $reklam = 3 ): void {
	echo '<div class="cards">';
	$n = 0;
	$r = 1;
	while ( $q->have_posts() ) {
		$q->the_post();
		dkd_kart();
		$n++;
		if ( 0 === $n % 2 && $r <= $reklam ) {
			$ad = dkd_reklam( 'kenar_' . $r, '300x250' );
			if ( $ad ) {
				echo '<div class="adcell"><div>' . $ad . '</div></div>'; // phpcs:ignore
			}
			$r++;
		}
	}
	echo '</div>';
	wp_reset_postdata();
}
