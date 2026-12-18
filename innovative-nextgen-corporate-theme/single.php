<?php get_header();
while (have_posts()) { the_post(); echo incc_banner_html(0, get_the_title()); ?>
<article class="sec"><div class="container narrow post"><p class="meta"><?php echo esc_html(get_the_date()); $c = get_the_category(); if ($c) echo ' · <a href="' . esc_url(get_category_link($c[0])) . '">' . esc_html($c[0]->name) . '</a>'; ?></p><h1 class="ttl lb"><?php the_title(); ?></h1><?php if (has_post_thumbnail()) echo '<div class="shot">' . get_the_post_thumbnail(null, 'large') . '</div>'; ?><div class="prose"><?php the_content(); ?></div>
<nav class="pnav"><?php previous_post_link('<span>%link</span>', '← %title'); next_post_link('<span>%link</span>', '%title →'); ?></nav></div></article>
<?php }
get_footer();
