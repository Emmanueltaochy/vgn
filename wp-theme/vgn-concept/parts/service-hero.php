<?php
/**
 * Bandeau d'ouverture d'une page de service.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_slug;
$s     = $vgn_slug;
$vid   = vgn_video_id( $s . '_hero_video' );
$start = vgn_video_start( $s . '_hero_video' );
$src   = 'https://www.youtube.com/embed/' . $vid
	. '?enablejsapi=1&autoplay=1&mute=1&loop=1&playlist=' . $vid
	. '&controls=0&showinfo=0&modestbranding=1&rel=0&playsinline=1&iv_load_policy=3&disablekb=1'
	. ( $start ? '&start=' . $start : '' );
?>
<!-- ═══ HERO ═══ -->
<section class="relative flex flex-col min-h-[max(74svh,520px)] lg:h-[74svh] overflow-hidden vig grp">
  <div class="vcadre absolute inset-0 overflow-hidden">
    <iframe id="heroPlayer" class="vfill" data-start="<?php echo esc_attr( (string) $start ); ?>"
      src="<?php echo esc_url( $src ); ?>"
      title="<?php echo esc_attr( vgn_raw( $s . '_hero_titre_play' ) ); ?>" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    <img class="poster kb" src="<?php echo esc_url( vgn_video_poster( $s . '_hero_video' ) ); ?>" onerror="this.src='<?php echo esc_url( vgn_video_poster( $s . '_hero_video', 'hqdefault' ) ); ?>'" alt="" aria-hidden="true">
  </div>
  <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(10,10,10,.95) 0%,rgba(10,10,10,.4) 45%,rgba(10,10,10,.62) 100%)"></div>
  <div class="lb-bar top-0"></div><div class="lb-bar bottom-0"></div>
  <button class="absolute inset-0 z-10 cursor-pointer"<?php echo vgn_yt_attrs( $s . '_hero_video' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé. ?> aria-label="Lire la vidéo avec le son"></button>

  <div class="relative lg:absolute lg:inset-0 z-20 pointer-events-none flex flex-col flex-1 pt-[96px] lg:pt-0">
    <div class="mt-auto mx-auto w-full max-w-[1500px] px-6 lg:px-12 pb-[188px] lg:pb-[192px]">
      <div class="crumb rv mb-7"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pointer-events-auto">Accueil</a> <span style="color:var(--ink-3)">/</span> <?php vgn_the( $s . '_hero_fil' ); ?></div>
      <div class="grid lg:grid-cols-12 gap-8 items-end">
        <div class="lg:col-span-7 rv">
          <span class="bar mb-7"></span>
          <h1 class="serif text-[40px] sm:text-[56px] lg:text-[74px] leading-[.96]"><?php vgn_the( $s . '_hero_titre' ); ?></h1>
        </div>
        <div class="lg:col-span-4 lg:col-start-9 rv rv-d2 lg:pb-3">
          <p class="text-[15px] leading-relaxed" style="color:var(--ink-2)">
            <?php vgn_the( $s . '_hero_texte' ); ?>
          </p>
        </div>
      </div>
    </div>
  </div>
  <div class="absolute z-20 right-6 lg:right-12 bottom-[92px] lg:bottom-[92px] flex items-center gap-5 pointer-events-none">
    <div class="text-right hidden sm:block">
      <div class="label" style="font-size:9.5px"><?php vgn_the( $s . '_hero_surtitre_play' ); ?></div>
      <div class="serif text-[19px] leading-tight mt-1"><?php vgn_the( $s . '_hero_titre_play' ); ?></div>
    </div>
    <span class="play"><svg width="18" height="18" viewBox="0 0 24 24" style="margin-left:3px"><path d="M8 5v14l11-7z"/></svg></span>
  </div>
</section>
