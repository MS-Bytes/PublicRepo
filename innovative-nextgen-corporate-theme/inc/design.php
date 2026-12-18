<?php
defined('ABSPATH') || exit;
function incc_hex_rgb($h) { $h = ltrim((string) $h, '#'); if (strlen($h) === 3) $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2]; return implode(',', array_map('hexdec', str_split(str_pad($h, 6, '0'), 2))); }
/** Mixes a colour with black (negative) or white (positive) by $p percent. */
function incc_shade($h, $p) { $c = explode(',', incc_hex_rgb($h)); $t = $p < 0 ? 0 : 255; $p = abs($p) / 100; return sprintf('#%02x%02x%02x', ...array_map(fn($x) => (int) round($x + ($t - $x) * $p), $c)); }

/** The design settings become CSS variables, so every part of the theme follows them. */
function incc_design_css() {
	$c = incc_colors(); $f = incc_fonts(); $u = get_template_directory_uri() . '/assets/fonts/';
	$hf = isset($f[incc('font_head')]) ? incc('font_head') : 'montserrat'; $bf = isset($f[incc('font_body')]) ? incc('font_body') : 'open-sans';
	$css = '';
	foreach (array_unique([$hf, $bf]) as $k) foreach ([300, 400, 500, 600, 700] as $w) if (file_exists(get_template_directory() . "/assets/fonts/$k-latin-$w-normal.woff2")) $css .= '@font-face{font-family:"' . $f[$k] . '";src:url(' . esc_url("$u$k-latin-$w-normal.woff2") . ') format("woff2");font-weight:' . $w . ';font-style:normal;font-display:swap}';
	$r = ['0' => 0, '1' => 1, '2' => 2, '3' => 3.4][incc('radius')] ?? 1;
	$css .= ':root{--pri:' . $c['pri'] . ';--pri-rgb:' . incc_hex_rgb($c['pri']) . ';--pri-d:' . incc_shade($c['pri'], -15) . ';--sec:' . $c['sec'] . ';--sec-l:' . incc_shade($c['sec'], 22) . ';--dk:' . $c['dark'] . ';--dk2:' . incc_shade($c['dark'], 8) . ';--dk3:' . incc_shade($c['dark'], 14)
		. ';--head:"' . $f[$hf] . '",Helvetica,Arial,sans-serif;--body:"' . $f[$bf] . '",Helvetica,Arial,sans-serif;--rad:' . $r . ';--wrap:' . (preg_match('/^\d{3,4}px$/', incc('width')) ? (int) incc('width') + 30 . 'px' : '1170px') . '}';
	$css .= 'body{font-size:' . (int) (incc('base_size') ?: 16) . 'px}';
	return $css;
}
add_action('wp_head', function () { echo '<style id="incc-design">' . incc_design_css() . "</style>\n"; }, 20);
add_action('wp_head', function () {
	$u = get_template_directory_uri() . '/assets/fonts/';
	foreach (array_unique([incc('font_head') ?: 'montserrat', incc('font_body') ?: 'open-sans']) as $k) if (file_exists(get_template_directory() . "/assets/fonts/$k-latin-400-normal.woff2")) echo '<link rel="preload" href="' . esc_url("$u$k-latin-400-normal.woff2") . '" as="font" type="font/woff2" crossorigin>' . "\n";
}, 3);
add_filter('body_class', function ($c) {
	$c[] = 'hl-' . (incc('hdr_layout') ?: 'classic'); $c[] = 'hs-' . (incc('hdr_style') ?: 'over'); $c[] = 'fl-' . (incc('ftr_layout') ?: 'bar'); $c[] = 'bt-' . (incc('btn_style') ?: 'solid');
	if (!incc('hdr_sticky')) $c[] = 'no-sticky';
	if (!incc('anim')) $c[] = 'no-anim';
	return $c;
});
/** Light / dark: the visitor's own choice wins, otherwise the default from Theme Options. Runs before the page paints. */
function incc_mode_script() {
	$d = incc('mode_default') ?: 'light';
	return "<script>document.documentElement.classList.add('js');try{var m=localStorage.mt||'';if(m==='d'||(!m&&(" . ($d === 'dark' ? 'true' : ($d === 'auto' ? "matchMedia('(prefers-color-scheme:dark)').matches" : 'false')) . ")))document.documentElement.classList.add('dark')}catch(e){}</script>";
}
// The editor shows the same fonts and colours as the website.
add_filter('block_editor_settings_all', function ($s) { $s['styles'][] = ['css' => incc_design_css()]; return $s; });
add_action('after_setup_theme', function () {
	$c = function_exists('incc_colors') ? incc_colors() : ['pri' => '#1d6fe0', 'sec' => '#0f2a4a', 'dark' => '#0d1420'];
	add_theme_support('editor-color-palette', [
		['name' => 'Primary', 'slug' => 'primary', 'color' => $c['pri']], ['name' => 'Secondary', 'slug' => 'secondary', 'color' => $c['sec']], ['name' => 'Dark', 'slug' => 'dark', 'color' => $c['dark']],
		['name' => 'Light grey', 'slug' => 'light', 'color' => '#f5f5f5'], ['name' => 'White', 'slug' => 'white', 'color' => '#ffffff'], ['name' => 'Text', 'slug' => 'text', 'color' => '#2b2b2b'],
	]);
}, 20);
