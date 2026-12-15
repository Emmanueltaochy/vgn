<?php
/**
 * Section « Questions fréquentes » d'une page de service.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_slug, $vgn_faq_bordee;
$s     = $vgn_slug;
$liste = vgn_rows( $s . '_faq_liste' );
$texte = vgn_raw( $s . '_faq_texte' );

// Sur la page audiovisuel, la section porte un filet haut et le cadrage
// passe dans un conteneur intérieur.
?>
<!-- ═══ FAQ ═══ -->
<?php if ( $vgn_faq_bordee ) : ?>
<section class="border-t" style="border-color:var(--rule)">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
<?php else : ?>
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
<?php endif; ?>
  <div class="grid lg:grid-cols-12 gap-12 lg:gap-8">
    <div class="lg:col-span-4 rv">
      <div class="label mb-7"><?php vgn_the( $s . '_faq_eyebrow' ); ?></div>
      <h2 class="serif text-[32px] lg:text-[44px] leading-[1.04]"><?php vgn_the( $s . '_faq_titre' ); ?></h2>
<?php if ( '' !== $texte ) : ?>
      <p class="mt-7 text-[14.5px] leading-relaxed" style="color:var(--ink-2);max-width:34ch">
        <?php vgn_the( $s . '_faq_texte' ); ?>
      </p>
      <a href="tel:<?php echo esc_attr( vgn_raw( 'tel' ) ); ?>" class="serif text-[26px] mt-6 inline-block ul"><?php vgn_the( 'tel_affiche' ); ?></a>
<?php else : ?>
      <a href="tel:<?php echo esc_attr( vgn_raw( 'tel' ) ); ?>" class="serif text-[26px] mt-7 inline-block ul"><?php vgn_the( 'tel_affiche' ); ?></a>
<?php endif; ?>
    </div>
    <div class="lg:col-span-7 lg:col-start-6 rv rv-d1">
<?php foreach ( $liste as $row ) : ?>
      <details class="fq"><summary><span class="text-[16.5px]"><?php echo $row['question']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></span></summary>
        <div class="a"><?php echo $row['reponse']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div>
      </details>
<?php endforeach; ?>
    </div>
  </div>
<?php if ( $vgn_faq_bordee ) : ?>
  </div>
<?php endif; ?>
</section>
