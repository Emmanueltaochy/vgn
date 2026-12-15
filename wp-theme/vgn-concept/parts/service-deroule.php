<?php
/**
 * Section « Déroulé d'une mission » d'une page de service.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_slug;
$s      = $vgn_slug;
$etapes = vgn_rows( $s . '_der_etapes' );
if ( ! $etapes ) {
	return;
}

// Quatre étapes tiennent sur une ligne ; au-delà on passe à cinq colonnes.
$cinq = count( $etapes ) >= 5;
$cols = $cinq ? 'md:grid-cols-5' : 'md:grid-cols-4';
$h3   = $cinq ? 'text-[23px]' : 'text-[25px]';
$pp   = $cinq ? 'text-[13.5px]' : 'text-[14px]';
?>
<!-- ═══ DÉROULÉ ═══ -->
<section class="on-blue">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
    <div class="pb-14 rv">
      <span class="bar mb-8"></span>
      <div class="label mb-6"><?php vgn_the( $s . '_der_eyebrow' ); ?></div>
      <h2 class="serif text-[34px] lg:text-[50px] leading-[1.02] max-w-[720px]" style="color:var(--ink)"><?php vgn_the( $s . '_der_titre' ); ?></h2>
    </div>
    <div class="grid <?php echo esc_attr( $cols ); ?> gap-x-8 gap-y-12">
<?php foreach ( $etapes as $i => $row ) : ?>
      <div class="rv<?php echo $i > 0 ? ' rv-d' . (int) min( $i, 3 ) : ''; ?> border-t pt-7" style="border-color:var(--rule)">
        <div class="num mb-5" style="color:#141c3a"><?php echo esc_html( vgn_romain( $i + 1 ) ); ?></div>
        <h3 class="serif <?php echo esc_attr( $h3 ); ?> leading-tight" style="color:var(--ink)"><?php echo $row['titre']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></h3>
        <p class="mt-3.5 <?php echo esc_attr( $pp ); ?> leading-relaxed" style="color:var(--ink-2)"><?php echo $row['texte']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></p>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>
