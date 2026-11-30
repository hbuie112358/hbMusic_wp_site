<?php
/**
 * The menu: the link to the page being shown marked as current, and the script that closes
 * the open menu on a tap outside it.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The script that closes the open hamburger menu on a tap outside it, loaded only
 * where a navigation block is rendered, and its handle.
 */
const DTSTHEME_MENU_CLOSE_SCRIPT = 'assets/js/menu-close-outside.js';
const DTSTHEME_MENU_CLOSE_HANDLE = 'dtstheme-menu-close-outside';

/**
 * Marks the menu link to the page being shown as the current page (aria-current="page"), which
 * the header underlines and screen readers announce. WordPress marks only links that
 * point to a page by its ID; the header's menu links are addresses, so they are compared by path.
 *
 * @param string               $block_content The menu link's HTML.
 * @param array<string, mixed> $block         The menu link block, with its "url" attribute.
 * @return string The HTML, marked if the link leads to the page being shown.
 */
function dtstheme_mark_current_menu_link( string $block_content, array $block ): string {
	$attributes = is_array( $block['attrs'] ?? null ) ? $block['attrs'] : array();
	$link_url   = is_string( $attributes['url'] ?? null ) ? $attributes['url'] : '';
	$link_path  = dtstheme_site_path( $link_url );
	if ( null === $link_path || dtstheme_requested_path() !== $link_path ) {
		return $block_content;
	}
	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag( array( 'tag_name' => 'a' ) ) ) {
		$tags->set_attribute( 'aria-current', 'page' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'dtstheme_mark_current_menu_link', 10, 2 );

/**
 * A link's path within this site, without slashes at either end and in lower case ("" for the home
 * page), or null for an empty link or one to another site.
 *
 * @param string $url The link, absolute or starting with "/".
 * @return string|null The path, or null.
 */
function dtstheme_site_path( string $url ): ?string {
	if ( '' === $url ) {
		return null;
	}
	$link_host = wp_parse_url( $url, PHP_URL_HOST );
	if ( is_string( $link_host ) && wp_parse_url( home_url(), PHP_URL_HOST ) !== $link_host ) {
		return null;
	}
	$link_path = wp_parse_url( $url, PHP_URL_PATH );
	$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$link_path = is_string( $link_path ) ? $link_path : '/';
	$home_path = is_string( $home_path ) ? $home_path : '/';
	if ( str_starts_with( $link_path, $home_path ) ) {
		$link_path = substr( $link_path, strlen( $home_path ) );
	}
	return strtolower( trim( $link_path, '/' ) );
}

/**
 * The path of the page being shown, in the same form as dtstheme_site_path().
 *
 * @return string The path ("" for the home page).
 */
function dtstheme_requested_path(): string {
	global $wp;
	return $wp instanceof WP ? strtolower( trim( $wp->request, '/' ) ) : '';
}

/**
 * Loads the menu's close-on-tap script with the first navigation block on the page, as a module at
 * the end of the page, labeled by its contents' fingerprint; the block's markup passes unchanged.
 * A block theme draws the page's blocks before printing its head, so a module queued here is
 * still printed.
 *
 * @param string $block_content The navigation block's markup.
 * @return string The same markup.
 */
function dtstheme_enqueue_menu_close_script( string $block_content ): string {
	wp_enqueue_script_module(
		DTSTHEME_MENU_CLOSE_HANDLE,
		get_theme_file_uri( DTSTHEME_MENU_CLOSE_SCRIPT ),
		array(),
		dtstheme_asset_version( DTSTHEME_MENU_CLOSE_SCRIPT ),
		DTSTHEME_SCRIPT_MODULE_ARGS
	);
	return $block_content;
}
add_filter( 'render_block_core/navigation', 'dtstheme_enqueue_menu_close_script' );
