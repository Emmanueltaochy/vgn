<?php
/**
 * Formulaire de devis.
 *
 * Même traitement partout (inc/formulaire.php), mais les champs courts
 * changent d'une page à l'autre, comme sur la version statique :
 * l'accueil demande un e-mail, l'agriculture un téléphone et une commune,
 * la 3D une structure et un format de sortie, l'audiovisuel un téléphone
 * et une date.
 *
 * $vgn_form : 'home' ou l'identifiant d'un service.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_form;
$vgn_service = ( 'home' !== $vgn_form );

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple affichage du résultat.
$vgn_res = isset( $_GET['devis'] ) ? sanitize_key( wp_unslash( $_GET['devis'] ) ) : '';

$vgn_messages = array(
	'ok'        => array( true, vgn_raw( 'home_contact_merci' ) ),
	'incomplet' => array( false, 'Merci d’indiquer votre nom et un moyen de vous joindre.' ),
	'trop'      => array( false, 'Trop de demandes envoyées depuis cet appareil. Réessayez dans une heure, ou appelez-nous.' ),
	'erreur'    => array( false, 'L’envoi n’a pas abouti. Réessayez, ou contactez-nous par téléphone.' ),
);

if ( $vgn_service ) {
	$vgn_champs = vgn_rows_raw( $vgn_form . '_cta_champs' );
	$vgn_select = vgn_raw( $vgn_form . '_cta_select' );
	$vgn_choix  = wp_list_pluck( vgn_rows_raw( $vgn_form . '_cta_presta' ), 'libelle' );
	$vgn_grand  = vgn_raw( $vgn_form . '_cta_champ' );
	$vgn_exemple = vgn_raw( $vgn_form . '_cta_exemple' );
	$vgn_bouton = 'Envoyer';
} else {
	$vgn_champs = array(
		array( 'libelle' => 'Email', 'exemple' => 'vous@exemple.re', 'type' => 'email' ),
		array( 'libelle' => 'Lieu', 'exemple' => 'Saint-Paul, Le Tampon…', 'type' => 'text' ),
	);
	$vgn_select  = 'Type de mission';
	$vgn_choix   = array( 'Production audiovisuelle', 'Agriculture de précision', 'Relevé 3D / BIM', 'Immobilier', 'Événementiel', 'Autre' );
	$vgn_grand   = 'Votre projet';
	$vgn_exemple = 'L\'intention, la surface, les délais…';
	$vgn_bouton  = vgn_raw( 'home_contact_bouton' );
}

/**
 * Un champ court. Le nom envoyé dépend du type : un téléphone et un e-mail
 * ont leur place attitrée côté traitement, le reste part en complément.
 */
$vgn_champ = static function ( $c ) {
	$type    = isset( $c['type'] ) ? $c['type'] : 'text';
	$libelle = isset( $c['libelle'] ) ? $c['libelle'] : '';
	$exemple = isset( $c['exemple'] ) ? $c['exemple'] : '';

	if ( 'tel' === $type ) {
		$name = 'vgn_tel';
	} elseif ( 'email' === $type ) {
		$name = 'vgn_email';
	} else {
		$name = 'vgn_extra[' . $libelle . ']';
	}
	$requis = in_array( $type, array( 'tel', 'email' ), true ) ? ' required' : '';
	$input  = 'tel' === $type ? 'tel' : ( 'email' === $type ? 'email' : 'text' );

	printf(
		'<label class="block"><span class="label" style="font-size:9.5px">%s</span><input type="%s" name="%s" class="fld mt-1" placeholder="%s"%s></label>',
		esc_html( $libelle ),
		esc_attr( $input ),
		esc_attr( $name ),
		esc_attr( $exemple ),
		$requis // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- littéral.
	);
};
?>
<form class="lg:col-span-6 lg:col-start-7 rv rv-d1" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
  <input type="hidden" name="action" value="vgn_devis">
  <?php wp_nonce_field( 'vgn_devis', 'vgn_devis_nonce' ); ?>
  <p style="position:absolute;left:-9999px" aria-hidden="true">
    <label>Ne remplissez pas ce champ <input type="text" name="vgn_site" tabindex="-1" autocomplete="off"></label>
  </p>

  <div class="grid sm:grid-cols-2 gap-x-8 gap-y-10">
    <label class="block"><span class="label" style="font-size:9.5px">Nom</span><input name="vgn_nom" class="fld mt-1" placeholder="Votre nom" required></label>
<?php
// Le menu déroulant occupe la troisième case, comme sur la version statique.
if ( isset( $vgn_champs[0] ) ) {
	$vgn_champ( $vgn_champs[0] );
}
?>
    <label class="block"><span class="label" style="font-size:9.5px"><?php echo esc_html( $vgn_select ); ?></span>
      <select name="vgn_type" class="fld mt-1">
        <?php foreach ( $vgn_choix as $vgn_c ) : ?>
<option><?php echo esc_html( $vgn_c ); ?></option><?php endforeach; ?>

      </select>
    </label>
<?php
foreach ( array_slice( $vgn_champs, 1 ) as $vgn_c ) {
	$vgn_champ( $vgn_c );
}
?>
    <label class="block sm:col-span-2"><span class="label" style="font-size:9.5px"><?php echo esc_html( $vgn_grand ); ?></span><textarea name="vgn_projet" class="fld mt-1" rows="4" placeholder="<?php echo esc_attr( $vgn_exemple ); ?>"></textarea></label>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-6 mt-12">
    <span class="label" style="font-size:9.5px;color:var(--ink-3)"><?php vgn_the( 'home_contact_note' ); ?></span>
    <button type="submit" class="pill pill-solid"><?php echo esc_html( $vgn_bouton ); ?></button>
  </div>
<?php if ( isset( $vgn_messages[ $vgn_res ] ) ) : ?>
  <p id="sent" class="label mt-6" style="color:var(--<?php echo $vgn_messages[ $vgn_res ][0] ? 'accent' : 'accent-warm'; ?>)" role="status"><?php echo esc_html( $vgn_messages[ $vgn_res ][1] ); ?></p>
<?php endif; ?>
</form>
