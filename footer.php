<?php
/**
 * Theme footer.
 * @package Novels_Mag
 */
?>
<?php novels_mag_ad_slot( 'footer-before-ad', __( 'Advertisement before footer', 'novels-mag' ) ); ?>
<footer class="site-footer">
 <?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
  <div class="container footer-widgets"><?php dynamic_sidebar( 'footer-widgets' ); ?></div>
 <?php endif; ?>
 <div class="footer-bottom"><div class="container footer-bottom-inner">
  <?php if ( get_theme_mod( 'novels_mag_show_copyright', true ) ) : ?>
   <p><?php
    $copyright = get_theme_mod( 'novels_mag_footer_copyright', '' );
    if ( $copyright ) { echo wp_kses_post( $copyright ); }
    else { printf( esc_html__( '© %1$s %2$s. All rights reserved.', 'novels-mag' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) ); }
   ?></p>
  <?php endif; ?>
  <?php if ( get_theme_mod( 'novels_mag_show_footer_menu', true ) ) : ?>
   <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => 'nav', 'fallback_cb' => false ) ); ?>
  <?php endif; ?>
  <?php if ( get_theme_mod( 'novels_mag_show_social_menu', true ) ) : ?>
   <?php wp_nav_menu( array( 'theme_location' => 'social', 'container' => 'nav', 'container_class' => 'footer-social-navigation', 'container_aria_label' => __( 'Social media links', 'novels-mag' ), 'fallback_cb' => false ) ); ?>
  <?php endif; ?>
 </div></div>
</footer>
<?php if ( get_theme_mod( 'novels_mag_show_scroll_top', true ) ) : ?>
 <button class="scroll-to-top" type="button" aria-label="<?php esc_attr_e( 'Scroll to top', 'novels-mag' ); ?>">↑</button>
<?php endif; ?>
<?php if ( in_array( get_theme_mod( 'novels_mag_page_loader', 'none' ), array( 'spinner', 'dots', 'bar' ), true ) ) : ?><div class="nm-page-loader" aria-hidden="true"><span class="nm-loader-<?php echo esc_attr( get_theme_mod( 'novels_mag_page_loader', 'none' ) ); ?>"><?php if ( 'dots' === get_theme_mod( 'novels_mag_page_loader' ) ) : ?><i></i><i></i><i></i><?php endif; ?></span></div><?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
