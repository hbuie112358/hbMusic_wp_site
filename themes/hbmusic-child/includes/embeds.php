<?php
/**
 * Fixes for every embedded player (videos, maps): its title as plain text, and lazy loading.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Decodes an embedded video's title before WordPress escapes it for the player's title attribute,
 * which screen readers announce as the video's name (handbook 12, 7.4).
 *
 * WordPress 7.1 reads the title from the provider's player code still escaped (YouTube sends
 * "80&#39;s rock"), turns the apostrophe's entity into "&apos;", which its own escaping does not
 * recognize, and escapes it again (wp_filter_oembed_iframe_title_attribute()), so browsers read
 * "80&apos;s rock" (found 2026-11-12). Ampersands and quotation marks were not
 * affected. Decoded here, WordPress escapes the title once, as it should.
 *
 * @param string $title The title as WordPress read it from the player code.
 * @return string The title as plain text.
 */
function dtstheme_decode_embed_title( string $title ): string {
	return html_entity_decode( $title, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
}
add_filter( 'oembed_iframe_title_attribute', 'dtstheme_decode_embed_title' );

/**
 * Lazy-loads every embedded player in a page's content (videos, maps), the first ones included, so
 * one hidden in a carousel or further down the page loads only as the visitor nears it
 * (handbook 12, 8.5). WordPress leaves the first images and embeds of a page eager,
 * assuming they show at once, which on a page of videos is every video. Pictures keep WordPress's
 * own choice, so the first one, usually the largest at the top, still loads at once.
 *
 * @return string The loading value for every embedded frame.
 */
function dtstheme_lazy_load_embeds(): string {
	return 'lazy';
}
add_filter( 'wp_iframe_tag_add_loading_attr', 'dtstheme_lazy_load_embeds' );
