<?php
defined('ABSPATH') || exit;

/** Colour presets: primary (buttons, highlights), secondary (page banners), dark (dark areas). */
function incc_presets() { return apply_filters('incc_presets', incc_presets_all()); }
function incc_presets_all() {
	return [
		'industrial' => ['Industrial Red', '#cd2122', '#1f5fae', '#16181c'],
		'corporate'  => ['Corporate Blue', '#1d6fe0', '#0f2a4a', '#0d1420'],
		'emerald'    => ['Emerald', '#0f9d6b', '#0b3d34', '#0c1714'],
		'royal'      => ['Royal Purple', '#6d4ae0', '#251a5c', '#120f20'],
		'sunset'     => ['Sunset Orange', '#f2661f', '#3a2618', '#16110d'],
		'teal'       => ['Ocean Teal', '#0e9fb3', '#0b3746', '#0a1619'],
		'gold'       => ['Executive Gold', '#c59a3d', '#1d2433', '#0f1218'],
		'graphite'   => ['Graphite', '#3a3f47', '#1c1f24', '#0e1013'],
	];
}
/** Fonts that ship with the theme (no font service is called). */
function incc_fonts() { return apply_filters('incc_fonts', incc_fonts_all()); }
function incc_fonts_all() {
	return ['montserrat' => 'Montserrat', 'open-sans' => 'Open Sans', 'inter' => 'Inter', 'poppins' => 'Poppins', 'roboto' => 'Roboto', 'lato' => 'Lato', 'raleway' => 'Raleway', 'playfair-display' => 'Playfair Display', 'nunito-sans' => 'Nunito Sans', 'dm-sans' => 'DM Sans'];
}

