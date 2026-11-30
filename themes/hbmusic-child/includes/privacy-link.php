<?php
/**
 * The footer's Privacy Policy link, pointed at the page chosen in Settings → Privacy.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The class that marks the footer's Privacy Policy link (parts/footer.html), whose address the
 * theme fills in from Settings → Privacy (dtstheme_link_privacy_policy()).
 */
const DTSTHEME_PRIVACY_LINK_CLASS = 'site-privacy-link';

/**
 * Points the marked Privacy Policy link at the page chosen in Settings → Privacy, whatever that
 * page's address (a fixed /privacy-policy/ once opened WordPress's old draft on staging).
 * Without a chosen, published privacy page, WordPress gives no address, and the paragraph holding
 * the link is left out, so the footer never links to a missing page. Done while the page is
 * rendered, so a footer edited in the Site Editor still follows the setting as long as the link
 * keeps its class; a link whose class was removed there keeps the footer's placeholder address
 * ("#"), which nothing here can notice, a known limit accepted at review.
 *
 * @param string $block_content The paragraph's HTML.
 * @return string The HTML with the link's address set, or nothing when there is no privacy page.
 */
function dtstheme_link_privacy_policy( string $block_content ): string {
	$tags = dtstheme_find_privacy_link( $block_content );
	if ( null === $tags ) {
		return $block_content;
	}
	$privacy_policy_url = get_privacy_policy_url();
	if ( '' === $privacy_policy_url ) {
		return '';
	}
	$tags->set_attribute( 'href', $privacy_policy_url );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/paragraph', 'dtstheme_link_privacy_policy' );

/**
 * Finds the marked Privacy Policy link in a paragraph. Every paragraph of every page passes through
 * the filter above, so a plain text search lets almost all of them through before an HTML reader is
 * even created; only the footer's paragraph is parsed.
 *
 * @param string $block_content The paragraph's HTML.
 * @return WP_HTML_Tag_Processor|null The reader, stopped on the link, or null if there is none.
 */
function dtstheme_find_privacy_link( string $block_content ): ?WP_HTML_Tag_Processor {
	if ( ! str_contains( $block_content, DTSTHEME_PRIVACY_LINK_CLASS ) ) {
		return null;
	}
	$tags            = new WP_HTML_Tag_Processor( $block_content );
	$has_marked_link = $tags->next_tag(
		array(
			'tag_name'   => 'a',
			'class_name' => DTSTHEME_PRIVACY_LINK_CLASS,
		)
	);
	return $has_marked_link ? $tags : null;
}
