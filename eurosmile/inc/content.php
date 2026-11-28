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

/**
 * Añade a lo guardado los campos que trae una versión nueva del tema, con su valor de fábrica.
 * Nunca toca lo que ya existe, y las listas (casos, precios…) se dejan tal como las guardó la clienta.
 */
function es_fill_missing( array $saved, array $defaults ): array {
	if ( array_is_list( $saved ) && array_is_list( $defaults ) ) {
		return $saved;
	}
	foreach ( $defaults as $key => $value ) {
		if ( ! array_key_exists( $key, $saved ) ) {
			$saved[ $key ] = $value;
		} elseif ( is_array( $value ) && is_array( $saved[ $key ] ) ) {
			$saved[ $key ] = es_fill_missing( $saved[ $key ], $value );
		}
	}
	return $saved;
}

function es_content(): array {
	static $content = null;
	if ( null === $content ) {
		$saved   = get_option( 'eurosmile_content' );
		$content = is_array( $saved ) ? es_fill_missing( $saved, es_defaults() ) : es_defaults();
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

/**
 * Como es(), pero si el contenido guardado aún no tiene ese campo (llegó en una versión nueva del tema)
 * usa el valor de fábrica. Si la clienta lo vació a propósito, se respeta lo vacío.
 */
function es_or_default( string $path ): mixed {
	$value = es( $path, null );
	if ( null !== $value ) {
		return $value;
	}
	$value = es_defaults();
	foreach ( explode( '.', $path ) as $key ) {
		if ( ! is_array( $value ) || ! array_key_exists( $key, $value ) ) {
			return null;
		}
		$value = $value[ $key ];
	}
	return $value;
}

/** Días de la semana: clave del panel => [nombre en rumano, nombre para Google]. */
const ES_DAYS = array(
	'mon' => array( 'Luni', 'Monday' ),
	'tue' => array( 'Marți', 'Tuesday' ),
	'wed' => array( 'Miercuri', 'Wednesday' ),
	'thu' => array( 'Joi', 'Thursday' ),
	'fri' => array( 'Vineri', 'Friday' ),
	'sat' => array( 'Sâmbătă', 'Saturday' ),
	'sun' => array( 'Duminică', 'Sunday' ),
);

/** Hora «8:00», «08.00» u «8» → «08:00». Vacío si no se entiende. */
function es_time( string $text ): string {
	if ( ! preg_match( '/^\s*(\d{1,2})(?:[:.](\d{2}))?\s*$/', $text, $m ) || (int) $m[1] > 24 || (int) ( $m[2] ?? 0 ) > 59 ) {
		return '';
	}
	return sprintf( '%02d:%02d', (int) $m[1], (int) ( $m[2] ?? 0 ) );
}

/** Horario del panel: lista de [días (claves), abre, cierra], solo las filas completas. */
function es_hours(): array {
	$out = array();
	foreach ( (array) es_or_default( 'general.hours' ) as $item ) {
		$days   = array_keys( array_filter( array_intersect_key( (array) $item, ES_DAYS ) ) );
		$opens  = es_time( (string) ( $item['opens'] ?? '' ) );
		$closes = es_time( (string) ( $item['closes'] ?? '' ) );
		if ( $days && $opens && $closes ) {
			$out[] = array( $days, $opens, $closes );
		}
	}
	return $out;
}

/** «Luni, miercuri, vineri» / «Marți și joi». */
function es_days_label( array $days ): string {
	$names = array_map( static fn( string $d ): string => ES_DAYS[ $d ][0], $days );
	$names = array_map( static fn( string $n, int $i ): string => $i ? mb_strtolower( $n ) : $n, $names, array_keys( $names ) );
	return 2 === count( $names ) ? implode( ' și ', $names ) : implode( ', ', $names );
}

/** Texto del horario para la web: sale de la tabla del panel, más la nota opcional. */
function es_schedule_text( string $fallback_path ): string {
	$lines = array_map( static fn( array $h ): string => es_days_label( $h[0] ) . ': ' . $h[1] . ' – ' . $h[2], es_hours() );
	if ( ! $lines ) {
		return (string) es( $fallback_path );
	}
	$note = trim( (string) es_or_default( 'general.hours_note' ) );
	return implode( "\n", $note ? array_merge( $lines, array( $note ) ) : $lines );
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
