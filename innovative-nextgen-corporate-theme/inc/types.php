<?php
defined('ABSPATH') || exit;
/** Lists staff manage. type => [plural, singular, icon, title label, fields] */
function incc_types() {
	static $t; if ($t) return $t;
	return $t = apply_filters('incc_types', [
	'incc_slide' => ['Slider', 'Slide', 'images-alt2', 'Heading (<strong> makes a word bold)', ['text' => ['Second line', 'text'], 'image' => ['Picture', 'image', 'Best size: 1920 x 1080.'], 'btn' => ['Button text (optional)', 'text'], 'btn_url' => ['Button link', 'text'], 'color' => ['Tint colour', 'color'], 'opacity' => ['Tint strength (0 to 100)', 'number', '0 = no tint.'], 'focus' => ['Picture focus on phones', 'select', 'Phones show only part of a wide picture. Pick the side that must stay visible.', ['' => 'Middle', 'left' => 'Left side', 'right' => 'Right side']]]],
	'incc_team' => ['Team', 'Team member', 'groups', 'Name', ['position' => ['Position', 'text'], 'image' => ['Photo', 'image', 'Best size: 540 x 720 (portrait).'], 'bio' => ['Profile', 'area'], 'linkedin' => ['LinkedIn (optional)', 'url'], 'email' => ['Email (optional)', 'text']]],
	'incc_partner' => ['Partners', 'Partner', 'building', 'Company name', ['text' => ['Text', 'html'], 'image' => ['Logo', 'image'], 'url' => ['Website (optional)', 'url']]],
	'incc_document' => ['Documents', 'Document', 'media-document', 'Title (example: Annual Report 2027)', ['file' => ['File (PDF or any file)', 'file'], 'heading' => ['Small heading above (optional)', 'text']]],
	'incc_product' => ['Products', 'Product', 'products', 'Model / name', ['c1' => ['Column 1', 'text'], 'c2' => ['Column 2', 'text'], 'c3' => ['Column 3', 'text'], 'c4' => ['Column 4', 'text'], 'c5' => ['Column 5', 'text'], 'c6' => ['Column 6', 'text'], 'image' => ['Photo (optional)', 'image', 'Opens when a visitor clicks the name.']]],
	'incc_location' => ['Locations', 'Location', 'location', 'Name (dealer, branch or office)', ['address' => ['Address', 'text'], 'phone' => ['Phone', 'text', 'More than one number: put a comma between them.'], 'city' => ['City', 'text'], 'email' => ['Email (optional)', 'text']]],
	'incc_album' => ['Gallery', 'Album', 'format-gallery', 'Album title', ['images' => ['Photos', 'photos', 'Drag to change the order.'], 'video' => ['YouTube link (optional)', 'url']]],
	]);
}
add_action('init', function () {
	$pos = 4;
	foreach (incc_types() as $k => $t) register_post_type($k, ['labels' => ['name' => $t[0], 'singular_name' => $t[1], 'add_new' => "Add $t[1]", 'add_new_item' => "Add $t[1]", 'edit_item' => "Edit $t[1]", 'new_item' => "New $t[1]", 'search_items' => "Search $t[0]", 'not_found' => 'Nothing here yet.', 'all_items' => $t[0], 'menu_name' => $t[0]],
		'public' => false, 'show_ui' => true, 'menu_icon' => "dashicons-$t[2]", 'menu_position' => $pos, 'supports' => ['title'], 'show_in_rest' => false]);
	register_taxonomy('incc_region', 'incc_location', ['labels' => ['name' => 'Regions', 'singular_name' => 'Region', 'menu_name' => 'Regions', 'add_new_item' => 'Add Region', 'edit_item' => 'Edit Region'], 'public' => false, 'show_ui' => true, 'hierarchical' => true, 'show_admin_column' => true, 'show_in_rest' => true]);
	register_taxonomy('incc_doc_cat', 'incc_document', ['labels' => ['name' => 'Document groups', 'singular_name' => 'Document group', 'menu_name' => 'Groups', 'add_new_item' => 'Add group', 'edit_item' => 'Edit group'], 'public' => false, 'show_ui' => true, 'hierarchical' => true, 'show_admin_column' => true, 'show_in_rest' => true]);
	register_taxonomy('incc_album_cat', 'incc_album', ['labels' => ['name' => 'Album groups', 'singular_name' => 'Album group', 'menu_name' => 'Groups'], 'public' => false, 'show_ui' => true, 'hierarchical' => true, 'show_admin_column' => true, 'show_in_rest' => true]);
	register_post_type('incc_message', ['labels' => ['name' => 'Messages', 'singular_name' => 'Message', 'edit_item' => 'Message', 'menu_name' => 'Messages', 'not_found' => 'No messages yet.'], 'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'menu_position' => 4, 'supports' => ['title'], 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true]);
});
add_filter('incc_fields', function ($f, $type) { if ($type !== 'incc_product') return $f; $c = incc_lines('p_cols'); foreach (range(1, 6) as $n) { if (isset($c[$n - 1])) $f["c$n"][0] = $c[$n - 1]; else unset($f["c$n"]); } return $f; }, 10, 2);
function incc_fields($type) { return apply_filters('incc_fields', incc_types()[$type][4] ?? [], $type); }
add_filter('enter_title_here', fn($x, $p) => incc_types()[$p->post_type][3] ?? $x, 10, 2);

add_action('add_meta_boxes', function ($type) {
	if (isset(incc_types()[$type])) add_meta_box('incc_box', 'Details', 'incc_box', $type, 'normal', 'high');
	if ($type === 'page') add_meta_box('incc_banner', 'Page banner (top strip)', 'incc_box_banner', 'page', 'normal', 'high');
	if ($type === 'incc_message') add_meta_box('incc_msg', 'Message', function ($p) {
		foreach (['name' => 'Name', 'email' => 'Email', 'subject' => 'Subject', 'sent' => 'Email sent to office'] as $k => $l) echo "<p><strong>$l:</strong> " . esc_html(get_post_meta($p->ID, "_$k", true)) . '</p>';
		echo '<hr><p style="white-space:pre-wrap;font-size:14px">' . esc_html($p->post_content) . '</p><p><a class="button button-primary" href="mailto:' . esc_attr(get_post_meta($p->ID, '_email', true)) . '">Reply by email</a></p>';
	}, $type, 'normal', 'high');
});
function incc_box($p) {
	wp_nonce_field('incc_box', 'incc_nonce');
	echo '<div class="incc"><div class="card2 in">';
	foreach (incc_fields($p->post_type) as $k => $f) {
		$v = get_post_meta($p->ID, $k, true);
		echo '<div class="r"><label for="f_' . esc_attr($k) . '">' . esc_html($f[0]) . '</label><div>';
		if ($f[1] === 'photos') {
			echo '<ul class="photos">';
			foreach ((array) $v as $im) if ($im) echo incc_photo_li($im[0], $im[1], $im[2]);
			echo '</ul><button type="button" class="button add">Add photos</button><p class="description">' . esc_html($f[2]) . ' Size: how big the photo looks on the page.</p>';
		} else incc_field($k, $f, $v, "x[$k]");
		echo '</div></div>';
	}
	echo '</div></div>';
}
function incc_photo_li($v, $w = 1, $h = 1) {
	$o = ''; foreach (['1x1' => 'Normal', '2x1' => 'Wide', '1x2' => 'Tall', '2x2' => 'Big'] as $k => $l) $o .= "<option value='$k'" . selected("{$w}x{$h}", $k, false) . ">$l</option>";
	return '<li><img src="' . esc_url(incc_url($v, 'thumbnail')) . '" alt=""><input type="hidden" name="ph[]" value="' . esc_attr($v) . '"><select name="ps[]">' . $o . '</select><button type="button" class="button-link rm2">Remove</button></li>';
}
function incc_banner($id) { return (array) get_post_meta($id, 'incc_banner', true) + ['height' => 200, 'image' => '', 'color' => '', 'color2' => '', 'opacity' => 55, 'shape' => 'mask6', 'title' => '1', 'show' => '1']; }
function incc_box_banner($p) {
	wp_nonce_field('incc_box', 'incc_nonce'); $b = incc_banner($p->ID);
	echo '<div class="incc"><div class="card2 in">';
	foreach (['show' => ['Show the banner', 'check'], 'image' => ['Picture', 'image', 'Without a picture only the colour is shown.'], 'color' => ['Colour', 'color', 'Empty = the secondary colour from Theme Options.'], 'opacity' => ['Colour strength over the picture (0 to 100)', 'number'], 'height' => ['Height in pixels', 'number'], 'title' => ['Show the page name', 'check']] as $k => $f) { echo '<div class="r"><label for="f_' . $k . '">' . esc_html($f[0]) . '</label><div>'; incc_field($k, $f, $b[$k], "b[$k]"); echo '</div></div>'; }
	echo '<div class="r"><label>Shape</label><div><select name="b[shape]">';
	foreach (['mask6' => 'Accent line', 'mask5' => 'Accent wave', 'mask7' => 'Simple slope', '' => 'Straight'] as $k => $l) echo "<option value='$k'" . selected($b['shape'], $k, false) . ">$l</option>";
	echo '</select></div></div></div></div>';
}
add_action('save_post', function ($id, $p) {
	if (!isset($_POST['incc_nonce']) || !wp_verify_nonce($_POST['incc_nonce'], 'incc_box') || !current_user_can('edit_post', $id) || wp_is_post_revision($id) || defined('DOING_AUTOSAVE')) return;
	if (isset(incc_types()[$p->post_type])) foreach (incc_fields($p->post_type) as $k => $f) {
		if ($f[1] === 'photos') { $v = []; foreach ((array) ($_POST['ph'] ?? []) as $i => $x) { [$w, $h] = array_map('intval', explode('x', (string) ($_POST['ps'][$i] ?? '1x1')) + [1, 1]); $v[] = [sanitize_text_field(wp_unslash($x)), min(2, max(1, $w)), min(2, max(1, $h))]; } }
		else $v = incc_clean($f[1], $_POST['x'][$k] ?? '');
		update_post_meta($id, $k, $v);
	}
	if ($p->post_type === 'page' && isset($_POST['b'])) { $b = incc_banner($id); foreach (['show' => 'check', 'image' => 'image', 'color' => 'color', 'opacity' => 'number', 'height' => 'number', 'title' => 'check', 'shape' => 'text'] as $k => $t) $b[$k] = incc_clean($t, $_POST['b'][$k] ?? ''); $b['height'] = max(160, min(600, (int) $b['height'])); update_post_meta($id, 'incc_banner', $b); }
}, 5, 2);
// New items go to the end of the list, the order is changed by dragging rows.
add_filter('wp_insert_post_data', function ($d, $a) {
	if (isset(incc_types()[$d['post_type']]) && empty($a['ID']) && !$d['menu_order']) { global $wpdb; $d['menu_order'] = 1 + (int) $wpdb->get_var($wpdb->prepare("SELECT MAX(menu_order) FROM $wpdb->posts WHERE post_type=%s", $d['post_type'])); }
	return $d;
}, 10, 2);
add_action('pre_get_posts', function ($q) { if (is_admin() && $q->is_main_query() && isset(incc_types()[$q->get('post_type')])) { if (!$q->get('orderby')) { $q->set('orderby', 'menu_order'); $q->set('order', 'ASC'); } if ($q->get('post_type') !== 'incc_location') $q->set('posts_per_page', 200); } });
add_action('wp_ajax_incc_order', function () {
	check_ajax_referer('incc_order'); if (!current_user_can('edit_others_posts')) wp_send_json_error();
	$ids = array_map('absint', (array) ($_POST['ids'] ?? [])); global $wpdb;
	$ids = array_filter($ids, fn($i) => isset(incc_types()[get_post_type($i)]));
	$o = array_map(fn($i) => (int) get_post_field('menu_order', $i), $ids); sort($o); $prev = 0;
	foreach (array_values($ids) as $n => $i) { $prev = max($prev + 1, $o[$n]); $wpdb->update($wpdb->posts, ['menu_order' => $prev], ['ID' => $i]); clean_post_cache($i); }
	do_action('incc_saved', 'order'); wp_send_json_success();
});
// Useful columns
foreach (array_keys(incc_types()) as $t) {
	add_filter("manage_{$t}_posts_columns", function ($c) use ($t) { unset($c['date']); foreach (incc_fields($t) as $k => $f) if (in_array($f[1], ['text', 'image', 'file', 'photos'], true)) $c["m_$k"] = strtok($f[0], '('); return $c; });
	add_action("manage_{$t}_posts_custom_column", function ($c, $id) use ($t) { $k = substr($c, 2); $fl = incc_fields($t); if (strncmp($c, 'm_', 2) || !isset($fl[$k])) return; $v = get_post_meta($id, $k, true); $y = $fl[$k][1];
		if ($y === 'image') echo $v ? '<img style="max-height:46px;max-width:90px" src="' . esc_url(incc_url($v, 'thumbnail')) . '" alt="">' : ''; elseif ($y === 'file') echo $v ? '<a target="_blank" href="' . esc_url(incc_url($v)) . '">Open PDF</a>' : '<span style="color:#b32d2e">No file</span>'; elseif ($y === 'photos') echo count(array_filter((array) $v)) . ' photos'; else echo esc_html($v); }, 10, 2);
}
function incc_items($type, $args = []) { return get_posts($args + ['post_type' => $type, 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'suppress_filters' => false]); }