/** Every option: tab => [title, icon, fields]. Field: key => [label, type, help, choices]. */
function incc_schema() {
	static $s; if ($s) return $s;
	$p = []; foreach (incc_presets() as $k => $v) $p[$k] = $v[0]; $p['custom'] = 'Custom (use the colours below)';
	$f = incc_fonts();
	return $s = apply_filters('incc_schema', [
	'general' => ['General', 'admin-home', [
		'logo' => ['Logo', 'image', 'Shown in the header over pictures. A light (white) logo works best.'],
		'logo_light' => ['Logo for the white header (optional)', 'image', 'Used when the page is scrolled in light mode. Empty = the main logo is darkened automatically.'],
		'footer_logo' => ['Footer logo', 'image'],
		'site_tagline' => ['Full company name', 'text', 'Shown in the browser tab on the home page, after the short name.'],
		'seo_desc' => ['Website description for search engines', 'area'],
		'show_top' => ['Show the back-to-top button', 'check'],
	]],
	'design' => ['Design', 'art', [
		'preset' => ['Colour preset', 'preset', 'Pick a ready colour set, or "Custom" to use your own colours below.', $p],
		'c_pri' => ['Primary colour', 'color', 'Buttons, links, active menu item, highlights.'],
		'c_sec' => ['Secondary colour', 'color', 'Page banners and accents.'],
		'c_dark' => ['Dark colour', 'color', 'Dark mode background and dark areas.'],
		'font_head' => ['Heading font', 'select', '', $f], 'font_body' => ['Text font', 'select', '', $f],
		'base_size' => ['Text size', 'select', '', ['15' => 'Small (15px)', '16' => 'Normal (16px)', '17' => 'Large (17px)']],
		'radius' => ['Corner style', 'select', '', ['0' => 'Square', '1' => 'Soft (default)', '2' => 'Rounded', '3' => 'Very rounded']],
		'width' => ['Content width', 'select', '', ['1140px' => 'Standard (1140px)', '1280px' => 'Wide (1280px)', '1400px' => 'Extra wide (1400px)']],
		'btn_style' => ['Button style', 'select', '', ['solid' => 'Solid', 'outline' => 'Outline', 'pill' => 'Pill (round ends)']],
		'mode_default' => ['Default mode for visitors', 'select', '', ['light' => 'Light', 'dark' => 'Dark', 'auto' => 'Follow the visitor\'s device']],
		'anim' => ['Animations on scroll', 'check'],
	]],
	'header' => ['Header', 'align-wide', [
		'hdr_layout' => ['Header layout', 'select', '', ['classic' => 'Logo left, menu right', 'center' => 'Logo centred, menu below', 'split' => 'Menu centred between logo and buttons', 'minimal' => 'Logo and a menu button only']],
		'hdr_style' => ['Header on top of the page', 'select', '', ['over' => 'Transparent over the banner', 'solid' => 'Solid white / dark']],
		'hdr_sticky' => ['Keep the header on screen when scrolling', 'check'],
		'show_search' => ['Search button', 'check'], 'show_theme' => ['Light / dark button', 'check'],
		'hdr_btn' => ['Header button text (optional)', 'text', 'For example: Get a Quote. Empty = no button.'], 'hdr_btn_url' => ['Header button link', 'text'],
	]],
	'footer' => ['Footer', 'editor-insertmore', [
		'ftr_layout' => ['Footer layout', 'select', '', ['bar' => 'One row: logo, menu, icons', 'columns' => 'Four columns: about, links, contact, newsletter-style note', 'center' => 'Centred and compact']],
		'ftr_about' => ['Short text about the company', 'area', 'Shown in the four-column layout.'],
		'stats_on' => ['Show the "Last Updated" and visitor line', 'check'],
		'last_updated' => ['"Last Updated" date', 'text', 'Shown until the first edit on the live website.'],
		'updated_auto' => ['Update the date by itself after every edit', 'check'], 'live_domain' => ['Live domain', 'text', 'Example: yourcompany.com'],
		'copyright' => ['Copyright line', 'text', '{year} becomes the current year.'],
		'dev_text' => ['Credit words', 'text'], 'dev_name' => ['Credit name', 'text', 'Empty = no credit line.'], 'dev_url' => ['Credit link', 'url'],
		'facebook' => ['Facebook', 'text', 'Full address. Empty = hidden.'], 'instagram' => ['Instagram', 'text'], 'twitter' => ['X (Twitter)', 'text'], 'youtube' => ['YouTube', 'text'], 'linkedin' => ['LinkedIn', 'text'],
	]],
	'counter' => ['Visitor Counter', 'chart-bar', [
		'cnt_on' => ['Show the visitor counter', 'check'], 'cnt_start' => ['Number to continue from', 'number', 'For example, the number from an old website.'],
		'cnt_today' => ['Show "Visit Today"', 'check'], 'cnt_hits' => ['Show "Hits Today"', 'check'], 'cnt_online' => ['Show "Who\'s Online"', 'check'],
	]],
	'preloader' => ['Preloader', 'update', [
		'pre_on' => ['Show the preloader', 'check'], 'pre_image' => ['Preloader logo', 'image'], 'pre_bg' => ['Background colour', 'color'],
		'pre_once' => ['Only on the first page of a visit', 'check'],
	]],
	'translate' => ['Languages', 'translation', [
		'tr_on' => ['Show the language button', 'check', 'Uses Google Translate only after a visitor picks a language.'],
		'tr_style' => ['Button shows', 'select', '', ['flag' => 'Flag', 'code' => 'Short letters (EN, FR...)']],
		'tr_langs' => ['Languages', 'lines', 'One per line, in order: code | name | short letters. Example: fr|Français|FR. The first language that is "en" is the website\'s own.'],
	]],
	'contact' => ['Company & Contact', 'id', [
		'co_address' => ['Address', 'text'], 'co_phone' => ['Phone', 'text'], 'co_fax' => ['Fax (optional)', 'text'], 'co_email' => ['Email', 'text'], 'co_hours' => ['Opening hours (optional)', 'text'],
		'form_on' => ['Contact form', 'check'], 'form_to' => ['Send form messages to', 'text', 'Every message is also saved under "Messages".'], 'form_btn' => ['Form button text', 'text'], 'form_ok' => ['Text after sending', 'text'],
	]],
	'products' => ['Products', 'products', [
		'p_cols' => ['Table columns', 'lines', 'One column name per line, up to 6. Each product gets a box for each column.'],
		'p_merge' => ['Join equal values of the first column', 'check', 'Rows with the same first value share one cell.'],
	]],
	'careers' => ['Careers', 'businessman', [
		'job_to' => ['Send applications to', 'text', 'Every application is also saved under Jobs → Applications, with the CV.'], 'job_btn' => ['Apply button text', 'text'], 'job_ok' => ['Text after applying', 'text'],
		'job_cv' => ['Ask for a CV file', 'check'], 'job_cv_req' => ['The CV is required', 'check'],
	]],
	'maintenance' => ['Maintenance Mode', 'hammer', [
		'mt_on' => ['Turn on', 'check', 'Visitors see only this page. You still see the full website while you are logged in.'],
		'mt_type' => ['Page type', 'select', '', ['maintenance' => 'Maintenance – we are back soon', 'coming' => 'Coming soon – new website']],
		'mt_title' => ['Heading', 'text'], 'mt_text' => ['Message', 'area'], 'mt_date' => ['Countdown to (optional)', 'date', 'Shows days, hours and minutes left.'],
		'mt_bg' => ['Background picture (optional)', 'image'], 'mt_contact' => ['Show the email and social icons', 'check'],
	]],
	'cookies' => ['Cookie Notice', 'shield', [
		'ck_on' => ['Show the cookie notice', 'check'], 'ck_text' => ['Notice text', 'area'], 'ck_accept' => ['Accept button', 'text'], 'ck_decline' => ['Decline button (empty = no button)', 'text'],
		'ck_more' => ['Link text', 'text'], 'ck_url' => ['Link to', 'text', 'Usually your Privacy Policy page.'],
		'ck_pos' => ['Position', 'select', '', ['bar' => 'Bar at the bottom', 'left' => 'Box at the bottom left', 'right' => 'Box at the bottom right']],
		'ck_scripts' => ['Scripts to load only after "Accept"', 'code', 'Paste tracking code here (for example Google Analytics). It runs only for visitors who accept.'],
	]],
	'whatsapp' => ['WhatsApp', 'format-chat', [
		'wa_on' => ['Show the WhatsApp button', 'check'], 'wa_number' => ['WhatsApp number', 'text', 'With country code, numbers only. Example: 13035550100'],
		'wa_text' => ['First message (optional)', 'text', 'Filled in for the visitor.'], 'wa_label' => ['Label beside the button (optional)', 'text', 'Example: Chat with us'],
		'wa_pos' => ['Position', 'select', '', ['right' => 'Bottom right', 'left' => 'Bottom left']], 'wa_where' => ['Show on', 'select', '', ['all' => 'All devices', 'mobile' => 'Phones only', 'desktop' => 'Computers only']],
	]],
	]);
}

