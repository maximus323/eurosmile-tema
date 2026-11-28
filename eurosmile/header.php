<?php
/** Cabecera común. En las páginas interiores los enlaces vuelven a la portada. */

defined( 'ABSPATH' ) || exit;

$es_front = is_front_page();
$es_tel   = es_tel( (string) es( 'general.phone1' ) );
$es_phone = (string) es( 'general.phone1' );
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#continut">Sari la conținut</a>

<?php get_template_part( 'parts/icons' ); ?>

<header class="site-header<?php echo $es_front ? '' : ' is-scrolled'; ?>" data-header<?php echo $es_front ? '' : ' data-solid'; ?>>
  <div class="header-row">
    <nav class="nav nav-left" aria-label="Secțiuni">
      <a class="nav-home" href="<?php echo es_link( '#acasa' ); ?>" aria-label="Acasă"><?php echo es_icon( 'home' ); ?></a>
      <a href="<?php echo es_link( '#despre' ); ?>">Despre noi</a>
      <a href="<?php echo es_link( '#tratamente' ); ?>">Tratamente</a>
      <a href="<?php echo es_link( '#rezultate' ); ?>">Rezultate</a>
    </nav>
    <a class="logo" href="<?php echo es_link( '#acasa' ); ?>" aria-label="Eurosmile, pagina principală">
      <?php echo es_logo_word() . es_logo_arc(); ?>
      <span class="logo-sub">cabinet de medicină dentară</span>
    </a>
    <nav class="nav nav-right" aria-label="Informații">
      <a href="<?php echo es_link( '#tarife' ); ?>">Tarife</a>
      <a href="<?php echo es_link( '#programare' ); ?>">Programare</a>
      <a href="<?php echo es_link( '#intrebari' ); ?>">Întrebări</a>
      <a class="nav-pin" href="<?php echo es_link( '#contact' ); ?>" aria-label="Adresa și harta"><?php echo es_icon( 'pin' ); ?></a>
    </nav>
    <a class="header-tel" href="<?php echo esc_url( $es_tel ); ?>"><?php echo es_icon( 'phone' ); ?><span>Sună</span></a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="meniu" data-menu-btn><i aria-hidden="true"></i><span>Meniu</span></button>
  </div>
  <div class="mobile-menu" id="meniu" data-menu hidden>
    <a href="<?php echo es_link( '#despre' ); ?>">Despre noi</a>
    <a href="<?php echo es_link( '#tratamente' ); ?>">Tratamente</a>
    <a href="<?php echo es_link( '#rezultate' ); ?>">Rezultate</a>
    <a href="<?php echo es_link( '#tarife' ); ?>">Tarife</a>
    <a href="<?php echo es_link( '#recenzii' ); ?>">Recenzii</a>
    <a href="<?php echo es_link( '#programare' ); ?>">Programare</a>
    <a href="<?php echo es_link( '#intrebari' ); ?>">Întrebări frecvente</a>
    <a href="<?php echo es_link( '#contact' ); ?>">Cum ajungeți</a>
    <a class="btn btn-primary" href="<?php echo esc_url( $es_tel ); ?>"><?php echo es_icon( 'phone' ) . esc_html( $es_phone ); ?></a>
  </div>
</header>

<a class="side-tab" href="<?php echo esc_url( $es_tel ); ?>"><?php echo es_icon( 'phone' ); ?><span>Sunați acum · <?php echo esc_html( $es_phone ); ?></span></a>
