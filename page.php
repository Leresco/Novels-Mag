<?php
/**
 * Static page template.
 * @package Novels_Mag
 */
get_header();
?>
<main id="primary" class="site-main">\n <?php novels_mag_breadcrumbs(); ?>
 <div class="container page-layout">
  <div class="page-main">
   <?php while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article' ); ?>>
     <header class="page-header"><h1><?php the_title(); ?></h1></header>
     <?php if ( has_post_thumbnail() ) : ?><figure class="page-featured-image"><?php the_post_thumbnail( 'novels-mag-featured' ); ?></figure><?php endif; ?>
     <div class="page-content entry-content"><?php the_content(); wp_link_pages( array( 'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'novels-mag' ), 'after' => '</nav>' ) ); ?></div>
     <?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
    </article>
   <?php endwhile; ?>
  </div>
  <aside class="page-sidebar"><?php if ( is_active_sidebar( 'main-sidebar' ) ) { dynamic_sidebar( 'main-sidebar' ); } ?></aside>
 </div>
</main>
<?php get_footer(); ?>
