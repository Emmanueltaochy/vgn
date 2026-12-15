<?php
/**
 * Page de service — Production audiovisuelle.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_ctx, $vgn_slug, $vgn_faq_bordee, $vgn_presta_clair, $vgn_presta_max;
$vgn_slug       = 'audiovisuel';
$vgn_faq_bordee = true;
$vgn_presta_clair = false;
$vgn_presta_max   = '760px';
$vgn_ctx        = array(
	'page'        => 'audiovisuel',
	'description' => vgn_raw( 'audiovisuel_hero_texte' ),
);
get_header();

get_template_part( 'parts/service-hero' );
?>

<!-- ═══ INTRO ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="grid lg:grid-cols-12 gap-12 lg:gap-8">
    <div class="lg:col-span-6 rv">
      <div class="label mb-7"><?php vgn_the( 'audiovisuel_intro_eyebrow' ); ?></div>
      <h2 class="serif text-[32px] lg:text-[46px] leading-[1.04]"><?php vgn_the( 'audiovisuel_intro_titre' ); ?></h2>
      <p class="mt-8 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'audiovisuel_intro_p1' ) ); ?>
      </p>
      <p class="mt-5 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'audiovisuel_intro_p2' ) ); ?>
      </p>
<?php if ( '' !== vgn_raw( 'audiovisuel_intro_p3' ) ) : ?>
      <p class="mt-5 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:52ch">
        <?php echo wp_kses_post( vgn_raw( 'audiovisuel_intro_p3' ) ); ?>
      </p>
<?php endif; ?>
    </div>
    <div class="lg:col-span-5 lg:col-start-8 rv rv-d1">
<?php foreach ( vgn_rows( 'audiovisuel_intro_specs' ) as $i => $row ) : ?>
      <div class="spec<?php echo $i ? ' mt-10' : ''; ?>">
        <div class="serif text-[46px] leading-none"><?php echo $row['titre']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div>
        <p class="mt-3 text-[14px] leading-relaxed" style="color:var(--ink-2)"><?php echo $row['texte']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></p>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php get_template_part( 'parts/service-prestations' ); ?>

<!-- ═══ GALERIE ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="flex flex-wrap items-end justify-between gap-6 pb-12 rv">
    <div>
      <span class="bar mb-8"></span>
      <div class="label mb-6"><?php vgn_the( 'audiovisuel_gal_eyebrow' ); ?></div>
      <h2 class="serif text-[34px] lg:text-[50px] leading-[1.02]"><?php vgn_the( 'audiovisuel_gal_titre' ); ?></h2>
    </div>
    <a href="#devis" class="label ul"><?php vgn_the( 'audiovisuel_gal_lien' ); ?></a>
  </div>

  <div class="grid grid-cols-2 lg:grid-cols-12 gap-4 lg:gap-5">
    <div class="col-span-2 lg:col-span-8 grp cursor-pointer rv"<?php echo vgn_yt_attrs( 'audiovisuel_gal_video1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé. ?>>
      <div class="frame aspect-[16/9] relative">
        <img src="<?php echo esc_url( vgn_video_poster( 'audiovisuel_gal_video1' ) ); ?>" onerror="this.src='<?php echo esc_url( vgn_video_poster( 'audiovisuel_gal_video1', 'hqdefault' ) ); ?>'" alt="<?php echo esc_attr( vgn_raw( 'audiovisuel_gal_v1_titre' ) ); ?>" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 flex items-center justify-center z-10"><span class="play"><svg width="19" height="19" viewBox="0 0 24 24" style="margin-left:3px"><path d="M8 5v14l11-7z"/></svg></span></div>
        <div class="absolute left-6 bottom-6 z-10">
          <div class="label" style="font-size:9.5px"><?php vgn_the( 'audiovisuel_gal_v1_surtitre' ); ?></div>
          <div class="serif text-[24px] lg:text-[30px] mt-1.5"><?php vgn_the( 'audiovisuel_gal_v1_titre' ); ?></div>
        </div>
      </div>
    </div>
    <div class="col-span-2 lg:col-span-4 grp cursor-pointer rv rv-d1"<?php echo vgn_yt_attrs( 'audiovisuel_gal_video2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé. ?>>
      <div class="frame aspect-[4/3] lg:aspect-auto lg:h-full relative">
        <img src="<?php echo esc_url( vgn_video_poster( 'audiovisuel_gal_video2' ) ); ?>" onerror="this.src='<?php echo esc_url( vgn_video_poster( 'audiovisuel_gal_video2', 'hqdefault' ) ); ?>'" alt="<?php echo esc_attr( vgn_raw( 'audiovisuel_gal_v2_legende' ) ); ?>" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 flex items-center justify-center z-10"><span class="play" style="width:56px;height:56px"><svg width="16" height="16" viewBox="0 0 24 24" style="margin-left:2px"><path d="M8 5v14l11-7z"/></svg></span></div>
        <div class="absolute left-5 bottom-4 z-10 label" style="font-size:9.5px"><?php vgn_the( 'audiovisuel_gal_v2_legende' ); ?></div>
      </div>
    </div>
<?php
$vgn_gal = vgn_rows_raw( 'audiovisuel_gal_images' );
foreach ( $vgn_gal as $i => $row ) :
	// La dernière tuile s'étale sur deux colonnes en petit écran.
	$derniere = ( count( $vgn_gal ) - 1 === $i );
	?>
    <div class="<?php echo $derniere ? 'col-span-2 lg:col-span-4' : 'lg:col-span-4'; ?> grp rv<?php echo $i ? ' rv-d' . (int) $i : ''; ?>">
      <div class="frame aspect-[<?php echo $derniere ? '16/10] lg:aspect-[3/4' : '3/4'; ?>] relative">
        <?php vgn_cadre_tile( $row, 20 + $i ); ?>
      </div>
    </div>
<?php endforeach; ?>
  </div>
</section>

<?php get_template_part( 'parts/service-deroule' ); ?>

<!-- ═══ LIVRABLES ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="grid lg:grid-cols-12 gap-12 lg:gap-8">
    <div class="lg:col-span-5 rv">
      <div class="label mb-7"><?php vgn_the( 'audiovisuel_livr_eyebrow' ); ?></div>
      <h2 class="serif text-[32px] lg:text-[44px] leading-[1.04]"><?php vgn_the( 'audiovisuel_livr_titre' ); ?></h2>
      <p class="mt-7 text-[14.5px] leading-relaxed" style="color:var(--ink-2);max-width:38ch">
        <?php vgn_the( 'audiovisuel_livr_texte' ); ?>
      </p>
    </div>
    <div class="lg:col-span-6 lg:col-start-7 rv rv-d1">
      <div class="grid sm:grid-cols-2 gap-x-10 gap-y-8">
<?php foreach ( vgn_rows( 'audiovisuel_livr_formats' ) as $row ) : ?>
        <div class="spec"><div class="serif text-[24px]"><?php echo $row['titre']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></div><p class="mt-2.5 text-[13.5px]" style="color:var(--ink-2)"><?php echo $row['texte']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par vgn_rows(). ?></p></div>
<?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php
get_template_part( 'parts/service-faq' );
get_template_part( 'parts/service-cta' );
get_template_part( 'parts/service-autres' );

get_footer();