function incc_defaults() {
	static $d; if ($d) return $d;
	return $d = (incc_data()['settings'] ?? []) + [
		'preset' => 'corporate', 'c_pri' => '#1d6fe0', 'c_sec' => '#0f2a4a', 'c_dark' => '#0d1420', 'font_head' => 'montserrat', 'font_body' => 'open-sans', 'base_size' => '16', 'radius' => '1', 'width' => '1140px', 'btn_style' => 'solid', 'mode_default' => 'light', 'anim' => '1',
		'hdr_layout' => 'classic', 'hdr_style' => 'over', 'hdr_sticky' => '1', 'show_search' => '1', 'show_theme' => '1', 'show_top' => '1',
		'ftr_layout' => 'bar', 'stats_on' => '1', 'updated_auto' => '1', 'copyright' => 'Copyright © {year} ' . get_bloginfo('name') . '. All rights reserved.', 'dev_text' => 'Designed by',
		'cnt_on' => '1', 'cnt_start' => '0', 'cnt_today' => '1', 'cnt_hits' => '1', 'cnt_online' => '1',
		'pre_on' => '1', 'pre_bg' => '#ffffff', 'pre_once' => '1',
		'tr_on' => '1', 'tr_style' => 'flag', 'tr_langs' => "en|English|EN\nfr|Français|FR\nes|Español|ES\nar|العربية|AR",
		'form_on' => '1', 'form_to' => get_option('admin_email'), 'form_btn' => 'Send message', 'form_ok' => 'Thank you, we will get back to you soon.',
		'p_cols' => "Size\nCapacity\nWeight\nType", 'p_merge' => '1',
		'job_to' => get_option('admin_email'), 'job_btn' => 'Apply for this job', 'job_ok' => 'Thank you. We have received your application and will contact you if you are shortlisted.', 'job_cv' => '1', 'job_cv_req' => '1',
		'mt_type' => 'maintenance', 'mt_title' => 'We will be back soon', 'mt_text' => 'Our website is getting a few improvements. Please check back shortly.', 'mt_contact' => '1',
		'ck_on' => '1', 'ck_text' => 'We use cookies to make this website work and to understand how it is used.', 'ck_accept' => 'Accept', 'ck_decline' => 'Decline', 'ck_more' => 'Privacy Policy', 'ck_url' => '/privacy-policy/', 'ck_pos' => 'bar',
		'wa_pos' => 'right', 'wa_where' => 'all', 'wa_label' => 'Chat with us',
	];
}
function incc_data() { static $d; return $d ?? $d = (array) json_decode((string) @file_get_contents(get_template_directory() . '/data/demo.json'), true); }
function incc($k) { $o = get_option('incc', []); return apply_filters('incc_value', $o[$k] ?? (incc_defaults()[$k] ?? ''), $k); }
function incc_lines($k) { return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) incc($k))), 'strlen')); }
function incc_pairs($k) { return array_map(fn($l) => array_map('trim', explode('|', "$l|", 3)), incc_lines($k)); }
/** The three brand colours in use, from the preset or the custom fields. */
function incc_colors() {
	$p = incc_presets()[incc('preset')] ?? null;
	return $p ? ['pri' => $p[1], 'sec' => $p[2], 'dark' => $p[3]] : ['pri' => incc('c_pri') ?: '#1d6fe0', 'sec' => incc('c_sec') ?: '#0f2a4a', 'dark' => incc('c_dark') ?: '#0d1420'];
}

