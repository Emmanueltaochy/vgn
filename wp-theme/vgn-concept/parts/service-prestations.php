<?php
/**
 * Section « Prestations » d'une page de service.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_slug, $vgn_presta_clair, $vgn_presta_max;
$s     = $vgn_slug;
$liste = vgn_rows( $s . '_presta_liste' );

// La page 3D pose cette section sur le fond clair : les textes y passent
// en sombre, et les numéros perdent le jaune.
$fond  = $vgn_presta_clair ? 'on-blue' : 'on-navy';
$max   = $vgn_presta_max ? $vgn_presta_max : '720px';
$c_h2  = $vgn_presta_clair ? ' style="color:var(--ink)"' : '';
$c_num = $vgn_presta_clair ? ' style="color:#141c3a"' : '';
?>
<!-- ═══ PRESTATIONS ═══ -->
<section id="prestations" class="<?php echo esc_attr( $fond ); ?>">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
    <div class="pb-14 rv">
      <span class="bar mb-8"></span>
      <div class="label mb-6"><?php vgn_the( $s . '_presta_eyebrow' ); ?></div>
      <h2 class="serif text-[34px] lg:text-[52px] leading-[1.02] max-w-[<?php echo esc_attr( $max ); ?>]"<?php echo $c_h2; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- littéral. ?>><?php vgn_the( $s . '_presta_titre' ); ?></h2>
    </div>

    <div class="grid md:grid-cols-2 gap-x-14 gap-y-12">
<?php foreach ( $liste as $i => $row ) : ?>
      <article class="rv<?php echo 1 === $i % 2 ? ' rv-d1' : ''; ?> border-t pt-8" style="border-color:var(--rule)">
        <div class="num mb-5"<?php echo $c_num; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- littéral. ?>><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div>
        <h3 class="serif text-[28px] leading-tight"<?php echo $c_h2; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- littéral. ?>><?php echo $row['titre']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></h3>
        <p class="mt-4 text-[14.5px] leading-relaxed" style="color:var(--ink-2)">
          <?php echo $row['texte']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?>
        </p>
<?php
	$chips = array_filter( array_map( 'trim', explode( ',', (string) $row['chips'] ) ), 'strlen' );
	if ( $chips ) :
	?>
        <div class="flex flex-wrap gap-2.5 mt-6">
          <?php foreach ( $chips as $chip ) : ?>
<span class="chip"><?php echo $chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></span><?php endforeach; ?>

        </div>
<?php endif; ?>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
