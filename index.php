<?php
/**
 * Template generic — folosit pentru blog listings, archive, fallback.
 */
get_header(); ?>

<section class="shop-banner">
  <div class="container">
    <h1 class="h1"><?php
      if ( is_home() ) { _e( 'Noutăți & Blog', 'pyrotech' ); }
      elseif ( is_archive() ) { the_archive_title(); }
      elseif ( is_search() ) { printf( __( 'Rezultate căutare: %s', 'pyrotech' ), get_search_query() ); }
      else { _e( 'PYROTECH', 'pyrotech' ); }
    ?></h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ( have_posts() ) : ?>
      <div class="product-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <article class="product">
            <?php if ( has_post_thumbnail() ) : ?>
              <a href="<?php the_permalink(); ?>" class="product-img">
                <?php the_post_thumbnail( 'medium_large' ); ?>
              </a>
            <?php endif; ?>
            <div class="product-body">
              <span class="product-cat"><?php echo esc_html( get_the_date() ); ?></span>
              <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
              <p style="color:var(--text-dim);font-size:14px"><?php echo wp_trim_words( get_the_excerpt(), 22 ); ?></p>
              <div class="product-cta">
                <a href="<?php the_permalink(); ?>" class="btn-cart"><?php _e( 'Citește mai mult', 'pyrotech' ); ?></a>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <div style="text-align:center;margin-top:50px">
        <?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
      </div>
    <?php else : ?>
      <p class="lead" style="text-align:center"><?php _e( 'Nu am găsit conținut.', 'pyrotech' ); ?></p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
