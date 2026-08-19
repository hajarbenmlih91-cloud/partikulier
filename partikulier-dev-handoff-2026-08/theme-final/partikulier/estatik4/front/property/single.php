<?php
/**
 * Override ESTATIK : fiche annonce unique (design Partikulier).
 *
 * Reprend les donnees Estatik (sections, galerie, metas) mais avec notre markup
 * SEO-first. Ce fichier est charge par Estatik via le filtre es_template_path.
 *
 * @package Partikulier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post = get_queried_object();

// Le routeur du thème n’appelle ce template que pour le CPT Estatik actif.
// Estatik 4.3.4 ne conserve pas les anciennes fonctions de template, mais les
// données WordPress (post, taxonomies et métadonnées) restent disponibles.
if ( ! $post || empty( $post->ID ) ) {
	return;
}


$price    = get_post_meta( $post->ID, 'es_property_price', true ) ?: get_post_meta( $post->ID, 'es_price', true );
$surface  = get_post_meta( $post->ID, 'es_property_area', true ) ?: get_post_meta( $post->ID, 'es_size', true );
	$rooms    = get_post_meta( $post->ID, 'es_property_total_rooms', true ) ?: get_post_meta( $post->ID, 'es_rooms', true );
	$bedrooms = get_post_meta( $post->ID, 'es_property_bedrooms', true ) ?: get_post_meta( $post->ID, 'es_bedrooms', true );
	$bedrooms_label = get_post_meta( $post->ID, '_pk_bedrooms_label', true ) ?: $bedrooms;
	$living_rooms = get_post_meta( $post->ID, '_pk_living_rooms_label', true ) ?: get_post_meta( $post->ID, '_pk_living_rooms', true );
	$bathrooms = get_post_meta( $post->ID, 'es_property_bathrooms', true ) ?: get_post_meta( $post->ID, 'es_bathrooms', true );
		$bathrooms_label = get_post_meta( $post->ID, '_pk_bathrooms_label', true ) ?: $bathrooms;
		$terrace = get_post_meta( $post->ID, '_pk_terrace', true );
		$terrace_surface = get_post_meta( $post->ID, '_pk_terrace_surface', true );
		$vis_a_vis = get_post_meta( $post->ID, '_pk_vis_a_vis', true );
		$sunshine = get_post_meta( $post->ID, '_pk_sunshine', true );
			$terrace_label = 'Oui' === $terrace ? __( 'Oui', 'partikulier' ) . ( $terrace_surface ? ' · ' . $terrace_surface . ' m²' : '' ) : __( 'Non', 'partikulier' );
		$bedrooms_display = '0' === (string) $bedrooms_label ? __( 'Studio', 'partikulier' ) : ( '3+' === (string) $bedrooms_label ? __( '3 chambres ou plus', 'partikulier' ) : ( $bedrooms_label ? $bedrooms_label . ' ' . ( '1' === (string) $bedrooms_label ? __( 'chambre', 'partikulier' ) : __( 'chambres', 'partikulier' ) ) : '' ) );
		$living_display = '0' === (string) $living_rooms ? __( 'Pièce principale', 'partikulier' ) : ( '3+' === (string) $living_rooms ? __( '3 salons ou plus', 'partikulier' ) : ( $living_rooms ? $living_rooms . ' ' . ( '1' === (string) $living_rooms ? __( 'salon', 'partikulier' ) : __( 'salons', 'partikulier' ) ) : '' ) );
		$bathrooms_display = '3+' === (string) $bathrooms_label ? __( '3 salles de bains ou plus', 'partikulier' ) : ( $bathrooms_label ? $bathrooms_label . ' ' . ( '1' === (string) $bathrooms_label ? __( 'salle de bains', 'partikulier' ) : __( 'salles de bains', 'partikulier' ) ) : '' );
$location = Partikulier_Geo::location_string( $post->ID );

$types   = wp_get_object_terms( $post->ID, PARTIKULIER_ESTATIK_TYPE_TAXONOMY, array( 'number' => 1, 'fields' => 'names' ) );
$actions = wp_get_object_terms( $post->ID, PARTIKULIER_ESTATIK_CATEGORY_TAXONOMY, array( 'number' => 1, 'fields' => 'names' ) );
$type    = ( ! is_wp_error( $types ) && $types ) ? $types[0] : __( 'Bien', 'partikulier' );
$action  = ( ! is_wp_error( $actions ) && $actions ) ? $actions[0] : '';

// Statut proprietaire : vendu / loue / archive / actif.
	$pk_status  = get_post_meta( $post->ID, '_pk_status', true );
	$pk_status  = ( '' === $pk_status || 'actif' === $pk_status ) ? '' : $pk_status;
	$closed_statuses = array( 'vendu', 'loue', 'archive' );
	$is_closed = in_array( $pk_status, $closed_statuses, true );
	$closed_label = 'vendu' === $pk_status ? __( 'Vendu', 'partikulier' ) : ( 'loue' === $pk_status ? __( 'Loué', 'partikulier' ) : __( 'Annonce archivée', 'partikulier' ) );
$pk_views   = (int) get_post_meta( $post->ID, '_pk_views', true );
	$owner_name = get_post_meta( $post->ID, '_pk_owner_name', true );
	$owner_phone = get_post_meta( $post->ID, '_pk_owner_phone', true );
	$owner_role  = get_post_meta( $post->ID, '_pk_owner_role', true );
	$buyer_contact_url = ! $is_closed && class_exists( 'Partikulier_Buyer_Qualification' ) ? Partikulier_Buyer_Qualification::contact_url( $post->ID ) : '';
	$buyer_reference = class_exists( 'Partikulier_Buyer_Qualification' ) ? Partikulier_Buyer_Qualification::reference_for( $post->ID ) : '';

// Galerie : images Estatik + fallback featured.
$gallery_ids = array();
	if ( function_exists( 'es_get_property_gallery' ) ) {
		$gallery_data = es_get_property_gallery( $post->ID );
	if ( is_array( $gallery_data ) ) {
		foreach ( $gallery_data as $img ) {
			if ( is_array( $img ) && ! empty( $img['id'] ) ) {
				$gallery_ids[] = (int) $img['id'];
			} elseif ( is_numeric( $img ) ) {
				$gallery_ids[] = (int) $img;
			}
		}
		}
	}
	// Le formulaire Partikulier enregistre les images dans cette métadonnée, y compris
	// lorsque la version d’Estatik ne fournit pas de fonction de galerie publique.
	if ( ! $gallery_ids ) {
		$stored_gallery = get_post_meta( $post->ID, 'es_property_gallery', true );
		if ( is_array( $stored_gallery ) ) {
			$gallery_ids = array_map( 'absint', $stored_gallery );
		}
	}
	$gallery_ids = array_slice( array_unique( $gallery_ids ), 0, 10 );
$thumb       = get_post_thumbnail_id( $post );
if ( $thumb && ! in_array( $thumb, $gallery_ids, true ) ) {
	array_unshift( $gallery_ids, $thumb );
}
?>

<article class="pk-single pk-single-estatik<?php echo $is_closed ? ' pk-single-closed' : ''; ?>" itemscope itemtype="https://schema.org/RealEstateListing">
	<div class="pk-container">
		<?php echo Partikulier_Geo::breadcrumbs_html(); // phpcs:ignore ?>

		<header class="pk-single-head">
			<div class="pk-single-title-block">
					<?php if ( $is_closed ) : ?>
						<span class="pk-single-badge pk-badge-<?php echo esc_attr( sanitize_title( $pk_status ) ); ?>"><?php echo esc_html( $closed_label ); ?></span>
				<?php elseif ( $action ) : ?>
					<span class="pk-single-badge pk-badge-<?php echo esc_attr( sanitize_title( $action ) ); ?>"><?php echo esc_html( $action ); ?></span>
				<?php endif; ?>
				<h1 class="pk-single-title" itemprop="name"><?php echo esc_html( get_the_title( $post ) ); ?></h1>
				<p class="pk-single-location" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
					<span itemprop="addressLocality"><?php echo esc_html( $location ); ?></span>
					<?php if ( $type ) : ?>
						<span class="pk-single-type">· <?php echo esc_html( $type ); ?></span>
					<?php endif; ?>
				</p>
			</div>
			<?php if ( $price ) : ?>
				<div class="pk-single-price" itemprop="price">
					<?php echo esc_html( $price ); ?>
					<span class="pk-single-price-note"><?php esc_html_e( 'FAI', 'partikulier' ); ?></span>
				</div>
			<?php endif; ?>
		</header>

			<?php if ( $gallery_ids ) : ?>
				<?php $gallery_id = 'pk-gallery-' . (int) $post->ID; ?>
				<section class="pk-single-gallery" data-pk-carousel aria-roledescription="<?php esc_attr_e( 'carrousel', 'partikulier' ); ?>" aria-label="<?php esc_attr_e( 'Photos du bien', 'partikulier' ); ?>">
					<div class="pk-carousel-track" id="<?php echo esc_attr( $gallery_id ); ?>" tabindex="0">
						<?php foreach ( $gallery_ids as $i => $id ) : ?>
							<?php
							$img  = wp_get_attachment_image_url( $id, 'pk-hero' );
							$avif = $img ? Partikulier_AVIF::avif_path_for_url( $img ) : false;
							$alt  = get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: get_the_title( $post );
							?>
							<?php if ( $img ) : ?>
								<figure class="pk-single-gallery-item pk-carousel-slide" aria-label="<?php echo esc_attr( sprintf( __( 'Photo %1$d sur %2$d', 'partikulier' ), $i + 1, count( $gallery_ids ) ) ); ?>">
									<picture>
										<?php if ( $avif ) : ?>
											<source type="image/avif" srcset="<?php echo esc_attr( $avif ); ?>">
										<?php endif; ?>
										<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>" decoding="async" <?php echo 0 === $i ? 'fetchpriority="high"' : ''; ?>>
									</picture>
									<?php if ( $is_closed ) : ?>
										<span class="pk-photo-watermark" aria-hidden="true"><?php echo esc_html( $closed_label ); ?></span>
									<?php endif; ?>
								</figure>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
					<?php if ( count( $gallery_ids ) > 1 ) : ?>
						<nav class="pk-carousel-controls" aria-label="<?php esc_attr_e( 'Navigation des photos', 'partikulier' ); ?>">
							<button class="pk-carousel-button pk-carousel-prev" type="button" aria-controls="<?php echo esc_attr( $gallery_id ); ?>" aria-label="<?php esc_attr_e( 'Photo précédente', 'partikulier' ); ?>">‹</button>
							<span class="pk-carousel-count" aria-live="polite">1 / <?php echo (int) count( $gallery_ids ); ?></span>
							<button class="pk-carousel-button pk-carousel-next" type="button" aria-controls="<?php echo esc_attr( $gallery_id ); ?>" aria-label="<?php esc_attr_e( 'Photo suivante', 'partikulier' ); ?>">›</button>
						</nav>
						<div class="pk-carousel-dots" role="tablist" aria-label="<?php esc_attr_e( 'Choisir une photo', 'partikulier' ); ?>">
							<?php foreach ( $gallery_ids as $i => $id ) : ?>
								<button type="button" role="tab" class="pk-carousel-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Afficher la photo %d', 'partikulier' ), $i + 1 ) ); ?>" data-pk-slide="<?php echo (int) $i; ?>"></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</section>
				<?php if ( count( $gallery_ids ) > 1 ) : ?>
					<script>
					(function () {
						var gallery = document.querySelector('[data-pk-carousel]');
						if (!gallery) return;
						var track = gallery.querySelector('.pk-carousel-track');
						var slides = gallery.querySelectorAll('.pk-carousel-slide');
						var dots = gallery.querySelectorAll('.pk-carousel-dot');
						var count = gallery.querySelector('.pk-carousel-count');
						var current = 0;
						function setCurrent(index, move) {
							current = Math.max(0, Math.min(index, slides.length - 1));
							if (move) track.scrollTo({ left: track.clientWidth * current, behavior: 'smooth' });
							if (count) count.textContent = (current + 1) + ' / ' + slides.length;
							dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === current); dot.setAttribute('aria-selected', i === current ? 'true' : 'false'); });
						}
						gallery.querySelector('.pk-carousel-prev').addEventListener('click', function () { setCurrent(current - 1, true); });
						gallery.querySelector('.pk-carousel-next').addEventListener('click', function () { setCurrent(current + 1, true); });
						dots.forEach(function (dot) { dot.addEventListener('click', function () { setCurrent(parseInt(dot.getAttribute('data-pk-slide'), 10), true); }); });
						track.addEventListener('scroll', function () { window.requestAnimationFrame(function () { setCurrent(Math.round(track.scrollLeft / Math.max(track.clientWidth, 1)), false); }); }, { passive: true });
						track.addEventListener('keydown', function (event) { if (event.key === 'ArrowLeft') { event.preventDefault(); setCurrent(current - 1, true); } if (event.key === 'ArrowRight') { event.preventDefault(); setCurrent(current + 1, true); } });
					}());
					</script>
				<?php endif; ?>
			<?php endif; ?>

		<div class="pk-single-grid">
			<div class="pk-single-main">
				<section class="pk-single-section" aria-label="<?php esc_attr_e( 'Caractéristiques', 'partikulier' ); ?>">
					<h2 class="pk-single-section-title"><?php esc_html_e( 'Caractéristiques', 'partikulier' ); ?></h2>
					<dl class="pk-features">
						<?php
						$fields = array(
								'es_property_area' => array( $surface, __( 'Surface', 'partikulier' ), 'm²' ),
								'es_property_bedrooms' => array( $bedrooms_display, __( 'Chambres', 'partikulier' ), '' ),
								'_pk_living_rooms' => array( $living_display, __( 'Salons', 'partikulier' ), '' ),
								'es_property_bathrooms' => array( $bathrooms_display, __( 'Salles de bains', 'partikulier' ), '' ),
								'_pk_terrace'     => array( $terrace_label, __( 'Terrasse', 'partikulier' ), '' ),
								'_pk_vis_a_vis'   => array( 'Oui' === $vis_a_vis ? __( 'Sans vis-à-vis', 'partikulier' ) : '', __( 'Vue', 'partikulier' ), '' ),
								'_pk_sunshine'    => array( $sunshine, __( 'Ensoleillement', 'partikulier' ), '' ),
							'es_garages'     => array( get_post_meta( $post->ID, 'es_garages', true ), __( 'Parkings', 'partikulier' ), '' ),
							'es_floor'       => array( get_post_meta( $post->ID, 'es_floor', true ), __( 'Étage', 'partikulier' ), '' ),
							'es_year_built'  => array( get_post_meta( $post->ID, 'es_year_built', true ), __( 'Année de construction', 'partikulier' ), '' ),
							'es_energy_class' => array( get_post_meta( $post->ID, 'es_energy_class', true ), __( 'Classe énergie', 'partikulier' ), '' ),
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
						<?php
						if ( has_excerpt( $post ) ) {
							echo '<p class="pk-lead">' . esc_html( get_the_excerpt( $post ) ) . '</p>';
						}
						the_content();
						?>
					</div>
				</section>
			</div>

			<aside class="pk-single-sidebar">
				<div class="pk-contact-card">
					<h2 class="pk-contact-title"><?php esc_html_e( 'Contacter le vendeur', 'partikulier' ); ?></h2>
					<p class="pk-contact-note"><?php esc_html_e( 'Annonce gratuite publiée par un particulier. Aucun frais d’agence.', 'partikulier' ); ?></p>
					<?php if ( $is_closed ) : ?>
						<div class="pk-contact-sold">
							<strong><?php echo esc_html( $closed_label ); ?></strong>
							<span><?php esc_html_e( 'Cette annonce ne reçoit plus de contacts.', 'partikulier' ); ?></span>
					</div>
				<?php endif; ?>
					<?php
					$author = get_userdata( $post->post_author );
					if ( $author ) :
						?>
				<div class="pk-contact-owner">
								<span class="pk-contact-avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $owner_name ? $owner_name : $author->display_name, 0, 1 ) ); ?></span>
								<div>
									<strong><?php echo esc_html( $owner_name ? $owner_name : $author->display_name ); ?></strong>
									<span><?php echo 'mandataire' === $owner_role ? esc_html__( 'Mandataire', 'partikulier' ) : esc_html__( 'Propriétaire', 'partikulier' ); ?></span>
								</div>
							</div>
						<?php endif; ?>
						<?php if ( $buyer_contact_url ) : ?>
							<div class="pk-buyer-contact-flow">
								<p><?php esc_html_e( 'Envoyez-nous cette annonce sur WhatsApp. Après contrôle de votre demande, nous vous transmettons les coordonnées du propriétaire.', 'partikulier' ); ?></p>
								<a class="pk-btn pk-btn-primary pk-btn-block" href="<?php echo esc_url( $buyer_contact_url ); ?>" target="_blank" rel="noopener">
									<?php esc_html_e( 'Demander le contact sur WhatsApp', 'partikulier' ); ?>
								</a>
								<small><?php printf( esc_html__( 'Référence de la demande : %s', 'partikulier' ), esc_html( $buyer_reference ) ); ?></small>
								<small><?php esc_html_e( 'Vos critères seront demandés sur WhatsApp. Les annonces similaires ne sont envoyées qu’avec votre accord explicite.', 'partikulier' ); ?></small>
							</div>
						<?php elseif ( ! $is_closed ) : ?>
							<p class="pk-contact-note"><?php esc_html_e( 'Le contact WhatsApp sera bientôt disponible pour cette annonce.', 'partikulier' ); ?></p>
						<?php endif; ?>
					<?php
					$city_link = Partikulier_Geo::city_link( $post->ID );
					if ( $city_link ) :
						?>
				<a class="pk-contact-city" href="<?php echo esc_url( $city_link ); ?>">
								<?php esc_html_e( 'Voir les autres annonces dans cette ville', 'partikulier' ); ?> →
							</a>
							<?php if ( $pk_views ) : ?>
								<span class="pk-contact-views" aria-label="<?php esc_attr_e( 'Cette annonce a été vue', 'partikulier' ); ?>">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
									<?php printf( esc_html( _n( '%d vue', '%d vues', $pk_views, 'partikulier' ) ), absint( $pk_views ) ); ?>
								</span>
							<?php endif; ?>
					<?php endif; ?>
				</div>
			</aside>
		</div>
	</div>
</article>

	<script type="module">
		// Compteur de vues unique par visiteur (24 h).
				if (!<?php echo $is_closed ? 'true' : 'false'; ?> && document.cookie.indexOf("pk_v_<?php echo (int) $post->ID; ?>=") === -1) {
			fetch("<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>", {
				method: "POST",
				body: (new URLSearchParams({ action: "pk_views_counter", post_id: "<?php echo (int) $post->ID; ?>", nonce: "<?php echo esc_js( wp_create_nonce( 'pk_views_counter' ) ); ?>" })),
				credentials: "same-origin"
			});
	}
</script>
