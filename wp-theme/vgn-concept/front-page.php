<?php
/**
 * Page d'accueil.
 *
 * @package VGN_Concept
 */

defined( 'ABSPATH' ) || exit;

global $vgn_ctx, $vgn_form;
$vgn_ctx  = array(
	'page'        => 'home',
	'description' => vgn_raw( 'home_hero_texte' ),
);
$vgn_form = 'home';
get_header();

$hero_id    = vgn_video_id( 'home_hero_video' );
$hero_start = vgn_video_start( 'home_hero_video' );
$hero_src   = 'https://www.youtube.com/embed/' . $hero_id
	. '?enablejsapi=1&autoplay=1&mute=1&loop=1&playlist=' . $hero_id
	. '&controls=0&showinfo=0&modestbranding=1&rel=0&playsinline=1&iv_load_policy=3&disablekb=1&start=' . $hero_start;
?>

<!-- ═══ HERO — PLAN D'OUVERTURE ═══ -->
<section id="top" class="hero-cadre relative flex flex-col lg:min-h-[max(100svh,600px)] lg:h-[100svh] overflow-hidden vig grp">
  <div class="vcadre absolute inset-x-0 top-0 h-[var(--hero-video)] lg:h-auto lg:bottom-0 overflow-hidden">
    <iframe id="heroPlayer" class="vfill" data-start="<?php echo esc_attr( (string) $hero_start ); ?>"
      src="<?php echo esc_url( $hero_src ); ?>"
      title="<?php echo esc_attr( vgn_raw( 'nom' ) . ' — plan d’ouverture' ); ?>" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    <img class="poster kb" src="<?php echo esc_url( vgn_video_poster( 'home_hero_video' ) ); ?>" onerror="this.src='<?php echo esc_url( vgn_video_poster( 'home_hero_video', 'hqdefault' ) ); ?>'" alt="" aria-hidden="true">
  </div>
  <div class="hidden lg:block absolute inset-0" style="background:linear-gradient(to top,rgba(10,10,10,.94) 0%,rgba(10,10,10,.32) 42%,rgba(10,10,10,.55) 100%)"></div>
  <!-- Mobile : vidéo en haut, fondue au noir sous le titre. -->
  <div class="lg:hidden absolute inset-x-0 top-0 h-[var(--hero-video)] pointer-events-none" style="background:linear-gradient(to bottom,rgba(10,10,10,.55) 0%,rgba(10,10,10,0) 26%,rgba(10,10,10,0) 46%,rgba(10,10,10,.68) 72%,rgba(10,10,10,.94) 88%,#0a0a0a 96%)"></div>
  <div class="lb-bar top-0 hidden lg:block"></div><div class="lb-bar bottom-0 hidden lg:block"></div>

  <button class="absolute inset-x-0 top-0 h-[var(--hero-video)] lg:h-auto lg:bottom-0 z-10 w-full cursor-pointer"<?php echo vgn_yt_attrs( 'home_hero_video' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé. ?> aria-label="Lire le film avec le son"></button>

  <div class="relative lg:absolute lg:inset-0 z-20 pointer-events-none flex flex-col flex-1">
    <div class="mt-auto mx-auto w-full max-w-[1500px] px-6 lg:px-12 pb-12 lg:pb-[204px]">
      <div class="grid lg:grid-cols-12 gap-6 lg:gap-8 items-end">
        <div class="lg:col-span-8 rv pt-[calc(var(--hero-video)*0.66)] lg:pt-0">
          <div class="label mb-7" style="color:var(--accent)"><?php vgn_the( 'home_hero_eyebrow' ); ?></div>
          <h1 class="serif text-[42px] sm:text-[62px] lg:text-[86px] leading-[.94]"><?php vgn_the( 'home_hero_titre' ); ?></h1>
        </div>
        <div class="lg:col-span-4 rv rv-d2 lg:pb-4">
          <p class="text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:34ch">
            <?php vgn_the( 'home_hero_texte' ); ?>
          </p>
          <div class="flex flex-wrap lg:flex-nowrap items-center gap-x-6 gap-y-3 lg:gap-x-8 mt-6 lg:mt-8 pointer-events-auto">
            <a href="#tournage" class="pill pill-solid whitespace-nowrap lg:whitespace-normal"><?php vgn_the( 'home_hero_cta' ); ?></a>
            <a href="#chapitres" class="label ul w-min lg:w-auto"><?php vgn_the( 'home_hero_lien2' ); ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- play + runtime -->
  <div class="absolute z-20 right-6 lg:right-12 top-[max(calc(var(--hero-video)*0.66-84px),74px)] lg:top-auto lg:bottom-[104px] flex items-center gap-5 pointer-events-none">
    <div class="text-right hidden sm:block">
      <div class="label" style="font-size:9.5px"><?php vgn_the( 'home_hero_surtitre_play' ); ?></div>
      <div class="serif text-[19px] leading-tight mt-1"><?php vgn_the( 'home_hero_titre_play' ); ?></div>
    </div>
    <span class="play"><svg width="18" height="18" viewBox="0 0 24 24" style="margin-left:3px"><path d="M8 5v14l11-7z"/></svg></span>
  </div>

  <div class="absolute z-20 left-6 lg:left-12 bottom-[76px] lg:bottom-[104px] label pointer-events-none hidden lg:block" style="font-size:9.5px">↓ Défiler</div>
</section>

<!-- ═══ MARQUEE ═══ -->
<?php
$marquee = array( 'Cinéma', 'Agriculture', 'Architecture', 'Immobilier', 'Événementiel', 'Topographie' );
$mq_html = '';
foreach ( $marquee as $mot ) {
	$mq_html .= '<span>' . esc_html( $mot ) . '</span><span style="color:var(--accent)">·</span>';
}
?>
<section class="py-11 border-y" style="border-color:var(--rule)">
  <div class="mq"><div class="mq-t serif text-[26px] lg:text-[34px]" style="color:var(--ink-3)">
    <div class="flex gap-14 shrink-0"><?php echo $mq_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé. ?></div>
    <div class="flex gap-14 shrink-0" aria-hidden="true"><?php echo $mq_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé. ?></div>
  </div></div>
</section>

<!-- ═══ CHAPITRES ═══ -->
<section id="chapitres" class="mx-auto max-w-[1500px] px-6 lg:px-12 pt-28 lg:pt-40">
  <div class="grid lg:grid-cols-12 gap-8 items-end pb-16 lg:pb-24 rv">
    <div class="lg:col-span-7">
      <div class="label mb-7"><?php vgn_the( 'home_ch_eyebrow' ); ?></div>
      <h2 class="serif text-[38px] lg:text-[62px] leading-[1]"><?php vgn_the( 'home_ch_titre' ); ?></h2>
    </div>
    <div class="lg:col-span-4 lg:col-start-9">
      <p class="text-[15px] leading-relaxed" style="color:var(--ink-2)">
        <?php vgn_the( 'home_ch_texte' ); ?>
      </p>
    </div>
  </div>

<?php
/*
 * Les trois chapitres. Le deuxième inverse les colonnes et le troisième
 * ferme la série par une bordure basse : c'est la seule chose qui les
 * distingue, le reste vient des champs.
 */
$chapitres = array(
	1 => array( 'rom' => 'I',   'service' => 'agriculture', 'inverse' => false, 'bordure' => 'border-t' ),
	2 => array( 'rom' => 'II',  'service' => 'scan3d',      'inverse' => true,  'bordure' => 'border-t' ),
	3 => array( 'rom' => 'III', 'service' => 'audiovisuel', 'inverse' => false, 'bordure' => 'border-t border-b' ),
);

foreach ( $chapitres as $n => $ch ) :
	$video  = "home_ch{$n}_video";
	$visuel = sprintf(
		'<div class="lg:col-span-7%s grp cursor-pointer"%s>
      <div class="frame aspect-[16/10] relative">
        <img src="%s" onerror="this.src=\'%s\'" alt="%s" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 flex items-center justify-center z-10"><span class="play"><svg width="17" height="17" viewBox="0 0 24 24" style="margin-left:3px"><path d="M8 5v14l11-7z"/></svg></span></div>
        <div class="absolute left-6 bottom-5 z-10 label" style="font-size:9.5px">%s</div>
      </div>
    </div>',
		$ch['inverse'] ? ' lg:order-2' : '',
		vgn_yt_attrs( $video ),
		esc_url( vgn_video_poster( $video ) ),
		esc_url( vgn_video_poster( $video, 'hqdefault' ) ),
		esc_attr( wp_strip_all_tags( vgn_raw( "home_ch{$n}_titre" ) ) ),
		esc_html( vgn_raw( "home_ch{$n}_legende" ) )
	);

	ob_start();
	?>
<div class="lg:col-span-5<?php echo $ch['inverse'] ? ' lg:order-1' : ''; ?>">
      <div class="num mb-6"><?php echo esc_html( $ch['rom'] ); ?></div>
      <h3 class="serif text-[32px] lg:text-[44px] leading-[1.04]"><?php vgn_the( "home_ch{$n}_titre" ); ?></h3>
      <p class="mt-6 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:40ch">
        <?php vgn_the( "home_ch{$n}_texte" ); ?>
      </p>
      <div class="mt-8 flex flex-wrap gap-x-9 gap-y-3 label">
        <?php vgn_the_tags( "home_ch{$n}_tags" ); ?>
      </div>
      <a href="<?php echo esc_url( vgn_service_url( $ch['service'] ) ); ?>" class="inline-block mt-9 label ul" style="color:var(--accent)"><?php vgn_the( "home_ch{$n}_lien" ); ?></a>
    </div>
	<?php
	$texte = ob_get_clean();
	?>
  <!-- CH <?php echo esc_html( $ch['rom'] ); ?> -->
  <article class="grid lg:grid-cols-12 gap-8 lg:gap-14 items-center py-14 lg:py-20 <?php echo esc_attr( $ch['bordure'] ); ?> rv" style="border-color:var(--rule)">
    <?php
	echo $ch['inverse'] ? $texte . $visuel : $visuel . $texte; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé.
	?>
  </article>
<?php endforeach; ?>
</section>

<!-- ═══ CITATION / RESPIRATION ═══ -->
<section class="on-blue">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-28 lg:py-40">
    <div class="max-w-[920px] mx-auto text-center rv">
      <span class="bar mx-auto mb-10"></span>
      <h2 class="serif text-[30px] sm:text-[42px] lg:text-[56px] leading-[1.14]" style="color:var(--ink)"><?php vgn_the( 'home_citation' ); ?></h2>
      <div class="label mt-10" style="color:var(--ink-2)"><?php vgn_the( 'home_citation_sous' ); ?></div>
    </div>
  </div>
</section>

<!-- ═══ PHOTOGRAMMES ═══ -->
<section id="photogrammes" class="mx-auto max-w-[1500px] px-6 lg:px-12 pt-28 lg:pt-40 pb-28 lg:pb-40">
  <div class="flex flex-wrap items-end justify-between gap-6 pb-12 rv">
    <div>
      <div class="label mb-6"><?php vgn_the( 'home_photo_eyebrow' ); ?></div>
      <h2 class="serif text-[38px] lg:text-[58px] leading-[1]"><?php vgn_the( 'home_photo_titre' ); ?></h2>
    </div>
    <a href="#tournage" class="label ul"><?php vgn_the( 'home_photo_lien' ); ?></a>
  </div>

  <div class="grid grid-cols-2 lg:grid-cols-12 gap-4 lg:gap-6">
    <!-- grande tuile vidéo -->
    <div class="col-span-2 lg:col-span-8 grp cursor-pointer rv"<?php echo vgn_yt_attrs( 'home_photo_video' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- déjà échappé. ?>>
      <div class="frame aspect-[16/9] relative">
        <img src="<?php echo esc_url( vgn_video_poster( 'home_photo_video' ) ); ?>" onerror="this.src='<?php echo esc_url( vgn_video_poster( 'home_photo_video', 'hqdefault' ) ); ?>'" alt="<?php echo esc_attr( vgn_raw( 'home_photo_video_titre' ) ); ?>" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 flex items-center justify-center z-10"><span class="play"><svg width="19" height="19" viewBox="0 0 24 24" style="margin-left:3px"><path d="M8 5v14l11-7z"/></svg></span></div>
        <div class="absolute left-6 bottom-6 right-6 z-10">
          <div class="label" style="font-size:9.5px"><?php vgn_the( 'home_photo_video_surtitre' ); ?></div>
          <div class="serif text-[24px] lg:text-[30px] mt-1.5"><?php vgn_the( 'home_photo_video_titre' ); ?></div>
        </div>
      </div>
    </div>

    <div class="col-span-2 lg:col-span-4 flex flex-col gap-4 lg:gap-6">
      <div class="grp rv rv-d1 flex-1">
        <div class="frame aspect-[4/3] lg:h-full relative">
          <?php vgn_photo_tile( 1, 'VOLCAN · COULÉE' ); ?>
        </div>
      </div>
      <div class="grp rv rv-d2 flex-1">
        <div class="frame aspect-[4/3] lg:h-full relative">
          <?php vgn_photo_tile( 2, 'LAGON · ERMITAGE' ); ?>
        </div>
      </div>
    </div>

    <div class="lg:col-span-4 grp rv">
      <div class="frame aspect-[3/4] relative">
        <?php vgn_photo_tile( 3, 'CANNE À SUCRE · ÉPANDAGE' ); ?>
      </div>
    </div>
    <div class="lg:col-span-4 grp rv rv-d1">
      <div class="frame aspect-[3/4] relative">
        <?php vgn_photo_tile( 4, 'FAÇADE · RELEVÉ' ); ?>
      </div>
    </div>
    <div class="col-span-2 lg:col-span-4 grp rv rv-d2">
      <div class="frame aspect-[16/10] lg:aspect-[3/4] relative">
        <?php vgn_photo_tile( 5, 'ÉVÉNEMENT · MARIAGE' ); ?>
      </div>
    </div>
  </div>
</section>

<!-- ═══ STUDIO ═══ -->
<section id="studio" class="on-navy">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
    <div class="grid lg:grid-cols-12 gap-12 lg:gap-8">
      <div class="lg:col-span-5 rv">
        <span class="bar mb-8"></span>
        <div class="label mb-7"><?php vgn_the( 'home_studio_eyebrow' ); ?></div>
        <h2 class="serif text-[38px] lg:text-[56px] leading-[1.02]"><?php vgn_the( 'home_studio_titre' ); ?></h2>
        <p class="mt-8 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:42ch">
          <?php echo wp_kses_post( vgn_raw( 'home_studio_texte' ) ); ?>
        </p>
        <div class="mt-10 flex flex-wrap gap-x-10 gap-y-4 label">
          <?php vgn_the_tags( 'home_studio_badges' ); ?>
        </div>
      </div>

      <div class="lg:col-span-6 lg:col-start-7">
        <div class="grid sm:grid-cols-2 gap-x-10 gap-y-12">
          <?php for ( $n = 1; $n <= 4; $n++ ) : ?>
          <div class="rv<?php echo $n > 1 ? ' rv-d' . (int) ( $n - 1 ) : ''; ?>"><div class="serif text-[64px] lg:text-[78px] leading-none"><?php vgn_the( "home_stat{$n}_valeur" ); ?></div><div class="rule my-4"></div><div class="label"><?php vgn_the( "home_stat{$n}_label" ); ?></div></div>
          <?php endfor; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PROCESSUS — FILMSTRIP ═══ -->
<section class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-32">
  <div class="pb-14 rv">
    <div class="label mb-7"><?php vgn_the( 'home_proc_eyebrow' ); ?></div>
    <h2 class="serif text-[38px] lg:text-[56px] leading-[1.02] max-w-[780px]"><?php vgn_the( 'home_proc_titre' ); ?></h2>
  </div>
  <div class="grid md:grid-cols-4 gap-x-8 gap-y-12">
<?php
$etapes = array( 1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV' );
foreach ( $etapes as $n => $rom ) :
	$derniere = ( 4 === $n );
	?>
    <div class="rv<?php echo $n > 1 ? ' rv-d' . (int) ( $n - 1 ) : ''; ?> border-t pt-7" style="border-color:var(--<?php echo $derniere ? 'accent' : 'rule'; ?>)">
      <div class="num mb-5"><?php echo esc_html( $rom ); ?></div><h3 class="serif text-[26px] leading-tight"><?php vgn_the( "home_etape{$n}_titre" ); ?></h3>
      <p class="mt-3.5 text-[14px] leading-relaxed" style="color:var(--ink-2)"><?php vgn_the( "home_etape{$n}_texte" ); ?></p>
      <div class="label mt-6" style="font-size:9.5px;color:var(--<?php echo $derniere ? 'accent' : 'ink-3'; ?>)"><?php vgn_the( "home_etape{$n}_delai" ); ?></div>
    </div>
<?php endforeach; ?>
  </div>
</section>

<!-- ═══ CONTACT ═══ -->
<section id="tournage" class="border-t" style="border-color:var(--rule)">
  <div class="mx-auto max-w-[1500px] px-6 lg:px-12 py-24 lg:py-36">
    <div class="grid lg:grid-cols-12 gap-14 lg:gap-8">
      <div class="lg:col-span-5 rv">
        <div class="label mb-7"><?php vgn_the( 'home_contact_eyebrow' ); ?></div>
        <h2 class="serif text-[44px] lg:text-[72px] leading-[.98]"><?php vgn_the( 'home_contact_titre' ); ?></h2>
        <p class="mt-8 text-[15px] leading-relaxed" style="color:var(--ink-2);max-width:36ch">
          <?php vgn_the( 'home_contact_texte' ); ?>
        </p>
        <div class="mt-12 flex flex-col gap-6">
          <a href="tel:<?php echo esc_attr( vgn_raw( 'tel' ) ); ?>" class="serif text-[30px] lg:text-[38px] leading-none ul"><?php vgn_the( 'tel_affiche' ); ?></a>
          <a href="<?php echo esc_url( vgn_raw( 'whatsapp' ) ); ?>" class="label ul" style="color:var(--accent)"><?php vgn_the( 'home_contact_wa' ); ?></a>
        </div>
        <div class="rule my-12"></div>
        <div class="flex flex-wrap gap-x-10 gap-y-4 label">
          <a class="ul" href="<?php echo esc_url( vgn_raw( 'linktree' ) ); ?>">Linktree</a>
          <a class="ul" href="<?php echo esc_url( vgn_raw( 'instagram_url' ) ?: '#' ); ?>"><?php vgn_the( 'instagram' ); ?></a>
          <a class="ul" href="<?php echo esc_url( vgn_raw( 'facebook_url' ) ?: '#' ); ?>"><?php vgn_the( 'facebook' ); ?></a>
        </div>
      </div>

      <?php get_template_part( 'parts/formulaire' ); ?>
    </div>
  </div>
</section>

<?php
get_footer();
