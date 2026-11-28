<?php
/** Lectura del contenido del sitio y ayudas para pintarlo. */

defined( 'ABSPATH' ) || exit;

function es_defaults(): array {
	static $defaults = null;
	if ( null === $defaults ) {
		$json     = file_get_contents( get_theme_file_path( 'default-content.json' ) );
		$defaults = json_decode( (string) $json, true ) ?: array();
	}
	return $defaults;
}

function es_content(): array {
	static $content = null;
	if ( null === $content ) {
		$saved   = get_option( 'eurosmile_content' );
		$content = is_array( $saved ) ? array_replace( es_defaults(), $saved ) : es_defaults();
	}
	return $content;
}

/** Valor por ruta con puntos: es( 'hero.title' ). */
function es( string $path, mixed $default = '' ): mixed {
	$value = es_content();
	foreach ( explode( '.', $path ) as $key ) {
		if ( ! is_array( $value ) || ! array_key_exists( $key, $value ) ) {
			return $default;
		}
		$value = $value[ $key ];
	}
	return $value;
}

function es_e( string $path ): void {
	echo esc_html( (string) es( $path ) );
}

/** Texto con saltos de línea respetados. */
function es_lines( string $text ): string {
	return nl2br( esc_html( trim( $text ) ), false );
}

/** Párrafos separados por una línea en blanco. */
function es_paragraphs( string $text ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/u', $text ) ?: array() ) ) );
}

function es_tel( string $phone ): string {
	$digits = (string) preg_replace( '/\D+/', '', $phone );
	return 'tel:+' . ( str_starts_with( $digits, '0' ) ? '4' . $digits : $digits );
}

/** Los enlaces a secciones funcionan también desde las páginas interiores. */
function es_link( string $link ): string {
	if ( str_starts_with( $link, '#' ) && ! is_front_page() ) {
		$link = home_url( '/' . $link );
	}
	return esc_url( $link );
}

/** Imagen: número = biblioteca de medios; texto = imagen que trae el tema. */
function es_image( mixed $value ): array {
	if ( is_numeric( $value ) ) {
		$src = wp_get_attachment_image_src( (int) $value, 'full' );
		return $src ? array( 'url' => $src[0], 'w' => (int) $src[1], 'h' => (int) $src[2], 'id' => (int) $value ) : array();
	}
	$name = is_string( $value ) ? basename( $value ) : '';
	$file = get_theme_file_path( 'assets/img/' . $name );
	if ( '' === $name || ! is_file( $file ) ) {
		return array();
	}
	$size = wp_getimagesize( $file );
	return array( 'url' => get_theme_file_uri( 'assets/img/' . $name ), 'w' => (int) ( $size[0] ?? 0 ), 'h' => (int) ( $size[1] ?? 0 ), 'id' => 0 );
}

/** Pinta un <img>; $extra son atributos como class o loading. */
function es_img( mixed $value, string $alt = '', array $extra = array( 'loading' => 'lazy' ) ): void {
	$image = es_image( $value );
	if ( ! $image ) {
		return;
	}
	$attrs  = array( 'width' => $image['w'], 'height' => $image['h'], 'src' => $image['url'], 'alt' => $alt ) + $extra;
	$srcset = $image['id'] ? wp_get_attachment_image_srcset( $image['id'], 'full' ) : false;
	if ( $srcset ) {
		$attrs['srcset'] = $srcset;
		$attrs['sizes']  = $extra['sizes'] ?? '(max-width: 860px) 100vw, 50vw';
	}
	echo '<img';
	foreach ( $attrs as $name => $val ) {
		printf( ' %s="%s"', esc_attr( $name ), esc_attr( (string) $val ) );
	}
	echo '>';
}

function es_icon( string $name ): string {
	return '<svg aria-hidden="true"><use href="#i-' . esc_attr( $name ) . '"/></svg>';
}

function es_stars(): string {
	return '<span class="stars" aria-hidden="true">' . str_repeat( '<svg><use href="#i-star"/></svg>', 5 ) . '</span>';
}

function es_logo_word(): string {
	return '<span class="logo-word"><span class="lw-a">euro</span><span class="lw-b">smile</span></span>';
}

function es_logo_arc( bool $hidden = true ): string {
	$aria = $hidden ? ' aria-hidden="true"' : '';
	return '<svg class="logo-arc" viewBox="0 0 120 14"' . $aria . '><path d="M2 2c30 14 86 14 116 0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>';
}

/** Lo que va entre paréntesis no se parte en dos líneas. */
function es_kicker( string $text ): string {
	return (string) preg_replace( '/\(([^()]*)\)/u', '<span class="nowrap">($1)</span>', esc_html( $text ) );
}

function es_fact_value( string $value ): string {
	return str_replace( '★', '<small>★</small>', esc_html( $value ) );
}
