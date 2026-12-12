<?php
/**
 * SEO: başlık, açıklama, kanonik adres, robots, Open Graph, yapılandırılmış veri (JSON-LD).
 * Rank Math'ten gelen veriler aktarılmadan da okunur (yedek olarak rank_math_* alanlarına bakılır).
 */
defined( 'ABSPATH' ) || exit;

/** Yazının SEO alanı: önce kendi alanımız, yoksa Rank Math alanı. */
function dkds_seo( int $id, string $alan ): string {
	$bizim = [ 'baslik' => '_dkds_baslik', 'aciklama' => '_dkds_aciklama', 'kanonik' => '_dkds_kanonik' ];
	$rm    = [ 'baslik' => 'rank_math_title', 'aciklama' => 'rank_math_description', 'kanonik' => 'rank_math_canonical_url' ];
	$v     = (string) get_post_meta( $id, $bizim[ $alan ], true );
	if ( '' === $v ) {
		$v = (string) get_post_meta( $id, $rm[ $alan ], true );
	}
	return dkds_rm_degisken( trim( $v ), $id );
}

/** Rank Math şablon değişkenlerinden sık kullanılanları çözer. */
function dkds_rm_degisken( string $s, int $id = 0 ): string {
	if ( false === strpos( $s, '%' ) ) {
		return $s;
	}
	$kat = $id ? get_the_category( $id ) : [];
	$s   = strtr( $s, [
		'%title%'       => $id ? get_the_title( $id ) : '',
		'%sep%'         => (string) dkds_ayar( 'seo_ayrac', '-' ),
		'%sitename%'    => get_bloginfo( 'name' ),
		'%excerpt%'     => $id ? wp_strip_all_tags( get_the_excerpt( $id ) ) : '',
		'%category%'    => $kat ? $kat[0]->name : '',
		'%primary_category%' => $kat ? $kat[0]->name : '',
		'%currentyear%' => wp_date( 'Y' ),
		'%currentmonth%' => wp_date( 'F' ),
		'%page%'        => '',
	] );
	return trim( preg_replace( '/%[a-z_]+%/', '', $s ) );
}

function dkds_noindex( int $id ): bool {
	if ( get_post_meta( $id, '_dkds_noindex', true ) ) {
		return true;
	}
	$rm = get_post_meta( $id, 'rank_math_robots', true );
	return is_array( $rm ) && in_array( 'noindex', $rm, true );
}

// Belge başlığı.
add_filter( 'document_title_separator', fn() => (string) dkds_ayar( 'seo_ayrac', '-' ) );
add_filter( 'pre_get_document_title', function ( $t ) {
	if ( is_singular() ) {
		$ozel = dkds_seo( get_queried_object_id(), 'baslik' );
		if ( $ozel ) {
			return $ozel;
		}
	}
	return $t;
}, 20 );

/** Sayfanın açıklaması. */
function dkds_aciklama(): string {
	if ( is_singular() ) {
		$id = get_queried_object_id();
		$a  = dkds_seo( $id, 'aciklama' );
		if ( ! $a ) {
			$p = get_post( $id );
			$a = has_excerpt( $id ) ? $p->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ), 28, '…' );
		}
		return wp_strip_all_tags( $a );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$t = get_queried_object();
		$a = (string) get_term_meta( $t->term_id, 'rank_math_description', true );
		return wp_strip_all_tags( dkds_rm_degisken( $a ) ?: term_description( $t ) );
	}
	if ( is_front_page() ) {
		return wp_strip_all_tags( get_bloginfo( 'description' ) );
	}
	return '';
}

/** Kanonik adres (sayfalı arşivlerde kendi sayfası). */
function dkds_kanonik(): string {
	if ( is_singular() ) {
		$id = get_queried_object_id();
		return dkds_seo( $id, 'kanonik' ) ?: (string) wp_get_canonical_url( $id );
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_category() || is_tag() || is_tax() || is_author() ) {
		$u = is_author() ? get_author_posts_url( get_queried_object_id() ) : get_term_link( get_queried_object() );
		$s = max( 1, (int) get_query_var( 'paged' ) );
		return is_wp_error( $u ) ? '' : ( $s > 1 ? trailingslashit( $u ) . user_trailingslashit( 'page/' . $s, 'paged' ) : $u );
	}
	return '';
}

remove_action( 'wp_head', 'rel_canonical' );
add_filter( 'wp_robots', function ( $r ) {
	if ( is_search() || is_404() || ( is_singular() && dkds_noindex( get_queried_object_id() ) ) || is_date() || is_attachment() ) {
		$r['noindex'] = true;
		$r['follow']  = true;
		unset( $r['max-image-preview'] );
	} else {
		$r['max-image-preview'] = 'large';
		$r['max-snippet']       = '-1';
		$r['max-video-preview'] = '-1';
	}
	return $r;
} );

