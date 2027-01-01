<?php
/**
 * Theme header.
 * @package Novels_Mag
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'novels-mag' ); ?></a>
<header class="site-header">
 <div class="topbar"><div class="container topbar-inner">
  <?php if ( get_theme_mod( 'novels_mag_show_topbar_date', 1 ) ) : ?><div class="topbar-date"><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></div><?php endif; ?>
  <nav class="topbar-navigation" aria-label="<?php esc_attr_e( 'Top menu', 'novels-mag' ); ?>">
   <?php wp_nav_menu( array( 'theme_location' => 'topbar', 'container' => false, 'fallback_cb' => false ) ); ?>
  </nav>
 </div></div>
 <div class="container masthead">
  <div class="site-branding">
   <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
    <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
   <?php endif; ?>
   <?php if ( get_theme_mod( 'novels_mag_show_tagline', 1 ) && get_bloginfo( 'description' ) ) : ?><p class="site-description"><?php bloginfo( 'description' ); ?></p><?php endif; ?>
  </div>
  <?php novels_mag_ad_slot( 'header-ad', __( 'Header advertisement', 'novels-mag' ) ); ?>
 </div>
 <div class="primary-navigation-wrap"><div class="container navigation-inner">
  <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu"><?php esc_html_e( 'Menu', 'novels-mag' ); ?></button>
  <nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'novels-mag' ); ?>" id="primary-menu">
   <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'primary-menu-list', 'fallback_cb' => 'wp_page_menu' ) ); ?>
  </nav>
  <button class="theme-mode-toggle" type="button" aria-pressed="false" aria-label="<?php esc_attr_e( 'Switch theme mode', 'novels-mag' ); ?>">◐</button>
 </div></div>
 <div class="container breaking-news"><strong><?php esc_html_e( 'Breaking', 'novels-mag' ); ?></strong><span><?php esc_html_e( 'Your latest stories and updates appear here.', 'novels-mag' ); ?></span></div>
</header>