function incc_clean($type, $v) {
	$v = is_string($v) ? wp_unslash($v) : '';
	switch ($type) {
		case 'check': return $v ? '1' : '';
		case 'number': return (string) absint($v);
		case 'color': return sanitize_hex_color($v) ?: '';
		case 'url': return esc_url_raw(trim($v));
		case 'html': return wp_kses_post($v);
		case 'code': return current_user_can('unfiltered_html') ? trim($v) : '';
		case 'date': return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : '';
		case 'area': case 'lines': return sanitize_textarea_field($v);
		default: return sanitize_text_field($v);
	}
}

add_action('admin_menu', function () {
	add_menu_page('Theme Options', 'Theme Options', 'edit_pages', 'incc', 'incc_settings_page', 'dashicons-admin-appearance', 3);
	foreach (incc_schema() as $k => $t) add_submenu_page('incc', $t[0], $t[0], 'edit_pages', $k === 'general' ? 'incc' : "incc&tab=$k", $k === 'general' ? 'incc_settings_page' : '');
	add_submenu_page('incc', 'Import / Export', 'Import / Export', 'manage_options', 'incc-io', 'incc_io_page');
});
add_filter('submenu_file', fn($f) => ($_GET['page'] ?? '') === 'incc' && !empty($_GET['tab']) ? 'incc&tab=' . sanitize_key($_GET['tab']) : $f);

add_action('admin_post_incc_save', function () {
	$tab = sanitize_key($_POST['tab'] ?? ''); $s = incc_schema();
	if (!current_user_can('edit_pages') || !isset($s[$tab])) wp_die('Not allowed.');
	check_admin_referer("incc_$tab");
	$o = get_option('incc', []);
	foreach ($s[$tab][2] as $k => $f) $o[$k] = incc_clean($f[1] === 'preset' ? 'text' : $f[1], $_POST['m'][$k] ?? '');
	update_option('incc', $o);
	do_action('incc_saved', $tab);
	wp_safe_redirect(admin_url("admin.php?page=incc&tab=$tab&saved=1")); exit;
});

