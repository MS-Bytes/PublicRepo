<?php get_header();
while (have_posts()) { the_post();
	if (!is_front_page()) echo incc_banner_html(get_the_ID(), get_the_title());
	echo '<div class="entry">'; the_content(); echo '</div>';
}
get_footer();
