<?php
/**
 * Stockage, nettoyage et lecture des champs.
 *
 * Un enregistrement WordPress par onglet (vgn_global, vgn_home, …), contenant
 * un tableau. Le nettoyage est piloté par le type déclaré dans le schéma :
 * un champ ne peut donc pas être enregistré sans avoir été nettoyé, et
 * ajouter un champ n'oblige pas à penser à sa sécurité.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

/** Préfixe des enregistrements en base. */
const VGN_PREFIX = 'vgn_';

/**
 * Marquage autorisé dans les champs « inline » : mise en forme légère
 * uniquement, aucun attribut pouvant porter du script.
 *
 * @return array<string,array<string,bool>>
 */
function vgn_inline_tags() {
	return array(
		'br'     => array(),
		'em'     => array( 'class' => true ),
		'strong' => array( 'class' => true ),
		'i'      => array(),
		'b'      => array(),
		'span'   => array( 'class' => true ),
	);
}

/**
 * Nettoie une valeur selon son type. Tout type inconnu retombe sur le
 * traitement le plus strict, de sorte qu'une faute de frappe dans le schéma
 * ne puisse jamais ouvrir une brèche.
 *
 * @param mixed  $value Valeur brute issue du formulaire.
 * @param string $type  Type déclaré.
 * @return mixed
 */
function vgn_sanitize_value( $value, $type ) {
	switch ( $type ) {
		case 'textarea':
			return sanitize_textarea_field( (string) $value );

		case 'inline':
			return wp_kses( (string) $value, vgn_inline_tags() );

		case 'richtext':
			return wp_kses_post( (string) $value );

		case 'image':
			$id = absint( $value );
			// On n'accepte que l'identifiant d'un fichier réellement présent.
			return ( $id && 'attachment' === get_post_type( $id ) ) ? $id : 0;

		case 'youtube':
		case 'url':
			$url = esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) );
			return $url ? $url : '';

		case 'tel':
			// Chiffres, espaces et + uniquement.
			return trim( preg_replace( '/[^0-9+ ]/', '', (string) $value ) );

		case 'text':
		default:
			return sanitize_text_field( (string) $value );
	}
}

/** Nombre maximal de lignes acceptées dans une liste répétable. */
const VGN_MAX_ROWS = 40;

/**
 * Nettoie une liste répétable : chaque ligne, puis chaque sous-champ, selon
 * le type déclaré. Les sous-champs non déclarés sont écartés, les lignes
 * entièrement vides aussi, et le nombre de lignes est plafonné.
 *
 * @param mixed $value Lignes soumises.
 * @param array $sub   Sous-champs déclarés : clé => array( type, libellé ).
 * @return array
 */
function vgn_sanitize_rows( $value, $sub ) {
	if ( ! is_array( $value ) ) {
		return array();
	}

	$out = array();
	foreach ( $value as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$clean = array();
		$vide  = true;
		foreach ( $sub as $key => $def ) {
			$brut           = isset( $row[ $key ] ) ? $row[ $key ] : '';
			$clean[ $key ]  = vgn_sanitize_value( $brut, $def[0] );
			if ( '' !== $clean[ $key ] && 0 !== $clean[ $key ] ) {
				$vide = false;
			}
		}
		if ( ! $vide ) {
			$out[] = $clean;
		}
		if ( count( $out ) >= VGN_MAX_ROWS ) {
			break;
		}
	}
	return $out;
}

/**
 * Nettoie l'ensemble d'un onglet. Un champ absent du schéma est ignoré :
 * rien d'autre que les champs déclarés n'entre en base.
 *
 * @param mixed  $input  Données soumises.
 * @param string $tab_id Onglet concerné.
 * @return array
 */
function vgn_sanitize_tab( $input, $tab_id ) {
	$schema = vgn_schema();
	$out    = array();

	if ( ! isset( $schema[ $tab_id ] ) || ! is_array( $input ) ) {
		return $out;
	}

	foreach ( $schema[ $tab_id ]['sections'] as $section ) {
		foreach ( $section['fields'] as $id => $def ) {
			if ( ! array_key_exists( $id, $input ) ) {
				continue;
			}
			$out[ $id ] = 'repeater' === $def['type']
				? vgn_sanitize_rows( $input[ $id ], $def['sub'] )
				: vgn_sanitize_value( $input[ $id ], $def['type'] );
		}
	}

	return $out;
}

/**
 * Déclare un enregistrement par onglet auprès de l'API Réglages, qui prend en
 * charge le jeton de sécurité, la vérification des droits et l'enregistrement.
 */
