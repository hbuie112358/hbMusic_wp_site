<?php
/**
 * The YouTube players: which frames are one, the module the video scripts share, and the
 * script that lets only one play at a time.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The script that pauses embedded YouTube players so only one plays at a time, loaded
 * with the click-to-load videos on pages that have one (includes/video-facade.php); its handle; and
 * the addresses that count as a player.
 */
const DTSTHEME_VIDEO_PAUSE_SCRIPT   = 'assets/js/video-pause.js';
const DTSTHEME_VIDEO_PAUSE_HANDLE   = 'dtstheme-video-pause';
const DTSTHEME_YOUTUBE_PLAYER_HOSTS = array( 'www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com' );

/**
 * Whether an address is a YouTube player's (an embed address on one of YouTube's hosts).
 *
 * @param string $address A frame's address.
 * @return bool Whether it is a YouTube player.
 */
function dtstheme_is_youtube_player( string $address ): bool {
	$host = wp_parse_url( $address, PHP_URL_HOST );
	$path = wp_parse_url( $address, PHP_URL_PATH );
	return in_array( $host, DTSTHEME_YOUTUBE_PLAYER_HOSTS, true ) && is_string( $path ) && str_starts_with( $path, '/embed/' );
}

/**
 * Registers the module the two video scripts share, labeled by its contents' fingerprint. Each
 * script that imports it registers it first, so it is read only on pages with a video; WordPress
 * ignores a second registration.
 */
function dtstheme_register_video_shared_module(): void {
	wp_register_script_module(
		DTSTHEME_VIDEO_SHARED_MODULE,
		get_theme_file_uri( DTSTHEME_VIDEO_SHARED_SCRIPT ),
		array(),
		dtstheme_asset_version( DTSTHEME_VIDEO_SHARED_SCRIPT ),
		DTSTHEME_SCRIPT_MODULE_ARGS
	);
}

/**
 * Loads the video script as a module at the end of the page, labeled by its contents' fingerprint.
 */
function dtstheme_enqueue_video_pause_script(): void {
	dtstheme_register_video_shared_module();
	wp_enqueue_script_module(
		DTSTHEME_VIDEO_PAUSE_HANDLE,
		get_theme_file_uri( DTSTHEME_VIDEO_PAUSE_SCRIPT ),
		array( DTSTHEME_VIDEO_SHARED_MODULE ),
		dtstheme_asset_version( DTSTHEME_VIDEO_PAUSE_SCRIPT ),
		DTSTHEME_SCRIPT_MODULE_ARGS
	);
}
