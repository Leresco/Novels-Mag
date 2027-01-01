<?php
/**
 * Novels Mag Pro theme functions.
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'NOVELS_MAG_VERSION', '1.0.0' );
define( 'NOVELS_MAG_URI', get_template_directory_uri() );

function novels_mag_setup() {
 load_theme_textdomain( 'novels-mag', get_template_directory() . '/languages' );
 add_theme_support( 'title-tag' );
 add_theme_support( 'automatic-feed-links' );
 add_theme_support( 'post-thumbnails' );
 add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
 add_theme_support( 'custom-header', array( 'width' => 1600, 'height' => 420, 'flex-height' => true ) );
 add_theme_support( 'custom-background' );
 add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
 add_theme_support( 'responsive-embeds' );
 add_theme_support( 'align-wide' );
 add_theme_support( 'wp-block-styles' );
 add_theme_support( 'customize-selective-refresh-widgets' );
 add_theme_support( 'starter-content', novels_mag_starter_content() );
 register_nav_menus( array(
  'topbar' => __( 'Topbar Menu', 'novels-mag' ),
  'primary' => __( 'Primary Menu', 'novels-mag' ),
  'social' => __( 'Social Menu', 'novels-mag' ),
  'footer' => __( 'Footer Menu', 'novels-mag' ),
 ) );
 add_image_size( 'novels-mag-card', 600, 400, true );
 add_image_size( 'novels-mag-featured', 1200, 675, true );
}
add_action( 'after_setup_theme', 'novels_mag_setup' );

require_once get_template_directory() . '/inc/demo-content.php';
require_once get_template_directory() . '/inc/seo-performance.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/layout-options.php';
require_once get_template_directory() . '/inc/colors.php';
require_once get_template_directory() . '/inc/footer.php';
require_once get_template_directory() . '/inc/typography.php';
require_once get_template_directory() . '/inc/ads.php';
require_once get_template_directory() . '/inc/widgets.php';

function novels_mag_content_width() { $GLOBALS['content_width'] = apply_filters( 'novels_mag_content_width', 800 ); }
add_action( 'after_setup_theme', 'novels_mag_content_width', 0 );

function novels_mag_scripts() {
 wp_enqueue_style( 'novels-mag-style', get_stylesheet_uri(), array(), file_exists( get_stylesheet_directory() . '/style.css' ) ? filemtime( get_stylesheet_directory() . '/style.css' ) : NOVELS_MAG_VERSION );
 wp_enqueue_style( 'novels-mag-main', NOVELS_MAG_URI . '/assets/css/main.css', array( 'novels-mag-style' ), file_exists( get_template_directory() . '/assets/css/main.css' ) ? filemtime( get_template_directory() . '/assets/css/main.css' ) : NOVELS_MAG_VERSION );
 wp_enqueue_script( 'novels-mag-main', NOVELS_MAG_URI . '/assets/js/main.js', array(), file_exists( get_template_directory() . '/assets/js/main.js' ) ? filemtime( get_template_directory() . '/assets/js/main.js' ) : NOVELS_MAG_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
 if ( is_rtl() ) {
  wp_enqueue_style( 'novels-mag-rtl', NOVELS_MAG_URI . '/assets/css/rtl.css', array( 'novels-mag-main' ), file_exists( get_template_directory() . '/assets/css/rtl.css' ) ? filemtime( get_template_directory() . '/assets/css/rtl.css' ) : NOVELS_MAG_VERSION );
 }
}
add_action( 'wp_enqueue_scripts', 'novels_mag_scripts' );

function novels_mag_widgets_init() {
 $areas = array(
  'main-sidebar' => __( 'Main Sidebar', 'novels-mag' ),
  'below-banner-primary' => __( 'Below Banner Primary', 'novels-mag' ),
  'below-banner-secondary' => __( 'Below Banner Secondary', 'novels-mag' ),
  'footer-widgets' => __( 'Footer Widgets', 'novels-mag' ),
  'header-ad' => __( 'Advertisement: Header', 'novels-mag' ),
  'homepage-top-ad' => __( 'Advertisement: Homepage Top', 'novels-mag' ),
  'homepage-after-hero-ad' => __( 'Advertisement: Homepage After Hero', 'novels-mag' ),
  'homepage-mid-ad' => __( 'Advertisement: Homepage Between Sections', 'novels-mag' ),
  'sidebar-top-ad' => __( 'Advertisement: Sidebar Top', 'novels-mag' ),
  'sidebar-middle-ad' => __( 'Advertisement: Sidebar Middle', 'novels-mag' ),
  'sidebar-bottom-ad' => __( 'Advertisement: Sidebar Bottom', 'novels-mag' ),
  'single-before-content-ad' => __( 'Advertisement: Before Single Post Content', 'novels-mag' ),
  'single-after-content-ad' => __( 'Advertisement: After Single Post Content', 'novels-mag' ),
  'footer-before-ad' => __( 'Advertisement: Before Footer', 'novels-mag' ),
 );
 foreach ( $areas as $id => $name ) {
  register_sidebar( array(
   'name' => $name, 'id' => $id, 'description' => $name,
   'before_widget' => '<section id="%1$s" class="widget %2$s">',
   'after_widget' => '</section>',
   'before_title' => '<h2 class="widget-title">',
   'after_title' => '</h2>',
  ) );
 }
}
add_action( 'widgets_init', 'novels_mag_widgets_init' );

function novels_mag_body_classes( $classes ) {
 $classes[] = 'novels-mag-theme';
 $layout = get_theme_mod( 'novels_mag_homepage_layout', 'pulse-news' );
 $classes[] = 'home-layout-' . sanitize_html_class( $layout );
 $classes[] = 'nm-sidebar-' . sanitize_html_class( get_theme_mod( 'novels_mag_sidebar_position', 'right' ) );
 $classes[] = 'nm-archive-' . sanitize_html_class( get_theme_mod( 'novels_mag_archive_layout', 'grid' ) );
 if ( is_single() && 'full-width' === get_theme_mod( 'novels_mag_single_layout', 'with-sidebar' ) ) { $classes[] = 'nm-single-full-width'; }
 if ( get_theme_mod( 'novels_mag_sticky_header', 1 ) ) { $classes[] = 'nm-sticky-header'; }
 $classes[] = 'nm-loader-' . sanitize_html_class( get_theme_mod( 'novels_mag_page_loader', 'none' ) );
 return $classes;
}
add_filter( 'body_class', 'novels_mag_body_classes' );
