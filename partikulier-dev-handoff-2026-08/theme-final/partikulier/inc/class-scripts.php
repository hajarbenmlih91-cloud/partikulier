<?php
/**
 * Module : scripts & styles front-end. Zero jQuery.
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Partikulier_Scripts {

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'wp_head', array( __CLASS__, 'dns_prefetch' ), 1 );
	}

	public static function enqueue() {
		wp_enqueue_style( 'partikulier-style' );

		wp_enqueue_script(
			'partikulier-main',
			PARTIKULIER_URI . '/assets/js/main.js',
			array(),
			PARTIKULIER_VERSION,
			array(
				'in_footer'  => true,
				'strategy'   => 'defer',
			)
		);

		// Donnees JS : admin ajax (formulaire annonce), endpoint REST maison.
		wp_localize_script( 'partikulier-main', 'pkConfig', array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php', is_ssl() ? 'https' : 'http' ),
			'nonce'      => wp_create_nonce( 'pk_public' ),
			'manageNonce' => is_user_logged_in() ? wp_create_nonce( 'pk_manage_listing' ) : '',
			'homeUrl'    => home_url( '/' ),
		) );

		// Preload de la feuille de style principale pour un LCP rapide.
		if ( is_front_page() || is_singular( 'estate_property' ) ) {
			add_action( 'wp_head', array( __CLASS__, 'preload_style' ), 1 );
		}
	}

	/**
	 * <link rel="preload" pour le CSS critique et la police locale.
	 */
	public static function preload_style() {
		printf(
			'<link rel="preload" href="%s" as="style" fetchpriority="high">%s',
			esc_url( get_stylesheet_directory_uri() ) . '/assets/css/style.css',
			"\n"
		);
	}

	/**
	 * Preconnexion DNS uniquement si necessaire (externe, ex : maps ESTATIK).
	 */
	public static function dns_prefetch() {
		$hosts = array();
		if ( class_exists( 'Estatik' ) && get_option( 'es_google_maps_api_key' ) ) {
			$hosts[] = 'maps.googleapis.com';
			$hosts[] = 'maps.gstatic.com';
		}
		foreach ( $hosts as $host ) {
			printf( '<link rel="dns-prefetch" href="https://%s">%s', esc_attr( $host ), "\n" );
		}
	}
}

Partikulier_Scripts::init();
