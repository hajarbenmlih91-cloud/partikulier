<?php
/**
 * Template : Mes annonces (espace proprietaire).
 *
 * Connexion obligatoire. Affiche les annonces de l'utilisateur,
 * leurs vues, et les actions : vendre / louer / reactiver / supprimer.
 *
 * @package Partikulier
 *
 * Template Name: Mes annonces
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// --- Connexion obligatoire (login + retour dashboard) ---
if ( ! is_user_logged_in() ) {
	$login_url = add_query_arg(
		array(
			'redirect_to' => urlencode( get_permalink() ),
			'register'    => '1',
		),
		wp_login_url()
	);
	wp_safe_redirect( $login_url );
	exit;
}

$current_user = wp_get_current_user();
$my_listings  = get_posts( array(
	'post_type'      => PARTIKULIER_ESTATIK_POST_TYPE,
	'post_status'    => array( 'publish', 'pending', 'draft', 'trash' ),
	'author'         => $current_user->ID,
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

$total_views   = 0;
$total_saves   = 0;
$active_count  = 0;
foreach ( $my_listings as $l ) {
	$total_views  += (int) get_post_meta( $l->ID, '_pk_views', true );
	$total_saves  += class_exists( 'Partikulier_Owner_Insights' ) ? Partikulier_Owner_Insights::favorite_count( $l->ID ) : 0;
	$status        = get_post_meta( $l->ID, '_pk_status', true );
		if ( 'publish' === $l->post_status && ( '' === $status || 'actif' === $status ) ) {
		$active_count++;
	}
}

$status_labels = array(
	'actif'     => __( 'En ligne', 'partikulier' ),
	'vendu'     => __( 'Vendu', 'partikulier' ),
	'loue'      => __( 'Loué', 'partikulier' ),
		'archive'   => __( 'Archivé', 'partikulier' ),
		'pause'     => __( 'En pause', 'partikulier' ),
		'en_attente_whatsapp' => __( 'En attente de validation WhatsApp', 'partikulier' ),
);
?>

<section class="pk-dashboard">
	<div class="pk-container">
		<?php echo Partikulier_Geo::breadcrumbs_html(); // phpcs:ignore ?>

		<header class="pk-dashboard-head">
			<h1 class="pk-dashboard-title">
				<?php
				printf(
					/* translators: %s : nom de l'utilisateur */
					esc_html__( 'Bonjour %s', 'partikulier' ),
					esc_html( $current_user->display_name )
				);
				?>
			</h1>
			<p class="pk-dashboard-subtitle"><?php esc_html_e( 'Voici vos annonces et leurs statistiques.', 'partikulier' ); ?></p>
		</header>

			<div class="pk-stats-row">
			<div class="pk-stat">
				<span class="pk-stat-value"><?php echo (int) count( $my_listings ); ?></span>
				<span class="pk-stat-label"><?php esc_html_e( 'Annonces', 'partikulier' ); ?></span>
			</div>
			<div class="pk-stat">
				<span class="pk-stat-value"><?php echo (int) $active_count; ?></span>
				<span class="pk-stat-label"><?php esc_html_e( 'En ligne', 'partikulier' ); ?></span>
			</div>
				<div class="pk-stat">
					<span class="pk-stat-value"><?php echo (int) $total_views; ?></span>
					<span class="pk-stat-label"><?php esc_html_e( 'Vues totales', 'partikulier' ); ?></span>
				</div>
				<div class="pk-stat">
					<span class="pk-stat-value"><?php echo (int) $total_saves; ?></span>
					<span class="pk-stat-label"><?php esc_html_e( 'Favoris anonymisés', 'partikulier' ); ?></span>
				</div>
		</div>

		<?php if ( ! $my_listings ) : ?>
			<div class="pk-dashboard-empty">
				<p><?php esc_html_e( 'Vous n’avez pas encore d’annonce. C’est gratuit et ça prend 2 minutes !', 'partikulier' ); ?></p>
				<a class="pk-btn pk-btn-primary" href="<?php echo esc_url( home_url( '/deposer-une-annonce/' ) ); ?>"><?php esc_html_e( 'Déposer ma première annonce', 'partikulier' ); ?></a>
			</div>
		<?php else : ?>
			<div class="pk-listing-table-wrap">
				<ul class="pk-listing-list">
					<?php foreach ( $my_listings as $listing ) :
						$status = get_post_meta( $listing->ID, '_pk_status', true );
						$status = ( '' === $status || 'actif' === $status ) ? 'actif' : $status;
							$views  = (int) get_post_meta( $listing->ID, '_pk_views', true );
							$saves  = class_exists( 'Partikulier_Owner_Insights' ) ? Partikulier_Owner_Insights::favorite_count( $listing->ID ) : 0;
						$trashed = 'trash' === $listing->post_status;
						$closed  = in_array( $status, array( 'vendu', 'loue', 'archive' ), true );
						?>
					<li class="pk-listing-item<?php echo $trashed ? ' pk-listing-trashed' : ''; ?>">
						<div class="pk-listing-media">
							<?php
								$thumb = get_the_post_thumbnail( $listing->ID, 'pk-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
								echo $thumb ? $thumb : '<span class="pk-card-placeholder" aria-hidden="true">🏠</span>'; // phpcs:ignore
								if ( $closed ) {
									$watermark = 'vendu' === $status ? __( 'Vendu', 'partikulier' ) : ( 'loue' === $status ? __( 'Loué', 'partikulier' ) : __( 'Archivé', 'partikulier' ) );
									echo '<span class="pk-listing-watermark" aria-hidden="true">' . esc_html( $watermark ) . '</span>';
								}
								?>
						</div>
						<div class="pk-listing-info">
							<h2 class="pk-listing-name">
								<?php if ( $trashed ) : ?>
									<?php echo esc_html( $listing->post_title ); ?>
								<?php else : ?>
									<a href="<?php echo esc_url( get_permalink( $listing->ID ) ); ?>"><?php echo esc_html( $listing->post_title ); ?></a>
								<?php endif; ?>
							</h2>
							<p class="pk-listing-meta">
								<span class="pk-listing-date"><?php echo esc_html( date_i18n( 'd/m/Y', strtotime( $listing->post_date ) ) ); ?></span>
									<span class="pk-listing-views" aria-label="<?php esc_attr_e( 'vues', 'partikulier' ); ?>">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
										<?php echo (int) $views; ?>
									</span>
									<span class="pk-listing-views" aria-label="<?php esc_attr_e( 'favoris anonymisés', 'partikulier' ); ?>">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.9-8.6a5.5 5.5 0 0 0-.1-7.8z"/></svg>
										<?php echo (int) $saves; ?>
									</span>
							</p>
							<?php if ( ! $trashed ) : ?>
							<span class="pk-listing-status pk-status-<?php echo esc_attr( $status ); ?>">
								<?php echo esc_html( isset( $status_labels[ $status ] ) ? $status_labels[ $status ] : $status ); ?>
							</span>
							<?php endif; ?>
						</div>
						<div class="pk-listing-actions">
								<?php if ( $trashed ) : ?>
									<button type="button" class="pk-btn pk-btn-outline pk-btn-sm pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="reactivate"><?php esc_html_e( 'Restaurer', 'partikulier' ); ?></button>
									<span class="pk-listing-trashed-note"><?php esc_html_e( 'Dans la corbeille', 'partikulier' ); ?></span>
								<?php elseif ( 'actif' === $status && 'publish' === $listing->post_status ) : ?>
									<button type="button" class="pk-btn pk-btn-dark pk-btn-sm pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="mark_sold"><?php esc_html_e( 'Marquer vendu', 'partikulier' ); ?></button>
									<button type="button" class="pk-btn pk-btn-outline pk-btn-sm pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="mark_rented"><?php esc_html_e( 'Marquer loué', 'partikulier' ); ?></button>
									<button type="button" class="pk-btn pk-btn-outline pk-btn-sm pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="pause"><?php esc_html_e( 'Mettre en pause', 'partikulier' ); ?></button>
									<a class="pk-btn pk-btn-outline pk-btn-sm" href="<?php echo esc_url( add_query_arg( array( 'edit' => $listing->ID ), home_url( '/deposer-une-annonce/' ) ) ); ?>"><?php esc_html_e( 'Modifier', 'partikulier' ); ?></a>
									<button type="button" class="pk-btn-text pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="archive" data-confirm="<?php esc_attr_e( 'Retirer cette annonce des résultats tout en conservant sa page publique ?', 'partikulier' ); ?>"><?php esc_html_e( 'Retirer (garder la page SEO)', 'partikulier' ); ?></button>
								<?php elseif ( class_exists( 'Partikulier_WhatsApp_Verification' ) && Partikulier_WhatsApp_Verification::STATUS_PENDING === $status ) : ?>
									<a class="pk-btn pk-btn-outline pk-btn-sm" href="<?php echo esc_url( add_query_arg( array( 'edit' => $listing->ID ), home_url( '/deposer-une-annonce/' ) ) ); ?>"><?php esc_html_e( 'Modifier', 'partikulier' ); ?></a>
									<button type="button" class="pk-btn-text pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="archive" data-confirm="<?php esc_attr_e( 'Retirer cette annonce des résultats tout en conservant sa page publique ?', 'partikulier' ); ?>"><?php esc_html_e( 'Retirer (garder la page SEO)', 'partikulier' ); ?></button>
								<?php elseif ( $closed ) : ?>
									<button type="button" class="pk-btn pk-btn-primary pk-btn-sm pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="reactivate"><?php esc_html_e( 'Remettre en ligne', 'partikulier' ); ?></button>
								<?php else : ?>
									<button type="button" class="pk-btn pk-btn-primary pk-btn-sm pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="reactivate"><?php esc_html_e( 'Réactiver', 'partikulier' ); ?></button>
									<button type="button" class="pk-btn-text pk-manage-btn" data-post-id="<?php echo (int) $listing->ID; ?>" data-action="archive" data-confirm="<?php esc_attr_e( 'Retirer cette annonce des résultats tout en conservant sa page publique ?', 'partikulier' ); ?>"><?php esc_html_e( 'Retirer (garder la page SEO)', 'partikulier' ); ?></button>
								<?php endif; ?>
						</div>
						<p class="pk-listing-feedback" aria-live="polite"></p>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
