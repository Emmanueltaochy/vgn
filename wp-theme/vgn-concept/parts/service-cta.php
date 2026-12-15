<?php
/**
 * Section « Devis » d'une page de service.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_slug, $vgn_form;
$s        = $vgn_slug;
$vgn_form = $s;
?>
<!-- ═══ CTA / DEVIS ═══ -->
<section id="devis" class="border-t" style="border-color:var(--rule)">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
    <div class="grid lg:grid-cols-12 gap-14 lg:gap-8">
      <div class="lg:col-span-5 rv">
        <span class="bar mb-8"></span>
        <h2 class="serif text-[40px] lg:text-[64px] leading-[.98]"><?php vgn_the( $s . '_cta_titre' ); ?></h2>
        <p class="mt-8 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:36ch">
          <?php vgn_the( $s . '_cta_texte' ); ?>
        </p>
        <div class="mt-11 flex flex-col gap-6">
          <a href="tel:<?php echo esc_attr( vgn_raw( 'tel' ) ); ?>" class="serif text-[28px] lg:text-[36px] leading-none ul"><?php vgn_the( 'tel_affiche' ); ?></a>
          <a href="<?php echo esc_url( vgn_raw( 'whatsapp' ) ); ?>" class="label ul" style="color:var(--accent)"><?php vgn_the( 'home_contact_wa' ); ?></a>
          <a href="mailto:<?php echo esc_attr( vgn_raw( 'email' ) ); ?>" class="label ul"><?php vgn_the( 'email' ); ?></a>
        </div>
      </div>
      <?php get_template_part( 'parts/formulaire' ); ?>
    </div>
  </div>
</section>
