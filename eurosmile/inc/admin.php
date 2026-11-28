<?php
/** Panel «Conținut site»: pinta los campos de schema.php, los limpia y los guarda. */

defined( 'ABSPATH' ) || exit;

const ES_PAGE = 'eurosmile-continut';

add_action(
	'admin_menu',
	static function (): void {
		add_menu_page( 'Conținut site', 'Conținut site', 'edit_theme_options', ES_PAGE, 'es_admin_page', 'dashicons-edit-page', 3 );
	}
);

add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ): void {
		if ( current_user_can( 'edit_theme_options' ) ) {
			$bar->add_node( array( 'id' => 'eurosmile-edit', 'title' => 'Editează conținutul', 'href' => admin_url( 'admin.php?page=' . ES_PAGE ) ) );
		}
	},
	80
);

add_action(
	'admin_enqueue_scripts',
	static function ( string $hook ): void {
		if ( 'toplevel_page_' . ES_PAGE !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'eurosmile-admin', get_theme_file_uri( 'assets/admin/admin.css' ), array(), (string) filemtime( get_theme_file_path( 'assets/admin/admin.css' ) ) );
		wp_enqueue_script( 'eurosmile-admin', get_theme_file_uri( 'assets/admin/admin.js' ), array(), (string) filemtime( get_theme_file_path( 'assets/admin/admin.js' ) ), true );
	}
);

