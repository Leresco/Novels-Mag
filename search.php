<?php
/**
 * Search results template.
 * @package Novels_Mag
 */
get_header();
$search_query = get_search_query();
global $wp_query;
$result_count = (int) $wp_query->found_posts;
?>
<main id="primary" class="site-main search-page">
 <div class="container archive-layout">
  <div class="archive-main">
   <header class="archive-header search-header">
    <span class="archive-kicker"><?php esc_html_e( 'Search the website', 'novels-mag' ); ?></span>
    <h1><?php esc_html_e( 'Search Results', 'novels-mag' ); ?></h1>
    <p class="search-summary"><?php echo esc_html( sprintf( _n( '%1$s result for “%2$s”', '%1$s results for “%2$s”', $result_count, 'novels-mag' ), number_format_i18n( $result_count ), $search_query ) ); ?></p>
    <?php get_search_form(); ?>
   </header>
   <?php if ( have_posts() ) : ?>
    <div class="archive-post-grid">
     <?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', get_post_type() ); endwhile; ?>
    </div>
    <nav class="nm-pagination" aria-label="<?php esc_attr_e( 'Search result pages', 'novels-mag' ); ?>"><?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => __( '← Previous', 'novels-mag' ), 'next_text' => __( 'Next →', 'novels-mag' ) ) ); ?></nav>
   <?php else : ?>
    <div class="nm-empty-state"><h2><?php esc_html_e( 'We couldn’t find that story', 'novels-mag' ); ?></h2><p><?php esc_html_e( 'Check your spelling, try a different keyword, or browse the latest articles.', 'novels-mag' ); ?></p><?php get_search_form(); ?><a class="nm-back-latest" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'novels-mag' ); ?></a></div>
   <?php endif; ?>
  </div>
  <aside class="archive-sidebar"><?php get_sidebar(); ?></aside>
 </div>
</main>
<?php get_footer(); ?>
