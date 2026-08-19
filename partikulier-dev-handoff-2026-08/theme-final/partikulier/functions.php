<?php
/**
 * Partikulier — Theme de portail immobilier.
 *
 * Zero jQuery. Cache de page integre. Conversion AVIF.
 * Schema.org JSON-LD. SEO/Geo/LLM-ready. Concu pour ESTATIK.
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PARTIKULIER_VERSION', '5.3.0' );
define( 'PARTIKULIER_DIR', get_template_directory() );
define( 'PARTIKULIER_URI', get_template_directory_uri() );
define( 'PARTIKULIER_ESTATIK_POST_TYPE', 'properties' );
define( 'PARTIKULIER_ESTATIK_TYPE_TAXONOMY', 'es_type' );
define( 'PARTIKULIER_ESTATIK_CATEGORY_TAXONOMY', 'es_category' );
define( 'PARTIKULIER_ESTATIK_LOCATION_TAXONOMY', 'es_location' );

/**
 * URL des annonces Estatik v4, avec un repli lisible avant l'initialisation du plugin.
 *
 * @return string
 */
function pk_properties_archive_url() {
	$url = get_post_type_archive_link( PARTIKULIER_ESTATIK_POST_TYPE );
	return $url ? $url : home_url( '/property/' );
}

/**
 * Chargement modulaire des modules du theme.
 */
$partikulier_modules = array(
	'/inc/class-theme-setup.php',
	'/inc/class-scripts.php',
	'/inc/class-optimization.php',
	'/inc/class-seo.php',
	'/inc/class-jsonld.php',
	'/inc/class-sitemap.php',
	'/inc/class-cache.php',
	'/inc/class-security.php',
	'/inc/class-avif.php',
	'/inc/class-geo.php',
	'/inc/class-form.php',
	'/inc/class-dashboard.php',
	'/inc/class-owner-insights.php',
	'/inc/class-estatik.php',
	'/inc/class-settings.php',
	'/inc/class-admin-shell.php',
	'/inc/class-customization.php',
	'/inc/class-whatsapp-verification.php',
	'/inc/class-buyer-qualification.php',
	'/inc/class-lead-retention.php',
	'/inc/class-leads-admin.php',
	'/inc/class-premium.php',
	'/inc/class-localization.php',
	'/inc/class-saved-alerts.php',
	'/inc/class-automation-bridge.php',
	'/inc/class-payment-foundation.php',
	'/templates/parts/menu.php',
);

foreach ( $partikulier_modules as $module ) {
	$file = PARTIKULIER_DIR . $module;
	if ( file_exists( $file ) ) {
		require_once $file;
	}
}

/**
 * Pagination accessible utilisée par les archives et le fallback index.php.
 */
if ( ! function_exists( 'pk_pagination' ) ) {
	function pk_pagination() {
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Précédent', 'partikulier' ),
				'next_text' => __( 'Suivant', 'partikulier' ),
			)
		);
	}
}
