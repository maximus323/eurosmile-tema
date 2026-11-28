<?php
/** Respaldo obligatorio de WordPress: entradas y archivos, si los hubiera. */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="continut" class="legal">
  <div class="wrap">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
      <?php endwhile; ?>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <h1>Nu am găsit nimic</h1>
    <?php endif; ?>
  </div>
</main>
<?php
get_footer();
