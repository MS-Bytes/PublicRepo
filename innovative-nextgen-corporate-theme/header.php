<?php defined('ABSPATH') || exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="<?php echo esc_attr(incc_colors()['dark']); ?>">
<?php echo incc_mode_script(); ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e('Skip to content', 'inc-corporate'); ?></a>
<?php if (incc('pre_on')) : ?>
<div id="pre" style="background:<?php echo esc_attr(incc('pre_bg')); ?>" aria-hidden="true"><div class="notranslate"><?php echo incc_img(incc('pre_image'), 'full', ['loading' => 'eager', 'alt' => '']); ?><span class="pb"><i></i></span></div></div>
<script>(function(p,o){try{if(o&&sessionStorage.mp){p.remove();return}sessionStorage.mp=1}catch(e){}var b=p.querySelector('.pb i'),v=0,s=Date.now(),d;function w(x){v=x;b.style.width=x+'%'}var t=setInterval(function(){w(v+(90-v)*.09)},60);function f(){if(d)return;d=1;setTimeout(function(){clearInterval(t);w(100);setTimeout(function(){p.className='out';setTimeout(function(){p.remove()},450)},320)},Math.max(0,700-(Date.now()-s)))}if(document.readyState==='complete')f();addEventListener('load',f);setTimeout(f,4000)})(document.getElementById('pre'),<?php echo incc('pre_once') ? 1 : 0; ?>)</script>
<?php endif; ?>
<header class="hdr"><div class="container">
<div class="hdr-main"><?php $logo = incc('logo') ? incc_img(incc('logo'), 'medium', ['loading' => 'eager', 'alt' => get_bloginfo('name'), 'sizes' => '135px', 'class' => 'ld']) : '<span class="ltxt">' . esc_html(get_bloginfo('name')) . '</span>'; ?><a class="logo<?php echo incc('logo_light') ? ' has-ll' : ''; ?>" href="<?php echo esc_url(home_url('/')); ?>"><?php echo $logo; if (incc('logo_light')) echo incc_img(incc('logo_light'), 'medium', ['loading' => 'lazy', 'alt' => '', 'sizes' => '135px', 'class' => 'll']); ?></a>
<nav class="nav" id="nav" aria-label="<?php esc_attr_e('Main', 'inc-corporate'); ?>"><button class="navx" aria-label="<?php esc_attr_e('Close menu', 'inc-corporate'); ?>"><span class="nb"><svg viewBox="0 0 10 16" aria-hidden="true"><path d="M8 2L2 8l6 6"/></svg></span><span class="nt"><?php esc_html_e('Back', 'inc-corporate'); ?></span></button><?php wp_nav_menu(['theme_location' => 'main', 'container' => false, 'menu_class' => 'm', 'fallback_cb' => false, 'depth' => 3]); ?></nav>
<div class="hact"><?php if (incc('show_search')) : ?><button class="hbtn sbtn" aria-label="<?php esc_attr_e('Search', 'inc-corporate'); ?>" aria-expanded="false" aria-controls="sbox"><?php echo incc_ic('search'); ?></button><?php endif; if (incc('show_theme')) : ?><button class="hbtn tbtn" aria-label="<?php esc_attr_e('Light or dark mode', 'inc-corporate'); ?>" title="<?php esc_attr_e('Light / Dark', 'inc-corporate'); ?>"><svg class="moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 14.5A9 9 0 0 1 9.5 3a9 9 0 1 0 11.5 11.5z"/></svg><svg class="sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 1.5v3M12 19.5v3M1.5 12h3M19.5 12h3M4.6 4.6l2.1 2.1M17.3 17.3l2.1 2.1M4.6 19.4l2.1-2.1M17.3 6.7l2.1-2.1"/></svg></button><?php endif; if (incc('tr_on') && ($L = incc_langs())) : ?><div class="lng notranslate" translate="no"><button class="hbtn lbtn" aria-haspopup="true" aria-expanded="false" aria-controls="trl" aria-label="<?php esc_attr_e('Language', 'inc-corporate'); ?>" title="<?php $L0 = current(array_filter($L, fn($x) => $x['c'] === 'en')) ?: $L[0]; echo esc_attr($L0['n']); ?>"><span class="lcur"><?php echo incc_lang_badge($L0); ?></span><svg class="car" viewBox="0 0 10 6" aria-hidden="true"><path d="M1 1l4 4 4-4"/></svg></button><ul id="trl" class="lmenu" hidden><?php foreach ($L as $l) echo '<li><button data-l="' . esc_attr($l['c']) . '" title="' . esc_attr($l['n']) . '"><span class="lb">' . incc_lang_badge($l) . '</span><span class="ln">' . esc_html($l['n']) . '</span><svg class="ok" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8.500l3 3 7-7"/></svg></button></li>'; ?></ul></div><?php endif; ?>
<?php if (incc('hdr_btn') && incc('hdr_btn_url')) echo incc_btn(incc('hdr_btn'), incc('hdr_btn_url'), 'hcta'); ?>
<button class="burger" aria-label="<?php esc_attr_e('Open menu', 'inc-corporate'); ?>" aria-controls="nav"><i></i><i></i><i></i></button></div></div>
<?php if (incc('show_search')) : ?><div class="sbox" id="sbox" hidden><form class="hsearch" action="<?php echo esc_url(home_url('/')); ?>" role="search"><?php echo incc_ic('search'); ?><input type="search" name="s" placeholder="<?php esc_attr_e('Search the website ...', 'inc-corporate'); ?>" aria-label="<?php esc_attr_e('Search', 'inc-corporate'); ?>" required minlength="2" value="<?php echo esc_attr(get_search_query(false)); ?>"><button class="btn"><?php esc_html_e('Search', 'inc-corporate'); ?></button></form></div><?php endif; ?>
</div></header><div class="shade"></div>
<main id="main">
