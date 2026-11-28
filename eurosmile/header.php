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
    <?php
    // Meniul de sus (Aspect > Meniuri): prima jumătate la stânga de logo, restul la dreapta.
    $es_menu = es_menu( 'principal' );
    $es_half = (int) ceil( count( $es_menu ) / 2 );
    ?>
    <nav class="nav nav-left" aria-label="Secțiuni">
      <a class="nav-home" href="<?php echo es_link( '#acasa' ); ?>" aria-label="Acasă"><?php echo es_icon( 'home' ); ?></a>
      <?php es_menu_links( array_slice( $es_menu, 0, $es_half ) ); ?>
    </nav>
    <a class="logo" href="<?php echo es_link( '#acasa' ); ?>" aria-label="Eurosmile, pagina principală">
      <?php echo es_logo_word() . es_logo_arc(); ?>
      <span class="logo-sub">cabinet de medicină dentară</span>
    </a>
    <nav class="nav nav-right" aria-label="Informații">
      <?php es_menu_links( array_slice( $es_menu, $es_half ) ); ?>
      <a class="nav-pin" href="<?php echo es_link( '#contact' ); ?>" aria-label="Adresa și harta"><?php echo es_icon( 'pin' ); ?></a>
    </nav>
    <a class="header-tel" href="<?php echo esc_url( $es_tel ); ?>"><?php echo es_icon( 'phone' ); ?><span>Sună</span></a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="meniu" data-menu-btn><i aria-hidden="true"></i><span>Meniu</span></button>
  </div>
  <div class="mobile-menu" id="meniu" data-menu hidden>
    <?php es_menu_links( es_menu( 'telefon' ) ); ?>
    <a class="btn btn-primary" href="<?php echo esc_url( $es_tel ); ?>"><?php echo es_icon( 'phone' ) . esc_html( $es_phone ); ?></a>
  </div>
</header>

<a class="side-tab" href="<?php echo esc_url( $es_tel ); ?>"><?php echo es_icon( 'phone' ); ?><span>Sunați acum · <?php echo esc_html( $es_phone ); ?></span></a>
