<?php
/**
 * Template Name: Kategoriler
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
get_header();
$ust = get_categories( [ 'parent' => 0, 'hide_empty' => true, 'exclude' => [ (int) get_option( 'default_category' ) ] ] );
?>
<div class="in">
	<header class="ah"><h1><?php the_title(); ?></h1></header>
	<div class="katl">
		<?php foreach ( $ust as $k ) : ?>
			<section>
				<h2><a href="<?php echo esc_url( get_term_link( $k ) ); ?>"><?php echo esc_html( $k->name ); ?></a></h2>
				<?php $alt = get_categories( [ 'parent' => $k->term_id, 'hide_empty' => true ] ); ?>
				<?php if ( $alt ) : ?>
					<div class="cips"><?php foreach ( $alt as $a ) : ?><a href="<?php echo esc_url( get_term_link( $a ) ); ?>"><?php echo esc_html( $a->name ); ?></a><?php endforeach; ?></div>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
	<?php get_template_part( 'parts/araclar-bandi' ); ?>
</div>
<?php
get_footer();
