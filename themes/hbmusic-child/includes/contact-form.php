<?php
/**
 * The contact form: its stylesheet, Contact Form 7's own files and Cloudflare's script, each
 * loaded only on a page with the form.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The form stylesheet, which is loaded by page rather than by block: Contact Form 7's forms are
 * shortcodes, not blocks.
 */
const DTSTHEME_FORM_STYLESHEET = 'assets/css/components/form.css';

/**
 * Loads the form stylesheet on pages with a form only (see dtstheme_page_has_contact_form()).
 */
function dtstheme_enqueue_form_style(): void {
	if ( ! dtstheme_page_has_contact_form() ) {
		return;
	}
	wp_enqueue_style( 'dtstheme-form', get_theme_file_uri( DTSTHEME_FORM_STYLESHEET ), array(), dtstheme_asset_version( DTSTHEME_FORM_STYLESHEET ) );
	wp_style_add_data( 'dtstheme-form', 'path', get_theme_file_path( DTSTHEME_FORM_STYLESHEET ) );
}
add_action( 'wp_enqueue_scripts', 'dtstheme_enqueue_form_style' );

/**
 * Tells whether the page being shown has the contact form.
 *
 * Contact Form 7 and Cloudflare's script otherwise load on every page, which slows pages without a
 * form and sends visitors who never see one to Cloudflare (handbook 12, 8.4, 10.2).
 *
 * @return bool True on a page with the form.
 */
function dtstheme_page_has_contact_form(): bool {
	return is_singular() && has_shortcode( (string) get_post_field( 'post_content' ), 'contact-form-7' );
}
add_filter( 'wpcf7_load_js', 'dtstheme_page_has_contact_form' );
add_filter( 'wpcf7_load_css', 'dtstheme_page_has_contact_form' );

/**
 * Removes Cloudflare's script from pages without the contact form.
 *
 * Contact Form 7's own loading filters do not cover this script. It runs at priority 11 because the
 * plugin adds the script at the default 10.
 */
function dtstheme_remove_turnstile_script_without_form(): void {
	if ( ! dtstheme_page_has_contact_form() ) {
		wp_dequeue_script( 'cloudflare-turnstile' );
	}
}
add_action( 'wp_enqueue_scripts', 'dtstheme_remove_turnstile_script_without_form', 11 );