function incc_field($k, $f, $v, $name) {
	$id = "f_$k"; $n = esc_attr($name);
	switch ($f[1]) {
		case 'check': echo "<label class='sw'><input type='checkbox' id='$id' name='$n' value='1' " . checked($v, '1', false) . "><i></i></label>"; break;
		case 'area': case 'lines': echo "<textarea id='$id' name='$n' rows='" . min(14, max(3, substr_count((string) $v, "\n") + (int) (strlen((string) $v) / 85) + 2)) . "'>" . esc_textarea($v) . '</textarea>'; break;
		case 'html': wp_editor($v, $id, ['textarea_name' => $name, 'textarea_rows' => 12, 'media_buttons' => false]); break;
		case 'select': echo "<select id='$id' name='$n'>"; foreach ($f[3] as $ov => $ol) echo '<option value="' . esc_attr($ov) . '" ' . selected($v, $ov, false) . '>' . esc_html($ol) . '</option>'; echo '</select>'; break;
		case 'preset':
			echo "<div class='presets'>";
			foreach (incc_presets() + ['custom' => ['Custom', '', '', '']] as $pk => $pv) {
				echo "<label class='pr" . ($v === $pk ? ' on' : '') . "'><input type='radio' name='$n' value='" . esc_attr($pk) . "' " . checked($v, $pk, false) . '>';
				echo $pk === 'custom' ? '<span class="sw3 cu">+</span>' : '<span class="sw3"><i style="background:' . esc_attr($pv[1]) . '"></i><i style="background:' . esc_attr($pv[2]) . '"></i><i style="background:' . esc_attr($pv[3]) . '"></i></span>';
				echo '<b>' . esc_html($pv[0]) . '</b></label>';
			}
			echo '</div>'; break;
		case 'code': echo "<textarea id='$id' name='$n' rows='6' class='code' spellcheck='false'>" . esc_textarea($v) . '</textarea>'; break;
		case 'color': case 'number': case 'url': case 'date': echo "<input type='" . ($f[1] === 'url' ? 'url' : $f[1]) . "' id='$id' name='$n' value='" . esc_attr($v) . "'>"; break;
		case 'image': case 'file':
			$u = incc_url($v, 'medium');
			echo "<div class='pick' data-t='{$f[1]}'><input type='hidden' id='$id' name='$n' value='" . esc_attr($v) . "'><div class='pv'>" . ($u ? ($f[1] === 'image' ? '<img src="' . esc_url($u) . '" alt="">' : '<a href="' . esc_url($u) . '" target="_blank">' . esc_html(basename($u)) . '</a>') : '') . "</div><button type='button' class='button ch'>Choose</button> <button type='button' class='button-link rm'>Remove</button></div>"; break;
		default: echo "<input type='text' id='$id' name='$n' value='" . esc_attr($v) . "'>";
	}
	if (!empty($f[2])) echo '<p class="description">' . esc_html($f[2]) . '</p>';
}
function incc_admin_head($title) {
	echo '<div class="wrap incc"><div class="incc-top"><div><h1>' . esc_html($title) . '</h1><p>' . esc_html(wp_get_theme(get_template())->get('Name')) . ' <span>v' . esc_html(INCC_VER) . '</span></p></div><a class="button" href="' . esc_url(home_url('/')) . '" target="_blank">View website</a></div><hr class="wp-header-end">';
}
function incc_settings_page() {
	$s = incc_schema(); $tab = sanitize_key($_GET['tab'] ?? 'general'); if (!isset($s[$tab])) $tab = 'general';
	incc_admin_head('Theme Options');
	if (!empty($_GET['saved'])) echo '<div class="notice notice-success is-dismissible"><p>Saved. The website is updated.</p></div>';
	echo '<div class="incc-layout"><nav class="tabs">';
	foreach ($s as $k => $t) echo '<a class="' . ($k === $tab ? 'on' : '') . '" href="' . esc_url(admin_url("admin.php?page=incc&tab=$k")) . '"><span class="dashicons dashicons-' . esc_attr($t[1]) . '"></span>' . esc_html($t[0]) . '</a>';
	echo '</nav><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="incc_save"><input type="hidden" name="tab" value="' . esc_attr($tab) . '">';
	wp_nonce_field("incc_$tab");
	echo '<div class="card2"><h2>' . esc_html($s[$tab][0]) . '</h2>';
	foreach ($s[$tab][2] as $k => $f) { echo '<div class="r"><label for="f_' . esc_attr($k) . '">' . esc_html($f[0]) . '</label><div>'; incc_field($k, $f, incc($k), "m[$k]"); echo '</div></div>'; }
	echo '</div><p class="bar"><button class="button button-primary button-hero">Save changes</button></p></form></div></div>';
}