add_action( 'wp_head', function () {
	$aciklama = dkds_aciklama();
	$kanonik  = dkds_kanonik();
	if ( $aciklama ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_html_excerpt( $aciklama, 160, '…' ) ) );
	}
	if ( $kanonik ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $kanonik ) );
	}

	// Open Graph / Twitter.
	$og = [
		'og:locale'    => 'tr_TR',
		'og:site_name' => get_bloginfo( 'name' ),
		'og:type'      => is_singular( 'post' ) ? 'article' : 'website',
		'og:title'     => wp_get_document_title(),
		'og:url'       => $kanonik ?: home_url( add_query_arg( [] ) ),
	];
	if ( $aciklama ) {
		$og['og:description'] = $aciklama;
	}
	if ( is_singular() && has_post_thumbnail() ) {
		$g = wp_get_attachment_image_src( get_post_thumbnail_id(), 'dkd-buyuk' ) ?: wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		if ( $g ) {
			$og['og:image']        = $g[0];
			$og['og:image:width']  = $g[1];
			$og['og:image:height'] = $g[2];
		}
	}
	if ( is_singular( 'post' ) ) {
		$og['article:published_time'] = get_the_date( DATE_W3C );
		$og['article:modified_time']  = get_the_modified_date( DATE_W3C );
	}
	foreach ( $og as $k => $v ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $k ), esc_attr( (string) $v ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	// Yapılandırılmış veri.
	$kurulus = [
		'@type'  => 'Organization',
		'@id'    => home_url( '/#kurulus' ),
		'name'   => 'Dekordiyon',
		'url'    => home_url( '/' ),
		'logo'   => [ '@type' => 'ImageObject', 'url' => get_template_directory_uri() . '/assets/img/ikon-512.png', 'width' => 512, 'height' => 512 ],
		'sameAs' => array_values( array_filter( [ dkds_ayar( 'sosyal_fb' ), dkds_ayar( 'sosyal_pi' ), dkds_ayar( 'sosyal_ig' ), dkds_ayar( 'sosyal_yt' ) ] ) ),
	];
	$grafik = [ $kurulus, [
		'@type'     => 'WebSite',
		'@id'       => home_url( '/#site' ),
		'url'       => home_url( '/' ),
		'name'      => get_bloginfo( 'name' ),
		'inLanguage' => 'tr-TR',
		'publisher' => [ '@id' => home_url( '/#kurulus' ) ],
		'potentialAction' => [ '@type' => 'SearchAction', 'target' => home_url( '/?s={search_term_string}' ), 'query-input' => 'required name=search_term_string' ],
	] ];

	if ( is_singular( 'post' ) ) {
		$id    = get_queried_object_id();
		$yazar = (int) get_post_field( 'post_author', $id );
		$makale = [
			'@type'            => 'BlogPosting',
			'@id'              => get_permalink( $id ) . '#makale',
			'headline'         => wp_strip_all_tags( get_the_title( $id ) ),
			'description'      => $aciklama,
			'datePublished'    => get_the_date( DATE_W3C, $id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $id ),
			'mainEntityOfPage' => get_permalink( $id ),
			'inLanguage'       => 'tr-TR',
			'author'           => function_exists( 'dkd_yazar' ) && dkd_yazar( $yazar )['ekip']
				? [ '@type' => 'Organization', 'name' => dkd_yazar( $yazar )['ad'], 'url' => dkd_yazar( $yazar )['url'] ]
				: [
					'@type'    => 'Person',
					'name'     => get_the_author_meta( 'display_name', $yazar ),
					'url'      => get_author_posts_url( $yazar ),
					'jobTitle' => (string) get_user_meta( $yazar, 'dkd_unvan', true ) ?: null,
				],
			'publisher'        => [ '@id' => home_url( '/#kurulus' ) ],
			'isPartOf'         => [ '@id' => home_url( '/#site' ) ],
		];
		if ( ! empty( $og['og:image'] ) ) {
			$makale['image'] = [ '@type' => 'ImageObject', 'url' => $og['og:image'], 'width' => $og['og:image:width'], 'height' => $og['og:image:height'] ];
		}
		$makale['author'] = array_filter( $makale['author'] );
		$grafik[]         = $makale;

		$izler = [ [ 'Ana sayfa', home_url( '/' ) ] ];
		$kat   = function_exists( 'dkd_kategori' ) ? dkd_kategori( $id ) : null;
		if ( $kat ) {
			foreach ( array_reverse( get_ancestors( $kat->term_id, 'category' ) ) as $u ) {
				$izler[] = [ get_term( $u )->name, get_term_link( $u ) ];
			}
			$izler[] = [ $kat->name, get_term_link( $kat ) ];
		}
		$izler[]  = [ wp_strip_all_tags( get_the_title( $id ) ), get_permalink( $id ) ];
		$grafik[] = [
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array_map( fn( $i, $x ) => [ '@type' => 'ListItem', 'position' => $i + 1, 'name' => $x[0], 'item' => $x[1] ], array_keys( $izler ), $izler ),
		];
	}
	printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $grafik ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
}, 1 );

// Site haritası: WordPress'in kendi haritası. Rank Math adresleri ona yönlenir.
add_action( 'parse_request', function () {
	$yol = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore
	if ( in_array( $yol, [ '/sitemap_index.xml', '/sitemap.xml' ], true ) ) {
		wp_safe_redirect( home_url( '/wp-sitemap.xml' ), 301 );
		exit;
	}
}, 1 );
add_filter( 'wp_sitemaps_taxonomies', function ( $t ) {
	unset( $t['post_format'] );
	return $t;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $a ) {
	$a['meta_query'] = [ 'relation' => 'OR', [ 'key' => '_dkds_noindex', 'compare' => 'NOT EXISTS' ], [ 'key' => '_dkds_noindex', 'value' => '1', 'compare' => '!=' ] ]; // phpcs:ignore
	return $a;
} );
