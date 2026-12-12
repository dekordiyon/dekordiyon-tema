<?php
/**
 * Template Name: Hesaplama aracı
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$arac   = dkd_sayfa_araci() ?: 'perde';
	$liste  = dkd_araclar();
	$ana    = dkd_araclar_ana();
	$ayar   = [ 'arac' => $arac, 'P' => dkd_hesap_degerleri() ];
	?>
<div class="in">
	<nav class="crumb" aria-label="Konum"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana sayfa</a> › <a href="<?php echo esc_url( dkd_arac_url() ); ?>"><?php echo esc_html( $ana ? get_the_title( $ana ) : 'Hesaplama Araçları' ); ?></a> › <?php the_title(); ?></nav>
	<nav class="pills" aria-label="Hesaplama Araçları">
		<?php foreach ( $liste as $k => [ $ad ] ) : ?>
			<a href="<?php echo esc_url( dkd_arac_url( $k ) ); ?>"<?php echo $k === $arac ? ' class="on" aria-current="page"' : ''; ?>><?php echo dkd_ikon( $k ); // phpcs:ignore ?><?php echo esc_html( str_replace( ' Hesaplama', '', $ad ) ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="art hs">
		<article>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="spot"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			<section class="hs-arac" aria-live="polite" aria-label="<?php the_title_attribute(); ?>">
				<form id="hs-frm" autocomplete="off"></form>
				<div class="res" id="hs-res"></div>
			</section>
			<script>window.DKD_HS=<?php echo wp_json_encode( $ayar ); ?>;<?php echo file_get_contents( DKD_DIR . '/assets/js/hesaplama.js' ); // phpcs:ignore ?></script>
			<noscript><p class="bos">Hesaplama için tarayıcınızda JavaScript açık olmalıdır.</p></noscript>
			<p class="note">Sonuçlar yaklaşıktır; satın almadan önce ölçünüzü tekrar kontrol edin.</p>
			<?php $ad = dkd_reklam( 'hesaplama_sonuc', '336x280' ); ?>
			<?php if ( $ad ) : ?><div class="inad"><?php echo $ad; // phpcs:ignore ?></div><?php endif; ?>
			<div class="icerik"><?php the_content(); ?></div>
			<?php
			// Bu konuda okuyun: araç adıyla ilgili son yazılar.
			$anahtar = [ 'perde' => 'perde', 'boya' => 'boya', 'fayans' => 'fayans', 'duvar' => 'duvar kağıdı' ][ $arac ];
			$q       = new WP_Query( [ 's' => $anahtar, 'post_type' => 'post', 'posts_per_page' => 3, 'no_found_rows' => true, 'ignore_sticky_posts' => true ] );
			if ( $q->have_posts() ) :
				?>
				<div class="sec-t"><h2 style="font:inherit;margin:0">Bu Konuda Okuyun</h2></div>
				<div class="cards">
					<?php
					while ( $q->have_posts() ) {
						$q->the_post();
						dkd_kart( null, false );
					}
					wp_reset_postdata();
					?>
				</div>
			<?php endif; ?>
		</article>
		<aside class="yan" aria-label="Diğer Araçlar">
			<div>
				<h4>Diğer Araçlar</h4>
				<div class="stool">
					<?php foreach ( $liste as $k => [ $ad_ ] ) : ?>
						<a href="<?php echo esc_url( dkd_arac_url( $k ) ); ?>"<?php echo $k === $arac ? ' aria-current="page"' : ''; ?>><i><?php echo dkd_ikon( $k ); // phpcs:ignore ?></i><?php echo esc_html( $ad_ ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
			<?php if ( $a = dkd_reklam( 'kenar_1', '300x250' ) ) : ?><div><?php echo $a; // phpcs:ignore ?></div><?php endif; ?>
			<?php if ( $a = dkd_reklam( 'kenar_3', '300x600' ) ) : ?><div class="yap"><?php echo $a; // phpcs:ignore ?></div><?php endif; ?>
		</aside>
	</div>
</div>
	<?php
endwhile;
get_footer();
