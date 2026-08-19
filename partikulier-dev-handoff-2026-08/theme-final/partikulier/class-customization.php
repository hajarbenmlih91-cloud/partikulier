<?php
/**
 * Partikulier — Personnalisation du site sans code.
 *
 * Ce module ajoute une page admin dédiée sans modifier la charte publique.
 * Les textes restent stockés dans l’option existante du thème afin de rester
 * compatibles avec le personnaliseur et la localisation Polylang.
 *
 * @package Partikulier
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Partikulier_Customization {
	const OPTION = 'pk_customization_options';
	const MENU_SLUG = 'pk-site-customization';
	const SECTIONS = array( 'hero', 'services', 'types', 'recent', 'promos', 'cities', 'regions' );

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
		add_action( 'admin_post_pk_save_customization', array( __CLASS__, 'save' ) );
	}

	public static function admin_menu() {
		add_menu_page( __( 'Partikulier', 'partikulier' ), __( 'Partikulier', 'partikulier' ), 'manage_options', 'partikulier', array( __CLASS__, 'render' ), 'dashicons-admin-home', 57 );
		add_submenu_page( 'partikulier', __( 'Personnalisation du site', 'partikulier' ), __( 'Personnalisation du site', 'partikulier' ), 'manage_options', self::MENU_SLUG, array( __CLASS__, 'render' ) );
	}

	public static function admin_assets( $hook ) {
		if ( 'toplevel_page_partikulier' !== $hook && 'partikulier_page_' . self::MENU_SLUG !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'jquery' );
		$script = <<<'JS'
		jQuery(function($){$('.pk-media-button').on('click',function(e){e.preventDefault();var b=$(this),f=b.closest('.pk-media-field'),frame=wp.media({title:b.data('title'),button:{text:'Utiliser cette image'},multiple:false});frame.on('select',function(){var a=frame.state().get('selection').first().toJSON();f.find('.pk-media-id').val(a.id);f.find('.pk-media-preview').html('<img src="'+a.url+'" alt="" style="max-width:320px;height:auto;display:block;margin-top:8px;">');});frame.open();});$('.pk-media-remove').on('click',function(e){e.preventDefault();var f=$(this).closest('.pk-media-field');f.find('.pk-media-id').val('0');f.find('.pk-media-preview').empty();});var selects=$('.pk-section-order'),hidden=$('#pk-home-order');function sync(){hidden.val(selects.map(function(){return this.value;}).get().join(','));}selects.on('change',function(){var seen={};selects.each(function(){if(seen[this.value]){alert('Chaque section doit être choisie une seule fois.');$(this).val('');}seen[this.value]=true;});sync();});sync();});
		JS;
		wp_add_inline_script( 'jquery', $script );
	}

	public static function get( $key, $fallback = '' ) {
		$options = get_option( self::OPTION, array() );
		if ( is_array( $options ) && isset( $options[ $key ] ) && '' !== $options[ $key ] ) {
			return $options[ $key ];
		}
		return $fallback;
	}

	public static function hero_url() {
		$id = absint( self::get( 'hero_attachment_id', 0 ) );
		$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
		return $url ? $url : get_theme_file_uri( 'assets/img/hero.jpg' );
	}

	public static function logo_url() {
		$id = absint( self::get( 'logo_attachment_id', 0 ) );
		return $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '';
	}

	public static function section_order() {
		$raw = self::get( 'home_section_order', implode( ',', self::SECTIONS ) );
		$items = array_values( array_unique( array_intersect( array_filter( array_map( 'sanitize_key', explode( ',', (string) $raw ) ) ), self::SECTIONS ) ) );
		return array_values( array_merge( $items, array_diff( self::SECTIONS, $items ) ) );
	}

	public static function save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Accès non autorisé.', 'partikulier' ), 403 );
		}
		check_admin_referer( 'pk_save_customization' );
		$custom = get_option( self::OPTION, array() );
		$theme  = get_option( Partikulier_Settings::OPTION, array() );
		$posted = isset( $_POST['pk_opts'] ) && is_array( $_POST['pk_opts'] ) ? wp_unslash( $_POST['pk_opts'] ) : array();
		$custom['logo_attachment_id'] = absint( $posted['logo_attachment_id'] ?? 0 );
		$custom['hero_attachment_id'] = absint( $posted['hero_attachment_id'] ?? 0 );
		$custom['hero_image_alt'] = sanitize_text_field( $posted['hero_image_alt'] ?? 'Maison moderne à vendre, annonces immobilières entre particuliers' );
		$order = array_values( array_unique( array_intersect( array_filter( array_map( 'sanitize_key', explode( ',', (string) ( $posted['home_section_order'] ?? '' ) ) ) ), self::SECTIONS ) ) );
		$custom['home_section_order'] = implode( ',', array_values( array_merge( $order, array_diff( self::SECTIONS, $order ) ) ) );
		foreach ( Partikulier_Settings::fields() as $group ) {
			foreach ( $group['fields'] as $key => $field ) {
				if ( 'automation_api_secret' === $key || ! array_key_exists( $key, $posted ) ) {
					continue;
				}
				$theme[ $key ] = 'textarea' === ( $field['type'] ?? '' ) ? sanitize_textarea_field( $posted[ $key ] ) : sanitize_text_field( $posted[ $key ] );
			}
		}
		update_option( self::OPTION, $custom );
		update_option( Partikulier_Settings::OPTION, $theme );
		wp_safe_redirect( add_query_arg( array( 'page' => self::MENU_SLUG, 'updated' => '1' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Accès non autorisé.', 'partikulier' ), 403 );
		}
		$custom = get_option( self::OPTION, array() );
		$theme  = get_option( Partikulier_Settings::OPTION, array() );
		$labels = array( 'hero' => 'Hero et recherche', 'services' => 'Bande des services', 'types' => 'Types de biens', 'recent' => 'Dernières annonces', 'promos' => 'Bandeaux mis en avant', 'cities' => 'Villes populaires', 'regions' => 'Annonces par région' );
		$order = self::section_order();
		?>
		<div class="wrap"><h1><?php esc_html_e( 'Partikulier — Personnalisation du site', 'partikulier' ); ?></h1><p><?php esc_html_e( 'Changez le logo, la photo hero, les textes de la page d’accueil et l’ordre des sections sans toucher au code. Les photos des annonces restent gérées dans Estatik.', 'partikulier' ); ?></p>
		<?php if ( isset( $_GET['updated'] ) ) : ?><div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Personnalisation enregistrée.', 'partikulier' ); ?></p></div><?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="pk_save_customization"><?php wp_nonce_field( 'pk_save_customization' ); ?>
		<table class="form-table" role="presentation"><tbody>
		<tr><th scope="row">Logo du site</th><td><div class="pk-media-field"><input class="pk-media-id" type="hidden" name="pk_opts[logo_attachment_id]" value="<?php echo esc_attr( self::get( 'logo_attachment_id', 0 ) ); ?>"><button class="button pk-media-button" data-title="Choisir le logo">Choisir dans la médiathèque</button> <button class="button pk-media-remove">Retirer</button><div class="pk-media-preview"><?php if ( self::get( 'logo_attachment_id', 0 ) ) { echo wp_get_attachment_image( absint( self::get( 'logo_attachment_id', 0 ) ), 'medium', false, array( 'style' => 'max-width:260px;height:auto;margin-top:8px;' ) ); } ?></div></div><p class="description">Logo transparent recommandé. Le logo texte actuel reste le repli si aucun fichier n’est choisi.</p></td></tr>
		<tr><th scope="row">Photo hero de l’accueil</th><td><div class="pk-media-field"><input class="pk-media-id" type="hidden" name="pk_opts[hero_attachment_id]" value="<?php echo esc_attr( self::get( 'hero_attachment_id', 0 ) ); ?>"><button class="button pk-media-button" data-title="Choisir la photo hero">Choisir dans la médiathèque</button> <button class="button pk-media-remove">Retirer</button><div class="pk-media-preview"><?php if ( self::get( 'hero_attachment_id', 0 ) ) { echo wp_get_attachment_image( absint( self::get( 'hero_attachment_id', 0 ) ), 'medium', false, array( 'style' => 'max-width:360px;height:auto;margin-top:8px;' ) ); } ?></div></div><p class="description">Cette photo concerne uniquement la couverture de l’accueil, pas les photos des annonces Estatik.</p></td></tr>
		<tr><th scope="row"><label for="pk-hero-alt">Texte alternatif de la photo hero</label></th><td><input id="pk-hero-alt" class="regular-text" type="text" name="pk_opts[hero_image_alt]" value="<?php echo esc_attr( self::get( 'hero_image_alt', 'Maison moderne à vendre, annonces immobilières entre particuliers' ) ); ?>"><p class="description">Décrivez l’image pour l’accessibilité et le référencement.</p></td></tr>
		<tr><th scope="row">Ordre des sections de l’accueil</th><td><?php foreach ( $order as $position => $section ) : ?><p><label><span class="screen-reader-text">Section à la position <?php echo esc_html( $position + 1 ); ?></span><select class="pk-section-order"><?php foreach ( $labels as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>" <?php selected( $section, $key ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></label></p><?php endforeach; ?><input id="pk-home-order" type="hidden" name="pk_opts[home_section_order]" value="<?php echo esc_attr( implode( ',', $order ) ); ?>"><p class="description">Chaque section doit apparaître une seule fois. Les sections sans annonces restent naturellement masquées par le thème.</p></td></tr>
		</tbody></table><h2>Textes et libellés de la page d’accueil</h2>
		<?php foreach ( Partikulier_Settings::fields() as $group_key => $group ) : if ( 'verification' === $group_key ) { continue; } ?><h3><?php echo esc_html( $group['label'] ); ?></h3><table class="form-table" role="presentation"><tbody><?php foreach ( $group['fields'] as $key => $field ) : $value = array_key_exists( $key, $theme ) ? $theme[ $key ] : $field['default']; ?><tr><th scope="row"><label for="pk-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th><td><?php if ( 'textarea' === ( $field['type'] ?? '' ) ) : ?><textarea class="large-text" rows="3" id="pk-<?php echo esc_attr( $key ); ?>" name="pk_opts[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea><?php else : ?><input class="regular-text" type="text" id="pk-<?php echo esc_attr( $key ); ?>" name="pk_opts[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>"><?php endif; ?></td></tr><?php endforeach; ?></tbody></table><?php endforeach; ?>
		<?php submit_button( 'Enregistrer les personnalisations' ); ?></form></div>
		<?php
	}
}
Partikulier_Customization::init();
