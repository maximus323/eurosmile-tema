<?php
/**
 * Formulario de contacto (los mismos campos que el de la web vieja), sin plugins.
 * Llega por wp_mail() al e-mail de «Date generale». Antispam sin captcha:
 * campo trampa, tiempo mínimo de relleno firmado y límite de envíos por IP.
 */

defined( 'ABSPATH' ) || exit;

const ES_FORM_ACTION      = 'eurosmile_contact';
const ES_FORM_MIN_SECONDS = 3;
const ES_FORM_MAX_AGE     = DAY_IN_SECONDS;
const ES_FORM_RATE_LIMIT  = 5;
const ES_FORM_LIMITS      = array(
	'name'    => 100,
	'email'   => 150,
	'subject' => 150,
	'message' => 5000,
);

/** Texto editable desde «Conținut site», con el texto de fábrica si aún no se guardó. */
function es_form_text( string $key ): string {
	$value = (string) es( 'booking.form_' . $key );
	if ( '' !== $value ) {
		return $value;
	}
	return (string) ( es_defaults()['booking'][ 'form_' . $key ] ?? '' );
}

/** Marca de tiempo firmada: demuestra que el formulario salió de esta web y cuándo. */
function es_form_stamp( int $time ): string {
	return $time . '.' . wp_hash( 'es-form|' . $time, 'nonce' );
}

function es_form_stamp_ok( string $stamp ): bool {
	$parts = explode( '.', $stamp, 2 );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return false;
	}
	$time = (int) $parts[0];
	$age  = time() - $time;
	return hash_equals( es_form_stamp( $time ), $stamp ) && $age >= ES_FORM_MIN_SECONDS && $age <= ES_FORM_MAX_AGE;
}

function es_form_rate_key(): string {
	// Detrás de Cloudflare, REMOTE_ADDR es la IP de Cloudflare: todos los visitantes compartirían el límite.
	$ip = '';
	foreach ( array( 'HTTP_CF_CONNECTING_IP', 'REMOTE_ADDR' ) as $key ) {
		$value = isset( $_SERVER[ $key ] ) ? sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ) : '';
		if ( filter_var( $value, FILTER_VALIDATE_IP ) ) {
			$ip = $value;
			break;
		}
	}
	return 'es_form_' . md5( $ip );
}

/** Lee y valida lo enviado. Devuelve [datos, código de error o '']. */
function es_form_read(): array {
	$raw  = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification -- formulario público; ver es_form_stamp_ok().
	$data = array(
		'name'    => sanitize_text_field( (string) ( $raw['es_name'] ?? '' ) ),
		'email'   => sanitize_email( (string) ( $raw['es_email'] ?? '' ) ),
		'subject' => sanitize_text_field( (string) ( $raw['es_subject'] ?? '' ) ),
		'message' => sanitize_textarea_field( (string) ( $raw['es_message'] ?? '' ) ),
	);
	if ( '' !== (string) ( $raw['es_website'] ?? '' ) || ! es_form_stamp_ok( (string) ( $raw['es_t'] ?? '' ) ) ) {
		return array( $data, 'spam' );
	}
	foreach ( ES_FORM_LIMITS as $key => $max ) {
		if ( mb_strlen( $data[ $key ] ) > $max ) {
			return array( $data, 'invalid' );
		}
	}
	if ( '' === $data['name'] || ! is_email( $data['email'] ) ) {
		return array( $data, 'invalid' );
	}
	return array( $data, '' );
}

function es_form_send( array $data ): bool {
	$to = sanitize_email( (string) es( 'general.email' ) );
	if ( ! is_email( $to ) ) {
		return false;
	}
	$subject = '[Eurosmile] ' . ( '' !== $data['subject'] ? $data['subject'] : 'Mesaj de pe site' );
	$body    = implode(
		"\n",
		array(
			'Nume: ' . $data['name'],
			'E-mail: ' . $data['email'],
			'Subiect: ' . $data['subject'],
			'',
			'Mesaj:',
			$data['message'],
			'',
			'--',
			'Trimis din formularul de contact de pe ' . home_url( '/' ),
		)
	);
	$headers = array( 'Reply-To: ' . str_replace( array( '<', '>', '"' ), '', $data['name'] ) . ' <' . $data['email'] . '>' );
	return wp_mail( $to, $subject, $body, $headers );
}

