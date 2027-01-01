<?php
/**
 * Magazine homepage template.
 *
 * @package Novels_Mag
 */
get_header();
$home_layout = get_theme_mod( 'novels_mag_homepage_layout', 'pulse-news' );
$featured_query = new WP_Query( array(
 'posts_per_page' => 5,
 'ignore_sticky_posts' => 1,
) );
?>
<main id="primary" class="site-main">
 <?php novels_mag_ad_slot( 'homepage-top-ad', __( 'Homepage top advertisement', 'novels-mag' ) ); ?>
 <?php if ( is_active_sidebar( 'below-banner-primary' ) ) : ?>
  <div class="container homepage-ad-area homepage-ad-primary"><?php dynamic_sidebar( 'below-banner-primary' ); ?></div>
 <?php endif; ?>

 <section class="container homepage-section featured-section layout-<?php echo esc_attr( $home_layout ); ?>" aria-label="<?php esc_attr_e( 'Featured stories', 'novels-mag' ); ?>">
  <div class="section-heading"><h2><?php esc_html_e( 'Featured Stories', 'novels-mag' ); ?></h2><span></span></div>
  <?php if ( $featured_query->have_posts() ) : $featured_query->the_post(); ?>
   <div class="featured-layout">
    <div class="homepage-intro-panel"><p class="intro-eyebrow"><?php esc_html_e( 'Independent journalism', 'novels-mag' ); ?></p><h1><?php esc_html_e( 'Breaking News & Timely Updates', 'novels-mag' ); ?></h1><span class="intro-rule"></span><p><?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Stay informed with the latest headlines, expert analysis, and stories that matter.', 'novels-mag' ) ); ?></p><a class="intro-button" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Read Latest News', 'novels-mag' ); ?></a></div>
    <article <?php post_class( 'featured-lead' ); ?>>
     <a class="featured-image" href="<?php the_permalink(); ?>">
      <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'novels-mag-featured' ); } else { ?><span class="image-placeholder"></span><?php } ?>
     </a>
     <div class="featured-copy"><span class="story-label"><?php esc_html_e( 'Top Story', 'novels-mag' ); ?></span>
      <div class="post-meta"><?php the_category( ' / ' ); ?> <span>· <?php echo esc_html( get_the_date() ); ?></span></div>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
      <a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read story', 'novels-mag' ); ?> →</a>
     </div>
    </article>
    <div class="featured-side">
     <?php while ( $featured_query->have_posts() ) : $featured_query->the_post(); ?>
      <article class="featured-small">
       <a class="featured-small-image" href="<?php the_permalink(); ?>">
        <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'novels-mag-card' ); } else { ?><span class="image-placeholder"></span><?php } ?>
       </a>
       <div><div class="post-meta"><?php echo esc_html( get_the_date() ); ?></div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
      </article>
     <?php endwhile; ?>
    </div>
   </div>
  <?php else : ?>
   <p><?php esc_html_e( 'Publish your first post to feature it here.', 'novels-mag' ); ?></p>
  <?php endif; wp_reset_postdata(); ?>
 </section>
 <?php novels_mag_ad_slot( 'homepage-after-hero-ad', __( 'Advertisement after hero', 'novels-mag' ) ); ?>

 <?php if ( is_active_sidebar( 'below-banner-secondary' ) ) : ?>
  <div class="container homepage-ad-area homepage-ad-secondary"><?php dynamic_sidebar( 'below-banner-secondary' ); ?></div>
 <?php endif; ?>

 <div class="container homepage-columns">
  <div class="homepage-main-column">
   <section class="homepage-section latest-section">
    <div class="section-heading"><h2><?php esc_html_e( 'Featured Articles', 'novels-mag' ); ?></h2><span></span><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'View All', 'novels-mag' ); ?> →</a></div>
    <div class="homepage-post-grid">
     <?php
     $latest = new WP_Query( array( 'posts_per_page' => 6, 'offset' => 5, 'ignore_sticky_posts' => 1 ) );
     if ( $latest->have_posts() ) :
      while ( $latest->have_posts() ) : $latest->the_post();
       get_template_part( 'template-parts/content', get_post_type() );
      endwhile;
     else :
      echo '<p>' . esc_html__( 'More stories will appear here as you publish.', 'novels-mag' ) . '</p>';
     endif;
     wp_reset_postdata();
     ?>
    </div>
   </section>

   <?php
   $home_categories = get_categories( array( 'hide_empty' => true, 'number' => 3, 'exclude' => get_cat_ID( 'Uncategorized' ) ) );
   foreach ( $home_categories as $home_category ) :
    $category_posts = new WP_Query( array( 'cat' => $home_category->term_id, 'posts_per_page' => 3, 'ignore_sticky_posts' => 1 ) );
    if ( $category_posts->have_posts() ) :
   ?>
    <section class="homepage-section category-section">
     <div class="section-heading"><h2><?php echo esc_html( $home_category->name ); ?></h2><span></span><a href="<?php echo esc_url( get_category_link( $home_category->term_id ) ); ?>"><?php esc_html_e( 'View all', 'novels-mag' ); ?> →</a></div>
     <div class="homepage-post-grid category-post-grid">
      <?php while ( $category_posts->have_posts() ) : $category_posts->the_post(); get_template_part( 'template-parts/content', get_post_type() ); endwhile; ?>
     </div>
    </section>
   <?php novels_mag_ad_slot( 'homepage-mid-ad', __( 'Homepage section advertisement', 'novels-mag' ) ); ?>
   <?php endif; wp_reset_postdata(); endforeach; ?>
  </div>

  <aside class="homepage-sidebar">
   <?php novels_mag_ad_slot( 'sidebar-top-ad', __( 'Sidebar top advertisement', 'novels-mag' ) ); ?>
   <?php if ( is_active_sidebar( 'main-sidebar' ) ) : dynamic_sidebar( 'main-sidebar' ); else : ?>
    <section class="widget"><h2 class="widget-title"><?php esc_html_e( 'Popular Categories', 'novels-mag' ); ?></h2><ul><?php wp_list_categories( array( 'title_li' => '', 'orderby' => 'count', 'order' => 'DESC', 'number' => 8 ) ); ?></ul></section>
    <section class="widget"><h2 class="widget-title"><?php esc_html_e( 'Recent Posts', 'novels-mag' ); ?></h2><ul><?php
     $recent = wp_get_recent_posts( array( 'numberposts' => 5, 'post_status' => 'publish' ) );
     foreach ( $recent as $recent_post ) { echo '<li><a href="' . esc_url( get_permalink( $recent_post['ID'] ) ) . '">' . esc_html( $recent_post['post_title'] ) . '</a></li>'; }
    ?></ul></section>
   <?php endif; ?>
   <?php novels_mag_ad_slot( 'sidebar-middle-ad', __( 'Sidebar middle advertisement', 'novels-mag' ) ); ?>
   <?php novels_mag_ad_slot( 'sidebar-bottom-ad', __( 'Sidebar bottom advertisement', 'novels-mag' ) ); ?>
  </aside>
 </div>
</main>
<?php get_footer(); ?>
