<?php
defined( 'ABSPATH' ) || exit;
status_header( 404 );
get_header();
?>
<div class="in">
	<div class="sayfa-ic yok">
		<h1>Aradığınız Sayfa Bulunamadı</h1>
		<p class="spot">Sayfa taşınmış ya da kaldırılmış olabilir. Aşağıdan arama yapabilir ya da popüler yazılarımıza göz atabilirsiniz.</p>
		<?php get_search_form(); ?>
	</div>
	<div class="sec-t"><h2 style="font:inherit;margin:0">Popüler Yazılar</h2></div>
	<?php get_template_part( 'parts/populer', null, [ 'adet' => 6 ] ); ?>
</div>
<?php
get_footer();