function es_form_redirect( string $status ): void {
	$back = wp_get_referer() ?: home_url( '/' );
	$back = remove_query_arg( 'es_form', strtok( $back, '#' ) );
	wp_safe_redirect( add_query_arg( 'es_form', $status, $back ) . '#formular' );
	exit;
}

function es_form_handle(): void {
	[ $data, $error ] = es_form_read();
	if ( 'spam' === $error ) {
		es_form_redirect( 'sent' ); // Al robot se le dice que salió bien; no se envía nada.
	}
	if ( $error ) {
		es_form_redirect( $error );
	}
	$rate_key = es_form_rate_key();
	$count    = (int) get_transient( $rate_key );
	if ( $count >= ES_FORM_RATE_LIMIT ) {
		es_form_redirect( 'limit' );
	}
	set_transient( $rate_key, $count + 1, HOUR_IN_SECONDS );
	es_form_redirect( es_form_send( $data ) ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_' . ES_FORM_ACTION, 'es_form_handle' );
add_action( 'admin_post_' . ES_FORM_ACTION, 'es_form_handle' );

add_action(
	'wp_mail_failed',
	static function ( WP_Error $error ): void {
		error_log( 'Eurosmile formular: e-mailul nu a putut fi trimis: ' . $error->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
);

/** Aviso tras enviar (?es_form=...). */
function es_form_notice(): string {
	$status   = isset( $_GET['es_form'] ) ? sanitize_key( wp_unslash( $_GET['es_form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$messages = array(
		'sent'    => array( 'ok', es_form_text( 'success' ) ),
		'invalid' => array( 'err', es_form_text( 'error_invalid' ) ),
		'limit'   => array( 'err', es_form_text( 'error_limit' ) ),
		'error'   => array( 'err', es_form_text( 'error_send' ) ),
	);
	if ( ! isset( $messages[ $status ] ) ) {
		return '';
	}
	[ $type, $text ] = $messages[ $status ];
	return sprintf( '<p class="form-notice form-notice-%1$s" role="%2$s">%3$s</p>', esc_attr( $type ), 'ok' === $type ? 'status' : 'alert', esc_html( $text ) );
}

function es_form_field( string $key, string $label, string $type, bool $required, string $autocomplete = '' ): string {
	$id     = 'es-' . $key;
	$attrs  = sprintf( 'id="%1$s" name="es_%2$s" maxlength="%3$d"', esc_attr( $id ), esc_attr( $key ), ES_FORM_LIMITS[ $key ] );
	$attrs .= $required ? ' required' : '';
	$attrs .= $autocomplete ? ' autocomplete="' . esc_attr( $autocomplete ) . '"' : '';
	$mark   = $required ? ' <span class="req">' . esc_html( es_form_text( 'required' ) ) . '</span>' : '';
	$input  = 'textarea' === $type
		? '<textarea ' . $attrs . ' rows="6"></textarea>'
		: '<input type="' . esc_attr( $type ) . '" ' . $attrs . '>';
	return sprintf( '<p class="field"><label for="%1$s">%2$s%3$s</label>%4$s</p>', esc_attr( $id ), esc_html( $label ), $mark, $input );
}

function es_contact_form(): void {
	?>
	<div class="contact-form" id="formular">
		<h3 class="form-title"><?php echo esc_html( es_form_text( 'title' ) ); ?></h3>
		<?php echo es_form_notice(); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado dentro. ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="<?php echo esc_attr( ES_FORM_ACTION ); ?>">
			<input type="hidden" name="es_t" value="<?php echo esc_attr( es_form_stamp( time() ) ); ?>">
			<p class="hp" aria-hidden="true"><label for="es-website">Website</label><input type="text" id="es-website" name="es_website" tabindex="-1" autocomplete="off"></p>
			<div class="field-row">
				<?php
				echo es_form_field( 'name', es_form_text( 'label_name' ), 'text', true, 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo es_form_field( 'email', es_form_text( 'label_email' ), 'email', true, 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
			<?php
			echo es_form_field( 'subject', es_form_text( 'label_subject' ), 'text', false ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo es_form_field( 'message', es_form_text( 'label_message' ), 'textarea', false ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
			<p class="form-privacy small"><?php echo esc_html( es_form_text( 'privacy' ) ); ?> <a href="<?php echo esc_url( home_url( '/politica-de-confidentialitate/' ) ); ?>">Politica de confidențialitate</a>.</p>
			<button type="submit" class="btn btn-primary"><?php echo esc_html( es_form_text( 'button' ) ); ?></button>
		</form>
	</div>
	<?php
}
