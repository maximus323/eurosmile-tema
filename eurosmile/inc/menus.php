<?php
/**
 * Menús editables en Aspect > Meniuri. Al activar el tema se crean con los enlaces de siempre;
 * después la clienta añade, quita o reordena (también páginas nuevas). Sin menú asignado se usan los de fábrica.
 */

defined( 'ABSPATH' ) || exit;

const ES_MENUS = array(
	'principal' => array(
		'name'  => 'Meniu principal (calculator)',
		'items' => array(
			array( 'Despre noi', '#despre' ),
			array( 'Tratamente', '#tratamente' ),
			array( 'Rezultate', '#rezultate' ),
			array( 'Tarife', '#tarife' ),
			array( 'Programare', '#programare' ),
			array( 'Întrebări', '#intrebari' ),
		),
	),
	'telefon'   => array(
		'name'  => 'Meniu pe telefon',
		'items' => array(
			array( 'Despre noi', '#despre' ),
			array( 'Tratamente', '#tratamente' ),
			array( 'Rezultate', '#rezultate' ),
			array( 'Tarife', '#tarife' ),
			array( 'Recenzii', '#recenzii' ),
			array( 'Programare', '#programare' ),
			array( 'Întrebări frecvente', '#intrebari' ),
			array( 'Cum ajungeți', '#contact' ),
		),
	),
);

add_action(
	'after_setup_theme',
	static function (): void {
		register_nav_menus(
			array(
				'principal' => 'Meniul de sus (pe calculator: jumătate la stânga de logo, jumătate la dreapta)',
				'telefon'   => 'Meniul de pe telefon și tabletă',
			)
		);
	}
);

/** Enlaces de un menú: [[texto, url, nueva pestaña]]. Solo el primer nivel. */
function es_menu( string $location ): array {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array_map( static fn( array $i ): array => array( $i[0], es_link( $i[1] ), false ), ES_MENUS[ $location ]['items'] );
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] ) ?: array();
	$links = array();
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent ) {
			continue;
		}
		$links[] = array( (string) $item->title, es_link( (string) $item->url ), '_blank' === $item->target );
	}
	return $links;
}

/** Pinta los enlaces de un menú. */
function es_menu_links( array $links ): void {
	foreach ( $links as [ $title, $url, $blank ] ) {
		printf( '<a href="%s"%s>%s</a>', esc_attr( $url ), $blank ? ' target="_blank" rel="noopener noreferrer"' : '', esc_html( $title ) );
	}
}

/** Crea los menús de fábrica y los asigna, sin tocar los que la clienta ya tenga. */
function es_create_default_menus(): void {
	// add_option() falla si ya existe: así dos peticiones a la vez no crean los menús dos veces.
	if ( ! add_option( 'eurosmile_menus_created', 1, '', false ) ) {
		return;
	}
	$locations = get_nav_menu_locations();
	foreach ( ES_MENUS as $location => $menu ) {
		if ( ! empty( $locations[ $location ] ) ) {
			continue;
		}
		$existing = wp_get_nav_menu_object( $menu['name'] );
		$menu_id  = $existing ? (int) $existing->term_id : wp_create_nav_menu( $menu['name'] );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			continue;
		}
		if ( ! $existing ) {
			foreach ( $menu['items'] as $position => [ $title, $url ] ) {
				wp_update_nav_menu_item(
					(int) $menu_id,
					0,
					array(
						'menu-item-title'    => $title,
						'menu-item-url'      => $url,
						'menu-item-type'     => 'custom',
						'menu-item-status'   => 'publish',
						'menu-item-position' => $position + 1,
					)
				);
			}
		}
		$locations[ $location ] = (int) $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}
add_action( 'after_switch_theme', 'es_create_default_menus' );
add_action(
	'admin_init',
	static function (): void {
		if ( ! get_option( 'eurosmile_menus_created' ) && current_user_can( 'edit_theme_options' ) ) {
			es_create_default_menus();
		}
	}
);
