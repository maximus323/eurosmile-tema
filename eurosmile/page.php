<?php
/** Páginas normales de WordPress, como las legales. */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="continut" class="legal">
  <div class="wrap">
    <?php while ( have_posts() ) : the_post(); ?>
      <h1><?php the_title(); ?></h1>
      <?php the_content(); ?>
    <?php endwhile; ?>
  </div>
</main>
<?php
get_footer();
