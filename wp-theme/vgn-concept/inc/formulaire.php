<?php
/**
 * Formulaire de devis : enregistrement et envoi.
 *
 * Sur la version statique, le formulaire se contentait de se vider et
 * d'afficher un remerciement : aucune demande n'arrivait nulle part.
 * Ici chaque envoi est enregistré en base PUIS expédié par courriel, pour
 * qu'une panne du serveur de mail ne fasse pas perdre la demande.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

const VGN_DEVIS_CPT = 'vgn_devis';

/** Type de contenu privé qui conserve les demandes reçues. */
function vgn_register_devis_cpt() {
	register_post_type(
		VGN_DEVIS_CPT,
		array(
			'labels'             => array(
				'name'          => 'Demandes de devis',
				'singular_name' => 'Demande de devis',
				'menu_name'     => 'Demandes de devis',
				'all_items'     => 'Demandes reçues',
				'search_items'  => 'Rechercher une demande',
				'not_found'     => 'Aucune demande pour le moment.',
			),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => 'vgn-concept',
			'capability_type'    => 'post',
			'capabilities'       => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'       => true,
			'supports'           => array( 'title' ),
			'has_archive'        => false,
			'rewrite'            => false,
			'show_in_rest'       => false,
			'publicly_queryable' => false,
		)
	);
}
add_action( 'init', 'vgn_register_devis_cpt' );

/** Champs du formulaire : identifiant => libellé. */
function vgn_devis_fields() {
	return array(
		'nom'    => 'Nom',
		'email'  => 'Email',
		'tel'    => 'Téléphone',
		'type'   => 'Type de mission',
		'lieu'   => 'Lieu',
		'projet' => 'Votre projet',
	);
}

/** Choix proposés pour le type de mission. */
function vgn_devis_types() {
	$types = array(
		'Production audiovisuelle',
		'Agriculture de précision',
		'Relevé 3D / BIM',
		'Immobilier',
		'Événementiel',
		'Autre',
	);

	// Les pages de service proposent leurs propres intitulés.
	foreach ( array( 'agriculture', 'scan3d', 'audiovisuel' ) as $slug ) {
		foreach ( vgn_rows_raw( $slug . '_cta_presta' ) as $row ) {
			if ( ! empty( $row['libelle'] ) ) {
				$types[] = (string) $row['libelle'];
			}
		}
	}

	return array_values( array_unique( $types ) );
}

/** Retour vers le formulaire avec un code de résultat. */
function vgn_devis_redirect( $code ) {
	$cible = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$cible = remove_query_arg( 'devis', $cible );
	wp_safe_redirect( add_query_arg( 'devis', $code, $cible ) . '#tournage' );
	exit;
}

/**
 * Traitement de l'envoi.
 *
 * Trois garde-fous : le jeton de sécurité de WordPress, un champ leurre
 * invisible que seuls les robots remplissent, et un plafond par adresse IP.
 */
