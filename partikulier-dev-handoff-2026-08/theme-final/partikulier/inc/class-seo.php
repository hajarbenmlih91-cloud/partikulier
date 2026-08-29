<?php
/**
 * Module : SEO on-page (title, meta description, canonical, robots, OG, Twitter).
 * Remplace Rank Math : tout est generé depuis le theme.
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Partikulier_SEO {

	public static function init() {
		add_filter( 'document_title_parts', array( __CLASS__, 'title' ), 10, 1 );
		remove_action( 'wp_head', 'rel_canonical' );
		add_action( 'wp_head', array( __CLASS__, 'meta_head' ), 1 );
	}

	/**
	 * Titre SEO : [Contenu] — [Ville] | Partikulier.com
	 */
	public static function title( $parts ) {
		$site = get_bloginfo( 'name' );

		if ( is_singular( PARTIKULIER_ESTATIK_POST_TYPE ) ) {
			$post     = get_queried_object();
			$location = self::geo_chain( $post );
			$parts['title'] = wp_strip_all_tags( get_the_title( $post ) );
			$parts['site']  = $location ? $location . ' | ' . $site : $site;
		} elseif ( is_tax() ) {
			$term = get_queried_object();
			if ( $term instanceof WP_Term && in_array( $term->taxonomy, Partikulier_Setup::GEO_TAX, true ) ) {
				$parts['title'] = sprintf(
					/* translators: %s: type de bien, %s: geo */
					__( 'Annonces immobilières à %s', 'partikulier' ),
					wp_strip_all_tags( $term->name )
				);
				$parts['site'] = $site;
			}
		}

		return $parts;
	}

	/**
	 * Chaine geographique : "Vente appartement Paris 15e, Île-de-France".
	 */
	public static function geo_chain( $post ) {
		$location = self::term_name( $post, PARTIKULIER_ESTATIK_LOCATION_TAXONOMY );
		$category = self::term_name( $post, PARTIKULIER_ESTATIK_CATEGORY_TAXONOMY );
		$type     = self::term_name( $post, PARTIKULIER_ESTATIK_TYPE_TAXONOMY );
		$context  = trim( implode( ' ', array_filter( array( $category, $type ) ) ) );

		if ( $context && $location ) {
			return sprintf( '%1$s à %2$s', $context, $location );
		}

		return $context ?: $location;
	}

	/**
	 * Meta description + canonical + robots + OG + Twitter.
	 */
	public static function meta_head() {
		$queried = get_queried_object();

		$url = self::canonical_url();
		printf( '<link rel="canonical" href="%s">%s', esc_url( $url ), "\n" );

		// --- Meta description ---
		$desc = self::description( $queried );
		if ( $desc ) {
			printf(
				'<meta name="description" content="%s">%s',
				esc_attr( $desc ),
				"\n"
			);
			printf(
				'<meta property="og:description" content="%s">%s',
				esc_attr( $desc ),
				"\n"
			);
			printf(
				'<meta name="twitter:description" content="%s">%s',
				esc_attr( $desc ),
				"\n"
			);
		}

		// --- Robots ---
		$robots = self::robots_directive();
		if ( $robots ) {
			printf( '<meta name="robots" content="%s">%s', esc_attr( $robots ), "\n" );
		}

		// --- OG generiques ---
		printf( '<meta property="og:url" content="%s">%s', esc_url( $url ), "\n" );
		printf( '<meta property="og:site_name" content="%s">%s', esc_attr( get_bloginfo( 'name' ) ), "\n" );
		printf( '<meta property="og:locale" content="%s">%s', esc_attr( get_locale() ), "\n" );
		printf( '<meta name="generator" content="%s">%s', 'WordPress ' . get_bloginfo( 'version' ), "\n" );

		if ( is_singular( PARTIKULIER_ESTATIK_POST_TYPE ) ) {
			self::og_property( $queried );
		} elseif ( is_front_page() ) {
			printf( '<meta property="og:type" content="website">%s', "\n" );
			printf( '<meta property="og:title" content="%s">%s', esc_attr( get_bloginfo( 'name' ) ), "\n" );
			printf( '<meta name="twitter:card" content="summary">%s', "\n" );
		} else {
			printf( '<meta property="og:type" content="website">%s', "\n" );
			printf( '<meta property="og:title" content="%s">%s', esc_attr( wp_get_document_title() ), "\n" );
			printf( '<meta name="twitter:card" content="summary">%s', "\n" );
		}
	}

	/**
	 * Description SEO automatique selon le contexte.
	 */
	public static function description( $queried ) {
		if ( is_singular( PARTIKULIER_ESTATIK_POST_TYPE ) ) {
			$post = get_queried_object();
			$desc = trim( wp_strip_all_tags( get_the_excerpt( $post ) ) );
			if ( ! $desc ) {
				$desc = trim( wp_strip_all_tags( $post->post_content ) );
			}
			$geo = self::geo_chain( $post );
			$pieces = array_filter( array( $desc, $geo ) );
			$full = implode( '. ', $pieces );
			if ( ! $full ) {
				$full = sprintf(
					/* translators: %s: titre de l'annonce */
					__( 'Découvrez %s, une annonce immobilière publiée gratuitement entre particuliers sur Partikulier.', 'partikulier' ),
					get_the_title( $post )
				);
			}
			return self::limit( $full, 155 );
		}
		if ( is_tax() && $queried instanceof WP_Term ) {
			$desc = trim( term_description( $queried ) );
			if ( ! $desc ) {
				$desc = sprintf(
					/* translators: %s: nom du terme geo */
					__( 'Toutes les annonces immobilières gratuites à %s : appartements, maisons, terrains. Publiez votre annonce gratuitement sur Partikulier.com.', 'partikulier' ),
					$queried->name
				);
			}
			return self::limit( wp_strip_all_tags( $desc ), 155 );
		}
		if ( is_post_type_archive( PARTIKULIER_ESTATIK_POST_TYPE ) ) {
			return self::limit(
				__( 'Parcourez les annonces immobilières publiées directement par des particuliers : achat et location sans commission.', 'partikulier' ),
				155
			);
		}
		if ( is_page( 'deposer-une-annonce' ) || is_page_template( array( 'page-deposer-annonce.php', 'templates/page-deposer-annonce.php' ) ) ) {
			return self::limit(
				__( 'Déposez gratuitement votre annonce immobilière entre particuliers en quelques étapes simples et vérifiées.', 'partikulier' ),
				155
			);
		}
		if ( is_front_page() ) {
			$description = get_bloginfo( 'description' );
			if ( ! $description ) {
				$description = __( 'Annonces immobilières gratuites entre particuliers : achat et location sans commission.', 'partikulier' );
			}
			return self::limit( $description, 155 );
		}
		if ( is_author() && $queried instanceof WP_User ) {
			return self::limit( get_the_author_meta( 'description', $queried->ID ), 155 );
		}
		return '';
	}

	/**
	 * Directive robots : index,follow sauf pages inutiles.
	 */
	public static function robots_directive() {
		$noindex_pages = apply_filters( 'partikulier_noindex_pages', array( 'deposer-une-annonce', 'mes-annonces' ) );
		if ( is_search() || is_404() || is_attachment() || is_page( $noindex_pages ) || is_page_template( array( 'page-deposer-annonce.php', 'templates/page-deposer-annonce.php', 'page-mes-annonces.php', 'templates/page-mes-annonces.php' ) ) ) {
			return 'noindex,follow';
		}
		if ( is_paged() ) {
			return 'noindex,follow';
		}
		if ( is_singular( PARTIKULIER_ESTATIK_POST_TYPE ) && 'publish' !== get_post_status( get_queried_object_id() ) ) {
			return 'noindex,noarchive';
		}
		return '';
	}

	/**
	 * URL canonique propre (sans parametres de tracking, sans pagination).
	 */
	public static function canonical_url() {
		$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
		$path    = wp_parse_url( $request, PHP_URL_PATH );
		return set_url_scheme( home_url( $path ?: '/' ) );
	}

	/**
	 * Balises OG dediees aux annonces (article + image).
	 */
	private static function og_property( $post ) {
		printf( '<meta property="og:type" content="article">%s', "\n" );
		printf( '<meta property="og:title" content="%s">%s', esc_attr( get_the_title( $post ) ), "\n" );
		if ( has_post_thumbnail( $post ) ) {
			$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'large' );
			if ( $img ) {
				printf( '<meta property="og:image" content="%s">%s', esc_url( $img[0] ), "\n" );
				printf( '<meta property="og:image:width" content="%d">%s', intval( $img[1] ), "\n" );
				printf( '<meta property="og:image:height" content="%d">%s', intval( $img[2] ), "\n" );
				printf( '<meta property="og:image:alt" content="%s">%s', esc_attr( get_the_title( $post ) ), "\n" );
			}
		}
		printf( '<meta name="article:published_time" content="%s">%s', esc_attr( mysql2date( 'c', $post->post_date_gmt ) ), "\n" );
		printf( '<meta name="article:modified_time" content="%s">%s', esc_attr( mysql2date( 'c', $post->post_modified_gmt ) ), "\n" );
		printf( '<meta name="twitter:card" content="summary_large_image">%s', "\n" );
	}

	/**
	 * Lit le premier terme Estatik actif sans dépendre des anciens identifiants v3.
	 */
	private static function term_name( $post, $taxonomy ) {
		$terms = wp_get_object_terms( $post->ID, $taxonomy, array( 'number' => 1, 'fields' => 'names' ) );
		return ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0] : '';
	}

	/**
	 * Limite une chaine a N caracteres sur un mot entier.
	 */
	private static function limit( $text, $max ) {
		$text = wp_strip_all_tags( (string) $text );
		$text = preg_replace( '/\s+/', ' ', $text );
		if ( mb_strlen( $text ) <= $max ) {
			return $text;
		}
		return trim( mb_substr( $text, 0, mb_strrpos( mb_substr( $text, 0, $max ), ' ' ) ) ) . '…';
	}
}

Partikulier_SEO::init();
