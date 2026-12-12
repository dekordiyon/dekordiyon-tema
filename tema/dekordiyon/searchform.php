<?php defined( 'ABSPATH' ) || exit; ?>
<form role="search" method="get" class="araf" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr" for="s-<?php echo esc_attr( $args['kimlik'] ?? 'g' ); ?>">Sitede ara</label>
	<input type="search" id="s-<?php echo esc_attr( $args['kimlik'] ?? 'g' ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Ne aramıştınız?" required>
	<button type="submit">Ara</button>
</form>
