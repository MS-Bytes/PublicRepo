<?php
defined('ABSPATH') || exit;
function incc_h($text, $tag = 'h2', $c = '') { return $text === '' ? '' : "<$tag class=\"ttl $c\">" . esc_html($text) . "</$tag>"; }
function incc_p($t, $c = '') { $o = ''; foreach (preg_split('/\n\s*\n/', trim((string) $t)) as $x) if ($x !== '') $o .= '<p' . ($c ? " class=\"$c\"" : '') . '>' . nl2br(esc_html($x)) . '</p>'; return $o; }
/** Phone numbers and emails inside plain text become links. */
function incc_link($t) {
	$t = esc_html($t);
	$t = preg_replace_callback('/[\w.+-]+@[\w-]+(\.[\w-]+)+/', fn($m) => '<a href="mailto:' . $m[0] . '">' . $m[0] . '</a>', $t);
	return preg_replace_callback('/(?<![\w@.\/:-])(\+?\d{1,3}[\s.-]?)?(\(\d{2,4}\)|\d{2,4})[\s.-]\d{3,4}[\s.-]?\d{3,4}(?![\d-])/', fn($m) => '<a dir="ltr" href="tel:' . preg_replace('/[^\d+]/', '', $m[0]) . '">' . $m[0] . '</a>', $t);
}
/** Registration numbers keep their order in right-to-left languages and are never translated. */
function incc_num($t) { return preg_replace('/\d[\d-]{4,}\d/', '<bdi dir="ltr" class="notranslate num">$0</bdi>', esc_html($t)); }
function incc_btn($text, $url, $c = '') { if (!$text || !$url) return ''; $ext = preg_match('/\.(pdf|jpe?g|png|webp)$/i', $url) || strpos($url, home_url()) !== 0; return '<a class="btn ' . $c . '" href="' . esc_url($url) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '') . '>' . esc_html($text) . '</a>'; }
function incc_ic($n) {
	$p = ['clock' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 2a8 8 0 1 1 0 16 8 8 0 0 1 0-16zm-1 3v6l5 3 1-1.700-4-2.400V7z', 'check' => 'M9 16.200L4.800 12l-1.400 1.400L9 19 21 7l-1.400-1.400z', 'instagram' => 'M7.500 2h9A5.500 5.500 0 0 1 22 7.500v9a5.500 5.500 0 0 1-5.500 5.500h-9A5.500 5.500 0 0 1 2 16.500v-9A5.500 5.500 0 0 1 7.500 2zm0 2A3.500 3.500 0 0 0 4 7.500v9A3.500 3.500 0 0 0 7.500 20h9a3.500 3.500 0 0 0 3.500-3.500v-9A3.500 3.500 0 0 0 16.500 4zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.300-3.300a1.200 1.200 0 1 1 0 2.400 1.200 1.200 0 0 1 0-2.400z', 'cal' => 'M7 2v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2zM5 9h14v11H5z', 'users' => 'M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm8 0a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM1 20c0-3.300 3.600-6 8-6s8 2.700 8 6v1H1zm17.500-5.800C21 14.700 23 16.500 23 19v2h-4v-1c0-2.200-.6-4.100-2-5.500.5-.1 1-.3 1.500-.3z', 'bars' => 'M4 13h3v8H4zm6.500-5h3v13h-3zM17 3h3v18h-3z', 'eye' => 'M12 5C6.500 5 2.700 9.200 1.500 12c1.200 2.800 5 7 10.500 7s9.300-4.200 10.500-7C21.300 9.200 17.500 5 12 5zm0 11.500A4.500 4.500 0 1 1 12 7.500a4.500 4.500 0 0 1 0 9zm0-2.200a2.300 2.300 0 1 0 0-4.600 2.300 2.300 0 0 0 0 4.600z', 'send' => 'M2 12.600 22 2l-3.600 19-6.200-4.300L9 21v-6.500L18 6 6.800 13.900z', 'globe' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm7 6h-3a15 15 0 0 0-1.300-3.400A8 8 0 0 1 19 8zm-7-4c.8 1.200 1.500 2.500 1.900 4h-3.800c.4-1.500 1.100-2.800 1.900-4zM4.300 14a8 8 0 0 1 0-4h3.400a17 17 0 0 0 0 4zM5 16h3c.3 1.200.7 2.400 1.300 3.400A8 8 0 0 1 5 16zm3-8H5a8 8 0 0 1 4.300-3.400C8.700 5.600 8.300 6.800 8 8zm4 12c-.8-1.200-1.500-2.500-1.900-4h3.800c-.4 1.500-1.100 2.800-1.900 4zm2.300-6H9.700a15 15 0 0 1 0-4h4.600a15 15 0 0 1 0 4zm.4 5.400c.6-1 1-2.200 1.300-3.400h3a8 8 0 0 1-4.300 3.400zm1.600-5.400a17 17 0 0 0 0-4h3.400a8 8 0 0 1 0 4z', 'pdf' => 'M6 2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm7 1.500V9h5.500zM8 13h8v1.600H8zm0 3.400h8V18H8z', 'down' => 'M11 3h2v10l3.500-3.500 1.400 1.400L12 16.800l-5.900-5.900 1.400-1.400L11 13zM4 19h16v2H4z', 'search' => 'M10 2a8 8 0 1 0 4.900 14.300l5.400 5.400 1.400-1.400-5.400-5.400A8 8 0 0 0 10 2zm0 2a6 6 0 1 1 0 12 6 6 0 0 1 0-12z', 'arrow' => 'M13 5l7 7-7 7-1.400-1.400L16.200 13H4v-2h12.200l-4.600-4.600z', 'up' => 'M12 7l7 7-1.500 1.500L12 10l-5.500 5.500L5 14z', 'pin' => 'M12 2a7 7 0 0 0-7 7c0 5.200 7 13 7 13s7-7.800 7-13a7 7 0 0 0-7-7zm0 9.500a2.500 2.500 0 1 1 0-5 2.500 2.500 0 0 1 0 5z', 'phone' => 'M6.600 10.800a15 15 0 0 0 6.600 6.600l2.200-2.200c.3-.3.7-.4 1-.2 1.100.4 2.300.6 3.600.6.600 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.500c.6 0 1 .4 1 1 0 1.200.2 2.500.6 3.600.1.300 0 .7-.2 1z', 'mail' => 'M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm9 8.300L4 7.400V17h16V7.400z',
		'facebook' => 'M14 8h3V4h-3c-3 0-5 2-5 5v2H7v4h2v7h4v-7h3l1-4h-4V9c0-.6.4-1 1-1z', 'twitter' => 'M23 5.100c-.8.4-1.700.600-2.600.700a4.500 4.500 0 0 0 2-2.500c-.9.500-1.900.900-2.900 1.100a4.500 4.500 0 0 0-7.700 4.100A12.800 12.800 0 0 1 2.500 3.800a4.500 4.500 0 0 0 1.400 6 4.500 4.500 0 0 1-2-.6 4.500 4.500 0 0 0 3.600 4.500c-.7.200-1.400.200-2 .1a4.500 4.500 0 0 0 4.200 3.100A9 9 0 0 1 1 18.800a12.800 12.800 0 0 0 6.900 2c8.300 0 12.900-6.900 12.900-12.800v-.6c.9-.6 1.600-1.400 2.200-2.300z', 'linkedin' => 'M4 9h4v12H4zM6 3a2.300 2.300 0 1 1 0 4.600A2.300 2.300 0 0 1 6 3zm4 6h4v1.700c.6-1 1.900-2 3.900-2 4 0 4.700 2.600 4.700 6V21h-4v-5.600c0-1.300 0-3-1.900-3s-2.200 1.500-2.200 3V21H10z', 'youtube' => 'M22 8s-.2-1.500-.8-2.100c-.8-.8-1.700-.8-2.100-.9C16.200 4.800 12 4.800 12 4.800s-4.200 0-7.100.2c-.4.1-1.300.1-2.100.9C2.200 6.500 2 8 2 8s-.2 1.700-.2 3.500v1.600c0 1.700.2 3.400.2 3.400s.2 1.500.8 2.100c.8.8 1.800.8 2.300.9 1.600.2 6.900.2 6.900.2s4.200 0 7.100-.2c.4-.1 1.300-.1 2.100-.9.600-.6.8-2.100.8-2.100s.2-1.700.2-3.400v-1.600C22.200 9.700 22 8 22 8zM9.900 14.900V9.100l5.600 2.900z'];
	return '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="' . $p[$n] . '"/></svg>';
}
function incc_mask($m, $bg = '#f5f5f5', $top = false) {
	static $i = 0; $i++; $t = $top ? ' top' : '';
	if ($m === 'mask7') return "<div class=\"mask m7$t\"><div class=\"b\" style=\"background:$bg\"></div></div>";
	$f = "<filter id=\"mf$i\" x=\"-50%\" y=\"-50%\" width=\"200%\" height=\"200%\"><feDropShadow dx=\"0\" dy=\"-2\" stdDeviation=\"2\" flood-opacity=\".4\"/></filter>";
	if ($m === 'mask6') return "<div class=\"mask m6$t\"><svg width=\"2700\" height=\"57\" viewBox=\"0 0 2700 57\" aria-hidden=\"true\">$f<g transform=\"translate(-1 10)\"><path d=\"M0 18.5L1 47H392L1577 35 392 17z\"/><path d=\"M2701 .3V47.2L2312 47H391L2312 0z\" class=\"b\" fill=\"$bg\" filter=\"url(#mf$i)\"/><path class=\"r\" d=\"M2702 3V19H2312L1127 33 2312 3z\"/></g></svg></div>";
	if ($m === 'mask5') return "<div class=\"mask m5$t\"><svg width=\"2700\" height=\"64\" viewBox=\"0 0 2700 64\" aria-hidden=\"true\"><path d=\"M1892 0L2119 45H2701V64H0V45H909z\" class=\"b\" fill=\"$bg\"/><path class=\"r\" d=\"M2216 45L2093 55 1882 6 995 62 966 42 1892 0 2118 45z\"/></svg></div>";
	return '';
}
function incc_rgba($h, $a) { $h = ltrim($h ?: '#000000', '#'); if (strlen($h) === 3) $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2]; return 'rgba(' . implode(',', array_map('hexdec', str_split($h, 2))) . ',' . round($a / 100, 2) . ')'; }
function incc_banner_html($id, $title) {
	$b = incc_banner($id); if (!$b['show']) return '';
	$col = $b['color'] ?: incc_colors()['sec']; $u = incc_url($b['image'], 'incc_wide') ?: incc_url($b['image'], 'large');
	$o = '<div class="sub' . ($u ? '' : ' plain') . ($b['title'] ? ' named' : '') . '" style="--h:' . (int) $b['height'] . 'px;background-color:' . esc_attr($col) . '">';
	if ($u) $o .= incc_img($b['image'], 'full', ['loading' => 'eager', 'fetchpriority' => 'high', 'class' => 'bg', 'alt' => '', 'sizes' => '100vw']) . '<div class="ov" style="background:linear-gradient(to right,' . incc_rgba($col, $b['opacity']) . ',' . incc_rgba($b['color2'] ?: $col, max(0, $b['opacity'] - 25)) . ')"></div>';
	if ($b['title']) { $tag = !$id || strpos((string) get_post_field('post_content', $id), '<h1') === false ? 'h1' : 'p'; $o .= '<div class="container"><' . $tag . ' class="pn">' . esc_html($title) . '</' . $tag . '>' . ($id ? incc_crumbs($id) : '') . '</div>'; }
	return $o . incc_mask($b['shape'], 'var(--bg)') . '</div>';
}
/** Breadcrumbs under the page name in the banner. */
function incc_crumbs($id) {
	$c = ['<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'inc-corporate') . '</a>']; foreach (array_reverse(get_post_ancestors($id)) as $a) $c[] = '<a href="' . esc_url(get_permalink($a)) . '">' . esc_html(get_the_title($a)) . '</a>';
	$c[] = '<span aria-current="page">' . esc_html(get_the_title($id)) . '</span>';
	return '<nav class="crumbs" aria-label="' . esc_attr__('Breadcrumb', 'inc-corporate') . '">' . implode('<i>/</i>', $c) . '</nav>';
}
/** A table that turns into cards on phones. */
function incc_table($head, $rows) {
	$o = '<div class="dtw"><table class="dt"><thead><tr>'; foreach ($head as $h) $o .= '<th scope="col">' . esc_html($h) . '</th>'; $o .= '</tr></thead><tbody>';
	foreach ($rows as $r) { $o .= '<tr>'; foreach ($r as $k => $c) $o .= '<td data-l="' . esc_attr($head[$k]) . '"' . ($c === '' ? ' class="nil"' : '') . '><span>' . (stripos($head[$k], 'tele') === 0 ? incc_link($c) : esc_html($c)) . '</span></td>'; $o .= '</tr>'; }
	return $o . '</tbody></table></div>';
}

/** Languages for the header switcher: code, name, short letters and flag picture. */
function incc_langs() {
	$o = []; $map = ['en' => 'EN', 'ur' => 'PK', 'ar' => 'AR', 'fr' => 'FR', 'es' => 'ES', 'de' => 'DE', 'tr' => 'TR'];
	foreach (incc_lines('tr_langs') as $l) {
		$p = array_map('trim', explode('|', $l)); $c = strtolower($p[0] ?? '');
		if (!preg_match('/^[a-z]{2,3}(-[a-z]{2,4})?$/', $c)) continue;
		$f = '/assets/flags/' . $c . '.svg';
		$o[] = ['c' => $c, 'n' => ($p[1] ?? '') ?: strtoupper($c), 's' => strtoupper(($p[2] ?? '') ?: ($map[$c] ?? $c)), 'f' => file_exists(get_template_directory() . $f) ? get_template_directory_uri() . $f : ''];
	}
	return $o;
}
function incc_lang_badge($l) {
	return incc('tr_style') === 'code' || !$l['f'] ? '<b class="lc">' . esc_html($l['s']) . '</b>' : '<img class="lf" src="' . esc_url($l['f']) . '" width="24" height="16" alt="">';
}
