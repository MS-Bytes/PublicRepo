<?php
defined('ABSPATH') || exit;
/**
 * Maintenance / coming soon page, cookie notice and WhatsApp button.
 */

/* Maintenance mode */
function incc_mt_active() { return incc('mt_on') && !current_user_can('edit_pages'); }
add_action('template_redirect', function () {
	if (!incc_mt_active() || is_robots() || is_favicon()) return;
	$c = incc_colors(); $coming = incc('mt_type') === 'coming';
	status_header($coming ? 200 : 503); if (!$coming) header('Retry-After: 3600'); nocache_headers();
	$bg = incc('mt_bg') ? incc_url(incc('mt_bg'), 'full') : '';
	$logo = incc('logo') ? '<img class="lg" src="' . esc_url(incc_url(incc('logo'), 'medium')) . '" alt="' . esc_attr(get_bloginfo('name')) . '">' : '<p class="lt">' . esc_html(get_bloginfo('name')) . '</p>';
	$so = ''; foreach (['facebook', 'instagram', 'twitter', 'youtube', 'linkedin'] as $k) if (incc($k) && incc($k) !== '#') $so .= '<a href="' . esc_url(incc($k)) . '" target="_blank" rel="noopener" aria-label="' . esc_attr(ucfirst($k)) . '">' . incc_ic($k) . '</a>';
	$cd = incc('mt_date') ? '<div class="cd" data-to="' . esc_attr(incc('mt_date')) . 'T00:00:00"><div><b>0</b><span>' . esc_html__('Days', 'inc-corporate') . '</span></div><div><b>0</b><span>' . esc_html__('Hours', 'inc-corporate') . '</span></div><div><b>0</b><span>' . esc_html__('Minutes', 'inc-corporate') . '</span></div><div><b>0</b><span>' . esc_html__('Seconds', 'inc-corporate') . '</span></div></div>' : '';
	?><!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="<?php echo $coming ? 'noindex' : 'noindex,nofollow'; ?>"><title><?php echo esc_html(incc('mt_title') . ' – ' . get_bloginfo('name')); ?></title>
<?php if (get_site_icon_url()) echo '<link rel="icon" href="' . esc_url(get_site_icon_url(32)) . '">'; ?>
<style><?php echo incc_design_css(); ?>*{box-sizing:border-box}html,body{margin:0;height:100%}body{font-family:var(--body);color:#fff;background:var(--dk) <?php echo $bg ? 'url(' . esc_url($bg) . ') center/cover' : ''; ?>;display:flex;align-items:center;justify-content:center;text-align:center;padding:30px}body:before{content:"";position:fixed;inset:0;background:linear-gradient(135deg,rgba(var(--pri-rgb),.35),rgba(0,0,0,.75));z-index:0}main{position:relative;z-index:1;max-width:680px}.lg{max-height:90px;max-width:260px;margin-bottom:34px}.lt{font:700 26px var(--head);margin:0 0 30px}h1{font:700 clamp(30px,5vw,48px)/1.15 var(--head);margin:0 0 16px}p.t{font-size:18px;line-height:1.7;opacity:.88;margin:0 auto 30px}.bar{width:70px;height:3px;background:var(--pri);margin:0 auto 26px}.cd{display:flex;gap:14px;justify-content:center;margin:0 0 30px}.cd div{min-width:84px;padding:16px 8px;border:1px solid rgba(255,255,255,.2);border-radius:calc(var(--rad,1)*6px);background:rgba(255,255,255,.06)}.cd b{display:block;font:700 34px var(--head)}.cd span{font-size:12px;text-transform:uppercase;letter-spacing:1px;opacity:.75}.ct a{color:#fff}.so{display:flex;gap:10px;justify-content:center;margin-top:18px}.so a{display:grid;place-items:center;width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,.1);color:#fff}.so a:hover{background:var(--pri)}.ic{width:18px;height:18px;fill:currentColor}@media(max-width:520px){.cd{gap:8px}.cd div{min-width:64px}.cd b{font-size:24px}}</style></head>
<body class="incc-mt"><main><?php echo $logo; ?><h1><?php echo esc_html(incc('mt_title')); ?></h1><div class="bar"></div><p class="t"><?php echo nl2br(esc_html(incc('mt_text'))); ?></p><?php echo $cd;
	if (incc('mt_contact')) { if (incc('co_email')) echo '<p class="ct">' . incc_link(incc('co_email')) . (incc('co_phone') ? ' &nbsp;·&nbsp; ' . incc_link(incc('co_phone')) : '') . '</p>'; if ($so) echo '<div class="so">' . $so . '</div>'; } ?></main>
<?php if ($cd) : ?><script>(function(){var c=document.querySelector('.cd'),t=new Date(c.dataset.to).getTime(),b=c.querySelectorAll('b');function f(){var s=Math.max(0,Math.floor((t-Date.now())/1e3));[Math.floor(s/86400),Math.floor(s%86400/3600),Math.floor(s%3600/60),s%60].forEach(function(v,i){b[i].textContent=v});}f();setInterval(f,1000)})()</script><?php endif; ?>
</body></html><?php exit;
}, 0);
add_action('admin_bar_menu', function ($b) { if (incc('mt_on') && current_user_can('edit_pages')) $b->add_node(['id' => 'incc-mt', 'title' => '<span style="background:#d63638;color:#fff;padding:3px 8px;border-radius:3px">' . (incc('mt_type') === 'coming' ? 'Coming soon' : 'Maintenance') . ' mode is ON</span>', 'href' => admin_url('admin.php?page=incc&tab=maintenance')]); }, 100);

/* Cookie notice and WhatsApp button */
add_action('wp_footer', function () {
	if (incc('ck_on')) {
		$u = incc('ck_url'); $u = $u && $u[0] === '/' ? home_url($u) : $u;
		echo '<div class="ck ck-' . esc_attr(incc('ck_pos')) . '" role="dialog" aria-live="polite" aria-label="' . esc_attr__('Cookie notice', 'inc-corporate') . '" hidden><p>' . esc_html(incc('ck_text')) . ($u && incc('ck_more') ? ' <a href="' . esc_url($u) . '">' . esc_html(incc('ck_more')) . '</a>' : '') . '</p><div class="ckb">' . (incc('ck_decline') ? '<button type="button" class="btn ghost" data-ck="0">' . esc_html(incc('ck_decline')) . '</button>' : '') . '<button type="button" class="btn" data-ck="1">' . esc_html(incc('ck_accept')) . '</button></div></div>';
		if (incc('ck_scripts')) echo '<template id="ckjs">' . incc('ck_scripts') . '</template>'; // Saved only by users allowed to add scripts.
	}
	$n = preg_replace('/\D/', '', (string) incc('wa_number'));
	if (incc('wa_on') && $n) {
		$l = incc('wa_label');
		echo '<a class="wa wa-' . esc_attr(incc('wa_pos')) . ' wa-' . esc_attr(incc('wa_where')) . '" href="' . esc_url('https://wa.me/' . $n . (incc('wa_text') ? '?text=' . rawurlencode(incc('wa_text')) : '')) . '" target="_blank" rel="noopener" aria-label="' . esc_attr__('Chat on WhatsApp', 'inc-corporate') . '">' . ($l ? '<span>' . esc_html($l) . '</span>' : '') . '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#fff" d="M12 2.2A9.8 9.8 0 0 0 3.6 17l-1.4 4.8 5-1.3A9.8 9.8 0 1 0 12 2.2z"/><path fill="#25d366" d="M8.6 7.2c.2-.4.5-.5.8-.5h.6c.2 0 .4 0 .6.4l.9 2c.1.3.1.5-.1.7l-.6.8c-.2.2-.2.4-.1.6.7 1.2 1.6 2.1 2.8 2.8.2.1.4.1.6-.1l.8-.9c.2-.2.4-.3.7-.2l2 .9c.3.1.4.3.4.5 0 .7-.3 1.4-.8 1.8-.7.6-1.6.8-2.6.6-3.1-.8-5.9-3.6-6.7-6.7-.3-.9-.1-1.9.4-2.6z"/></svg></a>';
	}
}, 20);
