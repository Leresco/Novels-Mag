<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function novels_mag_layout_customize_register( $wp_customize ) {
 $wp_customize->add_section( 'novels_mag_layout_options', array( 'title' => __( 'Header & Layout Options', 'novels-mag' ), 'priority' => 36 ) );
 $items = array(
 'novels_mag_sticky_header' => array( 'Sticky navigation bar', 'checkbox', 1 ),
 'novels_mag_show_tagline' => array( 'Show site tagline / description', 'checkbox', 1 ),
 'novels_mag_show_topbar_date' => array( 'Show date in topbar', 'checkbox', 1 ),
 'novels_mag_show_breadcrumbs' => array( 'Show breadcrumbs', 'checkbox', 1 ),
 'novels_mag_sidebar_position' => array( 'Sidebar position', 'select', 'right' ),
 'novels_mag_archive_layout' => array( 'Archive layout', 'select', 'grid' ),
 'novels_mag_single_layout' => array( 'Single post layout', 'select', 'with-sidebar' ),
 'novels_mag_page_loader' => array( 'Page loader', 'select', 'none' )
 );
 foreach ( $items as $id => $item ) {
  $is_select = 'select' === $item[1];
  $wp_customize->add_setting( $id, array( 'default' => $item[2], 'sanitize_callback' => $is_select ? 'novels_mag_layout_sanitize_select' : 'novels_mag_layout_sanitize_checkbox' ) );
  $args = array( 'section' => 'novels_mag_layout_options', 'label' => __( $item[0], 'novels-mag' ), 'type' => $item[1] );
  if ( $is_select ) {
   if ( 'novels_mag_sidebar_position' === $id ) $args['choices'] = array( 'right' => 'Right', 'left' => 'Left' );
   elseif ( 'novels_mag_archive_layout' === $id ) $args['choices'] = array( 'grid' => 'Two-column grid', 'list' => 'List layout', 'full-width' => 'Full width' );
   elseif ( 'novels_mag_single_layout' === $id ) $args['choices'] = array( 'with-sidebar' => 'With sidebar', 'full-width' => 'Full width' );
   else $args['choices'] = array( 'none' => 'Disabled', 'spinner' => 'Spinner', 'dots' => 'Three dots', 'bar' => 'Progress bar' );
  }
  $wp_customize->add_control( $id, $args );
 }
}
add_action( 'customize_register', 'novels_mag_layout_customize_register' );
function novels_mag_layout_sanitize_checkbox( $value ) { return empty( $value ) ? 0 : 1; }
function novels_mag_layout_sanitize_select( $value ) {
 $allowed = array( 'right', 'left', 'grid', 'list', 'full-width', 'with-sidebar', 'none', 'spinner', 'dots', 'bar' );
 return in_array( $value, $allowed, true ) ? $value : 'none';
}
function novels_mag_breadcrumbs() {
 if ( is_front_page() || ! get_theme_mod( 'novels_mag_show_breadcrumbs', 1 ) ) return;
 echo '<nav class="nm-breadcrumbs container" aria-label="' . esc_attr__( 'Breadcrumbs', 'novels-mag' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'novels-mag' ) . '</a> / ';
 if ( is_category() || is_single() ) { the_category( ' / ' ); if ( is_single() ) echo ' / ' . esc_html( get_the_title() ); }
 elseif ( is_page() ) echo esc_html( get_the_title() );
 elseif ( is_search() ) echo esc_html__( 'Search results', 'novels-mag' );
 else echo wp_kses_post( get_the_archive_title() );
 echo '</nav>';
}
