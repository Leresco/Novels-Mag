<?php
/**
 * Category archive template.
 * @package Novels_Mag
 */
get_header();
$category = get_queried_object();
?>
<main id="primary" class="site-main category-page">
 <div class="container archive-layout">
  <div class="archive-main">
   <header class="archive-header category-header">
    <span class="archive-kicker"><?php esc_html_e( 'Category', 'novels-mag' ); ?></span>
    <h1><?php single_cat_title(); ?></h1>
    <?php if ( category_description() ) : ?><div class="archive-description"><?php echo wp_kses_post( category_description() ); ?></div><?php endif; ?>
    <?php if ( ! empty( $category->count ) ) : ?><span class="archive-count"><?php echo esc_html( sprintf( _n( '%s article', '%s articles', (int) $category->count, 'novels-mag' ), number_format_i18n( (int) $category->count ) ) ); ?></span><?php endif; ?>
   </header>
   <?php if ( have_posts() ) : ?>
    <div class="archive-post-grid">
     <?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', get_post_type() ); endwhile; ?>
    </div>
    <nav class="nm-pagination" aria-label="<?php esc_attr_e( 'Category pages', 'novels-mag' ); ?>"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( '← Previous', 'novels-mag' ), 'next_text' => __( 'Next →', 'novels-mag' ) ) ); ?></nav>
   <?php else : ?>
    <div class="nm-empty-state"><h2><?php esc_html_e( 'No articles in this category yet', 'novels-mag' ); ?></h2><p><?php esc_html_e( 'Try another category or search the website.', 'novels-mag' ); ?></p><?php get_search_form(); ?></div>
   <?php endif; ?>
  </div>
  <aside class="archive-sidebar"><?php get_sidebar(); ?></aside>
 </div>
</main>
<?php get_footer(); ?>
