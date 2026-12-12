<?php
/**
 * Reklam alanları.
 * - Kutu ölçüsü CSS ile önceden ayrılır: reklam gelse de gelmese de sayfa kaymaz.
 * - Kod <template> içinde gelir; yalnızca görünür kutular (masaüstü/mobil kopyalarından hangisi görünüyorsa)
 *   ekrana yaklaştığında doldurulur. AdSense betiği ilk etkileşimde ya da birkaç saniye sonra yüklenir.
 * - Sponsor kodu tarih aralığındaysa gösterilir; tarih bitince AdSense'e döner. Tarih kontrolü
 *   tarayıcıda da yapılır, böylece önbellekteki sayfada da süresi biten sponsor görünmez.
 */
defined( 'ABSPATH' ) || exit;

/** Bu istekte reklam var mı? (yükleyici betiği yalnızca gerekirse basılır) */
function dkds_reklam_var( ?bool $yeni = null ): bool {
	static $var = false;
	if ( null !== $yeni ) {
		$var = $yeni;
	}
	return $var;
}

/** AdSense girdisinden birim numarasını çıkarır (tam kod ya da yalnızca numara olabilir). */
function dkds_adsense_slot( string $kod ): string {
	if ( preg_match( '/data-ad-slot\s*=\s*["\']?(\d+)/', $kod, $m ) ) {
		return $m[1];
	}
	return preg_match( '/^\d{6,}$/', trim( $kod ) ) ? trim( $kod ) : '';
}

/**
 * Reklam alanının HTML'i. Alan kapalı ya da kodsuzsa boş metin döner.
 *
 * @param string $alan  dkds_reklam_alanlari() anahtarı.
 * @param string $boyut Kutu ölçüsü sınıfı (300x250, 336x280, 300x600, 970x90).
 */
function dkds_reklam( string $alan, string $boyut = '300x250' ): string {
	if ( ! dkds_ayar( 'reklam_acik', 1 ) || is_admin() || is_feed() || is_preview() ) {
		return '';
	}
	$r = (array) ( dkds_ayar( 'reklamlar', [] )[ $alan ] ?? [] );
	if ( empty( $r ) || empty( $r['acik'] ) ) {
		return '';
	}
	$bugun   = wp_date( 'Y-m-d' );
	$sponsor = trim( (string) ( $r['sponsor'] ?? '' ) );
	$bas     = (string) ( $r['baslangic'] ?? '' );
	$bit     = (string) ( $r['bitis'] ?? '' );
	if ( $sponsor && ( ( $bas && $bugun < $bas ) || ( $bit && $bugun > $bit ) ) ) {
		$sponsor = ''; // tarih dışında
	}
	$slot = dkds_adsense_slot( (string) ( $r['adsense'] ?? '' ) );
	$pub  = (string) dkds_ayar( 'adsense_pub' );
	if ( ! $sponsor && ! ( $slot && $pub ) ) {
		return '';
	}
	$boyut = preg_match( '/^\d+x\d+$/', $boyut ) ? $boyut : '300x250';
	dkds_reklam_var( true );

	$sablon = '';
	if ( $sponsor ) {
		$sablon .= sprintf( '<template data-tur="sponsor" data-bitis="%s">%s</template>', esc_attr( $bit ), $sponsor );
	}
	if ( $slot && $pub ) {
		// Ölçü, yükleme anında kutunun gerçek ölçüsüyle doldurulur (mobilde 300×250, masaüstünde 336×280 gibi).
		$sablon .= sprintf( '<template data-tur="adsense"><ins class="adsbygoogle" style="display:inline-block" data-ad-client="%s" data-ad-slot="%s"></ins></template>', esc_attr( $pub ), esc_attr( $slot ) );
	}
	return sprintf( '<div class="adw"><div class="adl">Reklam</div><div class="ad ad-%s" data-dkd-ad="%s">%s</div></div>', esc_attr( $boyut ), esc_attr( $alan ), $sablon );
}

// Yükleyici: sayfa sonunda, satır içi ve küçük.
add_action( 'wp_footer', function () {
	if ( ! dkds_reklam_var() ) {
		return;
	}
	$ayar = [
		'pub'     => (string) dkds_ayar( 'adsense_pub' ),
		'hemen'   => 'hemen' === dkds_ayar( 'reklam_yukleme' ),
		'gecikme' => (int) dkds_ayar( 'reklam_gecikme', 6 ),
	];
	?>
<script>
(()=>{const A=<?php echo wp_json_encode( $ayar ); ?>,d=document,bugun=new Date().toISOString().slice(0,10);let yuklendi=false,sira=[];
function betik(){if(yuklendi)return;yuklendi=true;const s=d.createElement('script');s.async=true;s.crossOrigin='anonymous';s.src='https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client='+A.pub;d.head.appendChild(s);sira.forEach(f=>f());sira=[]}
function doldur(k){if(k.dataset.dolu)return;k.dataset.dolu=1;const sp=k.querySelector('template[data-tur=sponsor]'),ad=k.querySelector('template[data-tur=adsense]');
if(sp&&!(sp.dataset.bitis&&bugun>sp.dataset.bitis)){k.replaceChildren(d.importNode(sp.content,true));k.querySelectorAll('script').forEach(o=>{const n=d.createElement('script');[...o.attributes].forEach(a=>n.setAttribute(a.name,a.value));n.text=o.text;o.replaceWith(n)});return}
if(!ad)return;const ins=d.importNode(ad.content,true).firstElementChild;ins.style.width=k.clientWidth+'px';ins.style.height=k.clientHeight+'px';k.replaceChildren(ins);
const it=()=>{(window.adsbygoogle=window.adsbygoogle||[]).push({})};yuklendi?it():sira.push(it)}
const g=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting&&e.target.offsetParent!==null){g.unobserve(e.target);doldur(e.target)}}),{rootMargin:'600px 0px'});
d.querySelectorAll('[data-dkd-ad]').forEach(k=>g.observe(k));
if(A.hemen){betik();return}
['scroll','pointerdown','keydown','touchstart'].forEach(o=>addEventListener(o,betik,{once:true,passive:true}));if(A.gecikme>0)setTimeout(betik,A.gecikme*1000)})();
</script>
	<?php
}, 30 );

// ads.txt (sunucuda fiziksel dosya yoksa).
add_action( 'parse_request', function () {
	$yol = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore
	if ( '/ads.txt' !== $yol ) {
		return;
	}
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Cache-Control: public, max-age=86400' );
	echo esc_html( (string) dkds_ayar( 'ads_txt' ) ) . "\n";
	exit;
}, 0 );
