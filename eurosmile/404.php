<?php
/** Página no encontrada. */

defined( 'ABSPATH' ) || exit;

get_header();
$es_phone = (string) es( 'general.phone1' );
?>
<main id="continut" class="notfound">
  <div class="wrap">
    <span class="tag">Eroare 404</span>
    <h1>Pagina nu există</h1>
    <p class="lead">Adresa poate fi greșită sau pagina a fost mutată de pe vechiul site.</p>
    <div class="btn-row">
      <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Pagina principală</a>
      <a class="btn btn-ghost-dark" href="<?php echo es_link( '#tarife' ); ?>">Tarife</a>
      <a class="btn btn-ghost-dark" href="<?php echo esc_url( es_tel( $es_phone ) ); ?>">Sună: <?php echo esc_html( $es_phone ); ?></a>
    </div>
  </div>
</main>
<?php
get_footer();
