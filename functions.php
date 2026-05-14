<?php
/**
 * PYROTECH Theme — functions.php
 * Suport WooCommerce, custom post types, asset loading, theme support.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'PYROTECH_VERSION', '1.0.0' );

/* ---------- Theme support ---------- */
function pyrotech_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array( 'search-form','comment-form','comment-list','gallery','caption','script','style' ) );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus( array(
        'primary' => __( 'Meniu principal', 'pyrotech' ),
        'footer-shop'    => __( 'Footer — Magazin', 'pyrotech' ),
        'footer-service' => __( 'Footer — Servicii', 'pyrotech' ),
        'footer-company' => __( 'Footer — Companie', 'pyrotech' ),
    ) );

    load_theme_textdomain( 'pyrotech', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'pyrotech_theme_setup' );

/* ---------- Enqueue ---------- */
function pyrotech_enqueue_assets() {
    wp_enqueue_style( 'pyrotech-fonts', 'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'pyrotech-main', get_template_directory_uri() . '/assets/style.css', array(), PYROTECH_VERSION );
    wp_enqueue_script( 'pyrotech-app', get_template_directory_uri() . '/assets/app.js', array(), PYROTECH_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'pyrotech_enqueue_assets' );

/* ---------- Custom Post Type: Servicii (Evenimente) ---------- */
function pyrotech_register_cpts() {
    register_post_type( 'serviciu', array(
        'labels' => array(
            'name' => 'Servicii',
            'singular_name' => 'Serviciu',
            'add_new_item' => 'Adaugă serviciu nou',
            'edit_item' => 'Editează serviciu',
        ),
        'public' => true,
        'has_archive' => 'servicii',
        'rewrite' => array( 'slug' => 'servicii' ),
        'menu_icon' => 'dashicons-superhero',
        'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields' ),
        'show_in_rest' => true,
    ));

    register_post_type( 'proiect', array(
        'labels' => array(
            'name' => 'Portofoliu',
            'singular_name' => 'Proiect',
        ),
        'public' => true,
        'has_archive' => 'portofoliu',
        'rewrite' => array( 'slug' => 'portofoliu' ),
        'menu_icon' => 'dashicons-camera',
        'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields' ),
        'show_in_rest' => true,
    ));

    register_taxonomy( 'tip_serviciu', 'serviciu', array(
        'labels' => array( 'name' => 'Tipuri serviciu' ),
        'public' => true,
        'hierarchical' => true,
        'rewrite' => array( 'slug' => 'tip-serviciu' ),
        'show_in_rest' => true,
    ));

    register_taxonomy( 'tip_eveniment', 'proiect', array(
        'labels' => array( 'name' => 'Tipuri eveniment' ),
        'public' => true,
        'hierarchical' => true,
        'rewrite' => array( 'slug' => 'tip-eveniment' ),
        'show_in_rest' => true,
    ));
}
add_action( 'init', 'pyrotech_register_cpts' );

/* ---------- WooCommerce — B2B price logic (en-gros) ---------- */
/**
 * Dacă userul are rolul 'b2b_customer', îi afișăm prețul en-gros (meta _wholesale_price)
 */
function pyrotech_b2b_price( $price, $product ) {
    if ( is_user_logged_in() && current_user_can( 'b2b_customer' ) ) {
        $wholesale = $product->get_meta( '_wholesale_price' );
        if ( $wholesale && is_numeric( $wholesale ) ) {
            return wc_price( $wholesale );
        }
    }
    return $price;
}
add_filter( 'woocommerce_get_price_html', 'pyrotech_b2b_price', 10, 2 );

/* Creează rolul B2B la activarea temei */
function pyrotech_create_b2b_role() {
    add_role( 'b2b_customer', 'Client B2B (En-gros)', array(
        'read' => true,
    ) );
}
add_action( 'after_switch_theme', 'pyrotech_create_b2b_role' );

/* ---------- Age gate cookie check ---------- */
function pyrotech_age_gate_meta() {
    echo '<meta name="age-restriction" content="18+">';
}
add_action( 'wp_head', 'pyrotech_age_gate_meta' );

/* ---------- Footer year shortcode ---------- */
function pyrotech_year_shortcode() { return date( 'Y' ); }
add_shortcode( 'year', 'pyrotech_year_shortcode' );

/* ---------- Add "B2B request" link to user account ---------- */
function pyrotech_b2b_endpoint() {
    add_rewrite_endpoint( 'cont-b2b', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'pyrotech_b2b_endpoint' );

/* ---------- Remove WP version & emojis (mic SEO win) ---------- */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
