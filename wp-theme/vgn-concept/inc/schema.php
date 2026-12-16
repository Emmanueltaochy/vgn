<?php
/**
 * Schéma des champs éditables — source unique de vérité.
 *
 * Tout découle d'ici : les onglets de l'administration, le rendu des champs,
 * le nettoyage des données à l'enregistrement et l'échappement à l'affichage.
 * Ajouter un champ = ajouter une entrée. Rien d'autre à modifier.
 *
 * Types disponibles (voir inc/options.php pour le nettoyage de chacun) :
 *   text      texte simple sur une ligne
 *   textarea  texte simple multiligne
 *   inline    texte avec mise en forme légère (<br> <em> <strong>)
 *   richtext  éditeur visuel (gras, italique, liens)
 *   image     identifiant d'un fichier de la médiathèque
 *   youtube   URL YouTube complète ; l'identifiant est extrait à l'affichage
 *   url       adresse web
 *   tel       numéro de téléphone
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

/**
 * @return array<string,array{label:string,sections:array}>
 */
function vgn_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}

	$d = vgn_defaults();

	/** Raccourci : construit une liste répétable. */
	$r = static function ( $label, $key, $sub, $help = '' ) use ( $d ) {
		return array(
			'type'    => 'repeater',
			'label'   => $label,
			'help'    => $help,
			'sub'     => $sub,
			'default' => isset( $d[ $key ] ) && is_array( $d[ $key ] ) ? $d[ $key ] : array(),
		);
	};

	/** Raccourci : construit un champ en piochant sa valeur par défaut. */
	$f = static function ( $type, $label, $key, $help = '' ) use ( $d ) {
		return array(
			'type'    => $type,
			'label'   => $label,
			'help'    => $help,
			'default' => isset( $d[ $key ] ) ? $d[ $key ] : '',
		);
	};

	$schema = array();

	/* ───────────────────────── Réglages généraux ───────────────────────── */

	$schema['global'] = array(
		'label'    => 'Réglages généraux',
		'intro'    => 'Ces informations apparaissent sur toutes les pages : en-tête, pied de page et barre mobile.',
		'sections' => array(
			'identite' => array(
				'label'  => 'Identité',
				'fields' => array(
					'logo'          => $f( 'image', 'Logo', 'logo', 'Carré, fond transparent, 200 × 200 px minimum.' ),
					'nom'           => $f( 'text', 'Nom du studio', 'nom' ),
					'baseline'      => $f( 'text', 'Signature sous le nom', 'baseline' ),
				),
			),
			'contact'  => array(
				'label'  => 'Contact',
				'fields' => array(
					'tel'           => $f( 'tel', 'Téléphone', 'tel', 'Format international, par exemple +262692285280.' ),
					'tel_affiche'   => $f( 'text', 'Téléphone tel qu’affiché', 'tel_affiche' ),
					'email'         => $f( 'text', 'Adresse e-mail', 'email' ),
					'whatsapp'      => $f( 'url', 'Lien WhatsApp', 'whatsapp' ),
					'linktree'      => $f( 'url', 'Lien Linktree', 'linktree' ),
				),
			),
			'reseaux'  => array(
				'label'  => 'Réseaux sociaux',
				'intro'  => 'Laissez l’adresse vide pour masquer le lien du pied de page.',
				'fields' => array(
					'instagram'     => $f( 'text', 'Instagram — texte affiché', 'instagram' ),
					'instagram_url' => $f( 'url', 'Instagram — adresse', 'instagram_url' ),
					'facebook'      => $f( 'text', 'Facebook — texte affiché', 'facebook' ),
					'facebook_url'  => $f( 'url', 'Facebook — adresse', 'facebook_url' ),
				),
			),
			'pied'     => array(
				'label'  => 'Pied de page',
				'fields' => array(
					'footer_cta_titre' => $f( 'inline', 'Titre du bandeau d’appel', 'footer_cta_titre', 'Affiché en haut du pied de page, sur l’accueil uniquement.' ),
					'footer_desc'      => $f( 'textarea', 'Présentation du studio', 'footer_desc' ),
					'footer_badges'    => $f( 'textarea', 'Mentions de certification', 'footer_badges', 'Une mention par ligne. Affichées sur l’accueil uniquement.' ),
					'copyright'        => $f( 'text', 'Mention de bas de page', 'copyright' ),
				),
			),
		),
	);

	/* ──────────────────────────────  Accueil  ──────────────────────────── */

	$schema['home'] = array(
		'label'    => 'Accueil',
		'intro'    => 'La page d’accueil du site.',
		'sections' => array(
			'hero'      => array(
				'label'  => 'Bandeau d’ouverture',
				'fields' => array(
					'home_hero_eyebrow' => $f( 'text', 'Sur-titre', 'home_hero_eyebrow' ),
					'home_hero_titre'   => $f( 'inline', 'Titre', 'home_hero_titre', 'Utilisez &lt;br&gt; pour un retour à la ligne et &lt;em&gt;…&lt;/em&gt; pour le mot en jaune.' ),
					'home_hero_texte'   => $f( 'textarea', 'Paragraphe', 'home_hero_texte' ),
					'home_hero_cta'     => $f( 'text', 'Libellé du bouton', 'home_hero_cta' ),
					'home_hero_lien2'   => $f( 'text', 'Libellé du second lien', 'home_hero_lien2' ),
					'home_hero_video'   => $f( 'youtube', 'Vidéo de fond', 'home_hero_video', 'Collez l’URL YouTube complète. Pour démarrer à un moment précis : sur YouTube, Partager → cocher « Commencer à » → copier le lien ; ou ajoutez &t=25 à la fin de l’adresse (en secondes). La boucle reprend à ce même moment. Sert aussi d’image de fond avant lecture.' ),
					'home_hero_surtitre_play' => $f( 'text', 'Étiquette près du bouton lecture', 'home_hero_surtitre_play' ),
					'home_hero_titre_play'    => $f( 'text', 'Titre près du bouton lecture', 'home_hero_titre_play' ),
				),
			),
			'chapitres' => array(
				'label'  => 'Introduction des chapitres',
				'fields' => array(
					'home_ch_eyebrow' => $f( 'text', 'Sur-titre', 'home_ch_eyebrow' ),
					'home_ch_titre'   => $f( 'inline', 'Titre', 'home_ch_titre' ),
					'home_ch_texte'   => $f( 'textarea', 'Paragraphe', 'home_ch_texte' ),
				),
			),
			'chapitre1' => array(
				'label'  => 'Chapitre I',
				'fields' => array(
					'home_ch1_titre'   => $f( 'inline', 'Titre', 'home_ch1_titre' ),
					'home_ch1_texte'   => $f( 'textarea', 'Paragraphe', 'home_ch1_texte' ),
					'home_ch1_tags'    => $f( 'textarea', 'Mots-clés', 'home_ch1_tags', 'Un par ligne.' ),
					'home_ch1_video'   => $f( 'youtube', 'Vidéo', 'home_ch1_video' ),
					'home_ch1_legende'  => $f( 'text', 'Légende sur l’image', 'home_ch1_legende' ),
					'home_ch1_lien'    => $f( 'text', 'Libellé du lien', 'home_ch1_lien' ),
				),
			),
			'chapitre2' => array(
				'label'  => 'Chapitre II',
				'fields' => array(
					'home_ch2_titre'   => $f( 'inline', 'Titre', 'home_ch2_titre' ),
					'home_ch2_texte'   => $f( 'textarea', 'Paragraphe', 'home_ch2_texte' ),
					'home_ch2_tags'    => $f( 'textarea', 'Mots-clés', 'home_ch2_tags', 'Un par ligne.' ),
					'home_ch2_video'   => $f( 'youtube', 'Vidéo', 'home_ch2_video' ),
					'home_ch2_legende'  => $f( 'text', 'Légende sur l’image', 'home_ch2_legende' ),
					'home_ch2_lien'    => $f( 'text', 'Libellé du lien', 'home_ch2_lien' ),
				),
			),
			'chapitre3' => array(
				'label'  => 'Chapitre III',
				'fields' => array(
					'home_ch3_titre'   => $f( 'inline', 'Titre', 'home_ch3_titre' ),
					'home_ch3_texte'   => $f( 'textarea', 'Paragraphe', 'home_ch3_texte' ),
					'home_ch3_tags'    => $f( 'textarea', 'Mots-clés', 'home_ch3_tags', 'Un par ligne.' ),
					'home_ch3_video'   => $f( 'youtube', 'Vidéo', 'home_ch3_video' ),
					'home_ch3_legende'  => $f( 'text', 'Légende sur l’image', 'home_ch3_legende' ),
					'home_ch3_lien'    => $f( 'text', 'Libellé du lien', 'home_ch3_lien' ),
				),
			),
			'citation'  => array(
				'label'  => 'Citation',
				'fields' => array(
					'home_citation'      => $f( 'inline', 'Texte de la citation', 'home_citation' ),
					'home_citation_sous' => $f( 'text', 'Ligne sous la citation', 'home_citation_sous' ),
				),
			),
			'photogrammes' => array(
				'label'  => 'Photogrammes',
				'intro'  => 'La grande tuile est une vidéo ; les cinq autres sont des photos de la médiathèque.',
				'fields' => array(
					'home_photo_eyebrow'        => $f( 'text', 'Sur-titre', 'home_photo_eyebrow' ),
					'home_photo_titre'          => $f( 'inline', 'Titre', 'home_photo_titre' ),
					'home_photo_lien'           => $f( 'text', 'Libellé du lien', 'home_photo_lien' ),
					'home_photo_video'          => $f( 'youtube', 'Vidéo de la grande tuile', 'home_photo_video' ),
					'home_photo_video_surtitre' => $f( 'text', 'Sur-titre de la grande tuile', 'home_photo_video_surtitre' ),
					'home_photo_video_titre'    => $f( 'text', 'Titre de la grande tuile', 'home_photo_video_titre' ),
					'home_photo1_image'   => $f( 'image', 'Photo 1', 'home_photo1_image' ),
					'home_photo1_legende' => $f( 'text', 'Légende 1', 'home_photo1_legende' ),
					'home_photo2_image'   => $f( 'image', 'Photo 2', 'home_photo2_image' ),
					'home_photo2_legende' => $f( 'text', 'Légende 2', 'home_photo2_legende' ),
					'home_photo3_image'   => $f( 'image', 'Photo 3', 'home_photo3_image' ),
					'home_photo3_legende' => $f( 'text', 'Légende 3', 'home_photo3_legende' ),
					'home_photo4_image'   => $f( 'image', 'Photo 4', 'home_photo4_image' ),
					'home_photo4_legende' => $f( 'text', 'Légende 4', 'home_photo4_legende' ),
					'home_photo5_image'   => $f( 'image', 'Photo 5', 'home_photo5_image' ),
					'home_photo5_legende' => $f( 'text', 'Légende 5', 'home_photo5_legende' ),
				),
			),
			'studio'    => array(
				'label'  => 'Le studio',
				'fields' => array(
					'home_studio_eyebrow' => $f( 'text', 'Sur-titre', 'home_studio_eyebrow' ),
					'home_studio_titre'   => $f( 'inline', 'Titre', 'home_studio_titre' ),
					'home_studio_texte'   => $f( 'richtext', 'Texte', 'home_studio_texte' ),
					'home_studio_badges'  => $f( 'textarea', 'Mentions', 'home_studio_badges', 'Une par ligne.' ),
					'home_stat1_valeur' => $f( 'inline', 'Chiffre 1', 'home_stat1_valeur', 'Mettez une lettre en jaune avec &lt;span class="jaune"&gt;K&lt;/span&gt;.' ),
					'home_stat1_label'  => $f( 'text', 'Légende 1', 'home_stat1_label' ),
					'home_stat2_valeur' => $f( 'inline', 'Chiffre 2', 'home_stat2_valeur', 'Mettez une lettre en jaune avec &lt;span class="jaune"&gt;K&lt;/span&gt;.' ),
					'home_stat2_label'  => $f( 'text', 'Légende 2', 'home_stat2_label' ),
					'home_stat3_valeur' => $f( 'inline', 'Chiffre 3', 'home_stat3_valeur', 'Mettez une lettre en jaune avec &lt;span class="jaune"&gt;K&lt;/span&gt;.' ),
					'home_stat3_label'  => $f( 'text', 'Légende 3', 'home_stat3_label' ),
					'home_stat4_valeur' => $f( 'inline', 'Chiffre 4', 'home_stat4_valeur', 'Mettez une lettre en jaune avec &lt;span class="jaune"&gt;K&lt;/span&gt;.' ),
					'home_stat4_label'  => $f( 'text', 'Légende 4', 'home_stat4_label' ),
				),
			),
			'processus' => array(
				'label'  => 'Le tournage — les quatre étapes',
				'fields' => array(
					'home_proc_eyebrow' => $f( 'text', 'Sur-titre', 'home_proc_eyebrow' ),
					'home_proc_titre'   => $f( 'inline', 'Titre', 'home_proc_titre' ),
					'home_etape1_titre' => $f( 'text', 'Étape I — titre', 'home_etape1_titre' ),
					'home_etape1_texte' => $f( 'textarea', 'Étape I — texte', 'home_etape1_texte' ),
					'home_etape1_delai' => $f( 'text', 'Étape I — délai', 'home_etape1_delai' ),
					'home_etape2_titre' => $f( 'text', 'Étape II — titre', 'home_etape2_titre' ),
					'home_etape2_texte' => $f( 'textarea', 'Étape II — texte', 'home_etape2_texte' ),
					'home_etape2_delai' => $f( 'text', 'Étape II — délai', 'home_etape2_delai' ),
					'home_etape3_titre' => $f( 'text', 'Étape III — titre', 'home_etape3_titre' ),
					'home_etape3_texte' => $f( 'textarea', 'Étape III — texte', 'home_etape3_texte' ),
					'home_etape3_delai' => $f( 'text', 'Étape III — délai', 'home_etape3_delai' ),
					'home_etape4_titre' => $f( 'text', 'Étape IV — titre', 'home_etape4_titre' ),
					'home_etape4_texte' => $f( 'textarea', 'Étape IV — texte', 'home_etape4_texte' ),
					'home_etape4_delai' => $f( 'text', 'Étape IV — délai', 'home_etape4_delai' ),
				),
			),
			'contact'   => array(
				'label'  => 'Contact',
				'fields' => array(
					'home_contact_eyebrow' => $f( 'text', 'Sur-titre', 'home_contact_eyebrow' ),
					'home_contact_titre'   => $f( 'inline', 'Titre', 'home_contact_titre' ),
					'home_contact_texte'   => $f( 'textarea', 'Paragraphe', 'home_contact_texte' ),
					'home_contact_wa'      => $f( 'text', 'Libellé du lien WhatsApp', 'home_contact_wa' ),
					'home_contact_note'    => $f( 'text', 'Mention sous le formulaire', 'home_contact_note' ),
					'home_contact_bouton'  => $f( 'text', 'Libellé du bouton', 'home_contact_bouton' ),
					'home_contact_merci'   => $f( 'text', 'Message de confirmation', 'home_contact_merci' ),
				),
			),
		),
	);

	/* ─────────────────────────── Pages service ─────────────────────────── */

	$services = array(
		'agriculture' => 'Agriculture de précision',
		'scan3d'      => 'Numérisation 3D',
		'audiovisuel' => 'Production audiovisuelle',
	);

	foreach ( $services as $slug => $titre ) {
		$sections = array(
			'hero'  => array(
				'label'  => 'Bandeau d’ouverture',
				'fields' => array(
					$slug . '_hero_fil'           => $f( 'text', 'Fil d’Ariane', $slug . '_hero_fil' ),
					$slug . '_hero_titre'         => $f( 'inline', 'Titre', $slug . '_hero_titre', 'Utilisez &lt;br&gt; pour un retour à la ligne et &lt;em class="jaune"&gt;…&lt;/em&gt; pour le mot en jaune.' ),
					$slug . '_hero_texte'         => $f( 'textarea', 'Paragraphe', $slug . '_hero_texte' ),
					$slug . '_hero_video'         => $f( 'youtube', 'Vidéo de fond', $slug . '_hero_video', 'Collez l’URL YouTube complète. Pour démarrer à un moment précis : sur YouTube, Partager → cocher « Commencer à » → copier le lien ; ou ajoutez &t=25 à la fin de l’adresse (en secondes). La boucle reprend à ce même moment.' ),
					$slug . '_hero_surtitre_play' => $f( 'text', 'Étiquette près du bouton lecture', $slug . '_hero_surtitre_play' ),
					$slug . '_hero_titre_play'    => $f( 'text', 'Titre près du bouton lecture', $slug . '_hero_titre_play' ),
				),
			),
			'intro' => array(
				'label'  => 'Introduction',
				'fields' => array(
					$slug . '_intro_eyebrow' => $f( 'text', 'Sur-titre', $slug . '_intro_eyebrow' ),
					$slug . '_intro_titre'   => $f( 'inline', 'Titre', $slug . '_intro_titre' ),
					$slug . '_intro_p1'      => $f( 'richtext', 'Premier paragraphe', $slug . '_intro_p1' ),
					$slug . '_intro_p2'      => $f( 'richtext', 'Second paragraphe', $slug . '_intro_p2' ),
					$slug . '_intro_p3'      => $f( 'richtext', 'Troisième paragraphe', $slug . '_intro_p3', 'Laissez vide pour ne pas l’afficher.' ),
				),
			),
		);

		// Colonne de droite de l'introduction : points saillants, sauf pour la
		// numérisation 3D, qui montre des photos à la place.
		if ( 'scan3d' === $slug ) {
			$sections['intro']['fields']['scan3d_intro_images'] = $r(
				'Photos',
				'scan3d_intro_images',
				array(
					'image'   => array( 'image', 'Photo' ),
					'legende' => array( 'text', 'Légende' ),
					'cadre'   => array( 'text', 'Texte du cadre vide' ),
				),
				'Tant qu’aucune photo n’est choisie, le cadre reste vide avec son texte.'
			);
		} else {
			$sections['intro']['fields'][ $slug . '_intro_specs' ] = $r(
				'Points saillants',
				$slug . '_intro_specs',
				array(
					'titre' => array( 'text', 'Titre' ),
					'texte' => array( 'textarea', 'Texte' ),
				),
				'Colonne de droite, en gros caractères.'
			);
		}

		if ( 'scan3d' === $slug ) {
			$sections['chiffres'] = array(
				'label'  => 'Chiffres clés',
				'fields' => array(
					'scan3d_chiffres' => $r( 'Chiffres', 'scan3d_chiffres', array(
						'valeur' => array( 'inline', 'Chiffre' ),
						'label'  => array( 'text', 'Légende' ),
					), 'Mettez l’unité en jaune avec &lt;span class="jaune"&gt;mm&lt;/span&gt;.' ),
				),
			);
		}

		$sections['prestations'] = array(
			'label'  => 'Prestations',
			'fields' => array(
				$slug . '_presta_eyebrow' => $f( 'text', 'Sur-titre', $slug . '_presta_eyebrow' ),
				$slug . '_presta_titre'   => $f( 'inline', 'Titre', $slug . '_presta_titre' ),
				$slug . '_presta_liste'   => $r( 'Liste des prestations', $slug . '_presta_liste', array(
					'titre' => array( 'text', 'Titre' ),
					'texte' => array( 'textarea', 'Description' ),
					'chips' => array( 'text', 'Étiquettes (séparées par des virgules)' ),
				) ),
			),
		);

		if ( 'audiovisuel' === $slug ) {
			$sections['galerie'] = array(
				'label'  => 'Extraits',
				'fields' => array(
					'audiovisuel_gal_eyebrow'  => $f( 'text', 'Sur-titre', 'audiovisuel_gal_eyebrow' ),
					'audiovisuel_gal_titre'    => $f( 'inline', 'Titre', 'audiovisuel_gal_titre' ),
					'audiovisuel_gal_lien'     => $f( 'text', 'Libellé du lien', 'audiovisuel_gal_lien' ),
					'audiovisuel_gal_video1'   => $f( 'youtube', 'Grande vidéo', 'audiovisuel_gal_video1' ),
					'audiovisuel_gal_v1_surtitre' => $f( 'text', 'Grande vidéo — sur-titre', 'audiovisuel_gal_v1_surtitre' ),
					'audiovisuel_gal_v1_titre' => $f( 'text', 'Grande vidéo — titre', 'audiovisuel_gal_v1_titre' ),
					'audiovisuel_gal_video2'   => $f( 'youtube', 'Vidéo latérale', 'audiovisuel_gal_video2' ),
					'audiovisuel_gal_v2_legende' => $f( 'text', 'Vidéo latérale — légende', 'audiovisuel_gal_v2_legende' ),
					'audiovisuel_gal_images'   => $r( 'Photos', 'audiovisuel_gal_images', array(
						'image'   => array( 'image', 'Photo' ),
						'legende' => array( 'text', 'Légende' ),
						'cadre'   => array( 'text', 'Texte du cadre vide' ),
					), 'Tant qu’aucune photo n’est choisie, le cadre reste vide avec son texte.' ),
				),
			);
		}

		$sections['livrables'] = array(
			'label'  => 'Livrables',
			'fields' => array(
				$slug . '_livr_eyebrow' => $f( 'text', 'Sur-titre', $slug . '_livr_eyebrow' ),
				$slug . '_livr_titre'   => $f( 'inline', 'Titre', $slug . '_livr_titre' ),
			),
		);

		if ( 'agriculture' === $slug ) {
			// Liste fléchée, puis une grille de photos.
			$sections['livrables']['fields']['agriculture_livr_liste'] = $r(
				'Ce que reçoit le client',
				'agriculture_livr_liste',
				array( 'texte' => array( 'text', 'Ligne' ) )
			);
			$sections['livrables']['fields']['agriculture_livr_images'] = $r(
				'Photos',
				'agriculture_livr_images',
				array(
					'image'   => array( 'image', 'Photo' ),
					'legende' => array( 'text', 'Légende' ),
					'cadre'   => array( 'text', 'Texte du cadre vide' ),
				),
				'Tant qu’aucune photo n’est choisie, le cadre reste vide avec son texte.'
			);
		} else {
			// Un paragraphe, puis des paires « format → détail » sur deux colonnes.
			$sections['livrables']['fields'][ $slug . '_livr_texte' ] = $f( 'textarea', 'Paragraphe', $slug . '_livr_texte' );
			$sections['livrables']['fields'][ $slug . '_livr_formats' ] = $r(
				'Formats livrés',
				$slug . '_livr_formats',
				array(
					'titre' => array( 'text', 'Intitulé' ),
					'texte' => array( 'text', 'Détail' ),
				)
			);
		}

		if ( 'scan3d' === $slug ) {
			$sections['secteurs'] = array(
				'label'  => 'Pour qui',
				'fields' => array(
					'scan3d_secteurs_eyebrow' => $f( 'text', 'Sur-titre', 'scan3d_secteurs_eyebrow' ),
					'scan3d_secteurs'         => $r( 'Secteurs', 'scan3d_secteurs', array(
						'libelle' => array( 'text', 'Secteur' ),
					) ),
				),
			);
		} else {
			$sections['deroule'] = array(
				'label'  => 'Déroulé d’une mission',
				'fields' => array(
					$slug . '_der_eyebrow' => $f( 'text', 'Sur-titre', $slug . '_der_eyebrow' ),
					$slug . '_der_titre'   => $f( 'inline', 'Titre', $slug . '_der_titre' ),
					$slug . '_der_etapes'  => $r( 'Étapes', $slug . '_der_etapes', array(
						'titre' => array( 'text', 'Titre' ),
						'texte' => array( 'textarea', 'Texte' ),
					), 'Numérotées automatiquement en chiffres romains.' ),
				),
			);
		}

		$sections['faq'] = array(
			'label'  => 'Questions fréquentes',
			'fields' => array(
				$slug . '_faq_eyebrow' => $f( 'text', 'Sur-titre', $slug . '_faq_eyebrow' ),
				$slug . '_faq_titre'   => $f( 'inline', 'Titre', $slug . '_faq_titre' ),
				$slug . '_faq_texte'   => $f( 'textarea', 'Paragraphe', $slug . '_faq_texte' ),
				$slug . '_faq_liste'   => $r( 'Questions', $slug . '_faq_liste', array(
					'question' => array( 'text', 'Question' ),
					'reponse'  => array( 'textarea', 'Réponse' ),
				) ),
			),
		);

		$sections['cta'] = array(
			'label'  => 'Appel à l’action',
			'fields' => array(
				$slug . '_cta_titre'  => $f( 'inline', 'Titre', $slug . '_cta_titre' ),
				$slug . '_cta_texte'  => $f( 'textarea', 'Paragraphe', $slug . '_cta_texte' ),
				$slug . '_cta_presta' => $r( 'Choix du menu « Prestation »', $slug . '_cta_presta', array(
					'libelle' => array( 'text', 'Intitulé' ),
				) ),
				$slug . '_cta_select'  => $f( 'text', 'Libellé du menu déroulant', $slug . '_cta_select' ),
				$slug . '_cta_champs'  => $r( 'Champs courts du formulaire', $slug . '_cta_champs', array(
					'libelle' => array( 'text', 'Intitulé' ),
					'exemple' => array( 'text', 'Exemple affiché' ),
					'type'    => array( 'text', 'Type : text, tel ou email' ),
				), 'Le champ « Nom » et le grand champ du bas sont toujours présents. Il faut au moins un champ de type tel ou email, sans quoi une demande resterait sans réponse possible.' ),
				$slug . '_cta_champ'   => $f( 'text', 'Libellé du grand champ', $slug . '_cta_champ' ),
				$slug . '_cta_exemple' => $f( 'text', 'Exemple affiché dans le grand champ', $slug . '_cta_exemple' ),
			),
		);

		$schema[ $slug ] = array(
			'label'    => $titre,
			'intro'    => 'La page de service « ' . $titre . ' ».',
			'sections' => $sections,
		);
	}

	return $schema;
}

/**
 * Tous les champs à plat : identifiant => définition, avec son onglet.
 *
 * @return array<string,array>
 */
function vgn_schema_flat() {
	static $flat = null;
	if ( null !== $flat ) {
		return $flat;
	}
	$flat = array();
	foreach ( vgn_schema() as $tab_id => $tab ) {
		foreach ( $tab['sections'] as $section ) {
			foreach ( $section['fields'] as $id => $def ) {
				$def['tab']  = $tab_id;
				$flat[ $id ] = $def;
			}
		}
	}
	return $flat;
}
