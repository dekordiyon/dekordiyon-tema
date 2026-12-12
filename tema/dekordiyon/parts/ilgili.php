<?php
defined( 'ABSPATH' ) || exit;
$kat = $args['kat'] ?? null;
$q   = new WP_Query( [
	'posts_per_page'      => 3,
	'post__not_in'        => [ get_the_ID() ],
	'cat'                 => $kat ? $kat->term_id : 0,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
	'date_query'          => [ [ 'after' => '3 years ago' ] ],
] );
if ( $q->post_count < 3 ) {
	$q = new WP_Query( [ 'posts_per_page' => 3, 'post__not_in' => [ get_the_ID() ], 'cat' => $kat ? $kat->term_id : 0, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] );
}
if ( ! $q->have_posts() ) {
	return;
}
?>
<section aria-label="İlgili Yazılar">
	<div class="sec-t" style="margin-top:0"><h2 style="font:inherit;margin:0">İlgili Yazılar</h2></div>
	<div class="cards">
		<?php
		while ( $q->have_posts() ) {
			$q->the_post();
			dkd_kart( null, false );
		}
		wp_reset_postdata();
		?>
	</div>
</section>
