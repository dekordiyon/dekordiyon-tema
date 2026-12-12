<?php
/** Analitik: Cloudflare Web Analytics + gecikmeli Google Analytics 4. Çerez bilgilendirmesi. */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_footer', function () {
	if ( is_user_logged_in() ) {
		return;
	}
	$cf = (string) dkds_ayar( 'cf_token' );
	if ( $cf ) {
		printf( '<script defer src="https://static.cloudflareinsights.com/beacon.min.js" data-cf-beacon=\'%s\'></script>' . "\n", wp_json_encode( [ 'token' => $cf ] ) );
	}
	$ga = (string) dkds_ayar( 'ga4' );
	if ( $ga ) {
		// Onay modu: AB/İngiltere/İsviçre'de onaya kadar kapalı (Google onay penceresi günceller). GA ilk etkileşimde yüklenir.
		?>
<script>
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',region:['AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IS','IE','IT','LV','LI','LT','LU','MT','NL','NO','PL','PT','RO','SK','SI','ES','SE','GB','CH']});
gtag('js',new Date());gtag('config',<?php echo wp_json_encode( $ga ); ?>);
(()=>{let y=0;const g=()=>{if(y)return;y=1;const s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+<?php echo wp_json_encode( rawurlencode( $ga ) ); ?>;document.head.appendChild(s)};['scroll','pointerdown','keydown','touchstart'].forEach(o=>addEventListener(o,g,{once:true,passive:true}));setTimeout(g,8000)})();
</script>
		<?php
	}
}, 40 );

// Türkiye ziyaretçileri için küçük bilgilendirme (KVKK). Sabit konumda, kayma yapmaz.
add_action( 'wp_footer', function () {
	if ( ! dkds_ayar( 'cerez_bilgi', 1 ) ) {
		return;
	}
	$url = home_url( '/cerez-politikasi/' );
	?>
<template id="dkd-cerez"><div class="cerez" role="region" aria-label="Çerez bilgilendirmesi"><span>Sitemizde deneyiminizi iyileştirmek ve reklam göstermek için çerezler kullanılır. Ayrıntılar için <a href="<?php echo esc_url( $url ); ?>">Çerez Politikası</a>.</span><button type="button">Tamam</button></div></template>
<script>(()=>{try{if(localStorage.getItem('dkdCerez'))return}catch(e){return}const t=document.getElementById('dkd-cerez');const g=()=>{const k=t.content.firstElementChild.cloneNode(true);k.querySelector('button').onclick=()=>{try{localStorage.setItem('dkdCerez','1')}catch(e){}k.remove()};document.body.appendChild(k)};setTimeout(g,1500)})();</script>
	<?php
}, 50 );
