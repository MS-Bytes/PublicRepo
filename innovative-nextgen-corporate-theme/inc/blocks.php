<?php
defined('ABSPATH') || exit;
/**
 * Theme blocks. Each shows a list that is managed in the left admin menu, so pages stay easy to edit.
 * name => [title, icon, attributes [key => [type, default, label, control, choices]], render]
 */
function incc_blocks() {
	$terms = fn($tax) => ['' => 'All'] + wp_list_pluck(get_terms(['taxonomy' => $tax, 'hide_empty' => false]) ?: [], 'name', 'slug');
	return apply_filters('incc_blocks', [
		'slider' => ['Hero Slider', 'images-alt2', ['height' => ['string', 'full', 'Height', 'select', ['full' => 'Full screen', 'large' => 'Large', 'medium' => 'Medium']]], 'incc_b_slider'],
		'team' => ['Team', 'groups', ['title' => ['string', 'Our Team', 'Heading', 'text'], 'columns' => ['string', '4', 'Columns', 'select', ['3' => '3', '4' => '4']], 'bg' => ['string', '', 'Background', 'select', ['' => 'Light grey', 'w' => 'White']]], 'incc_b_team'],
		'partners' => ['Partners', 'building', ['title' => ['string', 'Our Partners', 'Heading', 'text'], 'style' => ['string', 'cards', 'Style', 'select', ['cards' => 'Cards with text', 'logos' => 'Logos only']], 'bg' => ['string', '', 'Background', 'select', ['' => 'Light grey', 'w' => 'White']]], 'incc_b_partners'],
		'documents' => ['Documents', 'media-document', ['title' => ['string', 'Documents', 'Heading', 'text'], 'group' => ['string', '', 'Group', 'select', $terms('incc_doc_cat')], 'style' => ['string', 'grid', 'Style', 'select', ['grid' => 'Grid', 'list' => 'List with headings']], 'order' => ['string', 'title_desc', 'Order', 'select', ['title_desc' => 'Newest title first (2027, 2026...)', 'menu' => 'As arranged in the list']], 'bg' => ['string', 'w', 'Background', 'select', ['' => 'Light grey', 'w' => 'White']]], 'incc_b_documents'],
		'products' => ['Product Table', 'products', ['title' => ['string', 'Specifications', 'Heading', 'text'], 'bg' => ['string', '', 'Background', 'select', ['' => 'Light grey', 'w' => 'White']]], 'incc_b_products'],
		'locations' => ['Locations', 'location', ['title' => ['string', 'Find a Dealer', 'Heading', 'text'], 'region' => ['string', '', 'Region', 'select', $terms('incc_region')], 'tabs' => ['boolean', true, 'Region tabs', 'toggle'], 'bg' => ['string', 'w', 'Background', 'select', ['' => 'Light grey', 'w' => 'White']]], 'incc_b_locations'],
		'gallery' => ['Gallery', 'format-gallery', ['group' => ['string', '', 'Group', 'select', $terms('incc_album_cat')]], 'incc_b_gallery'],
		'contact' => ['Contact', 'email-alt', ['title' => ['string', 'Contact Info', 'Heading', 'text'], 'form' => ['boolean', true, 'Show the form', 'toggle'], 'info' => ['boolean', true, 'Show the address box', 'toggle']], 'incc_b_contact'],
	]);
}
add_action('init', function () {
	$u = get_template_directory_uri(); $d = get_template_directory();
	wp_register_script('incc-blocks', "$u/assets/js/blocks.js", ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render'], filemtime("$d/assets/js/blocks.js"), true);
	$js = [];
	foreach (incc_blocks() as $n => $b) {
		$at = []; foreach ($b[2] as $k => $a) $at[$k] = ['type' => $a[0], 'default' => $a[1]];
		register_block_type("incc/$n", ['api_version' => 3, 'editor_script' => 'incc-blocks', 'attributes' => $at, 'render_callback' => fn($a) => call_user_func($b[3], $a + array_map(fn($x) => $x[1], $b[2]))]);
		$c = []; foreach ($b[2] as $k => $a) $c[] = ['k' => $k, 'l' => $a[2], 't' => $a[3], 'o' => isset($a[4]) ? array_map(fn($v, $l) => ['value' => (string) $v, 'label' => $l], array_keys($a[4]), $a[4]) : []];
		$js[] = ['name' => "incc/$n", 'title' => $b[0], 'icon' => $b[1], 'attributes' => $at, 'controls' => $c];
	}
	wp_add_inline_script('incc-blocks', 'window.INCC_BLOCKS=' . wp_json_encode($js) . ';', 'before');
});
add_filter('block_categories_all', fn($c) => array_merge([['slug' => 'incc', 'title' => 'Innovative NextGen']], $c));

function incc_sec($bg, $inner, $id = '') { return '<section class="sec incc-sec' . ($bg === 'w' ? ' w' : '') . '"' . ($id ? ' id="' . esc_attr($id) . '"' : '') . '><div class="container">' . $inner . '</div></section>'; }
function incc_empty($what, $type) { return current_user_can('edit_pages') ? '<p class="c incc-empty">No ' . esc_html($what) . ' yet. <a href="' . esc_url(admin_url("post-new.php?post_type=$type")) . '">' . esc_html__('Add the first one', 'inc-corporate') . '</a></p>' : ''; }

function incc_b_slider($a) {
	$s = incc_items('incc_slide'); if (!$s) return incc_empty('slides', 'incc_slide');
	$o = '<div class="sld sh-' . esc_attr($a['height']) . ' alignfull" data-s="6" role="region" aria-label="' . esc_attr__('Slides', 'inc-corporate') . '">' . incc_pen_type('incc_slide');
	foreach ($s as $i => $p) {
		$op = (int) $p->opacity;
		$o .= '<div class="sl' . ($i ? '' : ' on') . '">' . incc_img($p->image, 'full', ['loading' => $i ? 'lazy' : 'eager', 'alt' => '', 'sizes' => '100vw'] + (isset(['left' => 1, 'right' => 1][$p->focus]) ? ['style' => 'object-position:' . ['left' => '15%', 'right' => '80%'][$p->focus] . ' 50%'] : []) + ($i ? [] : ['fetchpriority' => 'high']))
			. ($op ? '<div class="ov" style="background:' . incc_rgba($p->color ?: '#000000', $op) . '"></div>' : '')
			. '<div class="cap"><' . ($i ? 'p' : 'h1') . ' class="c1">' . wp_kses($p->post_title, ['strong' => [], 'b' => [], 'em' => []]) . '</' . ($i ? 'p' : 'h1') . '>' . ($p->text ? '<p class="c2">' . esc_html($p->text) . '</p>' : '') . ($p->btn && $p->btn_url ? '<p class="c3">' . incc_btn($p->btn, $p->btn_url) . '</p>' : '') . '</div></div>';
	}
	if (count($s) > 1) { $o .= '<div class="bul">'; foreach ($s as $i => $p) $o .= '<button class="' . ($i ? '' : 'on') . '" aria-label="Slide ' . ($i + 1) . '"><i></i></button>'; $o .= '</div>'; }
	return $o . '</div>';
}
function incc_b_team($a) {
	$l = incc_items('incc_team'); if (!$l) return incc_sec($a['bg'], incc_empty('team members', 'incc_team'));
	$o = incc_pen_type('incc_team') . incc_h($a['title'], 'h2', 'c lb') . '<div class="teams c' . (int) $a['columns'] . '">';
	foreach ($l as $p) $o .= '<article class="team"><button type="button" aria-haspopup="dialog" aria-label="' . esc_attr(sprintf(__('Profile of %s', 'inc-corporate'), $p->post_title)) . '"><span class="ph">' . incc_img($p->image, 'incc_card', ['alt' => $p->post_title, 'sizes' => '(max-width:767px) 46vw, 270px']) . '</span><span class="nm">' . esc_html($p->post_title) . '</span><span class="ps">' . esc_html($p->position) . '</span>' . ($p->bio ? '<span class="mo">' . esc_html__('View profile', 'inc-corporate') . incc_ic('arrow') . '</span>' : '') . '</button><div class="bio" hidden>' . incc_p($p->bio) . '</div></article>';
	return incc_sec($a['bg'], $o . '</div>', 'team');
}
function incc_b_partners($a) {
	$l = incc_items('incc_partner'); if (!$l) return incc_sec($a['bg'], incc_empty('partners', 'incc_partner'));
	$o = incc_pen_type('incc_partner') . incc_h($a['title'], 'h2', 'c lb');
	if ($a['style'] === 'logos') { $o .= '<div class="logos">'; foreach ($l as $p) $o .= ($p->url ? '<a href="' . esc_url($p->url) . '" target="_blank" rel="noopener">' : '<span>') . incc_img($p->image, 'medium', ['alt' => $p->post_title]) . ($p->url ? '</a>' : '</span>'); return incc_sec($a['bg'], $o . '</div>'); }
	$o .= '<div class="comps">';
	foreach ($l as $p) $o .= '<article class="comp"><div class="cl">' . incc_img($p->image, 'medium', ['alt' => "$p->post_title logo"]) . '</div><div><h3 class="ttl s lb">' . esc_html($p->post_title) . '</h3><div class="prose">' . wpautop(wp_kses_post($p->text)) . ($p->url ? '<p><a href="' . esc_url($p->url) . '" target="_blank" rel="noopener">' . esc_html(preg_replace('#^https?://(www\.)?|/$#', '', $p->url)) . '</a></p>' : '') . '</div></div></article>';
	return incc_sec($a['bg'], $o . '</div>');
}
function incc_b_documents($a) {
	$args = $a['order'] === 'menu' ? [] : ['orderby' => 'title', 'order' => 'DESC'];
	if ($a['group']) $args['tax_query'] = [['taxonomy' => 'incc_doc_cat', 'field' => 'slug', 'terms' => $a['group']]];
	$l = incc_items('incc_document', $args); if (!$l) return incc_sec($a['bg'], incc_h($a['title'], 'h2', 'c lb') . incc_empty('documents', 'incc_document'));
	$o = incc_pen_type('incc_document') . incc_h($a['title'], 'h2', 'c lb') . '<div class="' . ($a['style'] === 'list' ? 'docs' : 'reps') . '">';
	foreach ($l as $p) { $u = incc_url($p->file); if (!$u) continue; $lnk = '<a href="' . esc_url($u) . '" target="_blank" rel="noopener">' . incc_ic('pdf') . '<span>' . esc_html($p->post_title) . '</span>' . incc_ic('down') . '</a>'; $o .= $a['style'] === 'list' ? '<div class="doc">' . ($p->heading ? '<h3>' . esc_html($p->heading) . '</h3>' : '') . $lnk . '</div>' : $lnk; }
	return incc_sec($a['bg'], $o . '</div>');
}
function incc_b_products($a) {
	$b = incc_items('incc_product'); $cols = array_slice(incc_lines('p_cols'), 0, 6);
	if (!$b) return incc_sec($a['bg'], incc_h($a['title'], 'h2', 'c lb') . incc_empty('products', 'incc_product'));
	$o = incc_pen_type('incc_product') . incc_h($a['title'], 'h2', 'c lb') . '<div class="tw spec" tabindex="0" role="region" aria-label="' . esc_attr($a['title']) . '"><table><thead><tr><th scope="col">' . esc_html__('Model', 'inc-corporate') . '</th>';
	foreach ($cols as $h) $o .= '<th scope="col">' . esc_html($h) . '</th>';
	$o .= '</tr></thead><tbody>'; $n = count($b); $merge = incc('p_merge');
	for ($i = 0; $i < $n; $i++) {
		$p = $b[$i]; $u = incc_url($p->image);
		$o .= '<tr><th scope="row">' . ($u ? '<a class="zoom" href="' . esc_url($u) . '">' . esc_html($p->post_title) . '</a>' : esc_html($p->post_title)) . '</th>';
		foreach ($cols as $ci => $h) {
			$k = 'c' . ($ci + 1); $v = (string) $p->$k;
			if ($ci === 0 && $merge) { if ($i && $b[$i - 1]->c1 === $v && $v !== '') continue; for ($r = 1; $v !== '' && $i + $r < $n && $b[$i + $r]->c1 === $v; $r++); $o .= '<td' . ($r > 1 ? " rowspan=\"$r\"" : '') . '>' . esc_html($v) . '</td>'; }
			else $o .= '<td>' . esc_html($v) . '</td>';
		}
		$o .= '</tr>';
	}
	return incc_sec($a['bg'], $o . '</tbody></table></div>');
}
function incc_b_locations($a) {
	$terms = get_terms(['taxonomy' => 'incc_region', 'hide_empty' => true, 'orderby' => 'term_order']) ?: [];
	if ($a['region']) $terms = array_values(array_filter($terms, fn($t) => $t->slug === $a['region']));
	$o = incc_pen_type('incc_location') . incc_h($a['title'], 'h2', 'c lb');
	$all = incc_items('incc_location'); if (!$all) return incc_sec($a['bg'], $o . incc_empty('locations', 'incc_location'));
	$o .= '<div class="locs">';
	if (count($terms) > 1 && $a['tabs']) { $o .= '<div class="ltabs" role="tablist">'; foreach ($terms as $i => $t) $o .= '<button role="tab" aria-selected="' . ($i ? 'false' : 'true') . '" data-r="' . esc_attr($t->slug) . '">' . esc_html($t->name) . ' <small>' . (int) $t->count . '</small></button>'; $o .= '</div>'; }
	$o .= '<p class="filt"><input type="search" placeholder="' . esc_attr__('Search by name, area or city', 'inc-corporate') . '" aria-label="' . esc_attr__('Search locations', 'inc-corporate') . '"><span hidden>' . esc_html__('Nothing found.', 'inc-corporate') . '</span></p>';
	$rows = [];
	foreach ($all as $p) { $rg = wp_get_post_terms($p->ID, 'incc_region', ['fields' => 'slugs']); if ($a['region'] && !in_array($a['region'], $rg, true)) continue; $rows[] = [$p, $rg]; }
	$o .= '<div class="dtw"><table class="dt"><thead><tr><th scope="col">' . esc_html__('Name', 'inc-corporate') . '</th><th scope="col">' . esc_html__('Address', 'inc-corporate') . '</th><th scope="col">' . esc_html__('Phone', 'inc-corporate') . '</th><th scope="col">' . esc_html__('City', 'inc-corporate') . '</th></tr></thead><tbody>';
	foreach ($rows as [$p, $rg]) $o .= '<tr data-r="' . esc_attr(implode(' ', $rg)) . '"><td data-l="Name"><span>' . esc_html($p->post_title) . '</span></td><td data-l="Address"' . ($p->address ? '' : ' class="nil"') . '><span>' . esc_html($p->address) . '</span></td><td data-l="Phone"' . ($p->phone ? '' : ' class="nil"') . '><span>' . incc_link($p->phone) . '</span></td><td data-l="City"' . ($p->city ? '' : ' class="nil"') . '><span>' . esc_html($p->city) . '</span></td></tr>';
	return incc_sec($a['bg'], $o . '</tbody></table></div></div>');
}
function incc_b_gallery($a) {
	$args = $a['group'] ? ['tax_query' => [['taxonomy' => 'incc_album_cat', 'field' => 'slug', 'terms' => $a['group']]]] : [];
	$l = incc_items('incc_album', $args); if (!$l) return incc_sec('', incc_empty('albums', 'incc_album')); $o = '';
	foreach ($l as $i => $p) {
		$im = array_filter((array) $p->images); $vid = $p->video && preg_match('#(?:v=|youtu\.be/|embed/|shorts/)([\w-]{6,})#', $p->video, $m) ? $m[1] : '';
		$x = incc_pen(admin_url("post.php?post=$p->ID&action=edit")) . incc_h($p->post_title, 'h2', 'lb s');
		if ($vid) $x .= '<button class="yt" data-v="' . esc_attr($vid) . '" aria-label="' . esc_attr__('Play video', 'inc-corporate') . '"><img src="https://i.ytimg.com/vi/' . esc_attr($vid) . '/hqdefault.jpg" alt="' . esc_attr($p->post_title) . ' video" loading="lazy"><i></i></button>';
		if ($im) { $x .= '<div class="gal">'; foreach ($im as $g) $x .= '<a class="' . ($g[1] > 1 ? 'w2 ' : '') . ($g[2] > 1 ? 'h2' : '') . '" href="' . esc_url(incc_url($g[0], '2048x2048')) . '">' . incc_img($g[0], $g[1] > 1 || $g[2] > 1 ? 'large' : 'incc_tile', ['alt' => $p->post_title, 'sizes' => $g[1] > 1 ? '(max-width:767px) 100vw, 565px' : '(max-width:767px) 50vw, 280px']) . '</a>'; $x .= '</div>'; }
		$o .= incc_sec($i % 2 ? 'w' : '', $x);
	}
	return $o;
}
function incc_b_contact($a) {
	$o = '<div class="ctc' . ($a['form'] && incc('form_on') && $a['info'] ? '' : ' one') . '">' . incc_pen_tab('contact');
	if ($a['form'] && incc('form_on')) $o .= '<form class="form" id="cform" novalidate><div class="f"><label for="cn">' . esc_html__('Your Name', 'inc-corporate') . '</label><input id="cn" name="name" autocomplete="name" placeholder="' . esc_attr__('Enter your name', 'inc-corporate') . '" required></div><div class="f"><label for="ce">' . esc_html__('Email', 'inc-corporate') . '</label><input id="ce" name="email" type="email" autocomplete="email" placeholder="' . esc_attr__('Type your email address', 'inc-corporate') . '" required></div><div class="f full"><label for="cs">' . esc_html__('Subject', 'inc-corporate') . '</label><input id="cs" name="subject" placeholder="' . esc_attr__('Enter a subject for your message', 'inc-corporate') . '" required></div><div class="f full"><label for="cm">' . esc_html__('Message', 'inc-corporate') . '</label><textarea id="cm" name="message" rows="6" placeholder="' . esc_attr__('Write your message', 'inc-corporate') . '" required></textarea></div><input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><button class="btn full">' . esc_html(incc('form_btn')) . '</button><p class="msg" role="status" aria-live="polite"></p></form>';
	if ($a['info']) {
		$o .= '<address class="info">' . incc_h($a['title'], 'h2', 's');
		if (incc('co_address')) $o .= '<p class="a">' . incc_ic('pin') . '<span>' . esc_html(incc('co_address')) . '</span></p>';
		if (incc('co_phone') || incc('co_fax')) $o .= '<p>' . incc_ic('phone') . '<span>' . (incc('co_phone') ? '<b>' . esc_html__('Phone:', 'inc-corporate') . '</b> ' . incc_link(incc('co_phone')) : '') . (incc('co_fax') ? '<br><b>' . esc_html__('Fax:', 'inc-corporate') . '</b> ' . esc_html(incc('co_fax')) : '') . '</span></p>';
		if (incc('co_email')) $o .= '<p>' . incc_ic('mail') . '<span>' . incc_link(incc('co_email')) . '</span></p>';
		if (incc('co_hours')) $o .= '<p>' . incc_ic('clock') . '<span>' . esc_html(incc('co_hours')) . '</span></p>';
		$o .= '</address>';
	}
	return incc_sec('', $o . '</div>');
}
