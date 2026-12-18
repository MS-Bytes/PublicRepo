<?php
defined('ABSPATH') || exit;
/**
 * License key and automatic updates from innovativenextgen.com.
 * The server side is the "INC License Server" plugin on innovativenextgen.com.
 */
if (!defined('INCC_ITEM')) define('INCC_ITEM', 'innovative-nextgen-corporate');
function incc_api($path) { return trailingslashit(apply_filters('incc_license_api', 'https://innovativenextgen.com/wp-json/inc-license/v1')) . $path; }
function incc_lic() { return (array) get_option('incc_license', []) + ['key' => '', 'status' => '', 'expires' => '', 'msg' => '', 'checked' => 0]; }
function incc_lic_ok() { $l = incc_lic(); return $l['status'] === 'valid'; }
function incc_site() { return preg_replace('#^https?://(www\.)?#', '', untrailingslashit(home_url())); }

function incc_lic_call($what, $key) {
	$r = wp_remote_post(incc_api($what), ['timeout' => 15, 'body' => ['key' => $key, 'item' => INCC_ITEM, 'site' => incc_site(), 'version' => INCC_VER]]);
	if (is_wp_error($r)) return ['ok' => false, 'msg' => 'Could not reach innovativenextgen.com: ' . $r->get_error_message()];
	$d = json_decode(wp_remote_retrieve_body($r), true);
	return is_array($d) ? $d : ['ok' => false, 'msg' => 'Unexpected answer from the license server (HTTP ' . wp_remote_retrieve_response_code($r) . ').'];
}

add_action('admin_menu', function () { add_submenu_page('incc', 'License & Updates', 'License & Updates', 'manage_options', 'incc-license', 'incc_license_page'); }, 20);
function incc_license_page() {
	$l = incc_lic(); incc_admin_head('License & Updates');
	$st = ['valid' => ['Active', '#00a32a'], 'expired' => ['Expired', '#d63638'], 'invalid' => ['Not valid', '#d63638'], 'limit' => ['Site limit reached', '#d63638'], '' => ['Not activated', '#646970']][$l['status']] ?? ['Not activated', '#646970'];
	if (isset($_GET['m'])) echo '<div class="notice notice-info"><p>' . esc_html($l['msg']) . '</p></div>';
	echo '<div class="card2"><h2>Your license</h2><p>Enter the license key from your purchase email. An active license gives you one-click theme updates in <strong>Dashboard → Updates</strong> and support.</p>';
	echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="incc_license">' . wp_nonce_field('incc_license', '_wpnonce', true, false);
	echo '<div class="r"><label for="lk">License key</label><div><input id="lk" name="key" type="text" class="regular-text code" value="' . esc_attr($l['key'] ? substr($l['key'], 0, 6) . str_repeat('•', max(0, strlen($l['key']) - 10)) . substr($l['key'], -4) : '') . '"' . ($l['status'] === 'valid' ? ' readonly' : '') . ' placeholder="INC-XXXX-XXXX-XXXX-XXXX"></div></div>';
	echo '<div class="r"><label>Status</label><div><strong style="color:' . $st[1] . '">' . $st[0] . '</strong>' . ($l['expires'] ? ' &nbsp; Updates until ' . esc_html(date_i18n(get_option('date_format'), strtotime($l['expires']))) : '') . '<p class="description">This website: ' . esc_html(incc_site()) . ' · Theme version ' . esc_html(INCC_VER) . '</p></div></div>';
	echo '<p>' . ($l['status'] === 'valid' ? '<button class="button" name="do" value="deactivate">Deactivate on this website</button> <button class="button" name="do" value="check">Check for updates now</button>' : '<button class="button button-primary" name="do" value="activate">Activate</button>') . '</p></form></div>';
	echo '<div class="card2"><h2>Moving to a new domain?</h2><p>Deactivate here first, then activate on the new website. Your key can also be managed from your account on <a href="https://innovativenextgen.com/my-account/" target="_blank" rel="noopener">innovativenextgen.com</a>.</p></div></div>';
}
add_action('admin_post_incc_license', function () {
	if (!current_user_can('manage_options')) wp_die('Not allowed.'); check_admin_referer('incc_license');
	$l = incc_lic(); $do = sanitize_key($_POST['do'] ?? '');
	if ($do === 'activate') {
		$raw = (string) wp_unslash($_POST['key'] ?? ''); $key = strpos($raw, '•') !== false ? $l['key'] : strtoupper(preg_replace('/[^A-Za-z0-9-]/', '', $raw));
		if (!$key) { $l['msg'] = 'Please enter your license key.'; }
		else { $d = incc_lic_call('activate', $key); $l = ['key' => $key, 'status' => !empty($d['ok']) ? 'valid' : ($d['status'] ?? ''), 'expires' => $d['expires'] ?? '', 'msg' => $d['msg'] ?? (!empty($d['ok']) ? 'License activated.' : 'The key could not be activated.'), 'checked' => time()]; if (empty($d['ok']) && empty($d['status'])) $l['key'] = ''; }
	} elseif ($do === 'deactivate') {
		$d = incc_lic_call('deactivate', $l['key']); $l = ['key' => '', 'status' => '', 'expires' => '', 'msg' => $d['msg'] ?? 'License removed from this website.', 'checked' => time()];
	} elseif ($do === 'check') {
		delete_transient('incc_upd'); delete_site_transient('update_themes'); wp_update_themes(); $u = get_transient('incc_upd');
		$l['msg'] = !empty($u['version']) && version_compare($u['version'], INCC_VER, '>') ? 'Version ' . $u['version'] . ' is available. Go to Dashboard → Updates.' : 'You have the latest version.';
	}
	update_option('incc_license', $l, false); delete_transient('incc_upd');
	wp_safe_redirect(admin_url('admin.php?page=incc-license&m=1')); exit;
});

