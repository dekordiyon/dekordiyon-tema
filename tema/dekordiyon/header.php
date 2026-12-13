<?php defined( 'ABSPATH' ) || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if ( is_singular( 'post' ) ) : ?>
<script>try{var k=document.documentElement,t=localStorage.getItem('dkdTema'),b=localStorage.getItem('dkdBoy');t&&k.classList.add(t);b&&k.style.setProperty('--fs',b+'px')}catch(e){}</script>
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr atla" href="#icerik">İçeriğe geç</a>
<header class="hd">
	<div class="in">
		<div class="r1">
			<details class="menu">
				<summary aria-label="Menü"><?php echo dkd_ikon( 'menu' ); // phpcs:ignore ?></summary>
				<?php
				wp_nav_menu( [
					'theme_location' => has_nav_menu( 'mobil' ) ? 'mobil' : 'ana',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				] );
				?>
			</details>
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Dekordiyon ana sayfa"><?php echo dkd_logo(); // phpcs:ignore ?></a>
			<div class="hic">
				<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" aria-label="Ara"><?php echo dkd_ikon( 'ara' ); // phpcs:ignore ?></a>
				<?php foreach ( dkd_sosyal() as $k => $s ) : ?>
					<a class="s" href="<?php echo esc_url( $s[1] ); ?>" aria-label="<?php echo esc_attr( $s[0] ); ?>" rel="noopener" target="_blank"><?php echo dkd_ikon( $k ); // phpcs:ignore ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<nav class="nav" aria-label="Kategoriler">
			<?php
			if ( has_nav_menu( 'ana' ) ) {
				// İki seviye: alt menüler masaüstünde üzerine gelince/odaklanınca açılır (JavaScript yok).
				wp_nav_menu( [ 'theme_location' => 'ana', 'container' => false, 'depth' => 2, 'menu_class' => 'nv' ] );
			}
			?>
		</nav>
	</div>
</header>
<?php
$spb = is_404() ? '' : dkd_reklam( 'sponsor_bandi', '970x90' );
if ( $spb && ! ( is_singular() && get_post_meta( get_the_ID(), '_dkd_reklamsiz', true ) ) ) {
	echo '<div class="in"><div class="spb">' . $spb . '</div></div>'; // phpcs:ignore
}
?>
<main id="icerik">
