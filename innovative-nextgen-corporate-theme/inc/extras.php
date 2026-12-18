<?php
defined('ABSPATH') || exit;
/**
 * Services, Testimonials, FAQ and Careers: lists, blocks and the job application form.
 */

/** Line icons for services. key => [label, svg inner] */
function incc_sicons() {
	return [
		'factory' => ['Factory', '<path d="M3 21V10l6 4v-4l6 4V5h5v16z"/><path d="M7 17h2M12 17h2M17 17h1"/>'],
		'cog' => ['Gear', '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/><circle cx="12" cy="12" r="7"/>'],
		'shield' => ['Shield', '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>'],
		'truck' => ['Delivery', '<path d="M2 6h12v10H2zM14 10h4l3 3v3h-7z"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>'],
		'bolt' => ['Energy', '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>'],
		'chart' => ['Growth', '<path d="M3 21h18M6 17v-5M11 17V8M16 17v-8M21 17V4"/>'],
		'users' => ['People', '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><circle cx="17.5" cy="9" r="2.5"/><path d="M16 14.3c3.2.1 5.5 2.2 5.5 5.7"/>'],
		'globe' => ['Global', '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18"/>'],
		'leaf' => ['Environment', '<path d="M5 19C5 11 11 5 20 4c0 9-6 15-15 15z"/><path d="M5 19l8-8"/>'],
		'award' => ['Quality', '<circle cx="12" cy="9" r="6"/><path d="M8.5 14 7 22l5-3 5 3-1.5-8"/>'],
		'headset' => ['Support', '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><path d="M4 14h3v6H4zM17 14h3v6h-3z"/>'],
		'flask' => ['Research', '<path d="M9 3h6M10 3v6L4.2 19a1.4 1.4 0 0 0 1.2 2h13.2a1.4 1.4 0 0 0 1.2-2L14 9V3"/><path d="M7 15h10"/>'],
		'box' => ['Products', '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>'],
		'tool' => ['Maintenance', '<path d="M15 4a5 5 0 0 0 5.3 6.3L11 19.6a2.1 2.1 0 0 1-3-3L17.3 7.4A5 5 0 0 1 15 4z"/>'],
		'briefcase' => ['Business', '<path d="M3 8h18v12H3zM8 8V5h8v3M3 13h18"/>'],
		'home' => ['Building', '<path d="M3 11 12 4l9 7M5 10v10h14V10M10 20v-6h4v6"/>'],
	];
}
function incc_sic($k) { $i = incc_sicons()[$k] ?? incc_sicons()['cog']; return '<svg class="si" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $i[1] . '</svg>'; }

add_filter('incc_types', function ($t) {
	$ic = array_map(fn($x) => $x[0], incc_sicons());
	$t['incc_service'] = ['Services', 'Service', 'admin-tools', 'Service name', ['icon' => ['Icon', 'select', 'Shown when there is no picture.', $ic], 'text' => ['Short text', 'area'], 'image' => ['Picture (optional)', 'image', 'Used in the "With pictures" style. Best size: 800 x 600.'], 'url' => ['Link (optional)', 'text', 'Adds a "Learn more" link.']]];
	$t['incc_testimonial'] = ['Testimonials', 'Testimonial', 'format-quote', 'Name of the person', ['role' => ['Position and company', 'text'], 'quote' => ['What they said', 'area'], 'image' => ['Photo (optional)', 'image', 'Square photo, 200 x 200 or larger.'], 'rating' => ['Stars', 'select', '', ['5' => '★★★★★', '4' => '★★★★', '3' => '★★★', '0' => 'No stars']]]];
	$t['incc_faq'] = ['FAQ', 'Question', 'editor-help', 'Question', ['answer' => ['Answer', 'area']]];
	$t['incc_job'] = ['Jobs', 'Job', 'businessman', 'Job title', ['dept' => ['Department', 'text'], 'location' => ['Location', 'text', 'Example: Denver, CO or Remote'], 'type' => ['Job type', 'select', '', ['Full-time' => 'Full-time', 'Part-time' => 'Part-time', 'Contract' => 'Contract', 'Internship' => 'Internship', 'Temporary' => 'Temporary']], 'salary' => ['Salary (optional)', 'text', 'Example: $60,000 – $75,000 a year'], 'closing' => ['Last date to apply (optional)', 'date', 'The job is hidden by itself after this date.'], 'summary' => ['Short summary', 'area'], 'details' => ['Full description', 'html']]];
	return $t;
});
add_action('init', function () {
	if (!isset(incc_types()['incc_job'])) return;
	register_post_type('incc_application', ['labels' => ['name' => 'Applications', 'singular_name' => 'Application', 'edit_item' => 'Application', 'menu_name' => 'Applications', 'all_items' => 'Applications', 'not_found' => 'No applications yet.'], 'public' => false, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=incc_job', 'supports' => ['title'], 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true]);
}, 11);

add_filter('incc_blocks', function ($b) {
	$bg = ['string', '', 'Background', 'select', ['' => 'Light grey', 'w' => 'White']];
	$b['services'] = ['Services', 'admin-tools', ['title' => ['string', 'Our Services', 'Heading', 'text'], 'intro' => ['string', '', 'Text under the heading', 'text'], 'style' => ['string', 'cards', 'Style', 'select', ['cards' => 'Cards with icons', 'side' => 'Icon beside the text', 'pics' => 'With pictures']], 'columns' => ['string', '3', 'Columns', 'select', ['2' => '2', '3' => '3', '4' => '4']], 'limit' => ['string', '0', 'How many', 'select', ['0' => 'All', '3' => '3', '4' => '4', '6' => '6', '8' => '8']], 'bg' => $bg], 'incc_b_services'];
	$b['testimonials'] = ['Testimonials', 'format-quote', ['title' => ['string', 'What Our Clients Say', 'Heading', 'text'], 'style' => ['string', 'slider', 'Style', 'select', ['slider' => 'Slider', 'grid' => 'Grid']], 'bg' => $bg], 'incc_b_testimonials'];
	$b['faq'] = ['FAQ', 'editor-help', ['title' => ['string', 'Frequently Asked Questions', 'Heading', 'text'], 'first' => ['boolean', true, 'Open the first answer', 'toggle'], 'bg' => $bg], 'incc_b_faq'];
	$b['careers'] = ['Careers', 'businessman', ['title' => ['string', 'Open Positions', 'Heading', 'text'], 'intro' => ['string', '', 'Text under the heading', 'text'], 'form' => ['boolean', true, 'Show the apply form', 'toggle'], 'bg' => ['string', 'w', 'Background', 'select', ['' => 'Light grey', 'w' => 'White']]], 'incc_b_careers'];
	return $b;
});

function incc_intro($a) { return incc_h($a['title'], 'h2', 'c lb') . (!empty($a['intro']) ? '<p class="c lead sub-intro">' . esc_html($a['intro']) . '</p>' : ''); }

function incc_b_services($a) {
	$l = incc_items('incc_service'); if ((int) $a['limit']) $l = array_slice($l, 0, (int) $a['limit']);
	if (!$l) return incc_sec($a['bg'], incc_intro($a) . incc_empty('services', 'incc_service'));
	$o = incc_pen_type('incc_service') . incc_intro($a) . '<div class="svcs s-' . esc_attr($a['style']) . ' c' . (int) $a['columns'] . '">';
	foreach ($l as $p) {
		$more = $p->url ? '<a class="more" href="' . esc_url($p->url) . '">' . esc_html__('Learn more', 'inc-corporate') . incc_ic('arrow') . '</a>' : '';
		$top = $a['style'] === 'pics' && $p->image ? '<div class="sp">' . incc_img($p->image, 'incc_tile', ['alt' => $p->post_title, 'sizes' => '(max-width:767px) 100vw, 370px']) . '</div>' : '<span class="sic">' . incc_sic($p->icon) . '</span>';
		$o .= '<article class="svc">' . $top . '<div class="sb"><h3>' . esc_html($p->post_title) . '</h3>' . incc_p($p->text) . $more . '</div></article>';
	}
	return incc_sec($a['bg'], $o . '</div>');
}
function incc_stars($n) { $n = (int) $n; return $n ? '<span class="stars" role="img" aria-label="' . $n . ' out of 5 stars">' . str_repeat('★', $n) . '</span>' : ''; }
function incc_b_testimonials($a) {
	$l = incc_items('incc_testimonial'); if (!$l) return incc_sec($a['bg'], incc_intro($a) . incc_empty('testimonials', 'incc_testimonial'));
	$sl = $a['style'] === 'slider' && count($l) > 1;
	$o = incc_pen_type('incc_testimonial') . incc_intro($a) . '<div class="tsm' . ($sl ? ' tsl' : '') . '"' . ($sl ? ' role="region" aria-label="' . esc_attr($a['title']) . '"' : '') . '><div class="tst">';
	foreach ($l as $p) {
		$ph = $p->image ? incc_img($p->image, 'thumbnail', ['alt' => '', 'class' => 'tph']) : '<span class="tph ini" aria-hidden="true">' . esc_html(mb_substr($p->post_title, 0, 1)) . '</span>';
		$o .= '<figure class="tcard">' . incc_stars($p->rating) . '<blockquote>' . incc_p($p->quote) . '</blockquote><figcaption>' . $ph . '<span><b>' . esc_html($p->post_title) . '</b>' . ($p->role ? '<small>' . esc_html($p->role) . '</small>' : '') . '</span></figcaption></figure>';
	}
	$o .= '</div>';
	if ($sl) $o .= '<div class="tnav"><button type="button" class="tp" aria-label="' . esc_attr__('Previous', 'inc-corporate') . '">' . incc_ic('arrow') . '</button><button type="button" class="tn" aria-label="' . esc_attr__('Next', 'inc-corporate') . '">' . incc_ic('arrow') . '</button></div>';
	return incc_sec($a['bg'], $o . '</div>');
}
function incc_b_faq($a) {
	$l = incc_items('incc_faq'); if (!$l) return incc_sec($a['bg'], incc_intro($a) . incc_empty('questions', 'incc_faq'));
	$o = incc_pen_type('incc_faq') . incc_intro($a) . '<div class="faqs">'; $ld = [];
	foreach ($l as $i => $p) {
		$o .= '<details class="faq"' . (!$i && $a['first'] ? ' open' : '') . '><summary><span>' . esc_html($p->post_title) . '</span><i aria-hidden="true"></i></summary><div class="fa">' . incc_p($p->answer) . '</div></details>';
		$ld[] = ['@type' => 'Question', 'name' => $p->post_title, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($p->answer)]];
	}
	static $done = false; $js = '';
	if (!$done && !is_admin() && !wp_is_json_request()) { $done = true; $js = '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>'; }
	return incc_sec($a['bg'], $o . '</div>' . $js);
}
function incc_jobs() { $t = current_time('Y-m-d'); return array_values(array_filter(incc_items('incc_job'), fn($p) => !$p->closing || $p->closing >= $t)); }
function incc_b_careers($a) {
	$l = incc_jobs();
	$o = incc_pen_type('incc_job') . incc_intro($a) . '<div class="jobs">';
	if (!$l) $o .= '<p class="c nojobs">' . esc_html__('There are no open positions right now. You are welcome to send a general application below.', 'inc-corporate') . '</p>' . incc_empty('jobs', 'incc_job');
	foreach ($l as $p) {
		$meta = '';
		foreach ([['briefcase', $p->dept], ['pin', $p->location], ['clock', $p->type], ['chart', $p->salary]] as [$ic, $v]) if ($v) $meta .= '<span>' . (isset(incc_sicons()[$ic]) ? incc_sic($ic) : incc_ic($ic)) . esc_html($v) . '</span>';
		$o .= '<details class="job"><summary><div><h3>' . esc_html($p->post_title) . '</h3><p class="jm">' . $meta . '</p></div><span class="jt">' . esc_html__('Details', 'inc-corporate') . '<i aria-hidden="true"></i></span></summary><div class="jd">' . ($p->summary ? '<p class="lead">' . esc_html($p->summary) . '</p>' : '') . '<div class="prose">' . wp_kses_post(wpautop($p->details)) . '</div>' . ($p->closing ? '<p class="jc">' . esc_html__('Apply before', 'inc-corporate') . ' ' . esc_html(date_i18n(get_option('date_format'), strtotime($p->closing))) . '</p>' : '') . ($a['form'] ? '<button type="button" class="btn apply" data-job="' . (int) $p->ID . '">' . esc_html(incc('job_btn')) . '</button>' : '') . '</div></details>';
	}
	$o .= '</div>';
	if ($a['form']) {
		$opt = '<option value="0">' . esc_html__('General application', 'inc-corporate') . '</option>'; foreach ($l as $p) $opt .= '<option value="' . (int) $p->ID . '">' . esc_html($p->post_title) . '</option>';
		$cv = incc('job_cv') ? '<div class="f full"><label for="jcv">' . esc_html__('CV / Resume (PDF or Word, up to 5 MB)', 'inc-corporate') . (incc('job_cv_req') ? '' : ' – ' . esc_html__('optional', 'inc-corporate')) . '</label><input id="jcv" name="cv" type="file" accept=".pdf,.doc,.docx"' . (incc('job_cv_req') ? ' required' : '') . '></div>' : '';
		$o .= '<form class="form jform" id="jform" novalidate enctype="multipart/form-data"><h3 class="ttl s lb">' . esc_html__('Apply now', 'inc-corporate') . '</h3><div class="f full"><label for="jj">' . esc_html__('Position', 'inc-corporate') . '</label><select id="jj" name="job">' . $opt . '</select></div><div class="f"><label for="jn">' . esc_html__('Full name', 'inc-corporate') . '</label><input id="jn" name="name" autocomplete="name" required></div><div class="f"><label for="je">' . esc_html__('Email', 'inc-corporate') . '</label><input id="je" name="email" type="email" autocomplete="email" required></div><div class="f full"><label for="jp">' . esc_html__('Phone', 'inc-corporate') . '</label><input id="jp" name="phone" type="tel" autocomplete="tel" required></div>' . $cv . '<div class="f full"><label for="jm">' . esc_html__('Cover letter (optional)', 'inc-corporate') . '</label><textarea id="jm" name="message" rows="5"></textarea></div><input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><button class="btn full">' . esc_html__('Send application', 'inc-corporate') . '</button><p class="msg" role="status" aria-live="polite"></p></form>';
	}
	return incc_sec($a['bg'], $o, 'jobs');
}

/* Job applications */
function incc_cv_dir() {
	$u = wp_upload_dir(); $d = $u['basedir'] . '/incc-private';
	if (!is_dir($d)) { wp_mkdir_p($d); @file_put_contents("$d/.htaccess", "Require all denied\nDeny from all\n"); @file_put_contents("$d/index.php", '<?php // Silence.'); }
	return $d;
}
add_action('rest_api_init', function () {
	register_rest_route('incc/v1', '/apply', ['methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => function ($r) {
		$g = fn($k) => trim((string) $r->get_param($k));
		$bad = fn($m) => new WP_REST_Response(['ok' => false, 'msg' => $m], 400);
		if ($g('website') !== '' || (int) $g('t') < 3) return new WP_REST_Response(['ok' => true, 'msg' => incc('job_ok')]);
		$key = 'incc_j_' . md5((string) ($_SERVER['REMOTE_ADDR'] ?? '')); $n = (int) get_transient($key);
		if ($n >= 4) return $bad(__('Too many applications. Please try again in an hour.', 'inc-corporate'));
		$name = sanitize_text_field($g('name')); $email = sanitize_email($g('email')); $phone = sanitize_text_field($g('phone')); $msg = sanitize_textarea_field($g('message')); $job = absint($g('job'));
		if ($name === '' || $phone === '') return $bad(__('Please fill in all the fields.', 'inc-corporate'));
		if (!is_email($email)) return $bad(__('Please enter a correct email address.', 'inc-corporate'));
		if ($job && get_post_type($job) !== 'incc_job') $job = 0;
		$f = $r->get_file_params()['cv'] ?? null; $path = '';
		if ($f && !empty($f['name']) && incc('job_cv')) {
			if ($f['error'] || $f['size'] > 5 * MB_IN_BYTES) return $bad(__('The CV must be smaller than 5 MB.', 'inc-corporate'));
			$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
			$ok = ['pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
			$ft = wp_check_filetype_and_ext($f['tmp_name'], $f['name'], $ok);
			if (!isset($ok[$ext]) || !$ft['ext']) return $bad(__('Please send the CV as a PDF or Word file.', 'inc-corporate'));
			$path = incc_cv_dir() . '/' . wp_generate_password(20, false) . '-' . sanitize_file_name($f['name']);
			if (!@move_uploaded_file($f['tmp_name'], $path) && !@rename($f['tmp_name'], $path)) return $bad(__('The CV could not be saved. Please try again.', 'inc-corporate'));
		} elseif (incc('job_cv') && incc('job_cv_req')) return $bad(__('Please add your CV.', 'inc-corporate'));
		set_transient($key, $n + 1, HOUR_IN_SECONDS);
		$jt = $job ? get_the_title($job) : __('General application', 'inc-corporate');
		$id = wp_insert_post(wp_slash(['post_type' => 'incc_application', 'post_status' => 'private', 'post_title' => mb_substr("$name – $jt", 0, 180), 'post_content' => $msg]));
		foreach (['_job' => $job, '_jobt' => $jt, '_email' => $email, '_phone' => $phone, '_cv' => $path ? basename($path) : ''] as $k => $v) update_post_meta($id, $k, wp_slash($v));
		$sent = wp_mail(incc('job_to') ?: get_option('admin_email'), "Job application: $jt", "Position: $jt\nName: $name\nEmail: $email\nPhone: $phone\n\n$msg\n", ['Reply-To: ' . str_replace(['<', '>', '"', ','], '', $name) . " <$email>"], $path ? [$path] : []);
		update_post_meta($id, '_sent', $sent ? 'Yes' : 'No');
		return new WP_REST_Response(['ok' => true, 'msg' => incc('job_ok')]);
	}]);
});
add_action('add_meta_boxes_incc_application', function () {
	add_meta_box('incc_app', 'Application', function ($p) {
		foreach (['_jobt' => 'Position', '_email' => 'Email', '_phone' => 'Phone', '_sent' => 'Email sent to HR'] as $k => $l) echo "<p><strong>$l:</strong> " . esc_html(get_post_meta($p->ID, $k, true)) . '</p>';
		$cv = get_post_meta($p->ID, '_cv', true);
		echo '<p><strong>' . esc_html__('CV:', 'inc-corporate') . '</strong> ' . ($cv ? '<a class="button" href="' . esc_url(wp_nonce_url(admin_url("admin-post.php?action=incc_cv&id=$p->ID"), "incc_cv$p->ID")) . '">' . esc_html__('Download CV', 'inc-corporate') . '</a>' : 'No file') . '</p>';
		echo '<hr><p style="white-space:pre-wrap;font-size:14px">' . esc_html($p->post_content ?: '(No cover letter)') . '</p><p><a class="button button-primary" href="mailto:' . esc_attr(get_post_meta($p->ID, '_email', true)) . '">' . esc_html__('Reply by email', 'inc-corporate') . '</a></p>';
	}, 'incc_application', 'normal', 'high');
});
add_action('admin_post_incc_cv', function () {
	$id = absint($_GET['id'] ?? 0);
	if (!current_user_can('edit_post', $id) || !wp_verify_nonce($_GET['_wpnonce'] ?? '', "incc_cv$id")) wp_die('Not allowed.');
	$f = incc_cv_dir() . '/' . basename((string) get_post_meta($id, '_cv', true));
	if (!is_file($f)) wp_die('The file is missing.');
	nocache_headers(); header('Content-Type: application/octet-stream'); header('Content-Disposition: attachment; filename="' . preg_replace('/^[A-Za-z0-9]{20}-/', '', basename($f)) . '"'); header('Content-Length: ' . filesize($f)); readfile($f); exit;
});
add_action('before_delete_post', function ($id) { if (get_post_type($id) === 'incc_application' && ($c = get_post_meta($id, '_cv', true))) @unlink(incc_cv_dir() . '/' . basename($c)); });
add_filter('manage_incc_application_posts_columns', fn($c) => ['cb' => $c['cb'], 'title' => 'Applicant', 'job' => 'Position', 'em' => 'Email', 'cv' => 'CV', 'date' => 'Date']);
add_action('manage_incc_application_posts_custom_column', function ($c, $id) { if ($c === 'job') echo esc_html(get_post_meta($id, '_jobt', true)); if ($c === 'em') echo esc_html(get_post_meta($id, '_email', true)); if ($c === 'cv') echo get_post_meta($id, '_cv', true) ? 'Yes' : '—'; }, 10, 2);
