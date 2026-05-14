<?php
/**
 * WooCommerce wrapper — banner shop + content
 */
get_header(); ?>

<section class="shop-banner">
  <div class="container">
    <div class="breadcrumb">
      <?php if ( function_exists( 'woocommerce_breadcrumb' ) ) woocommerce_breadcrumb( array(
          'delimiter'   => ' / ',
          'wrap_before' => '',
          'wrap_after'  => '',
      ) ); ?>
    </div>
    <h1 class="h1"><?php woocommerce_page_title(); ?></h1>
    <p class="lead"><?php _e( 'Stoc permanent. Livrare ADR 24-48h în toată țara.', 'pyrotech' ); ?></p>
  </div>
</section>

<section class="section tight">
  <div class="container">
    <?php woocommerce_content(); ?>
  </div>
</section>

<?php get_footer(); ?>