/** Settings import / export as a small JSON file. */
function incc_io_page() {
	incc_admin_head('Import / Export');
	if (!empty($_GET['done'])) echo '<div class="notice notice-success"><p>Settings imported.</p></div>';
	if (!empty($_GET['err'])) echo '<div class="notice notice-error"><p>That file is not a settings file from this theme.</p></div>';
	echo '<div class="card2"><h2>Export</h2><p>Download all Theme Options as a file, to keep a copy or move them to another website.</p><p><a class="button button-primary" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=incc_export'), 'incc_io')) . '">Download settings</a></p></div>';
	echo '<div class="card2"><h2>Import</h2><form method="post" enctype="multipart/form-data" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="incc_import">'; wp_nonce_field('incc_io');
	echo '<p><input type="file" name="f" accept=".json" required></p><p><button class="button button-primary">Import settings</button></p><p class="description">Replaces the current Theme Options. Pages and lists are not changed.</p></form></div></div>';
}
add_action('admin_post_incc_export', function () {
	check_admin_referer('incc_io'); if (!current_user_can('manage_options')) wp_die('Not allowed.');
	nocache_headers(); header('Content-Type: application/json'); header('Content-Disposition: attachment; filename=theme-options-' . gmdate('Y-m-d') . '.json');
	echo wp_json_encode(['theme' => 'innovative-nextgen-corporate', 'version' => INCC_VER, 'options' => get_option('incc', [])], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); exit;
});
add_action('admin_post_incc_import', function () {
	check_admin_referer('incc_io'); if (!current_user_can('manage_options')) wp_die('Not allowed.');
	$j = json_decode((string) @file_get_contents($_FILES['f']['tmp_name'] ?? ''), true);
	if (!is_array($j) || ($j['theme'] ?? '') !== 'innovative-nextgen-corporate' || !is_array($j['options'] ?? null)) { wp_safe_redirect(admin_url('admin.php?page=incc-io&err=1')); exit; }
	$o = []; $types = []; foreach (incc_schema() as $t) foreach ($t[2] as $k => $f) $types[$k] = $f[1] === 'preset' ? 'text' : $f[1];
	foreach ($j['options'] as $k => $v) if (isset($types[$k]) && is_string($v)) $o[$k] = incc_clean($types[$k], wp_slash($v));
	update_option('incc', $o); do_action('incc_saved', 'import');
	wp_safe_redirect(admin_url('admin.php?page=incc-io&done=1')); exit;
});

add_action('admin_enqueue_scripts', function ($h) {
	$sc = get_current_screen();
	if (strpos($h, 'incc') === false && !isset(incc_types()[$sc->post_type ?? '']) && !in_array($sc->post_type ?? '', ['page', 'post'], true) && ($sc->taxonomy ?? '') === '') return;
	wp_enqueue_media();
	$u = get_template_directory_uri(); $d = get_template_directory();
	wp_enqueue_style('incc-admin', "$u/assets/css/admin.css", [], filemtime("$d/assets/css/admin.css"));
	wp_enqueue_script('incc-admin', "$u/assets/js/admin.js", ['jquery', 'jquery-ui-sortable'], filemtime("$d/assets/js/admin.js"), true);
	wp_localize_script('incc-admin', 'INCCA', ['nonce' => wp_create_nonce('incc_order')]);
});
// "Theme Options" in the black bar on the website.
add_action('admin_bar_menu', function ($b) {
	if (is_admin() || !current_user_can('edit_pages')) return;
	$b->add_node(['id' => 'incc', 'title' => '⚙ Theme Options', 'href' => admin_url('admin.php?page=incc')]);
	foreach (incc_schema() as $k => $t) $b->add_node(['parent' => 'incc', 'id' => "incc-$k", 'title' => $t[0], 'href' => admin_url("admin.php?page=incc&tab=$k")]);
}, 35);
function incc_pen($url) { return current_user_can('edit_pages') ? '<a class="pen" href="' . esc_url($url) . '" title="Edit">✎ Edit</a>' : ''; }
function incc_pen_type($t) { return incc_pen(admin_url("edit.php?post_type=$t")); }
function incc_pen_tab($tab) { return incc_pen(admin_url("admin.php?page=incc&tab=$tab")); }
