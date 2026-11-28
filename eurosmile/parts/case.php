<?php
/** Un caso de «Rezultate». $args['case'] trae sus datos. */

defined( 'ABSPATH' ) || exit;

$es_case   = $args['case'];
$es_photos = array_values( $es_case['photos'] ?? array() );
$es_stages = array_values( $es_case['stages'] ?? array() );
$es_slider = ! empty( $es_case['slider'] ) && count( $es_photos ) >= 2;
$es_class  = 'case' . ( empty( $es_case['hidden'] ) ? ' reveal' : '' ) . ( empty( $es_case['titled'] ) ? '' : ' case-titled' );

$es_figure = static function ( array $photo ): void {
	echo '<figure>';
	es_img( $photo['image'] ?? '', (string) ( $photo['alt'] ?? '' ) );
	if ( ! empty( $photo['label'] ) ) {
		printf( '<figcaption%s>%s</figcaption>', empty( $photo['after'] ) ? '' : ' class="after"', esc_html( $photo['label'] ) );
	}
	if ( ! empty( $photo['note'] ) ) {
		printf( '<p class="photo-note">%s</p>', esc_html( $photo['note'] ) );
	}
	echo "</figure>\n";
};
?>
<article class="<?php echo esc_attr( $es_class ); ?>" id="<?php echo esc_attr( $es_case['id'] ); ?>">
  <?php if ( ! empty( $es_case['tag'] ) ) : ?>
    <div class="case-head"><span class="tag"><?php echo esc_html( $es_case['tag'] ); ?></span></div>
  <?php endif; ?>

  <?php if ( $es_slider ) : ?>
    <div class="ba" data-ba>
      <?php es_img( $es_photos[1]['image'] ?? '', (string) ( $es_photos[1]['alt'] ?? '' ), array( 'class' => 'ba-img', 'loading' => 'lazy' ) ); ?>
      <?php es_img( $es_photos[0]['image'] ?? '', (string) ( $es_photos[0]['alt'] ?? '' ), array( 'class' => 'ba-img ba-before', 'loading' => 'lazy' ) ); ?>
      <span class="ba-tag"><?php echo esc_html( $es_photos[0]['label'] ?: 'Înainte' ); ?></span><span class="ba-tag ba-tag-after"><?php echo esc_html( $es_photos[1]['label'] ?: 'După' ); ?></span>
      <span class="ba-handle" aria-hidden="true"><i><svg><use href="#i-chev"/></svg><svg><use href="#i-chev"/></svg></i></span>
      <input class="ba-range" type="range" min="0" max="100" value="50" aria-label="Comparați înainte și după: mutați bara">
    </div>
  <?php elseif ( count( $es_photos ) > 2 ) : ?>
    <div class="case-photos case-grid">
      <?php foreach ( array_chunk( $es_photos, 2 ) as $es_row ) : ?>
        <div class="photo-row">
          <?php array_map( $es_figure, $es_row ); ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php elseif ( $es_photos ) : ?>
    <div class="case-photos">
      <?php array_map( $es_figure, $es_photos ); ?>
    </div>
  <?php endif; ?>

  <?php if ( ! empty( $es_case['title'] ) || ! empty( $es_case['text'] ) || $es_stages ) : ?>
    <div class="case-text">
      <?php if ( ! empty( $es_case['title'] ) ) : ?>
        <h3><?php echo esc_html( $es_case['title'] ); ?></h3>
      <?php endif; ?>
      <?php if ( ! empty( $es_case['text'] ) ) : ?>
        <p><?php echo esc_html( $es_case['text'] ); ?></p>
      <?php endif; ?>
      <?php if ( $es_stages ) : ?>
        <details><summary><?php echo esc_html( $es_case['stages_label'] ?: 'Vezi etapele' ); ?></summary>
          <div class="stages">
            <?php foreach ( $es_stages as $es_stage ) : ?>
              <figure><?php es_img( $es_stage['image'] ?? '', (string) ( $es_stage['alt'] ?? '' ) ); ?><?php if ( ! empty( $es_stage['label'] ) ) : ?><figcaption><?php echo esc_html( $es_stage['label'] ); ?></figcaption><?php endif; ?></figure>
            <?php endforeach; ?>
          </div>
        </details>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</article>
