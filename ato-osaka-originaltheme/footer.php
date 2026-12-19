<footer class="site-footer">
  <div class="site-footer__cta">
    <p class="site-footer__cta-text">エイティオーに見学に行こう！</p>
    <a class="ato-button ato-button--cta" href="<?php echo esc_url(home_url('/contact/')); ?>">お問い合わせ</a>
  </div>
  <div class="site-footer__inner">
    <?php
    wp_nav_menu(array(
        'theme_location' => 'footer',
        'menu_class'     => 'footer-menu',
        'container'      => false,
        'fallback_cb'    => false,
        'depth'          => 1,
    ));
    ?>
    <p class="site-footer__copy">Copyright &copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?></p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
