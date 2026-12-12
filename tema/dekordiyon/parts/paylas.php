<?php
/** Paylaşım: bağlantılar, dış betik yok. */
defined( 'ABSPATH' ) || exit;
$url    = rawurlencode( get_permalink() );
$baslik = rawurlencode( wp_strip_all_tags( get_the_title() ) );
$gorsel = rawurlencode( (string) get_the_post_thumbnail_url( null, 'dkd-buyuk' ) );
?>
<div class="pay">
	<span class="meta">Paylaş:</span>
	<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; // phpcs:ignore ?>" target="_blank" rel="noopener nofollow" aria-label="Facebook'ta paylaş" style="color:#1877F2"><?php echo dkd_ikon( 'fb' ); // phpcs:ignore ?></a>
	<a href="https://www.pinterest.com/pin/create/button/?url=<?php echo $url; ?>&amp;media=<?php echo $gorsel; ?>&amp;description=<?php echo $baslik; // phpcs:ignore ?>" target="_blank" rel="noopener nofollow" aria-label="Pinterest'e kaydet" style="color:#E60023"><?php echo dkd_ikon( 'pi' ); // phpcs:ignore ?></a>
	<button type="button" class="kopya" data-url="<?php echo esc_url( get_permalink() ); ?>">Bağlantıyı kopyala</button>
</div>
