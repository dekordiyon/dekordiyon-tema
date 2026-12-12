<?php
defined( 'ABSPATH' ) || exit;
$adet  = (int) ( $args['adet'] ?? 6 );
$ids   = function_exists( 'dkds_populer' ) ? dkds_populer( $adet ) : [];
$q     = new WP_Query( [
	'post__in'            => $ids ?: [ 0 ],
	'orderby'             => $ids ? 'post__in' : 'date',
	'posts_per_page'      => $adet,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
] );
if ( ! $ids ) {
	// Sayaç henüz veri toplamadıysa son yazılar gösterilir.
	$q = new WP_Query( [ 'posts_per_page' => $adet, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] );
}
if ( ! $q->have_posts() ) {
	return;
}
if ( ( $args['tur'] ?? 'grid' ) === 'liste' ) :
	echo '<div class="spop">';
	while ( $q->have_posts() ) {
		$q->the_post();
		printf( '<a href="%s">%s</a>', esc_url( get_permalink() ), esc_html( get_the_title() ) );
	}
	echo '</div>';
else :
	echo '<div class="pop" id="populer">';
	while ( $q->have_posts() ) {
		$q->the_post();
		printf( '<a href="%s"><div class="th">%s</div><b>%s</b></a>', esc_url( get_permalink() ), dkd_gorsel( get_post(), 'dkd-kucuk' ), esc_html( get_the_title() ) ); // phpcs:ignore
	}
	echo '</div>';
endif;
wp_reset_postdata();