function vgn_register_settings() {
	foreach ( array_keys( vgn_schema() ) as $tab_id ) {
		register_setting(
			VGN_PREFIX . $tab_id . '_group',
			VGN_PREFIX . $tab_id,
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ) use ( $tab_id ) {
					return vgn_sanitize_tab( $input, $tab_id );
				},
				'default'           => array(),
			)
		);
	}
}
add_action( 'admin_init', 'vgn_register_settings' );

/**
 * Valeur brute d'un champ, ou sa valeur par défaut s'il n'a jamais été
 * enregistré ou s'il a été vidé.
 *
 * @param string $id Identifiant du champ.
 * @return mixed
 */
function vgn_raw( $id ) {
	$flat = vgn_schema_flat();
	if ( ! isset( $flat[ $id ] ) ) {
		return '';
	}
	$def    = $flat[ $id ];
	$values = get_option( VGN_PREFIX . $def['tab'], array() );

	if ( is_array( $values ) && isset( $values[ $id ] ) ) {
		$v = $values[ $id ];
		$renseigne = is_array( $v ) ? ( array() !== $v ) : ( '' !== $v && 0 !== $v );
		if ( $renseigne ) {
			return $v;
		}
	}
	return $def['default'];
}

/**
 * Valeur d'un champ, échappée pour un affichage direct dans une page.
 * C'est la fonction à utiliser dans les gabarits.
 *
 * @param string $id Identifiant du champ.
 * @return string
 */
function vgn_field( $id ) {
	$flat = vgn_schema_flat();
	if ( ! isset( $flat[ $id ] ) ) {
		return '';
	}
	$value = vgn_raw( $id );

	switch ( $flat[ $id ]['type'] ) {
		case 'inline':
			return wp_kses( (string) $value, vgn_inline_tags() );
		case 'richtext':
			return wp_kses_post( wpautop( (string) $value ) );
		case 'url':
		case 'youtube':
			return esc_url( (string) $value );
		case 'image':
			return absint( $value );
		case 'repeater':
			return ''; // Les listes se lisent avec vgn_rows().
		default:
			return esc_html( (string) $value );
	}
}

/** Affiche un champ. */
function vgn_the( $id ) {
	echo vgn_field( $id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé selon le type.
}

/**
 * Extrait l'identifiant d'une vidéo depuis une URL YouTube.
 * Gère watch?v=, youtu.be/, /embed/ et /shorts/.
 *
 * @param string $url URL saisie par l'utilisateur.
 * @return string Identifiant à 11 caractères, ou chaîne vide.
 */
function vgn_youtube_id( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}

	// Déjà un identifiant nu.
	if ( preg_match( '~^[A-Za-z0-9_-]{11}$~', $url ) ) {
		return $url;
	}

	$patterns = array(
		'~[?&]v=([A-Za-z0-9_-]{11})~',
		'~youtu\.be/([A-Za-z0-9_-]{11})~',
		'~/embed/([A-Za-z0-9_-]{11})~',
		'~/shorts/([A-Za-z0-9_-]{11})~',
		'~/live/([A-Za-z0-9_-]{11})~',
	);
	foreach ( $patterns as $p ) {
		if ( preg_match( $p, $url, $m ) ) {
			return $m[1];
		}
	}
	return '';
}

/** Identifiant de la vidéo d'un champ youtube. */
function vgn_video_id( $id ) {
	return vgn_youtube_id( vgn_raw( $id ) );
}

/**
 * Vignette YouTube d'un champ vidéo, utilisée comme image de fond.
 *
 * @param string $id      Identifiant du champ.
 * @param string $quality maxresdefault ou hqdefault.
 * @return string
 */
function vgn_video_poster( $id, $quality = 'maxresdefault' ) {
	$vid = vgn_video_id( $id );
	return $vid ? 'https://i.ytimg.com/vi/' . $vid . '/' . $quality . '.jpg' : '';
}

/**
 * URL d'une image de la médiathèque, avec repli sur un fichier du thème
 * tant que le client n'a rien choisi.
 *
 * @param string $id       Identifiant du champ.
 * @param string $size     Taille WordPress.
 * @param string $fallback Chemin relatif dans le thème.
 * @return string
 */
function vgn_image_url( $id, $size = 'full', $fallback = '' ) {
	$att = absint( vgn_raw( $id ) );
	if ( $att ) {
		$src = wp_get_attachment_image_src( $att, $size );
		if ( $src ) {
			return $src[0];
		}
	}
	return $fallback ? get_theme_file_uri( $fallback ) : '';
}

