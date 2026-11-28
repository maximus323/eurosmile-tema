<?php
/** Una sección añadida por la clienta: con foto, como las filas de tratamientos; sin foto, texto centrado. */

defined( 'ABSPATH' ) || exit;

$es_item  = (array) ( $args['item'] ?? array() );
$es_id    = sanitize_title( (string) ( $es_item['id'] ?? '' ) );
$es_title = (string) ( $es_item['title'] ?? '' );
$es_paras = es_paragraphs( (string) ( $es_item['text'] ?? '' ) );
$es_image = es_image( $es_item['image'] ?? '' );
$es_btn   = (string) ( $es_item['button'] ?? '' );
$es_link  = (string) ( $es_item['button_link'] ?? '' );
$es_chev  = '<svg aria-hidden="true"><use href="#i-chev"/></svg>';
$es_btn   = $es_btn && $es_link ? '<a class="btn btn-primary" href="' . es_link( $es_link ) . '">' . esc_html( $es_btn ) . $es_chev . '</a>' : '';

if ( '' === $es_title && ! $es_paras && ! $es_image ) {
	return;
}
?>
<?php if ( $es_image ) : ?>
<section class="row extra-row"<?php echo $es_id ? ' id="' . esc_attr( $es_id ) . '"' : ''; ?>>
  <div class="row-text">
    <?php if ( $es_title ) : ?><h2 class="h-bar"><?php echo esc_html( $es_title ); ?></h2><?php endif; ?>
    <?php foreach ( $es_paras as $es_p ) : ?>
      <p><?php echo esc_html( $es_p ); ?></p>
    <?php endforeach; ?>
    <?php if ( $es_btn ) : ?><div class="btn-row"><?php echo $es_btn; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba. ?></div><?php endif; ?>
  </div>
  <figure class="row-photo"><?php es_img( $es_item['image'], (string) ( $es_item['image_alt'] ?? '' ) ); ?></figure>
</section>
<?php else : ?>
<section class="section extra-text"<?php echo $es_id ? ' id="' . esc_attr( $es_id ) . '"' : ''; ?>>
  <div class="wrap narrow-wrap">
    <?php if ( $es_title ) : ?><h2 class="h-line center"><?php echo esc_html( $es_title ); ?></h2><?php endif; ?>
    <?php foreach ( $es_paras as $es_p ) : ?>
      <p><?php echo esc_html( $es_p ); ?></p>
    <?php endforeach; ?>
    <?php if ( $es_btn ) : ?><div class="btn-row center"><?php echo $es_btn; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba. ?></div><?php endif; ?>
  </div>
</section>
<?php endif; ?>
