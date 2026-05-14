<?php
/**
 * Header — PYROTECH
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Age gate -->
<div class="age-gate" id="age-gate">
  <div class="age-box">
    <h2 class="h2"><?php _e( 'CONFIRMARE VÂRSTĂ', 'pyrotech' ); ?></h2>
    <p><?php _e( 'Acest site comercializează articole pirotehnice cu utilizare exclusivă de către persoane majore.', 'pyrotech' ); ?></p>
    <div class="age-actions">
      <button class="btn btn-primary" data-age-yes><?php _e( 'Da, am peste 18 ani', 'pyrotech' ); ?></button>
      <button class="btn btn-ghost" data-age-no><?php _e( 'Nu', 'pyrotech' ); ?></button>
    </div>
  </div>
</div>

<!-- Top bar -->
<div class="topbar">
  <div class="container topbar-inner">
    <div class="tb-left">
      <span>📞 <?php echo esc_html( get_theme_mod( 'pyrotech_phone', '0721 000 000' ) ); ?></span>
      <span>✉ <?php echo esc_html( get_theme_mod( 'pyrotech_email', 'contact@pyrotech.ro' ) ); ?></span>
      <span>🚚 <?php _e( 'Transport gratuit peste 500 lei', 'pyrotech' ); ?></span>
    </div>
    <div class="tb-right">
      <a href="?lang=ro">RO</a><a href="?lang=en">EN</a><span>·</span>
      <?php if ( class_exists( 'WooCommerce' ) ) : ?>
        <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php _e( 'Cont client', 'pyrotech' ); ?></a>
        <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php _e( 'Comenzi', 'pyrotech' ); ?></a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Main header -->
<header class="header">
  <div class="container nav">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
      <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
        <span class="logo-mark"></span>
        <span class="logo-text">
          <span><?php bloginfo( 'name' ); ?></span>
          <span><?php echo esc_html( get_bloginfo( 'description' ) ?: 'FIREWORKS & EVENTS' ); ?></span>
        </span>
      <?php endif; ?>
    </a>

    <?php
    wp_nav_menu( array(
        'theme_location' => 'primary',
        'menu_class'     => 'menu',
        'container'      => false,
        'fallback_cb'    => 'pyrotech_default_menu',
    ) );
    ?>

    <div class="actions">
      <a href="?s=" class="icon-btn" title="<?php esc_attr_e( 'Caută', 'pyrotech' ); ?>">🔍</a>
      <?php if ( class_exists( 'WooCommerce' ) ) : ?>
        <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="icon-btn">👤</a>
        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="icon-btn cart">🛒
          <span class="cart-count"><?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?></span>
        </a>
      <?php endif; ?>
      <button class="burger" aria-label="<?php esc_attr_e( 'Meniu', 'pyrotech' ); ?>">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<?php
function pyrotech_default_menu() {
    echo '<ul class="menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Acasă</a></li>';
    if ( class_exists( 'WooCommerce' ) ) {
        echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Magazin</a></li>';
    }
    echo '<li><a href="' . esc_url( home_url( '/servicii' ) ) . '">Servicii</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/portofoliu' ) ) . '">Portofoliu</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/despre' ) ) . '">Despre noi</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>';
    echo '</ul>';
}
?>
