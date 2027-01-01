<?php
/**
 * Footer and social display settings.
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function novels_mag_sanitize_checkbox( $value ) { return ( isset( $value ) && true === (bool) $value ); }

function novels_mag_footer_customize_register( $wp_customize ) {
 $wp_customize->add_section( 'novels_mag_footer', array(
  'title' => __( 'Footer & Social Links', 'novels-mag' ),
  'priority' => 160,
  'description' => __( 'Manage footer credits, navigation and social links.', 'novels-mag' ),
 ) );
 $settings = array(
  'novels_mag_footer_copyright' => array(
   'label' => __( 'Footer copyright text', 'novels-mag' ),
   'type' => 'textarea',
   'default' => '',
   'sanitize_callback' => 'wp_kses_post',
   'description' => __( 'Leave blank to show the automatic site copyright.', 'novels-mag' ),
  ),
  'novels_mag_show_copyright' => array(
   'label' => __( 'Show copyright text', 'novels-mag' ),
   'type' => 'checkbox',
   'default' => true,
   'sanitize_callback' => 'novels_mag_sanitize_checkbox',
  ),
  'novels_mag_show_footer_menu' => array(
   'label' => __( 'Show footer menu', 'novels-mag' ),
   'type' => 'checkbox',
   'default' => true,
   'sanitize_callback' => 'novels_mag_sanitize_checkbox',
  ),
  'novels_mag_show_social_menu' => array(
   'label' => __( 'Show social media menu', 'novels-mag' ),
   'type' => 'checkbox',
   'default' => true,
   'sanitize_callback' => 'novels_mag_sanitize_checkbox',
   'description' => __( 'Assign a menu to the Social Menu location under Appearance → Menus.', 'novels-mag' ),
  ),
  'novels_mag_show_scroll_top' => array(
   'label' => __( 'Show scroll-to-top button', 'novels-mag' ),
   'type' => 'checkbox',
   'default' => true,
   'sanitize_callback' => 'novels_mag_sanitize_checkbox',
  ),
 );
 foreach ( $settings as $id => $args ) {
  $wp_customize->add_setting( $id, array(
   'default' => $args['default'],
   'sanitize_callback' => $args['sanitize_callback'],
   'transport' => 'refresh',
  ) );
  $control = array(
   'label' => $args['label'],
   'section' => 'novels_mag_footer',
   'type' => $args['type'],
  );
  if ( isset( $args['description'] ) ) { $control['description'] = $args['description']; }
  $wp_customize->add_control( $id, $control );
 }
}
add_action( 'customize_register', 'novels_mag_footer_customize_register' );
