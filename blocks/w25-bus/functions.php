<?php
/**
 * W25 Bus block helpers.
 *
 * Loads the YouTube Light Embed assets when this block is on the page.
 * The plugin only enqueues those assets for its own block.
 *
 * @package wmde-25-years-wikipedia
 */

/**
 * Main plugin file, when YouTube Light Embed is active.
 *
 * @return string
 */
function w25_bus_youtube_light_embed_plugin_file()
{
	global $YouTubeLightEmbed;

	if (!isset($YouTubeLightEmbed) || !is_object($YouTubeLightEmbed)) {
		return '';
	}

	try {
		$reflection = new ReflectionClass($YouTubeLightEmbed);
	} catch (ReflectionException $exception) {
		return '';
	}

	$file = $reflection->getFileName();

	return is_string($file) ? $file : '';
}

/**
 * Enqueue the plugin stylesheet, script, and consent config.
 *
 * Accept stores the same localStorage flag the plugin uses (`ytle-disclaimer`)
 * and only then inserts the youtube-nocookie iframe.
 */
function w25_bus_enqueue_youtube_light_embed()
{
	if (!has_block('acf/w25-bus')) {
		return;
	}

	if (wp_script_is('youtube-light-embed', 'enqueued') || wp_script_is('youtube-light-embed', 'done')) {
		return;
	}

	global $YouTubeLightEmbed;

	if (!isset($YouTubeLightEmbed) || !is_object($YouTubeLightEmbed)) {
		return;
	}

	$plugin_file = w25_bus_youtube_light_embed_plugin_file();
	if ($plugin_file === '') {
		return;
	}

	if (!is_array($YouTubeLightEmbed->options)) {
		$YouTubeLightEmbed->get_options();
	}

	$options = $YouTubeLightEmbed->options;
	$base = plugin_dir_url($plugin_file);
	$version = defined('YTLE_VERSION') ? YTLE_VERSION : null;

	$background = sanitize_hex_color($options['disclaimer_bg_color']);
	$foreground = sanitize_hex_color($options['disclaimer_color']);
	if (!$background) {
		$background = '#ea3324';
	}
	if (!$foreground) {
		$foreground = '#ffffff';
	}

	wp_enqueue_style('youtube-light-embed', $base . 'css/youtube-light-embed.css', [], $version);
	wp_add_inline_style(
		'youtube-light-embed',
		':root { --ytleBG: ' . $background . '; --ytleTXT: ' . $foreground . ';}'
	);

	wp_enqueue_script(
		'youtube-light-embed',
		$base . 'js/youtube-light-embed.js',
		[],
		$version,
		[
			'in_footer' => true,
			'strategy' => 'defer',
		]
	);

	$config = wp_json_encode(
		[
			'poster' => $base . 'poster.php',
			'disclaimer' => $options['disclaimer'],
			'deny' => $options['deny_button'],
			'accept' => $options['accept_button'],
			'play' => $options['play_label'],
		]
	);

	wp_add_inline_script('youtube-light-embed', 'window.YouTubeLightEmbed = ' . $config . ';', 'before');
}
add_action('wp_enqueue_scripts', 'w25_bus_enqueue_youtube_light_embed', 20);
