<?php
/**
 * What the site's facts (site-facts.json) drive, hooked by Dtstheme_Site_Facts_Hooks: the
 * outside sources, the old addresses' redirects and Yoast's organization data.
 *
 * @package dts-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds the outside sources the site's pages need (site-facts.json's outsideSources, each with its
 * reason there) to the Site Hardening plugin's Content-Security-Policy (handbook 12, 3.2),
 * keeping the sources other code added before. Hooked by Dtstheme_Site_Facts_Hooks.
 *
 * @param array<string, list<string>> $outside_sources The sources added so far, by directive.
 * @param array<string, list<string>> $site_sources    The site's own, by directive.
 * @return array<string, list<string>> The sources with the site's.
 */
function dtstheme_add_outside_sources( array $outside_sources, array $site_sources ): array {
	foreach ( $site_sources as $directive => $sources ) {
		$outside_sources[ $directive ] = array_merge( $outside_sources[ $directive ] ?? array(), $sources );
	}
	return $outside_sources;
}

/**
 * Forwards a request for an old page address to the page that replaced it, permanently (301), so
 * visitors arrive on the right page and search engines move the old page's standing to the new one.
 *
 * It runs before anything is shown, at priority 1, ahead of WordPress's own redirects
 * (redirect_canonical() and wp_old_slug_redirect(), both at 10 in wp-includes/default-filters.php):
 * an old page left in the database must not be shown instead. WordPress's request
 * path is relative to the site's address, and home_url() builds the target, so the theme names no
 * domain: the same theme runs on the dev site, staging and live. Hooked by
 * Dtstheme_Site_Facts_Hooks.
 *
 * @param array<string, string> $old_addresses Each old path and the path that replaced it (site-facts.json's oldAddresses).
 */
function dtstheme_redirect_old_address( array $old_addresses ): void {
	global $wp;
	$requested_path = $wp instanceof WP ? strtolower( $wp->request ) : '';
	$new_path       = $old_addresses[ $requested_path ] ?? null;
	if ( null === $new_path ) {
		return;
	}
	wp_safe_redirect( home_url( '/' . $new_path . '/' ), 301 );
	exit;
}

/**
 * Describes the site's organization in Yoast SEO's page data with its own types and the towns it
 * serves (site-facts.json's organizationTypes and areasServed), so search engines read
 * the same facts as the page text. Hooked by Dtstheme_Site_Facts_Hooks. Yoast's Local SEO add-on
 * would do this for a fee.
 *
 * Yoast builds the Organization only when its settings name a company with a logo; this adds to
 * that piece and keeps its name, logo and links. Its type is always "Organization" in Yoast 28.8
 * (src/generators/schema/organization.php), so the site's list includes it rather than being
 * merged with it. A site that serves no listed towns gets no empty areaServed.
 *
 * @param array<string, mixed> $organization Yoast's Organization piece.
 * @param Dtstheme_Site_Facts  $site_facts   The site's facts.
 * @return array<string, mixed> The piece with the site's types and areas served.
 */
function dtstheme_describe_organization( array $organization, Dtstheme_Site_Facts $site_facts ): array {
	$organization['@type'] = $site_facts->organization_types;
	return dtstheme_add_areas_served( $organization, $site_facts->areas_served );
}

/**
 * Adds the towns served to an organization's page data, each as a schema.org City. The towns come
 * in as a parameter, not read from the site's list here, so the same code serves a site with none:
 * its organization is returned unchanged, with no empty areaServed.
 *
 * @param array<string, mixed> $organization The organization's piece.
 * @param string[]             $towns        The towns served, possibly none.
 * @return array<string, mixed> The piece, with the towns if there are any.
 */
function dtstheme_add_areas_served( array $organization, array $towns ): array {
	if ( array() === $towns ) {
		return $organization;
	}
	$organization['areaServed'] = array_map(
		static fn ( string $town ): array => array(
			'@type' => 'City',
			'name'  => $town,
		),
		$towns
	);
	return $organization;
}
