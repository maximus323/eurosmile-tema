<?php
/** Portada: todas las secciones de la web, con el contenido de «Conținut site». */

defined( 'ABSPATH' ) || exit;

get_header();

$es_phone1  = (string) es( 'general.phone1' );
$es_phone2  = (string) es( 'general.phone2' );
$es_email   = (string) es( 'general.email' );
$es_tel1    = esc_url( es_tel( $es_phone1 ) );
$es_chev    = '<svg aria-hidden="true"><use href="#i-chev"/></svg>';
$es_rating  = (string) es( 'general.rating' );
$es_mobile  = es_image( es( 'hero.image_mobile' ) );
$es_cases   = (array) es( 'results.cases', array() );
$es_visible = array_filter( $es_cases, static fn( array $c ): bool => empty( $c['hidden'] ) );
$es_hidden  = array_filter( $es_cases, static fn( array $c ): bool => ! empty( $c['hidden'] ) );
$es_reviews = array_values( (array) es( 'reviews.items', array() ) );
$es_map_m   = es_image( es( 'contact.map_mobile' ) );
?>
<main id="continut">

<section class="hero" id="acasa">
  <picture class="hero-bg">
    <?php if ( $es_mobile ) : ?>
      <source media="(max-width: 640px)" srcset="<?php echo esc_url( $es_mobile['url'] ); ?>">
    <?php endif; ?>
    <?php es_img( es( 'hero.image' ), (string) es( 'hero.image_alt' ), array( 'fetchpriority' => 'high' ) ); ?>
  </picture>
  <svg class="rings" viewBox="0 0 600 600" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.2"><ellipse cx="300" cy="300" rx="250" ry="210" transform="rotate(-18 300 300)"/><ellipse cx="300" cy="300" rx="232" ry="196" transform="rotate(14 300 300)"/><ellipse cx="300" cy="300" rx="270" ry="228" transform="rotate(42 300 300)"/></g></svg>
  <div class="hero-inner">
    <p class="hero-kicker"><?php echo es_kicker( (string) es( 'hero.kicker' ) ); ?></p>
    <h1><?php es_e( 'hero.title' ); ?></h1>
    <p class="hero-sub"><?php es_e( 'hero.sub' ); ?></p>
    <div class="btn-row">
      <a class="btn btn-primary" href="<?php echo $es_tel1; ?>"><?php es_e( 'hero.phone_label' ); ?> <?php echo esc_html( $es_phone1 ) . $es_chev; ?></a>
      <a class="btn btn-primary" href="#tarife"><?php es_e( 'hero.prices_label' ); ?><?php echo $es_chev; ?></a>
    </div>
    <a class="hero-rating" href="#recenzii">
      <?php echo es_stars(); ?>
      <span><b><?php echo esc_html( $es_rating ); ?></b> <?php es_e( 'hero.rating_text' ); ?></span>
    </a>
    <ul class="hero-contact">
      <li><a href="<?php echo $es_tel1; ?>"><i><?php echo es_icon( 'phone' ); ?></i><?php echo esc_html( $es_phone1 ); ?></a></li>
      <li><a href="<?php echo esc_url( 'mailto:' . $es_email ); ?>"><i><?php echo es_icon( 'mail' ); ?></i><?php echo esc_html( $es_email ); ?></a></li>
    </ul>
  </div>
  <a class="hero-down" href="#alege" aria-label="Mergi la conținut"><?php echo es_icon( 'down' ); ?></a>
</section>
<?php es_extra_sections( 'acasa' ); ?>

<?php if ( es_section_on( 'alege' ) ) : ?>
<section class="band-blue" id="alege" aria-labelledby="alege-t">
  <div class="wrap">
    <h2 class="band-title" id="alege-t"><?php es_e( 'band.title' ); ?></h2>
    <ul class="circles">
      <?php foreach ( (array) es( 'band.items', array() ) as $es_item ) : ?>
        <li class="reveal"><a href="<?php echo es_link( (string) $es_item['link'] ); ?>">
          <span class="circle"><?php echo es_icon( (string) $es_item['icon'] ); ?></span>
          <b><?php echo es_lines( (string) $es_item['title'] ); ?></b><small><?php echo esc_html( $es_item['text'] ); ?></small></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'alege' ); ?>

