<?php
/**
 * Formulaire de devis.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple affichage du résultat.
$vgn_res = isset( $_GET['devis'] ) ? sanitize_key( wp_unslash( $_GET['devis'] ) ) : '';

$vgn_messages = array(
	'ok'        => array( 'accent', vgn_raw( 'home_contact_merci' ) ),
	'incomplet' => array( 'warm', 'Merci d’indiquer au moins votre nom et une adresse e-mail valide.' ),
	'trop'      => array( 'warm', 'Trop de demandes envoyées depuis cet appareil. Réessayez dans une heure, ou appelez-nous.' ),
	'erreur'    => array( 'warm', 'L’envoi n’a pas abouti. Réessayez, ou contactez-nous par téléphone.' ),
);
?>
<form class="lg:col-span-6 lg:col-start-7 rv rv-d1" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
  <input type="hidden" name="action" value="vgn_devis">
  <?php wp_nonce_field( 'vgn_devis', 'vgn_devis_nonce' ); ?>
  <p style="position:absolute;left:-9999px" aria-hidden="true">
    <label>Ne remplissez pas ce champ <input type="text" name="vgn_site" tabindex="-1" autocomplete="off"></label>
  </p>

  <div class="grid sm:grid-cols-2 gap-x-8 gap-y-10">
    <label class="block"><span class="label" style="font-size:9.5px">Nom</span><input name="vgn_nom" class="fld mt-1" placeholder="Votre nom" required></label>
    <label class="block"><span class="label" style="font-size:9.5px">Email</span><input type="email" name="vgn_email" class="fld mt-1" placeholder="vous@exemple.re" required></label>
    <label class="block"><span class="label" style="font-size:9.5px">Type de mission</span>
      <select name="vgn_type" class="fld mt-1">
        <?php foreach ( vgn_devis_types() as $vgn_type ) : ?>
<option><?php echo esc_html( $vgn_type ); ?></option><?php endforeach; ?>

      </select>
    </label>
    <label class="block"><span class="label" style="font-size:9.5px">Lieu</span><input name="vgn_lieu" class="fld mt-1" placeholder="Saint-Paul, Le Tampon…"></label>
    <label class="block sm:col-span-2"><span class="label" style="font-size:9.5px">Votre projet</span><textarea name="vgn_projet" class="fld mt-1" rows="4" placeholder="L'intention, la surface, les délais…"></textarea></label>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-6 mt-12">
    <span class="label" style="font-size:9.5px;color:var(--ink-3)"><?php vgn_the( 'home_contact_note' ); ?></span>
    <button type="submit" class="pill pill-solid"><?php vgn_the( 'home_contact_bouton' ); ?></button>
  </div>
<?php if ( isset( $vgn_messages[ $vgn_res ] ) ) : ?>
  <p id="sent" class="label mt-6" style="color:var(--<?php echo 'accent' === $vgn_messages[ $vgn_res ][0] ? 'accent' : 'accent-warm'; ?>)" role="status"><?php echo esc_html( $vgn_messages[ $vgn_res ][1] ); ?></p>
<?php endif; ?>
</form>
