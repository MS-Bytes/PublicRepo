<?php get_header(); echo incc_banner_html(0, 'Page not found'); ?>
<section class="sec"><div class="container nf"><h1 class="ttl c lb"><?php esc_html_e('Page not found', 'inc-corporate'); ?></h1><p><?php esc_html_e('The page you opened is not here. It may have moved.', 'inc-corporate'); ?></p><p><?php echo incc_btn('Go to Home', home_url('/')), ' ', incc_btn('Search', home_url('/?s='), 'ghost'); ?></p></div></section>
<?php get_footer();