/* Updates: WordPress asks for theme updates, we answer from innovativenextgen.com */
function incc_update_info() {
	$c = get_transient('incc_upd'); if (is_array($c)) return $c;
	$l = incc_lic(); $c = ['version' => ''];
	if ($l['key'] && $l['status'] === 'valid') {
		$r = wp_remote_post(incc_api('check'), ['timeout' => 10, 'body' => ['key' => $l['key'], 'item' => INCC_ITEM, 'site' => incc_site(), 'version' => INCC_VER]]);
		$d = is_wp_error($r) ? null : json_decode(wp_remote_retrieve_body($r), true);
		if (is_array($d)) {
			$c = ['version' => (string) ($d['version'] ?? ''), 'package' => (string) ($d['package'] ?? ''), 'url' => (string) ($d['url'] ?? 'https://innovativenextgen.com/')];
			if (!empty($d['status']) && $d['status'] !== 'valid') { $l['status'] = $d['status']; $l['expires'] = $d['expires'] ?? $l['expires']; update_option('incc_license', $l, false); }
		}
	}
	set_transient('incc_upd', $c, 12 * HOUR_IN_SECONDS);
	return $c;
}
add_filter('pre_set_site_transient_update_themes', function ($t) {
	if (!is_object($t)) return $t;
	$u = incc_update_info(); $slug = get_template();
	if (!empty($u['version']) && !empty($u['package']) && version_compare($u['version'], INCC_VER, '>')) $t->response[$slug] = ['theme' => $slug, 'new_version' => $u['version'], 'url' => $u['url'], 'package' => $u['package'], 'requires' => '6.4', 'requires_php' => '7.4'];
	else unset($t->response[$slug]);
	return $t;
});
add_action('admin_notices', function () {
	if (!current_user_can('manage_options') || incc_lic_ok() || get_user_meta(get_current_user_id(), 'incc_lic_hide', true) || (($_GET['page'] ?? '') === 'incc-license')) return;
	$l = incc_lic();
	echo '<div class="notice notice-warning"><p><strong>Innovative NextGen – Corporate:</strong> ' . ($l['status'] === 'expired' ? 'your license has expired. Renew it to keep getting updates.' : 'activate your license to get automatic updates and support.') . ' <a class="button button-small button-primary" href="' . esc_url(admin_url('admin.php?page=incc-license')) . '">' . ($l['status'] === 'expired' ? 'Renew' : 'Activate') . '</a> <a href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=incc_lic_hide'), 'incc_lic_hide')) . '">Hide</a></p></div>';
});
add_action('admin_post_incc_lic_hide', function () { check_admin_referer('incc_lic_hide'); update_user_meta(get_current_user_id(), 'incc_lic_hide', 1); wp_safe_redirect(wp_get_referer() ?: admin_url()); exit; });
