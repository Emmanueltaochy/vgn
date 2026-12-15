<?php
/**
 * Back-office « VGN Concept » : une entrée dédiée dans le menu de WordPress,
 * avec un onglet par page du site.
 *
 * Le formulaire est posté à options.php, qui se charge lui-même du jeton de
 * sécurité, de la vérification des droits et de l'appel aux fonctions de
 * nettoyage déclarées dans inc/options.php.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

const VGN_ADMIN_SLUG = 'vgn-concept';
const VGN_CAPABILITY = 'manage_options';

/** Entrée de menu dédiée. */
function vgn_admin_menu() {
	add_menu_page(
		'Contenu du site VGN',
		'VGN Concept',
		VGN_CAPABILITY,
		VGN_ADMIN_SLUG,
		'vgn_admin_page',
		'dashicons-airplane',
		3
	);
}
add_action( 'admin_menu', 'vgn_admin_menu' );

/** Onglet courant, toujours ramené à un onglet existant. */
function vgn_current_tab() {
	$tabs = array_keys( vgn_schema() );
	// Lecture seule pour choisir un onglet : aucune action n'en découle.
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return in_array( $tab, $tabs, true ) ? $tab : $tabs[0];
}

/** Feuille de style et script du back-office, sur cette page seulement. */
function vgn_admin_assets( $hook ) {
	if ( 'toplevel_page_' . VGN_ADMIN_SLUG !== $hook ) {
		return;
	}
	wp_enqueue_media(); // Sélecteur de la médiathèque.
	wp_enqueue_style( 'vgn-admin', get_theme_file_uri( 'assets/admin.css' ), array(), '1.0.0' );
	wp_enqueue_script( 'vgn-admin', get_theme_file_uri( 'assets/admin.js' ), array( 'jquery' ), '1.0.0', true );
	wp_localize_script(
		'vgn-admin',
		'vgnAdmin',
		array(
			'choisir'    => __( 'Choisir une image', 'vgn' ),
			'utiliser'   => __( 'Utiliser cette image', 'vgn' ),
			'placeholder' => get_theme_file_uri( 'assets/placeholder.svg' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'vgn_admin_assets' );

/**
 * Rendu d'un champ.
 *
 * @param string $id      Identifiant.
 * @param array  $def     Définition issue du schéma.
 * @param string $tab_id  Onglet.
 */
function vgn_render_field( $id, $def, $tab_id ) {
	$name  = VGN_PREFIX . $tab_id . '[' . $id . ']';
	$value = vgn_raw( $id );
	$help  = $def['help'];

	echo '<div class="vgn-field vgn-field--' . esc_attr( $def['type'] ) . '">';
	echo '<label class="vgn-label" for="' . esc_attr( $id ) . '">' . esc_html( $def['label'] ) . '</label>';

	switch ( $def['type'] ) {

		case 'textarea':
			printf(
				'<textarea id="%s" name="%s" rows="3" class="large-text">%s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( $value )
			);
			break;

		case 'inline':
			printf(
				'<textarea id="%s" name="%s" rows="3" class="large-text code">%s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( $value )
			);
			break;

		case 'richtext':
			wp_editor(
				$value,
				$id,
				array(
					'textarea_name' => $name,
					'textarea_rows' => 6,
					'media_buttons' => false,
					'teeny'         => true,
					'quicktags'     => false,
				)
			);
			break;

		case 'image':
			vgn_media_control( $name, $value, $id );
			break;

		case 'youtube':
			printf(
				'<input type="url" id="%s" name="%s" value="%s" class="large-text" placeholder="https://www.youtube.com/watch?v=…" inputmode="url">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			$vid = vgn_youtube_id( $value );
			if ( $vid ) {
				echo '<p class="vgn-youtube-ok">Vidéo reconnue : <code>' . esc_html( $vid ) . '</code></p>';
			} elseif ( '' !== $value ) {
				echo '<p class="vgn-youtube-ko">Cette adresse n’est pas reconnue comme une vidéo YouTube.</p>';
			}
			break;

		case 'repeater':
			vgn_render_repeater( $id, $def, $name, is_array( $value ) ? $value : array() );
			break;

		case 'url':
			printf(
				'<input type="url" id="%s" name="%s" value="%s" class="large-text" inputmode="url">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		case 'tel':
			printf(
				'<input type="tel" id="%s" name="%s" value="%s" class="regular-text" inputmode="tel">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		default:
			printf(
				'<input type="text" id="%s" name="%s" value="%s" class="large-text">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
	}

	if ( $help ) {
		// Les aides sont écrites par nous dans le schéma, pas par un utilisateur.
		echo '<p class="vgn-help">' . wp_kses( $help, array( 'code' => array(), 'em' => array(), 'strong' => array() ) ) . '</p>';
	}
	echo '</div>';
}

/** La page du back-office. */
function vgn_admin_page() {
	if ( ! current_user_can( VGN_CAPABILITY ) ) {
		wp_die( esc_html__( 'Accès refusé.', 'vgn' ) );
	}

	$schema  = vgn_schema();
	$current = vgn_current_tab();
	$tab     = $schema[ $current ];

	// options.php redirige ici avec settings-updated après un enregistrement.
	// Sur une page de menu propre, c'est à nous d'afficher la confirmation.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple affichage.
	if ( isset( $_GET['settings-updated'] ) ) {
		add_settings_error(
			'vgn_messages',
			'vgn_enregistre',
			'Modifications enregistrées. Elles sont visibles immédiatement sur le site.',
			'success'
		);
	}
	settings_errors( 'vgn_messages' );
	?>
	<div class="wrap vgn-wrap">
		<h1>Contenu du site VGN Concept</h1>

		<nav class="nav-tab-wrapper vgn-tabs">
			<?php foreach ( $schema as $id => $t ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . VGN_ADMIN_SLUG . '&tab=' . $id ) ); ?>"
				   class="nav-tab<?php echo $id === $current ? ' nav-tab-active' : ''; ?>">
					<?php echo esc_html( $t['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<?php if ( ! empty( $tab['intro'] ) ) : ?>
			<p class="vgn-intro"><?php echo esc_html( $tab['intro'] ); ?></p>
		<?php endif; ?>

		<form method="post" action="options.php" class="vgn-form">
			<?php settings_fields( VGN_PREFIX . $current . '_group' ); ?>

			<?php foreach ( $tab['sections'] as $section ) : ?>
				<div class="vgn-section">
					<h2><?php echo esc_html( $section['label'] ); ?></h2>
					<?php if ( ! empty( $section['intro'] ) ) : ?>
						<p class="vgn-section-intro"><?php echo esc_html( $section['intro'] ); ?></p>
					<?php endif; ?>
					<?php foreach ( $section['fields'] as $id => $def ) : ?>
						<?php vgn_render_field( $id, $def, $current ); ?>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>

			<?php submit_button( 'Enregistrer les modifications' ); ?>
		</form>

		<p class="vgn-note">
			Un champ laissé vide reprend automatiquement le texte d’origine du site.
		</p>
	</div>
	<?php
}

/**
 * Une ligne de liste répétable.
 *
 * L'indice __i__ sert de gabarit : le JavaScript en fait une copie et
 * remplace le marqueur par le numéro réel au moment d'ajouter une ligne.
 *
 * @param array        $sub  Sous-champs déclarés.
 * @param string       $name Nom du champ parent.
 * @param int|string   $i    Indice de la ligne, ou « __i__ ».
 * @param array        $row  Valeurs de la ligne.
 */
function vgn_render_row( $sub, $name, $i, $row = array() ) {
	echo '<div class="vgn-row">';
	echo '<div class="vgn-row__poignee"><span class="vgn-row__num"></span></div>';
	echo '<div class="vgn-row__champs">';

	foreach ( $sub as $key => $def ) {
		list( $type, $label ) = $def;
		$champ = $name . '[' . $i . '][' . $key . ']';
		$val   = isset( $row[ $key ] ) ? $row[ $key ] : '';

		echo '<label class="vgn-row__champ vgn-row__champ--' . esc_attr( $type ) . '">';
		echo '<span>' . esc_html( $label ) . '</span>';

		if ( 'image' === $type ) {
			vgn_media_control( $champ, $val );
		} elseif ( 'textarea' === $type ) {
			printf( '<textarea name="%s" rows="3">%s</textarea>', esc_attr( $champ ), esc_textarea( $val ) );
		} elseif ( 'inline' === $type ) {
			printf( '<textarea name="%s" rows="2" class="code">%s</textarea>', esc_attr( $champ ), esc_textarea( $val ) );
		} elseif ( 'url' === $type || 'youtube' === $type ) {
			printf( '<input type="url" name="%s" value="%s">', esc_attr( $champ ), esc_attr( $val ) );
		} else {
			printf( '<input type="text" name="%s" value="%s">', esc_attr( $champ ), esc_attr( $val ) );
		}

		echo '</label>';
	}

	echo '</div>';
	echo '<div class="vgn-row__actions">';
	echo '<button type="button" class="button-link vgn-row__haut" title="Monter" aria-label="Monter">↑</button>';
	echo '<button type="button" class="button-link vgn-row__bas" title="Descendre" aria-label="Descendre">↓</button>';
	echo '<button type="button" class="button-link vgn-row__supprimer" title="Supprimer" aria-label="Supprimer">✕</button>';
	echo '</div>';
	echo '</div>';
}

/**
 * Liste répétable complète : les lignes enregistrées, le gabarit d'une
 * ligne vide, et le bouton d'ajout.
 *
 * @param string $id   Identifiant du champ.
 * @param array  $def  Définition du champ.
 * @param string $name Nom du champ.
 * @param array  $rows Lignes enregistrées.
 */
function vgn_render_repeater( $id, $def, $name, $rows ) {
	$sub = $def['sub'];

	echo '<div class="vgn-repeater" data-name="' . esc_attr( $name ) . '" data-max="' . esc_attr( (string) VGN_MAX_ROWS ) . '">';

	echo '<div class="vgn-repeater__lignes">';
	foreach ( array_values( $rows ) as $i => $row ) {
		vgn_render_row( $sub, $name, $i, is_array( $row ) ? $row : array() );
	}
	echo '</div>';

	// Gabarit, hors du formulaire envoyé : un <template> n'est pas soumis.
	echo '<template class="vgn-repeater__gabarit">';
	vgn_render_row( $sub, $name, '__i__' );
	echo '</template>';

	echo '<p class="vgn-repeater__pied">';
	echo '<button type="button" class="button vgn-repeater__ajouter">Ajouter une ligne</button> ';
	echo '<span class="vgn-repeater__compte"></span>';
	echo '</p>';
	echo '</div>';
}

/**
 * Sélecteur d'image : aperçu, identifiant caché, boutons.
 *
 * Utilisé par les champs « image » comme par les lignes de liste ; le
 * JavaScript s'y branche par délégation, une ligne ajoutée fonctionne donc
 * sans rien réinitialiser.
 *
 * @param string     $name  Nom du champ.
 * @param int|string $value Identifiant du fichier.
 * @param string     $id    Identifiant HTML, facultatif.
 */
function vgn_media_control( $name, $value, $id = '' ) {
	$att = absint( $value );
	$src = $att ? wp_get_attachment_image_url( $att, 'thumbnail' ) : '';

	echo '<div class="vgn-media">';
	echo '<div class="vgn-media__preview">';
	if ( $src ) {
		echo '<img src="' . esc_url( $src ) . '" alt="">';
	} else {
		echo '<span class="vgn-media__vide">Aucune image</span>';
	}
	echo '</div>';
	printf(
		'<input type="hidden"%s name="%s" value="%s">',
		$id ? ' id="' . esc_attr( $id ) . '"' : '', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé.
		esc_attr( $name ),
		esc_attr( (string) $att )
	);
	echo '<p class="vgn-media__actions">';
	echo '<button type="button" class="button vgn-media__choisir">Choisir une image</button> ';
	echo '<button type="button" class="button-link vgn-media__retirer"' . ( $att ? '' : ' hidden' ) . '>Retirer</button>';
	echo '</p>';
	echo '</div>';
}
