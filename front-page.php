<?php
/**
 * Homepage — PYROTECH
 * Pagina aceasta apare ca homepage când e setată în Settings → Reading → "A static page".
 */
get_header(); ?>

<!-- HERO -->
<section class="hero">
  <canvas id="fireworks-canvas" class="hero-canvas"></canvas>
  <div class="container hero-content">
    <div class="hero-grid">
      <div>
        <span class="eyebrow"><?php echo esc_html( get_theme_mod( 'pyrotech_hero_eyebrow', 'Pirotehnică profesională · Din 2010' ) ); ?></span>
        <h1 class="h-display">
          <?php echo wp_kses_post( get_theme_mod( 'pyrotech_hero_title', 'ARTĂ ÎN <br><span class="accent">CER & FOC.</span>' ) ); ?>
        </h1>
        <p class="lead"><?php echo esc_html( get_theme_mod( 'pyrotech_hero_lead', 'PYROTECH proiectează și execută cele mai spectaculoase jocuri de artificii, spectacole piromuzicale și efecte speciale din România.' ) ); ?></p>
        <div class="hero-cta">
          <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/servicii' ) ); ?>"><?php _e( 'Solicită ofertă spectacol', 'pyrotech' ); ?></a>
          <?php if ( class_exists( 'WooCommerce' ) ) : ?>
            <a class="btn btn-ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php _e( 'Catalog en-gros', 'pyrotech' ); ?></a>
          <?php endif; ?>
        </div>
        <div class="hero-stats">
          <div><div class="stat-num"><?php echo esc_html( get_theme_mod( 'pyrotech_stat1', '4.200+' ) ); ?></div><div class="stat-lbl"><?php _e( 'Evenimente', 'pyrotech' ); ?></div></div>
          <div><div class="stat-num"><?php echo esc_html( get_theme_mod( 'pyrotech_stat2', '15' ) ); ?></div><div class="stat-lbl"><?php _e( 'Ani experiență', 'pyrotech' ); ?></div></div>
          <div><div class="stat-num"><?php echo esc_html( get_theme_mod( 'pyrotech_stat3', '38' ) ); ?></div><div class="stat-lbl"><?php _e( 'Pirotehnicieni', 'pyrotech' ); ?></div></div>
          <div><div class="stat-num">100%</div><div class="stat-lbl"><?php _e( 'Conform ANRPCC', 'pyrotech' ); ?></div></div>
        </div>
      </div>
      <aside class="hero-card">
        <span class="tag"><?php _e( 'Ofertă curentă', 'pyrotech' ); ?></span>
        <h3 class="h3" style="margin-top:14px"><?php _e( 'Pachete piromuzicale', 'pyrotech' ); ?></h3>
        <p style="color:var(--text-dim);margin-top:6px"><?php _e( 'Spectacole sincronizate cu muzica ta — configurate digital, lansate de FireOne.', 'pyrotech' ); ?></p>
        <ul class="hero-card-list">
          <li><div><strong>ESSENTIAL</strong><br><small style="color:var(--text-dim)">3 min · 1 stație</small></div><div style="text-align:right"><div class="gold" style="font-weight:700">4.500 lei</div></div></li>
          <li><div><strong>PREMIUM</strong><br><small style="color:var(--text-dim)">6 min · 3 stații</small></div><div style="text-align:right"><div class="gold" style="font-weight:700">12.500 lei</div></div></li>
          <li><div><strong>GRAND</strong><br><small style="color:var(--text-dim)">10+ min · multi-stație</small></div><div style="text-align:right"><div class="gold" style="font-weight:700"><?php _e( 'la cerere', 'pyrotech' ); ?></div></div></li>
        </ul>
        <a class="btn btn-gold" style="width:100%;justify-content:center;margin-top:18px" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php _e( 'Solicită ofertă', 'pyrotech' ); ?> →</a>
      </aside>
    </div>
  </div>
</section>

<!-- SERVICES grid (din CPT 'serviciu') -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?php _e( 'Servicii premium', 'pyrotech' ); ?></span>
      <h2 class="h2"><?php _e( 'DE LA SCÂNTEIE LA', 'pyrotech' ); ?> <span class="gold"><?php _e( 'SPECTACOL.', 'pyrotech' ); ?></span></h2>
      <div class="divider"></div>
    </div>

    <div class="svc-grid">
      <?php
      $svc = new WP_Query( array( 'post_type' => 'serviciu', 'posts_per_page' => 6 ) );
      if ( $svc->have_posts() ) :
        while ( $svc->have_posts() ) : $svc->the_post();
          $bg = get_the_post_thumbnail_url( get_the_ID(), 'large' );
          ?>
          <a href="<?php the_permalink(); ?>" class="svc-card">
            <?php if ( $bg ) : ?>
              <div class="svc-bg" style="background-image:url('<?php echo esc_url( $bg ); ?>')"></div>
            <?php else : ?>
              <div class="svc-bg bg-piromuzicale"></div>
            <?php endif; ?>
            <div class="svc-overlay"></div>
            <div class="svc-body">
              <h3 class="h3"><?php the_title(); ?></h3>
              <p><?php echo wp_trim_words( get_the_excerpt(), 16 ); ?></p>
              <span class="more"><?php _e( 'Vezi detalii', 'pyrotech' ); ?> →</span>
            </div>
          </a>
        <?php endwhile; wp_reset_postdata();
      else : ?>
        <p class="lead"><?php _e( 'Adaugă servicii din admin → Servicii.', 'pyrotech' ); ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- PRODUCTS — last 6 WooCommerce -->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<section class="section tight" style="background:#0d0d10">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?php _e( 'Magazin online · en-gros & retail', 'pyrotech' ); ?></span>
      <h2 class="h2"><?php _e( 'PRODUSE', 'pyrotech' ); ?> <span class="gold"><?php _e( 'PIROTEHNICE', 'pyrotech' ); ?></span></h2>
      <div class="divider"></div>
    </div>
    <?php echo do_shortcode( '[products limit="6" columns="3" orderby="popularity"]' ); ?>
    <div style="text-align:center;margin-top:50px">
      <a class="btn btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php _e( 'Vezi toate produsele', 'pyrotech' ); ?> →</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="cta-strip">
  <div class="container inner">
    <div>
      <span class="eyebrow"><?php _e( 'Ești organizator?', 'pyrotech' ); ?></span>
      <h2 class="h2"><?php _e( 'Hai să facem cer din evenimentul tău.', 'pyrotech' ); ?></h2>
      <p class="lead"><?php _e( 'Solicită o ofertă personalizată în 24h.', 'pyrotech' ); ?></p>
    </div>
    <a class="btn btn-gold" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php _e( 'Solicită ofertă', 'pyrotech' ); ?> →</a>
  </div>
</section>

<?php get_footer(); ?>
