<?php get_header(); echo incc_banner_html(0, 'Page not found'); ?>
<section class="sec"><div class="container nf"><h1 class="ttl c lb">Page not found</h1><p>The page you opened is not here. It may have moved.</p><p><?php echo incc_btn('Go to Home', home_url('/')), ' ', incc_btn('Search', home_url('/?s='), 'ghost'); ?></p></div></section>
<?php get_footer();
