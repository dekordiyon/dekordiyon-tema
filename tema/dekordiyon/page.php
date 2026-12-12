<?php
/** Sabit sayfalar (Hakkımızda, Gizlilik, Çerezler, KVKK, İletişim...). Kenar çubuğu ve reklam yok. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
<div class="in">
	<article <?php post_class( 'sayfa-ic' ); ?>>
		<h1><?php the_title(); ?></h1>
		<div class="icerik"><?php the_content(); ?></div>
	</article>
</div>
	<?php
endwhile;
get_footer();
