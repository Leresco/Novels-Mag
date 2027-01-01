<?php
/**
 * Main template.
 * @package Novels_Mag
 */
get_header();
?>
<main id="primary" class="site-main">
 <div class="container content-layout">
  <div class="content-area">
   <?php if ( have_posts() ) : ?>
    <div class="posts-grid">
     <?php while ( have_posts() ) : the_post(); ?>
      <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
     <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
   <?php else : ?>
    <section class="no-results">
     <h1><?php esc_html_e( 'Nothing found', 'novels-mag' ); ?></h1>
     <p><?php esc_html_e( 'Try a search to find what you are looking for.', 'novels-mag' ); ?></p>
     <?php get_search_form(); ?>
    </section>
   <?php endif; ?>
  </div>
  <?php get_sidebar(); ?>
 </div>
</main>
<?php get_footer(); ?>