function vgn_devis_submit() {
	if ( ! isset( $_POST['vgn_devis_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['vgn_devis_nonce'] ) ), 'vgn_devis' ) ) {
		vgn_devis_redirect( 'erreur' );
	}

	// Champ leurre : rempli = robot. On remercie sans rien enregistrer.
	if ( ! empty( $_POST['vgn_site'] ) ) {
		vgn_devis_redirect( 'ok' );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$cle = 'vgn_devis_' . md5( $ip );
	$vus = (int) get_transient( $cle );
	if ( $vus >= 5 ) {
		vgn_devis_redirect( 'trop' );
	}

	$data = array();
	foreach ( array_keys( vgn_devis_fields() ) as $champ ) {
		$brut = isset( $_POST[ 'vgn_' . $champ ] ) ? wp_unslash( $_POST[ 'vgn_' . $champ ] ) : '';
		$data[ $champ ] = 'projet' === $champ
			? sanitize_textarea_field( $brut )
			: sanitize_text_field( $brut );
	}

	$data['email'] = $data['email'] ? sanitize_email( $data['email'] ) : '';
	$data['tel']   = trim( preg_replace( '/[^0-9+ .-]/', '', $data['tel'] ) );

	// Les pages de service demandent un téléphone, l'accueil un e-mail :
	// il faut un nom et au moins un moyen de rappeler la personne.
	$joignable = is_email( $data['email'] ) || strlen( preg_replace( '/\D/', '', $data['tel'] ) ) >= 8;
	if ( '' === $data['nom'] || ! $joignable ) {
		vgn_devis_redirect( 'incomplet' );
	}

	if ( ! in_array( $data['type'], vgn_devis_types(), true ) ) {
		$data['type'] = '';
	}

	// Champs courts propres à une page (Structure, Commune, Date souhaitée…).
	$extras = array();
	if ( isset( $_POST['vgn_extra'] ) && is_array( $_POST['vgn_extra'] ) ) {
		foreach ( wp_unslash( $_POST['vgn_extra'] ) as $libelle => $valeur ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nettoyé ligne suivante.
			$libelle = sanitize_text_field( (string) $libelle );
			$valeur  = sanitize_text_field( (string) $valeur );
			if ( '' !== $libelle && '' !== $valeur ) {
				$extras[ $libelle ] = $valeur;
			}
			if ( count( $extras ) >= 10 ) {
				break;
			}
		}
	}

	set_transient( $cle, $vus + 1, HOUR_IN_SECONDS );

	// 1. On conserve la demande avant toute tentative d'envoi.
	$post_id = wp_insert_post(
		array(
			'post_type'   => VGN_DEVIS_CPT,
			'post_status' => 'publish',
			'post_title'  => sprintf(
				'%s — %s',
				$data['nom'],
				'' !== $data['type'] ? $data['type'] : 'sans précision'
			),
		),
		true
	);

	if ( ! is_wp_error( $post_id ) ) {
		foreach ( $data as $champ => $valeur ) {
			update_post_meta( $post_id, '_vgn_' . $champ, $valeur );
		}
		update_post_meta( $post_id, '_vgn_extras', $extras );
		update_post_meta( $post_id, '_vgn_ip', $ip );
	}

	// 2. Puis on prévient par courriel.
	$lignes = array();
	foreach ( vgn_devis_fields() as $champ => $libelle ) {
		if ( '' !== $data[ $champ ] ) {
			$lignes[] = $libelle . ' : ' . $data[ $champ ];
		}
	}
	foreach ( $extras as $libelle => $valeur ) {
		$lignes[] = $libelle . ' : ' . $valeur;
	}
	$lignes[] = '';
	$lignes[] = 'Reçu le ' . wp_date( 'd/m/Y à H:i' ) . '.';
	if ( ! is_wp_error( $post_id ) ) {
		$lignes[] = 'Fiche : ' . get_edit_post_link( $post_id, '' );
	}

	$hote = wp_parse_url( home_url(), PHP_URL_HOST );
	$hote = preg_replace( '~^www\.~', '', (string) $hote );

	$entetes = array(
		'Content-Type: text/plain; charset=UTF-8',
		'From: ' . vgn_raw( 'nom' ) . ' <no-reply@' . $hote . '>',
	);
	if ( is_email( $data['email'] ) ) {
		$entetes[] = 'Reply-To: ' . $data['nom'] . ' <' . $data['email'] . '>';
	}

	wp_mail(
		vgn_raw( 'email' ),
		'Demande de devis — ' . $data['nom'],
		implode( "\n", $lignes ),
		$entetes
	);

	vgn_devis_redirect( 'ok' );
}
add_action( 'admin_post_nopriv_vgn_devis', 'vgn_devis_submit' );
add_action( 'admin_post_vgn_devis', 'vgn_devis_submit' );

/** Colonnes de la liste des demandes. */
function vgn_devis_columns( $cols ) {
	return array(
		'cb'        => isset( $cols['cb'] ) ? $cols['cb'] : '',
		'title'     => 'Demande',
		'vgn_email' => 'Email',
		'vgn_tel'   => 'Téléphone',
		'vgn_lieu'  => 'Lieu',
		'date'      => 'Reçue le',
	);
}
add_filter( 'manage_' . VGN_DEVIS_CPT . '_posts_columns', 'vgn_devis_columns' );

/** Contenu des colonnes ajoutées. */
function vgn_devis_column( $col, $post_id ) {
	if ( 'vgn_email' === $col ) {
		$mail = get_post_meta( $post_id, '_vgn_email', true );
		if ( $mail ) {
			printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $mail ) );
		}
	} elseif ( 'vgn_tel' === $col ) {
		$tel = get_post_meta( $post_id, '_vgn_tel', true );
		if ( $tel ) {
			printf( '<a href="tel:%1$s">%1$s</a>', esc_attr( $tel ) );
		}
	} elseif ( 'vgn_lieu' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_vgn_lieu', true ) );
	}
}
add_action( 'manage_' . VGN_DEVIS_CPT . '_posts_custom_column', 'vgn_devis_column', 10, 2 );

/** Détail de la demande sous le titre, en lecture seule. */
function vgn_devis_metabox() {
	add_meta_box(
		'vgn_devis_detail',
		'Détail de la demande',
		static function ( $post ) {
			echo '<table class="widefat striped"><tbody>';
			$detail = array();
			foreach ( vgn_devis_fields() as $champ => $libelle ) {
				$valeur = get_post_meta( $post->ID, '_vgn_' . $champ, true );
				if ( '' !== $valeur ) {
					$detail[ $libelle ] = $valeur;
				}
			}
			$extras = get_post_meta( $post->ID, '_vgn_extras', true );
			if ( is_array( $extras ) ) {
				$detail = array_merge( $detail, $extras );
			}
			foreach ( $detail as $libelle => $valeur ) {
				printf(
					'<tr><th style="width:180px">%s</th><td>%s</td></tr>',
					esc_html( $libelle ),
					nl2br( esc_html( $valeur ) )
				);
			}
			echo '</tbody></table>';
		},
		VGN_DEVIS_CPT,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'vgn_devis_metabox' );
