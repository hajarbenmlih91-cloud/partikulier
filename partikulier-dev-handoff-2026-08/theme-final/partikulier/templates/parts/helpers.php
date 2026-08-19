<?php
/**
 * Helpers globaux du theme : pagination numerotee SEO-friendly,
 * fonctions d'inclusion de templates maison.
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pagination numerotee avec rel=prev/next pour le SEO.
 */
function pk_pagination() {
	global $wp_query;
	if ( $wp_query->max_num_pages < 2 ) {
		return;
	}

	$current = max( 1, get_query_var( 'paged' ) );
	$total   = $wp_query->max_num_pages;

	// Rel prev/next.
	if ( $current > 1 ) {
		printf(
			'<link rel="prev" href="%s">',
			esc_url( get_pagenum_link( $current - 1 ) )
		);
	}
	if ( $current < $total ) {
		printf(
			'<link rel="next" href="%s">',
			esc_url( get_pagenum_link( $current + 1 ) )
		);
	}

	echo '<nav class="pk-pagination" aria-label="' . esc_attr__( 'Pagination', 'partikulier' ) . '">';
	echo '<ol class="pk-pagination-list">';

	for ( $i = 1; $i <= $total; $i++ ) {
		// Fenetre de 5 pages autour de la page courante.
		if ( $i > 1 && $i < $total && abs( $i - $current ) > 2 ) {
			if ( abs( $i - $current ) === 3 ) {
				echo '<li class="pk-pagination-ellipsis" aria-hidden="true">…</li>';
			}
			continue;
		}
		if ( $i === $current ) {
			echo '<li><span aria-current="page" class="pk-pagination-current">' . esc_html( number_format_i18n( $i ) ) . '</span></li>';
		} else {
			printf(
				'<li><a href="%s">%s</a></li>',
				esc_url( get_pagenum_link( $i ) ),
				esc_html( number_format_i18n( $i ) )
			);
		}
	}

	echo '</ol>';
	echo '</nav>';
}

/**
 * Chargement d'un template part avec localisation du theme maison.
 */
function pk_get_part( $slug ) {
	$file = PARTIKULIER_DIR . '/templates/parts/' . $slug . '.php';
	if ( file_exists( $file ) ) {
		include $file;
	}
}

/**
 * Chargement des templates principaux du theme maison (contour header/footer inclus).
 */
function pk_get_template( $slug ) {
	$file = PARTIKULIER_DIR . '/templates/' . $slug . '.php';
	if ( file_exists( $file ) ) {
		include $file;
	}
}
