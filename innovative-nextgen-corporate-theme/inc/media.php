<?php
defined('ABSPATH') || exit;
/** Finds a page by its address name. Media files with the same name are left out. */
function incc_page($slug) { $p = get_posts(['post_type' => 'page', 'name' => $slug, 'post_status' => ['publish', 'draft', 'private'], 'numberposts' => 1]); return $p[0] ?? null; }
/** A picture or file value is an attachment id, a path inside uploads, or a full address. */
function incc_media($v) {
	static $c = [];
	if (!$v) return 0;
	if (is_numeric($v)) return (int) $v;
	if (isset($c[$v])) return $c[$v];
	global $wpdb;
	$p = preg_replace('#^.*/wp-content/uploads/#', '', $v);
	$id = (int) $wpdb->get_var($wpdb->prepare("SELECT post_id FROM $wpdb->postmeta WHERE meta_key='_incc_src' AND meta_value=%s LIMIT 1", $p));
	return $id ? ($c[$v] = $id) : 0; // a miss is not kept: the file may be added a moment later
}
function incc_url($v, $size = 'full') {
	$id = incc_media($v);
	if ($id) return (string) (wp_attachment_is_image($id) ? wp_get_attachment_image_url($id, $size) : wp_get_attachment_url($id));
	if (!$v || is_numeric($v)) return '';
	return preg_match('#^https?://#', $v) ? $v : content_url('uploads/' . ltrim($v, '/'));
}
function incc_img($v, $size = 'large', $attr = []) {
	$id = incc_media($v);
	$attr += ['loading' => 'lazy', 'decoding' => 'async'];
	if ($id) return wp_get_attachment_image($id, $size, false, $attr);
	$u = incc_url($v);
	if (!$u) return '';
	$h = '<img src="' . esc_url($u) . '"';
	foreach ($attr + ['alt' => ''] as $k => $x) $h .= " $k=\"" . esc_attr($x) . '"';
	return "$h>";
}
