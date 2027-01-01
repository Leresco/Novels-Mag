<?php
/**
 * Theme color and appearance controls.
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function novels_mag_sanitize_color( $value ) {
 return sanitize_hex_color( $value ) ? sanitize_hex_color( $value ) : '#b3262d';
}
function novels_mag_sanitize_theme_mode( $value ) {
 return in_array( $value, array( 'system', 'light', 'dark' ), true ) ? $value : 'system';
}
function novels_mag_colors_customize_register( $wp_customize ) {
 $wp_customize->add_section( 'novels_mag_colors', array(
  'title' => __( 'Colors & Appearance', 'novels-mag' ),
  'priority' => 36,
  'description' => __( 'Set brand colors and the default appearance for visitors.', 'novels-mag' ),
 ) );
 $colors = array(
  'primary' => array( __( 'Primary brand color', 'novels-mag' ), '#b3262d' ),
  'accent' => array( __( 'Accent color', 'novels-mag' ), '#e0a126' ),
  'page_background' => array( __( 'Page background', 'novels-mag' ), '#ffffff' ),
  'text' => array( __( 'Main text color', 'novels-mag' ), '#222222' ),
 );
 foreach ( $colors as $key => $item ) {
  $setting = 'novels_mag_color_' . $key;
  $wp_customize->add_setting( $setting, array(
   'default' => $item[1], 'sanitize_callback' => 'novels_mag_sanitize_color', 'transport' => 'refresh',
  ) );
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting, array(
   'label' => $item[0], 'section' => 'novels_mag_colors',
  ) ) );
 }
 $wp_customize->add_setting( 'novels_mag_default_mode', array(
  'default' => 'system', 'sanitize_callback' => 'novels_mag_sanitize_theme_mode', 'transport' => 'refresh',
 ) );
 $wp_customize->add_control( 'novels_mag_default_mode', array(
  'type' => 'select', 'section' => 'novels_mag_colors',
  'label' => __( 'Default color mode', 'novels-mag' ),
  'description' => __( 'Visitors can switch modes using the button in the navigation bar.', 'novels-mag' ),
  'choices' => array(
   'system' => __( 'Follow visitor device setting', 'novels-mag' ),
   'light' => __( 'Light mode', 'novels-mag' ),
   'dark' => __( 'Dark mode', 'novels-mag' ),
  ),
 ) );
}
add_action( 'customize_register', 'novels_mag_colors_customize_register' );

function novels_mag_print_custom_colors() {
 $primary = get_theme_mod( 'novels_mag_color_primary', '#b3262d' );
 $accent = get_theme_mod( 'novels_mag_color_accent', '#e0a126' );
 $background = get_theme_mod( 'novels_mag_color_page_background', '#ffffff' );
 $text = get_theme_mod( 'novels_mag_color_text', '#222222' );
 $css = ':root{--nm-primary:' . esc_attr( $primary ) . ';--nm-accent:' . esc_attr( $accent ) . ';--nm-bg:' . esc_attr( $background ) . ';--nm-text:' . esc_attr( $text ) . ';}';
 wp_add_inline_style( 'novels-mag-main', $css );
 $mode = get_theme_mod( 'novels_mag_default_mode', 'system' );
 $script = 'window.NovelsMagTheme = ' . wp_json_encode( array( 'defaultMode' => $mode ) ) . ';';
 wp_add_inline_script( 'novels-mag-main', $script, 'before' );
}
add_action( 'wp_enqueue_scripts', 'novels_mag_print_custom_colors', 20 );
