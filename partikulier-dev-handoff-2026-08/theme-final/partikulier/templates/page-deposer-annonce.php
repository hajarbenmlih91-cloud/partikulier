<?php
/**
 * Template : Deposer une annonce (page "deposer-une-annonce").
 *
 * Formulaire front-end sans jQuery (fetch + FormData), progressif.
 *
 * @package Partikulier
 *
 * Template Name: Déposer une annonce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$edit_id      = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;
$editing_post = null;
if ( $edit_id ) {
	if ( ! is_user_logged_in() ) {
		wp_safe_redirect( wp_login_url( add_query_arg( 'edit', $edit_id, get_permalink() ) ) );
		exit;
	}
	$editing_post = get_post( $edit_id );
	if ( ! $editing_post || PARTIKULIER_ESTATIK_POST_TYPE !== $editing_post->post_type ) {
		wp_die( esc_html__( 'Cette annonce est introuvable.', 'partikulier' ), __( 'Annonce introuvable', 'partikulier' ), array( 'response' => 404 ) );
	}
	if ( (int) get_current_user_id() !== (int) $editing_post->post_author && ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Vous n’êtes pas autorisé à modifier cette annonce.', 'partikulier' ), __( 'Accès refusé', 'partikulier' ), array( 'response' => 403 ) );
	}
}

get_header();

$types   = get_terms( array( 'taxonomy' => PARTIKULIER_ESTATIK_TYPE_TAXONOMY, 'hide_empty' => false ) );
$actions = get_terms( array( 'taxonomy' => PARTIKULIER_ESTATIK_CATEGORY_TAXONOMY, 'hide_empty' => false ) );
$cities  = get_terms( array( 'taxonomy' => PARTIKULIER_ESTATIK_LOCATION_TAXONOMY, 'hide_empty' => false, 'orderby' => 'name', 'number' => 80 ) );
?>

<section class="pk-submit">
	<div class="pk-container">
		<?php echo Partikulier_Geo::breadcrumbs_html(); // phpcs:ignore ?>

		<header class="pk-submit-head">
			<h1 class="pk-submit-title"><?php echo esc_html( $editing_post ? __( 'Modifier votre annonce', 'partikulier' ) : __( 'Déposez votre annonce gratuitement', 'partikulier' ) ); ?></h1>
			<p class="pk-submit-subtitle">
				<?php echo esc_html( $editing_post ? __( 'Vos modifications seront remises en attente jusqu’à la prochaine validation WhatsApp.', 'partikulier' ) : __( 'Publiez votre bien en 2 minutes. Pas de commission, pas d’intermédiaire : vous traitez directement avec les acheteurs et locataires.', 'partikulier' ) ); ?>
			</p>
		</header>

		<form class="pk-form" id="pk-submit-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="action" value="pk_submit_listing">
				<input type="hidden" name="pk_form_action" value="pk_submit_listing">
				<?php if ( $editing_post ) : ?>
					<input type="hidden" name="pk_edit_id" value="<?php echo (int) $editing_post->ID; ?>">
				<?php endif; ?>
			<?php wp_nonce_field( 'pk_submit_listing', 'nonce' ); ?>

			<div class="pk-form-grid">
				<div class="pk-form-col pk-form-main">
					<fieldset class="pk-fieldset">
						<legend><?php esc_html_e( 'Votre bien', 'partikulier' ); ?></legend>

						<div class="pk-field">
							<label for="pk-title"><?php esc_html_e( 'Titre de l’annonce *', 'partikulier' ); ?></label>
							<input type="text" id="pk-title" name="pk_title" required minlength="10" maxlength="120" placeholder="<?php esc_attr_e( 'Ex : Appartement lumineux 3 pièces avec balcon', 'partikulier' ); ?>">
						</div>

						<div class="pk-field-row">
							<div class="pk-field pk-field-half">
								<label for="pk-action"><?php esc_html_e( 'Vous souhaitez', 'partikulier' ); ?></label>
								<select id="pk-action" name="pk_listing_action">
									<?php foreach ( (array) $actions as $term ) : ?>
										<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="pk-field pk-field-half">
								<label for="pk-type"><?php esc_html_e( 'Type de bien', 'partikulier' ); ?></label>
								<select id="pk-type" name="pk_type">
									<?php foreach ( (array) $types as $term ) : ?>
										<option value="<?php echo esc_attr( $term->term_id ); ?>"><?php echo esc_html( $term->name ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<div class="pk-field-row">
							<div class="pk-field pk-field-half">
								<label for="pk-price"><?php esc_html_e( 'Prix (€)', 'partikulier' ); ?></label>
								<input type="text" id="pk-price" name="pk_price" inputmode="numeric" placeholder="<?php esc_attr_e( 'Ex : 245000', 'partikulier' ); ?>">
							</div>
							<div class="pk-field pk-field-half">
								<label for="pk-city"><?php esc_html_e( 'Ville', 'partikulier' ); ?></label>
								<select id="pk-city" name="pk_city">
									<option value=""><?php esc_html_e( 'Choisir une ville…', 'partikulier' ); ?></option>
									<?php foreach ( (array) $cities as $term ) : ?>
										<option value="<?php echo esc_attr( $term->term_id ); ?>"><?php echo esc_html( $term->name ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

							<div class="pk-field-row">
								<div class="pk-field pk-field-third">
									<label for="pk-surface"><?php esc_html_e( 'Surface (m²)', 'partikulier' ); ?></label>
									<input type="number" id="pk-surface" name="pk_surface" min="0" inputmode="numeric">
								</div>
								<div class="pk-field pk-field-third">
									<label for="pk-bedrooms"><?php esc_html_e( 'Nombre de chambres', 'partikulier' ); ?></label>
									<select id="pk-bedrooms" name="pk_bedrooms">
										<option value=""><?php esc_html_e( 'Choisir…', 'partikulier' ); ?></option>
										<option value="0"><?php esc_html_e( 'Studio / 0 chambre', 'partikulier' ); ?></option>
										<option value="1"><?php esc_html_e( '1 chambre', 'partikulier' ); ?></option>
										<option value="2"><?php esc_html_e( '2 chambres', 'partikulier' ); ?></option>
										<option value="3+"><?php esc_html_e( '3 chambres ou plus', 'partikulier' ); ?></option>
									</select>
								</div>
								<div class="pk-field pk-field-third">
									<label for="pk-living-rooms"><?php esc_html_e( 'Nombre de salons', 'partikulier' ); ?></label>
									<select id="pk-living-rooms" name="pk_living_rooms">
										<option value=""><?php esc_html_e( 'Choisir…', 'partikulier' ); ?></option>
										<option value="0"><?php esc_html_e( '0 salon — pièce principale', 'partikulier' ); ?></option>
										<option value="1"><?php esc_html_e( '1 salon', 'partikulier' ); ?></option>
										<option value="2"><?php esc_html_e( '2 salons', 'partikulier' ); ?></option>
										<option value="3+"><?php esc_html_e( '3 salons ou plus', 'partikulier' ); ?></option>
									</select>
								</div>
							</div>

							<div class="pk-field-row">
								<div class="pk-field pk-field-half">
									<label for="pk-bathrooms"><?php esc_html_e( 'Nombre de salles de bains', 'partikulier' ); ?></label>
									<select id="pk-bathrooms" name="pk_bathrooms">
										<option value=""><?php esc_html_e( 'Choisir…', 'partikulier' ); ?></option>
										<option value="1"><?php esc_html_e( '1 salle de bains', 'partikulier' ); ?></option>
										<option value="2"><?php esc_html_e( '2 salles de bains', 'partikulier' ); ?></option>
										<option value="3+"><?php esc_html_e( '3 salles de bains ou plus', 'partikulier' ); ?></option>
									</select>
								</div>
								<div class="pk-field pk-field-half">
									<label for="pk-terrace"><?php esc_html_e( 'Terrasse', 'partikulier' ); ?></label>
									<select id="pk-terrace" name="pk_terrace">
										<option value="Non"><?php esc_html_e( 'Non', 'partikulier' ); ?></option>
										<option value="Oui"><?php esc_html_e( 'Oui', 'partikulier' ); ?></option>
									</select>
								</div>
							</div>

								<div class="pk-field" id="pk-terrace-surface-field" hidden>
									<label for="pk-terrace-surface"><?php esc_html_e( 'Superficie de la terrasse (m²)', 'partikulier' ); ?></label>
									<input type="number" id="pk-terrace-surface" name="pk_terrace_surface" min="1" inputmode="numeric">
								</div>

								<div class="pk-field-row">
									<div class="pk-field pk-field-half">
										<label for="pk-vis-a-vis"><?php esc_html_e( 'Sans vis-à-vis', 'partikulier' ); ?></label>
										<select id="pk-vis-a-vis" name="pk_vis_a_vis">
											<option value="Non"><?php esc_html_e( 'Non', 'partikulier' ); ?></option>
											<option value="Oui"><?php esc_html_e( 'Oui', 'partikulier' ); ?></option>
										</select>
									</div>
									<div class="pk-field pk-field-half">
										<label for="pk-sunshine"><?php esc_html_e( 'Ensoleillement', 'partikulier' ); ?></label>
										<select id="pk-sunshine" name="pk_sunshine">
											<option value=""><?php esc_html_e( 'Choisir…', 'partikulier' ); ?></option>
											<option value="Ensoleillé le matin"><?php esc_html_e( 'Ensoleillé le matin', 'partikulier' ); ?></option>
											<option value="Ensoleillé l’après-midi"><?php esc_html_e( 'Ensoleillé l’après-midi', 'partikulier' ); ?></option>
											<option value="Toute la journée"><?php esc_html_e( 'Toute la journée', 'partikulier' ); ?></option>
											<option value="Très peu"><?php esc_html_e( 'Très peu', 'partikulier' ); ?></option>
										</select>
									</div>
								</div>

							<div class="pk-field">
							<label for="pk-description"><?php esc_html_e( 'Description *', 'partikulier' ); ?></label>
							<textarea id="pk-description" name="pk_description" required minlength="50" rows="6" placeholder="<?php esc_attr_e( 'Décrivez votre bien : état, atouts, quartier, transports…', 'partikulier' ); ?>"></textarea>
						</div>
					</fieldset>
				</div>

				<div class="pk-form-col pk-form-side">
					<fieldset class="pk-fieldset">
						<legend><?php esc_html_e( 'Vos photos', 'partikulier' ); ?></legend>
						<div class="pk-field">
							<label class="pk-dropzone" id="pk-dropzone">
								<span class="pk-dropzone-icon" aria-hidden="true">📷</span>
								<span class="pk-dropzone-text">
									<strong><?php esc_html_e( 'Glissez vos photos ici', 'partikulier' ); ?></strong>
									<?php esc_html_e( 'ou cliquez pour parcourir (15 photos maximum, JPG/PNG)', 'partikulier' ); ?>
								</span>
								<input type="file" id="pk-photos" name="pk_photos[]" accept="image/jpeg,image/png,image/webp,image/avif" multiple hidden>
							</label>
							<ul class="pk-photo-preview" id="pk-photo-preview" aria-live="polite"></ul>
						</div>
					</fieldset>

					<fieldset class="pk-fieldset">
						<legend><?php esc_html_e( 'Vous (simple et rapide)', 'partikulier' ); ?></legend>
						<div class="pk-field">
							<label for="pk-name"><?php esc_html_e( 'Votre nom *', 'partikulier' ); ?></label>
							<input type="text" id="pk-name" name="pk_name" required minlength="2" autocomplete="name" placeholder="<?php esc_attr_e( 'Jean Dupont', 'partikulier' ); ?>">
						</div>
						<div class="pk-field-row">
							<div class="pk-field pk-field-half">
								<label for="pk-email"><?php esc_html_e( 'E-mail', 'partikulier' ); ?></label>
								<input type="email" id="pk-email" name="pk_email" autocomplete="email" placeholder="<?php esc_attr_e( 'vous@exemple.com', 'partikulier' ); ?>">
							</div>
							<div class="pk-field pk-field-half">
								<label for="pk-phone"><?php esc_html_e( 'Téléphone', 'partikulier' ); ?></label>
									<input type="tel" id="pk-phone" name="pk_phone" required autocomplete="tel" placeholder="<?php esc_attr_e( '06 12 34 56 78', 'partikulier' ); ?>">
							</div>
						</div>
							<small class="pk-field-hint"><?php esc_html_e( 'Votre téléphone est requis pour demander la validation via WhatsApp. Votre e-mail reste facultatif.', 'partikulier' ); ?></small>

						<div class="pk-field pk-role-field">
							<label><?php esc_html_e( 'Qui êtes-vous ?', 'partikulier' ); ?></label>
							<div class="pk-role-switch" role="group" aria-label="<?php esc_attr_e( 'Vous êtes', 'partikulier' ); ?>">
								<label class="pk-role-btn pk-role-active">
									<input type="radio" name="pk_role" value="proprietaire" checked>
									<span class="pk-role-icon" aria-hidden="true">🏠</span>
									<strong><?php esc_html_e( 'Propriétaire', 'partikulier' ); ?></strong>
									<span><?php esc_html_e( 'Je vends ou loue mon bien', 'partikulier' ); ?></span>
								</label>
								<label class="pk-role-btn">
									<input type="radio" name="pk_role" value="mandataire">
									<span class="pk-role-icon" aria-hidden="true">📋</span>
									<strong><?php esc_html_e( 'Mandataire', 'partikulier' ); ?></strong>
									<span><?php esc_html_e( 'Je gère pour quelqu’un', 'partikulier' ); ?></span>
								</label>
							</div>
						</div>
					</fieldset>

						<div class="pk-form-actions">
							<p class="pk-verification-note"><?php esc_html_e( 'Après l’enregistrement, vous enverrez un message WhatsApp prérempli. L’équipe vérifiera ce message avant de mettre l’annonce en ligne.', 'partikulier' ); ?></p>
							<button type="submit" class="pk-btn pk-btn-primary pk-btn-block" id="pk-submit-btn">
								<?php echo esc_html( $editing_post ? __( 'Enregistrer et redemander la validation WhatsApp', 'partikulier' ) : __( 'Demander la validation WhatsApp', 'partikulier' ) ); ?>
						</button>
						<p class="pk-form-note" id="pk-form-status" aria-live="polite"></p>
					</div>
				</div>
			</div>
		</form>
	</div>
</section>

<?php if ( $editing_post ) :
	$edit_type_ids     = wp_get_object_terms( $editing_post->ID, PARTIKULIER_ESTATIK_TYPE_TAXONOMY, array( 'fields' => 'ids' ) );
	$edit_city_ids     = wp_get_object_terms( $editing_post->ID, PARTIKULIER_ESTATIK_LOCATION_TAXONOMY, array( 'fields' => 'ids' ) );
	$edit_action_terms = wp_get_object_terms( $editing_post->ID, PARTIKULIER_ESTATIK_CATEGORY_TAXONOMY );
	$edit_values       = array(
		'pk_title'           => $editing_post->post_title,
		'pk_description'     => $editing_post->post_content,
		'pk_listing_action'  => $edit_action_terms && ! is_wp_error( $edit_action_terms ) ? $edit_action_terms[0]->slug : 'a-vendre',
		'pk_type'            => $edit_type_ids ? (string) $edit_type_ids[0] : '',
		'pk_city'            => $edit_city_ids ? (string) $edit_city_ids[0] : '',
		'pk_price'           => get_post_meta( $editing_post->ID, 'es_property_price', true ),
		'pk_surface'         => get_post_meta( $editing_post->ID, 'es_property_area', true ),
		'pk_bedrooms'        => get_post_meta( $editing_post->ID, '_pk_bedrooms_label', true ),
		'pk_living_rooms'    => get_post_meta( $editing_post->ID, '_pk_living_rooms_label', true ),
		'pk_bathrooms'       => get_post_meta( $editing_post->ID, '_pk_bathrooms_label', true ),
		'pk_terrace'         => get_post_meta( $editing_post->ID, '_pk_terrace', true ),
		'pk_terrace_surface' => get_post_meta( $editing_post->ID, '_pk_terrace_surface', true ),
		'pk_vis_a_vis'       => get_post_meta( $editing_post->ID, '_pk_vis_a_vis', true ),
		'pk_sunshine'        => get_post_meta( $editing_post->ID, '_pk_sunshine', true ),
		'pk_name'            => get_post_meta( $editing_post->ID, '_pk_owner_name', true ),
		'pk_email'           => get_post_meta( $editing_post->ID, '_pk_owner_email', true ),
		'pk_phone'           => get_post_meta( $editing_post->ID, '_pk_owner_phone', true ),
		'pk_role'            => get_post_meta( $editing_post->ID, '_pk_owner_role', true ),
	);
	?>
	<script>
		(function () {
			var values = <?php echo wp_json_encode( $edit_values ); ?>;
			Object.keys(values).forEach(function (name) {
				var field = document.querySelector('[name="' + name + '"]');
				if (!field || !values[name]) return;
				if ('pk_role' === name) {
					field = document.querySelector('[name="pk_role"][value="' + values[name] + '"]');
					if (field) field.checked = true;
					return;
				}
				field.value = values[name];
			});
			var terrace = document.getElementById('pk-terrace');
			if (terrace) terrace.dispatchEvent(new Event('change'));
		}());
	</script>
<?php endif; ?>

<?php
get_footer();
