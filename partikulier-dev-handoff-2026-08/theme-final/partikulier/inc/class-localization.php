<?php
/**
 * Registre de préparation des variantes localisées Partikulier.
 *
 * Ce module relie « une annonce métier × variantes SEO » à Polylang lorsqu’il
 * est actif. Le texte libre du propriétaire reste dans sa langue d’origine et
 * n’est jamais traité comme une traduction éditoriale officielle.
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

class Partikulier_Localization {

	const DB_VERSION = '1.0.0';
	const OPTION_DB_VERSION = 'pk_localization_db_version';
	const OPTION_PUBLIC_ENABLED = 'pk_localization_public_enabled';
	const STATUS_PREPARED = 'prepared';
	const META_FREE_TEXT_LANGUAGE = '_pk_free_text_language';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_install' ), 6 );
		add_action( 'admin_init', array( __CLASS__, 'register_polylang_strings' ) );
		add_filter( 'gettext_partikulier', array( __CLASS__, 'translate_polylang_string' ), 10, 3 );
		add_filter( 'pll_get_post_types', array( __CLASS__, 'register_polylang_post_type' ), 10, 2 );
		add_filter( 'pll_get_taxonomies', array( __CLASS__, 'register_polylang_taxonomies' ), 10, 2 );
	}

	/**
	 * Registre minimal du chrome commun. Les templates continuent d’utiliser
	 * gettext : Polylang gratuit fournit les traductions sans nouvelle UI.
	 *
	 * @return array<string,string>
	 */
	public static function public_chrome_strings() {
		$strings = array(
			'property'                 => 'Bien',
			'features'                 => 'Caractéristiques',
			'description'              => 'Description',
			'contact_seller'           => 'Contacter le vendeur',
			'free_private_listing'     => 'Annonce gratuite publiée par un particulier. Aucun frais d’agence.',
			'owner'                    => 'Propriétaire',
			'agent'                    => 'Mandataire',
			'whatsapp_request'         => 'Demander le contact sur WhatsApp',
			'whatsapp_flow'            => 'Envoyez-nous cette annonce sur WhatsApp. Après contrôle de votre demande, nous vous transmettons les coordonnées du propriétaire.',
			'city_listings'            => 'Voir les autres annonces dans cette ville',
			'photos'                   => 'Photos du bien',
			'photo_navigation'         => 'Navigation des photos',
			'previous_photo'           => 'Photo précédente',
			'next_photo'               => 'Photo suivante',
			'surface'                  => 'Surface',
			'bedrooms'                 => 'Chambres',
			'living_rooms'             => 'Salons',
			'bathrooms'                => 'Salles de bains',
			'terrace'                  => 'Terrasse',
			'view'                     => 'Vue',
			'sunshine'                 => 'Ensoleillement',
			'parking'                  => 'Parkings',
			'floor'                    => 'Étage',
			'year_built'               => 'Année de construction',
			'energy_class'             => 'Classe énergie',
			'yes'                      => 'Oui',
			'no'                       => 'Non',
			'studio'                   => 'Studio',
			'main_room'                => 'Pièce principale',
			'three_bedrooms_plus'     => '3 chambres ou plus',
			'three_living_rooms_plus' => '3 salons ou plus',
			'three_bathrooms_plus'    => '3 salles de bains ou plus',
			'contact_unavailable'      => 'Le contact WhatsApp sera bientôt disponible pour cette annonce.',
			'closed_no_contact'        => 'Cette annonce ne reçoit plus de contacts.',
			'features'                 => 'Caractéristiques',
			'contact_via_whatsapp'     => 'Demander le contact sur WhatsApp',
			'direct_contact'           => 'Contact direct',
			'skip_to_content'          => 'Aller au contenu',
			'post_listing'             => 'Déposer une annonce',
			'all_listings'             => 'Toutes les annonces',
			'my_space'                 => 'Mon espace',
			'sign_in'                  => 'Se connecter',
			'quick_search'             => 'Recherche rapide',
			'property_type'            => 'Type de bien',
			'city_postcode_area'       => 'Ville, code postal, quartier…',
			'search_city'              => 'Rechercher une ville',
			'search'                   => 'Rechercher',
			'favorites'                => 'Favoris',
			'open_menu'                => 'Ouvrir le menu',
			'main_menu'                => 'Menu principal',
			'about'                    => 'À propos',
			'help'                     => 'Aide',
			'faq'                      => 'Questions fréquentes',
			'contact_us'               => 'Contactez-nous',
			'property_types'           => 'Types de biens',
			'contact'                  => 'Contact',
			'country'                  => 'France',
			'all_rights_reserved'      => 'Tous droits réservés.',
			'legal_notices'            => 'Mentions légales',
			'bedroom'                  => 'chambre',
			'bedrooms_plural'          => 'chambres',
			'living_room'              => 'salon',
			'living_rooms_plural'      => 'salons',
			'bathroom'                 => 'salle de bains',
			'bathrooms_plural'         => 'salles de bains',
		);

		if ( class_exists( 'Partikulier_Settings' ) ) {
			foreach ( Partikulier_Settings::fields() as $group ) {
				foreach ( $group['fields'] as $key => $field ) {
					if ( empty( $field['type'] ) || 'password' !== $field['type'] ) {
						$strings[ 'setting_' . $key ] = $field['default'];
					}
				}
			}
		}

		return $strings;
	}

	/**
	 * Traduit une chaîne publique explicitement enregistrée, sinon conserve la
	 * valeur d’origine. Cela protège les textes libres et les réglages personnalisés.
	 */
	public static function translate_public_string( $string ) {
		if ( ! function_exists( 'pll__' ) || ! in_array( $string, self::public_chrome_strings(), true ) ) {
			return $string;
		}

		return pll__( $string );
	}

	/**
	 * Inscrit les chaînes dans l’outil natif de Polylang gratuit, côté
	 * administration uniquement, conformément à son API publique.
	 */
	public static function register_polylang_strings() {
		if ( ! function_exists( 'pll_register_string' ) ) {
			return;
		}

		foreach ( self::public_chrome_strings() as $name => $string ) {
			pll_register_string( 'Partikulier · ' . $name, $string, 'Partikulier' );
		}
	}

	/**
	 * Traduit uniquement les chaînes explicitement enregistrées. Toute chaîne
	 * non préparée et tout contenu propriétaire conserve son texte d’origine.
	 */
	public static function translate_polylang_string( $translation, $text, $domain ) {
		if ( 'partikulier' !== $domain || ! function_exists( 'pll__' ) || ! in_array( $text, self::public_chrome_strings(), true ) ) {
			return $translation;
		}

		return self::translate_public_string( $text );
	}

	/**
	 * Déclare le post type Estatik auprès de Polylang lorsqu’il est présent.
	 * Le second appel du filtre avec $is_settings à false le maintient actif sans
	 * dépendre d’un réglage administrateur mutable.
	 */
	public static function register_polylang_post_type( $post_types, $is_settings ) {
		if ( ! defined( 'POLYLANG_VERSION' ) ) {
			return $post_types;
		}

		$post_types[] = PARTIKULIER_ESTATIK_POST_TYPE;
		return array_values( array_unique( $post_types ) );
	}

	/**
	 * Déclare uniquement les taxonomies Estatik utilisées par le thème.
	 */
	public static function register_polylang_taxonomies( $taxonomies, $is_settings ) {
		if ( ! defined( 'POLYLANG_VERSION' ) ) {
			return $taxonomies;
		}

		$taxonomies[] = PARTIKULIER_ESTATIK_TYPE_TAXONOMY;
		$taxonomies[] = PARTIKULIER_ESTATIK_CATEGORY_TAXONOMY;
		$taxonomies[] = PARTIKULIER_ESTATIK_LOCATION_TAXONOMY;
		return array_values( array_unique( $taxonomies ) );
	}

	public static function supported_locales() {
		return array( 'fr', 'ar', 'en' );
	}

	public static function is_public_enabled() {
		return '1' === (string) get_option( self::OPTION_PUBLIC_ENABLED, '0' );
	}

	public static function maybe_install() {
		if ( self::DB_VERSION === get_option( self::OPTION_DB_VERSION ) ) {
			return;
		}

		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table = self::table_name();
		$charset = $wpdb->get_charset_collate();
		dbDelta( "CREATE TABLE {$table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			source_property_id bigint(20) unsigned NOT NULL,
			locale varchar(8) NOT NULL,
			variant_property_id bigint(20) unsigned NOT NULL DEFAULT 0,
			original_free_text_locale varchar(8) NOT NULL,
			status varchar(16) NOT NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY source_locale (source_property_id,locale),
			KEY variant_property (variant_property_id),
			KEY status_locale (status,locale)
		) {$charset};" );
		update_option( self::OPTION_DB_VERSION, self::DB_VERSION, false );
		if ( false === get_option( self::OPTION_PUBLIC_ENABLED, false ) ) {
			add_option( self::OPTION_PUBLIC_ENABLED, '0', '', false );
		}
	}

	public static function table_name() {
		global $wpdb;
		return $wpdb->prefix . 'pk_property_variants';
	}

	/**
	 * Enregistre un emplacement de variante sans dupliquer de contenu. Une future
	 * passerelle de traduction renseignera variant_property_id après création contrôlée.
	 *
	 * @return true|WP_Error
	 */
	public static function prepare_variant( $source_property_id, $locale, $original_free_text_locale ) {
		$source_property_id = absint( $source_property_id );
		$locale = self::sanitize_locale( $locale );
		$original_free_text_locale = self::sanitize_locale( $original_free_text_locale );
		if ( ! $source_property_id || PARTIKULIER_ESTATIK_POST_TYPE !== get_post_type( $source_property_id ) ) {
			return new WP_Error( 'pk_variant_property', __( 'Annonce source invalide.', 'partikulier' ) );
		}
		if ( ! $locale || ! $original_free_text_locale ) {
			return new WP_Error( 'pk_variant_locale', __( 'Langue de variante invalide.', 'partikulier' ) );
		}

		global $wpdb;
		$now = current_time( 'mysql', true );
		$result = $wpdb->query(
			$wpdb->prepare(
				'INSERT INTO ' . self::table_name() . ' (source_property_id, locale, original_free_text_locale, status, created_at, updated_at) VALUES (%d, %s, %s, %s, %s, %s) ON DUPLICATE KEY UPDATE original_free_text_locale = VALUES(original_free_text_locale), updated_at = VALUES(updated_at)',
				$source_property_id,
				$locale,
				$original_free_text_locale,
				self::STATUS_PREPARED,
				$now,
				$now
			)
		);
		if ( false === $result ) {
			return new WP_Error( 'pk_variant_storage', __( 'Impossible de préparer la variante localisée.', 'partikulier' ) );
		}
		update_post_meta( $source_property_id, self::META_FREE_TEXT_LANGUAGE, $original_free_text_locale );
		return true;
	}

	/**
	 * Attache une variante Estatik déjà créée au registre métier, sans produire
	 * aucun contenu et sans activer l’affichage public.
	 *
	 * @return true|WP_Error
	 */
	public static function link_variant( $source_property_id, $variant_property_id, $locale, $original_free_text_locale ) {
		$source_property_id  = absint( $source_property_id );
		$variant_property_id = absint( $variant_property_id );
		$locale              = self::sanitize_locale( $locale );

		if ( ! $source_property_id || ! $variant_property_id || ! $locale ) {
			return new WP_Error( 'pk_variant_link', __( 'Lien de variante invalide.', 'partikulier' ) );
		}
		if ( PARTIKULIER_ESTATIK_POST_TYPE !== get_post_type( $source_property_id ) || PARTIKULIER_ESTATIK_POST_TYPE !== get_post_type( $variant_property_id ) ) {
			return new WP_Error( 'pk_variant_link_property', __( 'Les variantes doivent être des annonces Estatik.', 'partikulier' ) );
		}

		$prepared = self::prepare_variant( $source_property_id, $locale, $original_free_text_locale );
		if ( is_wp_error( $prepared ) ) {
			return $prepared;
		}

		global $wpdb;
		$updated = $wpdb->update(
			self::table_name(),
			array(
				'variant_property_id' => $variant_property_id,
				'status'              => 'linked',
				'updated_at'          => current_time( 'mysql', true ),
			),
			array(
				'source_property_id' => $source_property_id,
				'locale'             => $locale,
			),
			array( '%d', '%s', '%s' ),
			array( '%d', '%s' )
		);

		if ( false === $updated ) {
			return new WP_Error( 'pk_variant_link_storage', __( 'Impossible de lier la variante localisée.', 'partikulier' ) );
		}

		return true;
	}

	private static function sanitize_locale( $locale ) {
		$locale = strtolower( sanitize_key( $locale ) );
		return in_array( $locale, self::supported_locales(), true ) ? $locale : '';
	}
}

Partikulier_Localization::init();
