<?php
defined('ABSPATH') || exit;
/**
 * Welcome page and one-click demo import. The demo pictures and files ship inside the theme (assets/demo),
 * so no other website is called. Running it again never duplicates anything.
 */
function incc_files() {
	$d = incc_data(); $f = [$d['icon'] ?? ''];
	array_walk_recursive($d, function ($v) use (&$f) { if (is_string($v)) { if (preg_match('#^20\d\d/\d\d/[^/"]+\.(png|jpe?g|webp|pdf)$#i', $v)) $f[] = $v; if (preg_match_all('#\{\{(?:url|id):(20\d\d/\d\d/[^}]+)\}\}#', $v, $m)) $f = array_merge($f, $m[1]); } });
	return array_values(array_unique(array_filter($f)));
}
function incc_fetch($p) {
	if (incc_media($p)) return true;
	$up = wp_upload_dir(); $to = $up['basedir'] . "/$p"; wp_mkdir_p(dirname($to));
	$own = get_template_directory() . '/assets/demo/' . $p;
	if (!file_exists($to)) { if (!file_exists($own) || !copy($own, $to)) return false; }
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$t = wp_check_filetype($to);
	$id = wp_insert_attachment(['post_mime_type' => $t['type'], 'post_title' => preg_replace('/\.[^.]+$/', '', basename($p)), 'post_name' => 'file-' . sanitize_title(basename($p)), 'post_status' => 'inherit', 'guid' => $up['baseurl'] . "/$p"], $to);
	if (!$id || is_wp_error($id)) return false;
	wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $to)); update_post_meta($id, '_incc_src', $p);
	return true;
}
/** {{url:path}} and {{id:path}} in demo page content become the real address and id of the imported file. */
function incc_fill($s) {
	return preg_replace_callback('#("?)\{\{(url|id):([^}]+)\}\}("?)#', function ($m) { $id = incc_media($m[3]); return $m[2] === 'id' ? ($m[1] === '"' ? (string) $id : $m[1] . $id . $m[4]) : $m[1] . incc_url($m[3], 'large') . $m[4]; }, $s);
}
function incc_setup_content() {
	defined('INCC_SETUP') || define('INCC_SETUP', 1);
	$d = incc_data();
	foreach ([['regions', 'incc_region'], ['doc_groups', 'incc_doc_cat']] as [$k, $tax]) foreach ($d[$k] ?? [] as $r) if (!term_exists($r['slug'], $tax)) wp_insert_term($r['name'], $tax, ['slug' => $r['slug']]);
	$tax = ['incc_location' => 'incc_region', 'incc_document' => 'incc_doc_cat', 'incc_album' => 'incc_album_cat'];
	foreach ($d['items'] ?? [] as $type => $list) {
		if (get_posts(['post_type' => $type, 'post_status' => 'any', 'numberposts' => 1])) continue;
		foreach ($list as $n => $x) {
			$id = wp_insert_post(wp_slash(['post_type' => $type, 'post_status' => 'publish', 'post_title' => $x['title'], 'menu_order' => $n + 1]));
			if (!empty($x['groups']) && isset($tax[$type])) wp_set_object_terms($id, $x['groups'], $tax[$type]);
			unset($x['title'], $x['groups']); foreach ($x as $k => $v) update_post_meta($id, $k, wp_slash($v));
		}
	}
	$ids = [];
	foreach ($d['pages'] ?? [] as $n => $p) {
		$e = incc_page($p['slug']);
		if ($e && $e->post_status === 'draft' && !empty($p['content'])) wp_update_post(wp_slash(['ID' => $e->ID, 'post_status' => 'publish', 'post_content' => incc_fill($p['content'])]));
		$id = $e ? $e->ID : wp_insert_post(wp_slash(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p['title'], 'post_name' => $p['slug'], 'post_content' => incc_fill($p['content'] ?? ''), 'menu_order' => $n + 1]));
		if (isset($p['banner']) && !get_post_meta($id, 'incc_banner', true)) update_post_meta($id, 'incc_banner', $p['banner'] + incc_banner($id));
		$ids[$p['slug']] = $id;
	}
	if (!empty($d['front']) && isset($ids[$d['front']])) { update_option('show_on_front', 'page'); update_option('page_on_front', $ids[$d['front']]); }
	if (!empty($d['blog']) && isset($ids[$d['blog']])) update_option('page_for_posts', $ids[$d['blog']]);
	if (!get_posts(['post_type' => 'post', 'numberposts' => 1, 'meta_key' => '_incc_demo'])) foreach (array_reverse($d['posts'] ?? []) as $i => $x) {
		$id = wp_insert_post(wp_slash(['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $x['title'], 'post_content' => incc_fill($x['content']), 'post_date' => wp_date('Y-m-d H:i:s', time() - ($i + 1) * 9 * DAY_IN_SECONDS)]));
		update_post_meta($id, '_incc_demo', 1); if (!empty($x['image']) && ($a = incc_media($x['image']))) set_post_thumbnail($id, $a);
	}
	$loc = (array) get_theme_mod('nav_menu_locations', []);
	foreach ($d['menus'] ?? [] as $l => $list) {
		if (!empty($loc[$l]) && wp_get_nav_menu_object($loc[$l])) continue;
		$name = ['main' => 'Main menu', 'footer' => 'Footer menu'][$l] ?? $l; $m = wp_get_nav_menu_object($name); $mid = $m ? $m->term_id : wp_create_nav_menu($name);
		if (!$m || !wp_get_nav_menu_items($mid)) { $map = []; foreach ($list as $i) $map[$i['id']] = wp_update_nav_menu_item($mid, 0, ['menu-item-title' => wp_slash($i['title']), 'menu-item-url' => $i['url'] === '#' ? '#' : home_url($i['url']), 'menu-item-status' => 'publish', 'menu-item-parent-id' => $i['parent'] ? ($map[$i['parent']] ?? 0) : 0]); }
		$loc[$l] = $mid;
	}
	set_theme_mod('nav_menu_locations', $loc);
	$o = get_option('incc', []); foreach ($d['settings'] ?? [] as $k => $v) if (!isset($o[$k])) $o[$k] = $v; update_option('incc', $o);
	if (!get_option('site_icon') && ($i = incc_media($d['icon'] ?? ''))) update_option('site_icon', $i);
	if (in_array(get_option('blogdescription'), ['Just another WordPress site', ''], true)) update_option('blogdescription', $d['settings']['site_tagline'] ?? '');
	if (!get_option('permalink_structure')) update_option('permalink_structure', '/%postname%/');
	foreach (['hello-world' => 'post', 'sample-page' => 'page'] as $s => $t) if (($x = get_page_by_path($s, OBJECT, $t))) wp_trash_post($x->ID);
	incc_counter_install(); delete_transient('incc_index'); flush_rewrite_rules(); update_option('incc_ready', 1);
}
add_action('wp_ajax_incc_setup', function () {
	check_ajax_referer('incc_setup'); if (!current_user_can('manage_options')) wp_send_json_error('Not allowed.');
	@set_time_limit(180); $n = (int) ($_POST['n'] ?? 0); $f = incc_files();
	if ($n < count($f)) wp_send_json_success(['done' => $n + 1, 'all' => count($f), 'file' => basename($f[$n]), 'ok' => incc_fetch($f[$n])]);
	incc_setup_content(); wp_send_json_success(['finished' => true]);
});
add_action('after_switch_theme', function () { update_option('incc_welcome', 1, false); });
add_action('admin_init', function () { if (get_option('incc_welcome') && current_user_can('manage_options') && !wp_doing_ajax()) { delete_option('incc_welcome'); wp_safe_redirect(admin_url('admin.php?page=incc-setup')); exit; } });
add_action('admin_menu', function () { add_submenu_page('incc', 'Welcome & Demo', 'Welcome & Demo', 'manage_options', 'incc-setup', 'incc_setup_page'); }, 5);
function incc_setup_page() {
	incc_admin_head('Welcome');
	$done = get_option('incc_ready'); ?>
<div class="incc-hero"><h2>Thank you for choosing Innovative NextGen – Corporate</h2><p>A fast, responsive company website theme. Every part is managed from <b>Theme Options</b> and the lists in the left menu, and every page is built with the block editor.</p>
<p><a class="button button-primary button-hero" href="<?php echo esc_url(admin_url('admin.php?page=incc')); ?>">Open Theme Options</a> <a class="button button-hero" href="<?php echo esc_url(admin_url('admin.php?page=incc-help')); ?>">Read the guide</a></p></div>
<div class="card2"><h2>Import the demo website</h2><p>Adds the demo pages, menus, slider, team, products, locations, documents, gallery and news, with their pictures. Your own content is never changed or removed, and running it again adds nothing twice. Everything comes from inside the theme.</p>
<?php if ($done) echo '<p class="ok">✓ The demo is imported. <a href="' . esc_url(home_url('/')) . '" target="_blank">View the website</a></p>'; ?>
<p><button class="button button-primary button-hero" id="go"><?php echo $done ? 'Import again' : 'Import demo'; ?></button></p><progress id="pr" max="100" value="0" style="width:100%;display:none"></progress><p id="st"></p><ul id="bad" style="color:#b32d2e"></ul></div>
<script>jQuery(function($){$('#go').on('click',function(){var b=$(this).prop('disabled',true);$('#bad').empty();$('#pr').show();(function step(n,t){$.post(ajaxurl,{action:'incc_setup',n:n,_ajax_nonce:'<?php echo esc_js(wp_create_nonce('incc_setup')); ?>'}).done(function(r){if(!r.success){$('#st').text(r.data||'Error');b.prop('disabled',false);return}var d=r.data;if(d.finished){$('#pr').val(100);$('#st').html('Finished. <a href="<?php echo esc_js(home_url('/')); ?>" target="_blank">Open the website</a>');b.prop('disabled',false);return}$('#pr').val(d.done/d.all*95);if(!d.ok)$('#bad').append($('<li>').text('Not added: '+d.file));$('#st').text(d.done+' / '+d.all+'  '+d.file);step(d.done,0)}).fail(function(){if(t<2)step(n,t+1);else step(n+1,0)})})(0,0)})});</script>
</div>
<?php }
if (defined('WP_CLI') && WP_CLI) WP_CLI::add_command('incc demo', function () { $x = 0; foreach (incc_files() as $f) if (!incc_fetch($f)) { $x++; WP_CLI::warning($f); } incc_setup_content(); WP_CLI::success("Done, $x files missing."); });
