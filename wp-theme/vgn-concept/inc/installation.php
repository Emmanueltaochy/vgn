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
 * La mise en place est versionnée : relever VGN_INSTALLATION fait créer, à la
 * prochaine visite de l'administration, ce qu'une version plus récente du
 * thème ajoute. Une simple mise à jour du thème suffit donc, sans réactivation.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

/** Étape de mise en place atteinte par cette version du thème. */
const VGN_INSTALLATION = 4;

/**
 * Les pages dont le thème a besoin.
 *
 * `legale` marque les pages créées en brouillon : leur texte comporte des
 * mentions à compléter, qui n'ont rien à faire en ligne tant que le client
 * ne les a pas renseignées.
 *
 * @return array<string,array{titre:string,legale?:bool}>
 */
function vgn_pages_requises() {
	return array(
		'accueil'          => array( 'titre' => 'Accueil' ),
		'agriculture'      => array( 'titre' => 'Agriculture' ),
		'numerisation-3d'  => array( 'titre' => 'Numérisation 3D' ),
		'audiovisuel'      => array( 'titre' => 'Audiovisuel' ),
		'mentions-legales' => array( 'titre' => 'Mentions légales', 'legale' => true ),
		'confidentialite'  => array( 'titre' => 'Politique de confidentialité', 'legale' => true ),
	);
}

/**
 * Contenu livré avec le thème pour une page, s'il y en a un.
 *
 * @param string $slug Identifiant de page.
 * @return string Contenu HTML, ou chaîne vide.
 */
function vgn_contenu_livre( $slug ) {
	$fichier = get_theme_file_path( 'pages-legales/' . $slug . '.html' );
	if ( ! is_readable( $fichier ) ) {
		return '';
	}
	return (string) file_get_contents( $fichier ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier du thème.
}

/**
 * Crée les pages manquantes et règle la page d'accueil.
 *
 * @return array<string,string> Les pages créées : slug => titre.
 */
function vgn_installation() {
	$creees = array();

	foreach ( vgn_pages_requises() as $slug => $page ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		$legale = ! empty( $page['legale'] );

		$id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_name'      => $slug,
				'post_title'     => $page['titre'],
				'post_status'    => $legale ? 'draft' : 'publish',
				'post_content'   => vgn_contenu_livre( $slug ),
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			$creees[ $slug ] = $page['titre'] . ( $legale ? ' (brouillon)' : '' );
		}
	}

	// Page d'accueil statique, sauf si le site en a déjà une.
	$accueil = get_page_by_path( 'accueil' );
	if ( $accueil && ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $accueil->ID );
	}

	$migrees = vgn_migrations();
	update_option( 'vgn_installation', VGN_INSTALLATION );

	return array_merge( $creees, $migrees );
}

/**
 * Met à jour les valeurs par défaut déjà enregistrées en base.
 *
 * Le formulaire du back-office est prérempli avec les valeurs par défaut :
 * enregistrer un onglet, même sans rien y toucher, les fige en base. Changer
 * une valeur par défaut dans le thème resterait alors sans effet. On ne
 * remplace donc une valeur enregistrée que si elle est restée exactement
 * l'ancienne valeur par défaut — jamais un choix du client.
 *
 * @return array<string,string> Les valeurs mises à jour : clé => libellé.
 */
function vgn_migrations() {
	$changements = array(
		// 3 puis 4 : la vidéo d'accueil démarre quand le gérant prend la parole (0:19).
		// Les deux anciennes valeurs par défaut, 0:18 d'origine et 0:25 de la version 1.1.1.
		array( 'home', 'home_hero_video', 'https://www.youtube.com/watch?v=e8mLIa8Hrws&t=18', 'Vidéo d’accueil : démarrage réglé à 0:19' ),
		array( 'home', 'home_hero_video', 'https://www.youtube.com/watch?v=e8mLIa8Hrws&t=25', 'Vidéo d’accueil : démarrage réglé à 0:19' ),
	);

	$faits = array();
	foreach ( $changements as $c ) {
		list( $onglet, $champ, $ancienne, $libelle ) = $c;
		$option  = VGN_PREFIX . $onglet;
		$valeurs = get_option( $option );
		if ( ! is_array( $valeurs ) || ! isset( $valeurs[ $champ ] ) || $valeurs[ $champ ] !== $ancienne ) {
			continue;
		}
		$defauts = vgn_defaults();
		$valeurs[ $champ ] = $defauts[ $champ ];
		update_option( $option, $valeurs );
		$faits[ 'migration-' . $champ ] = $libelle;
	}
	return $faits;
}

/**
 * Lance la mise en place si elle n'a pas déjà été faite pour cette version.
 *
 * Passe par admin_init plutôt que par after_switch_theme seul : une mise à
 * jour du thème sur un site déjà en service n'est pas une activation.
 */
function vgn_installation_si_besoin() {
	if ( (int) get_option( 'vgn_installation', 0 ) >= VGN_INSTALLATION ) {
		return;
	}
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$creees = vgn_installation();
	set_transient( 'vgn_installation_faite', $creees, 300 );
}
add_action( 'admin_init', 'vgn_installation_si_besoin' );

/** Récapitulatif affiché une fois, juste après la mise en place. */
function vgn_installation_notice() {
	$creees = get_transient( 'vgn_installation_faite' );
	if ( false === $creees ) {
		return;
	}
	delete_transient( 'vgn_installation_faite' );

	echo '<div class="notice notice-info"><p><strong>Thème VGN Concept — mise en place.</strong> ';

	$pages     = array_diff_key( $creees, array_flip( preg_grep( '/^migration-/', array_keys( $creees ) ) ) );
	$migration = array_diff_key( $creees, $pages );

	if ( $pages ) {
		echo 'Pages créées : ' . esc_html( implode( ', ', $pages ) ) . '. ';
	}
	foreach ( $migration as $libelle ) {
		echo esc_html( $libelle ) . '. ';
	}

	$legales = array_intersect_key( $creees ? $creees : array(), array_flip( array( 'mentions-legales', 'confidentialite' ) ) );
	if ( $legales ) {
		printf(
			'Les pages légales sont en <a href="%s">brouillon</a> : elles contiennent des mentions à compléter, à renseigner avant publication. ',
			esc_url( admin_url( 'edit.php?post_type=page&post_status=draft' ) )
		);
	}

	printf(
		'Le contenu du site se modifie dans <a href="%s">VGN Concept</a>.',
		esc_url( admin_url( 'admin.php?page=vgn-concept' ) )
	);

	echo '</p></div>';
}
add_action( 'admin_notices', 'vgn_installation_notice' );
