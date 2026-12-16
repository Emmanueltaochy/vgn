<?php
/**
 * Mise en place à l'activation du thème.
 *
 * Les gabarits sont liés à des pages précises : page-agriculture.php ne sert
 * que la page dont le slug est « agriculture », et front-page.php ne sert que
 * la page d'accueil statique. Sans ces pages, le thème s'activerait sur un
 * site vide. On les crée donc à l'activation, sans jamais toucher à une page
 * qui existe déjà.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

/** Les pages dont le thème a besoin : slug => titre. */
function vgn_pages_requises() {
	return array(
		'accueil'         => 'Accueil',
		'agriculture'     => 'Agriculture',
		'numerisation-3d' => 'Numérisation 3D',
		'audiovisuel'     => 'Audiovisuel',
	);
}

/**
 * Crée les pages manquantes et règle la page d'accueil.
 *
 * Exécuté une seule fois, au moment où le thème devient actif.
 */
function vgn_installation() {
	$creees = array();

	foreach ( vgn_pages_requises() as $slug => $titre ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		$id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_name'      => $slug,
				'post_title'     => $titre,
				'post_status'    => 'publish',
				'post_content'   => '',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			$creees[ $slug ] = $titre;
		}
	}

	// Page d'accueil statique, sauf si le site en a déjà une.
	$accueil = get_page_by_path( 'accueil' );
	if ( $accueil && ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $accueil->ID );
	}

	set_transient( 'vgn_installation', $creees, 300 );
}
add_action( 'after_switch_theme', 'vgn_installation' );

/** Récapitulatif affiché une fois, juste après l'activation. */
function vgn_installation_notice() {
	$creees = get_transient( 'vgn_installation' );
	if ( false === $creees ) {
		return;
	}
	delete_transient( 'vgn_installation' );

	$manquantes = array();
	foreach ( vgn_pages_requises() as $slug => $titre ) {
		if ( ! get_page_by_path( $slug ) ) {
			$manquantes[] = $titre . ' (' . $slug . ')';
		}
	}

	echo '<div class="notice notice-info"><p><strong>Thème VGN Concept activé.</strong> ';

	if ( $creees ) {
		echo 'Pages créées : ' . esc_html( implode( ', ', $creees ) ) . '. ';
	} else {
		echo 'Les pages du site existaient déjà. ';
	}

	if ( $manquantes ) {
		echo 'Pages encore à créer : ' . esc_html( implode( ', ', $manquantes ) ) . '. ';
	}

	printf(
		'Le contenu se modifie dans <a href="%s">VGN Concept</a>.',
		esc_url( admin_url( 'admin.php?page=vgn-concept' ) )
	);

	echo '</p></div>';
}
add_action( 'admin_notices', 'vgn_installation_notice' );
