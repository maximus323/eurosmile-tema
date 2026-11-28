<?php
/** Pie común, foto ampliada y barra del móvil. */

defined( 'ABSPATH' ) || exit;

$es_phone1 = (string) es( 'general.phone1' );
$es_phone2 = (string) es( 'general.phone2' );
$es_email  = (string) es( 'general.email' );
?>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div>
      <a class="logo logo-foot" href="<?php echo es_link( '#acasa' ); ?>" aria-label="Eurosmile, pagina principală"><?php echo es_logo_word() . es_logo_arc(); ?></a>
      <p><?php echo esc_html( (string) es( 'footer.tagline' ) ); ?></p>
    </div>
    <div>
      <h3>Contact</h3>
      <p><a href="<?php echo esc_url( es_tel( $es_phone1 ) ); ?>"><?php echo esc_html( $es_phone1 ); ?></a><?php if ( $es_phone2 ) : ?><br><a href="<?php echo esc_url( es_tel( $es_phone2 ) ); ?>"><?php echo esc_html( $es_phone2 ); ?></a><?php endif; ?><br><a href="<?php echo esc_url( 'mailto:' . $es_email ); ?>"><?php echo esc_html( $es_email ); ?></a></p>
    </div>
    <div>
      <h3>Adresă</h3>
      <p><?php echo es_lines( (string) es( 'footer.address' ) ); ?></p>
    </div>
    <div>
      <h3>Program</h3>
      <p><?php echo es_lines( es_schedule_text( 'footer.schedule' ) ); ?></p>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <p>© 2010–<?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( (string) es( 'footer.legal_name' ) ); ?><?php if ( es( 'footer.cui' ) ) : ?> · CUI <?php echo esc_html( (string) es( 'footer.cui' ) ); ?><?php endif; ?></p>
    <nav aria-label="Informații legale">
      <a href="<?php echo esc_url( home_url( '/politica-de-confidentialitate/' ) ); ?>">Confidențialitate</a>
      <a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Cookies</a>
      <a href="<?php echo esc_url( home_url( '/termeni-si-conditii/' ) ); ?>">Termeni și condiții</a>
      <a href="https://anpc.ro/" target="_blank" rel="noopener noreferrer">ANPC</a>
    </nav>
  </div>
  <?php $es_badges = array_filter( (array) es_or_default( 'footer.badges' ), static fn( $b ): bool => is_array( $b ) && es_image( $b['image'] ?? '' ) ); ?>
  <?php if ( $es_badges ) : ?>
  <div class="wrap footer-badges">
    <?php foreach ( $es_badges as $es_badge ) : ?>
      <?php $es_link = (string) ( $es_badge['link'] ?? '' ); ?>
      <?php echo $es_link ? '<a href="' . esc_url( $es_link ) . '" target="_blank" rel="noopener noreferrer">' : '<span>'; ?><?php es_img( $es_badge['image'], (string) ( $es_badge['alt'] ?? '' ) ); ?><?php echo $es_link ? '</a>' : '</span>'; ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</footer>

<dialog class="lb" id="lb" aria-label="Fotografie mărită">
  <button class="lb-close" type="button" aria-label="Închide">×</button>
  <img alt="">
  <p class="lb-cap"></p>
</dialog>

<nav class="mobile-bar" aria-label="Acțiuni rapide">
  <a href="<?php echo esc_url( es_tel( $es_phone1 ) ); ?>"><?php echo es_icon( 'phone' ); ?>Sună acum</a>
  <a href="<?php echo es_link( '#contact' ); ?>"><?php echo es_icon( 'pin' ); ?>Cum ajungi</a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
