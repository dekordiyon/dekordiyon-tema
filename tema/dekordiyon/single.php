<?php
/**
 * Yazı sayfası: içerik (680 px) + sağ kenar çubuğu (300 px).
 * Mobilde kenar çubuğu reklamları yazar kutusundan sonra alt alta gelir.
 */
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$kat     = dkd_kategori();
	$yazar   = (int) get_the_author_meta( 'ID' );
	$imza    = dkd_yazar( $yazar );
	$unvan   = $imza['unvan'];
	$guncel  = get_the_modified_time( 'U' ) - get_the_time( 'U' ) > DAY_IN_SECONDS;
	// İçerik önce işlenir: İçindekiler listesi H2'lerden çıkarılır.
	$icerik  = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions
	$icerik  = str_replace( ']]>', ']]&gt;', $icerik );
	$basliklar = dkd_basliklar();
	?>
<div class="in">
	<div class="art">
		<article <?php post_class(); ?><?php
		if ( function_exists( 'dkds_populer' ) ) {
			printf( ' data-sayac="%d" data-sayac-url="%s"', (int) get_the_ID(), esc_url( rest_url( 'dkds/v1/say' ) ) );
		}
		?>>
			<nav class="crumb" aria-label="Konum">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana sayfa</a>
				<?php
				if ( $kat ) {
					foreach ( array_reverse( get_ancestors( $kat->term_id, 'category' ) ) as $ust ) {
						$u = get_term( $ust, 'category' );
						echo ' › <a href="' . esc_url( get_term_link( $u ) ) . '">' . esc_html( $u->name ) . '</a>';
					}
					echo ' › <a href="' . esc_url( get_term_link( $kat ) ) . '">' . esc_html( $kat->name ) . '</a>';
				}
				?>
			</nav>
			<?php if ( $kat ) : ?><span class="lbl"><?php echo esc_html( $kat->name ); ?></span><?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="spot"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>

			<div class="by">
				<?php echo dkd_yazar_foto( $yazar, 44 ); // phpcs:ignore ?>
				<div>
					<b><a href="<?php echo esc_url( $imza['url'] ); ?>" rel="author"><?php echo esc_html( $imza['ad'] ); ?></a></b>
					<span class="meta"><?php
						$bilgi = array_filter( [
							$unvan,
							( $guncel ? 'Güncellendi: ' : '' ) . dkd_tarih( null, $guncel ),
							dkd_okuma() . ' dk okuma',
						] );
						echo esc_html( implode( ' · ', $bilgi ) );
					?></span>
				</div>
				<button type="button" class="aa" aria-expanded="false" aria-controls="rset" title="Okuma ayarları">Aa</button>
			</div>
			<div class="rset" id="rset" hidden>
				<span class="meta">Tema:</span>
				<button type="button" data-tema="">Açık</button><button type="button" data-tema="sepya">Sepya</button><button type="button" data-tema="koyu">Koyu</button>
				<span class="meta">Yazı:</span>
				<button type="button" data-boy="-1" aria-label="Yazıyı küçült">A−</button><button type="button" data-boy="1" aria-label="Yazıyı büyüt">A+</button>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="hero">
					<div><?php echo dkd_gorsel( get_post(), 'dkd-buyuk', true, '(min-width:1001px) 680px, 100vw' ); // phpcs:ignore ?></div>
					<?php $alt_yazi = get_the_post_thumbnail_caption(); ?>
					<?php if ( $alt_yazi ) : ?><figcaption><?php echo esc_html( $alt_yazi ); ?></figcaption><?php endif; ?>
				</figure>
			<?php endif; ?>

			<?php if ( count( $basliklar ) >= 3 ) : ?>
				<details class="toc" open>
					<summary>İçindekiler</summary>
					<ol>
						<?php foreach ( $basliklar as [ $id, $metin ] ) : ?>
							<li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $metin ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</details>
			<?php endif; ?>

			<div class="icerik">
				<?php echo $icerik; // phpcs:ignore WordPress.Security.EscapeOutput -- the_content ?>
			</div>

			<?php
			wp_link_pages( [ 'before' => '<nav class="sayfa">', 'after' => '</nav>' ] );
			get_template_part( 'parts/paylas' );
			get_template_part( 'parts/yazar', null, [ 'yazar' => $yazar, 'unvan' => $unvan ] );

			// Mobil: kenar çubuğu reklamları yazar kutusunun altında, alt alta 300×250.
			if ( ! get_post_meta( get_the_ID(), '_dkd_reklamsiz', true ) ) {
				$mobil = '';
				foreach ( [ 1, 2, 3 ] as $n ) {
					$ad = dkd_reklam( 'kenar_' . $n, '300x250' );
					$mobil .= $ad ? '<div>' . $ad . '</div>' : '';
				}
				if ( $mobil ) {
					echo '<div class="madd">' . $mobil . '</div>'; // phpcs:ignore
				}
			}

			get_template_part( 'parts/ilgili', null, [ 'kat' => $kat ] );
			?>
		</article>
		<?php get_template_part( 'parts/kenar' ); ?>
	</div>
</div>
	<?php
endwhile;
get_footer();
