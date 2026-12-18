<?php
defined('ABSPATH') || exit;
/** Own light counter. One row per visitor per day, the visitor's address is stored only as a one-way code. */
function incc_counter_table() { global $wpdb; return $wpdb->prefix . 'incc_visits'; }
function incc_counter_install() {
	global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta('CREATE TABLE ' . incc_counter_table() . " (
 day date NOT NULL,
 who char(32) NOT NULL,
 hits int unsigned NOT NULL DEFAULT 1,
 seen int unsigned NOT NULL,
 PRIMARY KEY  (day,who),
 KEY seen (seen)
) " . $wpdb->get_charset_collate() . ';');
	update_option('incc_counter_v', 1);
}
add_action('after_switch_theme', 'incc_counter_install');
add_action('admin_init', function () { if (!get_option('incc_counter_v')) incc_counter_install(); });
add_action('rest_api_init', function () {
	register_rest_route('incc/v1', '/visit', ['methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => function ($r) {
		global $wpdb; $t = incc_counter_table(); $day = wp_date('Y-m-d'); $now = time();
		$ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
		if ($ua && !preg_match('/bot|crawl|spider|slurp|preview|monitor|headless/i', $ua)) {
			$who = md5(wp_salt('nonce') . ($_SERVER['REMOTE_ADDR'] ?? '') . $ua);
			$n = $wpdb->query($wpdb->prepare("UPDATE $t SET hits=hits+1, seen=%d WHERE day=%s AND who=%s", $now, $day, $who));
			if (!$n && $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $t (day,who,hits,seen) VALUES (%s,%s,1,%d)", $day, $who, $now))) update_option('incc_visits', 1 + (int) get_option('incc_visits', 0), false);
			if (wp_rand(1, 500) === 1) $wpdb->query($wpdb->prepare("DELETE FROM $t WHERE day < %s", wp_date('Y-m-d', $now - 40 * DAY_IN_SECONDS)));
		}
		$x = rest_ensure_response(incc_counts()); $x->header('Cache-Control', 'no-store'); return $x;
	}]);
});
function incc_counts() {
	global $wpdb; $t = incc_counter_table(); $day = wp_date('Y-m-d');
	$r = get_option('incc_counter_v') ? $wpdb->get_row($wpdb->prepare("SELECT COUNT(*) v, COALESCE(SUM(hits),0) h FROM $t WHERE day=%s", $day)) : null;
	return ['total' => (int) incc('cnt_start') + (int) get_option('incc_visits', 0), 'today' => (int) ($r->v ?? 0), 'hits' => (int) ($r->h ?? 0), 'online' => $r ? (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE seen > %d", time() - 300)) : 0];
}
