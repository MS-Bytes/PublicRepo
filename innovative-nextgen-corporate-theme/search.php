<?php get_header(); $q = get_search_query(false); $r = incc_search($q); echo incc_banner_html(0, 'Search'); ?>
<section class="sec"><div class="container"><h1 class="ttl c lb">Search: <?php echo esc_html($q); ?></h1><?php if ($r) { echo '<ul class="res">'; foreach ($r as $x) echo '<li><h2><a href="' . esc_url($x['u']) . '">' . esc_html($x['t']) . '</a></h2><p>' . $x['e'] . '</p></li>'; echo '</ul>'; } else echo '<p class="c">' . esc_html__('Nothing found. Try a shorter or different word.', 'inc-corporate') . '</p>'; ?></div></section>
<?php get_footer();
