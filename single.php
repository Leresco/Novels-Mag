<?php
/**
 * Single post template.
 * @package Novels_Mag
 */
get_header();
?>
<main id="primary" class="site-main">\n <?php novels_mag_breadcrumbs(); ?>
 <div class="container single-layout">
  <div class="single-main">
   <?php while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
     <header class="single-header">
      <div class="single-kicker"><?php the_category( ' · ' ); ?></div>
      <h1 class="single-title"><?php the_title(); ?></h1>
      <?php if ( has_excerpt() ) : ?><div class="single-deck"><?php echo esc_html( get_the_excerpt() ); ?></div><?php endif; ?>
      <div class="single-byline">
       <span class="single-author-avatar"><?php echo get_avatar( get_the_author_meta( 'ID' ), 44 ); ?></span>
       <span><?php esc_html_e( 'By', 'novels-mag' ); ?> <strong><?php the_author_posts_link(); ?></strong><small><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ) ); ?> <?php esc_html_e( 'min read', 'novels-mag' ); ?></small></span>
      </div>
     </header>
     <?php if ( has_post_thumbnail() ) : ?><figure class="single-featured-image"><?php the_post_thumbnail( 'novels-mag-featured' ); ?><?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php the_post_thumbnail_caption(); ?></figcaption><?php endif; ?></figure><?php endif; ?>
     <div class="single-share" aria-label="<?php esc_attr_e( 'Share this article', 'novels-mag' ); ?>">
      <strong><?php esc_html_e( 'Share', 'novels-mag' ); ?></strong>
      <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>">Facebook</a>
      <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . rawurlencode( get_permalink() ) . '&text=' . rawurlencode( get_the_title() ) ); ?>">X</a>
      <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . get_permalink() ) ); ?>">WhatsApp</a>
     </div>
     <div class="single-content entry-content"><?php the_content(); wp_link_pages( array( 'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'novels-mag' ), 'after' => '</nav>' ) ); ?></div>
     <?php if ( has_tag() ) : ?><div class="single-tags"><strong><?php esc_html_e( 'Tags:', 'novels-mag' ); ?></strong> <?php the_tags( '', ' ', '' ); ?></div><?php endif; ?>
     <section class="author-box">
      <div class="author-box-avatar"><?php echo get_avatar( get_the_author_meta( 'ID' ), 84 ); ?></div>
      <div><h2><?php the_author(); ?></h2><?php $bio = get_the_author_meta( 'description' ); if ( $bio ) : ?><p><?php echo esc_html( $bio ); ?></p><?php else : ?><p><?php esc_html_e( 'Discover more stories and articles from this author.', 'novels-mag' ); ?></p><?php endif; ?><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php esc_html_e( 'View all posts', 'novels-mag' ); ?> →</a></div>
     </section>
    </article>
    <?php
     $related = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'category__in' => wp_get_post_categories( get_the_ID() ), 'ignore_sticky_posts' => true ) );
     if ( $related->have_posts() ) :
    ?>
     <section class="related-posts"><div class="section-heading"><h2><?php esc_html_e( 'Related Stories', 'novels-mag' ); ?></h2><span></span></div><div class="related-post-grid">
      <?php while ( $related->have_posts() ) : $related->the_post(); get_template_part( 'template-parts/content', get_post_type() ); endwhile; ?>
     </div></section>
    <?php endif; wp_reset_postdata(); ?>
    <?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
   <?php endwhile; ?>
  </div>
  <aside class="single-sidebar"><?php novels_mag_ad_slot( 'sidebar-top-ad', __( 'Sidebar advertisement', 'novels-mag' ) ); if ( is_active_sidebar( 'main-sidebar' ) ) { dynamic_sidebar( 'main-sidebar' ); } ?></aside>
 </div>
</main>
<?php get_footer(); ?>
