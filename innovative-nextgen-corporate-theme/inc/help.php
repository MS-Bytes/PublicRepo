<?php
defined('ABSPATH') || exit;
add_action('admin_menu', function () { add_submenu_page('incc', 'Guide', 'Guide', 'edit_pages', 'incc-help', 'incc_help_page'); }, 50);
function incc_help_page() {
	incc_admin_head('Guide');
	$s = [
		'Colours, fonts and layout' => 'Theme Options → Design. Pick a colour preset or "Custom", then the fonts, corner style, width and button style. Header and Footer tabs change their layouts.',
		'Logo' => 'Theme Options → General. Use a light logo for the header over pictures and, if you like, a dark one for the white header shown when scrolling.',
		'Pages' => 'Pages → edit any page. Add theme blocks from the "Innovative NextGen" group: Hero Slider, Team, Partners, Documents, Product Table, Locations, Gallery and Contact. Each block has settings in the right sidebar.',
		'Slider, team, products and other lists' => 'Use the items in the left menu (Slider, Team, Partners, Documents, Products, Locations, Gallery). Drag rows to change their order.',
		'Page banner' => 'When editing a page, scroll to "Page banner" under the editor to set its picture, colour, height and shape, or to hide it.',
		'Menus' => 'Appearance → Menus. The theme uses a "Main menu" and a "Footer menu".',
		'Contact form' => 'Theme Options → Company & Contact. Every message is saved under "Messages" and sent by email. For reliable email use an SMTP plugin.',
		'Languages' => 'Theme Options → Languages. The language button uses Google Translate only after a visitor picks a language. The theme is ready for translation files in /languages.',
		'Back up your settings' => 'Theme Options → Import / Export.',
	];
	echo '<div class="card2">'; foreach ($s as $h => $t) echo '<h3>' . esc_html($h) . '</h3><p>' . esc_html($t) . '</p>'; echo '<p>Support and updates: <a href="https://innovativenextgen.com" target="_blank" rel="noopener">innovativenextgen.com</a></p></div></div>';
}
