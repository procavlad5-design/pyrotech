<?php
/**
 * Template generic pentru pagini WordPress (Despre, Contact, Politici etc.)
 */
get_header(); ?>

<section class="shop-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Acasă', 'pyrotech' ); ?></a> / <?php the_title(); ?>
    </div>
    <h1 class="h1"><?php the_title(); ?></h1>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:900px">
    <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
  </div>
</section>

<?php get_footer(); ?>
