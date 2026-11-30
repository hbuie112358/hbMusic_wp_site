<?php
/**
 * The carousels: reachable with the keyboard, named after a heading above them, described
 * as a carousel of slides, and the pattern's optional heading left out when empty.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The heading tags, as WordPress's tag processor names them (upper case).
 */
const DTSTHEME_HEADING_TAGS = array( 'H1', 'H2', 'H3', 'H4', 'H5', 'H6' );

/**
 * Makes every carousel (a group with the class site-carousel, site-carousel.css) reachable with the
 * Tab key, so a keyboard user can scroll it with the arrow keys (WCAG 2.1.1; axe's
 * scrollable-region-focusable). Added when the page is rendered, because an attribute the group
 * block does not know would make WordPress's editor flag the block as invalid.
 *
 * @param string $block_content The group's HTML.
 * @return string The HTML, with tabindex="0" on a carousel.
 */
function dtstheme_make_carousel_focusable( string $block_content ): string {
	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag() && $tags->has_class( 'site-carousel' ) && null === $tags->get_attribute( 'tabindex' ) ) {
		$tags->set_attribute( 'tabindex', '0' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', 'dtstheme_make_carousel_focusable' );

/**
 * Names each carousel after a heading directly above it, so screen readers announce "Tutorials" or
 * "Interviews" instead of the same "Videos" for every carousel on the page (one carousel
 * needs no heading, several may each have one). The carousel is linked to the heading
 * (aria-labelledby), which takes precedence over its own label; a carousel without a heading above
 * it keeps that label. Applied to the page's content as rendered, since a block does not know its
 * neighbors.
 *
 * @param string $block_content The page content's HTML.
 * @return string The HTML, with carousels after a heading linked to it.
 */
function dtstheme_name_carousels_after_headings( string $block_content ): string {
	$tags     = new WP_HTML_Tag_Processor( $block_content );
	$position = Dtstheme_Carousel_Scan::Elsewhere;
	while ( $tags->next_tag( array( 'tag_closers' => 'visit' ) ) ) {
		$position = dtstheme_scan_for_carousel( $tags, $position );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-content', 'dtstheme_name_carousels_after_headings' );

/**
 * Advances the scan by the tag at the processor's position, linking a carousel that directly
 * follows a heading.
 *
 * @param WP_HTML_Tag_Processor  $tags     The processor, at an opening or closing tag.
 * @param Dtstheme_Carousel_Scan $position Where the scan stood before this tag.
 * @return Dtstheme_Carousel_Scan Where it stands after it.
 */
function dtstheme_scan_for_carousel( WP_HTML_Tag_Processor $tags, Dtstheme_Carousel_Scan $position ): Dtstheme_Carousel_Scan {
	if ( in_array( $tags->get_tag(), DTSTHEME_HEADING_TAGS, true ) ) {
		return dtstheme_scan_heading( $tags );
	}
	if ( Dtstheme_Carousel_Scan::InHeading === $position ) {
		return $position;
	}
	if ( Dtstheme_Carousel_Scan::AfterHeading === $position && ! $tags->is_tag_closer() && true === $tags->has_class( 'site-carousel' ) ) {
		dtstheme_link_carousel_to_heading( $tags );
	}
	return Dtstheme_Carousel_Scan::Elsewhere;
}

/**
 * At a heading's opening tag, bookmarks it and enters it; at its closing tag, the scan is directly
 * after it.
 *
 * @param WP_HTML_Tag_Processor $tags The processor, at a heading's opening or closing tag.
 * @return Dtstheme_Carousel_Scan Where the scan stands.
 */
function dtstheme_scan_heading( WP_HTML_Tag_Processor $tags ): Dtstheme_Carousel_Scan {
	if ( $tags->is_tag_closer() ) {
		return Dtstheme_Carousel_Scan::AfterHeading;
	}
	$tags->set_bookmark( 'heading' );
	return Dtstheme_Carousel_Scan::InHeading;
}

/**
 * Links the carousel at the processor's position to the heading bookmarked as "heading": gives
 * the heading an id if it has none, points the carousel's aria-labelledby at it and removes the
 * carousel's own label, which the heading replaces.
 *
 * @param WP_HTML_Tag_Processor $tags The processor, at the carousel's opening tag.
 */
function dtstheme_link_carousel_to_heading( WP_HTML_Tag_Processor $tags ): void {
	$tags->set_bookmark( 'carousel' );
	$tags->seek( 'heading' );
	$heading_id = $tags->get_attribute( 'id' );
	if ( ! is_string( $heading_id ) || '' === $heading_id ) {
		$heading_id = wp_unique_id( 'site-carousel-heading-' );
		$tags->set_attribute( 'id', $heading_id );
	}
	$tags->seek( 'carousel' );
	$tags->set_attribute( 'aria-labelledby', $heading_id );
	$tags->remove_attribute( 'aria-label' );
	$tags->release_bookmark( 'carousel' );
}

/**
 * Leaves a heading without text out of the page. An empty heading takes up space as a blank gap
 * and is announced by screen readers as a heading with nothing in it (an accessibility error).
 * The video carousel pattern starts with an empty, optional heading (invisible when
 * unused), which the editor shows only as its hint text. Removed before the page's content is
 * rendered as a whole, so a carousel below it keeps its own name.
 *
 * @param string $block_content The heading's HTML.
 * @return string The HTML, or nothing for a heading without text.
 */
function dtstheme_drop_empty_heading( string $block_content ): string {
	$text = html_entity_decode( wp_strip_all_tags( $block_content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return '' === trim( $text, " \t\n\r\0\x0B\u{00A0}" ) ? '' : $block_content;
}
add_filter( 'render_block_core/heading', 'dtstheme_drop_empty_heading' );

/**
 * Describes a carousel the way the W3C's carousel pattern does (WAI-ARIA Authoring Practices), so
 * screen readers announce "Videos, carousel" and, for each slide, "slide 2 of 3" (so the carousel
 * says what it is). Each direct child of the carousel is a slide; a slide that
 * is a bare video frame keeps its own role, since a frame cannot take another. Markup the HTML
 * processor cannot parse is left as it is.
 *
 * @param string $block_content The group's HTML.
 * @return string The HTML, with a carousel and its slides described.
 */
function dtstheme_describe_carousel( string $block_content ): string {
	$slide_count = dtstheme_count_carousel_slides( $block_content );
	if ( 0 === $slide_count ) {
		return $block_content;
	}
	$tags = WP_HTML_Processor::create_fragment( $block_content );
	if ( null === $tags || ! $tags->next_tag() ) {
		return $block_content;
	}
	/* translators: How a screen reader describes the kind of region a carousel is. */
	$tags->set_attribute( 'aria-roledescription', __( 'carousel', 'dts-theme' ) );
	$slide_depth = $tags->get_current_depth() + 1;
	$slide       = 0;
	while ( $tags->next_tag() ) {
		if ( $tags->get_current_depth() === $slide_depth ) {
			dtstheme_describe_slide( $tags, ++$slide, $slide_count );
		}
	}
	return null === $tags->get_last_error() ? $tags->get_updated_html() : $block_content;
}
add_filter( 'render_block_core/group', 'dtstheme_describe_carousel' );

/**
 * The number of slides (direct children) of the carousel that opens the given HTML, or 0 if the
 * HTML does not open with a carousel or cannot be parsed.
 *
 * @param string $block_content A group's HTML.
 * @return int The number of slides.
 */
function dtstheme_count_carousel_slides( string $block_content ): int {
	$tags = WP_HTML_Processor::create_fragment( $block_content );
	if ( null === $tags || ! $tags->next_tag() || true !== $tags->has_class( 'site-carousel' ) ) {
		return 0;
	}
	$slide_depth = $tags->get_current_depth() + 1;
	$slides      = 0;
	while ( $tags->next_tag() ) {
		$slides += $tags->get_current_depth() === $slide_depth ? 1 : 0;
	}
	return null === $tags->get_last_error() ? $slides : 0;
}

/**
 * Marks the slide at the processor's position as slide n of m.
 *
 * @param WP_HTML_Processor $tags        The processor, at a slide's opening tag.
 * @param int               $position    The slide's position, from 1.
 * @param int               $slide_count The number of slides.
 */
function dtstheme_describe_slide( WP_HTML_Processor $tags, int $position, int $slide_count ): void {
	if ( 'IFRAME' === $tags->get_tag() ) {
		return;
	}
	$tags->set_attribute( 'role', 'group' );
	/* translators: How a screen reader describes one item of a carousel. */
	$tags->set_attribute( 'aria-roledescription', __( 'slide', 'dts-theme' ) );
	/* translators: 1: the slide's position, 2: the number of slides. */
	$tags->set_attribute( 'aria-label', sprintf( __( '%1$d of %2$d', 'dts-theme' ), $position, $slide_count ) );
}
