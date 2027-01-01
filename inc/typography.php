<?php
/**
 * Typography controls and frontend font loading.
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Return the approved font family choices. */
function novels_mag_font_choices() {
 return array(
  'system' => __( 'System Default', 'novels-mag' ),
  'inter' => 'Inter',
  'roboto' => 'Roboto',
  'open-sans' => 'Open Sans',
  'lato' => 'Lato',
  'montserrat' => 'Montserrat',
  'poppins' => 'Poppins',
  'nunito-sans' => 'Nunito Sans',
  'source-sans-3' => 'Source Sans 3',
  'raleway' => 'Raleway',
  'merriweather' => 'Merriweather',
  'playfair-display' => 'Playfair Display',
  'libre-baskerville' => 'Libre Baskerville',
  'lora' => 'Lora',
  'oswald' => 'Oswald',
  'nunito' => 'Nunito',
  'cairo' => 'Cairo',
  'tajawal' => 'Tajawal',
  'noto-sans-arabic' => 'Noto Sans Arabic',
  'amiri' => 'Amiri',
 );
}

/** Map saved font keys to CSS family names. */
function novels_mag_font_family_name( $key ) {
 $fonts = array(
  'system' => 'Arial, Helvetica, sans-serif',
  'inter' => 'Inter',
  'roboto' => 'Roboto',
  'open-sans' => 'Open Sans',
  'lato' => 'Lato',
  'montserrat' => 'Montserrat',
  'poppins' => 'Poppins',
  'nunito-sans' => 'Nunito Sans',
  'source-sans-3' => 'Source Sans 3',
  'raleway' => 'Raleway',
  'merriweather' => 'Merriweather',
  'playfair-display' => 'Playfair Display',
  'libre-baskerville' => 'Libre Baskerville',
  'lora' => 'Lora',
  'oswald' => 'Oswald',
  'nunito' => 'Nunito',
  'cairo' => 'Cairo',
  'tajawal' => 'Tajawal',
  'noto-sans-arabic' => 'Noto Sans Arabic',
  'amiri' => 'Amiri',
 );
 return isset( $fonts[ $key ] ) ? $fonts[ $key ] : $fonts['system'];
}

function novels_mag_sanitize_font_choice( $value ) {
 $choices = novels_mag_font_choices();
 return isset( $choices[ $value ] ) ? $value : 'system';
}

function novels_mag_sanitize_font_size( $value ) {
 $value = absint( $value );
 return min( 24, max( 12, $value ) );
}

/** Register five separate font selectors and size controls. */
function novels_mag_typography_customizer( $wp_customize ) {
 $wp_customize->add_section( 'novels_mag_typography', array(
  'title' => __( 'Typography & Fonts', 'novels-mag' ),
  'priority' => 36,
  'description' => __( 'Choose fonts for five key areas of your website and adjust the base text size.', 'novels-mag' ),
 ) );

 $font_controls = array(
  'body' => __( 'Body text font', 'novels-mag' ),
  'headings' => __( 'Headings font', 'novels-mag' ),
  'site_title' => __( 'Site title / logo text font', 'novels-mag' ),
  'navigation' => __( 'Navigation font', 'novels-mag' ),
  'meta' => __( 'Post meta and small text font', 'novels-mag' ),
 );
 foreach ( $font_controls as $key => $label ) {
  $setting = 'novels_mag_font_' . $key;
  $wp_customize->add_setting( $setting, array(
   'default' => ( 'headings' === $key || 'site_title' === $key ) ? 'merriweather' : 'system',
   'sanitize_callback' => 'novels_mag_sanitize_font_choice',
   'transport' => 'refresh',
  ) );
  $wp_customize->add_control( $setting, array(
   'type' => 'select',
   'section' => 'novels_mag_typography',
   'label' => $label,
   'choices' => novels_mag_font_choices(),
  ) );
 }

 $wp_customize->add_setting( 'novels_mag_body_font_size', array(
  'default' => 16,
  'sanitize_callback' => 'novels_mag_sanitize_font_size',
  'transport' => 'refresh',
 ) );
 $wp_customize->add_control( 'novels_mag_body_font_size', array(
  'type' => 'number',
  'section' => 'novels_mag_typography',
  'label' => __( 'Base body font size (px)', 'novels-mag' ),
  'input_attrs' => array( 'min' => 12, 'max' => 24, 'step' => 1 ),
 ) );
}
add_action( 'customize_register', 'novels_mag_typography_customizer', 20 );

/** Enqueue only the selected Google Fonts and print the matching CSS variables. */
function novels_mag_enqueue_typography() {
 $areas = array( 'body', 'headings', 'site_title', 'navigation', 'meta' );
 $selected = array();
 foreach ( $areas as $area ) {
  $selected[ $area ] = get_theme_mod( 'novels_mag_font_' . $area, ( 'headings' === $area || 'site_title' === $area ) ? 'merriweather' : 'system' );
 }
 $google_fonts = array();
 foreach ( array_unique( array_values( $selected ) ) as $font_key ) {
  if ( 'system' !== $font_key ) {
   $google_fonts[] = str_replace( ' ', '+', novels_mag_font_family_name( $font_key ) ) . ':wght@400;500;600;700;800';
  }
 }
 if ( $google_fonts ) {
  $families = array();
  foreach ( $google_fonts as $font ) { $families[] = 'family=' . rawurlencode( $font ); }
  $url = 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap';
  wp_enqueue_style( 'novels-mag-google-fonts', esc_url_raw( $url ), array(), null );
 }

 $css = ':root{';
 foreach ( $selected as $area => $font_key ) {
  $family_name = novels_mag_font_family_name( $font_key );
  if ( 'system' !== $font_key ) { $family_name = '\'' . $family_name . '\''; }
  $css .= '--nm-font-' . str_replace( '_', '-', $area ) . ':' . $family_name . ';';
 }
 $size = novels_mag_sanitize_font_size( get_theme_mod( 'novels_mag_body_font_size', 16 ) );
 $css .= '--nm-body-size:' . $size . 'px;}';
 wp_add_inline_style( 'novels-mag-main', $css );
}
add_action( 'wp_enqueue_scripts', 'novels_mag_enqueue_typography', 20 );
