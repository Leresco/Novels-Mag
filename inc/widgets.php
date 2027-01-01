<?php
/**
 * Custom magazine widgets for Novels Mag Pro.
 *
 * @package Novels_Mag
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Novels_Mag_Magazine_Widget extends WP_Widget {
 private $widget_type;
 private $widget_label;

 public function __construct( $widget_type, $widget_label ) {
  $this->widget_type  = $widget_type;
  $this->widget_label = $widget_label;
  parent::__construct(
   'novels_mag_' . $widget_type,
   __( 'Novels Mag: ', 'novels-mag' ) . $widget_label,
   array( 'description' => sprintf( __( '%s widget for magazine layouts.', 'novels-mag' ), $widget_label ) )
  );
 }

 public function widget( $args, $instance ) {
  $title = isset( $instance['title'] ) ? apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base ) : '';
  $count = isset( $instance['count'] ) ? max( 1, min( 12, absint( $instance['count'] ) ) ) : 5;
  $category = isset( $instance['category'] ) ? absint( $instance['category'] ) : 0;
  $description = isset( $instance['description'] ) ? $instance['description'] : '';
  $links = isset( $instance['links'] ) ? $instance['links'] : '';
  echo $args['before_widget'];
  if ( $title ) { echo $args['before_title'] . esc_html( $title ) . $args['after_title']; }

  if ( 'author_info' === $this->widget_type ) {
   $user = get_user_by( 'email', get_option( 'admin_email' ) );
   if ( ! $user ) { $user = get_user_by( 'id', 1 ); }
   if ( $user ) {
    echo '<div class="nm-author-widget">' . get_avatar( $user->ID, 88 ) . '<div><strong>' . esc_html( $user->display_name ) . '</strong><p>' . esc_html( $description ? $description : get_bloginfo( 'description' ) ) . '</p></div></div>';
   }
  } elseif ( 'social' === $this->widget_type ) {
   $items = preg_split( '/\r\n|\r|\n/', $links );
   echo '<ul class="nm-social-links">';
   foreach ( $items as $item ) {
    $parts = array_map( 'trim', explode( '|', $item, 2 ) );
    if ( count( $parts ) === 2 && ! empty( $parts[0] ) && wp_http_validate_url( $parts[1] ) ) {
     echo '<li><a href="' . esc_url( $parts[1] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $parts[0] ) . '</a></li>';
    }
   }
   echo '</ul>';
  } else {
   $query_args = array(
    'post_type' => 'post',
    'posts_per_page' => $count,
    'ignore_sticky_posts' => 1,
    'no_found_rows' => true,
   );
   if ( $category ) { $query_args['cat'] = $category; }
   if ( 'most_read' === $this->widget_type ) {
    $query_args['meta_key'] = 'novels_mag_views';
    $query_args['orderby'] = 'meta_value_num';
    $query_args['order'] = 'DESC';
   } elseif ( 'featured_posts' === $this->widget_type ) {
    $query_args['post__in'] = get_option( 'sticky_posts' );
    $query_args['orderby'] = 'post__in';
    if ( empty( $query_args['post__in'] ) ) { unset( $query_args['post__in'], $query_args['orderby'] ); }
   } else {
    $query_args['orderby'] = 'date';
    $query_args['order'] = 'DESC';
   }
   $posts = new WP_Query( $query_args );
   if ( $posts->have_posts() ) {
    $style = in_array( $this->widget_type, array( 'grid_posts', 'slider', 'posts_carousel' ), true ) ? 'grid' : 'list';
    if ( 'express_list' === $this->widget_type ) { $style = 'express'; }
    if ( 'tab_filter' === $this->widget_type || 'posts_tab' === $this->widget_type ) { $style = 'tabs'; }
    echo '<div class="nm-widget-posts nm-widget-' . esc_attr( $this->widget_type ) . ' nm-widget-' . esc_attr( $style ) . '">';
    if ( 'posts_tab' === $this->widget_type || 'tab_filter' === $this->widget_type ) {
     echo '<div class="nm-widget-tab-label">' . esc_html__( 'Latest stories', 'novels-mag' ) . '</div>';
    }
    while ( $posts->have_posts() ) {
     $posts->the_post();
     $classes = 'nm-widget-post';
     if ( 'express_list' === $this->widget_type ) { $classes .= ' nm-express-item'; }
     echo '<article class="' . esc_attr( $classes ) . '">';
     if ( has_post_thumbnail() ) {
      echo '<a class="nm-widget-thumb" href="' . esc_url( get_permalink() ) . '">' . get_the_post_thumbnail( get_the_ID(), 'thumbnail' ) . '</a>';
     }
     echo '<div class="nm-widget-post-copy">';
     if ( 'tab_filter' === $this->widget_type ) { echo '<span class="nm-widget-category">' . wp_kses_post( get_the_category_list( ', ' ) ) . '</span>'; }
     echo '<a class="nm-widget-post-title" href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
     if ( in_array( $this->widget_type, array( 'featured_posts', 'grid_posts', 'slider', 'posts_carousel' ), true ) ) {
      echo '<span class="nm-widget-date">' . esc_html( get_the_date() ) . '</span>';
     }
     echo '</div></article>';
    }
    echo '</div>';
   } else {
    echo '<p>' . esc_html__( 'No posts found yet.', 'novels-mag' ) . '</p>';
   }
   wp_reset_postdata();
  }
  echo $args['after_widget'];
 }

 public function form( $instance ) {
  $title = isset( $instance['title'] ) ? $instance['title'] : $this->widget_label;
  $count = isset( $instance['count'] ) ? absint( $instance['count'] ) : 5;
  $category = isset( $instance['category'] ) ? absint( $instance['category'] ) : 0;
  $description = isset( $instance['description'] ) ? $instance['description'] : '';
  $links = isset( $instance['links'] ) ? $instance['links'] : '';
  ?>
  <p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'novels-mag' ); ?></label><input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"></p>
  <?php if ( ! in_array( $this->widget_type, array( 'author_info', 'social' ), true ) ) : ?>
   <p><label for="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>"><?php esc_html_e( 'Number of posts (1–12):', 'novels-mag' ); ?></label><input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>" type="number" min="1" max="12" value="<?php echo esc_attr( $count ); ?>"></p>
   <p><label for="<?php echo esc_attr( $this->get_field_id( 'category' ) ); ?>"><?php esc_html_e( 'Limit to category (optional):', 'novels-mag' ); ?></label><select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'category' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'category' ) ); ?>"><option value="0"><?php esc_html_e( 'All categories', 'novels-mag' ); ?></option><?php foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) : ?><option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $category, $cat->term_id ); ?>><?php echo esc_html( $cat->name ); ?></option><?php endforeach; ?></select></p>
  <?php endif; ?>
  <?php if ( 'author_info' === $this->widget_type ) : ?>
   <p><label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>"><?php esc_html_e( 'Short biography:', 'novels-mag' ); ?></label><textarea class="widefat" rows="4" id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>"><?php echo esc_textarea( $description ); ?></textarea></p>
  <?php endif; ?>
  <?php if ( 'social' === $this->widget_type ) : ?>
   <p><label for="<?php echo esc_attr( $this->get_field_id( 'links' ) ); ?>"><?php esc_html_e( 'One social link per line: Label | https://example.com', 'novels-mag' ); ?></label><textarea class="widefat" rows="5" id="<?php echo esc_attr( $this->get_field_id( 'links' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'links' ) ); ?>"><?php echo esc_textarea( $links ); ?></textarea></p>
  <?php endif; ?>
 <?php }

 public function update( $new_instance, $old_instance ) {
  return array(
   'title' => sanitize_text_field( $new_instance['title'] ),
   'count' => isset( $new_instance['count'] ) ? max( 1, min( 12, absint( $new_instance['count'] ) ) ) : 5,
   'category' => isset( $new_instance['category'] ) ? absint( $new_instance['category'] ) : 0,
   'description' => isset( $new_instance['description'] ) ? sanitize_textarea_field( $new_instance['description'] ) : '',
   'links' => isset( $new_instance['links'] ) ? sanitize_textarea_field( $new_instance['links'] ) : '',
  );
 }
}

function novels_mag_register_custom_widgets() {
 $widgets = array(
  'author_info' => __( 'Author Info', 'novels-mag' ),
  'express_list' => __( 'Express List', 'novels-mag' ),
  'featured_posts' => __( 'Featured Posts', 'novels-mag' ),
  'grid_posts' => __( 'Grid Posts', 'novels-mag' ),
  'latest_posts' => __( 'Latest Posts', 'novels-mag' ),
  'list_posts' => __( 'List Posts', 'novels-mag' ),
  'most_read' => __( 'Most Read', 'novels-mag' ),
  'posts_carousel' => __( 'Posts Carousel', 'novels-mag' ),
  'posts_tab' => __( 'Posts Tab', 'novels-mag' ),
  'slider' => __( 'Slider', 'novels-mag' ),
  'tab_filter' => __( 'Tab Filter', 'novels-mag' ),
  'social' => __( 'Social', 'novels-mag' ),
 );
 foreach ( $widgets as $type => $label ) {
  register_widget( 'Novels_Mag_Widget_' . $type );
 }
}

class Novels_Mag_Widget_author_info extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'author_info', __( 'Author Info', 'novels-mag' ) ); } }
class Novels_Mag_Widget_express_list extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'express_list', __( 'Express List', 'novels-mag' ) ); } }
class Novels_Mag_Widget_featured_posts extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'featured_posts', __( 'Featured Posts', 'novels-mag' ) ); } }
class Novels_Mag_Widget_grid_posts extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'grid_posts', __( 'Grid Posts', 'novels-mag' ) ); } }
class Novels_Mag_Widget_latest_posts extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'latest_posts', __( 'Latest Posts', 'novels-mag' ) ); } }
class Novels_Mag_Widget_list_posts extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'list_posts', __( 'List Posts', 'novels-mag' ) ); } }
class Novels_Mag_Widget_most_read extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'most_read', __( 'Most Read', 'novels-mag' ) ); } }
class Novels_Mag_Widget_posts_carousel extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'posts_carousel', __( 'Posts Carousel', 'novels-mag' ) ); } }
class Novels_Mag_Widget_posts_tab extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'posts_tab', __( 'Posts Tab', 'novels-mag' ) ); } }
class Novels_Mag_Widget_slider extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'slider', __( 'Slider', 'novels-mag' ) ); } }
class Novels_Mag_Widget_tab_filter extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'tab_filter', __( 'Tab Filter', 'novels-mag' ) ); } }
class Novels_Mag_Widget_social extends Novels_Mag_Magazine_Widget { public function __construct() { parent::__construct( 'social', __( 'Social', 'novels-mag' ) ); } }
add_action( 'widgets_init', 'novels_mag_register_custom_widgets', 20 );

/**
 * Count public single-post views for the Most Read widget.
 * This is a lightweight page-view counter, not a unique-visitor metric.
 */
function novels_mag_count_post_view() {
 if ( is_singular( 'post' ) && ! is_admin() && ! is_preview() ) {
  $post_id = get_queried_object_id();
  if ( $post_id ) {
   $views = absint( get_post_meta( $post_id, 'novels_mag_views', true ) );
   update_post_meta( $post_id, 'novels_mag_views', $views + 1 );
  }
 }
}
add_action( 'wp', 'novels_mag_count_post_view' );
