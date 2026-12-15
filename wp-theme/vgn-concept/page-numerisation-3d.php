<?php
/**
 * Page de service — Numérisation 3D · Scan to BIM.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_ctx, $vgn_slug, $vgn_faq_bordee, $vgn_presta_clair, $vgn_presta_max;
$vgn_slug       = 'scan3d';
$vgn_faq_bordee = false;
$vgn_presta_clair = true;
$vgn_presta_max   = '760px';
$vgn_ctx        = array(
	'page'        => 'scan3d',
	'description' => vgn_raw( 'scan3d_hero_texte' ),
);
get_header();

get_template_part( 'parts/service-hero' );
?>

<!-- ═══ CHIFFRES CLÉS ═══ -->
<section class="on-navy">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-20 lg:py-24">
    <div class="grid sm:grid-cols-3 gap-x-10 gap-y-12">
<?php foreach ( vgn_rows( 'scan3d_chiffres' ) as $i => $row ) : ?>
      <div class="rv<?php echo $i ? ' rv-d' . (int) $i : ''; ?>">
        <div class="serif text-[56px] lg:text-[72px] leading-none"><?php echo $row['valeur']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div>
        <div class="rule my-5"></div>
        <div class="label"><?php echo $row['label']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══ INTRO ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="grid lg:grid-cols-12 gap-12 lg:gap-8">
    <div class="lg:col-span-6 rv">
      <div class="label mb-7"><?php vgn_the( 'scan3d_intro_eyebrow' ); ?></div>
      <h2 class="serif text-[32px] lg:text-[46px] leading-[1.04]"><?php vgn_the( 'scan3d_intro_titre' ); ?></h2>
      <p class="mt-8 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'scan3d_intro_p1' ) ); ?>
      </p>
      <p class="mt-5 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'scan3d_intro_p2' ) ); ?>
      </p>
<?php if ( '' !== vgn_raw( 'scan3d_intro_p3' ) ) : ?>
      <p class="mt-5 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'scan3d_intro_p3' ) ); ?>
      </p>
<?php endif; ?>
    </div>
    <div class="lg:col-span-5 lg:col-start-8 rv rv-d1 grid gap-4">
<?php foreach ( vgn_rows_raw( 'scan3d_intro_images' ) as $i => $row ) : ?>
      <div class="grp">
        <div class="frame aspect-[4/3] relative">
          <?php vgn_cadre_tile( $row, 10 + $i ); ?>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_template_part( 'parts/service-prestations' ); ?>

<!-- ═══ LIVRABLES ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="grid lg:grid-cols-12 gap-12 lg:gap-8">
    <div class="lg:col-span-5 rv">
      <div class="label mb-7"><?php vgn_the( 'scan3d_livr_eyebrow' ); ?></div>
      <h2 class="serif text-[32px] lg:text-[44px] leading-[1.04]"><?php vgn_the( 'scan3d_livr_titre' ); ?></h2>
      <p class="mt-7 text-[14.5px] leading-relaxed" style="color:var(--ink-2);max-width:40ch">
        <?php vgn_the( 'scan3d_livr_texte' ); ?>
      </p>
    </div>
    <div class="lg:col-span-6 lg:col-start-7 rv rv-d1">
      <div class="grid sm:grid-cols-2 gap-x-10 gap-y-8">
<?php foreach ( vgn_rows( 'scan3d_livr_formats' ) as $row ) : ?>
        <div class="spec"><div class="serif text-[24px]"><?php echo $row['titre']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div><p class="mt-2.5 text-[13.5px]" style="color:var(--ink-2)"><?php echo $row['texte']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></p></div>
<?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ═══ SECTEURS ═══ -->
<section class="border-t" style="border-color:var(--rule)">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-20 lg:py-24">
    <div class="label mb-10 rv"><?php vgn_the( 'scan3d_secteurs_eyebrow' ); ?></div>
    <div class="flex flex-wrap gap-3 rv rv-d1">
      <?php foreach ( vgn_rows( 'scan3d_secteurs' ) as $row ) : ?>
<span class="chip"><?php echo $row['libelle']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></span><?php endforeach; ?>

    </div>
  </div>
</section>

<?php
get_template_part( 'parts/service-faq' );
get_template_part( 'parts/service-cta' );
get_template_part( 'parts/service-autres' );

get_footer();
