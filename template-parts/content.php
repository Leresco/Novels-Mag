<?php
/**
 * Default post card.
 * @package Novels_Mag
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
 <?php if ( has_post_thumbnail() ) : ?>
  <a class="post-card-image" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><?php the_post_thumbnail( 'novels-mag-card' ); ?></a>
 <?php endif; ?>
 <div class="post-card-content">
  <div class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?></div>
  <h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
  <div class="post-excerpt"><?php the_excerpt(); ?></div>
  <a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Continue reading', 'novels-mag' ); ?></a>
 </div>
</article>
