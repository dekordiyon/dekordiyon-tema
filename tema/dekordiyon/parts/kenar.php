<?php
/** Masaüstü kenar çubuğu: reklam 1, Popüler Yazılar, reklam 2, Hesaplama Araçları, Bizi Takip Edin, reklam 3 (300×600, sabit). */
defined( 'ABSPATH' ) || exit;
$reklamsiz = is_singular() && get_post_meta( get_the_ID(), '_dkd_reklamsiz', true );
$ad        = fn( $n, $boyut ) => $reklamsiz ? '' : dkd_reklam( 'kenar_' . $n, $boyut );
?>
<aside class="yan" aria-label="Kenar çubuğu">
	<?php if ( $a = $ad( 1, '300x250' ) ) : ?><div><?php echo $a; // phpcs:ignore ?></div><?php endif; ?>
	<div>
		<h4>Popüler Yazılar</h4>
		<?php get_template_part( 'parts/populer', null, [ 'adet' => 5, 'tur' => 'liste' ] ); ?>
	</div>
	<?php if ( $a = $ad( 2, '300x250' ) ) : ?><div><?php echo $a; // phpcs:ignore ?></div><?php endif; ?>
	<div>
		<h4>Hesaplama Araçları</h4>
		<div class="stool">
			<?php foreach ( dkd_araclar() as $k => [ $baslik ] ) : ?>
				<a href="<?php echo esc_url( dkd_arac_url( $k ) ); ?>"><i><?php echo dkd_ikon( $k ); // phpcs:ignore ?></i><?php echo esc_html( $baslik ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
	<div>
		<h4>Bizi Takip Edin</h4>
		<?php get_template_part( 'parts/sosyal' ); ?>
	</div>
	<?php if ( $a = $ad( 3, '300x600' ) ) : ?><div class="yap"><?php echo $a; // phpcs:ignore ?></div><?php endif; ?>
</aside>
