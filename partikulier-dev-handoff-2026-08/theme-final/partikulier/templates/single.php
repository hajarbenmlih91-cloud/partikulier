<?php
/**
 * Page annonce unique (fiche bien).
 *
 * - Galerie photos AVIF
 * - Prix, localisation, caractéristiques
 * - Description complete
 * - Bloc contact vendeur
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Si ESTATIK est actif et que c'est une property, on délègue à notre override.
// La constante couvre le type réel d’Estatik 4.3.4 : "properties".
if ( PARTIKULIER_ESTATIK_POST_TYPE === get_post_type() && Partikulier_Estatik::plugin_active() ) {
	get_header();
	$template = PARTIKULIER_DIR . '/estatik4/front/property/single.php';
	if ( file_exists( $template ) ) {
		include $template;
	}
	get_footer();
	return;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article class="pk-single">
		<div class="pk-container">
			<?php echo Partikulier_Geo::breadcrumbs_html(); // phpcs:ignore ?>

			<?php
			// Entete style single product : categorie, titre, prix gros, badge.
			$price        = get_post_meta( get_the_ID(), 'es_price', true );
			$single_types = wp_get_object_terms( get_the_ID(), 'es_property_type', array( 'number' => 1 ) );
			$single_actions = wp_get_object_terms( get_the_ID(), 'es_property_action', array( 'number' => 1 ) );
			?>
			<div class="pk-single-head">
				<div class="pk-single-title-block">
					<?php if ( $single_types && ! is_wp_error( $single_types ) ) : ?>
						<span class="pk-single-cat"><?php echo esc_html( $single_types[0]->name ); ?></span>
					<?php endif; ?>
					<h1 class="pk-single-title"><?php the_title(); ?></h1>
					<p class="pk-single-location">
						<?php echo esc_html( Partikulier_Geo::location_string( get_the_ID() ) ); ?>
					</p>
				</div>
				<?php if ( $price ) : ?>
					<div class="pk-single-price-wrap">
						<p class="pk-single-price"><?php echo esc_html( $price ); ?></p>
						<?php if ( $single_actions && ! is_wp_error( $single_actions ) && in_array( sanitize_title( $single_actions[0]->name ), array( 'a-louer', 'location', 'rent' ), true ) ) : ?>
							<span class="pk-single-price-note"><?php esc_html_e( '/ mois', 'partikulier' ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $single_actions && ! is_wp_error( $single_actions ) ) : ?>
					<span class="pk-single-badge"><?php echo esc_html( $single_actions[0]->name ); ?></span>
				<?php endif; ?>
			</div>

			<?php
			// Galerie.
			$gallery = get_post_meta( get_the_ID(), 'es_property_gallery', true );
			$gallery = is_array( $gallery ) ? array_slice( array_unique( $gallery ), 0, 10 ) : array();
			$thumb   = get_post_thumbnail_id( get_the_ID() );
			if ( $thumb && ! in_array( $thumb, $gallery, true ) ) {
				array_unshift( $gallery, $thumb );
			}
			if ( $gallery ) :
				?>
				<div class="pk-single-gallery">
					<?php foreach ( $gallery as $i => $id ) : ?>
						<?php
							$img  = wp_get_attachment_image_url( (int) $id, 'pk-hero' );
							// Le filtre global peut déjà retourner l’AVIF ; la balise picture doit conserver son JPEG de secours.
							if ( $img && str_ends_with( $img, '.avif' ) ) {
								$img = substr( $img, 0, -5 );
							}
							$avif = $img ? Partikulier_AVIF::avif_path_for_url( $img ) : false;
						$alt  = get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) ?: get_the_title();
						?>
						<?php if ( $img ) : ?>
							<picture class="pk-single-gallery-item">
								<?php if ( $avif ) : ?>
									<source type="image/avif" srcset="<?php echo esc_attr( $avif ); ?>">
								<?php endif; ?>
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>" decoding="async" <?php echo 0 === $i ? 'fetchpriority="high"' : ''; ?>>
							</picture>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="pk-single-grid">
				<div class="pk-single-main">
					<section class="pk-single-section" aria-label="<?php esc_attr_e( 'Caractéristiques', 'partikulier' ); ?>">
						<h2 class="pk-single-section-title"><?php esc_html_e( 'Caractéristiques', 'partikulier' ); ?></h2>
						<dl class="pk-features">
							<?php
							$surface  = get_post_meta( get_the_ID(), 'es_size', true );
								$bedrooms = get_post_meta( get_the_ID(), '_pk_bedrooms_label', true ) ?: get_post_meta( get_the_ID(), 'es_bedrooms', true );
								$living_rooms = get_post_meta( get_the_ID(), '_pk_living_rooms_label', true ) ?: get_post_meta( get_the_ID(), '_pk_living_rooms', true );
								$bath = get_post_meta( get_the_ID(), '_pk_bathrooms_label', true ) ?: get_post_meta( get_the_ID(), 'es_bathrooms', true );
								$terrace = get_post_meta( get_the_ID(), '_pk_terrace', true );
								$terrace_surface = get_post_meta( get_the_ID(), '_pk_terrace_surface', true );
								$bedrooms = '0' === (string) $bedrooms ? 'Studio' : ( '3+' === (string) $bedrooms ? '3 chambres ou plus' : ( $bedrooms ? $bedrooms . ' chambre' . ( '1' === (string) $bedrooms ? '' : 's' ) : '' ) );
								$living_rooms = '0' === (string) $living_rooms ? 'Pièce principale' : ( '3+' === (string) $living_rooms ? '3 salons ou plus' : ( $living_rooms ? $living_rooms . ' salon' . ( '1' === (string) $living_rooms ? '' : 's' ) : '' ) );
								$bath = '3+' === (string) $bath ? '3 salles de bains ou plus' : ( $bath ? $bath . ' salle' . ( '1' === (string) $bath ? '' : 's' ) . ' de bains' : '' );
								$terrace_label = 'Oui' === $terrace ? 'Oui' . ( $terrace_surface ? ' · ' . $terrace_surface . ' m²' : '' ) : 'Non';
							$garage   = get_post_meta( get_the_ID(), 'es_garages', true );
							$floor    = get_post_meta( get_the_ID(), 'es_floor', true );
							$year     = get_post_meta( get_the_ID(), 'es_year_built', true );
							$energy   = get_post_meta( get_the_ID(), 'es_energy_class', true );
							$fields   = array(
								'es_size'        => array( $surface, __( 'Surface', 'partikulier' ), 'm²' ),
									'es_bedrooms'    => array( $bedrooms, __( 'Chambres', 'partikulier' ), '' ),
									'_pk_living_rooms' => array( $living_rooms, __( 'Salons', 'partikulier' ), '' ),
									'es_bathrooms'   => array( $bath, __( 'Salles de bains', 'partikulier' ), '' ),
									'_pk_terrace'     => array( $terrace_label, __( 'Terrasse', 'partikulier' ), '' ),
								'es_garages'     => array( $garage, __( 'Parkings', 'partikulier' ), '' ),
								'es_floor'       => array( $floor, __( 'Étage', 'partikulier' ), '' ),
								'es_year_built'  => array( $year, __( 'Année de construction', 'partikulier' ), '' ),
								'es_energy_class' => array( $energy, __( 'Classe énergie', 'partikulier' ), '' ),
							);
							foreach ( $fields as $key => $f ) {
								if ( '' !== $f[0] && null !== $f[0] ) {
									printf(
										'<div class="pk-feature"><dt>%s</dt><dd>%s %s</dd></div>',
										esc_html( $f[1] ),
											esc_html( is_numeric( $f[0] ) ? number_format_i18n( (string) $f[0] ) : (string) $f[0] ),
										esc_html( $f[2] )
									);
								}
							}
							?>
						</dl>
					</section>

					<section class="pk-single-section pk-single-description" aria-label="<?php esc_attr_e( 'Description', 'partikulier' ); ?>">
						<h2 class="pk-single-section-title"><?php esc_html_e( 'Description', 'partikulier' ); ?></h2>
						<div class="pk-content">
							<?php the_content(); ?>
						</div>
					</section>
				</div>

				<aside class="pk-single-sidebar">
					<div class="pk-contact-card">
						<h2 class="pk-contact-title"><?php esc_html_e( 'Contacter le vendeur', 'partikulier' ); ?></h2>
						<p class="pk-contact-note"><?php esc_html_e( 'Annonce publiée gratuitement par un particulier. Pas de commission d’agence.', 'partikulier' ); ?></p>
						<?php
						$author = get_userdata( get_the_author_meta( 'ID' ) );
						if ( $author ) :
							?>
							<div class="pk-contact-owner">
								<span class="pk-contact-avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $author->display_name, 0, 1 ) ); ?></span>
								<div>
									<strong><?php echo esc_html( $author->display_name ); ?></strong>
									<span><?php esc_html_e( 'Particulier', 'partikulier' ); ?></span>
								</div>
							</div>
						<?php endif; ?>
					<div class="pk-contact-actions">
						<a class="pk-btn pk-btn-primary pk-btn-block" href="<?php echo esc_url( home_url( '/deposer-une-annonce/' ) ); ?>">
							<?php esc_html_e( 'Envoyer un message', 'partikulier' ); ?>
						</a>
						<a class="pk-btn pk-btn-outline pk-btn-block" href="<?php echo esc_url( get_post_type_archive_link( 'estate_property' ) ); ?>">
							<?php esc_html_e( 'Retour aux annonces', 'partikulier' ); ?>
						</a>
					</div>
						<?php
						$city_link = Partikulier_Geo::city_link( get_the_ID() );
						if ( $city_link ) :
							?>
							<a class="pk-contact-city" href="<?php echo esc_url( $city_link ); ?>">
								<?php esc_html_e( 'Voir les autres annonces dans cette ville', 'partikulier' ); ?> →
							</a>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
