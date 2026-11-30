<?php
/**
 * The block components' stylesheets, registered with the block that loads them, and every
 * theme asset's version.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers every component stylesheet with the block it styles.
 */
function dtstheme_register_component_styles(): void {
	foreach ( DTSTHEME_COMPONENT_STYLES as $block_name => $components ) {
		array_walk(
			$components,
			static fn ( string $component ) => dtstheme_register_component_style( $block_name, $component )
		);
	}
}

/**
 * Registers one component stylesheet with the block it styles.
 *
 * Block stylesheets print before WordPress's global styles, so a component's main selector names
 * its block too (.wp-block-group.site-section): two classes outrank WordPress's one-class layout
 * rules (.has-global-padding) wherever they print. A dependency on "global-styles" would fix the
 * order instead, but that handle is registered only after the blocks render, and WordPress logs
 * a notice for it.
 *
 * @param string $block_name The block whose appearance loads the stylesheet.
 * @param string $component  The component's name, also its file name.
 */
function dtstheme_register_component_style( string $block_name, string $component ): void {
	$stylesheet = 'assets/css/components/' . $component . '.css';
	wp_enqueue_block_style(
		$block_name,
		array(
			'handle' => 'dtstheme-' . $component,
			'src'    => get_theme_file_uri( $stylesheet ),
			'path'   => get_theme_file_path( $stylesheet ),
			'ver'    => dtstheme_asset_version( $stylesheet ),
		)
	);
}
add_action( 'init', 'dtstheme_register_component_styles' );

/**
 * A theme asset's version for its address (stylesheets, the video script): a fingerprint of its
 * contents, so a changed file gets a new address and reaches browsers and caches that kept the old
 * one, with no version number to remember to raise. The theme's own version once labeled them all and stayed the same through
 * many changes, so the Site Editor, which loads these files by address, showed an old look until
 * the browser's copy was bypassed (found 2026-11-12). Reading a small file on each
 * request costs far less than serving a stale look; a stylesheet that cannot be read is labeled
 * with the theme's version instead.
 *
 * @param string $asset The file's path within the theme.
 * @return string The version.
 */
function dtstheme_asset_version( string $asset ): string {
	$fingerprint = md5_file( get_theme_file_path( $asset ) );
	if ( false !== $fingerprint ) {
		return $fingerprint;
	}
	$theme_version = wp_get_theme()->get( 'Version' );
	return is_string( $theme_version ) ? $theme_version : '';
}