<?php if ( es_section_on( 'despre' ) ) : ?>
<section class="section about" id="despre" aria-labelledby="despre-t">
  <div class="wrap about-grid">
    <figure class="about-photo reveal">
      <?php es_img( es( 'about.image' ), (string) es( 'about.image_alt' ) ); ?>
      <figcaption><?php es_e( 'about.caption' ); ?><i aria-hidden="true"></i></figcaption>
    </figure>
    <div class="about-text reveal">
      <h2 class="h-line" id="despre-t"><?php es_e( 'about.title' ); ?></h2>
      <?php foreach ( es_paragraphs( (string) es( 'about.text' ) ) as $es_i => $es_p ) : ?>
        <p<?php echo 0 === $es_i ? ' class="lead"' : ''; ?>><?php echo esc_html( $es_p ); ?></p>
      <?php endforeach; ?>
      <ul class="facts">
        <?php foreach ( (array) es( 'about.facts', array() ) as $es_fact ) : ?>
          <li><b><?php echo es_fact_value( (string) $es_fact['value'] ); ?></b><span><?php echo esc_html( $es_fact['label'] ); ?></span></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn-primary" href="<?php echo es_link( (string) es( 'about.link' ) ); ?>"><?php es_e( 'about.button' ); ?><?php echo $es_chev; ?></a>
    </div>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'despre' ); ?>

<?php if ( es_section_on( 'tratamente' ) ) : ?>
<section id="tratamente" aria-labelledby="trat-t">
  <h2 class="visually-hidden" id="trat-t">Tratamente</h2>

  <?php foreach ( array_values( (array) es( 'rows', array() ) ) as $es_i => $es_row ) : ?>
    <article class="row<?php echo $es_i % 2 ? ' row-flip' : ''; ?>" id="<?php echo esc_attr( $es_row['id'] ); ?>">
      <div class="row-text">
        <h3 class="h-bar"><?php echo esc_html( $es_row['title'] ); ?></h3>
        <?php foreach ( es_paragraphs( (string) $es_row['text'] ) as $es_p ) : ?>
          <p><?php echo esc_html( $es_p ); ?></p>
        <?php endforeach; ?>
        <?php if ( ! empty( $es_row['chips'] ) ) : ?>
          <ul class="chips">
            <?php foreach ( $es_row['chips'] as $es_chip ) : ?>
              <li><?php echo esc_html( $es_chip['name'] ); ?> <b><?php echo esc_html( $es_chip['price'] ); ?></b><?php echo esc_html( $es_chip['suffix'] ?? '' ); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <div class="btn-row">
          <?php if ( ! empty( $es_row['btn1'] ) ) : ?>
            <a class="btn btn-primary" href="<?php echo es_link( (string) $es_row['btn1_link'] ); ?>"><?php echo esc_html( $es_row['btn1'] ) . $es_chev; ?></a>
          <?php endif; ?>
          <?php if ( ! empty( $es_row['btn2'] ) ) : ?>
            <a class="btn btn-ghost" href="<?php echo es_link( (string) $es_row['btn2_link'] ); ?>"><?php echo esc_html( $es_row['btn2'] ); ?></a>
          <?php endif; ?>
        </div>
      </div>
      <figure class="row-photo"><?php es_img( $es_row['image'] ?? '', (string) ( $es_row['image_alt'] ?? '' ) ); ?><?php if ( ! empty( $es_row['caption'] ) ) : ?><figcaption><?php echo esc_html( $es_row['caption'] ); ?></figcaption><?php endif; ?></figure>
    </article>
  <?php endforeach; ?>

  <div class="section all-services">
    <div class="wrap">
      <h2 class="h-line center"><?php es_e( 'services.title' ); ?></h2>
      <ul class="svc-grid">
        <?php foreach ( (array) es( 'services.items', array() ) as $es_item ) : ?>
          <li class="reveal"><h3><?php echo esc_html( $es_item['title'] ); ?></h3><p><?php echo esc_html( $es_item['text'] ); ?></p></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'tratamente' ); ?>

