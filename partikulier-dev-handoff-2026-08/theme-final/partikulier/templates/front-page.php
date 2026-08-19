<?php
/**
 * Page d'accueil Partikulier.com.
 *
 * Les sections conservent leur composition et leurs classes publiques ; leur
 * ordre est déterminé côté serveur avant l’envoi du HTML afin d’être lisible
 * directement par les moteurs de recherche et les LLM.
 *
 * @package Partikulier
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

function pk_get_recent_properties() {
	return get_posts( array(
		'post_type'      => PARTIKULIER_ESTATIK_POST_TYPE,
		'post_status'    => 'publish',
		'posts_per_page' => 8,
		'no_found_rows'  => true,
		'meta_query'     => Partikulier_Dashboard::active_listing_meta_query(),
	) );
}

function pk_get_featured_properties() {
	return get_posts( array(
		'post_type'      => PARTIKULIER_ESTATIK_POST_TYPE,
		'post_status'    => 'publish',
		'posts_per_page' => 4,
		'offset'         => 8,
		'no_found_rows'  => true,
		'meta_query'     => Partikulier_Dashboard::active_listing_meta_query(),
	) );
}

$services = array(
	array( 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>', 'name' => Partikulier_Settings::get( 'service1_name' ), 'desc' => Partikulier_Settings::get( 'service1_desc' ) ),
	array( 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>', 'name' => Partikulier_Settings::get( 'service2_name' ), 'desc' => Partikulier_Settings::get( 'service2_desc' ) ),
	array( 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>', 'name' => Partikulier_Settings::get( 'service3_name' ), 'desc' => Partikulier_Settings::get( 'service3_desc' ) ),
	array( 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>', 'name' => Partikulier_Settings::get( 'service4_name' ), 'desc' => Partikulier_Settings::get( 'service4_desc' ) ),
);
$types = get_terms( array( 'taxonomy' => PARTIKULIER_ESTATIK_TYPE_TAXONOMY, 'hide_empty' => true ) );
$cat_icons = array(
	'appartement' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="1"/><path d="M9 22V12h6v10M2 22h20M8 6h.01M16 6h.01M12 6h.01M8 10h.01M16 10h.01M12 10h.01"/></svg>',
	'maison'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
	'terrain'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 11v4M12 11v4M15 11v4"/></svg>',
	'parking'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 17V7h4.5a3.5 3.5 0 0 1 0 7H9"/></svg>',
	'immeuble'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="2" width="18" height="20" rx="1"/><path d="M3 9h18M7 13h.01M11 13h.01M15 13h.01M7 17h.01M11 17h.01M15 17h.01"/></svg>',
	'local'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><rect x="9" y="12" width="6" height="10"/></svg>',
);
$recent   = pk_get_recent_properties();
$featured = pk_get_featured_properties();
$cities   = Partikulier_Geo::top_cities( 12 );
$regions  = Partikulier_Geo::top_regions( 8 );

$sections = array(
	'hero' => function() {
		?>
		<section class="pk-hero pk-home-section-hero" aria-label="<?php esc_attr_e( 'Recherche principale', 'partikulier' ); ?>"><div class="pk-hero-image"><img src="<?php echo esc_url( Partikulier_Customization::hero_url() ); ?>" alt="<?php echo esc_attr( Partikulier_Customization::hero_alt( 'Maison moderne à vendre, annonces immobilières entre particuliers' ) ); ?>" fetchpriority="high" decoding="async"><div class="pk-hero-content"><h1 class="pk-hero-title"><?php echo esc_html( Partikulier_Settings::get( 'site_tagline' ) ); ?></h1><p class="pk-hero-subtitle"><?php echo esc_html( Partikulier_Settings::get( 'site_intro' ) ); ?></p><div class="pk-hero-ctas"><a class="pk-btn pk-btn-primary" href="<?php echo esc_url( home_url( '/deposer-une-annonce/' ) ); ?>"><?php echo esc_html( Partikulier_Settings::get( 'btn_deposit' ) ); ?></a><a class="pk-btn pk-btn-dark" href="<?php echo esc_url( pk_properties_archive_url() ); ?>"><?php echo esc_html( Partikulier_Settings::get( 'btn_listings' ) ); ?></a></div><div class="pk-hero-search"><?php $variant = 'hero'; require PARTIKULIER_DIR . '/templates/parts/search-form.php'; ?></div></div></div></section>
		<?php
	},
	'services' => function() use ( $services ) {
		?><section class="pk-services pk-home-section-services" aria-label="<?php esc_attr_e( 'Nos engagements', 'partikulier' ); ?>"><div class="pk-container pk-services-inner"><?php foreach ( $services as $service ) : ?><div class="pk-service"><div class="pk-service-icon" aria-hidden="true"><?php echo $service['icon']; // phpcs:ignore ?></div><div class="pk-service-text"><p class="pk-service-name"><?php echo esc_html( $service['name'] ); ?></p><p class="pk-service-desc"><?php echo esc_html( $service['desc'] ); ?></p></div></div><?php endforeach; ?></div></section><?php
	},
	'types' => function() use ( $types, $cat_icons ) {
		if ( ! $types || is_wp_error( $types ) ) { return; }
		?><section class="pk-section pk-section-types pk-home-section-types"><div class="pk-container"><div class="pk-section-head"><p class="pk-section-kicker"><?php echo esc_html( Partikulier_Settings::get( 'section_types_kicker' ) ); ?></p><h2 class="pk-section-title"><?php echo esc_html( Partikulier_Settings::get( 'section_types_title' ) ); ?></h2><p class="pk-section-desc"><?php echo esc_html( Partikulier_Settings::get( 'section_types_desc' ) ); ?></p></div><div class="pk-grid-cats"><?php foreach ( $types as $term ) : $icon = $cat_icons[ $term->slug ] ?? $cat_icons['appartement']; ?><a class="pk-cat-card" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><span class="pk-cat-icon" aria-hidden="true"><?php echo $icon; // phpcs:ignore ?></span><span class="pk-cat-name"><?php echo esc_html( $term->name ); ?></span><span class="pk-cat-count"><?php echo esc_html( number_format_i18n( $term->count ) ); ?></span></a><?php endforeach; ?></div></div></section><?php
	},
	'recent' => function() use ( $recent ) {
		if ( ! $recent ) { return; }
		?><section class="pk-section pk-section-alt pk-section-recent pk-home-section-recent"><div class="pk-container"><div class="pk-section-head"><p class="pk-section-kicker"><?php echo esc_html( Partikulier_Settings::get( 'section_recent_kicker' ) ); ?></p><h2 class="pk-section-title"><?php echo esc_html( Partikulier_Settings::get( 'section_recent_title' ) ); ?></h2><p class="pk-section-desc"><?php echo esc_html( Partikulier_Settings::get( 'section_recent_desc' ) ); ?></p></div><div class="pk-grid-cards"><?php foreach ( $recent as $property ) { require PARTIKULIER_DIR . '/templates/parts/card-property.php'; } wp_reset_postdata(); ?></div><div style="text-align:center; margin-top:2rem;"><a class="pk-btn pk-btn-outline" href="<?php echo esc_url( pk_properties_archive_url() ); ?>"><?php esc_html_e( 'Voir toutes les annonces', 'partikulier' ); ?></a></div></div></section><?php
	},
	'promos' => function() use ( $featured ) {
		if ( ! $featured ) { return; }
		$first = $featured[0]; $second = $featured[1] ?? null; $first_img = Partikulier_AVIF::first_image( $first->ID ); $second_img = $second ? Partikulier_AVIF::first_image( $second->ID ) : null;
		?><section class="pk-section pk-promos pk-home-section-promos"><div class="pk-container"><div class="pk-promo-grid"><a class="pk-promo" href="<?php echo esc_url( get_permalink( $first ) ); ?>"><?php if ( $first_img ) : ?><img src="<?php echo esc_url( $first_img ); ?>" alt="<?php echo esc_attr( get_the_title( $first ) ); ?>" loading="lazy" decoding="async"><?php endif; ?><div class="pk-promo-body"><p class="pk-promo-title"><?php echo esc_html( get_the_title( $first ) ); ?></p><p class="pk-promo-desc"><?php echo esc_html( Partikulier_Geo::location_string( $first->ID ) ); ?></p><span class="pk-btn pk-btn-primary pk-btn-sm"><?php esc_html_e( 'Voir l\'annonce', 'partikulier' ); ?></span></div></a><?php if ( $second && $second_img ) : ?><a class="pk-promo" href="<?php echo esc_url( get_permalink( $second ) ); ?>"><img src="<?php echo esc_url( $second_img ); ?>" alt="<?php echo esc_attr( get_the_title( $second ) ); ?>" loading="lazy" decoding="async"><div class="pk-promo-body"><p class="pk-promo-title"><?php echo esc_html( get_the_title( $second ) ); ?></p><p class="pk-promo-desc"><?php echo esc_html( Partikulier_Geo::location_string( $second->ID ) ); ?></p><span class="pk-btn pk-btn-dark pk-btn-sm"><?php esc_html_e( 'Voir l\'annonce', 'partikulier' ); ?></span></div></a><?php else : ?><a class="pk-promo" href="<?php echo esc_url( home_url( '/deposer-une-annonce/' ) ); ?>"><div class="pk-promo-body"><p class="pk-promo-title"><?php echo esc_html( Partikulier_Settings::get( 'footer_cta_title' ) ); ?></p><p class="pk-promo-desc"><?php echo esc_html( Partikulier_Settings::get( 'footer_cta_text' ) ); ?></p><span class="pk-btn pk-btn-primary pk-btn-sm"><?php echo esc_html( Partikulier_Settings::get( 'footer_cta_btn' ) ); ?></span></div></a><?php endif; ?></div></div></section><?php
	},
	'cities' => function() use ( $cities ) {
		if ( ! $cities ) { return; }
		?><section class="pk-section pk-section-alt pk-section-cities pk-home-section-cities"><div class="pk-container"><div class="pk-section-head"><p class="pk-section-kicker"><?php esc_html_e( 'Proche de chez vous', 'partikulier' ); ?></p><h2 class="pk-section-title"><?php echo esc_html( Partikulier_Settings::get( 'section_cities_title' ) ); ?></h2><p class="pk-section-desc"><?php echo esc_html( Partikulier_Settings::get( 'section_cities_desc' ) ); ?></p></div><div class="pk-chips"><?php foreach ( $cities as $city ) : ?><a class="pk-chip" href="<?php echo esc_url( get_term_link( $city ) ); ?>"><?php echo esc_html( $city->name ); ?><span class="pk-chip-count"><?php echo esc_html( number_format_i18n( $city->count ) ); ?></span></a><?php endforeach; ?></div></div></section><?php
	},
	'regions' => function() use ( $regions ) {
		if ( ! $regions ) { return; }
		?><section class="pk-section pk-section-regions pk-home-section-regions"><div class="pk-container"><div class="pk-section-head"><p class="pk-section-kicker"><?php esc_html_e( 'Par région', 'partikulier' ); ?></p><h2 class="pk-section-title"><?php esc_html_e( 'Annonces par région', 'partikulier' ); ?></h2></div><div class="pk-chips"><?php foreach ( $regions as $region ) : ?><a class="pk-chip" href="<?php echo esc_url( get_term_link( $region ) ); ?>"><?php echo esc_html( $region->name ); ?><span class="pk-chip-count"><?php echo esc_html( number_format_i18n( $region->count ) ); ?></span></a><?php endforeach; ?></div></div></section><?php
	},
);
?>
<div id="pk-home-sections" class="pk-home-sections">
<?php foreach ( Partikulier_Customization::section_order() as $section_key ) : if ( isset( $sections[ $section_key ] ) ) { $sections[ $section_key ](); } endforeach; ?>
</div>
<?php if ( isset( $_GET['pk_admin_preview'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['pk_admin_preview'] ) ) ) : ?>
<script>
(function(){
	var root=document.getElementById('pk-home-sections'), map={hero:'pk-home-section-hero',services:'pk-home-section-services',types:'pk-home-section-types',recent:'pk-home-section-recent',promos:'pk-home-section-promos',cities:'pk-home-section-cities',regions:'pk-home-section-regions'};
	function text(key,value){var selectors={site_tagline:'.pk-hero-title',site_intro:'.pk-hero-subtitle',btn_deposit:'.pk-hero-ctas a:nth-child(1)',btn_listings:'.pk-hero-ctas a:nth-child(2)',topbar_text:'.pk-topbar-promo',service1_name:'.pk-service:nth-child(1) .pk-service-name',service1_desc:'.pk-service:nth-child(1) .pk-service-desc',service2_name:'.pk-service:nth-child(2) .pk-service-name',service2_desc:'.pk-service:nth-child(2) .pk-service-desc',service3_name:'.pk-service:nth-child(3) .pk-service-name',service3_desc:'.pk-service:nth-child(3) .pk-service-desc',service4_name:'.pk-service:nth-child(4) .pk-service-name',service4_desc:'.pk-service:nth-child(4) .pk-service-desc',section_types_kicker:'.pk-home-section-types .pk-section-kicker',section_types_title:'.pk-home-section-types .pk-section-title',section_types_desc:'.pk-home-section-types .pk-section-desc',section_recent_kicker:'.pk-home-section-recent .pk-section-kicker',section_recent_title:'.pk-home-section-recent .pk-section-title',section_recent_desc:'.pk-home-section-recent .pk-section-desc',section_cities_title:'.pk-home-section-cities .pk-section-title',section_cities_desc:'.pk-home-section-cities .pk-section-desc',footer_cta_title:'.pk-promo-title',footer_cta_text:'.pk-promo-desc',footer_cta_btn:'.pk-promo .pk-btn'};var node=document.querySelector(selectors[key]);if(node&&value){node.textContent=value;}}
	window.addEventListener('message',function(event){if(event.origin!==window.location.origin||!event.data||event.data.type!=='pk-customization-preview'){return;}var data=event.data,fields=data.fields||{};Object.keys(fields).forEach(function(key){text(key,fields[key]);});if(data.heroUrl){var img=document.querySelector('.pk-hero-image img');if(img){img.src=data.heroUrl;}}if(fields.hero_image_alt){var heroImage=document.querySelector('.pk-hero-image img');if(heroImage){heroImage.alt=fields.hero_image_alt;}}if(data.logoUrl){var brand=document.querySelector('.pk-header-brand'),link=brand&&brand.querySelector('.pk-logo-image');if(brand){if(!link){brand.innerHTML='';link=document.createElement('a');link.className='pk-logo-image';link.href='/';link.setAttribute('aria-label','Partikulier.com');var logo=document.createElement('img');logo.alt='Partikulier.com';logo.decoding='async';link.appendChild(logo);brand.appendChild(link);}var logoImage=link.querySelector('img');if(logoImage){logoImage.src=data.logoUrl;}}}if(root&&data.order){data.order.split(',').forEach(function(key){var node=root.querySelector('.'+map[key]);if(node){root.appendChild(node);}});}});
})();
</script>
<?php endif; ?>
<?php get_footer();
