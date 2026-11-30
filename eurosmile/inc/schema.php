<?php
/**
 * Qué se puede editar en el panel. Cada pestaña es una lista de campos; los tipos son:
 * text, textarea, link, email, image, bool, select, key (identificador automático), group, repeater.
 */

defined( 'ABSPATH' ) || exit;

function es_f( string $key, string $label, string $type = 'text', array $more = array() ): array {
	return array( 'key' => $key, 'label' => $label, 'type' => $type ) + $more;
}

function es_schema(): array {
	$photo = array(
		es_f( 'image', 'Fotografie', 'image' ),
		es_f( 'label', 'Titlu', 'text', array( 'help' => 'De exemplu: Înainte, După, Etapa finală.' ) ),
		es_f( 'alt', 'Descrierea fotografiei', 'text', array( 'help' => 'Pentru Google și pentru persoanele cu deficiențe de vedere.' ) ),
		es_f( 'after', 'Eticheta albastră („După”)', 'bool' ),
		es_f( 'note', 'Text sub fotografie', 'textarea' ),
	);

	return array(
		'general' => array(
			'label'  => 'Date generale',
			'fields' => array(
				es_f(
					'general',
					'Contact',
					'group',
					array(
						'fields' => array(
							es_f( 'phone1', 'Telefon principal', 'text', array( 'help' => 'Apare în toată pagina și în butoanele de apel.' ) ),
							es_f( 'phone2', 'Al doilea telefon' ),
							es_f( 'email', 'E-mail', 'email' ),
							es_f( 'rating', 'Nota Google', 'text', array( 'help' => 'De exemplu: 4,9' ) ),
							es_f( 'reviews_count', 'Numărul de recenzii Google' ),
							es_f( 'maps_url', 'Linkul către recenziile Google', 'link' ),
						),
					)
				),
				es_f(
					'footer',
					'Subsolul paginii',
					'group',
					array(
						'fields' => array(
							es_f( 'tagline', 'Text de prezentare', 'textarea' ),
							es_f( 'address', 'Adresă', 'textarea' ),
							es_f( 'legal_name', 'Text în subsol, după ©', 'text', array( 'help' => 'Numele firmei și CUI-ul apar în Termeni și condiții și în Politica de confidențialitate.' ) ),
							es_f( 'cui', 'CUI (cod fiscal)', 'text', array( 'help' => 'Nu apare pe pagină: îl folosește doar Google, ca să identifice cabinetul.' ) ),
							es_f(
								'badges',
								'Insigne în subsol (ANPC etc.)',
								'repeater',
								array(
									'item_label' => 'alt',
									'add'        => 'Adaugă o insignă',
									'fields'     => array(
										es_f( 'image', 'Imagine', 'image' ),
										es_f( 'alt', 'Descriere', 'text', array( 'help' => 'De exemplu: ANPC – Soluționarea alternativă a litigiilor' ) ),
										es_f( 'link', 'Link', 'link' ),
									),
								)
							),
						),
					)
				),
				es_f(
					'general',
					'Program de lucru',
					'group',
					array(
						'fields' => array(
							es_f(
								'hours',
								'Intervale',
								'repeater',
								array(
									'item_label' => 'opens',
									'item_extra' => 'closes',
									'add'        => 'Adaugă un interval',
									'fields'     => array(
										es_f( 'mon', 'Luni', 'bool' ),
										es_f( 'tue', 'Marți', 'bool' ),
										es_f( 'wed', 'Miercuri', 'bool' ),
										es_f( 'thu', 'Joi', 'bool' ),
										es_f( 'fri', 'Vineri', 'bool' ),
										es_f( 'sat', 'Sâmbătă', 'bool' ),
										es_f( 'sun', 'Duminică', 'bool' ),
										es_f( 'opens', 'Deschis de la', 'text', array( 'help' => 'Ora, de exemplu 14:00.' ) ),
										es_f( 'closes', 'Până la', 'text', array( 'help' => 'Ora, de exemplu 20:00.' ) ),
									),
								)
							),
							es_f( 'hours_note', 'Notă sub program (opțional)', 'textarea', array( 'help' => 'De exemplu: „Sâmbătă și duminică: închis”. Programul apare la „Cum ajungeți”, în subsol și pentru Google. Întrebarea frecventă despre program se schimbă separat, în fila Întrebări.' ) ),
						),
					)
				),
				es_f(
					'general',
					'Google (titlul și descrierea din rezultatele căutării)',
					'group',
					array(
						'fields' => array(
							es_f( 'seo_title', 'Titlu' ),
							es_f( 'seo_description', 'Descriere', 'textarea' ),
						),
					)
				),
			),
		),
		'hero'    => array(
			'label'  => 'Prima pagină',
			'fields' => array(
				es_f(
					'hero',
					'Partea de sus',
					'group',
					array(
						'fields' => array(
							es_f( 'kicker', 'Rândul de deasupra titlului' ),
							es_f( 'title', 'Titlu' ),
							es_f( 'sub', 'Text sub titlu' ),
							es_f( 'phone_label', 'Text buton telefon', 'text', array( 'help' => 'Numărul de telefon se adaugă automat.' ) ),
							es_f( 'prices_label', 'Text buton tarife' ),
							es_f( 'rating_text', 'Text lângă nota Google' ),
							es_f( 'image', 'Fotografia de fundal', 'image' ),
							es_f( 'image_mobile', 'Fotografia de fundal pe telefon', 'image', array( 'help' => 'Fotografie verticală. Dacă o lași goală, se folosește cea de mai sus.' ) ),
							es_f( 'image_alt', 'Descrierea fotografiei' ),
						),
					)
				),
				es_f(
					'band',
					'Banda albastră',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f(
								'items',
								'Cercuri',
								'repeater',
								array(
									'item_label' => 'title',
									'add'        => 'Adaugă un cerc',
									'fields'     => array(
										es_f( 'title', 'Titlu', 'textarea' ),
										es_f( 'text', 'Text', 'textarea' ),
										es_f( 'link', 'Link', 'link', array( 'help' => 'De exemplu: #implantologie' ) ),
										es_f(
											'icon',
											'Pictogramă',
											'select',
											array(
												'options' => array(
													'implant'  => 'Implant',
													'brackets' => 'Aparat dentar',
													'sparkle'  => 'Dinte strălucitor',
													'child'    => 'Copil',
												),
											)
										),
									),
								)
							),
						),
					)
				),
			),
		),
		'about'   => array(
			'label'  => 'Despre noi',
			'fields' => array(
				es_f(
					'about',
					'Despre noi',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f( 'text', 'Text', 'textarea', array( 'rows' => 9, 'help' => 'Lasă un rând gol între paragrafe.' ) ),
							es_f( 'image', 'Fotografie', 'image' ),
							es_f( 'image_alt', 'Descrierea fotografiei' ),
							es_f( 'caption', 'Text peste fotografie' ),
							es_f(
								'facts',
								'Cifre',
								'repeater',
								array(
									'item_label' => 'value',
									'add'        => 'Adaugă o cifră',
									'fields'     => array(
										es_f( 'value', 'Cifra' ),
										es_f( 'label', 'Text' ),
									),
								)
							),
							es_f( 'button', 'Text buton' ),
							es_f( 'link', 'Link buton', 'link' ),
						),
					)
				),
			),
		),
		'rows'    => array(
			'label'  => 'Tratamente',
			'fields' => array(
				es_f(
					'rows',
					'Tratamente',
					'repeater',
					array(
						'item_label' => 'title',
						'add'        => 'Adaugă un tratament',
						'fields'     => array(
							es_f( 'id', 'Link către această secțiune', 'key', array( 'prefix' => 'tratament' ) ),
							es_f( 'title', 'Titlu' ),
							es_f( 'text', 'Text', 'textarea', array( 'rows' => 6, 'help' => 'Lasă un rând gol între paragrafe.' ) ),
							es_f(
								'chips',
								'Prețuri afișate',
								'repeater',
								array(
									'item_label' => 'name',
									'add'        => 'Adaugă un preț',
									'fields'     => array(
										es_f( 'name', 'Serviciu' ),
										es_f( 'price', 'Preț' ),
										es_f( 'suffix', 'După preț', 'text', array( 'help' => 'Opțional, de exemplu: /arcadă' ) ),
									),
								)
							),
							es_f( 'btn1', 'Primul buton: text' ),
							es_f( 'btn1_link', 'Primul buton: link', 'link', array( 'help' => 'De exemplu: #caz-8 sau tel:+40770957297' ) ),
							es_f( 'btn2', 'Al doilea buton: text' ),
							es_f( 'btn2_link', 'Al doilea buton: link', 'link' ),
							es_f( 'image', 'Fotografie', 'image' ),
							es_f( 'image_alt', 'Descrierea fotografiei' ),
							es_f( 'caption', 'Text peste fotografie' ),
						),
					)
				),
				es_f(
					'services',
					'Toate specialitățile',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f(
								'items',
								'Specialități',
								'repeater',
								array(
									'item_label' => 'title',
									'add'        => 'Adaugă o specialitate',
									'fields'     => array(
										es_f( 'title', 'Titlu' ),
										es_f( 'text', 'Text', 'textarea' ),
									),
								)
							),
						),
					)
				),
			),
		),
		'results' => array(
			'label'  => 'Cazuri',
			'fields' => array(
				es_f(
					'results',
					'Rezultate',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f( 'lead', 'Text introductiv', 'textarea' ),
							es_f( 'more', 'Text buton „Vezi încă”', 'text', array( 'help' => '{n} se înlocuiește automat cu numărul de cazuri ascunse.' ) ),
							es_f(
								'cases',
								'Cazuri',
								'repeater',
								array(
									'item_label' => 'tag',
									'item_extra' => 'title',
									'add'        => 'Adaugă un caz',
									'fields'     => array(
										es_f( 'id', 'Link către acest caz', 'key', array( 'prefix' => 'caz' ) ),
										es_f( 'tag', 'Titlul de sus', 'text', array( 'help' => 'De exemplu: Implantologie · Sinus lift' ) ),
										es_f( 'title', 'Titlul cazului' ),
										es_f( 'text', 'Descriere', 'textarea' ),
										es_f( 'hidden', 'Ascuns sub butonul „Vezi încă”', 'bool' ),
										es_f( 'slider', 'Comparator înainte/după cu bară', 'bool', array( 'help' => 'Folosește primele două fotografii: prima = înainte, a doua = după. Trebuie să fie aliniate.' ) ),
										es_f( 'titled', 'Titlurile fotografiilor deasupra lor', 'bool' ),
										es_f(
											'photos',
											'Fotografii',
											'repeater',
											array(
												'item_label' => 'label',
												'add'        => 'Adaugă o fotografie',
												'fields'     => $photo,
											)
										),
										es_f( 'stages_label', 'Text buton etape', 'text', array( 'help' => 'De exemplu: Vezi etapele (4)' ) ),
										es_f(
											'stages',
											'Etape (se deschid la apăsarea butonului)',
											'repeater',
											array(
												'item_label' => 'label',
												'add'        => 'Adaugă o etapă',
												'fields'     => array(
													es_f( 'image', 'Fotografie', 'image' ),
													es_f( 'label', 'Text' ),
													es_f( 'alt', 'Descrierea fotografiei' ),
												),
											)
										),
									),
								)
							),
						),
					)
				),
			),
		),
		'prices'  => array(
			'label'  => 'Tarife',
			'fields' => array(
				es_f(
					'prices',
					'Tarife',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f( 'lead', 'Text introductiv', 'textarea' ),
							es_f(
								'consult',
								'Consultații (cele două de sus)',
								'repeater',
								array(
									'item_label' => 'name',
									'item_extra' => 'price',
									'add'        => 'Adaugă o consultație',
									'fields'     => array(
										es_f( 'name', 'Serviciu' ),
										es_f( 'price', 'Preț' ),
									),
								)
							),
							es_f(
								'cats',
								'Categorii',
								'repeater',
								array(
									'item_label' => 'title',
									'add'        => 'Adaugă o categorie',
									'fields'     => array(
										es_f( 'id', 'Link către această categorie', 'key', array( 'prefix' => 'categorie', 'link_prefix' => 'tarife-' ) ),
										es_f( 'title', 'Nume categorie' ),
										es_f(
											'rows',
											'Servicii și prețuri',
											'repeater',
											array(
												'item_label' => 'name',
												'item_extra' => 'price',
												'add'        => 'Adaugă un serviciu',
												'fields'     => array(
													es_f( 'name', 'Serviciu' ),
													es_f( 'price', 'Preț' ),
													es_f( 'note', 'Notă sub serviciu' ),
												),
											)
										),
									),
								)
							),
						),
					)
				),
			),
		),
		'reviews' => array(
			'label'  => 'Recenzii',
			'fields' => array(
				es_f(
					'reviews',
					'Recenzii',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f(
								'items',
								'Recenzii',
								'repeater',
								array(
									'item_label' => 'author',
									'add'        => 'Adaugă o recenzie',
									'fields'     => array(
										es_f( 'text', 'Text', 'textarea' ),
										es_f( 'author', 'Autor' ),
									),
								)
							),
							es_f( 'stars_text', 'Text lângă nota Google' ),
							es_f( 'button', 'Text buton' ),
							es_f( 'image', 'Fotografia de fundal', 'image' ),
						),
					)
				),
			),
		),
		'contact' => array(
			'label'  => 'Programare și contact',
			'fields' => array(
				es_f(
					'booking',
					'Programare',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f( 'lead', 'Text' ),
							es_f( 'note', 'Notă', 'textarea' ),
							es_f( 'form_title', 'Formular: titlu' ),
							es_f( 'form_button', 'Formular: textul butonului' ),
							es_f( 'form_success', 'Formular: mesaj după trimitere', 'textarea' ),
							es_f( 'form_privacy', 'Formular: text despre date personale', 'textarea', array( 'help' => 'Linkul către Politica de confidențialitate se adaugă automat.' ) ),
						),
					)
				),
				es_f(
					'booking',
					'Formular: etichete și mesaje',
					'group',
					array(
						'fields' => array(
							es_f( 'form_label_name', 'Eticheta „Nume”' ),
							es_f( 'form_label_email', 'Eticheta „E-mail”' ),
							es_f( 'form_label_subject', 'Eticheta „Subiect”' ),
							es_f( 'form_label_message', 'Eticheta „Mesaj”' ),
							es_f( 'form_required', 'Textul pentru câmpurile obligatorii', 'text', array( 'help' => 'De exemplu: (obligatoriu)' ) ),
							es_f( 'form_error_invalid', 'Mesaj: nume sau e-mail lipsă', 'textarea' ),
							es_f( 'form_error_limit', 'Mesaj: prea multe mesaje', 'textarea' ),
							es_f( 'form_error_send', 'Mesaj: e-mailul nu a plecat', 'textarea' ),
						),
					)
				),
				es_f(
					'contact',
					'Cum ajungeți',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f( 'address_title', 'Adresă: titlu' ),
							es_f( 'address_text', 'Adresă: text', 'textarea' ),
							es_f( 'schedule_title', 'Program: titlu', 'text', array( 'help' => 'Orele se schimbă în fila Date generale > Program de lucru.' ) ),
							es_f( 'transport_title', 'Transport: titlu' ),
							es_f( 'transport_text', 'Transport: text', 'textarea' ),
							es_f( 'directions_label', 'Buton Google Maps: text' ),
							es_f( 'directions_link', 'Buton Google Maps: link', 'link' ),
							es_f( 'call_label', 'Buton telefon: text', 'text', array( 'help' => 'Numărul de telefon se adaugă automat.' ) ),
							es_f( 'map', 'Harta', 'image' ),
							es_f( 'map_mobile', 'Harta pe telefon', 'image' ),
							es_f( 'map_alt', 'Descrierea hărții' ),
						),
					)
				),
			),
		),
		'faq'     => array(
			'label'  => 'Întrebări',
			'fields' => array(
				es_f(
					'faq',
					'Întrebări frecvente',
					'group',
					array(
						'fields' => array(
							es_f( 'title', 'Titlu' ),
							es_f(
								'items',
								'Întrebări',
								'repeater',
								array(
									'item_label' => 'q',
									'add'        => 'Adaugă o întrebare',
									'fields'     => array(
										es_f( 'q', 'Întrebare' ),
										es_f( 'a', 'Răspuns', 'textarea' ),
									),
								)
							),
						),
					)
				),
			),
		),
		'sections' => es_sections_schema(),
	);
}
