<?php
defined('ABSPATH') || exit;
add_action('admin_menu', function () { add_submenu_page('incc', 'Guide', 'Guide', 'edit_pages', 'incc-help', 'incc_help_page'); }, 50);
function incc_help_page() {
	incc_admin_head('Guide');
	$s = [
		'Colours, fonts and layout' => 'Theme Options → Design. Pick a colour preset or "Custom", then the fonts, corner style, width and button style. Header and Footer tabs change their layouts.',
		'Logo' => 'Theme Options → General. Use a light logo for the header over pictures and, if you like, a dark one for the white header shown when scrolling.',
		'Pages' => 'Pages → edit any page. Add theme blocks from the "Innovative NextGen" group: Hero Slider, Services, Testimonials, FAQ, Careers, Team, Partners, Documents, Product Table, Locations, Gallery and Contact. Each block has settings in the right sidebar.',
		'Slider, team, products and other lists' => 'Use the items in the left menu (Slider, Services, Testimonials, FAQ, Jobs, Team, Partners, Documents, Products, Locations, Gallery). Drag rows to change their order.',
		'Page banner' => 'When editing a page, scroll to "Page banner" under the editor to set its picture, colour, height and shape, or to hide it.',
		'Menus' => 'Appearance → Menus. The theme uses a "Main menu" and a "Footer menu".',
		'Contact form' => 'Theme Options → Company & Contact. Every message is saved under "Messages" and sent by email. For reliable email use an SMTP plugin.',
		'Languages' => 'Theme Options → Languages. The language button uses Google Translate only after a visitor picks a language. The theme is ready for translation files in /languages.',
		'Careers' => 'Add jobs under Jobs. Add the Careers block to a page. Applications and CV files are saved under Jobs → Applications and sent by email (Theme Options → Careers). Jobs hide by themselves after their last date.',
		'Maintenance mode' => 'Theme Options → Maintenance Mode. Visitors see a "back soon" or "coming soon" page with an optional countdown; you still see the website while logged in.',
		'Cookie notice and WhatsApp' => 'Theme Options → Cookie Notice and WhatsApp. Tracking code pasted in the cookie settings runs only for visitors who press Accept.',
		'License and updates' => 'Theme Options → License & Updates. Enter your key once; new versions then appear in Dashboard → Updates.',
		'Your own changes' => 'Install the child theme from your download and put your CSS and PHP there, so updates never remove them.',
		'Back up your settings' => 'Theme Options → Import / Export.',
	];
	echo '<div class="card2">'; foreach ($s as $h => $t) echo '<h3>' . esc_html($h) . '</h3><p>' . esc_html($t) . '</p>'; echo '<p>Support and updates: <a href="https://innovativenextgen.com" target="_blank" rel="noopener">innovativenextgen.com</a></p></div></div>';
}
