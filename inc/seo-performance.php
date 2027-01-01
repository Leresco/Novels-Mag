<?php
/**
 * SEO, structured data and performance improvements.
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Detect popular SEO plugins to avoid duplicate metadata and schema. */
function novels_mag_has_seo_plugin() {
 return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/** Build a concise description from the current page. */
function novels_mag_seo_description() {
 if ( is_singular() ) {
  $post = get_queried_object();
  if ( $post instanceof WP_Post ) {
   $description = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
   $description = wp_strip_all_tags( strip_shortcodes( $description ) );
   $description = preg_replace( '/\\s+/', ' ', $description );
   return wp_trim_words( $description, 32, '…' );
  }
 }
 if ( is_category() || is_tag() || is_tax() ) {
  $description = term_description();
  if ( $description ) return wp_trim_words( wp_strip_all_tags( $description ), 32, '…' );
 }
 return get_bloginfo( 'description' );
}

/** Output fallback metadata only when a dedicated SEO plugin is not active. */
function novels_mag_output_seo_metadata() {
 if ( novels_mag_has_seo_plugin() ) return;
 $description = novels_mag_seo_description();
 if ( $description ) echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
 echo '<meta name="robots" content="index,follow,max-image-preview:large">' . "\n";
 if ( is_singular() ) {
  echo '<meta property="og:type" content="article">' . "\n";
  echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
  echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
  if ( $description ) echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
  if ( has_post_thumbnail() ) {
   $image = get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
   if ( $image ) echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
  }
 } else {
  echo '<meta property="og:type" content="website">' . "\n";
  echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
  echo '<meta property="og:url" content="' . esc_url( is_front_page() ? home_url( '/' ) : get_pagenum_link() ) . '">' . "\n";
  if ( $description ) echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
 }
 echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'novels_mag_output_seo_metadata', 2 );

/** Add Article structured data for singular posts when no SEO plugin supplies it. */
function novels_mag_article_schema() {
 if ( novels_mag_has_seo_plugin() || ! is_singular( 'post' ) ) return;
 $post_id = get_queried_object_id();
 $data = array(
  '@context' => 'https://schema.org',
  '@type' => 'NewsArticle',
  'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => get_permalink( $post_id ) ),
  'headline' => wp_strip_all_tags( get_the_title( $post_id ) ),
  'datePublished' => get_post_time( DATE_W3C, true, $post_id ),
  'dateModified' => get_post_modified_time( DATE_W3C, true, $post_id ),
  'author' => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ) ),
  'publisher' => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
 );
 $description = novels_mag_seo_description();
 if ( $description ) $data['description'] = $description;
 $image = get_the_post_thumbnail_url( $post_id, 'full' );
 if ( $image ) $data['image'] = array( $image );
 echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'novels_mag_article_schema', 30 );

/** Avoid loading WordPress emoji scripts and styles on every page. */
function novels_mag_disable_emojis() {
 remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
 remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
 remove_action( 'wp_print_styles', 'print_emoji_styles' );
 remove_action( 'admin_print_styles', 'print_emoji_styles' );
 remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
 remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
 remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'novels_mag_disable_emojis' );

/** Add dimensions and native lazy loading to theme thumbnails via WordPress APIs. */
function novels_mag_thumbnail_attributes( $attr ) {
 if ( ! is_admin() ) {
  $attr['loading'] = 'lazy';
  $attr['decoding'] = 'async';
 }
 return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'novels_mag_thumbnail_attributes' );

/** Preload the primary featured image on singular posts when available. */
function novels_mag_preload_featured_image() {
 if ( is_singular( 'post' ) && has_post_thumbnail() ) {
  $image = get_the_post_thumbnail_url( get_queried_object_id(), 'novels-mag-featured' );
  if ( $image ) echo '<link rel="preload" as="image" href="' . esc_url( $image ) . '">' . "\n";
 }
}
add_action( 'wp_head', 'novels_mag_preload_featured_image', 1 );
