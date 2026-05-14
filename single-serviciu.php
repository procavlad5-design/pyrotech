<?php
/**
 * Single Serviciu — pagină dedicată pentru fiecare tip de eveniment / serviciu.
 */
get_header(); ?>

<section class="event-hero">
  <div class="container">
    <?php while ( have_posts() ) : the_post(); ?>
      <span class="eyebrow"><?php echo esc_html( get_post_meta( get_the_ID(), 'serviciu_eyebrow', true ) ?: 'Servicii pirotehnice' ); ?></span>
      <h1 class="h-display"><?php the_title(); ?></h1>
      <?php if ( has_excerpt() ) : ?>
        <p class="lead" style="margin:18px auto 0"><?php echo esc_html( get_the_excerpt() ); ?></p>
      <?php endif; ?>
    <?php endwhile; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="service-detail">
      <?php if ( has_post_thumbnail() ) : ?>
        <div class="sd-img" style="background-image:url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'large' ) ); ?>');background-size:cover;background-position:center"></div>
      <?php else: ?>
        <div class="sd-img bg1"></div>
      <?php endif; ?>
      <div class="sd-text">
        <?php rewind_posts(); the_post(); the_content(); ?>
        <?php $price = get_post_meta( get_the_ID(), 'serviciu_pret', true ); ?>
        <?php if ( $price ) : ?>
          <div class="price-tag"><?php echo esc_html( $price ); ?></div>
        <?php endif; ?>
        <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php _e( 'Solicită ofertă', 'pyrotech' ); ?></a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
