<?php
defined('ABSPATH') || exit;
add_action('rest_api_init', function () {
	register_rest_route('incc/v1', '/contact', ['methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => function ($r) {
		$g = fn($k) => trim((string) $r->get_param($k));
		$bad = fn($m) => new WP_REST_Response(['ok' => false, 'msg' => $m], 400);
		if (!incc('form_on')) return $bad(__('The form is closed.', 'inc-corporate'));
		if ($g('website') !== '' || (int) $g('t') < 3) return new WP_REST_Response(['ok' => true, 'msg' => incc('form_ok')]); // robots
		$key = 'incc_f_' . md5((string) ($_SERVER['REMOTE_ADDR'] ?? '')); $n = (int) get_transient($key);
		if ($n >= 5) return $bad(__('Too many messages. Please try again in an hour, or call us.', 'inc-corporate'));
		$name = sanitize_text_field($g('name')); $email = sanitize_email($g('email')); $subject = sanitize_text_field($g('subject')); $msg = sanitize_textarea_field($g('message'));
		if ($name === '' || $subject === '' || $msg === '') return $bad(__('Please fill in all the fields.', 'inc-corporate'));
		if (!is_email($email)) return $bad(__('Please enter a correct email address.', 'inc-corporate'));
		if (strlen($msg) > 8000) return $bad(__('The message is too long.', 'inc-corporate'));
		set_transient($key, $n + 1, HOUR_IN_SECONDS);
		$id = wp_insert_post(wp_slash(['post_type' => 'incc_message', 'post_status' => 'private', 'post_title' => mb_substr("$name: $subject", 0, 180), 'post_content' => $msg]));
		$sent = wp_mail(incc('form_to'), 'Website message: ' . $subject, "Name: $name\nEmail: $email\nSubject: $subject\n\n$msg\n", ["Reply-To: " . str_replace(['<', '>', '"', ','], '', $name) . " <$email>"]);
		foreach (['_name' => $name, '_email' => $email, '_subject' => $subject, '_sent' => $sent ? 'Yes' : 'No'] as $k => $v) update_post_meta($id, $k, wp_slash($v));
		return $id || $sent ? new WP_REST_Response(['ok' => true, 'msg' => incc('form_ok')]) : $bad(__('The message could not be sent. Please call us.', 'inc-corporate'));
	}]);
});
