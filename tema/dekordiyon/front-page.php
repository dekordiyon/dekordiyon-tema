<?php
/**
 * Ana sayfa: Öne Çıkanlar (1 büyük + 3 küçük), Son Yazılar (3'lü ızgara, 3./6./9. hücre reklam),
 * Hesaplama Araçları, Video bandı (panelde 3 video varsa), Popüler Yazılar.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$gosterilen = [];
// Öne Çıkanlar: "one-cikan" etiketli son 4 yazı; yoksa son 4 yazı. Sponsorlu yazılar girmez.
$one = new WP_Query( [
	'posts_per_page'      => 4,
	'tag'                 => 'one-cikan',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
	'tag__not_in'         => array_filter( [ (int) ( get_term_by( 'slug', 'sponsorlu', 'post_tag' )->term_id ?? 0 ) ] ),
] );
if ( $one->post_count < 4 ) {
	$one = new WP_Query( [ 'posts_per_page' => 4, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] );
}
?>
<div class="in">
<?php if ( $one->have_posts() ) : ?>
	<section class="feat" aria-label="Öne Çıkanlar">
		<?php
		$i = 0;
		while ( $one->have_posts() ) :
			$one->the_post();
			$gosterilen[] = get_the_ID();
			$kat          = dkd_kategori();
			if ( 0 === $i ) :
				?>
				<a class="big" href="<?php the_permalink(); ?>">
					<div class="th"><?php echo dkd_gorsel( get_post(), 'dkd-buyuk', true, '(min-width:1001px) 700px, 100vw' ); // phpcs:ignore ?></div>
					<div class="box">
						<?php if ( $kat ) : ?><span class="lbl"><?php echo esc_html( $kat->name ); ?></span><?php endif; ?>
						<h2><?php the_title(); ?></h2>
						<div class="meta"><?php echo esc_html( dkd_yazar()['ad'] . ' · ' . get_the_date() ); ?></div>
					</div>
				</a>
				<div class="smalls">
			<?php else : ?>
				<a class="sm" href="<?php the_permalink(); ?>">
					<div class="th"><?php echo dkd_gorsel( get_post(), 'dkd-kart', false, '(min-width:1001px) 210px, 40vw' ); // phpcs:ignore ?></div>
					<div>
						<?php if ( $kat ) : ?><span class="lbl"><?php echo esc_html( $kat->name ); ?></span><?php endif; ?>
						<h3><?php the_title(); ?></h3>
						<div class="meta"><?php echo esc_html( dkd_yazar()['ad'] . ' · ' . get_the_date( 'j F' ) ); ?></div>
					</div>
				</a>
				<?php
			endif;
			$i++;
		endwhile;
		echo '</div>';
		wp_reset_postdata();
		?>
	</section>
<?php endif; ?>

	<div class="sec-t"><h2 style="font:inherit;margin:0">Son Yazılar</h2><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/page/2/' ) ); ?>">Tümü →</a></div>
	<?php
	$son = new WP_Query( [
		'posts_per_page'      => 6,
		'post__not_in'        => $gosterilen,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	] );
	dkd_izgara( $son );

	get_template_part( 'parts/araclar-bandi' );

	if ( function_exists( 'dkds_video_bandi' ) ) {
		dkds_video_bandi();
	}
	?>
	<div class="sec-t"><h2 style="font:inherit;margin:0">Popüler Yazılar</h2></div>
	<?php get_template_part( 'parts/populer', null, [ 'adet' => 6 ] ); ?>
</div>
<?php
get_footer();
