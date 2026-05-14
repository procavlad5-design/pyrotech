<?php
/**
 * Footer — PYROTECH
 */
?>
<footer class="footer">
  <div class="container">
    <div class="foot-grid">
      <div class="foot-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
          <span class="logo-mark"></span>
          <span class="logo-text">
            <span><?php bloginfo( 'name' ); ?></span>
            <span><?php echo esc_html( get_bloginfo( 'description' ) ?: 'FIREWORKS & EVENTS' ); ?></span>
          </span>
        </a>
        <p><?php echo esc_html( get_theme_mod( 'pyrotech_about_short', 'Pirotehnică profesională din 2010. Spectacole memorabile, produse certificate, logistică în toată țara.' ) ); ?></p>
        <div class="socials">
          <a href="<?php echo esc_url( get_theme_mod( 'pyrotech_fb', '#' ) ); ?>" title="Facebook">f</a>
          <a href="<?php echo esc_url( get_theme_mod( 'pyrotech_ig', '#' ) ); ?>" title="Instagram">◎</a>
          <a href="<?php echo esc_url( get_theme_mod( 'pyrotech_yt', '#' ) ); ?>" title="YouTube">▶</a>
          <a href="<?php echo esc_url( get_theme_mod( 'pyrotech_tt', '#' ) ); ?>" title="TikTok">♪</a>
        </div>
      </div>
      <div>
        <h5><?php _e( 'Magazin', 'pyrotech' ); ?></h5>
        <?php
        wp_nav_menu( array(
            'theme_location' => 'footer-shop',
            'container'      => false,
            'fallback_cb'    => '__return_false',
            'depth'          => 1,
        ) );
        ?>
      </div>
      <div>
        <h5><?php _e( 'Servicii', 'pyrotech' ); ?></h5>
        <?php
        wp_nav_menu( array(
            'theme_location' => 'footer-service',
            'container'      => false,
            'fallback_cb'    => '__return_false',
            'depth'          => 1,
        ) );
        ?>
      </div>
      <div>
        <h5><?php _e( 'Companie', 'pyrotech' ); ?></h5>
        <?php
        wp_nav_menu( array(
            'theme_location' => 'footer-company',
            'container'      => false,
            'fallback_cb'    => '__return_false',
            'depth'          => 1,
        ) );
        ?>
      </div>
    </div>
    <div class="subfoot">
      <div>© [year] <?php bloginfo( 'name' ); ?> · <?php _e( 'Autorizat ANRPCC, ITM', 'pyrotech' ); ?></div>
      <div>
        <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php _e( 'GDPR', 'pyrotech' ); ?></a> ·
        <a href="https://anpc.ro/ce-este-sal/" target="_blank" rel="noopener">ANPC SAL</a> ·
        <a href="https://ec.europa.eu/consumers/odr/" target="_blank" rel="noopener">ANPC SOL</a>
      </div>
    </div>
  </div>
</footer>

<!-- WhatsApp -->
<a href="https://wa.me/<?php echo esc_attr( get_theme_mod( 'pyrotech_wapp', '40721000000' ) ); ?>" class="wapp" title="WhatsApp">
  <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.07 0C5.49 0 .14 5.34.14 11.93c0 2.1.55 4.15 1.6 5.95L0 24l6.27-1.65a11.85 11.85 0 0 0 5.8 1.48z"/></svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
