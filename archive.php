<?php
/**
 * Archive template for categories, tags, authors and dates.
 * @package Novels_Mag
 */
get_header();
$archive_title = get_the_archive_title();
$archive_description = get_the_archive_description();
?>
<main id="primary" class="site-main archive-page">\n <?php novels_mag_breadcrumbs(); ?>
 <div class="container archive-layout">
  <div class="archive-main">
   <header class="archive-header">
    <span class="archive-kicker"><?php esc_html_e( 'Explore the latest', 'novels-mag' ); ?></span>
    <h1><?php echo wp_kses_post( $archive_title ); ?></h1>
    <?php if ( $archive_description ) : ?><div class="archive-description"><?php echo wp_kses_post( $archive_description ); ?></div><?php endif; ?>
   </header>
   <?php novels_mag_ad_slot( 'homepage-top-ad', __( 'Advertisement above archive posts', 'novels-mag' ) ); ?>
   <?php if ( have_posts() ) : ?>
    <div class="archive-post-grid">
     <?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', get_post_type() ); endwhile; ?>
    </div>
    <nav class="nm-pagination" aria-label="<?php esc_attr_e( 'Archive pages', 'novels-mag' ); ?>"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( '← Previous', 'novels-mag' ), 'next_text' => __( 'Next →', 'novels-mag' ) ) ); ?></nav>
   <?php else : ?>
    <div class="nm-empty-state"><h2><?php esc_html_e( 'No articles found', 'novels-mag' ); ?></h2><p><?php esc_html_e( 'There are no posts in this section yet. Please check back soon.', 'novels-mag' ); ?></p><?php get_search_form(); ?></div>
   <?php endif; ?>
  </div>
  <aside class="archive-sidebar"><?php get_sidebar(); ?></aside>
 </div>
</main>
<?php get_footer(); ?>
