<?php
/**
 * Helpers menu : walker sans jQuery + menu de secours SEO.
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menu de secours si aucun menu n'est configure :
 * liens SEO directs vers les pages essentielles.
 */
class Partikulier_Header {

	public static function fallback_menu( $args ) {
		$items = array(
			home_url( '/' )                                 => __( 'Accueil', 'partikulier' ),
			get_post_type_archive_link( 'estate_property' ) => __( 'Annonces', 'partikulier' ),
			home_url( '/deposer-une-annonce/' )             => __( 'Déposer une annonce', 'partikulier' ),
		);
		$items = array_filter( $items );
		echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
		foreach ( $items as $url => $label ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
		}
		echo '</ul>';
	}
}

/**
 * Walker de menu legere : classes BEM, pas de JS requis (dropdowns en CSS).
 */
class Partikulier_Menu_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul class=\"pk-submenu\" role=\"menu\">\n";
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $id = 0 ) {
		if ( ! $data_object instanceof WP_Post ) {
			return;
		}
		$item       = $data_object;
		$indent     = ( $depth > 0 ) ? str_repeat( "\t", $depth ) : '';
		$classes    = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[]  = 'pk-menu-item';
		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'pk-has-children';
		}
		if ( in_array( 'current-menu-item', $classes, true ) ) {
			$classes[] = 'pk-current';
		}

		$class_names = implode( ' ', array_filter( $classes ) );
		$title       = apply_filters( 'the_title', $item->title, $item->ID );
		$atts        = array(
			'title'  => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'target' => ! empty( $item->target ) ? $item->target : '',
			'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
			'href'   => ! empty( $item->url ) ? $item->url : '',
		);
		$atts = array_filter( $atts );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			$attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
		}

		$output .= $indent . '<li class="' . esc_attr( $class_names ) . '">';
		$output .= '<a' . $attributes . '>';
		$output .= esc_html( $title );
		$output .= '</a>';
	}
}
