<?php
/**
 * Innovative NextGen – Corporate
 * https://innovativenextgen.com
 */
defined('ABSPATH') || exit;
define('INCC_VER', '1.0.0');
foreach (['media', 'options', 'design', 'extras', 'types', 'render', 'blocks', 'counter', 'forms', 'search', 'setup', 'help', 'site', 'license'] as $f) require get_template_directory() . "/inc/$f.php";

add_action('after_setup_theme', function () {
	load_theme_textdomain('inc-corporate', get_template_directory() . '/languages');
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('automatic-feed-links');
	add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script', 'comment-form', 'comment-list']);
	add_theme_support('align-wide');
	add_theme_support('responsive-embeds');
	add_theme_support('editor-styles');
	add_theme_support('custom-logo');
	register_nav_menus(['main' => 'Main menu', 'footer' => 'Footer menu']);
	add_image_size('incc_card', 540, 720, true);
	add_image_size('incc_tile', 600, 600, false);
	add_image_size('incc_wide', 1920, 640, true);
	add_editor_style(['assets/css/style.css', 'assets/css/editor.css']);
});

add_action('wp_enqueue_scripts', function () {
	$d = get_template_directory(); $u = get_template_directory_uri();
	$css = is_rtl() ? 'style-rtl' : 'style'; // style-rtl.css is the mirrored copy for right-to-left languages.
	wp_enqueue_style('incc', "$u/assets/css/$css.css", [], filemtime("$d/assets/css/$css.css"));
	wp_enqueue_script('incc', "$u/assets/js/main.js", [], filemtime("$d/assets/js/main.js"), ['in_footer' => true, 'strategy' => 'defer']);
	wp_enqueue_script('incc-x', "$u/assets/js/extras.js", ['incc'], filemtime("$d/assets/js/extras.js"), ['in_footer' => true, 'strategy' => 'defer']);
	wp_localize_script('incc', 'INCC', ['api' => esc_url_raw(rest_url('incc/v1/')), 't' => array_combine($s = ['No connection. Please try again.', 'Please add your CV.', 'Please enter a correct email address.', 'Please fill in all the fields.', 'Preview: the form is correct. It sends email on the live website.', 'Sending...', 'Sending…', 'The CV must be smaller than 5 MB.', 'The application could not be sent.', 'The message could not be sent.', 'This is a demo preview. On your website the application is sent to you by email.'], array_map(fn($x) => __($x, 'inc-corporate'), $s))]);
	wp_add_inline_script('incc', 'function inccT(s){return (window.INCC&&INCC.t&&INCC.t[s])||s}', 'before');
	if (!is_singular() || !has_blocks()) foreach (['wp-block-library', 'global-styles', 'classic-theme-styles'] as $h) wp_dequeue_style($h);
}, 100);

add_action('init', function () {
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('wp_head', 'wp_generator');
	remove_action('wp_head', 'rsd_link');
	remove_action('wp_head', 'wlwmanifest_link');
	remove_action('wp_head', 'wp_shortlink_wp_head');
});

// Smaller image copies are saved as WebP, so pages load faster.
add_filter('image_editor_output_format', function ($f, $file = '') {
	$pal = $file && preg_match('/\.png$/i', $file) && is_readable($file) && ord((string) file_get_contents($file, false, null, 25, 1)) === 3;
	return $f + ['image/jpeg' => 'image/webp'] + ($pal ? [] : ['image/png' => 'image/webp']);
}, 10, 2);

// Basic search-engine tags, left to an SEO plugin when one is active.
add_action('wp_head', function () {
	if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')) return;
	$d = is_singular() && has_excerpt() ? get_the_excerpt() : incc('seo_desc');
	$img = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : (($s = incc_items('incc_slide', ['numberposts' => 1])) ? incc_url($s[0]->image, 'large') : incc_url(incc('logo')));
	echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($d)) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '"><meta property="og:description" content="' . esc_attr(wp_strip_all_tags($d)) . '"><meta property="og:type" content="' . (is_single() ? 'article' : 'website') . '"><meta property="og:url" content="' . esc_url(is_singular() ? get_permalink() : home_url(add_query_arg([]))) . '">' . ($img ? '<meta property="og:image" content="' . esc_url($img) . '">' : '') . '<meta name="twitter:card" content="summary_large_image">' . "\n";
	$org = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => get_bloginfo('name'), 'url' => home_url('/')];
	if (incc('logo_light') || incc('logo')) $org['logo'] = incc_url(incc('logo_light') ?: incc('logo'));
	if (incc('co_phone')) $org['telephone'] = incc('co_phone'); if (incc('co_email')) $org['email'] = incc('co_email'); if (incc('co_address')) $org['address'] = incc('co_address');
	$org['sameAs'] = array_values(array_filter(array_map('incc', ['facebook', 'instagram', 'twitter', 'youtube', 'linkedin']), fn($u) => $u && $u !== '#'));
	if (is_front_page()) echo '<script type="application/ld+json">' . wp_json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 2);

add_filter('document_title_separator', fn() => '—');
add_filter('document_title_parts', function ($p) { if (is_front_page() && incc('site_tagline')) { $p['title'] = get_bloginfo('name'); $p['tagline'] = incc('site_tagline'); unset($p['site']); } return $p; });

// "Last Updated" follows real edits; on the live domain only, when one is set.
function incc_touch() {
	if (!incc('updated_auto')) return;
	$host = preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST)); $live = preg_replace('#^(https?://)?(www\.)?|/.*$#', '', incc('live_domain'));
	if ($live && $host !== $live) return;
	update_option('incc_updated', strtoupper(wp_date('d-M-Y')));
}
add_action('save_post', function ($id, $p) {
	if (wp_is_post_revision($id) || wp_is_post_autosave($id) || defined('INCC_SETUP')) return;
	if ($p->post_status !== 'auto-draft' && (isset(incc_types()[$p->post_type]) || in_array($p->post_type, ['page', 'post', 'nav_menu_item'], true))) incc_touch();
}, 10, 2);
add_action('wp_trash_post', function ($id) { if (isset(incc_types()[get_post_type($id)])) incc_touch(); });
add_action('incc_saved', 'incc_touch');