<?php if ( es_section_on( 'rezultate' ) ) : ?>
<section class="section results" id="rezultate" aria-labelledby="rez-t">
  <div class="wrap">
    <h2 class="h-line center" id="rez-t"><?php es_e( 'results.title' ); ?></h2>
    <p class="lead center narrow"><?php es_e( 'results.lead' ); ?></p>

    <div class="cases">
      <?php foreach ( $es_visible as $es_case ) : ?>
        <?php get_template_part( 'parts/case', null, array( 'case' => $es_case ) ); ?>
      <?php endforeach; ?>
    </div>

    <?php if ( $es_hidden ) : ?>
      <details class="more-cases">
        <summary class="btn btn-ghost-dark"><?php echo esc_html( str_replace( '{n}', (string) count( $es_hidden ), (string) es( 'results.more' ) ) ); ?></summary>
        <div class="cases">
          <?php foreach ( $es_hidden as $es_case ) : ?>
            <?php get_template_part( 'parts/case', null, array( 'case' => $es_case ) ); ?>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'rezultate' ); ?>

<?php if ( es_section_on( 'tarife' ) ) : ?>
<section class="section prices" id="tarife" aria-labelledby="tarife-t">
  <div class="wrap">
    <h2 class="h-line center" id="tarife-t"><?php es_e( 'prices.title' ); ?></h2>
    <p class="lead center narrow"><?php es_e( 'prices.lead' ); ?></p>
    <div class="consult">
      <?php foreach ( (array) es( 'prices.consult', array() ) as $es_item ) : ?>
        <div><span><?php echo esc_html( $es_item['name'] ); ?></span><b><?php echo esc_html( $es_item['price'] ); ?></b></div>
      <?php endforeach; ?>
    </div>
    <div class="price-list">
      <?php foreach ( (array) es( 'prices.cats', array() ) as $es_cat ) : ?>
        <?php $es_rows = (array) ( $es_cat['rows'] ?? array() ); ?>
        <details class="price-cat" id="<?php echo esc_attr( 'tarife-' . $es_cat['id'] ); ?>">
          <summary><?php echo esc_html( $es_cat['title'] ); ?><small><?php echo esc_html( count( $es_rows ) . ' servicii' ); ?></small></summary>
          <table>
            <?php foreach ( $es_rows as $es_row ) : ?>
              <tr><td><?php echo esc_html( $es_row['name'] ); ?><?php if ( ! empty( $es_row['note'] ) ) : ?><small><?php echo esc_html( $es_row['note'] ); ?></small><?php endif; ?></td><td><?php echo esc_html( $es_row['price'] ); ?></td></tr>
            <?php endforeach; ?>
          </table>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'tarife' ); ?>

<?php if ( es_section_on( 'recenzii' ) ) : ?>
<section class="reviews" id="recenzii" aria-labelledby="rec-t">
  <div class="reviews-bg" aria-hidden="true"><?php es_img( es( 'reviews.image' ) ); ?></div>
  <div class="wrap reviews-inner">
    <h2 class="band-title" id="rec-t"><?php es_e( 'reviews.title' ); ?></h2>
    <div class="slider" data-slider>
      <?php foreach ( $es_reviews as $es_i => $es_review ) : ?>
        <figure class="slide<?php echo 0 === $es_i ? ' is-active' : ''; ?>" data-slide>
          <svg class="q" aria-hidden="true"><use href="#i-quote"/></svg>
          <blockquote><p><?php echo esc_html( $es_review['text'] ); ?></p></blockquote>
          <figcaption><?php echo esc_html( $es_review['author'] ); ?></figcaption>
        </figure>
      <?php endforeach; ?>
      <div class="dots" role="group" aria-label="Alege recenzia">
        <?php foreach ( $es_reviews as $es_i => $es_review ) : ?>
          <button type="button" aria-label="<?php echo esc_attr( 'Recenzia ' . ( $es_i + 1 ) ); ?>"<?php echo 0 === $es_i ? ' aria-current="true"' : ''; ?> data-dot></button>
        <?php endforeach; ?>
      </div>
    </div>
    <p class="stars-line"><?php echo es_stars(); ?> <b><?php echo esc_html( $es_rating ); ?></b> <?php es_e( 'reviews.stars_text' ); ?></p>
    <a class="btn btn-white" href="<?php echo esc_url( (string) es( 'general.maps_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php es_e( 'reviews.button' ); ?><?php echo $es_chev; ?></a>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'recenzii' ); ?>

