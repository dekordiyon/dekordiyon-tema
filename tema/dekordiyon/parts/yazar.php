<?php
defined( 'ABSPATH' ) || exit;
$yazar = (int) ( $args['yazar'] ?? get_the_author_meta( 'ID' ) );
$imza  = dkd_yazar( $yazar );
$unvan = $imza['unvan'];
$bio   = $imza['bio'];
?>
<section class="auth" aria-label="Yazar">
	<?php echo dkd_yazar_foto( $yazar, 80 ); // phpcs:ignore ?>
	<div>
		<b><a href="<?php echo esc_url( $imza['url'] ); ?>"><?php echo esc_html( $imza['ad'] ); ?></a></b>
		<?php if ( $unvan || $bio ) : ?><p><?php echo esc_html( trim( $unvan . ( $unvan && $bio ? '. ' : '' ) . $bio ) ); ?></p><?php endif; ?>
		<?php get_template_part( 'parts/sosyal' ); ?>
	</div>
</section>
