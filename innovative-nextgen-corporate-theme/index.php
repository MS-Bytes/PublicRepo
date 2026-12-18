<?php get_header(); echo incc_banner_html(0, is_home() ? (get_the_title((int) get_option('page_for_posts')) ?: 'News') : wp_strip_all_tags(get_the_archive_title())); ?>
<section class="sec"><div class="container"><div class="posts">
<?php if (!have_posts()) echo '<p class="c">' . esc_html__('Nothing published yet.', 'inc-corporate') . '</p>';
while (have_posts()) { the_post(); ?><article class="pc"><a class="pi" href="<?php the_permalink(); ?>"><?php echo has_post_thumbnail() ? get_the_post_thumbnail(null, 'incc_tile') : '<span class="ph0"></span>'; ?></a><div><p class="meta"><?php echo esc_html(get_the_date()); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p><a class="more" href="<?php the_permalink(); ?>">Read more<?php echo incc_ic('arrow'); ?></a></div></article><?php } ?>
</div><?php the_posts_pagination(['mid_size' => 1]); ?></div></section>
<?php get_footer();
