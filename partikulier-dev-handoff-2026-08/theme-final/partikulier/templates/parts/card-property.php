<?php
/**
 * Carte d'annonce immobiliere.
 *
 * Calquee sur la carte produit du kit "Woo Shop" : badge orange en haut
 * a droite, actions favoris/comparer a droite de l'image, prix au-dessus
 * du titre, bouton "Voir l'annonce" au survol.
 *
 * @package Partikulier
 * @var WP_Post $property Annonce.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$property = isset( $property ) ? $property : get_post();
if ( ! $property ) {
	return;
}

		$price    = get_post_meta( $property->ID, 'es_property_price', true );
		$surface  = get_post_meta( $property->ID, 'es_property_area', true );
	$bedrooms = get_post_meta( $property->ID, '_pk_bedrooms_label', true );
	$living_rooms = get_post_meta( $property->ID, '_pk_living_rooms_label', true );
	$bathrooms = get_post_meta( $property->ID, '_pk_bathrooms_label', true );
	$terrace = get_post_meta( $property->ID, '_pk_terrace', true );
	$terrace_surface = get_post_meta( $property->ID, '_pk_terrace_surface', true );
	$bedrooms = '' !== $bedrooms ? ( '0' === (string) $bedrooms ? 'Studio' : ( '3+' === (string) $bedrooms ? '3 chambres ou plus' : $bedrooms . ' chambre' . ( '1' === (string) $bedrooms ? '' : 's' ) ) ) : '';
	$living_rooms = '0' === (string) $living_rooms ? 'Pièce principale' : ( '3+' === (string) $living_rooms ? '3 salons ou plus' : ( $living_rooms ? $living_rooms . ' salon' . ( '1' === (string) $living_rooms ? '' : 's' ) : '' ) );
	$bathrooms = '3+' === (string) $bathrooms ? '3 salles de bains ou plus' : ( $bathrooms ? $bathrooms . ' salle' . ( '1' === (string) $bathrooms ? '' : 's' ) . ' de bains' : '' );
	$composition = implode( ' · ', array_filter( array( $bedrooms, $living_rooms ) ) );
	$terrace_label = 'Oui' === $terrace ? 'Terrasse' . ( $terrace_surface ? ' · ' . $terrace_surface . ' m²' : '' ) : '';
$location = Partikulier_Geo::location_string( $property->ID );

$types   = wp_get_object_terms( $property->ID, PARTIKULIER_ESTATIK_TYPE_TAXONOMY, array( 'number' => 1, 'fields' => 'names' ) );
$actions = wp_get_object_terms( $property->ID, PARTIKULIER_ESTATIK_CATEGORY_TAXONOMY, array( 'number' => 1, 'fields' => 'names' ) );
$type    = ( ! is_wp_error( $types ) && $types ) ? $types[0] : __( 'Bien', 'partikulier' );
$action  = ( ! is_wp_error( $actions ) && $actions ) ? $actions[0] : '';

$thumb_id   = get_post_thumbnail_id( $property );
$gallery    = get_post_meta( $property->ID, 'es_property_gallery', true );
$gallery    = is_array( $gallery ) ? array_slice( array_unique( $gallery ), 0, 8 ) : array();
if ( $thumb_id && ! in_array( $thumb_id, $gallery, true ) ) {
	array_unshift( $gallery, $thumb_id );
}

/** Texte de prix avec unite mensuelle pour la location. */
$price_html = '';
if ( $price ) {
	$action_slug = ( $actions && ! is_wp_error( $actions ) ) ? sanitize_title( $actions[0] ) : '';
	$label       = ( 'a-louer' === $action_slug || 'location' === $action_slug || 'rent' === $action_slug ) ? ' <span class="pk-card-price-note">/ mois</span>' : '';
	$price_html  = esc_html( $price ) . $label;
} else {
	$price_html = esc_html__( 'Prix sur demande', 'partikulier' );
}
?>
<article class="pk-card pk-card-property" itemscope itemtype="https://schema.org/RealEstateListing">
	<a class="pk-card-media" href="<?php echo esc_url( get_permalink( $property ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( $gallery ) {
			$avif = Partikulier_AVIF::avif_path_for_url( wp_get_attachment_image_url( (int) $gallery[0], 'pk-card' ) );
			$jpg  = wp_get_attachment_image_url( (int) $gallery[0], 'pk-card' );
			if ( $jpg ) {
				?>
				<picture>
					<?php if ( $avif ) : ?>
						<source type="image/avif" srcset="<?php echo esc_attr( $avif ); ?>">
					<?php endif; ?>
					<img src="<?php echo esc_url( $jpg ); ?>" alt="<?php echo esc_attr( get_the_title( $property ) ); ?>" loading="lazy" decoding="async" fetchpriority="<?php echo $property === get_queried_object() ? 'high' : 'low'; ?>">
				</picture>
				<?php
			}
		} else {
			?>
			<div class="pk-card-placeholder" aria-hidden="true">
				<span>🏠</span>
			</div>
			<?php
		}
		?>
		<span class="pk-card-price" itemprop="price">
			<?php echo $price_html; ?>
		</span>
		<?php if ( $action ) : ?>
			<span class="pk-card-badge pk-badge-<?php echo esc_attr( sanitize_title( $action ) ); ?>"><?php echo esc_html( $action ); ?></span>
		<?php endif; ?>
		<span class="pk-card-actions">
			<button type="button" class="pk-card-action pk-card-wishlist" data-post-id="<?php echo esc_attr( $property->ID ); ?>" aria-label="<?php esc_attr_e( 'Ajouter aux favoris', 'partikulier' ); ?>">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
			</button>
			<a class="pk-card-action" href="<?php echo esc_url( get_permalink( $property ) ); ?>" aria-label="<?php esc_attr_e( 'Voir l\'annonce', 'partikulier' ); ?>">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="8 17 12 21 16 17"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.88 18.09A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.29"/></svg>
			</a>
		</span>
	</a>

	<div class="pk-card-body">
		<h3 class="pk-card-title">
			<a href="<?php echo esc_url( get_permalink( $property ) ); ?>" itemprop="url">
				<span itemprop="name"><?php echo esc_html( get_the_title( $property ) ); ?></span>
			</a>
		</h3>
		<?php if ( $location ) : ?>
			<p class="pk-card-location" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
				<span itemprop="addressLocality"><?php echo esc_html( $location ); ?></span>
			</p>
		<?php endif; ?>
		<dl class="pk-card-meta">
			<?php if ( $surface ) : ?>
				<div class="pk-card-meta-item">
					<dt class="screen-reader-text"><?php esc_html_e( 'Surface', 'partikulier' ); ?></dt>
					<dd><?php echo esc_html( number_format_i18n( (int) $surface ) ) . ' m²'; ?></dd>
				</div>
			<?php endif; ?>
			<?php if ( $composition ) : ?>
				<div class="pk-card-meta-item">
					<dt class="screen-reader-text"><?php esc_html_e( 'Composition', 'partikulier' ); ?></dt>
					<dd><?php echo esc_html( $composition ); ?></dd>
				</div>
			<?php endif; ?>
			<?php if ( $bathrooms ) : ?>
				<div class="pk-card-meta-item">
					<dt class="screen-reader-text"><?php esc_html_e( 'Salles de bains', 'partikulier' ); ?></dt>
					<dd><?php echo esc_html( $bathrooms ); ?></dd>
				</div>
			<?php endif; ?>
			<?php if ( $terrace_label ) : ?>
				<div class="pk-card-meta-item">
					<dt class="screen-reader-text"><?php esc_html_e( 'Terrasse', 'partikulier' ); ?></dt>
					<dd><?php echo esc_html( $terrace_label ); ?></dd>
				</div>
			<?php endif; ?>
			<div class="pk-card-meta-item">
				<dt class="screen-reader-text"><?php esc_html_e( 'Type', 'partikulier' ); ?></dt>
				<dd><?php echo esc_html( $type ); ?></dd>
			</div>
		</dl>
		<a class="pk-card-cta" href="<?php echo esc_url( get_permalink( $property ) ); ?>"><?php esc_html_e( 'Voir l\'annonce', 'partikulier' ); ?></a>
	</div>
</article>
