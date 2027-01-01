<?php
/**
 * Theme comments template.
 * @package Novels_Mag
 */
if ( post_password_required() ) { return; }
?>
<section id="comments" class="comments-area">
 <?php if ( have_comments() ) : ?>
  <h2 class="comments-title"><?php
   printf( esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'novels-mag' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
  ?></h2>
  <ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 48, 'short_ping' => true ) ); ?></ol>
  <?php the_comments_pagination( array( 'prev_text' => '← ' . __( 'Older comments', 'novels-mag' ), 'next_text' => __( 'Newer comments', 'novels-mag' ) . ' →' ) ); ?>
 <?php endif; ?>
 <?php if ( ! comments_open() && get_comments_number() ) : ?><p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'novels-mag' ); ?></p><?php endif; ?>
 <?php comment_form( array( 'title_reply' => __( 'Leave a Comment', 'novels-mag' ), 'label_submit' => __( 'Post Comment', 'novels-mag' ) ) ); ?>
</section>