<?php if ( es_section_on( 'programare' ) ) : ?>
<section class="section booking" id="programare" aria-labelledby="prog-t">
  <div class="wrap">
    <div class="booking-head">
      <span class="logo logo-dark" aria-hidden="true"><?php echo es_logo_word() . es_logo_arc( false ); ?></span>
      <h2 class="h-line center" id="prog-t"><?php es_e( 'booking.title' ); ?></h2>
      <p class="lead center narrow"><?php es_e( 'booking.lead' ); ?></p>
    </div>
    <div class="call-cards">
      <a class="call-card" href="<?php echo $es_tel1; ?>"><i><?php echo es_icon( 'phone' ); ?></i><span>Telefon<b><?php echo esc_html( $es_phone1 ); ?></b></span></a>
      <?php if ( $es_phone2 ) : ?>
        <a class="call-card" href="<?php echo esc_url( es_tel( $es_phone2 ) ); ?>"><i><?php echo es_icon( 'phone' ); ?></i><span>Telefon<b><?php echo esc_html( $es_phone2 ); ?></b></span></a>
      <?php endif; ?>
      <a class="call-card" href="<?php echo esc_url( 'mailto:' . $es_email ); ?>"><i><?php echo es_icon( 'mail' ); ?></i><span>E-mail<b><?php echo esc_html( $es_email ); ?></b></span></a>
    </div>
    <?php es_contact_form(); ?>
    <p class="small center"><?php es_e( 'booking.note' ); ?></p>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'programare' ); ?>

<?php if ( es_section_on( 'contact' ) ) : ?>
<section class="contact" id="contact" aria-labelledby="contact-t">
  <div class="map">
    <picture>
      <?php if ( $es_map_m ) : ?>
        <source media="(max-width: 720px)" srcset="<?php echo esc_url( $es_map_m['url'] ); ?>">
      <?php endif; ?>
      <?php es_img( es( 'contact.map' ), (string) es( 'contact.map_alt' ) ); ?>
    </picture>
    <span class="map-pin" aria-hidden="true"><svg><use href="#i-pin"/></svg></span>
    <small class="map-credit">© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a></small>
  </div>
  <div class="wrap">
    <div class="contact-card">
      <h2 class="h-line" id="contact-t"><?php es_e( 'contact.title' ); ?></h2>
      <ul class="info">
        <li><i><?php echo es_icon( 'pin' ); ?></i><div><b><?php es_e( 'contact.address_title' ); ?></b><?php echo es_lines( (string) es( 'contact.address_text' ) ); ?></div></li>
        <li><i><?php echo es_icon( 'clock' ); ?></i><div><b><?php es_e( 'contact.schedule_title' ); ?></b><?php echo es_lines( es_schedule_text( 'contact.schedule_text' ) ); ?></div></li>
        <li><i><?php echo es_icon( 'bus' ); ?></i><div><b><?php es_e( 'contact.transport_title' ); ?></b><?php echo es_lines( (string) es( 'contact.transport_text' ) ); ?></div></li>
      </ul>
      <div class="btn-row">
        <a class="btn btn-primary" href="<?php echo esc_url( (string) es( 'contact.directions_link' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php es_e( 'contact.directions_label' ); ?><?php echo $es_chev; ?></a>
        <a class="btn btn-ghost-dark" href="<?php echo $es_tel1; ?>"><?php es_e( 'contact.call_label' ); ?> <?php echo esc_html( $es_phone1 ); ?></a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'contact' ); ?>

<?php if ( es_section_on( 'intrebari' ) ) : ?>
<section class="section faq" id="intrebari" aria-labelledby="faq-t">
  <div class="wrap narrow-wrap">
    <h2 class="h-line center" id="faq-t"><?php es_e( 'faq.title' ); ?></h2>
    <?php foreach ( (array) es( 'faq.items', array() ) as $es_item ) : ?>
      <details class="qa"><summary><?php echo esc_html( $es_item['q'] ); ?></summary><p><?php echo esc_html( $es_item['a'] ); ?></p></details>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<?php es_extra_sections( 'intrebari' ); ?>

</main>
<?php
get_footer();
