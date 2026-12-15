<?php
/**
 * Page de service — Agriculture de précision.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_ctx, $vgn_slug, $vgn_faq_bordee, $vgn_presta_clair, $vgn_presta_max;
$vgn_slug       = 'agriculture';
$vgn_faq_bordee = false;
$vgn_presta_clair = false;
$vgn_presta_max   = '720px';
$vgn_ctx        = array(
	'page'        => 'agriculture',
	'description' => vgn_raw( 'agriculture_hero_texte' ),
);
get_header();

get_template_part( 'parts/service-hero' );
?>

<!-- ═══ INTRO ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="grid lg:grid-cols-12 gap-12 lg:gap-8">
    <div class="lg:col-span-6 rv">
      <div class="label mb-7"><?php vgn_the( 'agriculture_intro_eyebrow' ); ?></div>
      <h2 class="serif text-[32px] lg:text-[46px] leading-[1.04]"><?php vgn_the( 'agriculture_intro_titre' ); ?></h2>
      <p class="mt-8 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'agriculture_intro_p1' ) ); ?>
      </p>
      <p class="mt-5 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'agriculture_intro_p2' ) ); ?>
      </p>
<?php if ( '' !== vgn_raw( 'agriculture_intro_p3' ) ) : ?>
      <p class="mt-5 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'agriculture_intro_p3' ) ); ?>
      </p>
<?php endif; ?>
    </div>
    <div class="lg:col-span-5 lg:col-start-8 rv rv-d1">
<?php foreach ( vgn_rows( 'agriculture_intro_specs' ) as $i => $row ) : ?>
      <div class="spec<?php echo $i ? ' mt-10' : ''; ?>">
        <div class="serif text-[52px] leading-none"><?php echo $row['titre']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div>
        <p class="mt-3 text-[14px] leading-relaxed" style="color:var(--ink-2)"><?php echo $row['texte']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></p>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_template_part( 'parts/service-prestations' ); ?>

<!-- ═══ LIVRABLES + VISUELS ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-start">
    <div class="lg:col-span-4 rv">
      <div class="label mb-7"><?php vgn_the( 'agriculture_livr_eyebrow' ); ?></div>
      <h2 class="serif text-[32px] lg:text-[44px] leading-[1.04]"><?php vgn_the( 'agriculture_livr_titre' ); ?></h2>
      <div class="mt-9 flex flex-col gap-4 text-[14.5px]" style="color:var(--ink-2)">
<?php foreach ( vgn_rows( 'agriculture_livr_liste' ) as $row ) : ?>
        <div class="flex gap-4"><span style="color:var(--accent)">→</span> <?php echo $row['texte']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div>
<?php endforeach; ?>
      </div>
    </div>

    <div class="lg:col-span-7 lg:col-start-6 grid sm:grid-cols-2 gap-4 lg:gap-5">
<?php
$vgn_images = vgn_rows_raw( 'agriculture_livr_images' );
foreach ( $vgn_images as $i => $row ) :
	// La première photo occupe toute la largeur, en 16/9.
	$large = ( 0 === $i );
	?>
      <div class="grp rv<?php echo $i ? ' rv-d' . (int) $i : ''; ?><?php echo $large ? ' sm:col-span-2' : ''; ?>">
        <div class="frame aspect-[<?php echo $large ? '16/9' : '4/3'; ?>] relative">
          <?php vgn_cadre_tile( $row, $i + 1 ); ?>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php
get_template_part( 'parts/service-deroule' );
get_template_part( 'parts/service-faq' );
get_template_part( 'parts/service-cta' );
get_template_part( 'parts/service-autres' );

get_footer();
