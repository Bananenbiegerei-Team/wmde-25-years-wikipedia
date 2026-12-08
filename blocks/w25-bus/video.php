<?php
/**
 * YouTube Light Embed inside the bus block.
 *
 * Renders the plugin's own player template so the privacy disclaimer,
 * Accept button, and youtube-nocookie iframe stay in one place.
 * The video id is MEDIg7EzCVw.
 *
 * @package wmde-25-years-wikipedia
 */

$plugin_file = w25_bus_youtube_light_embed_plugin_file();
$template = $plugin_file ? dirname($plugin_file) . '/acf-block.php' : '';

if ($template === '' || !is_readable($template) || !function_exists('ytle_parse_youtube_url')) {
	return;
}

$video_url = 'https://www.youtube.com/watch?v=MEDIg7EzCVw';

$pre_load_video = function ($value, $post_id, $field) use ($video_url) {
	if (!is_array($field) || empty($field['name'])) {
		return $value;
	}

	if ($field['name'] === 'video_url') {
		return $video_url;
	}

	if ($field['name'] === 'video_ID') {
		return '';
	}

	return $value;
};

add_filter('acf/pre_load_value', $pre_load_video, 10, 3);
include $template;
remove_filter('acf/pre_load_value', $pre_load_video, 10);
