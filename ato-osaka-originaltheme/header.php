<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <a class="skip-link" href="#main">本文へスキップ</a>
  <header class="site-header">
    <div class="site-header__inner">
      <div class="site-branding">
        <?php if (has_custom_logo()) : ?>
          <?php the_custom_logo(); ?>
        <?php else : ?>
          <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
        <?php endif; ?>
      </div>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="メニューを開く">
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
      </button>
      <nav class="site-nav" aria-label="メインメニュー">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'primary',
          'menu_id'        => 'primary-menu',
          'menu_class'     => 'primary-menu',
          'container'      => false,
          'fallback_cb'    => 'ato_fallback_menu',
        ));
        ?>
      </nav>
    </div>
  </header>