<?php
/**
 * Thème VGN Concept.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

define( 'VGN_VERSION', '1.2.0' );

require_once get_theme_file_path( 'inc/defaults.php' );
require_once get_theme_file_path( 'inc/schema.php' );
require_once get_theme_file_path( 'inc/options.php' );
require_once get_theme_file_path( 'inc/formulaire.php' );

if ( is_admin() ) {
	require_once get_theme_file_path( 'inc/admin.php' );
	require_once get_theme_file_path( 'inc/installation.php' );
}

/** Réglages du thème. */
function vgn_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
	register_nav_menus( array( 'legal' => 'Liens légaux (pied de page)' ) );
}
add_action( 'after_setup_theme', 'vgn_setup' );

/**
 * Feuilles de style et scripts du site.
 *
 * L'ordre reproduit celui mesuré sur la version statique : vgn.css d'abord,
 * puis les utilitaires Tailwind compilés, qui doivent pouvoir les surcharger.
 */
function vgn_assets() {
	wp_enqueue_style(
		'vgn-polices',
		'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Geist:wght@300;400;500&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- URL de police versionnée en amont.
	);

	wp_enqueue_style( 'vgn-base', get_theme_file_uri( 'assets/vgn.css' ), array( 'vgn-polices' ), VGN_VERSION );
	wp_enqueue_style( 'vgn-tailwind', get_theme_file_uri( 'assets/vgn-tailwind.css' ), array( 'vgn-base' ), VGN_VERSION );

	wp_enqueue_style( 'vgn-wp', get_theme_file_uri( 'assets/vgn-wp.css' ), array( 'vgn-tailwind' ), VGN_VERSION );

	wp_enqueue_script( 'vgn-slots', get_theme_file_uri( 'assets/image-slot.js' ), array(), VGN_VERSION, true );
	wp_enqueue_script( 'vgn-site', get_theme_file_uri( 'assets/vgn.js' ), array(), VGN_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'vgn_assets' );

/** Préconnexion aux domaines de polices. */
function vgn_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'vgn_resource_hints', 10, 2 );

/**
 * Variables de rendu posées par le script en ligne de la version statique
 * (couleur d'accent, grain, letterbox, vignette, ken burns).
 */
function vgn_inline_vars() {
	?>
	<script>
	(function(){
		var R = document.documentElement;
		R.style.setProperty('--accent', '#ffe500');
		R.style.setProperty('--accent-warm', '#fff45c');
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'vgn_inline_vars', 5 );

/**
 * URL d'une page de service, par son identifiant d'onglet.
 *
 * @param string $slug agriculture | scan3d | audiovisuel
 * @return string
 */
function vgn_service_url( $slug ) {
	$pages = array(
		'agriculture' => 'agriculture',
		'scan3d'      => 'numerisation-3d',
		'audiovisuel' => 'audiovisuel',
	);
	if ( ! isset( $pages[ $slug ] ) ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $pages[ $slug ] );
	return $page ? get_permalink( $page ) : home_url( '/' . $pages[ $slug ] . '/' );
}

/**
 * Liens légaux du pied de page.
 *
 * Le client les gère dans Apparence → Menus, emplacement « Liens légaux ».
 * Tant qu'aucun menu n'est assigné, on rend les trois intitulés d'origine,
 * inertes, comme sur la version statique.
 */
function vgn_legal_links() {
	$items = array();

	$menu = wp_get_nav_menu_object( get_nav_menu_locations()['legal'] ?? 0 );
	if ( $menu ) {
		foreach ( (array) wp_get_nav_menu_items( $menu ) as $item ) {
			$items[] = array( $item->url, $item->title );
		}
	}

	if ( ! $items ) {
		$items = array(
			array( '#', 'Mentions légales' ),
			array( '#', 'Confidentialité' ),
			array( '#', 'Cookies' ),
		);
	}

	foreach ( $items as $item ) {
		printf(
			'<a href="%s">%s</a>',
			esc_url( $item[0] ),
			esc_html( $item[1] )
		);
	}
}

/**
 * Une tuile de la grille « Photogrammes ».
 *
 * Tant que le client n'a pas choisi d'image, on garde le cadre vide de la
 * version statique (élément <image-slot>) plutôt qu'un trou noir.
 *
 * @param int    $n           Numéro de la tuile, 1 à 5.
 * @param string $placeholder Texte affiché dans le cadre vide.
 */
function vgn_photo_tile( $n, $placeholder ) {
	$att = absint( vgn_raw( "home_photo{$n}_image" ) );

	if ( $att ) {
		echo wp_get_attachment_image(
			$att,
			'large',
			false,
			array(
				'class' => 'absolute inset-0 w-full h-full object-cover',
				'alt'   => esc_attr( vgn_raw( "home_photo{$n}_legende" ) ),
			)
		);
	} else {
		printf(
			'<image-slot id="p%d" placeholder="%s" style="width:100%%;height:100%%;display:block"></image-slot>',
			(int) $n,
			esc_attr( $placeholder )
		);
	}

	printf(
		'<div class="absolute left-5 bottom-4 z-10 label" style="font-size:9.5px">%s</div>',
		esc_html( vgn_raw( "home_photo{$n}_legende" ) )
	);
}

/**
 * Une tuile « cadre photo » : l'image choisie, ou le cadre vide d'origine.
 *
 * @param array $row Ligne d'une liste de photos (image, legende, cadre).
 * @param int   $i   Numéro, pour l'identifiant du cadre vide.
 */
function vgn_cadre_tile( $row, $i ) {
	$att     = isset( $row['image'] ) ? absint( $row['image'] ) : 0;
	$legende = isset( $row['legende'] ) ? (string) $row['legende'] : '';

	if ( $att ) {
		echo wp_get_attachment_image(
			$att,
			'large',
			false,
			array(
				'class' => 'absolute inset-0 w-full h-full object-cover',
				'alt'   => esc_attr( $legende ),
			)
		);
	} else {
		printf(
			'<image-slot id="c%d" placeholder="%s" style="width:100%%;height:100%%;display:block"></image-slot>',
			(int) $i,
			esc_attr( isset( $row['cadre'] ) ? $row['cadre'] : '' )
		);
	}

	if ( '' !== $legende ) {
		printf(
			'<div class="absolute left-5 bottom-4 z-10 label" style="font-size:9.5px">%s</div>',
			esc_html( $legende )
		);
	}
}

/** Chiffre romain, pour numéroter les étapes. */
function vgn_romain( $n ) {
	$t = array( 1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII' );
	return isset( $t[ $n ] ) ? $t[ $n ] : (string) $n;
}
