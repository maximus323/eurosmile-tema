<?php
/** Tema Eurosmile: el diseño de la web con el contenido editable desde «Conținut site». */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/content.php' );
require_once get_theme_file_path( 'inc/schema.php' );
require_once get_theme_file_path( 'inc/admin.php' );
require_once get_theme_file_path( 'inc/form.php' );

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'style', 'script', 'gallery', 'caption', 'search-form' ) );
	}
);

add_filter( 'language_attributes', static fn(): string => 'lang="ro"' );

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$css = 'assets/css/styles.css';
		$js  = 'assets/js/main.js';
		wp_enqueue_style( 'eurosmile', get_theme_file_uri( $css ), array(), (string) filemtime( get_theme_file_path( $css ) ) );
		wp_enqueue_script( 'eurosmile', get_theme_file_uri( $js ), array(), (string) filemtime( get_theme_file_path( $js ) ), array( 'strategy' => 'defer' ) );
		if ( is_front_page() ) {
			foreach ( array( 'wp-block-library', 'classic-theme-styles', 'global-styles' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
		}
	},
	100
);

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_action(
	'wp_head',
	static function (): void {
		echo '<script>document.documentElement.classList.replace("no-js","js");</script>' . "\n";
		echo '<meta name="theme-color" content="#2d2f31">' . "\n";
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" sizes="any">' . "\n", esc_url( get_theme_file_uri( 'assets/img/favicon.ico' ) ) );
			printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( get_theme_file_uri( 'assets/img/favicon-32.png' ) ) );
			printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/apple-touch-icon.png' ) ) );
		}
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/montserrat-latin.woff2' ) ) );
	},
	1
);

/**
 * Horario para Google (datos estructurados). El texto visible se edita en «Conținut site»;
 * si cambia el horario, hay que cambiarlo también aquí.
 */
const ES_OPENING_HOURS = array(
	array( array( 'Monday', 'Wednesday', 'Friday' ), '14:00', '20:00' ),
	array( array( 'Tuesday', 'Thursday' ), '08:00', '13:00' ),
);

/** Descripción para Google de las páginas legales. */
const ES_LEGAL_DESCRIPTIONS = array(
	'politica-de-confidentialitate' => 'Cum prelucrează Eurosmile datele personale ale pacienților și vizitatorilor site-ului și ce drepturi aveți, conform RGPD.',
	'politica-de-cookies'           => 'Site-ul Eurosmile nu folosește cookie-uri, statistici de trafic sau publicitate. Află ce servicii externe sunt legate de pe site.',
	'termeni-si-conditii'           => 'Termenii de folosire a site-ului Eurosmile: programări, prețuri, rezultate prezentate, drepturi de autor și reclamații.',
);

/* Seguridad: no anunciar la versión de WordPress, cerrar XML-RPC y no listar usuarios a quien no ha iniciado sesión. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );
add_filter(
	'wp_headers',
	static function ( array $headers ): array {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);
add_filter(
	'rest_endpoints',
	static function ( array $endpoints ): array {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

add_action(
	'wp_head',
	static function (): void {
		if ( es_has_seo_plugin() || ! is_page() ) {
			return;
		}
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( ES_LEGAL_DESCRIPTIONS[ $slug ] ) ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( ES_LEGAL_DESCRIPTIONS[ $slug ] ) );
		}
	},
	2
);

/** Con un plugin de SEO activo, el título y las etiquetas sociales son cosa suya. */
function es_has_seo_plugin(): bool {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_filter(
	'pre_get_document_title',
	static function ( string $title ): string {
		return is_front_page() && ! es_has_seo_plugin() && es( 'general.seo_title' ) ? (string) es( 'general.seo_title' ) : $title;
	}
);

add_action(
	'wp_head',
	static function (): void {
		if ( ! is_front_page() ) {
			return;
		}
		$hero = es_image( es( 'hero.image' ) );
		if ( $hero ) {
			printf( '<link rel="preload" href="%s" as="image">' . "\n", esc_url( $hero['url'] ) );
		}
		if ( ! es_has_seo_plugin() ) {
			$url   = home_url( '/' );
			$title = (string) es( 'general.seo_title' );
			$desc  = (string) es( 'general.seo_description' );
			$image = get_theme_file_uri( 'assets/img/og-eurosmile.jpg' );
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
			echo '<meta property="og:type" content="website">' . "\n" . '<meta property="og:locale" content="ro_RO">' . "\n" . '<meta property="og:site_name" content="Eurosmile">' . "\n";
			printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		}
		$address = preg_split( '/\R/u', trim( (string) es( 'footer.address' ) ) ) ?: array( '' );
		$rating  = str_replace( ',', '.', (string) es( 'general.rating' ) );
		$data    = array(
			'@context'  => 'https://schema.org',
			'@type'     => 'Dentist',
			'name'      => 'Eurosmile',
			'legalName' => 'CMI Lazăr Cristina Alina',
			'url'       => home_url( '/' ),
			'telephone' => array_map( static fn( string $p ): string => substr( es_tel( $p ), 4 ), array_filter( array( (string) es( 'general.phone1' ), (string) es( 'general.phone2' ) ) ) ),
			'email'     => es( 'general.email' ),
			'address'   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $address[0],
				'addressLocality' => 'București',
				'addressRegion'   => 'Sector 6',
				'postalCode'      => '061981',
				'addressCountry'  => 'RO',
			),
			'geo'       => array( '@type' => 'GeoCoordinates', 'latitude' => 44.4178544, 'longitude' => 26.0029068 ),
		);
		$data['openingHoursSpecification'] = array_map(
			static fn( array $slot ): array => array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $slot[0], 'opens' => $slot[1], 'closes' => $slot[2] ),
			ES_OPENING_HOURS
		);
		if ( es( 'footer.cui' ) ) {
			$data['taxID'] = (string) es( 'footer.cui' );
		}
		if ( is_numeric( $rating ) && (int) es( 'general.reviews_count' ) > 0 ) {
			$data['aggregateRating'] = array( '@type' => 'AggregateRating', 'ratingValue' => $rating, 'reviewCount' => (string) es( 'general.reviews_count' ), 'bestRating' => '5' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>' . "\n";
	},
	5
);

/** Cabeceras de seguridad: la parte de _headers que tiene sentido dentro de WordPress. */
add_action(
	'send_headers',
	static function (): void {
		if ( is_admin() ) {
			return;
		}
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), browsing-topics=()' );
		if ( is_ssl() ) {
			header( 'Strict-Transport-Security: max-age=31536000' );
		}
	}
);

