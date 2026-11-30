<?php
/**
 * The page templates' descriptions in the Editing Help plugin's guide.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * What each page template does, for the Editing Help plugin's guide (handbook H89): theme.json can
 * name a template but not describe it, so the lines come from here, keyed by the template's slug
 * ("page" is WordPress's default page template).
 *
 * @param mixed $descriptions The descriptions so far (an array of slug => line).
 * @return array<mixed> The descriptions, with this theme's.
 */
function dtstheme_describe_page_templates( mixed $descriptions ): array {
	$descriptions = is_array( $descriptions ) ? $descriptions : array();
	return array_merge(
		$descriptions,
		array(
			'page'                              => __( "The WordPress default: shows the page's default title as a heading at the top.", 'dts-theme' ),
			'page-no-title'                     => __( 'Leaves out the title that the WordPress default page would show at the top, for a page whose first section has a title that you specify, such as a home page.', 'dts-theme' ),
			'page-with-call-to-action'          => __( 'Like the WordPress default page, with the call to action panel added at the end.', 'dts-theme' ),
			'page-no-title-with-call-to-action' => __( 'Leaves out the title that the WordPress default page would show at the top, and adds the call to action panel at the end.', 'dts-theme' ),
		)
	);
}
add_filter( 'editinghelp_template_descriptions', 'dtstheme_describe_page_templates' );
