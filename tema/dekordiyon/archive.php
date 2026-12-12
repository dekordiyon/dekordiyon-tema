<?php
/** Kategori, etiket, yazar ve tarih arşivleri; arama ve blog listesi de bunu kullanır. */
defined( 'ABSPATH' ) || exit;
get_header();

if ( is_search() ) {
	$baslik   = get_search_query() ? 'Arama: ' . get_search_query() : 'Sitede Ara';
	$aciklama = '';
} elseif ( is_home() ) {
	$baslik   = 'Son Yazılar';
	$aciklama = '';
} else {
	$baslik   = wp_strip_all_tags( get_the_archive_title() );
	$aciklama = get_the_archive_description();
}
?>
<div class="in">
	<header class="ah">
		<?php if ( is_category() ) : ?>
			<nav class="crumb" aria-label="Konum"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana sayfa</a>
			<?php
			foreach ( array_reverse( get_ancestors( get_queried_object_id(), 'category' ) ) as $ust ) {
				$u = get_term( $ust, 'category' );
				echo ' › <a href="' . esc_url( get_term_link( $u ) ) . '">' . esc_html( $u->name ) . '</a>';
			}
			?>
			</nav>
		<?php endif; ?>
		<?php if ( is_author() ) : ?>
			<?php get_template_part( 'parts/yazar', null, [ 'yazar' => get_queried_object_id(), 'unvan' => (string) get_the_author_meta( 'dkd_unvan', get_queried_object_id() ) ] ); ?>
		<?php else : ?>
			<h1><?php echo esc_html( $baslik ); ?></h1>
			<?php if ( $aciklama && ! is_paged() ) : ?><div class="spot"><?php echo wp_kses_post( $aciklama ); ?></div><?php endif; ?>
		<?php endif; ?>
		<?php
		if ( is_category() ) {
			$alt = get_categories( [ 'parent' => get_queried_object_id(), 'hide_empty' => true ] );
			if ( $alt ) {
				echo '<div class="cips">';
				foreach ( $alt as $c ) {
					echo '<a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>';
				}
				echo '</div>';
			}
		}
		if ( is_search() ) {
			get_search_form();
		}
		?>
	</header>

	<?php if ( is_search() && '' === get_search_query() ) : ?>
		<p class="bos">Aramak istediğiniz kelimeyi yazın.</p>
	<?php elseif ( have_posts() ) : ?>
		<?php
		global $wp_query;
		dkd_izgara( $wp_query );
		dkd_sayfalama();
		?>
	<?php else : ?>
		<p class="bos">Aradığınız ölçütlere uygun yazı bulunamadı. Farklı bir kelimeyle aramayı deneyebilirsiniz.</p>
		<?php if ( ! is_search() ) { get_search_form(); } ?>
	<?php endif; ?>
</div>
<?php
get_footer();
