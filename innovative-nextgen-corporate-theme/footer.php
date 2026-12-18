<?php defined('ABSPATH') || exit; ?>
</main>
<footer class="ftr"><div class="container"><?php echo incc_pen_tab('footer');
$so = array_filter(['facebook' => incc('facebook'), 'instagram' => incc('instagram'), 'twitter' => incc('twitter'), 'youtube' => incc('youtube'), 'linkedin' => incc('linkedin')]);
$social = '<ul class="so">'; foreach ($so as $k => $u) $social .= '<li><a href="' . esc_url($u) . '"' . ($u === '#' ? '' : ' target="_blank" rel="noopener"') . ' aria-label="' . (['linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'twitter' => 'X'][$k] ?? ucfirst($k)) . '">' . incc_ic($k) . '</a></li>'; $social .= '</ul>';
$flogo = '<a class="fl" href="' . esc_url(home_url('/')) . '">' . (incc('footer_logo') ? incc_img(incc('footer_logo'), 'medium', ['alt' => get_bloginfo('name'), 'sizes' => '120px']) : '<span class="ltxt">' . esc_html(get_bloginfo('name')) . '</span>') . '</a>';
$fmenu = wp_nav_menu(['theme_location' => 'footer', 'container' => 'nav', 'container_class' => 'fnav', 'container_aria_label' => 'Footer', 'menu_class' => 'fm', 'fallback_cb' => false, 'depth' => 1, 'echo' => false]);
$lay = incc('ftr_layout') ?: 'bar';
if (incc('stats_on')) : ?><div class="fs" id="cnt"><div class="fsi"><?php echo incc_ic('cal'); ?><span>Last Updated</span><b class="num notranslate" dir="ltr"><?php echo esc_html(incc('updated_auto') ? get_option('incc_updated', incc('last_updated') ?: strtoupper(wp_date('d-M-Y'))) : incc('last_updated')); ?></b></div>
<?php if (incc('cnt_on')) : $c = incc_counts(); ?><div class="fsi"><?php echo incc_ic('eye'); ?><span>Visitors</span><b class="dg notranslate" role="img" aria-label="Visitors: <?php echo (int) $c['total']; ?>"><?php foreach (str_split(str_pad((string) $c['total'], 7, '0', STR_PAD_LEFT)) as $x) echo '<i>' . $x . '</i>'; ?></b></div>
<?php foreach (['today' => ['users', 'Visit Today'], 'hits' => ['bars', 'Hits Today'], 'online' => ['', "Who's Online"]] as $k => $l) if (incc("cnt_$k")) echo '<div class="fsi' . ($l[0] ? '' : ' on') . '">' . ($l[0] ? incc_ic($l[0]) : '<i class="dot"></i>') . '<span>' . esc_html($l[1]) . '</span><b class="notranslate" data-k="' . $k . '">' . (int) max(1, $c[$k]) . '</b></div>'; endif; ?></div><?php endif;
if ($lay === 'columns') : ?><div class="fcols"><div class="fc1"><?php echo $flogo, incc_p(incc('ftr_about')), $social; ?></div><div><h2 class="fh">Quick links</h2><?php echo $fmenu; ?></div><div><h2 class="fh">Contact</h2><ul class="fct"><?php if (incc('co_address')) echo '<li>' . incc_ic('pin') . '<span>' . esc_html(incc('co_address')) . '</span></li>'; if (incc('co_phone')) echo '<li>' . incc_ic('phone') . '<span>' . incc_link(incc('co_phone')) . '</span></li>'; if (incc('co_email')) echo '<li>' . incc_ic('mail') . '<span>' . incc_link(incc('co_email')) . '</span></li>'; if (incc('co_hours')) echo '<li>' . incc_ic('clock') . '<span>' . esc_html(incc('co_hours')) . '</span></li>'; ?></ul></div></div>
<?php else : ?><div class="fb"><?php echo $flogo, $fmenu, $social; ?></div><?php endif; ?>
<div class="fcopy"><p class="cp"><?php echo esc_html(str_replace('{year}', wp_date('Y'), incc('copyright'))); ?></p><?php if (incc('dev_name')) { $n = esc_html(incc('dev_name')); echo '<p class="dev">' . esc_html(incc('dev_text')) . ' ' . (incc('dev_url') ? '<a href="' . esc_url(incc('dev_url')) . '" target="_blank" rel="noopener">' . $n . '</a>' : $n) . '</p>'; } ?></div>
</div></footer>
<?php if (incc('show_top')) : ?><a id="totop" href="#main" aria-label="Back to top"><?php echo incc_ic('up'); ?></a><?php endif; ?>
<?php if (incc('tr_on')) : ?><div id="gte"></div><?php endif; ?>
<?php wp_footer(); ?>
</body></html>
