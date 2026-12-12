<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="ft">
	<div class="in">
		<div class="fr">
			<a class="flogo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Dekordiyon ana sayfa"><?php echo dkd_logo( true ); // phpcs:ignore ?></a>
			<div class="fb">
				<div class="fbt">
					<a href="<?php echo esc_url( dkd_ayar( 'iletisim_url', home_url( '/iletisim/' ) ) ); ?>"><i class="ic" style="background:#1F4A7A"><?php echo dkd_ikon( 'posta' ); // phpcs:ignore ?></i>İletişim</a>
					<a href="<?php echo esc_url( dkd_ayar( 'reklam_url', home_url( '/reklam/' ) ) ); ?>"><i class="ic" style="background:#D9481C"><?php echo dkd_ikon( 'hoparlor' ); // phpcs:ignore ?></i>Reklam Verin</a>
				</div>
				<div class="fsoc">
					<?php foreach ( dkd_sosyal() as $k => $s ) : ?>
						<a class="ic" style="background:<?php echo esc_attr( $s[2] ); ?>" href="<?php echo esc_url( $s[1] ); ?>" aria-label="<?php echo esc_attr( $s[0] ); ?>" rel="noopener" target="_blank"><?php echo dkd_ikon( $k ); // phpcs:ignore ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<div class="fd">
			<nav class="fl4" aria-label="Kurumsal">
				<a href="<?php echo esc_url( home_url( '/hakkimizda/' ) ); ?>">Hakkımızda</a><a href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/gizlilik/' ) ); ?>">Gizlilik</a><a href="<?php echo esc_url( home_url( '/cerez-politikasi/' ) ); ?>">Çerezler</a><a href="<?php echo esc_url( home_url( '/kvkk/' ) ); ?>">KVKK</a>
			</nav>
			<div>© 2014–<?php echo esc_html( wp_date( 'Y' ) ); ?> Dekordiyon</div>
		</div>
		<?php
		// Ücretli bağlantılar: yalnızca panelde kayıt varsa görünür.
		if ( function_exists( 'dkds_ucretli_baglantilar' ) ) {
			dkds_ucretli_baglantilar();
		}
		?>
	</div>
</footer>
<nav class="bn" aria-label="Alt gezinme">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php echo dkd_ikon( 'ev' ); // phpcs:ignore ?>Ana sayfa</a>
	<a href="<?php echo esc_url( dkd_ayar( 'kategoriler_url', home_url( '/kategoriler/' ) ) ); ?>"><?php echo dkd_ikon( 'izgara' ); // phpcs:ignore ?>Kategoriler</a>
	<a href="<?php echo esc_url( dkd_ayar( 'araclar_sayfa', home_url( '/hesaplama-araclari/' ) ) ); ?>"><?php echo dkd_ikon( 'hesap' ); // phpcs:ignore ?>Araçlar</a>
	<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php echo dkd_ikon( 'ara' ); // phpcs:ignore ?>Ara</a>
	<a href="<?php echo esc_url( home_url( '/#populer' ) ); ?>"><?php echo dkd_ikon( 'yildiz' ); // phpcs:ignore ?>Popüler</a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
