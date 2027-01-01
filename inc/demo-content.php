<?php
/**
 * Native WordPress starter content for Novels Mag Pro.
 * Starter content is offered by the Customizer on a fresh site and is not
 * imported automatically over existing content.
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function novels_mag_starter_content() {
 return array(
  'posts' => array(
   'home' => array(
    'post_type' => 'page',
    'post_title' => __( 'Home', 'novels-mag' ),
    'post_content' => __( 'Welcome to your new magazine website. Replace this introduction with your own publication description and start sharing your stories.', 'novels-mag' ),
    'template' => 'front-page.php',
   ),
   'blog' => array(
    'post_type' => 'page',
    'post_title' => __( 'Latest Stories', 'novels-mag' ),
    'post_content' => __( 'Explore the latest articles, updates and features from our editors.', 'novels-mag' ),
   ),
   'about' => array(
    'post_type' => 'page',
    'post_title' => __( 'About Us', 'novels-mag' ),
    'post_content' => __( 'Tell readers who you are, what your publication covers and why your work matters.', 'novels-mag' ),
   ),
   'contact' => array(
    'post_type' => 'page',
    'post_title' => __( 'Contact Us', 'novels-mag' ),
    'post_content' => __( 'Add your contact details, business address and preferred contact method here.', 'novels-mag' ),
   ),
   'sample-post' => array(
    'post_type' => 'post',
    'post_title' => __( 'Welcome to Novels Mag Pro', 'novels-mag' ),
    'post_content' => __( 'Your magazine is ready for its first story. Edit or delete this sample post, add a featured image, choose a category and publish your own content. Use the Customizer to adjust the layout, colors and typography.', 'novels-mag' ),
    'post_excerpt' => __( 'A quick introduction to your new WordPress magazine theme.', 'novels-mag' ),
    'post_category' => array( 'category_news' ),
   ),
  ),
  'categories' => array(
   'category_news' => array( 'name' => __( 'News', 'novels-mag' ), 'slug' => 'news' ),
   'category_features' => array( 'name' => __( 'Features', 'novels-mag' ), 'slug' => 'features' ),
   'category_reviews' => array( 'name' => __( 'Reviews', 'novels-mag' ), 'slug' => 'reviews' ),
  ),
  'nav_menus' => array(
   'primary' => array(
    'name' => __( 'Primary Menu', 'novels-mag' ),
    'items' => array( 'page_home', 'page_blog', 'page_about', 'page_contact' ),
   ),
   'footer' => array(
    'name' => __( 'Footer Menu', 'novels-mag' ),
    'items' => array( 'page_about', 'page_contact' ),
   ),
  ),
  'options' => array(
   'show_on_front' => 'page',
   'page_on_front' => '{{home}}',
   'page_for_posts' => '{{blog}}',
  ),
 );
}