/**
 * Instant de départ d'une vidéo, lu dans l'URL (?t=18, &start=18).
 *
 * C'est ce que YouTube ajoute avec « Copier le lien à partir de 0:18 » :
 * le client n'a rien de plus à saisir.
 *
 * @param string $id Identifiant du champ.
 * @return int Secondes, 0 si absent.
 */
function vgn_video_start( $id ) {
	return vgn_timecode( (string) vgn_raw( $id ) );
}

/**
 * Seconde de départ lue dans une adresse YouTube.
 *
 * Accepte t=25, t=25s, t=1m05s, t=1h2m3s et start=25, après ? & ou #.
 *
 * @param string $url Adresse de la vidéo.
 * @return int Secondes, 0 si l'adresse n'en précise pas.
 */
function vgn_timecode( $url ) {
	if ( ! preg_match( '~[?&#](?:t|start)=([0-9hms]+)~i', $url, $m ) ) {
		return 0;
	}
	$valeur = strtolower( $m[1] );
	if ( ctype_digit( $valeur ) ) {
		return (int) $valeur;
	}
	if ( ! preg_match( '~^(?:(\d+)h)?(?:(\d+)m)?(?:(\d+)s?)?$~', $valeur, $p ) ) {
		return 0;
	}
	return (int) ( $p[1] ?? 0 ) * 3600 + (int) ( $p[2] ?? 0 ) * 60 + (int) ( $p[3] ?? 0 );
}

/**
 * Lignes non vides d'un champ multiligne (mots-clés, mentions).
 *
 * @param string $id Identifiant du champ.
 * @return string[]
 */
function vgn_lines( $id ) {
	$lines = preg_split( '/\R/', (string) vgn_raw( $id ) );
	return array_values( array_filter( array_map( 'trim', (array) $lines ), 'strlen' ) );
}

/**
 * Affiche une suite de <span> à partir d'un champ multiligne.
 *
 * @param string $id Identifiant du champ.
 */
function vgn_the_tags( $id ) {
	foreach ( vgn_lines( $id ) as $line ) {
		echo '<span>' . esc_html( $line ) . '</span>';
	}
}

/**
 * Attributs data-yt d'une tuile cliquable, prêts à poser dans le HTML.
 *
 * @param string $id Identifiant du champ vidéo.
 * @return string
 */
function vgn_yt_attrs( $id ) {
	$vid = vgn_video_id( $id );
	if ( ! $vid ) {
		return '';
	}
	$out   = ' data-yt="' . esc_attr( $vid ) . '"';
	$start = vgn_video_start( $id );
	if ( $start ) {
		$out .= ' data-yt-start="' . esc_attr( (string) $start ) . '"';
	}
	return $out;
}

/**
 * Lignes d'une liste répétable, chaque valeur déjà échappée selon son type.
 *
 * @param string $id Identifiant du champ.
 * @return array<int,array<string,string|int>>
 */
function vgn_rows( $id ) {
	$flat = vgn_schema_flat();
	if ( ! isset( $flat[ $id ] ) || 'repeater' !== $flat[ $id ]['type'] ) {
		return array();
	}

	$rows = vgn_raw( $id );
	if ( ! is_array( $rows ) ) {
		return array();
	}

	$sub = $flat[ $id ]['sub'];
	$out = array();
	foreach ( $rows as $row ) {
		$clean = array();
		foreach ( $sub as $key => $def ) {
			$brut = isset( $row[ $key ] ) ? $row[ $key ] : '';
			switch ( $def[0] ) {
				case 'inline':
					$clean[ $key ] = wp_kses( (string) $brut, vgn_inline_tags() );
					break;
				case 'richtext':
					$clean[ $key ] = wp_kses_post( (string) $brut );
					break;
				case 'image':
					$clean[ $key ] = absint( $brut );
					break;
				case 'url':
				case 'youtube':
					$clean[ $key ] = esc_url( (string) $brut );
					break;
				default:
					$clean[ $key ] = esc_html( (string) $brut );
			}
		}
		$out[] = $clean;
	}
	return $out;
}

/**
 * Lignes d'une liste, valeurs brutes (non échappées) — pour construire un
 * attribut ou passer une valeur à une autre fonction qui échappera.
 *
 * @param string $id Identifiant du champ.
 * @return array<int,array<string,mixed>>
 */
function vgn_rows_raw( $id ) {
	$rows = vgn_raw( $id );
	return is_array( $rows ) ? $rows : array();
}
