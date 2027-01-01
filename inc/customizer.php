<?php
/**
 * Homepage and design Customizer settings.
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function novels_mag_customize_register( $wp_customize ) {
 $wp_customize->add_section( 'novels_mag_homepage', array(
  'title' => __( 'Homepage Design', 'novels-mag' ),
  'priority' => 35,
  'description' => __( 'Choose the editorial layout used on your homepage.', 'novels-mag' ),
 ) );
 $wp_customize->add_setting( 'novels_mag_homepage_layout', array(
  'default' => 'pulse-news',
  'sanitize_callback' => 'novels_mag_sanitize_homepage_layout',
  'transport' => 'refresh',
 ) );
 $wp_customize->add_control( 'novels_mag_homepage_layout', array(
  'type' => 'select',
  'section' => 'novels_mag_homepage',
  'label' => __( 'Homepage layout preset', 'novels-mag' ),
  'description' => __( 'Select a design direction. Your posts and images remain dynamic.', 'novels-mag' ),
  'choices' => array(
   'pulse-news' => __( 'Pulse News / Modern Newspaper (Default)', 'novels-mag' ),
   'news-journal' => __( 'Modern News Journal', 'novels-mag' ),
   'personal-blog' => __( 'Personal Blog', 'novels-mag' ),
   'fashion-magazine' => __( 'Fashion Magazine', 'novels-mag' ),
   'travel-magazine' => __( 'Travel Magazine', 'novels-mag' ),
   'novels-publishing' => __( 'Novels & Publishing', 'novels-mag' ),
  ),
 ) );
}
add_action( 'customize_register', 'novels_mag_customize_register' );

function novels_mag_sanitize_homepage_layout( $value ) {
 $allowed = array( 'pulse-news', 'news-journal', 'personal-blog', 'fashion-magazine', 'travel-magazine', 'novels-publishing' );
 return in_array( $value, $allowed, true ) ? $value : 'pulse-news';
}
