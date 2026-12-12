<?php defined( 'ABSPATH' ) || exit; ?>
<div class="sec-t"><h2 style="font:inherit;margin:0">Hesaplama Araçları</h2><a href="<?php echo esc_url( dkd_ayar( 'araclar_sayfa', home_url( '/hesaplama-araclari/' ) ) ); ?>">Tümü →</a></div>
<div class="tools">
	<?php foreach ( dkd_araclar() as $k => $a ) : ?>
		<a class="tool" href="<?php echo esc_url( dkd_arac_url( $k ) ); ?>"><i><?php echo dkd_ikon( $k ); // phpcs:ignore ?></i><b><?php echo esc_html( $a[0] ); ?></b><span><?php echo esc_html( $a[1] ); ?></span><em>Hesapla →</em></a>
	<?php endforeach; ?>
</div>