function es_admin_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$tabs    = es_schema();
	$tab     = sanitize_key( $_GET['tab'] ?? 'general' );
	$tab     = isset( $tabs[ $tab ] ) ? $tab : 'general';
	$status  = sanitize_key( $_GET['status'] ?? '' );
	$content = es_content();
	$base    = admin_url( 'admin.php?page=' . ES_PAGE );
	$notices = array(
		'saved'  => array( 'success', 'Modificările au fost salvate.' ),
		'undone' => array( 'success', 'Ultima salvare a fost anulată.' ),
		'failed' => array( 'error', 'Nu s-a salvat nimic: serverul nu a primit tot formularul. Încercați din nou sau cereți creșterea valorii max_input_vars.' ),
	);
	?>
	<div class="wrap es-admin">
		<h1>Conținut site <a class="page-title-action" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">Vezi site-ul</a></h1>
		<?php if ( isset( $notices[ $status ] ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notices[ $status ][0] ); ?> is-dismissible"><p><?php echo esc_html( $notices[ $status ][1] ); ?></p></div>
		<?php endif; ?>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $key => $item ) : ?>
				<a class="nav-tab<?php echo $key === $tab ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', $key, $base ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="eurosmile_save">
			<input type="hidden" name="tab" value="<?php echo esc_attr( $tab ); ?>">
			<?php wp_nonce_field( 'eurosmile_save' ); ?>
			<?php foreach ( $tabs[ $tab ]['fields'] as $field ) : ?>
				<?php es_field( $field, $content[ $field['key'] ] ?? null, 'content[' . $field['key'] . ']', 0 ); ?>
			<?php endforeach; ?>
			<p class="es-actions">
				<?php submit_button( 'Salvează modificările', 'primary', 'submit', false ); ?>
			</p>
			<input type="hidden" name="es_end" value="1">
		</form>
		<?php if ( get_option( 'eurosmile_content_prev' ) ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="es-undo">
				<input type="hidden" name="action" value="eurosmile_undo">
				<input type="hidden" name="tab" value="<?php echo esc_attr( $tab ); ?>">
				<?php wp_nonce_field( 'eurosmile_undo' ); ?>
				<?php submit_button( 'Anulează ultima salvare', 'secondary', 'submit', false ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/** Pinta un campo de cualquier tipo. $name es el nombre del input; $depth, la profundidad de repetidores. */
function es_field( array $field, mixed $value, string $name, int $depth ): void {
	$type = $field['type'];
	if ( 'group' === $type ) {
		echo '<fieldset class="es-group"><legend>' . esc_html( $field['label'] ) . '</legend>';
		foreach ( $field['fields'] as $sub ) {
			es_field( $sub, $value[ $sub['key'] ] ?? null, $name . '[' . $sub['key'] . ']', $depth );
		}
		echo '</fieldset>';
		return;
	}
	if ( 'repeater' === $type ) {
		es_repeater( $field, is_array( $value ) ? array_values( $value ) : array(), $name, $depth );
		return;
	}
	$id = 'es-' . md5( $name );
	echo '<div class="es-field es-' . esc_attr( $type ) . '">';
	if ( 'bool' === $type ) {
		printf( '<label><input type="checkbox" name="%s" value="1"%s> %s</label>', esc_attr( $name ), checked( ! empty( $value ), true, false ), esc_html( $field['label'] ) );
	} else {
		printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
		es_input( $field, $value, $name, $id );
	}
	if ( ! empty( $field['help'] ) ) {
		echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
	}
	echo '</div>';
}

function es_input( array $field, mixed $value, string $name, string $id ): void {
	$text = is_scalar( $value ) ? (string) $value : '';
	switch ( $field['type'] ) {
		case 'textarea':
			printf( '<textarea id="%s" name="%s" rows="%d" class="large-text">%s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) ( $field['rows'] ?? 3 ), esc_textarea( $text ) );
			break;
		case 'select':
			printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $field['options'] as $key => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $text, $key, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;
		case 'image':
			$image = es_image( $value );
			printf( '<div class="es-image"><input type="hidden" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $name ), esc_attr( $text ) );
			printf( '<img class="es-preview" alt="" src="%s"%s>', esc_url( $image['url'] ?? '' ), $image ? '' : ' hidden' );
			echo '<button type="button" class="button es-pick">Alege fotografia</button> <button type="button" class="button-link-delete es-clear">Scoate</button></div>';
			break;
		case 'key':
			$prefix = $field['link_prefix'] ?? '';
			printf( '<input type="hidden" name="%s" value="%s"><code>%s</code>', esc_attr( $name ), esc_attr( $text ), esc_html( '' === $text ? 'se creează la salvare' : '#' . $prefix . $text ) );
			break;
		default:
			printf( '<input type="text" id="%s" name="%s" value="%s" class="large-text">', esc_attr( $id ), esc_attr( $name ), esc_attr( $text ) );
	}
}

function es_repeater( array $field, array $items, string $name, int $depth ): void {
	$slot = '__i' . $depth . '__';
	echo '<div class="es-repeater" data-slot="' . esc_attr( $slot ) . '"><h3>' . esc_html( $field['label'] ) . '</h3><div class="es-items">';
	foreach ( $items as $index => $item ) {
		es_repeater_item( $field, $item, $name . '[' . $index . ']', $depth );
	}
	echo '</div><template>';
	es_repeater_item( $field, array(), $name . '[' . $slot . ']', $depth );
	echo '</template><button type="button" class="button es-add">' . esc_html( $field['add'] ?? 'Adaugă' ) . '</button></div>';
}

function es_repeater_item( array $field, array $item, string $name, int $depth ): void {
	$title = trim( str_replace( "\n", ' ', (string) ( $item[ $field['item_label'] ?? '' ] ?? '' ) ) );
	$extra = (string) ( $item[ $field['item_extra'] ?? '' ] ?? '' );
	echo '<details class="es-item"><summary><span class="es-item-title">' . esc_html( '' === $title ? 'Element nou' : $title ) . '</span>';
	if ( '' !== $extra ) {
		echo ' <span class="es-item-extra">' . esc_html( $extra ) . '</span>';
	}
	echo '<span class="es-tools"><button type="button" class="button es-up" aria-label="Mută mai sus">↑</button> <button type="button" class="button es-down" aria-label="Mută mai jos">↓</button> <button type="button" class="button-link-delete es-remove">Șterge</button></span></summary><div class="es-item-body">';
	foreach ( $field['fields'] as $sub ) {
		es_field( $sub, $item[ $sub['key'] ] ?? null, $name . '[' . $sub['key'] . ']', $depth + 1 );
	}
	echo '</div></details>';
}

/** Limpia lo recibido según el esquema: solo pasan los campos conocidos. */
function es_clean( array $fields, array $input, array $current = array() ): array {
	$out = $current;
	foreach ( $fields as $field ) {
		$key   = $field['key'];
		$value = $input[ $key ] ?? null;
		switch ( $field['type'] ) {
			case 'group':
				$out[ $key ] = es_clean( $field['fields'], is_array( $value ) ? $value : array(), is_array( $out[ $key ] ?? null ) ? $out[ $key ] : array() );
				break;
			case 'repeater':
				$items = array();
				foreach ( is_array( $value ) ? $value : array() as $item ) {
					if ( is_array( $item ) ) {
						$items[] = es_clean( $field['fields'], $item );
					}
				}
				$out[ $key ] = $items;
				break;
			case 'bool':
				$out[ $key ] = ! empty( $value );
				break;
			case 'textarea':
				$out[ $key ] = sanitize_textarea_field( (string) $value );
				break;
			case 'email':
				$out[ $key ] = sanitize_email( (string) $value );
				break;
			case 'link':
				$out[ $key ] = esc_url_raw( trim( (string) $value ) );
				break;
			case 'image':
				$out[ $key ] = is_numeric( $value ) ? absint( $value ) : sanitize_file_name( (string) $value );
				break;
			case 'select':
				$out[ $key ] = array_key_exists( (string) $value, $field['options'] ) ? (string) $value : (string) array_key_first( $field['options'] );
				break;
			case 'key':
				$out[ $key ] = sanitize_title( (string) $value );
				break;
			default:
				$out[ $key ] = sanitize_text_field( (string) $value );
		}
	}
	return $out;
}

/** Da identificador a los elementos nuevos, sin repetir ninguno de los que ya existen. */
function es_fill_keys( array $fields, array &$data, array &$used ): void {
	foreach ( $fields as $field ) {
		$key = $field['key'];
		if ( 'group' === $field['type'] && is_array( $data[ $key ] ?? null ) ) {
			es_fill_keys( $field['fields'], $data[ $key ], $used );
		} elseif ( 'repeater' === $field['type'] && is_array( $data[ $key ] ?? null ) ) {
			foreach ( $data[ $key ] as &$item ) {
				es_fill_keys( $field['fields'], $item, $used );
			}
			unset( $item );
		} elseif ( 'key' === $field['type'] ) {
			$id = (string) ( $data[ $key ] ?? '' );
			if ( '' === $id || isset( $used[ $id ] ) ) {
				$n = 1;
				do {
					$id = $field['prefix'] . '-' . $n++;
				} while ( isset( $used[ $id ] ) );
			}
			$used[ $id ]  = true;
			$data[ $key ] = $id;
		}
	}
}

add_action(
	'admin_post_eurosmile_save',
	static function (): void {
		check_admin_referer( 'eurosmile_save' );
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( 'Nu aveți dreptul să modificați conținutul.', 403 );
		}
		$tabs = es_schema();
		$tab  = sanitize_key( $_POST['tab'] ?? '' );
		$back = add_query_arg( array( 'page' => ES_PAGE, 'tab' => $tab ), admin_url( 'admin.php' ) );
		// Si PHP corta el formulario por max_input_vars no llega es_end: guardar borraría lo que falta.
		if ( ! isset( $tabs[ $tab ], $_POST['es_end'] ) ) {
			wp_safe_redirect( add_query_arg( 'status', 'failed', $back ) );
			exit;
		}
		$input   = wp_unslash( $_POST['content'] ?? array() );
		$current = es_content();
		$new     = es_clean( $tabs[ $tab ]['fields'], is_array( $input ) ? $input : array(), $current );
		$used    = array();
		es_fill_keys( $tabs[ $tab ]['fields'], $new, $used );
		update_option( 'eurosmile_content_prev', $current, false );
		update_option( 'eurosmile_content', $new );
		wp_safe_redirect( add_query_arg( 'status', 'saved', $back ) );
		exit;
	}
);

add_action(
	'admin_post_eurosmile_undo',
	static function (): void {
		check_admin_referer( 'eurosmile_undo' );
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( 'Nu aveți dreptul să modificați conținutul.', 403 );
		}
		$tab  = sanitize_key( $_POST['tab'] ?? '' );
		$prev = get_option( 'eurosmile_content_prev' );
		if ( is_array( $prev ) ) {
			update_option( 'eurosmile_content_prev', es_content(), false );
			update_option( 'eurosmile_content', $prev );
		}
		wp_safe_redirect( add_query_arg( array( 'page' => ES_PAGE, 'tab' => $tab, 'status' => 'undone' ), admin_url( 'admin.php' ) ) );
		exit;
	}
);
