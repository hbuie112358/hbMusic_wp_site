<?php
/**
 * The child theme's functions.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The theme's component stylesheets (assets/css/components/), listed under the block
 * whose appearance on a page loads them. WordPress then adds a component's styles only to pages
 * that have that block, and inlines them, so a page costs no extra request. A new component is
 * one file and its name here.
 */
const DTSTHEME_COMPONENT_STYLES = array(
	'core/template-part' => array( 'site-header', 'site-footer' ),
	'core/group'         => array( 'texture', 'site-panel', 'site-hero', 'site-section', 'site-features', 'site-cta', 'site-carousel' ),
	'core/paragraph'     => array( 'site-media', 'site-lead' ),
	'core/button'        => array( 'buttons' ),
	'core/heading'       => array( 'headings' ),
	'core/post-title'    => array( 'headings' ),
	'core/media-text'    => array( 'media-text' ),
);

/**
 * What the two video scripts share: a script module both import by this name, which WordPress's
 * import map turns into the file's versioned address. Named for DTS's shared theme code, not for
 * one site: the scripts' import lines and the type check's settings in tools/ repeat the name,
 * and the tools name no site.
 */
const DTSTHEME_VIDEO_SHARED_SCRIPT = 'assets/js/video-shared.js';
const DTSTHEME_VIDEO_SHARED_MODULE = '@dts-theme/video-shared';

/**
 * The theme's scripts load as script modules at the end of the page: modules
 * are strict, run once, and wait for the page to be read, as the deferred classic scripts did.
 */
const DTSTHEME_SCRIPT_MODULE_ARGS = array( 'in_footer' => true );

// The site's own facts (its old addresses, organization, areas served and outside sources) are
// settings in the theme's site-facts.json, and its own translated text (the guide's link example)
// is in includes/site-text.php: the parts a new site replaces.
require_once __DIR__ . '/includes/class-dtstheme-site-facts-error.php';
require_once __DIR__ . '/includes/class-dtstheme-site-facts.php';
require_once __DIR__ . '/includes/class-dtstheme-site-facts-hooks.php';
require_once __DIR__ . '/includes/site-facts-handlers.php';
require_once __DIR__ . '/includes/site-text.php';
require_once __DIR__ . '/includes/enum-dtstheme-carousel-scan.php';
require_once __DIR__ . '/includes/video-facade.php';

( new Dtstheme_Site_Facts_Hooks( Dtstheme_Site_Facts::from_file( __DIR__ . '/site-facts.json' ) ) )->register();

// The theme's other jobs, one file each. The order keeps each hook's callbacks in the order they
// had in one file: video-facade.php's player replacement runs before the carousels are named, and
// its outside sources come before the site's.
require_once __DIR__ . '/includes/assets.php';
require_once __DIR__ . '/includes/contact-form.php';
require_once __DIR__ . '/includes/menu.php';
require_once __DIR__ . '/includes/carousels.php';
require_once __DIR__ . '/includes/embeds.php';
require_once __DIR__ . '/includes/privacy-link.php';
require_once __DIR__ . '/includes/video-players.php';
require_once __DIR__ . '/includes/editing-guide.php';
