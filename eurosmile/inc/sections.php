<?php
/** Secciones de la portada: la clienta puede ocultarlas y añadir secciones nuevas (fila «Secțiuni» del panel). */

defined( 'ABSPATH' ) || exit;

/** Secciones de la portada en orden: id => nombre en el panel. */
const ES_SECTIONS = array(
	'acasa'      => 'Prima pagină (fotografia mare)',
	'alege'      => 'Alegeți ce vă interesează (banda albastră)',
	'despre'     => 'Despre noi',
	'tratamente' => 'Tratamente',
	'rezultate'  => 'Rezultate (cazuri)',
	'tarife'     => 'Tarife',
	'recenzii'   => 'Recenzii',
	'programare' => 'Programare și formular',
	'contact'    => 'Cum ajungeți (harta)',
	'intrebari'  => 'Întrebări frecvente',
);

function es_section_on( string $id ): bool {
	return empty( es_or_default( 'sections.hide_' . $id ) );
}

/** Pinta las secciones nuevas que la clienta colocó después de $after. */
function es_extra_sections( string $after ): void {
	foreach ( (array) es_or_default( 'sections.extra' ) as $item ) {
		if ( ! is_array( $item ) || ( $item['after'] ?? '' ) !== $after || ! empty( $item['hidden'] ) ) {
			continue;
		}
		get_template_part( 'parts/extra', null, array( 'item' => $item ) );
	}
}

/** Campos del panel para la fila «Secțiuni». */
function es_sections_schema(): array {
	$hide = array();
	foreach ( ES_SECTIONS as $id => $label ) {
		if ( 'acasa' !== $id ) {
			$hide[] = es_f( 'hide_' . $id, 'Ascunde: ' . $label, 'bool' );
		}
	}
	return array(
		'label'  => 'Secțiuni',
		'fields' => array(
			es_f( 'sections', 'Secțiuni ascunse', 'group', array( 'fields' => $hide ) ),
			es_f(
				'sections',
				'Secțiuni noi',
				'group',
				array(
					'fields' => array(
						es_f(
							'extra',
							'Secțiunile adăugate de dumneavoastră',
							'repeater',
							array(
								'item_label' => 'title',
								'add'        => 'Adaugă o secțiune',
								'fields'     => array(
									es_f( 'id', 'Link către secțiune', 'key', array( 'prefix' => 'sectiune' ) ),
									es_f( 'after', 'Unde apare: după secțiunea', 'select', array( 'options' => ES_SECTIONS ) ),
									es_f( 'title', 'Titlu' ),
									es_f( 'text', 'Text', 'textarea', array( 'rows' => 6, 'help' => 'Lăsați un rând liber între paragrafe.' ) ),
									es_f( 'image', 'Fotografie (opțional)', 'image' ),
									es_f( 'image_alt', 'Descrierea fotografiei' ),
									es_f( 'button', 'Buton: text (opțional)' ),
									es_f( 'button_link', 'Buton: link', 'link', array( 'help' => 'O pagină, un telefon (tel:0723198723) sau o secțiune (#tarife).' ) ),
									es_f( 'hidden', 'Ascunde temporar această secțiune', 'bool' ),
								),
							)
						),
					),
				)
			),
		),
	);
}
