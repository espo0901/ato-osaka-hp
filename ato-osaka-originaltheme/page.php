<?php get_header(); ?>
<main id="main" class="site-main">
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('entry entry--page'); ?>>
      <?php if (!is_front_page()) : ?>
        <h1 class="entry-title"><?php the_title(); ?></h1>
      <?php endif; ?>
      <div class="entry-content"><?php the_content(); ?></div>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
