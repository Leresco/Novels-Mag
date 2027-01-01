<?php
/**
 * Theme footer.
 * @package Novels_Mag
 */
?>
<?php novels_mag_ad_slot( 'footer-before-ad', __( 'Advertisement before footer', 'novels-mag' ) ); ?>
<footer class="site-footer">
 <div class="container footer-widgets"><?php if ( is_active_sidebar( 'footer-widgets' ) ) { dynamic_sidebar( 'footer-widgets' ); } ?></div>
 <div class="footer-bottom"><div class="container footer-bottom-inner">
  <p><?php
   $copyright = get_theme_mod( 'novels_mag_footer_copyright', '' );
   if ( $copyright ) { echo wp_kses_post( $copyright ); }
   else { printf( esc_html__( '© %1$s %2$s. All rights reserved.', 'novels-mag' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) ); }
  ?></p>
  <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => 'nav', 'fallback_cb' => false ) ); ?>
 </div></div>
</footer>
<button class="scroll-to-top" type="button" aria-label="<?php esc_attr_e( 'Scroll to top', 'novels-mag' ); ?>">↑</button>
<?php wp_footer(); ?>
</body>
</html>
