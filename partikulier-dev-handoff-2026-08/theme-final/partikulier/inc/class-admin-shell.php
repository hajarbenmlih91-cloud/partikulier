<?php
/**
 * Shell métier du back-office Partikulier.
 *
 * Fournit une navigation cohérente aux écrans du thème sans modifier le site public.
 *
 * @package Partikulier
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Partikulier_Admin_Shell {
	const DASHBOARD_SLUG = 'partikulier';

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_styles' ) );
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu_labels' ), 99 );
		add_action( 'admin_menu', array( __CLASS__, 'register_pages' ), 20 );
	}

		public static function register_pages() {
			add_submenu_page( 'partikulier', __( 'Demandes de mot de passe', 'partikulier' ), __( 'Demandes de mot de passe', 'partikulier' ), 'manage_options', 'pk-password-requests', array( __CLASS__, 'render_password_requests' ) );
			add_submenu_page( 'partikulier', __( 'Paramètres n8n–WhatsApp', 'partikulier' ), __( 'Paramètres n8n–WhatsApp', 'partikulier' ), 'manage_options', 'pk-whatsapp-settings', array( __CLASS__, 'render_whatsapp_settings' ) );
		}

		public static function admin_menu_labels() {
			global $submenu;
			$items = isset( $submenu[ self::DASHBOARD_SLUG ] ) && is_array( $submenu[ self::DASHBOARD_SLUG ] ) ? $submenu[ self::DASHBOARD_SLUG ] : array();
			$has_dashboard = false;
			foreach ( $items as $item ) {
				if ( isset( $item[2] ) && self::DASHBOARD_SLUG === $item[2] ) {
					$has_dashboard = true;
					break;
				}
			}
			if ( ! $has_dashboard ) {
				array_unshift( $items, array( __( 'Vue d’ensemble', 'partikulier' ), 'manage_options', self::DASHBOARD_SLUG, __( 'Vue d’ensemble', 'partikulier' ) ) );
			}
			foreach ( $items as &$item ) {
				if ( isset( $item[2] ) && self::DASHBOARD_SLUG === $item[2] ) {
					$item[0] = __( 'Vue d’ensemble', 'partikulier' );
				}
			}
			unset( $item );
			$submenu[ self::DASHBOARD_SLUG ] = $items;
		}

	public static function menu_items() {
		return array(
			array( 'slug' => 'partikulier', 'label' => __( 'Vue d’ensemble', 'partikulier' ), 'icon' => 'dashicons-dashboard' ),
			array( 'slug' => 'pk-whatsapp-leads', 'label' => __( 'Leads WhatsApp', 'partikulier' ), 'icon' => 'dashicons-format-chat' ),
			array( 'slug' => 'edit.php?post_type=properties&post_status=pending', 'label' => __( 'Annonces à valider', 'partikulier' ), 'icon' => 'dashicons-yes-alt' ),
			array( 'slug' => 'pk-password-requests', 'label' => __( 'Demandes de mot de passe', 'partikulier' ), 'icon' => 'dashicons-lock' ),
			array( 'slug' => 'pk-whatsapp-settings', 'label' => __( 'Paramètres n8n–WhatsApp', 'partikulier' ), 'icon' => 'dashicons-admin-generic' ),
		);
	}

	public static function url( $slug ) {
		if ( 'edit.php?post_type=properties&post_status=pending' === $slug ) {
			return admin_url( 'edit.php?post_type=properties&post_status=pending' );
		}
		return admin_url( 'admin.php?page=' . rawurlencode( $slug ) );
	}

	public static function render_header( $title, $section = '' ) {
			$back = wp_get_referer();
			if ( self::DASHBOARD_SLUG === $section ) {
				$back = admin_url( 'index.php' );
			} else {
				$back = $back && false === strpos( $back, 'wp-login.php' ) ? $back : self::url( self::DASHBOARD_SLUG );
			}
		?>
		<div class="pk-admin-shell">
			<header class="pk-admin-topbar">
				<div class="pk-admin-brand"><span class="pk-admin-mark" aria-hidden="true">P</span><div><strong>Partikulier</strong><span><?php esc_html_e( 'Espace administrateur', 'partikulier' ); ?></span></div></div>
				<nav class="pk-admin-top-actions" aria-label="Actions globales"><a class="button" href="<?php echo esc_url( $back ); ?>">← <?php esc_html_e( 'Retour', 'partikulier' ); ?></a><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Voir le site', 'partikulier' ); ?> ↗</a></nav>
			</header>
			<div class="pk-admin-layout">
				<aside class="pk-admin-sidebar"><div class="pk-admin-sidebar-title"><?php esc_html_e( 'Pilotage', 'partikulier' ); ?></div><nav aria-label="Navigation Partikulier">
				<?php foreach ( self::menu_items() as $item ) : $active = $section && $section === $item['slug']; ?><a class="pk-admin-nav-link<?php echo $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( self::url( $item['slug'] ) ); ?>"><span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></span><span><?php echo esc_html( $item['label'] ); ?></span></a><?php endforeach; ?>
				</nav><details class="pk-admin-technical"><summary><span class="dashicons dashicons-admin-tools" aria-hidden="true"></span><?php esc_html_e( 'Administration technique', 'partikulier' ); ?></summary><div class="pk-admin-technical-links"><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=properties' ) ); ?>">Estatik — <?php esc_html_e( 'Annonces', 'partikulier' ); ?></a><a href="<?php echo esc_url( admin_url( 'admin.php?page=pk-site-customization' ) ); ?>"><?php esc_html_e( 'Personnalisation du site', 'partikulier' ); ?></a><a href="<?php echo esc_url( admin_url( 'admin.php?page=mlang' ) ); ?>">Polylang</a><a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>">WordPress — <?php esc_html_e( 'Réglages', 'partikulier' ); ?></a></div></details></aside>
				<main class="pk-admin-main"><div class="pk-admin-breadcrumb"><a href="<?php echo esc_url( self::url( self::DASHBOARD_SLUG ) ); ?>"><?php esc_html_e( 'Partikulier', 'partikulier' ); ?></a><span>/</span><strong><?php echo esc_html( $title ); ?></strong></div>
				<h1><?php echo esc_html( $title ); ?></h1>
		<?php
	}

	public static function render_footer() {
		?></main></div></div><?php
	}

	public static function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'Accès non autorisé.', 'partikulier' ), 403 ); }
		$stats = self::stats();
		self::render_header( __( 'Vue d’ensemble', 'partikulier' ), 'partikulier' );
		?><p class="pk-admin-lead"><?php esc_html_e( 'Pilotez les demandes reçues, les annonces à vérifier et les connexions WhatsApp depuis un seul espace.', 'partikulier' ); ?></p>
		<section class="pk-admin-kpis" aria-label="KPI Partikulier">
			<?php foreach ( $stats as $stat ) : ?><a class="pk-admin-kpi" href="<?php echo esc_url( $stat['url'] ); ?>"><span class="dashicons <?php echo esc_attr( $stat['icon'] ); ?>"></span><strong><?php echo esc_html( number_format_i18n( $stat['value'] ) ); ?></strong><span><?php echo esc_html( $stat['label'] ); ?></span><small><?php echo esc_html( $stat['hint'] ); ?> →</small></a><?php endforeach; ?>
		</section>
		<section class="pk-admin-section-grid"><div class="pk-admin-panel"><div class="pk-admin-panel-heading"><div><span class="pk-eyebrow"><?php esc_html_e( 'Actions prioritaires', 'partikulier' ); ?></span><h2><?php esc_html_e( 'Que souhaitez-vous faire ?', 'partikulier' ); ?></h2></div></div><div class="pk-admin-actions"><a href="<?php echo esc_url( self::url( 'pk-whatsapp-leads' ) ); ?>" class="pk-admin-action"><span class="dashicons dashicons-format-chat"></span><span><strong><?php esc_html_e( 'Traiter les leads WhatsApp', 'partikulier' ); ?></strong><small><?php esc_html_e( 'Consulter les contacts et leur historique.', 'partikulier' ); ?></small></span><b>→</b></a><a href="<?php echo esc_url( self::url( 'edit.php?post_type=properties&post_status=pending' ) ); ?>" class="pk-admin-action"><span class="dashicons dashicons-yes-alt"></span><span><strong><?php esc_html_e( 'Vérifier les annonces', 'partikulier' ); ?></strong><small><?php esc_html_e( 'Publier ou corriger les annonces en attente.', 'partikulier' ); ?></small></span><b>→</b></a><a href="<?php echo esc_url( self::url( 'pk-whatsapp-settings' ) ); ?>" class="pk-admin-action"><span class="dashicons dashicons-admin-generic"></span><span><strong><?php esc_html_e( 'Gérer l’automatisation', 'partikulier' ); ?></strong><small><?php esc_html_e( 'Configurer n8n et le Channel WhatsApp.', 'partikulier' ); ?></small></span><b>→</b></a></div></div><div class="pk-admin-panel pk-admin-panel-muted"><span class="pk-eyebrow"><?php esc_html_e( 'Repères', 'partikulier' ); ?></span><h2><?php esc_html_e( 'Un espace conçu pour décider vite', 'partikulier' ); ?></h2><p><?php esc_html_e( 'Les outils WordPress, Estatik et Polylang restent disponibles dans la section technique, mais les tâches quotidiennes sont regroupées ici.', 'partikulier' ); ?></p><a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ouvrir le site public', 'partikulier' ); ?> ↗</a></div></section><?php self::render_footer();
	}

	private static function stats() {
		global $wpdb;
		$leads = $wpdb->prefix . 'pk_buyer_leads';
		$properties = $wpdb->posts;
		$pending = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$properties} WHERE post_type = %s AND post_status = %s", 'properties', 'pending' ) );
		$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$leads}" );
		$new = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$leads} WHERE opt_out_at IS NULL" );
		$requests = 0;
		$requests_table = $wpdb->prefix . 'pk_password_requests';
		$table_exists = get_transient( 'pk_requests_table_exists' );
		if ( false === $table_exists ) {
			$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $requests_table ) ) === $requests_table ) ? 1 : 0;
			set_transient( 'pk_requests_table_exists', $table_exists, DAY_IN_SECONDS );
		}
		if ( $table_exists ) {
			$requests = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$requests_table} WHERE status = 'pending'" );
		}
		return array(
			array( 'value' => $pending, 'label' => __( 'Annonces à valider', 'partikulier' ), 'hint' => __( 'Voir la file', 'partikulier' ), 'icon' => 'dashicons-building', 'url' => self::url( 'edit.php?post_type=properties&post_status=pending' ) ),
			array( 'value' => $new, 'label' => __( 'Leads à traiter', 'partikulier' ), 'hint' => __( 'Ouvrir les leads', 'partikulier' ), 'icon' => 'dashicons-format-chat', 'url' => self::url( 'pk-whatsapp-leads' ) ),
			array( 'value' => $requests, 'label' => __( 'Demandes de mot de passe', 'partikulier' ), 'hint' => __( 'Voir les demandes', 'partikulier' ), 'icon' => 'dashicons-lock', 'url' => self::url( 'pk-password-requests' ) ),
			array( 'value' => 0, 'label' => __( 'Alertes n8n', 'partikulier' ), 'hint' => __( 'Vérifier la connexion', 'partikulier' ), 'icon' => 'dashicons-admin-links', 'url' => self::url( 'pk-whatsapp-settings' ) ),
		);
	}

	public static function enqueue_admin_styles() {
		if ( ! is_admin() ) { return; }
		$css = 'body.wp-admin{background:#f4f6f8}#wpcontent{padding-left:0}.pk-admin-shell{max-width:1480px;margin:12px 20px 0 0;color:#17232d}.pk-admin-topbar{display:flex;justify-content:space-between;align-items:center;gap:16px;background:#fff;border:1px solid #dfe5e9;border-radius:14px;padding:14px 20px;margin-bottom:16px;box-shadow:0 4px 18px rgba(20,35,45,.05)}.pk-admin-brand{display:flex;align-items:center;gap:10px}.pk-admin-brand strong,.pk-admin-brand span{display:block}.pk-admin-brand strong{font-size:17px}.pk-admin-brand span{font-size:11px;color:#71808b;margin-top:2px}.pk-admin-mark{display:grid!important;place-items:center;width:34px;height:34px;border-radius:10px;background:#9b6a3d;color:#fff!important;font-size:18px!important;font-weight:700}.pk-admin-top-actions{display:flex;gap:8px}.pk-admin-layout{display:grid;grid-template-columns:238px minmax(0,1fr);gap:20px}.pk-admin-sidebar{background:#17232d;border-radius:14px;padding:18px 12px;min-height:660px}.pk-admin-sidebar-title{color:#9eacb6;text-transform:uppercase;font-size:10px;letter-spacing:.12em;font-weight:700;padding:0 10px 12px}.pk-admin-nav-link{display:flex;align-items:center;gap:10px;color:#dfe7eb;text-decoration:none;border-radius:9px;padding:11px 10px;margin:3px 0;font-size:13px}.pk-admin-nav-link:hover,.pk-admin-nav-link.is-active{background:#2c3c48;color:#fff}.pk-admin-nav-link.is-active{box-shadow:inset 3px 0 #c88b55}.pk-admin-nav-link .dashicons,.pk-admin-technical summary .dashicons{font-size:17px}.pk-admin-technical{border-top:1px solid #40515c;margin:18px 6px 0;padding-top:14px;color:#b6c1c8;font-size:12px}.pk-admin-technical summary{cursor:pointer;display:flex;align-items:center;gap:8px;list-style:none}.pk-admin-technical summary::-webkit-details-marker{display:none}.pk-admin-technical-links{display:grid;gap:8px;padding:12px 4px 2px 28px}.pk-admin-technical-links a{color:#b6c1c8;text-decoration:none}.pk-admin-technical-links a:hover{text-decoration:underline;color:#fff}.pk-admin-main{min-width:0;padding:4px 4px 40px}.pk-admin-breadcrumb{display:flex;gap:8px;align-items:center;color:#71808b;font-size:12px;margin:4px 0 14px}.pk-admin-breadcrumb a{color:#9b6a3d;text-decoration:none}.pk-admin-main h1{font-size:30px;line-height:1.15;margin:0 0 8px}.pk-admin-lead{max-width:700px;color:#63717b;font-size:14px;margin:0 0 22px}.pk-admin-kpis{display:grid;grid-template-columns:repeat(4,minmax(150px,1fr));gap:14px;margin:0 0 20px}.pk-admin-kpi{display:grid;gap:8px;background:#fff;border:1px solid #dfe5e9;border-radius:12px;padding:18px;color:#17232d;text-decoration:none;box-shadow:0 4px 18px rgba(20,35,45,.04)}.pk-admin-kpi:hover{border-color:#c88b55;transform:translateY(-1px)}.pk-admin-kpi>.dashicons{color:#9b6a3d;font-size:21px}.pk-admin-kpi strong{font-size:28px;line-height:1}.pk-admin-kpi>span:not(.dashicons){font-size:13px;font-weight:600}.pk-admin-kpi small{color:#9b6a3d;font-size:11px}.pk-admin-section-grid{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(260px,.6fr);gap:16px}.pk-admin-panel{background:#fff;border:1px solid #dfe5e9;border-radius:14px;padding:22px;box-shadow:0 4px 18px rgba(20,35,45,.04)}.pk-admin-panel-muted{background:#eef3f5}.pk-admin-panel h2{font-size:20px;margin:5px 0 16px}.pk-eyebrow{color:#9b6a3d;text-transform:uppercase;letter-spacing:.11em;font-size:10px;font-weight:700}.pk-admin-actions{display:grid;gap:8px}.pk-admin-action{display:flex;align-items:center;gap:12px;padding:13px 14px;border:1px solid #e0e6e9;border-radius:10px;text-decoration:none;color:#17232d}.pk-admin-action:hover{border-color:#c88b55;background:#fffaf6}.pk-admin-action>.dashicons{color:#9b6a3d}.pk-admin-action span:nth-child(2){display:grid;gap:3px;min-width:0}.pk-admin-action small{color:#71808b}.pk-admin-action b{margin-left:auto;color:#9b6a3d;font-size:18px}.pk-admin-panel-muted p{color:#63717b;line-height:1.6}.pk-admin-shell .button-primary{background:#9b6a3d;border-color:#9b6a3d;color:#fff}.pk-admin-shell .button-primary:hover{background:#7e4f25;border-color:#7e4f25}.pk-admin-shell .notice{border-radius:8px}@media(max-width:960px){.pk-admin-layout{grid-template-columns:1fr}.pk-admin-sidebar{min-height:0}.pk-admin-sidebar nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:3px}.pk-admin-kpis{grid-template-columns:repeat(2,minmax(150px,1fr))}.pk-admin-section-grid{grid-template-columns:1fr}}@media(max-width:782px){#wpbody-content{padding-bottom:20px}.pk-admin-shell{margin:8px}.pk-admin-layout{gap:12px}.pk-admin-sidebar{padding:12px}.pk-admin-topbar{padding:12px}.pk-admin-main{padding:0}.pk-admin-breadcrumb{margin-top:2px}}@media(max-width:600px){.pk-admin-shell{margin-right:6px;margin-left:6px}.pk-admin-topbar{align-items:flex-start;flex-direction:column}.pk-admin-top-actions{width:100%}.pk-admin-top-actions .button{flex:1;text-align:center}.pk-admin-sidebar nav{grid-template-columns:1fr}.pk-admin-kpis{grid-template-columns:1fr}.pk-admin-main h1{font-size:25px}}';
		wp_add_inline_style( 'common', $css );
	}

	public static function render_password_requests() {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'Accès non autorisé.', 'partikulier' ), 403 ); }
		self::render_header( __( 'Demandes de mot de passe', 'partikulier' ), 'pk-password-requests' );
		echo '<div class="pk-admin-panel"><h2>' . esc_html__( 'Aucune demande en attente', 'partikulier' ) . '</h2><p>' . esc_html__( 'Les demandes reçues par WhatsApp apparaîtront ici après leur enregistrement.', 'partikulier' ) . '</p><a class="button button-primary" href="' . esc_url( self::url( 'partikulier' ) ) . '">' . esc_html__( 'Retour à la vue d’ensemble', 'partikulier' ) . '</a></div>';
		self::render_footer();
	}

	public static function render_whatsapp_settings() {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'Accès non autorisé.', 'partikulier' ), 403 ); }
		self::render_header( __( 'Paramètres n8n–WhatsApp', 'partikulier' ), 'pk-whatsapp-settings' );
		echo '<div class="pk-admin-panel"><h2>' . esc_html__( 'Connexion n8n–WhatsApp', 'partikulier' ) . '</h2><p>' . esc_html__( 'Les réglages existants restent gérés dans la configuration Partikulier. Cette page métier sera le point d’entrée sécurisé pour le webhook, le Channel et les secrets.', 'partikulier' ) . '</p><a class="button button-primary" href="' . esc_url( admin_url( 'admin.php?page=partikulier-settings' ) ) . '">' . esc_html__( 'Ouvrir les réglages sécurisés', 'partikulier' ) . '</a></div>';
		self::render_footer();
	}
}
Partikulier_Admin_Shell::init();
