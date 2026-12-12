<?php
defined( 'ABSPATH' ) || exit;
$yazar = (int) ( $args['yazar'] ?? get_the_author_meta( 'ID' ) );
$unvan = (string) ( $args['unvan'] ?? '' );
$bio   = (string) get_the_author_meta( 'description', $yazar );
?>
<section class="auth" aria-label="Yazar">
	<?php echo dkd_yazar_foto( $yazar, 80 ); // phpcs:ignore ?>
	<div>
		<b><a href="<?php echo esc_url( get_author_posts_url( $yazar ) ); ?>"><?php echo esc_html( get_the_author_meta( 'display_name', $yazar ) ); ?></a></b>
		<?php if ( $unvan || $bio ) : ?><p><?php echo esc_html( trim( $unvan . ( $unvan && $bio ? '. ' : '' ) . $bio ) ); ?></p><?php endif; ?>
		<?php get_template_part( 'parts/sosyal' ); ?>
	</div>
</section>