/** IDs del contenido que ya existía al activar el tema: no se borra, pero deja de verse. */
function es_old_content(): array {
	$ids = get_option( 'eurosmile_old_content' );
	return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
}

/** Nada de la web vieja queda a la vista: sus direcciones llevan a la sección nueva o a la portada. */
add_action(
	'template_redirect',
	static function (): void {
		global $wp;
		if ( is_preview() || get_query_var( 'sitemap' ) || get_query_var( 'sitemap-stylesheet' ) ) {
			return;
		}
		$map    = apply_filters(
			'eurosmile_old_urls',
			array(
				'tarife'    => '#tarife',
				'rezultate' => '#rezultate',
				'contact'   => '#contact',
				'servicii'  => '#tratamente',
			)
		);
		$path   = trim( (string) $wp->request, '/' );
		$target = $map[ $path ] ?? null;
		if ( null === $target && ! is_front_page() ) {
			$old_item = is_singular() && in_array( get_queried_object_id(), es_old_content(), true );
			if ( $old_item || is_attachment() || is_archive() || is_search() || is_feed() || is_home() ) {
				$target = '';
			}
		}
		if ( null !== $target ) {
			wp_safe_redirect( home_url( '/' . $target ), 301 );
			exit;
		}
	},
	5
);

/** El mapa del sitio para Google solo enseña lo nuevo. */
add_filter( 'wp_sitemaps_taxonomies', '__return_empty_array' );
add_filter( 'wp_sitemaps_add_provider', static fn( $provider, string $name ) => 'users' === $name ? false : $provider, 10, 2 );
add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( array $args ): array {
		$args['post__not_in'] = es_old_content();
		return $args;
	}
);
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );

/** Páginas legales que trae el tema (texto en legal/{slug}.html). */
function es_legal_pages(): array {
	return array(
		'politica-de-confidentialitate' => 'Politica de confidențialitate',
		'politica-de-cookies'           => 'Politica de cookies',
		'termeni-si-conditii'           => 'Termeni și condiții',
	);
}

/** Crea las páginas legales que falten; las que ya existen no se tocan. */
function es_create_legal_pages(): void {
	foreach ( es_legal_pages() as $slug => $title ) {
		$file = get_theme_file_path( "legal/{$slug}.html" );
		if ( get_page_by_path( $slug ) || ! is_file( $file ) ) {
			continue;
		}
		$html = str_replace( '{{home}}', untrailingslashit( home_url() ), (string) file_get_contents( $file ) );
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $html,
			)
		);
	}
	update_option( 'eurosmile_legal_pages', array_keys( es_legal_pages() ), false );
}

/** Con el tema ya activo, una página legal nueva se crea la próxima vez que se entra al panel. */
add_action(
	'admin_init',
	static function (): void {
		if ( get_option( 'eurosmile_legal_pages' ) !== array_keys( es_legal_pages() ) && current_user_can( 'publish_pages' ) ) {
			es_create_legal_pages();
		}
	}
);

/** Al activar el tema: guarda el contenido inicial, anota lo que ya existía y crea las páginas legales, sin pisar nada. */
add_action(
	'after_switch_theme',
	static function (): void {
		if ( ! is_array( get_option( 'eurosmile_content' ) ) ) {
			add_option( 'eurosmile_content', es_defaults() );
		}
		$pages = es_legal_pages();
		if ( ! is_array( get_option( 'eurosmile_old_content' ) ) ) {
			$old = get_posts(
				array(
					'post_type'      => get_post_types( array( 'public' => true ) ),
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'fields'         => 'ids',
				)
			);
			$keep = array_filter( array_map( static fn( string $slug ): int => (int) get_page_by_path( $slug )?->ID, array_keys( $pages ) ) );
			add_option( 'eurosmile_old_content', array_values( array_diff( array_map( 'intval', $old ), $keep ) ), '', false );
		}
		es_create_legal_pages();
	}
);
