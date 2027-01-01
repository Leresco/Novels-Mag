<?php
/**
 * Advertisement widget areas and output helpers.
 * Add one or more Custom HTML widgets to each placement.
 *
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Render a registered advertisement widget area.
 *
 * @param string $slot Widget area ID.
 * @param string $label Accessible label for the placement.
 */
function novels_mag_ad_slot( $slot, $label = '' ) {
 if ( ! is_active_sidebar( $slot ) ) {
  return;
 }
 $placement = preg_replace( '/-ad$/', '', $slot );
 $classes = 'nm-ad-slot nm-ad-slot-' . sanitize_html_class( str_replace( '_', '-', $placement ) );
 echo '<div class="' . esc_attr( $classes ) . '" aria-label="' . esc_attr( $label ? $label : __( 'Advertisement', 'novels-mag' ) ) . '">';
 echo '<div class="nm-ad-slot-inner">';
 dynamic_sidebar( $slot );
 echo '</div></div>';
}

/**
 * Insert post advertisement widget areas around single article content.
 *
 * @param string $content Post content.
 * @return string
 */
function novels_mag_single_post_advertisements( $content ) {
 if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
  return $content;
 }
 $before = '';
 $after  = '';
 if ( is_active_sidebar( 'single-before-content-ad' ) ) {
  ob_start();
  novels_mag_ad_slot( 'single-before-content-ad', __( 'Advertisement before article', 'novels-mag' ) );
  $before = ob_get_clean();
 }
 if ( is_active_sidebar( 'single-after-content-ad' ) ) {
  ob_start();
  novels_mag_ad_slot( 'single-after-content-ad', __( 'Advertisement after article', 'novels-mag' ) );
  $after = ob_get_clean();
 }
 return $before . $content . $after;
}
add_filter( 'the_content', 'novels_mag_single_post_advertisements', 12 );
