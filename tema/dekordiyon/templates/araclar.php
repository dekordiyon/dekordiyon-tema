<?php
/**
 * Template Name: Hesaplama araçları (liste)
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
<div class="in">
	<header class="ah">
		<nav class="crumb" aria-label="Konum"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana sayfa</a></nav>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?><p class="spot"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
	</header>
	<div class="tools">
		<?php foreach ( dkd_araclar() as $k => $a ) : ?>
			<a class="tool" href="<?php echo esc_url( dkd_arac_url( $k ) ); ?>"><i><?php echo dkd_ikon( $k ); // phpcs:ignore ?></i><b><?php echo esc_html( $a[0] ); ?></b><span><?php echo esc_html( $a[1] ); ?></span><em>Hesapla →</em></a>
		<?php endforeach; ?>
	</div>
	<?php if ( get_the_content() ) : ?><div class="icerik sayfa-ic"><?php the_content(); ?></div><?php endif; ?>
	<div class="sec-t"><h2 style="font:inherit;margin:0">Popüler Yazılar</h2></div>
	<?php get_template_part( 'parts/populer', null, [ 'adet' => 6 ] ); ?>
</div>
	<?php
endwhile;
get_footer();
