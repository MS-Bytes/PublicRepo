<?php
defined('ABSPATH') || exit;
/** The search box looks through the real text of every page, lists shown on them included. */
function incc_index() {
	$x = get_transient('incc_index'); if (is_array($x)) return $x;
	$x = []; $u = wp_get_current_user(); wp_set_current_user(0);
	foreach (get_posts(['post_type' => ['page', 'post'], 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'menu_order', 'order' => 'ASC']) as $p) {
		$h = do_blocks($p->post_content);
		$h = preg_replace(['#<(script|style|svg).*?</\1>#s', '/<[^>]+>/', '/\s+/u'], [' ', ' ', ' '], $h);
		$x[] = ['t' => $p->post_title, 'u' => get_permalink($p), 'c' => trim(html_entity_decode($h, ENT_QUOTES, 'UTF-8'))];
	}
	wp_set_current_user($u->ID); set_transient('incc_index', $x, DAY_IN_SECONDS); return $x;
}
foreach (['save_post', 'incc_saved', 'trashed_post', 'deleted_post', 'edited_term'] as $h) add_action($h, fn() => delete_transient('incc_index'));
function incc_search($q) {
	$q = trim(mb_substr($q, 0, 80)); $o = []; if (mb_strlen($q) < 2) return $o;
	foreach (incc_index() as $p) {
		$n = mb_substr_count(mb_strtolower($p['c']), mb_strtolower($q)); $t = mb_stripos($p['t'], $q) !== false; if (!$n && !$t) continue;
		$i = mb_stripos($p['c'], $q); $s = max(0, (int) $i - 70); $e = ($s ? '… ' : '') . mb_substr($p['c'], $s, 220) . ' …';
		$o[] = ['t' => $p['t'], 'u' => $p['u'], 'n' => $n + ($t ? 100 : 0), 'e' => preg_replace('/(' . preg_quote(esc_html($q), '/') . ')(?![^<]*>)/iu', '<mark>$1</mark>', incc_num($e))];
	}
	usort($o, fn($a, $b) => $b['n'] <=> $a['n']); return $o;
}
